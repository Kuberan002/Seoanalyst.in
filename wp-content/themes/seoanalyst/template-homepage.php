<?php
/**
 * Template Name: Homepage Template
 *
 * This is a custom homepage template that uses options from the settings page.
 *
 * @package YourTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	echo apply_filters( 'the_content', get_the_content() );
	?>
</main>

<?php
get_footer();