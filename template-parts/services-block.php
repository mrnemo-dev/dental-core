<?php
/**
 * Блок услуг на главной — показывает КАТЕГОРИИ услуг
 *
 * Фильтр: crb_service_category_show_on_home = yes
 * Сортировка: crb_service_category_order (ASC, пустые — в конец)
 * Клик по карточке → /service-category/{slug}/ — список услуг этой категории
 * Если категорий > 4 — кнопка «показать ещё»
 */

$title     = carbon_get_post_meta( get_the_ID(), 'crb_services_title' );
$subtitle  = carbon_get_post_meta( get_the_ID(), 'crb_services_subtitle' );
$link_text = carbon_get_post_meta( get_the_ID(), 'crb_services_link_text' );
$link_url  = carbon_get_post_meta( get_the_ID(), 'crb_services_link_url' );

// Запрос категорий для главной
$categories = get_terms( [
    'taxonomy'   => 'service_category',
    'hide_empty' => false,
    'meta_query' => [
        [
            'key'     => 'crb_service_category_show_on_home',
            'value'   => 'yes',
            'compare' => '=',
        ],
    ],
] );

if ( is_wp_error( $categories ) || empty( $categories ) ) {
    return;
}

// Сортировка: order ASC, пустые — в конец, при равенстве — по алфавиту
usort( $categories, function ( $a, $b ) {
    $order_a = (int) carbon_get_term_meta( $a->term_id, 'crb_service_category_order' );
    $order_b = (int) carbon_get_term_meta( $b->term_id, 'crb_service_category_order' );

    if ( 0 === $order_a && 0 !== $order_b ) return 1;
    if ( 0 !== $order_a && 0 === $order_b ) return -1;
    if ( $order_a === $order_b ) return strcmp( $a->name, $b->name );
    return $order_a - $order_b;
} );

$total    = count( $categories );
$has_more = $total > 4;

// Склонение «N услуг»
function dental_plural_services( $n ) {
    $n      = (int) $n;
    $mod10  = $n % 10;
    $mod100 = $n % 100;

    if ( 1 === $mod10 && 11 !== $mod100 ) {
        return $n . ' услуга';
    }
    if ( $mod10 >= 2 && $mod10 <= 4 && ( $mod100 < 12 || $mod100 > 14 ) ) {
        return $n . ' услуги';
    }
    return $n . ' услуг';
}
?>

<section class="services">
    <div class="services__container">

        <div class="services__header">
            <div class="services__header-text">
                <?php if ( $title ) : ?>
                    <h2 class="services__title"><?php echo esc_html( $title ); ?></h2>
                <?php endif; ?>
                <?php if ( $subtitle ) : ?>
                    <p class="services__subtitle"><?php echo esc_html( $subtitle ); ?></p>
                <?php endif; ?>
            </div>

            <?php if ( $link_text && $link_url ) : ?>
                <a href="<?php echo esc_url( $link_url ); ?>" class="services__all-link">
                    <?php echo esc_html( $link_text ); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            <?php endif; ?>
        </div>

        <div class="services__grid<?php echo $has_more ? ' has-more' : ''; ?>" id="servicesGrid">
            <?php foreach ( $categories as $index => $cat ) :
                $icon_id  = carbon_get_term_meta( $cat->term_id, 'crb_service_category_icon' );
                $icon_url = $icon_id ? wp_get_attachment_image_url( $icon_id, 'full' ) : '';
                $count    = (int) $cat->count;

                $is_extra = $has_more && $index >= 4;
            ?>
                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                   class="services__card<?php echo $is_extra ? ' is-hidden' : ''; ?>">

                    <div class="services__card-top">
                        <div class="services__preview">
                            <?php if ( $icon_url ) : ?>
                                <img src="<?php echo esc_url( $icon_url ); ?>" alt="" class="services__preview-icon">
                            <?php endif; ?>
                        </div>
                        <span class="services__arrow">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </span>
                    </div>

                    <h3 class="services__card-title"><?php echo esc_html( $cat->name ); ?></h3>

                    <?php if ( $count > 0 ) : ?>
                        <p class="services__card-sub"><?php echo esc_html( dental_plural_services( $count ) ); ?></p>
                    <?php endif; ?>

                </a>
            <?php endforeach; ?>
        </div>

        <?php if ( $has_more ) : ?>
            <button class="services__toggle" id="servicesToggle" aria-label="Показать ещё">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
        <?php endif; ?>

    </div>
</section>