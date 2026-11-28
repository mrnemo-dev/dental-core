/**
 * Форма записи: модалка + AJAX отправка
 */
(function() {
    // === МОДАЛКА ===
    const modal = document.getElementById('appointmentModal');
    const openBtns = document.querySelectorAll('[data-open-modal="appointment"]');
    const closeBtn = modal?.querySelector('.appointment-modal__close');
    const overlay = modal?.querySelector('.appointment-modal__overlay');

    // Запоминаем, кто открыл модалку — чтобы вернуть фокус при закрытии
    let lastTrigger = null;

    function openModal(trigger) {
        if (!modal) return;
        lastTrigger = trigger || null;
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';

        // Автофокус на первое поле — через 50мс, чтобы анимация открытия не дёргалась
        setTimeout(() => {
            const firstField = modal.querySelector('input:not([type="hidden"]), textarea, select');
            if (firstField) firstField.focus();
        }, 50);
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        document.body.style.overflow = '';

        // Возвращаем фокус на триггер — a11y
        if (lastTrigger && typeof lastTrigger.focus === 'function') {
            lastTrigger.focus();
        }
        lastTrigger = null;
    }

    openBtns.forEach(btn => btn.addEventListener('click', (e) => {
        e.preventDefault();
        openModal(btn);
    }));

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (overlay) overlay.addEventListener('click', closeModal);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal?.classList.contains('is-open')) closeModal();
    });

    // === СБРОС ВАЛИДАЦИИ ТЕЛЕФОНА ===
    // form.reset() не сбрасывает CSS-классы is-valid/is-invalid и setCustomValidity —
    // без этого поле телефона остаётся зелёным после отправки при пустом значении.
    function resetPhoneValidation(form) {
        form.querySelectorAll('input[type="tel"]').forEach(input => {
            input.classList.remove('is-valid', 'is-invalid');
            input.setCustomValidity('');
        });
    }

    // === ОТПРАВКА ФОРМ (inline + модалка) ===
    const forms = document.querySelectorAll('#appointmentForm, #appointmentModalForm, #contactsForm');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const messageEl = form.querySelector('.appointment__message, .appointment-modal__message');
            const submitBtn = form.querySelector('button[type="submit"]');
            const formData = new FormData(form);
            formData.append('action', 'dental_send_appointment');

            submitBtn.disabled = true;
            submitBtn.textContent = 'Отправка...';
            messageEl.textContent = '';

            fetch(dentalAppointment.ajaxUrl, {
                method: 'POST',
                body: formData,
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    messageEl.style.color = '#10b981';
                    messageEl.textContent = data.data.message;

                    // ─── ЦЕЛИ АНАЛИТИКИ ───
                    // Яндекс.Метрика (если счётчик установлен через ym() или через плагин)
                    if (typeof window.ym === 'function') {
                        // ID счётчика можно задать в data-атрибуте <body> или через wp_localize_script.
                        // Если не задан — пробуем 0 (Метрика сама подхватит активный счётчик).
                        const metrikaId = window.dentalMetrikaId || 0;
                        window.ym(metrikaId, 'reachGoal', 'appointment_sent');
                    }

                    // Google Analytics 4 (если подключён gtag)
                    if (typeof window.gtag === 'function') {
                        window.gtag('event', 'generate_lead', {
                            'event_category': 'appointment',
                            'event_label': 'form_submit'
                        });
                    }

                    // Универсальный dataLayer (GTM)
                    window.dataLayer = window.dataLayer || [];
                    window.dataLayer.push({
                        'event': 'appointment_sent',
                        'form_id': form.id || 'unknown'
                    });
                    // ─── /ЦЕЛИ ───

                    // Если форма в модалке — закрываем модалку через 2.5 сек
                    const isModalForm = form.id === 'appointmentModalForm';
                    if (isModalForm) {
                        setTimeout(() => {
                            closeModal();
                            form.reset();
                            resetPhoneValidation(form);
                            messageEl.textContent = '';
                        }, 2500);
                    } else {
                        // Inline-форма: сообщение остаётся видимым, форма сбрасывается
                        form.reset();
                        resetPhoneValidation(form);
                    }
                } else {
                    messageEl.style.color = '#ef4444';
                    messageEl.textContent = data.data.message || 'Ошибка отправки';
                }
            })
        });
    });
})();