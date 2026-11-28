<?php
/**
 * Дисклеймер-бар
 *
 * Desktop — fixed внизу, всегда виден (медицинская реклама: 38-ФЗ).
 * Mobile — после футера в потоке, уезжает при скролле.
 * Padding-bottom на body компенсирует высоту бара на десктопе (JS).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! carbon_get_theme_option( 'crb_disclaimer_enable' ) ) {
    return;
}

$text = carbon_get_theme_option( 'crb_disclaimer_text' );
if ( ! $text ) {
    $text = 'Имеются противопоказания. Необходима консультация специалиста.';
}
?>

<div class="disclaimer-bar" id="disclaimerBar">
    <p class="disclaimer-bar__text"><?php echo esc_html( $text ); ?></p>
</div>