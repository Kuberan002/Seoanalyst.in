jQuery(document).ready(function ($) {
	$('.select-2-dropdown-keyword').select2({
		placeholder: "Choose up to 3 keywords",
		maximumSelectionLength: 6,
		allowClear: true
	});
	$('#state').select2({
		placeholder: "Select State",
		allowClear: true
	});
	$('.select-2-dropdown-service').select2({
		placeholder: "Clients search by these, so choose wisely!",
		maximumSelectionLength: 6,
		allowClear: true
	});
	$('.close-popup').click( function(){
       $('.popup-model').hide();
    });
});

function getVals() {
	let parent = this.parentNode;
	let slides = parent.getElementsByTagName("input");
	let slide1 = parseFloat(slides[0].value);
	let slide2 = parseFloat(slides[1].value);
	if (slide1 > slide2) { let tmp = slide2; slide2 = slide1; slide1 = tmp; }

	let displayElement = parent.getElementsByClassName("rangeValues")[0];
	displayElement.innerHTML = "$" + slide1 + " - $" + slide2;
}

window.onload = function () {
	let sliderSections = document.getElementsByClassName("range-slider");
	for (let x = 0; x < sliderSections.length; x++) {
		let sliders = sliderSections[x].getElementsByTagName("input");
		for (let y = 0; y < sliders.length; y++) {
			if (sliders[y].type === "range") {
				sliders[y].oninput = getVals;
				sliders[y].oninput();
			}
		}
	}
}

// Copy profile link.
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".copy-link").forEach(function (el) {
        el.addEventListener("click", function (e) {
            e.preventDefault();
            const link = el.getAttribute("data-link");

            navigator.clipboard.writeText(link).then(() => {
                // Add class
                el.classList.add("link-copied");

                // Remove after 3 seconds
                setTimeout(() => {
                    el.classList.remove("link-copied");
                }, 3000);
            }).catch(err => {
                console.error("Failed to copy link: ", err);
            });
        });
    });
});

jQuery(document).ready(function($) {
    var input = document.querySelector('#keywords');

    if(input) {
        var tagify = new Tagify(input, {
            whitelist: ["SEO", "Marketing", "WordPress", "Design", "Content"], // optional suggestions
            maxTags: 3, // top 3 keywords only
            dropdown: {
                enabled: 1 // show suggestions on focus/typing
            }
        });

        // jQuery-friendly events
        tagify.on('add', function(e){
            console.log('Tag added:', e.detail.data.value);
        });

        tagify.on('remove', function(e){
            console.log('Tag removed:', e.detail.data.value);
        });
    }
});