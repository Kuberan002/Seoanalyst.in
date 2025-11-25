<?php
global $wpdb;

// Initialize variables
$case_study = [
    'case_study_title'  => '',
    'category'          => '',
    'before_img'        => '',
    'after_img'         => '',
    'summary'           => '',
    'video_testimonial' => '',
];

if ( isset( $_SESSION['smartloginx_email'] ) ) {
    $email = sanitize_email( $_SESSION['smartloginx_email'] );

    $user = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id FROM seo_user_type WHERE email = %s",
            $email
        )
    );

    if ( $user ) {
        $record = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM agency_user_profile_showcase WHERE user_id = %d",
                $user->id
            ),
            ARRAY_A
        );

        if ( $record ) {
            // Bind database values to $case_study
            $case_study['case_study_title']  = $record['case_study_title'] ?? '';
            $case_study['category']          = $record['category'] ?? '';
            $case_study['before_img']        = $record['before_img'] ?? '';
            $case_study['after_img']         = $record['after_img'] ?? '';
            $case_study['summary']           = $record['summary'] ?? '';
            $case_study['video_testimonial'] = $record['video_testimonial'] ?? '';
        }
    }
}
?>
<div class="step step-case-study">
    <div class="step-title">
        <h2><?php esc_html_e( 'Portfolio Showcase', 'seoanalyst' ); ?></h2>
        <p>
            <?php esc_html_e( '40 Highlight your best work', 'seoanalyst' ); ?>
            <img src="<?php echo esc_url( plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png' ); ?>" alt="<?php esc_attr_e( 'Rocket image', 'seoanalyst' ); ?>" />
        </p>
    </div>

    <div class="reg_form-wrapper">

        <!-- Case Study Title -->
        <div class="reg-form-control form-half-width">
            <label for="case_study_title"><?php esc_html_e( 'Case Study Title', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Give a catchy title for your case study.', 'seoanalyst' ); ?></span>
            <input type="text" name="case_study_title" id="case_study_title" class="input-field" placeholder="<?php esc_attr_e( 'e.g. Boosted organic traffic for XYZ', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $case_study['case_study_title'] ); ?>">
        </div>

        <!-- Category -->
        <div class="reg-form-control form-half-width">
            <label for="category"><?php esc_html_e( 'Category', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Select the category of your case study.', 'seoanalyst' ); ?></span>
            <input type="text" name="category" id="category" class="input-field" placeholder="<?php esc_attr_e( 'e.g. SEO, PPC, Social', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $case_study['category'] ); ?>">
        </div>

        <!-- Before Image -->
        <div class="reg-form-control form-half-width">
            <label for="before_img"><?php esc_html_e( 'Before Image', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Upload the "before" image for your case study.', 'seoanalyst' ); ?></span>
            <input type="file" name="before_img" id="before_img" class="input-field">
        </div>

        <!-- After Image -->
        <div class="reg-form-control form-half-width">
            <label for="after_img"><?php esc_html_e( 'After Image', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Upload the "after" image for your case study.', 'seoanalyst' ); ?></span>
            <input type="file" name="after_img" id="after_img" class="input-field">
        </div>

        <!-- Summary -->
        <div class="reg-form-control">
            <label for="summary"><?php esc_html_e( 'Summary', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Briefly describe your case study.', 'seoanalyst' ); ?></span>
            <textarea name="summary" id="summary" class="input-field" placeholder="<?php esc_attr_e( 'Write a short summary of your case study...', 'seoanalyst' ); ?>"><?php echo esc_textarea( $case_study['summary'] ); ?></textarea>
        </div>

        <!-- Video Testimonial -->
        <div class="reg-form-control form-half-width">
            <label for="video_testimonial"><?php esc_html_e( 'Video Testimonial URL', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Optional: Add a testimonial video link.', 'seoanalyst' ); ?></span>
            <input type="url" name="video_testimonial" id="video_testimonial" class="input-field" placeholder="<?php esc_attr_e( 'https://example.com/video', 'seoanalyst' ); ?>" value="<?php echo esc_url( $case_study['video_testimonial'] ); ?>">
        </div>

    </div>
</div>
