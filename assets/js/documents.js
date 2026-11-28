document.addEventListener('DOMContentLoaded', function() {
    console.log('=== DOCUMENTS JS ЗАГРУЖЕН ===');
    
    const tabsContainer = document.getElementById('documentsTabs');
    console.log('Tabs container:', tabsContainer);
    
    if (!tabsContainer) {
        console.error('❌ Блок #documentsTabs не найден!');
        return;
    }

    const tabs = tabsContainer.querySelectorAll('.documents-tabs__btn');
    const groups = document.querySelectorAll('.documents-group');
    
    console.log('Найдено табов:', tabs.length);
    console.log('Найдено групп:', groups.length);

    if (tabs.length === 0) {
        console.error('❌ Табы не найдены!');
        return;
    }

    tabs.forEach((tab, index) => {
        console.log(`Таб ${index}:`, tab.getAttribute('data-filter'));
        
        tab.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            console.log('🖱️ Клик по табу:', filter);

            tabs.forEach(t => t.classList.remove('is-active'));
            this.classList.add('is-active');

            groups.forEach(group => {
                const category = group.getAttribute('data-category');
                console.log(`Проверка группы: ${category} === ${filter}?`, category === filter);

                if (filter === 'all') {
                    group.classList.remove('is-hidden');
                } else {
                    if (category === filter) {
                        group.classList.remove('is-hidden');
                    } else {
                        group.classList.add('is-hidden');
                    }
                }
            });
        });
    });
    
    console.log('✅ Обработчики кликов установлены');
});