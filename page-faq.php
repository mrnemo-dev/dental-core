<?php
/**
 * Template Name: Вопросы и ответы
 */

get_header();
the_post();

$faq_items = carbon_get_post_meta( get_the_ID(), 'crb_faq_items' );
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
    </div>
</section>

<!-- КОНТЕНТ + FAQ -->
<section class="page-content">
    <div class="page-content__inner">

        <?php if ( get_the_content() ) : ?>
            <div class="page-content__text">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $faq_items ) ) :
            $page_id = get_the_ID();
        ?>
            <div class="faq">
                <?php foreach ( $faq_items as $i => $item ) :
                    $q = $item['faq_question'] ?? '';
                    $a = $item['faq_answer'] ?? '';
                    if ( ! $q ) continue;

                    $q_id = 'page-faq-' . $page_id . '-' . $i;
                    $a_id = 'page-faq-answer-' . $page_id . '-' . $i;
                ?>
                    <div class="faq__item">
                        <button
                            class="faq__question"
                            type="button"
                            aria-expanded="false"
                            aria-controls="<?php echo esc_attr( $a_id ); ?>"
                            id="<?php echo esc_attr( $q_id ); ?>"
                        >
                            <span class="faq__question-text"><?php echo esc_html( $q ); ?></span>
                            <svg class="faq__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        <div class="faq__answer" id="<?php echo esc_attr( $a_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $q_id ); ?>">
                            <div class="faq__answer-inner">
                                <div class="faq__answer-content">
                                    <?php echo apply_filters( 'the_content', $a ); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>