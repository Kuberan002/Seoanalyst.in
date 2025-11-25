<?php
/*
Plugin Name: News Manager
Description: Adds News custom post type with News Category taxonomy.
Version: 1.0
Author: Kaveri Sivashankar
*/

// Register Custom Post Type: News
function nm_register_news_cpt() {
    $labels = array(
        'name'               => 'News',
        'singular_name'      => 'News',
        'menu_name'          => 'News',
        'name_admin_bar'     => 'News',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New News',
        'new_item'           => 'New News',
        'edit_item'          => 'Edit News',
        'view_item'          => 'View News',
        'all_items'          => 'All News',
    );

    $args = array(
        'label'               => 'News',
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => true,
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt','author'),
        'show_in_rest'        => true,
        'rewrite'             => array('slug' => 'news'),
    );

    register_post_type('news', $args);
}
add_action('init', 'nm_register_news_cpt');

// Register Custom Taxonomy: News Category
function nm_register_news_category_tax() {
    $labels = array(
        'name'              => 'News Categories',
        'singular_name'     => 'News Category',
        'search_items'      => 'Search News Categories',
        'all_items'         => 'All News Categories',
        'edit_item'         => 'Edit News Category',
        'update_item'       => 'Update News Category',
        'add_new_item'      => 'Add New News Category',
        'new_item_name'     => 'New News Category Name',
        'menu_name'         => 'News Categories',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'news-category'),
    );

    register_taxonomy('news_category', array('news'), $args);
}
add_action('init', 'nm_register_news_category_tax');



// Register Custom Taxonomy: News Author
function nm_register_news_author_tax() {
    $labels = array(
        'name'              => 'News Authors',
        'singular_name'     => 'News Author',
        'search_items'      => 'Search News Authors',
        'all_items'         => 'All News Authors',
        'edit_item'         => 'Edit News Author',
        'update_item'       => 'Update News Author',
        'add_new_item'      => 'Add New News Author',
        'new_item_name'     => 'New News Author Name',
        'menu_name'         => 'News Authors',
    );

    $args = array(
        'hierarchical'      => true, // Set to true to behave like categories
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_rest'      => true,  // Enables Gutenberg editor support
        'rewrite'           => array('slug' => 'news-author'),
    );

    register_taxonomy('news_author', array('news'), $args);
}
add_action('init', 'nm_register_news_author_tax');




// Load template files from plugin if theme does not provide them
function nm_load_custom_templates($template) {
    if (is_singular('news')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/single-news.php';
        if (file_exists($plugin_template)) {
            return $plugin_template;
        }
    }

    if (is_tax('news_category')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/taxonomy-news_category.php';
        if (file_exists($plugin_template)) {
            return $plugin_template;
        }
    }

    return $template;
}
add_filter('template_include', 'nm_load_custom_templates');



// Register the shortcode
function nlp_news_list_shortcode($atts) {
    // Shortcode attributes
    $atts = shortcode_atts(array(
        'posts_per_page' => 9,
    ), $atts, 'news_list');

    // WP Query for 'news' post type
    $query = new WP_Query(array(
        'post_type'      => 'news',
        'posts_per_page' => intval($atts['posts_per_page']),
    ));

    // Output CSS
    wp_enqueue_style('nlp-news-list-style', plugin_dir_url(__FILE__) . 'css/news-list-style.css');

    // Start output buffering
    ob_start();
?>
<section class="news-hero mb-80">
    <div class="container">
          <div class="w-100  text-center d-flex flex-wrap-wrap flex-direction-column align-items-center">
        <h1 class="text-white mb-0">India’s Only AI SEO News Hub<br/> — Fresh, Curated, Essential</h1>
        <p class="text-white m-auto w-80 pb-20">Stay ahead of Google updates, AI search experiments, and SEO automation workflows with insights from global top SEO minds. No noise - just what matters, delivered every week.</p>
        <p><a href="#subscribe" class="button">📩 Get the Weekly SEO Radar in Your Inbox</a></p>
        </div>
    </div>
</section>

<section class="enable-animation mb-80">
  <!--<h2>Full-width (default)</h2>-->
  <!--<input id="enable-animation-1" type="checkbox" />-->
  <!--<label for="enable-animation-1">Enable animation</label>-->
<div class="container">
  <div class="marquee marquee--hover-pause">
    <ul class="marquee__content">
      <li>Google Updates</li>
      <li>AI & Search</li>
      <li>Technical SEO</li>
      <li>Content</li>
      <li>Automation Workflows</li>
      <li>Tools</li>
      <li>Community Hub</li>
    </ul>

    <ul aria-hidden="true" class="marquee__content">
      <li>Google Updates</li>
      <li>AI & Search</li>
      <li>Technical SEO</li>
      <li>Content</li>
      <li>Automation Workflows</li>
      <li>Tools</li>
      <li>Community Hub</li>
    </ul>
  </div>
  </div>
</section>

<style>
</style>
<section>
<div class="container">
<?php
    if ($query->have_posts()) {
        echo '<div class="nlp-news-list">';
        while ($query->have_posts()) {
            $query->the_post();
            ?>
            <div class="nlp-news-item border-radius-8 mb-20">
                <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="nlp-news-thumb">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>
                    <?php endif; ?>
                    <h3 class="nlp-news-title"><?php the_title(); ?></h3>
                    <div class="nlp-news-excerpt mb-20"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></div>
                    <p class="m-0 btn-primary" class="btn-primary">View Details</p>
                </a>
            </div>
            <?php
        }
        echo '</div>';
    } else {
        echo '<p>No news found.</p>';
    }
?>
</div>
</section>
<?php 
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('news_list', 'nlp_news_list_shortcode');
