<?php
// Connect to WordPress
require_once('../../../wp-load.php'); // adjust path if needed

global $wpdb;

$table = $wpdb->prefix . 'category_submits';

// Get form data
$city_name = sanitize_text_field($_POST['city_name']);
$city_url = sanitize_text_field($_POST['city_url']);
$name = sanitize_text_field($_POST['full_name']);
$email = sanitize_email($_POST['email']);
$phone = sanitize_text_field($_POST['phone']);
$description = sanitize_text_field($_POST['agency_name']); // using agency name for description

// Insert data
$result = $wpdb->insert(
    $table,
    [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'description' => $description,
        'city_name' => $city_name,
        'city_url' => $city_url,
        'submitted_at' => current_time('mysql')
    ]
);

// Response
if ($result) {
    echo "success";
} else {
    echo "error";
}
?>
