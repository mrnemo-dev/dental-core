<?php
/**
 * Template Name: Отзывы
 */
get_header();
the_post();

$disabled = carbon_get_theme_option( 'crb_reviews_disabled' );
$reviews  = $disabled ? [] : dental_get_reviews( 'home', 0, -1 );
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
        <?php
        $subtitle = carbon_get_post_meta( get_the_ID(), 'crb_page_subtitle' );
        if ( $subtitle ) : ?>
            <p class="page-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="page-content">
    <div class="page-content__inner">

        <?php if ( get_the_content() ) : ?>
            <div class="page-content__text"><?php the_content(); ?></div>
        <?php endif; ?>

        <?php if ( $disabled ) : ?>
            <!-- Внешний виджет (Яндекс.Отзывы и т.п.) вставляется в контент страницы выше -->
        <?php elseif ( ! empty( $reviews ) ) : ?>
            <div class="reviews-grid">
                <?php foreach ( $reviews as $review ) :
                    $name     = $review->post_title;
                    $text     = carbon_get_post_meta( $review->ID, 'crb_review_text' );
                    $rating   = (int) carbon_get_post_meta( $review->ID, 'crb_review_rating' );
                    $photo_id = carbon_get_post_meta( $review->ID, 'crb_review_photo' );
                    $doc_id   = (int) carbon_get_post_meta( $review->ID, 'crb_review_doctor' );
                    $svc_id   = (int) carbon_get_post_meta( $review->ID, 'crb_review_service' );
                    $initials = mb_strtoupper( mb_substr( $name, 0, 1 ) );
                ?>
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
                                <div class="review-card__stars">
                                    <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                        <span class="review-card__star<?php echo $i <= $rating ? ' is-filled' : ''; ?>">★</span>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <?php if ( $text ) : ?><p class="review-card__text"><?php echo esc_html( $text ); ?></p><?php endif; ?>
                        <div class="review-card__footer">
                            <span class="review-card__date"><?php echo esc_html( get_the_date( 'j F Y', $review->ID ) ); ?></span>
                            <?php if ( $svc_id ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $svc_id ) ); ?>" class="review-card__link"><?php echo esc_html( get_the_title( $svc_id ) ); ?></a>
                            <?php elseif ( $doc_id ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $doc_id ) ); ?>" class="review-card__link"><?php echo esc_html( get_the_title( $doc_id ) ); ?></a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="reviews__empty">Пока нет отзывов. Станьте первым!</p>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>