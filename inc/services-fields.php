<?php
/**
 * Поля блока услуг на главной
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', 'dental_register_services_fields');

function dental_register_services_fields() {
    Container::make('post_meta', 'Блок услуг на главной')
        ->where('post_type', '=', 'page')
        ->where('post_template', '=', 'page-home.php')
        ->add_tab('Услуги', [

            Field::make('text', 'crb_services_title', 'Заголовок блока (H2)')
                ->set_default_value('Наши услуги'),

            Field::make('textarea', 'crb_services_subtitle', 'Подзаголовок (опционально)')
                ->set_rows(2)
                ->set_help_text('Короткий текст под заголовком'),

            Field::make('text', 'crb_services_link_text', 'Текст ссылки "Все услуги"')
                ->set_default_value('Все услуги'),

            Field::make( 'text', 'crb_services_link_url', 'URL ссылки "Все услуги"' )
                ->set_default_value( '/uslugi/' ),

            Field::make('complex', 'crb_services_items', 'Карточки услуг')
                ->set_layout('tabbed-horizontal')
                ->add_fields([
                    Field::make('image', 'crb_service_image', 'Изображение')
                        ->set_help_text('Что-то одно: изображение или иконка'),

                    Field::make('image', 'crb_service_icon', 'SVG-иконка')
                        ->set_help_text('Что-то одно: изображение или иконка'),

                    Field::make('text', 'crb_service_title', 'Название услуги')
                        ->set_default_value('Терапия'),

                    Field::make('text', 'crb_service_url', 'Ссылка на страницу услуги')
                        ->set_default_value('#'),

                    Field::make('complex', 'crb_service_subitems', 'Подпункты (опционально)')
                        ->add_fields([
                            Field::make('text', 'crb_subitem_text', 'Текст подпункта'),
                        ]),
                ]),
        ]);
}