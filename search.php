<?php
/**
 * Страница результатов поиска — /?s={query}
 *
 * Группирует результаты по типам: Услуги / Врачи / Статьи / Страницы.
 * Каждый тип — своя сетка (использует существующие CSS-классы карточек).
 * Пустой результат → quick links.
 */

get_header();

$search_query = get_search_query();

// ─── Свой запрос (24 на страницу, все типы) ───
$paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );

$search_args = [
    's'              => $search_query,
    'post_type'      => [ 'service', 'doctor', 'post', 'page' ],
    'post_status'    => 'publish',
    'posts_per_page' => 24,
    'paged'          => $paged,
];

$search_results = new WP_Query( $search_args );

// ─── Группировка по типам ───
$grouped = [
    'service' => [],
    'doctor'  => [],
    'post'    => [],
    'page'    => [],
];

if ( $search_results->have_posts() ) {
    foreach ( $search_results->posts as $result_post ) {
        $ptype = $result_post->post_type;
        if ( isset( $grouped[ $ptype ] ) ) {
            $grouped[ $ptype ][] = $result_post;
        }
    }
}

$total_found = (int) $search_results->found_posts;

// Заголовки типов
$type_labels = [
    'service' => 'Услуги',
    'doctor'  => 'Врачи',
    'post'    => 'Статьи',
    'page'    => 'Страницы',
];
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="search-hero">
    <div class="search-hero__inner">
        <?php if ( $search_query ) : ?>
            <h1 class="search-hero__title">
                Результаты поиска: <span class="search-hero__query">«<?php echo esc_html( $search_query ); ?>»</span>
            </h1>
            <p class="search-hero__count">
                <?php if ( $total_found > 0 ) : ?>
                    Найдено: <strong><?php echo esc_html( $total_found ); ?></strong>
                    <?php echo esc_html( _n( 'результат', 'результатов', $total_found ) ); ?>
                <?php else : ?>
                    По вашему запросу ничего не найдено
                <?php endif; ?>
            </p>
        <?php else : ?>
            <h1 class="search-hero__title">Поиск по сайту</h1>
            <p class="search-hero__count">Введите запрос в поисковую строку</p>
        <?php endif; ?>
    </div>
</section>

