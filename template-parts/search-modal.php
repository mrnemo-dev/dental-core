<?php
/**
 * Модалка поиска — глобальная (в footer.php)
 *
 * Открывается по data-open-search (иконки в хедере: desktop + mobile).
 * Форма уходит GET-запросом на /?s=... — стандартный поиск WordPress.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="search-modal" id="searchModal" aria-hidden="true">
    <div class="search-modal__overlay" data-close-search></div>

    <div class="search-modal__content" role="dialog" aria-modal="true" aria-label="Поиск по сайту">
        <button class="search-modal__close" type="button" aria-label="Закрыть поиск" data-close-search>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>

        <form class="search-modal__form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
            <div class="search-modal__field">
                <input
                    type="search"
                    name="s"
                    class="search-modal__input"
                    placeholder="Что вы хотите найти?"
                    autocomplete="off"
                    aria-label="Поисковый запрос"
                >
                <button type="submit" class="search-modal__submit" aria-label="Искать">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </button>
            </div>
            <p class="search-modal__hint">Введите запрос и нажмите Enter</p>
        </form>
    </div>
</div>