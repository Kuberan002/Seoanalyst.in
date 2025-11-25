<?php get_header(); ?>
<div class="news-archive-container">

    <section class="news-hero mb-80">
        <div class="container">
            <div class="w-100 text-center d-flex flex-wrap-wrap flex-direction-column align-items-center">
                <h1 class="text-white mb-0">
                    <?php single_term_title(); ?> - News by Author
                </h1>
                <p class="text-white m-auto w-80 pb-20">
                    Browse SEO news curated by this author. Stay updated with the latest industry insights and developments.
                </p>
                <p><a href="https://seoanalyst.in/newsletter/" class="button">Get the Weekly SEO Radar in Your Inbox</a></p>
            </div>
        </div>
    </section>

    <section class="mb-80">
        <div class="container">

            <?php if ( have_posts() ) : ?>
                <div class="news-list">

                    <?php while ( have_posts() ) : the_post(); ?>
                        <article class="news-item">
                            <div class="newscover">

                                <!-- Featured Image -->
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="news-featured-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail( 'medium' ); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <div class="news_data_box">
                                    <h2 class="news-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2>

                                    <div class="news-meta">
                                        By <span class="news-author"><?php the_author(); ?></span> |
                                        Published on <span class="news-date"><?php echo get_the_date(); ?></span>
                                    </div>

                                    <div class="news-excerpt">
                                        <?php
                                        $content = wp_strip_all_tags( get_the_content() );
                                        echo wp_trim_words( $content, 20, '...' );
                                        ?>
                                    </div>

                                    <a class="read-more btn-primary" href="<?php the_permalink(); ?>">Read More</a>
                                </div>

                            </div>
                        </article>
                    <?php endwhile; ?>

                </div>

                <div class="pagination">
                    <?php echo paginate_links(); ?>
                </div>

            <?php else : ?>
                <p>No news posts found for this author.</p>
            <?php endif; ?>

        </div>
    </section>

</div>
<?php get_footer();