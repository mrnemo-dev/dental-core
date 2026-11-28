<?php
/*
Template Name: Главная
*/

get_header();
the_post();

// Получаем поля Carbon Fields
$hero_slides = carbon_get_post_meta(get_the_ID(), 'crb_hero_slides');
$triggers = carbon_get_post_meta(get_the_ID(), 'crb_triggers');
$h1 = carbon_get_post_meta(get_the_ID(), 'crb_page_h1');
if (empty($h1)) {
    $h1 = get_the_title();
}
?>

<!-- ЕДИНСТВЕННЫЙ H1 НА СТРАНИЦЕ -->
<h1 class="sr-only"><?php echo esc_html($h1); ?></h1>

<!-- HERO СЕКЦИЯ -->
<?php if (!empty($hero_slides)) : ?>
<section class="hero">
    <div class="hero__slider swiper">
        <div class="swiper-wrapper">
            <?php foreach ($hero_slides as $slide) : 
                $bg_id = $slide['crb_hero_bg'];
                $bg_url = $bg_id ? wp_get_attachment_image_url($bg_id, 'full') : '';
                $title = $slide['crb_hero_title'] ?? '';
                $subtitle = $slide['crb_hero_subtitle'] ?? '';
                $btn1_text = $slide['crb_hero_btn1_text'] ?? '';
                $btn1_url = $slide['crb_hero_btn1_url'] ?? '#';
                $btn2_text = $slide['crb_hero_btn2_text'] ?? '';
                $btn2_url = $slide['crb_hero_btn2_url'] ?? '#';
            ?>
            <div class="swiper-slide hero__slide" style="background-image: url('<?php echo esc_url($bg_url); ?>')">
                <div class="hero__overlay"></div>
                <div class="hero__content">
                    <?php if ($title) : ?>
                        <div class="hero__title"><?php echo esc_html($title); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($subtitle) : ?>
                        <p class="hero__subtitle"><?php echo esc_html($subtitle); ?></p>
                    <?php endif; ?>
                    
                    <div class="hero__buttons">
                        <?php if ($btn1_text) : ?>
                            <a href="<?php echo esc_url($btn1_url); ?>" class="hero__btn hero__btn--primary"><?php echo esc_html($btn1_text); ?></a>
                        <?php endif; ?>
                        
                        <?php if ($btn2_text) : ?>
                            <a href="<?php echo esc_url($btn2_url); ?>" class="hero__btn hero__btn--secondary"><?php echo esc_html($btn2_text); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (count($hero_slides) > 1) : ?>
        <!-- Навигация слайдера -->
        <div class="hero__pagination swiper-pagination"></div>
        <div class="hero__nav">
            <button class="hero__prev swiper-button-prev"></button>
            <button class="hero__next swiper-button-next"></button>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ТРИГГЕРЫ ДОВЕРИЯ -->
<?php if (!empty($triggers)) : ?>
<section class="triggers">
    <div class="triggers__container">
        <div class="triggers__grid">
            <?php foreach ($triggers as $trigger) : 
                $icon_id = $trigger['crb_trigger_icon'];
                $icon_url = $icon_id ? wp_get_attachment_image_url($icon_id, 'full') : '';
                $title = $trigger['crb_trigger_title'] ?? '';
                $subtitle = $trigger['crb_trigger_subtitle'] ?? '';
            ?>
            <div class="trigger">
                <?php if ($icon_url) : ?>
                    <img src="<?php echo esc_url($icon_url); ?>" alt="" class="trigger__icon">
                <?php endif; ?>
                <?php if ($title) : ?>
                    <h3 class="trigger__title"><?php echo esc_html($title); ?></h3>
                <?php endif; ?>
                <?php if ($subtitle) : ?>
                    <p class="trigger__subtitle"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php get_template_part('template-parts/services-block'); ?>

<?php get_template_part('template-parts/doctors-block'); ?>

<?php get_template_part( 'template-parts/reviews-block', null, [ 'context' => 'home', 'limit' => 12 ] ); ?>

<?php
$home_works = dental_get_works( 'home' );
if ( ! empty( $home_works ) ) {
    get_template_part( 'template-parts/works-block', null, [
        'works' => $home_works,
        'title' => 'Наши работы',
    ] );
}
?>

<?php get_template_part('template-parts/appointment-block'); ?>

<?php get_footer(); ?>