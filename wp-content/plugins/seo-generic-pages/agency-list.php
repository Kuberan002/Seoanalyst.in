<?php
/**
 * Plugin Name: Agency Listing
 * Description: Displays SEO agency listing with filters and top agencies (pixel-perfect design).
 * Version: 1.0
 * Author: Kaveri Sivashankar
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}


function agency_listing_enqueue_assets() {
   
}
add_action( 'wp_enqueue_scripts', 'agency_listing_enqueue_assets' );
function agency_listing_shortcode() {
    global $wpdb;
    ob_start();
    // Enqueue CSS
    wp_enqueue_style(
        'agency-listing-style',
        plugin_dir_url( __FILE__ ) . 'css/agency-list.css',
        array(),
        time()
    );
    wp_enqueue_style(
        'layout-style',
        plugin_dir_url( __FILE__ ) . 'css/layout.css',
        array(),
        '1.0'
    );
    // Enqueue JS
    wp_enqueue_script(
        'agency-listing-script',
        plugin_dir_url( __FILE__ ) . 'js/agency-list.js',
        array('jquery'),
        time(),
        true // load in footer
    );
     wp_localize_script('agency-listing-script', 'seoajax', [
        'ajaxurl' => admin_url('admin-ajax.php')
    ]);
?>
   
  <div class="container">
<div class='agency-container position-relative'>
    <div class="mobile_filter">
            Filter <i class="fa fa-filter" aria-hidden="true"></i>
        </div>
    <!-- Sidebar Filters -->
    <aside class="sidebar">
    
      <!-- Location Filter -->
      <div class="filter-group">
        <h3 class="mb-8">Location</h3>
        <div class="search-box">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path d="M7 12C9.76142 12 12 9.76142 12 7C12 4.23858 9.76142 2 7 2C4.23858 2 2 4.23858 2 7C2 9.76142 4.23858 12 7 12Z"
              stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10.5356 10.5352L14 13.9995"
              stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <input type="text" id="citySearch" placeholder="Search here">
          <div id="suggestions" class="suggestion-box"></div>
        </div>
    
        <div id="cityList"></div>
      </div>
    
      <!-- Niche Specialization -->
      <?php
        $rows = $wpdb->get_col("SELECT services FROM agency_users WHERE services != ''");
    
        $keyword_counts = [];
        foreach ($rows as $row) {
            $values = @unserialize($row); 
            if ($values && is_array($values)) {
                foreach ($values as $val) {
                    $val = trim(strtolower($val));
                    if (!isset($keyword_counts[$val])) {
                        $keyword_counts[$val] = 0;
                    }
                    $keyword_counts[$val]++;
                }
            }
        }
        
      ?>
      <div class="filter-group">
        <h3 class="mb-8">Niche Specialization</h3>
        <?php 
        $all_keywords = $wpdb->get_col(
                $wpdb->prepare(
                    "SELECT dropdown_values FROM seo_user_dropdown_data WHERE dropdown_name = %s",
                    'Specialties'
                )
            );
            $all_keywords_array = [];

        // Check if there’s at least one row
        if ( ! empty( $all_keywords ) ) {
            // $all_keywords[0] contains the comma-separated string
            $all_keywords_array = array_map( 'trim', explode( ',', $all_keywords[0] ) );
        }
        
         // $all_keywords = ["SEO", "PPC", "Social Media"];
          foreach ($all_keywords_array as $kw): 
            $count = isset($keyword_counts[strtolower($kw)]) ? $keyword_counts[strtolower($kw)] : 0;
        ?>
          <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0">
            <span class="font-16 mb-0">
              <input type="checkbox" name="niche[]" value="<?php echo esc_attr($kw); ?>"> 
              <?php echo esc_html($kw); ?>
            </span>
            <span class="font-12 filter-count mb-0 p-4">(<?php echo $count; ?>)</span>
          </label>
        <?php endforeach; ?>
      </div>
    
      <!-- Trust Score -->
        <?php
        // Get min and max seo_growth values from agency_user_achivement
        $trust_min = $wpdb->get_var("SELECT MIN(seo_growth) FROM agency_user_achivement WHERE seo_growth IS NOT NULL");
        $trust_max = $wpdb->get_var("SELECT MAX(seo_growth) FROM agency_user_achivement WHERE seo_growth IS NOT NULL");
        
        // Fallbacks if table has no data
        $trust_min = $trust_min !== null ? intval($trust_min) : 0;
        $trust_max = $trust_max !== null ? intval($trust_max) : 500;
        ?>
        <div class="filter-group" style="display:block;">
            <h3 class="mb-8">Trust Score</h3>
        
            <div class="trust-values">
                <!-- Number Inputs -->
                <input type="number" id="trust-min" value="0" min="0" max="500"> 
                
                <!-- Range Slider -->
                <div class="range-slider">
                    <div class="slider-track"></div>
                    <input type="range" min="0" max="5000" value="0" id="minTrust">
                    <input type="range" min="0" max="5000" value="1000" id="maxTrust">
                </div>
        
                <input type="number" id="trust-max" value="500" min="0" max="5000">
            </div>
        </div>
    
      <!-- Pricing Model (optional, hidden by default) -->
      <div class="filter-group" style="display:none;">
        <h3 class="mb-24">Pricing Model</h3>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-4"><span><input type="radio" name="price"> Hourly</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-4"><span><input type="radio" name="price"> Retainer</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-4"><span><input type="radio" name="price"> Fixed</span></label>
      </div>
    
      <!-- Agency Offers -->
      <?php
        $table = 'agency_users';
        $free_count = $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE offers = 'free'" );
        $premium_count = $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE offers = 'premium'" );
      ?>
      <div class="filter-group">
        <h3 class="mb-8">Agency Offers</h3>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-4">
          <span class="mb-0"><input type="checkbox" name="agency_offers[]" value="free"> Free Audit</span>
          <span class="font-12 filter-count mb-0 p-4">(<?php echo intval($free_count); ?>)</span>
        </label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-4">
          <span><input type="checkbox" name="agency_offers[]" value="premium"> Premium Audit</span>
          <span class="font-12 filter-count mb-0 p-4">(<?php echo intval($premium_count); ?>)</span>
        </label>
      </div>
    
      <!-- Badges (hidden for now) -->
      <div class="filter-group" style="display:none;">
        <h3 class="mb-8">Badges</h3>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="checkbox"> Verified</span> <span class="font-12 filter-count">(12)</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="checkbox"> Top 5%</span> <span class="font-12 filter-count">(8)</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="checkbox"> Fast Responder</span> <span class="font-12 filter-count">(5)</span></label>
      </div>
    
      <!-- Sort By (hidden for now) -->
      <div class="filter-group" style="display:none;">
        <h3 class="mb-8">Sort By</h3>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="radio" name="sort"> Best Match</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="radio" name="sort"> Featured</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="radio" name="sort"> Trust Score</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="radio" name="sort"> Reviews</span></label>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><span><input type="radio" name="sort"> Newest</span></label>
      </div>
    
    </aside>


    <!-- Main Content -->
    <main class="main-content agency_list_width bg-lignt-blue border-radius-4 p-24">
    <h3 class="agency-title font-20 mb-0 pb-24">Featured Agency</h3>       
    <?php
        $per_page = 10;
        $page     = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) $page = 1;
        $offset   = ($page - 1) * $per_page;

        // Fetch all agencies from API
        $response  = wp_remote_get(site_url('/wp-json/agency/v1/list'));
        $agencies  = json_decode(wp_remote_retrieve_body($response), true);
        if (!is_array($agencies)) $agencies = [];

        // Apply pagination
        $total_items = count($agencies);
        $total_pages = ceil($total_items / $per_page);
        $paged_agencies = array_slice($agencies, $offset, $per_page);

        // Render agency cards
        echo render_agency_cards($paged_agencies);
            
    ?>
    </main>

    <!-- Right Sidebar -->
    <aside class="top-agencies">
      <h3 class="mb-24">Top Agencies Sep 2025</h3>
      <ul>
        <li class="border-1 border-radius-4 border-grey-color py-4 px-8"><span class="font-14 mb-0">Techno Tech</span> <a href="#" class="font-14">Explore</a></li>
        <li class="border-1 border-radius-4 border-grey-color py-4 px-8"><span class="font-14 mb-0">Zwigg</span> <a href="#">Explore</a></li>
        <li class="border-1 border-radius-4 border-grey-color py-4 px-8"><span class="font-14 mb-0">Payz Tech</span> <a href="#">Explore</a></li>
        <li class="border-1 border-radius-4 border-grey-color py-4 px-8"><span class="font-14 mb-0">Payzap</span> <a href="#">Explore</a></li>
      </ul>
    </aside>
    
    </div>
    <div class="list-pagination">
    <?php
        // Render pagination
        echo render_agency_pagination($total_items, $per_page, $page);
    ?>
    </div>
</div>

   <?php 
    return ob_get_clean();
}
add_shortcode( 'agency_listing', 'agency_listing_shortcode' );

function render_agency_pagination($total_items, $per_page = 10, $current = 1) {
    $total_pages = ceil($total_items / $per_page);
    if ($total_pages <= 1) return ''; // no pagination needed

    ob_start();
    echo '<nav class="agency-pagination">';

    // Prev button
    if ($current > 1) {
        echo '<button class="pagination-btn prev" data-page="' . ($current - 1) . '"><< Prev</button>';
    } else {
        echo '<button class="pagination-btn prev disabled" disabled><< Prev</button>';
    }

    // Numbered pages with ellipsis
    $range = 10; // pages before/after current page
    $start = max(1, $current - $range);
    $end   = min($total_pages, $current + $range);

    if ($start > 1) {
        echo '<button class="pagination-btn" data-page="1">1</button>';
        if ($start > 2) echo '<span class="dots">...</span>';
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = ($i === $current) ? 'active' : '';
        echo '<button class="pagination-btn ' . $active . '" data-page="' . $i . '">' . $i . '</button>';
    }

    if ($end < $total_pages) {
        if ($end < $total_pages - 1) echo '<span class="dots">...</span>';
        echo '<button class="pagination-btn" data-page="' . $total_pages . '">' . $total_pages . '</button>';
    }

    // Next button
    if ($current < $total_pages) {
        echo '<button class="pagination-btn next" data-page="' . ($current + 1) . '">Next >></button>';
    } else {
        echo '<button class="pagination-btn next disabled" disabled>Next >></button>';
    }

    echo '</nav>';
    return ob_get_clean();
}

/**
 * Render agency card markup.
 */ 
