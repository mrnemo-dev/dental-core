<?php
/**
 * Базовые настройки темы
 *
 * Всё, что регистрируется один раз при старте WordPress:
 * поддержка функций, позиции меню. Логики вывода здесь нет.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Поддержка миниатюр записей
add_theme_support( 'post-thumbnails' );

// Поддержка тега <title> в <head>
add_theme_support( 'title-tag' );

// Регистрация позиций меню (хедер + футер)
function dental_register_menus() {
    register_nav_menus( [
        'header-top'      => 'Верхнее меню (хедер)',
        'header-main'     => 'Основное меню (хедер)',
        'footer-services' => 'Футер — колонка «Услуги»',
        'footer-patients' => 'Футер — колонка «Пациенту»',
        'footer-about'    => 'Футер — колонка «О клинике»',
    ] );
}
add_action( 'after_setup_theme', 'dental_register_menus' );