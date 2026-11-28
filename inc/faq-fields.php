<?php
/**
 * CF-поля для страницы «Вопросы и ответы»
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'dental_register_faq_fields' );
function dental_register_faq_fields() {

    Container::make( 'post_meta', 'Вопросы и ответы' )
        ->where( 'post_type', '=', 'page' )
        ->where( 'post_template', '=', 'page-faq.php' )
        ->add_fields( [

            Field::make( 'complex', 'crb_faq_items', 'Вопросы' )
                ->add_fields( [
                    Field::make( 'text', 'faq_question', 'Вопрос' ),
                    Field::make( 'rich_text', 'faq_answer', 'Ответ' ),
                ] ),

        ] );
}