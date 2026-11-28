<?php
/**
 * Архив врачей — /vrachi/ и /specialty/{term}/
 *
 * Один шаблон обслуживает:
 *   - архив CPT (все врачи)
 *   - страницу таксономии (врачи одной специализации)
 * WordPress сам подставляет нужный query.
 */

get_header();

// Термины для фильтра (пустые скрываем)
$specialties = get_terms( [
    'taxonomy'   => 'doctor_specialty',
    'hide_empty' => true,
] );
if ( is_wp_error( $specialties ) ) {
    $specialties = [];
}

// Активный терм — если это страница специализации
$current_term_id = 0;
if ( is_tax( 'doctor_specialty' ) ) {
    $current_term_id = get_queried_object_id();
}

// Заголовок зависит от контекста
if ( is_tax( 'doctor_specialty' ) ) {
    $term          = get_queried_object();
    $page_title    = $term->name;
    $page_subtitle = $term->description
        ?: 'Наши специалисты по направлению «' . $term->name . '»';
} else {
    $page_title    = 'Наши врачи';
    $page_subtitle = 'Опытные специалисты с регулярным повышением квалификации';
}
?>
<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
<!-- HERO -->
<section class="doctors-archive-hero">
    <div class="doctors-archive-hero__inner">
        <h1 class="doctors-archive-hero__title"><?php echo esc_html( $page_title ); ?></h1>
        <p class="doctors-archive-hero__subtitle"><?php echo esc_html( $page_subtitle ); ?></p>
    </div>
</section>

<!-- ФИЛЬТР -->
<?php if ( ! empty( $specialties ) ) : ?>
<section class="doctors-filter">
    <div class="doctors-filter__inner">
        <div class="doctors-filter__list">

            <a href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>"
               class="doctors-filter__item <?php echo 0 === $current_term_id ? 'is-active' : ''; ?>">
                Все
            </a>

            <?php foreach ( $specialties as $term ) : ?>
                <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"
                   class="doctors-filter__item <?php echo $current_term_id === $term->term_id ? 'is-active' : ''; ?>">
                    <?php echo esc_html( $term->name ); ?>
                </a>
            <?php endforeach; ?>

        </div>
    </div>
</section>
<?php endif; ?>

<!-- СЕТКА ВРАЧЕЙ -->
<section class="doctors-archive">
    <div class="doctors-archive__inner">
        <?php if ( have_posts() ) : ?>

            <div class="doctors-archive__grid">
                <?php while ( have_posts() ) : the_post();
                    $doctor_id = get_the_ID();
                    $photo_id  = get_post_thumbnail_id( $doctor_id );
                    $role      = carbon_get_post_meta( $doctor_id, 'crb_doctor_position' );
                    $exp       = carbon_get_post_meta( $doctor_id, 'crb_doctor_experience' );

                    // Если должность не заполнена — берём специализации из таксономии
                    if ( ! $role ) {
                        $terms = get_the_terms( $doctor_id, 'doctor_specialty' );
                        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                            $role = implode( ', ', wp_list_pluck( $terms, 'name' ) );
                        }
                    }
                ?>
                    <a href="<?php the_permalink(); ?>" class="doctor-card">
                        <div class="doctor-card__photo-wrap">
                            <?php if ( $photo_id ) : ?>
                                <?php echo wp_get_attachment_image( $photo_id, 'medium_large', false, [
                                    'class' => 'doctor-card__photo',
                                    'alt'   => get_the_title(),
                                ] ); ?>
                            <?php endif; ?>
                        </div>
                        <div class="doctor-card__info">
                            <h3 class="doctor-card__name"><?php the_title(); ?></h3>
                            <?php if ( $role ) : ?>
                                <p class="doctor-card__role"><?php echo esc_html( $role ); ?></p>
                            <?php endif; ?>
                            <?php if ( $exp ) : ?>
                                <p class="doctor-card__exp">Опыт: <?php echo esc_html( $exp ); ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>

            <?php
            the_posts_pagination( [
                'mid_size'  => 2,
                'prev_text' => '←',
                'next_text' => '→',
                'class'     => 'doctors-archive__pagination',
            ] );
            ?>

        <?php else : ?>
            <p class="doctors-archive__empty">В этой категории пока нет врачей.</p>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="doctors-archive-cta">
    <div class="doctors-archive-cta__inner">
        <h2 class="doctors-archive-cta__title">Не нашли нужного специалиста?</h2>
        <p class="doctors-archive-cta__text">Оставьте заявку — подберём врача под вашу задачу</p>
        <a href="#" class="doctors-archive-cta__btn" data-open-modal="appointment">Записаться</a>
    </div>
</section>

<?php get_footer(); ?>