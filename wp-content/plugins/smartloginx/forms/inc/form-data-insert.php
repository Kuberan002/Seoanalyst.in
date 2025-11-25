<?php
function insert_professional_user_data($step, $data) {
	global $wpdb;

	$wpdb->show_errors(); // Debugging
	if (!session_id()) {
		session_start();
	}

	// STEP 1: Insert or update user basic info
	if ($step === 1) {
		$email = sanitize_email($_SESSION['smartloginx_email'] ?? '');

		// --- Find seo_user_type by email ---
		$seo_user = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT id, name, profile_photo FROM seo_user_type WHERE email = %s",
				$email
			)
		);

		// Default profile photo
		$profile_photo_url = $seo_user->profile_photo ?? '';

		// 1️⃣ File upload
		if (!empty($_FILES['profile_photo']['name'])) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';

			$uploaded = media_handle_upload('profile_photo', 0);
			if (!is_wp_error($uploaded)) {
				$profile_photo_url = wp_get_attachment_url($uploaded);
			}
		}

		// 2️⃣ Google profile image (if still missing)
		if (empty($profile_photo_url) && !empty($_SESSION['google_photo'])) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';

			$media_id = media_sideload_image($_SESSION['google_photo'], 0, null, 'id');
			if (!is_wp_error($media_id)) {
				$profile_photo_url = wp_get_attachment_url($media_id);
			}
		}

		// --- Sync name + photo into seo_user_type ---
		$seo_data = [
			'name'          => sanitize_text_field($data['name'] ?? ''),
			'profile_photo' => $profile_photo_url,
			'updated_date'  => current_time('mysql'),
		];

		if ($seo_user) {
			// Update existing
			$wpdb->update('seo_user_type', $seo_data, ['id' => $seo_user->id]);
			$seo_user_id = $seo_user->id;
		} else {
			// Insert new
			$seo_data['email']        = $email;
			$seo_data['created_date'] = current_time('mysql');
			$wpdb->insert('seo_user_type', $seo_data);
			$seo_user_id = $wpdb->insert_id;
		}

		// ✅ Save seo_user_id in session for later steps
		$_SESSION['seo_user_id'] = $seo_user_id;

		// --- Professional Users (linked by seo_user_type.id) ---
		$prof_user = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT id FROM professional_users WHERE user_id = %d",
				$seo_user_id
			)
		);

		$prof_data = [
			'tagline'      => sanitize_text_field($data['tagline'] ?? ''),
			'country'      => sanitize_text_field($data['country'] ?? ''),
			'city'         => sanitize_text_field($data['city'] ?? ''),
			'updated_date' => current_time('mysql'),
		];

		if ($prof_user) {
			$wpdb->update('professional_users', $prof_data, ['id' => $prof_user->id]);
			$_SESSION['prof_user_id'] = $prof_user->id;
		} else {
			$prof_data['user_id']      = $seo_user_id;
			$prof_data['created_date'] = current_time('mysql');
			$wpdb->insert('professional_users', $prof_data);
			$_SESSION['prof_user_id'] = $wpdb->insert_id;
		}
	}

	// STEP 2: Skills
	if ($step === 2 && isset($_SESSION['seo_user_id'])) {
		$seo_user_id = (int) $_SESSION['seo_user_id'];

		$skills_data = [
			'user_id'          => $seo_user_id,
			'years_of_exp'     => sanitize_text_field($data['years_of_experience'] ?? ''),
			'specializations'  => isset($data['specializations']) ? implode(',', array_map('sanitize_text_field', (array)$data['specializations'])) : '',
			'tools_platforms'  => isset($data['tools_platforms']) ? implode(',', array_map('sanitize_text_field', (array)$data['tools_platforms'])) : '',
			'brag_line'        => sanitize_text_field($data['brag_line'] ?? ''),
			'updated_date'     => current_time('mysql')
		];

		$existing = $wpdb->get_var(
			$wpdb->prepare("SELECT id FROM professional_users_skills WHERE user_id = %d", $seo_user_id)
		);

		if ($existing) {
			$wpdb->update('professional_users_skills', $skills_data, ['user_id' => $seo_user_id]);
		} else {
			$skills_data['created_date'] = current_time('mysql');
			$wpdb->insert('professional_users_skills', $skills_data);
		}
	}

	// STEP 3: Work type
	elseif ($step === 3 && isset($_SESSION['seo_user_id'])) {
		$seo_user_id = (int) $_SESSION['seo_user_id'];

		$worktype_data = [
			'user_id'        => $seo_user_id,
			'company_name'   => sanitize_text_field($data['company_name'] ?? ''),
			'designation'    => sanitize_text_field($data['designation'] ?? ''),
			'open_for'       => isset($data['open_for']) ? implode(',', array_map('sanitize_text_field', (array)$data['open_for'])) : '',
			'availability'   => isset($data['availability']) ? implode(',', array_map('sanitize_text_field', (array)$data['availability'])) : '',
			'pricing_model'  => isset($data['pricing_model']) ? implode(',', array_map('sanitize_text_field', (array)$data['pricing_model'])) : '',
			'rate'           => sanitize_text_field($data['rate'] ?? ''),
            'industry_focus' => isset($data['industry_focus']) ? implode(',', array_map('sanitize_text_field', (array)$data['industry_focus'])) : '',
			'created_date'   => current_time('mysql'),
			'updated_date'   => current_time('mysql')
		];
		$existing = $wpdb->get_var(
			$wpdb->prepare("SELECT id FROM professional_worktype WHERE user_id = %d", $seo_user_id)
		);

		if ($existing) {
			$wpdb->update('professional_worktype', $worktype_data, ['user_id' => $seo_user_id]);
		} else {
			$wpdb->insert('professional_worktype', $worktype_data);
		}
	}

	// STEP 4: Status
	elseif ($step === 4 && isset($_SESSION['seo_user_id'])) {
		$seo_user_id = (int) $_SESSION['seo_user_id'];

		$name   = sanitize_text_field($_SESSION['prof_form']['name'] ?? '');
	    $email = sanitize_email($_SESSION['smartloginx_email'] ?? '');

        $slug = '';

        if (!empty($email) && strpos($email, '@') !== false) {
            // Extract the part before '@' from email
            $slug_base = sanitize_title(substr($email, 0, strpos($email, '@')));
        
            // Get the city name from professional_users table
            $city = $wpdb->get_var(
                $wpdb->prepare("SELECT city FROM professional_users WHERE user_id = %d", $seo_user_id)
            );
        
            if (!empty($city)) {
                $slug = sanitize_title("{$slug_base}-{$city}");
            } else {
                $slug = $slug_base;
            }
        }

		$bio    = sanitize_textarea_field($data['bio'] ?? '');
		$status = isset($data['terms_agreed']) ? 1 : 0;

		$status_data = [
			'user_id'      => $seo_user_id,
			'slug'         => $slug,
			'bio'          => $bio,
			'status'       => $status,
			'updated_date' => current_time('mysql')
		];
		
	
		$existing = $wpdb->get_var(
			$wpdb->prepare("SELECT id FROM professional_users_status WHERE user_id = %d", $seo_user_id)
		);

		if ($existing) {
			$wpdb->update('professional_users_status', $status_data, ['user_id' => $seo_user_id]);
		} else {
		    
			$status_data['created_date'] = current_time('mysql');
			$wpdb->insert(
                'professional_users_status',
                $status_data,
                ['%d','%s','%s','%d','%s','%s']  // formats for each column
            );
            
            if ($wpdb->last_error) {
                error_log("Insert Error: " . $wpdb->last_error);
            }
		}
	}
}

