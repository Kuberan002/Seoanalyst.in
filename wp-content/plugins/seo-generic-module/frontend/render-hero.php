<?php
/**
 * Render Hero Section Shortcode
 *
 * @return string HTML output for the hero section.
 */
function render_hero_section() {
	ob_start();

	$title1         = get_option( 'seo_homepage_hero_title1' );
	$title2         = get_option( 'seo_homepage_hero_title2' );
	$description    = get_option( 'seo_homepage_hero_description' );
	$button_text1   = get_option( 'seo_homepage_hero_button_text' );
	$button_url1    = get_option( 'seo_homepage_hero_button_url' );
	$button_text2   = 'Add My Agency'; // Optional second CTA
	$button_url2    = home_url('/join-us/'); // Update if needed

	$bg_color       = get_option( 'seo_homepage_hero_bg_color' );
	$bg_image       = get_option( 'seo_homepage_hero_bg_image' );
	$right_image    = get_option( 'seo_homepage_hero_right_image' );

	$style = '';
	if ( $bg_color ) {
		$style .= 'background-color:' . esc_attr( $bg_color ) . ';';
	}
	if ( $bg_image ) {
		$style .= 'background-image: url(' . esc_url( $bg_image ) . ');';
	}
	?>

	<section class="homepage-hero-section" style="<?php echo esc_attr( $style ); ?>">
		<div class="container">
			<div class="hero-inner" style="">
				<div class="hero-left" >
					<?php if ( $title1 ) : ?>
						<h1 class="top-title"><?php echo $title1; ?></h1>
					<?php endif; ?>

					<?php if ( $title2 ) : ?>
						<h1><?php echo esc_html( $title2 ); ?></h1>
					<?php endif; ?>

					<?php if ( $description ) : ?>
						<p><?php echo $description; ?></p>
					<?php endif; ?>

					<div class="hero-buttons">
						<?php if ( $button_text1 && $button_url1 ) : ?>
							<a href="<?php echo esc_url( $button_url1 ); ?>" class="button"><?php echo esc_html( $button_text1 ); ?></a>
						<?php endif; ?>

						<a href="<?php echo esc_url( $button_url2 ); ?>" class="button button-transparent"><?php echo esc_html( $button_text2 ); ?>
							<svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none"><path d="M0.48346 6.00684L11.5817 5.98569M11.5817 5.98569L7.31568 1.12286M11.5817 5.98569L7.36763 10.4808" stroke="#F2F3E8" stroke-width="0.923077"></path></svg>
						</a>
					</div>
				</div>

				<?php if ( $right_image ) : ?>
					<div class="hero-right">
						<img src="<?php echo esc_url( $right_image ); ?>" alt="Hero Image" />
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php
	return ob_get_clean();
}
add_shortcode( 'hero_section', 'render_hero_section' );
