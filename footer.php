<?php
/**
 * Footer — сборка секций футера
 *
 * Здесь только вызовы partials. Логика каждой секции — в template-parts/footer/.
 * По мере готовности добавляем новые get_template_part() перед wp_footer().
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<footer class="site-footer">
    <?php get_template_part( 'template-parts/footer/footer-top' ); ?>
    <?php get_template_part( 'template-parts/footer/footer-main' ); ?>
    <?php get_template_part( 'template-parts/footer/footer-optional' ); ?>
    <?php get_template_part( 'template-parts/footer/footer-bottom' ); ?>
</footer>

<?php get_template_part( 'template-parts/disclaimer-bar' ); ?>
<?php get_template_part( 'template-parts/search-modal' ); ?>
<?php get_template_part( 'template-parts/appointment-modal' ); ?>

<?php get_template_part('template-parts/sticky-socials'); ?>

<?php wp_footer(); ?>
</body>
</html>