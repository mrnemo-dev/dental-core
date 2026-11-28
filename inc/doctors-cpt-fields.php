<?php
/**
 * CF-поля для CPT «Врач»
 *
 * Все поля опциональные — кроме ФИО (title) и фото (thumbnail),
 * которые уже есть в стандартном редакторе WP.
 * Специализация — через таксономию, не через поле.
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'dental_register_doctor_cpt_fields' );
function dental_register_doctor_cpt_fields() {

    Container::make( 'post_meta', 'Информация о враче' )
        ->where( 'post_type', '=', 'doctor' )
        ->add_tab( 'Основное', [

            Field::make( 'text', 'crb_doctor_position', 'Должность' )
                ->set_help_text( 'Например: Главный врач, Заведующий отделением' ),

            Field::make( 'text', 'crb_doctor_experience', 'Стаж' )
                ->set_help_text( 'Например: 12 лет' ),

            Field::make( 'text', 'crb_doctor_price', 'Цена приёма' )
                ->set_help_text( 'Например: от 2 500 ₽. Оставьте пустым, если не показывать' ),

            Field::make( 'textarea', 'crb_doctor_quote', 'Цитата / девиз' )
                ->set_rows( 3 )
                ->set_help_text( 'Показывается на странице врача под ФИО' ),

            Field::make( 'checkbox', 'crb_doctor_show_on_home', 'Показывать на главной' )
                ->set_default_value( false ),

        ] )
        ->add_tab( 'Образование', [

            Field::make( 'complex', 'crb_doctor_education', 'Образование' )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'institution', 'Учебное заведение' )
                        ->set_help_text( 'Например: МГМСУ им. Евдокимова' ),
                    Field::make( 'text', 'year', 'Год окончания' )
                        ->set_help_text( 'Например: 2012' ),
                    Field::make( 'text', 'specialty', 'Специальность' )
                        ->set_help_text( 'Например: Стоматология' ),
                ] ),

        ] )
        ->add_tab( 'Сертификаты', [

            Field::make( 'complex', 'crb_doctor_certificates', 'Сертификаты' )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'title', 'Название' )
                        ->set_help_text( 'Например: Имплантация Straumann' ),
                    Field::make( 'text', 'year', 'Год' ),
                    Field::make( 'image', 'image', 'Изображение (скан)' ),
                ] ),

        ] )
        ->add_tab( 'Расписание', [

            Field::make( 'complex', 'crb_doctor_schedule', 'Расписание' )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'day', 'День недели' )
                        ->set_help_text( 'Например: Понедельник' ),
                    Field::make( 'text', 'hours', 'Часы' )
                        ->set_help_text( 'Например: 9:00 – 18:00' ),
                ] ),

        ] );
}