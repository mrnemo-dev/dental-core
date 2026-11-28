<?php
/**
 * Страница рубрики блога — /category/{slug}/
 *
 * Использует тот же шаблон, что и главный архив блога.
 * Различия (hero с названием категории, отсутствие featured, фильтр query)
 * обрабатываются внутри home.php через is_category().
 */

require get_template_directory() . '/home.php';