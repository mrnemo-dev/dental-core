<?php
/**
 * Настройки полей Carbon Fields
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// Создаем страницу настроек темы в админке
Container::make('theme_options', __('Настройки клиники', 'dental-core'))
    ->add_tab(__('Контакты', 'dental-core'), [
        Field::make('text', 'crb_clinic_phone', __('Телефон', 'dental-core'))
            ->set_help_text('Введите номер в формате: +7 (999) 123-45-67'),
        
        Field::make('text', 'crb_clinic_address', __('Адрес клиники', 'dental-core')),

        Field::make('text', 'crb_clinic_name', 'Название клиники')
            ->set_default_value('КЛИНИКА'),

        Field::make('text', 'crb_clinic_subtitle', 'Подзаголовок')
            ->set_default_value('Стоматология'),
    ])
    ->add_tab(__('Логотип', 'dental-core'), [
        Field::make('image', 'crb_logo', __('Логотип (SVG)', 'dental-core'))
            ->set_help_text('Загрузите SVG-файл логотипа'),
    ]);

    


