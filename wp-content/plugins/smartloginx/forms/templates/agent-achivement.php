<?php
global $wpdb;

// Initialize variables
$success_story  = '';
$seo_growth     = '';
$top_keywords   = '';
$budget         = ''; // ✅ single column now
$award_files    = [];
$certificate_files = [];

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
                "SELECT * FROM agency_user_achivement WHERE user_id = %d",
                $user->id
            ),
            ARRAY_A
        );

        if ( $record ) {
            $success_story       = $record['boldest_success_story'] ?? '';
            $seo_growth          = $record['seo_growth'] ?? '';
            $top_keywords        = $record['top_ranking_keyword'] ?? '';
            $budget              = $record['budget'] ?? ''; // ✅ single column
            $award_files         = !empty( $record['award_docus'] ) ? maybe_unserialize( $record['award_docus'] ) : [];
            $certificate_files   = !empty( $record['certifications'] ) ? maybe_unserialize( $record['certifications'] ) : [];
        }
    }
}
?>

<div class="step step-2">
    <div class="step-title">
        <h2><?php esc_html_e( 'Achievements & Metrics', 'seoanalyst' ); ?></h2>
        <p>
            <?php esc_html_e( '50 seconds to lift-off', 'seoanalyst' ); ?>
            <img src="<?php echo esc_url( plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png' ); ?>" alt="<?php esc_attr_e( 'Rocket image', 'seoanalyst' ); ?>" />
        </p>
    </div>

    <div class="reg_form-wrapper">

        <div class="reg-form-control form-half-width">
            <label for="success_story"><?php esc_html_e( 'Boldest Success Story', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Pitch your proudest campaign.', 'seoanalyst' ); ?></span>
            <input type="text" name="success_story" id="success_story" class="input-field" placeholder="<?php esc_attr_e( 'e.g. Tripled traffic for XYZ in 3 months', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $success_story ); ?>">
        </div>

        <div class="reg-form-control form-half-width">
            <label  class="d-flex mandatory_field" for="seo_growth"><span><?php esc_html_e( 'SEO Growth %', 'seoanalyst' ); ?></span><span class="red-color">*</span></label>
            <span><?php esc_html_e( 'Your biggest growth % in last 6 months.', 'seoanalyst' ); ?></span>
            <input type="number" data-require="required" name="seo_growth" id="seo_growth" class="input-field" placeholder="<?php esc_attr_e( 'e.g. 250 (means +250%)', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $seo_growth ); ?>">
        </div>

        <div class="reg-form-control form-half-width">
            <label  class="d-flex mandatory_field" for="top_keywords"><span><?php esc_html_e( 'Top 3 Ranking Keywords', 'seoanalyst' ); ?></span><span class="red-color">*</span></label>
            <span><?php esc_html_e( 'Mention your strongest ranking keywords.', 'seoanalyst' ); ?></span>
            <input type="text" data-require="required" name="top_keywords" id="top_keywords" class="input-field" placeholder="<?php esc_attr_e( 'e.g. Digital Marketing, SEO Agency, PPC Expert', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $top_keywords ); ?>">
        </div>

        <div class="reg-form-control form-half-width">
            <label for="awards"><?php esc_html_e( 'Awards & Recognition', 'seoanalyst' ); ?></label>
            <span>
                <?php esc_html_e( 'Upload your awards (multiple allowed).', 'seoanalyst' ); ?>
                <?php if ( ! empty( $award_files ) ) : ?>
                    <strong>(<?php echo count( $award_files ); ?> attached)</strong>
                <?php endif; ?>
            </span>
            <input type="file" name="awards[]" id="awards" class="input-field" multiple>
        </div>

        <div class="reg-form-control form-half-width">
            <label for="certifications"><?php esc_html_e( 'Certifications', 'seoanalyst' ); ?></label>
            <span>
                <?php esc_html_e( 'Upload your certifications (multiple allowed).', 'seoanalyst' ); ?>
                <?php if ( ! empty( $certificate_files ) ) : ?>
                    <strong>(<?php echo count( $certificate_files ); ?> attached)</strong>
                <?php endif; ?>
            </span>
            <input type="file" name="certifications[]" id="certifications" class="input-field" multiple>
        </div>

        <div class="reg-form-control form-half-width price-range">
            <label for="budget_min"><?php esc_html_e( 'Budget', 'seoanalyst' ); ?> <span class="required-star red-color">*</span></label>
            <span><?php esc_html_e( 'Select your project budget range.', 'seoanalyst' ); ?></span>
        
            <div class="d-flex price-range">
                <select name="budget_range" id="budget_range" class="input-field" data-require="required">
                    <option value=""><?php esc_html_e( 'Select Budget', 'seoanalyst' ); ?></option>
                    <option value="1L-2L" <?php selected( $budget, '1L-2L' ); ?>>1L – 2L</option>
                    <option value="2L-4L" <?php selected( $budget, '2L-4L' ); ?>>2L – 4L</option>
                    <option value="5L-7L" <?php selected( $budget, '5L-7L' ); ?>>5L – 7L</option>
                    <option value="10L+" <?php selected( $budget, '10L+' ); ?>>10L+</option>
                </select>
            </div>
        </div>

    </div>
</div>
