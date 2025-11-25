<?php
/**
 * Plugin Name: User Dashboard
 * Description: Provides a secure user dashboard with profile management and password reset.
 * Version:     1.0.0
 * Author:      Kaveri Sivashankar
 */
?>
<?php
defined( 'ABSPATH' ) || exit;

/**
 * Protect the "user-dashboard" page.
 */
add_action(
    'template_redirect',
    function () {
        if ( is_page( 'user-dashboard' ) ) {
            if ( session_status() === PHP_SESSION_NONE ) {
                session_start();
            }

            $email = isset( $_SESSION['smartloginx_email'] ) ? sanitize_email( wp_unslash( $_SESSION['smartloginx_email'] ) ) : '';

            if ( empty( $email ) ) {
                wp_safe_redirect( home_url() );
                exit;
            }
        }
    }
);

/**
 * Enqueue shared CSS/JS for dashboard pages.
 */
function ud_enqueue_assets() {
    wp_enqueue_style(
        'ud-layout-style',
        plugin_dir_url( __FILE__ ) . 'css/layout.css',
        array(),
        time()
    );

    wp_enqueue_style(
        'ud-dashboard-style',
        plugin_dir_url( __FILE__ ) . 'css/user_dashboard.css',
        array(),
        time()
    );

    wp_enqueue_script(
        'ud-dashboard-script',
        plugin_dir_url( __FILE__ ) . 'js/edit-prof-script.js',
        array( 'jquery' ),
         time(),
        true
    );
    wp_enqueue_script(
        'ud-forgot-password',
        plugin_dir_url( __FILE__ ) . 'js/forgot-password.js', // create this file
        ['jquery'],
        time(),
        true
    );
    
    wp_localize_script(
        'ud-forgot-password',
        'ud_fp_ajax_object',
        [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('ud_forgot_password_nonce')
        ]
    );
    
    wp_localize_script(
        'ud-dashboard-script',
        'ud_ajax_obj',
        [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('ud_change_password_nonce')
        ]
    );
}
add_action('wp_enqueue_scripts', 'ud_enqueue_assets');

/**
 * Forgot Password with OTP Shortcode
 */
