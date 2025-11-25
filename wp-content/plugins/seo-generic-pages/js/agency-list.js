/**
 * Agency City location filter.
 */ 
document.addEventListener("DOMContentLoaded", function () {
    const cityList = document.getElementById("cityList");
    const searchInput = document.getElementById("citySearch");

    let allCities = [];
    let cityCounts = {};
    let defaultCities = ["Chennai", "Bengaluru", "Pune", "Mumbai", "Delhi", "Hyderabad", "Kochi"];

    // Fetch both in parallel and wait for both
    Promise.all([
        fetch(seoajax.ajaxurl + "?action=get_city_counts").then(res => res.json()),
        fetch("https://seoanalyst.in/seoanalyst/wp-content/plugins/seo-generic-pages/js/india-cities.json").then(res => res.json())
    ]).then(([counts, cityData]) => {
        // normalize keys
        cityCounts = {};
        for (let key in counts) {
            cityCounts[key.toLowerCase().trim()] = counts[key];
        }

        if (Array.isArray(cityData)) {
            allCities = cityData;
        } else if (cityData.cities) {
            allCities = cityData.cities;
        }

        renderCities(defaultCities); // now counts exist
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

    // Render with counts
    function renderCities(cities) {
        cityList.innerHTML = "";
        cities.forEach(city => {
            let count = cityCounts[city.toLowerCase()] || 0;
            console.log(city + " == " + count);

            let label = document.createElement("label");
            label.setAttribute("data-city", city.toLowerCase());
            label.className = "d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0";
            label.innerHTML = `
                <span class="font-16 mb-0">
                    <input type="checkbox" value="${city}"> ${city}
                </span>
                <span class="font-12 filter-count mb-0 p-4">(${count})</span>
            `;
            cityList.appendChild(label);
        });
    }
});

/**
 * Agency Turst score range slider.
 */
document.addEventListener("DOMContentLoaded", function() {
  const minSlider = document.getElementById("minTrust");
  const maxSlider = document.getElementById("maxTrust");
  const minInput = document.getElementById("trust-min");
  const maxInput = document.getElementById("trust-max");
  const track = document.querySelector(".slider-track");
  const maxVal = parseInt(minSlider.max);

  function updateTrack() {
    let min = parseInt(minSlider.value);
    let max = parseInt(maxSlider.value);

    if (min > max - 5) {
      min = max - 5;
      minSlider.value = min;
    }
    if (max < min + 5) {
      max = min + 5;
      maxSlider.value = max;
    }

    minInput.value = min;
    maxInput.value = max;

    let percent1 = (min / maxVal) * 100;
    let percent2 = (max / maxVal) * 100;

    track.style.background =
      `linear-gradient(to right, #d3d3d3 ${percent1}%, #0073e6 ${percent1}%, #0073e6 ${percent2}%, #d3d3d3 ${percent2}%)`;
  }

  // Trigger fetchAgencies on slider drag
  minSlider.addEventListener("input", function() {
    updateTrack();
    jQuery("#trust-min").trigger("change"); // triggers AJAX
  });
  maxSlider.addEventListener("input", function() {
    updateTrack();
    jQuery("#trust-max").trigger("change"); // triggers AJAX
  });

  // Input → Slider
  minInput.addEventListener("keyup", function() {
    let val = +minInput.value;
    if (val < 0) val = 0;
    if (val > +maxSlider.value - 5) val = +maxSlider.value - 5;
    minSlider.value = val;
    updateTrack();
    jQuery("#trust-min").trigger("change"); // triggers AJAX
  });

  maxInput.addEventListener("keyup", function() {
    let val = +maxInput.value;
    if (val > maxVal) val = maxVal;
    if (val < +minSlider.value + 5) val = +minSlider.value + 5;
    maxSlider.value = val;
    updateTrack();
    jQuery("#trust-max").trigger("change"); // triggers AJAX
  });

  updateTrack();
});


/**
 * Agency Side bard ajax filter.
 */
jQuery(document).ready(function($) {
    function fetchAgencies(page = 1) {
        // Gather filters
        let location = [];
        $("#cityList input:checked").each(function() {
            location.push($(this).val().toLowerCase());
        });

        let niche = [];
        $("input[name='niche[]']:checked").each(function() {
            niche.push($(this).val().toLowerCase());
        });

        let minTrust = parseInt($("#trust-min").val()) || 0;
        let maxTrust = parseInt($("#trust-max").val()) || 9999;

        let offers = [];
        $("input[name='agency_offers[]']:checked").each(function() {
            offers.push($(this).val().toLowerCase());
        });

        $.ajax({
            url: seoajax.ajaxurl,
            type: "POST",
            data: {
                action: "agency_filter_agencies",
                location: location,
                niche: niche,
                minTrust: minTrust,
                maxTrust: maxTrust,
                agency_offers: offers,
                page: page
            },
            beforeSend: function() {
                $(".main-content").html('<div class="agency-card mb-24"><p>Loading...</p></div>');
            },
            success: function(response) {
                if (response.success) {
                    // Update cards and pagination separately
                    $(".main-content").html(response.data.cards);
                    $(".list-pagination").html(response.data.pagination);

                    // Scroll to top
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    $(".main-content").html("<p>No agencies found</p>");
                    $(".list-pagination").html("");
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', error);
            }
        });
    }

    // Trigger fetch on change
    $(document).on("change", "#cityList input, input[name='niche[]'], #trust-min, #trust-max, input[name='agency_offers[]']", function() {
        fetchAgencies();
    });
});


const sidebar = document.querySelector('.sidebar ');
document.addEventListener('click', function(event) {
    if (!sidebar.contains(event.target)) {
        sidebar.classList.remove('active');
    }
});
const toggleButton = document.querySelector('.mobile_filter');
toggleButton.addEventListener('click', function(e) {
    sidebar.classList.add('active');
    e.stopPropagation(); // Prevent immediate removal
});

jQuery(document).on('click', '.agency-pagination .pagination-btn', function(e) {
    e.preventDefault();
    let page = jQuery(this).data('page');
    if (!page || jQuery(this).hasClass('disabled') || jQuery(this).hasClass('active')) return;

    // Gather filters
    let location = [];
    $("#cityList input:checked").each(function(){ location.push($(this).val().toLowerCase()); });
    let niche = [];
    $("input[name='niche[]']:checked").each(function(){ niche.push($(this).val().toLowerCase()); });
    let offers = [];
    $("input[name='agency_offers[]']:checked").each(function(){ offers.push($(this).val().toLowerCase()); });
    let minTrust = parseInt($("#trust-min").val()) || 0;
    let maxTrust = parseInt($("#trust-max").val()) || 9999;

    jQuery.ajax({
        url: seoajax.ajaxurl,
        type: 'POST',
        data: {
            action: 'agency_filter_agencies',
            location: location,
            niche: niche,
            agency_offers: offers,
            minTrust: minTrust,
            maxTrust: maxTrust,
            page: page
        },
        beforeSend: function() {
            jQuery('.main-content').html('<div class="agency-card mb-24"><p>Loading...</p></div>');
        },
        success: function(response) {
            if (response.success) {
                // Update cards
                jQuery('.main-content').html(response.data.cards);
                // Update pagination
                jQuery('.list-pagination').html(response.data.pagination);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX error:', error);
        }
    });
});
