<?php
/*
Plugin Name: Event Manager - Custom Table + Title Slugs
Description: Admin UI + frontend event pages for events stored in a custom `events` table. Generates SEO-friendly slugs from title.
Version: 1.0
Author: You
*/

if (!defined('ABSPATH')) exit;

global $em_plugin_basename;
$em_plugin_basename = plugin_dir_path(__FILE__);

/**
 * Helper: get table name (prefixed if exists)
 */
function em_get_table_name() {
    global $wpdb;
    $prefixed = 'events';
    if ($wpdb->get_var("SHOW TABLES LIKE '{$prefixed}'") === $prefixed) {
        return $prefixed;
    }
    // fallback to plain 'events' if user used that name
    if ($wpdb->get_var("SHOW TABLES LIKE 'events'") === 'events') {
        return 'events';
    }
    // if neither exists return the prefixed default (likely will error if table not created)
    return $prefixed;
}

/**
 * Helper: get columns for table (array of column names)
 */
function em_get_table_columns() {
    global $wpdb;
    $tbl = em_get_table_name();
    $cols = $wpdb->get_col("DESCRIBE {$tbl}", 0);
    return $cols ? $cols : array();
}

/**
 * Generate a unique slug based on a title. Optionally exclude an id (useful when updating).
 */
function em_generate_unique_slug($title, $exclude_id = null) {
    global $wpdb;
    $tbl = em_get_table_name();
    $base = sanitize_title($title ?: 'event');
    $slug = $base;
    $i = 1;
    if ($exclude_id) {
        while ($wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$tbl} WHERE slug = %s AND id != %d", $slug, intval($exclude_id))) > 0) {
            $slug = $base . '-' . $i;
            $i++;
        }
    } else {
        while ($wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$tbl} WHERE slug = %s", $slug)) > 0) {
            $slug = $base . '-' . $i;
            $i++;
        }
    }
    return $slug;
}

/**
 * Add slug column and populate slugs for existing rows if necessary.
 */
function em_ensure_slug_column_and_populate() {
    global $wpdb;
    $tbl = em_get_table_name();

    // Ensure table exists
    if ($wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tbl)) !== $tbl) {
        return; // nothing to do if table not found
    }

    $cols = em_get_table_columns();
    if (!in_array('slug', $cols)) {
        $wpdb->query("ALTER TABLE {$tbl} ADD COLUMN slug VARCHAR(200) DEFAULT NULL");
    }

    // Populate missing slugs
    $rows = $wpdb->get_results("SELECT id, title, slug FROM {$tbl}");
    if ($rows) {
        foreach ($rows as $r) {
            if (empty($r->slug)) {
                $slug = em_generate_unique_slug($r->title, $r->id);
                $wpdb->update($tbl, array('slug' => $slug), array('id' => intval($r->id)), array('%s'), array('%d'));
            }
        }
    }
}

/**
 * Activation / Deactivation hooks
 */
register_activation_hook(__FILE__, 'em_plugin_activate');
function em_plugin_activate() {
    em_ensure_slug_column_and_populate();
    // add rewrite rules and flush
    em_add_rewrite_rule();
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'em_plugin_deactivate');
function em_plugin_deactivate() {
    flush_rewrite_rules();
}

/**
 * Rewrite rule & query var to capture /events/{slug}/
 */
function em_add_rewrite_rule() {
    add_rewrite_rule('^events/([^/]+)/?$', 'index.php?event_slug=$matches[1]', 'top');
}
add_action('init', 'em_add_rewrite_rule');

function em_query_vars($vars) {
    $vars[] = 'event_slug';
    return $vars;
}
add_filter('query_vars', 'em_query_vars');

/**
 * Load plugin template for single event pages
 */
function em_template_include($template) {
    $slug = get_query_var('event_slug');
    if ($slug) {
        $tpl = plugin_dir_path(__FILE__) . 'templates/single-event.php';
        if (file_exists($tpl)) return $tpl;
    }
    return $template;
}
add_filter('template_include', 'em_template_include');

/**
 * Admin menu & pages
 */
add_action('admin_menu', 'em_admin_menu');
function em_admin_menu() {
    add_menu_page('Eventss', 'Eventss', 'manage_options', 'em-events', 'em_admin_page', 'dashicons-calendar-alt', 20);
}

