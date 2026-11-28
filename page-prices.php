<?php
/**
 * Template Name: Цены (авто из услуг)
 *
 * Автоматически собирает все цены из услуг (crb_service_prices)
 * и группирует по категориям услуг.
 *
 * Клиент создаёт страницу «Цены», выбирает этот шаблон в атрибутах —
 * и на странице появляются все цены из услуг, без ручного заполнения.
 */

get_header();
the_post();

$page_title   = get_the_title();
$page_content = get_the_content();

// Все категории услуг
$categories = get_terms( [
    'taxonomy'   => 'service_category',
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
] );
if ( is_wp_error( $categories ) ) {
    $categories = [];
}

// Все услуги
$services_query = new WP_Query( [
    'post_type'      => 'service',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
] );

// Группировка: по категориям + отдельно «без категории»
$grouped  = [];   // [term_id] => [WP_Post, ...]
$no_cat   = [];   // [WP_Post, ...]

foreach ( $services_query->posts as $service_post ) {
    $prices = carbon_get_post_meta( $service_post->ID, 'crb_service_prices' );
    if ( empty( $prices ) ) {
        continue; // без цен — пропускаем
    }

    $terms = get_the_terms( $service_post->ID, 'service_category' );

    if ( empty( $terms ) || is_wp_error( $terms ) ) {
        $no_cat[] = $service_post;
        continue;
    }

    foreach ( $terms as $term ) {
        if ( ! isset( $grouped[ $term->term_id ] ) ) {
            $grouped[ $term->term_id ] = [];
        }
        $grouped[ $term->term_id ][] = $service_post;
    }
}

// Только категории, в которых есть услуги с ценами (для навигации)
$active_cats = [];
foreach ( $categories as $cat ) {
    if ( ! empty( $grouped[ $cat->term_id ] ) ) {
        $active_cats[] = $cat;
    }
}

$has_prices = ! empty( $active_cats ) || ! empty( $no_cat );
?>

<!-- HERO -->
<section class="prices-hero">
    <div class="prices-hero__inner">
        <h1 class="prices-hero__title"><?php echo esc_html( $page_title ); ?></h1>
        <?php if ( $page_content ) : ?>
            <div class="prices-hero__desc">
                <?php echo apply_filters( 'the_content', $page_content ); ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if ( ! $has_prices ) : ?>
    <!-- Нет ни одной услуги с ценами -->
    <section class="prices-empty">
        <div class="prices-empty__inner">
            <p>Прайс-лист обновляется. Оставьте заявку — мы пришлём актуальные цены.</p>
            <a href="#" class="prices-empty__cta" data-open-modal="appointment">Записаться на консультацию</a>
        </div>
    </section>
<?php else : ?>

    <!-- НАВИГАЦИЯ ПО КАТЕГОРИЯМ -->
    <?php if ( ! empty( $active_cats ) ) : ?>
        <section class="prices-nav">
            <div class="prices-nav__inner">
                <?php foreach ( $active_cats as $cat ) : ?>
                    <a href="#cat-<?php echo esc_attr( $cat->slug ); ?>" class="prices-nav__item">
                        <?php echo esc_html( $cat->name ); ?>
                    </a>
                <?php endforeach; ?>
                <?php if ( ! empty( $no_cat ) ) : ?>
                    <a href="#cat-other" class="prices-nav__item">Прочие услуги</a>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- СЕКЦИИ ПО КАТЕГОРИЯМ -->
    <div class="prices-content">

        <?php foreach ( $active_cats as $cat ) :
            $services = $grouped[ $cat->term_id ];
        ?>
            <section class="prices-cat" id="cat-<?php echo esc_attr( $cat->slug ); ?>">
                <div class="prices-cat__inner">
                    <h2 class="prices-cat__title">
                        <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="prices-cat__title-link">
                            <?php echo esc_html( $cat->name ); ?>
                        </a>
                    </h2>

                    <table class="prices-table">
                        <tbody>
                            <?php foreach ( $services as $service_post ) :
                                $prices = carbon_get_post_meta( $service_post->ID, 'crb_service_prices' );
                            ?>
                                <tr class="prices-table__service-row">
                                    <td colspan="3">
                                        <a href="<?php echo esc_url( get_permalink( $service_post->ID ) ); ?>" class="prices-table__service-link">
                                            <?php echo esc_html( $service_post->post_title ); ?>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                        </a>
                                    </td>
                                </tr>

                                <?php foreach ( $prices as $row ) :
                                    $name = $row['name'] ?? '';
                                    $price = $row['price'] ?? '';
                                    $time  = $row['duration'] ?? '';
                                    $note  = $row['note'] ?? '';
                                    if ( ! $name ) continue;
                                ?>
                                    <tr class="prices-table__row">
                                        <td>
                                            <span class="prices-table__name"><?php echo esc_html( $name ); ?></span>
                                            <?php if ( $note ) : ?>
                                                <span class="prices-table__note"><?php echo esc_html( $note ); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="prices-table__price"><?php echo esc_html( $price ); ?></td>
                                        <td class="prices-table__time"><?php echo esc_html( $time ); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endforeach; ?>

        <!-- УСЛУГИ БЕЗ КАТЕГОРИИ -->
        <?php if ( ! empty( $no_cat ) ) : ?>
            <section class="prices-cat" id="cat-other">
                <div class="prices-cat__inner">
                    <h2 class="prices-cat__title">Прочие услуги</h2>

                    <table class="prices-table">
                        <tbody>
                            <?php foreach ( $no_cat as $service_post ) :
                                $prices = carbon_get_post_meta( $service_post->ID, 'crb_service_prices' );
                            ?>
                                <tr class="prices-table__service-row">
                                    <td colspan="3">
                                        <a href="<?php echo esc_url( get_permalink( $service_post->ID ) ); ?>" class="prices-table__service-link">
                                            <?php echo esc_html( $service_post->post_title ); ?>
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                        </a>
                                    </td>
                                </tr>
                                <?php foreach ( $prices as $row ) :
                                    $name = $row['name'] ?? '';
                                    $price = $row['price'] ?? '';
                                    $time  = $row['duration'] ?? '';
                                    $note  = $row['note'] ?? '';
                                    if ( ! $name ) continue;
                                ?>
                                    <tr class="prices-table__row">
                                        <td>
                                            <span class="prices-table__name"><?php echo esc_html( $name ); ?></span>
                                            <?php if ( $note ) : ?>
                                                <span class="prices-table__note"><?php echo esc_html( $note ); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="prices-table__price"><?php echo esc_html( $price ); ?></td>
                                        <td class="prices-table__time"><?php echo esc_html( $time ); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>

    </div>
<?php endif; ?>

<!-- CTA -->
<section class="prices-cta">
    <div class="prices-cta__inner">
        <h2 class="prices-cta__title">Не нашли нужную услугу в прайсе?</h2>
        <p class="prices-cta__text">Свяжитесь с нами — подберём лечение и рассчитаем стоимость</p>
        <a href="#" class="prices-cta__btn" data-open-modal="appointment">Записаться на консультацию</a>
    </div>
</section>

<?php get_footer(); ?>