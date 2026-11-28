<?php
/**
 * Carbon Fields — поля футера и дисклеймера
 *
 * Отдельный theme_options контейнер.
 * В админке появится как пункт меню "Настройки футера".
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('theme_options', __('Настройки футера', 'dental-core'))

    // ─── ВЕРХНЯЯ ЗОНА ───
    ->add_tab(__('Верхняя зона', 'dental-core'), [
        Field::make('checkbox', 'crb_footer_enable_top', __('Показать верхнюю зону', 'dental-core'))
            ->set_default_value(true),

        Field::make('image', 'crb_footer_logo', __('Логотип футера', 'dental-core'))
            ->set_help_text('Если пусто — используется логотип из хедера'),

        Field::make('textarea', 'crb_footer_description', __('Краткое описание клиники', 'dental-core'))
            ->set_help_text('2–3 предложения для футера, отдельно от описания в Hero'),

        Field::make('text', 'crb_footer_cta_text', __('Текст кнопки CTA', 'dental-core'))
            ->set_default_value('Записаться'),

        Field::make('text', 'crb_footer_cta_link', __('Ссылка кнопки CTA', 'dental-core'))
            ->set_default_value('#appointment')
            ->set_help_text('Якорь на форму записи или URL'),
    ])

    // ─── КОНТАКТЫ ───
    ->add_tab(__('Контакты', 'dental-core'), [
        Field::make('text', 'crb_footer_email', __('Email', 'dental-core')),

        Field::make('textarea', 'crb_footer_schedule', __('Режим работы', 'dental-core'))
            ->set_help_text('Многострочный текст, например: Пн–Сб: 9:00–21:00 (каждая строка — с новой строки)'),

        Field::make('text', 'crb_footer_col1_title', __('Заголовок колонки 1', 'dental-core'))
            ->set_default_value('Услуги'),
        Field::make('text', 'crb_footer_col2_title', __('Заголовок колонки 2', 'dental-core'))
            ->set_default_value('Пациенту'),
        Field::make('text', 'crb_footer_col3_title', __('Заголовок колонки 3', 'dental-core'))
            ->set_default_value('О клинике'),
        Field::make('text', 'crb_footer_col4_title', __('Заголовок колонки 4 (контакты)', 'dental-core'))
            ->set_default_value('Контакты'),    
    ])

    // ─── ОПЦИОНАЛЬНЫЕ БЛОКИ ───
    ->add_tab(__('Опциональные блоки', 'dental-core'), [
        Field::make('complex', 'crb_footer_blocks', __('Блоки футера', 'dental-core'))
            ->set_help_text('Добавляйте, скрывайте и меняйте порядок блоков перетаскиванием')
            ->add_fields('map', __('Карта', 'dental-core'), [
                Field::make('textarea', 'iframe', __('HTML-код iframe карты', 'dental-core'))
                    ->set_help_text('Сгенерируйте карту в Яндекс.Конструкторе карт и вставьте сюда весь iframe-код'),
                Field::make('text', 'height', __('Высота карты (px)', 'dental-core'))
                    ->set_default_value('300'),
            ])
            ->add_fields('socials', __('Соцсети', 'dental-core'), [
                Field::make('text', 'title', __('Заголовок блока', 'dental-core'))
                    ->set_default_value('Мы в соцсетях'),
                Field::make('complex', 'socials', __('Соцсети', 'dental-core'))
                    ->add_fields([
                        Field::make('select', 'icon', __('Иконка', 'dental-core'))
                            ->set_options([
                                'telegram' => 'Telegram',
                                'whatsapp' => 'WhatsApp',
                                'phone'    => 'Телефон',
                            ]),
                        Field::make('text', 'link', __('Ссылка', 'dental-core'))
                            ->set_help_text('https://t.me/... или tel:+7...'),

                        Field::make('image', 'crb_social_sticky_icon', 'Иконка для виджета (цветная)')
                            ->set_help_text('Загрузите PNG/SVG иконку для плавающего блока'),
                        Field::make('checkbox', 'crb_social_show_sticky', 'Показывать в плавающем виджете справа')
                            ->set_help_text('Включите, чтобы иконка появилась в блоке справа внизу'),
                    ]),
            ])
    ])

    // ─── НИЖНЯЯ ЗОНА ───
    ->add_tab(__('Нижняя зона', 'dental-core'), [
        Field::make('text', 'crb_footer_legal_name', __('Юр. лицо', 'dental-core'))
            ->set_help_text('Например: ООО «Стоматология Иванова»'),
        Field::make('text', 'crb_footer_inn', __('ИНН', 'dental-core')),
        Field::make('text', 'crb_footer_ogrn', __('ОГРН', 'dental-core')),
        Field::make('text', 'crb_footer_license_number', __('Номер лицензии', 'dental-core')),
        Field::make('text', 'crb_footer_license_date', __('Дата выдачи лицензии', 'dental-core')),
        Field::make('text', 'crb_footer_privacy_link', __('Ссылка на политику конфиденциальности', 'dental-core'))
            ->set_help_text('URL страницы, например: /privacy-policy/'),
        Field::make('text', 'crb_footer_copyright', __('Копирайт', 'dental-core'))
            ->set_default_value('© {year} {site_name}. Все права защищены.')
            ->set_help_text('Плейсхолдеры {year} и {site_name} заменяются автоматически при выводе'),
    ])

    // ─── ДИСКЛЕЙМЕР ───
    ->add_tab(__('Дисклеймер', 'dental-core'), [
        Field::make('checkbox', 'crb_disclaimer_enable', __('Показать дисклеймер-бар', 'dental-core'))
            ->set_default_value(true),

        Field::make('textarea', 'crb_disclaimer_text', __('Текст дисклеймера', 'dental-core'))
            ->set_default_value('Имеются противопоказания. Необходима консультация специалиста.'),
    ]);