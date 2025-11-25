<?php
if (!defined('ABSPATH')) exit;

// Start session for multi-step handling
if (session_status() === PHP_SESSION_NONE) {
//	session_start();
}

/**
 * Shortcode for Agency Multi Step Form
 */
function agency_multi_step_form_shortcode() {
	ob_start();

	// Get email from session
	$email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

	$steps = [
		1 => 'agent-about.php',
		2 => 'agent-achivement.php',
		3 => 'agent-profile-showcase.php',
		4 => 'agent-meet-team.php',
		5 => 'agent-social-proof.php',
		6 => 'agent-completion.php'
	];

	$current_step = isset($_POST['step']) ? (int) $_POST['step'] : 1;
	$total_steps  = count($steps);

	if (!array_key_exists($current_step, $steps)) {
		$current_step = 1;
	}

	$step_file = plugin_dir_path(__FILE__) . 'templates/' . $steps[$current_step];
	?>
	<div class="loader" id="loader"><div class="spin-loader"></div></div>
	<div id="multiStepWrapper mt-0">
		<div class="container">
			<div class="registration-wrapper pt-0">
				<div class="reg-form">
					<form id="agencymultiStepForm" method="post" enctype="multipart/form-data">
						<input type="hidden" name="action" value="agency_next_step">
						<input type="hidden" name="step" value="<?= esc_attr($current_step) ?>">
						<input type="hidden" name="email" value="<?= esc_attr($email) ?>">

						<div class="form-step-content">
							<?php include $step_file; ?>
						</div>

						<div class="step-progress-bard"><div class="step-progress-fill"></div></div>

						<div class="form-actions">
							<div class="step-indicator">Step <?= $current_step ?> of <?= $total_steps ?></div>
                            <div class="form-submit-action">
    							<!-- Back button -->
    							<a href="#" class="button back-button action-btn" <?php if ($current_step == 1) echo 'style="display:none;"'; ?>>Back</a>
    
    							<!-- Always render both buttons -->
    							<button type="submit" class="button primary next-btn action-btn">Next</button>
    							<button id="agency-form" type="submit" class="button primary submit-btn action-btn" style="display:none;">Submit</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
    jQuery(document).on("submit", "#agencymultiStepForm", function (e) {
        e.preventDefault();
    
        let $form = jQuery(this);
        let currentStep = parseInt($form.find("input[name='step']").val());
        let valid = true;
        let firstInvalid = null;
    
        // Required fields validation
        $form.find('[data-require="required"]').each(function() {
            let value = $(this).val();
            if (typeof value === "string") value = value.trim();
    
            if (!value || (Array.isArray(value) && value.length === 0)) {
                $(this).addClass('error');
                if (!firstInvalid) firstInvalid = $(this);
                valid = false;
            } else {
                $(this).removeClass('error');
            }
        });
    
        // ✅ File size validation (500KB max)
       const maxFileSize = 500 * 1024; // 500KB

       $form.find('[data-require="true"]').each(function () {
            let $field = $(this);
            let value = $field.val();
            if (typeof value === "string") value = value.trim();
        
            // ✅ Handle Select2 Multiple Select
            if ($field.hasClass("select-2-dropdown-service")) {
                if (!value || (Array.isArray(value) && value.length === 0)) {
                    $field.next(".select2").find(".select2-selection").addClass("error");
                    if (!firstInvalid) firstInvalid = $field.next(".select2");
                    valid = false;
                } else {
                    $field.next(".select2").find(".select2-selection").removeClass("error");
                }
            } else {
                // Default validation
                if (!value || (Array.isArray(value) && value.length === 0)) {
                    $field.addClass("error");
                    if (!firstInvalid) firstInvalid = $field;
                    valid = false;
                } else {
                    $field.removeClass("error");
                }
            }
        });
    
        // Scroll + focus if invalid
        if (!valid && firstInvalid) {
            $('html, body').animate({
                scrollTop: firstInvalid.offset().top - 50
            }, 500);
            firstInvalid.focus();
            return false;
        }
    
        // Terms checkbox validation
        if (currentStep === 6) {
            if (!jQuery("#finalConfirm").is(":checked")) {
                $('.step-progress-bard').before('</br><p class="error-message">You must agree to the Terms before submitting.</p>');
                jQuery("#finalConfirm").addClass("error");
                $('html, body').animate({
                    scrollTop: jQuery("#finalConfirm").offset().top - 50
                }, 500);
                return false;
            } else {
                jQuery("#finalConfirm").removeClass("error");
            }
        }
    
        // ---- AJAX Submit ----
        let formData = new FormData(this);
        formData.append('security', smartLoginXAgencyData.nonce);
        formData.append('action', 'agency_next_step');
    
        jQuery.ajax({
            url: smartLoginXAgencyData.ajaxUrl,
            type: "POST",
            dataType: "json",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () { jQuery(".loader").css("display", "flex"); },
            success: function (response) {
                jQuery(".loader").hide();
                if (response.success && response.data.showPopup) {
                    const url = response.data.profile_url;
                    jQuery(".linkedin-share").attr("href", "https://www.linkedin.com/sharing/share-offsite/?url=" + encodeURIComponent(url));
                    jQuery(".whatsapp-share").attr("href", "https://wa.me/?text=" + encodeURIComponent("Check out my profile: " + url));
                    jQuery(".twitter-share").attr("href", "https://twitter.com/intent/tweet?url=" + encodeURIComponent(url) + "&text=" + encodeURIComponent("Check out my profile!"));
                    jQuery(".copy-link").attr("data-link", url);
                    jQuery("#thank-you-model").fadeIn();
                    return;
                }
    
                if (response.success) {
                    jQuery(".form-step-content").html(response.data.html);
                    $form.find("input[name='step']").val(response.data.currentStep);
                    jQuery(".step-indicator").text("Step " + response.data.currentStep + " of " + response.data.totalSteps);
                    let progress = (response.data.currentStep / response.data.totalSteps) * 100;
                    jQuery(".step-progress-fill").css("width", progress + "%");
    
                    if (response.data.currentStep === 1) jQuery(".back-button").hide();
                    else jQuery(".back-button").show();
    
                    if (response.data.currentStep < response.data.totalSteps) {
                        jQuery(".next-btn").show();
                        jQuery(".submit-btn").hide();
                    } else {
                        jQuery(".next-btn").hide();
                        jQuery(".submit-btn").show();
                    }
                    $('html, body').animate({
                        scrollTop: $form.offset().top - 20 // adjust offset as needed
                    }, 500);
                } else {
                    alert(response.data.message || "Something went wrong");
                }
            },
            error: function () {
                jQuery(".loader").hide();
                alert("AJAX error");
            }
        });
    });


	// Back button
	jQuery(document).on("click", ".back-button", function (e) {
		e.preventDefault();
		let step = parseInt(jQuery("#agencymultiStepForm").find("input[name='step']").val());

		jQuery.ajax({
			url: smartLoginXAgencyData.ajaxUrl,
			type: "POST",
			dataType: "json",
			data: {
				action: "agency_next_step",
				security: smartLoginXAgencyData.nonce,
				step: step,
				direction: "back",
				email: jQuery("#agencymultiStepForm").find("input[name='email']").val()
			},
			beforeSend: function () { jQuery(".loader").css("display", "flex"); },
			success: function (response) {
				jQuery(".loader").hide();
				if (response.success) {
					jQuery(".form-step-content").html(response.data.html);
					$.getJSON(smartlogincities.cities_json, function(data) {
                        let $city = $("#city");
                        let selectedCity = $city.data("selected"); // value from PHP
            
                        $city.empty().append('<option value="">Select your city</option>');
            
                        $.each(data.cities, function(index, cityName) {
                            let $option = $("<option>", {
                                value: cityName,
                                text: cityName
                            });
            
                            if (cityName === selectedCity) {
                                $option.attr("selected", "selected");
                            }
            
                            $city.append($option);
                        });
                    });
					jQuery("#agencymultiStepForm").find("input[name='step']").val(response.data.currentStep);
					jQuery(".step-indicator").text("Step " + response.data.currentStep + " of " + response.data.totalSteps);

					let progress = (response.data.currentStep / response.data.totalSteps) * 100;
					jQuery(".step-progress-fill").css("width", progress + "%");

					// âœ… Toggle buttons
					if (response.data.currentStep === 1) {
						jQuery(".back-button").hide();
					} else {
						jQuery(".back-button").show();
					}

					if (response.data.currentStep < response.data.totalSteps) {
						jQuery(".next-btn").show();
						jQuery(".submit-btn").hide();
					} else {
						jQuery(".next-btn").hide();
						jQuery(".submit-btn").show();
					}
					$('html, body').animate({
                        scrollTop: jQuery("#agencymultiStepForm").offset().top - 20 // adjust offset as needed
                    }, 500);
				}
			}
		});
	});
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode('agent_form', 'agency_multi_step_form_shortcode');

/**
 * Agency ajax call steps.
 */ 
function agency_next_step_ajax() {
	check_ajax_referer('agency_form_nonce', 'security');
	global $wpdb;

	$current_step = isset($_POST['step']) ? (int) $_POST['step'] : 1;
	$email        = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
	$direction    = isset($_POST['direction']) ? sanitize_text_field($_POST['direction']) : 'next';

	$steps = [
		1 => 'agent-about.php',
		2 => 'agent-achivement.php',
		3 => 'agent-profile-showcase.php',
		4 => 'agent-meet-team.php',
		5 => 'agent-social-proof.php',
		6 => 'agent-completion.php' // <- keep for safety but won’t be loaded
	];

	if (!array_key_exists($current_step, $steps)) {
		wp_send_json_error(['message' => 'Invalid step']);
	}

	// Save posted data into session
	if (!empty($_POST)) {
		$_SESSION['agency_form'][$current_step] = $_POST;
	}

	// Get user_id
	$user_id = 0;
	if ($email) {
		$user_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email));
	}

	// Save data (only when moving forward)
	if ($user_id && $direction !== 'back') {
		switch ($current_step) {
			case 1: agency_save_step1($user_id, $_POST, $_FILES); break;
			case 2: agency_save_step2($user_id, $_POST, $_FILES); break;
			case 3: agency_save_step3($user_id, $_POST, $_FILES); break;
			case 4: agency_save_step4($user_id, $_POST, $_FILES); break;
			case 5: agency_save_step5($user_id, $_POST, $_FILES); break;
			case 6: agency_save_completion($user_id); break;
		}
	}

	if ($wpdb->last_error) {
		wp_send_json_error(['message' => sprintf(__('Database Error: %s', 'seoanalyst'), esc_html($wpdb->last_error))]);
	}

    if ($current_step === 6 && $direction !== 'back') {
        $slug = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT slug FROM agency_user_status WHERE user_id = %d",
                $user_id
            )
        );
    
        $profile_url = home_url('/agency/' . $slug);
    
        wp_send_json_success([
            'completed'   => true,
            'showPopup'   => true,
            'profile_url' => esc_url($profile_url),
        ]);
    }

	// Determine next step
	if ($direction === 'back') {
		$next_step = max(1, $current_step - 1);
	} else {
		$next_step = $current_step + 1;
	}

	// Load step template
	$step_file = plugin_dir_path(__FILE__) . 'templates/' . $steps[$next_step];
	ob_start();
	include $step_file;
	$html = ob_get_clean();

	wp_send_json_success([
		'html'        => $html,
		'currentStep' => $next_step,
		'totalSteps'  => count($steps),
	]);
}
add_action('wp_ajax_agency_next_step', 'agency_next_step_ajax');
add_action('wp_ajax_nopriv_agency_next_step', 'agency_next_step_ajax');


