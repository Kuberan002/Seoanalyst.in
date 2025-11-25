<?php
/**
 * Theme functions and definitions
 *
 * @package seoanalyst
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');
define( 'SEOANALYST_CSS_JS_VERSION', time() );

// Require theme setup.
require_once get_template_directory() . '/inc/theme-setup.php';
require_once get_template_directory() . '/inc/footer-widget.php';
require_once get_template_directory() . '/inc/seo-sitemap.php';

add_filter( 'show_admin_bar', '__return_false' );
/**
 * Add support for custom pages.
 */
add_action( 'init', function() {
    add_post_type_support( 'page', 'page-attributes' );
	add_post_type_support( 'page', 'excerpt' );
	add_post_type_support( 'page', 'thumbnail' );
	add_post_type_support( 'page', 'custom-fields' );
	add_post_type_support( 'page', 'title-tag' );
	add_post_type_support( 'page', 'editor-style' );
	add_post_type_support( 'page', 'wp-block-styles' );
	add_post_type_support( 'page', 'revisions' );
	add_post_type_support( 'page', 'author' );
	add_post_type_support( 'page', 'comments' );
	add_post_type_support( 'page', 'post-formats' );
	add_post_type_support( 'page', 'page-templates' );
	add_post_type_support( 'page', 'wp-blocks' );
	add_post_type_support( 'page', 'wp-block-styles' );
} );

/**
 * Enqueue scripts and styles.
 */ 
function seoanalyst_enqueue_assets() {
	// if login page, do not enqueue styles and scripts.
	if ( is_page_template( 'template-login.php' ) || is_page_template( 'template-404.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'seoanalyst-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array(),
	    SEOANALYST_CSS_JS_VERSION
	);
	wp_enqueue_style(
		'seoanalyst-main-style',
		get_template_directory_uri() . '/style.css',
		array(),
	    SEOANALYST_CSS_JS_VERSION
	);
    
    wp_enqueue_style(
        'header-css',
        get_template_directory_uri() . '/assets/css/header.css',
        array(),
        time()
    );
    
    wp_enqueue_style(
        'footer-css',
        get_template_directory_uri() . '/assets/css/footer.css',
        array(),
        time()
    );

	wp_enqueue_script(
		'seoanalyst-main-js',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		SEOANALYST_CSS_JS_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'seoanalyst_enqueue_assets' );

/**
 * Output CSS :root variables in the head.
 */
function seoanalyst_root_variable() {
	echo "
	<style>
		:root {
			--primary-color: #F17216;
			--secondary-color: #F79444;
			--blue-color: #1F2E9A;
			--color: #747582;
			--space-xs: 10px;
			--space-xxs: 16px;
			--space-md: 28px;
			--space-lg: 48px;
			--space-xl: 60px;
			--space-xxl: 80px;
			--space-xxxl: 100px;
			--space-xxxxl: 120px;
		}
	</style>
	";
}
add_action( 'wp_head', 'seoanalyst_root_variable' );

add_action( 'init', function() {
    if ( isset($_GET['action']) && $_GET['action'] === 'seoanalyst_logout' ) {
        seoanalyst_logout();
    }
});

add_action('template_redirect', function () {
    global $wpdb;

    // Ensure session
    if (!session_id()) {
        session_start();
    }

    $email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

    // Restricted pages mapping
    $professional_pages = ['view-professional', 'edit-professional'];
    $agency_pages       = ['view-agent', 'edit-agent'];

    // If no email in session → block all restricted pages
    if (empty($email)) {
        if (is_page(array_merge($professional_pages, $agency_pages))) {
            wp_redirect(home_url());
            exit;
        }
        return;
    }
$user_id = prof_get_user_id_from_session();
    // ✅ Professional pages check
    if (is_page($professional_pages)) {
     
        $status = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT status FROM professional_users_status WHERE user_id = %s",
                $user_id
            )
        );

        if ($status != 1) {
            wp_redirect(home_url());
            exit;
        }
    }

    // ✅ Agency pages check
    if (is_page($agency_pages)) {
        $status = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT status FROM agency_user_status WHERE user_id = %s",
                $user_id
            )
        );
        if ($status != 1) {
            wp_redirect(home_url());
            exit;
        }
    }
});


