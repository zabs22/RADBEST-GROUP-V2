import { $, $$ } from '../utils/dom';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- photo grid packer ----------
   Places every visible tile absolutely (grid gets .is-packed):
   - a normal tile goes to the shortest column;
   - a .wide tile spans the two neighbouring columns that line up best; the
     shorter column's last tile is stretched (object-fit: cover) to close the
     step, so there are no holes. If no pair is close enough it stays single;
   - finally each column's last tile is stretched a little to give a flush bottom.
   Columns and gap come from the CSS custom properties --cols / --gap. */
const grid = $('.gal-grid');
const packGrid = function () {
    if (!grid) return;
    const cs = getComputedStyle(grid);
    const cols = parseInt(cs.getPropertyValue('--cols'), 10) || 3;
    const gap = parseFloat(cs.getPropertyValue('--gap')) || 18;
    const cw = (grid.clientWidth - gap * (cols - 1)) / cols;
    const hs = new Array(cols).fill(0), last = new Array(cols).fill(null), tails = [], recs = [];
    for (let k = 0; k < cols; k++) tails.push([]);
    const MAX_STRETCH = 0.4;

    $$('figure', grid).forEach(function (f) {
        if (f.classList.contains('hide')) return;
        const im = $('img', f), ratio = (+im.getAttribute('height') || 3) / (+im.getAttribute('width') || 4);

        if (f.classList.contains('wide') && cols > 2) {
            let best = -1, bestTop = Infinity;
            for (let c = 0; c < cols - 1; c++) {
                const lo = hs[c] <= hs[c + 1] ? c : c + 1, diff = Math.abs(hs[c] - hs[c + 1]), top = Math.max(hs[c], hs[c + 1]);
                const ok = diff < 1 || (last[lo] && !last[lo].wide && diff <= last[lo].h * MAX_STRETCH);
                if (ok && top < bestTop) { best = c; bestTop = top; }
            }
            if (best >= 0) {
                const c = best, lo = hs[c] <= hs[c + 1] ? c : c + 1, diff = Math.abs(hs[c] - hs[c + 1]);
                if (diff >= 1) { last[lo].h += diff; hs[lo] += diff; }
                const w = cw * 2 + gap, rec = { f: f, x: c * (cw + gap), y: bestTop, w: w, h: w * ratio, wide: true };
                hs[c] = hs[c + 1] = bestTop + rec.h + gap;
                last[c] = last[c + 1] = rec;
                tails[c] = []; tails[c + 1] = [];
                recs.push(rec);
                return;
            }
        }

        let c = 0;
        for (let k = 1; k < cols; k++) if (hs[k] < hs[c] - 0.5) c = k;
        const rec = { f: f, x: c * (cw + gap), y: hs[c], w: cw, h: cw * ratio, wide: false };
        hs[c] += rec.h + gap;
        last[c] = rec;
        tails[c].push(rec);
        recs.push(rec);
    });

    // Flush bottom: share each column's shortfall among its last single tiles
    // (each grows by at most 30%), pushing the tiles below them down.
    const bottom = Math.max.apply(null, hs);
    tails.forEach(function (tail, c) {
        let d = bottom - hs[c];
        if (d < 1 || !tail.length) return;
        const extra = new Array(tail.length).fill(0);
        for (let i = tail.length - 1; i >= 0 && d > 0.5; i--) {
            extra[i] = Math.min(d, tail[i].h * 0.3);
            d -= extra[i];
        }
        let shift = 0;
        tail.forEach(function (r, i) { r.y += shift; r.h += extra[i]; shift += extra[i]; });
        hs[c] += shift;
    });

    recs.forEach(function (r) {
        r.f.style.left = r.x.toFixed(1) + 'px';
        r.f.style.top = r.y.toFixed(1) + 'px';
        r.f.style.width = r.w.toFixed(1) + 'px';
        r.f.style.height = r.h.toFixed(1) + 'px';
    });
    grid.style.height = Math.max(0, Math.max.apply(null, hs) - gap).toFixed(1) + 'px';
    grid.classList.add('is-packed');
};
if (grid) {
    let pending = 0;
    window.addEventListener('resize', function () {
        cancelAnimationFrame(pending);
        pending = requestAnimationFrame(packGrid);
    });
    window.addEventListener('load', packGrid);
    packGrid();
}

/* ---------- gallery filters ----------
   Tabs toggle .hide on the grid's figures, update the "Showing N" count, slide
   the gold indicator (.gf-ind) under the selected tab and mirror the category
   in the URL hash (#coffee, #trading, #manufacturing) so links such as
   /gallery#coffee open pre-filtered, then re-pack the grid. */
