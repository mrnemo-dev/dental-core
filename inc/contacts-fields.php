<?php
/**
 * CF-поля для страницы «Контакты»
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'dental_register_contacts_fields' );
function dental_register_contacts_fields() {

    Container::make( 'post_meta', 'Настройки страницы «Контакты»' )
        ->where( 'post_type', '=', 'page' )
        ->where( 'post_template', '=', 'page-contacts.php' )
        ->add_fields( [

            Field::make( 'textarea', 'crb_contacts_map', 'HTML-код карты' )
                ->set_help_text( 'Вставьте iframe из Яндекс.Конструктора карт. Рекомендуемая высота — 400-500px' ),

            Field::make( 'text', 'crb_contacts_map_height', 'Высота карты (px)' )
                ->set_default_value( '500' )
                ->set_attribute( 'type', 'number' ),

        ] );
}