(function() {
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.reviews__slider').forEach(function(el) {
            new Swiper(el, {
                slidesPerView: 1,
                spaceBetween: 20,
                navigation: {
                    nextEl: el.closest('.reviews').querySelector('.reviews__next'),
                    prevEl: el.closest('.reviews').querySelector('.reviews__prev'),
                },
                breakpoints: {
                    768:  { slidesPerView: 2, spaceBetween: 24 },
                    1200: { slidesPerView: 3, spaceBetween: 24 },
                },
            });
        });
    });
})();