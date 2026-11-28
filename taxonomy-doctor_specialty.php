<?php
/**
 * Страница специализации — /specialty/{term}/
 *
 * Использует тот же шаблон, что и архив врачей.
 * Разный контекст (заголовок, фильтр) обрабатывается внутри
 * через is_tax() — см. archive-doctor.php.
 */

require get_template_directory() . '/archive-doctor.php';