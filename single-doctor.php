<?php
/**
 * Страница одного врача — /vrachi/{slug}/
 */

get_header();

if ( ! have_posts() ) {
    get_footer();
    return;
}

the_post();

$doctor_id   = get_the_ID();
$name        = get_the_title();
$position    = carbon_get_post_meta( $doctor_id, 'crb_doctor_position' );
$experience  = carbon_get_post_meta( $doctor_id, 'crb_doctor_experience' );
$price       = carbon_get_post_meta( $doctor_id, 'crb_doctor_price' );
$quote       = carbon_get_post_meta( $doctor_id, 'crb_doctor_quote' );
$education   = carbon_get_post_meta( $doctor_id, 'crb_doctor_education' );
$certs       = carbon_get_post_meta( $doctor_id, 'crb_doctor_certificates' );
$schedule    = carbon_get_post_meta( $doctor_id, 'crb_doctor_schedule' );

$specialties = get_the_terms( $doctor_id, 'doctor_specialty' );
if ( is_wp_error( $specialties ) ) {
    $specialties = [];
}

$photo_id = get_post_thumbnail_id( $doctor_id );

// ─── Услуги врача (обратный запрос) ───
$doctor_services = [];
$all_services    = get_posts( [
    'post_type'      => 'service',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
] );

