<?php
function seo_render_slot_module_shortcode() {
	ob_start();
	$data = get_option('seo_slot_modules');

	$sections = [
		'professional' => 'Professional',
		'agencies'     => 'Agencies',
		'job'          => 'Job'
	];

	if ($data):
	?>
	<div class="seo-slot-module-wrapper">
		<div class="container">
			<?php foreach ($sections as $key => $label): 
				$tag = $data["{$key}_tag"] ?? '';
				$title = $data["{$key}_title"] ?? '';
				$description = $data["{$key}_description"] ?? '';
				$button_name = $data["{$key}_button_name"] ?? '';
				$button_link = $data["{$key}_button_link"] ?? '#';
				$image = $data["{$key}_image"] ?? '';
			?>
				<div class="seo-slot-row seo-slot-<?php echo esc_attr($key); ?>">
					<div class="seo-slot-content">
						<?php if ($tag): ?>
							<span class="seo-slot-tag text-orange"><?php echo esc_html($tag); ?></span>
						<?php endif; ?>

						<?php if ($title): ?>
							<h2 class="seo-slot-title"><?php echo esc_html($title); ?></h2>
						<?php endif; ?>

						<?php if ($description): ?>
							<p class="seo-slot-description"><?php echo esc_html($description); ?></p>
						<?php endif; ?>

						<?php if ($button_name): ?>
							<a href="<?php echo esc_url($button_link); ?>" class="button seo-slot-button">
								<?php echo esc_html($button_name); ?>
								<svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none"><path d="M0.48346 6.00684L11.5817 5.98569M11.5817 5.98569L7.31568 1.12286M11.5817 5.98569L7.36763 10.4808" stroke="#F2F3E8" stroke-width="0.923077"></path></svg>
							</a>
						<?php endif; ?>
					</div>

					<?php if ($image): ?>
						<div class="seo-slot-image">
							<img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" />
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php endif;

	return ob_get_clean();
}

add_shortcode('seo_slot_modules', 'seo_render_slot_module_shortcode');