<!-- РЕЗУЛЬТАТЫ -->
<?php if ( $total_found > 0 ) : ?>
    <section class="search-results">
        <div class="search-results__inner">

            <?php foreach ( $grouped as $ptype => $items ) :
                if ( empty( $items ) ) continue;
                $label = $type_labels[ $ptype ] ?? $ptype;
            ?>
                <div class="search-section">
                    <h2 class="search-section__title">
                        <?php echo esc_html( $label ); ?>
                        <span class="search-section__count"><?php echo count( $items ); ?></span>
                    </h2>

                    <?php if ( $ptype === 'service' ) : ?>
                        <!-- УСЛУГИ -->
                        <div class="search-grid search-grid--services">
                            <?php foreach ( $items as $s_post ) :
                                $s_id       = $s_post->ID;
                                $s_photo_id = get_post_thumbnail_id( $s_id );
                                $s_photo    = $s_photo_id ? wp_get_attachment_image_url( $s_photo_id, 'medium' ) : '';
                                $s_icon_id  = carbon_get_post_meta( $s_id, 'crb_service_icon' );
                                $s_icon     = $s_icon_id ? wp_get_attachment_image_url( $s_icon_id, 'full' ) : '';
                                $s_price    = carbon_get_post_meta( $s_id, 'crb_service_price_from' );
                                $s_duration = carbon_get_post_meta( $s_id, 'crb_service_duration' );

                                $meta_parts = [];
                                if ( $s_price )    $meta_parts[] = 'от ' . $s_price;
                                if ( $s_duration ) $meta_parts[] = $s_duration;
                            ?>
                                <a href="<?php echo esc_url( get_permalink( $s_id ) ); ?>" class="services__card">
                                    <div class="services__card-top">
                                        <div class="services__preview">
                                            <?php if ( $s_icon ) : ?>
                                                <img src="<?php echo esc_url( $s_icon ); ?>" alt="" class="services__preview-icon">
                                            <?php elseif ( $s_photo ) : ?>
                                                <img src="<?php echo esc_url( $s_photo ); ?>" alt="<?php echo esc_attr( $s_post->post_title ); ?>" class="services__preview-img">
                                            <?php endif; ?>
                                        </div>
                                        <span class="services__arrow">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                        </span>
                                    </div>
                                    <h3 class="services__card-title"><?php echo esc_html( $s_post->post_title ); ?></h3>
                                    <?php if ( ! empty( $meta_parts ) ) : ?>
                                        <p class="services__card-sub"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></p>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ( $ptype === 'doctor' ) : ?>
                        <!-- ВРАЧИ -->
                        <div class="search-grid search-grid--doctors">
                            <?php foreach ( $items as $d_post ) :
                                $d_id       = $d_post->ID;
                                $d_photo_id = get_post_thumbnail_id( $d_id );
                                $d_photo    = $d_photo_id ? wp_get_attachment_image_url( $d_photo_id, 'medium_large' ) : '';
                                $d_position = carbon_get_post_meta( $d_id, 'crb_doctor_position' );
                                $d_exp      = carbon_get_post_meta( $d_id, 'crb_doctor_experience' );

                                if ( ! $d_position ) {
                                    $d_terms = get_the_terms( $d_id, 'doctor_specialty' );
                                    if ( ! empty( $d_terms ) && ! is_wp_error( $d_terms ) ) {
                                        $d_position = implode( ', ', wp_list_pluck( $d_terms, 'name' ) );
                                    }
                                }
                            ?>
                                <a href="<?php echo esc_url( get_permalink( $d_id ) ); ?>" class="doctor-card">
                                    <div class="doctor-card__photo-wrap">
                                        <?php if ( $d_photo ) : ?>
                                            <img src="<?php echo esc_url( $d_photo ); ?>" alt="<?php echo esc_attr( $d_post->post_title ); ?>" class="doctor-card__photo">
                                        <?php endif; ?>
                                    </div>
                                    <div class="doctor-card__info">
                                        <h3 class="doctor-card__name"><?php echo esc_html( $d_post->post_title ); ?></h3>
                                        <?php if ( $d_position ) : ?>
                                            <p class="doctor-card__role"><?php echo esc_html( $d_position ); ?></p>
                                        <?php endif; ?>
                                        <?php if ( $d_exp ) : ?>
                                            <p class="doctor-card__exp">Опыт: <?php echo esc_html( $d_exp ); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ( $ptype === 'post' ) : ?>
                        <!-- СТАТЬИ -->
                        <div class="search-grid search-grid--posts">
                            <?php foreach ( $items as $p_post ) :
                                $p_id       = $p_post->ID;
                                $p_photo_id = get_post_thumbnail_id( $p_id );
                                $p_photo    = $p_photo_id ? wp_get_attachment_image_url( $p_photo_id, 'medium_large' ) : '';
                                $p_cats     = get_the_category( $p_id );
                                $p_cat      = ! empty( $p_cats ) ? $p_cats[0] : null;
                                $p_content  = strip_tags( $p_post->post_content );
                                $p_words    = str_word_count( $p_content );
                                $p_min      = max( 1, (int) ceil( $p_words / 200 ) );
                            ?>
                                <a href="<?php echo esc_url( get_permalink( $p_id ) ); ?>" class="blog-card">
                                    <div class="blog-card__image-wrap">
                                        <?php if ( $p_photo ) : ?>
                                            <img src="<?php echo esc_url( $p_photo ); ?>" alt="<?php echo esc_attr( $p_post->post_title ); ?>" class="blog-card__image" loading="lazy">
                                        <?php endif; ?>
                                        <?php if ( $p_cat ) : ?>
                                            <span class="blog-card__category"><?php echo esc_html( $p_cat->name ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="blog-card__body">
                                        <h3 class="blog-card__title"><?php echo esc_html( $p_post->post_title ); ?></h3>
                                        <p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( $p_content, 16, '…' ) ); ?></p>
                                        <div class="blog-card__meta">
                                            <span class="blog-card__date"><?php echo esc_html( get_the_date( 'j M Y', $p_id ) ); ?></span>
                                            <span class="blog-card__read"><?php echo esc_html( $p_min ); ?> мин</span>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>

                    <?php elseif ( $ptype === 'page' ) : ?>
                        <!-- СТРАНИЦЫ — простой список -->
                        <ul class="search-pages">
                            <?php foreach ( $items as $pg_post ) :
                                $pg_id     = $pg_post->ID;
                                $pg_exc    = wp_trim_words( strip_tags( $pg_post->post_content ), 20, '…' );
                            ?>
                                <li class="search-pages__item">
                                    <a href="<?php echo esc_url( get_permalink( $pg_id ) ); ?>" class="search-pages__link">
                                        <span class="search-pages__title"><?php echo esc_html( $pg_post->post_title ); ?></span>
                                        <?php if ( $pg_exc ) : ?>
                                            <span class="search-pages__excerpt"><?php echo esc_html( $pg_exc ); ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>

            <!-- ПАГИНАЦИЯ -->
            <?php
            $pagination_links = paginate_links( [
                'total'     => $search_results->max_num_pages,
                'current'   => $paged,
                'prev_text' => '←',
                'next_text' => '→',
                'type'      => 'array',
            ] );

            if ( ! empty( $pagination_links ) ) : ?>
                <div class="search-pagination">
                    <div class="search-pagination__list">
                        <?php echo implode( '', $pagination_links ); ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </section>

<?php else : ?>
    <!-- ПУСТО: НИЧЕГО НЕ НАЙДЕНО -->
    <section class="search-empty">
        <div class="search-empty__inner">
            <div class="search-empty__icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>

            <h2 class="search-empty__title">Ничего не найдено</h2>

            <?php if ( $search_query ) : ?>
                <p class="search-empty__text">
                    По запросу «<?php echo esc_html( $search_query ); ?>» мы ничего не нашли.<br>
                    Попробуйте изменить формулировку или воспользуйтесь быстрыми ссылками ниже.
                </p>
            <?php else : ?>
                <p class="search-empty__text">Введите запрос в поисковую строку.</p>
            <?php endif; ?>

            <div class="search-empty__links">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>" class="search-empty__link">
                    <span class="search-empty__link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    </span>
                    <span class="search-empty__link-text">Все услуги</span>
                </a>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>" class="search-empty__link">
                    <span class="search-empty__link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle></svg>
                    </span>
                    <span class="search-empty__link-text">Все врачи</span>
                </a>
                <?php
                $blog_page_id = get_option( 'page_for_posts' );
                if ( $blog_page_id ) :
                ?>
                    <a href="<?php echo esc_url( get_permalink( $blog_page_id ) ); ?>" class="search-empty__link">
                        <span class="search-empty__link-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        </span>
                        <span class="search-empty__link-text">Все статьи</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php wp_reset_postdata(); ?>

<!-- CTA -->
<section class="blog-cta">
    <div class="blog-cta__inner">
        <h2 class="blog-cta__title">Не нашли, что искали?</h2>
        <p class="blog-cta__text">Запишитесь на консультацию — ответим на все вопросы</p>
        <a href="#" class="blog-cta__btn" data-open-modal="appointment">Записаться</a>
    </div>
</section>

<?php get_footer(); ?>