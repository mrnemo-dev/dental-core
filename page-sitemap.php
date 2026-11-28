<?php
/**
 * Template Name: Карта сайта
 *
 * Автоматически собирает все страницы, услуги, врачей, статьи.
 * Клиент создаёт страницу «Карта сайта», выбирает этот шаблон.
 */

get_header();
the_post();

// ─── 1. Основные страницы ───
// Исключаем: главную, политику, саму карту сайта
$excluded_slugs = [ 'privacy-policy', 'politika-konfidencialnosti', 'sitemap', 'karta-sajta' ];

$pages = get_pages( [
    'sort_column' => 'menu_order,post_title',
    'sort_order'  => 'ASC',
    'post_status' => 'publish',
] );

// Убираем главную и служебные
$pages_filtered = array_filter( $pages, function( $p ) use ( $excluded_slugs ) {
    if ( (int) $p->ID === (int) get_option( 'page_on_front' ) ) {
        return false;
    }
    return ! in_array( $p->post_name, $excluded_slugs, true );
} );

// ─── 2. Услуги по категориям ───
$service_categories = get_terms( [
    'taxonomy'   => 'service_category',
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
] );
if ( is_wp_error( $service_categories ) ) {
    $service_categories = [];
}

// Услуги без категории
$services_no_cat = get_posts( [
    'post_type'      => 'service',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
    'tax_query'      => [
        [
            'taxonomy' => 'service_category',
            'operator' => 'NOT EXISTS',
        ],
    ],
] );

// ─── 3. Врачи по специализациям ───
$doctor_specialties = get_terms( [
    'taxonomy'   => 'doctor_specialty',
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
] );
if ( is_wp_error( $doctor_specialties ) ) {
    $doctor_specialties = [];
}

// ─── 4. Статьи (блог) ───
$posts = get_posts( [
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
] );
?>

<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

<!-- HERO -->
<section class="page-hero">
    <div class="page-hero__inner">
        <h1 class="page-hero__title"><?php the_title(); ?></h1>
    </div>
</section>

<!-- КАРТА САЙТА -->
<section class="sitemap">
    <div class="sitemap__inner">
        <div class="sitemap__grid">

            <!-- СТРАНИЦЫ -->
            <?php if ( ! empty( $pages_filtered ) ) : ?>
                <div class="sitemap__block">
                    <h2 class="sitemap__title">Страницы</h2>
                    <ul class="sitemap__list">
                        <?php foreach ( $pages_filtered as $page ) : ?>
                            <li class="sitemap__item">
                                <a href="<?php echo esc_url( get_permalink( $page->ID ) ); ?>" class="sitemap__link">
                                    <?php echo esc_html( $page->post_title ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- УСЛУГИ (по категориям) -->
            <?php if ( ! empty( $service_categories ) || ! empty( $services_no_cat ) ) : ?>
                <div class="sitemap__block">
                    <h2 class="sitemap__title">
                        <a href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>" class="sitemap__title-link">
                            Услуги
                        </a>
                    </h2>

                    <?php foreach ( $service_categories as $cat ) :
                        $cat_services = get_posts( [
                            'post_type'      => 'service',
                            'posts_per_page' => -1,
                            'orderby'        => 'title',
                            'order'          => 'ASC',
                            'tax_query'      => [
                                [
                                    'taxonomy' => 'service_category',
                                    'field'    => 'term_id',
                                    'terms'    => $cat->term_id,
                                ],
                            ],
                        ] );

                        if ( empty( $cat_services ) ) continue;
                    ?>
                        <div class="sitemap__subblock">
                            <h3 class="sitemap__subtitle">
                                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="sitemap__link">
                                    <?php echo esc_html( $cat->name ); ?>
                                </a>
                            </h3>
                            <ul class="sitemap__list">
                                <?php foreach ( $cat_services as $service ) : ?>
                                    <li class="sitemap__item">
                                        <a href="<?php echo esc_url( get_permalink( $service->ID ) ); ?>" class="sitemap__link">
                                            <?php echo esc_html( $service->post_title ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>

                    <?php if ( ! empty( $services_no_cat ) ) : ?>
                        <div class="sitemap__subblock">
                            <h3 class="sitemap__subtitle">Прочие услуги</h3>
                            <ul class="sitemap__list">
                                <?php foreach ( $services_no_cat as $service ) : ?>
                                    <li class="sitemap__item">
                                        <a href="<?php echo esc_url( get_permalink( $service->ID ) ); ?>" class="sitemap__link">
                                            <?php echo esc_html( $service->post_title ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- ВРАЧИ (по специализациям) -->
            <?php if ( ! empty( $doctor_specialties ) ) : ?>
                <div class="sitemap__block">
                    <h2 class="sitemap__title">
                        <a href="<?php echo esc_url( get_post_type_archive_link( 'doctor' ) ); ?>" class="sitemap__title-link">
                            Врачи
                        </a>
                    </h2>

                    <?php foreach ( $doctor_specialties as $spec ) :
                        $spec_doctors = get_posts( [
                            'post_type'      => 'doctor',
                            'posts_per_page' => -1,
                            'orderby'        => 'title',
                            'order'          => 'ASC',
                            'tax_query'      => [
                                [
                                    'taxonomy' => 'doctor_specialty',
                                    'field'    => 'term_id',
                                    'terms'    => $spec->term_id,
                                ],
                            ],
                        ] );

                        if ( empty( $spec_doctors ) ) continue;
                    ?>
                        <div class="sitemap__subblock">
                            <h3 class="sitemap__subtitle">
                                <a href="<?php echo esc_url( get_term_link( $spec ) ); ?>" class="sitemap__link">
                                    <?php echo esc_html( $spec->name ); ?>
                                </a>
                            </h3>
                            <ul class="sitemap__list">
                                <?php foreach ( $spec_doctors as $doctor ) : ?>
                                    <li class="sitemap__item">
                                        <a href="<?php echo esc_url( get_permalink( $doctor->ID ) ); ?>" class="sitemap__link">
                                            <?php echo esc_html( $doctor->post_title ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- СТАТЬИ -->
            <?php if ( ! empty( $posts ) ) : ?>
                <div class="sitemap__block">
                    <h2 class="sitemap__title">
                        <?php
                        $blog_page_id = get_option( 'page_for_posts' );
                        $blog_url     = $blog_page_id ? get_permalink( $blog_page_id ) : '';
                        $blog_title   = $blog_page_id ? get_the_title( $blog_page_id ) : 'Статьи';
                        ?>
                        <?php if ( $blog_url ) : ?>
                            <a href="<?php echo esc_url( $blog_url ); ?>" class="sitemap__title-link">
                                <?php echo esc_html( $blog_title ); ?>
                            </a>
                        <?php else : ?>
                            <?php echo esc_html( $blog_title ); ?>
                        <?php endif; ?>
                    </h2>
                    <ul class="sitemap__list">
                        <?php foreach ( $posts as $post_item ) : ?>
                            <li class="sitemap__item">
                                <a href="<?php echo esc_url( get_permalink( $post_item->ID ) ); ?>" class="sitemap__link">
                                    <?php echo esc_html( $post_item->post_title ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>