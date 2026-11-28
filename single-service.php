<?php
/**
 * Страница одной услуги — /uslugi/{slug}/
 */

get_header();

if ( ! have_posts() ) {
    get_footer();
    return;
}

the_post();

$service_id        = get_the_ID();
$title             = get_the_title();
$short_desc        = carbon_get_post_meta( $service_id, 'crb_service_short_desc' );
$price_from        = carbon_get_post_meta( $service_id, 'crb_service_price_from' );
$duration          = carbon_get_post_meta( $service_id, 'crb_service_duration' );
$indications       = carbon_get_post_meta( $service_id, 'crb_service_indications' );
$contraindications = carbon_get_post_meta( $service_id, 'crb_service_contraindications' );
$stages            = carbon_get_post_meta( $service_id, 'crb_service_stages' );
$prices            = carbon_get_post_meta( $service_id, 'crb_service_prices' );
$faq               = carbon_get_post_meta( $service_id, 'crb_service_faq' );
$seo_text          = carbon_get_post_meta( $service_id, 'crb_service_seo' );
$doctors_raw       = carbon_get_post_meta( $service_id, 'crb_service_doctors' );
$photo_id          = get_post_thumbnail_id( $service_id );

$categories  = get_the_terms( $service_id, 'service_category' );
$primary_cat = ( ! empty( $categories ) && ! is_wp_error( $categories ) ) ? $categories[0] : null;

$doctor_ids = [];
if ( ! empty( $doctors_raw ) ) {
    foreach ( $doctors_raw as $item ) {
        if ( ! empty( $item['id'] ) ) {
            $doctor_ids[] = (int) $item['id'];
        }
    }
}
$doctors_count = count( $doctor_ids );
$has_doctors_slider = $doctors_count > 4;
?>

<!-- ХЛЕБНЫЕ КРОШКИ -->
<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="service-hero">
    <div class="service-hero__inner">

        <div class="service-hero__photo-wrap">
            <?php if ( $photo_id ) : ?>
                <?php echo wp_get_attachment_image( $photo_id, 'large', false, [
                    'class' => 'service-hero__photo',
                    'alt'   => $title,
                ] ); ?>
            <?php else : ?>
                <div class="service-hero__photo-placeholder">Фото услуги</div>
            <?php endif; ?>
        </div>

        <div class="service-hero__content">
            <h1 class="service-hero__title"><?php echo esc_html( $title ); ?></h1>

            <?php if ( $short_desc ) : ?>
                <p class="service-hero__desc"><?php echo esc_html( $short_desc ); ?></p>
            <?php endif; ?>

            <?php if ( $price_from || $duration ) : ?>
                <div class="service-hero__meta">
                    <?php if ( $price_from ) : ?>
                        <div class="service-hero__meta-item">
                            <span class="service-hero__meta-label">Стоимость</span>
                            <span class="service-hero__meta-value">от <?php echo esc_html( $price_from ); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ( $duration ) : ?>
                        <div class="service-hero__meta-item">
                            <span class="service-hero__meta-label">Длительность</span>
                            <span class="service-hero__meta-value"><?php echo esc_html( $duration ); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="service-hero__actions">
                <a href="#" class="service-hero__cta" data-open-modal="appointment" data-service="<?php echo esc_attr( $title ); ?>">
                    Записаться на приём
                </a>
                <?php if ( $prices ) : ?>
                    <a href="#service-prices" class="service-hero__link">Смотреть цены ↓</a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<!-- КОНТЕНТ -->
