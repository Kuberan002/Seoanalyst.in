<?php
// Exit if accessed directly.
if (!defined('ABSPATH')) {
	exit;
}

// Check for session status. This is good practice.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Handles LinkedIn login and user registration using a custom database table.
 * This class should be placed in a plugin file or your theme's functions.php.
 */
class LinkedIn_Login_Integration {

    // IMPORTANT: You should move these credentials to a secure location (e.g., WordPress options)
    // and not hardcode them in a public file.
    private $client_id = '86do2ryoes9cce';
    private $client_secret = 'WPL_AP1.40CX39g3qqkVt1X3.GNiY8A==';
    
    // The redirect URI must match what is in your LinkedIn app settings.
    private $redirect_uri = 'https://seoanalyst.in/join-us/';

    public function __construct() {
        // Add the shortcode to display the login button.
        add_shortcode('linkedin_login_button', [$this, 'render_login_button']);

        // Hook the redirect handler to a safe action like 'init'.
        add_action('init', [$this, 'handle_linkedin_redirect']);
    }

    /**
     * Renders the LinkedIn login button shortcode.
     */
    public function render_login_button() {
        // Generate a unique state for CSRF protection and store it in the session.
        $state = bin2hex(random_bytes(16));
        $_SESSION['linkedin_state'] = $state;

        $params = [
            'response_type' => 'code',
            'client_id' => $this->client_id,
            'redirect_uri' => $this->redirect_uri,
            'state' => $state,
            'scope' => 'openid profile email'
        ];
    
        $url = 'https://www.linkedin.com/oauth/v2/authorization?' . http_build_query($params);
    
        return '<a class="button button-transparent login-linkedin-button" href="' . esc_url($url) . '">
                    <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" alt="Login with LinkedIn">
                    <span>Login with LinkedIn</span>
                </a>';
    }

    /**
     * Handles the redirect from LinkedIn after authorization.
     */
    public function handle_linkedin_redirect() {
        // We only proceed if we have a LinkedIn authorization code and state.
        if (!isset($_GET['code']) || !isset($_GET['state'])) {
            return;
        }

        // --- Step 1: Verify the state to prevent CSRF ---
        // Verify the state parameter against the one stored in the session.
        if (!isset($_SESSION['linkedin_state']) || $_GET['state'] !== $_SESSION['linkedin_state']) {
            error_log('LinkedIn login failed: Invalid or missing state nonce.');
            wp_redirect(add_query_arg('error', 'invalid_login_state', home_url()));
            exit;
        }
    
        // The state has been used, clear it from the session.
        unset($_SESSION['linkedin_state']);

        // --- Step 2: Exchange the authorization code for an access token ---
        $code = sanitize_text_field($_GET['code']);
        $access_token = $this->get_access_token($code);

        if (!$access_token) {
            wp_redirect(add_query_arg('error', 'access_token_failed', home_url()));
            exit;
        }

        // --- Step 3: Fetch the user's profile info ---
        $user_info = $this->get_user_info($access_token);

        if (!$user_info || empty($user_info['emailAddress'])) {
            error_log('LinkedIn login failed: No user info or email received.');
            wp_redirect(add_query_arg('error', 'user_info_failed', home_url()));
            exit;
        }

        // --- Step 4: Login or register the user in the custom database table ---
        $this->login_or_register_user($user_info);
    }
    
    /**
     * Exchanges the authorization code for an access token using wp_remote_post.
     * @param string $code The authorization code received from LinkedIn.
     * @return string|false The access token on success, false on failure.
     */
    private function get_access_token($code) {
        $body_args = [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->redirect_uri,
            'client_id' => $this->client_id,
            'client_secret' => $this->client_secret
        ];
    
        // Use wp_remote_post instead of cURL for WordPress best practices.
        $response = wp_remote_post('https://www.linkedin.com/oauth/v2/accessToken', [
            'body' => $body_args,
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded'
            ]
        ]);

        if (is_wp_error($response)) {
            error_log('LinkedIn Access Token WP Error: ' . $response->get_error_message());
            return false;
        }

        $http_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        $data = json_decode($response_body, true);
    
        if ($http_code !== 200 || isset($data['error'])) {
            $error_description = $data['error_description'] ?? 'No description provided.';
            error_log("LinkedIn API Error (HTTP: {$http_code}): {$error_description}");
            return false;
        }

