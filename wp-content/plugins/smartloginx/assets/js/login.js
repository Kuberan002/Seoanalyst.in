jQuery(document).ready(function ($) {
    $('#login-form').on('submit', function (e) {
        e.preventDefault();

        let email = $('#login_email').val();
        let password = $('#login_password').val();
        let otp = $('#login_otp').val();
        let $msg = $('#login-message');

        function showMessage(type, text) {
            $msg.removeClass().addClass('login-message ' + type).html(text).slideDown();
        }

        if ($('#login-otp-field').is(':visible')) {
            // Step 2: Verify OTP
            $.post(smartloginx_login_obj.ajax_url, {
                action: 'verify_login_otp',
                email: email,
                otp: otp
            }, function (response) {
                if (response.success) {
                    showMessage('success', response.data.message);
                    setTimeout(function(){
                        window.location.href = response.data.redirect_url;
                    }, 1500);
                } else {
                    showMessage('error', response.data.message);
                }
            });
        } else {
            // Step 1: Send OTP
            $.post(smartloginx_login_obj.ajax_url, {
                action: 'send_login_otp',
                email: email,
                password: password
            }, function (response) {
                if (response.success) {
                    showMessage('success', response.data.message);
                    $('#login-otp-field').slideDown();
                } else {
                    showMessage('error', response.data.message);
                }
            });
        }
    });
});