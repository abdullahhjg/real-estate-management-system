document.addEventListener("DOMContentLoaded", function () {

    // Smooth scroll: ensure elements exist
    const viewBtn = document.getElementById('viewPropertiesBtn');
    const propertySection = document.getElementById('properties');
    if (viewBtn && propertySection) {
        viewBtn.addEventListener('click', function () {
            propertySection.scrollIntoView({ behavior: 'smooth' });
        });
    }

    // Search filter with "not found" message (only when on page with property cards)
    const searchInput = document.getElementById('searchInput');
    const noResult = document.getElementById('noResult');
    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const searchValue = searchInput.value.toLowerCase();
            let found = false;
            const propertyCards = document.querySelectorAll('.property-card');

            propertyCards.forEach(function (card) {
                const name = (card.getAttribute('data-name') || '').toLowerCase();
                const location = (card.getAttribute('data-location') || '').toLowerCase();

                if (name.includes(searchValue) || location.includes(searchValue)) {
                    card.style.display = 'block';
                    found = true;
                } else {
                    card.style.display = 'none';
                }
            });

            if (noResult) noResult.style.display = found ? 'none' : 'block';
        });
    }
});


