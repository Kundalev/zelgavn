const assert=require('node:assert/strict'),fs=require('node:fs');
const {chromium}=require(process.env.PLAYWRIGHT_MODULE_PATH||'playwright');
(async()=>{
 const stage=process.env.PD_STAGE==='1'?JSON.parse(fs.readFileSync(0,'utf8')):null;
 const browser=await chromium.launch({executablePath:process.env.CHROME_EXECUTABLE||undefined,headless:true});
 try{for(const width of [1440,390]){
  const page=await browser.newPage({viewport:{width,height:1100}});let sent=0,other=0,mode='pending',release;
  const gate=new Promise(r=>release=r);
  await page.route('**/*',async route=>{
   const request=route.request(),url=new URL(request.url());
   if(url.pathname==='/personal-data/withdraw-consent'&&request.method()==='POST'){
    sent++;assert.ok((request.headers()['content-type']||'').startsWith('application/x-www-form-urlencoded'),'Withdrawal must use bounded URL-encoded body');const body=request.postData()||'';assert.ok(body.includes('pd_name')&&body.includes('pd_phone')&&body.includes('pd_purpose')&&body.includes('_token'),'Required fields and CSRF in body');
    assert.equal(url.search,'','No personal data in URL');
    if(mode==='pending')await gate;
    if(mode==='network')return route.abort('failed');
    if(mode==='validation')return route.fulfill({status:422,contentType:'application/json',body:JSON.stringify({message:'Validation failed',errors:{pd_phone:['Проверьте номер телефона.']}})});
    if(mode==='failure')return route.fulfill({status:503,contentType:'application/json',body:JSON.stringify({result:false,message:'Не удалось подтвердить отправку. Направьте отзыв на dpo@a-100.by.'})});
    return route.fulfill({status:200,contentType:'application/json',body:JSON.stringify({result:true,reference:'11111111-1111-4111-8111-111111111111',message:'Отзыв направлен ответственному. Это не подтверждение удаления данных.'})});
   }
   if(request.method()!=='GET'){other++;return route.abort();}
   if(stage&&url.pathname.endsWith('/consent-withdrawal.css'))return route.fulfill({contentType:'text/css',body:stage.css});
   if(stage&&url.pathname.endsWith('/consent-withdrawal.js'))return route.fulfill({contentType:'application/javascript',body:stage.js});
   if(url.hostname!=='zelgavan.by')return route.abort();
   if(stage&&request.isNavigationRequest()){
    const response=await route.fetch();let html=await response.text();
    assert.ok(/<section class="pd-withdraw-entry/.test(html),'Fresh production UI fixture exists');
    html=html.replace(/<section class="pd-withdraw-entry[\s\S]*?<\/dialog>/,stage.html)
      .replace(/<link[^>]+consent-withdrawal\.css[^>]*>/g,'')
      .replace(/<script[^>]+consent-withdrawal\.js[^>]*><\/script>/g,'')
      .replace('</head>',stage.styles+'</head>').replace('</body>',stage.scripts+'</body>');
    return route.fulfill({response,body:html});
   }
   return route.continue();
  });
  await page.goto('https://zelgavan.by/pages/privacy_policy#withdraw-consent',{waitUntil:'domcontentloaded'});
  const dialog=page.locator('#pd-withdraw-dialog');await dialog.waitFor({state:'visible'});
  const button=page.locator('#pd-withdraw-submit'),status=page.locator('#pd-withdraw-unavailable');
  assert.equal(await button.isEnabled(),true,'Configured form must allow sending');
  assert.equal(await page.locator('[name=pd_purpose] option[value]:not([value=""])').count(),7);
  assert.ok((await page.locator('[name=_token]').inputValue()).length>10,'CSRF token exists');
  assert.equal(await page.locator('[name=pd_name]').evaluate(e=>e.classList.contains('ym-disable-keys')),true);
  async function fill(){await page.locator('[name=pd_purpose]').selectOption('marketing_sms');await page.locator('[name=pd_name]').fill('Технический тест');await page.locator('[name=pd_phone]').fill('+375291111111');await page.locator('[name=pd_requirements]').fill('Проверка интерфейса, не реальное обращение.');}
  await fill();await button.click();await page.waitForFunction(()=>document.querySelector('#pd-withdraw-submit').disabled);
  assert.equal(await status.isVisible(),true);assert.match(await status.innerText(),/Отправ/);assert.equal(sent,1);
  await page.locator('[data-pd-withdraw-form]').evaluate(f=>f.dispatchEvent(new Event('submit',{bubbles:true,cancelable:true})));
  assert.equal(sent,1,'Double-submit must not duplicate');release();
  await page.waitForFunction(()=>document.querySelector('#pd-withdraw-unavailable').dataset.state==='success');
  assert.match(await status.innerText(),/не подтверждение удаления/);
  assert.equal(await page.locator('[name=pd_name]').inputValue(),'','Only successful send resets draft');
  for(const failure of ['validation','failure','network']){
   mode=failure;await fill();await button.click();
   await page.waitForFunction(()=>document.querySelector('#pd-withdraw-unavailable').dataset.state==='error');
   assert.equal(await page.locator('[name=pd_name]').inputValue(),'Технический тест','Failure keeps draft');
   assert.equal(await button.isEnabled(),true);assert.equal(await status.getAttribute('role'),'alert');
   if(failure==='validation')assert.match(await status.innerText(),/номер телефона/);
  }
  assert.equal(sent,4);assert.equal(other,0,'No CRM/other POST calls');
  const rect=await dialog.boundingBox();assert.ok(rect.x>=0&&rect.x+rect.width<=width+1);
  await page.keyboard.press('Escape');await dialog.waitFor({state:'hidden'});
  assert.ok((await page.locator('form[action$="/forms/callback"]').count())>0);
  console.log('PASS SMTP UI: CSRF, pending/duplicate/success/422/503/network, draft, privacy, viewport='+width);
  await page.close();
 }}finally{await browser.close();}
})().catch(e=>{console.error('FAIL '+e.message);process.exit(1)});
