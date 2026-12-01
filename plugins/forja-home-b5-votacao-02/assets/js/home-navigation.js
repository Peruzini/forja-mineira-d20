/* HOME-11D: one Home controller, installed before first paint. */
(function () {
    'use strict';
    const html = document.documentElement;
    if (html.classList.contains('fv2-nav-ready') || typeof window.matchMedia !== 'function') return;
    const mq = window.matchMedia('(max-width:900px)');
    const elements = () => ({
        menu: document.querySelector('.site-header .menu-toggle'),
        nav: document.querySelector('#menu-principal')
    });
    let initialized = false;
    function setNav(open, restoreFocus = false) {
        const {menu, nav} = elements();
        if (!menu || !nav) return false;
        const mobile = mq.matches;
        nav.hidden = mobile && !open;
        menu.setAttribute('aria-expanded', String(!mobile || open));
        nav.classList.toggle('is-open', mobile && open);
        menu.textContent = mobile && open ? 'Fechar' : 'Menu';
        if (restoreFocus && mobile) menu.focus({preventScroll:true});
        initialized = true;
        return true;
    }
    function init() {
        if (!initialized) setNav(false);
        const main = document.querySelector('#conteudo');
        if (main) main.tabIndex = -1;
    }
    document.addEventListener('click', event => {
        const target = event.target;
        if (!target || typeof target.closest !== 'function') return;
        const {menu, nav} = elements();
        if (menu && nav && target.closest('.site-header .menu-toggle') === menu && mq.matches) {
            event.preventDefault();
            setNav(menu.getAttribute('aria-expanded') !== 'true');
            return;
        }
        if (nav && nav.contains(target) && target.closest('a') && mq.matches) {
            setNav(false, true);
            return;
        }
        if (target.closest('.skip-link')) {
            const main = document.querySelector('#conteudo');
            if (main) {
                main.tabIndex = -1;
                main.focus({preventScroll:true});
                main.scrollIntoView({block:'start'});
            }
        }
    });
    document.addEventListener('keydown', event => {
        const {menu, nav} = elements();
        if (event.key === 'Escape' && mq.matches && menu && nav && menu.getAttribute('aria-expanded') === 'true') {
            setNav(false, true);
        }
    });
    const resize = () => {
        const {nav} = elements();
        setNav(false, !!nav && nav.contains(document.activeElement));
    };
    if (typeof mq.addEventListener === 'function') mq.addEventListener('change', resize);
    else if (typeof mq.addListener === 'function') mq.addListener(resize);
    else return;
    // Register behavior first; CSS may now hide the initial mobile menu safely.
    html.classList.add('js', 'fv2-nav-ready');
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true});
    else init();
})();
