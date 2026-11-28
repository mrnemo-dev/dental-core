<?php
/**
 * Template Name: Документы
 */
get_header();
the_post();

// Получаем все категории документов
$categories = get_terms([
    'taxonomy'   => 'document_category',
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
]);

// Получаем все документы
$documents = get_posts([
    'post_type'      => 'document',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order title',
    'order'          => 'ASC',
]);

// Группируем документы по категориям
$grouped_docs = [];
foreach ($documents as $doc) {
    $terms = wp_get_post_terms($doc->ID, 'document_category');
    $cat_slug = !empty($terms) ? $terms[0]->slug : 'documents';
    $cat_name = !empty($terms) ? $terms[0]->name : 'Документы';
    
    if (!isset($grouped_docs[$cat_slug])) {
        $grouped_docs[$cat_slug] = [
            'name'  => $cat_name,
            'items' => [],
        ];
    }
    $grouped_docs[$cat_slug]['items'][] = $doc;
}
?>

<?php get_template_part('template-parts/breadcrumbs'); ?>

<!-- HERO с табами -->
<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
        <?php
        $subtitle = carbon_get_post_meta(get_the_ID(), 'crb_page_subtitle');
        if ($subtitle) :
        ?>
            <p class="page-hero__subtitle"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>

        <!-- Табы -->
        <div class="documents-tabs" id="documentsTabs">
            <button class="documents-tabs__btn is-active" data-filter="all">Все</button>
            <?php foreach ($categories as $cat) : ?>
                <button class="documents-tabs__btn" data-filter="<?php echo esc_attr($cat->slug); ?>">
                    <?php echo esc_html($cat->name); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- СПИСОК ДОКУМЕНТОВ -->
<section class="page-content">
    <div class="page-content__inner">
        <?php if (get_the_content()) : ?>
            <div class="page-content__text">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>

        <div class="documents-list" id="documentsList">
            <?php if (!empty($grouped_docs)) : ?>
                <?php foreach ($grouped_docs as $cat_slug => $category) : ?>
                    <div class="documents-group" data-category="<?php echo esc_attr($cat_slug); ?>">
                        <h2 class="documents-group__title"><?php echo esc_html($category['name']); ?></h2>
                        <ul class="documents-group__list">
                            <?php foreach ($category['items'] as $i => $doc) :
                                $file_id = carbon_get_post_meta($doc->ID, 'crb_document_file');
                                if (!$file_id) continue;
                                
                                $file_url = wp_get_attachment_url($file_id);
                                $file_name = get_the_title($file_id);
                                $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
                            ?>
                            <li class="documents-group__item">
                                <span class="documents-group__number"><?php echo $i + 1; ?>.</span>
                                <a href="<?php echo esc_url($file_url); ?>" class="documents-group__link" target="_blank" rel="noopener">
                                    <?php echo esc_html($file_name); ?>
                                    <span class="documents-group__ext">.<?php echo strtolower($file_ext); ?></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>Документы не найдены.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>