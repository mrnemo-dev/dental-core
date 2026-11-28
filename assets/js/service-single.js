/**
 * Скрипты для single-страниц: слайдеры + FAQ-аккордеон
 *
 * Работает и на /uslugi/{slug}/ (слайдер врачей),
 * и на /vrachi/{slug}/ (слайдер услуг врача).
 * Скрипт подключён глобально — все селекторы защищены проверкой.
 */
(function () {
    'use strict';

    // ─── Универсальная инициализация слайдера ───
    function initSwiper(el, prevSel, nextSel) {
        if (!el || typeof Swiper === 'undefined') return;

        const count = parseInt(el.dataset.count || '0', 10);
        const hasNav = count > 4;

        new Swiper(el, {
            slidesPerView: 1.15,
            spaceBetween: 16,
            watchOverflow: true,
            breakpoints: {
                768: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                992: {
                    slidesPerView: 4,
                    spaceBetween: 24,
                    allowTouchMove: count > 4,
                },
            },
            navigation: hasNav ? { nextEl: nextSel, prevEl: prevSel } : false,
        });
    }

    // Слайдер врачей на single-услуге
    initSwiper(
        document.getElementById('serviceDoctorsSlider'),
        '.service-doctors__prev',
        '.service-doctors__next'
    );

    // Слайдер услуг на single-враче
    initSwiper(
        document.getElementById('doctorServicesSlider'),
        '.doctor-services__prev',
        '.doctor-services__next'
    );

    // ─── FAQ-АККОРДЕОН ───
    // При открытии одного вопроса — закрываем остальные
    const faqItems = document.querySelectorAll('.service-faq__item');
    faqItems.forEach(item => {
        item.addEventListener('toggle', () => {
            if (item.open) {
                faqItems.forEach(other => {
                    if (other !== item && other.open) {
                        other.open = false;
                    }
                });
            }
        });
    });
})();