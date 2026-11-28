<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', 'dental_register_doctors_fields');

function dental_register_doctors_fields() {
    Container::make('post_meta', 'Блок врачей на главной')
        ->where('post_type', '=', 'page')
        ->where('post_template', '=', 'page-home.php')
        ->add_tab('Врачи', [
            Field::make('text', 'crb_doctors_title', 'Заголовок блока (H2)')
                ->set_default_value('Наши специалисты'),
            
            Field::make('textarea', 'crb_doctors_subtitle', 'Подзаголовок')
                ->set_rows(2)
                ->set_default_value('Врачи с опытом от 10 лет, регулярно повышающие квалификацию в Европе.'),

            Field::make('complex', 'crb_doctors_items', 'Карточки врачей')
                ->set_layout('tabbed-horizontal')
                ->add_fields([
                    Field::make('image', 'crb_doctor_photo', 'Фото врача'),
                    Field::make('text', 'crb_doctor_name', 'ФИО врача'),
                    Field::make('text', 'crb_doctor_role', 'Специализация')
                        ->set_help_text('Например: Стоматолог-терапевт'),
                    Field::make('text', 'crb_doctor_exp', 'Опыт (опционально)')
                        ->set_help_text('Например: Опыт 12 лет'),
                ]),

                    Field::make('text', 'crb_doctors_link_text', 'Текст ссылки "Все врачи"')
                        ->set_default_value('Все врачи клиники'),

                    Field::make('text', 'crb_doctors_link_url', 'URL ссылки "Все врачи"')
                        ->set_default_value('/vrachi/'),
        ]);
}