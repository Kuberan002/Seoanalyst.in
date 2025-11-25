<?php
/**
 * Shortcode: Registration Form with OTP
 */
function smartloginx_manual_user_registration_form() {
	ob_start();
	?>
	<form id="registration-form" novalidate>
		<div class="reg-form-control form-full-width">
			<label for="full_name">Full Name <span class="required">*</span></label>
			<input type="text" id="full_name" name="full_name" class="input-field" placeholder="Enter your name">
		</div>

		<div class="reg-form-control form-full-width">
			<label for="email">Work Email <span class="required">*</span></label>
			<input type="email" id="email" name="email" class="input-field" placeholder="Enter your email">
		</div>

		<div class="reg-form-control form-full-width">
			<label for="password">Password <span class="required">*</span></label>
			<input type="password" id="password" name="password" class="input-field" placeholder="Enter your Password">
		</div>

		<div class="reg-form-control form-full-width">
			<label>
				<input type="checkbox" id="terms" name="terms">
				By joining, I agree to the <a href="#">Terms & Privacy</a>.
			</label>
		</div>

		<!-- OTP field hidden initially -->
		<div id="otp-field" class="reg-form-control form-full-width" style="display:none;">
			<label for="otp">Verification code <span class="required">*</span></label>
			<input type="text" id="otp" name="otp" class="input-field" placeholder="Enter your OTP">
			<button type="button" id="resend-otp" style="display:none;">Resend OTP</button>
		</div>

		<button type="submit" class="button join-now" style="width: 100%;justify-content: center;">Join Now - It’s Free</button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'manual_user_registration', 'smartloginx_manual_user_registration_form' );

/**
 * Enqueue JS
 */
function smartloginx_registration_enqueue_scripts() {
	wp_enqueue_script( 'smartloginx-registration', plugin_dir_url( __FILE__ ) . 'registration.js', array( 'jquery' ), '1.0', true );
	wp_localize_script(
		'smartloginx-registration',
		'smartloginx_ajax_obj',
		array(
			'ajax_url'     => admin_url( 'admin-ajax.php' ),
			'redirect_url' => site_url( '/join-us/?show_type_popup=1' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'smartloginx_registration_enqueue_scripts' );

/**
 * Send OTP to Email
 */
function smartloginx_send_otp_email() {
	if ( empty( $_POST['email'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Email is required.', 'seoanalyst' ) ) );
	}

	$email = sanitize_email( wp_unslash( $_POST['email'] ) );

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email address.', 'seoanalyst' ) ) );
	}

	$otp = wp_rand( 100000, 999999 );

	// Store OTP in transient for 5 minutes
	set_transient( 'smartloginx_otp_' . md5( $email ), array( 'otp' => $otp, 'time' => time() ), 5 * MINUTE_IN_SECONDS );

	// Send email
	$subject = __( 'Your OTP Code', 'seoanalyst' );
	$message = smartloginx_get_signup_otp_email_template( $email, $otp);
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );

	if ( wp_mail( $email, $subject, $message, $headers ) ) {
		wp_send_json_success( array( 'message' => __( 'OTP sent to your email.', 'seoanalyst' ) ) );
	} else {
		wp_send_json_error( array( 'message' => __( 'Failed to send OTP.', 'seoanalyst' ) ) );
	}
}
add_action( 'wp_ajax_send_otp_email', 'smartloginx_send_otp_email' );
add_action( 'wp_ajax_nopriv_send_otp_email', 'smartloginx_send_otp_email' );

/**
 * Save or Update Professional User after OTP Verify
 */
function smartloginx_save_manual_user() {
	global $wpdb;

	$full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$password  = isset( $_POST['password'] ) ? sanitize_text_field( wp_unslash( $_POST['password'] ) ) : '';
	$otp       = isset( $_POST['otp'] ) ? sanitize_text_field( wp_unslash( $_POST['otp'] ) ) : '';

	if ( empty( $full_name ) || empty( $email ) || empty( $password ) || empty( $otp ) ) {
		wp_send_json_error( array( 'message' => __( 'All fields including OTP are required.', 'seoanalyst' ) ) );
	}
	$_SESSION['smartloginx_email'] = $email;
	// Verify OTP
	$stored_data = get_transient( 'smartloginx_otp_' . md5( $email ) );

	if ( ! $stored_data || $stored_data['otp'] != $otp ) {
		wp_send_json_error( array( 'message' => __( 'Invalid or expired OTP.', 'seoanalyst' ) ) );
	}

	// Hash password (md5 as per your requirement, but recommend wp_hash_password)
	$md5_password = md5( $password );

	$table = 'seo_user_type';
	$data  = array(
		'name'         => $full_name,
		'email'        => $email,
		'password'     => $md5_password,
		'created_date' => current_time( 'mysql' ),
	);
	$format = array( '%s', '%s', '%s', '%s' );

	// Check if user already exists in seo_user_type
	$existing_user = $wpdb->get_row( $wpdb->prepare( "SELECT id FROM {$table} WHERE email = %s", $email ) );

	if ( $existing_user ) {
		// Update existing
		$wpdb->update( $table, $data, array( 'email' => $email ), $format, array( '%s' ) );
		$user_id = (int) $existing_user->id;
	} else {
		// Insert new
		$wpdb->insert( $table, $data, $format );
		$user_id = (int) $wpdb->insert_id;
	}

	// Clear OTP after use
	delete_transient( 'smartloginx_otp_' . md5( $email ) );

	if ( $user_id > 0 ) {
		wp_send_json_success(
			array(
				'message'      => __( 'User registered successfully.', 'seoanalyst' ),
				'user_id'      => $user_id,
				'redirect_url' => esc_url( home_url( '/join-us/?show_type_popup=1' ) ),
			)
		);
	} else {
		wp_send_json_error( array( 'message' => __( 'Failed to register user.', 'seoanalyst' ) ) );
	}
}
add_action( 'wp_ajax_save_manual_user', 'smartloginx_save_manual_user' );
add_action( 'wp_ajax_nopriv_save_manual_user', 'smartloginx_save_manual_user' );


/**
 * Generate OTP Email Template
 */
function smartloginx_get_signup_otp_email_template( $first_name, $otp ) {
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
                                        Thanks for Sign up with SEOAnalyst.in. You’re just one step away from joining India’s SEO community.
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