function render_agency_cards($agencies) {
    ob_start();
    if (!empty($agencies)) {
        foreach ($agencies as $agency) { 
            $logo_url = $agency['logo'] ?? '';
            $company_name = $agency['name'] ?? '';
            $first_letter = !empty($company_name) ? strtoupper(mb_substr($company_name, 0, 1)) : 'A';
            ?>
            <div class="agency-card mb-24">
                <div class="agent_preview_card">
                    <div class="agent_prev_row">
                        
                            <?php if (!empty($logo_url)) : ?>
                                <div class="agent_prev_logo">
                                    <img src="<?php echo esc_url($logo_url); ?>" alt="">
                                </div>
                            <?php else : ?>
                                <div class="agent_prev_logo_fallback">
                                    <?php echo esc_html($first_letter); ?>
                                </div>
                            <?php endif; ?>
                        <!-- Awards, Budget, Team Size -->
                        <div class="agent_prev_badges">
                            <ul class="agent_badg_list">
                                <li>
                                    <div class="button agent_score">
                                        <?php echo esc_html($agency['growth'] ?? '0'); ?>
                                    </div>
                                </li>
                                <!-- Budget -->
                                <li>
                                    <div class="agent_budget agent_prev_card">
                                        <div class="agent_budget_title agent_small_title">Budget</div>
                                        <div class="agent_budget_priz agent_small">
                                            <?php echo esc_html($agency['budget'] ?? '0 - 0'); ?>
                                        </div>
                                    </div>
                                </li>

                                <!-- Team Size -->
                                <li>
                                    <div class="agent_team_siz agent_prev_card">
                                        <div class="agent_team_title agent_small_title">Team size</div>
                                        <div class="agent_team_count agent_small">
                                            <?php echo !empty($agency['team']) && is_array($agency['team']) ? count($agency['team']) : 0; ?>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="agent_info_prev">
                        <div class="agent_info_data">
                            <h3 class="prev_info_title"><?php echo esc_html($company_name); ?></h3>
                            <?php if (!empty($agency['tagline'])) : ?>
                                <p class="prev_info_bio"><?php echo esc_html($agency['tagline']); ?></p>
                            <?php endif; ?>
                            <p class="prev_info_testi"><?php echo esc_html($agency['success'] ?? ''); ?></p>
                        </div>
                        <div class="agent_info_loca">
                            📍 <?php echo esc_html($agency['city'] ?? ''); ?>
                        </div>
                    </div>
                    <div class="awards-list">
                        <ul class="agent_badg_list">
                            <!-- Awards -->
                            <?php if (!empty($agency['awards']) && is_array($agency['awards'])) {
                                foreach ($agency['awards'] as $award) {
                                    echo '<li><img src="' . esc_url($award) . '" alt="Award"></li>';
                                }
                            } ?>
                        </ul>
                    </div>
                    <div class="card-actions">
                        <div class="card-actions-inner">
                            <a style="display:none;" href="" class="btn btn-outline button-outline button">Invite to Project</a>
                            <a href="<?php echo home_url('/agencies/' . $agency['slug']);?>" class="btn btn-gradient button primary">View Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php }
    } else {
        echo '<p>No agencies found</p>';
    }
    return ob_get_clean();
}



