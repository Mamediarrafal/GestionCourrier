document.addEventListener('DOMContentLoaded', function () {
    function setupAutocomplete(selector, url) {
        const input = document.querySelector(selector);
        if (!input) return;

        let timeout = null;
        const dropdown = document.createElement('ul');
        dropdown.classList.add('autocomplete-dropdown');
        dropdown.style.position = 'absolute';
        dropdown.style.border = '1px solid #ccc';
        dropdown.style.backgroundColor = '#fff';
        dropdown.style.listStyle = 'none';
        dropdown.style.padding = '0';
        dropdown.style.margin = '0';
        dropdown.style.maxHeight = '150px';
        dropdown.style.overflowY = 'auto';
        dropdown.style.zIndex = '1000';
        dropdown.style.width = input.offsetWidth + 'px';
        input.parentNode.style.position = 'relative';
        input.parentNode.appendChild(dropdown);

        input.addEventListener('input', function () {
            clearTimeout(timeout);
            const term = this.value.trim();
            if (term.length < 2) {
                dropdown.innerHTML = '';
                dropdown.style.display = 'none';
                return;
            }
            timeout = setTimeout(() => {
                fetch(url + '?term=' + encodeURIComponent(term))
                    .then(response => response.json())
                    .then(data => {
                        dropdown.innerHTML = '';
                        if (data.length === 0) {
                            dropdown.style.display = 'none';
                            return;
                        }
                        data.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item.label;
                            li.style.padding = '5px';
                            li.style.cursor = 'pointer';
                            li.addEventListener('click', () => {
                                input.value = item.value;
                                dropdown.innerHTML = '';
                                dropdown.style.display = 'none';
                            });
                            dropdown.appendChild(li);
                        });
                        dropdown.style.display = 'block';
                    });
            }, 300);
        });

        document.addEventListener('click', function (e) {
            if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.innerHTML = '';
                dropdown.style.display = 'none';
            }
        });
    }

    setupAutocomplete('.autocomplete-user', '/autocomplete/users');
    setupAutocomplete('.autocomplete-service', '/autocomplete/services');
    setupAutocomplete('.autocomplete-categorie', '/autocomplete/categories');
    setupAutocomplete('.autocomplete-dossier', '/autocomplete/dossiers');
});
