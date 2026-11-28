/**
 * 1. Схлопывание хедера при скролле (вертикальное уменьшение)
 */
(function() {
    const header = document.getElementById('siteHeader');
    if (!header) return;

    const SHRINK_AT = 120;
    const GROW_AT = 40;
    let isShrunk = false;

    const onScroll = () => {
        const y = window.scrollY;

        if (!isShrunk && y > SHRINK_AT) {
            header.classList.add('is-shrunk');
            isShrunk = true;
        } else if (isShrunk && y < GROW_AT) {
            header.classList.remove('is-shrunk');
            isShrunk = false;
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

/**
 * 2. Сворачивание меню в "..." при нехватке места (горизонтальное)
 */
(function() {
    const header = document.getElementById('siteHeader');
    if (!header) return;

    const topNav = header.querySelector('.site-header__top-nav');
    const mainNav = header.querySelector('.site-header__main-nav');
    if (!topNav || !mainNav) return;

    const topMenu = topNav.querySelector('.site-header__top-menu');
    const mainMenu = mainNav.querySelector('.site-header__main-menu');
    const topMore = topNav.querySelector('.site-header__more');
    const mainMore = mainNav.querySelector('.site-header__more');
    const topDropdown = topMore?.querySelector('.site-header__more-dropdown');
    const mainDropdown = mainMore?.querySelector('.site-header__more-dropdown');

    if (!topMenu || !mainMenu || !topMore || !mainMore) return;

    const originalTopItems = Array.from(topMenu.querySelectorAll('li'));
    const originalMainItems = Array.from(mainMenu.querySelectorAll('li'));

    let rafId;

    function handleResize() {
        cancelAnimationFrame(rafId);
        rafId = requestAnimationFrame(() => {
            if (window.innerWidth <= 768) {
                restoreMenu(topMenu, originalTopItems, topMore, topDropdown);
                restoreMenu(mainMenu, originalMainItems, mainMore, mainDropdown);
                return;
            }

            collapseMenu(topMenu, originalTopItems, topMore, topDropdown);
            collapseMenu(mainMenu, originalMainItems, mainMore, mainDropdown);
        });
    }

    function collapseMenu(menu, originalItems, moreBtn, dropdown) {
        // 1. Вернуть все li из dropdown в ul
        Array.from(dropdown.querySelectorAll('li')).forEach(item => {
            dropdown.removeChild(item);
            menu.appendChild(item);
        });

        // 2. Скрыть кнопку (opacity: 0)
        moreBtn.classList.remove('is-visible');

        // 3. Reflow
        void menu.offsetWidth;

        // 4. Пока ul переполнен — прячем пункты
        let guard = 0;
        while (menu.scrollWidth > menu.clientWidth && guard < originalItems.length + 2) {
            guard++;

            const visibleItems = Array.from(menu.querySelectorAll('li'));
            if (visibleItems.length === 0) break;

            // Перемещаем последний li в dropdown
            const last = visibleItems[visibleItems.length - 1];
            menu.removeChild(last);
            dropdown.insertBefore(last, dropdown.firstChild);

            // Показываем кнопку (opacity: 1)
            moreBtn.classList.add('is-visible');

            void menu.offsetWidth;
        }
    }

    function restoreMenu(menu, originalItems, moreBtn, dropdown) {
        Array.from(dropdown.querySelectorAll('li')).forEach(item => {
            dropdown.removeChild(item);
            menu.appendChild(item);
        });
        moreBtn.classList.remove('is-visible');
    }

    window.addEventListener('resize', handleResize);
    window.addEventListener('load', handleResize);
    handleResize();
})();