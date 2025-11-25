<?php

global $wpdb;

// Get slug from query var
$slug = get_query_var('agency_slug');

if (!$slug) {
    echo '<p>Agency not found.</p>';
    get_footer();
    exit;
}

// Fetch agency user status first
$status_row = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM agency_user_status WHERE slug = %s AND status = 1 LIMIT 1",
        $slug
    ),
    ARRAY_A
);

if (!$status_row) {
    echo '<p>Agency not found or inactive.</p>';
    get_footer();
    exit;
}

$user_id = $status_row['user_id'];

// Fetch agency main info
$agency = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM agency_users WHERE user_id = %d",
        $user_id
    ),
    ARRAY_A
);

// Fetch achievements
$achievements = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM agency_user_achivement WHERE user_id = %d",
        $user_id
    ),
    ARRAY_A
);

// Fetch case studies
$showcases = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM agency_user_profile_showcase WHERE user_id = %d",
        $user_id
    ),
    ARRAY_A
);

// Fetch team members
$team = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM agency_user_teams WHERE user_id = %d",
        $user_id
    ),
    ARRAY_A
);

// Fetch trust & social proof
$trust = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM agency_user_trust_social WHERE user_id = %d",
        $user_id
    ),
    ARRAY_A
);

// Unserialize columns if needed
$agency['services'] = !empty($agency['services']) ? maybe_unserialize($agency['services']) : [];
$agency['keywords'] = !empty($agency['keywords']) ? maybe_unserialize($agency['keywords']) : [];
$achievements['award_docus'] = !empty($achievements['award_docus']) ? maybe_unserialize($achievements['award_docus']) : [];
$achievements['certifications'] = !empty($achievements['certifications']) ? maybe_unserialize($achievements['certifications']) : [];
$trust['testimonials'] = !empty($trust['testimonials']) ? maybe_unserialize($trust['testimonials']) : [];
$trust['client_logos'] = !empty($trust['client_logos']) ? maybe_unserialize($trust['client_logos']) : [];
?>

<?php

// ✅ Get data safely from your existing $agency array
$meta_agency_name  = !empty($agency['company_name']) ? esc_html($agency['company_name']) : 'Top SEO Agency';
$meta_agency_city  = !empty($agency['location_city']) ? esc_html($agency['location_city']) : '';
$meta_agency_services = !empty($agency['services']) ? implode(', ', array_map('ucwords', $agency['services'])) : 'SEO and digital marketing services';

// ✅ Build dynamic title and meta description
$meta_title = sprintf(
    '%s - SEO Agency in %s | Explore Profile | SEOAnalyst.in',
    $meta_agency_name,
    $meta_agency_city
);

$meta_description = sprintf(
    'Discover %s, an SEO agency in %s specializing in %s. Explore clients, team & results. List your agency free today.',
    $meta_agency_name,
    $meta_agency_city,
    $meta_agency_services
);

// ✅ Replace the <title> tag dynamically
add_filter('pre_get_document_title', function($title) use ($meta_title) {
    return $meta_title;
});

// ✅ Add <meta name="description"> dynamically in the <head>
add_action('wp_head', function() use ($meta_description) {
    echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
}, 1);

