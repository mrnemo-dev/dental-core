<?php
/**
 * Футер — средняя зона: 3 колонки меню + контакты
 *
 * Колонки 1–3 = wp_nav_menu (клиент управляет из «Внешний вид → Меню»).
 * Колонка 4 = контакты из theme_options (телефон, адрес) + footer-fields (email, режим).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$phone    = carbon_get_theme_option( 'crb_clinic_phone' );
$address  = carbon_get_theme_option( 'crb_clinic_address' );
$email    = carbon_get_theme_option( 'crb_footer_email' );
$schedule = carbon_get_theme_option( 'crb_footer_schedule' );

$col1_title = carbon_get_theme_option( 'crb_footer_col1_title' ) ?: 'Услуги';
$col2_title = carbon_get_theme_option( 'crb_footer_col2_title' ) ?: 'Пациенту';
$col3_title = carbon_get_theme_option( 'crb_footer_col3_title' ) ?: 'О клинике';
$col4_title = carbon_get_theme_option( 'crb_footer_col4_title' ) ?: 'Контакты';
?>

<div class="footer-main">
    <div class="footer-main__inner">
        <div class="footer-main__grid">

            <!-- Колонка 1: Услуги -->
            <div class="footer-main__col">
                <h3 class="footer-main__title"><?php echo esc_html( $col1_title ); ?></h3>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer-services',
                    'container'      => false,
                    'menu_class'     => 'footer-main__menu',
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ] );
                ?>
            </div>

            <!-- Колонка 2: Пациенту -->
            <div class="footer-main__col">
                <h3 class="footer-main__title"><?php echo esc_html( $col2_title ); ?></h3>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer-patients',
                    'container'      => false,
                    'menu_class'     => 'footer-main__menu',
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ] );
                ?>
            </div>

            <!-- Колонка 3: О клинике -->
            <div class="footer-main__col">
                <h3 class="footer-main__title"><?php echo esc_html( $col3_title ); ?></h3>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer-about',
                    'container'      => false,
                    'menu_class'     => 'footer-main__menu',
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ] );
                ?>
            </div>

            <!-- Колонка 4: Контакты -->
            <div class="footer-main__col footer-main__col--contacts">
                <h3 class="footer-main__title"><?php echo esc_html( $col4_title ); ?></h3>

                <?php if ( $phone ) : ?>
                    <a href="tel:<?php echo esc_attr( str_replace( [ ' ', '(', ')', '-' ], '', $phone ) ); ?>" class="footer-main__phone">
                        <?php echo esc_html( $phone ); ?>
                    </a>
                <?php endif; ?>

                <?php if ( $address ) : ?>
                    <div class="footer-main__contact-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span><?php echo esc_html( $address ); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ( $email ) : ?>
                    <a href="mailto:<?php echo esc_attr( $email ); ?>" class="footer-main__contact-row">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <span><?php echo esc_html( $email ); ?></span>
                    </a>
                <?php endif; ?>

                <?php if ( $schedule ) : ?>
                    <div class="footer-main__contact-row footer-main__contact-row--schedule">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        <span><?php echo nl2br( esc_html( $schedule ) ); ?></span>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>