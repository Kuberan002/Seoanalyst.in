<?php
/**
 * Render the "Why Choose Us" section on the homepage.
 */
function render_why_choose_us_section() {
	$title = get_option( 'seo_why_choose_us_title' );
	ob_start();
	?>

	<section class="why-choose-section">
		<div class="container">
			<div class="why-choose-us">
				<?php if ( $title ) : ?>
					<h2><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php for ( $i = 1; $i <= 3; $i++ ) : 
					$icon = get_option( "seo_why_item_{$i}_icon" );
					$item_title = get_option( "seo_why_item_{$i}_title" );
					$item_desc = get_option( "seo_why_item_{$i}_desc" );
					?>
					<div class="grid-view">
						<?php if ( $icon ) : ?>
							<img src="<?php echo esc_url( $icon ); ?>" alt="">
						<?php endif; ?>
						<?php if ( $item_title ) : ?>
							<h5><?php echo esc_html( $item_title ); ?></h5>
						<?php endif; ?>
						<?php if ( $item_desc ) : ?>
							<p><?php echo esc_html( $item_desc ); ?></p>
						<?php endif; ?>
					</div>
				<?php endfor; ?>
			</div>
			</div>
		</div>
	</section>

	<?php
	return ob_get_clean();
}
add_shortcode( 'why_choose_us', 'render_why_choose_us_section' );