get_header(); ?>
<style>
    :root {
        --primary-color: #007bff;
        --secondary-color: #6c757d;
        --border-color: #e9ecef;
        --bg-light: #f8f9fa;
        --card-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }
    
    body {
        background-color: var(--bg-light);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    
    .agency-profile {
        background: #fff;
        padding: 30px;
        margin-top: 120px;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
    }
    
    .profile-header {
        text-align: center;
        padding-bottom: 30px;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 30px;
    }
    
    .agency-logo {
        width: 150px;
        height: 150px;
        object-fit: contain;
        border-radius: 50%;
        border: 2px solid var(--primary-color);
        padding: 5px;
        background: #fff;
    }
    
    .profile-header h1 {
        margin-top: 15px;
        font-size: 2.5rem;
        font-weight: 600;
        color: #333;
    }
    
    .profile-header p {
        color: var(--secondary-color);
        font-size: 1.1rem;
        margin: 5px 0;
    }
    
    .section-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #333;
        margin-top: 40px;
        margin-bottom: 20px;
        padding-bottom: 10px;
    }
    
    .section-content p {
        line-height: 1.7;
    }
    
    .section-content .list-inline {
        padding: 0;
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .section-content .list-inline li {
        background-color: var(--primary-color);
        color: #fff;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
    }
    
    .team-container {
        display: grid;
        gap: 30px;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
    
    .team-member {
        background: #fff;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        align-items: center;
        overflow: hidden;
        transition: transform 0.3s ease-in-out;
    }
    
    .team-member:hover {
        transform: translateY(-5px);
    }
    
    .team-photo img {
        width: 100%;
        height: 90px;
        object-fit: cover;
    }
    h4.team-name {
        font-size: 20px;
        margin: 0;
    }
    p.team-role {
        font-style: italic;
        font-size: 14px;
        color: #909090;
    }
    .team-info, .case-study-info {
        padding: 0px;
        flex: 1;
        text-align: left;
    }
    
    .case-study-info {
        text-align: left;
    }
    
    .case-study-info p {
        font-size: 0.95rem;
        color: #555;
    }
    
    .case-study-info a.btn {
        display: inline-block;
        margin-top: 15px;
        padding: 8px 20px;
        background-color: var(--primary-color);
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s;
    }
    
    .case-study-info a.btn:hover {
        background-color: var(--secondary-color);
    }
    
    .awards-certs {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .award-card, .cert-card {
        background: var(--bg-light);
        padding: 15px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        flex: 1;
        min-width: 250px;
    }
    
    .testimonial-card {
        background: #fff;
        padding: 25px;
        border-left: 5px solid var(--primary-color);
        border-radius: 8px;
        font-style: italic;
        color: #555;
        margin-bottom: 20px;
        position: relative;
    }
    
    .testimonial-card::before {
        content: '“';
        font-size: 4rem;
        color: var(--primary-color);
        position: absolute;
        top: 0;
        left: 10px;
        opacity: 0.2;
    }
    .profile-header-info {
        text-align: left;
    }
    h2.section-title {
        border-left: 5px solid red;
        padding-left: 14px;
    }
    .section-row-col .section-content {
        width: 50%;
    }
ul.social-share-icons.list-inline li a img {
    width: 24px;
    height: 24px;
    border: 0px;
    border-radius: 0px;
    transition:0.5s ease all;
}ul.social-share-icons.list-inline li:hover a img {
    transform: scale(1.5);
    transition:0.5s ease all;
}
.profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
    border-bottom: 2px solid #eee;
    padding-bottom: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap; /* Optional: allows wrapping if needed */
}

/* 🔹 Mobile View: Stack elements vertically */
@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        align-items: flex-start; /* Align items to left instead of center */
        gap: 15px;
    }

    .profile-header .social-share-icons {
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: flex-start;
        gap: 10px;
    }

    .profile-header .social-share-icons li {
        display: inline-flex;
        margin-bottom: 8px;
    }
}

</style>

<div class="container">
    <div class="agency-profile">
        <div class="profile-header">
            <?php if (!empty($agency['logo'])): ?>
                <img src="<?php echo esc_url($agency['logo']); ?>" alt="<?php echo esc_attr($agency['company_name']); ?> Logo" class="agency-logo">
            <?php endif; ?>
            <div class="profile-header-info">
            <h1><?php echo esc_html($agency['company_name']); ?></h1>
            <p><?php echo esc_html($agency['tagline']); ?></p>
            <p><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
                <g clip-path="url(#clip0_1283_5767)">
                <path d="M9.48633 10.0625C10.729 10.0625 11.7363 9.05514 11.7363 7.8125C11.7363 6.56986 10.729 5.5625 9.48633 5.5625C8.24369 5.5625 7.23633 6.56986 7.23633 7.8125C7.23633 9.05514 8.24369 10.0625 9.48633 10.0625Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M15.1113 7.8125C15.1113 12.875 9.48633 16.8125 9.48633 16.8125C9.48633 16.8125 3.86133 12.875 3.86133 7.8125C3.86133 6.32066 4.45396 4.88992 5.50885 3.83502C6.56374 2.78013 7.99449 2.1875 9.48633 2.1875C10.9782 2.1875 12.4089 2.78013 13.4638 3.83502C14.5187 4.88992 15.1113 6.32066 15.1113 7.8125Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <defs>
                <clipPath id="clip0_1283_5767">
                <rect width="18" height="18" fill="white" transform="translate(0.486328 0.5)"/>
                </clipPath>
                </defs>
                </svg> <?php echo esc_html($agency['location_city']); ?></p>
            <?php if (!empty($agency['website_url'])): ?>
                <p><strong>Website:</strong> <a href="<?php echo esc_url($agency['website_url'].'?utm_referral=seoanalyst.in'); ?>" target="_blank"><?php echo esc_url($agency['website_url']); ?></a></p>
            <?php endif; ?>
            
            <?php
