<?php
/**
 * CF-поля для страницы «Акции»
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'dental_register_promotions_fields' );
function dental_register_promotions_fields() {

    Container::make( 'post_meta', 'Акции' )
        ->where( 'post_type', '=', 'page' )
        ->where( 'post_template', '=', 'page-promotions.php' )
        ->add_fields( [

            Field::make( 'complex', 'crb_promotions_items', 'Акции' )
                ->add_fields( [
                    Field::make( 'text', 'promo_title', 'Название акции' ),

                    Field::make( 'image', 'promo_image', 'Изображение' )
                        ->set_help_text( 'Горизонтальное фото, рекомендуемое 1200×600' ),

                    Field::make( 'textarea', 'promo_desc', 'Краткое описание' )
                        ->set_rows( 3 )
                        ->set_help_text( '1–3 предложения для карточки' ),

                    Field::make( 'text', 'promo_discount', 'Скидка / бейдж' )
                        ->set_help_text( 'Например: −20%, Подарок, 3 000 ₽ скидка. Если пусто — без бейджа' ),

                    Field::make( 'date', 'promo_date_to', 'Действует до' )
                        ->set_help_text( 'Если дата прошла — акция скроется с сайта автоматически. Пусто = без срока' ),

                    Field::make( 'text', 'promo_link', 'Ссылка «Подробнее»' )
                        ->set_help_text( 'URL страницы с условиями или #modal-appointment. Пусто = карточка без ссылки' ),
                ] ),

        ] );
}