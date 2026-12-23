import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;
Alpine.start();

// Lightweight scroll-reveal animation (great for mobile touch scrolling)
document.addEventListener('DOMContentLoaded', () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!('IntersectionObserver' in window)) return;

    const targets = document.querySelectorAll('main section, main article');
    const vh = window.innerHeight || document.documentElement.clientHeight;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );

    targets.forEach((el, idx) => {
        // Don't hide hero/first section or elements inside Alpine modals/sliders
        if (el.closest('[x-show]') || el.closest('.kta-perspective')) return;
        const rect = el.getBoundingClientRect();
        if (rect.top < vh * 0.92) return;

        el.classList.add('reveal-item');
        el.style.transitionDelay = `${Math.min((idx % 4) * 55, 165)}ms`;
        observer.observe(el);
    });
});
