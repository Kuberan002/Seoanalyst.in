jQuery(document).ready(function ($) {
	let otpSent = false; // Track OTP status

	// Show signup form
	$('#workemail').on('click', function () {
		$('.signup-wrapper').addClass('active');
		$('#signup-links').hide();
	});
    $(".skils-grid li").on("click", function(e) {
        // ignore direct clicks on checkbox
        if (!$(e.target).is("input[type='checkbox']")) {
            e.preventDefault(); // stop label from double-toggling
            let checkbox = $(this).find("input[type='checkbox']");
            checkbox.prop("checked", !checkbox.prop("checked"));
        }
    });
	
	function showMessage(msg, type = 'error') {
        $('.error-message, .success-message, .info-message').remove();
    
        let cls = (type === 'success') 
            ? 'success-message' 
            : (type === 'info' ? 'info-message' : 'error-message');
    
        $('button[type="submit"]').before('<p class="' + cls + '">' + msg + '</p>');
    }
    
	// Single button flow: Send OTP → Verify & Register
    $('#registration-form').on('submit', function (e) {
        e.preventDefault();
    
        let name = $('#full_name').val().trim();
        let email = $('#email').val().trim();
        let password = $('#password').val().trim();
        let otp = $('#otp').val().trim();
        let terms = $('#terms').is(':checked');
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let isValid = true;
    
        // Remove old error/success messages
        $('.error-message, .success-message, .info-message').remove();
    
    
        // Basic validation
        if (name === '') {
            $('#full_name').addClass('input-error');
            isValid = false;
        } else {
            $('#full_name').removeClass('input-error');
        }
    
        if (email === '' || !emailPattern.test(email)) {
            $('#email').addClass('input-error');
            isValid = false;
        } else {
            $('#email').removeClass('input-error');
        }
    
        if (password.length < 6) {
            $('#password').addClass('input-error');
            isValid = false;
        } else {
            $('#password').removeClass('input-error');
        }
    
        if (!terms) {
            $('#terms').closest('label').after('<span class="error-message">You must agree to the Terms & Privacy.</span>');
            isValid = false;
        }
    
        // Step 1: Send OTP
        if (!otpSent) {
            if (!isValid) return;
    
            $.post(smartloginx_ajax_obj.ajax_url, {
                action: 'send_otp_email',
                email: email
            }, function (response) {
                if (response.success) {
                    showMessage(response.data.message, 'info'); // ✅ no alert
                    $('#otp-field').show();
                    $('#resend-otp').show();
                    otpSent = true;
                    $('#registration-form button[type="submit"]').text('Join Now - It’s Free');
                } else {
                    showMessage(response.data.message, 'error'); // ✅ no alert
                }
            }, 'json');
    
            return; // stop here for first click
        }
    
        // Step 2: Verify OTP + Register
        if (otp === '') {
            showMessage('Please enter the OTP sent to your email.', 'error');
            return;
        }
    
        if (!isValid) return;
    
        $.ajax({
            url: smartloginx_ajax_obj.ajax_url,
            method: 'POST',
            dataType: 'json',
            data: {
                action: 'save_manual_user',
                full_name: name,
                email: email,
                password: password,
                otp: otp
            },
            success: function (response) {
                if (response.success) {
                    showMessage('Registration successful! Redirecting...', 'success');
                    setTimeout(() => {
                        window.location.href = smartloginx_ajax_obj.redirect_url;
                    }, 10000);
                } else {
                    showMessage(response.data.message, 'error'); // ✅ no alert
                }
            },
            error: function () {
                showMessage('Something went wrong. Please try again.', 'error');
            }
        });
    });
    
    let otpCooldown = false; // prevent spam resend

    // Resend OTP
    $(document).on('click', '#resend-otp', function () {
        if (otpCooldown) return;
    
        let email = $('#email').val().trim();
    
        if (email === '') {
            showMessage('Please enter your email before resending OTP.', 'error');
            return;
        }
    
        $.post(smartloginx_ajax_obj.ajax_url, {
            action: 'send_otp_email',
            email: email
        }, function (response) {
            if (response.success) {
                showMessage('A new OTP has been sent to your email.', 'info');
                
                // Add cooldown (30s)
                otpCooldown = true;
                let btn = $('#resend-otp');
                btn.prop('disabled', true).text('Resend in 30s');
                let countdown = 30;
    
                let timer = setInterval(() => {
                    countdown--;
                    btn.text('Resend in ' + countdown + 's');
                    if (countdown <= 0) {
                        clearInterval(timer);
                        otpCooldown = false;
                        btn.prop('disabled', false).text('Resend OTP');
                    }
                }, 10000);
    
            } else {
                showMessage(response.data.message, 'error');
            }
        }, 'json');
    });



	// Remove error highlight when typing
	$('.input-field').on('input', function () {
		$(this).removeClass('input-error');
	});

	// Live email validation
	$('#email').on('input', function () {
		let emailVal = $(this).val().trim();
		let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
		if (emailPattern.test(emailVal)) {
			$(this).removeClass('input-error');
		} else {
			$(this).addClass('input-error');
		}
	});
	
	
    $.getJSON(smartlogincities.cities_json, function(data) {
        let $city = $("#city");
        let selectedCity = $city.data("selected"); // get PHP value
    
        $city.empty().append('<option value="">Select your city</option>');
    
        $.each(data.cities, function(index, cityName) {
            let $option = $("<option>", {
                value: cityName,
                text: cityName
            });
    
            // mark as selected if it matches DB value
            if (cityName === selectedCity) {
                $option.attr("selected", "selected");
            }
    
            $city.append($option);
        });
    
        if ($.fn.select2) {
            $city.select2({
                placeholder: "Select your city",
                allowClear: true,
                width: '100%',
                minimumResultsForSearch: 0 // always show search box
            });
        }
    });
    
});
