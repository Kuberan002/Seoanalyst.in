<?php
global $wpdb;
if (isset($_SESSION['smartloginx_email'])) {
	$email = sanitize_email($_SESSION['smartloginx_email']);

	// Get user from seo_user_type
	$user = $wpdb->get_row(
		$wpdb->prepare("SELECT * FROM seo_user_type WHERE email = %s", $email)
	);

	$prof_row = null;
	if ($user) {
		$prof_row = $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM professional_users WHERE user_id = %d", $user->id)
		);
	}

	$full_name = esc_attr($user->name ?? '');
	$photo     = esc_url($user->profile_photo ?? '');
	$headline = '';
	if ( !empty($prof_row->tagline)) {
		$headline  = esc_attr($prof_row->tagline ?? '');
	}
	
	$city      = esc_attr($prof_row->city ?? '');
} else {
	$full_name = $headline = $city = $photo = '';
}
?>

<div class="step step-1">
	<div class="step-title">
		<h2>Let’s get the basics in.</h2>
		<p>60 seconds to lift-off <img src="<?= plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png'; ?>" alt="Rocket image" /></p>
	</div>
	<div class="reg_form-wrapper">
		<div class="reg-form-control form-full-width">
			<label for="full_name">Full Name <span class="required">*</span></label>
			<span>Your name</span>
			<input type="text" name="name" class="input-field" data-require="required" placeholder="Real or pen-name -- it shows on your card." value="<?= $full_name ?>">
		</div>

		<div class="reg-form-control form-full-width">
			<label for="Tagline">Headline / Tagline <span class="required">*</span></label>
			<span>One-line Headline</span>
			<input type="text" name="tagline" class="input-field" placeholder="e.g. Technical SEO for SaaS’ -- keep it punchy." data-require="required" value="<?= $headline ?>">
		</div>

		<div class="reg-form-control">
			<label for="Country">Country <span class="required">*</span></label>
			<span>Choose your country</span>
			<input type="text" name="country" class="input-field" value="India" readonly/>
		</div>

		<div class="reg-form-control">
			<label for="City">City <span class="required">*</span></label>
			<span>Helps local clients find you</span>
			<!-- City dropdown-->
			 <select id="city" name="city" data-require="required" class="input-field" 
                    style="width:100%" data-selected="<?= $city ?>">
                <option value="">Select your city</option>
            </select>
		</div>

		<div class="reg-form-control form-full-width">
			<label for="profile_photo">Profile Photo</label>
			<span>Add a friendly photo</span>

			<!-- Image Preview if Photo Exists -->
			<?php if ($photo): ?>
				<img src="<?= $photo ?>" alt="Profile Photo" style="display:block; margin:10px 0; max-height:100px; border-radius:8px; border:1px solid #ccc;">
			<?php endif; ?>

			<!-- File Upload Input -->
			<input type="file" class="input-field" name="profile_photo" id="profile_photo" value="<?= $photo ?>" accept="image/*" />
		</div>
	</div>
</div>

<script>
  jQuery('#city').select2({
            placeholder: "Select your city",
            allowClear: true,
            width: '100%',
            minimumResultsForSearch: 0
        });
</script>