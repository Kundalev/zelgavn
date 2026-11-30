(() => {
    'use strict';
    const template = document.getElementById('zg-marketing-consent-template');
    if (!(template instanceof HTMLTemplateElement)) return;
    const paths = new Set(['/forms/callback', '/forms/callback_short', '/forms/care']);
    function enhance(form) {
        if (!(form instanceof HTMLFormElement) || !form.matches('._form') || form.querySelector('.zg-marketing-consent')) return;
        let action;
        try { action = new URL(form.getAttribute('action') || '', location.href); } catch (_) { return; }
        if (action.origin !== location.origin || !paths.has(action.pathname.replace(/\/$/, ''))) return;
        const block = template.content.firstElementChild.cloneNode(true);
        const section = form.closest('section');
        if (form.closest('.l-footer') || (section && section.querySelector('.text-white'))) block.classList.add('zg-marketing-consent--dark');
        const anchor = form.querySelector('.b-form__btm, .b-feedback__row, button[type="submit"], button:not([type]), input[type="submit"]');
        if (anchor && anchor.parentElement === form && !form.classList.contains('l-footer__form')) form.insertBefore(block, anchor);
        else form.append(block);
        form.classList.add('zg-marketing-form');
        form.querySelectorAll('.b-form__caption, .zg-marketing-consent-legacy-notice').forEach(caption => {
            if (caption.classList.contains('zg-marketing-consent-legacy-notice') || (caption.textContent.includes('Нажимая') && caption.querySelector('a[href*="usloviya-obrabotki"]'))) caption.hidden = true;
        });
    }
    function scan(root) {
        if (!(root instanceof Element || root instanceof Document)) return;
        if (root instanceof HTMLFormElement) enhance(root);
        root.querySelectorAll('form._form').forEach(enhance);
    }
    scan(document);
    new MutationObserver(records => {
        for (const record of records) for (const node of record.addedNodes) if (node.nodeType === Node.ELEMENT_NODE) scan(node);
    }).observe(document.body, {childList: true, subtree: true});
})();