function ud_forgot_password_otp_shortcode() {
    ob_start();
    ?>
    <div class="forgot_pas_cover w-100 pt-40">
        <div class="profile-container mt-24">
            <h3><?php esc_html_e( 'Forgot Password', 'user-dashboard' ); ?></h3>

            <!-- Step 1: Enter Email -->
            <form id="forgot-password-step1">
                <label><?php esc_html_e( 'Enter your registered email', 'user-dashboard' ); ?></label>
                <input type="email" name="email" placeholder="<?php esc_attr_e('Enter your email','user-dashboard'); ?>" required>
                <div class="d-flex">
                <button type="submit" class="button"><?php esc_html_e('Send OTP','user-dashboard'); ?></button>
                <button type="button" class="button btn-secondary back-to-step1"><?php esc_html_e('Back to login','user-dashboard'); ?></button>
                </div>
            </form>

            <!-- Step 2: Verify OTP -->
            <form id="forgot-password-step2" style="display:none;">
                <label><?php esc_html_e('Enter OTP sent to your email','user-dashboard'); ?></label>
            
                <input type="text" name="otp" placeholder="<?php esc_attr_e('Enter OTP','user-dashboard'); ?>" required>
                <input type="hidden" name="email" id="otp-email">
                <button type="button" id="resend-otp">Resend OTP</button>
                <div class="d-flex">
                    <button type="submit" class="button"><?php esc_html_e('Verify OTP','user-dashboard'); ?></button>
                    <button type="button" class="button btn-secondary back-to-step1"><?php esc_html_e('Back to login','user-dashboard'); ?></button>
                </div>
            </form>

            <!-- Step 3: Update Password -->
            <form id="forgot-password-step3" style="display:none;">
                <label><?php esc_html_e('Enter new password','user-dashboard'); ?></label>
                <input type="password" name="new_password" placeholder="<?php esc_attr_e('New Password','user-dashboard'); ?>" required>
                
                <label><?php esc_html_e('Confirm new password','user-dashboard'); ?></label>
                <input type="password" name="confirm_password" placeholder="<?php esc_attr_e('Confirm New Password','user-dashboard'); ?>" required>
                
                <input type="hidden" name="email">
                <div class="d-flex">
                    <button type="submit" class="button"><?php esc_html_e('Update Password','user-dashboard'); ?></button>
                     <button type="button" class="button btn-secondary back-to-step1"><?php esc_html_e('Back to login','user-dashboard'); ?></button>
                 </div>

            </form>

            <div class="forgot-password-message mt-16"></div>
        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('forgotpassword_otp', 'ud_forgot_password_otp_shortcode');

/**
 * Ajax send OTP to email verification.
 */
function ud_send_otp_ajax() {
    global $wpdb;

    check_ajax_referer('ud_forgot_password_nonce', 'nonce');

    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';

    if(empty($email)){
        wp_send_json_error(['message'=>'Please enter a valid email.']);
    }

    $table = 'seo_user_type';
    $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE email=%s", $email));

    if(!$user){
        wp_send_json_error(['message'=>'No user found with this email.']);
    }

    $otp = rand(100000, 999999);

    // Save OTP in your custom table
    $wpdb->update(
        $table,
        ['otp' => $otp],
        ['email' => $email],
        ['%d'],
        ['%s']
    );

    $subject = 'Your OTP for Password Reset';
    $message = seoanalyst_forgot_email_template( $user->name ?? 'User', $otp );
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    // Send email with OTP
    if ( wp_mail( $email, $subject, $message, $headers ) ) {
        wp_send_json_success(['message' => 'OTP sent to your email.']);
    } else {
        wp_send_json_error(['message' => 'Failed to send OTP.']);
    }
}
add_action('wp_ajax_ud_send_otp', 'ud_send_otp_ajax');
add_action('wp_ajax_nopriv_ud_send_otp', 'ud_send_otp_ajax');


/**
 * Verify OTP ajax call
 */
function ud_verify_otp_ajax() {
    global $wpdb;

    check_ajax_referer('ud_forgot_password_nonce', 'nonce');

    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $otp   = isset($_POST['otp']) ? sanitize_text_field($_POST['otp']) : '';

    $table = 'seo_user_type';
    $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE email=%s", $email));

    if(!$user){
        wp_send_json_error(['message'=>'No user found.']);
    }

    if($user->otp != $otp){
        wp_send_json_error(['message'=>'Invalid OTP.']);
    }

    wp_send_json_success(['message'=>'OTP verified successfully!']);
}
add_action('wp_ajax_ud_verify_otp', 'ud_verify_otp_ajax');
add_action('wp_ajax_nopriv_ud_verify_otp', 'ud_verify_otp_ajax');


/**
 * Update password via AJAX
 */
function ud_update_password_ajax() {
    global $wpdb;

    check_ajax_referer('ud_forgot_password_nonce', 'nonce');

    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $new_password = isset($_POST['new_password']) ? sanitize_text_field($_POST['new_password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? sanitize_text_field($_POST['confirm_password']) : '';

    if(empty($email) || empty($new_password) || empty($confirm_password)){
        wp_send_json_error(['message'=>'All fields are required.']);
    }

    if($new_password !== $confirm_password){
        wp_send_json_error(['message'=>'Passwords do not match.']);
    }

    $table = 'seo_user_type';
    $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE email=%s", $email));

    if(!$user){
        wp_send_json_error(['message'=>'No user found with this email.']);
    }

    $new_password_md5 = md5($new_password);

    $updated = $wpdb->update(
        $table,
        ['password' => $new_password_md5, 'otp' => null], // clear OTP after success
        ['email' => $email],
        ['%s', '%d'],
        ['%s']
    );

    if($updated !== false){
       wp_send_json_success([
    'message' => 'Password updated successfully! <a href="' . esc_url( home_url('/sign-in/') ) . '" class="login-link">Click here to login</a>'
]);
    } else {
        wp_send_json_error(['message'=>'Unable to update password.']);
    }
}
add_action('wp_ajax_ud_update_password', 'ud_update_password_ajax');
add_action('wp_ajax_nopriv_ud_update_password', 'ud_update_password_ajax');

/**
 * Render View Professional Profile Page
 */
function view_professional_page() {
    if ( session_status() === PHP_SESSION_NONE ) {
        session_start();
    }

    ob_start();

    global $wpdb;

    $email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

    if ( empty($email) ) {
        echo '<p>' . esc_html__('No user logged in.', 'user-dashboard') . '</p>';
        return ob_get_clean();
    }

    $table = 'seo_user_type';

    $user_default = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id, name, email, profile_photo, user_types 
             FROM $table 
             WHERE email = %s",
            $email
        )
    );

    if ( ! $user_default ) {
        echo '<p>' . esc_html__('User not found.', 'user-dashboard') . '</p>';
        return ob_get_clean();
    }

    $user_details = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT su.*, pu.*, ps.*, pw.*, pst.*
             FROM seo_user_type su
             LEFT JOIN professional_users pu ON su.id = pu.user_id
             LEFT JOIN professional_users_skills ps ON su.id = ps.user_id
             LEFT JOIN professional_worktype pw ON su.id = pw.user_id
             LEFT JOIN professional_users_status pst ON su.id = pst.user_id
             WHERE su.email = %s",
            $email
        )
    );

    // Fallbacks for all properties
    $profile_photo = !empty($user_default->profile_photo) ? esc_url($user_default->profile_photo) : '';
    $name          = !empty($user_default->name) ? esc_html($user_default->name) : '';
    $availability  = !empty($user_details->availability) ? esc_html($user_details->availability) : '';
    $company_name  = !empty($user_details->company_name) ? esc_html($user_details->company_name) : '';
    $designation   = !empty($user_details->designation) ? esc_html($user_details->designation) : '';
    $country       = !empty($user_details->country) ? esc_html($user_details->country) : '';
    $city          = !empty($user_details->city) ? esc_html($user_details->city) : '';
    $experience    = !empty($user_details->years_of_exp) ? esc_html($user_details->years_of_exp) . ' years' : '';
    $tagline       = !empty($user_details->tagline) ? esc_html($user_details->tagline) : '';
    $specializations = !empty($user_details->specializations) ? explode(',', $user_details->specializations) : [];
    $tools = !empty($user_details->tools_platforms) ? explode(',', $user_details->tools_platforms) : [];
    $open_for = !empty($user_details->open_for) ? esc_html($user_details->open_for) : '';
    $pricing_model = !empty($user_details->pricing_model) ? esc_html($user_details->pricing_model) : '';
    $rate = !empty($user_details->rate) ? esc_html($user_details->rate) : '';
    $industry_focus = !empty($user_details->industry_focus) ? esc_html($user_details->industry_focus) : '';

    ?>

    <div id="view_professional" class="view-content">
        <div class="profile-container">
            <div class="profile-header position-relative">
                <?php if($availability): ?>
                    <div class="py-4 px-12 avail_badge availability-badge border-radius-8 text-white green-badge">
                        <?php echo $availability; ?>
                    </div>
                <?php endif; ?>

                <?php if($profile_photo): ?>
                    <img src="<?php echo $profile_photo; ?>" alt="<?php esc_attr_e('Profile Photo','user-dashboard'); ?>">
                <?php endif; ?>

                <div class="position-relative">
                    <h2><?php echo $name; ?></h2>
                    <div class="company-info mb-8">
                        <?php if($company_name): ?>
                            <p class="m-0"><b><?php esc_html_e('Company:', 'user-dashboard'); ?></b> <?php echo $company_name; ?></p>
                        <?php endif; ?>

                        <?php if($designation): ?>
                            <p class="designation m-0"><b><?php esc_html_e('Designation:', 'user-dashboard'); ?></b> <?php echo $designation; ?></p>
                        <?php endif; ?>
                    </div>
                    <p class="profile-title"><?php echo $country; ?><?php echo $city ? ', ' . $city : ''; ?></p>
                    <?php if($experience): ?>
                        <p><strong><?php esc_html_e('Experience:', 'user-dashboard'); ?></strong> <?php echo $experience; ?></p>
                    <?php endif; ?>
                    <?php if($tagline): ?>
                        <p class="highlight text-white">"<?php echo $tagline; ?>"</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Expertise -->
            <div class="section">
                <h3><?php esc_html_e('SEO Expertise', 'user-dashboard'); ?></h3>
                <div class="d-flex justify-content-center gap-20">
                    <?php if($specializations): ?>
                        <div class="seo_specialisations seo_expertise">
                            <p><strong><?php esc_html_e('Specializations:', 'user-dashboard'); ?></strong></p>
                            <ul>
                                <?php foreach($specializations as $spec): ?>
                                    <li><?php echo esc_html(trim($spec)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if($tools): ?>
                        <div class="seo_tools seo_expertise">
                            <p><strong><?php esc_html_e('Tools & Platforms:', 'user-dashboard'); ?></strong></p>
                            <ul>
                                <?php foreach($tools as $tool): ?>
                                    <li><?php echo esc_html(trim($tool)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Work Mode -->
            <div class="work-details section">
                <h3><?php esc_html_e('Work Mode', 'user-dashboard'); ?></h3>
                <ul class="profile_work d-flex gap-20">
                    <?php if($open_for): ?>
                        <li>
                            <div class="work_title text-orange mb-8"><?php esc_html_e('Open for:', 'user-dashboard'); ?></div>
                            <div class="work_data font-16"><?php echo $open_for; ?></div>
                        </li>
                    <?php endif; ?>
                    <?php if($pricing_model): ?>
                        <li>
                            <div class="work_title text-orange mb-8"><?php esc_html_e('Pricing Model:', 'user-dashboard'); ?></div>
                            <div class="work_data font-16"><?php echo $pricing_model; ?></div>
                        </li>
                    <?php endif; ?>
                    <?php if($rate): ?>
                        <li>
                            <div class="work_title text-orange mb-8"><?php esc_html_e('Rate:', 'user-dashboard'); ?></div>
                            <div class="work_data font-16"><?php echo $rate; ?></div>
                        </li>
                    <?php endif; ?>
                    <?php if($industry_focus): ?>
                        <li>
                            <div class="work_title text-orange mb-8"><?php esc_html_e('Industry Focus:', 'user-dashboard'); ?></div>
                            <div class="work_data font-16"><?php echo $industry_focus; ?></div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('view_professional_page', 'view_professional_page');

/**
 * Edit professional
 */
function edit_professional_page() {
    ob_start();
    ?>
    <!-- Edit Profile -->
    <div id="edit-professional" class="edit-proff">
        <div class="profile-container">
            <h3><?php esc_html_e( 'Edit Profile', 'user-dashboard' ); ?></h3>
            <?php
            echo do_shortcode( '[prof_form]' );
            ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('edit_professional_page', 'edit_professional_page');


/**
 * Render Agent / Agency Profile Page
 */
function view_agent_page( $atts = [] ) {
    if ( session_status() === PHP_SESSION_NONE ) {
        session_start();
    }

    ob_start();
    global $wpdb;

    $email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

    if ( empty($email) ) {
        echo '<p>' . esc_html__('No user logged in.', 'user-dashboard') . '</p>';
        return ob_get_clean();
    }

    // Get user ID from seo_user_type
    $user = $wpdb->get_row( $wpdb->prepare(
        "SELECT id, name, email FROM seo_user_type WHERE email = %s",
        $email
    ));

    if ( ! $user ) {
        echo '<p>' . esc_html__('User not found.', 'user-dashboard') . '</p>';
        return ob_get_clean();
    }

    $user_id = $user->id;

    // Fetch Agency Info
    $agency = $wpdb->get_row( $wpdb->prepare(
        "SELECT * FROM agency_users WHERE user_id = %d",
        $user_id
    ));

    if ( ! $agency ) {
        echo '<p>' . esc_html__('Agency profile not found.', 'user-dashboard') . '</p>';
        return ob_get_clean();
    }

    // Fetch Achievements
    $achievements = $wpdb->get_row( $wpdb->prepare(
        "SELECT * FROM agency_user_achivement WHERE user_id = %d",
        $user_id
    ));

    // Fetch Case Studies
    $showcases = $wpdb->get_results( $wpdb->prepare(
        "SELECT * FROM agency_user_profile_showcase WHERE user_id = %d",
        $user_id
    ));

    // Fetch Team Members
    $team = $wpdb->get_results( $wpdb->prepare(
        "SELECT * FROM agency_user_teams WHERE user_id = %d",
        $user_id
    ));

    // Fetch Trust & Social Proof
    $trust = $wpdb->get_row( $wpdb->prepare(
        "SELECT * FROM agency_user_trust_social WHERE user_id = %d",
        $user_id
    ));
    ?>

    <div id="view_agent" class="view-content">
        <div class="profile-container">
            <div class="profile-header position-relative">
                <?php if ( !empty($agency->logo) ): ?>
                    <img class="agency-logo" src="<?php echo esc_url($agency->logo); ?>" alt="<?php echo esc_attr($agency->company_name); ?>">
                <?php endif; ?>
                <div class="position-relative">
                    <h2><?php echo esc_html($agency->company_name); ?></h2>
                    <p class="profile-title"><?php echo esc_html($agency->tagline); ?></p>
                    <p><strong><?php esc_html_e('Founded:', 'user-dashboard'); ?></strong> <?php echo esc_html($agency->year_founded); ?></p>
                    <p><strong><?php esc_html_e('Team Size:', 'user-dashboard'); ?></strong> <?php echo esc_html($agency->team_size); ?></p>
                    <p><strong><?php esc_html_e('Location:', 'user-dashboard'); ?></strong> <?php echo esc_html($agency->location_city . ', ' . $agency->location_state); ?></p>
                    <?php if($agency->website_url): ?>
                        <a href="<?php echo esc_url($agency->website_url); ?>" target="_blank" class="btn-primary"><?php esc_html_e('Visit Website', 'user-dashboard'); ?></a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Services -->
            <?php if( !empty($agency->services) ): ?>
            <div class="section">
                <h3><?php esc_html_e('Services', 'user-dashboard'); ?></h3>
                <ul>
                    <?php
                        $services = maybe_unserialize($agency->services);
                        if(is_array($services)) {
                            foreach($services as $service) {
                                echo '<li>' . esc_html(ucwords($service)) . '</li>';
                            }
                        }
                    ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Achievements -->
            <?php if($achievements): ?>
            <div class="section">
                <h3><?php esc_html_e('Achievements', 'user-dashboard'); ?></h3>
                <ul>
                    <?php if($achievements->boldest_success_story): ?>
                        <li><strong><?php esc_html_e('Boldest Success Story:', 'user-dashboard'); ?></strong> <?php echo esc_html($achievements->boldest_success_story); ?></li>
                    <?php endif; ?>
                    <?php if($achievements->seo_growth): ?>
                        <li><strong><?php esc_html_e('SEO Growth:', 'user-dashboard'); ?></strong> <?php echo esc_html($achievements->seo_growth); ?></li>
                    <?php endif; ?>
                    <?php if($achievements->top_ranking_keyword): ?>
                        <li><strong><?php esc_html_e('Top Ranking Keyword:', 'user-dashboard'); ?></strong> <?php echo esc_html($achievements->top_ranking_keyword); ?></li>
                    <?php endif; ?>
                    <?php if($achievements->min_range && $achievements->max_range): ?>
                        <li><strong><?php esc_html_e('Range:', 'user-dashboard'); ?></strong> <?php echo esc_html($achievements->min_range . ' - ' . $achievements->max_range); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Case Studies -->
            <?php if($showcases): ?>
            <div class="section">
                <h3><?php esc_html_e('Case Studies', 'user-dashboard'); ?></h3>
                <?php foreach($showcases as $showcase): ?>
                    <div class="case-card">
                        <h4><?php echo esc_html($showcase->case_study_title); ?></h4>
                        <?php if(!empty($showcase->summary)): ?>
                            <p><?php echo esc_html($showcase->summary); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Team -->
            <?php if($team): ?>
            <div class="section team_member_section">
                <h3><?php esc_html_e('Team Members', 'user-dashboard'); ?></h3>
                <div class="team_mem_coverbox">
                <?php foreach($team as $member): ?>
                    <div class="team-card">
                        <div class="team-photoscard">
                        <?php if($member->photo): ?>
                            <img src="<?php echo esc_url($member->photo); ?>" alt="<?php echo esc_attr($member->full_name); ?>">
                        <?php endif; ?>
                        </div>
                        <h4><?php echo esc_html($member->full_name); ?></h4>
                        <p><?php echo esc_html($member->role_title); ?></p>
                        <p><?php echo esc_html($member->bio); ?></p>
                        <?php if($member->linkedin): ?>
                            <a href="<?php echo esc_url($member->linkedin); ?>" target="_blank">LinkedIn</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Trust & Social Proof -->
            <?php if($trust): ?>
            <div class="section user_dash_review">
                <h3><?php esc_html_e('Trust & Social Proof', 'user-dashboard'); ?></h3>
                <ul>
                    <?php if($trust->google_review): ?><li><a href="<?php echo esc_html($trust->google_review); ?>"><strong>Google Reviews</strong> </a></li><?php endif; ?>
                    <?php if($trust->linkedin_recom): ?><li><a href="<?php echo esc_html($trust->linkedin_recom); ?>"><strong>LinkedIn Recs</strong> </a></li><?php endif; ?>
                    <?php if($trust->press_media): ?><li><a href="<?php echo esc_html($trust->press_media); ?>"><strong>Press Media</strong></a></li><?php endif; ?>
                    <?php if($trust->client_testimonial): ?><li><a href="<?php echo esc_html($trust->client_testimonial); ?>"><strong>Client Testimonial</strong> </a></li><?php endif; ?>
                    <?php if($trust->gstin): ?><li><strong>GSTIN:</strong> <?php echo esc_html($trust->gstin); ?></li><?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('view_agent_page', 'view_agent_page');



/**
 * Edit professional
 */
function edit_agent_page() {
    ob_start();
    ?>
    <!-- Edit Profile -->
    <div id="edit-professional" class="edit-proff">
        <div class="profile-container">
            <h3><?php esc_html_e( 'Edit Profile', 'user-dashboard' ); ?></h3>
            <?php
            echo do_shortcode( '[agent_form]' );
            ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('edit_agent_page', 'edit_agent_page');


/**
 * Change Password Page Shortcode
 */
function view_change_password_page() {
    if ( session_status() === PHP_SESSION_NONE ) {
        session_start();
    }

    $email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

    if ( empty($email) ) {
        return '<p>' . esc_html__('You must be logged in to change your password.', 'user-dashboard') . '</p>';
    }

    global $wpdb;
    $user = $wpdb->get_row($wpdb->prepare(
        "SELECT id FROM seo_user_type WHERE email = %s",
        $email
    ));

    if ( ! $user ) {
        return '<p>' . esc_html__('User not found.', 'user-dashboard') . '</p>';
    }

    ob_start();
    ?>
    <div class="change-password-page profile-container">
        <h3><?php esc_html_e('Change Password', 'user-dashboard'); ?></h3>
        <form id="ud-change-password-form" data-user-id="<?php echo intval($user->id); ?>">

            <div class="password-field">
                <input type="password" name="new_password" placeholder="<?php esc_attr_e('New Password', 'user-dashboard'); ?>" required>
                <span class="toggle-password">👁️</span>
            </div>

            <div class="password-field">
                <input type="password" name="confirm_password" placeholder="<?php esc_attr_e('Confirm New Password', 'user-dashboard'); ?>" required>
                <span class="toggle-password">👁️</span>
            </div>

            <button type="submit" class="btn-primary"><?php esc_html_e('Update Password', 'user-dashboard'); ?></button>
        </form>
        <div id="ud-password-message"></div>
    </div>

    <style>
        .password-field {
            position: relative;
            margin-bottom: 12px;
        }
        .password-field input {
            width: 100%;
            padding-right: 40px; /* space for eye */
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            user-select: none;
        }
    </style>

    <script>
    jQuery(document).ready(function($){
        // Toggle password visibility
        $(document).on('click', '.toggle-password', function(){
            let $input = $(this).siblings('input');
            let type = $input.attr('type') === 'password' ? 'text' : 'password';
            $input.attr('type', type);
        });

        // AJAX submit
        $('#ud-change-password-form').on('submit', function(e){
            e.preventDefault();

            var $form = $(this);
            var user_id = $form.data('user-id');

            var data = {
                action: 'ud_change_password',
                nonce: ud_ajax_obj.nonce,
                user_id: user_id,
                new_password: $form.find('[name="new_password"]').val(),
                confirm_password: $form.find('[name="confirm_password"]').val()
            };

            $.post(ud_ajax_obj.ajax_url, data, function(response){
                if(response.success){
                    $('#ud-password-message').html('<p style="color:green;">'+response.data.message+'</p>');
                    $form[0].reset();
                } else {
                    $('#ud-password-message').html('<p style="color:red;">'+response.data.message+'</p>');
                }
            });
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('change_password_page', 'view_change_password_page');


/**
 * Ajax change the user password.
 */ 
function ud_ajax_change_password() {
    global $wpdb;
    $table = 'seo_user_type';

    // Nonce check
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'ud_change_password_nonce')) {
        wp_send_json_error(['message' => 'Invalid nonce']);
    }

    $user_id = intval($_POST['user_id'] ?? 0);
    $new_password     = sanitize_text_field($_POST['new_password'] ?? '');
    $confirm_password = sanitize_text_field($_POST['confirm_password'] ?? '');

    if (!$user_id) {
        wp_send_json_error(['message' => 'User ID missing']);
    }

    $user = $wpdb->get_row($wpdb->prepare("SELECT password FROM $table WHERE id = %d", $user_id));
    if (!$user) {
        wp_send_json_error(['message' => 'User not found']);
    }

    if ($new_password !== $confirm_password) {
        wp_send_json_error(['message' => 'New passwords do not match']);
    }

    if (strlen($new_password) < 6) {
        wp_send_json_error(['message' => 'Password must be at least 6 characters']);
    }

    // Hash as MD5
    $new_password_hashed = md5($new_password);

    $updated = $wpdb->update(
        $table,
        ['password' => $new_password_hashed],
        ['id' => $user_id],
        ['%s'],
        ['%d']
    );

    if ($updated !== false) {
        wp_send_json_success(['message' => 'Password updated successfully!']);
    } else {
        wp_send_json_error(['message' => 'Failed to update password']);
    }
}
add_action('wp_ajax_ud_change_password', 'ud_ajax_change_password');
add_action('wp_ajax_nopriv_ud_change_password', 'ud_ajax_change_password');



/**
 * Generate branded HTML email template.
 *
 * @param string $subject   The subject/title inside the email.
 * @param string $content   The main body content (can include HTML).
 * @param string $username  User's name (optional).
 * @return string           Full HTML email.
 */
function seoanalyst_forgot_email_template( $username, $otp) {
    ob_start();
    ?>
    <!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>Reset your SEOAnalyst.in password</title>
    <style>
        table, td, div, h1, p, ul, li {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body style="margin:0;padding:0;word-spacing:normal;background-color:#F5F5F5;">
    <div role="article" aria-label="Password reset email" lang="en" style="text-size-adjust:100%;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;background-color:#F5F5F5;">
        <table role="presentation" style="width:100%;border-collapse:collapse;border:0;border-spacing:0;background:#F5F5F5;">
            <tr>
                <td align="center" style="padding:0;">
                    <table role="presentation" style="width:100%;max-width:600px;border-collapse:collapse;border:0;border-spacing:0;background:#ffffff;">
                        <tr>
                            <td style="padding:30px 30px 20px 30px;text-align:center; background-color:#0052cc;"> 
                                <img src="https://seoanalyst.in/wp-content/uploads/2025/07/SEOAnalyst-logo.png" alt="SEOAnalyst.in Logo" width="250" style="height:auto;display:block;margin:0 auto;"> 
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:20px 30px;text-align:left;">
                                <p style="margin:0 0 20px 0;font-size:16px;line-height:24px;color:#333333;">
                                    Hi <?php echo $username; ?>,
                                </p>
                                <p style="margin:0 0 20px 0;font-size:16px;line-height:24px;color:#333333;">
                                    We received a request to reset the password for your SEOAnalyst.in account.
                                </p>
                                <p style="margin:0 0 10px 0;font-size:16px;line-height:24px;color:#333333;">
                                    To set a new password, please use the secure link below:
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size:30px; padding:0 30px 20px 30px;text-align:center;">
                                <?php echo $otp; ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:20px 30px;text-align:left;">
                                <p style="margin:0 0 20px 0;font-size:14px;line-height:20px;color:#666666;text-align:center;">
                                    This link will expire in 15 minutes for your security. If you didn’t make this request, you can ignore this email and your password will remain unchanged.
                                </p>
                                <p style="margin:0 0 12px 0;font-size:16px;line-height:24px;color:#333333;">
                                    If you need help, just reach us at <a href="mailto:contact@seoanalyst.in" style="color:#0052cc;text-decoration:none;">contact@seoanalyst.in</a>.
                                </p>
                                <p style="margin:0;font-size:16px;line-height:24px;color:#333333;font-weight:bold;">
                                    Best,
                                </p>
                                <p style="margin:0;font-size:16px;line-height:24px;color:#333333;font-weight:bold;">
                                    Team SEOAnalyst.in
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:30px;background:#F5F5F5;text-align:center;"> 
                                <p style="margin:0;font-size:12px;line-height:18px;color:#999999;">
                                    If you did not make this request, please ignore this email.
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>

    <?php
    return ob_get_clean();
}
