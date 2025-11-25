<?php
global $wpdb;

// Initialize variables for Step 4
$google_review      = '';
$linkedin_recom     = '';
$press_media        = '';
$client_testimonial = '';
$gstin              = '';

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
                "SELECT * FROM agency_user_trust_social WHERE user_id = %d",
                $user->id
            ),
            ARRAY_A
        );

        if ( $record ) {
            $google_review       = $record['google_review'] ?? '';
            $linkedin_recom      = $record['linkedin_recom'] ?? '';
            $press_media         = $record['press_media'] ?? '';
            $client_testimonial  = $record['client_testimonial'] ?? '';
            $gstin               = $record['gstin'] ?? '';
        }
    }
}
?>

<div class="step step-4">
    <div class="step-title">
        <h2><?php esc_html_e( 'Trust Signals & Social Proof', 'seoanalyst' ); ?></h2>
        <p>
            <?php esc_html_e( '20 seconds to lift-off', 'seoanalyst' ); ?>
            <img src="<?php echo esc_url( plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png' ); ?>" alt="<?php esc_attr_e( 'Rocket image', 'seoanalyst' ); ?>" />
        </p>
    </div>

    <div class="reg_form-wrapper">

        <div class="reg-form-control form-half-width">
            <label for="agent_google_review"><?php esc_html_e( 'Import Google Reviews', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Link your Google Business to auto-fetch star rating', 'seoanalyst' ); ?></span>
            <input type="text" name="agent_google_review" id="agent_google_review" class="input-field" placeholder="<?php esc_attr_e( 'Paste link here', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $google_review ); ?>">
        </div>

        <div class="reg-form-control form-half-width">
            <label for="agent_linkedin_recom"><?php esc_html_e( 'Embed LinkedIn Recommendations', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Embed Recommendations for instant credibility', 'seoanalyst' ); ?></span>
            <input type="text" name="agent_linkedin_recom" id="agent_linkedin_recom" class="input-field" placeholder="<?php esc_attr_e( 'Paste link here', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $linkedin_recom ); ?>">
        </div>

        <div class="reg-form-control form-half-width">
            <label for="agent_press_media"><?php esc_html_e( 'Featured in (Press/Media)', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Add media mentions or partner logos', 'seoanalyst' ); ?></span>
            <input type="text" name="agent_press_media" id="agent_press_media" class="input-field" placeholder="<?php esc_attr_e( 'Paste link here', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $press_media ); ?>">
        </div>

        <div class="reg-form-control form-half-width">
            <label for="agent_client_testimonial"><?php esc_html_e( 'Client Testimonials', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Short quotes from happy clients', 'seoanalyst' ); ?></span>
            <textarea name="agent_client_testimonial" id="agent_client_testimonial" class="input-field" placeholder="<?php esc_attr_e( 'Paste text here', 'seoanalyst' ); ?>"><?php echo esc_textarea( $client_testimonial ); ?></textarea>
        </div>

        <div class="reg-form-control form-half-width">
            <label for="agent_gstin"><?php esc_html_e( 'Business Verification (GSTIN)', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Enter GSTIN.', 'seoanalyst' ); ?></span>
            <input type="text" name="gstin" id="agent_gstin" class="input-field" 
                   placeholder="<?php esc_attr_e( 'Enter Your GSTIN (e.g. 22AAAAA0000A1Z5)', 'seoanalyst' ); ?>"
                   value="<?php echo esc_attr( $gstin ?? '' ); ?>">
        </div>

    </div>
</div>
