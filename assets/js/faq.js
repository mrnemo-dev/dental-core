/**
 * FAQ аккордеон — плавное открытие/закрытие + закрытие предыдущего
 *
 * Работает на всех `.faq` на странице (страница FAQ, услуги, другие шаблоны).
 * При открытии одного вопроса — остальные в этой же группе закрываются.
 */
(function () {
    'use strict';

    const groups = document.querySelectorAll('.faq');

    groups.forEach(group => {
        const items = group.querySelectorAll('.faq__item');

        items.forEach(item => {
            const button = item.querySelector('.faq__question');
            if (!button) return;

            button.addEventListener('click', () => {
                const isOpen = item.classList.contains('is-open');

                // Закрываем остальные в этой же группе
                items.forEach(other => {
                    if (other !== item && other.classList.contains('is-open')) {
                        other.classList.remove('is-open');
                        const otherBtn = other.querySelector('.faq__question');
                        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                    }
                });

                // Переключаем текущий
                item.classList.toggle('is-open', !isOpen);
                button.setAttribute('aria-expanded', !isOpen);
            });
        });
    });
})();