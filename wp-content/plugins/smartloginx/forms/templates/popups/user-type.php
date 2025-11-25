<?php
function seoanalyst_user_type_popup() {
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
}
#user-type-form label {
    width: 150px;
    display: inline-block;
}
form#user-type-form label:hover, form#user-type-form label.selected {
    background: #1f2e9a;
    color: #fff;
}
#user-type-form input[type="radio"] {
    opacity: 0;
    position: absolute;
}
/* popup css end */
</style>
<script>
jQuery(document).ready(function($) {
    // Add class to the label of the checked radio on page load
    $('input[name="user_types[]"]').each(function() {
        if ($(this).is(':checked')) {
            $(this).closest('label').addClass('selected');
        }
    });

    // Change class dynamically when selection changes
    $('input[name="user_types[]"]').change(function() {
        $('input[name="user_types[]"]').closest('label').removeClass('selected'); // remove from all
        $(this).closest('label').addClass('selected'); // add to checked one
    });
});
</script>
	<div class="popup-model confirmation-modal" id="user-type-popup" style="display:none;">

		<!--div class="popup-model-body">
			<img src="/seoanalyst/wp-content/uploads/2025/08/seo-analyst-1.png" alt="SEO-ANALYST" class="seo-analyst-icon" />
			<h3><?php esc_html_e( 'Congratulations Your profile is live!', 'text-domain' ); ?></h3>
			<p class="confirm-p"><?php esc_html_e( 'Top 5% in Local SEO. Seen by 1,200+ clients this month.', 'text-domain' ); ?></p>
			<ul>
				<li><a href="#"><img src="/seoanalyst/wp-content/uploads/2025/08/linkedin.png" alt="" class="profile-share-icon linkedin" /></a></li>
				<li><a href="#"><img src="/seoanalyst/wp-content/uploads/2025/08/whatsap.png" alt="" class="profile-share-icon whatsap" /></a></li>
				<li><a href="#"><img src="/seoanalyst/wp-content/uploads/2025/08/twit.png" alt="" class="profile-share-icon twit" /></a></li>
				<li><a href="#" class="copy-link">Copy profile link</a></li>
			</ul>
			<div class="nailed_box">
				<h3>You nailed it! Now sit back and watch leads roll in</h3>
				<button class="button primary">Upgrade to Featured Agency</button>
				<button class="button primary-white mt-8">Invite 2 friends for free boost</button>

			</div>
		</div-->
		<div class="popup-model-body">
			<h3><?php esc_html_e( 'Select Your User Type', 'text-domain' ); ?></h3>
			<p><?php esc_html_e( 'Please choose one or more types that best describe you.', 'text-domain' ); ?></p>
			<?php
			$email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';
			?>
			<form id="user-type-form" method="post">
				<?php wp_nonce_field( 'save_user_type_action', 'save_user_type_nonce' ); ?>
				<input type="hidden" name="action" value="save_user_type">
				<input type="hidden" name="email" value="<?= $email ?>">

				<label><input type="radio" name="user_types[]" value="professional" checked> Professional</label>
				<label><input type="radio" name="user_types[]" value="agent"> Business</label>
				<div class="popup-actions">
					<button class="button" type="submit"><?php esc_html_e( 'Continue', 'text-domain' ); ?></button>
				</div>
			</form>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'user_type_popup', 'seoanalyst_user_type_popup' );
