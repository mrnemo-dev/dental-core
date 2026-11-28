(function() {
    const container = document.getElementById('stickySocials');
    if (!container) return;

    const trigger = document.getElementById('stickySocialsTrigger');
    const closeBtn = document.getElementById('stickySocialsClose');

    // --- открытие/закрытие ---
    if (trigger && closeBtn) {
        const toggle = () => container.classList.toggle('is-open');
        trigger.addEventListener('click', toggle);
        closeBtn.addEventListener('click', toggle);
    }

    // --- цикл иконок в триггере ---
    if (!trigger) return;
    const icons = trigger.querySelectorAll('.sticky-socials__trigger-icon');
    if (icons.length < 2) return; // одна иконка — не крутим

    // СКОРОСТЬ ЦИКЛА (мс). Меняй только это число.
    const SLOT = 2000;
    trigger.style.setProperty('--slot', SLOT + 'ms');

    // уважаем настройку "меньше движения"
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        icons[0].classList.add('is-active');
        return;
    }

    let idx = 0;
    icons[0].classList.add('is-active');

    setInterval(() => {
        idx = (idx + 1) % icons.length;
        const el = icons[idx];
        // сброс и рестарт анимации
        el.classList.remove('is-active');
        void el.offsetWidth;
        el.classList.add('is-active');
    }, SLOT);

        // --- кнопка "наверх" ---
    if (scrollTopBtn) {
        const SCROLL_THRESHOLD = 400; // порог появления (после Hero)

        const onScroll = () => {
            if (window.scrollY > SCROLL_THRESHOLD) {
                scrollTopBtn.classList.add('is-visible');
            } else {
                scrollTopBtn.classList.remove('is-visible');
            }
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll(); // проверка при загрузке

        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();