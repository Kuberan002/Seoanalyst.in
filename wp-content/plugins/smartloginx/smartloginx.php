<?php
/**
 * Plugin Name: SmartLoginX
 * Description: Login using Mobile, Google, LinkedIn, or Work Email.
 * Version: 1.0.0
 * Author: Siva
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SMARTLOGINX_CSS_JS_VERSION', time() );

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Include the Google signup class from plugin folder

require_once plugin_dir_path( __FILE__ ) . 'forms/templates/popups/user-type.php';
require_once plugin_dir_path( __FILE__ ) . 'forms/templates/popups/thank-you.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/google-signup.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/linkedin-signup.php';
require_once plugin_dir_path( __FILE__ ) . 'forms/form.php';
require_once plugin_dir_path( __FILE__ ) . 'forms/shortcode-generate.php';
require_once plugin_dir_path( __FILE__ ) . 'forms/agency-form.php';
require_once plugin_dir_path( __FILE__ ) . 'forms/inc/agency-api.php';
require_once plugin_dir_path( __FILE__ ) . 'forms/inc/professional-api.php';

add_action( 'template_redirect', function () {
	if ( is_page( 'join-us' ) || is_page( 'sign-in' ) ) {
		$google = new SmartLoginX_Google_Login();
		$google->maybe_handle_google_callback();
		
		new LinkedIn_Login_Integration();
	}
});

function seoanalyst_enqueue_select2() {
    wp_enqueue_style( 'select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css' );
    wp_enqueue_script( 'select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', array('jquery'), null, true );

}
add_action( 'wp_enqueue_scripts', 'seoanalyst_enqueue_select2' );

/**
 * Enqueue styles and scripts for the plugin.
 */
function smartloginx_enqueue_scripts() {
    global $template;
    wp_enqueue_style( 'smartloginx-style', plugin_dir_url( __FILE__ ) . 'assets/css/registration-style.css', [], SMARTLOGINX_CSS_JS_VERSION );
      // Tagify CSS from CDN
    wp_enqueue_style( 'smartloginx-tagify-style', 'https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css', [], SMARTLOGINX_CSS_JS_VERSION );

    wp_enqueue_script( 'jquery' );
  // Tagify JS from CDN
    wp_enqueue_script(
        'smartloginx-tagify-script',
        'https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.min.js',
        [ 'jquery' ],
        SMARTLOGINX_CSS_JS_VERSION,
        true
    );
    // Make sure select2 is loaded BEFORE this script
    wp_enqueue_script(
        'smartloginx-script',
        plugin_dir_url( __FILE__ ) . 'assets/js/registration-script.js',
        [ 'jquery', 'select2-js' ], 
        SMARTLOGINX_CSS_JS_VERSION,
        true
    );

    wp_enqueue_style( 'smartloginx-agency-registation', plugin_dir_url( __FILE__ ) . 'assets/css/agency-registation.css', [], SMARTLOGINX_CSS_JS_VERSION );
    wp_enqueue_script( 'smartloginx-agency-script', plugin_dir_url( __FILE__ ) . 'assets/js/agency-script.js', [ 'jquery' ], SMARTLOGINX_CSS_JS_VERSION, true );
    wp_localize_script( 'smartloginx-agency-script', 'smartLoginXAgencyData', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce('agency_form_nonce'),
    ] );

    wp_localize_script( 'smartloginx-script', 'smartLoginXData', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
    ]);

    wp_localize_script( 'smartloginx-script', 'smartlogincities', [
        'cities_json' => plugin_dir_url(__FILE__) . 'forms/india-cities.json',
    ]);
}
add_action( 'wp_enqueue_scripts', 'smartloginx_enqueue_scripts' );


function smartloginx_login_enqueue_scripts() {
	wp_enqueue_script( 'smartloginx-login', plugin_dir_url( __FILE__ ) . 'assets/js/login.js', array( 'jquery' ), time(), true );
	wp_localize_script(
		'smartloginx-login',
		'smartloginx_login_obj',
		array(
			'ajax_url'     => admin_url( 'admin-ajax.php' ),
			'redirect_url' => site_url( '/user-dashboard/' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'smartloginx_login_enqueue_scripts' );


function render_tools_platforms($tools_platforms = []) {
    if (empty($tools_platforms)) return '';

    // Mapping platforms to icons.
    $icons = [
		'Ahrefs' => plugin_dir_url(__FILE__) . 'assets/images/skills/Ahrefs.png',
		'SEMrush' => plugin_dir_url(__FILE__) . 'assets/images/skills/SEMrush.png',
		'GSC' => plugin_dir_url(__FILE__) . 'assets/images/skills/gcs.png',
		'GA4' => plugin_dir_url(__FILE__) . 'assets/images/skills/ga4.png',
		'Screaming Frog' => plugin_dir_url(__FILE__) . 'assets/images/skills/Screaming-Frog.png',
		'Surfer SEO' => plugin_dir_url(__FILE__) . 'assets/images/skills/Surfer-SEO.png',
		'Clearscope' => plugin_dir_url(__FILE__) . 'assets/images/skills/Clearscope.png',
		'WordPress' => plugin_dir_url(__FILE__) . 'assets/images/skills/wp.png',
    ];

    $html = '<div class="tools-platforms">';

    foreach ($tools_platforms as $platform) {
        $platform = trim($platform);
        $icon_url = isset($icons[$platform]) ? esc_url($icons[$platform]) : '';
        $html .= '<div class="skils-item">';

        if ($icon_url) {
            $html .= '<img src="' . $icon_url . '" alt="' . esc_attr($platform) . '">';
        }

        $html .= '<span>' . esc_html($platform) . '</span>';
        $html .= '</div>';
    }

    $html .= '</div>';
    return $html;
}

