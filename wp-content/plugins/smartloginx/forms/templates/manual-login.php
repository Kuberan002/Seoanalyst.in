<?php
/**
 * Shortcode: Manual Login Form with OTP
 */
function smartloginx_manual_user_login_form() {
	ob_start();
	?>
	<form id="login-form" novalidate>
	    <div id="login-message" class="login-message" style="display:none;"></div>
		<div class="reg-form-control form-full-width">
			<label for="login_email">Email <span class="required">*</span></label>
			<input type="email" id="login_email" name="login_email" class="input-field" placeholder="Enter your email">
		</div>

		<div class="reg-form-control form-full-width">
			<label class="d-flex" for="login_password"><div>Password <span class="required">*</span></div> 	<a href="javascript:void(0);" class="forgot-password-toggle">Forgot Password?</a></label>
			<input type="password" id="login_password" name="login_password" class="input-field" placeholder="Enter your Password">
		</div>

		<!-- OTP field hidden initially -->
		<div id="login-otp-field" class="reg-form-control form-full-width" style="display:none;">
			<label for="login_otp">Verification code <span class="required">*</span></label>
			<input type="text" id="login_otp" name="login_otp" class="input-field" placeholder="Enter your OTP">
		</div>

		<button type="submit" class="button login-now">Login</button>
	</form>
	
	 <!-- Forgot password form hidden initially -->
    <div id="forgot-password-container" style="display:none;">
        <?php echo do_shortcode('[forgotpassword_otp]'); ?>
    </div>
    <script>
    jQuery(document).ready(function($){
        $('.forgot-password-toggle').on('click', function(){
            $('#forgot-password-container').slideToggle();
            $('#login-form').slideToggle();
        });
        $('.back-to-login').on('click', function(){
            $('#forgot-password-container').slideUp();
            $('#login-form').slideDown();
        });
    });
    </script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'manual_user_login', 'smartloginx_manual_user_login_form' );

/**
 * Send Login OTP
 */
