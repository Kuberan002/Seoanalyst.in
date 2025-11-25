<?php
/**
 * Template for displaying a single FAQ post dynamically.
 */
get_header();
?>


<main style="margin-top:100px;">
    <div class="container-custom py-5">
        <div class="row-custom">

            <div class="col-8-custom left-column">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post(); ?>
                        <h1 class="fw-bold" style="font-size: 2rem; margin-bottom: 15px;">
                            <?php the_title(); ?>
                        </h1>
                         <h2 class="faq_category">
                              <?php
                                $terms = get_the_terms( get_the_ID(), 'faq_category' );
                                if ( $terms && ! is_wp_error( $terms ) ) {
                                    foreach ( $terms as $term ) {
                                        echo esc_html( $term->name ) . ' '; // space-separated
                                    }
                                }
                                ?>
                        </h2>
                        <div style="font-size: 1.1rem; color: #444; line-height: 1.6;">
                            <?php the_content(); ?>
                        </div>
                    <?php endwhile;
                endif;
                ?>
            </div>

            <div class="col-4-custom right-column">
                <div class="right-column-content">
                    <h2 class="fw-bold mb-3" style="font-size: 1.5rem; color: #333;">People also ask</h2>
                    <ul class="faq-answer-list">
                        <?php
                        $related_faqs = new WP_Query(array(
                            'post_type'      => 'faq',
                            'posts_per_page' => 4,
                            'post__not_in'   => array(get_the_ID()),
                            'post_status'    => 'publish'
                        ));

                        if ($related_faqs->have_posts()) :
                            while ($related_faqs->have_posts()) : $related_faqs->the_post(); ?>
                                <li class="faq-answer-item">
                                    <a href="<?php the_permalink(); ?>" class="faq-answer-link">
                                        <?php the_title(); ?>
                                    </a>
                                </li>
                            <?php endwhile;
                            wp_reset_postdata();
                        else : ?>
                            <li class="faq-answer-item">No related FAQs found.</li>
                        <?php endif; ?>
                    </ul>
                    <div class="mt-4" style="margin-top: 20px; text-align: left;">
                        <a href="<?php echo get_post_type_archive_link('faq'); ?>" style="
                            display: inline-block;
                            padding: 10px 20px;
                            border-radius: 9999px;
                            background-color: #007bff;
                            color: #fff;
                            text-decoration: none;
                        ">Read more</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php
$schema_code = get_post_meta(get_the_ID(), '_faq_schema_code', true);
if ($schema_code) {
    echo '<script type="application/ld+json">' . $schema_code . '</script>';
}
?>

</main>
<?php get_footer();