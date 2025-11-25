<?php
/**
 * Plugin Name: Professionals Listing
 * Description: Displays SEO Professionals listing with filters and top Professionals (pixel-perfect design).
 * Version: 1.0
 * Author: Kaveri Sivashankar
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

function professionals_listing_enqueue_assets() {
  
}
add_action( 'wp_enqueue_scripts', 'professionals_listing_enqueue_assets' );
function professionals_listing_shortcode() {
    global $wpdb;
    ob_start();
     // Enqueue CSS
     wp_enqueue_style(
      'professionals-listing-style',
      plugin_dir_url( __FILE__ ) . 'css/professionals-list.css',
      array(),
      time()
  );
  // Enqueue JS
  wp_enqueue_script(
      'professionals-listing-script',
      plugin_dir_url( __FILE__ ) . 'js/professionals-list.js',
      array('jquery'), // dependencies (use [] if no dependencies)
      time(),
      true // load in footer
  );

   wp_localize_script('professionals-listing-script', 'seoajax', [
        'ajaxurl' => admin_url('admin-ajax.php')
    ]);
   ?>
   
<div class="container ">
    <div class="professional_list_cover d-flex gap-20">
        <div class="mobile_filter">
            Filter <i class="fa fa-filter" aria-hidden="true"></i>
        </div>
        <!-- professionals-sidebar -->
        <aside class="professionals-sidebar">
        
          <!-- Work Type -->
            <?php
            // Fetch all work types.
            $rows = $wpdb->get_col("SELECT open_for FROM professional_worktype WHERE open_for != ''");
            
            $work_type_counts = [];
            
            foreach ($rows as $row) {
                $types = array_map('trim', explode(',', $row)); // split comma-separated values
                foreach ($types as $type) {
                    if (!isset($work_type_counts[$type])) {
                        $work_type_counts[$type] = 0;
                    }
                    $work_type_counts[$type]++;
                }
            }
            
            // List of all possible work types
            $all_work_types = ['Full-Time','Part-Time','Consulting','Freelance','Internship'];
            ?>
            
            <div class="filter-group">
                <h3 class="mb-8">Work Type</h3>
                <?php foreach ($all_work_types as $type): 
                    $count = $work_type_counts[$type] ?? 0; // fallback to 0
                ?>
                <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0">
                    <span class="font-16 mb-0">
                        <input type="checkbox" data-filter="work_type" value="<?php echo esc_attr($type); ?>"> 
                        <?php echo esc_html($type); ?>
                    </span>
                    <span class="font-12 filter-count mb-0 p-4">(<?php echo $count; ?>)</span>
                </label>
                <?php endforeach; ?>
            </div>

        
        <!-- Niche Specialization -->
<?php
global $wpdb; // Ensure $wpdb is available

$all_keywords = ["Local SEO", "Technical SEO", "eCommerce SEO", "Programmatic SEO", "International SEO", "Enterprise SEO"];

// Normalize all predefined keywords
$normalized_keywords = array_map('strtolower', $all_keywords);

// Fetch specializations only for professionals with status = 1
$rows = $wpdb->get_col("
    SELECT pus.specializations
    FROM professional_users_skills pus
    INNER JOIN professional_users_status ps 
        ON pus.user_id = ps.user_id
    WHERE ps.status = 1
      AND pus.specializations IS NOT NULL 
      AND pus.specializations != ''
");

$keyword_counts = array_fill_keys($normalized_keywords, 0); // initialize all counts with 0

foreach ($rows as $row) {
    $values = array_map('trim', explode(',', $row));
    foreach ($values as $val) {
        $key = strtolower($val);
        if (in_array($key, $normalized_keywords, true)) { // only count if it’s in predefined list
            $keyword_counts[$key]++;
        }
    }
}

// Render with proper capitalization
if (!function_exists('format_skills')) {
    function format_skills($skill) {
        $special_cases = [
            'seo' => 'SEO',
            'ecommerce' => 'eCommerce',
        ];
        $words = explode(' ', $skill);
        foreach ($words as &$w) {
            $lw = strtolower($w);
            $w = $special_cases[$lw] ?? ucfirst($lw);
        }
        return implode(' ', $words);
    }
}
?>

<div class="filter-group">
    <h3 class="mb-8">Niche Specialization</h3>
    <?php foreach ($keyword_counts as $skill => $count): ?>
        <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0">
            <span class="font-16 mb-0">
                <input type="checkbox" data-filter="skills" value="<?php echo esc_attr(format_skills($skill)); ?>"> 
                <?php echo esc_html(format_skills($skill)); ?>
            </span>
            <span class="font-12 filter-count mb-0 p-4">(<?php echo $count; ?>)</span>
        </label>
    <?php endforeach; ?>
</div>



        
          <!-- Experience Level -->
          <div class="filter-group">
            <h3 class="mb-8">Experience Level</h3>
            <label class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="experience" value="0-1"> Beginner (0-2 years)</label>
            <label class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="experience" value="2-5"> Intermediate (2-5 years)</label>
            <label class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="experience" value="5-10"> Senior (5-10 years)</label>
            <label class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="experience" value="10+"> Expert / Leader (10+ years)</label>
          </div>
        
          <!-- Tools Mastered -->
          <div class="filter-group">
            <h3 class="mb-8">Tools Mastered</h3>
            <div class="checkbox-tags d-flex flex-wrap-wrap">
              <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="tools" value="Ahrefs"> <span class="tag mb-8">Ahrefs</span></label>
              <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="tools" value="SEMrush"> <span class="tag mb-8">SEMrush</span></label>
              <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="tools" value="GSC"> <span class="tag mb-8">GSC</span></label>
              <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="tools" value="WordPress"> <span class="tag mb-8">WordPress</span></label>
              <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="tools" value="GA4"> <span class="tag mb-8">GA4</span></label>
              <label class="d-flex align-items-center justify-content-space-between cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="tools" value="Surfer SEO"> <span class="tag mb-8">Surfer SEO</span></label>
            </div>
          </div>
        
          <!-- Availability -->
          <div class="filter-group">
            <h3 class="mb-8">Availability</h3>
            <label class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="availability" value="Available Now"> Available Now</label>
            <label  class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="availability" value="Booked"> Booked</label>
            <label class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" data-filter="availability" value="Next Available"> Next Available</label>
          </div>
        
          <!-- Pricing Model -->
          <div class="filter-group">
            <h3 class="mb-8">Pricing Model</h3>
            <label class="d-flex align-items-center cursor-pointer font-16 mb-0"><input type="checkbox" name="pricing" data-filter="pricing_model" value="Hourly"> Hourly</label>
            <label class="d-flex align-items-center  cursor-pointer font-16 mb-0"><input type="checkbox" name="pricing" data-filter="pricing_model" value="Retainer"> Retainer</label>
            <label class="d-flex align-items-center  cursor-pointer font-16 mb-0"><input type="checkbox" name="pricing" data-filter="pricing_model" value="Fixed"> Fixed</label>
          </div>
        
          <!-- Location Search -->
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
                  <input type="text" id="proffcitySearch" placeholder="Search here">
                  <div id="suggestions" class="suggestion-box"></div>
                </div>
            
                <div id="cityList" class="p-12"></div>
             </div>
            
        
          <!-- Sort By -->
          <div class="filter-group" style="display:none;">
            <h3 class="mb-24">Sort By</h3>
            <label><input type="radio" data-sort="best_match"> Best Match</label>
            <label><input type="radio" data-sort="most_hired"> Most Hired</label>
            <label><input type="radio" data-sort="recently_active"> Recently Active</label>
            <label><input type="radio" data-sort="fastest_response"> Fastest Response Time</label>
            <label><input type="radio" data-sort="highest_rated"> Highest Rated in Skill</label>
            <label><input type="radio" data-sort="newest_profile"> Newest Profile</label>
            <label><input type="radio" data-sort="rising_talent"> Rising Talents (&lt;3 years exp.)</label>
          </div>
        
        </aside>
        <main class="main">
        <?php
        $per_page = 10;
        $page     = isset($_POST['page']) ? intval($_POST['page']) : 1;
        if ($page < 1) $page = 1;
        $offset   = ($page - 1) * $per_page;
        
        // Fetch professionals
        $response = wp_remote_get('https://seoanalyst.in/wp-json/professionals/v1/list');
        $professionals = json_decode(wp_remote_retrieve_body($response), true);
        
        if (!empty($professionals) && is_array($professionals)) {
            $total_items = count($professionals);
            $total_pages = ceil($total_items / $per_page);
        
            $paged_pros = array_slice($professionals, $offset, $per_page);
        
            foreach ($paged_pros as $pro) {
                $data = [
                    'name'        => $pro['name'] ?? '',
                    'tagline'     => $pro['tagline'] ?? '',
                    'title'       => $pro['designation'] ?? '',
                    'img'         => $pro['profile_photo'] ?? 'https://seoanalyst.in/wp-content/uploads/2025/08/card_1.png',
                    'location'    => trim(($pro['city'] ?? '') . ', ' . ($pro['country'] ?? '')),
                    'availability'=> $pro['availability'] ?? '',
                    'brag_line'   => $pro['brag_line'] ?? '',
                    'slug'        => $pro['slug'] ?? '',
                    'work_type'   => !empty($pro['open_for']) ? explode(',', $pro['open_for']) : [],
                    'skills'      => !empty($pro['specializations']) ? explode(',', $pro['specializations']) : [],
                    'tags'        => !empty($pro['tools_platforms']) ? array_map('trim', explode(',', $pro['tools_platforms'])) : [],
                    'rating'      => $pro['rating'] ?? 0,
                    'reviews'     => $pro['reviews'] ?? 0,
                ];
                echo render_professional_markup($data);
            }
        
            // ✅ Call pagination method
            echo render_professionals_pagination($total_items, $per_page, $page);
        
        } else {
            echo '<div class="no-data-found">No professionals found.</div>';
        }
        ?>
        </main>
</div>
</div>

   <?php 
   return ob_get_clean();
}
add_shortcode( 'professionals_listing', 'professionals_listing_shortcode' );

/**
 * Render professional markup with api.
 */
