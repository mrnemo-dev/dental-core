<?php
/**
 * Hero-секция — мета-поля для страницы
 */

use Carbon_Fields\Field;
use Carbon_Fields\Container;

add_action('carbon_fields_register_fields', 'dental_register_hero_fields');

function dental_register_hero_fields() {
    // Hero-секция
    Container::make('post_meta', 'Настройки Hero-секции')
        ->where('post_type', '=', 'page')
        ->where('post_template', '=', 'page-home.php') // Только для шаблона "Главная"
        ->add_tab('Hero', [
            Field::make('complex', 'crb_hero_slides', 'Слайды Hero')
                ->add_fields([
                    Field::make('image', 'crb_hero_bg', 'Фоновое изображение'),
                    Field::make('text', 'crb_hero_title', 'H1 Заголовок')
                        ->set_default_value('Стоматология без боли и страха'),
                    Field::make('text', 'crb_hero_subtitle', 'Подзаголовок / УТП')
                        ->set_default_value('Современное оборудование, гарантия на работы, рассрочка 0%'),
                    Field::make('text', 'crb_hero_btn1_text', 'Кнопка 1 — текст')
                        ->set_default_value('Записаться'),
                    Field::make('text', 'crb_hero_btn1_url', 'Кнопка 1 — ссылка')
                        ->set_default_value('#appointment'),
                    Field::make('text', 'crb_hero_btn2_text', 'Кнопка 2 — текст (опционально)')
                        ->set_help_text('Оставьте пустым, если не нужна'),
                    Field::make('text', 'crb_hero_btn2_url', 'Кнопка 2 — ссылка'),
                ]),
        ]);

    // Триггеры доверия (отдельный блок)
    Container::make('post_meta', 'Настройки триггеров доверия')
        ->where('post_type', '=', 'page')
        ->where('post_template', '=', 'page-home.php')
        ->add_tab('Триггеры', [
            Field::make('complex', 'crb_triggers', 'Триггеры доверия')
                ->add_fields([
                    Field::make('image', 'crb_trigger_icon', 'Иконка'),
                    Field::make('text', 'crb_trigger_title', 'Заголовок')
                        ->set_default_value('12 лет опыта'),
                    Field::make('text', 'crb_trigger_subtitle', 'Подпись (опционально)'),
                ]),
        ]);
}