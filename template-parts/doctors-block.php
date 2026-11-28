<?php
/**
 * Блок врачей на главной — читает из CPT «Врачи»
 *
 * Фильтр: crb_doctor_show_on_home = yes
 * Сортировка: crb_doctor_order (ASC, пустые — в конец)
 * Если врачей > 4 — включается Swiper
 *
 * Заголовок/подзаголовок/ссылка «Все врачи» — по-прежнему
 * из CF-полей на странице (это настройки блока, не контент).
 */

$title     = carbon_get_post_meta( get_the_ID(), 'crb_doctors_title' );
$subtitle  = carbon_get_post_meta( get_the_ID(), 'crb_doctors_subtitle' );
$link_text = carbon_get_post_meta( get_the_ID(), 'crb_doctors_link_text' );
$link_url  = carbon_get_post_meta( get_the_ID(), 'crb_doctors_link_url' );

// Запрос врачей для главной
$doctors_query = new WP_Query( [
    'post_type'      => 'doctor',
    'posts_per_page' => -1,
    'meta_query'     => [
        [
            'key'     => 'crb_doctor_show_on_home',
            'value'   => 'yes',
            'compare' => '=',
        ],
    ],
    'no_found_rows'  => true, // не считаем total — быстрее
] );

if ( ! $doctors_query->have_posts() ) {
    return;
}

// Сортировка: сначала по order (1, 2, 3…), пустые — в конец, при равенстве — по ФИО
$doctors_posts = $doctors_query->posts;
usort( $doctors_posts, function ( $a, $b ) {
    $order_a = (int) carbon_get_post_meta( $a->ID, 'crb_doctor_order' );
    $order_b = (int) carbon_get_post_meta( $b->ID, 'crb_doctor_order' );

    // Пустой/0 — в конец
    if ( 0 === $order_a && 0 !== $order_b ) return 1;
    if ( 0 !== $order_a && 0 === $order_b ) return -1;
    if ( $order_a === $order_b ) return strcmp( $a->post_title, $b->post_title );
    return $order_a - $order_b;
} );

$total      = count( $doctors_posts );
$has_slider = $total > 4;
?>

<section class="doctors">
    <div class="doctors__container">
        <div class="doctors__header">
            <div class="doctors__header-text">
                <?php if ( $title ) : ?>
                    <h2 class="doctors__title"><?php echo esc_html( $title ); ?></h2>
                <?php endif; ?>
                <?php if ( $subtitle ) : ?>
                    <p class="doctors__subtitle"><?php echo esc_html( $subtitle ); ?></p>
                <?php endif; ?>
            </div>

            <div class="doctors__controls">
                <?php if ( $link_text && $link_url ) : ?>
                    <a href="<?php echo esc_url( $link_url ); ?>" class="doctors__all-link">
                        <?php echo esc_html( $link_text ); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                <?php endif; ?>

                <?php if ( $has_slider ) : ?>
                    <div class="doctors__nav">
                        <button class="doctors__prev" aria-label="Предыдущий врач">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <button class="doctors__next" aria-label="Следующий врач">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="doctors__slider swiper<?php echo $has_slider ? ' has-slider' : ''; ?>" id="doctorsSlider">
            <div class="swiper-wrapper">
                <?php foreach ( $doctors_posts as $doctor_post ) :
                    $doctor_id = $doctor_post->ID;
                    $photo_id  = get_post_thumbnail_id( $doctor_id );
                    $name      = get_the_title( $doctor_id );
                    $position  = carbon_get_post_meta( $doctor_id, 'crb_doctor_position' );
                    $exp       = carbon_get_post_meta( $doctor_id, 'crb_doctor_experience' );

                    // Если должность не заполнена — берём специализации из таксономии
                    if ( ! $position ) {
                        $terms = get_the_terms( $doctor_id, 'doctor_specialty' );
                        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                            $position = implode( ', ', wp_list_pluck( $terms, 'name' ) );
                        }
                    }
                ?>
                <div class="swiper-slide">
                    <a href="<?php echo esc_url( get_permalink( $doctor_id ) ); ?>" class="doctor-card">
                        <div class="doctor-card__photo-wrap">
                            <?php if ( $photo_id ) : ?>
                                <?php echo wp_get_attachment_image( $photo_id, 'medium_large', false, [
                                    'class' => 'doctor-card__photo',
                                    'alt'   => $name,
                                ] ); ?>
                            <?php endif; ?>
                        </div>
                        <div class="doctor-card__info">
                            <?php if ( $name ) : ?>
                                <h3 class="doctor-card__name"><?php echo esc_html( $name ); ?></h3>
                            <?php endif; ?>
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

<?php wp_reset_postdata(); ?>