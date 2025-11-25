<?php
class SmartLoginX_Google_Login {

	private $client_id = '178245195294-j20gmstkvq2jga3oao3vh9gn28it59ah.apps.googleusercontent.com';
	private $client_secret = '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';
	private $redirect_uri = 'https://seoanalyst.in/join-us/';

	public function __construct() {
		add_shortcode('google_login_button', [$this, 'render_login_button']);
		add_action('template_redirect', [$this, 'maybe_handle_google_callback']);
		add_action('wp_footer', [$this, 'show_user_type_popup_script']);
	}

	public function render_login_button() {
		$auth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
			'client_id' => $this->client_id,
			'redirect_uri' => $this->redirect_uri,
			'response_type' => 'code',
			'scope' => 'email profile',
			'access_type' => 'offline',
			'include_granted_scopes' => 'true',
			'prompt' => 'select_account'
		]);

		return '
		<a href="' . esc_url($auth_url) . '" class="button button-transparent" aria-label="Login to SEO Analyst Portal">
			<img 
				src="' . esc_url(plugin_dir_url(dirname(__FILE__)) . 'assets/images/login/google-logo.png') . '"
				alt="google-logo"
				loading="lazy"
				width="120"
			/>
			<span>Sign up with Google</span>
		</a>';
	}

	public function maybe_handle_google_callback() {
		if ( isset($_GET['code'])) {
			$this->handle_google_callback();
		}
	}

	private function handle_google_callback() {
		global $wpdb;
		$wpdb->show_errors();

		if (isset($_GET['error'])) {
			wp_redirect(home_url('/join-us/?error=google_auth_failed'));
			exit;
		}

		$response = wp_remote_post('https://oauth2.googleapis.com/token', [
			'body' => [
				'code'          => $_GET['code'],
				'client_id'     => $this->client_id,
				'client_secret' => $this->client_secret,
				'redirect_uri'  => $this->redirect_uri,
				'grant_type'    => 'authorization_code'
			]
		]);

		$body = json_decode(wp_remote_retrieve_body($response), true);

		if (empty($body['access_token'])) {
			wp_redirect(home_url('/join-us/?error=access_token_missing'));
			exit;
		}

		$user_info = wp_remote_get('https://www.googleapis.com/oauth2/v1/userinfo?access_token=' . $body['access_token']);
		$google_user = json_decode(wp_remote_retrieve_body($user_info), true);

		if (empty($google_user['email'])) {
			wp_redirect(home_url('/join-us/?error=email_not_found'));
			exit;
		}

		$email = sanitize_email($google_user['email']);
		$name  = sanitize_text_field($google_user['name'] ?? '');
		$photo = esc_url_raw($google_user['picture'] ?? '');

		$existing = $wpdb->get_var(
			$wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
		);

		if ( ! $existing ) {
        	// New user â†’ signup flow
        	$wpdb->insert('seo_user_type', [
        		'name'         => $name,
        		'email'        => $email,
        		'profile_photo'=> $photo,
        		'user_types'   => '',
        		'created_date' => current_time('mysql')
        	]);
        
        	if ($wpdb->last_error) {
        		wp_die('Insert failed: ' . $wpdb->last_error);
        	}
        	$user_id = $wpdb->insert_id;
        
        	// Save session
        	if (!session_id()) session_start();
        	$_SESSION['google_logged_in']  = true;
        	$_SESSION['google_email']      = $email;
        	$_SESSION['smartloginx_email'] = $email;
        	$_SESSION['seo_user_id']       = $user_id;
        
        	// Redirect to type popup (signup step)
        	wp_redirect(home_url('/join-us/?show_type_popup=1'));
        	exit;
        
		} else {
            // Existing user → update info
            $wpdb->update(
                'seo_user_type',
                [
                    'name'          => $name,
                    'profile_photo' => $photo,
                    'updated_date'  => current_time('mysql')
                ],
                ['id' => $existing]
            );
        
            $user_id = $existing;
        
            // Save session
            if (!session_id()) session_start();
            $_SESSION['google_logged_in']  = true;
            $_SESSION['google_email']      = $email;
            $_SESSION['smartloginx_email'] = $email;
            $_SESSION['seo_user_id']       = $user_id;
        
            // Get user_types (JSON array)
            $user_types_json = $wpdb->get_var(
                $wpdb->prepare("SELECT user_types FROM seo_user_type WHERE id = %d", $user_id)
            );
        
            $user_types = json_decode($user_types_json, true);
            if (!is_array($user_types)) {
                $user_types = [];
            }
        
            // Get statuses
            $professional_status = intval($wpdb->get_var(
                $wpdb->prepare("SELECT status FROM professional_users_status WHERE user_id = %d", $user_id)
            ));
        
            $agency_status = intval($wpdb->get_var(
                $wpdb->prepare("SELECT status FROM agency_user_status WHERE user_id = %d", $user_id)
            ));
        
        if (in_array('professional', $user_types, true) && in_array('agent', $user_types, true)) {
            // User has both roles
            if ($professional_status === 1) {
                wp_redirect(home_url('/'));
                exit;
            } elseif ($agency_status === 1) {
                wp_redirect(home_url('/'));
                exit;
            } else {
                wp_redirect(home_url('/join-us/?show_type_popup=1'));
                exit;
            }
        } elseif (in_array('professional', $user_types, true)) {
            // Only professional signup
            if ($professional_status === 1) {
                wp_redirect(home_url('/'));
                exit;
            } else {
                wp_redirect(home_url('/join-us/?show_type_popup=1'));
                exit;
            }
        } elseif (in_array('agent', $user_types, true)) {
            // Only agent signup
            if ($agency_status === 1) {
                wp_redirect(home_url('/'));
                exit;
            } else {
                wp_redirect(home_url('/join-us/?show_type_popup=1'));
                exit;
            }
        } else {
            // Fallback for unknown user type
            wp_redirect(home_url('/join-us/?show_type_popup=1'));
            exit;
        }
        }


	}

	public function show_user_type_popup_script() {
		if (isset($_GET['show_type_popup']) && $_GET['show_type_popup'] == 1) {
			?>
			<script>
			document.addEventListener("DOMContentLoaded", function() {
				var popup = document.getElementById("user-type-popup");
				if (popup) {
					popup.style.display = "flex";
				}
			});
			</script>
			<?php
		}
	}
}
