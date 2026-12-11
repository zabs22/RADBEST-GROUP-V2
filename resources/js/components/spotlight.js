/* ---------- spotlight cards: any element with [data-spotlight] ----------
   Writes the pointer position inside the card to --x / --y so CSS can draw a
   glow (and a lit border) that follows the cursor. */
export function initSpotlight() {
    const cards = document.querySelectorAll('[data-spotlight]');
    if (!cards.length || !window.matchMedia('(hover: hover)').matches) return;

    cards.forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            card.style.setProperty('--x', `${e.clientX - r.left}px`);
            card.style.setProperty('--y', `${e.clientY - r.top}px`);
        });
    });
}
