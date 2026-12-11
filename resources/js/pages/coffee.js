import { $, $$ } from '../utils/dom';

/* ---------- coffee origin selector (coffee page only) ----------
   Buttons carry data-t="<panel id>"; panels are .panel inside [data-tabs].
   Supports deep links such as /coffee#guji and arrow-key navigation. */
const tabs = $('[data-tabs]');
if (tabs) {
    const btns = $$('[data-t]', tabs), panels = $$('.panel', tabs);

    const pick = function (id, focus) {
        btns.forEach(function (b) {
            const on = b.dataset.t === id;
            b.setAttribute('aria-selected', on);
            b.tabIndex = on ? 0 : -1;
            if (on && focus) b.focus();
        });
        panels.forEach(function (p) { p.classList.toggle('on', p.id === id); });
    };

    btns.forEach(function (b, i) {
        b.addEventListener('click', function () { pick(b.dataset.t); });
        b.addEventListener('keydown', function (e) {
            const step = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
            if (!step) return;
            e.preventDefault();
            pick(btns[(i + step + btns.length) % btns.length].dataset.t, true);
        });
    });

    const fromHash = function () {
        const hh = location.hash.replace('#', '');
        const el = hh && document.getElementById(hh);
        if (el && el.classList.contains('panel')) pick(hh);
    };
    pick(btns[0].dataset.t);
    fromHash();
    window.addEventListener('hashchange', fromHash);
}