/**
 * Determine if user is agency/professional and active.
 *
 * @param string $email
 * @return string "agency", "professional", "inactive", "none"
 */
function smartloginx_get_user_type($email) {
    global $wpdb;

    // Agency check
    $agency_status = $wpdb->get_var(
        $wpdb->prepare("SELECT status FROM agency_user_status WHERE email = %s LIMIT 1", $email)
    );
    if ($agency_status) {
        return (strtolower($agency_status) === 'active') ? 'agency' : 'inactive';
    }

    // Professional check
    $pro_status = $wpdb->get_var(
        $wpdb->prepare("SELECT status FROM professional_users_status WHERE email = %s LIMIT 1", $email)
    );
    if ($pro_status) {
        return (strtolower($pro_status) === 'active') ? 'professional' : 'inactive';
    }

    return 'none';
}


function seoanalyst_logout() {
    if ( ! session_id() ) {
        session_start();
    }

    if ( isset($_SESSION['smartloginx_email']) ) {
        unset($_SESSION['smartloginx_email']);
    }

    session_destroy();
    wp_redirect( home_url('/') );
    exit;
}

// Register custom rewrite for agency profile
function seo_register_agency_slug() {
    add_rewrite_rule(
        '^agencies/([^/]+)/?$',
        'index.php?agency_slug=$matches[1]',
        'top'
    );
}
add_action('init', 'seo_register_agency_slug');

function seo_add_agency_query_var($vars) {
    $vars[] = 'agency_slug';
    return $vars;
}
add_filter('query_vars', 'seo_add_agency_query_var');

function seo_agency_template($template) {
    $agency_slug = get_query_var('agency_slug');
    if ($agency_slug) {
        $new_template = locate_template('single-agencies.php');
        if ($new_template) return $new_template;
    }
    return $template;
}
add_filter('template_include', 'seo_agency_template');

function seo_register_professional_slug() {
    add_rewrite_rule(
        '^professionals/([^/]+)/?$',
        'index.php?professional_slug=$matches[1]',
        'top'
    );
}
add_action('init', 'seo_register_professional_slug');

function seo_add_professional_query_var($vars) {
    $vars[] = 'professional_slug';
    return $vars;
}
add_filter('query_vars', 'seo_add_professional_query_var');

// Load template for professional
function seo_professional_template($template) {
    $professional_slug = get_query_var('professional_slug');
    if ($professional_slug) {
        $new_template = locate_template('single-professionals.php');
        if ($new_template) return $new_template;
    }
    return $template;
}
add_filter('template_include', 'seo_professional_template');

/**
 * Check if logged-in user (via session) is active in either agency or professional tables.
 *
 * @return bool True if active, false otherwise
 */
function smartloginx_is_user_active() {
    global $wpdb;

    // Ensure session started
    if (!session_id()) {
        session_start();
    }

    $email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

    if (empty($email)) {
        return false;
    }

    // Check agency table
    $agency_status = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT status FROM agency_user_status WHERE email = %s LIMIT 1",
            $email
        )
    );

    if ($agency_status && strtolower($agency_status) === 'active') {
        return true;
    }

    // Check professional table
    $pro_status = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT status FROM professional_users_status WHERE email = %s LIMIT 1",
            $email
        )
    );

    if ($pro_status && strtolower($pro_status) === 'active') {
        return true;
    }

    return false;
}

function prof_get_user_id_from_session() {
    global $wpdb;

    if (!session_id()) {
        session_start();
    }

    $email = $_SESSION['smartloginx_email'] ?? '';

    if (empty($email)) {
        return 0;
    }

    return (int) $wpdb->get_var(
        $wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
    );
}

function smartloginx_mail_from( $email ) {
    return 'no-reply@seoanalyst.in'; // replace with the email you want
}
add_filter( 'wp_mail_from', 'smartloginx_mail_from' );