foreach ( $all_services as $service ) {
    $doctors_raw = carbon_get_post_meta( $service->ID, 'crb_service_doctors' );
    if ( empty( $doctors_raw ) ) {
        continue;
    }
    foreach ( $doctors_raw as $item ) {
        if ( ! empty( $item['id'] ) && (int) $item['id'] === $doctor_id ) {
            $doctor_services[] = $service;
            break;
        }
    }
}
?>
<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
<!-- HERO -->
<section class="doctor-hero">
    <div class="doctor-hero__inner">

        <div class="doctor-hero__photo-wrap">
            <?php if ( $photo_id ) : ?>
                <?php echo wp_get_attachment_image( $photo_id, 'large', false, [
                    'class' => 'doctor-hero__photo',
                    'alt'   => $name,
                ] ); ?>
            <?php else : ?>
                <div class="doctor-hero__photo-placeholder">Фото врача</div>
            <?php endif; ?>
        </div>

        <div class="doctor-hero__content">
            <?php if ( ! empty( $specialties ) ) : ?>
                <div class="doctor-hero__specialties">
                    <?php foreach ( $specialties as $term ) : ?>
                        <a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="doctor-hero__specialty">
                            <?php echo esc_html( $term->name ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h1 class="doctor-hero__name"><?php echo esc_html( $name ); ?></h1>

            <?php if ( $position ) : ?>
                <p class="doctor-hero__position"><?php echo esc_html( $position ); ?></p>
            <?php endif; ?>

            <?php if ( $experience || $price ) : ?>
                <div class="doctor-hero__meta">
                    <?php if ( $experience ) : ?>
                        <div class="doctor-hero__meta-item">
                            <span class="doctor-hero__meta-label">Стаж</span>
                            <span class="doctor-hero__meta-value"><?php echo esc_html( $experience ); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ( $price ) : ?>
                        <div class="doctor-hero__meta-item">
                            <span class="doctor-hero__meta-label">Приём</span>
                            <span class="doctor-hero__meta-value"><?php echo esc_html( $price ); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="doctor-hero__actions">
                <a href="#" class="doctor-hero__cta" data-open-modal="appointment">Записаться к врачу</a>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>" class="doctor-hero__back">
                    ← Все врачи
                </a>
            </div>
        </div>

    </div>
</section>

<!-- КОНТЕНТ + ЦИТАТА -->
<section class="doctor-content">
    <div class="doctor-content__inner">

        <?php if ( $quote ) : ?>
            <blockquote class="doctor-quote">
                <p class="doctor-quote__text">«<?php echo esc_html( $quote ); ?>»</p>
                <cite class="doctor-quote__author">— <?php echo esc_html( $name ); ?></cite>
            </blockquote>
        <?php endif; ?>

        <?php if ( get_the_content() ) : ?>
            <div class="doctor-content__text">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ОБРАЗОВАНИЕ -->
<?php if ( ! empty( $education ) ) : ?>
<section class="doctor-education">
    <div class="doctor-education__inner">
        <h2 class="doctor-section-title">Образование</h2>
        <ul class="doctor-education__list">
            <?php foreach ( $education as $item ) :
                $inst = $item['institution'] ?? '';
                $year = $item['year'] ?? '';
                $spec = $item['specialty'] ?? '';
            ?>
                <li class="doctor-education__item">
                    <?php if ( $year ) : ?>
                        <span class="doctor-education__year"><?php echo esc_html( $year ); ?></span>
                    <?php endif; ?>
                    <div class="doctor-education__body">
                        <?php if ( $inst ) : ?>
                            <strong class="doctor-education__institution"><?php echo esc_html( $inst ); ?></strong>
                        <?php endif; ?>
                        <?php if ( $spec ) : ?>
                            <span class="doctor-education__specialty"><?php echo esc_html( $spec ); ?></span>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<!-- СЕРТИФИКАТЫ -->
<?php if ( ! empty( $certs ) ) :
    $certs_count = count( $certs );
    $use_slider  = $certs_count > 3;
?>
<section class="doctor-certs">
    <div class="doctor-certs__inner">

        <div class="doctor-certs__header">
            <h2 class="doctor-section-title">Сертификаты</h2>

            <?php if ( $use_slider ) : ?>
                <div class="doctor-certs__nav">
                    <button class="doctor-certs__prev" aria-label="Предыдущий сертификат">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="doctor-certs__next" aria-label="Следующий сертификат">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <?php
        // helper-замыкание для карточки, чтобы не дублировать разметку
        $render_cert = function ( $cert ) {
            $c_title   = $cert['title'] ?? '';
            $c_year    = $cert['year'] ?? '';
            $image_id  = $cert['image'] ?? '';
            $full_url = $image_id ? wp_get_attachment_url( $image_id ) : '';
            if ( ! $image_id || ! $full_url ) return;
            ?>
            <a href="<?php echo esc_url( $full_url ); ?>" target="_blank" rel="noopener" class="doctor-cert">
                <div class="doctor-cert__image-wrap">
                    <?php echo wp_get_attachment_image( $image_id, 'large', false, [
                        'class'   => 'doctor-cert__image',
                        'alt'     => $c_title,
                        'loading' => 'lazy',
                    ] ); ?>
                </div>
                <div class="doctor-cert__body">
                    <?php if ( $c_title ) : ?><h3 class="doctor-cert__title"><?php echo esc_html( $c_title ); ?></h3><?php endif; ?>
                    <?php if ( $c_year ) : ?><span class="doctor-cert__year"><?php echo esc_html( $c_year ); ?></span><?php endif; ?>
                </div>
            </a>
            <?php
        };
        ?>

        <?php if ( $use_slider ) : ?>
            <div class="doctor-certs__slider swiper" id="doctorCertsSlider">
                <div class="swiper-wrapper">
                    <?php foreach ( $certs as $cert ) : ?>
                        <div class="swiper-slide">
                            <?php $render_cert( $cert ); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else : ?>
            <div class="doctor-certs__grid">
                <?php foreach ( $certs as $cert ) : ?>
                    <div class="doctor-certs__cell">
                        <?php $render_cert( $cert ); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
<?php endif; ?>

<!-- УСЛУГИ ВРАЧА -->
<?php if ( ! empty( $doctor_services ) ) :
    $services_count = count( $doctor_services );
    $has_services_slider = $services_count > 4;
?>
<section class="doctor-services">
    <div class="doctor-services__inner">

        <div class="doctor-services__header">
            <h2 class="doctor-section-title">Услуги врача</h2>

            <?php if ( $has_services_slider ) : ?>
                <div class="doctor-services__nav">
                    <button class="doctor-services__prev" aria-label="Предыдущая услуга">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="doctor-services__next" aria-label="Следующая услуга">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <div class="doctor-services__slider swiper"
             id="doctorServicesSlider"
             data-count="<?php echo esc_attr( $services_count ); ?>">
            <div class="swiper-wrapper">
                <?php foreach ( $doctor_services as $service ) :
                    $s_photo_id  = get_post_thumbnail_id( $service->ID );
                    $s_photo_url = $s_photo_id ? wp_get_attachment_image_url( $s_photo_id, 'medium' ) : '';
                    $s_icon_id   = carbon_get_post_meta( $service->ID, 'crb_service_icon' );
                    $s_icon_url  = $s_icon_id ? wp_get_attachment_image_url( $s_icon_id, 'full' ) : '';
                    $s_price     = carbon_get_post_meta( $service->ID, 'crb_service_price_from' );
                    $s_duration  = carbon_get_post_meta( $service->ID, 'crb_service_duration' );

                    $meta_parts = [];
                    if ( $s_price )    $meta_parts[] = 'от ' . $s_price;
                    if ( $s_duration ) $meta_parts[] = $s_duration;
                ?>
                    <div class="swiper-slide">
                        <a href="<?php echo esc_url( get_permalink( $service->ID ) ); ?>" class="services__card">
                            <div class="services__card-top">
                                <div class="services__preview">
                                    <?php if ( $s_icon_url ) : ?>
                                        <img src="<?php echo esc_url( $s_icon_url ); ?>" alt="" class="services__preview-icon">
                                    <?php elseif ( $s_photo_url ) : ?>
                                        <img src="<?php echo esc_url( $s_photo_url ); ?>" alt="<?php echo esc_attr( $service->post_title ); ?>" class="services__preview-img">
                                    <?php endif; ?>
                                </div>
                                <span class="services__arrow">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </span>
                            </div>
                            <h3 class="services__card-title"><?php echo esc_html( $service->post_title ); ?></h3>
                            <?php if ( ! empty( $meta_parts ) ) : ?>
                                <p class="services__card-sub"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></p>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
<?php endif; ?>

<!-- РАСПИСАНИЕ -->
<?php if ( ! empty( $schedule ) ) : ?>
<section class="doctor-schedule">
    <div class="doctor-schedule__inner">
        <h2 class="doctor-section-title">Расписание</h2>
        <table class="doctor-schedule__table">
            <tbody>
                <?php foreach ( $schedule as $row ) :
                    $day   = $row['day'] ?? '';
                    $hours = $row['hours'] ?? '';
                    if ( ! $day && ! $hours ) continue;
                ?>
                    <tr class="doctor-schedule__row">
                        <td class="doctor-schedule__day"><?php echo esc_html( $day ); ?></td>
                        <td class="doctor-schedule__hours"><?php echo esc_html( $hours ); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/reviews-block', null, [ 'context' => 'doctor', 'object_id' => get_the_ID(), 'limit' => 12 ] ); ?>

<!-- НАШИ РАБОТЫ -->
<?php
$doctor_works = dental_get_works( 'doctor', $doctor_id );
if ( ! empty( $doctor_works ) ) {
    get_template_part( 'template-parts/works-block', null, [
        'works' => $doctor_works,
        'title' => 'Работы врача',
    ] );
}
?>

<!-- CTA -->
<section class="doctor-cta">
    <div class="doctor-cta__inner">
        <h2 class="doctor-cta__title">Записаться к врачу</h2>
        <p class="doctor-cta__text">Оставьте заявку — мы перезвоним и подберём удобное время</p>
        <a href="#" class="doctor-cta__btn" data-open-modal="appointment">Оставить заявку</a>
    </div>
</section>

<?php get_footer(); ?>