function seoanalyst_handle_user_type_form() {
	global $wpdb;

	if ( ! isset( $_POST['action'] ) || 'save_user_type' !== $_POST['action'] ) {
		return;
	}

	// Nonce check
	if (
		! isset( $_POST['save_user_type_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['save_user_type_nonce'] ) ), 'save_user_type_action' )
	) {
		wp_die( esc_html__( 'Security check failed.', 'text-domain' ) );
	}

	// Email validation
	if ( empty( $_POST['email'] ) ) {
		wp_die( esc_html__( 'Email not provided.', 'text-domain' ) );
	}
	$email = strtolower( trim( sanitize_email( wp_unslash( $_POST['email'] ) ) ) );

	// User types validation
	if ( empty( $_POST['user_types'] ) || ! is_array( $_POST['user_types'] ) ) {
		wp_die( esc_html__( 'Please select at least one user type.', 'text-domain' ) );
	}
	$new_types = array_map( 'sanitize_text_field', wp_unslash( $_POST['user_types'] ) );

	$table_name = 'seo_user_type'; // custom table

	// 🔹 Fetch existing user types from DB
	$existing_json = $wpdb->get_var(
		$wpdb->prepare( "SELECT user_types FROM {$table_name} WHERE email = %s LIMIT 1", $email )
	);

	$existing_types = [];
	if ( $existing_json ) {
		$decoded = json_decode( $existing_json, true );
		if ( is_array( $decoded ) ) {
			$existing_types = $decoded;
		}
	}

	// 🔹 Merge existing + new
	$final_types = array_values( array_unique( array_merge( $existing_types, $new_types ) ) );

	// Save back to DB
	$types_json = wp_json_encode( $final_types );

	$updated = $wpdb->update(
		$table_name,
		array(
			'user_types'   => $types_json,
			'updated_date' => current_time( 'mysql' ),
		),
		array( 'email' => $email ),
		array( '%s', '%s' ),
		array( '%s' )
	);

	if ( false === $updated ) {
		error_log( 'User type update failed: ' . $wpdb->last_error );
		wp_die( esc_html__( 'Failed to update user type.', 'text-domain' ) );
	}

	// ✅ Redirect based on the latest selected type (radio input)
	$last_selected = end($new_types);

	if ( 'agent' === $last_selected ) {
		wp_safe_redirect( home_url( '/agency-registration/' ) );
	} elseif ( 'professional' === $last_selected ) {
		wp_safe_redirect( home_url( '/form/' ) );
	} else {
		wp_safe_redirect( home_url() );
	}
	exit;
}
add_action( 'init', 'seoanalyst_handle_user_type_form' );
