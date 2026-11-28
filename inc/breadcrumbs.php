<?php
/**
 * Хлебные крошки — единый источник данных
 *
 * Возвращает массив: [ ['title' => '...', 'url' => string|null], ... ]
 * Используется в template-parts/breadcrumbs.php (HTML) и inc/schema.php (JSON-LD).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function dental_get_breadcrumbs() {
    $crumbs = [
        [ 'title' => 'Главная', 'url' => home_url( '/' ) ],
    ];

    // Простые страницы
    if ( is_page() ) {
        $ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
        foreach ( $ancestors as $anc_id ) {
            $crumbs[] = [ 'title' => get_the_title( $anc_id ), 'url' => get_permalink( $anc_id ) ];
        }
        $crumbs[] = [ 'title' => get_the_title(), 'url' => null ];
    }

    // Услуга
    elseif ( is_singular( 'service' ) ) {
        $crumbs[] = [ 'title' => 'Услуги', 'url' => get_post_type_archive_link( 'service' ) ];
        $terms = get_the_terms( get_the_ID(), 'service_category' );
        if ( $terms && ! is_wp_error( $terms ) ) {
            $term      = $terms[0];
            $ancestors = array_reverse( get_ancestors( $term->term_id, 'service_category', 'taxonomy' ) );
            foreach ( $ancestors as $anc_id ) {
                $anc = get_term( $anc_id, 'service_category' );
                if ( $anc && ! is_wp_error( $anc ) ) {
                    $crumbs[] = [ 'title' => $anc->name, 'url' => get_term_link( $anc ) ];
                }
            }
            $crumbs[] = [ 'title' => $term->name, 'url' => get_term_link( $term ) ];
        }
        $crumbs[] = [ 'title' => get_the_title(), 'url' => null ];
    }

    // Врач
    elseif ( is_singular( 'doctor' ) ) {
        $crumbs[] = [ 'title' => 'Врачи', 'url' => get_post_type_archive_link( 'doctor' ) ];
        $crumbs[] = [ 'title' => get_the_title(), 'url' => null ];
    }

    // Запись блога
    elseif ( is_singular( 'post' ) ) {
        $blog_page_id = get_option( 'page_for_posts' );
        if ( $blog_page_id ) {
            $crumbs[] = [ 'title' => get_the_title( $blog_page_id ), 'url' => get_permalink( $blog_page_id ) ];
        }
        $cats = get_the_category();
        if ( ! empty( $cats ) ) {
            $cat       = $cats[0];
            $ancestors = array_reverse( get_ancestors( $cat->term_id, 'category' ) );
            foreach ( $ancestors as $anc_id ) {
                $anc = get_category( $anc_id );
                if ( ! is_wp_error( $anc ) ) {
                    $crumbs[] = [ 'title' => $anc->name, 'url' => get_category_link( $anc ) ];
                }
            }
            $crumbs[] = [ 'title' => $cat->name, 'url' => get_category_link( $cat ) ];
        }
        $crumbs[] = [ 'title' => get_the_title(), 'url' => null ];
    }

    // Архив услуг
    elseif ( is_post_type_archive( 'service' ) ) {
        $crumbs[] = [ 'title' => 'Услуги', 'url' => null ];
    }

    // Архив врачей
    elseif ( is_post_type_archive( 'doctor' ) ) {
        $crumbs[] = [ 'title' => 'Врачи', 'url' => null ];
    }

    // Категория услуги
    elseif ( is_tax( 'service_category' ) ) {
        $crumbs[] = [ 'title' => 'Услуги', 'url' => get_post_type_archive_link( 'service' ) ];
        $term      = get_queried_object();
        $ancestors = array_reverse( get_ancestors( $term->term_id, 'service_category', 'taxonomy' ) );
        foreach ( $ancestors as $anc_id ) {
            $anc = get_term( $anc_id, 'service_category' );
            if ( $anc && ! is_wp_error( $anc ) ) {
                $crumbs[] = [ 'title' => $anc->name, 'url' => get_term_link( $anc ) ];
            }
        }
        $crumbs[] = [ 'title' => $term->name, 'url' => null ];
    }

    // Специализация врача
    elseif ( is_tax( 'doctor_specialty' ) ) {
        $crumbs[] = [ 'title' => 'Врачи', 'url' => get_post_type_archive_link( 'doctor' ) ];
        $crumbs[] = [ 'title' => get_queried_object()->name, 'url' => null ];
    }

    // Главная блога
    elseif ( is_home() ) {
        $blog_page_id = get_option( 'page_for_posts' );
        $title        = $blog_page_id ? get_the_title( $blog_page_id ) : 'Статьи';
        $crumbs[]     = [ 'title' => $title, 'url' => null ];
    }

    // Рубрика блога
    elseif ( is_category() ) {
        $blog_page_id = get_option( 'page_for_posts' );
        if ( $blog_page_id ) {
            $crumbs[] = [ 'title' => get_the_title( $blog_page_id ), 'url' => get_permalink( $blog_page_id ) ];
        }
        $cat       = get_queried_object();
        $ancestors = array_reverse( get_ancestors( $cat->term_id, 'category' ) );
        foreach ( $ancestors as $anc_id ) {
            $anc = get_category( $anc_id );
            if ( ! is_wp_error( $anc ) ) {
                $crumbs[] = [ 'title' => $anc->name, 'url' => get_category_link( $anc ) ];
            }
        }
        $crumbs[] = [ 'title' => $cat->name, 'url' => null ];
    }

    // Поиск
    elseif ( is_search() ) {
        $crumbs[] = [ 'title' => 'Результаты поиска', 'url' => null ];
    }

    // 404
    elseif ( is_404() ) {
        $crumbs[] = [ 'title' => 'Страница не найдена', 'url' => null ];
    }

    return $crumbs;
}