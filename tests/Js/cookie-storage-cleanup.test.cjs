'use strict';
const assert = require('node:assert/strict');
const playwright = require(process.env.PLAYWRIGHT_MODULE_PATH || 'playwright');
const origin = 'https://cookie-cleanup.test';
const version = '2026-11-24-v1';
const analyticCookies = ['___dc', '_ga', '_gcl_au', '_ym_uid', 'roistat_visit', 'zelgavan_ct_id', 'ttcsid'];
const functionalCookies = ['jv_uid', 'jivo_user'];
const analyticLocal = ['___dc', 'abTesting', 'lastExternalReferrer', 'lastExternalReferrerTime', '_gcl_ls', '_ga', '_ym_uid', 'roistat_visit', 'ttcsid', 'zelgavan_ct_id'];
const analyticSession = ['___dc', '_gcl_ls', '_ym_uid', 'roistat_visit', 'tt_sessionId', 'tt_pixel_session_index', 'tt_appInfo', 'pageview_count', 'last_url', 'approve_visit_123456'];
const functionalKeys = ['jv_store_widget_client', 'jivo_user'];
const localKeep = ['favorite-apartments', 'lead_draft', 'ZG_COOKIE_CONSENT_CHANGE', 'pageview_count', 'last_url'];
const sessionKeep = ['lead_draft', 'form_token', 'abTesting', 'lastExternalReferrer', 'approve_visit_settings'];
const cases = [];
async function managerSource() {
    if (process.env.COOKIE_MANAGER_SOURCE_BASE64) return Buffer.from(process.env.COOKIE_MANAGER_SOURCE_BASE64, 'base64').toString('utf8');
    if (!process.env.CODE_BASE_URL) throw new Error('Set CODE_BASE_URL or stream fresh server source explicitly');
    const response = await fetch(process.env.CODE_BASE_URL.replace(/\/$/, '') + '/assets/index2024/js/cookie-consent.js?cleanup-test=' + Date.now());
    assert.equal(response.ok, true, 'Fresh manager source must load');
    return response.text();
}
(async function () {
    const source = await managerSource();
    const browser = await playwright.chromium.launch({headless:true, executablePath:process.env.CHROME_EXECUTABLE || undefined});
    let failures = 0;
    async function fixture(choice, blocked, noBroadcast = false) {
        const context = await browser.newContext();
        const cookies = [...analyticCookies, ...functionalCookies, 'XSRF-TOKEN', 'zelgavan_session', 'cookie'].map(name => ({name, value:'fixture', url:origin + '/', secure:true}));
        if (choice) cookies.push({name:'ZG_COOKIE_CONSENT', value:encodeURIComponent(JSON.stringify({v:version, functional:choice[0], analytics:choice[1]})), url:origin + '/', secure:true});
        await context.addCookies(cookies);
        const seed = {local:[...analyticLocal,...functionalKeys,...localKeep], session:[...analyticSession,...functionalKeys,...sessionKeep], blocked, noBroadcast};
        const html = '<html><head><script>const seed=' + JSON.stringify(seed) + ';if(!sessionStorage.getItem("__cleanup_fixture_seeded")){seed.local.forEach(k=>localStorage.setItem(k,"keep-or-remove"));seed.session.forEach(k=>sessionStorage.setItem(k,"keep-or-remove"));sessionStorage.setItem("__cleanup_fixture_seeded","1");}if(seed.noBroadcast)window.BroadcastChannel=undefined;if(seed.blocked)Object.defineProperty(window,seed.blocked,{get(){throw new DOMException("Storage blocked","SecurityError")}});</script><script data-consent-version="' + version + '">' + source + '</script><script type="text/plain" data-cookie-category="analytics" src="https://tracker.test/analytics.js"></script></head><body><input id="lead" value="unsent form"><script type="text/plain" data-cookie-category="functional" src="https://tracker.test/chat.js"></script></body></html>';
        const network = [], errors = [];
        await context.route('**/*', route => {
            if (new URL(route.request().url()).origin === origin) return route.fulfill({contentType:'text/html', body:html});
            network.push(route.request().url());
            return route.fulfill({contentType:'application/javascript', body:'window.vendorLoaded = true;'});
        });
        const page = await context.newPage();
        page.on('pageerror', e => errors.push(e.message));
        await page.goto(origin + '/', {waitUntil:'load'});
        return {context, page, network, errors};
    }
    async function check(x, functional, analytics, blocked) {
        const names = (await x.context.cookies()).map(c=>c.name);
        for (const name of analyticCookies) assert.equal(names.includes(name), analytics, 'analytics cookie ' + name);
        for (const name of functionalCookies) assert.equal(names.includes(name), functional, 'functional cookie ' + name);
        for (const name of ['XSRF-TOKEN','zelgavan_session','cookie']) assert.equal(names.includes(name), true, 'required cookie ' + name);
        if (blocked !== 'localStorage') {
            const local = await x.page.evaluate(()=>Object.keys(localStorage));
            for (const name of analyticLocal) assert.equal(local.includes(name), analytics, 'analytics localStorage ' + name);
            for (const name of functionalKeys) assert.equal(local.includes(name), functional, 'functional localStorage ' + name);
            for (const name of localKeep) assert.equal(local.includes(name), true, 'preserved localStorage ' + name);
            const values = await x.page.evaluate(keys=>keys.map(k=>localStorage.getItem(k)), localKeep.filter(k=>k!=='ZG_COOKIE_CONSENT_CHANGE'));
            assert.ok(values.every(value=>value==='keep-or-remove'), 'original localStorage values survive reload');
        }
        if (blocked !== 'sessionStorage') {
            const session = await x.page.evaluate(()=>Object.keys(sessionStorage));
            for (const name of analyticSession) assert.equal(session.includes(name), analytics, 'analytics sessionStorage ' + name);
            for (const name of functionalKeys) assert.equal(session.includes(name), functional, 'functional sessionStorage ' + name);
            for (const name of sessionKeep) assert.equal(session.includes(name), true, 'preserved sessionStorage ' + name);
            const values = await x.page.evaluate(keys=>keys.map(k=>sessionStorage.getItem(k)), sessionKeep);
            assert.ok(values.every(value=>value==='keep-or-remove'), 'original sessionStorage values survive reload');
        }
        assert.equal(await x.page.locator('#lead').inputValue(), 'unsent form');
        assert.deepEqual(x.errors, [], 'no browser script errors');
    }
    async function run(name, fn) {
        try { await fn(); cases.push({name,status:'PASS'}); }
        catch (error) { failures++; cases.push({name,status:'FAIL',error:error.message}); }
    }
    try {
        for (const row of [
            {name:'unanswered clears optional data',choice:null,f:false,a:false},
            {name:'refusal clears optional data',choice:[false,false],f:false,a:false},
            {name:'functional only clears analytics but preserves chat',choice:[true,false],f:true,a:false},
            {name:'analytics only preserves Roistat device but clears chat',choice:[false,true],f:false,a:true},
            {name:'all allowed preserves optional data',choice:[true,true],f:true,a:true}
        ]) await run(row.name, async()=>{
            const x = await fixture(row.choice);
            try {
                await check(x,row.f,row.a);
                assert.deepEqual(x.network.sort(), [row.f?'https://tracker.test/chat.js':null,row.a?'https://tracker.test/analytics.js':null].filter(Boolean).sort());
            } finally { await x.context.close(); }
        });
        for (const row of [
            {name:'withdraw analytics preserves permitted chat',next:[true,false]},
            {name:'withdraw chat preserves permitted analytics',next:[false,true]},
            {name:'withdraw all clears both storage types',next:[false,false]}
        ]) await run(row.name, async()=>{
            const x = await fixture([true,true]);
            try {
                await Promise.all([x.page.waitForEvent('domcontentloaded'),x.page.evaluate(next=>ZGCookieConsent.save(...next),row.next)]);
                await x.page.waitForLoadState('load');
                await check(x,...row.next);
                const consent=(await x.context.cookies()).filter(c=>['ZG_COOKIE_CONSENT','ACCEPT_COOKIES','ACCEPT_COOKIES_FUNC','ACCEPT_COOKIES_ANALIT'].includes(c.name));
                assert.equal(consent.length,4);
                for(const cookie of consent) assert.ok(cookie.expires-Date.now()/1000>31103900,'choice remains persistent');
                assert.deepEqual(await x.page.evaluate(()=>ZGCookieConsent.get()),{decided:true,functional:row.next[0],analytics:row.next[1]});
            } finally { await x.context.close(); }
        });
        for (const blocked of ['localStorage','sessionStorage']) await run(blocked+' unavailable does not block other cleanup', async()=>{
            const x=await fixture([false,false],blocked);
            try { await check(x,false,false,blocked); } finally { await x.context.close(); }
        });
        for (const noBroadcast of [false,true]) await run('other tab clears sessionStorage; BroadcastChannel '+(noBroadcast?'unavailable':'available'),async()=>{
            const x=await fixture([true,true],null,noBroadcast);
            try {
                const second=await x.context.newPage();
                await second.goto(origin+'/second',{waitUntil:'load'});
                const reload=x.page.waitForEvent('domcontentloaded');
                await Promise.all([second.waitForEvent('domcontentloaded'),second.evaluate(()=>ZGCookieConsent.save(false,false))]);
                await reload;
                await x.page.waitForLoadState('load');
                await check(x,false,false);
                const secondKeys=await second.evaluate(()=>Object.keys(sessionStorage));
                for(const key of analyticSession)assert.equal(secondKeys.includes(key),false,'second tab analytics session '+key);
            } finally { await x.context.close(); }
        });
        console.log(JSON.stringify({cases,passed:cases.length-failures,failed:failures,realThirdPartyRequests:0,formsSubmitted:0}));
        if(failures)process.exitCode=1;
    } finally { await browser.close(); }
})().catch(error=>{console.error(error.stack);process.exitCode=1;});
