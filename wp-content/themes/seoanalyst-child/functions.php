<?php
/**
 * Enqueue styles for child theme
 */


require_once get_stylesheet_directory() . '/inc/post-metabox.php';
require_once get_stylesheet_directory() . '/inc/category-metabox.php';
require_once get_stylesheet_directory() . '/inc/custom-post.php';


define( 'SEOANALYST_CHILD_CSS_JS_VERSION', '1.0.1' );
function seoanalyst_child_enqueue_styles() {
	wp_enqueue_style(
		'seoanalyst-parent',
		get_template_directory_uri() . '/style.css'
	);

	wp_enqueue_style(
		'seoanalyst-child',
		get_stylesheet_uri(),
		array( 'seoanalyst-parent' ),
		SEOANALYST_CHILD_CSS_JS_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'seoanalyst_child_enqueue_styles' );
// Enqueue plugin CSS
function seoevents_enqueue_assets() {
    wp_enqueue_style(
        'seolayout-style',
        get_stylesheet_directory_uri() . '/assets/css/layout.css', // Child theme root
        array(),
        time(),
        'all'
    );
    wp_enqueue_style(
        'seovariables-style',
        get_stylesheet_directory_uri() . '/assets/css/variable.css', // Child theme root
        array(),
        '1.0',
        'all'
    );
    wp_enqueue_style(
        'custom-style',
        get_stylesheet_directory_uri() . '/assets/css/custom.css', // Child theme root
        array(),
        time(),
        'all'
    );
}
add_action('wp_enqueue_scripts', 'seoevents_enqueue_assets');


// Add noindex to News Author taxonomy pages
function nm_noindex_news_author() {
    if ( is_tax('news_author') ) {
        echo '<meta name="robots" content="noindex, follow" />' . "\n";
    }
}
add_action('wp_head', 'nm_noindex_news_author');


function isMobile() {
    return preg_match(
        '/(android|iphone|ipad|ipod|blackberry|windows phone|opera mini|mobile)/i',
        $_SERVER['HTTP_USER_AGENT']
    );
}


/**
 * Filter Rank Math's robots meta tag. The blanket noindex rules for Posts and Categories
 * have been removed to ensure City Pages (and all other content) are not accidentally noindexed.
 * All general content will now rely on Rank Math's default/page-level settings (index).
 *
 * @param array $robots The current array of robots directives.
 * @return array The modified array of robots directives.
 */
function add_noindex_via_rank_math( $robots ) {
    // Blanket noindex for single posts (of 'post' type) and category archives has been removed.
    // This allows city pages and all other main content to be indexed based on Rank Math's default settings.
    
    // The specific rule for 'cities' taxonomy archive has also been removed 
    // to prevent conflicts if city pages are custom post types instead of taxonomy archives.

    return $robots;
}
add_filter( 'rank_math/frontend/robots', 'add_noindex_via_rank_math' );


/*
// Remove /category/ base ONLY for taxonomy = category
add_filter('category_link', function ($termlink, $term_id) {
    $term = get_term($term_id, 'category');
    if (!is_wp_error($term) && isset($term->slug)) {
        $termlink = home_url('/' . $term->slug . '/');
    }
    return $termlink;
}, 10, 2);

// Adjust WordPress rewrite rules for categories only
add_action('init', function () {
    global $wp_rewrite;
    $wp_rewrite->use_verbose_page_rules = true;
    $wp_rewrite->extra_permastructs['category']['struct'] = '%category%';
}, 99);

// Redirect old /category/ URLs to the new clean ones
add_action('template_redirect', function () {
    if (strpos($_SERVER['REQUEST_URI'], '/category/') !== false) {
        $new_url = str_replace('/category/', '/', $_SERVER['REQUEST_URI']);
        wp_redirect(home_url($new_url), 301);
        exit;
    }
});
*/
/*
add_filter('category_link', function ($termlink, $term_id) {
    $term = get_term($term_id, 'category');
    if (!is_wp_error($term) && isset($term->slug)) {
        $termlink = home_url('/' . $term->slug . '/');
    }
    return $termlink;
}, 10, 2);

*/// Load custom category metabox fields
// require_once get_template_directory() . '/category-metabox.php';

add_filter( 'rank_math/frontend/robots', function( $robots ) {
    if ( is_singular( 'faq' ) ) {
        $terms = wp_get_post_terms( get_the_ID(), 'faq_city' );

        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
            $robots['index']  = 'noindex';
            $robots['follow'] = 'nofollow';
        }
    }
    return $robots;
});


// === AJAX form submit handler ===
add_action('wp_ajax_submit_category_form', 'submit_category_form_callback');
add_action('wp_ajax_nopriv_submit_category_form', 'submit_category_form_callback');

function submit_category_form_callback() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'category_submits';

    // Sanitize inputs
    $name         = sanitize_text_field($_POST['full_name']);
    $email        = sanitize_email($_POST['email']);
    $agency_name  = sanitize_text_field($_POST['agency_name']);
    $phone        = sanitize_text_field($_POST['phone']);
    $description  = "Agency: " . $agency_name;
    $submitted_at = current_time('mysql');

    // Insert into DB
    $inserted = $wpdb->insert(
        $table_name,
        [
            'name'         => $name,
            'email'        => $email,
            'phone'        => $phone,
            'description'  => $description,
            'submitted_at' => $submitted_at
        ],
        ['%s', '%s', '%s', '%s', '%s']
    );

    if ( $inserted ) {
        wp_send_json_success('Your details have been submitted successfully!');
    } else {
        wp_send_json_error('There was an error submitting your details. Please try again.');
    }

    wp_die();
}