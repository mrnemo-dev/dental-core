<?php
/**
 * CF-поля для записей блога
 *
 * Только 2 поля:
 *   - «Избранная» — для featured-блока в архиве
 *   - «Автор-врач» — association к CPT doctor (опционально)
 *
 * Время чтения считаем автоматически в шаблоне (не поле).
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'dental_register_post_fields' );
function dental_register_post_fields() {

    Container::make( 'post_meta', 'Настройки записи' )
        ->where( 'post_type', '=', 'post' )
        ->add_fields( [

            Field::make( 'checkbox', 'crb_post_featured', 'Избранная запись' )
                ->set_help_text( 'Показывается крупной карточкой вверху архива блога' ),

            Field::make( 'association', 'crb_post_author', 'Автор-врач' )
                ->set_types( [
                    [
                        'type'      => 'post',
                        'post_type' => 'doctor',
                    ],
                ] )
                ->set_max( 1 )
                ->set_help_text( 'Если заполнено — на странице записи появится блок «Автор» с фото и специализацией' ),

        ] );
}