<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Register the meta box.
 */
function sc_register_listing_metabox() {
    add_meta_box(
        'sc_listing_details',
        'Listing Details',
        'sc_render_listing_metabox',
        ['post'], // change to ['post','page','your_cpt'] if you need
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'sc_register_listing_metabox');

/**
 * Render fields inside the meta box.
 */
function sc_render_listing_metabox( $post ) {
    wp_nonce_field( 'sc_save_listing_meta', 'sc_listing_nonce' );

    $v = function($key, $default = '') use ($post) {
        return get_post_meta( $post->ID, $key, true ) ?: $default;
    };

    $short_desc     = $v('sc_short_desc');
    $reviews_count  = $v('sc_reviews_count', 0);
    $rating         = $v('sc_rating', '');
    $location       = $v('sc_location');
    $website_url    = $v('sc_website_url');
    $profile_url    = $v('sc_profile_url');
    $quote_url      = $v('sc_quote_url');
    $retainer_value = $v('sc_retainer_value');
    ?>
    <style>
      .sc-field { margin: 10px 0; }
      .sc-field label { display:block; font-weight:600; margin-bottom:4px; }
      .sc-field input[type="text"],
      .sc-field input[type="url"],
      .sc-field input[type="number"],
      .sc-field textarea { width:100%; max-width:600px; }
      .sc-inline { display:flex; gap:12px; align-items:center; }
    </style>
    <div class="sc-field">
        <label for="sc_logo">Logo</label>
        <div class="sc-logo-upload">
            <input type="hidden" id="sc_logo" name="sc_logo" value="<?php echo esc_url( $v('sc_logo') ); ?>">
            <img src="<?php echo esc_url( $v('sc_logo') ); ?>" class="sc-logo-preview" style="max-width:150px;<?php echo $v('sc_logo') ? '' : 'display:none;'; ?>">
            <button type="button" class="button sc-upload-logo-btn">Upload Logo</button>
            <button type="button" class="button sc-remove-logo-btn">Remove Logo</button>
        </div>
    </div>
    <div class="sc-field">
        <label for="sc_short_desc">Short Description</label>
        <textarea id="sc_short_desc" name="sc_short_desc" rows="3"><?php echo esc_textarea( $short_desc ); ?></textarea>
        <small>Plain text only. (If you prefer, you could use the built-in Excerpt instead.)</small>
    </div>

    <div class="sc-field sc-inline">
        <div>
            <label for="sc_reviews_count">Reviews Count</label>
            <input id="sc_reviews_count" name="sc_reviews_count" type="number" min="0" step="1"
                   value="<?php echo esc_attr( $reviews_count ); ?>">
        </div>
        <div>
            <label for="sc_rating">Rating (0–5)</label>
            <input id="sc_rating" name="sc_rating" type="number" min="0" max="5" step="0.1"
                   value="<?php echo esc_attr( $rating ); ?>">
        </div>
    </div>

    <div class="sc-field">
        <label for="sc_location">Location</label>
        <input id="sc_location" name="sc_location" type="text" value="<?php echo esc_attr( $location ); ?>">
    </div>

    <div class="sc-field">
        <label for="sc_website_url">Website URL</label>
        <input id="sc_website_url" name="sc_website_url" type="url" value="<?php echo esc_url( $website_url ); ?>">
    </div>

    <div class="sc-field">
        <label for="sc_profile_url">Profile URL</label>
        <input id="sc_profile_url" name="sc_profile_url" type="url" value="<?php echo esc_url( $profile_url ); ?>">
    </div>

    <div class="sc-field">
        <label for="sc_quote_url">“Get a Quote” Link</label>
        <input id="sc_quote_url" name="sc_quote_url" type="url" value="<?php echo esc_url( $quote_url ); ?>">
    </div>

    <div class="sc-field">
        <label for="sc_retainer_value">Retainer Value</label>
        <input id="sc_retainer_value" name="sc_retainer_value" type="text"
            value="<?php echo esc_attr( $retainer_value ); ?>">
        <small>You can enter text (e.g., “$5,000/month” or “Negotiable”).</small>
    </div>
    <style type="text/css">
      .sc-logo-upload { margin-top:10px; }
        .sc-logo-preview { margin-bottom:10px; }

    </style>
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        // Media Uploader for Logo
        $('.sc-upload-logo-btn').on('click', function(e) {
            e.preventDefault();
            var button = $(this);
            var uploader = wp.media({
                title: 'Select Logo',
                button: { text: 'Use this image' },
                multiple: false
            }).on('select', function() {
                var attachment = uploader.state().get('selection').first().toJSON();
                button.siblings('.sc-logo-preview').attr('src', attachment.url).show();
                button.siblings('#sc_logo').val(attachment.url);
            }).open();
        });

        // Remove Logo
        $('.sc-remove-logo-btn').on('click', function(e) {
            e.preventDefault();
            $(this).siblings('.sc-logo-preview').hide().attr('src', '');
            $(this).siblings('#sc_logo').val('');
        });
    });
    </script>
    <?php
}

// Enqueue media uploader scripts
function sc_enqueue_media_uploader() {
    if ( is_admin() && get_current_screen()->base === 'post' ) {
        wp_enqueue_media();
    }
}
add_action( 'admin_enqueue_scripts', 'sc_enqueue_media_uploader' );

/**
 * Save meta on post save.
 */
