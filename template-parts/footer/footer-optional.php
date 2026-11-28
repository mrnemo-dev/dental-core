<?php
/**
 * Футер — опциональные блоки (карта, соцсети)
 *
 * Источник — theme_options → crb_footer_blocks (CF complex).
 * Клиент может добавлять, удалять и менять порядок блоков перетаскиванием.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$blocks = carbon_get_theme_option( 'crb_footer_blocks' );

if ( empty( $blocks ) ) {
    return;
}
?>

<div class="footer-optional">
    <div class="footer-optional__inner">
        <?php foreach ( $blocks as $block ) :
            $type = $block['_type'] ?? '';

            if ( 'map' === $type ) :
                $iframe = $block['iframe'] ?? '';
                $height = $block['height'] ?? '300';

                if ( ! $iframe ) {
                    continue;
                }
            ?>
                <div class="footer-map" style="height: <?php echo esc_attr( (int) $height ); ?>px;">
                    <?php
                    // iframe выводится без экранирования — это ожидаемый HTML из Яндекс.Конструктора.
                    // Поле доступно только администратору в theme_options, XSS-риск минимален.
                    echo $iframe;
                    ?>
                </div>

            <?php elseif ( 'socials' === $type ) : ?>

                <?php
                get_template_part( 'template-parts/footer/footer-socials', null, [
                    'title'   => $block['title'] ?? '',
                    'socials' => $block['socials'] ?? [],
                ] );
                ?>

            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>