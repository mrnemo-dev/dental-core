<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <script>
    if (localStorage.getItem('vi_mode') === '1') {
        document.documentElement.classList.add('vi-mode');
    }
    </script>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<header class="site-header" id="siteHeader">
    <div class="site-header__grid">
        
        <!-- Логотип (занимает обе строки) -->
        <div class="site-header__logo-wrap">
            <button class="site-header__burger" id="burgerMenu" aria-label="Открыть меню">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <a href="/" class="site-header__logo">
                <?php
                $logo_id = carbon_get_theme_option('crb_logo');
                if ($logo_id) {
                    echo wp_get_attachment_image($logo_id, 'full', false, ['class' => 'site-header__logo-img', 'alt' => 'Клиника']);
                } else {
                    ?>
                    <span class="site-header__logo-emoji">🦷</span>
                    <?php
                }
                ?>
                <div class="site-header__logo-text">
                    <span class="site-header__logo-title"><?php echo esc_html(carbon_get_theme_option('crb_clinic_name')); ?></span>
                    <span class="site-header__logo-subtitle"><?php echo esc_html(carbon_get_theme_option('crb_clinic_subtitle')); ?></span>
                </div>
            </a>
        </div>

        <nav class="site-header__top-nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'header-top',
                'container'      => false,
                'menu_class'     => 'site-header__top-menu',
                'fallback_cb'    => false,
                'depth'          => 1,
            ));
            ?>
            <div class="site-header__more">
                <button class="site-header__more-btn" aria-label="Ещё">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="5" cy="12" r="2"/>
                        <circle cx="12" cy="12" r="2"/>
                        <circle cx="19" cy="12" r="2"/>
                    </svg>
                </button>
                <div class="site-header__more-dropdown"></div>
            </div>
        </nav>

        <div class="site-header__top-actions">
            <span class="site-header__city">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <?php echo esc_html(carbon_get_theme_option('crb_clinic_address')); ?>
            </span>
            <a href="tel:<?php echo esc_attr(str_replace([' ', '(', ')', '-'], '', carbon_get_theme_option('crb_clinic_phone'))); ?>" class="site-header__phone">
                <?php echo esc_html(carbon_get_theme_option('crb_clinic_phone')); ?>
            </a>
            
        </div>

        <nav class="site-header__main-nav">
            <?php
            wp_nav_menu( [
                'theme_location' => 'header-main',
                'container'      => false,
                'menu_class'     => 'site-header__main-menu',
                'fallback_cb'    => false,
                'depth'          => 1,
            ] );
            ?>

            

            <div class="site-header__more">
                <button class="site-header__more-btn" aria-label="Ещё">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                    </svg>
                </button>
                <div class="site-header__more-dropdown"></div>
            </div>
        </nav>

        <div class="site-header__main-actions">
            <button
                type="button"
                class="site-header__icon"
                id="vi-toggle"
                aria-label="Версия для слабовидящих"
                aria-pressed="false"
                title="Версия для слабовидящих"
            >
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </button>
            <button class="site-header__icon" aria-label="Поиск" data-open-search>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
            <a href="#appointment" data-open-modal="appointment" class="site-header__cta">Записаться</a>
        </div>

        <!-- Мобильные иконки -->
        <div class="site-header__mobile-actions">
            <a href="tel:<?php echo esc_attr(str_replace([' ', '(', ')', '-'], '', carbon_get_theme_option('crb_clinic_phone'))); ?>" class="site-header__mobile-icon" aria-label="Позвонить">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            </a>
            <button
                type="button"
                class="site-header__mobile-icon"
                id="vi-toggle-mobile"
                aria-label="Версия для слабовидящих"
                aria-pressed="false"
            >
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </button>
            <button class="site-header__mobile-icon" aria-label="Поиск" data-open-search>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
        </div>

    </div>
</header>
    
<!-- Мега-меню (вне хедера, чтобы не ломать sticky) -->
<?php get_template_part( 'template-parts/mega-menu' ); ?>

<!-- МОБИЛЬНОЕ МЕНЮ (выезжает слева) -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu__header">
        <a href="/" class="mobile-menu__logo">
            <?php
            $logo_id = carbon_get_theme_option('crb_logo');
            if ($logo_id) {
                echo wp_get_attachment_image($logo_id, 'full', false, ['class' => 'mobile-menu__logo-img', 'alt' => 'Клиника']);
            } else {
                ?>
                <span class="mobile-menu__logo-emoji">🦷</span>
                <?php
            }
            ?>
            <div class="mobile-menu__logo-text">
                <span class="mobile-menu__logo-title"><?php echo esc_html(carbon_get_theme_option('crb_clinic_name')); ?></span>
                <span class="mobile-menu__logo-subtitle"><?php echo esc_html(carbon_get_theme_option('crb_clinic_subtitle')); ?></span>
            </div>
        </a>
        <button class="mobile-menu__close" id="closeMenu" aria-label="Закрыть меню">
            <span></span>
            <span></span>
        </button>
    </div>

    <nav class="mobile-menu__nav">
        <?php

        // Выводим основное меню для мобильных
        wp_nav_menu(array(
            'theme_location' => 'header-main',
            'container'      => false,
            'menu_class'     => 'mobile-menu__list',
            'fallback_cb'    => false,
        ));

        // Выводим верхнее меню для мобильных
        wp_nav_menu(array(
            'theme_location' => 'header-top',
            'container'      => false,
            'menu_class'     => 'mobile-menu__list',
            'fallback_cb'    => false,
        ));
        

        ?>
    </nav>

    <a href="#" class="mobile-menu__cta" data-open-modal="appointment">Записаться</a>

    <div class="mobile-menu__contacts">
        <div class="mobile-menu__contact">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            <span><?php echo esc_html(carbon_get_theme_option('crb_clinic_address')); ?></span>
        </div>
        <a href="tel:<?php echo esc_attr(str_replace([' ', '(', ')', '-'], '', carbon_get_theme_option('crb_clinic_phone'))); ?>" class="mobile-menu__contact">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            <span><?php echo esc_html(carbon_get_theme_option('crb_clinic_phone')); ?></span>
        </a>
        <div class="mobile-menu__contact">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            <span>info@clinic.ru</span>
        </div>
        <div class="mobile-menu__contact">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <span>Пн. – Сб.: с 9:00 до 21:00<br>Воскресенье — выходной</span>
        </div>
    </div>

    <div class="mobile-menu__socials">
        <a href="#" class="mobile-menu__social" aria-label="Telegram">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295l.213-3.053 5.56-5.023c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.94z"/></svg>
        </a>
        <a href="#" class="mobile-menu__social" aria-label="WhatsApp">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </a>
    </div>
</div>