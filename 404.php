<?php
/**
 * Страница 404 — «Не найдено»
 *
 * Показывается при любом несуществующем URL.
 * Дружелюбный текст + поиск + quick links + CTA.
 */

get_header();
?>

<section class="not-found">
    <div class="not-found__inner">

        <div class="not-found__code">404</div>

        <h1 class="not-found__title">Страница не найдена</h1>

        <p class="not-found__text">
            Возможно, страница была удалена или вы ошиблись в адресе.<br>
            Попробуйте найти нужное через поиск или воспользуйтесь ссылками ниже.
        </p>

        <!-- Поиск -->
        <form class="not-found__search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
            <input
                type="search"
                name="s"
                class="not-found__search-input"
                placeholder="Что вы искали?"
                aria-label="Поисковый запрос"
            >
            <button type="submit" class="not-found__search-btn" aria-label="Искать">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
        </form>

        <!-- Quick links -->
        <div class="not-found__links">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="not-found__link">
                <span class="not-found__link-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                </span>
                <span>На главную</span>
            </a>

            <a href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>" class="not-found__link">
                <span class="not-found__link-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                </span>
                <span>Все услуги</span>
            </a>

            <a href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>" class="not-found__link">
                <span class="not-found__link-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle></svg>
                </span>
                <span>Все врачи</span>
            </a>

            <?php
            $blog_page_id = get_option( 'page_for_posts' );
            if ( $blog_page_id ) :
            ?>
                <a href="<?php echo esc_url( get_permalink( $blog_page_id ) ); ?>" class="not-found__link">
                    <span class="not-found__link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    </span>
                    <span>Все статьи</span>
                </a>
            <?php endif; ?>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="blog-cta">
    <div class="blog-cta__inner">
        <h2 class="blog-cta__title">Не нашли нужную страницу?</h2>
        <p class="blog-cta__text">Запишитесь на консультацию — ответим на вопросы и поможем с выбором</p>
        <a href="#" class="blog-cta__btn" data-open-modal="appointment">Записаться</a>
    </div>
</section>

<?php get_footer(); ?>