        return $data['access_token'] ?? false;
    }

    /**
     * Fetches the user's profile and email from the /v2/userinfo endpoint.
     * @param string $access_token The access token for API calls.
     * @return array|false An array of user info on success, false on failure.
     */
    private function get_user_info($access_token) {
        $url = 'https://api.linkedin.com/v2/userinfo';

        $response = wp_remote_get($url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $access_token
            ]
        ]);

        if (is_wp_error($response)) {
            error_log('LinkedIn User Info WP Error: ' . $response->get_error_message());
            return false;
        }

        $user_info_data = json_decode(wp_remote_retrieve_body($response), true);
    
        if (empty($user_info_data['sub'])) {
            error_log('LinkedIn User Info API response missing "sub" (user ID).');
            return false;
        }
    
        return [
            'id'           => $user_info_data['sub'],
            'firstName'    => $user_info_data['given_name'] ?? '',
            'lastName'     => $user_info_data['family_name'] ?? '',
            'emailAddress' => $user_info_data['email'] ?? '',
            'picture'      => $user_info_data['picture'] ?? '' // Added picture field
        ];
    }

    /**
     * Logs in or registers the user in the custom 'seo_user_type' database table.
     * This logic is adapted from the provided Google Sign-in example.
     * @param array $user_info The user data from LinkedIn.
     */
    private function login_or_register_user($user_info) {
        global $wpdb;
        $wpdb->show_errors();
        
        // Sanitize the user data.
        $email = sanitize_email($user_info['emailAddress']);
        $name  = sanitize_text_field($user_info['firstName'] . ' ' . $user_info['lastName']);
        $photo = esc_url_raw($user_info['picture']);
        
        // Check if a user with this email already exists in the custom table.
        $existing = $wpdb->get_var(
            $wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
        );
        
        if (!$existing) {
            // New user, insert a new record.
            $wpdb->insert("seo_user_type", [
                'name'         => $name,
                'email'        => $email,
                'profile_photo'=> $photo,
                'user_types'   => '', // Empty user_types for new users
                'created_date' => current_time('mysql')
            ]);
        
            if ($wpdb->last_error) {
                error_log('LinkedIn login: New user insert failed: ' . $wpdb->last_error);
                wp_die('Failed to create new user record.');
            }
            $user_id = $wpdb->insert_id;
        
            // Save session.
            if (!session_id()) session_start();
            $_SESSION['linkedin_logged_in'] = true;
            $_SESSION['smartloginx_email']  = $email;
            $_SESSION['seo_user_id']        = $user_id;
        
            // Redirect new users Ã¢â€ â€™ type popup
            wp_redirect(home_url('/join-us/?show_type_popup=1'));
            exit;
        
        } else {
            // Existing LinkedIn user â†’ update info
            $wpdb->update(
                "seo_user_type",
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
            $_SESSION['linkedin_logged_in']  = true;
            $_SESSION['smartloginx_email']   = $email;
            $_SESSION['seo_user_id']         = $user_id;
        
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
        
            // 🔑 Redirect logic
            if (in_array('professional', $user_types, true) && in_array('agent', $user_types, true)) {
                // Both roles
                if ($professional_status === 1) {
                    wp_redirect(home_url('/view-professional/'));
                    exit;
                } elseif ($agency_status === 1) {
                    wp_redirect(home_url('/view-agent/'));
                    exit;
                } else {
                    wp_redirect(home_url('/join-us/?show_type_popup=1'));
                    exit;
                }
            } elseif (in_array('professional', $user_types, true)) {
                // Only professional
                if ($professional_status === 1) {
                    wp_redirect(home_url('/view-professional/'));
                    exit;
                } else {
                    wp_redirect(home_url('/join-us/?show_type_popup=1'));
                    exit;
                }
            } elseif (in_array('agent', $user_types, true)) {
                // Only agent
                if ($agency_status === 1) {
                    wp_redirect(home_url('/view-agent/'));
                    exit;
                } else {
                    wp_redirect(home_url('/join-us/?show_type_popup=1'));
                    exit;
                }
            } else {
                // Fallback if user type unknown
                wp_redirect(home_url('/join-us/?show_type_popup=1'));
                exit;
            }

        }

    }

}
new LinkedIn_Login_Integration();