/**
 * Step 1: Save Agency Info
 */
/**
 * Step 1: Save Agency Info
 */
function agency_save_step1($user_id, $post_data, $file_data) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	global $wpdb;

	// Handle company logo
	$logo_url = '';
	$existing_logo = $wpdb->get_var($wpdb->prepare("SELECT logo FROM agency_users WHERE user_id = %d", $user_id));

	if (!empty($file_data['company_logo']['name'])) {
		$uploaded = media_handle_upload('company_logo', 0);
		if (!is_wp_error($uploaded)) {
			$logo_url = wp_get_attachment_url($uploaded);
		}
	}

	if (empty($logo_url) && !empty($existing_logo)) {
		$logo_url = $existing_logo;
	}

	// Handle keywords as comma-separated string
	$keywords = '';
	if (!empty($post_data['keywords'])) {
		// Split, trim, sanitize, then join with comma
		$keywords_array = array_map('sanitize_text_field', array_map('trim', explode(',', $post_data['keywords'])));
		$keywords = implode(',', $keywords_array);
	}

	// Handle services (still serialized array)
	$services = [];
	if (!empty($post_data['services']) && is_array($post_data['services'])) {
		$services = array_map('sanitize_text_field', $post_data['services']);
	}

	$data = [
		'user_id'        => $user_id,
		'company_name'   => sanitize_text_field($post_data['company_name'] ?? ''),
		'logo'           => $logo_url,
		'tagline'        => sanitize_text_field($post_data['tagline'] ?? ''),
		'services'       => maybe_serialize($services),
		'keywords'       => $keywords, // saved as comma-separated string
		'website_url'    => esc_url_raw($post_data['website'] ?? ''),
		'year_founded'   => intval($post_data['year_founded'] ?? 0),
		'team_size'      => sanitize_text_field($post_data['team_size'] ?? ''),
		'location_state' => sanitize_text_field($post_data['state'] ?? ''),
		'location_city'  => sanitize_text_field($post_data['city'] ?? ''),
		'offers'         => sanitize_text_field($post_data['agency_offer'] ?? ''),
		'updated_at'     => current_time('mysql'),
	];

	$existing = $wpdb->get_var($wpdb->prepare("SELECT id FROM agency_users WHERE user_id = %d", $user_id));

	if ($existing) {
		$wpdb->update('agency_users', $data, ['id' => $existing]);
	} else {
		$data['created_at'] = current_time('mysql');
		$wpdb->insert('agency_users', $data);
	}
}

