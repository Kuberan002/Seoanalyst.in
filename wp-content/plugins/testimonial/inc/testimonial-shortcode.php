<?php
/**
 * Testimonial Shortcode
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Testimonial Carousel Shortcode
 *
 * @return string HTML output of the testimonial carousel.
 */
function sa_testimonial_carousel_shortcode() {
	$args = [
		'post_type'      => 'testimonial',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	];

	$testimonials = new WP_Query( $args );

	if ( ! $testimonials->have_posts() ) {
		return '<p>No testimonials found.</p>';
	}

	ob_start(); ?>
	<div class="testimonial-main-wrapper">
		<div class="container">
			<div class="sa-testimonial-carousel owl-carousel" role="region" aria-label="Testimonial Carousel">
				<?php while ( $testimonials->have_posts() ) : $testimonials->the_post();
					$position = get_post_meta( get_the_ID(), '_sa_position', true );
					$rating   = intval( get_post_meta( get_the_ID(), '_sa_rating', true ) );
					$img_url  = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' );
					if ( ! $img_url ) {
						$img_url = plugin_dir_url( dirname( __FILE__ ) ) . 'assets/images/user.png';
					}
					?>
					<article class="testimonial-item" role="group" aria-roledescription="slide">
						<div class="testimonial-content">
							<?php
							if ($rating > 0) {
								$rating = max(1, min(5, $rating));
							} else {
								$rating = 5;
							}
							?>
							<div class="testimonial-top">
								<div class="testimonial-rating text-orange" aria-label="Rating: <?php echo $rating; ?> out of 5 stars" role="img">
									<?php for ($i = 1; $i <= 5; $i++) {
										echo $i <= $rating ? '★' : '☆';
									} ?>
								</div>
								<div class="testimonial-quotes">
									<img src="<?php echo esc_url( plugin_dir_url( dirname( __FILE__ ) ) . 'assets/images/quotes.png' ); ?>" alt="Quote Icon" class="quote-icon" loading="lazy" />
								</div>
							</div>
							<div class="testimonial-author-prof">
								<?php if ( $img_url ): ?>
									<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="testimonial-image" loading="lazy" />
								<?php endif; ?>
								<p class="testimonial-author">
									<strong><?php echo esc_html( get_the_title() ); ?></strong><br>
									<?php
									if( $position === '' ) {
									?>
									<span class="testimonial-position"><?php echo esc_html( $position ); ?></span>
									<?php
									}
									?>
								</p>
							</div>
							<div class="testimonial-text">
								<div class="testimonial-message">
									<?php echo apply_filters( 'the_content', get_the_content() ); ?>
								</div>
							</div>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode('testimonial_carousel', 'sa_testimonial_carousel_shortcode');
