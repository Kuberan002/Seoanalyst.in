<?php
/**
 * Plugin Name: Testimonial Post Type
 * Description: A custom post type for testimonials with position, image, and ratings.
 * Version:     1.0.0
 * Author:      Siva
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

require_once plugin_dir_path( __FILE__ ) . 'inc/testimonial-shortcode.php';

/**
 * Register Testimonial Custom Post Type.
 */
function sa_register_testimonial_post_type() {
	register_post_type(
		'testimonial',
		array(
			'labels' => array(
				'name'               => __( 'Testimonials', 'sa' ),
				'singular_name'      => __( 'Testimonial', 'sa' ),
				'add_new_item'       => __( 'Add New Testimonial', 'sa' ),
				'edit_item'          => __( 'Edit Testimonial', 'sa' ),
				'menu_name'          => __( 'Testimonials', 'sa' ),
				'name_admin_bar'     => __( 'Testimonial', 'sa' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-testimonial',
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'sa_register_testimonial_post_type' );

/**
 * Add Meta Boxes for Testimonials.
 */
function sa_add_testimonial_meta_boxes() {
	add_meta_box(
		'sa_testimonial_fields',
		__( 'Testimonial Info', 'sa' ),
		'sa_render_testimonial_fields',
		'testimonial',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'sa_add_testimonial_meta_boxes' );

/**
 * Render Meta Box Fields.
 *
 * @param WP_Post $post Current post object.
 */
function sa_render_testimonial_fields( $post ) {
	$position = get_post_meta( $post->ID, '_sa_position', true );
	$rating   = get_post_meta( $post->ID, '_sa_rating', true );

	wp_nonce_field( 'sa_save_testimonial_fields', 'sa_testimonial_nonce' );
	?>
	<p>
		<label for="sa_position"><strong><?php esc_html_e( 'Position', 'sa' ); ?></strong></label><br />
		<input type="text" name="sa_position" id="sa_position" value="<?php echo esc_attr( $position ); ?>" style="width:100%;" />
	</p>
	<p>
		<label for="sa_rating"><strong><?php esc_html_e( 'Rating (1–5)', 'sa' ); ?></strong></label><br />
		<select name="sa_rating" id="sa_rating">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $rating, $i ); ?>>
					<?php echo esc_html( $i . ' Star' . ( $i > 1 ? 's' : '' ) ); ?>
				</option>
			<?php endfor; ?>
		</select>
	</p>
	<?php
}

/**
 * Save Meta Box Fields.
 *
 * @param int $post_id Post ID.
 */
function sa_save_testimonial_fields( $post_id ) {
	if ( ! isset( $_POST['sa_testimonial_nonce'] ) || ! wp_verify_nonce( $_POST['sa_testimonial_nonce'], 'sa_save_testimonial_fields' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['sa_position'] ) ) {
		update_post_meta( $post_id, '_sa_position', sanitize_text_field( $_POST['sa_position'] ) );
	}

	if ( isset( $_POST['sa_rating'] ) ) {
		update_post_meta( $post_id, '_sa_rating', absint( $_POST['sa_rating'] ) );
	}
}
add_action( 'save_post', 'sa_save_testimonial_fields' );


/**
 * Testimonial Enqueue Owl Carousel Assets
 */
function sa_testimonial_enqueue_owl_carousel_assets() {
	// if home page.
	if ( ! is_home() && ! is_front_page() && ! is_page('agencies') ) {
		return;
	}

	wp_enqueue_style('owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css', [], '2.3.4');
	wp_enqueue_style('owl-theme', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css', [], '2.3.4');
	wp_enqueue_script('owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', ['jquery'], '2.3.4', true);

	wp_add_inline_script('owl-carousel', '
		jQuery(document).ready(function($) {
			$(".owl-carousel").owlCarousel({
				loop: true,
				margin: 20,
				nav: true,
				dots: true,
				navText: [
					\'<span aria-label="Previous testimonial" class="owl-prev-icon">\'+
						\'<svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none">\'+
						\'<path d="M12.0165 5.99316L0.918291 6.01431M0.918291 6.01431L5.18432 10.8771M0.918291 6.01431L5.13237 1.51919" stroke="#F2F3E8" stroke-width="0.923077"/>\'+
						\'</svg>\'+
					\'</span>\',
					\'<span aria-label="Next testimonial" class="owl-next-icon">\'+
						\'<svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none">\'+
						\'<path d="M0.48346 6.00684L11.5817 5.98569M11.5817 5.98569L7.31568 1.12286M11.5817 5.98569L7.36763 10.4808" stroke="#F2F3E8" stroke-width="0.923077"/>\'+
						\'</svg>\'+
					\'</span>\'
				],
				responsive: {
					0: { items: 1 },
					768: { items: 1 },
					1024: { items: 2 },
					1050: { items: 3 }
				}
			});
		});
	');

    // Enqueue custom styles for the testimonial carousel
    wp_enqueue_style('sa-testimonial-carousel-style', plugin_dir_url(__FILE__) . 'assets/css/testimonial-carousel.css', [], '1.0.0');
}
add_action('wp_enqueue_scripts', 'sa_testimonial_enqueue_owl_carousel_assets');