/**
 * Step 2: Save Achievements, Awards & Certificates
 */
function agency_save_step2($user_id, $post_data, $file_data) {
	global $wpdb;

	$existing_record = $wpdb->get_row(
		$wpdb->prepare("SELECT * FROM agency_user_achivement WHERE user_id = %d", $user_id),
		ARRAY_A
	);

	require_once ABSPATH . 'wp-admin/includes/file.php';

	// Upload function
	function handle_custom_upload($file, $subfolder, $user_id) {
		$upload_base = wp_upload_dir();
		$custom_dir  = $upload_base['basedir'] . '/agent-docs/' . $user_id . '/' . $subfolder;
		$custom_url  = $upload_base['baseurl'] . '/agent-docs/' . $user_id . '/' . $subfolder;
		wp_mkdir_p($custom_dir);

		add_filter('upload_dir', function($dirs) use ($custom_dir, $custom_url) {
			$dirs['path']    = $custom_dir;
			$dirs['url']     = $custom_url;
			$dirs['basedir'] = $custom_dir;
			$dirs['baseurl'] = $custom_url;
			return $dirs;
		});

		$uploaded = wp_handle_upload($file, ['test_form' => false]);
		remove_all_filters('upload_dir');

		return $uploaded;
	}

	// Handle awards (replace if new uploaded)
	$award_files = [];
	if (!empty($file_data['awards']['name'][0])) {
		foreach ($file_data['awards']['name'] as $key => $filename) {
			if (!empty($filename)) {
				$file = [
					'name'     => $file_data['awards']['name'][$key],
					'type'     => $file_data['awards']['type'][$key],
					'tmp_name' => $file_data['awards']['tmp_name'][$key],
					'error'    => $file_data['awards']['error'][$key],
					'size'     => $file_data['awards']['size'][$key],
				];
				$uploaded = handle_custom_upload($file, 'awards', $user_id);
				if (isset($uploaded['url']) && empty($uploaded['error'])) {
					$award_files[] = $uploaded['url'];
				}
			}
		}
	} elseif ($existing_record) {
		$award_files = !empty($existing_record['award_docus']) ? maybe_unserialize($existing_record['award_docus']) : [];
	}

	// Handle certificates (replace if new uploaded)
	$certificate_files = [];
	if (!empty($file_data['certifications']['name'][0])) {
		foreach ($file_data['certifications']['name'] as $key => $filename) {
			if (!empty($filename)) {
				$file = [
					'name'     => $file_data['certifications']['name'][$key],
					'type'     => $file_data['certifications']['type'][$key],
					'tmp_name' => $file_data['certifications']['tmp_name'][$key],
					'error'    => $file_data['certifications']['error'][$key],
					'size'     => $file_data['certifications']['size'][$key],
				];
				$uploaded = handle_custom_upload($file, 'certificates', $user_id);
				if (isset($uploaded['url']) && empty($uploaded['error'])) {
					$certificate_files[] = $uploaded['url'];
				}
			}
		}
	} elseif ($existing_record) {
		$certificate_files = !empty($existing_record['certifications']) ? maybe_unserialize($existing_record['certifications']) : [];
	}

	// ✅ Updated: only one budget column
	$data = [
		'user_id'               => $user_id,
		'boldest_success_story' => sanitize_textarea_field($post_data['success_story'] ?? ''),
		'seo_growth'            => sanitize_text_field($post_data['seo_growth'] ?? ''),
		'top_ranking_keyword'   => sanitize_text_field($post_data['top_keywords'] ?? ''),
		'award_docus'           => maybe_serialize($award_files),
		'certifications'        => maybe_serialize($certificate_files),
		'budget'                => sanitize_text_field($post_data['budget_range'] ?? ''), // ✅ single column
		'updated_at'            => current_time('mysql'),
	];

	if ($existing_record) {
		$wpdb->update('agency_user_achivement', $data, ['id' => $existing_record['id']]);
	} else {
		$data['created_at'] = current_time('mysql');
		$wpdb->insert('agency_user_achivement', $data);
	}
}