function smartloginx_send_login_otp() {
	global $wpdb;

	$email    = sanitize_email( $_POST['email'] ?? '' );
	$password = sanitize_text_field( $_POST['password'] ?? '' );

	if ( empty( $email ) || empty( $password ) ) {
		wp_send_json_error( array( 'message' => __( 'Email and password are required.', 'seoanalyst' ) ) );
	}

	$table = 'seo_user_type';
	$user  = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE email = %s", $email ) );

	if ( ! $user || $user->password !== md5( $password ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email or password.', 'seoanalyst' ) ) );
	}

	// Generate OTP
	$otp = wp_rand( 100000, 999999 );
	set_transient( 'smartloginx_login_otp_' . md5( $email ), array( 'otp' => $otp, 'time' => time() ), 5 * MINUTE_IN_SECONDS );

	// Build email content
	$name = ! empty( $user->name ) ? $user->name : 'User';
	$subject    = __( 'Your Login OTP Code', 'seoanalyst' );
	$message    = smartloginx_get_otp_email_template( $name, $otp );
	$headers    = array( 'Content-Type: text/html; charset=UTF-8' );

	if ( wp_mail( $email, $subject, $message, $headers ) ) {
		wp_send_json_success( array( 'message' => __( 'OTP sent to your email.', 'seoanalyst' ) ) );
	} else {
		wp_send_json_error( array( 'message' => __( 'Failed to send OTP.', 'seoanalyst' ) ) );
	}
}
add_action( 'wp_ajax_send_login_otp', 'smartloginx_send_login_otp' );
add_action( 'wp_ajax_nopriv_send_login_otp', 'smartloginx_send_login_otp' );

/**
 * Verify Login OTP
 */
function smartloginx_verify_login_otp() {
	$email = sanitize_email( $_POST['email'] ?? '' );
	$otp   = sanitize_text_field( $_POST['otp'] ?? '' );

	if ( empty( $email ) || empty( $otp ) ) {
		wp_send_json_error( array( 'message' => __( 'Email and OTP are required.', 'seoanalyst' ) ) );
	}

	$stored_data = get_transient( 'smartloginx_login_otp_' . md5( $email ) );

	if ( ! $stored_data || $stored_data['otp'] != $otp ) {
		wp_send_json_error( array( 'message' => __( 'Invalid or expired OTP.', 'seoanalyst' ) ) );
	}

	if ( ! session_id() ) {
		session_start();
	}
	$_SESSION['smartloginx_email'] = $email;

	// clear OTP
	delete_transient( 'smartloginx_login_otp_' . md5( $email ) );

	wp_send_json_success(
		array(
			'message'      => __( 'Login successful!', 'seoanalyst' ),
			'redirect_url' => esc_url( home_url() ),
		)
	);
}
add_action( 'wp_ajax_verify_login_otp', 'smartloginx_verify_login_otp' );
add_action( 'wp_ajax_nopriv_verify_login_otp', 'smartloginx_verify_login_otp' );

/**
 * Generate OTP Email Template
 */
function smartloginx_get_otp_email_template( $first_name, $otp ) {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Confirm your SEOAnalyst.in account</title>
        <style>
            table, td, div, h1, p, ul, li {
                font-family: Arial, sans-serif;
            }
        </style>
    </head>
    <body style="margin:0;padding:0;word-spacing:normal;background-color:#F5F5F5;">
        <div style="background-color:#F5F5F5;">
            <table role="presentation" style="width:100%;border-collapse:collapse;background:#F5F5F5;">
                <tr>
                    <td align="center">
                        <table role="presentation" style="width:100%;max-width:600px;border-collapse:collapse;background:#ffffff;">
                            <tr>
                                <td style="padding:30px;text-align:center; background-color:#0052cc;"> 
                                    <img src="https://seoanalyst.in/seoanalyst/wp-content/uploads/2025/07/SEOAnalyst-logo.png" alt="SEOAnalyst.in Logo" width="250" style="display:block;margin:0 auto;"> 
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:20px 30px;text-align:left;">
                                    <p style="margin:0 0 20px;font-size:16px;color:#333;">
                                        Hi <?php echo esc_html( $first_name ); ?>,
                                    </p>
                                    <p style="margin:0 0 20px;font-size:16px;color:#333;">
                                        Thanks for signing up with SEOAnalyst.in. You’re just one step away from joining India’s SEO community.
                                    </p>
                                    <p style="margin:0 0 10px;font-size:16px;color:#333;">
                                        Here’s your one-time password (OTP):
                                    </p>
                                    <div style="background-color:#F0F0F0;padding:15px;text-align:center;border-radius:8px;"> 
                                        <p style="margin:0;font-size:32px;font-weight:bold;letter-spacing:10px;color:#000;">
                                            <?php echo esc_html( $otp ); ?>
                                        </p>
                                    </div>
                                    <p style="margin:20px 0 20px;font-size:14px;color:#666;text-align:center;">
                                        This code is valid for 10 minutes. Please enter it on the site to complete your login.
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:20px 30px;text-align:left;">
                                    <p style="margin:0 0 10px;font-size:16px;font-weight:bold;color:#333;">
                                        Once verified, you’ll be able to:
                                    </p>
                                    <ul style="margin:0 0 20px;padding:0;list-style:none;font-size:16px;color:#333;">
                                        <li style="margin-bottom:10px;">&#x2022; Build your professional SEO profile</li>
                                        <li style="margin-bottom:10px;">&#x2022; Get discovered by recruiters and agencies</li>
                                        <li>&#x2022; Connect with peers across India’s SEO network</li>
                                    </ul>
                                    <p style="margin:0 0 12px;font-size:16px;color:#333;">We’re glad to have you on board.</p>
                                    <p style="margin:0;font-size:16px;font-weight:bold;color:#333;">Best,</p>
                                    <p style="margin:0;font-size:16px;font-weight:bold;color:#333;">Team SEOAnalyst.in</p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:30px;background:#F5F5F5;text-align:center;"> 
                                    <p style="margin:0;font-size:12px;color:#999;">
                                        If you did not sign up for this, please ignore this email.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}
