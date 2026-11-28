<?php
/**
 * Template Name: Контакты
 */

get_header();
the_post();

$map_html   = carbon_get_post_meta( get_the_ID(), 'crb_contacts_map' );
$map_height = (int) carbon_get_post_meta( get_the_ID(), 'crb_contacts_map_height' );
if ( ! $map_height ) $map_height = 500;

// Контакты из theme_options
$phone    = carbon_get_theme_option( 'crb_clinic_phone' );
$address  = carbon_get_theme_option( 'crb_clinic_address' );
$email    = carbon_get_theme_option( 'crb_footer_email' );
$schedule = carbon_get_theme_option( 'crb_footer_schedule' );

// Реквизиты из theme_options (те же, что в футере)
$legal_name     = carbon_get_theme_option( 'crb_footer_legal_name' );
$inn            = carbon_get_theme_option( 'crb_footer_inn' );
$ogrn           = carbon_get_theme_option( 'crb_footer_ogrn' );
$license_number = carbon_get_theme_option( 'crb_footer_license_number' );
$license_date   = carbon_get_theme_option( 'crb_footer_license_date' );
$privacy_link   = carbon_get_theme_option( 'crb_footer_privacy_link' ) ?: '/privacy-policy/';

// Собираем юр.строку
$legal_parts = [];
if ( $legal_name ) $legal_parts[] = esc_html( $legal_name );
if ( $inn )        $legal_parts[] = 'ИНН: ' . esc_html( $inn );
if ( $ogrn )       $legal_parts[] = 'ОГРН: ' . esc_html( $ogrn );
$license_line = '';
if ( $license_number ) {
    $license_line = 'Лицензия № ' . esc_html( $license_number );
    if ( $license_date ) $license_line .= ' от ' . esc_html( $license_date );
}

// Соцсети (глобальные)
$socials = carbon_get_theme_option( 'crb_socials' );
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
    </div>
</section>

<!-- ОСНОВНОЙ БЛОК: КАРТА + КОНТАКТЫ + ФОРМА -->
<section class="contacts-main">
    <div class="contacts-main__inner">
        <div class="contacts-main__grid">

            <!-- ЛЕВАЯ КОЛОНКА: КАРТА + ИНФО -->
            <div class="contacts-main__left">

                <?php if ( $map_html ) : ?>
                    <div class="contacts-map" style="height: <?php echo esc_attr( $map_height ); ?>px;">
                        <?php echo $map_html; ?>
                    </div>
                <?php endif; ?>

                <div class="contacts-info">
                    <?php if ( $phone ) : ?>
                        <div class="contacts-info__item">
                            <span class="contacts-info__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </span>
                            <div class="contacts-info__content">
                                <span class="contacts-info__label">Телефон</span>
                                <a href="tel:<?php echo esc_attr( str_replace( [' ', '(', ')', '-'], '', $phone ) ); ?>" class="contacts-info__value contacts-info__value--link">
                                    <?php echo esc_html( $phone ); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $address ) : ?>
                        <div class="contacts-info__item">
                            <span class="contacts-info__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            </span>
                            <div class="contacts-info__content">
                                <span class="contacts-info__label">Адрес</span>
                                <span class="contacts-info__value"><?php echo esc_html( $address ); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $email ) : ?>
                        <div class="contacts-info__item">
                            <span class="contacts-info__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </span>
                            <div class="contacts-info__content">
                                <span class="contacts-info__label">Email</span>
                                <a href="mailto:<?php echo esc_attr( $email ); ?>" class="contacts-info__value contacts-info__value--link">
                                    <?php echo esc_html( $email ); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $schedule ) : ?>
                        <div class="contacts-info__item">
                            <span class="contacts-info__icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </span>
                            <div class="contacts-info__content">
                                <span class="contacts-info__label">Режим работы</span>
                                <span class="contacts-info__value"><?php echo nl2br( esc_html( $schedule ) ); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ПРАВАЯ КОЛОНКА: ФОРМА -->
            <div class="contacts-main__right">
                <div class="contacts-form-wrap">
                    <h2 class="contacts-form-wrap__title">Записаться на приём</h2>
                    <p class="contacts-form-wrap__text">Оставьте заявку — перезвоним в течение 10 минут</p>

                    <form class="contacts-form" id="contactsForm">
                        <?php wp_nonce_field( 'dental_appointment_nonce', 'nonce' ); ?>

                        <div class="contacts-form__field">
                            <label>Ваше имя <span class="required">*</span></label>
                            <input type="text" name="name" required placeholder="Иван Иванов">
                        </div>

                        <div class="contacts-form__field">
                            <label>Телефон <span class="required">*</span></label>
                            <input type="tel" name="phone" required placeholder="+7 (999) 123-45-67">
                        </div>

                        <div class="contacts-form__field">
                            <label>Комментарий</label>
                            <textarea name="comment" rows="3" placeholder="Удобное время, вопросы..."></textarea>
                        </div>

                        <div class="contacts-form__consent">
                            <label class="checkbox">
                                <input type="checkbox" name="consent" required>
                                <span class="checkbox__mark"></span>
                                <span>Я согласен на <a href="<?php echo esc_url( $privacy_link ); ?>" target="_blank">обработку персональных данных</a></span>
                            </label>
                        </div>

                        <button type="submit" class="contacts-form__submit">Отправить</button>
                        <div class="contacts-form__message appointment__message"></div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- РЕКВИЗИТЫ -->
<?php if ( ! empty( $legal_parts ) || $license_line ) : ?>
<section class="contacts-requisites">
    <div class="contacts-requisites__inner">
        <h2 class="contacts-requisites__title">Реквизиты</h2>
        <div class="contacts-requisites__content">
            <?php if ( ! empty( $legal_parts ) ) : ?>
                <p><?php echo implode( ' · ', $legal_parts ); ?></p>
            <?php endif; ?>
            <?php if ( $license_line ) : ?>
                <p><?php echo $license_line; ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>