<?php
/**
 * Plugin Name: Category Submits
 * Description: Simple form plugin to collect name, email, phone, and description, with JS validation, admin table view, and CSV export.
 * Version: 1.1
 * Author: Kaveri Sivashankar
 */

if (!defined('ABSPATH')) {
    exit;
}

// ===================================
// 🔹 1. Create Database Table on Activation
// ===================================
register_activation_hook(__FILE__, 'cs_create_table');
function cs_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'category_submits';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20) NOT NULL,
        description text NOT NULL,
        submitted_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// ===================================
// 🔹 2. Frontend Form Shortcode
// ===================================
add_shortcode('category_submit_form', 'cs_render_form');
function cs_render_form() {
    ob_start(); ?>
    <form id="cs-submit-form" method="post">
        <label>Name*</label>
        <input type="text" id="cs_name" name="cs_name" required>

        <label>Email*</label>
        <input type="email" id="cs_email" name="cs_email" required>

        <label>Phone*</label>
        <input type="text" id="cs_phone" name="cs_phone" required pattern="[0-9]{10}" maxlength="10">

        <label>Description*</label>
        <textarea id="cs_description" name="cs_description" required></textarea>

        <button type="submit">Submit</button>
        <div id="cs-message"></div>
    </form>

    <script>
    document.getElementById("cs-submit-form").addEventListener("submit", async function(e) {
        e.preventDefault();
        let name = document.getElementById("cs_name").value.trim();
        let email = document.getElementById("cs_email").value.trim();
        let phone = document.getElementById("cs_phone").value.trim();
        let desc = document.getElementById("cs_description").value.trim();
        let msg = document.getElementById("cs-message");

        // basic validation
        if(!name || !email || !phone || !desc){
            msg.innerHTML = "<p style='color:red'>All fields are required.</p>";
            return;
        }
        if(!/^[^ ]+@[^ ]+\.[a-z]{2,3}$/.test(email)){
            msg.innerHTML = "<p style='color:red'>Invalid email address.</p>";
            return;
        }
        if(!/^[0-9]{10}$/.test(phone)){
            msg.innerHTML = "<p style='color:red'>Phone must be 10 digits.</p>";
            return;
        }

        // AJAX request
        let formData = new FormData();
        formData.append("action", "cs_save_form");
        formData.append("name", name);
        formData.append("email", email);
        formData.append("phone", phone);
        formData.append("description", desc);

        let response = await fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
            method: "POST",
            body: formData
        });
        let result = await response.text();
        msg.innerHTML = result;
        document.getElementById("cs-submit-form").reset();
    });
    </script>
    <?php
    return ob_get_clean();
}

// ===================================
// 🔹 3. Handle Form Submission (AJAX)
// ===================================
add_action('wp_ajax_cs_save_form', 'cs_save_form');
add_action('wp_ajax_nopriv_cs_save_form', 'cs_save_form');

function cs_save_form() {
    global $wpdb;
    $table = $wpdb->prefix . 'category_submits';

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $desc = sanitize_textarea_field($_POST['description']);

    if (empty($name) || empty($email) || empty($phone) || empty($desc)) {
        echo "<p style='color:red'>All fields are required.</p>";
        wp_die();
    }

    $wpdb->insert($table, [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'description' => $desc
    ]);

    echo "<p style='color:green'>Form submitted successfully!</p>";
    wp_die();
}

// ===================================
// 🔹 4. Admin Menu & Table Display
// ===================================
add_action('admin_menu', 'cs_add_admin_menu');
function cs_add_admin_menu() {
    add_menu_page(
        'Category Submits',
        'Category Submits',
        'manage_options',
        'category-submits',
        'cs_admin_page_content',
        'dashicons-feedback',
        6
    );
}

// ===================================
// 🔹 5. Admin Page Content with CSV Export
// ===================================
function cs_admin_page_content() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'category_submits';
    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");

    echo "<div class='wrap'><h1>Category Submits</h1>";

    // CSV Export Button
    echo "<form method='post' style='margin-bottom:20px;'>
            <input type='hidden' name='cs_export_csv' value='1'>
            <button class='button button-primary'>Export to CSV</button>
          </form>";

    echo "<table class='widefat striped'>
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Description</th>
                <th>City</th>
                <th>URL</th>
                <th>Submitted At</th>
              </tr>
            </thead>
            <tbody>";

    if ($results) {
        foreach ($results as $row) {
            echo "<tr>
                    <td>{$row->id}</td>
                    <td>{$row->name}</td>
                    <td>{$row->email}</td>
                    <td>{$row->phone}</td>
                    <td>{$row->description}</td>
                    <td>{$row->city_name}</td>
                    <td>{$row->city_url}</td>
                    <td>{$row->submitted_at}</td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No submissions yet.</td></tr>";
    }

    echo "</tbody></table></div>";
}

// ===================================
// 🔹 6. Handle CSV Export
// ===================================
add_action('admin_init', 'cs_export_csv');
function cs_export_csv() {
    if (isset($_POST['cs_export_csv'])) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'category_submits';
        $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC", ARRAY_A);

        if (empty($results)) {
            wp_redirect(add_query_arg('no_data', 'true', $_SERVER['HTTP_REFERER']));
            exit;
        }

        // Send headers
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=category-submits-' . date('Y-m-d') . '.csv');
        $output = fopen('php://output', 'w');

        // Column headers
        fputcsv($output, array('ID', 'Name', 'Email', 'Phone', 'Description', 'Submitted At'));

        // Rows
        foreach ($results as $row) {
            fputcsv($output, $row);
        }

        fclose($output);
        exit;
    }
}