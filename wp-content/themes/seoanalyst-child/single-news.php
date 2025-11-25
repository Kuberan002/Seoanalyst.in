<?php get_header(); ?>
<style>
.news-featured-image img {
    width: 100%;
    height: auto;
}
.news_single_title {
    font-size: 40px;
    color:#f79444;
} 
.news-content table thead tr {
    background: linear-gradient(90deg, #0F68D2 0%, #1F2E9A 100%);
    /*color: #fff;*/
}
.news-content table thead tr th {
    /*background: linear-gradient(90deg, #0F68D2 0%, #1F2E9A 100%);*/
    color: #fff;
}.news-content table tr td, .news-content table tr {
    border-color: #1F2E9A !important;
}
.news-content ul.wp-block-list {
    list-style: disc;
    padding-left: 24px;
    line-height: 1.5;
}
.news-content ul li{
    line-height: 1.7;
}
img.placeholder_img {
    height: 400px;
    width: auto;
}

.news_single_row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 40px; /* spacing between left and right boxes */
}

.news_left_box {
  width: 70%;
}

.news_right_box {
  width: 30%;
}

/* 📱 Tablet & Mobile view */
@media (max-width: 992px) {
  .news_single_row {
    flex-direction: column; /* stack vertically */
  }

  .news_left_box,
  .news_right_box {
    width: 100%;
  }
}


</style>

<!--<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "@id": "https://seoanalyst.in/news/seo-weekly-radar-spam-update-sge-ai-workflow-tools/#newsarticle",
  "url": "https://seoanalyst.in/news/seo-weekly-radar-spam-update-sge-ai-workflow-tools/",
  "headline": "AI SEO News of the Week – Sep 1-7, 2025",
  "description": "Weekly SEO radar covering spam updates, SGE experiments, and AI workflow tools for the week of September 1-7, 2025.",
  "image": "https://seoanalyst.in/wp-content/uploads/2025/09/AI-SEO-News-of-the-Week-1-7-Sep-2025-1024x683.png",
  "datePublished": "2025-09-08T00:00:00+05:30",
  "dateModified": "2025-09-08T00:00:00+05:30",
  "author": {
    "@type": "Person",
    "@id": "https://seoanalyst.in/author/manikandan-nagappan/#author",
    "name": "Manikandan Nagappan",
    "url": "https://seoanalyst.in/author/manikandan-nagappan/"
  },
  "publisher": {
    "@type": "Organization",
    "@id": "https://seoanalyst.in/#organization",
    "name": "SEOAnalyst.in",
    "logo": {
      "@type": "ImageObject",
      "url": "https://seoanalyst.in/wp-content/uploads/2025/07/SEOAnalyst-logo.png"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://seoanalyst.in/news/seo-weekly-radar-spam-update-sge-ai-workflow-tools/"
  }
}
</script>-->
<div class="container">
   <div class=" news_single_row mt-102 pb-40 pt-102 w-100 m-auto">
          <div class="news_left_box">
                <h1 class="news_single_title"><?php the_title(); ?></h1>
       <div class="d-flex w-100 single-new-img">
            <!-- Display Featured Image -->
        <?php if (has_post_thumbnail()) : ?>
            <div class="news-featured-imagee overflow-hidden">
                <?php the_post_thumbnail('large'); ?>
            </div>
            <?php else: ?>
             <div class="news-featured-imagee overflow">
                           
                               <img src="https://seoanalyst.in/wp-content/uploads/2025/09/seoanalyst-join-us-og.jpg" alt="SEOAnalyst.in" class="placeholder_img" />
                          
                        </div>
        <?php endif; ?>
       </div>
       <div class="d-flex flex-direction-column w-100 single-new-content">
       
            <!--<div class="news-meta">-->
            <!--    Categories: <?php the_terms(get_the_ID(), 'news_category', '', ', '); ?>-->
            <!--</div>-->
            
            <?php
$terms = get_the_terms(get_the_ID(), 'news_category');

if (!empty($terms) && !is_wp_error($terms)) : ?>
    <div class="news-meta">
        Categories:
        <?php
        $term_links = array();
        foreach ($terms as $term) {
            $term_links[] = '<a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a>';
        }
        echo implode(', ', $term_links);
        ?>
    </div>
<?php endif; ?>


            <div class="news-content pt-40">
                <?php the_content(); ?>



<?php
// Place this inside your single.php, preferably after the post content
$author_id   = get_the_author_meta('ID');
$author_name = get_the_author_meta('display_name', $author_id);
$author_bio  = get_the_author_meta('description', $author_id);
$author_role = get_the_author_meta('job_title', $author_id); // custom field (ACF or user meta)
$author_img  = get_avatar_url($author_id, array('size' => 150));
?>

<div class="author-bio">
    <div class="author-bio-img">
        <img src="<?php echo esc_url($author_img); ?>" alt="<?php echo esc_attr($author_name); ?>">
    </div>
    <div class="author-bio-content">
        <h3 class="author-name"><?php echo esc_html($author_name); ?></h3>
        <?php if ($author_role): ?>
            <p class="author-role"><?php echo esc_html($author_role); ?></p>
        <?php endif; ?>
        <p class="author-description  pt-12"><?php echo esc_html($author_bio); ?></p>
    </div>
</div>




<style>
    .author-bio {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    background: #fff;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 20px;
    margin-top: 40px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.author-bio-img img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
}

.author-bio-content {
    flex: 1;
}

.author-name {
    font-size: 18px;
    font-weight: bold;
    margin: 0;
    color: #222;
}

.author-role {
    font-size: 15px;
    color: #666;
    margin: 5px 0 10px;
}

.author-description {
    font-size: 15px;
    color: #333;
    line-height: 1.6;
}

/* Responsive */
@media (max-width: 600px) {
    .author-bio {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .author-bio-img img {
        width: 100px;
        height: 100px;
    }
}


</style>
            </div>
    </div>
       
          </div>
          
          
          <div class="news_right_box">
                  <h2 class="fw-bold mb-3" style="font-size: 1.5rem; color: #333;">People also read</h2>
<?php
$random_news = new WP_Query(array(
    'post_type'      => 'news', // or 'post' if using default posts
    'posts_per_page' => 5,
    'orderby'        => 'rand',
));

if ($random_news->have_posts()) :
    echo '<ul class="news-relatedlist">';
    while ($random_news->have_posts()) : $random_news->the_post();
        echo '<li class="news-item mb-12">';
        echo '<a href="' . get_permalink() . '" class="news-link">' . get_the_title() . '</a>';
        echo '</li>';
    endwhile;
    echo '</ul>';
    wp_reset_postdata();
endif;
?>

    <div class="mt-4" style="margin-top: 20px; text-align: left;">
        <a href="/news/" style="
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
   <div class="row news_subscribe_box">
         
    <section class="news-hero mb-80">
    <!--<div class="container">-->
          <div class="w-100  text-center d-flex flex-wrap-wrap flex-direction-column align-items-center">
        <h2 class="text-white mb-0">Stay updated</h2>
        <p class="text-white m-auto w-80 pb-20">Stay ahead of Google updates, AI search experiments, and SEO automation workflows with insights from global top SEO minds. No noise - just what matters, delivered every week.</p>
        <p><a href="https://seoanalyst.in/newsletter/" class="button"> Get the Weekly SEO Radar in Your Inbox</a></p>
        </div>
    <!--</div>-->
</section>
   </div>
   
   <?php
$schema_code = get_post_meta(get_the_ID(), '_news_schema_code', true);
if ($schema_code) {
    echo '<script type="application/ld+json">' . $schema_code . '</script>';
}
?>

</div>
<?php get_footer();