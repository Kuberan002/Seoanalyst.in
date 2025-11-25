<?php
global $wpdb;

$agent_row = null;

if (isset($_SESSION['smartloginx_email'])) {
	$email = sanitize_email($_SESSION['smartloginx_email']);

	// Get user from seo_user_type
	$user = $wpdb->get_row(
		$wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
	);

	if ($user) {
		$agent_row = $wpdb->get_row(
			$wpdb->prepare("SELECT * FROM agency_users WHERE user_id = %d", $user->id)
		);
	}
}

// Safely bind values
$company_name  = $agent_row->company_name ?? '';
$tagline       = $agent_row->tagline ?? '';
$keywords = $agent_row->keywords ?? '';
$services = is_array($s = maybe_unserialize($agent_row->services ?? 'a:0:{}')) ? $s : [];
$website       = $agent_row->website_url ?? '';
$year_founded  = $agent_row->year_founded ?? '';
$team_size     = $agent_row->team_size ?? '';
$state         = $agent_row->location_state ?? '';
$city          = $agent_row->location_city ?? '';
$agency_offer  = $agent_row->offers ?? 'free'; // default free

?>

<div class="step step-1">
	<div class="step-title">
		<h2><?php esc_html_e( 'Agency details', 'seoanalyst' ); ?></h2>
		<p>
			<?php esc_html_e( '60 seconds to lift-off', 'seoanalyst' ); ?>
			<img src="<?php echo esc_url( plugin_dir_url( dirname( __FILE__, 2 ) ) . 'assets/images/Rocket.png' ); ?>" alt="<?php esc_attr_e( 'Rocket image', 'seoanalyst' ); ?>" />
		</p>
	</div>

	<div class="reg_form-wrapper">
		<!-- Company Name -->
		<div class="reg-form-control form-half-width">
			<label class="d-flex mandatory_field" for="company_name"><span><?php esc_html_e( 'Company Name', 'seoanalyst' ); ?></span><span class="required-star red-color">*</span></label>
			<span><?php esc_html_e( 'This is how clients find you', 'seoanalyst' ); ?></span>
			<input type="text" data-require="required" name="company_name" id="company_name" class="input-field"  placeholder="<?php esc_attr_e( 'Use your official registered name', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $company_name ); ?>">
		</div>

		<!-- Logo -->
		<div class="reg-form-control form-half-width">
			<label for="company_logo"><?php esc_html_e( 'Logo', 'seoanalyst' ); ?> <span class="required-star red-color">*</span></label>
			<span><?php esc_html_e( 'Your official Logo', 'seoanalyst' ); ?></span>
			<input type="file"  name="company_logo" id="company_logo" class="input-field">
			
			<?php if ( ! empty( $agent_row->logo ) ) : ?>
				<div style="margin-top:10px;">
					<img src="<?php echo esc_url( $agent_row->logo ); ?>" alt="logo" style="max-width:100px;">
				</div>
			<?php endif; ?>
		</div>

		<!-- Tagline -->
		<div class="reg-form-control form-half-width">
			<label for="tagline"><?php esc_html_e( 'Tagline / USP', 'seoanalyst' ); ?> <span class="required-star red-color">*</span></label>
			<span><?php esc_html_e( 'In 5 words, what’s your agency’s superpower', 'seoanalyst' ); ?></span>
			<input type="text" data-require="required" name="tagline" id="tagline" class="input-field" data-required=true placeholder="<?php esc_attr_e( 'e.g. Data-Driven SEO for Growth', 'seoanalyst' ); ?>" value="<?php echo esc_attr( $tagline ); ?>">
		</div>

		<!-- Keywords -->
        <div class="reg-form-control form-half-width">
            <label for="keywords">Top 3 Keywords <span class="required-star red-color">*</span></label>
            <span>Select the keywords that suit your services</span>
            <input  type="text" data-require="required" class="input-field" name="keywords" placeholder="Type a keyword with comma" value="<?php echo $keywords; ?>">
        </div>

		<!-- Services -->
		<div class="reg-form-control form-half-width">
            <label for="services"><?php esc_html_e( 'Services & Specialties', 'seoanalyst' ); ?> <span class="required-star red-color">*</span></label>
            <span><?php esc_html_e( 'Clients search by these, so choose wisely!', 'seoanalyst' ); ?></span>
            <select name="services[]" id="services" 
                    class="input-field select-2-dropdown-service" 
                    data-require="required"
                    multiple="multiple">
        
                <?php
                global $wpdb;
                $table_name = 'seo_user_dropdown_data';
        
                // Fetch dropdown values for "Specialties"
                $dropdown = $wpdb->get_row(
                    $wpdb->prepare("SELECT dropdown_values FROM $table_name WHERE dropdown_name = %s", 'Specialties')
                );
        
                if ( $dropdown && ! empty( $dropdown->dropdown_values ) ) {
                    $values = explode( ',', $dropdown->dropdown_values ); // Split comma-separated values
        
                    foreach ( $values as $value ) {
                        $value = trim($value); // Clean extra spaces
                        $selected = in_array( $value, (array)$services ) ? 'selected="selected"' : '';
                        echo '<option value="' . esc_attr($value) . '" ' . $selected . '>' . esc_html($value) . '</option>';
                    }
                }
                ?>
            </select>
        </div>

		<!-- Website -->
		<div class="reg-form-control form-half-width">
			<label for="website"><?php esc_html_e( 'Website URL', 'seoanalyst' ); ?></label>
			<span><?php esc_html_e( 'Profiles with websites get 2x more leads', 'seoanalyst' ); ?></span>
			<input type="url" name="website" id="website" class="input-field" placeholder="<?php esc_attr_e( 'Link your agency site here', 'seoanalyst' ); ?>" value="<?php echo esc_url( $website ); ?>">
		</div>

		<!-- Year Founded -->
		<div class="reg-form-control form-half-width">
			<label for="year_founded"><?php esc_html_e( 'Year Founded', 'seoanalyst' ); ?></label>
			<span><?php esc_html_e( 'Experience matters', 'seoanalyst' ); ?></span>
			<input type="number" name="year_founded" id="year_founded" class="input-field" data-required=true placeholder="YYYY" value="<?php echo esc_attr( $year_founded ); ?>">
		</div>

		<!-- Team Size -->
		<div class="reg-form-control form-half-width">
            <label for="team_size"><?php esc_html_e( 'Team Size', 'seoanalyst' ); ?></label>
            <span><?php esc_html_e( 'Total number of team members', 'seoanalyst' ); ?></span>
            <select name="team_size" id="team_size" class="input-field" data-required="true">
                <option value="1-5" <?php selected( $team_size, '1-5' ); ?>><?php esc_html_e( '1–5 (Boutique)', 'seoanalyst' ); ?></option>
                <option value="6-10" <?php selected( $team_size, '6-10' ); ?>><?php esc_html_e( '6–10 (Small)', 'seoanalyst' ); ?></option>
                <option value="11-20" <?php selected( $team_size, '11-20' ); ?>><?php esc_html_e( '11–20 (Growing)', 'seoanalyst' ); ?></option>
                <option value="21-50" <?php selected( $team_size, '21-50' ); ?>><?php esc_html_e( '21–50 (Established)', 'seoanalyst' ); ?></option>
                <option value="51-100" <?php selected( $team_size, '51-100' ); ?>><?php esc_html_e( '51–100 (Mid-size)', 'seoanalyst' ); ?></option>
                <option value="101-250" <?php selected( $team_size, '101-250' ); ?>><?php esc_html_e( '101–250 (Large)', 'seoanalyst' ); ?></option>
                <option value="251-500" <?php selected( $team_size, '251-500' ); ?>><?php esc_html_e( '251–500 (Enterprise)', 'seoanalyst' ); ?></option>
                <option value="500+" <?php selected( $team_size, '500+' ); ?>><?php esc_html_e( '500+ (Global)', 'seoanalyst' ); ?></option>
            </select>
        </div>

		<!-- Location -->
		<div class="reg-form-control form-half-width">
			<label for="state"><?php esc_html_e( 'Location HQ', 'seoanalyst' ); ?> <span class="required-star red-color">*</span></label>
			<span><?php esc_html_e( 'Where you’re based', 'seoanalyst' ); ?></span>
			<div class="dropdown-col d-flex">
			<select name="state" id="state"  data-require="required" class="input-field">
                <option value=""><?php esc_html_e( 'Choose State', 'seoanalyst' ); ?></option>
                <option value="andhra-pradesh" <?php selected( $state, 'andhra-pradesh' ); ?>>Andhra Pradesh</option>
                <option value="arunachal-pradesh" <?php selected( $state, 'arunachal-pradesh' ); ?>>Arunachal Pradesh</option>
                <option value="assam" <?php selected( $state, 'assam' ); ?>>Assam</option>
                <option value="bihar" <?php selected( $state, 'bihar' ); ?>>Bihar</option>
                <option value="chhattisgarh" <?php selected( $state, 'chhattisgarh' ); ?>>Chhattisgarh</option>
                <option value="goa" <?php selected( $state, 'goa' ); ?>>Goa</option>
                <option value="gujarat" <?php selected( $state, 'gujarat' ); ?>>Gujarat</option>
                <option value="haryana" <?php selected( $state, 'haryana' ); ?>>Haryana</option>
                <option value="himachal-pradesh" <?php selected( $state, 'himachal-pradesh' ); ?>>Himachal Pradesh</option>
                <option value="jharkhand" <?php selected( $state, 'jharkhand' ); ?>>Jharkhand</option>
                <option value="karnataka" <?php selected( $state, 'karnataka' ); ?>>Karnataka</option>
                <option value="kerala" <?php selected( $state, 'kerala' ); ?>>Kerala</option>
                <option value="madhya-pradesh" <?php selected( $state, 'madhya-pradesh' ); ?>>Madhya Pradesh</option>
                <option value="maharashtra" <?php selected( $state, 'maharashtra' ); ?>>Maharashtra</option>
                <option value="manipur" <?php selected( $state, 'manipur' ); ?>>Manipur</option>
                <option value="meghalaya" <?php selected( $state, 'meghalaya' ); ?>>Meghalaya</option>
                <option value="mizoram" <?php selected( $state, 'mizoram' ); ?>>Mizoram</option>
                <option value="nagaland" <?php selected( $state, 'nagaland' ); ?>>Nagaland</option>
                <option value="odisha" <?php selected( $state, 'odisha' ); ?>>Odisha</option>
                <option value="punjab" <?php selected( $state, 'punjab' ); ?>>Punjab</option>
                <option value="rajasthan" <?php selected( $state, 'rajasthan' ); ?>>Rajasthan</option>
                <option value="sikkim" <?php selected( $state, 'sikkim' ); ?>>Sikkim</option>
                <option value="tamil-nadu" <?php selected( $state, 'tamil-nadu' ); ?>>Tamil Nadu</option>
                <option value="telangana" <?php selected( $state, 'telangana' ); ?>>Telangana</option>
                <option value="tripura" <?php selected( $state, 'tripura' ); ?>>Tripura</option>
                <option value="uttar-pradesh" <?php selected( $state, 'uttar-pradesh' ); ?>>Uttar Pradesh</option>
                <option value="uttarakhand" <?php selected( $state, 'uttarakhand' ); ?>>Uttarakhand</option>
                <option value="west-bengal" <?php selected( $state, 'west-bengal' ); ?>>West Bengal</option>
                <option value="andaman-nicobar" <?php selected( $state, 'andaman-nicobar' ); ?>>Andaman and Nicobar Islands</option>
                <option value="chandigarh" <?php selected( $state, 'chandigarh' ); ?>>Chandigarh</option>
                <option value="dadra-nagar-haveli-daman-diu" <?php selected( $state, 'dadra-nagar-haveli-daman-diu' ); ?>>Dadra and Nagar Haveli and Daman and Diu</option>
                <option value="delhi" <?php selected( $state, 'delhi' ); ?>>Delhi (NCT)</option>
                <option value="jammu-kashmir" <?php selected( $state, 'jammu-kashmir' ); ?>>Jammu and Kashmir</option>
                <option value="ladakh" <?php selected( $state, 'ladakh' ); ?>>Ladakh</option>
                <option value="lakshadweep" <?php selected( $state, 'lakshadweep' ); ?>>Lakshadweep</option>
                <option value="puducherry" <?php selected( $state, 'puducherry' ); ?>>Puducherry</option>
            </select>

			<select id="city" name="city" data-require="required" class="input-field" 
                    style="width:100%" data-selected="<?= $city ?>">
                <option value="">Select your city</option>
            </select>
			</div>
		</div>

		<!-- Agency Offers -->
		<div class="reg-form-control form-half-width">
			<label><?php esc_html_e( 'Agency Offers', 'seoanalyst' ); ?></label>
			<span><?php esc_html_e( 'Select your specialties', 'seoanalyst' ); ?></span>
			<div class="radio-group d-flex">
				<label class="inner-column"><input type="radio" name="agency_offer" value="free" <?php checked( $agency_offer, 'free' ); ?>> <?php esc_html_e( 'Free Audit', 'seoanalyst' ); ?></label>
				<label class="inner-column"><input type="radio" name="agency_offer" value="premium" <?php checked( $agency_offer, 'premium' ); ?>> <?php esc_html_e( 'Premium Audit', 'seoanalyst' ); ?></label>
			</div>
		</div>
	</div>
</div>
<script>

 jQuery("#city").select2({
    placeholder: "Select your city",
    allowClear: true,
    width: '100%',
    minimumResultsForSearch: 0 // always show search box
});

 jQuery("#state").select2({
    placeholder: "Choose city",
    allowClear: true,
    width: '100%',
    minimumResultsForSearch: 0 // always show search box
});
	jQuery('.select-2-dropdown-service').select2({
		placeholder: "Clients search by these, so choose wisely!",
		maximumSelectionLength: 6,
		allowClear: true
	});
</script>

