let openModal;
let closeModal;
let funcCookies = false;
let analitCookies = false;

document.addEventListener('DOMContentLoaded', function () {
    const manager = window.ZGCookieConsent;
    const banner = document.querySelector('.cookies-start');
    const settings = document.querySelector('[data-popup-cookies]');
    if (!manager || !banner || !settings) return;
    const functional = settings.querySelector('[name="func"]');
    const analytics = settings.querySelector('[name="adv"]');
    let state = manager.get();
    funcCookies = state.functional;
    analitCookies = state.analytics;
    functional.checked = funcCookies;
    analytics.checked = analitCookies;
    const initialBody = {
        overflow: document.body.style.overflow,
        height: document.body.style.height,
        paddingRight: document.body.style.paddingRight
    };

    closeModal = function (element) {
        if (!element) return;
        element.classList.remove('active', 'show-modal');
        element.style.display = 'none';
        document.body.classList.remove('js-disabled-page');
        Object.keys(initialBody).forEach(key => { document.body.style[key] = initialBody[key]; });
    };
    openModal = function (element) {
        if (!element) return;
        element.style.display = 'flex';
        element.classList.add(element === settings ? 'show-modal' : 'active');
    };
    if (state.decided) {
        closeModal(banner);
    } else {
        openModal(banner);
        document.body.classList.add('js-disabled-page');
        document.body.style.overflow = 'hidden';
    }
    document.addEventListener('zg:cookie-consent', function (event) {
        const next = event.detail;
        functional.checked = next.functional;
        analytics.checked = next.analytics;
        funcCookies = next.functional;
        analitCookies = next.analytics;
        if (next.decided) closeModal(banner);
    });
    functional.addEventListener('change', () => { funcCookies = functional.checked; });
    analytics.addEventListener('change', () => { analitCookies = analytics.checked; });

    function saveChoice(all, reject) {
        const f = reject ? false : (all ? true : functional.checked);
        const a = reject ? false : (all ? true : analytics.checked);
        if (!manager.save(f, a)) return;
        funcCookies = f;
        analitCookies = a;
        functional.checked = f;
        analytics.checked = a;
        closeModal(settings);
        closeModal(banner);
    }

    document.querySelectorAll('.js-close-cookies').forEach(button => {
        button.onclick = function (event) {
            event.preventDefault();
            saveChoice(!!button.closest('.cookies-start'), false);
        };
    });
    settings.querySelector('form')?.addEventListener('submit', function (event) {
        event.preventDefault();
        saveChoice(false, false);
    });
    if (settings.matches('form')) settings.addEventListener('submit', function (event) {
        event.preventDefault();
        saveChoice(false, false);
    });
    document.querySelectorAll('[data-open-cookies-popup], [data-popup-cookies-close]').forEach(control => {
        if (!control.matches('button')) {
            control.setAttribute('role', 'button');
            control.tabIndex = 0;
        }
    });
    document.addEventListener('keydown', function (event) {
        const control = event.target.closest('[data-open-cookies-popup], [data-popup-cookies-close]');
        if (control && (event.key === ' ' || (event.key === 'Enter' && !control.matches('a[href], button')))) {
            event.preventDefault();
            control.click();
        }
    });
    document.addEventListener('click', function (event) {
        if (event.target.closest('[data-cookie-reject]')) {
            event.preventDefault();
            saveChoice(false, true);
            if (manager.get().decided) {
                openModal(settings);
                settings.querySelector('[data-tab-cookies].active')?.focus();
            }
        }
        if (event.target.closest('[data-open-cookies-popup]')) {
            event.preventDefault();
            state = manager.get();
            functional.checked = state.functional;
            analytics.checked = state.analytics;
            funcCookies = state.functional;
            analitCookies = state.analytics;
            openModal(settings);
        }
        if (event.target.closest('[data-popup-cookies-close]')) {
            event.preventDefault();
            closeModal(settings);
            if (!manager.get().decided) {
                openModal(banner);
                document.body.classList.add('js-disabled-page');
                document.body.style.overflow = 'hidden';
            }
        }
    });
});

