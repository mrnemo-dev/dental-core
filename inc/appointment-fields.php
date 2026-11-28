<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', 'dental_register_appointment_fields');

function dental_register_appointment_fields() {
    Container::make('post_meta', 'Блок формы записи')
        ->where('post_type', '=', 'page')
        ->where('post_template', '=', 'page-home.php')
        ->add_tab('Форма записи', [
            Field::make('text', 'crb_appointment_title', 'Заголовок')
                ->set_default_value('Оставьте заявку'),
            Field::make('textarea', 'crb_appointment_text', 'Текст под заголовком')
                ->set_rows(3)
                ->set_default_value('Перезвоним в течение 10 минут. Обсудим задачи, найдём оптимальное решение.'),
            Field::make('image', 'crb_appointment_bg', 'Фоновое изображение (параллакс)'),
            Field::make('text', 'crb_appointment_policy_url', 'URL страницы "Политика обработки ПД"')
                ->set_default_value('/privacy-policy/'),
        ]);
}