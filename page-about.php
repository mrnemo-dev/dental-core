<?php
/**
 * Template Name: О клинике
 *
 * Hero с фоновым фото + контент + цифры + преимущества + команда.
 * Команда = все врачи с галочкой «Показывать на главной» (тот же набор, что на главной).
 */

get_header();
the_post();

$hero_bg_id    = carbon_get_post_meta( get_the_ID(), 'crb_about_hero_bg' );
$hero_bg_url   = $hero_bg_id ? wp_get_attachment_image_url( $hero_bg_id, 'full' ) : '';
$hero_title    = carbon_get_post_meta( get_the_ID(), 'crb_about_hero_title' );
$hero_subtitle = carbon_get_post_meta( get_the_ID(), 'crb_about_hero_subtitle' );
$stats         = carbon_get_post_meta( get_the_ID(), 'crb_about_stats' );
$advantages    = carbon_get_post_meta( get_the_ID(), 'crb_about_advantages' );

// Команда — врачи с чекбоксом «показывать на главной»
$team_query = new WP_Query( [
    'post_type'      => 'doctor',
    'posts_per_page' => -1,
    'meta_query'     => [
        [
            'key'     => 'crb_doctor_show_on_home',
            'value'   => 'yes',
            'compare' => '=',
        ],
    ],
    'no_found_rows'  => true,
] );

// Сортировка по crb_doctor_order
$team_posts = $team_query->posts;
usort( $team_posts, function ( $a, $b ) {
    $order_a = (int) carbon_get_post_meta( $a->ID, 'crb_doctor_order' );
    $order_b = (int) carbon_get_post_meta( $b->ID, 'crb_doctor_order' );

    if ( 0 === $order_a && 0 !== $order_b ) return 1;
    if ( 0 !== $order_a && 0 === $order_b ) return -1;
    if ( $order_a === $order_b ) return strcmp( $a->post_title, $b->post_title );
    return $order_a - $order_b;
} );

$team_count      = count( $team_posts );
$has_team_slider = $team_count > 4;
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="about-hero"<?php if ( $hero_bg_url ) : ?> style="background-image: url('<?php echo esc_url( $hero_bg_url ); ?>')"<?php endif; ?>>
    <div class="about-hero__overlay"></div>
    <div class="about-hero__inner">
        <h1 class="about-hero__title"><?php echo esc_html( $hero_title ?: get_the_title() ); ?></h1>
        <?php if ( $hero_subtitle ) : ?>
            <p class="about-hero__subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- КОНТЕНТ -->
<?php if ( get_the_content() ) : ?>
<section class="page-content">
    <div class="page-content__inner">
        <div class="page-content__text">
            <?php the_content(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ЦИФРЫ -->
<?php if ( ! empty( $stats ) ) : ?>
<section class="about-stats">
    <div class="about-stats__inner">
        <div class="about-stats__grid">
            <?php foreach ( $stats as $stat ) :
                $s_title  = $stat['stat_title'] ?? '';
                $s_value  = (int) ( $stat['stat_value'] ?? 0 );
                $s_suffix = $stat['stat_suffix'] ?? '';
                $s_bar    = (int) ( $stat['stat_bar'] ?? 0 );
                $s_bar    = max( 0, min( 100, $s_bar ) );
            ?>
                <div class="about-stat" data-bar="<?php echo esc_attr( $s_bar ); ?>">
                    <div class="about-stat__value">
                        <span class="about-stat__number" data-target="<?php echo esc_attr( $s_value ); ?>">0</span>
                        <?php if ( $s_suffix ) : ?>
                            <span class="about-stat__suffix"><?php echo esc_html( $s_suffix ); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ( $s_title ) : ?>
                        <div class="about-stat__title"><?php echo esc_html( $s_title ); ?></div>
                    <?php endif; ?>
                    <div class="about-stat__bar">
                        <div class="about-stat__bar-fill"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ПРЕИМУЩЕСТВА -->
<?php if ( ! empty( $advantages ) ) : ?>
<section class="about-advantages">
    <div class="about-advantages__inner">
        <h2 class="about-section-title">Почему выбирают нас</h2>
        <div class="about-advantages__grid">
            <?php foreach ( $advantages as $adv ) :
                $a_icon_id  = $adv['icon'] ?? '';
                $a_icon_url = $a_icon_id ? wp_get_attachment_image_url( $a_icon_id, 'full' ) : '';
                $a_title    = $adv['title'] ?? '';
                $a_text     = $adv['text'] ?? '';
            ?>
                <div class="about-advantage">
                    <?php if ( $a_icon_url ) : ?>
                        <div class="about-advantage__icon">
                            <img src="<?php echo esc_url( $a_icon_url ); ?>" alt="" loading="lazy">
                        </div>
                    <?php endif; ?>
                    <?php if ( $a_title ) : ?>
                        <h3 class="about-advantage__title"><?php echo esc_html( $a_title ); ?></h3>
                    <?php endif; ?>
                    <?php if ( $a_text ) : ?>
                        <p class="about-advantage__text"><?php echo esc_html( $a_text ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- КОМАНДА -->
<?php if ( $team_count > 0 ) : ?>
<section class="about-team">
    <div class="about-team__inner">

        <div class="about-team__header">
            <h2 class="about-section-title">Наша команда</h2>

            <?php if ( $has_team_slider ) : ?>
                <div class="about-team__nav">
                    <button class="about-team__prev" aria-label="Предыдущий">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="about-team__next" aria-label="Следующий">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <div class="about-team__slider swiper" id="aboutTeamSlider" data-count="<?php echo esc_attr( $team_count ); ?>">
            <div class="swiper-wrapper">
                <?php foreach ( $team_posts as $doctor_post ) :
                    $doc_id   = $doctor_post->ID;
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
                        <a href="<?php echo esc_url( get_permalink( $doc_id ) ); ?>" class="doctor-card">
                            <div class="doctor-card__photo-wrap">
                                <?php if ( $photo ) : ?>
                                    <?php echo wp_get_attachment_image( $photo, 'medium_large', false, [
                                        'class' => 'doctor-card__photo',
                                        'alt'   => get_the_title( $doc_id ),
                                    ] ); ?>
                                <?php endif; ?>
                            </div>
                            <div class="doctor-card__info">
                                <h3 class="doctor-card__name"><?php echo esc_html( get_the_title( $doc_id ) ); ?></h3>
                                <?php if ( $position ) : ?>
                                    <p class="doctor-card__role"><?php echo esc_html( $position ); ?></p>
                                <?php endif; ?>
                                <?php if ( $exp ) : ?>
                                    <p class="doctor-card__exp">Опыт: <?php echo esc_html( $exp ); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
<?php endif; ?>

<?php get_footer(); ?>