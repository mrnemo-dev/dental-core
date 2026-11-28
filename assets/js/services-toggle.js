/**
 * Кнопка "показать ещё" для блока услуг с плавной анимацией
 */
(function() {
    const toggle = document.getElementById('servicesToggle');
    const grid = document.getElementById('servicesGrid');

    if (!toggle || !grid) return;

    // Запоминаем все карточки с индексом >= 4
    const extraCards = Array.from(grid.querySelectorAll('.services__card')).slice(4);
    
    // Инициализация: скрываем лишние
    extraCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.display = 'none';
    });

    let isExpanded = false;

    toggle.addEventListener('click', function() {
        isExpanded = !isExpanded;
        grid.classList.toggle('is-expanded', isExpanded);

        if (isExpanded) {
            // Показываем карточки
            extraCards.forEach((card, index) => {
                card.style.display = '';
                // Небольшая задержка для каждой карточки
                setTimeout(() => {
                    card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        } else {
            // Скрываем карточки
            extraCards.forEach((card, index) => {
                card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
            });
            
            // Ждём окончания анимации перед скрытием
            setTimeout(() => {
                extraCards.forEach(card => {
                    card.style.display = 'none';
                });
            }, 300);
        }
    });
})();