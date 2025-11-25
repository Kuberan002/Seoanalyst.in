<?php
/**
 * Template Name: Registration Template
 *
 * This is a custom homepage template that uses options from the settings page.
 *
 * @package YourTheme
 */

get_header();

global $wpdb;
if ( isset($_GET['add_type']) && isset($_SESSION['smartloginx_email']) ) {

    global $wpdb;
    $email = sanitize_email($_SESSION['smartloginx_email']);
    $table = 'seo_user_type';

    // Get the user row
    $user_row = $wpdb->get_row(
        $wpdb->prepare("SELECT * FROM $table WHERE email = %s", $email)
    );

    if ($user_row) {
        // Decode existing JSON or start with empty array
        $user_types = json_decode($user_row->user_types, true);
        if (!is_array($user_types)) {
            $user_types = [];
        }

        // Add 'agent' if not already present
        if (!in_array('professional', $user_types)) {
            $user_types[] = 'professional';
        }

        // Save back as JSON string
        $wpdb->update(
            $table,
            ['user_types' => wp_json_encode($user_types)],
            ['email' => $email],
            ['%s'],
            ['%s']
        );
    }
}
?>

<main id="primary" class="site-main registration-template">
	<?php
	echo apply_filters( 'the_content', get_the_content() );
	?>
</main>

<?php
get_footer();