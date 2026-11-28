<?php
$footer_blocks = carbon_get_theme_option('crb_footer_blocks');
$sticky_socials = [];

if (is_array($footer_blocks)) {
    foreach ($footer_blocks as $block) {
        if (isset($block['_type']) && $block['_type'] === 'socials' && !empty($block['socials'])) {
            $sticky_socials = array_filter($block['socials'], function($s) {
                return !empty($s['crb_social_show_sticky']) && !empty($s['crb_social_sticky_icon']);
            });
            break;
        }
    }
}

if (empty($sticky_socials)) return;
?>

<div class="sticky-socials" id="stickySocials">
    <!-- Раскрывающийся список (появляется ВВЕРХ при клике) -->
    <div class="sticky-socials__dropdown">
        <?php foreach ($sticky_socials as $s) :
            $icon_type = $s['icon'] ?? '';
            $url       = $s['link'] ?? '';
            $icon_id   = $s['crb_social_sticky_icon'] ?? 0;
            $icon_url  = $icon_id ? wp_get_attachment_image_url($icon_id, 'full') : '';
            
            if (!$url || !$icon_url) continue;

            $href = $url;
            if ($icon_type === 'phone') {
                $href = 'tel:' . preg_replace('/[^0-9+]/', '', $url);
            }
        ?>
        <a href="<?php echo esc_url($href); ?>" class="sticky-socials__dropdown-item" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($icon_type); ?>">
            <img src="<?php echo esc_url($icon_url); ?>" alt="<?php echo esc_attr($icon_type); ?>">
        </a>
        <?php endforeach; ?>
        
        <!-- Крестик закрытия ВНИЗУ списка -->
        <button class="sticky-socials__close" id="stickySocialsClose" aria-label="Закрыть">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    <!-- Анимированный триггер (иконки сменяются слева направо) -->
    <div class="sticky-socials__trigger" id="stickySocialsTrigger">
        <?php foreach ($sticky_socials as $s) :
            $icon_id   = $s['crb_social_sticky_icon'] ?? 0;
            $icon_url  = $icon_id ? wp_get_attachment_image_url($icon_id, 'full') : '';
            if (!$icon_url) continue;
        ?>
        <img src="<?php echo esc_url($icon_url); ?>" alt="" class="sticky-socials__trigger-icon">
        <?php endforeach; ?>
    </div>
        <!-- Кнопка "наверх" -->
    <button class="sticky-socials__up" id="scrollTopBtn" aria-label="Наверх">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
    </button>
</div>