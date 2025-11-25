<?php
/**
 * Plugin Name: SEO Generic Module
 * Description: A generic SEO module for WordPress that includes a hero section block.
 * Version: 1.0.0
 * Author: Siva
 * License: GPL2
 * Text Domain: seo-generic-module
 */

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path( __FILE__ ) . 'admin/setting-page.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/why-choose.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/slot-module-setting.php';
require_once plugin_dir_path( __FILE__ ) . 'frontend/render-hero.php';
require_once plugin_dir_path( __FILE__ ) . 'frontend/render-why-choose.php';
require_once plugin_dir_path( __FILE__ ) . 'frontend/render-slot-module.php';

/**
 * Enqueue styles and scripts for the frontend.
 */
function seo_generic_module_enqueue_scripts() {
	// if not home page.
	if ( ! is_home() && ! is_front_page() ) {
		return;
	}

	wp_enqueue_style(
		'seo-generic-module-style',
		plugin_dir_url( __FILE__ ) . 'css/hero-style.css',
		array(),
		'1.0.0'
	);
	wp_enqueue_style(
		'seo-why-choose-us-style',
		plugin_dir_url( __FILE__ ) . 'css/why-choose-us.css',
		array(),
		'1.0.0'
	);
	wp_enqueue_style(
		'seo-slot-module-style',
		plugin_dir_url( __FILE__ ) . 'css/slot-module.css',
		array(),
		'1.0.0'
	);
}
add_action('wp_enqueue_scripts', 'seo_generic_module_enqueue_scripts');
