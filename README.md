# 🦷 Dental Core — WordPress тема для стоматологической клиники

Кастомная тема WordPress с модульной архитектурой, дизайн-системой на токенах и встроенным SEO-модулем. Без плагинов SEO (Yoast/RankMath) — всё реализовано нативно.

![Dental Core Preview](screenshots/preview.png)

## 🎨 Три бренда в одной теме

Тема поддерживает переключение визуала через смену одного файла в `main.scss`:

| Бренд | Стилистика | Настроение |
|-------|-----------|------------|
| **Default** | Универсальный премиум | Спокойная уверенность |
| **Demo** | Редакционный, эко | Природа, здоровье, забота |
| **Vibrant** | Молодёжный, современный | Энергия, простота, скорость |

![Бренды](screenshots/brands-comparison.png)

## ✨ Ключевые возможности

### Архитектура
- **Дизайн-система на токенах** — три слоя: примитивы → бренды → компоненты
- **Модульная структура** — каждый блок независим
- **SCSS + CSS-переменные** — runtime-смена темы без пересборки

### Функционал
- **CPT**: Врачи, Услуги, Отзывы
- **SEO-модуль** — наследование Title/Description, шаблоны для всех типов страниц
- **Schema.org** — 9 типов JSON-LD (Dentist, Physician, MedicalProcedure, Review, FAQ, Offer и др.)
- **Слайдеры** — Swiper 11 (Hero, врачи, услуги, сертификаты, отзывы, работы)
- **Мега-меню** — 3 колонки категорий услуг с умным сворачиванием
- **Адаптивность** — брейкпоинты 768px / 950px

### Интерактив
- Модалка записи с отправкой в Telegram + email
- Умное сворачивание меню в "..." при нехватке места
- Схлопывание хедера при скролле (с гистерезисом)
- Аккордеон FAQ, табы документов
- Маска телефона, sticky-виджет соцсетей

## 🛠 Стек

- WordPress 6.x + PHP 8.1+
- [Carbon Fields 3.x](https://carbonfields.net/) — поля в админке
- Swiper 11 (CDN)
- SCSS → CSS
- Vanilla JS (ES6, без jQuery)

## 📦 Установка

1. Скопировать тему в `wp-content/themes/dental-core`
2. Активировать в админке
3. Настроить меню (5 областей: header-top, header-main, footer-*)
4. Настройки → Чтение: главная = страница с шаблоном "Главная"
5. Настройки → Постоянные ссылки → сохранить

## 🎯 Смена бренда

Открой `assets/scss/main.scss` и замени одну строку:

.scss
// Было
@use 'brands/default';

// Стало
@use 'brands/vibrant';

## 📁 Структура
dental-core/
├── inc/
│   ├── cpt.php              # CPT (doctor, service, review)
│   ├── seo-fields.php       # SEO-модуль
│   ├── schema.php           # JSON-LD (9 типов)
│   ├── enqueue.php          # Стили/скрипты + Swiper-init
│   └── *-fields.php         # Поля Carbon Fields
├── template-parts/
│   ├── mega-menu.php        # Мега-меню услуг
│   ├── reviews-block.php    # Блок отзывов
│   └── ...
├── assets/
│   ├── scss/
│   │   ├── tokens/          # Примитивы (цвета, радиусы, отступы)
│   │   ├── brands/          # Темы (default, demo, vibrant)
│   │   └── components/      # Компоненты
│   └── js/                  # Скрипты
└── page-*.php               # Шаблоны страниц

## 📊 SEO и Schema
SEO-модуль:
Наследование: индивидуальное поле → шаблон типа → дефолт
Поддержка: page, post, doctor, service, category, search, 404, promotions
noindex/nofollow на уровне темы и страниц
Schema.org (JSON-LD):
<img width="1360" height="337" alt="image" src="https://github.com/user-attachments/assets/e8110f8a-b72d-40b5-86ce-b43c46034204" />


## 🚀 Демо
Видео-обзор: [[YouTube ссылка](https://youtu.be/PU-s4QAa6Bk)]
Скриншоты брендов: [скриншоты в репозитории]
## 📝 Лицензия
Приватная разработка. Все права принадлежат владельцу клиники.
