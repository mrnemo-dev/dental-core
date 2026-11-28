<?php
/**
 * Блок «Отзывы» — слайдер карточек.
 * Параметры: $args['context'] = home|doctor|service, $args['object_id'], $args['limit']
 */

$context   = $args['context'] ?? 'home';
$object_id = $args['object_id'] ?? 0;
$limit     = $args['limit'] ?? 12;

$reviews = dental_get_reviews( $context, $object_id, $limit );
if ( empty( $reviews ) ) {
    return; // нет отзывов — блока нет
}

$title = $context === 'home'
    ? 'Отзывы наших пациентов'
    : 'Отзывы об этом ' . ( $context === 'doctor' ? 'враче' : 'специалисте' );
?>

<section class="reviews">
    <div class="reviews__inner">

        <div class="reviews__head">
            <h2 class="reviews__title"><?php echo esc_html( $title ); ?></h2>
            <div class="reviews__nav">
                <button class="reviews__prev" aria-label="Назад">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <button class="reviews__next" aria-label="Вперёд">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </div>
        </div>

        <div class="reviews__slider swiper">
            <div class="swiper-wrapper">
                <?php foreach ( $reviews as $review ) :
                    $name     = $review->post_title;
                    $text     = carbon_get_post_meta( $review->ID, 'crb_review_text' );
                    $rating   = (int) carbon_get_post_meta( $review->ID, 'crb_review_rating' );
                    $photo_id = carbon_get_post_meta( $review->ID, 'crb_review_photo' );
                    $doc_id   = (int) carbon_get_post_meta( $review->ID, 'crb_review_doctor' );
                    $svc_id   = (int) carbon_get_post_meta( $review->ID, 'crb_review_service' );

                    $initials = mb_strtoupper( mb_substr( $name, 0, 1 ) );
                ?>
                    <div class="swiper-slide">
                        <article class="review-card">
                            <div class="review-card__head">
                                <div class="review-card__avatar">
                                    <?php if ( $photo_id ) : ?>
                                        <?php echo wp_get_attachment_image( $photo_id, 'thumbnail', false, [ 'class' => 'review-card__avatar-img', 'alt' => $name, 'loading' => 'lazy' ] ); ?>
                                    <?php else : ?>
                                        <span class="review-card__avatar-placeholder"><?php echo esc_html( $initials ); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="review-card__person">
                                    <span class="review-card__name"><?php echo esc_html( $name ); ?></span>
                                    <div class="review-card__stars" aria-label="Оценка <?php echo $rating; ?> из 5">
                                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                            <span class="review-card__star<?php echo $i <= $rating ? ' is-filled' : ''; ?>">★</span>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </div>

                            <?php if ( $text ) : ?>
                                <p class="review-card__text"><?php echo esc_html( $text ); ?></p>
                            <?php endif; ?>

                            <div class="review-card__footer">
                                <span class="review-card__date"><?php echo esc_html( get_the_date( 'j F Y', $review->ID ) ); ?></span>
                                <?php if ( $context === 'home' && $doc_id ) : ?>
                                    <a href="<?php echo esc_url( get_permalink( $doc_id ) ); ?>" class="review-card__link"><?php echo esc_html( get_the_title( $doc_id ) ); ?></a>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>