const filters = $('.filters');
if (filters) {
    const figs = $$('.gal-grid figure'), count = $('.gal-count b'), tabs = $$('.tab', filters), ind = $('.gf-ind', filters);

    const moveIndicator = function () {
        const t = $('.tab[aria-selected="true"]', filters);
        if (!t || !ind) return;
        ind.style.width = t.offsetWidth + 'px';
        ind.style.transform = 'translateX(' + t.offsetLeft + 'px)';
        // keep the selected tab in view when the bar scrolls sideways (small screens)
        if (filters.scrollWidth > filters.clientWidth) {
            filters.scrollTo({ left: t.offsetLeft - (filters.clientWidth - t.offsetWidth) / 2, behavior: reduceMotion ? 'auto' : 'smooth' });
        }
    };

    const apply = function (cat) {
        let n = 0;
        figs.forEach(function (f) {
            const ok = cat === 'all' || f.dataset.cat === cat;
            f.classList.toggle('hide', !ok);
            if (ok) { n++; f.style.animation = 'none'; void f.offsetWidth; f.style.animation = ''; }
        });
        if (count) count.textContent = n;
        tabs.forEach(function (t) { t.setAttribute('aria-selected', t.dataset.cat === cat); });
        packGrid();
        moveIndicator();
    };

    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            apply(t.dataset.cat);
            history.replaceState(null, '', t.dataset.cat === 'all' ? location.pathname : '#' + t.dataset.cat);
        });
    });

    // Chapter cards: filter, then bring the collection into view
    $$('[data-chapter]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            const tab = $('.tab[data-cat="' + a.dataset.chapter + '"]', filters);
            if (!tab) return;
            e.preventDefault();
            tab.click();
            $('#photos').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        });
    });

    const galHash = function () {
        const h = location.hash.replace('#', '');
        if (h && $('.tab[data-cat="' + h + '"]', filters)) {
            apply(h);
            $('#photos').scrollIntoView({ block: 'start' });
        }
    };
    galHash();
    window.addEventListener('hashchange', galHash);
    window.addEventListener('resize', moveIndicator);
    window.addEventListener('load', moveIndicator);
    if (document.fonts) document.fonts.ready.then(moveIndicator);
    moveIndicator();
}

/* ---------- hero: 3D carousel ring ----------
   Turns slowly on its own; drag (mouse or touch) to spin it with momentum.
   Only animates while the hero is on screen. */
const stage = $('.gh-stage');
const ring = stage && $('.gh-ring', stage);
if (ring) {
    const cruise = reduceMotion ? 0 : -0.07;
    let rot = 0, vel = cruise, drag = null, visible = true, raf = 0;

    const tick = function () {
        if (!drag) { vel += (cruise - vel) * 0.025; rot += vel; }
        ring.style.setProperty('--rot', rot.toFixed(2) + 'deg');
        raf = visible && (drag || Math.abs(vel) > 0.001) ? requestAnimationFrame(tick) : 0;
    };
    const start = function () { if (!raf) raf = requestAnimationFrame(tick); };

    stage.addEventListener('pointerdown', function (e) {
        drag = { x: e.clientX, y: e.clientY, id: e.pointerId, moved: false };
        stage.classList.add('dragging');
        start();
    });
    stage.addEventListener('pointermove', function (e) {
        if (!drag || e.pointerId !== drag.id) return;
        const dx = e.clientX - drag.x;
        // on touch, let vertical scrolling win until the gesture is clearly sideways
        if (!drag.moved && Math.abs(dx) < 6) return;
        if (!drag.moved) { drag.moved = true; stage.setPointerCapture(e.pointerId); }
        drag.x = e.clientX;
        vel = dx * 0.32;
        rot += vel;
    });
    const end = function () {
        if (!drag) return;
        drag = null;
        stage.classList.remove('dragging');
        start();
    };
    stage.addEventListener('pointerup', end);
    stage.addEventListener('pointercancel', end);
    stage.addEventListener('lostpointercapture', end);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            visible = entries[0].isIntersecting;
            if (visible) start();
        }).observe(stage);
    }
    start();
}

/* ---------- grid tiles: soft 3D tilt + glare following the pointer ---------- */
if (!reduceMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    $$('[data-tilt]').forEach(function (f) {
        const inner = f.firstElementChild;
        f.addEventListener('pointermove', function (e) {
            const r = f.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
            inner.style.setProperty('--ry', ((x - 0.5) * 8).toFixed(2) + 'deg');
            inner.style.setProperty('--rx', ((0.5 - y) * 8).toFixed(2) + 'deg');
            inner.style.setProperty('--gx', (x * 100).toFixed(1) + '%');
            inner.style.setProperty('--gy', (y * 100).toFixed(1) + '%');
        });
        f.addEventListener('pointerleave', function () {
            inner.style.setProperty('--rx', '0deg');
            inner.style.setProperty('--ry', '0deg');
        });
    });
}
