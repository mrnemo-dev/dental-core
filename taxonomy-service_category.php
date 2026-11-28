<?php
/**
 * Страница категории услуги — /service-category/{slug}/
 *
 * Использует тот же шаблон, что и архив услуг.
 * Разный контекст (заголовок, табы, SEO-текст) обрабатывается внутри
 * через is_tax() — см. archive-service.php.
 */

require get_template_directory() . '/archive-service.php';