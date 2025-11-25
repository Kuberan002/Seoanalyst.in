<?php get_header(); ?>
<section class="event-hero mb-80">
    <div class="container">
          <div class="w-100  text-center d-flex flex-wrap-wrap flex-direction-column align-items-center">
        <h1 class="text-white">Discover SEO Events</h1>
        <p class="text-white">Explore upcoming SEO conferences, workshops, and webinars. Stay ahead with the latest industry insights.</p>
        <p><a href="https://seoanalyst.in/add-events/" class="button">Add Events</a></p>
        </div>
    </div>
</section>
<div class="container">
    <style>
        .news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin: 20px 0;
}

.news-grid-item {
    border: 1px solid #ddd;
    padding: 15px;
    background: #fff;
    transition: box-shadow 0.3s ease;
}

.news-grid-item:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.news-thumb img {
    max-width: 100%;
    height: auto;
    display: block;
}

.news-title {
    font-size: 1.2em;
    margin: 10px 0;
}

.news-excerpt {
    font-size: 0.95em;
    color: #555;
}

.pagination {
    margin: 20px 0;
    text-align: center;
}

@media (max-width: 768px) {
    .news-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .news-grid {
        grid-template-columns: 1fr;
    }
}

    </style>
    <h1><?php single_term_title(); ?></h1>

    <?php if (have_posts()) : ?>
        <div class="news-grid">
            <?php while (have_posts()) : the_post(); ?>
                <div class="news-grid-item">
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="news-thumb">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>
                        <?php endif; ?>
                        <h2 class="news-title"><?php the_title(); ?></h2>
                        <div class="news-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></div>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('« Prev'),
                'next_text' => __('Next »'),
            ));
            ?>
        </div>

    <?php else: ?>
        <p>No news found in this category.</p>
    <?php endif; ?>
</div>
<?php get_footer();