function em_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die('Access denied');
    }

    global $wpdb;
    $tbl = em_get_table_name();
    $cols = em_get_table_columns();

    // Handle actions: add/update/delete/regenerate slugs
    // ---------- Delete ----------
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        if (check_admin_referer('em_delete_event_' . $id)) {
            $wpdb->delete($tbl, array('id' => $id), array('%d'));
            echo '<div class="updated"><p>Event deleted.</p></div>';
        } else {
            echo '<div class="error"><p>Invalid nonce.</p></div>';
        }
    }

    // ---------- Regenerate slugs ----------
    if (isset($_POST['em_regen_slugs']) && check_admin_referer('em_regen_slugs_action')) {
        em_ensure_slug_column_and_populate();
        echo '<div class="updated"><p>Slugs regenerated/populated.</p></div>';
    }

    // ---------- Add / Edit ----------
    $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';
    if ($action === 'add' || ($action === 'edit' && isset($_GET['id']))) {
        $is_edit = ($action === 'edit');
        $event = null;
        if ($is_edit) {
            $id = intval($_GET['id']);
            $event = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$tbl} WHERE id = %d", $id));
            if (!$event) {
                echo '<div class="error"><p>Event not found.</p></div>';
                $action = 'list';
            }
        }

        // Handle form submission
        if (isset($_POST['em_save_event']) && check_admin_referer('em_save_event_action')) {
            // build data using only columns present in the table
            $allowed_fields = array(
                'title','category','type','description','location','start_datetime','end_datetime',
                'organizer_name','organizer_url','contact_email','contact_phone','registration_link',
                'is_paid','currency','ticket_amount','banner_image','thumbnail_image','seo_tags',
                'linkedin_url','facebook_url','instagram_url','twitter_url',
                'looking_for_sponsors','proposal_file','sponsor_amount','isNeed_sponsors','status'
            );

            $data = array();
            foreach ($allowed_fields as $f) {
                if (in_array($f, $cols)) {
                    if (isset($_POST[$f])) {
                        // sanitize depending on likely data type
                        $val = is_array($_POST[$f]) ? wp_kses_post($_POST[$f]) : sanitize_text_field($_POST[$f]);
                        if ($f === 'description') $val = wp_kses_post($_POST[$f]); // allow HTML for description
                        if (in_array($f, array('ticket_amount','sponsor_amount'))) $val = sanitize_text_field($_POST[$f]);
                        if (in_array($f, array('is_paid','looking_for_sponsors','isNeed_sponsors'))) $val = intval($_POST[$f]);
                        $data[$f] = $val;
                    } else {
                        // checkbox fields not set in POST should be 0
                        if (in_array($f, array('is_paid','looking_for_sponsors','isNeed_sponsors'))) {
                            $data[$f] = 0;
                        }
                    }
                }
            }

            if ($is_edit) {
                $where = array('id' => intval($id));
                $wpdb->update($tbl, $data, $where);
                // regenerate slug if title changed
                if (in_array('title', $cols) && isset($data['title'])) {
                    $slug = em_generate_unique_slug($data['title'], $id);
                    if (in_array('slug', $cols)) $wpdb->update($tbl, array('slug' => $slug), $where);
                }
                echo '<div class="updated"><p>Event updated.</p></div>';
                // reload event
                $event = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$tbl} WHERE id = %d", $id));
            } else {
                // Insert
                $wpdb->insert($tbl, $data);
                $new_id = $wpdb->insert_id;
                // generate slug and update
                if (in_array('slug', $cols)) {
                    $slug = em_generate_unique_slug($data['title'] ?? 'event-' . $new_id, $new_id);
                    $wpdb->update($tbl, array('slug' => $slug), array('id' => $new_id));
                }
                echo '<div class="updated"><p>Event added.</p></div>';
                // prepare to edit the new one
                $is_edit = true;
                $action = 'edit';
                $event = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$tbl} WHERE id = %d", $new_id));
            }
        }

        // Render Add/Edit form
        ?>
        <div class="wrap">
            <h1><?php echo $is_edit ? 'Edit Event' : 'Add New Event'; ?></h1>
            <form method="post">
                <?php wp_nonce_field('em_save_event_action'); ?>
                <table class="form-table">
                    <tbody>
                        <?php
                        // Render a set of common fields if present in table
                        $render_field = function($name, $label, $type='text', $value='') use ($event, $cols) {
                            $val = $value;
                            if ($event && isset($event->{$name})) $val = $event->{$name};
                            if (!in_array($name, $cols)) return;
                            if ($type === 'textarea') {
                                echo "<tr><th><label for='{$name}'>${label}</label></th><td><textarea name='{$name}' id='{$name}' rows='6' cols='60'>" . esc_textarea($val) . "</textarea></td></tr>";
                            } elseif ($type === 'datetime-local') {
                                $formatted = $val ? str_replace(' ', 'T', $val) : '';
                                echo "<tr><th><label for='{$name}'>${label}</label></th><td><input type='datetime-local' name='{$name}' id='{$name}' value='" . esc_attr($formatted) . "'></td></tr>";
                            } elseif ($type === 'checkbox') {
                                $checked = $val ? 'checked' : '';
                                echo "<tr><th>{$label}</th><td><input type='checkbox' name='{$name}' id='{$name}' value='1' {$checked}></td></tr>";
                            } else {
                                echo "<tr><th><label for='{$name}'>${label}</label></th><td><input class='regular-text' type='{$type}' name='{$name}' id='{$name}' value='" . esc_attr($val) . "'></td></tr>";
                            }
                        };

                        $render_field('title', 'Title');
                        $render_field('category', 'Categoryy');
                        $render_field('type', 'Type');
                        $render_field('location', 'Location');
                        $render_field('start_datetime', 'Start (YYYY-MM-DD HH:MM:SS)', 'datetime-local');
                        $render_field('end_datetime', 'End (YYYY-MM-DD HH:MM:SS)', 'datetime-local');
                        $render_field('description', 'Description', 'textarea');
                        $render_field('registration_link', 'Registration URL');
                        $render_field('is_paid', 'Is Paid?', 'checkbox');
                        $render_field('currency', 'Currency');
                        $render_field('ticket_amount', 'Ticket Amount');
                        $render_field('banner_image', 'Banner Image URL');
                        $render_field('thumbnail_image', 'Thumbnail Image URL');
                        $render_field('seo_tags', 'SEO Tags (comma separated)');
                        $render_field('organizer_name', 'Organizer Name');
                        $render_field('event_addedby_name', 'Event added by');
                        $render_field('event_addedby_email', 'Event added by Email');
                        $render_field('event_addedby_phone', 'Event added by Phone');
                        $render_field('contact_email', 'Contact Email', 'email');
                        $render_field('status', 'Status (pending/approved/rejected)');
                        ?>
                    </tbody>
                </table>
                <p class="submit">
                    <input type="submit" name="em_save_event" class="button button-primary" value="<?php echo $is_edit ? 'Save Event' : 'Add Event'; ?>">
                    <a class="button" href="<?php echo admin_url('admin.php?page=em-events'); ?>">Back to list</a>
                </p>
            </form>
        </div>
        <?php
        return;
    }

    // ---------- Default: List view ----------
    // Handle bulk regenerate slugs form earlier
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">Events</h1>
        <a href="<?php echo admin_url('admin.php?page=em-events&action=add'); ?>" class="page-title-action">Add New</a>
        <form method="post" style="display:inline-block;margin-left:20px;">
            <?php wp_nonce_field('em_regen_slugs_action'); ?>
            <input type="submit" name="em_regen_slugs" class="button" value="Regenerate Slugs">
        </form>
        <hr class="wp-heading-inline">
        <?php
        $rows = $wpdb->get_results("SELECT * FROM {$tbl} ORDER BY created_at DESC");
        if (!$rows) {
            echo '<p>No events found.</p>';
            echo '</div>';
            return;
        }
        ?>
        <table class="widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th><th>Title</th><th>Start</th><th>End</th><th>Status</th><th>Permalink</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?php echo esc_html($r->id); ?></td>
                    <td><?php echo esc_html($r->title); ?></td>
                    <td><?php echo esc_html($r->start_datetime); ?></td>
                    <td><?php echo esc_html($r->end_datetime); ?></td>
                    <td><?php echo esc_html($r->status); ?></td>
                    <td>
                        <?php
                            // permalink (uses slug if present; fallback to /events/{id}/ )
                            $permalink = home_url( user_trailingslashit("events/" . ($r->slug ? $r->slug : $r->id)) );
                        ?>
                        <a href="<?php echo esc_url($permalink); ?>" target="_blank">View</a>
                    </td>
                    <td>
                        <a class="button" href="<?php echo admin_url('admin.php?page=em-events&action=edit&id=' . intval($r->id)); ?>">Edit</a>
                        &nbsp;
                        <a class="button" href="<?php echo wp_nonce_url(admin_url('admin.php?page=em-events&action=delete&id=' . intval($r->id)), 'em_delete_event_' . intval($r->id)); ?>" onclick="return confirm('Delete this event?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/**
 * Helper to build frontend permalink for an event row/object
 */
function em_get_permalink($event_or_id) {
    global $wpdb;
    $tbl = em_get_table_name();
    if (is_numeric($event_or_id)) {
        $event = $wpdb->get_row($wpdb->prepare("SELECT id, slug, title FROM {$tbl} WHERE id = %d", intval($event_or_id)));
    } else {
        $event = $event_or_id;
    }
    if (!$event) return home_url('/events/');
    $slug = !empty($event->slug) ? $event->slug : sanitize_title($event->title);
    return home_url(user_trailingslashit("events/{$slug}"));
}