// ✅ Get current agency profile URL & title dynamically
$profile_url   = urlencode(home_url($_SERVER['REQUEST_URI']));
$profile_title = urlencode(esc_html($agency['company_name']));
?>

<ul class="social-share-icons list-inline" style="display:flex;gap:10px;align-items:center;">
    <li><strong>Share this agency on:</strong></li>

    <!-- LinkedIn -->
    <li>
        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $profile_url; ?>&title=<?php echo $profile_title; ?>" target="_blank" aria-label="Share on LinkedIn">
            <img src="https://seoanalyst.in/wp-content/uploads/2025/07/linkedin.png" alt="linkedin">
        </a>
    </li>

    <!-- Instagram -->
    <li>
        <a href="https://www.instagram.com/?url=<?php echo $profile_url; ?>" target="_blank" aria-label="Share on Instagram">
            <img src="https://seoanalyst.in/wp-content/uploads/2025/07/instagram.png" alt="instagram">
        </a>
    </li>

    <!-- Facebook -->
    <li>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $profile_url; ?>" target="_blank" aria-label="Share on Facebook">
            <img src="https://seoanalyst.in/wp-content/uploads/2025/09/facebook.webp" alt="facebook">
        </a>
    </li>

    <!-- Twitter (X) -->
    <li>
        <a href="https://twitter.com/intent/tweet?url=<?php echo $profile_url; ?>&text=<?php echo $profile_title; ?>" target="_blank" aria-label="Share on X (Twitter)">
            <img src="https://seoanalyst.in/wp-content/uploads/2025/09/twitter-scaled.jpg" alt="twitter">
        </a>
    </li>

    <!-- WhatsApp -->
    <li>
        <a href="https://wa.me/?text=<?php echo $profile_title . '%20' . $profile_url; ?>" target="_blank" aria-label="Share on WhatsApp">
            <img src="https://seoanalyst.in/wp-content/uploads/2025/07/whatsapp.png" alt="whatsapp">
        </a>
    </li>
