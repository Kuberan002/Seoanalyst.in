<?php
/**
 * Template Name: Dashboard Template
 *
 * A custom page template for dashboard pages with sidebar.
 *
 * @package seoanalyst
 */

get_header();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

if (empty($email)) {
    wp_safe_redirect(home_url());
    exit;
}

global $wpdb;
$table =  'seo_user_type';

// Fetch user row by email
$user_row = $wpdb->get_row(
    $wpdb->prepare("SELECT * FROM {$table} WHERE email = %s", $email),
    ARRAY_A
);

// Decode user_types (stored as JSON like ["professional"])
$user_types = [];
if (!empty($user_row['user_types'])) {
    $decoded = json_decode($user_row['user_types'], true);
    if (is_array($decoded)) {
        $user_types = $decoded;
    }
}

$agency_status = $wpdb->get_row(
    $wpdb->prepare("SELECT * FROM agency_user_status WHERE user_id = %d", $user_row['id']),
    ARRAY_A
);
$prof_status = $wpdb->get_row(
    $wpdb->prepare("SELECT * FROM professional_users_status WHERE user_id = %d", $user_row['id']),
    ARRAY_A
);
?>
<style>
.dashboard-container {
    display: flex;
    gap: 20px;
    padding: 20px;
    flex-wrap: wrap; /* responsive wrap */
}

.dashboard-sidebar {
    width: 250px;
    background: #f5f5f5;
    padding: 20px;
    border-radius: 10px;
    position: sticky;
    top: 20px;
    height: fit-content;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.dashboard-sidebar h3 {
    margin-bottom: 15px;
    font-size: 18px;
    border-bottom: 1px solid #ccc;
    padding-bottom: 10px;
    font-weight: 600;
}

.dashboard-sidebar a {
    display: block;
    padding: 10px 15px;
    margin-bottom: 8px;
    background: #fff;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: all 0.2s ease-in-out;
}

.dashboard-sidebar a:hover,
.dashboard-sidebar a.active {
    background: linear-gradient(90deg, #0F68D2 0%, #1F2E9A 100%);
    color: #fff;
}

.dashboard-content {
    flex: 1;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    min-width: 300px;
}

/* Responsive for smaller screens */
@media screen and (max-width: 768px) {
    .dashboard-container {
        flex-direction: column;
    }
    .dashboard-sidebar {
        width: 100%;
        margin-bottom: 20px;
        position: relative;
        top: auto;
    }
    .dashboard-content {
        width: 100%;
    }
}
</style>

<div class="dashboard-container" style="margin-top:50px;">

    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <h3><?php esc_html_e('Dashboard Menu', 'seoanalyst'); ?></h3>
    
        <?php
        $current_url = home_url(add_query_arg([], $GLOBALS['wp']->request));
    
        function is_active_menu($url, $current_url) {
            return rtrim($url, '/') === rtrim($current_url, '/') ? 'active' : '';
        }
    
        // Build menu items array dynamically
        $menu_items = [];
    
       // PROFESSIONAL
if (in_array('professional', $user_types, true)) {
    if (!empty($prof_status) && $prof_status['status'] == 1) {
        // Show View/Edit
        $menu_items[] = [
            'url'   => home_url('/view-professional/'),
            'label' => __('View Professional', 'seoanalyst')
        ];
        $menu_items[] = [
            'url'   => home_url('/edit-professional/'),
            'label' => __('Edit Professional', 'seoanalyst')
        ];
    } else {
        // Show Add if status != 1 or no row exists
        $menu_items[] = [
            'url'   => home_url('/form/?user_type=professional'),
            'label' => __('Add Professional', 'seoanalyst')
        ];
    }
} else {
    // Show Add if status != 1 or no row exists
    $menu_items[] = [
        'url'   => home_url('/form/?user_type=professional'),
        'label' => __('Add Professional', 'seoanalyst')
    ];
}

// AGENT
if (in_array('agent', $user_types, true)) {
    if (!empty($agency_status) && $agency_status['status'] == 1) {
        // Show View/Edit
        $menu_items[] = [
            'url'   => home_url('/view-agent/'),
            'label' => __('View Agent', 'seoanalyst')
        ];
        $menu_items[] = [
            'url'   => home_url('/edit-agent/'),
            'label' => __('Edit Agent', 'seoanalyst')
        ];
    } else {
        // Existing agent, but not active
        $menu_items[] = [
            'url'   => home_url('/agency-registration/?user_type=agent'),
            'label' => __('Add Agent', 'seoanalyst')
        ];
    }
} else {
    $menu_items[] = [
        'url'   => home_url('/agency-registration/?user_type=agent'),
        'label' => __('Add Agent', 'seoanalyst')
    ];
}


    
        // Change Password always
        $menu_items[] = [
            'url' => home_url('/change-password/'),
            'label' => __('Change Password', 'seoanalyst')
        ];
    
        // Output menu
        foreach ($menu_items as $item) : ?>
            <a href="<?php echo esc_url($item['url']); ?>" class="<?php echo is_active_menu($item['url'], $current_url); ?>">
                <?php echo esc_html($item['label']); ?>
            </a>
        <?php endforeach; ?>
    </div>




    <!-- Main Content -->
    <div class="dashboard-content">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                the_content(); // Shortcodes like [view_professional_page] will render here
            endwhile;
        endif;
        ?>
    </div>

</div>
<?php get_footer();