<?php
/**
 * Slot Module Settings
 * Adds a submenu under Homepage Settings
 */

function seo_register_slot_module_settings_menu() {
	add_submenu_page(
		'seo_homepage_settings',         // Parent slug (adjust if your homepage menu slug differs)
		'Slot Module Settings',         // Page title
		'Slot Modules',                 // Menu title
		'manage_options',               // Capability
		'seo_slot_module_settings',      // Menu slug
		'seo_render_slot_module_settings_page' // Callback function
	);
}
add_action('admin_menu', 'seo_register_slot_module_settings_menu');

function seo_render_slot_module_settings_page() {
	wp_enqueue_media();
	?>
	<div class="wrap">
		<h1>Slot Module Settings</h1>
		<form method="post" action="options.php">
			<?php
			settings_fields('seo_slot_module_settings_group');
			do_settings_sections('seo_slot_module_settings');
			submit_button();
			?>
		</form>
		<script>
			jQuery(document).ready(function($) {
				$('.upload-image-button').click(function(e) {
					e.preventDefault();
					const button = $(this);
					const container = button.closest('.seo-image-upload');
					const input = container.find('.image-url');
					const preview = container.find('.image-preview');

					const customUploader = wp.media({
						title: 'Select Image',
						button: {
							text: 'Use this image'
						},
						multiple: false
					});

					customUploader.on('select', function() {
						const attachment = customUploader.state().get('selection').first().toJSON();
						input.val(attachment.url);
						preview.html('<img src="' + attachment.url + '" style="max-width:150px;"/>');
					});

					customUploader.open();
				});
			});

		</script>
	</div>
	<?php
}

function seo_register_slot_module_settings() {
	register_setting('seo_slot_module_settings_group', 'seo_slot_modules');

	add_settings_section(
		'seo_slot_section',
		'Configure Slot Modules',
		'__return_false',
		'seo_slot_module_settings'
	);

	$slots = ['Professional', 'Agencies', 'Job'];
	foreach ($slots as $slot) {
		$id = strtolower($slot);
		
		add_settings_field(
			"{$id}_section_title",
			"<h2>{$slot} Module</h2>",
			'__return_false',
			'seo_slot_module_settings',
			'seo_slot_section'
		);

		add_settings_field(
			"{$id}_tag",
			"$slot - Tag Name",
			'seo_slot_text_field_callback',
			'seo_slot_module_settings',
			'seo_slot_section',
			['label_for' => "{$id}_tag"]
		);

		add_settings_field(
			"{$id}_title",
			"$slot - Title",
			'seo_slot_text_field_callback',
			'seo_slot_module_settings',
			'seo_slot_section',
			['label_for' => "{$id}_title"]
		);

		add_settings_field(
			"{$id}_description",
			"$slot - Description",
			'seo_slot_textarea_field_callback',
			'seo_slot_module_settings',
			'seo_slot_section',
			['label_for' => "{$id}_description"]
		);

		add_settings_field(
			"{$id}_button_name",
			"$slot - Button Name",
			'seo_slot_text_field_callback',
			'seo_slot_module_settings',
			'seo_slot_section',
			['label_for' => "{$id}_button_name"]
		);

		add_settings_field(
			"{$id}_button_link",
			"$slot - Button Link",
			'seo_slot_text_field_callback',
			'seo_slot_module_settings',
			'seo_slot_section',
			['label_for' => "{$id}_button_link"]
		);

		add_settings_field(
			"{$id}_image",
			"$slot - Image",
			'seo_slot_image_field_callback',
			'seo_slot_module_settings',
			'seo_slot_section',
			['label_for' => "{$id}_image"]
		);
	}
}
add_action('admin_init', 'seo_register_slot_module_settings');

function seo_slot_text_field_callback($args) {
	$options = get_option('seo_slot_modules');
	$value = isset($options[$args['label_for']]) ? esc_attr($options[$args['label_for']]) : '';
	echo "<input type='text' name='seo_slot_modules[{$args['label_for']}]' value='{$value}' class='regular-text' />";
}

function seo_slot_textarea_field_callback($args) {
	$options = get_option('seo_slot_modules');
	$value = isset($options[$args['label_for']]) ? esc_textarea($options[$args['label_for']]) : '';
	echo "<textarea name='seo_slot_modules[{$args['label_for']}]' rows='4' class='large-text'>{$value}</textarea>";
}

function seo_slot_image_field_callback($args) {
	$options = get_option('seo_slot_modules');
	$value = isset($options[$args['label_for']]) ? esc_url($options[$args['label_for']]) : '';
	$id = $args['label_for'];

	echo "<div class='seo-image-upload'>";
	echo "<input type='text' id='{$id}' name='seo_slot_modules[{$id}]' value='{$value}' class='regular-text image-url' />";
	echo "<input type='button' class='button upload-image-button' value='Upload Image' />";
	echo "<div class='image-preview' style='margin-top:10px;'>";
	if ($value) {
		echo "<img src='{$value}' style='max-width:150px;'/>";
	}
	echo "</div></div>";
}