// Change the default sender name
function smartloginx_mail_from_name( $name ) {
    return 'SEOAnalyst.in'; // replace with your brand name
}
add_filter( 'wp_mail_from_name', 'smartloginx_mail_from_name' );


add_action('template_redirect', function() {
    global $wpdb;

    // Check for user_type in URL
    if (!isset($_GET['user_type'])) {
        return;
    }

    $user_type = sanitize_text_field($_GET['user_type']);
    if (!in_array($user_type, ['professional', 'agent'], true)) {
        return; // invalid type
    }


    $user_id = prof_get_user_id_from_session();
    $table   = 'seo_user_type';

    // Fetch existing entry
    $existing = $wpdb->get_var($wpdb->prepare(
        "SELECT user_types FROM $table WHERE id = %d",
        $user_id
    ));

    // Convert to array
    $types = [];
    if ($existing) {
        $types = json_decode($existing, true);
        if (!is_array($types)) {
            $types = [];
        }
    }

    // Add or replace
    if (!in_array($user_type, $types, true)) {
        $types[] = $user_type;
    }

    // Save back as JSON
    $types_json = wp_json_encode(array_values($types));

    if ($existing) {
        $wpdb->update(
            $table,
            ['user_types' => $types_json],
            ['id' => $user_id],
            ['%s'],
            ['%d']
        );
    } else {
        $wpdb->insert(
            $table,
            [
                'id'   => $user_id,
                'user_types' => $types_json
            ],
            ['%d', '%s']
        );
    }
});
// Custom meta title for News archive
add_filter( 'rank_math/frontend/title', function( $title ) {
    if ( is_post_type_archive( 'news' ) ) {
        return 'AI SEO News Hub – Weekly Updates on Search Trends 2025 | SEOAnalyst.in';
    }
    return $title;
});

// Custom meta description for News archive
add_filter( 'rank_math/frontend/description', function( $description ) {
    if ( is_post_type_archive( 'news' ) ) {
        return ' Stay ahead with SEOAnalyst.in’s weekly SEO & AI news. Covering Google updates, algorithm changes, AI search trends, workflows, tools, and expert insights for 2025.';
    }
    return $description;
});




// Custom meta title for News archive
add_filter( 'rank_math/frontend/title', function( $title ) {
    if ( is_post_type_archive( 'faq' ) ) {
        return 'SEO FAQs 2026: Expert Answers to Common SEO Questions | SEOAnalyst.in';
    }
    return $title;
});

// Custom meta description for News archive
add_filter( 'rank_math/frontend/description', function( $description ) {
    if ( is_post_type_archive( 'faq' ) ) {
        return 'Get expert answers to the most common SEO questions. Learn how to fix duplicate content, write SEO-friendly content, and apply strategies that work in 2025.';
    }
    return $description;
});

// Filter to replace **text:** with <b>text</b> in post content
add_filter('the_content', function($content) {
    // Regular expression to match **text:**
        $pattern = '/\*\*(.*?):\*\*/';
    
    // Replace with <b>text</b>
    $replacement = '<b>$1</b>';
    
    return preg_replace($pattern, $replacement, $content);
});




/**
 * Remove "category" base safely — without breaking custom taxonomies.
 */
function seoanalyst_remove_category_base() {
    global $wp_rewrite;

    if ( isset( $wp_rewrite->extra_permastructs['category'] ) ) {
        $wp_rewrite->extra_permastructs['category']['struct'] = '%category%';
    }

    add_filter( 'category_rewrite_rules', 'seoanalyst_fix_category_rewrites' );
}
add_action( 'init', 'seoanalyst_remove_category_base', 11 );

/**
 * Adjust category rewrite rules only for post categories.
 */
function seoanalyst_fix_category_rewrites( $rules ) {
    $new_rules = array();
    $categories = get_categories( array( 'hide_empty' => false ) );

    foreach ( $categories as $category ) {
        $slug = $category->slug;
        $cat_id = $category->term_id;

        $new_rules[$slug . '/?$'] = 'index.php?category_name=' . $slug;
    }

    return $new_rules;
}

