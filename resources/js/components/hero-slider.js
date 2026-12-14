/* =====================================================================
   Home hero - 3D luxury sector showcase (resources/js/components/hero-slider.js)
   Markup: resources/views/pages/home.blade.php (.hero-lux)

   - Copy slides, backgrounds, ghost numerals and tabs all follow one index.
   - The 3D cards get data-pos 0 (front) / 1 / 2 (behind); the card that
     leaves the front flies round the back (.is-out), and going backwards the
     card coming forward flies in from the left (.is-in).
   - Pointer position is eased into --mx / --my for tilt and parallax.
   - Auto-advances every DURATION ms; pauses while the cards or copy are hovered
     or focused, and while the tab is hidden, then resumes with exactly the time
     that was left. The tab progress bar (CSS, --hl-dur) is restarted together
     with the timer, so the bar and the slide change always agree, also on a
     slow first load where the script starts after the page has painted.
   ===================================================================== */
const DURATION = 3000; // every division stays up for 3s; the change itself takes well under a second

export function initHeroSlider() {
    const root = document.querySelector('[data-hero-slider]');
    if (!root) return;

    const slides = Array.from(root.querySelectorAll('[data-slide]'));
    const n = slides.length;
    if (n < 2) return;

    const bgs = Array.from(root.querySelectorAll('[data-hero-bg]'));
    const ghosts = Array.from(root.querySelectorAll('[data-hero-ghost]'));
    const cards = Array.from(root.querySelectorAll('[data-hero-card]'));
    const tabs = Array.from(root.querySelectorAll('[data-slide-dot]'));
    const prevBtn = root.querySelector('[data-slide-prev]');
    const nextBtn = root.querySelector('[data-slide-next]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    root.style.setProperty('--hl-dur', `${DURATION}ms`);
    root.querySelectorAll('[data-split]').forEach(splitWords);

    let cur = 0;
    let timer = 0;
    let startedAt = 0;
    let remaining = DURATION;
    const holds = new Set(); // reasons the autoplay is paused

    const mark = (list, i) => list.forEach((el, k) => el.classList.toggle('is-active', k === i));

    function go(target, dir) {
        const next = ((target % n) + n) % n;
        if (next === cur) return;
        if (dir === undefined) dir = next === (cur + 1) % n ? 1 : -1;

        slides.forEach((s, k) => {
            const on = k === next;
            s.classList.toggle('is-active', on);
            s.setAttribute('aria-hidden', on ? 'false' : 'true');
            s.inert = !on;
        });
        tabs.forEach((t, k) => {
            t.classList.toggle('is-active', k === next);
            t.setAttribute('aria-selected', k === next ? 'true' : 'false');
        });
        root.dataset.theme = slides[next].dataset.theme || root.dataset.theme;
        mark(bgs, next);
        mark(ghosts, next);

        cards.forEach((c, k) => {
            const was = (k - cur + n) % n;
            const pos = (k - next + n) % n;
            c.classList.remove('is-out', 'is-in');
            c.dataset.pos = String(pos);
            if (reduceMotion) return;
            void c.offsetWidth; // restart the keyframes if the class was just removed
            if (dir === 1 && was === 0 && pos === n - 1) c.classList.add('is-out');
            if (dir === -1 && was === n - 1 && pos === 0) c.classList.add('is-in');
        });

        cur = next;
        remaining = DURATION;
        if (holds.size) clearTimeout(timer);
        else schedule(DURATION);
    }

    function schedule(ms) {
        clearTimeout(timer);
        startedAt = performance.now();
        remaining = ms;
        timer = window.setTimeout(() => go(cur + 1, 1), ms);
    }

    function hold(reason) {
        if (holds.has(reason)) return;
        if (!holds.size) {
            clearTimeout(timer);
            remaining = Math.max(0, remaining - (performance.now() - startedAt));
            root.classList.add('is-paused');
        }
        holds.add(reason);
    }

    function release(reason) {
        if (!holds.delete(reason) || holds.size) return;
        root.classList.remove('is-paused');
        schedule(remaining);
    }

    cards.forEach((c, k) => c.addEventListener('click', () => {
        const pos = (k - cur + n) % n;
        if (pos !== 0) go(k, pos === 1 ? 1 : -1);
    }));
    tabs.forEach((t, k) => t.addEventListener('click', () => go(k)));
    if (nextBtn) nextBtn.addEventListener('click', () => go(cur + 1, 1));
    if (prevBtn) prevBtn.addEventListener('click', () => go(cur - 1, -1));

    root.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') { e.preventDefault(); go(cur + 1, 1); }
        if (e.key === 'ArrowLeft') { e.preventDefault(); go(cur - 1, -1); }
    });

    // Pause while the visitor is reading or looking at the cards - not for the
    // whole full-screen hero, or the slider would never move on a desktop.
    root.querySelectorAll('.hl-copy, .hl-stage').forEach((area) => {
        area.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') hold('hover'); });
        area.addEventListener('pointerleave', () => release('hover'));
    });
    root.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) hold('focus'); });
    root.addEventListener('focusout', (e) => { if (!root.contains(e.relatedTarget)) release('focus'); });
    document.addEventListener('visibilitychange', () => (document.hidden ? hold('hidden') : release('hidden')));

    if (!reduceMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) initTilt(root);

    // Initial state: the markup already shows slide 0; replay its entrance.
    slides.forEach((s, k) => { if (k !== 0) s.inert = true; });
    // The first tab's bar started when the page painted; restart it now so it
    // runs on the same clock as the timer scheduled below.
    if (tabs[0]) {
        tabs[0].classList.remove('is-active');
        void tabs[0].offsetWidth;
        tabs[0].classList.add('is-active');
    }
    if (!reduceMotion) {
        slides[0].classList.remove('is-active');
        bgs[0]?.classList.remove('is-active');
        requestAnimationFrame(() => requestAnimationFrame(() => {
            slides[0].classList.add('is-active');
            bgs[0]?.classList.add('is-active');
        }));
    }
    schedule(DURATION);
}

