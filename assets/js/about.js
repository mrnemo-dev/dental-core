/**
 * About page: анимированные цифры + шкала + слайдер команды
 */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ─── АНИМАЦИЯ ЦИФР ───
    const DURATION  = 1500; // мс — сколько длится счёт
    const BAR_DELAY = 200;  // мс — шкала стартует чуть позже

    function animateNumber(el, target, duration) {
        const start   = performance.now();
        const initial = 0;

        function tick(now) {
            const elapsed  = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // ease-out cubic — плавное замедление к концу
            const eased    = 1 - Math.pow(1 - progress, 3);
            const current  = Math.round(initial + (target - initial) * eased);
            el.textContent = current.toLocaleString('ru-RU');

            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = target.toLocaleString('ru-RU');
            }
        }

        requestAnimationFrame(tick);
    }

    function animateStat(stat) {
        if (stat.dataset.animated === '1') return;
        stat.dataset.animated = '1';

        const numberEl = stat.querySelector('.about-stat__number');
        const barEl    = stat.querySelector('.about-stat__bar-fill');
        const target   = parseInt(numberEl?.dataset.target || '0', 10);
        const barPct   = Math.min(100, Math.max(0, parseInt(stat.dataset.bar || '0', 10)));

        // Уважение к prefers-reduced-motion — сразу финал
        if (prefersReducedMotion) {
            if (numberEl) numberEl.textContent = target.toLocaleString('ru-RU');
            if (barEl) barEl.style.width = barPct + '%';
            return;
        }

        if (numberEl) animateNumber(numberEl, target, DURATION);

        if (barEl) {
            setTimeout(() => {
                barEl.style.width = barPct + '%';
            }, BAR_DELAY);
        }
    }

    const stats = document.querySelectorAll('.about-stat');
    if (stats.length) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateStat(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });

            stats.forEach(stat => observer.observe(stat));
        } else {
            // Fallback — анимируем сразу
            stats.forEach(animateStat);
        }
    }

    // ─── СЛАЙДЕР КОМАНДЫ ───
    const teamEl = document.getElementById('aboutTeamSlider');
    if (teamEl && typeof Swiper !== 'undefined') {
        const count = parseInt(teamEl.dataset.count || '0', 10);

        // ≤ 4 врачей — не инициализируем слайдер, покажем сеткой (fallback в CSS)
        if (count > 4) {
            new Swiper(teamEl, {
                slidesPerView: 1.15,
                spaceBetween: 16,
                watchOverflow: true,
                breakpoints: {
                    768: { slidesPerView: 2, spaceBetween: 20 },
                    992: {
                        slidesPerView: 4,
                        spaceBetween: 24,
                        allowTouchMove: true,
                    },
                },
                navigation: {
                    nextEl: '.about-team__next',
                    prevEl: '.about-team__prev',
                },
            });
        }
    }
})();