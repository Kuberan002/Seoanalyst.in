<?php
function seo_register_why_choose_us_menu() {
	add_submenu_page(
		'seo_homepage_settings', // Parent slug
		'Why Choose Us',
		'Why Choose Us',
		'manage_options',
		'seo_why_choose_us_settings',
		'seo_render_why_choose_us_settings'
	);
}
add_action( 'admin_menu', 'seo_register_why_choose_us_menu' );


function seo_register_why_choose_us_settings() {
	register_setting( 'seo_why_choose_us_group', 'seo_why_choose_us_title' );

	for ( $i = 1; $i <= 3; $i++ ) {
		register_setting( 'seo_why_choose_us_group', "seo_why_item_{$i}_title" );
		register_setting( 'seo_why_choose_us_group', "seo_why_item_{$i}_desc" );
		register_setting( 'seo_why_choose_us_group', "seo_why_item_{$i}_icon" );
	}
}
add_action( 'admin_init', 'seo_register_why_choose_us_settings' );

function seo_render_why_choose_us_settings() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Why Choose Us Section', 'seo-generic-module' ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'seo_why_choose_us_group' );
			do_settings_sections( 'seo_why_choose_us_group' );
			?>
			<table class="form-table">
				<tr>
					<th><label for="seo_why_choose_us_title">Section Title</label></th>
					<td><input type="text" name="seo_why_choose_us_title" value="<?php echo esc_attr( get_option( 'seo_why_choose_us_title' ) ); ?>" class="regular-text" /></td>
				</tr>
				<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
					<tr><th colspan="2"><h3>Feature <?php echo $i; ?></h3></th></tr>
					<tr>
						<th><label for="seo_why_item_<?php echo $i; ?>_title">Title</label></th>
						<td><input type="text" name="seo_why_item_<?php echo $i; ?>_title" value="<?php echo esc_attr( get_option( "seo_why_item_{$i}_title" ) ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="seo_why_item_<?php echo $i; ?>_desc">Description</label></th>
						<td><textarea name="seo_why_item_<?php echo $i; ?>_desc" rows="3" cols="50"><?php echo esc_textarea( get_option( "seo_why_item_{$i}_desc" ) ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="seo_why_item_<?php echo $i; ?>_icon">Icon URL</label></th>
						<td><input type="text" name="seo_why_item_<?php echo $i; ?>_icon" value="<?php echo esc_url( get_option( "seo_why_item_{$i}_icon" ) ); ?>" class="regular-text" /></td>
					</tr>
				<?php endfor; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
