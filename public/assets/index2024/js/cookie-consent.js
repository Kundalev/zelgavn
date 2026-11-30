(function (window, document) {
    'use strict';
    var boot = document.currentScript;
    var version = boot && boot.getAttribute('data-consent-version');
    var ready = false;
    var active = {functional: false, analytics: false};
    var reloading = false;
    var channel = null;
    var lastEmitted = null;

    function readCookie(name) {
        var rows = document.cookie.split(';');
        for (var i = 0; i < rows.length; i++) {
            var row = rows[i].trim();
            if (row.indexOf(name + '=') === 0) {
                try { return decodeURIComponent(row.slice(name.length + 1)); }
                catch (error) { return null; }
            }
        }
        return null;
    }

    function choice() {
        var data;
        try { data = JSON.parse(readCookie('ZG_COOKIE_CONSENT')); } catch (error) { data = null; }
        var decided = !!version && !!data && !Array.isArray(data) && data.v === version
            && typeof data.functional === 'boolean' && typeof data.analytics === 'boolean';
        return {decided: decided, functional: decided && data.functional, analytics: decided && data.analytics};
    }

    function writeCookie(name, value) {
        document.cookie = name + '=' + encodeURIComponent(value)
            + '; Max-Age=31104000; Path=/; SameSite=Lax'
            + (window.location.protocol === 'https:' ? '; Secure' : '');
    }

    function expireCookie(name) {
        var domains = ['', window.location.hostname];
        var parts = window.location.hostname.split('.');
        while (parts.length > 1) {
            domains.push('.' + parts.join('.'));
            parts.shift();
        }
        var paths = ['/'];
        var path = window.location.pathname.split('/');
        var current = '';
        for (var i = 1; i < path.length; i++) {
            current += '/' + path[i];
            if (current && current !== '/') { paths.push(current, current + '/'); }
        }
        domains.forEach(function (domain) {
            paths.forEach(function (cookiePath) {
                document.cookie = encodeURIComponent(name) + '=; Max-Age=0; Path=' + cookiePath
                    + (domain ? '; Domain=' + domain : '') + '; SameSite=Lax'
                    + (window.location.protocol === 'https:' ? '; Secure' : '');
            });
        });
    }

    function cleanStorage(storageName, state) {
        try {
            var storage = window[storageName];
            var analytic = /^(?:roistat|_ym|_ga(?:_|$)|_gcl_|ttcsid(?:_|$)|zelgavan_ct_|___dc$)/i;
            // Generic names are limited to the storage used by the confirmed vendor scripts.
            var exactAnalytic = storageName === 'localStorage'
                ? /^(?:abTesting|lastExternalReferrer(?:Time)?)$/
                : /^(?:tt_sessionId|tt_pixel_session_index|tt_appInfo|pageview_count|last_url|approve_visit_[0-9]+)$/;
            var functional = /^(?:jv_|jivo)/i;
            var remove = [];
            for (var i = 0; i < storage.length; i++) {
                var key = storage.key(i);
                if ((!state.analytics && (analytic.test(key) || exactAnalytic.test(key)))
                    || (!state.functional && functional.test(key))) { remove.push(key); }
            }
            remove.forEach(function (key) { storage.removeItem(key); });
        } catch (error) { /* A blocked storage must not prevent cleanup of the other storage. */ }
    }

    function cleanDisallowed(state) {
        var analytic = /^(?:_ga(?:_|$)|_gid$|_gat(?:_|$)|_gcl_|_fbp$|_fbc$|_ym_|_ttp$|_tt_enable_cookie$|ttcsid(?:_|$)|roistat_|zelgavan_ct_|___dc$|AnalyticsSyncHistory$|UserMatchHistory$)/;
        var functional = /^(?:jv_|jivo)/i;
        document.cookie.split(';').forEach(function (row) {
            var name = row.trim().split('=')[0];
            if ((!state.analytics && analytic.test(name)) || (!state.functional && functional.test(name))) {
                expireCookie(name);
            }
        });
        cleanStorage('localStorage', state);
        cleanStorage('sessionStorage', state);
    }

    function activate() {
        if (!ready) { return; }
        var state = choice();
        document.querySelectorAll('script[type="text/plain"][data-cookie-category]').forEach(function (source) {
            var category = source.getAttribute('data-cookie-category');
            if ((category !== 'functional' && category !== 'analytics') || !state[category]
                || source.getAttribute('data-cookie-loaded') === '1') { return; }
            active[category] = true;
            source.setAttribute('data-cookie-loaded', '1');
            var script = document.createElement('script');
            Array.prototype.forEach.call(source.attributes, function (attribute) {
                if (attribute.name !== 'type' && attribute.name.indexOf('data-cookie-') !== 0) {
                    script.setAttribute(attribute.name, attribute.value);
                }
            });
            if (source.hasAttribute('src')) { script.async = source.hasAttribute('async'); }
            script.textContent = source.textContent;
            source.parentNode.replaceChild(script, source);
        });
    }

    function reconcile() {
        var state = choice();
        cleanDisallowed(state);
        if ((active.functional && !state.functional) || (active.analytics && !state.analytics)) {
            if (!reloading) { reloading = true; window.location.reload(); }
            return;
        }
        activate();
        var signature = JSON.stringify(state);
        if (signature !== lastEmitted) {
            lastEmitted = signature;
            document.dispatchEvent(new CustomEvent('zg:cookie-consent', {detail: state}));
        }
    }

    function notify() {
        try { if (channel) { channel.postMessage('changed'); } }
        catch (error) { /* Storage events provide the fallback. */ }
        try { window.localStorage.setItem('ZG_COOKIE_CONSENT_CHANGE', String(Date.now()) + ':' + Math.random()); }
        catch (error) { /* BroadcastChannel and page focus remain available. */ }
    }

    function save(functional, analytics) {
        if (!version) { return false; }
        var wanted = {v: version, functional: functional === true, analytics: analytics === true};
        writeCookie('ACCEPT_COOKIES', '1');
        writeCookie('ACCEPT_COOKIES_FUNC', wanted.functional ? '1' : '0');
        writeCookie('ACCEPT_COOKIES_ANALIT', wanted.analytics ? '1' : '0');
        writeCookie('ZG_COOKIE_CONSENT', JSON.stringify(wanted));
        var after = choice();
        if (!after.decided || after.functional !== wanted.functional || after.analytics !== wanted.analytics) { return false; }
        cleanDisallowed(after);
        notify();
        reconcile();
        return true;
    }

    window.ZGCookieConsent = {get: choice, save: save, allows: function (category) {
        return (category === 'functional' || category === 'analytics') && choice()[category] === true;
    }};

    cleanDisallowed(choice());
    try {
        channel = new window.BroadcastChannel('zg-cookie-consent');
        channel.onmessage = reconcile;
    } catch (error) { /* Storage events provide the fallback. */ }
    window.addEventListener('storage', function (event) {
        if (event.key === 'ZG_COOKIE_CONSENT_CHANGE') { reconcile(); }
    });
    window.addEventListener('pageshow', reconcile);
    window.addEventListener('focus', reconcile);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) { reconcile(); } });
    document.addEventListener('DOMContentLoaded', function () { ready = true; reconcile(); });
})(window, document);
