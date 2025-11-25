<?php
global $wpdb;

$company     = [];
$achivement  = [];
$team_photos = [];

if ( isset($_SESSION['smartloginx_email']) ) {
	$email = sanitize_email($_SESSION['smartloginx_email']);

	// get user_id from seo_user_type.
	$user = $wpdb->get_row(
		$wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
	);

	if ( $user ) {
		$user_id = (int) $user->id;

		// agency_users.
		$company = $wpdb->get_row(
			$wpdb->prepare("SELECT company_name, logo, tagline, location_city FROM agency_users WHERE user_id = %d", $user_id),
			ARRAY_A
		);

		// agency_user_achivement.
		$achivement = $wpdb->get_row(
			$wpdb->prepare("SELECT boldest_success_story, seo_growth, top_ranking_keyword, award_docus, certifications, budget 
							FROM agency_user_achivement WHERE user_id = %d", $user_id),
			ARRAY_A
		);

		// agency_user_teams (get all photos for that user).
		$team_photos = $wpdb->get_col(
			$wpdb->prepare("SELECT photo FROM agency_user_teams WHERE user_id = %d", $user_id)
		);
	}
}
?>

<div class="step step-4">
	<div class="step-title">
		<h2><?php esc_html_e( 'Meet the Team', 'seoanalyst' ); ?></h2>
		<p>
			<?php esc_html_e( '10 seconds to lift-off', 'seoanalyst' ); ?>
			<img src="<?php echo esc_url( plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png' ); ?>" alt="<?php esc_attr_e( 'Rocket image', 'seoanalyst' ); ?>" />
		</p>
	</div>
	<div class="reg_form-wrapper">
		<div class="agent_preview_card">
			<div class="agent_prev_logo agent_prev_row">
				<div class="agent_prev_logo">
                    <?php if ( !empty($company['logo']) ): ?>
                        <img src="<?php echo esc_url($company['logo']); ?>" 
                             alt="<?php echo esc_attr($company['company_name'] ?? 'Agent Logo'); ?>" 
                             class="agent_prev_logo" />
                    <?php else: ?>
                        <?php 
                            $first_letter = !empty($company['company_name']) ? strtoupper(mb_substr($company['company_name'], 0, 1)) : 'A'; 
                        ?>
                        <div class="agent_prev_logo_fallback">
                            <?php echo esc_html($first_letter); ?>
                        </div>
                    <?php endif; ?>
                </div>
				<div class="agent_prev_badges">
					<ul class="agent_badg_list">
						<!-- Example Award/Certifications icons -->
						<?php
					/*	$awards = !empty($achivement['award_docus']) ? maybe_unserialize($achivement['award_docus']) : [];
						foreach ( $awards as $award ) {
							echo '<li><img src="'.esc_url($award).'" alt="Award"></li>';
						}*/
						?>
						<li>
							<div class="agent_budget agent_prev_card">
								<div class="agent_budget_title agent_small_title">Budget</div>
								<div class="agent_budget_priz agent_small">
									<?php echo esc_html($achivement['budget']); ?>
								</div>
							</div>
						</li>
						<li>
							<div class="agent_team_siz agent_prev_card">
								<div class="agent_team_title agent_small_title">Team size</div>
								<div class="agent_team_count agent_small">
									<?php echo count($team_photos); ?>
								</div>
							</div>
						</li>
					</ul>
				</div>
			</div>
		
			<div class="agent_info_prev">
				<div class="agent_info_data">
					<h3 class="prev_info_title"><?php echo esc_html($company['company_name'] ?? ''); ?></h3>
					<p class="prev_info_bio"><?php echo esc_html($company['tagline'] ?? ''); ?></p>
					<p class="prev_info_testi"><?php echo esc_html($achivement['boldest_success_story'] ?? ''); ?></p>
				</div>
				<div class="agent_info_loca">
					<div class="prev_info_loc">
						<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_1402_13860)">
									<path d="M9 9.5625C10.2426 9.5625 11.25 8.55514 11.25 7.3125C11.25 6.06986 10.2426 5.0625 9 5.0625C7.75736 5.0625 6.75 6.06986 6.75 7.3125C6.75 8.55514 7.75736 9.5625 9 9.5625Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"></path>
									<path d="M14.625 7.3125C14.625 12.375 9 16.3125 9 16.3125C9 16.3125 3.375 12.375 3.375 7.3125C3.375 5.82066 3.96763 4.38992 5.02252 3.33502C6.07742 2.28013 7.50816 1.6875 9 1.6875C10.4918 1.6875 11.9226 2.28013 12.9775 3.33502C14.0324 4.38992 14.625 5.82066 14.625 7.3125Z" stroke="black" stroke-linecap="round" stroke-linejoin="round"></path>
									</g>
									<defs>
									<clipPath id="clip0_1402_13860">
									<rect width="18" height="18" fill="white"></rect>
									</clipPath>
									</defs>
									</svg>
						<?php echo esc_html($company['location_city'] ?? ''); ?>
					</div>
				</div>
			</div>
			<?php if ( !empty($team_photos) ): ?>
                <div class="team-photos">
                    <?php foreach ( $team_photos as $photo ):
                        if ($photo) {
                    ?>
                        <img src="<?php echo esc_url($photo); ?>" alt="Team Member">
                    <?php } endforeach; ?>
                </div>
            <?php endif; ?>
		</div>
		<div class="checkbox-wrapper">
			<input type="checkbox" name="agreed_publish" id="finalConfirm">
			<label for="finalConfirm">
			I agree to the <a href="#">Terms</a> and want my profile public.
			</label>
		</div>
	</div>
</div>
