<?php
/**
 * Template Name: Пациенту
 */
get_header();
the_post();
?>
<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
        <?php
        $subtitle = carbon_get_post_meta( get_the_ID(), 'crb_page_subtitle' );
        if ( $subtitle ) :
        ?>
            <p class="page-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- КОНТЕНТ -->
<section class="page-content">
    <div class="page-content__inner">
        <?php if ( get_the_content() ) : ?>
            <div class="page-content__text">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>