</ul>


            </div>
        </div>
        
            <div class="section-content">
                <h2 class="section-title">About Us</h2>
                <p><?php echo nl2br(esc_html($achievements['boldest_success_story'])); ?></p>
                <p><strong>Founded:</strong> <?php echo esc_html($agency['year_founded']); ?> &nbsp;|&nbsp; <strong>Team Size:</strong> <?php echo esc_html($agency['team_size']); ?></p>
            </div>
        <div class="section-row-col d-flex">
            <?php if (!empty($agency['services'])): ?>
                <div class="section-content">
                    <h2 class="section-title">Services</h2>
                    <ul class="list-inline">
                        <?php foreach ($agency['services'] as $service): ?>
                            <li><?php echo esc_html(ucwords($service)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
    
           <?php if (!empty($agency['keywords'])): ?>
            <div class="section-content">
                <h2 class="section-title">Keywords</h2>
                <ul class="list-inline">
                    <?php 
                    // Convert comma-separated string to array
                    $keywords = array_map('trim', explode(',', $agency['keywords']));
        
                    // Loop through each keyword
                    foreach ($keywords as $keyword): ?>
                        <li><?php echo esc_html(ucwords($keyword)); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        </div>

        <?php if (!empty($team)): ?>
            <h2 class="section-title">Meet Our Team</h2>
            <div class="team-container">
                <?php foreach ($team as $member): ?>
                    <div class="team-member gridview">
                        <div class="team-photo">
                            <?php if ( !empty($member['photo']) ) : ?>
                                <img src="<?php echo esc_url($member['photo']); ?>" alt="<?php echo esc_attr($member['full_name']); ?>">
                            <?php elseif($member['full_name']) : ?>
                                <div class="agent_prev_logo_fallback">
                                    <?php echo strtoupper(substr($member['full_name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="team-info">
                            <h4 class="team-name"><?php echo esc_html($member['full_name']); ?></h4>
                            <p class="team-role"><?php echo esc_html($member['role_title']); ?></p>
                            <?php if (!empty($member['bio'])): ?>
                                <p class="team-bio"><?php echo esc_html($member['bio']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($member['linkedin'])): ?>
                                <a href="<?php echo esc_url($member['linkedin']); ?>" target="_blank" class="btn">LinkedIn</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($showcases)): ?>
            <h2 class="section-title">Our Case Studies</h2>
            <div class="section-content showcase-grid">
                <?php foreach ($showcases as $showcase): ?>
                    <div class="casestudy-card">
                        <?php if (!empty($showcase['image'])): ?>
                            <div class="case-study-image">
                                <img src="<?php echo esc_url($showcase['image']); ?>" alt="<?php echo esc_attr($showcase['case_study_title']); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="case-study-info">
                            <p><?php echo esc_html($showcase['case_study_title']); ?></p>
                            <?php 
                            if (!empty($showcase['category'])): 
                                $categories = explode(',', $showcase['category']); // Split by comma
                            ?>
                            <h2 class="section-title">Category</h2>
                                <ul class="list-inline">
                                    <?php foreach ($categories as $cat): ?>
                                        <li><?php echo esc_html(trim($cat)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        
       <?php if (!empty($achievements['award_docus']) || !empty($achievements['certifications'])): ?>
            <h2 class="section-title">Achievements</h2>
            <div class="awards-certs">
                <?php if (!empty($achievements['award_docus'])): ?>
                    <div class="award-card">
                        <h4>Awards</h4>
                        <?php foreach ($achievements['award_docus'] as $award): 
                            $file_ext = pathinfo($award, PATHINFO_EXTENSION); // get file extension
                            if (in_array(strtolower($file_ext), ['jpg','jpeg','png','gif','webp'])): ?>
                                <img src="<?php echo esc_url($award); ?>" alt="Award" />
                            <?php elseif (strtolower($file_ext) === 'pdf'): ?>
                                <a href="<?php echo esc_url($award); ?>" target="_blank">
                                    <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" alt="PDF" style="width:50px;height:50px;">
                                    PDF
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
        
              <?php 
              if (!empty($achievements['certifications'])): ?>
                <div class="cert-card">
                    <h4>Certifications</h4>
                    <div class="cert-items">
                        <?php foreach ($achievements['certifications'] as $cert): 
                            $file_ext = pathinfo($cert, PATHINFO_EXTENSION); // get file extension
                            if (in_array(strtolower($file_ext), ['jpg','jpeg','png','gif','webp'])): ?>
                                <img src="<?php echo esc_url($cert); ?>" alt="Award" />
                            <?php elseif (strtolower($file_ext) === 'pdf'): ?>
                                <a href="<?php echo esc_url($cert); ?>" target="_blank">
                                    <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" alt="PDF" style="width:50px;height:50px;">
                                    PDF
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            </div>
        <?php endif; ?>


        <?php if (!empty($trust['testimonials'])): ?>
            <h2 class="section-title">Client Testimonials</h2>
            <div class="testimonials">
                <?php foreach ($trust['testimonials'] as $testimonial): ?>
                    <div class="testimonial-card">
                        <p><?php echo esc_html($testimonial['quote']); ?></p>
                        <p>— <strong><?php echo esc_html($testimonial['client_name']); ?></strong></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php get_footer();