function render_professional_markup($data = [], $top_skills_count = 3) {

    ob_start(); // Start output buffer
    ?>
    <div class="card">
    <div class="user-card-img">
				<?php
				$photo = $data['img'] ?? '';
				if ( ! empty( $photo ) ) {
					$photo = esc_url( $photo );
				} else {
					$photo = plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/user-placeholder.jpg';
				}
				?>
				<div class="user-image" style="background-image: url('<?= $photo ?>');">
					<span>
						Verified
						<svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
							<path d="M12.5098 5.84844C12.3173 5.64773 12.1188 5.44047 12.0537 5.28352C11.9957 5.14352 11.9913 4.85531 11.9875 4.60156C11.9793 4.05469 11.9689 3.37437 11.4855 2.89148C11.002 2.40859 10.3223 2.3993 9.77539 2.38945C9.52164 2.38563 9.23344 2.38125 9.09344 2.32328C8.93648 2.2582 8.72922 2.05969 8.52852 1.86719C8.14133 1.49586 7.65898 1.0332 7 1.0332C6.34102 1.0332 5.85867 1.49586 5.47148 1.86719C5.27078 2.05969 5.06352 2.2582 4.90656 2.32328C4.76656 2.38125 4.47836 2.38563 4.22461 2.38945C3.67773 2.40039 2.99742 2.40805 2.51562 2.89258C2.03383 3.37711 2.02344 4.05469 2.0125 4.60156C2.00867 4.85531 2.0043 5.14352 1.94633 5.28352C1.88125 5.44047 1.68273 5.64773 1.49023 5.84844C1.11891 6.23563 0.65625 6.7207 0.65625 7.37695C0.65625 8.0332 1.11891 8.51828 1.49023 8.9082C1.68273 9.10891 1.88125 9.31617 1.94633 9.47313C2.0043 9.61312 2.00867 9.90133 2.0125 10.1551C2.0207 10.702 2.03109 11.3823 2.51453 11.8652C2.99797 12.348 3.67773 12.3573 4.22461 12.3672C4.47836 12.371 4.76656 12.3754 4.90656 12.4334C5.06352 12.4984 5.27078 12.697 5.47148 12.8895C5.85867 13.258 6.34375 13.7207 7 13.7207C7.65625 13.7207 8.14133 13.258 8.52852 12.8867C8.72922 12.6942 8.93648 12.4957 9.09344 12.4306C9.23344 12.3727 9.52164 12.3683 9.77539 12.3645C10.3223 12.3562 11.0026 12.3459 11.4855 11.8624C11.9684 11.379 11.9777 10.6992 11.9875 10.1523C11.9913 9.89859 11.9957 9.61039 12.0537 9.47039C12.1188 9.31344 12.3173 9.10617 12.5098 8.90547C12.8811 8.51828 13.3438 8.03594 13.3438 7.37695C13.3438 6.71797 12.8811 6.23563 12.5098 5.84844ZM11.5626 7.99711C11.299 8.27055 11.0004 8.58336 10.8413 8.96836C10.687 9.34023 10.681 9.74273 10.6772 10.1327C10.6728 10.4258 10.6668 10.8277 10.5596 10.9344C10.4524 11.041 10.051 11.0476 9.75789 11.052C9.36797 11.058 8.96547 11.064 8.59359 11.216C8.21078 11.3752 7.89742 11.6737 7.62234 11.9373C7.42547 12.126 7.13125 12.4082 7 12.4082C6.86875 12.4082 6.57453 12.126 6.37984 11.9395C6.10641 11.6759 5.79359 11.3773 5.40859 11.2182C5.03672 11.064 4.63422 11.058 4.2443 11.0541C3.95117 11.0498 3.54922 11.0437 3.44258 10.9366C3.33594 10.8294 3.32938 10.428 3.325 10.1348C3.31898 9.74492 3.31297 9.34242 3.16094 8.97055C3.0018 8.58773 2.7032 8.27438 2.43961 7.9993C2.25094 7.80242 1.96875 7.5082 1.96875 7.37695C1.96875 7.2457 2.25094 6.95148 2.43742 6.7568C2.70102 6.48336 2.99961 6.17055 3.15875 5.78555C3.31297 5.41367 3.31898 5.01117 3.32281 4.62125C3.32937 4.32812 3.33594 3.92617 3.44531 3.82227C3.55469 3.71836 3.95391 3.70906 4.24703 3.70469C4.63695 3.69867 5.03945 3.69266 5.41133 3.54062C5.79414 3.38148 6.1075 3.08289 6.38258 2.8193C6.57453 2.62789 6.86875 2.3457 7 2.3457C7.13125 2.3457 7.42547 2.62789 7.62016 2.81437C7.89359 3.07797 8.20641 3.37656 8.59141 3.5357C8.96328 3.68992 9.36578 3.69594 9.7557 3.69977C10.0488 3.70414 10.4508 3.71016 10.5574 3.81734C10.6641 3.92453 10.6706 4.32594 10.675 4.61906C10.681 5.00898 10.687 5.41148 10.8391 5.78336C10.9982 6.16617 11.2968 6.47953 11.5604 6.75461C11.7469 6.9493 12.0291 7.24352 12.0291 7.37477C12.0291 7.50602 11.7491 7.80242 11.5626 7.99711ZM9.6518 5.60016C9.71298 5.66112 9.76152 5.73357 9.79464 5.81334C9.82776 5.89311 9.84481 5.97863 9.84481 6.065C9.84481 6.15137 9.82776 6.23689 9.79464 6.31666C9.76152 6.39643 9.71298 6.46888 9.6518 6.52984L6.5893 9.59234C6.52833 9.65352 6.45588 9.70207 6.37612 9.73519C6.29635 9.76831 6.21082 9.78536 6.12445 9.78536C6.03808 9.78536 5.95256 9.76831 5.87279 9.73519C5.79302 9.70207 5.72058 9.65352 5.65961 9.59234L4.34711 8.27984C4.28607 8.2188 4.23764 8.14633 4.20461 8.06657C4.17157 7.98681 4.15456 7.90133 4.15456 7.815C4.15456 7.72867 4.17157 7.64319 4.20461 7.56343C4.23764 7.48367 4.28607 7.4112 4.34711 7.35016C4.40815 7.28911 4.48062 7.24069 4.56038 7.20765C4.64014 7.17462 4.72562 7.15761 4.81195 7.15761C4.89828 7.15761 4.98377 7.17462 5.06352 7.20765C5.14328 7.24069 5.21575 7.28911 5.2768 7.35016L6.125 8.19727L8.7232 5.59852C8.78426 5.53761 8.85672 5.48933 8.93645 5.45645C9.01617 5.42356 9.1016 5.40671 9.18784 5.40687C9.27408 5.40702 9.35945 5.42417 9.43906 5.45733C9.51867 5.4905 9.59096 5.53903 9.6518 5.60016Z" fill="white"/>
						</svg>
					</span>
				</div>
				<div class="card-header mobile-only">
                    <h4><?php echo esc_html($data['name'] ?? ''); ?></h4>
                    <span><?php echo esc_html($data['title'] ?? ''); ?></span>
                    <p class="tag-line"><?php echo esc_html($data['tagline'] ?? ''); ?></p>
                </div>
			</div>
    <div class="card-body">
        <div class="card-header d-flex flex-wrap-wrap mb-8 flex-direction-column desktop-only">
            <h4><?php echo esc_html($data['name'] ?? ''); ?></h4>
            <span><?php echo esc_html($data['title'] ?? ''); ?></span>
            <p class="tag-line"><?php echo esc_html($data['brag_line'] ?? ''); ?></p>
        </div>

        <div class="tags">
            <ul>
                <?php if (!empty($data['location'])): ?>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
<g clip-path="url(#clip0_1283_5767)">
<path d="M9.48633 10.0625C10.729 10.0625 11.7363 9.05514 11.7363 7.8125C11.7363 6.56986 10.729 5.5625 9.48633 5.5625C8.24369 5.5625 7.23633 6.56986 7.23633 7.8125C7.23633 9.05514 8.24369 10.0625 9.48633 10.0625Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.1113 7.8125C15.1113 12.875 9.48633 16.8125 9.48633 16.8125C9.48633 16.8125 3.86133 12.875 3.86133 7.8125C3.86133 6.32066 4.45396 4.88992 5.50885 3.83502C6.56374 2.78013 7.99449 2.1875 9.48633 2.1875C10.9782 2.1875 12.4089 2.78013 13.4638 3.83502C14.5187 4.88992 15.1113 6.32066 15.1113 7.8125Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_1283_5767">
<rect width="18" height="18" fill="white" transform="translate(0.486328 0.5)"/>
</clipPath>
</defs>
</svg><?php echo esc_html($data['location']); ?></li>
                <?php endif; ?>

                <?php if (!empty($data['availability'])): ?>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
									<path d="M7.92841 6.26033C7.92841 5.9609 8.17122 5.71829 8.47091 5.71829C8.77032 5.71829 9.01313 5.9609 9.01313 6.26033V9.55924L11.2731 10.5518C11.5468 10.6723 11.6712 10.9916 11.5506 11.2651C11.43 11.5389 11.1104 11.6629 10.8367 11.5424L8.28005 10.4196C8.07469 10.3425 7.92841 10.1444 7.92841 9.91222V6.26033ZM2.25375 6.19448C2.23899 6.14312 2.23106 6.08876 2.23106 6.03275L2.23543 4.02717C2.23543 3.7037 2.49766 3.4417 2.82141 3.4417C3.14488 3.4417 3.40739 3.7037 3.40739 4.02717L3.40574 4.78831C3.7542 4.32523 4.15909 3.90738 4.61106 3.54442C5.06989 3.17642 5.58368 2.86033 6.14723 2.60898C7.91364 1.82188 9.83044 1.82407 11.502 2.46391C13.1609 3.09883 14.5798 4.36184 15.3714 6.10433C15.3867 6.13192 15.3995 6.16088 15.4099 6.19093C16.178 7.94353 16.1709 9.84091 15.5357 11.4968C14.9251 13.0893 13.7346 14.4599 12.0959 15.2664C12.0855 15.2724 12.0751 15.2779 12.0642 15.2834C11.724 15.4511 11.368 15.591 11.0049 15.7014C10.8692 15.7413 10.7281 15.7284 10.6034 15.6615C10.1906 15.4394 10.2518 14.8293 10.7 14.693C10.94 14.6192 11.1736 14.5326 11.4019 14.4307C11.4131 14.425 11.4249 14.4198 11.4366 14.4149C11.4913 14.39 11.5457 14.3643 11.5996 14.3378C11.6141 14.3307 11.6288 14.3242 11.6439 14.3184C13.028 13.6327 14.0343 12.4713 14.5516 11.1225C15.0966 9.70076 15.0996 8.07248 14.431 6.57478L14.4308 6.57424C13.7619 5.07654 12.5484 3.99138 11.1271 3.44744C9.70411 2.90267 8.07469 2.89994 6.57571 3.56792C6.10809 3.77585 5.66925 4.04315 5.27004 4.36321C4.88284 4.67403 4.5364 5.03238 4.23891 5.42979L4.70649 5.40329C5.02996 5.38553 5.30696 5.63333 5.32473 5.9568C5.3425 6.28 5.0945 6.55675 4.77075 6.57451L2.86461 6.68215C2.56328 6.69854 2.30242 6.48517 2.25375 6.19448ZM8.75227 15.9997C9.23216 16.0147 9.48208 15.4383 9.1422 15.0987C9.04458 15.0044 8.92618 14.9525 8.79055 14.9468C8.46462 14.9361 8.14852 14.8998 7.82833 14.8372C7.6227 14.7979 7.42255 14.8766 7.29813 15.0446C7.07528 15.3577 7.24426 15.794 7.62216 15.8702C7.99473 15.9439 8.37268 15.9872 8.75227 15.9997ZM5.49508 15.0648C5.81637 15.2503 6.22079 15.0626 6.28286 14.696C6.31649 14.4782 6.21887 14.2698 6.02965 14.1567C5.74883 13.993 5.48743 13.8095 5.23696 13.6026C4.86071 13.2928 4.30289 13.6114 4.37946 14.093C4.4016 14.2214 4.46285 14.3277 4.56239 14.4121C4.85497 14.6547 5.1669 14.873 5.49508 15.0648ZM3.07051 12.7065C3.31332 13.092 3.89547 13.0117 4.02426 12.5743C4.06555 12.4279 4.04504 12.2784 3.96492 12.1489C3.79293 11.8749 3.645 11.5883 3.51895 11.2903C3.34942 10.8876 2.78887 10.8539 2.57395 11.2345C2.49356 11.3752 2.48371 11.5482 2.5466 11.6973C2.69317 12.0462 2.86926 12.3861 3.07051 12.7065ZM2.01805 9.49122C2.035 9.72699 2.20426 9.92042 2.43559 9.96959C2.78121 10.0387 3.09156 9.76852 3.06969 9.4169C3.04645 9.09261 3.04973 8.77379 3.07844 8.44977C3.09457 8.25743 3.01035 8.07657 2.85121 7.96702C2.51707 7.74163 2.06672 7.95336 2.02871 8.35415C1.9944 8.73226 1.99083 9.11253 2.01805 9.49122Z" fill="#151515"></path>
								</svg><?php echo esc_html($data['availability']); ?></li>
                <?php endif; ?>

                <?php if (!empty($data['work_type']) && is_array($data['work_type'])): ?>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
									<path d="M11.0537 3.19531C11.2494 3.19538 11.4271 3.27449 11.5566 3.40234C11.6848 3.52898 11.7666 3.70616 11.7666 3.90137V4.7666H15.2051C15.4647 4.76667 15.7005 4.87162 15.8721 5.04102C16.0423 5.20924 16.1504 5.44392 16.1504 5.70215V13.8701C16.1503 14.1281 16.0436 14.3619 15.8721 14.5312C15.7017 14.6994 15.4648 14.8046 15.2051 14.8047H2.79395C2.53433 14.8047 2.29856 14.7006 2.12695 14.5312L2.12598 14.5303C1.95627 14.3601 1.84961 14.1264 1.84961 13.8682V5.70117C1.84961 5.44313 1.95645 5.2095 2.12793 5.04004C2.29813 4.87201 2.53388 4.76565 2.79395 4.76562H6.23242V3.90137C6.23242 3.70658 6.3122 3.53023 6.44141 3.40234C6.57042 3.27355 6.74999 3.19534 6.94531 3.19531H11.0537ZM9.5166 8.84961C9.70845 8.84961 9.88588 8.92611 10.0127 9.05273H10.0117C10.139 9.17846 10.2178 9.35235 10.2178 9.54395V11.6963C10.2178 11.888 10.1391 12.0627 10.0117 12.1885C9.88439 12.3141 9.70887 12.3906 9.5166 12.3906H8.48242C8.2902 12.3906 8.11462 12.3141 7.9873 12.1885C7.85994 12.0627 7.78125 11.888 7.78125 11.6963V9.54492C7.78131 9.35381 7.86002 9.17792 7.98828 9.05273C8.11497 8.92818 8.28985 8.84961 8.48242 8.84961H9.5166ZM8.57422 11.6045H9.4248V9.63672H8.57422V11.6045ZM7.02637 4.75586H10.9727V3.98242H7.02637V4.75586ZM7.61523 11.0664L7.45801 11.0596C5.69549 10.9798 4.37431 10.7715 2.64258 10.3008V13.8672C2.64258 13.9065 2.65853 13.943 2.68652 13.9707C2.71457 13.9984 2.75227 14.0156 2.79395 14.0156H15.2041C15.2456 14.0155 15.2836 13.9983 15.3115 13.9707C15.3394 13.943 15.3555 13.9065 15.3555 13.8672V10.3027C13.6331 10.7722 12.3868 10.9798 10.627 11.0596L10.4707 11.0664V10.2793L10.6133 10.2725C12.3766 10.1904 13.6118 9.97666 15.3555 9.4873V5.70117C15.3555 5.66193 15.3394 5.62531 15.3115 5.59766C15.2836 5.57004 15.2456 5.55285 15.2041 5.55273H2.79395C2.75227 5.55276 2.71457 5.56997 2.68652 5.59766C2.65855 5.62533 2.64258 5.66185 2.64258 5.70117V9.4873C4.39174 9.97748 5.7043 10.1915 7.47168 10.2725L7.61523 10.2793V11.0664Z" fill="black" stroke="black" stroke-width="0.3"></path>
								</svg><?php echo esc_html(implode(', ', $data['work_type'])); ?></li>
                <?php endif; ?>

                <?php if (!empty($data['skills']) && is_array($data['skills'])): ?>
                    <?php
                    $top_skills = array_slice($data['skills'], 0, $top_skills_count);
                    ?>
                    <li><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
									<path d="M11.0537 3.19531C11.2494 3.19538 11.4271 3.27449 11.5566 3.40234C11.6848 3.52898 11.7666 3.70616 11.7666 3.90137V4.7666H15.2051C15.4647 4.76667 15.7005 4.87162 15.8721 5.04102C16.0423 5.20924 16.1504 5.44392 16.1504 5.70215V13.8701C16.1503 14.1281 16.0436 14.3619 15.8721 14.5312C15.7017 14.6994 15.4648 14.8046 15.2051 14.8047H2.79395C2.53433 14.8047 2.29856 14.7006 2.12695 14.5312L2.12598 14.5303C1.95627 14.3601 1.84961 14.1264 1.84961 13.8682V5.70117C1.84961 5.44313 1.95645 5.2095 2.12793 5.04004C2.29813 4.87201 2.53388 4.76565 2.79395 4.76562H6.23242V3.90137C6.23242 3.70658 6.3122 3.53023 6.44141 3.40234C6.57042 3.27355 6.74999 3.19534 6.94531 3.19531H11.0537ZM9.5166 8.84961C9.70845 8.84961 9.88588 8.92611 10.0127 9.05273H10.0117C10.139 9.17846 10.2178 9.35235 10.2178 9.54395V11.6963C10.2178 11.888 10.1391 12.0627 10.0117 12.1885C9.88439 12.3141 9.70887 12.3906 9.5166 12.3906H8.48242C8.2902 12.3906 8.11462 12.3141 7.9873 12.1885C7.85994 12.0627 7.78125 11.888 7.78125 11.6963V9.54492C7.78131 9.35381 7.86002 9.17792 7.98828 9.05273C8.11497 8.92818 8.28985 8.84961 8.48242 8.84961H9.5166ZM8.57422 11.6045H9.4248V9.63672H8.57422V11.6045ZM7.02637 4.75586H10.9727V3.98242H7.02637V4.75586ZM7.61523 11.0664L7.45801 11.0596C5.69549 10.9798 4.37431 10.7715 2.64258 10.3008V13.8672C2.64258 13.9065 2.65853 13.943 2.68652 13.9707C2.71457 13.9984 2.75227 14.0156 2.79395 14.0156H15.2041C15.2456 14.0155 15.2836 13.9983 15.3115 13.9707C15.3394 13.943 15.3555 13.9065 15.3555 13.8672V10.3027C13.6331 10.7722 12.3868 10.9798 10.627 11.0596L10.4707 11.0664V10.2793L10.6133 10.2725C12.3766 10.1904 13.6118 9.97666 15.3555 9.4873V5.70117C15.3555 5.66193 15.3394 5.62531 15.3115 5.59766C15.2836 5.57004 15.2456 5.55285 15.2041 5.55273H2.79395C2.75227 5.55276 2.71457 5.56997 2.68652 5.59766C2.65855 5.62533 2.64258 5.66185 2.64258 5.70117V9.4873C4.39174 9.97748 5.7043 10.1915 7.47168 10.2725L7.61523 10.2793V11.0664Z" fill="black" stroke="black" stroke-width="0.3"></path>
								</svg><?php echo 'Top ' . count( $top_skills ) . ' Skills'; ?></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="prof-tagline">
           <?php echo $data['brag_line']; ?>
        </div>
        
        <div class="prof-platforms">
           <?php
           echo render_tools_platforms($data['tags']);?>
        </div>
    </div>
     <div class="card-actions">
        <div class="card-actions-inner">
            <a style="display:none;" href="" class="btn btn-outline button-outline button">Invite to Project</a>
            <a href="<?php echo home_url('/professionals/' . $data['slug']).'/';?>" class="btn btn-gradient button primary">View Profile</a>
        </div>
    </div>
</div>
<?php
return ob_get_clean(); // Return HTML instead of echo
}




