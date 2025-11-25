<?php get_header(); ?>
<div class="news-archive-container">
    
    <section class="news-hero mb-80">
    <div class="container">
          <div class="w-100  text-center d-flex flex-wrap-wrap flex-direction-column align-items-center">
        <h1 class="text-white mb-0">India's Only AI SEO News Hub<br/>- Fresh, Curated, Essential</h1>
        <p class="text-white m-auto w-80 pb-20">Stay ahead of Google updates, AI search experiments, and SEO automation workflows with insights from global top SEO minds. No noise - just what matters, delivered every week.</p>
        <p><a href="https://seoanalyst.in/newsletter/" class="button"> Get the Weekly SEO Radar in Your Inbox</a></p>
        </div>
    </div>
</section>

<section class="enable-animation mb-80">
<div class="container">
  <div class="marquee marquee--hover-pause">
    <ul class="marquee__content">
      <li>Google Updates</li>
      <li>AI & Search</li>
      <li>Technical SEO</li>
      <li>Content</li>
      <li>Automation Workflows</li>
      <li>Tools</li>
      <li>Community Hub</li>
    </ul>

    <ul aria-hidden="true" class="marquee__content">
      <li>Google Updates</li>
      <li>AI & Search</li>
      <li>Technical SEO</li>
      <li>Content</li>
      <li>Automation Workflows</li>
      <li>Tools</li>
      <li>Community Hub</li>
    </ul>
  </div>
  </div>
</section>
<section class="mb-80">
    <!--<h1 class="archive-title">News Archive</h1>-->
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
                    <?php else: ?>
                     <div class="news-featured-image">
                            <a href="<?php the_permalink(); ?>">
                               <img src="https://seoanalyst.in/wp-content/uploads/2025/09/seoanalyst-join-us-og.jpg" alt="SEOAnalyst.in" class="placeholder_img" />
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="news_data_box">
                    <h2 class="news-title 123">
                        <a href="<?php the_permalink(); ?>"><?php 
                         $title = wp_strip_all_tags( get_the_title() );
                        echo wp_trim_words( $title, 5, '...' );
    
                        
                     ?></a>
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
            <?php
            echo paginate_links();
            ?>
        </div>

    <?php else : ?>
        <p>No news posts found.</p>
    <?php endif; ?>
    </div>
</section>
</div>
<?php get_footer();