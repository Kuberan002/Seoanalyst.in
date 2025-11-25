<?php
error_reporting(0);
ini_set('display_errors', 0);

// get_header();
global $wpdb;

$slug = get_query_var('professional_slug');

if (!$slug) {
    echo '<p>Professional not found.</p>';
    get_footer();
    exit;
}

$status_row = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT * FROM professional_users_status WHERE slug = %s AND status = 1 LIMIT 1",
        $slug
    ),
    ARRAY_A
);

if (!$status_row) {
    echo '<p>Professional not found or inactive.</p>';
    get_footer();
    exit;
}

$user_id = $status_row['user_id'];
$seo_user = $wpdb->get_row(
    $wpdb->prepare("SELECT * FROM seo_user_type WHERE id = %d", $user_id),
    ARRAY_A
);


$professional = $wpdb->get_row(
    $wpdb->prepare("SELECT * FROM professional_users WHERE user_id = %d", $user_id),
    ARRAY_A
);

$skills = $wpdb->get_row(
    $wpdb->prepare("SELECT * FROM professional_users_skills WHERE user_id = %d", $user_id),
    ARRAY_A
);

$worktypes = $wpdb->get_results(
    $wpdb->prepare("SELECT * FROM professional_worktype WHERE user_id = %d", $user_id),
    ARRAY_A
);

$profile_photo = !empty($seo_user['profile_photo']) ? $seo_user['profile_photo'] : '';


// ✅ Safely collect all meta variables
$meta_name           = !empty($seo_user['name']) ? esc_html($seo_user['name']) : 'Professional Expert';
$meta_job_title = !empty($worktypes[0]['designation']) ? $worktypes[0]['designation'] : 'SEO Specialist';
$meta_city           = !empty($professional['city']) ? esc_html($professional['city']) : '';
$meta_specialization = !empty($skills['specializations']) ? esc_html($skills['specializations']) : 'SEO and Digital Marketing';
$meta_years_exp      = !empty($skills['years_of_exp']) ? esc_html($skills['years_of_exp']) . ' years' : 'several years';

// ✅ Build dynamic title
$meta_title = sprintf(
    'Meet %s - %s in %s | Explore Profile | SEOAnalyst.in',
    $meta_name,
    $meta_job_title,
    $meta_city
);

// ✅ Build dynamic meta description
$meta_description = sprintf(
    'Meet %s, a %s in %s. Explore profile for %s/%s expertise. Create your profile free today.',
    $meta_name,
    $meta_job_title,
    $meta_city,
    $meta_specialization,
    $meta_years_exp
);

// ✅ Replace <title> dynamically
add_filter('pre_get_document_title', function($title) use ($meta_title) {
    return $meta_title;
});

// ✅ Add <meta name="description"> dynamically in the <head>
add_action('wp_head', function() use ($meta_description) {
    echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
}, 1);

// ✅ Load the header after registering hooks
get_header();
?>

<style>

.professional-profile {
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
    position: relative;
}

.profile-photo {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid var(--primary-color);
    padding: 5px;
    background: #fff;
}
.profile-header h1 {
    margin-top: 15px;
    font-size: 27px;
    font-weight: 600;
    color: #333;
    text-transform: capitalize;
    align-items: center;
    display: flex;
    gap: 10px;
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
    border-left: 5px solid var(--primary-color);
    padding-left: 14px;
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

 .section-row-col .section-content {
        width: 50%;
    }
.work-card h4 {
    margin: 0;
}
.profile-header-info {
    text-align: left;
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
img.prof_linkedin {
    width: 25px;
    height: 25px;
    border: 0px;
    border-radius: 0px;
    line-height: 1;
}
</style>
<div class="container">
    <div class="professional-profile">
       <div class="profile-header d-flex align-items-center gap-4">
            <?php if ($worktypes[0]['availability']){ ?>
           <div class="py-4 px-12 avail_badge availability-badge border-radius-8 text-white green-badge">
                        <?php echo $worktypes[0]['availability']; ?>              </div>
                        <?php } ?>
            <div class="profile-photo-wrapper">
                <?php if (!empty($profile_photo)): ?>
                    <img src="<?php echo esc_url($profile_photo); ?>" alt="<?php echo esc_attr($seo_user); ?>" class="profile-photo">
                <?php else: ?>
                    <div class="profile-photo placeholder">
                        <span><?php  echo strtoupper(substr($slug,0,1)); ?></span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="profile-header-info">
                <h1><?php echo esc_html($seo_user['name']); ?> <!--- <a href="#" target="_blank"><img src="https://seoanalyst.in/wp-content/uploads/2025/07/linkedin.png" class="prof_linkedin" width="25" height="25" alt="Linkedin" /></a--></h1>
                <p><?php echo esc_html($professional['tagline']); ?></p>
                <p><?php echo esc_html($professional['city'] . ', ' . $professional['country']); ?></p>
                <?php if (!empty($skills['brag_line'])): ?>
                    <p><strong>Brag Line:</strong> <?php echo esc_html($skills['brag_line']); ?></p>
                <?php endif; ?>
                
                
                
                
                
                <?php
// Get current profile URL & name dynamically
$profile_url = urlencode(home_url($_SERVER['REQUEST_URI']));
$profile_title = urlencode(esc_html($seo_user['name']));
?>

<ul class="social-share-icons list-inline" style="display:flex;gap:10px;align-items:center;">
    
    <!-- LinkedIn -->
    <li><strong>Share your profile on:</strong></li>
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
        
        <?php if (!empty($status_row['bio'])): ?>
            <div class="section-content">
                <h2 class="section-title">About</h2>
                <p><?php echo nl2br(esc_html($status_row['bio'])); ?></p>
            </div>
        <?php endif; ?>
        <div class="section-row-col d-flex">
            <?php if (!empty($skills)): ?>
                <div class="section-content">
                    <h2 class="section-title">Skills & Experience</h2>
                    <ul class="list-inline">
                        <?php 
                        $specializations = !empty($skills['specializations']) ? explode(',', $skills['specializations']) : [];
                        foreach ($specializations as $skill): ?>
                            <li><?php echo esc_html(trim($skill)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
             <?php if (!empty($skills['tools_platforms'])): ?>
                <div class="section-content">
                    <h2 class="section-title">Tools & Platformas</h2>
                    <?php
                     $tools_array = array_map('trim', explode(',', $skills['tools_platforms']));
                    ?>
                        <p><?php echo render_tools_platforms($tools_array); ?></p>
                  
                </div>
            <?php endif; ?>
        </div>
        <?php if (!empty($worktypes)): ?>
            <h2 class="section-title">Work Experience / Opportunities</h2>
            <div class="work-container">
                <?php foreach ($worktypes as $work): ?>
                    <div class="work-card">
                        <p>Company name: <?php echo esc_html($work['company_name']); ?></p>
                         <p>Designation: <?php echo esc_html($work['designation']); ?></p>
                          <?php if (!empty($skills['years_of_exp'])): ?>
                            <p><strong>Experience:</strong> <?php echo esc_html($skills['years_of_exp']); ?></p>
                         <?php endif; ?>
                   
                        <p><strong>Open For:</strong> <?php echo esc_html($work['open_for']); ?></p>
                        <p><strong>Pricing Model:</strong> <?php echo esc_html($work['pricing_model']); ?> <?php echo esc_html($work['rate']); ?></p>
                        <p><strong>Industry Focus:</strong> <?php echo esc_html($work['industry_focus']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
    </div>
</div>

<?php get_footer();