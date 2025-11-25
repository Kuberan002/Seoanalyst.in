<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

require_once plugin_dir_path(__FILE__) . 'templates/manual-signup.php';
require_once plugin_dir_path(__FILE__) . 'templates/manual-login.php';

// Helper function to load templates safely
function load_profile_template($template_name) {
	$template_path = plugin_dir_path(__FILE__) . 'form/templates/' . $template_name;

	if (file_exists($template_path)) {
		ob_start();
		include $template_path;
		return ob_get_clean();
	} else {
		return '<p>Template not found: ' . esc_html($template_name) . '</p>';
	}
}

// Shortcode for About
function prof_about_shortcode() {
	return load_profile_template('prof-about.php');
}
add_shortcode('prof_about', 'prof_about_shortcode');

// Shortcode for Expertise
function prof_expertise_shortcode() {
	return load_profile_template('prof-expertise.php');
}
add_shortcode('prof_expertise', 'prof_expertise_shortcode');

// Shortcode for Work Type
function prof_worktype_shortcode() {
	return load_profile_template('prof-worktype.php');
}
add_shortcode('prof_worktype', 'prof_worktype_shortcode');



// Shortcode for About
function agency_about_shortcode() {
	return load_profile_template('agent-about.php');
}
add_shortcode('agency_about_shortcode', 'agency_about_shortcode');