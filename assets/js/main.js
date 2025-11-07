// assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-container');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = document.querySelector('.search-input').value.trim();
            if (query) {
                window.location.href = `${BASE_URL}search?q=${encodeURIComponent(query)}`;
            }
        });
    }
});