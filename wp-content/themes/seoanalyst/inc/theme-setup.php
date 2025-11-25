<?php
/**
 * Theme setup.
 *
 * @package seoanalyst
 */

/**
 * Setup theme support.
 */ 
function seoanalyst_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );
	add_theme_support( 'seoanalyst-logo' );
	add_theme_support( 'automatic-feed-links' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'my-product-theme' ),
		)
	);
	remove_theme_support( 'widgets-block-editor' );
}
add_action( 'after_setup_theme', 'seoanalyst_theme_setup' );