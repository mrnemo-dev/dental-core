<?php
/**
 * Футер — нижняя зона: юр.инфо + политика + copyright
 *
 * Copyright поддерживает плейсхолдеры {year} и {site_name}.
 * Юр.строка собирается из заполненных полей (пустые не выводятся).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$legal_name     = carbon_get_theme_option( 'crb_footer_legal_name' );
$inn            = carbon_get_theme_option( 'crb_footer_inn' );
$ogrn           = carbon_get_theme_option( 'crb_footer_ogrn' );
$license_number = carbon_get_theme_option( 'crb_footer_license_number' );
$license_date   = carbon_get_theme_option( 'crb_footer_license_date' );
$privacy_link   = carbon_get_theme_option( 'crb_footer_privacy_link' );
$copyright_raw  = carbon_get_theme_option( 'crb_footer_copyright' );

// Copyright: подстановка плейсхолдеров
$copyright = $copyright_raw ?: '© {year} {site_name}. Все права защищены.';
$copyright = str_replace(
    [ '{year}', '{site_name}' ],
    [ date( 'Y' ), get_bloginfo( 'name' ) ],
    $copyright
);

// Юр.строка: собираем только заполненные части
$legal_parts = [];
if ( $legal_name ) {
    $legal_parts[] = esc_html( $legal_name );
}
if ( $inn ) {
    $legal_parts[] = 'ИНН: ' . esc_html( $inn );
}
if ( $ogrn ) {
    $legal_parts[] = 'ОГРН: ' . esc_html( $ogrn );
}

$license_parts = [];
if ( $license_number ) {
    $license_parts[] = 'Лицензия № ' . esc_html( $license_number );
}
if ( $license_date ) {
    $license_parts[] = 'от ' . esc_html( $license_date );
}
$license_line = implode( ' ', $license_parts );
?>

<div class="footer-bottom">
    <div class="footer-bottom__inner">

        <?php if ( ! empty( $legal_parts ) || $license_line ) : ?>
            <div class="footer-bottom__legal">
                <?php if ( ! empty( $legal_parts ) ) : ?>
                    <span class="footer-bottom__legal-line"><?php echo implode( ' · ', $legal_parts ); ?></span>
                <?php endif; ?>
                <?php if ( $license_line ) : ?>
                    <span class="footer-bottom__legal-line"><?php echo $license_line; ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="footer-bottom__bottom">
            <?php if ( $privacy_link ) : ?>
                <a href="<?php echo esc_url( $privacy_link ); ?>" class="footer-bottom__link">
                    Политика конфиденциальности
                </a>
            <?php endif; ?>
            <span class="footer-bottom__copyright"><?php echo esc_html( $copyright ); ?></span>
        </div>

    </div>
</div>