/**
 * Step 3: Save Profile Showcase / Case Studies
 */
function agency_save_step3($user_id, $post_data, $file_data) {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/file.php';

	// Fetch existing record
	$existing_record = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM agency_user_profile_showcase WHERE user_id = %d",
			$user_id
		),
		ARRAY_A
	);

	$case_study = [
		'case_study_title'  => sanitize_text_field($post_data['case_study_title'] ?? ''),
		'category'          => sanitize_text_field($post_data['category'] ?? ''),
		'summary'           => sanitize_textarea_field($post_data['summary'] ?? ''),
		'video_testimonial' => esc_url_raw($post_data['video_testimonial'] ?? ''),
	];

	$upload_base = wp_upload_dir();
	$user_base_dir = trailingslashit($upload_base['basedir']) . 'agent-docs/' . $user_id . '/';
	$user_base_url = trailingslashit($upload_base['baseurl']) . 'agent-docs/' . $user_id . '/';

	// Create BEFORE and AFTER folders
	$before_dir = $user_base_dir . 'before/';
	$after_dir  = $user_base_dir . 'after/';
	wp_mkdir_p($before_dir);
	wp_mkdir_p($after_dir);

	// Custom upload function
	$custom_upload = function($dirs, $folder_name) use ($user_base_dir, $user_base_url) {
		$dirs['path']    = $user_base_dir . $folder_name;
		$dirs['url']     = $user_base_url . $folder_name;
		$dirs['basedir'] = $user_base_dir . $folder_name;
		$dirs['baseurl'] = $user_base_url . $folder_name;
		return $dirs;
	};

	// BEFORE image
	if (!empty($file_data['before_img']['name'])) {
		add_filter('upload_dir', function($dirs) use ($custom_upload) { return $custom_upload($dirs, 'before'); });
		$uploaded = wp_handle_upload($file_data['before_img'], ['test_form' => false]);
		remove_all_filters('upload_dir');

		if (isset($uploaded['url']) && empty($uploaded['error'])) {
			$case_study['before_img'] = $uploaded['url'];
		} else {
			$case_study['before_img'] = $existing_record['before_img'] ?? '';
		}
	} else {
		// Preserve existing if no new upload
		$case_study['before_img'] = $existing_record['before_img'] ?? '';
	}

	// AFTER image
	if (!empty($file_data['after_img']['name'])) {
		add_filter('upload_dir', function($dirs) use ($custom_upload) { return $custom_upload($dirs, 'after'); });
		$uploaded = wp_handle_upload($file_data['after_img'], ['test_form' => false]);
		remove_all_filters('upload_dir');

		if (isset($uploaded['url']) && empty($uploaded['error'])) {
			$case_study['after_img'] = $uploaded['url'];
		} else {
			$case_study['after_img'] = $existing_record['after_img'] ?? '';
		}
	} else {
		// Preserve existing if no new upload
		$case_study['after_img'] = $existing_record['after_img'] ?? '';
	}

	// Prepare data for DB
	$data = [
		'user_id'           => $user_id,
		'case_study_title'  => $case_study['case_study_title'],
		'category'          => $case_study['category'],
		'before_img'        => $case_study['before_img'],
		'after_img'         => $case_study['after_img'],
		'summary'           => $case_study['summary'],
		'video_testimonial' => $case_study['video_testimonial'],
		'updated_at'        => current_time('mysql'),
	];

	if ($existing_record) {
		$wpdb->update('agency_user_profile_showcase', $data, ['id' => $existing_record['id']]);
	} else {
		$data['created_at'] = current_time('mysql');
		$wpdb->insert('agency_user_profile_showcase', $data);
	}
}

