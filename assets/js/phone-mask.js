/**
 * Маска и валидация телефона для РФ (+7) и РБ (+375).
 *
 * Ключевые моменты:
 *   - Код страны (7 / 375) в шаблоне — литерал, НЕ часть #-цикла.
 *     Поэтому '8' → '+7', а не '+7 (7'.
 *   - Курсор сохраняется по количеству цифр до него, а не по абсолютной позиции.
 *   - Автодетект: 9XX → RU, 25/29/33/44 → BY, 7/8 → RU, 375 → BY.
 *   - Редактирование в середине работает: удалил цифру → маска пересобралась,
 *     курсор встал после той же по счёту цифры.
 */
(function () {
    'use strict';

    const FORMATS = {
        RU: { code: '7',   localFormat: '(###) ###-##-##', localLength: 10 },
        BY: { code: '375', localFormat: '(##) ###-##-##',  localLength: 9  },
    };
    const BY_OPERATORS = ['25', '29', '33', '44'];

    function detectCountry(rawDigits) {
        if (rawDigits.startsWith('375')) return 'BY';
        if (rawDigits.startsWith('7') || rawDigits.startsWith('8')) return 'RU';
        if (rawDigits.startsWith('9')) return 'RU';
        if (rawDigits.length >= 2 && BY_OPERATORS.includes(rawDigits.slice(0, 2))) return 'BY';
        return null;
    }

    function extractLocal(rawDigits, country) {
        const fmt = FORMATS[country];
        if (rawDigits.startsWith(fmt.code)) return rawDigits.slice(fmt.code.length);
        if (country === 'RU' && rawDigits.startsWith('8')) return rawDigits.slice(1);
        return rawDigits;
    }

    function format(rawDigits) {
        if (!rawDigits) return '';
        const country = detectCountry(rawDigits);
        if (!country) return rawDigits;

        const fmt = FORMATS[country];
        const local = extractLocal(rawDigits, country).slice(0, fmt.localLength);

        if (local.length === 0) return '+' + fmt.code;

        let result = '+' + fmt.code + ' ';
        let digitIndex = 0;
        for (let i = 0; i < fmt.localFormat.length; i++) {
            const ch = fmt.localFormat[i];
            if (ch === '#') {
                if (digitIndex < local.length) result += local[digitIndex++];
                else break;
            } else {
                result += ch;
            }
        }
        return result;
    }

    function validate(rawDigits) {
        const country = detectCountry(rawDigits);
        if (!country) return false;
        const fmt = FORMATS[country];
        const local = extractLocal(rawDigits, country);
        if (local.length !== fmt.localLength) return false;
        if (country === 'BY' && !BY_OPERATORS.includes(local.slice(0, 2))) return false;
        return true;
    }

    function attach(input) {
        if (input.dataset.phoneMaskAttached) return;
        input.dataset.phoneMaskAttached = '1';

        input.addEventListener('input', function () {
            let rawDigits = input.value.replace(/\D/g, '');

            // Жёсткий лимит: максимум 12 цифр (длина BY). Больше — не даём ввести.
            if (rawDigits.length > 12) {
                rawDigits = rawDigits.slice(0, 12);
            }

            const oldCursor = input.selectionStart;
            const digitsBeforeCursor = input.value.slice(0, oldCursor).replace(/\D/g, '').length;

            const masked = format(rawDigits);
            input.value = masked;

            // Восстанавливаем курсор
            let newCursor;
            if (digitsBeforeCursor === 0) {
                newCursor = 0;
            } else {
                newCursor = masked.length;
                let count = 0;
                for (let i = 0; i < masked.length; i++) {
                    if (/\d/.test(masked[i])) {
                        count++;
                        if (count === digitsBeforeCursor) {
                            newCursor = i + 1;
                            break;
                        }
                    }
                }
            }
            try { input.setSelectionRange(newCursor, newCursor); } catch (e) {}

            // Снимаем «невалидность» пока пользователь правит —
            // чтобы не мигало красным на каждом нажатии
            if (rawDigits.length === 0) {
                input.setCustomValidity('');
                input.classList.remove('is-invalid', 'is-valid');
            } else if (validate(rawDigits)) {
                input.setCustomValidity('');
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                // setCustomValidity пока не ставим — поставим на blur,
                // чтобы не показывать ошибку раньше времени
            }
        });

        input.addEventListener('blur', function () {
            const rawDigits = input.value.replace(/\D/g, '');

            if (!rawDigits) {
                input.setCustomValidity('');
                input.classList.remove('is-valid', 'is-invalid');
                return;
            }

            if (validate(rawDigits)) {
                input.setCustomValidity('');
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.add('is-invalid');
                input.classList.remove('is-valid');
                // ← КЛЮЧЕВОЕ: блокирует submit формы нативно, браузер покажет своё сообщение
                input.setCustomValidity('Введите полный номер: +7 (XXX) XXX-XX-XX или +375 (XX) XXX-XX-XX');
            }
        });
    }

    function init() {
        document.querySelectorAll('input[type="tel"]').forEach(attach);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.dentalInitPhoneMask = init;
})();