/**
 * Redirect old /category/ URLs to new structure.
 */
function seoanalyst_redirect_old_category_urls() {
    if ( is_category() && strpos( $_SERVER['REQUEST_URI'], '/category/' ) !== false ) {
        $new_uri = str_replace( '/category/', '/', $_SERVER['REQUEST_URI'] );
        wp_redirect( home_url( $new_uri ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'seoanalyst_redirect_old_category_urls' );

add_filter( 'rank_math/frontend/description', function( $description ) {
    if ( is_category() ) {
        $category = get_queried_object();
        $category_title = $category->name;

        if ( preg_match( '/in\s+([A-Za-z\s]+)\s+(\d{4})/i', $category_title, $matches ) ) {
            $city_name = trim( $matches[1] );
            $year = trim( $matches[2] );
        } else {
            $city_name = $category_title;
            $year = date( 'Y' );
        }

        return "Find the best SEO companies in {$city_name} ({$year}). Explore pricing, reviews, and client success stories from {$city_name}’s most trusted digital marketing experts.";
    }

    return $description;
});

add_filter( 'rank_math/frontend/canonical', function( $canonical ) {
    if ( is_category() ) {
        $category = get_queried_object();
        $term_link = get_term_link( (int) $category->term_id, $category->taxonomy );

        if ( ! is_wp_error( $term_link ) ) {
            return $term_link; // Use actual category permalink
        }
    }

    return $canonical;
});



// ==============================================
// 🔹 Common Helper: Get Slug from URL
// ==============================================
function seoanalyst_get_users_slug() {
	$path  = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
	$path  = rtrim( $path, '/' );
	$parts = explode( '/', $path );

	return urldecode( end( $parts ) );
}


/**
 * Get professional data by slug, with caching to avoid duplicate queries.
 *
 * @return array|null
 */
function seoanalyst_get_professional_data() {
	static $cached_professional_data = null;

	if ( null !== $cached_professional_data ) {
		return $cached_professional_data;
	}

	if ( strpos( $_SERVER['REQUEST_URI'], '/professional/' ) === false ) {
		return null;
	}

	global $wpdb;

	$slug = seoanalyst_get_users_slug();
	if ( empty( $slug ) ) {
		return null;
	}

	$status_row = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM professional_users_status WHERE slug = %s AND status = 1 LIMIT 1",
			$slug
		),
		ARRAY_A
	);

	if ( empty( $status_row ) ) {
		return null;
	}

	$user_id = intval( $status_row['user_id'] );

	$professional = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM professional_users WHERE user_id = %d",
			$user_id
		),
		ARRAY_A
	);

	$seo_user = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM seo_user_type WHERE id = %d",
			$user_id
		),
		ARRAY_A
	);

	$worktype = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT designation FROM professional_worktype WHERE user_id = %d",
			$user_id
		)
	);

	$skills = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT specializations, years_of_exp FROM professional_users_skills WHERE user_id = %d",
			$user_id
		),
		ARRAY_A
	);

	if ( empty( $seo_user ) || empty( $professional ) ) {
		return null;
	}

	$cached_professional_data = array(
		'name'           => $seo_user['name'] ?? '',
		'job_title'      => ! empty( $worktype ) ? $worktype : 'SEO Expert',
		'city'           => $professional['city'] ?? '',
		'specialization' => $skills['specializations'] ?? 'Digital Marketing',
		'experience'     => $skills['years_of_exp'] ?? '3',
	);

	return $cached_professional_data;
}

/**
 * Rank Math Title Override for Professionals
 */
add_filter(
	'rank_math/frontend/title',
	function ( $title ) {
		$professional = seoanalyst_get_professional_data();

		if ( ! empty( $professional ) ) {
			return sprintf(
				'Meet %1$s - %2$s in %3$s | Explore Profile',
				$professional['name'],
				$professional['job_title'],
				$professional['city']
			);
		}

		return $title;
	}
);

