import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;
Alpine.start();

// Crisp scroll-reveal animation for cards & sections (mobile & desktop)
document.addEventListener('DOMContentLoaded', () => {
    if (!('IntersectionObserver' in window)) return;

    const targets = document.querySelectorAll('main section, main article, main a.group');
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
        { threshold: 0.06, rootMargin: '0px 0px -16px 0px' }
    );

    targets.forEach((el, idx) => {
        if (el.closest('[x-show]') || el.closest('.kta-perspective') || el.classList.contains('hero-animated-bg')) {
            return;
        }
        el.classList.add('reveal-item');
        el.style.transitionDelay = `${Math.min((idx % 4) * 70, 210)}ms`;

        const rect = el.getBoundingClientRect();
        if (rect.top < vh * 0.95) {
            requestAnimationFrame(() => el.classList.add('is-visible'));
        } else {
            observer.observe(el);
        }
    });
});
