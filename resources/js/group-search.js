document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('group_search');
    if (!searchInput) return;

    let searchTimeout;
    const resultsContainer = document.getElementById('search-results');
    const selectedGroupIdInput = document.getElementById('selected_group_id');
    const url_group = document.getElementById('url_group');
    const form = document.querySelector('form[action="/groups"]');

    // При отправке формы: если нет выбранной группы, передаём текст из поля как ссылку и валидируем в контроллере
    if (form) {
        form.addEventListener('submit', function () {
            if (!selectedGroupIdInput.value && searchInput.value.trim()) {
                url_group.value = searchInput.value.trim();
            }
        });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 2) {
            resultsContainer.style.display = 'none';
            resultsContainer.innerHTML = '';
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch('/groups/search', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ q: query })
            })
                .then(response => response.json())
                .then(groups => {
                    resultsContainer.innerHTML = '';
                    if (groups.length === 0) {
                        resultsContainer.innerHTML = '<div class="dropdown-item text-danger">Ничего не найдено</div>';
                    } else {
                        groups.forEach(group => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'dropdown-item';
                            btn.textContent = group.name;
                            btn.dataset.groupId = group.id;
                            btn.addEventListener('click', () => {
                                searchInput.value = group.name;
                                selectedGroupIdInput.value = group.id;
                                url_group.value = `https://vk.com/${group.screen_name}`;
                                resultsContainer.style.display = 'none';
                            });
                            resultsContainer.appendChild(btn);
                        });
                    }
                    resultsContainer.style.display = 'block';
                })
                .catch(() => {
                    resultsContainer.innerHTML = '<div class="dropdown-item text-danger">Ошибка поиска</div>';
                    resultsContainer.style.display = 'block';
                });
        }, 300);
    });

    // Закрытие dropdown при клике вне поля и меню
    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !resultsContainer.contains(e.target)) {
            resultsContainer.style.display = 'none';
        }
    });
});
