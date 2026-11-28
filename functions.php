<?php
/**
 * Dental Core - Functions
 */

// 1. Подключаем автозагрузчик Composer (где лежит Carbon Fields)
require_once __DIR__ . '/vendor/autoload.php';

// 2. Инициализируем Carbon Fields
use Carbon_Fields\Carbon_Fields;

add_action( 'after_setup_theme', 'crb_load' );
function crb_load() {
    // Сначала запускаем ядро Carbon Fields
    Carbon_Fields::boot();
    
    // И только ПОСЛЕ этого подключаем файл с нашими полями
    require_once get_template_directory() . '/inc/fields.php';
    require_once get_template_directory() . '/inc/footer-fields.php';
    require_once get_template_directory() . '/inc/cpt.php';
    require_once get_template_directory() . '/inc/about-fields.php';
    require_once get_template_directory() . '/inc/faq-fields.php';
    require_once get_template_directory() . '/inc/seo-fields.php';
    require_once get_template_directory() . '/inc/documents-fields.php';
    require_once get_template_directory() . '/inc/promotions-fields.php';
    require_once get_template_directory() . '/inc/contacts-fields.php';
    require_once get_template_directory() . '/inc/post-fields.php';
    require_once get_template_directory() . '/inc/review-fields.php';
    require_once get_template_directory() . '/inc/work-fields.php';
    require_once get_template_directory() . '/inc/breadcrumbs.php';
    require_once get_template_directory() . '/inc/schema.php';
}

// 3. Подключаем базовые настройки темы (там нет Carbon Fields, так что можно снаружи)
require_once get_template_directory() . '/inc/theme-setup.php';
require_once get_template_directory() . '/inc/enqueue.php';



/**
 * Разрешить загрузку SVG
 */
function dental_allow_svg_upload($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'dental_allow_svg_upload');

/**
 * Проверка MIME для SVG
 */
function dental_check_svg_mime($data, $file, $filename, $mimes) {
    $filetype = wp_check_filetype($filename, $mimes);
    if ($filetype['type'] === 'image/svg+xml') {
        $data['type'] = 'image/svg+xml';
        $data['ext'] = 'svg';
    }
    return $data;
}
add_filter('wp_check_filetype_and_ext', 'dental_check_svg_mime', 10, 4);


//Подклчюаем hero блок
require_once get_template_directory() . '/inc/hero-fields.php';
//Подклчюаем блок услуг
require_once get_template_directory() . '/inc/services-fields.php';
//блок врачей
require_once get_template_directory() . '/inc/doctors-fields.php';
require_once get_template_directory() . '/inc/doctors-cpt-fields.php';
//услуги
require_once get_template_directory() . '/inc/services-cpt-fields.php';
//формы
require_once get_template_directory() . '/inc/appointment-fields.php';
require_once get_template_directory() . '/inc/appointment-handler.php';