function agency_listing_cards() {
    ob_start();
    ?>
    <div class="agency_bottom_cards mt-80">
    <div class="container">
        <div class="agency_listing_cards blue-gradiant-bg border-1 mb-80 w-100 border-radius-16 d-flex flex-direction-column flex-wrap-wrap align-items-center justify-content-center m-auto text-white position-relative text-center p-112">
            <h3 class="mb-24 font-48 list_card_title text-white">Not sure who to pick?<br/>
            We have done the homework</h3>
            <p class="list_card_descrip text-white">Use our filters and reviews to find an agency that matches your budget,<br/> location, and growth goals. Or, let us recommend the top 3 for your project.</p>
            <button class="button primary">Get Custom Recommendations</button>
        </div>
    </div>
   <div class="agency_testi_cards mt-80">
    <?php 
   echo do_shortcode('[testimonial_carousel]');
   ?>
   </div>
   <div class="agency_bottom_cards">
       <style>
       .agency_bottom_cards_end{
    background: rgba(0, 82, 204,0.1);
    display: flex;
    width: 100%;
    flex-wrap: wrap;
    flex-direction: column;}
           
         .agency-section.agency-sectioncards {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
            font-family: Arial, sans-serif;
        }

        .agency-sectioncards .agency-content {
            background-color: transparent; /* Changed to transparent to remove the card background */
            text-align: center;
            max-width: 700px;
            /* Removed box-shadow and border-radius */
        }

        .agency-sectioncards .agency-title {
            font-size: 2.2rem;
            font-weight: bold;
            color: var(--text-dark);
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .agency-sectioncards .agency-description {
            font-size: 1.1rem;
            color: var(--text-light-gray);
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .agency-sectioncards .agency-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap; /* Allows buttons to wrap on smaller screens */
        }

        .agency-sectioncards .agency-button {
            display: inline-block;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: background-color 0.3s, border-color 0.3s, color 0.3s, transform 0.2s;
            white-space: nowrap; /* Prevents text from breaking inside buttons */
        }

        .agency-sectioncards .create-profile-button {
            background-color: var(--primary-color);
            color:#fff;
            border: 2px solid var(--primary-color);
        }

        .agency-sectioncards .add-agency-button {
            background-color: transparent;
            color:#0052cc;
            border: 2px solid #0052cc;
        }

        /* Hover Effects */
        .agency-sectioncards .create-profile-button:hover {
                background-color: #fff;
                border-color: #e55c00;
                transform: translateY(-2px);
                color: #e55c00;
        }

       .agency-sectioncards .add-agency-button:hover {
            background-color: #fff;
            border-color: #3879ff;
            transform: translateY(-2px);
        }

        /* Responsive adjustments */
        @media (max-width: 600px) {
            .agency-sectioncards .agency-content {
                padding: 30px 20px;
            }

            .agency-sectioncards .agency-title {
                font-size: 1.8rem;
            }

            .agency-sectioncards .agency-description {
                font-size: 1rem;
            }

            .agency-sectioncards .agency-buttons {
                flex-direction: column; /* Stack buttons vertically on small screens */
                align-items: center;
            }

            .agency-sectioncards .agency-button {
                width: 80%; /* Make buttons wider on small screens */
                max-width: 250px;
            }
        }
        .agency_listing_cards button.button:hover {
    background: #fff;
    color: #ff6600;
    border-color: #ff6600;
}
       </style>
    <div class="agency-section agency-sectioncards agency_bottom_cards_end mt-40">
        <div class="agency-content">
            <h2 class="agency-title">What agencies to find you?<br>Create your free SEO profile now</h2>
            <p class="agency-description">Take your first step towards growth and visibility today.</p>
            <div class="agency-buttons">
                <a href="<?php echo esc_url( home_url( '/join-us/' ) ); ?>
" class="agency-button create-profile-button">Create My Profile</a>
                <a href="<?php echo esc_url( home_url( '/join-us/' ) ); ?>
" class="agency-button add-agency-button">Add My Agency &rarr;</a>
            </div>
        </div>
    </div>
   </div>
   </div>
   <?php 
    return ob_get_clean();
}
add_shortcode( 'agency_listing_card', 'agency_listing_cards' );

function get_city_counts() {
    global $wpdb;

    $results = $wpdb->get_results("
        SELECT location_city, COUNT(*) as count 
        FROM agency_users 
        GROUP BY location_city
    ");

    $counts = [];
    foreach ($results as $row) {
        $counts[strtolower($row->location_city)] = (int) $row->count;
    }

    wp_send_json($counts); // return JSON
}

add_action('wp_ajax_get_city_counts', 'get_city_counts');
add_action('wp_ajax_nopriv_get_city_counts', 'get_city_counts');

/*
 * Agency AJAX filter handler
 */
function agency_filter_agencies() {
    $locations = isset($_POST['location']) ? (array) $_POST['location'] : [];
    $niche     = isset($_POST['niche']) ? (array) $_POST['niche'] : [];
    $offers    = isset($_POST['agency_offers']) ? (array) $_POST['agency_offers'] : [];
    $minTrust  = isset($_POST['minTrust']) ? intval($_POST['minTrust']) : 0;
    $maxTrust  = isset($_POST['maxTrust']) ? intval($_POST['maxTrust']) : 9999;
    $page      = isset($_POST['page']) ? intval($_POST['page']) : 1;

    $per_page  = 10;
    if ($page < 1) $page = 1;
    $offset    = ($page - 1) * $per_page;

    $locations = array_map('strtolower', $locations);
    $niche     = array_map('strtolower', $niche);
    $offers    = array_map('strtolower', $offers);

    $response = wp_remote_get(site_url('/wp-json/agency/v1/list'));
    $agencies = json_decode(wp_remote_retrieve_body($response), true);

    if (!is_array($agencies)) $agencies = [];

    foreach ($agencies as &$agency) {
        $agency['city']   = strtolower(trim($agency['city'] ?? $agency['location_city'] ?? ''));
        $agency['niche']  = !empty($agency['services']) ? array_map('strtolower', array_map('trim', $agency['services'])) : [];
        if (!empty($agency['offers'])) {
            if (is_string($agency['offers'])) {
                $agency['offers'] = [ strtolower(trim($agency['offers'])) ];
            } else {
                $agency['offers'] = array_map('strtolower', array_map('trim', $agency['offers']));
            }
        } else {
            $agency['offers'] = [];
        }
        $agency['growth'] = intval($agency['growth'] ?? 0);
    }
    unset($agency);

    // Apply filters
    $filtered = array_filter($agencies, function($agency) use ($locations, $niche, $offers, $minTrust, $maxTrust) {
        if (!empty($locations)) {
            $match = false;
            foreach ($locations as $loc) {
                if (strpos($agency['city'], $loc) !== false) {
                    $match = true;
                    break;
                }
            }
            if (!$match) return false;
        }

        if (!empty($niche)) {
            $match = false;
            foreach ($niche as $n) {
                foreach ($agency['niche'] as $service) {
                    if (strpos($service, $n) !== false) {
                        $match = true;
                        break 2;
                    }
                }
            }
            if (!$match) return false;
        }

        if (!empty($offers)) {
            $match = false;
            foreach ($offers as $o) {
                foreach ($agency['offers'] as $offer) {
                    if (strpos($offer, $o) !== false) {
                        $match = true;
                        break 2;
                    }
                }
            }
            if (!$match) return false;
        }

        $growth = intval($agency['growth'] ?? 0);
        if ($growth < $minTrust || $growth > $maxTrust) {
            return false;
        }

        return true;
    });

    $total_items    = count($filtered);
    $total_pages    = ceil($total_items / $per_page);
    $paged_agencies = array_slice($filtered, $offset, $per_page);

    // Separate HTML for cards & pagination
    ob_start();
    if (!empty($paged_agencies)) {
        echo render_agency_cards($paged_agencies);
    } else {
        echo '<div class="no-data-found">No agencies found.</div>';
    }
    $cards_html = ob_get_clean();

    $pagination_html = render_agency_pagination($total_items, $per_page, $page);

    // Send separate HTML parts
    wp_send_json_success([
        'cards'      => $cards_html,
        'pagination' => $pagination_html
    ]);
}
add_action('wp_ajax_agency_filter_agencies', 'agency_filter_agencies');
add_action('wp_ajax_nopriv_agency_filter_agencies', 'agency_filter_agencies');


function agency_hero_section() {
    ?>
    <style>
        section.agency-hero {
    margin-top: 0px;
    background: url(https://seoanalyst.in/wp-content/uploads/2025/09/seo-banner.webp);
    background-repeat: no-repeat;
    background-size: 100% 100%;
    height: 600px;
    padding: 50px 0;
    text-align:center;
}
.h-100{
    height: 100vh;
    
}img.banner-imgagency {
    position: absolute;
    bottom: 0px;
    width: 100%;
    height: auto;
    left:0;
}
.d-flex.banner-agency {
    flex-direction: column;
    align-items: center;
    padding:0px 20px;
}
.hero-buttons {
    z-index: 9999;
}p.text-white.text-halfwhite {
    color: rgba(255, 255, 255, 0.5);
}
@media only screen and (max-width:1024px) {
    img.banner-imgagency {
        display:none;
    }
     section.agency-hero {
         height:700px;
     }
     .banner-agency h1, .banner-agency h1 span {
        font-size: 35px;
    }
    .hero-buttons.d-flex {
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
    }
}
    </style>
    <section class="agency-hero mb-80 position-relative" >
        <div class="container">
            <div class="d-flex banner-agency">
            <h1 class="text-white">
                Discover <span class="top-title text-white">India’s Top</span><br/>
                Digital Marketing & SEO Agencies
            </h1>
            <p class="text-white">
                Find, compare, and connect with verified agencies <br/>+ build your own profile today.
            </p>
            <div class="d-flex">
                <div class="hero-buttons d-flex">
                    <a href="https://seoanalyst.in/join-us/" class="button">
                        Create My Profile
                    </a>
                    <a href="https://seoanalyst.in/join-us/" class="button button-transparent">
                        Add My Agency
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none">
                            <path d="M0.48346 6.00684L11.5817 5.98569M11.5817 5.98569L7.31568 1.12286M11.5817 5.98569L7.36763 10.4808" stroke="#F2F3E8" stroke-width="0.923077"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <p class="text-white text-halfwhite mt-12">
                Join 1000+ businesses and digital marketing agencies,<br/>
create your profile and get seen by top clients.
            </p>
        </div>
        </div>
        <img src="https://seoanalyst.in/wp-content/uploads/2025/09/shapes.png" alt="banner" class="banner-imgagency" />
    </section>
    <?php
}
add_shortcode('agency_listing_hero', 'agency_hero_section');

