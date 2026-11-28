<?php
/**
 * Футер — верхняя зона: лого + краткое описание + CTA
 *
 * Лого: приоритет футерному, если пусто — fallback на лого из хедера.
 * CTA ведёт на якорь формы записи (#appointment) по умолчанию.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Если верхняя зона отключена в админке — не рендерим ничего
if ( ! carbon_get_theme_option( 'crb_footer_enable_top' ) ) {
    return;
}

// Лого: сначала ищем футерное, если нет — берём хедерное
$footer_logo_id = carbon_get_theme_option( 'crb_footer_logo' );
$header_logo_id = carbon_get_theme_option( 'crb_logo' );
$logo_id        = $footer_logo_id ? $footer_logo_id : $header_logo_id;

// Текст и CTA с дефолтами (если клиент очистил поле — не рисуем пустоту)
$description = carbon_get_theme_option( 'crb_footer_description' );
$cta_text    = carbon_get_theme_option( 'crb_footer_cta_text' );
$cta_link    = carbon_get_theme_option( 'crb_footer_cta_link' );

if ( ! $cta_text ) {
    $cta_text = 'Записаться';
}
if ( ! $cta_link ) {
    $cta_link = '#appointment';
}
?>

<div class="footer-top">
    <div class="footer-top__inner">

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-top__logo">
            <?php if ( $logo_id ) : ?>
                <?php
                echo wp_get_attachment_image(
                    $logo_id,
                    'full',
                    false,
                    [
                        'class' => 'footer-top__logo-img',
                        'alt'   => get_bloginfo( 'name' ),
                    ]
                );
                ?>
            <?php else : ?>
                <span class="footer-top__logo-emoji">🦷</span>
            <?php endif; ?>

            <?php
            $clinic_name     = carbon_get_theme_option( 'crb_clinic_name' );
            $clinic_subtitle = carbon_get_theme_option( 'crb_clinic_subtitle' );
            ?>
            <?php if ( $clinic_name || $clinic_subtitle ) : ?>
                <div class="footer-top__logo-text">
                    <?php if ( $clinic_name ) : ?>
                        <span class="footer-top__logo-title"><?php echo esc_html( $clinic_name ); ?></span>
                    <?php endif; ?>
                    <?php if ( $clinic_subtitle ) : ?>
                        <span class="footer-top__logo-subtitle"><?php echo esc_html( $clinic_subtitle ); ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </a>

        <?php if ( $description ) : ?>
            <div class="footer-top__description">
                <?php echo nl2br( esc_html( $description ) ); ?>
            </div>
        <?php endif; ?>

        <?php if ( $cta_text ) : ?>
            <?php $is_modal = empty( $cta_link ) || $cta_link === '#appointment'; ?>
            <a href="<?php echo esc_url( $cta_link ); ?>" class="footer-top__cta" <?php if ( $is_modal ) : ?>data-open-modal="appointment"<?php endif; ?>>
                <?php echo esc_html( $cta_text ); ?>
            </a>
        <?php endif; ?>

    </div>
</div>