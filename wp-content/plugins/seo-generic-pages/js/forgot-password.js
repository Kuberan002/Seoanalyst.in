jQuery(document).ready(function($){
    let otpCooldown = false;
    let otpTimer;

    // Reusable message function
    function showMessage(message, type = 'info') {
        let classes = {
            success: 'success-message',
            error: 'error-message',
            info: 'info-message'
        };
        $('.forgot-password-message')
            .html('<div class="' + classes[type] + '">' + message + '</div>');

        // Auto-clear after 5s
        setTimeout(() => {
            $('.forgot-password-message').fadeOut(300, function(){ $(this).empty().show(); });
        }, 5000);
    }

    // Step 1: Send OTP
    $(document).on('submit', '#forgot-password-step1', function(e){
        e.preventDefault();
        var email = $(this).find('input[name="email"]').val();

        $.ajax({
            url: ud_fp_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'ud_send_otp',
                email: email,
                nonce: ud_fp_ajax_object.nonce
            },
            success: function(response){
                if(response.success){
                    showMessage(response.data.message, 'success');
                    $('#forgot-password-step1').hide();
                    $('#forgot-password-step2 input[name="email"]').val(email);
                    $('#forgot-password-step2').show();
                    $('.resend-otp').show();
                } else {
                    showMessage(response.data.message, 'error');
                }
            }
        });
    });

    // Step 2: Verify OTP
    $(document).on('submit', '#forgot-password-step2', function(e){
        e.preventDefault();
        var email = $(this).find('input[name="email"]').val();
        var otp = $(this).find('input[name="otp"]').val();

        $.ajax({
            url: ud_fp_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'ud_verify_otp',
                email: email,
                otp: otp,
                nonce: ud_fp_ajax_object.nonce
            },
            success: function(response){
                if(response.success){
                    showMessage(response.data.message, 'success');
                    $('#forgot-password-step2').hide();
                    $('#forgot-password-step3 input[name="email"]').val(email);
                    $('#forgot-password-step3').show();
                } else {
                    showMessage(response.data.message, 'error');
                }
            }
        });
    });

    // Step 3: Update Password
    $(document).on('submit', '#forgot-password-step3', function(e){
        e.preventDefault();
        var formData = $(this).serialize() + '&action=ud_update_password&nonce=' + ud_fp_ajax_object.nonce;

        $.ajax({
            url: ud_fp_ajax_object.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response){
                if(response.success){
                    showMessage(response.data.message, 'success');
                    $('#forgot-password-step3')[0].reset();
                } else {
                    showMessage(response.data.message, 'error');
                }
            }
        });
    });

    // Resend OTP
    $(document).on('click', '#resend-otp', function () {
        if (otpCooldown) return;

        let email = $('#forgot-password-step2 input[name="email"]').val();
        if (!email) {
            showMessage('Email not found.', 'error');
            return;
        }

        $.post(ud_fp_ajax_object.ajax_url, {
            action: 'ud_send_otp',
            email: email,
            nonce: ud_fp_ajax_object.nonce
        }, function (response) {
            if (response.success) {
                showMessage(response.data.message, 'success');

                // Add cooldown (30s)
                otpCooldown = true;
                let btn = $('#resend-otp');
                let countdown = 30;

                btn.prop('disabled', true).text('Resend in ' + countdown + 's');

                otpTimer = setInterval(() => {
                    countdown--;
                    btn.text('Resend in ' + countdown + 's');
                    if (countdown <= 0) {
                        clearInterval(otpTimer);
                        otpCooldown = false;
                        btn.prop('disabled', false).text('Resend OTP');
                    }
                }, 1000);
            } else {
                showMessage(response.data.message, 'error');
            }
        }, 'json');
    });

    // Back to login
    $(document).on('click', '.back-to-step1', function(){
        $('#forgot-password-container').hide();
        $('#login-form').show();
    });
});
