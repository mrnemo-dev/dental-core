<?php
/**
 * Хлебные крошки — рендер HTML
 *
 * Данные берёт из dental_get_breadcrumbs() (inc/breadcrumbs.php).
 */

if ( is_front_page() ) {
    return;
}

$crumbs = dental_get_breadcrumbs();

if ( count( $crumbs ) <= 1 ) {
    return;
}
?>

<nav class="breadcrumbs" aria-label="Хлебные крошки">
    <div class="breadcrumbs__inner">
        <?php foreach ( $crumbs as $i => $crumb ) : ?>
            <?php if ( $i > 0 ) : ?>
                <span class="breadcrumbs__sep" aria-hidden="true">/</span>
            <?php endif; ?>

            <?php if ( ! empty( $crumb['url'] ) ) : ?>
                <a href="<?php echo esc_url( $crumb['url'] ); ?>" class="breadcrumbs__link">
                    <?php echo esc_html( $crumb['title'] ); ?>
                </a>
            <?php else : ?>
                <span class="breadcrumbs__current" aria-current="page">
                    <?php echo esc_html( $crumb['title'] ); ?>
                </span>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</nav>