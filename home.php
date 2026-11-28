<?php
/**
 * Архив блога — /stati/ и /category/{slug}/
 *
 * home.php — страница записей (Настройки → Чтение → «Страница записей»)
 * category.php — тонкая обёртка (require этого же файла)
 *
 * Различия:
 *   - Hero: на /stati/ — заголовок из страницы, в категории — название + описание категории
 *   - Featured: только на главной архиве (is_home), в категории нет
 *   - Query: в категории добавляется фильтр по term_id
 */

get_header();

$is_category_page = is_category();
$queried_cat      = $is_category_page ? get_queried_object() : null;

$posts_page_id = (int) get_option( 'page_for_posts' );

// ─── Заголовок и описание (зависит от контекста) ───
if ( $is_category_page ) {
    $page_title   = $queried_cat->name;
    $page_content = $queried_cat->description;
} else {
    $page_title   = $posts_page_id ? get_the_title( $posts_page_id ) : 'Статьи';
    $page_content = $posts_page_id ? get_post_field( 'post_content', $posts_page_id ) : '';
}

// ─── Featured — ТОЛЬКО на главной архиве, не в категории ───
$featured_post = null;
$show_featured = ! $is_category_page && ! is_paged();

if ( $show_featured ) {
    $featured_query = new WP_Query( [
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'meta_query'     => [
            [
                'key'     => 'crb_post_featured',
                'value'   => 'yes',
                'compare' => '=',
            ],
        ],
        'no_found_rows'  => true,
    ] );

    if ( $featured_query->have_posts() ) {
        $featured_post = $featured_query->posts[0];
    } else {
        $latest = get_posts( [ 'post_type' => 'post', 'posts_per_page' => 1 ] );
        if ( ! empty( $latest ) ) {
            $featured_post = $latest[0];
        }
    }
    wp_reset_postdata();
}

$featured_id = $featured_post ? $featured_post->ID : 0;
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="blog-hero">
    <div class="blog-hero__inner">
        <h1 class="blog-hero__title"><?php echo esc_html( $page_title ); ?></h1>
        <?php if ( $page_content ) : ?>
            <div class="blog-hero__desc">
                <?php echo apply_filters( 'the_content', $page_content ); ?>
            </div>
        <?php elseif ( ! $is_category_page ) : ?>
            <p class="blog-hero__desc">Полезные статьи, советы и новости клиники</p>
        <?php endif; ?>
    </div>
</section>

<!-- FEATURED (только главный архив) -->
<?php if ( $featured_post ) :
    $f_id        = $featured_post->ID;
    $f_photo     = get_post_thumbnail_id( $f_id );
    $f_photo_url = $f_photo ? wp_get_attachment_image_url( $f_photo, 'large' ) : '';
    $f_cats      = get_the_category( $f_id );
    $f_cat       = ! empty( $f_cats ) ? $f_cats[0] : null;
    $f_content   = strip_tags( $featured_post->post_content );
    $f_word_cnt  = str_word_count( $f_content );
    $f_read_min  = max( 1, (int) ceil( $f_word_cnt / 200 ) );
?>
<section class="blog-featured">
    <div class="blog-featured__inner">
        <a href="<?php echo esc_url( get_permalink( $f_id ) ); ?>" class="blog-featured__card">
            <?php if ( $f_photo_url ) : ?>
                <div class="blog-featured__image-wrap">
                    <img src="<?php echo esc_url( $f_photo_url ); ?>" alt="<?php echo esc_attr( get_the_title( $f_id ) ); ?>" class="blog-featured__image">
                </div>
            <?php endif; ?>

            <div class="blog-featured__body">
                <?php if ( $f_cat ) : ?>
                    <span class="blog-card__category blog-featured__category">
                        <?php echo esc_html( $f_cat->name ); ?>
                    </span>
                <?php endif; ?>

                <h2 class="blog-featured__title"><?php echo esc_html( get_the_title( $f_id ) ); ?></h2>

                <p class="blog-featured__excerpt">
                    <?php echo esc_html( wp_trim_words( $f_content, 30, '…' ) ); ?>
                </p>

                <div class="blog-card__meta">
                    <span class="blog-card__date"><?php echo esc_html( get_the_date( 'j F Y', $f_id ) ); ?></span>
                    <span class="blog-card__read"><?php echo esc_html( $f_read_min ); ?> мин чтения</span>
                </div>
            </div>
        </a>
    </div>
</section>
<?php endif; ?>

