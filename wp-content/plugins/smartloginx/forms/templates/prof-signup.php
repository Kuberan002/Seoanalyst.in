<?php
/**
 * Shortcode: Registration Form with OTP
 */
function smartloginx_professional_user_registration_form() {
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
			<a href="#" class="forgot-password-link">Forgot password?</a>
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
		</div>

		<button type="submit" class="join-now">Join Now - It’s Free</button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'professional_user_registration', 'smartloginx_professional_user_registration_form' );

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
			'redirect_url' => site_url( '/forms/' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'smartloginx_registration_enqueue_scripts' );

/**
 * Send OTP to Email
 */
function smartloginx_send_otp_email() {
	if ( empty( $_POST['email'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Email is required.', 'textdomain' ) ) );
	}

	$email = sanitize_email( wp_unslash( $_POST['email'] ) );

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid email address.', 'textdomain' ) ) );
	}

	$otp = wp_rand( 100000, 999999 );

	// Store OTP in transient for 5 minutes
	set_transient( 'smartloginx_otp_' . md5( $email ), array( 'otp' => $otp, 'time' => time() ), 5 * MINUTE_IN_SECONDS );

	// Send email
	$subject = __( 'Your OTP Code', 'textdomain' );
	$message = sprintf( __( 'Your OTP code is: %s. It is valid for 5 minutes.', 'textdomain' ), $otp );
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );

	if ( wp_mail( $email, $subject, $message, $headers ) ) {
		wp_send_json_success( array( 'message' => __( 'OTP sent to your email.', 'textdomain' ) ) );
	} else {
		wp_send_json_error( array( 'message' => __( 'Failed to send OTP.', 'textdomain' ) ) );
	}
}
add_action( 'wp_ajax_send_otp_email', 'smartloginx_send_otp_email' );
add_action( 'wp_ajax_nopriv_send_otp_email', 'smartloginx_send_otp_email' );

/**
 * Save or Update Professional User after OTP Verify
 */
function smartloginx_save_professional_user() {
	global $wpdb;

	$full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$password  = isset( $_POST['password'] ) ? sanitize_text_field( wp_unslash( $_POST['password'] ) ) : '';
	$otp       = isset( $_POST['otp'] ) ? sanitize_text_field( wp_unslash( $_POST['otp'] ) ) : '';

	if ( empty( $full_name ) || empty( $email ) || empty( $password ) || empty( $otp ) ) {
		wp_send_json_error( array( 'message' => __( 'All fields including OTP are required.', 'textdomain' ) ) );
	}

	// Verify OTP
	$stored_data = get_transient( 'smartloginx_otp_' . md5( $email ) );

	if ( ! $stored_data || $stored_data['otp'] != $otp ) {
		wp_send_json_error( array( 'message' => __( 'Invalid or expired OTP.', 'textdomain' ) ) );
	}

	// MD5 hash password (per your requirement)
	$md5_password = md5( $password );

	$table = 'professional_users';
	$data  = array(
		'name'         => $full_name,
		'email'        => $email,
		'password'     => $md5_password,
		'created_date' => current_time( 'mysql' ),
	);
	$format = array( '%s', '%s', '%s', '%s' );

	$existing_user = $wpdb->get_row( $wpdb->prepare( "SELECT id FROM {$table} WHERE email = %s", $email ) );

	if ( $existing_user ) {
		$wpdb->update( $table, $data, array( 'email' => $email ), $format, array( '%s' ) );
		$user_id = (int) $existing_user->id;
	} else {
		$wpdb->insert( $table, $data, $format );
		$user_id = (int) $wpdb->insert_id;
	}

	delete_transient( 'smartloginx_otp_' . md5( $email ) ); // Clear OTP after use

	if ( $user_id > 0 ) {
		wp_send_json_success(
			array(
				'message'      => __( 'User registered successfully.', 'textdomain' ),
				'user_id'      => $user_id,
				'redirect_url' => esc_url( site_url( '/forms/' ) ),
			)
		);
	} else {
		wp_send_json_error( array( 'message' => __( 'Failed to register user.', 'textdomain' ) ) );
	}
}
add_action( 'wp_ajax_save_professional_user', 'smartloginx_save_professional_user' );
add_action( 'wp_ajax_nopriv_save_professional_user', 'smartloginx_save_professional_user' );
