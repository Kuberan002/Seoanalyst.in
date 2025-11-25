<?php
global $wpdb;

if (!session_id()) session_start();

$email    = $_SESSION['smartloginx_email'] ?? '';
$user_id  = 0;
$work_data     = [];
$open_for      = [];
$pricing_model = [];
$availability  = '';
$industry_focus = '';

if ($email) {
	// 🔹 Get user_id from seo_user_type using email
	$user_id = $wpdb->get_var(
		$wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
	);

	if ($user_id) {
		// 🔹 Get worktype row
		$work_data = $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM professional_worktype WHERE user_id = %d", $user_id),
			ARRAY_A
		);

		if ($work_data) {
			$industry_focus = $work_data['industry_focus'] ?? '';
			$open_for       = array_map('trim', explode(',', $work_data['open_for'] ?? ''));
			$availability   = $work_data['availability'] ?? '';
			$pricing_model  = array_map('trim', explode(',', $work_data['pricing_model'] ?? ''));
		}
	}
}
?>

<div class="step step-3">
	<div class="step-title">
		<h2>How do you like to work?</h2>
		<p>30 seconds to lift-off <img src="<?= plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png'; ?>" alt="Rocket image" /></p>
	</div>
	<div class="reg_form-wrapper">
		<div class="reg-form-control form-full-width">
			<label for="company_name">Company name <span class="required">*</span></label>
			<span>Company you work for</span>
			<input type="text" name="company_name" value="<?= esc_attr($work_data['company_name'] ?? '') ?>" class="input-field" data-require="required" placeholder="Name of your current company">
		</div>

		<div class="reg-form-control form-full-width">
			<label for="designation">Designation <span class="required">*</span></label>
			<span>Position you working on</span>
			<input type="text" name="designation" value="<?= esc_attr($work_data['designation'] ?? '') ?>" data-require="required" class="input-field" placeholder="Your current designation">
		</div>

		<div class="reg-form-control form-full-width">
			<label for="open_for">Open for <span class="required">*</span></label>
			<span>Engagement types</span>
			<div class="skils-grid" data-require="required" data-type="checkbox" data-name="open_for[]">
				<ul>
					<li>
						<input type="checkbox" name="open_for[]" value="Full-Time" id="engage-fulltime" <?= in_array('Full-Time', $open_for) ? 'checked' : '' ?>>
						<label for="engage-fulltime">Full-Time</label>
					</li>
					<li>
						<input type="checkbox" name="open_for[]" value="Part-Time" id="engage-parttime" <?= in_array('Part-Time', $open_for) ? 'checked' : '' ?>>
						<label for="engage-parttime">Part-Time</label>
					</li>
					<li>
						<input type="checkbox" name="open_for[]" value="Freelance" id="engage-freelance" <?= in_array('Freelance', $open_for) ? 'checked' : '' ?>>
						<label for="engage-freelance">Freelance</label>
					</li>
					<li>
						<input type="checkbox" name="open_for[]" value="Consulting" id="engage-consulting" <?= in_array('Consulting', $open_for) ? 'checked' : '' ?>>
						<label for="engage-consulting">Consulting</label>
					</li>
					<li>
						<input type="checkbox" name="open_for[]" value="Internship" id="engage-internship" <?= in_array('Internship', $open_for) ? 'checked' : '' ?>>
						<label for="engage-internship">Internship</label>
					</li>
				</ul>
			</div>
		</div>

		<div class="reg-form-control form-full-width">
			<label for="availability_status">Availability <span class="required">*</span></label>
			<span>Current status</span>
			<div class="skils-grid" data-require="required" data-type="radio" data-name="availability">
				<ul>
					<li>
						<input type="radio" name="availability" value="Available now" id="availability-1" <?= $availability === 'Available now' ? 'checked' : '' ?>>
						<label for="availability-1">Available now</label>
					</li>
					<li>
						<input type="radio" name="availability" value="Booked" id="availability-2" <?= $availability === 'Booked' ? 'checked' : '' ?>>
						<label for="availability-2">Booked</label>
					</li>
					<li>
						<input type="radio" name="availability" value="Not Available" id="availability-3" <?= $availability === 'Not Available' ? 'checked' : '' ?>>
						<label for="availability-3">Not Now</label>
					</li>
				</ul>
			</div>
		</div>

		<div class="reg-form-control form-full-width">
			<label for="pricing_model">Pricing Model  <span class="required">*</span></label>
			<span>How you charge</span>
			<div class="skils-grid" data-require="required" data-type="checkbox" data-name="pricing_model[]">
				<ul>
					<li>
						<input type="checkbox" name="pricing_model[]" value="Hourly" id="pricing-1" <?= in_array('Hourly', $pricing_model) ? 'checked' : '' ?>>
						<label for="pricing-1">Hourly</label>
					</li>
					<li>
						<input type="checkbox" name="pricing_model[]" value="Retainer" id="pricing-2" <?= in_array('Retainer', $pricing_model) ? 'checked' : '' ?>>
						<label for="pricing-2">Retainer</label>
					</li>
					<li>
						<input type="checkbox" name="pricing_model[]" value="Per-Project" id="pricing-3" <?= in_array('Per-Project', $pricing_model) ? 'checked' : '' ?>>
						<label for="pricing-3">Per-Project</label>
					</li>
					<li>
						<input type="checkbox" name="pricing_model[]" value="Salary" id="pricing-4" <?= in_array('Salary', $pricing_model) ? 'checked' : '' ?>>
						<label for="pricing-4">Salary</label>
					</li>
				</ul>
			</div>
		</div>

		<div class="reg-form-control form-full-width">
			<label for="rate">Rate</label>
			<span>Typical hourly</span>
			<input type="text" name="rate" value="<?= esc_attr($work_data['rate'] ?? '') ?>" class="input-field" placeholder="Skip if you’d rather discuss later" />
		</div>

		<div class="reg-form-control form-full-width">
			<label for="industry-focus">Industry Focus</label>
			<span>Industries you know</span>
		
    		<select id="industry_focus" name="industry_focus[]" class="input-field" multiple>
                <?php
                global $wpdb;
                $table_name = 'seo_user_dropdown_data';
            
                $dropdown = $wpdb->get_row(
                    $wpdb->prepare("SELECT dropdown_values FROM $table_name WHERE dropdown_name = %s", 'Industry Focus')
                );
            
                // Convert saved values to array for multiple selection
                $selected_values = isset($industry_focus) ? explode(',', $industry_focus) : [];
            
                if ($dropdown && !empty($dropdown->dropdown_values)) {
                    $industries = explode(',', $dropdown->dropdown_values);
                    foreach ($industries as $industry) {
                        $industry = trim($industry);
                        $selected = in_array($industry, $selected_values) ? 'selected' : '';
                        echo '<option value="' . esc_attr($industry) . '" ' . $selected . '>' . esc_html($industry) . '</option>';
                    }
                }
                ?>
            </select>
		</div>
	</div>
</div>

<script>
	jQuery('#industry_focus').select2({
    		placeholder: "Select industry",
    		allowClear: true
    	});
    	</script>