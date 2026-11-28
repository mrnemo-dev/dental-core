<?php
/**
 * Регистрация кастомных типов записей и таксономий
 *
 * Пока только «Врачи». По мере необходимости сюда добавятся
 * «Услуги», «Отзывы» и т.д.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'dental_register_doctor_cpt' );
function dental_register_doctor_cpt() {

    // ─── CPT «Врачи» ───
    register_post_type( 'doctor', [
        'labels' => [
            'name'               => 'Врачи',
            'singular_name'      => 'Врач',
            'menu_name'          => 'Врачи',
            'add_new'            => 'Добавить врача',
            'add_new_item'       => 'Добавить нового врача',
            'edit_item'          => 'Редактировать врача',
            'new_item'           => 'Новый врач',
            'view_item'          => 'Просмотреть врача',
            'search_items'       => 'Найти врача',
            'not_found'          => 'Врачи не найдены',
            'not_found_in_trash' => 'В корзине врачей нет',
            'all_items'          => 'Все врачи',
        ],
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-businessperson',
        'menu_position' => 20,
        'supports'      => [ 'title', 'thumbnail', 'editor', 'page-attributes' ],
        // page-attributes — для ручной сортировки (menu_order) через «Атрибуты»
        'rewrite'       => [ 'slug' => 'vrachi', 'with_front' => false ],
        'show_in_rest'  => true,   // Gutenberg + REST API
        'taxonomies'    => [ 'doctor_specialty' ],
    ] );

    // ─── Таксономия «Специализации» ───
    register_taxonomy( 'doctor_specialty', [ 'doctor' ], [
        'labels' => [
            'name'              => 'Специализации',
            'singular_name'     => 'Специализация',
            'search_items'      => 'Найти специализацию',
            'all_items'         => 'Все специализации',
            'parent_item'       => 'Родительская специализация',
            'parent_item_colon' => 'Родительская специализация:',
            'edit_item'         => 'Редактировать специализацию',
            'update_item'       => 'Обновить специализацию',
            'add_new_item'      => 'Добавить специализацию',
            'new_item_name'     => 'Новая специализация',
            'menu_name'         => 'Специализации',
        ],
        'public'            => true,
        'hierarchical'      => true,       // как категории — можно вкладывать
        'show_admin_column' => true,       // колонка в списке врачей
        'show_in_rest'      => true,
        'rewrite'           => [ 'slug' => 'specialty', 'with_front' => false ],
    ] );
}

// ─────────────────────────────────────────────────────────────
// CPT «Услуги» + таксономия «Категории услуг»
// ─────────────────────────────────────────────────────────────

add_action( 'init', 'dental_register_service_cpt' );
function dental_register_service_cpt() {

    // ─── CPT «Услуги» ───
    register_post_type( 'service', [
        'labels' => [
            'name'               => 'Услуги',
            'singular_name'      => 'Услуга',
            'menu_name'          => 'Услуги',
            'add_new'            => 'Добавить услугу',
            'add_new_item'       => 'Добавить новую услугу',
            'edit_item'          => 'Редактировать услугу',
            'new_item'           => 'Новая услуга',
            'view_item'          => 'Просмотреть услугу',
            'search_items'       => 'Найти услугу',
            'not_found'          => 'Услуги не найдены',
            'not_found_in_trash' => 'В корзине услуг нет',
            'all_items'          => 'Все услуги',
        ],
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-clipboard',
        'menu_position' => 21,
        'supports'      => [ 'title', 'thumbnail', 'editor', 'page-attributes' ],
        'rewrite'       => [ 'slug' => 'uslugi', 'with_front' => false ],
        'show_in_rest'  => true,
        'taxonomies'    => [ 'service_category' ],
    ] );

    // ─── Таксономия «Категории услуг» ───
    register_taxonomy( 'service_category', [ 'service' ], [
        'labels' => [
            'name'              => 'Категории услуг',
            'singular_name'     => 'Категория услуги',
            'search_items'      => 'Найти категорию',
            'all_items'         => 'Все категории',
            'parent_item'       => 'Родительская категория',
            'parent_item_colon' => 'Родительская категория:',
            'edit_item'         => 'Редактировать категорию',
            'update_item'       => 'Обновить категорию',
            'add_new_item'      => 'Добавить категорию',
            'new_item_name'     => 'Новая категория',
            'menu_name'         => 'Категории услуг',
        ],
        'public'            => true,
        'hierarchical'      => true,           // как рубрики — можно вкладывать
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => [ 'slug' => 'service-category', 'with_front' => false ],
    ] );
}

// ─────────────────────────────────────────────────────────────
// CPT «Документы» + таксономия «Категории документов»
// ─────────────────────────────────────────────────────────────
add_action( 'init', 'dental_register_document_cpt' );
function dental_register_document_cpt() {
    register_post_type( 'document', [
        'labels' => [
            'name'               => 'Документы',
            'singular_name'      => 'Документ',
            'menu_name'          => 'Документы',
            'add_new'            => 'Добавить документ',
            'add_new_item'       => 'Добавить новый документ',
            'edit_item'          => 'Редактировать документ',
            'new_item'           => 'Новый документ',
            'all_items'          => 'Все документы',
            'search_items'       => 'Найти документ',
            'not_found'          => 'Документы не найдены',
            'not_found_in_trash' => 'В корзине документов нет',
        ],
        'public'        => false,
        'show_ui'       => true,   // ← КЛЮЧЕВОЕ: без этого нет в меню
        'show_in_menu'  => true,   // ← КЛЮЧЕВОЕ
        'show_in_rest'  => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-media-document',
        'menu_position' => 22,
        'supports'      => [ 'title', 'page-attributes' ],
        'taxonomies'    => [ 'document_category' ],
    ] );

    register_taxonomy( 'document_category', [ 'document' ], [
        'labels' => [
            'name'          => 'Категории документов',
            'singular_name' => 'Категория документа',
            'all_items'     => 'Все категории',
            'add_new_item'  => 'Добавить категорию',
            'menu_name'     => 'Категории',
        ],
        'public'            => false,
        'show_ui'           => true,   // ← и здесь
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'hierarchical'      => true,
    ] );
}

// ─────────────────────────────────────────────────────────────
// CPT «Наши работы» (до/после)
// ─────────────────────────────────────────────────────────────

add_action( 'init', 'dental_register_work_cpt' );
function dental_register_work_cpt() {

    register_post_type( 'work', [
        'labels' => [
            'name'               => 'Наши работы',
            'singular_name'      => 'Работа',
            'menu_name'          => 'Наши работы',
            'add_new'            => 'Добавить работу',
            'add_new_item'       => 'Добавить новую работу',
            'edit_item'          => 'Редактировать работу',
            'new_item'           => 'Новая работа',
            'view_item'          => 'Просмотреть работу',
            'search_items'       => 'Найти работу',
            'not_found'          => 'Работ не найдено',
            'not_found_in_trash' => 'В корзине работ нет',
            'all_items'          => 'Все работы',
        ],
        'public'        => false,          // нет публичных страниц (показываются только в блоках)
        'show_ui'       => true,           // но в админке — есть
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-format-gallery',
        'menu_position' => 22,
        'supports'      => [ 'title' ],    // только название
        'show_in_rest'  => true,
    ] );
}

// ─────────────────────────────────────────────────────────────
// CPT «Отзывы»
// ─────────────────────────────────────────────────────────────
add_action( 'init', 'dental_register_review_cpt' );
function dental_register_review_cpt() {
    register_post_type( 'review', [
        'labels' => [
            'name'               => 'Отзывы',
            'singular_name'      => 'Отзыв',
            'menu_name'          => 'Отзывы',
            'add_new'            => 'Добавить отзыв',
            'add_new_item'       => 'Добавить новый отзыв',
            'edit_item'          => 'Редактировать отзыв',
            'new_item'           => 'Новый отзыв',
            'all_items'          => 'Все отзывы',
            'search_items'       => 'Найти отзыв',
            'not_found'          => 'Отзывы не найдены',
            'not_found_in_trash' => 'В корзине отзывов нет',
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'show_in_rest'  => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-star-half',
        'menu_position' => 23,
        'supports'      => [ 'title' ], // title = имя клиента
    ] );
}