function get_proff_city_counts() {
    global $wpdb;

    $results = $wpdb->get_results("
        SELECT city, COUNT(*) as count 
        FROM professional_users 
        GROUP BY city
    ");

    $counts = [];
    foreach ($results as $row) {
        $counts[strtolower($row->city)] = (int) $row->count;
    }

    wp_send_json($counts); // return JSON
}

add_action('wp_ajax_get_proff_city_counts', 'get_proff_city_counts');
add_action('wp_ajax_nopriv_get_proff_city_counts', 'get_proff_city_counts');

function professional_filter_sidebar() {
    $filters   = isset($_POST['filters']) ? (array) $_POST['filters'] : [];
    $page      = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $per_page  = 10;
    if ($page < 1) $page = 1;
    $offset    = ($page - 1) * $per_page;

    // Fetch professionals from API
    $response = wp_remote_get('https://seoanalyst.in/wp-json/professionals/v1/list');
    $professionals = json_decode(wp_remote_retrieve_body($response), true);

    if (!is_array($professionals)) {
        $professionals = [];
    }

    // Normalize API response
    $normalized = array_map(function($pro) {
        return [
            'name'         => $pro['name'] ?? '',
            'title'        => $pro['designation'] ?? '',
            'img'          => $pro['profile_photo'] ?? 'https://seoanalyst.in/wp-content/uploads/2025/08/card_1.png',
            'city'         => $pro['city'] ?? '',
            'country'      => $pro['country'] ?? '',
            'location'     => trim(($pro['city'] ?? '') . ', ' . ($pro['country'] ?? '')),
            'availability' => $pro['availability'] ?? '',
            'brag_line'    => $pro['brag_line'] ?? '',
            'slug'         => $pro['slug'] ?? '',
            'work_type'    => !empty($pro['open_for']) ? array_map('trim', explode(',', $pro['open_for'])) : [],
            'skills'       => !empty($pro['specializations']) ? array_map('trim', explode(',', $pro['specializations'])) : [],
            'tags'         => !empty($pro['tools_platforms']) ? array_map('trim', explode(',', $pro['tools_platforms'])) : [],
            'rating'       => $pro['rating'] ?? 0,
            'reviews'      => $pro['reviews'] ?? 0,
            'experience'   => $pro['years_of_exp'] ?? '',
            'pricing_model'=> !empty($pro['pricing_model']) ? array_map('trim', explode(',', $pro['pricing_model'])) : [],
        ];
    }, $professionals);

    // Apply filters
    $filtered = array_values(array_filter($normalized, function($pro) use ($filters) {
		// Your filtering logic remains the same...
		if (!empty($filters['location'])) {
			$selected = array_map('strtolower', $filters['location']);
			$city     = strtolower($pro['city'] ?? '');
			$country  = strtolower($pro['country'] ?? '');
			if (!in_array($city, $selected) && !in_array($country, $selected)) return false;
		}
		if (!empty($filters['work_type']) && !empty($pro['work_type'])) {
            $work_type = array_map('strtolower', $pro['work_type']);
            if (count(array_intersect(array_map('strtolower', $filters['work_type']), $work_type)) === 0) 
                return false;
        }
		if (!empty($filters['tools']) && !empty($pro['tags'])) {
			$tools    = array_map('strtolower', $pro['tags']);
			$selected = array_map('strtolower', $filters['tools']);
			if (count(array_intersect($selected, $tools)) === 0) return false;
		}
		if (!empty($filters['experience']) && !empty($pro['experience'])) {
			if (!in_array($pro['experience'], $filters['experience'])) return false;
		}
		if (!empty($filters['availability']) && !empty($pro['availability'])) {
			if (!in_array(strtolower($pro['availability']), array_map('strtolower', $filters['availability']))) return false;
		}
		if (!empty($filters['pricing_model']) && !empty($pro['pricing_model'])) {
			$pricing = array_map('strtolower', $pro['pricing_model']);
			if (count(array_intersect(array_map('strtolower', $filters['pricing_model']), $pricing)) === 0) return false;
		}
		if (!empty($filters['skills']) && !empty($pro['skills'])) {
			$skills = array_map('strtolower', $pro['skills']);
			$selected = array_map('strtolower', $filters['skills']);
			if (count(array_intersect($selected, $skills)) === 0) return false;
		}

		return true;
	}));

    $total_items = count($filtered);
    $total_pages = ceil($total_items / $per_page);

    // Apply pagination after filtering
    $paged_pros = array_slice($filtered, $offset, $per_page);

    ob_start();
    if (!empty($paged_pros)) {
        foreach ($paged_pros as $pro) {
            echo render_professional_markup($pro);
        }

        // Add pagination
        echo render_professionals_pagination($total_items, $per_page, $page);
    } else {
        echo '<div class="no-data-found">No professionals found.</div>';
    }
    $html = ob_get_clean();

    wp_send_json_success($html);
}
add_action('wp_ajax_professional_filter_sidebar', 'professional_filter_sidebar');
add_action('wp_ajax_nopriv_professional_filter_sidebar', 'professional_filter_sidebar');

// Register Hero Section Shortcode
function seo_top_hero_section_shortcode($atts) {
    // Shortcode attributes (optional)
    $atts = shortcode_atts([], $atts, 'hero_section');

    ob_start(); // Start output buffering
    ?>
    <div class="container" style="">
    <div class="inner-page-hero-inner" style="">
        <div class="hero-left">
            <h1 class="top-title">Find India’s Best<br/>SEO Professionals</h1>
            <p class="hero-left-para">Browse top-rated experts at every level - verified by tools,
endorsed by results, available for every kind of SEO project.</p>
            <div class="hero-buttons">
               <ul class="hero_btn_list">
                 <li>Updated hourly</li>
                 <li>Open to all</li>
                 <li>In-house</li>
                 <li>Freelancers</li>
                 <li>Leaders</li>
                 <li>Rising Starts</li>
            </div>
        </div>

        <div class="hero-right">
            <img decoding="async" src="https://seoanalyst.in/wp-content/uploads/2025/08/Group-60353.png" alt="Hero Image">
        </div>
    </div>
      </div>
    <?php
    return ob_get_clean(); // Return buffered content
}
add_shortcode('top_hero_section', 'seo_top_hero_section_shortcode');


/**
 * Generate professional pagination markup
 *
 * @param int $total_items Total number of items
 * @param int $per_page    Items per page
 * @param int $current     Current page
 * @return string          Pagination HTML
 */
function render_professionals_pagination($total_items, $per_page = 10, $current = 1) {
    $total_pages = ceil($total_items / $per_page);
    if ($total_pages <= 1) return ''; // no pagination needed

    ob_start();
    echo '<nav class="list-pagination">';

    // Prev button
    if ($current > 1) {
        echo '<button class="pagination-btn prev" data-page="' . ($current - 1) . '"> << Prev</button>';
    } else {
        echo '<button class="pagination-btn prev disabled" disabled><< Prev</button>';
    }

    // Numbered pages with ellipsis
    $range = 2; // how many pages before/after current page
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