function agency_save_step4($user_id, $post_data, $file_data) {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/file.php';

    $table = 'agency_user_teams';

    if (!empty($post_data['team_mem_full_name'])) {
        foreach ($post_data['team_mem_full_name'] as $index => $full_name) {
            $id       = intval($post_data['team_mem_id'][$index] ?? 0);
            $role     = sanitize_text_field($post_data['team_mem__role'][$index] ?? '');
            $linkedin = esc_url_raw($post_data['team_mem_linkedin'][$index] ?? '');
            $bio      = sanitize_text_field($post_data['team_mem_bio'][$index] ?? '');
            $photo_url = '';

            if ($id > 0) {
                // âœ… Update existing member
                $wpdb->update(
                    $table,
                    [
                        'full_name' => $full_name,
                        'role_title'=> $role,
                        'linkedin'  => $linkedin,
                        'bio'       => $bio,
                    ],
                    [ 'id' => $id, 'user_id' => $user_id ]
                );
                $team_id = $id;
            } else {
                // âœ… Insert new member
                $wpdb->insert($table, [
                    'user_id'   => $user_id,
                    'full_name' => $full_name,
                    'role_title'=> $role,
                    'linkedin'  => $linkedin,
                    'bio'       => $bio,
                    'photo'     => '',
                ]);
                $team_id = $wpdb->insert_id;
            }

            // âœ… Handle photo upload
            if (!empty($file_data['team_mem_photo']['name'][$index])) {
                $file = [
                    'name'     => $file_data['team_mem_photo']['name'][$index],
                    'type'     => $file_data['team_mem_photo']['type'][$index],
                    'tmp_name' => $file_data['team_mem_photo']['tmp_name'][$index],
                    'error'    => $file_data['team_mem_photo']['error'][$index],
                    'size'     => $file_data['team_mem_photo']['size'][$index],
                ];

                $upload_dir = wp_upload_dir();
                $custom_dir = $upload_dir['basedir'] . "/agent-docs/{$user_id}/teams/{$team_id}/";
                $custom_url = $upload_dir['baseurl'] . "/agent-docs/{$user_id}/teams/{$team_id}/";

                if (!file_exists($custom_dir)) {
                    wp_mkdir_p($custom_dir);
                }

                $filename  = wp_unique_filename($custom_dir, $file['name']);
                $file_path = $custom_dir . $filename;

                if (move_uploaded_file($file['tmp_name'], $file_path)) {
                    $photo_url = $custom_url . $filename;
                    $wpdb->update($table, ['photo' => $photo_url], ['id' => $team_id]);
                }
            }

            // âœ… Handle delete photo checkbox
            if (!empty($post_data['delete_photo']) && in_array($team_id, $post_data['delete_photo'])) {
                $wpdb->update($table, ['photo' => ''], ['id' => $team_id]);
            }
        }
    }
}

