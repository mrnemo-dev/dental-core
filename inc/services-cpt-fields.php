<?php
/**
 * CF-поля для CPT «Услуги» + SEO-поля для категорий и архива
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// ─────────────────────────────────────────────────────────────
// 1. Поля услуги
// ─────────────────────────────────────────────────────────────
add_action( 'carbon_fields_register_fields', 'dental_register_service_cpt_fields' );
function dental_register_service_cpt_fields() {

    Container::make( 'post_meta', 'Информация об услуге' )
        ->where( 'post_type', '=', 'service' )

        ->add_tab( 'Основное', [
            Field::make( 'image', 'crb_service_icon', 'Иконка услуги' )
                ->set_help_text( 'SVG или PNG для карточки на главной. Если пусто — используется фото (Изображение записи)' ),
            Field::make( 'text', 'crb_service_price_from', 'Цена «от»' )
                ->set_help_text( 'Для карточки и hero. Например: 3 500 ₽' ),
            Field::make( 'text', 'crb_service_duration', 'Длительность' )
                ->set_help_text( 'Например: 1–2 часа, 30 минут' ),
            Field::make( 'textarea', 'crb_service_short_desc', 'Краткое описание' )
                ->set_rows( 2 )
                ->set_help_text( 'Показывается в hero под заголовком. 1–2 предложения' ),
            Field::make( 'checkbox', 'crb_service_show_on_home', 'Показывать на главной' )
                ->set_default_value( false ),
            Field::make( 'text', 'crb_service_order', 'Порядок на главной' )
                ->set_help_text( 'Число: 1, 2, 3… — чем меньше, тем выше. Пусто = в конце' )
                ->set_attribute( 'type', 'number' )
                ->set_attribute( 'min', '0' )
                ->set_attribute( 'step', '1' ),
        ] )

        ->add_tab( 'Цены', [
            Field::make( 'complex', 'crb_service_prices', 'Таблица цен' )
                ->set_layout( 'tabbed-horizontal' )
                ->set_help_text( 'Эти позиции автоматически попадут на страницу «Цены»' )
                ->add_fields( [
                    Field::make( 'text', 'name', 'Название позиции' ),
                    Field::make( 'text', 'price', 'Цена' ),
                    Field::make( 'text', 'duration', 'Срок/время' ),
                    Field::make( 'text', 'note', 'Примечание' )
                        ->set_help_text( 'Опционально' ),
                ] ),
        ] )

        ->add_tab( 'Детали', [
            Field::make( 'rich_text', 'crb_service_indications', 'Показания' ),
            Field::make( 'rich_text', 'crb_service_contraindications', 'Противопоказания' ),
            Field::make( 'complex', 'crb_service_stages', 'Этапы лечения' )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'title', 'Название этапа' ),
                    Field::make( 'textarea', 'desc', 'Описание' )->set_rows( 2 ),
                    Field::make( 'text', 'duration', 'Длительность' ),
                ] ),
            Field::make( 'complex', 'crb_service_faq', 'Вопросы и ответы' )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'question', 'Вопрос' ),
                    Field::make( 'rich_text', 'answer', 'Ответ' ),
                ] ),
        ] )

        ->add_tab( 'Врачи', [
            Field::make( 'association', 'crb_service_doctors', 'Врачи, оказывающие услугу' )
                ->set_types( [
                    [
                        'type'      => 'post',
                        'post_type' => 'doctor',
                    ],
                ] ),
        ] )

        ->add_tab( 'SEO-текст', [
            Field::make( 'rich_text', 'crb_service_seo', 'SEO-текст' )
                ->set_help_text( 'Длинный текст для страницы услуги. Показывается в самом низу' ),
        ] );
}

// ─────────────────────────────────────────────────────────────
// 2. SEO-поле для категории услуги
// ─────────────────────────────────────────────────────────────
add_action( 'carbon_fields_register_fields', 'dental_register_service_term_fields' );
function dental_register_service_term_fields() {

    Container::make( 'term_meta', 'Настройки категории' )
    ->where( 'term_taxonomy', '=', 'service_category' )
    ->add_fields( [

        Field::make( 'image', 'crb_service_category_icon', 'Иконка категории' )
            ->set_help_text( 'SVG или PNG для карточки на главной' ),

        Field::make( 'checkbox', 'crb_service_category_show_on_home', 'Показывать на главной' )
            ->set_default_value( false ),

        Field::make( 'text', 'crb_service_category_order', 'Порядок на главной' )
            ->set_help_text( 'Число: 1, 2, 3… — чем меньше, тем выше. Пусто = в конце' )
            ->set_attribute( 'type', 'number' )
            ->set_attribute( 'min', '0' )
            ->set_attribute( 'step', '1' ),

        Field::make( 'rich_text', 'crb_service_category_seo', 'SEO-текст' )
            ->set_help_text( 'Длинный текст для страницы категории' ),

    ] );

    Container::make( 'term_meta', 'SEO-настройки категории' )
        ->where( 'term_taxonomy', '=', 'service_category' )
        ->add_fields( [
            Field::make( 'rich_text', 'crb_service_category_seo', 'SEO-текст' )
                ->set_help_text( 'Длинный текст для страницы категории' ),
        ] );
}

// ─────────────────────────────────────────────────────────────
// 3. SEO-текст архива /uslugi/
// ─────────────────────────────────────────────────────────────
add_action( 'carbon_fields_register_fields', 'dental_register_services_archive_fields' );
function dental_register_services_archive_fields() {

    Container::make( 'theme_options', 'Настройки услуг' )
        ->add_tab( 'Архив /uslugi/', [
            Field::make( 'rich_text', 'crb_services_archive_seo', 'SEO-текст архива' )
                ->set_help_text( 'Показывается внизу страницы /uslugi/ перед CTA' ),
        ] );
}