function sc_save_listing_meta( $post_id ) {
    // Nonce and capability checks
    if ( ! isset($_POST['sc_listing_nonce']) || ! wp_verify_nonce( $_POST['sc_listing_nonce'], 'sc_save_listing_meta' ) ) return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Sanitize and save
    $get = function($key, $default = '') {
        return isset($_POST[$key]) ? wp_unslash($_POST[$key]) : $default;
    };

    $short_desc     = sanitize_textarea_field( $get('sc_short_desc') );
    $reviews_count  = max( 0, intval( $get('sc_reviews_count', 0) ) );
    $rating_raw     = floatval( $get('sc_rating', 0) );
    $rating         = min( 5, max( 0, round( $rating_raw, 1 ) ) );
    $location       = sanitize_text_field( $get('sc_location') );
    $website_url    = esc_url_raw( $get('sc_website_url') );
    $profile_url    = esc_url_raw( $get('sc_profile_url') );
    $quote_url      = esc_url_raw( $get('sc_quote_url') );
    $retainer_value = sanitize_text_field( $get('sc_retainer_value') );
    $logo = esc_url_raw( $get('sc_logo') );
    
    update_post_meta( $post_id, 'sc_logo', $logo );
    update_post_meta( $post_id, 'sc_short_desc',     $short_desc );
    update_post_meta( $post_id, 'sc_reviews_count',  $reviews_count );
    update_post_meta( $post_id, 'sc_rating',         $rating );
    update_post_meta( $post_id, 'sc_location',       $location );
    update_post_meta( $post_id, 'sc_website_url',    $website_url );
    update_post_meta( $post_id, 'sc_profile_url',    $profile_url );
    update_post_meta( $post_id, 'sc_quote_url',      $quote_url );
    update_post_meta( $post_id, 'sc_retainer_value', $retainer_value );
}
add_action('save_post', 'sc_save_listing_meta');
// Custom meta box news post type to add schema code
// Add Meta Box
function news_add_schema_metabox() {
    add_meta_box(
        'news_schema_code',           // Metabox ID
        'Schema Code ( Do not add script tag )',                // Title
        'news_schema_metabox_callback', // Callback function
        'news',                       // Post type (your CPT)
        'normal',                     // Context (normal, side, advanced)
        'high'                        // Priority
    );
}
add_action('add_meta_boxes', 'news_add_schema_metabox');

// Callback function to display the field
function news_schema_metabox_callback($post) {
    // Retrieve saved value
    $schema_code = get_post_meta($post->ID, '_news_schema_code', true);

    // Add nonce for security
    wp_nonce_field('news_schema_save_meta_box_data', 'news_schema_meta_box_nonce');

    echo '<label for="news_schema_code">Enter Schema Code:</label><br />';
    echo '<textarea style="width:100%;min-height:150px;" id="news_schema_code" name="news_schema_code">' . esc_textarea($schema_code) . '</textarea>';
}

// Save Meta Box Data
function news_schema_save_meta_box_data($post_id) {
    // Check nonce
    if (!isset($_POST['news_schema_meta_box_nonce']) ||
        !wp_verify_nonce($_POST['news_schema_meta_box_nonce'], 'news_schema_save_meta_box_data')) {
        return;
    }

    // Don't save during autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user capability
    if (isset($_POST['post_type']) && 'news' === $_POST['post_type']) {
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
    }

    // Save data
    if (isset($_POST['news_schema_code'])) {
        update_post_meta($post_id, '_news_schema_code', sanitize_textarea_field($_POST['news_schema_code']));
    }
}
add_action('save_post', 'news_schema_save_meta_box_data');

// ✅ Add Schema Code Metabox for FAQ CPT
function faq_add_schema_metabox() {
    add_meta_box(
        'faq_schema_code',                 // Metabox ID
        'Schema Code (Do not add script tag)', // Title
        'faq_schema_metabox_callback',     // Callback function
        'faq',                             // Post type (your CPT)
        'normal',                          // Context (normal, side, advanced)
        'high'                             // Priority
    );
}
add_action('add_meta_boxes', 'faq_add_schema_metabox');


// ✅ Callback to display field
function faq_schema_metabox_callback($post) {
    // Get saved value
    $schema_code = get_post_meta($post->ID, '_faq_schema_code', true);

    // Security nonce
    wp_nonce_field('faq_schema_save_meta_box_data', 'faq_schema_meta_box_nonce');

    echo '<label for="faq_schema_code">Enter Schema Code:</label><br />';
    echo '<textarea style="width:100%;min-height:150px;" id="faq_schema_code" name="faq_schema_code">' . esc_textarea($schema_code) . '</textarea>';
}


// ✅ Save Meta Box Data
function faq_schema_save_meta_box_data($post_id) {
    // Check nonce
    if (!isset($_POST['faq_schema_meta_box_nonce']) ||
        !wp_verify_nonce($_POST['faq_schema_meta_box_nonce'], 'faq_schema_save_meta_box_data')) {
        return;
    }

    // Avoid autosave overwrite
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user capability
    if (isset($_POST['post_type']) && 'faq' === $_POST['post_type']) {
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
    }

    // Save schema code safely (keep JSON intact)
    if (isset($_POST['faq_schema_code'])) {
        update_post_meta(
            $post_id,
            '_faq_schema_code',
            wp_kses_post($_POST['faq_schema_code']) // better than sanitize_textarea_field
        );
    }
}
add_action('save_post', 'faq_schema_save_meta_box_data');