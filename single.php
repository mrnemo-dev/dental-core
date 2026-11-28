<?php
/**
 * Страница записи блога — /stati/{slug}/
 *
 * Hero с обложкой + метаданные → блок автора-врача → контент →
 * share-кнопки → related → CTA.
 * Комментарии отключены.
 */

get_header();

if ( ! have_posts() ) {
    get_footer();
    return;
}

the_post();

$post_id   = get_the_ID();
$photo_id  = get_post_thumbnail_id( $post_id );
$photo_url = $photo_id ? wp_get_attachment_image_url( $photo_id, 'full' ) : '';

$cats = get_the_category();
$cat  = ! empty( $cats ) ? $cats[0] : null;

$content    = strip_tags( get_the_content() );
$word_cnt   = str_word_count( $content );
$read_min   = max( 1, (int) ceil( $word_cnt / 200 ) );

// Автор-врач из CF
$author_raw = carbon_get_post_meta( $post_id, 'crb_post_author' );
$author_id  = 0;
if ( ! empty( $author_raw ) && is_array( $author_raw ) ) {
    foreach ( $author_raw as $item ) {
        if ( ! empty( $item['id'] ) ) {
            $author_id = (int) $item['id'];
            break;
        }
    }
}

// Related — 3 записи из той же категории, исключая текущую
$related_args = [
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post__not_in'   => [ $post_id ],
];
if ( $cat ) {
    $related_args['cat'] = $cat->term_id;
}
$related_query = new WP_Query( $related_args );

// URL для share
$share_url   = get_permalink();
$share_title = get_the_title();
$share_url_encoded   = rawurlencode( $share_url );
$share_title_encoded = rawurlencode( $share_title );
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="post-hero">
    <?php if ( $photo_url ) : ?>
        <div class="post-hero__image-wrap">
            <img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $share_title ); ?>" class="post-hero__image">
            <div class="post-hero__overlay"></div>
        </div>
    <?php endif; ?>

    <div class="post-hero__inner">
        <div class="post-hero__content">
            <?php if ( $cat ) : ?>
                <a href="<?php echo esc_url( get_category_link( $cat ) ); ?>" class="post-hero__category">
                    <?php echo esc_html( $cat->name ); ?>
                </a>
            <?php endif; ?>

            <h1 class="post-hero__title"><?php the_title(); ?></h1>

            <div class="post-hero__meta">
                <span class="post-hero__meta-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <?php echo esc_html( get_the_date( 'j F Y' ) ); ?>
                </span>
                <span class="post-hero__meta-item">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <?php echo esc_html( $read_min ); ?> мин чтения
                </span>
            </div>
        </div>
    </div>
</section>

<!-- АВТОР -->
<?php if ( $author_id ) :
    $author_name  = get_the_title( $author_id );
    $author_photo = get_post_thumbnail_id( $author_id );
    $author_link  = get_permalink( $author_id );
    $author_pos   = carbon_get_post_meta( $author_id, 'crb_doctor_position' );

    if ( ! $author_pos ) {
        $author_terms = get_the_terms( $author_id, 'doctor_specialty' );
        if ( ! empty( $author_terms ) && ! is_wp_error( $author_terms ) ) {
            $author_pos = implode( ', ', wp_list_pluck( $author_terms, 'name' ) );
        }
    }
?>
<section class="post-author">
    <div class="post-author__inner">
        <div class="post-author__card">
            <?php if ( $author_photo ) : ?>
                <a href="<?php echo esc_url( $author_link ); ?>" class="post-author__photo-wrap">
                    <?php echo wp_get_attachment_image( $author_photo, 'thumbnail', false, [
                        'class' => 'post-author__photo',
                        'alt'   => $author_name,
                    ] ); ?>
                </a>
            <?php endif; ?>

            <div class="post-author__body">
                <span class="post-author__label">Автор статьи</span>
                <a href="<?php echo esc_url( $author_link ); ?>" class="post-author__name"><?php echo esc_html( $author_name ); ?></a>
                <?php if ( $author_pos ) : ?>
                    <span class="post-author__position"><?php echo esc_html( $author_pos ); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- КОНТЕНТ -->
<section class="post-content">
    <div class="post-content__inner">
        <article class="post-content__text">
            <?php the_content(); ?>
        </article>

        <!-- SHARE -->
        <div class="post-share">
            <span class="post-share__label">Поделиться:</span>
            <div class="post-share__list">
                <a
                    href="https://t.me/share/url?url=<?php echo $share_url_encoded; ?>&text=<?php echo $share_title_encoded; ?>"
                    class="post-share__btn post-share__btn--tg"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Поделиться в Telegram"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295l.213-3.053 5.56-5.023c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.94z"/></svg>
                    <span>Telegram</span>
                </a>

                <a
                    href="https://wa.me/?text=<?php echo $share_title_encoded; ?>%20<?php echo $share_url_encoded; ?>"
                    class="post-share__btn post-share__btn--wa"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Поделиться в WhatsApp"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    <span>WhatsApp</span>
                </a>

                <button
                    type="button"
                    class="post-share__btn post-share__btn--copy"
                    data-copy-url="<?php echo esc_url( $share_url ); ?>"
                    aria-label="Скопировать ссылку"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                    <span class="post-share__btn-text">Копировать</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- RELATED -->
<?php if ( $related_query->have_posts() ) : ?>
<section class="post-related">
    <div class="post-related__inner">
        <h2 class="post-related__title">Читайте также</h2>
        <div class="post-related__grid">
            <?php while ( $related_query->have_posts() ) : $related_query->the_post();
                $r_id    = get_the_ID();
                $r_photo = get_post_thumbnail_id( $r_id );
                $r_photo_url = $r_photo ? wp_get_attachment_image_url( $r_photo, 'medium_large' ) : '';
                $r_cats  = get_the_category();
                $r_cat   = ! empty( $r_cats ) ? $r_cats[0] : null;
                $r_content = strip_tags( get_the_content() );
                $r_word  = str_word_count( $r_content );
                $r_min   = max( 1, (int) ceil( $r_word / 200 ) );
            ?>
                <a href="<?php the_permalink(); ?>" class="blog-card">
                    <div class="blog-card__image-wrap">
                        <?php if ( $r_photo_url ) : ?>
                            <img src="<?php echo esc_url( $r_photo_url ); ?>" alt="<?php the_title_attribute(); ?>" class="blog-card__image" loading="lazy">
                        <?php endif; ?>
                        <?php if ( $r_cat ) : ?>
                            <span class="blog-card__category"><?php echo esc_html( $r_cat->name ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="blog-card__body">
                        <h3 class="blog-card__title"><?php the_title(); ?></h3>
                        <div class="blog-card__meta">
                            <span class="blog-card__date"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
                            <span class="blog-card__read"><?php echo esc_html( $r_min ); ?> мин</span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>

<!-- CTA -->
<section class="blog-cta">
    <div class="blog-cta__inner">
        <h2 class="blog-cta__title">Записаться к специалисту</h2>
        <p class="blog-cta__text">Оставьте заявку — мы перезвоним и подберём удобное время</p>
        <a href="#" class="blog-cta__btn" data-open-modal="appointment">Записаться</a>
    </div>
</section>

<?php get_footer(); ?>