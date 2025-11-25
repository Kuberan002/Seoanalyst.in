<?php
function seoanalyst_thanks_you_popup() {
    global $wpdb;
    
    $user_id = 0; // default
    
    if ( isset( $_SESSION['smartloginx_email'] ) ) {
        $email = sanitize_email( $_SESSION['smartloginx_email'] );
    
        // Get user row
        $user = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT id FROM seo_user_type WHERE email = %s",
                $email
            )
        );
    
        if ( $user ) {
            $user_id = intval( $user->id );
        }
    }

$slug = $wpdb->get_var( 
    $wpdb->prepare(
        "SELECT slug FROM agency_user_status WHERE user_id = %d",
        $user_id
    ) 
);

$profile_url = home_url( '/agency/'. $slug);
	ob_start();
	?>
	<style>
		/* popup css start */
#user-type-form label {
    border: 1px solid #1f2e9a;
    padding: 10px 24px;
    border-radius: 8px;
    margin: 0px 8px;
    cursor: pointer;
	transition: 0.5s ease all;
}form#user-type-form {
    margin-top: 32px;
}
.popup-actions {
    justify-content: center;
    display: flex;
    margin-top: 32px;
}form#user-type-form label:hover {
    background: #1f2e9a;
    color: #fff;
}
/* popup css end */
</style>
	<div class="popup-model confirmation-modal" id="thank-you-model" style="display:none;">

		<div class="popup-model-body">
			<img src="/seoanalyst/wp-content/uploads/2025/08/seo-analyst-1.png" alt="SEO-ANALYST" class="seo-analyst-icon" />
			<h3><?php esc_html_e( 'Congratulations Your profile is live!', 'text-domain' ); ?></h3>
			<p class="confirm-p"><?php esc_html_e( 'Top 5% in Local SEO. Seen by 1,200+ clients this month.', 'text-domain' ); ?></p>
			<ul>
                <!-- LinkedIn -->
                <li>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo rawurlencode( esc_url( $profile_url ) ); ?>" 
                       target="_blank" rel="noopener">
                       <img src="/seoanalyst/wp-content/uploads/2025/08/linkedin.png" alt="LinkedIn" class="profile-share-icon linkedin" />
                    </a>
                </li>
            
                <!-- WhatsApp -->
                <li>
                    <a href="https://wa.me/?text=<?php echo rawurlencode( 'Check out my profile: ' . esc_url( $profile_url ) ); ?>" 
                       target="_blank" rel="noopener">
                       <img src="/seoanalyst/wp-content/uploads/2025/08/whatsap.png" alt="WhatsApp" class="profile-share-icon whatsap" />
                    </a>
                </li>
            
                <!-- Twitter (X) -->
                <li>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( esc_url( $profile_url ) ); ?>&text=<?php echo urlencode( 'Check out my profile!' ); ?>" 
                       target="_blank" rel="noopener">
                       <img src="/seoanalyst/wp-content/uploads/2025/08/twit.png" alt="Twitter" class="profile-share-icon twit" />
                    </a>
                </li>
            
                <!-- Copy Link -->
                <li>
                    <a href="#" class="copy-link" data-link="<?php echo esc_url( $profile_url ); ?>">Copy profile link</a>
                </li>
            </ul>
            <div class="d-flex center-align">
	            <a href="https://seoanalyst.in/seoanalyst" class="button primary-white mt-8">Finish</a>
	        </div>
			<div class="nailed_box" style="display:none;">
				<h3>You nailed it! Now sit back and watch leads roll in</h3>
				<button class="button primary">Upgrade to Featured Agency</button>
				<button class="button primary-white mt-8">Invite 2 friends for free boost</button>
			</div>
			<span class="close-popup" style="display:none;">X</span>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'thanks_you_popup', 'seoanalyst_thanks_you_popup' );
