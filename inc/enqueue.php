<?php
function dental_enqueue_assets() {
    // === СТИЛИ ===
    wp_enqueue_style('dental-main', get_template_directory_uri() . '/assets/css/main.css', [], '1.0.0');
    
    // Swiper CSS (подключаем ТОЛЬКО ОДИН РАЗ)
    wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], '11.0.0');

    // === БАЗОВЫЕ СКРИПТЫ ===
    wp_enqueue_script('dental-about', get_template_directory_uri() . '/assets/js/about.js', ['swiper'], '1.0.0', true);
    wp_enqueue_script('dental-mobile-menu', get_template_directory_uri() . '/assets/js/mobile-menu.js', [], '1.0.0', true);
    wp_enqueue_script('dental-header-resize', get_template_directory_uri() . '/assets/js/header-resize.js', [], '1.0.0', true);
    wp_enqueue_script('dental-mega-menu', get_template_directory_uri() . '/assets/js/mega-menu.js', [], '1.0.0', true);
    wp_enqueue_script('dental-appointment', get_template_directory_uri() . '/assets/js/appointment.js', [], '1.0.0', true);
    wp_enqueue_script('dental-services-toggle', get_template_directory_uri() . '/assets/js/services-toggle.js', [], '1.0.0', true);
    wp_enqueue_script('dental-disclaimer-bar', get_template_directory_uri() . '/assets/js/disclaimer-bar.js', [], '1.0.0', true);
    wp_enqueue_script('dental-phone-mask', get_template_directory_uri() . '/assets/js/phone-mask.js', [], '1.0.0', true);
    wp_enqueue_script('dental-faq', get_template_directory_uri() . '/assets/js/faq.js', [], '1.0.0', true);
    wp_enqueue_script('dental-sticky-socials', get_template_directory_uri() . '/assets/js/sticky-socials.js', [], '1.0.0', true);
    wp_enqueue_script('dental-search-modal', get_template_directory_uri() . '/assets/js/search-modal.js', [], '1.0.0', true );
    wp_enqueue_script('dental-vi-mode',get_template_directory_uri() . '/assets/js/visually-impaired.js', [], '1.0.0', true);

    // Swiper JS (подключаем ТОЛЬКО ОДИН РАЗ)
    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], '11.0.0', true);

    // Инициализация слайдеров (чистая, без отладочного мусора)
    wp_add_inline_script('swiper', "
        document.addEventListener('DOMContentLoaded', function() {
            
            // 1. Hero-слайдер
            const heroSlider = document.querySelector('.hero__slider');
            if (heroSlider) {
                const slides = heroSlider.querySelectorAll('.swiper-slide');
                if (slides.length > 1) {
                    new Swiper(heroSlider, {
                        loop: slides.length >= 4,   // loop если >=4 слайдов, иначе rewind
                        rewind: slides.length < 4,
                        speed: 1000,
                        autoplay: { delay: 6000, disableOnInteraction: false },
                        pagination: { el: '.hero__pagination', clickable: true },
                        navigation: { nextEl: '.hero__next', prevEl: '.hero__prev' },
                        effect: 'fade',
                        fadeEffect: { crossFade: true },
                    });
                }
            }

            // 2. Слайдер врачей
            const doctorsSlider = document.querySelector('#doctorsSlider');
            if (doctorsSlider && doctorsSlider.classList.contains('has-slider')) {
                new Swiper(doctorsSlider, {
                    slidesPerView: 1,
                    spaceBetween: 16,
                    navigation: { nextEl: '.doctors__next', prevEl: '.doctors__prev' },
                    breakpoints: {
                        768: { slidesPerView: 2, spaceBetween: 20 },
                        992: { slidesPerView: 4, spaceBetween: 24 },
                    },
                });
            }
            // 3.Слайдер услуг врача (страница отдельного врача)
            const doctorServicesSlider = document.querySelector('#doctorServicesSlider');
            if (doctorServicesSlider) {
                const slides = doctorServicesSlider.querySelectorAll('.swiper-slide');
                console.log('Слайдер услуг врача, слайдов:', slides.length);
                
                if (slides.length > 1) {
                    new Swiper(doctorServicesSlider, {
                        slidesPerView: 1,
                        spaceBetween: 16,
                        navigation: {
                            nextEl: '.doctor-services__next',
                            prevEl: '.doctor-services__prev',
                        },
                        breakpoints: {
                            768: { slidesPerView: 2, spaceBetween: 20 },
                            1024: { slidesPerView: 3, spaceBetween: 24 },
                        },
                    });
                    console.log('✅ Слайдер услуг врача инициализирован');
                }
            }
            // 5. Слайдер сертификатов врача
            const certsSlider = document.querySelector('#doctorCertsSlider');
            if (certsSlider) {
                new Swiper(certsSlider, {
                    slidesPerView: 'auto',
                    spaceBetween: 24,
                    navigation: {
                        nextEl: '.doctor-certs__next',
                        prevEl: '.doctor-certs__prev',
                    },
                });
            }
            // 6. Слайдер «Наши работы»
            const worksSlider = document.querySelector('#worksSlider');
            if (worksSlider) {
                const slides = worksSlider.querySelectorAll('.swiper-slide');
                if (slides.length > 1) {
                    new Swiper(worksSlider, {
                        slidesPerView: 1.05,
                        spaceBetween: 16,
                        watchOverflow: true,
                        navigation: {
                            nextEl: '.works__next',
                            prevEl: '.works__prev',
                        },
                        pagination: {
                            el: '.works__pagination',
                            clickable: true,
                        },
                        breakpoints: {
                            768: { slidesPerView: 1, spaceBetween: 24 },
                            992: { slidesPerView: 1, spaceBetween: 32 },
                        },
                    });
                }
            }

            // 7. Слайдер отзывов (на главной, страницах врача и услуги)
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
    ");
    // === УСЛОВНЫЕ СКРИПТЫ ===
    if ( is_singular( 'post' ) ) {
        wp_enqueue_script( 'dental-blog-single', get_template_directory_uri() . '/assets/js/blog-single.js', [], '1.0.0', true );
    }
    
    if (is_singular('service')) {
        wp_enqueue_script('dental-service-single', get_template_directory_uri() . '/assets/js/service-single.js', [], '1.0.0', true);
    }

    if (is_page_template('page-documents.php')) {
        wp_enqueue_script('dental-documents', get_template_directory_uri() . '/assets/js/documents.js', [], '1.0.1', true);
    }
}
add_action('wp_enqueue_scripts', 'dental_enqueue_assets');