const assert=require('node:assert/strict');
const {createRequire}=require('node:module');
const req=name=>require(name==='playwright'?(process.env.PLAYWRIGHT_MODULE_PATH||name):name);
if(!process.env.LIVE_SITE_URL)throw new Error('Set LIVE_SITE_URL explicitly for this browser test');
const origin=process.env.LIVE_SITE_URL.replace(/\/$/,'');
const tracker=/googletagmanager|roistat|call-tracking|jivosite|mc[.]yandex|tiktok|facebook|doubleclick|linkedin|licdn/;
(async()=>{
 const browser=await req('playwright').chromium.launch({headless:true,executablePath:process.env.CHROME_EXECUTABLE||undefined});
 const rows=[];
 try{
  for(const mode of ['close','functional','analytics','accept']){
   const context=await browser.newContext({viewport:{width:mode==='functional'?390:1280,height:844}});
   const page=await context.newPage(),requests=[],errors=[];
   page.on('pageerror',e=>errors.push(e.message));
   await context.route('**/*',async route=>{
    if(tracker.test(route.request().url())){requests.push(new URL(route.request().url()).hostname);return route.fulfill({status:200,contentType:'application/javascript',body:''});}
    return route.continue();
   });
   await page.goto(origin+'/',{waitUntil:'domcontentloaded',timeout:45000});
   assert.equal(requests.length,0);
   if(mode==='accept'){
    await page.locator('.cookies-start .js-close-cookies').click();
    assert.deepEqual(await page.evaluate(()=>ZGCookieConsent.get()),{decided:true,functional:true,analytics:true});
    assert.equal(await page.locator('[data-popup-cookies]').evaluate(e=>e.classList.contains('show-modal')),false);
   }else{
    await page.locator('[data-cookie-reject]').click();
    assert.deepEqual(await page.evaluate(()=>ZGCookieConsent.get()),{decided:true,functional:false,analytics:false});
    assert.equal(await page.locator('[data-popup-cookies]').evaluate(e=>e.classList.contains('show-modal')),true,'Reject must open preferences after recording rejection');
    assert.equal(await page.locator('[name=func]').isChecked(),false);
    assert.equal(await page.locator('[name=adv]').isChecked(),false);
    assert.equal(requests.length,0);
    if(mode==='close'){
     await page.locator('[data-popup-cookies-close]').click();
     assert.equal(await page.locator('[data-popup-cookies]').isVisible(),false);
     await page.reload({waitUntil:'domcontentloaded'});
     assert.deepEqual(await page.evaluate(()=>ZGCookieConsent.get()),{decided:true,functional:false,analytics:false});
     assert.equal(await page.locator('.cookies-start').isVisible(),false);
     assert.equal(requests.length,0);
    }else{
     const tab=mode==='functional'?'1':'2';
     await page.locator('[data-tab-cookies][data-tab="'+tab+'"]').click();
     await page.locator('[data-wrap="'+tab+'"] label').click();
     await page.locator('[data-popup-cookies] .js-close-cookies').click();
     await page.waitForTimeout(200);
     const state=await page.evaluate(()=>ZGCookieConsent.get());
     assert.equal(state.functional,mode==='functional');
     assert.equal(state.analytics,mode==='analytics');
     if(mode==='functional')assert.deepEqual([...new Set(requests)],['code.jivosite.com']);
     else {assert.equal(requests.includes('www.googletagmanager.com'),true);assert.equal(requests.includes('code.jivosite.com'),false);}
    }
   }
   assert.deepEqual(errors,[]);
   rows.push({mode,status:'PASS',outboundTrackerRequestsIntercepted:requests.length});
   await context.close();
  }
  console.log(JSON.stringify({scenarios:rows,realTrackingRequests:0,formsSubmitted:0}));
 }finally{await browser.close();}
})().catch(e=>{console.error(e.stack);process.exitCode=1;});
