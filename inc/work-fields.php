<?php
/**
 * CF-поля для CPT «Наши работы» + функция получения работ по контексту
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// ─── Регистрация полей ───
add_action( 'carbon_fields_register_fields', 'dental_register_work_fields' );
function dental_register_work_fields() {

    Container::make( 'post_meta', 'Данные работы' )
        ->where( 'post_type', '=', 'work' )
        ->add_fields( [

            Field::make( 'image', 'crb_work_before', 'Фото «До»' )
                ->set_required( true )
                ->set_help_text( 'Рекомендуемое соотношение 4:3, минимум 800×600' ),

            Field::make( 'image', 'crb_work_after', 'Фото «После»' )
                ->set_required( true )
                ->set_help_text( 'Тот же ракурс и свет, что у «До»' ),

            Field::make( 'textarea', 'crb_work_desc', 'Краткое описание' )
                ->set_rows( 2 )
                ->set_help_text( 'Например: 2 визита, срок 3 недели' ),

            Field::make( 'association', 'crb_work_doctor', 'Врач' )
                ->set_types( [ [ 'type' => 'post', 'post_type' => 'doctor' ] ] )
                ->set_max( 1 )
                ->set_help_text( 'Работа появится на странице этого врача' ),

            Field::make( 'association', 'crb_work_service', 'Услуга' )
                ->set_types( [ [ 'type' => 'post', 'post_type' => 'service' ] ] )
                ->set_max( 1 )
                ->set_help_text( 'Работа появится на странице этой услуги' ),

            Field::make( 'checkbox', 'crb_work_show_on_home', 'Показывать на главной' )
                ->set_default_value( false ),

            Field::make( 'text', 'crb_work_order', 'Порядок' )
                ->set_help_text( 'Число: 1, 2, 3… — чем меньше, тем выше' )
                ->set_attribute( 'type', 'number' )
                ->set_attribute( 'min', '0' ),

        ] );
}

// ─── Функция получения работ по контексту ───
function dental_get_works( $context, $id = 0 ) {
    if ( ! in_array( $context, [ 'service', 'doctor', 'home' ], true ) ) {
        return [];
    }

    $all_works = get_posts( [
        'post_type'      => 'work',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ] );

    if ( empty( $all_works ) ) {
        return [];
    }

    $result = [];

    foreach ( $all_works as $work ) {
        $include = false;

        if ( $context === 'home' ) {
            if ( carbon_get_post_meta( $work->ID, 'crb_work_show_on_home' ) ) {
                $include = true;
            }
        } elseif ( $context === 'service' && $id ) {
            $linked = carbon_get_post_meta( $work->ID, 'crb_work_service' );
            if ( ! empty( $linked ) && is_array( $linked ) ) {
                foreach ( $linked as $item ) {
                    if ( ! empty( $item['id'] ) && (int) $item['id'] === $id ) {
                        $include = true;
                        break;
                    }
                }
            }
        } elseif ( $context === 'doctor' && $id ) {
            $linked = carbon_get_post_meta( $work->ID, 'crb_work_doctor' );
            if ( ! empty( $linked ) && is_array( $linked ) ) {
                foreach ( $linked as $item ) {
                    if ( ! empty( $item['id'] ) && (int) $item['id'] === $id ) {
                        $include = true;
                        break;
                    }
                }
            }
        }

        if ( $include ) {
            $result[] = $work;
        }
    }

    // Сортировка: order ASC, пустые — в конец; при равенстве — по дате (новые раньше)
    usort( $result, function ( $a, $b ) {
        $oa = (int) carbon_get_post_meta( $a->ID, 'crb_work_order' );
        $ob = (int) carbon_get_post_meta( $b->ID, 'crb_work_order' );

        if ( 0 === $oa && 0 !== $ob ) return 1;
        if ( 0 !== $oa && 0 === $ob ) return -1;
        if ( $oa === $ob ) return strcmp( $b->post_date, $a->post_date );
        return $oa - $ob;
    } );

    return $result;
}