/* Eased pointer tracking → --mx / --my in the range -0.5 … 0.5 */
function initTilt(root) {
    let tx = 0, ty = 0, x = 0, y = 0, raf = 0;

    const tick = () => {
        x += (tx - x) * 0.07;
        y += (ty - y) * 0.07;
        root.style.setProperty('--mx', x.toFixed(4));
        root.style.setProperty('--my', y.toFixed(4));
        raf = Math.abs(tx - x) + Math.abs(ty - y) > 0.0008 ? requestAnimationFrame(tick) : 0;
    };
    const kick = () => { if (!raf) raf = requestAnimationFrame(tick); };

    root.addEventListener('pointermove', (e) => {
        const r = root.getBoundingClientRect();
        tx = (e.clientX - r.left) / r.width - 0.5;
        ty = (e.clientY - r.top) / r.height - 0.5;
        kick();
    });
    root.addEventListener('pointerleave', () => { tx = 0; ty = 0; kick(); });
}

/* Wrap every word in <span class="w"><span class="wi" style="--i:n">…</span></span>
   so titles can rise word-by-word out of a mask. Nested markup (.serif) is kept. */
function splitWords(el) {
    let i = 0;
    const walk = (node) => {
        Array.from(node.childNodes).forEach((child) => {
            if (child.nodeType === Node.ELEMENT_NODE) { walk(child); return; }
            if (child.nodeType !== Node.TEXT_NODE) return;
            const frag = document.createDocumentFragment();
            child.textContent.split(/(\s+)/).forEach((part) => {
                if (!part) return;
                if (/^\s+$/.test(part)) { frag.append(' '); return; }
                const w = document.createElement('span');
                const wi = document.createElement('span');
                w.className = 'w';
                wi.className = 'wi';
                wi.style.setProperty('--i', String(i++));
                wi.textContent = part;
                w.append(wi);
                frag.append(w);
            });
            child.replaceWith(frag);
        });
    };
    walk(el);
    el.setAttribute('aria-label', el.textContent.replace(/\s+/g, ' ').trim());
}
