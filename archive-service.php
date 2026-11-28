<?php
/**
 * Архив услуг — /uslugi/ и /service-category/{slug}/
 *
 * Один шаблон обслуживает:
 *   - архив CPT (все услуги)
 *   - страницу таксономии (услуги одной категории)
 */

get_header();

// Термины для табов (скрываем пустые)
$categories = get_terms( [
    'taxonomy'   => 'service_category',
    'hide_empty' => true,
] );
if ( is_wp_error( $categories ) ) {
    $categories = [];
}

// Активный терм — если это страница категории
$current_term_id = 0;
if ( is_tax( 'service_category' ) ) {
    $current_term_id = get_queried_object_id();
}

// Заголовок и SEO-текст зависят от контекста
if ( is_tax( 'service_category' ) ) {
    $term          = get_queried_object();
    $page_title    = $term->name;
    $page_subtitle = $term->description ?: 'Услуги по направлению «' . $term->name . '»';
    $seo_text      = carbon_get_term_meta( $term->term_id, 'crb_service_category_seo' );
} else {
    $page_title    = 'Наши услуги';
    $page_subtitle = 'Полный спектр стоматологических услуг для всей семьи';
    $seo_text      = carbon_get_theme_option( 'crb_services_archive_seo' );
}
?>
<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
<!-- HERO -->
<section class="services-archive-hero">
    <div class="services-archive-hero__inner">
        <h1 class="services-archive-hero__title"><?php echo esc_html( $page_title ); ?></h1>
        <p class="services-archive-hero__subtitle"><?php echo esc_html( $page_subtitle ); ?></p>
    </div>
</section>

<!-- ФИЛЬТР -->
<?php if ( ! empty( $categories ) ) : ?>
<section class="services-filter">
    <div class="services-filter__inner">
        <div class="services-filter__list">

            <a href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>"
               class="services-filter__item <?php echo 0 === $current_term_id ? 'is-active' : ''; ?>">
                Все
            </a>

            <?php foreach ( $categories as $term ) : ?>
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"
                   class="services-filter__item <?php echo $current_term_id === $term->term_id ? 'is-active' : ''; ?>">
                    <?php echo esc_html( $term->name ); ?>
                </a>
            <?php endforeach; ?>

        </div>
    </div>
</section>
<?php endif; ?>

<!-- СЕТКА УСЛУГ -->
<section class="services-archive">
    <div class="services-archive__inner">
        <?php if ( have_posts() ) : ?>

            <div class="services-archive__grid">
                <?php while ( have_posts() ) : the_post();
                    $service_id = get_the_ID();
                    $photo_id   = get_post_thumbnail_id( $service_id );
                    $photo_url  = $photo_id ? wp_get_attachment_image_url( $photo_id, 'medium' ) : '';
                    $price      = carbon_get_post_meta( $service_id, 'crb_service_price_from' );
                    $duration   = carbon_get_post_meta( $service_id, 'crb_service_duration' );

                    // Мета-строка под заголовком: «от 3 500 ₽ · 30 мин»
                    $meta_parts = [];
                    if ( $price ) {
                        $meta_parts[] = 'от ' . $price;
                    }
                    if ( $duration ) {
                        $meta_parts[] = $duration;
                    }
                ?>
                    <a href="<?php the_permalink(); ?>" class="services__card">
                        <div class="services__card-top">
                            <div class="services__preview">
                                <?php if ( $photo_url ) : ?>
                                    <img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="services__preview-img">
                                <?php endif; ?>
                            </div>
                            <span class="services__arrow">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </span>
                        </div>

                        <h3 class="services__card-title"><?php the_title(); ?></h3>

                        <?php if ( ! empty( $meta_parts ) ) : ?>
                            <p class="services__card-sub"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></p>
                        <?php endif; ?>
                    </a>
                <?php endwhile; ?>
            </div>

            <?php
            the_posts_pagination( [
                'mid_size'  => 2,
                'prev_text' => '←',
                'next_text' => '→',
                'class'     => 'services-archive__pagination',
            ] );
            ?>

        <?php else : ?>
            <div class="services-archive__empty">
                <p>В этой категории пока нет отдельных услуг — но мы уже работаем над наполнением.</p>
                <p>А пока — оставьте заявку, и мы подберём для вас подходящее решение.</p>
                <a href="#" class="services-archive__empty-cta" data-open-modal="appointment">Записаться на консультацию</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- SEO-ТЕКСТ -->
<?php if ( $seo_text ) : ?>
<section class="services-archive-seo">
    <div class="services-archive-seo__inner">
        <div class="services-archive-seo__text">
            <?php echo apply_filters( 'the_content', $seo_text ); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="services-archive-cta">
    <div class="services-archive-cta__inner">
        <h2 class="services-archive-cta__title">Не нашли нужную услугу?</h2>
        <p class="services-archive-cta__text">Оставьте заявку — подберём лечение под вашу задачу</p>
        <a href="#" class="services-archive-cta__btn" data-open-modal="appointment">Записаться</a>
    </div>
</section>

<?php get_footer(); ?>