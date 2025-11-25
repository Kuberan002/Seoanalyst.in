<?php
/**
 * Save each step data into DB
 */
function agency_save_step_data( $step, $data ) {
	global $wpdb;
	$table ='agency_users';

	// Assume you already have the current user ID or Google signup email
	$email = sanitize_email($_SESSION['smartloginx_email'] ?? '');
    $existing = $wpdb->get_row(
        $wpdb->prepare("SELECT id, profile_photo FROM professional_users WHERE email = %s", $email)
    );
    
	if ( $step == 1 ) {
		$fields = [
			'company_name'   => sanitize_text_field( $data['company_name'] ?? '' ),
			'tagline'        => sanitize_text_field( $data['tagline'] ?? '' ),
			'website_url'    => esc_url_raw( $data['website'] ?? '' ),
			'year_founded'   => intval( $data['year_founded'] ?? 0 ),
			'team_size'      => sanitize_text_field( $data['team_size'] ?? '' ),
			'location_state' => sanitize_text_field( $data['state'] ?? '' ),
			'location_city'  => sanitize_text_field( $data['city'] ?? '' ),
			'offers'         => sanitize_text_field( $data['agency_offer'] ?? 'free' ),
		];
	} elseif ( $step == 2 ) {
		$fields = [
			'achievements' => sanitize_textarea_field( $data['achievements'] ?? '' ),
		];
	} elseif ( $step == 3 ) {
		$fields = [
			'reviews' => sanitize_textarea_field( $data['reviews'] ?? '' ),
		];
	} else {
		return;
	}

	if ( $existing ) {
		// Update existing record
		$wpdb->update(
			$table,
			$fields + [ 'updated_at' => current_time('mysql') ],
			[ 'id' => $existing ],
			null,
			[ '%d' ]
		);
	} else {
		// Insert new record (first step)
		$wpdb->insert(
			$table,
			$fields + [
				'user_id'    => $user_id,
				'created_at' => current_time('mysql'),
				'updated_at' => current_time('mysql'),
			]
		);
	}
}