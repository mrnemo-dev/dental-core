<?php
/**
 * Поля CPT «Отзывы» + галочка отключения в theme_options
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// ─── Галочка в SEO-настройках: не использовать встроенные отзывы ───
add_action( 'carbon_fields_register_fields', 'dental_register_reviews_option' );
function dental_register_reviews_option() {
    Container::make( 'theme_options', 'Отзывы' )
        ->set_page_parent( 'dental-seo' ) // если у тебя SEO-меню с этим slug — иначе убери строку
        ->add_fields( [
            Field::make( 'checkbox', 'crb_reviews_disabled', 'Не использовать встроенные отзывы' )
                ->set_help_text( 'Если включено — блоки отзывов на главной, врача и услуге скрываются. На странице «Отзывы» вместо сетки выводится контент страницы (туда можно вставить шорткод Яндекс.Отзывов или внешнего виджета).' ),
        ] );
}

// ─── Поля самого отзыва ───
add_action( 'carbon_fields_register_fields', 'dental_register_review_fields' );
function dental_register_review_fields() {

    // Опции врачей и услуг (ID => Название)
    $doctor_options  = [ '' => '— не выбран —' ];
    $service_options = [ '' => '— не выбрана —' ];

    $doctors = get_posts( [ 'post_type' => 'doctor', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] );
    foreach ( $doctors as $d ) {
        $doctor_options[ $d->ID ] = $d->post_title;
    }

    $services = get_posts( [ 'post_type' => 'service', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ] );
    foreach ( $services as $s ) {
        $service_options[ $s->ID ] = $s->post_title;
    }

    Container::make( 'post_meta', 'Данные отзыва' )
        ->where( 'post_type', '=', 'review' )
        ->add_fields( [
            Field::make( 'select', 'crb_review_rating', 'Рейтинг' )
                ->set_options( [
                    '5' => '★★★★★ (5)',
                    '4' => '★★★★☆ (4)',
                    '3' => '★★★☆☆ (3)',
                    '2' => '★★☆☆☆ (2)',
                    '1' => '★☆☆☆☆ (1)',
                ] )
                ->set_default_value( '5' ),

            Field::make( 'textarea', 'crb_review_text', 'Текст отзыва' )
                ->set_rows( 4 ),

            Field::make( 'image', 'crb_review_photo', 'Фото клиента' )
                ->set_help_text( 'Необязательно. Если пусто — покажем инициалы.' ),

            Field::make( 'select', 'crb_review_doctor', 'Врач' )
                ->set_options( $doctor_options ),

            Field::make( 'select', 'crb_review_service', 'Услуга' )
                ->set_options( $service_options ),
        ] );
}

// ─── Хелпер: выборка отзывов по контексту (используют шаблон и schema) ───
function dental_get_reviews( $context = 'home', $object_id = 0, $limit = 12 ) {
    if ( carbon_get_theme_option( 'crb_reviews_disabled' ) ) {
        return [];
    }

    $args = [
        'post_type'      => 'review',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    if ( $context === 'doctor' && $object_id ) {
        $args['meta_query'] = [ [ 'key' => 'crb_review_doctor', 'value' => $object_id ] ];
    } elseif ( $context === 'service' && $object_id ) {
        $args['meta_query'] = [ [ 'key' => 'crb_review_service', 'value' => $object_id ] ];
    }

    $query = new WP_Query( $args );
    $reviews = $query->posts;
    wp_reset_postdata();

    return $reviews;
}