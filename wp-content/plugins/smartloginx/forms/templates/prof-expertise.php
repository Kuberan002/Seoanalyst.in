<?php
global $wpdb;

if (!session_id()) session_start();

$email = $_SESSION['smartloginx_email'] ?? '';
$user_id = 0;
$years_of_exp = '';
$specializations = [];
$tools_platforms = [];
$brag_line = '';

if ($email) {
    // 🔹 Get user_id from seo_user_type
    $user_id = $wpdb->get_var(
        $wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
    );

    if ($user_id) {
        // 🔹 Get skills row for that user
        $row = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM professional_users_skills WHERE user_id = %d", $user_id),
            ARRAY_A
        );

        if ($row) {
            $years_of_exp    = esc_attr($row['years_of_exp'] ?? '');
            $specializations = array_map('trim', explode(',', $row['specializations'] ?? ''));
            $tools_platforms = array_map('trim', explode(',', $row['tools_platforms'] ?? ''));
            $brag_line       = esc_attr($row['brag_line'] ?? '');
        }
    }
}
?>
<div class="step step-2">
	<div class="step-title">
		<h2>Show off your skills.</h2>
		<p>45 seconds to lift-off <img src="<?= plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png'; ?>" alt="Rocket image" /></p>
	</div>
	<div class="reg_form-wrapper">
		<div class="reg-form-control form-full-width" data-require="required" data-type="radio" data-name="years_of_experience">
			<label for="Years-of-Experience">Years of Experience <span class="required">*</span></label>
			<span>Pick a bracket</span>
			<div class="skils-grid">
				<ul>
					<li>
					<input type="radio" name="years_of_experience" value="0-1" id="exp-0-1" <?= $years_of_exp === '0-1' ? 'checked' : '' ?>>
						<label for="exp-0-1">Beginner </br> (0 - 2 yrs.)</label>
					</li>
					<li>
						<input type="radio" name="years_of_experience" value="2-5" id="exp-2-5" <?= $years_of_exp === '2-5' ? 'checked' : '' ?>>
						<label for="exp-2-5">Intern </br> (2 - 5 yrs.)</label>
					</li>
					<li>
						<input type="radio" name="years_of_experience" value="5-10" id="exp-5-10" <?= $years_of_exp === '5-10' ? 'checked' : '' ?>>
						<label for="exp-5-10">Senior </br> (5 - 10 yrs.)</label>
					</li>
					<li>
						<input type="radio" name="years_of_experience" value="10+" id="exp-10-plus" <?= $years_of_exp === '10+' ? 'checked' : '' ?>>
						<label for="exp-10-plus">Expert </br> (10+ yrs.)</label>
					</li>
				</ul>
			</div>
		</div>

		<div class="reg-form-control form-full-width" data-require="required" data-type="checkbox" data-name="specializations[]">
			<label for="ppecializations">Specializations <span class="required">*</span></label>
			<span>Select all that apply</span>
			<div class="skils-grid">
				<ul>
					<li>
					<input type="checkbox" name="specializations[]" value="Technical SEO" id="specializations-1" <?= in_array('Technical SEO', $specializations) ? 'checked' : '' ?>>

						<label for="specializations-1">Technical SEO</label>
					</li>
					<li>
						<input type="checkbox" name="specializations[]" value="Local SEO" id="specializations-2" <?= in_array('Local SEO', $specializations) ? 'checked' : '' ?>>
						<label for="specializations-2">Local SEO</label>
					</li>
					<li>
						<input type="checkbox" name="specializations[]" value="eCommerce SEO" id="specializations-3" <?= in_array('eCommerce SEO', $specializations) ? 'checked' : '' ?>>
						<label for="specializations-3">eCom SEO</label>
					</li>
					<li>
						<input type="checkbox" name="specializations[]" value="Link Building" id="specializations-4" <?= in_array('Link Building', $specializations) ? 'checked' : '' ?>>
						<label for="specializations-4">Link Building</label>
					</li>
					<li>
						<input type="checkbox" name="specializations[]" value="Content Strategy" id="specializations-5" <?= in_array('Content Strategy', $specializations) ? 'checked' : '' ?>>
						<label for="specializations-5">Content Strategy</label>
					</li>
					<li>
						<input type="checkbox" name="specializations[]" value="International SEO" id="specializations-6" <?= in_array('International SEO', $specializations) ? 'checked' : '' ?>>
						<label for="specializations-6">International SEO</label>
					</li>
					<li>
						<input type="checkbox" name="specializations[]" value="Programmatic SEO" id="specializations-7" <?= in_array('Programmatic SEO', $specializations) ? 'checked' : '' ?>>
						<label for="specializations-7">Programma-tic SEO</label>
					</li>
					<li>
						<input type="checkbox" name="specializations[]" value="Enterprise SEO" id="specializations-8" <?= in_array('Enterprise SEO', $specializations) ? 'checked' : '' ?>>
						<label for="specializations-8">Enterprise SEO</label>
					</li>
				</ul>
			</div>
		</div>

		<div class="reg-form-control form-full-width">
			<label for="tools_platforms">Tools and Platforms</label>
			<span>Select all that apply</span>
			<div class="skils-grid">
				<ul>
					<li>
					<input type="checkbox" name="tools_platforms[]" value="Ahrefs" id="tool-1" <?= in_array('Ahrefs', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-1">Ahrefs</label>
					</li>
					<li>
						<input type="checkbox" name="tools_platforms[]" value="SEMrush" id="tool-2" <?= in_array('SEMrush', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-2">SEMrush</label>
					</li>
					<li>
						<input type="checkbox" name="tools_platforms[]" value="GSC" id="tool-3" <?= in_array('GSC', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-3">GSC</label>
					</li>
					<li>
						<input type="checkbox" name="tools_platforms[]" value="GA4" id="tool-4" <?= in_array('GA4', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-4">GA4</label>
					</li>
					<li>
						<input type="checkbox" name="tools_platforms[]" value="Screaming Frog" id="tool-5" <?= in_array('Screaming Frog', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-5">Screaming Frog</label>
					</li>
					<li>
						<input type="checkbox" name="tools_platforms[]" value="Surfer SEO" id="tool-6" <?= in_array('Surfer SEO', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-6">Surfer SEO</label>
					</li>
					<li>
						<input type="checkbox" name="tools_platforms[]" value="Clearscope" id="tool-7" <?= in_array('Clearscope', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-7">Clearscope</label>
					</li>
					<li>
						<input type="checkbox" name="tools_platforms[]" value="WordPress" id="tool-8" <?= in_array('WordPress', $tools_platforms) ? 'checked' : '' ?>>
						<label for="tool-8">WordPress</label>
					</li>
				</ul>
			</div>
		</div>

		<div class="reg-form-control form-full-width">
			<label for="brag_line">Brag Line</label>
			<span>Proudest Result</span>
			<input type="text" name="brag_line" class="input-field" placeholder="Grew organic traffic 150% for fintech client" value="<?= $brag_line ?>" />
		</div>
	</div>
</div>