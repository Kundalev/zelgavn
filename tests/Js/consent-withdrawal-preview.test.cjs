const assert=require('node:assert/strict');
const fs=require('node:fs');
const {chromium}=require(process.env.PLAYWRIGHT_MODULE_PATH||'playwright');
(async()=>{
 const stage=process.env.PD_STAGE==='1'?JSON.parse(fs.readFileSync(0,'utf8')):null;
 const mailEnabled=process.env.PD_EXPECT_MAIL==='1';
 const browser=await chromium.launch({executablePath:process.env.CHROME_EXECUTABLE||undefined,headless:true});
 try{
  for(const width of [1440,390]){
   const page=await browser.newPage({viewport:{width,height:1000}});
   let requests=0;const errors=[];page.on('pageerror',e=>errors.push(e.message));
   await page.route('**/*',async route=>{
    const req=route.request(),url=new URL(req.url());
    if(req.method()!=='GET'){requests++;return route.abort();}
    if(stage&&url.pathname.endsWith('/consent-withdrawal.css'))return route.fulfill({contentType:'text/css',body:stage.css});
    if(stage&&url.pathname.endsWith('/consent-withdrawal.js'))return route.fulfill({contentType:'application/javascript',body:stage.js});
    if(url.hostname!=='zelgavan.by')return route.abort();
    if(stage&&req.isNavigationRequest()&&url.pathname.startsWith('/pages/')){
     const response=await route.fetch();let html=await response.text();
     html=html.replace(/(<a[^>]+href="\/pages\/privacy_policy"[^>]*>.*?<\/a>)/,'$1'+stage.footerLink);
     html=html.replace('</head>',stage.styles+'</head>').replace('</body>',stage.html+stage.scripts+'</body>');
     return route.fulfill({response,body:html});
    }
    return route.continue();
   });
   let response=await page.goto('https://zelgavan.by/pages/privacy_policy#withdraw-consent',{waitUntil:'domcontentloaded'});
   assert.equal(response.status(),200);
   const dialog=page.locator('#pd-withdraw-dialog');
   assert.equal(await dialog.count(),1,'Withdrawal dialog must exist on privacy policy');
   await dialog.waitFor({state:'visible'});
   assert.equal(await dialog.evaluate(e=>e.open),true);
   assert.equal(await page.locator('[name="pd_purpose"] option[value]:not([value=""])').count(),7,'All seven reference purposes must exist');
   const labels=await page.locator('[name="pd_purpose"] option').allTextContents();
   for(const phrase of ['Программе лояльности','SMS/Viber','Email','обратной связи','вакансию','телефонных звонков'])assert.ok(labels.some(t=>t.includes(phrase)),'Missing purpose '+phrase);
   const size=await dialog.boundingBox();assert.ok(size.x>=0&&size.x+size.width<=width+1,'Modal must fit viewport');
   assert.equal(await page.locator('#pd-withdraw-title').evaluate(e=>getComputedStyle(e).color),'rgb(80, 77, 79)','Title must be readable');
   if(!mailEnabled){const noticeBox=await page.locator('#pd-withdraw-unavailable').boundingBox();const nameBox=await page.locator('#pd-withdraw-name').boundingBox();assert.ok(noticeBox.y<nameBox.y,'Unavailable status precedes fields');}
   assert.equal(await page.locator('#pd-withdraw-submit').isDisabled(),!mailEnabled,'Button respects operational delivery state');
   if(!mailEnabled)assert.match(await page.locator('#pd-withdraw-unavailable').innerText(),/dpo@a-100\.by/);
   await page.locator('[name="pd_name"]').fill('Техническая проверка, не обращение');
   await page.locator('[name="pd_phone"]').fill('+375291111111');
   await page.locator('[name="pd_requirements"]').fill('Проверка интерфейса. Письма не отправлять.');
   await page.locator('[name="pd_purpose"]').selectOption('loyalty');
   if(!mailEnabled)await page.locator('[name="pd_name"]').press('Enter');
   assert.equal(requests,0,'Preview must not send any request');
   await page.keyboard.press('Escape');await dialog.waitFor({state:'hidden'});
   const reject=page.locator('[data-cookie-reject]');if(await reject.isVisible()){await reject.click();const settings=page.locator('[data-popup-cookies]');await settings.waitFor({state:'visible'});await page.locator('[data-popup-cookies-close]').click();await settings.waitFor({state:'hidden'});}
   await page.locator('[data-pd-withdraw-open]').first().click();await dialog.waitFor({state:'visible'});
   await page.locator('[data-pd-withdraw-close]').click();await dialog.waitFor({state:'hidden'});
   assert.equal(await page.evaluate(()=>document.activeElement.matches('[data-pd-withdraw-open]')),true,'Focus returns to opener');
   assert.equal(await page.locator('[name="pd_name"]').inputValue(),'Техническая проверка, не обращение','Closing must not erase draft');
   assert.ok((await page.locator('form[action$="/forms/callback"]').count())>0,'Existing lead forms remain');
   assert.ok((await page.locator('[data-open-cookies-popup]').count())>0,'Cookie controls remain');
   assert.ok((await page.locator('a[href="/pages/privacy_policy#withdraw-consent"]').count())>0||!!stage,'Footer entry remains available');
   const prevented=await page.locator('a[href="/pages/privacy_policy#withdraw-consent"]').first().evaluate(link=>{let result=null;document.addEventListener('click',event=>{result=event.defaultPrevented;event.preventDefault();},{once:true});link.dispatchEvent(new MouseEvent('click',{bubbles:true,cancelable:true,ctrlKey:true}));return result;}); assert.equal(prevented,false,'Modified footer click must keep native new-tab behavior');
   assert.equal(requests,0);
   assert.deepEqual(errors,[],'No JavaScript errors');
   console.log('PASS dialog, seven purposes, mobile fit, focus, no sending, existing forms/cookie; width='+width);
   if(!stage){
    response=await page.goto('https://zelgavan.by/pages/usloviya-obrabotki#withdraw-consent',{waitUntil:'domcontentloaded'});
    assert.equal(response.status(),200);await page.locator('#pd-withdraw-dialog').waitFor({state:'visible'});
    assert.equal(await page.locator('[name="pd_purpose"] option[value]:not([value=""])').count(),7);
    console.log('PASS withdrawal opens from terms page; width='+width);
   }
   await page.close();
  }
 }finally{await browser.close();}
})().catch(e=>{console.error('FAIL '+e.message);process.exit(1)});
