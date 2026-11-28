<?php
/**
 * Универсальный блок «Наши работы»
 *
 * Через $args:
 *   - works (array WP_Post[]) — массив работ (обязательно)
 *   - title (string)          — заголовок блока (по умолчанию «Наши работы»)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$works = $args['works'] ?? [];
$title = $args['title'] ?? 'Наши работы';

if ( empty( $works ) ) {
    return;
}

$count      = count( $works );
$has_slider = $count > 1;
?>

<section class="works">
    <div class="works__inner">

        <div class="works__header">
            <h2 class="works__title"><?php echo esc_html( $title ); ?></h2>

            <?php if ( $has_slider ) : ?>
                <div class="works__nav">
                    <button class="works__prev" aria-label="Предыдущая работа">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <button class="works__next" aria-label="Следующая работа">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <div class="works__slider swiper" id="worksSlider" data-count="<?php echo esc_attr( $count ); ?>">
            <div class="swiper-wrapper">
                <?php foreach ( $works as $work ) :
                    $work_id    = $work->ID;
                    $before_id  = carbon_get_post_meta( $work_id, 'crb_work_before' );
                    $after_id   = carbon_get_post_meta( $work_id, 'crb_work_after' );
                    $desc       = carbon_get_post_meta( $work_id, 'crb_work_desc' );

                    $before_url = $before_id ? wp_get_attachment_image_url( $before_id, 'large' ) : '';
                    $after_url  = $after_id ? wp_get_attachment_image_url( $after_id, 'large' ) : '';

                    if ( ! $before_url || ! $after_url ) {
                        continue;
                    }

                    // Врач
                    $doctor_raw  = carbon_get_post_meta( $work_id, 'crb_work_doctor' );
                    $doctor_id   = 0;
                    $doctor_name = '';
                    if ( ! empty( $doctor_raw ) && is_array( $doctor_raw ) ) {
                        foreach ( $doctor_raw as $item ) {
                            if ( ! empty( $item['id'] ) ) {
                                $doctor_id   = (int) $item['id'];
                                $doctor_name = get_the_title( $doctor_id );
                                break;
                            }
                        }
                    }

                    // Услуга
                    $service_raw  = carbon_get_post_meta( $work_id, 'crb_work_service' );
                    $service_id   = 0;
                    $service_name = '';
                    if ( ! empty( $service_raw ) && is_array( $service_raw ) ) {
                        foreach ( $service_raw as $item ) {
                            if ( ! empty( $item['id'] ) ) {
                                $service_id   = (int) $item['id'];
                                $service_name = get_the_title( $service_id );
                                break;
                            }
                        }
                    }
                ?>
                    <div class="swiper-slide">
                        <div class="work">
                            <div class="work__images">
                                <div class="work__image-wrap">
                                    <span class="work__badge work__badge--before">До</span>
                                    <img src="<?php echo esc_url( $before_url ); ?>" alt="До: <?php echo esc_attr( $work->post_title ); ?>" class="work__image" loading="lazy">
                                </div>
                                <div class="work__image-wrap">
                                    <span class="work__badge work__badge--after">После</span>
                                    <img src="<?php echo esc_url( $after_url ); ?>" alt="После: <?php echo esc_attr( $work->post_title ); ?>" class="work__image" loading="lazy">
                                </div>
                            </div>

                            <div class="work__info">
                                <h3 class="work__name"><?php echo esc_html( $work->post_title ); ?></h3>

                                <?php if ( $desc ) : ?>
                                    <p class="work__desc"><?php echo esc_html( $desc ); ?></p>
                                <?php endif; ?>

                                <?php if ( $doctor_name || $service_name ) : ?>
                                    <div class="work__meta">
                                        <?php if ( $doctor_name ) : ?>
                                            <?php if ( $doctor_id ) : ?>
                                                <a href="<?php echo esc_url( get_permalink( $doctor_id ) ); ?>" class="work__tag">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle></svg>
                                                    <?php echo esc_html( $doctor_name ); ?>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php if ( $service_name && $service_id ) : ?>
                                            <a href="<?php echo esc_url( get_permalink( $service_id ) ); ?>" class="work__tag">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                                <?php echo esc_html( $service_name ); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ( $has_slider ) : ?>
                <div class="works__pagination"></div>
            <?php endif; ?>
        </div>

    </div>
</section>