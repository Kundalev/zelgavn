let openModal;
let openCookies;
let closeModal;
let funcCookies = true;
let analitCookies = true;

$(document).ready(function () {
    closeModal = function (modal) {
        modal.classList.remove("show-modal");
        let opened = document.querySelector(".show-modal");
        if (!opened) {
            document.querySelector("body").style = "";
        }
        setTimeout(() => {
                modal.style.display = "none";
            }, 10
        )
    }

    openModal = function (modal) {
        modal.style.display = "flex";
        setTimeout(() => {
                modal.classList.add("show-modal");
            }, 10
        )
    }

    let div = document.createElement('div');
    div.style.overflowY = 'scroll';
    div.style.width = '50px';
    div.style.height = '50px';
    document.body.append(div);
    let scrollWidth = div.offsetWidth - div.clientWidth;
    div.remove();

    let chCoo = getCookie('ACCEPT_COOKIES');
    let cookiesStart = document.querySelector(".cookies-start");
    if (cookiesStart && !chCoo && !sessionStorage['decl']) {
        openModal(cookiesStart);
        document.querySelector("body").style.overflow = "hidden";
        document.querySelector("body").style.height = "100vw";
        document.querySelector("body").style.paddingRight = scrollWidth + "px";
    }

    let cookiesSet = document.querySelectorAll(".js-close-cookies");
    if (cookiesSet.length) {
        cookiesSet.forEach(btn => {

           btn.onclick = (e) => {
                e.preventDefault();
                setCookie('ACCEPT_COOKIES', 'Y', {expires: 30000000, path: '/'});
                if (funcCookies === true) {
                    setCookie('ACCEPT_COOKIES_FUNC', 'Y', {expires: 30000000, path: '/'});
                }else{
                    deleteCookie('ACCEPT_COOKIES_FUNC');
                }
                if (analitCookies === true) {
                    setCookie('ACCEPT_COOKIES_ANALIT', 'Y', {expires: 30000000, path: '/'});
                }else{
                    deleteCookie('ACCEPT_COOKIES_ANALIT');
                }
               closeModal(cookiesStart);
               closeModal(cookiesModal);
            }
        })
    }

    let startBtnIgnore = document.querySelector(".js-ignore-cookies");
    if (startBtnIgnore) {
        startBtnIgnore.onclick = (e) => {
            sessionStorage['decl'] = '1';
            closeModal(cookiesStart);
        }
    }


    let cookiesModal = document.querySelector(".cookies");
    if (cookiesModal) {
        cookiesModal.onclick = (e) => {
            let _target = e.target;
            if (_target.classList.contains("show-modal")) {
                closeModal(cookiesModal);
            }
        }
    }

    let closeBtn = document.querySelector(".cookies-close");
    if (closeBtn) {
        closeBtn.onclick = (e) => {
            e.preventDefault();
            closeModal(cookiesModal);
        }
    }


    openCookies = function () {
        event.preventDefault();
        openModal(cookiesModal);
        document.querySelector("body").style.overflow = "hidden";
        document.querySelector("body").style.height = "100vw";
        document.querySelector("body").style.paddingRight = scrollWidth + "px";
    }

    // let closeCookiesSet = document.querySelector(".cookies");
    // if (closeCookiesSet) {
    //     closeCookiesSet.onclick = (e) => {
    //         e.preventDefault();
    //         closeModal(cookiesModal);
    //     }
    // }

    let coockiesInp = document.querySelectorAll(".cookies__check_inp");
    if (coockiesInp.length) {
        coockiesInp.forEach(inp => {
            let parent = inp.closest(".cookies__check-wrap");
            let notif = parent.querySelector(".cookies__notification");
            let attr = inp.getAttribute("data-type");
            if(getCookie('ACCEPT_COOKIES') === 'Y'){
                if (attr === "analit-cookies") {
                    if(getCookie('ACCEPT_COOKIES_ANALIT') === 'Y'){
                        inp.checked = true;
                    }else{
                        inp.checked = false;
                    }
                } else if (attr === "func-cookies") {
                    if(getCookie('ACCEPT_COOKIES_FUNC') === 'Y'){
                        inp.checked = true;
                    }else{
                        inp.checked = false;
                    }
                }
            }


            inp.onchange = (e) => {
                if (inp.checked) {
                    notif.classList.add("hide");
                    if (attr === "analit-cookies") {
                        analitCookies = true;
                    } else if (attr === "func-cookies") {
                        funcCookies = true;
                    }
                } else {
                    notif.classList.remove("hide");
                    if (attr === "analit-cookies") {
                        analitCookies = false;
                    } else if (attr === "func-cookies") {
                        funcCookies = false;
                    }
                }
            }
        });
    }
})

window.onload = function () {
    setTimeout(() => {
            let allCookies = document.cookie.split(';')
            let arCheckTech = [
                'ACCEPT_COOKIES',
                'ACCEPT_COOKIES_ANALIT',
                'ACCEPT_COOKIES_FUNC',
            ];
            var expirydate=new Date();
            expirydate.setTime( expirydate.getTime()+(1*60*60*24*100) );
            // setCookie('ACCEPT_COOKIES_FUNC','Y',expirydate);
            if (getCookie('ACCEPT_COOKIES') == 'Y') {
                if (getCookie('ACCEPT_COOKIES_FUNC')) {

                } else {
                    allCookies.forEach(cookie => {
                        let coo = cookie.split('=')[0];
                        let cooSep = coo.split(' ')[1];
                        if (arCheckTech.indexOf(cooSep) <= -1) {
                            deleteCookie(coo);
                            deleteCookie(cooSep);
                        }
                    })
                }
                if (getCookie('ACCEPT_COOKIES_ANALIT')) {

                } else {
                    allCookies.forEach(cookie => {
                        let coo = cookie.split('=')[0];
                        let cooSep = coo.split(' ')[1];
                        if (arCheckTech.indexOf(cooSep) <= -1) {
                            deleteCookie(coo);
                            deleteCookie(cooSep);
                        }
                    })
                }
            } else {

                allCookies.forEach(cookie => {
                    let coo = cookie.split('=')[0];
                    let cooSep = coo.split(' ')[1];
                    if (arCheckTech.indexOf(cooSep) <= -1) {

                        deleteCookie(coo);
                        deleteCookie(cooSep);
                    }
                });
            }
        }, 1000
    )
}

function deleteCookie(name) {
    setCookie(name, "", {
        'max-age': -1
    })
}

function setCookie(name, value, options = {}) {

    options = {
        path: '/',
        // при необходимости добавьте другие значения по умолчанию
        ...options
    };

    if (options.expires instanceof Date) {
        options.expires = options.expires.toUTCString();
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