<!-- КОНТЕНТ: СЕТКА + САЙДБАР -->
<section class="blog-main">
    <div class="blog-main__inner">
        <div class="blog-main__grid">

            <!-- ЛЕВАЯ КОЛОНКА: ЗАПИСИ -->
            <div class="blog-main__posts">
                <?php
                $paged = max( 1, get_query_var( 'paged' ) );

                $main_query_args = [
                    'post_type'      => 'post',
                    'posts_per_page' => 9,
                    'paged'          => $paged,
                ];

                // Категория — фильтр по term_id
                if ( $is_category_page ) {
                    $main_query_args['cat'] = $queried_cat->term_id;
                }

                // Исключаем featured из сетки (только главный архив, первая страница)
                if ( $featured_id && ! $is_category_page && 1 === $paged ) {
                    $main_query_args['post__not_in'] = [ $featured_id ];
                }

                $main_query = new WP_Query( $main_query_args );

                if ( $main_query->have_posts() ) :
                ?>
                    <div class="blog-grid">
                        <?php while ( $main_query->have_posts() ) : $main_query->the_post();
                            $post_id    = get_the_ID();
                            $photo_id   = get_post_thumbnail_id( $post_id );
                            $photo_url  = $photo_id ? wp_get_attachment_image_url( $photo_id, 'medium_large' ) : '';
                            $cats       = get_the_category();
                            $cat        = ! empty( $cats ) ? $cats[0] : null;
                            $content    = strip_tags( get_the_content() );
                            $word_cnt   = str_word_count( $content );
                            $read_min   = max( 1, (int) ceil( $word_cnt / 200 ) );
                        ?>
                            <a href="<?php the_permalink(); ?>" class="blog-card">
                                <div class="blog-card__image-wrap">
                                    <?php if ( $photo_url ) : ?>
                                        <img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php the_title_attribute(); ?>" class="blog-card__image" loading="lazy">
                                    <?php endif; ?>
                                    <?php if ( $cat ) : ?>
                                        <span class="blog-card__category"><?php echo esc_html( $cat->name ); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="blog-card__body">
                                    <h2 class="blog-card__title"><?php the_title(); ?></h2>
                                    <p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( $content, 18, '…' ) ); ?></p>
                                    <div class="blog-card__meta">
                                        <span class="blog-card__date"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
                                        <span class="blog-card__read"><?php echo esc_html( $read_min ); ?> мин</span>
                                    </div>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    </div>

                    <!-- ПАГИНАЦИЯ -->
                    <?php
                    $pagination_links = paginate_links( [
                        'total'     => $main_query->max_num_pages,
                        'current'   => $paged,
                        'prev_text' => '←',
                        'next_text' => '→',
                        'type'      => 'array',
                    ] );

                    if ( ! empty( $pagination_links ) ) : ?>
                        <div class="blog-pagination">
                            <div class="blog-pagination__list">
                                <?php echo implode( '', $pagination_links ); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php else : ?>
                    <p class="blog-main__empty">В этой категории пока нет статей.</p>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            </div>

            <!-- ПРАВАЯ КОЛОНКА: САЙДБАР -->
            <aside class="blog-sidebar">

                <div class="blog-sidebar__block">
                    <form class="blog-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
                        <input type="search" name="s" class="blog-search__input" placeholder="Поиск по сайту…" value="<?php echo get_search_query(); ?>">
                        <button type="submit" class="blog-search__btn" aria-label="Найти">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </button>
                    </form>
                </div>

                <?php
                $categories = get_categories( [ 'hide_empty' => true ] );
                if ( ! empty( $categories ) ) :
                ?>
                    <div class="blog-sidebar__block">
                        <h2 class="blog-sidebar__title">Рубрики</h2>
                        <ul class="blog-sidebar__list">
                            <?php foreach ( $categories as $cat_item ) : ?>
                                <li class="blog-sidebar__item">
                                    <a href="<?php echo esc_url( get_category_link( $cat_item ) ); ?>" class="blog-sidebar__link">
                                        <span><?php echo esc_html( $cat_item->name ); ?></span>
                                        <span class="blog-sidebar__count"><?php echo esc_html( $cat_item->count ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php
                $recent = get_posts( [
                    'post_type'      => 'post',
                    'posts_per_page' => 4,
                    'post__not_in'   => $featured_id ? [ $featured_id ] : [],
                ] );
                if ( ! empty( $recent ) ) :
                ?>
                    <div class="blog-sidebar__block">
                        <h2 class="blog-sidebar__title">Свежие статьи</h2>
                        <div class="blog-sidebar__recent">
                            <?php foreach ( $recent as $r_post ) :
                                $r_photo_id  = get_post_thumbnail_id( $r_post->ID );
                                $r_photo_url = $r_photo_id ? wp_get_attachment_image_url( $r_photo_id, 'thumbnail' ) : '';
                            ?>
                                <a href="<?php echo esc_url( get_permalink( $r_post->ID ) ); ?>" class="blog-sidebar__recent-item">
                                    <?php if ( $r_photo_url ) : ?>
                                        <span class="blog-sidebar__recent-thumb">
                                            <img src="<?php echo esc_url( $r_photo_url ); ?>" alt="" loading="lazy">
                                        </span>
                                    <?php endif; ?>
                                    <span class="blog-sidebar__recent-body">
                                        <span class="blog-sidebar__recent-title"><?php echo esc_html( $r_post->post_title ); ?></span>
                                        <span class="blog-sidebar__recent-date"><?php echo esc_html( get_the_date( 'j M Y', $r_post->ID ) ); ?></span>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </aside>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="blog-cta">
    <div class="blog-cta__inner">
        <h2 class="blog-cta__title">Остались вопросы?</h2>
        <p class="blog-cta__text">Запишитесь на консультацию — ответим на всё и подберём лечение</p>
        <a href="#" class="blog-cta__btn" data-open-modal="appointment">Записаться</a>
    </div>
</section>

<?php get_footer(); ?>