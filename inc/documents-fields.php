<?php
/**
 * Поля для CPT «Документы»
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'dental_register_document_fields' );

function dental_register_document_fields() {
    Container::make( 'post_meta', 'Настройки документа' )
        ->where( 'post_type', '=', 'document' )
        ->add_fields( [
            Field::make( 'file', 'crb_document_file', 'Файл документа' )
                ->set_help_text( 'PDF, Word или изображение' )
                ->set_type( [ 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png' ] ),
        ] );
}