/**
 * Rank Math Description Override for Professionals
 */
add_filter(
	'rank_math/frontend/description',
	function ( $description ) {
		$professional = seoanalyst_get_professional_data();

		if ( ! empty( $professional ) ) {
			return sprintf(
				'Meet %1$s, a %2$s in %3$s. Explore profile for %4$s/%5$s years expertise. Create your profile free today.',
				$professional['name'],
				$professional['job_title'],
				$professional['city'],
				$professional['specialization'],
				$professional['experience']
			);
		}

		return $description;
	}
);

add_filter(
	'rank_math/frontend/canonical',
	function ( $canonical ) {
		if ( strpos( $_SERVER['REQUEST_URI'], '/professional/' ) !== false ) {
			return home_url( $_SERVER['REQUEST_URI'] );
		}

		return $canonical;
	}
);

/**
 * Get agency data by slug, with caching to avoid duplicate queries.
 *
 * @return array|null
 */
function seoanalyst_get_agency_data() {
	static $cached_agency_data = null; // Prevent duplicate queries per request.

	// If already fetched once, return from cache.
	if ( null !== $cached_agency_data ) {
		return $cached_agency_data;
	}

	// Only for agency URLs.
	if ( strpos( $_SERVER['REQUEST_URI'], '/agency/' ) === false ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		return null;
	}

	global $wpdb;

	// Get slug safely.
	$slug = seoanalyst_get_users_slug();
	if ( empty( $slug ) ) {
		return null;
	}

	// Get status row.
	$status_row = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM agency_user_status WHERE slug = %s AND status = 1 LIMIT 1",
			$slug
		),
		ARRAY_A
	);

	if ( empty( $status_row ) ) {
		return null;
	}

	$user_id = intval( $status_row['user_id'] );

	// Get agency data.
	$agency = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM agency_users WHERE user_id = %d",
			$user_id
		),
		ARRAY_A
	);

	if ( empty( $agency ) ) {
		return null;
	}

	// Process services field.
	$services = $agency['services'] ?? '';
	if ( ! empty( $services ) && is_serialized( $services ) ) {
		$services_array = maybe_unserialize( $services );
		if ( is_array( $services_array ) ) {
			$services = implode( ', ', $services_array );
		}
	}

	// Prepare structured array.
	$cached_agency_data = array(
		'name'     => $agency['company_name'] ?? '',
		'city'     => $agency['location_city'] ?? '',
		'services' => $services,
	);

	return $cached_agency_data;
}

/**
 * Rank Math Title Override for Agency
 */
add_filter(
	'rank_math/frontend/title',
	function ( $title ) {
		$agency = seoanalyst_get_agency_data();

		if ( ! empty( $agency ) ) {
			return sprintf(
				'%1$s - SEO Agency in %2$s | Explore Profile',
				$agency['name'],
				$agency['city']
			);
		}

		return $title;
	}
);

/**
 * Rank Math Description Override for Agency
 */
add_filter(
	'rank_math/frontend/description',
	function ( $description ) {
		$agency = seoanalyst_get_agency_data();

		if ( ! empty( $agency ) ) {
			return sprintf(
				'Discover %1$s, an SEO agency in %2$s specializing in %3$s. Explore clients, team & results. List your agency free today.',
				$agency['name'],
				$agency['city'],
				$agency['services']
			);
		}

		return $description;
	}
);

add_filter(
	'rank_math/frontend/canonical',
	function ( $canonical ) {
		if ( strpos( $_SERVER['REQUEST_URI'], '/agency/' ) !== false ) {
			return home_url( $_SERVER['REQUEST_URI'] );
		}

		return $canonical;
	}
);


add_filter( 'rank_math/sitemap/post_types', function( $post_types ) {
    // Only add if not already in sitemap
    if ( ! isset( $post_types['professional'] ) && post_type_exists( 'professional' ) ) {
        $post_types['professional'] = 'professional';
    }
    return $post_types;
});




