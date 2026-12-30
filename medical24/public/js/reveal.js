// Type filter for the medicine cards.
(() => {
    const bar = document.querySelector('.filters');
    if (!bar) return;
    bar.hidden = false;
    bar.addEventListener('click', (event) => {
        const chosen = event.target.closest('[data-filter]');
        if (!chosen) return;
        bar.querySelectorAll('[data-filter]').forEach((b) => b.setAttribute('aria-pressed', b === chosen));
        document.querySelectorAll('.med').forEach((card) => {
            card.hidden = chosen.dataset.filter !== 'all' && card.dataset.type !== chosen.dataset.filter;
        });
    });
})();

// Fade cards in as they scroll into view. Without this script everything is simply visible.
(() => {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach((entry, i) => {
            entry.target.style.animationDelay = `${i * 70}ms`;
            entry.target.classList.replace('waiting', 'shown');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.1 });

    // Count the headline numbers up from zero.
    document.querySelectorAll('[data-count]').forEach((element) => {
        const target = Number(element.dataset.count);
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / 1200, 1);
            element.textContent = Math.round(target * progress);
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });

    document.querySelectorAll('.reveal, main > form, main > h1, .poster, .licences li, .details > div, .card h2, footer .cols > div').forEach((element) => {
        element.classList.add('waiting');
        observer.observe(element);
    });
})();

// Rest the moving pictures while they are off screen, which saves phone battery.
(() => {
    if (!('IntersectionObserver' in window)) return;
    const watch = new IntersectionObserver((entries) => {
        entries.forEach((entry) => entry.target.classList.toggle('still', !entry.isIntersecting));
    });
    document.querySelectorAll('.hero, .strip, .foot, .scene, .cover').forEach((element) => watch.observe(element));
})();
