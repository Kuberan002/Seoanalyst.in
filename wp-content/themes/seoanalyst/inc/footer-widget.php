<?php
/**
 * Footer widget registration for SEO Analyst theme.
 */
function seoanalyst_register_footer_widgets() {
	register_sidebar( array(
		'name'          => __( 'Footer Column 1', 'seoanalyst' ),
		'id'            => 'footer-1',
		'description'   => __( 'Left side - logo & description.', 'seoanalyst' ),
		'before_widget' => '<div class="footer-widget footer-col-1">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer Column 2', 'seoanalyst' ),
		'id'            => 'footer-2',
		'description'   => __( 'Middle - platform links.', 'seoanalyst' ),
		'before_widget' => '<div class="footer-widget footer-col-2">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer Column 3', 'seoanalyst' ),
		'id'            => 'footer-3',
		'description'   => __( 'Right - resources links.', 'seoanalyst' ),
		'before_widget' => '<div class="footer-widget footer-col-3">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => __( 'Footer Column 4', 'seoanalyst' ),
		'id'            => 'footer-4',
		'description'   => __( 'Newsletter / subscribe.', 'seoanalyst' ),
		'before_widget' => '<div class="footer-widget footer-col-4">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'seoanalyst_register_footer_widgets' );