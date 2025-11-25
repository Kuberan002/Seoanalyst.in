<?php
// Register Custom Post Type for FAQ
function sc_register_faq_post_type() {
    $labels = [
        'name'                  => _x('FAQs', 'Post Type General Name', 'text_domain'),
        'singular_name'         => _x('FAQ', 'Post Type Singular Name', 'text_domain'),
        'menu_name'             => __('FAQs', 'text_domain'),
        'name_admin_bar'        => __('FAQ', 'text_domain'),
        'add_new'               => __('Add New', 'text_domain'),
        'add_new_item'          => __('Add New FAQ', 'text_domain'),
        'new_item'              => __('New FAQ', 'text_domain'),
        'edit_item'             => __('Edit FAQ', 'text_domain'),
        'update_item'           => __('Update FAQ', 'text_domain'),
        'view_item'             => __('View FAQ', 'text_domain'),
        'all_items'             => __('All FAQs', 'text_domain'),
        'search_items'          => __('Search FAQs', 'text_domain'),
        'not_found'             => __('No FAQs found', 'text_domain'),
        'not_found_in_trash'    => __('No FAQs found in Trash', 'text_domain'),
    ];

    $args = [
        'label'                 => __('FAQ', 'text_domain'),
        'labels'                => $labels,
        'supports'              => ['title', 'editor', 'thumbnail', 'category'],
        'taxonomies'            => ['faq_city'],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-editor-help',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true, // Enables Gutenberg editor
    ];

    register_post_type('faq', $args);
}

add_action('init', 'sc_register_faq_post_type');
// Register Custom Taxonomy for FAQ Cities
function sc_register_faq_city_taxonomy() {
    $labels = [
        'name'                       => _x('Cities', 'taxonomy general name', 'text_domain'),
        'singular_name'              => _x('City', 'taxonomy singular name', 'text_domain'),
        'search_items'               => __('Search Cities', 'text_domain'),
        'all_items'                  => __('All Cities', 'text_domain'),
        'parent_item'                => __('Parent City', 'text_domain'),
        'parent_item_colon'          => __('Parent City:', 'text_domain'),
        'edit_item'                  => __('Edit City', 'text_domain'),
        'view_item'                  => __('View City', 'text_domain'),
        'update_item'                => __('Update City', 'text_domain'),
        'add_new_item'               => __('Add New City', 'text_domain'),
        'new_item_name'              => __('New City Name', 'text_domain'),
        'menu_name'                  => __('Cities', 'text_domain'),
        'not_found'                  => __('No cities found', 'text_domain'),
        'popular_items'              => __('Popular Cities', 'text_domain'),
        'separate_items_with_commas' => __('Separate cities with commas', 'text_domain'),
        'add_or_remove_items'        => __('Add or remove cities', 'text_domain'),
        'choose_from_most_used'      => __('Choose from the most used cities', 'text_domain'),
        'most_used'                  => __('Most Used', 'text_domain'),
    ];

    $args = [
        'hierarchical'          => true, // Category-like (hierarchical) taxonomy
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'query_var'             => true,
        'rewrite'               => ['slug' => 'faq-city'],
        'show_in_rest'          => true, // For Gutenberg compatibility
        'meta_box_cb'           => 'post_categories_meta_box', // Standard category-like metabox
    ];

    register_taxonomy('faq_city', ['faq'], $args);
}
add_action('init', 'sc_register_faq_city_taxonomy', 10);


function sc_register_faq_taxonomies(){
    // ---------------- Platforms ----------------
    $labels_platform = [
        'name'                       => _x('Platforms', 'taxonomy general name', 'text_domain'),
        'singular_name'              => _x('Platform', 'taxonomy singular name', 'text_domain'),
        'search_items'               => __('Search Platforms', 'text_domain'),
        'all_items'                  => __('All Platforms', 'text_domain'),
        'parent_item'                => __('Parent Platform', 'text_domain'),
        'parent_item_colon'          => __('Parent Platform:', 'text_domain'),
        'edit_item'                  => __('Edit Platform', 'text_domain'),
        'view_item'                  => __('View Platform', 'text_domain'),
        'update_item'                => __('Update Platform', 'text_domain'),
        'add_new_item'               => __('Add New Platform', 'text_domain'),
        'new_item_name'              => __('New Platform Name', 'text_domain'),
        'menu_name'                  => __('Platforms', 'text_domain'),
        'not_found'                  => __('No platforms found', 'text_domain'),
    ];

    $args_platform = [
        'hierarchical'          => true,
        'labels'                => $labels_platform,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'query_var'             => true,
        'rewrite'               => ['slug' => 'faq-platform'],
        'show_in_rest'          => true,
        'meta_box_cb'           => 'post_categories_meta_box',
    ];

    register_taxonomy('faq_platform', ['faq'], $args_platform);

    // ---------------- Categories ----------------
    $labels_category = [
        'name'                       => _x('FAQ Categories', 'taxonomy general name', 'text_domain'),
        'singular_name'              => _x('FAQ Category', 'taxonomy singular name', 'text_domain'),
        'search_items'               => __('Search FAQ Categories', 'text_domain'),
        'all_items'                  => __('All FAQ Categories', 'text_domain'),
        'parent_item'                => __('Parent FAQ Category', 'text_domain'),
        'parent_item_colon'          => __('Parent FAQ Category:', 'text_domain'),
        'edit_item'                  => __('Edit FAQ Category', 'text_domain'),
        'view_item'                  => __('View FAQ Category', 'text_domain'),
        'update_item'                => __('Update FAQ Category', 'text_domain'),
        'add_new_item'               => __('Add New FAQ Category', 'text_domain'),
        'new_item_name'              => __('New FAQ Category Name', 'text_domain'),
        'menu_name'                  => __('FAQ Categories', 'text_domain'),
        'not_found'                  => __('No FAQ categories found', 'text_domain'),
    ];

    $args_category = [
        'hierarchical'          => true,
        'labels'                => $labels_category,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'query_var'             => true,
        'rewrite'               => ['slug' => 'faq-category'],
        'show_in_rest'          => true,
        'meta_box_cb'           => 'post_categories_meta_box',
    ];

    register_taxonomy('faq_category', ['faq'], $args_category);
}
add_action('init', 'sc_register_faq_taxonomies', 10);