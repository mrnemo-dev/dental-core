<?php
/**
 * CF-поля для страницы «О клинике»
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'dental_register_about_fields' );
function dental_register_about_fields() {

    Container::make( 'post_meta', 'Настройки страницы «О клинике»' )
        ->where( 'post_type', '=', 'page' )
        ->where( 'post_template', '=', 'page-about.php' )

        // ─── HERO ───
        ->add_tab( 'Hero', [
            Field::make( 'image', 'crb_about_hero_bg', 'Фоновое изображение' )
                ->set_help_text( 'Большое фото на всю ширину hero' ),
            Field::make( 'text', 'crb_about_hero_title', 'Заголовок' )
                ->set_help_text( 'Если пусто — берётся заголовок страницы' ),
            Field::make( 'textarea', 'crb_about_hero_subtitle', 'Подзаголовок' )
                ->set_rows( 2 ),
        ] )

        // ─── ЦИФРЫ ───
        ->add_tab( 'Цифры', [
            Field::make( 'complex', 'crb_about_stats', 'Цифры о клинике' )
                ->add_fields( [
                    Field::make( 'text', 'stat_title', 'Заголовок' )
                        ->set_help_text( 'Например: Лет опыта' ),
                    Field::make( 'text', 'stat_value', 'Значение (число)' )
                        ->set_help_text( 'Только число. Например: 12' ),
                    Field::make( 'text', 'stat_suffix', 'Суффикс' )
                        ->set_help_text( 'Например: лет, +, к' ),
                    Field::make( 'text', 'stat_bar', 'Шкала, % (0-100)' )
                        ->set_help_text( 'Визуальная шкала под числом' ),
                ] ),
        ] )

        // ─── ПРЕИМУЩЕСТВА ───
        ->add_tab( 'Преимущества', [
            Field::make( 'complex', 'crb_about_advantages', 'Преимущества' )
                ->set_layout( 'tabbed-horizontal' )
                ->set_max( 4 )
                ->add_fields( [
                    Field::make( 'image', 'icon', 'Иконка (SVG/PNG)' ),
                    Field::make( 'text', 'title', 'Заголовок' ),
                    Field::make( 'textarea', 'text', 'Описание' )->set_rows( 2 ),
                ] ),
        ] );
}