<?php
/**
 * Мега-меню «Услуги» — 3 колонки категорий
 */

$categories = get_terms( [
    'taxonomy'   => 'service_category',
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
] );

if ( is_wp_error( $categories ) || empty( $categories ) ) {
    return;
}

$cols = 3;
$rows = ceil( count( $categories ) / $cols );
?>

<div class="mega-menu-wrapper">
    <div class="mega-menu__grid">
        <?php foreach ( $categories as $i => $cat ) :
            $services = get_posts( [
                'post_type'      => 'service',
                'posts_per_page' => 6,
                'tax_query'      => [ [ 'taxonomy' => 'service_category', 'field' => 'term_id', 'terms' => $cat->term_id ] ],
                'orderby'        => 'title',
                'order'          => 'ASC',
            ] );

            $has_more = count( get_posts( [
                'post_type'      => 'service',
                'posts_per_page' => 7,
                'tax_query'      => [ [ 'taxonomy' => 'service_category', 'field' => 'term_id', 'terms' => $cat->term_id ] ],
                'fields'         => 'ids',
            ] ) ) > 6;
        ?>
            <div class="mega-menu__col">
                <h3 class="mega-menu__cat-title">
                    <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
                </h3>
                <ul class="mega-menu__list">
                    <?php foreach ( $services as $service ) : ?>
                        <li>
                            <a href="<?php echo esc_url( get_permalink( $service->ID ) ); ?>">
                                <?php echo esc_html( $service->post_title ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <?php if ( $has_more ) : ?>
                        <li class="mega-menu__more">
                            <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">Все услуги →</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</div>