/**
 * Step 5: Save Trust Signals & Social Proof
 */
function agency_save_step5($user_id, $post_data, $file_data) {
    global $wpdb;

    $table = 'agency_user_trust_social';

    // Sanitize text inputs
    $google_review  = sanitize_text_field($post_data['agent_google_review'] ?? '');
    $linkedin_recom = sanitize_text_field($post_data['agent_linkedin_recom'] ?? '');
    $press_media    = sanitize_text_field($post_data['agent_press_media'] ?? '');
    $testimonial    = sanitize_textarea_field($post_data['agent_client_testimonial'] ?? '');
    $gstin          = sanitize_text_field($post_data['gstin'] ?? '');

    // Handle existing record
    $existing = $wpdb->get_row(
        $wpdb->prepare("SELECT * FROM $table WHERE user_id = %d", $user_id)
    );

    // Prepare data to save
    $data = [
        'user_id'        => $user_id,
        'google_review'  => $google_review,
        'linkedin_recom' => $linkedin_recom,
        'press_media'    => $press_media,
        'client_testimonial' => $testimonial,
        'gstin'          => $gstin,
    ];

    // Insert or Update
    if ($existing) {
        $wpdb->update($table, $data, ['user_id' => $user_id]);
    } else {
        $wpdb->insert($table, $data);
    }
}

/**
 * Publish agency data.
 */ 
function agency_save_completion($user_id) {
	global $wpdb;

	$company_name = $wpdb->get_var( 
        $wpdb->prepare(
            "SELECT company_name FROM agency_users WHERE user_id = %d",
            $user_id
        ) 
    );
	$table = 'agency_user_status';
    $company_name = $company_name ?? 'company';
    
    // generate random 4 digit number
    $random_value = wp_rand(1000, 9999);
    
    // final slug
    $slug = sanitize_title($company_name);

	$data = [
		'user_id'      => $user_id,
		'slug'         => $slug,
		'status'       => 1,
		'updated_date' => current_time('mysql'),
	];

	// If record exists â†’ update, else insert
	$exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE user_id = %d", $user_id));

	if ($exists) {
		$wpdb->update($table, $data, ['user_id' => $user_id]);
	} else {
		$data['created_date'] = current_time('mysql');
		$wpdb->insert($table, $data);
	}
}

