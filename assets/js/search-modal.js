/**
 * Модалка поиска — открытие/закрытие + фокус
 */
(function () {
    'use strict';

    const modal = document.getElementById('searchModal');
    if (!modal) return;

    const input = modal.querySelector('.search-modal__input');
    const openBtns = document.querySelectorAll('[data-open-search]');
    const closeEls = modal.querySelectorAll('[data-close-search]');

    let lastTrigger = null;

    function openModal(trigger) {
        lastTrigger = trigger || null;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        // Фокус на поле — чуть позже, чтобы анимация открытия не дёргалась
        setTimeout(() => {
            if (input) {
                input.focus();
                input.select();
            }
        }, 100);
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (lastTrigger && typeof lastTrigger.focus === 'function') {
            lastTrigger.focus();
        }
        lastTrigger = null;
    }

    openBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openModal(btn);
        });
    });

    closeEls.forEach(el => {
        el.addEventListener('click', closeModal);
    });

    // Esc закрывает
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
})();