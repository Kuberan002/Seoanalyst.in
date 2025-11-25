/**
 * Agency City location filter with AJAX.
 */
document.addEventListener("DOMContentLoaded", function () {
    const cityList = document.getElementById("cityList");
    const searchInput = document.getElementById("proffcitySearch");

    let allCities = [];
    let cityCounts = {};
    let defaultCities = ["Chennai", "Bengaluru", "Pune", "Mumbai", "Delhi", "Hyderabad", "Kochi"];

    // Fetch city counts and city list in parallel
    Promise.all([
        fetch(seoajax.ajaxurl + "?action=get_proff_city_counts").then(res => res.json()),
        fetch("https://seoanalyst.in/wp-content/plugins/seo-generic-pages/js/india-cities.json").then(res => res.json())
    ]).then(([counts, cityData]) => {
        // normalize keys
        cityCounts = {};
        for (let key in counts) {
            cityCounts[key.toLowerCase().trim()] = counts[key];
        }

        if (Array.isArray(cityData)) allCities = cityData;
        else if (cityData.cities) allCities = cityData.cities;

        renderCities(defaultCities);
    });

    // Search filter
    searchInput.addEventListener("input", function () {
        let query = this.value.trim().toLowerCase();
        if (query.length > 1) {
            let matches = allCities.filter(c => c.toLowerCase().includes(query));
            renderCities(matches.length ? matches.slice(0, 10) : []);
        } else {
            renderCities(defaultCities);
        }
    });

    // Render cities with counts
    function renderCities(cities) {
        cityList.innerHTML = "";
        cities.forEach(city => {
            let count = cityCounts[city.toLowerCase()] || 0;

            let label = document.createElement("label");
            label.className = "d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0";
            label.innerHTML = `
                <span class="font-16 mb-0">
                    <input type="checkbox" value="${city}" data-filter="location"> ${city}
                </span>
                <span class="font-12 filter-count mb-0 p-4">(${count})</span>
            `;
            cityList.appendChild(label);
        });
    }
});

// helper to read current filters from DOM
function getCurrentFilters() {
    const filters = {
        location: [],
        skills: [],
        work_type: [],
        tools: [],
        experience: [],
        availability: [],
        pricing_model: [],
    };

    // read checked inputs present in DOM (delegated elements included)
    document.querySelectorAll('input[type="checkbox"]:checked, input[type="radio"]:checked').forEach(function(el){
        const filter = el.dataset.filter;
        if (!filter) return;
        if (!filters[filter]) filters[filter] = [];
        filters[filter].push(el.value);
    });

    return filters;
}

jQuery(document).ready(function($){

    function fetchProfessionals(page = 1) {
        // Collect filters from DOM (keeps it always current)
        const filters = getCurrentFilters();

        // store globally so other code can access last used filters
        window.filters = filters;

        $.ajax({
            url: seoajax.ajaxurl,
            type: 'POST',
            data: {
                action: 'professional_filter_sidebar',
                filters: filters,
                page: page
            },
            beforeSend: function() {
                $('.main').html('<p>Loading...</p>');
            },
            success: function(response) {
                if(response.success) {
                    $('.main').html(response.data);
                } else {
                    $('.main').html('<p>No professionals found.</p>');
                }
            }
        });
    }

    // Delegate change event to include dynamically added city checkboxes
    $(document).on('change', 'input[type="checkbox"], input[type="radio"]', function() {
        // whenever filters change, fetch page 1 (reset pagination)
        fetchProfessionals(1);
    });

    // Trigger AJAX on city search input (you might debounce if needed)
    $('#proffcitySearch').on('input', function(){
        // when search changes, fetch page 1
        fetchProfessionals(1);
    });

    // initial load - use default behavior (page 1)
    // Optionally call fetchProfessionals(1) here if you want initial html loaded via ajax
    // fetchProfessionals(1);

    // Pagination click handler - always read current filters before requesting page
    $(document).on('click', '.pagination-btn', function (e) {
        e.preventDefault();
        
        const $btn = $(this);
        const page = parseInt($btn.data('page'), 10) || 1;

        if ($btn.hasClass('disabled') || $btn.hasClass('active')) {
            return;
        }

        // Collect fresh filters right now (ensures correctness)
        const filters = getCurrentFilters();
        window.filters = filters; // update global too

        window.scrollTo({ top: 400, behavior: 'smooth' });

        $.ajax({
            url: seoajax.ajaxurl,
            method: 'POST',
            data: {
                action: 'professional_filter_sidebar',
                page: page,
                filters: filters
            },
            beforeSend: function () {
                $('.main').html('<div class="card">Loading...</div>');
            },
            success: function (response) {            
                $('.main').html(response.data);
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    });

}); // end jQuery ready

// small DOM guards and fixes for sidebar toggle code outside jQuery ready
const sidebar = document.querySelector('.professionals-sidebar'); // removed trailing space
if (sidebar) {
    document.addEventListener('click', function(event) {
        if (!sidebar.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    });
}
const toggleButton = document.querySelector('.mobile_filter');
if (toggleButton && sidebar) {
    toggleButton.addEventListener('click', function(e) {
        sidebar.classList.add('active');
        e.stopPropagation(); // Prevent immediate removal
    });
}