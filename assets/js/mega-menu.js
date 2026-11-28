(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const trigger = document.querySelector('.site-header__main-menu .menu-item.has-mega-menu');
        const mega = document.querySelector('.mega-menu-wrapper');
        const header = document.getElementById('siteHeader');
        if (!trigger || !mega || !header) return;

        let hideTimer;

        function updatePosition() {
            const headerHeight = header.offsetHeight;
            mega.style.marginTop = headerHeight + 'px';
        }

        function show() {
            clearTimeout(hideTimer);
            updatePosition();
            mega.classList.add('is-open');
        }

        function hide() {
            hideTimer = setTimeout(() => mega.classList.remove('is-open'), 150);
        }

        trigger.addEventListener('mouseenter', show);
        trigger.addEventListener('mouseleave', hide);
        mega.addEventListener('mouseenter', show);
        mega.addEventListener('mouseleave', hide);

        window.addEventListener('scroll', function() {
            if (mega.classList.contains('is-open')) {
                updatePosition();
            }
        });

        window.addEventListener('resize', updatePosition);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') mega.classList.remove('is-open');
        });
    });
})();