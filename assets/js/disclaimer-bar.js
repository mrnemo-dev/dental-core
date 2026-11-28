/**
 * Дисклеймер-бар — компенсация padding-bottom на десктопе.
 *
 * Если бар fixed — он перекрывает нижний контент. JS измеряет его высоту
 * и ставит padding-bottom на body. При resize — пересчитывает.
 * На мобиле (≤ 768px) бар static — padding не нужен.
 */
(function () {
    const bar = document.getElementById('disclaimerBar');
    if (!bar) return;

    const BREAKPOINT = 768;

    function updatePadding() {
        if (window.innerWidth > BREAKPOINT) {
            const height = bar.offsetHeight;
            document.body.style.paddingBottom = height + 'px';
        } else {
            document.body.style.paddingBottom = '';
        }
    }

    // Первый расчёт — после загрузки шрифтов (чтобы высота была точной)
    if (document.readyState === 'complete') {
        updatePadding();
    } else {
        window.addEventListener('load', updatePadding);
    }

    // Пересчёт при resize (с дебаунсом)
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(updatePadding, 100);
    });
})();