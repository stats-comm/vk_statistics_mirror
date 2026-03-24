export function initGroupSearch() {
    let timeout = null;

    const input = document.getElementById('group_search');
    const results = document.getElementById('search_results');

    if (!input) return;

    input.addEventListener('input', function() {
        clearTimeout(timeout);
        let query = this.value;

        if (query.length < 3) return;

        timeout = setTimeout(() => {
            fetch('/api/groups/search?q=' + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    results.innerHTML = '';

                    data.forEach(group => {
                        let item = document.createElement('a');
                        item.className = 'list-group-item list-group-item-action';
                        item.textContent = group.name;

                        item.onclick = function() {
                            document.getElementById('url_group').value = group.screen_name;
                            input.value = group.name;
                            results.innerHTML = '';
                        };

                        results.appendChild(item);
                    });
                });
        }, 400);
    });
}
