/**
 * Режим для слабовидящих
 *
 * - Состояние хранится в localStorage под ключом vi_mode
 * - Переключение через кнопки с id="vi-toggle" и id="vi-toggle-mobile"
 * - Класс vi-mode вешается на <html> (не на body) — доступен раньше
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'vi_mode';
    const html = document.documentElement;
    const buttons = [
        document.getElementById('vi-toggle'),
        document.getElementById('vi-toggle-mobile'),
    ].filter(Boolean);

    if (buttons.length === 0) return;

    // Синхронизируем aria-pressed с текущим состоянием
    function syncButtons(isActive) {
        buttons.forEach(btn => {
            btn.setAttribute('aria-pressed', String(isActive));
        });
    }

    // Применяем сохранённое состояние (на случай, если inline-скрипт в head не сработал)
    if (localStorage.getItem(STORAGE_KEY) === '1') {
        html.classList.add('vi-mode');
        syncButtons(true);
    }

    // Обработчик клика — на каждой кнопке
    buttons.forEach(btn => {
        btn.addEventListener('click', function () {
            const isActive = html.classList.toggle('vi-mode');
            localStorage.setItem(STORAGE_KEY, isActive ? '1' : '0');
            syncButtons(isActive);
        });
    });
})();