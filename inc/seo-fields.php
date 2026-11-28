<?php
/**
 * SEO поля через Carbon Fields с шаблонами
 * - Глобальные настройки по умолчанию (Theme Options)
 * - Индивидуальные настройки для каждой страницы (Post Meta)
 * - Наследование: если поле не заполнено — берем из настроек темы
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// ============================================
// 1. ГЛОБАЛЬНЫЕ SEO-НАСТРОЙКИ (Theme Options)
// ============================================
add_action('carbon_fields_register_fields', 'dental_register_seo_theme_options');

function dental_register_seo_theme_options() {
    Container::make('theme_options', 'SEO настройки')
        ->set_page_menu_title('SEO')
        ->set_icon('dashicons-search')
        
        // Вкладка: Шаблоны Title
        ->add_tab('Шаблоны Title', [
            Field::make('html', 'crb_seo_title_help', '')
                ->set_html('<p style="padding:10px;background:#f0f0f1;border-left:4px solid #0073aa;margin:10px 0;">
                    <strong>Доступные плейсхолдеры:</strong><br>
                    • <code>{page_title}</code> — название страницы/записи/категории<br>
                    • <code>{site_name}</code> — название сайта<br>
                    • <code>{post_type}</code> — название типа записи (для архивов CPT)<br>
                    • <code>{term_name}</code> — название термина (для таксономий)<br>
                    • <code>{search_query}</code> — поисковый запрос<br>
                    • <code>{separator}</code> — разделитель из настроек ниже
                </p>'),
            
            Field::make('text', 'crb_seo_title_separator', 'Разделитель в title')
                ->set_default_value(' | ')
                ->set_help_text('Например: " | " или " — " или " :: "')
                ->set_width(30),
            
            Field::make('text', 'crb_seo_site_name', 'Название сайта')
                ->set_default_value(get_bloginfo('name'))
                ->set_help_text('Используется в плейсхолдере {site_name}')
                ->set_width(70),
            
            Field::make('separator', 'crb_seo_sep_templates', 'Шаблоны для разных типов страниц'),
            
            Field::make('text', 'crb_seo_title_page', 'Title для страниц (page)')
                ->set_default_value('{page_title}{separator}{site_name}')
                ->set_help_text('Пример: "О клинике | Стоматология"')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_post', 'Title для записей блога (post)')
                ->set_default_value('{page_title}{separator}{site_name}')
                ->set_help_text('Пример: "Статья о лечении | Стоматология"')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_doctor', 'Title для врачей (doctor)')
                ->set_default_value('{page_title}{separator}{site_name}')
                ->set_help_text('Пример: "Иванов Иван | Стоматология"')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_service', 'Title для услуг (service)')
                ->set_default_value('{page_title}{separator}{site_name}')
                ->set_help_text('Пример: "Имплантация зубов | Стоматология"')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_archive', 'Title для архивов CPT')
                ->set_default_value('{post_type}{separator}{site_name}')
                ->set_help_text('Пример: "Врачи | Стоматология"')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_taxonomy', 'Title для категорий/таксономий')
                ->set_default_value('{term_name}{separator}{site_name}')
                ->set_help_text('Пример: "Имплантация | Стоматология"')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_category', 'Title для рубрик статей')
                ->set_default_value('{term_name}{separator}{site_name}')
                ->set_help_text('Рубрики блога (стандартная таксономия category)')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_promotions', 'Title для страницы акций')
                ->set_default_value('Акции и скидки{separator}{site_name}')
                ->set_help_text('Страница со списком всех акций')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_search', 'Title для страницы поиска')
                ->set_default_value('Поиск: {search_query}{separator}{site_name}')
                ->set_help_text('Страница результатов поиска')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_404', 'Title для страницы 404')
                ->set_default_value('Страница не найдена{separator}{site_name}')
                ->set_help_text('Страница ошибки 404')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_title_front', 'Title для главной страницы')
                ->set_default_value('{site_name}')
                ->set_help_text('Пример: "Стоматология" или "{site_name} - лечение зубов"')
                ->set_width(50),
        ])
        
        // Вкладка: Шаблоны Description
        ->add_tab('Шаблоны Description', [
            Field::make('textarea', 'crb_seo_description_default', 'Description по умолчанию')
                ->set_rows(3)
                ->set_help_text('Используется, если у страницы не задан свой description. Можно использовать плейсхолдеры.'),
            
            Field::make('separator', 'crb_seo_sep_desc_templates', 'Шаблоны Description для разных типов'),
            
            Field::make('textarea', 'crb_seo_description_page', 'Description для страниц')
                ->set_rows(2)
                ->set_help_text('Если пусто — используется description по умолчанию')
                ->set_width(50),
            
            Field::make('textarea', 'crb_seo_description_post', 'Description для записей')
                ->set_rows(2)
                ->set_help_text('Если пусто — используется description по умолчанию')
                ->set_width(50),
            
            Field::make('textarea', 'crb_seo_description_doctor', 'Description для врачей')
                ->set_rows(2)
                ->set_help_text('Если пусто — используется description по умолчанию')
                ->set_width(50),
            
            Field::make('textarea', 'crb_seo_description_service', 'Description для услуг')
                ->set_rows(2)
                ->set_help_text('Если пусто — используется description по умолчанию')
                ->set_width(50),
            
            Field::make('textarea', 'crb_seo_description_archive', 'Description для архивов')
                ->set_rows(2)
                ->set_help_text('Если пусто — используется description по умолчанию')
                ->set_width(50),
            
            Field::make('textarea', 'crb_seo_description_taxonomy', 'Description для категорий')
                ->set_rows(2)
                ->set_help_text('Если пусто — используется description по умолчанию')
                ->set_width(50),
            
            Field::make('textarea', 'crb_seo_description_promotions', 'Description для страницы акций')
                ->set_rows(2)
                ->set_default_value('Актуальные акции и скидки стоматологической клиники. Специальные предложения на лечение зубов.')
                ->set_help_text('Если пусто — используется description по умолчанию')
                ->set_width(50),
        ])
        
        // Вкладка: Keywords
        ->add_tab('Keywords', [
            Field::make('text', 'crb_seo_keywords_default', 'Keywords по умолчанию')
                ->set_help_text('Через запятую. Используются, если у страницы не заданы свои keywords'),
            
            Field::make('separator', 'crb_seo_sep_kw_templates', 'Keywords для разных типов'),
            
            Field::make('text', 'crb_seo_keywords_page', 'Keywords для страниц')
                ->set_help_text('Если пусто — используются keywords по умолчанию')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_keywords_post', 'Keywords для записей')
                ->set_help_text('Если пусто — используются keywords по умолчанию')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_keywords_doctor', 'Keywords для врачей')
                ->set_help_text('Если пусто — используются keywords по умолчанию')
                ->set_width(50),
            
            Field::make('text', 'crb_seo_keywords_service', 'Keywords для услуг')
                ->set_help_text('Если пусто — используются keywords по умолчанию')
                ->set_width(50),
        ])
        
        // Вкладка: Индексация
        ->add_tab('Индексация', [
            Field::make('checkbox', 'crb_seo_noindex_default', 'noindex по умолчанию')
                ->set_help_text('Если включено — все страницы будут noindex (кроме тех, где явно снята галочка)'),
            
            Field::make('checkbox', 'crb_seo_nofollow_default', 'nofollow по умолчанию')
                ->set_help_text('Если включено — все страницы будут nofollow'),
            
            Field::make('separator', 'crb_seo_sep_special', 'Специальные страницы'),
            
            Field::make('checkbox', 'crb_seo_noindex_search', 'noindex для страницы поиска')
                ->set_help_text('Рекомендуется: да, чтобы не индексировать дубли')
                ->set_default_value(true),
            
            Field::make('checkbox', 'crb_seo_noindex_404', 'noindex для страницы 404')
                ->set_help_text('Рекомендуется: да')
                ->set_default_value(true),
        ]);
}

// ============================================
// 2. SEO-ПОЛЯ ДЛЯ СТРАНИЦ (Post Meta)
// ============================================
add_action('carbon_fields_register_fields', 'dental_register_seo_post_meta');

function dental_register_seo_post_meta() {
    $post_types = ['page', 'post', 'doctor', 'service'];
    
    Container::make('post_meta', 'SEO настройки страницы')
        ->where('post_type', 'IN', $post_types)
        ->add_tab('SEO', [
            Field::make('text', 'crb_seo_title', 'Title страницы')
                ->set_help_text('Если пусто — используется шаблон из настроек темы'),
            
            Field::make('textarea', 'crb_seo_description', 'Description страницы')
                ->set_rows(3)
                ->set_help_text('Если пусто — используется шаблон из настроек темы'),
            
            Field::make('text', 'crb_seo_keywords', 'Keywords страницы')
                ->set_help_text('Через запятую. Если пусто — используются keywords из настроек темы'),
            
            Field::make('separator', 'crb_seo_sep_indexation', 'Индексация'),
            
            Field::make('checkbox', 'crb_seo_noindex', 'noindex (не индексировать)')
                ->set_help_text('Добавляет meta robots: noindex'),
            
            Field::make('checkbox', 'crb_seo_nofollow', 'nofollow (не переходить по ссылкам)')
                ->set_help_text('Добавляет meta robots: nofollow'),
        ]);
}

// ============================================
// 2.1. SEO-ПОЛЯ ДЛЯ ТАКСОНОМИЙ (Term Meta)
// ============================================
add_action('carbon_fields_register_fields', 'dental_register_seo_term_meta');

function dental_register_seo_term_meta() {
    Container::make('term_meta', 'SEO настройки категории')
        ->where('term_taxonomy', 'IN', ['service_category', 'doctor_specialty', 'category'])
        ->add_tab('SEO', [
            Field::make('text', 'crb_seo_title', 'Title страницы')
                ->set_help_text('Если пусто — используется шаблон из настроек темы'),
            
            Field::make('textarea', 'crb_seo_description', 'Description страницы')
                ->set_rows(3)
                ->set_help_text('Если пусто — используется шаблон из настроек темы'),
            
            Field::make('text', 'crb_seo_keywords', 'Keywords страницы')
                ->set_help_text('Через запятую'),
            
            Field::make('separator', 'crb_seo_sep_indexation', 'Индексация'),
            
            Field::make('checkbox', 'crb_seo_noindex', 'noindex (не индексировать)')
                ->set_help_text('Добавляет meta robots: noindex'),
            
            Field::make('checkbox', 'crb_seo_nofollow', 'nofollow (не переходить по ссылкам)')
                ->set_help_text('Добавляет meta robots: nofollow'),
        ]);
}

// ============================================
// 3. ВСПОМОГАТЕЛЬНАЯ ФУНКЦИЯ: ПОДСТАНОВКА ПЛЕЙСХОЛДЕРОВ
// ============================================
function dental_replace_seo_placeholders($template, $context = []) {
    $separator = carbon_get_theme_option('crb_seo_title_separator') ?: ' | ';
    $site_name = carbon_get_theme_option('crb_seo_site_name') ?: get_bloginfo('name');
    
    $replacements = [
        '{separator}' => $separator,
        '{site_name}' => $site_name,
        '{page_title}' => $context['page_title'] ?? '',
        '{post_type}' => $context['post_type'] ?? '',
        '{term_name}' => $context['term_name'] ?? '',
        '{search_query}' => $context['search_query'] ?? '',
    ];
    
    return str_replace(array_keys($replacements), array_values($replacements), $template);
}

// ============================================
// 4. ФИЛЬТРАЦИЯ TITLE ЧЕРЕЗ СТАНДАРТНЫЙ WP МЕХАНИЗМ
// ============================================
add_filter('document_title_parts', 'dental_filter_title', 20);

function dental_filter_title($title) {
    $separator = carbon_get_theme_option('crb_seo_title_separator') ?: ' | ';
    $site_name = carbon_get_theme_option('crb_seo_site_name') ?: get_bloginfo('name');
    
    // 1. Одиночные записи и страницы (post, page, doctor, service)
    if (is_singular()) {
        $post_id = get_queried_object_id();
        $custom_title = carbon_get_post_meta($post_id, 'crb_seo_title');
        
        if (!empty($custom_title)) {
            $title['title'] = $custom_title;
            $title['site'] = '';
        } else {
            $post_type = get_post_type($post_id);
            $template_key = 'crb_seo_title_' . $post_type;
            $template = carbon_get_theme_option($template_key);
            
            if (empty($template)) {
                $template = '{page_title}{separator}{site_name}';
            }
            
            $page_title = get_the_title($post_id);
            $full_title = dental_replace_seo_placeholders($template, ['page_title' => $page_title]);
            
            $parts = explode($separator, $full_title, 2);
            $title['title'] = trim($parts[0]);
            $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
        }
    }
    // 2. Рубрики статей (стандартная таксономия category)
    elseif (is_category()) {
        $term = get_queried_object();
        $term_id = $term->term_id;
        $custom_title = carbon_get_term_meta($term_id, 'crb_seo_title');
        
        if (!empty($custom_title)) {
            $title['title'] = $custom_title;
            $title['site'] = '';
        } else {
            $template = carbon_get_theme_option('crb_seo_title_category');
            if (empty($template)) {
                $template = '{term_name}{separator}{site_name}';
            }
            
            $full_title = dental_replace_seo_placeholders($template, ['term_name' => $term->name]);
            $parts = explode($separator, $full_title, 2);
            $title['title'] = trim($parts[0]);
            $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
        }
    }
    // 3. Кастомные таксономии (категории услуг, специализации врачей)
    elseif (is_tax()) {
        $term = get_queried_object();
        $term_id = $term->term_id;
        $custom_title = carbon_get_term_meta($term_id, 'crb_seo_title');
        
        if (!empty($custom_title)) {
            $title['title'] = $custom_title;
            $title['site'] = '';
        } else {
            $template = carbon_get_theme_option('crb_seo_title_taxonomy');
            if (empty($template)) {
                $template = '{term_name}{separator}{site_name}';
            }
            
            $full_title = dental_replace_seo_placeholders($template, ['term_name' => $term->name]);
            $parts = explode($separator, $full_title, 2);
            $title['title'] = trim($parts[0]);
            $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
        }
    }
    // 4. Страница поиска
    elseif (is_search()) {
        $template = carbon_get_theme_option('crb_seo_title_search');
        if (empty($template)) {
            $template = 'Поиск: {search_query}{separator}{site_name}';
        }
        
        $search_query = get_search_query();
        $full_title = dental_replace_seo_placeholders($template, ['search_query' => $search_query]);
        $parts = explode($separator, $full_title, 2);
        $title['title'] = trim($parts[0]);
        $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
    }
    // 5. Страница 404
    elseif (is_404()) {
        $template = carbon_get_theme_option('crb_seo_title_404');
        if (empty($template)) {
            $template = 'Страница не найдена{separator}{site_name}';
        }
        
        $full_title = dental_replace_seo_placeholders($template, []);
        $parts = explode($separator, $full_title, 2);
        $title['title'] = trim($parts[0]);
        $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
    }
    // 6. Архивы CPT (список всех врачей / список всех услуг)
    elseif (is_post_type_archive()) {
        $post_type = get_query_var('post_type');
        $post_type_obj = get_post_type_object($post_type);
        $archive_title = $post_type_obj->labels->name;
        
        $template = carbon_get_theme_option('crb_seo_title_archive');
        if (empty($template)) {
            $template = '{post_type}{separator}{site_name}';
        }
        
        $full_title = dental_replace_seo_placeholders($template, ['post_type' => $archive_title]);
        $parts = explode($separator, $full_title, 2);
        $title['title'] = trim($parts[0]);
        $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
    }
    // 7. Страница акций
    elseif (is_page_template('page-promotions.php')) {
        $post_id = get_queried_object_id();
        $custom_title = carbon_get_post_meta($post_id, 'crb_seo_title');
        
        if (!empty($custom_title)) {
            $title['title'] = $custom_title;
            $title['site'] = '';
        } else {
            $template = carbon_get_theme_option('crb_seo_title_promotions');
            if (empty($template)) {
                $template = 'Акции и скидки{separator}{site_name}';
            }
            
            $full_title = dental_replace_seo_placeholders($template, []);
            $parts = explode($separator, $full_title, 2);
            $title['title'] = trim($parts[0]);
            $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
        }
    }
    // 8. Главная страница
    elseif (is_front_page()) {
        $template = carbon_get_theme_option('crb_seo_title_front');
        if (empty($template)) {
            $template = '{site_name}';
        }
        
        $full_title = dental_replace_seo_placeholders($template, []);
        $parts = explode($separator, $full_title, 2);
        $title['title'] = trim($parts[0]);
        $title['site'] = isset($parts[1]) ? trim($parts[1]) : '';
    }
    
    return $title;
}

// ============================================
// 5. ВЫВОД DESCRIPTION, KEYWORDS, ROBOTS
// ============================================
add_action('wp_head', 'dental_output_seo_meta', 1);

function dental_output_seo_meta() {
    // Глобальные настройки
    $default_description = carbon_get_theme_option('crb_seo_description_default');
    $default_keywords = carbon_get_theme_option('crb_seo_keywords_default');
    $default_noindex = carbon_get_theme_option('crb_seo_noindex_default');
    $default_nofollow = carbon_get_theme_option('crb_seo_nofollow_default');
    
    $description = '';
    $keywords = '';
    $noindex = $default_noindex;
    $nofollow = $default_nofollow;
    
    // 1. Одиночные записи
    if (is_singular()) {
        $post_id = get_queried_object_id();
        $post_type = get_post_type($post_id);
        
        $custom_description = carbon_get_post_meta($post_id, 'crb_seo_description');
        $custom_keywords = carbon_get_post_meta($post_id, 'crb_seo_keywords');
        $custom_noindex = carbon_get_post_meta($post_id, 'crb_seo_noindex');
        $custom_nofollow = carbon_get_post_meta($post_id, 'crb_seo_nofollow');
        
        // Description: индивидуальное → шаблон для типа → дефолтное → excerpt
        if (!empty($custom_description)) {
            $description = $custom_description;
        } else {
            $template_key = 'crb_seo_description_' . $post_type;
            $template = carbon_get_theme_option($template_key);
            $description = !empty($template) ? $template : $default_description;
        }
        
        if (empty($description)) {
            $description = wp_trim_words(get_the_excerpt($post_id), 30, '...');
        }
        
        // Keywords: индивидуальные → для типа → дефолтные
        $keywords_key = 'crb_seo_keywords_' . $post_type;
        $keywords_template = carbon_get_theme_option($keywords_key);
        $keywords = !empty($custom_keywords) ? $custom_keywords : (!empty($keywords_template) ? $keywords_template : $default_keywords);
        
        // Индексация
        $noindex = !empty($custom_noindex) ? true : $default_noindex;
        $nofollow = !empty($custom_nofollow) ? true : $default_nofollow;
    }
    // 2. Рубрики статей (category)
    elseif (is_category()) {
        $term = get_queried_object();
        $term_id = $term->term_id;
        
        $custom_description = carbon_get_term_meta($term_id, 'crb_seo_description');
        $custom_keywords = carbon_get_term_meta($term_id, 'crb_seo_keywords');
        $custom_noindex = carbon_get_term_meta($term_id, 'crb_seo_noindex');
        $custom_nofollow = carbon_get_term_meta($term_id, 'crb_seo_nofollow');
        
        $description = !empty($custom_description) ? $custom_description : carbon_get_theme_option('crb_seo_description_taxonomy');
        if (empty($description)) $description = $default_description;
        
        $keywords = !empty($custom_keywords) ? $custom_keywords : $default_keywords;
        
        $noindex = !empty($custom_noindex) ? true : $default_noindex;
        $nofollow = !empty($custom_nofollow) ? true : $default_nofollow;
    }
    // 3. Кастомные таксономии
    elseif (is_tax()) {
        $term = get_queried_object();
        $term_id = $term->term_id;
        
        $custom_description = carbon_get_term_meta($term_id, 'crb_seo_description');
        $custom_keywords = carbon_get_term_meta($term_id, 'crb_seo_keywords');
        $custom_noindex = carbon_get_term_meta($term_id, 'crb_seo_noindex');
        $custom_nofollow = carbon_get_term_meta($term_id, 'crb_seo_nofollow');
        
        $description = !empty($custom_description) ? $custom_description : carbon_get_theme_option('crb_seo_description_taxonomy');
        if (empty($description)) $description = $default_description;
        
        $keywords = !empty($custom_keywords) ? $custom_keywords : $default_keywords;
        
        $noindex = !empty($custom_noindex) ? true : $default_noindex;
        $nofollow = !empty($custom_nofollow) ? true : $default_nofollow;
    }
    // 4. Страница поиска
    elseif (is_search()) {
        $description = 'Результаты поиска по запросу: ' . get_search_query();
        $keywords = '';
        $noindex = carbon_get_theme_option('crb_seo_noindex_search') ? true : $default_noindex;
        $nofollow = $default_nofollow;
    }
    // 5. Страница 404
    elseif (is_404()) {
        $description = 'Запрашиваемая страница не найдена. Воспользуйтесь поиском или вернитесь на главную.';
        $keywords = '';
        $noindex = carbon_get_theme_option('crb_seo_noindex_404') ? true : $default_noindex;
        $nofollow = $default_nofollow;
    }
    // 6. Страница акций
    elseif (is_page_template('page-promotions.php')) {
        $post_id = get_queried_object_id();
        $custom_description = carbon_get_post_meta($post_id, 'crb_seo_description');
        
        $description = !empty($custom_description) ? $custom_description : carbon_get_theme_option('crb_seo_description_promotions');
        if (empty($description)) $description = $default_description;
        
        $keywords = $default_keywords;
        $noindex = $default_noindex;
        $nofollow = $default_nofollow;
    }
    // 7. Архивы CPT и Главная
    elseif (is_post_type_archive() || is_front_page()) {
        $description = carbon_get_theme_option('crb_seo_description_archive');
        if (empty($description)) $description = $default_description;
        
        $keywords = $default_keywords;
        $noindex = $default_noindex;
        $nofollow = $default_nofollow;
    }
    
    // Подстановка плейсхолдеров в description
    if (!empty($description)) {
        $context = [];
        if (is_singular()) {
            $context['page_title'] = get_the_title();
        } elseif (is_category() || is_tax()) {
            $context['term_name'] = get_queried_object()->name;
        } elseif (is_post_type_archive()) {
            $post_type_obj = get_post_type_object(get_query_var('post_type'));
            $context['post_type'] = $post_type_obj->labels->name;
        } elseif (is_search()) {
            $context['search_query'] = get_search_query();
        }
        $description = dental_replace_seo_placeholders($description, $context);
    }
    
    // Вывод Description
    if (!empty($description)) {
        echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    }
    // Вывод Keywords
    if (!empty($keywords)) {
        echo '<meta name="keywords" content="' . esc_attr($keywords) . '">' . "\n";
    }
    // Вывод Robots
    if ($noindex || $nofollow) {
        $robots = [];
        if ($noindex) $robots[] = 'noindex';
        if ($nofollow) $robots[] = 'nofollow';
        echo '<meta name="robots" content="' . esc_attr(implode(',', $robots)) . '">' . "\n";
    }
}