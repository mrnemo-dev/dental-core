<?php
/**
 * Стандартный шаблон простой страницы
 *
 * Используется для всех страниц, у которых нет своего шаблона:
 * Пациенту, Политика конфиденциальности, пользовательское согласие и т.д.
 */

get_header();
the_post();
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
    </div>
</section>

<!-- КОНТЕНТ -->
<section class="page-content">
    <div class="page-content__inner">
        <div class="page-content__text">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>