<?php if ( get_the_content() ) : ?>
<section class="service-content">
    <div class="service-content__inner">
        <div class="service-content__text">
            <?php the_content(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ПОКАЗАНИЯ / ПРОТИВОПОКАЗАНИЯ -->
<?php if ( $indications || $contraindications ) : ?>
<section class="service-info">
    <div class="service-info__inner">
        <div class="service-info__grid">
            <?php if ( $indications ) : ?>
                <div class="service-info__block service-info__block--indications">
                    <h2 class="service-info__title">Показания</h2>
                    <div class="service-info__content">
                        <?php echo apply_filters( 'the_content', $indications ); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( $contraindications ) : ?>
                <div class="service-info__block service-info__block--contra">
                    <h2 class="service-info__title">Противопоказания</h2>
                    <div class="service-info__content">
                        <?php echo apply_filters( 'the_content', $contraindications ); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ЭТАПЫ -->
<?php if ( ! empty( $stages ) ) : ?>
<section class="service-stages">
    <div class="service-stages__inner">
        <h2 class="service-section-title">Этапы лечения</h2>
        <div class="service-stages__grid">
            <?php foreach ( $stages as $i => $stage ) :
                $s_title = $stage['title'] ?? '';
                $s_desc  = $stage['desc'] ?? '';
                $s_time  = $stage['duration'] ?? '';
            ?>
                <div class="service-stage">
                    <span class="service-stage__num"><?php echo esc_html( $i + 1 ); ?></span>
                    <?php if ( $s_title ) : ?>
                        <h3 class="service-stage__title"><?php echo esc_html( $s_title ); ?></h3>
                    <?php endif; ?>
                    <?php if ( $s_desc ) : ?>
                        <p class="service-stage__desc"><?php echo esc_html( $s_desc ); ?></p>
                    <?php endif; ?>
                    <?php if ( $s_time ) : ?>
                        <span class="service-stage__time"><?php echo esc_html( $s_time ); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ЦЕНЫ -->
<?php if ( ! empty( $prices ) ) : ?>
<section class="service-prices" id="service-prices">
    <div class="service-prices__inner">
        <h2 class="service-section-title">Цены</h2>
        <div class="service-prices__table-wrap">
            <table class="service-prices__table">
                <thead>
                    <tr>
                        <th>Услуга</th>
                        <th>Цена</th>
                        <th>Время</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $prices as $row ) :
                        $name  = $row['name'] ?? '';
                        $price = $row['price'] ?? '';
                        $time  = $row['duration'] ?? '';
                        $note  = $row['note'] ?? '';
                    ?>
                        <tr>
                            <td>
                                <span class="service-prices__name"><?php echo esc_html( $name ); ?></span>
                                <?php if ( $note ) : ?>
                                    <span class="service-prices__note"><?php echo esc_html( $note ); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="service-prices__price"><?php echo esc_html( $price ); ?></td>
                            <td class="service-prices__time"><?php echo esc_html( $time ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ВРАЧИ -->
<?php if ( ! empty( $doctor_ids ) ) :
    $doctors_query = new WP_Query( [
        'post_type'      => 'doctor',
        'post__in'       => $doctor_ids,
        'orderby'        => 'post__in',
        'posts_per_page' => -1,
    ] );

    if ( $doctors_query->have_posts() ) :
?>
<section class="service-doctors">
    <div class="service-doctors__inner">

        <div class="service-doctors__header">
            <h2 class="service-section-title">Наши специалисты</h2>

            <?php if ( $has_doctors_slider ) : ?>
                <div class="service-doctors__nav">
                    <button class="service-doctors__prev" aria-label="Предыдущий врач">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="service-doctors__next" aria-label="Следующий врач">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <div class="service-doctors__slider swiper"
             id="serviceDoctorsSlider"
             data-count="<?php echo esc_attr( $doctors_count ); ?>">
            <div class="swiper-wrapper">
                <?php while ( $doctors_query->have_posts() ) : $doctors_query->the_post();
                    $doc_id   = get_the_ID();
                    $photo    = get_post_thumbnail_id( $doc_id );
                    $position = carbon_get_post_meta( $doc_id, 'crb_doctor_position' );
                    $exp      = carbon_get_post_meta( $doc_id, 'crb_doctor_experience' );

                    if ( ! $position ) {
                        $terms = get_the_terms( $doc_id, 'doctor_specialty' );
                        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                            $position = implode( ', ', wp_list_pluck( $terms, 'name' ) );
                        }
                    }
                ?>
                    <div class="swiper-slide">
                        <a href="<?php the_permalink(); ?>" class="doctor-card">
                            <div class="doctor-card__photo-wrap">
                                <?php if ( $photo ) : ?>
                                    <?php echo wp_get_attachment_image( $photo, 'medium_large', false, [
                                        'class' => 'doctor-card__photo',
                                        'alt'   => get_the_title(),
                                    ] ); ?>
                                <?php endif; ?>
                            </div>
                            <div class="doctor-card__info">
                                <h3 class="doctor-card__name"><?php the_title(); ?></h3>
                                <?php if ( $position ) : ?>
                                    <p class="doctor-card__role"><?php echo esc_html( $position ); ?></p>
                                <?php endif; ?>
                                <?php if ( $exp ) : ?>
                                    <p class="doctor-card__exp">Опыт: <?php echo esc_html( $exp ); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

    </div>
</section>
<?php
    endif;
    wp_reset_postdata();
endif;
?>

<?php get_template_part( 'template-parts/reviews-block', null, [ 'context' => 'service', 'object_id' => get_the_ID(), 'limit' => 12 ] ); ?>

<!-- НАШИ РАБОТЫ -->
<?php
$service_works = dental_get_works( 'service', $service_id );
if ( ! empty( $service_works ) ) {
    get_template_part( 'template-parts/works-block', null, [
        'works' => $service_works,
        'title' => 'Наши работы',
    ] );
}
?>

<!-- CTA -->
<section class="service-cta">
    <div class="service-cta__inner">
        <h2 class="service-cta__title">Записаться на <?php echo esc_html( mb_strtolower( $title ) ); ?></h2>
        <p class="service-cta__text">Оставьте заявку — мы перезвоним и подберём удобное время</p>
        <a href="#" class="service-cta__btn" data-open-modal="appointment" data-service="<?php echo esc_attr( $title ); ?>">Оставить заявку</a>
    </div>
</section>

<!-- SEO-ТЕКСТ -->
<?php if ( $seo_text ) : ?>
<section class="service-seo">
    <div class="service-seo__inner">
        <div class="service-seo__text">
            <?php echo apply_filters( 'the_content', $seo_text ); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FAQ -->
<?php if ( ! empty( $faq ) ) :
    $service_id_num = get_the_ID();
?>
<section class="service-faq">
    <div class="service-faq__inner">
        <h2 class="service-section-title">Частые вопросы</h2>

        <div class="faq">
            <?php foreach ( $faq as $i => $item ) :
                $q = $item['question'] ?? '';
                $a = $item['answer'] ?? '';
                if ( ! $q ) continue;

                $q_id = 'service-faq-' . $service_id_num . '-' . $i;
                $a_id = 'service-faq-answer-' . $service_id_num . '-' . $i;
            ?>
                <div class="faq__item">
                    <button
                        class="faq__question"
                        type="button"
                        aria-expanded="false"
                        aria-controls="<?php echo esc_attr( $a_id ); ?>"
                        id="<?php echo esc_attr( $q_id ); ?>"
                    >
                        <span class="faq__question-text"><?php echo esc_html( $q ); ?></span>
                        <svg class="faq__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <div class="faq__answer" id="<?php echo esc_attr( $a_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $q_id ); ?>">
                        <div class="faq__answer-inner">
                            <div class="faq__answer-content">
                                <?php echo apply_filters( 'the_content', $a ); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>