<?php
get_header();

while ( have_posts() ) : the_post();
    $pid            = get_the_ID();
    $short_desc     = get_post_meta( $pid, 'sc_short_desc', true );
    $reviews_count  = (int) get_post_meta( $pid, 'sc_reviews_count', true );
    $rating         = get_post_meta( $pid, 'sc_rating', true );
    $location       = get_post_meta( $pid, 'sc_location', true );
    $website_url    = get_post_meta( $pid, 'sc_website_url', true );
    $profile_url    = get_post_meta( $pid, 'sc_profile_url', true );
    $quote_url      = get_post_meta( $pid, 'sc_quote_url', true );
    $retainer_value = get_post_meta( $pid, 'sc_retainer_value', true );

    // Simple rendering (add your own styling/markup)
?>
<section class="listing-details">
    <h2><?php the_title(); ?></h2>
  <?php if ( $short_desc ) : ?>
    <p><?php echo esc_html( $short_desc ); ?></p>
  <?php endif; ?>

  <ul>
    <?php if ( $location ) : ?>
      <li><strong>Location:</strong> <?php echo esc_html( $location ); ?></li>
    <?php endif; ?>

    <?php if ( $reviews_count ) : ?>
      <li><strong>Reviews:</strong> <?php echo number_format_i18n( $reviews_count ); ?></li>
    <?php endif; ?>

    <?php if ( $rating !== '' ) : ?>
      <li><strong>Rating:</strong> <?php echo esc_html( $rating ); ?> / 5</li>
    <?php endif; ?>

    <?php if ( $retainer_value !== '' ) : ?>
      <li><strong>Retainer:</strong> <?php echo esc_html( $retainer_value ); ?></li>
    <?php endif; ?>

    <?php if ( $website_url ) : ?>
      <li><a href="<?php echo esc_url( $website_url ); ?>" target="_blank" rel="nofollow noopener">Website</a></li>
    <?php endif; ?>

    <?php if ( $profile_url ) : ?>
      <li><a href="<?php echo esc_url( $profile_url ); ?>" target="_blank" rel="nofollow noopener">Profile</a></li>
    <?php endif; ?>

    <?php if ( $quote_url ) : ?>
      <li><a href="<?php echo esc_url( $quote_url ); ?>" class="btn-quote" target="_blank" rel="nofollow noopener">Get a Quote</a></li>
    <?php endif; ?>
  </ul>

  <?php the_content(); // Optional: Render post content ?>
</section>
<?php endwhile; ?>
<?php get_footer();