function deleteProhibitedCookies(funcCookies, analitCookies){
	let allCookies = document.cookie.split(';')

	var techList = [
		'ACCEPT_COOKIES',
		'ACCEPT_COOKIES_ANALIT',
		'ACCEPT_COOKIES_FUNC',
		'SEARCH_SAMESITE',
		'Session_id',
		'XSRF-TOKEN',
		'___dc',
		'__cf_bm',
		'cookie',
		'gdpr',
		'remember_web_59ba36addc2b2f9401580f014c7f58ea4e30989d',
		'roistat_cookies_to_resave',
		'roistat_marker',
		'roistat_marker_old',
		'sessar',
		'sessionid2',
		'usst',
		'zelgavan_ct_id',
		'zelgavan_ct_ref_c',
		'zelgavan_ct_ref_l',
		'zelgavan_ct_s',
		'zelgavan_session',
	]
	
	var funcList = [
		'AEC',
		'APISID',
		'HSID',
		'L',
		'NID',
		'SAPISID',
		'SID',
		'SSID',
		'__Secure-1PAPISID',
		'__Secure-1PSID',
		'__Secure-3PAPISID',
		'__Secure-3PSID',
		'__Secure-ENID',
		'__ddg1_',
		'amcuid',
		'bcookie',
		'bh',
		'bh',
		'gpb',
		'my',
		'receive-cookie-deprecation',
		'roistat_call_tracking',
		'tt_chain_token',
		'ttcsid',
		'ttcsid_CPK212RC77U6NIAFNGOG',
		'ttwid',
		'yabs-sid',
		'yandex_login',
		'yandexuid',
		'yashr',
		'ymex',
		'yp',
		'yuidss',
		'zelgavan_ct_fb',
		'zelgavan_ct_ga',
		'zelgavan_ct_ya',
	]
	
	var analytList = [
		'AnalyticsSyncHistory',
		'UserMatchHistory',
		'_fbp',
		'_ga',
		'_ga',
		'_ga_PLBRH8SB4E',
		'_ga_Q8M9JV7P7T',
		'_tt_enable_cookie',
		'_ttp',
		'_ttp',
		'_yasc',
		'_ym_d',
		'_ym_d',
		'_ym_d',
		'_ym_isad',
		'_ym_isad',
		'_ym_uid',
		'_ym_uid',
		'_ym_uid',
		'_ym_visorc',
		'ab_id',
		'roistat_emailtracking_email',
		'roistat_emailtracking_emails',
		'roistat_emailtracking_tracking_email',
		'roistat_first_visit',
		'roistat_visit',
		'zelgavan_ct_ga4_session',
		'zelgavan_ct_roi',
	];
	
	var cookieForSave = [];
	// console.log('start');
	allCookies.forEach(cookie => {
		let coo = cookie.split('=')[0];
		let cookieName = coo.trim();
		if(cookieName){
			if (techList.includes(cookieName)) {
				cookieForSave.push(cookieName)
			}
			
			if(funcCookies > 0){
				if (funcList.includes(cookieName)) {
					cookieForSave.push(cookieName)
				}
			}

			if(analitCookies > 0){
				if (analytList.includes(cookieName)) {
					cookieForSave.push(cookieName)
				}
			}
		}
	})
	// console.log('save');
	// console.log(cookieForSave);
	// console.log('del');
	allCookies.forEach(cookie => {
		let coo = cookie.split('=')[0];
		let cookieName = coo.trim();
		if(cookieName){
			if (!cookieForSave.includes(cookieName)) {
				deleteCookie(cookieName);
				// console.log(cookieName);
			}
		}
	})
}

//
// window.onload = function () {
//     setTimeout(() => {
//             let allCookies = document.cookie.split(';')
//             let arCheckTech = [
//                 'ACCEPT_COOKIES',
//                 'ACCEPT_COOKIES_ANALIT',
//                 'ACCEPT_COOKIES_FUNC',
//             ];
//             var expirydate=new Date();
//             expirydate.setTime( expirydate.getTime()+(1*60*60*24*100) );
//             // setCookie('ACCEPT_COOKIES_FUNC','1',expirydate);
//             if (getCookie('ACCEPT_COOKIES') == '1') {
//                 if (getCookie('ACCEPT_COOKIES_FUNC')) {
//
//                 } else {
//                     allCookies.forEach(cookie => {
//                         let coo = cookie.split('=')[0];
//                         let cooSep = coo.split(' ')[1];
//                         if (arCheckTech.indexOf(cooSep) <= -1) {
//                             deleteCookie(coo);
//                             deleteCookie(cooSep);
//                         }
//                     })
//                 }
//                 if (getCookie('ACCEPT_COOKIES_ANALIT')) {
//
//                 } else {
//                     allCookies.forEach(cookie => {
//                         let coo = cookie.split('=')[0];
//                         let cooSep = coo.split(' ')[1];
//                         if (arCheckTech.indexOf(cooSep) <= -1) {
//                             deleteCookie(coo);
//                             deleteCookie(cooSep);
//                         }
//                     })
//                 }
//             } else {
//
//                 allCookies.forEach(cookie => {
//                     let coo = cookie.split('=')[0];
//                     let cooSep = coo.split(' ')[1];
//                     if (arCheckTech.indexOf(cooSep) <= -1) {
//
//                         deleteCookie(coo);
//                         deleteCookie(cooSep);
//                     }
//                 });
//             }
//         }, 1000
//     )
//
// }

function deleteCookie(name) {
    setCookie(name, "", {
        'max-age': -1
    })
}

