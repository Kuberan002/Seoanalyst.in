<?php

defined( 'ABSPATH' ) || exit;

/**
 * Register the settings page under Settings menu.
 */
function seo_module_add_admin_menu() {
	add_menu_page(
		'Homepage Settings',           // Page title
		'Homepage Settings',           // Menu title
		'manage_options',              // Capability
		'seo_homepage_settings',       // Menu slug
		'seo_render_homepage_settings',// Callback function
		'dashicons-admin-generic',     // Icon
		30                             // Position
	);
}
add_action( 'admin_menu', 'seo_module_add_admin_menu' );

/**
 * Register individual settings fields.
 */
function seo_module_register_settings() {
	register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_title1' );
    register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_title2' );
    register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_description' );
    register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_button_text' );
    register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_button_url' );
    register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_bg_color' );
    register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_bg_image' );
    register_setting( 'seo_homepage_settings_group', 'seo_homepage_hero_right_image' );
}
add_action( 'admin_init', 'seo_module_register_settings' );

/**
 * Render the settings page HTML.
 */
function seo_render_homepage_settings() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Homepage - Hero Section', 'seo-generic-module' ); ?></h1>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'seo_homepage_settings_group' );
			do_settings_sections( 'seo_homepage_settings_group' );
			?>

			<table class="form-table" role="presentation">

				<tr>
					<th scope="row"><label for="seo_homepage_hero_title1"><?php esc_html_e( 'Hero Title 1', 'seo-generic-module' ); ?></label></th>
					<td><input type="text" id="seo_homepage_hero_title1" name="seo_homepage_hero_title1" value="<?php echo esc_attr( get_option( 'seo_homepage_hero_title1' ) ); ?>" class="regular-text" /></td>
				</tr>

				<tr>
					<th scope="row"><label for="seo_homepage_hero_title2"><?php esc_html_e( 'Hero Title 2', 'seo-generic-module' ); ?></label></th>
					<td><input type="text" id="seo_homepage_hero_title2" name="seo_homepage_hero_title2" value="<?php echo esc_attr( get_option( 'seo_homepage_hero_title2' ) ); ?>" class="regular-text" /></td>
				</tr>

				<tr>
					<th scope="row"><label for="seo_homepage_hero_description"><?php esc_html_e( 'Hero Description', 'seo-generic-module' ); ?></label></th>
					<td><textarea id="seo_homepage_hero_description" name="seo_homepage_hero_description" rows="4" cols="50"><?php echo esc_textarea( get_option( 'seo_homepage_hero_description' ) ); ?></textarea></td>
				</tr>

				<tr>
					<th scope="row"><label for="seo_homepage_hero_button_text"><?php esc_html_e( 'Button Text', 'seo-generic-module' ); ?></label></th>
					<td><input type="text" id="seo_homepage_hero_button_text" name="seo_homepage_hero_button_text" value="<?php echo esc_attr( get_option( 'seo_homepage_hero_button_text' ) ); ?>" class="regular-text" /></td>
				</tr>

				<tr>
					<th scope="row"><label for="seo_homepage_hero_button_url"><?php esc_html_e( 'Button URL', 'seo-generic-module' ); ?></label></th>
					<td><input type="url" id="seo_homepage_hero_button_url" name="seo_homepage_hero_button_url" value="<?php echo esc_url( get_option( 'seo_homepage_hero_button_url' ) ); ?>" class="regular-text" /></td>
				</tr>

				<tr>
					<th scope="row"><label for="seo_homepage_hero_bg_color"><?php esc_html_e( 'Background Color', 'seo-generic-module' ); ?></label></th>
					<td><input type="text" id="seo_homepage_hero_bg_color" name="seo_homepage_hero_bg_color" value="<?php echo esc_attr( get_option( 'seo_homepage_hero_bg_color' ) ); ?>" class="regular-text" placeholder="#ffffff" /></td>
				</tr>

				<tr>
					<th scope="row"><label for="seo_homepage_hero_bg_image"><?php esc_html_e( 'Background Image URL', 'seo-generic-module' ); ?></label></th>
					<td>
						<input type="text" id="seo_homepage_hero_bg_image" name="seo_homepage_hero_bg_image" value="<?php echo esc_url( get_option( 'seo_homepage_hero_bg_image' ) ); ?>" class="regular-text" />
						<p><em><?php esc_html_e( 'Use Media Library URL or paste external image URL.', 'seo-generic-module' ); ?></em></p>
					</td>
				</tr>

				<tr>
					<th scope="row"><label for="seo_homepage_hero_right_image"><?php esc_html_e( 'Right Side Image URL', 'seo-generic-module' ); ?></label></th>
					<td>
						<input type="text" id="seo_homepage_hero_right_image" name="seo_homepage_hero_right_image" value="<?php echo esc_url( get_option( 'seo_homepage_hero_right_image' ) ); ?>" class="regular-text" />
						<p><em><?php esc_html_e( 'Use Media Library URL or paste external image URL.', 'seo-generic-module' ); ?></em></p>
					</td>
				</tr>

			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
