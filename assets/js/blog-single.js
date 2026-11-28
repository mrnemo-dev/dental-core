/**
 * Single-запись: копирование ссылки через clipboard
 */
(function () {
    'use strict';

    const copyBtn = document.querySelector('.post-share__btn--copy');
    if (!copyBtn) return;

    copyBtn.addEventListener('click', async () => {
        const url = copyBtn.dataset.copyUrl;
        if (!url) return;

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(url);
            } else {
                // Fallback для http:// (Local обычно https, но на всякий)
                const tmp = document.createElement('textarea');
                tmp.value = url;
                tmp.style.position = 'fixed';
                tmp.style.opacity = '0';
                document.body.appendChild(tmp);
                tmp.select();
                document.execCommand('copy');
                document.body.removeChild(tmp);
            }

            const textEl = copyBtn.querySelector('.post-share__btn-text');
            const originalText = textEl ? textEl.textContent : '';

            copyBtn.classList.add('is-copied');
            if (textEl) textEl.textContent = 'Скопировано';

            setTimeout(() => {
                copyBtn.classList.remove('is-copied');
                if (textEl) textEl.textContent = originalText;
            }, 2000);
        } catch (err) {
            console.error('Не удалось скопировать:', err);
        }
    });
})();