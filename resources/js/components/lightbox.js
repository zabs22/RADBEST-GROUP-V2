import { $, $$ } from '../utils/dom';

/* ---------- lightbox (any container with [data-lightbox]) ----------
   Figures carrying .hide (gallery filters) are skipped when paging.
   Caption: the figure's <figcaption><b> (or the whole figcaption, or the alt);
   small label above it: the figure's data-label. Keys ← → Esc, swipe on touch. */
export function initLightbox() {
    const groups = $$('[data-lightbox]');
    if (!groups.length) return;

    const lb = document.createElement('div');
    lb.className = 'lightbox';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.setAttribute('aria-label', 'Photo viewer');
    lb.innerHTML = '<div class="lb-count" aria-live="polite"></div><button class="lb-x" aria-label="Close">✕</button><button class="lb-p" aria-label="Previous">←</button><img alt=""><button class="lb-n" aria-label="Next">→</button><div class="lb-cap"><small></small><span></span></div>';
    document.body.appendChild(lb);

    const lbi = $('img', lb), capLabel = $('.lb-cap small', lb), capText = $('.lb-cap span', lb), counter = $('.lb-count', lb);
    let list = [], idx = 0, opener = null;

    const pad = function (n) { return String(n).padStart(2, '0'); };
    const show = function (n) {
        idx = (n + list.length) % list.length;
        const f = list[idx], im = $('img', f), c = $('figcaption b', f) || $('figcaption', f);
        lbi.classList.add('swap');
        const src = im.getAttribute('data-full') || im.src;
        const done = function () { lbi.classList.remove('swap'); };
        setTimeout(function () {
            lbi.onload = done;
            lbi.onerror = done;
            lbi.src = src;
            lbi.alt = im.alt;
            if (lbi.complete) done();
        }, lb.classList.contains('open') ? 180 : 0);
        capLabel.textContent = f.dataset.label || '';
        capText.textContent = c ? c.textContent.replace(/\s+/g, ' ').trim() : im.alt;
        counter.textContent = pad(idx + 1) + ' / ' + pad(list.length);
        if (!lb.classList.contains('open')) {
            lb.classList.add('open');
            document.documentElement.classList.add('lb-lock');
            $('.lb-x', lb).focus({ preventScroll: true });
        }
    };
    const close = function () {
        lb.classList.remove('open');
        document.documentElement.classList.remove('lb-lock');
        if (opener) opener.focus({ preventScroll: true });
    };

    groups.forEach(function (g) {
        $$('figure', g).forEach(function (f) {
            f.tabIndex = 0;
            const open = function () {
                opener = f;
                list = $$('figure', g).filter(function (x) { return !x.classList.contains('hide'); });
                show(list.indexOf(f));
            };
            f.addEventListener('click', open);
            f.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
            });
        });
    });

    $('.lb-x', lb).onclick = close;
    $('.lb-p', lb).onclick = function (e) { e.stopPropagation(); show(idx - 1); };
    $('.lb-n', lb).onclick = function (e) { e.stopPropagation(); show(idx + 1); };
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    window.addEventListener('keydown', function (e) {
        if (!lb.classList.contains('open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(idx - 1);
        if (e.key === 'ArrowRight') show(idx + 1);
    });

    // swipe left / right on touch screens
    let sx = null, sy = 0;
    lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
        if (sx === null) return;
        const dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) show(idx + (dx < 0 ? 1 : -1));
        sx = null;
    });
}