function setCookie(name, value, options = {}) {

    options = {
        path: '/',
        ...options
    };

    if (options.expires instanceof Date) {
        options.expires = options.expires.toUTCString();
    }

    if( options.maxAge ) {

    }

    let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);

    for (let optionKey in options) {
        updatedCookie += "; " + optionKey;
        let optionValue = options[optionKey];
        if (optionValue !== true) {
            updatedCookie += "=" + optionValue;
        }
    }

    document.cookie = updatedCookie;
}

function getCookie(name) {
    let matches = document.cookie.match(new RegExp(
        "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
    ));
    return matches ? decodeURIComponent(matches[1]) : undefined;
}

// new cookie popup

const iconArrowL = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-left-fill" viewBox="0 0 16 16"><path d="m3.86 8.753 5.482 4.796c.646.566 1.658.106 1.658-.753V3.204a1 1 0 0 0-1.659-.753l-5.48 4.796a1 1 0 0 0 0 1.506z"></path></svg>';
const iconCog = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="40" height="40" fill="none"><path d="M34.748 22.11c0-.602.2-1.206.2-2.01 0-.804 0-1.407-.2-2.01l4.22-3.417c.403-.402.403-.804.202-1.206l-4.02-7.035c-.201-.2-.603-.402-1.206-.2l-5.026 2.01c-1.005-.805-2.21-1.408-3.417-2.01l-.804-5.227C24.898.402 24.295 0 23.893 0h-8.04c-.402 0-1.005.402-1.005.804l-.804 5.427c-1.206.402-2.21 1.206-3.417 2.01l-4.824-2.01c-.603-.2-1.005 0-1.407.402l-4.02 7.035c-.201.201 0 .804.402 1.206l4.22 3.216c0 .603-.2 1.206-.2 2.01 0 .804 0 1.407.2 2.01l-4.22 3.418c-.402.402-.402.804-.201 1.206l4.02 7.035c.2.2.603.402 1.206.2l5.025-2.01c1.005.805 2.211 1.408 3.417 2.01l.804 5.227c0 .402.402.804 1.005.804h8.04c.402 0 1.005-.402 1.005-.804l.804-5.226c1.206-.603 2.412-1.206 3.417-2.01l5.026 2.01c.402.2 1.005 0 1.206-.402l4.02-7.035c.2-.402.2-1.005-.201-1.206l-4.623-3.217Zm-14.875 5.026c-3.819 0-7.035-3.216-7.035-7.035 0-3.82 3.216-7.036 7.035-7.036 3.82 0 7.035 3.216 7.035 7.036 0 3.819-3.216 7.035-7.035 7.035Z" fill="#000"></path></svg>';


document.addEventListener('click', e => {

    const $target = e.target.closest('.js-class__cookie-params');

    if( $target ) {

        const $parent = $target.closest('.js-class');
        const $main = $parent.querySelector('.cookies_main');
        const $params = $parent.querySelector('.cookies_params');

        if( $parent.classList.contains('params') ) {

            $parent.classList.remove('params');
            $($main).slideDown();
            $($params).slideUp();
            $target.querySelector('svg').remove();
            $target.innerText = 'ÐÐ°ÑÑ‚Ñ€Ð¾Ð¸Ñ‚ÑŒ';
            $target.insertAdjacentHTML('afterbegin', iconCog);

            if($parent.querySelector('.js-class__agreement')) $parent.querySelector('.js-class__agreement').classList.remove('js-class__agreement');

        } else {

            $parent.classList.add('params');
            $($main).slideUp();
            $($params).slideDown();

            $target.querySelector('svg').remove();
            $target.innerText = 'ÐÐ°Ð·Ð°Ð´';
            $target.insertAdjacentHTML('afterbegin', iconArrowL);


        }

    }
});

// end new cookies popup

// events bor cookies

document.addEventListener('click', e => {
    const $target = e.target.closest('[data-tab-cookies]');

    if( $target ) {

        if( $target.classList.contains('active') ) return;

        const id = $target.getAttribute('data-tab');
        const $parent = $target.closest('.cookies__wrapper');

        $parent.querySelector('[data-tab-cookies].active').classList.remove('active');
        $parent.querySelector('[data-wrap].active').classList.remove('active');

        $target.classList.add('active');
        $parent.querySelector(`[data-wrap="${id}"]`).classList.add('active');

    }
});

const $popupCookies = document.querySelector('[data-popup-cookies]');

document.addEventListener('click', e => {
    const $target = e.target.closest('[data-open-cookies-popup]');

    if( $target ) {
        if( !$popupCookies ) return;
        $popupCookies.classList.add('show-modal');
    }
})

document.addEventListener('click', e => {
    const $target = e.target.closest('[data-popup-cookies-close]');

    if( $target ) {
        if( !$popupCookies ) return;
        $popupCookies.classList.remove('show-modal');
    }
})

// events bor cookies

