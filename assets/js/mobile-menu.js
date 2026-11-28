/**
 * Мобильное меню
 */
(function() {
    const burger = document.getElementById('burgerMenu');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenu = document.getElementById('closeMenu');
    const header = document.getElementById('siteHeader');
    
    if (!burger || !mobileMenu || !closeMenu) return;

    // Создаём оверлей
    const overlay = document.createElement('div');
    overlay.className = 'mobile-overlay';
    document.body.appendChild(overlay);

    // Открыть меню
    burger.addEventListener('click', () => {
        mobileMenu.classList.add('is-open');
        overlay.classList.add('is-visible');
        burger.classList.add('is-active');
        document.body.style.overflow = 'hidden';
    });

    // Закрыть меню
    function closeMobileMenu() {
        mobileMenu.classList.remove('is-open');
        overlay.classList.remove('is-visible');
        burger.classList.remove('is-active');
        document.body.style.overflow = '';
    }

    closeMenu.addEventListener('click', closeMobileMenu);
    overlay.addEventListener('click', closeMobileMenu);

    // Закрыть при клике на ссылку
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });
    // Закрыть по Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
            closeMobileMenu();
        }
    });

        // Тень хедера при скролле
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 50) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    });

})();