<?php
/**
 * Template Name: Акции
 *
 * Акции из CF complex. Истёкшие по дате — не выводятся.
 * Сортировка: сначала срочные (ближайший date_to), потом бессрочные.
 */

get_header();
the_post();

$promotions = carbon_get_post_meta( get_the_ID(), 'crb_promotions_items' );

// Фильтр истёкших + сортировка
$active_promotions = [];
$today_ts = strtotime( gmdate( 'Y-m-d' ) );

if ( ! empty( $promotions ) ) {
    foreach ( $promotions as $promo ) {
        $date_to = $promo['promo_date_to'] ?? '';

        // Если дата задана и в прошлом — пропускаем
        if ( $date_to && strtotime( $date_to ) < $today_ts ) {
            continue;
        }

        $promo['_sort_ts'] = $date_to ? strtotime( $date_to ) : PHP_INT_MAX;
        $active_promotions[] = $promo;
    }

    // Сортировка: ближайший дедлайн — выше, бессрочные — в конце
    usort( $active_promotions, function ( $a, $b ) {
        return $a['_sort_ts'] - $b['_sort_ts'];
    } );
}
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
    </div>
</section>

<!-- КОНТЕНТ + АКЦИИ -->
<section class="page-content">
    <div class="page-content__inner">

        <?php if ( get_the_content() ) : ?>
            <div class="page-content__text">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $active_promotions ) ) : ?>
            <div class="promotions">
                <?php foreach ( $active_promotions as $promo ) :
                    $p_title    = $promo['promo_title'] ?? '';
                    $p_desc     = $promo['promo_desc'] ?? '';
                    $p_discount = $promo['promo_discount'] ?? '';
                    $p_date_to  = $promo['promo_date_to'] ?? '';
                    $p_link     = $promo['promo_link'] ?? '';
                    $image_id   = $promo['promo_image'] ?? '';
                    $image_url  = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : '';
                ?>
                    <div class="promotion-card<?php echo $p_link ? ' promotion-card--link' : ''; ?>">
                        <?php if ( $image_url ) : ?>
                            <div class="promotion-card__image-wrap">
                                <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $p_title ); ?>" class="promotion-card__image" loading="lazy">
                                <?php if ( $p_discount ) : ?>
                                    <span class="promotion-card__badge"><?php echo esc_html( $p_discount ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php elseif ( $p_discount ) : ?>
                            <div class="promotion-card__badge promotion-card__badge--noimage"><?php echo esc_html( $p_discount ); ?></div>
                        <?php endif; ?>

                        <div class="promotion-card__body">
                            <?php if ( $p_title ) : ?>
                                <h2 class="promotion-card__title"><?php echo esc_html( $p_title ); ?></h2>
                            <?php endif; ?>

                            <?php if ( $p_desc ) : ?>
                                <p class="promotion-card__desc"><?php echo esc_html( $p_desc ); ?></p>
                            <?php endif; ?>

                            <div class="promotion-card__footer">
                                <?php if ( $p_date_to ) : ?>
                                    <span class="promotion-card__date">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        До <?php echo esc_html( date_i18n( 'j F', strtotime( $p_date_to ) ) ); ?>
                                    </span>
                                <?php endif; ?>

                                <?php if ( $p_link ) : ?>
                                    <a href="<?php echo esc_url( $p_link ); ?>" class="promotion-card__link">
                                        Подробнее
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="promotions__empty">Сейчас активных акций нет. Заглядывайте позже — мы регулярно радуем пациентов.</p>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>