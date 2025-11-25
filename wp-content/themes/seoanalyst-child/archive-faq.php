<?php
/** 
 * Template Name: FAQ Page
 * Description: A custom template for displaying a list of FAQs with pagination.
 */
get_header();
?>

<main class="faq-main">
    <div class="container faq-container">

        <div style="text-align:center; margin-bottom:40px;">
            <h1 style="font-size:32px; margin-bottom:10px; color: #FF5C37;">Your SEO Questions, Answered by Experts</h1>
            <p style="font-size:16px; color:#555; max-width:700px; margin:0 auto;">
                From fixing duplicate content to mastering AI-driven search, find clear, actionable answers to the SEO challenges professionals face today. Trusted insights for SEOs, marketers, and founders who want results.
            </p>
        </div>

        <?php
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        
        $args = array(
            'post_type'      => 'faq',
            'posts_per_page' => 6, // 
            'paged'          => $paged,
    'tax_query'      => array(
        array(
            'taxonomy' => 'faq_city',
            'operator' => 'NOT EXISTS', // exclude posts that have this taxonomy
        ),
    ),
        );
        
        $faq_query = new WP_Query($args);
        
        if ($faq_query->have_posts()) : ?>
            <div class="faq-grid">
                <?php while ($faq_query->have_posts()) : $faq_query->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="faq-card">
                        <h2><?php the_title(); ?></h2>
                        <div><?php echo wp_trim_words(get_the_content(), 20, '...'); ?></div>
                        <span>Read More →</span>
                    </a>
                <?php endwhile; ?>
            </div>
        
            <div id="pagination">
                <?php
                $total_pages = $faq_query->max_num_pages;
        
                if ($total_pages > 1) {
                    echo paginate_links(array(
                        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format'    => '?paged=%#%',
                        'current'   => max(1, $paged),
                        'total'     => $total_pages,
                        'prev_text' => '← Prev',
                        'next_text' => 'Next →',
                        'end_size'  => 1,
                        'mid_size'  => 2,
                    ));
                }
                ?>
            </div>
        
        <?php else : ?>
            <p style="text-align:center;">No FAQs found.</p>
        <?php endif;
        
        wp_reset_postdata();

        ?>
    </div>
    
<style>
/* CSS for the main layout and containers */
.faq-main {
    margin-top: 100px;
}
.faq-container {
    padding: 50px 0;
}

/* CSS for the FAQ grid and cards */
.faq-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.faq-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    border-radius: 8px;
    padding: 20px;
    background: #fff;
    transition: 0.3s;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.faq-card h2 { 
    font-size: 18px; 
    margin-bottom: 10px;
    color: #000000;
}
.faq-card div { font-size: 16px; color: #555; margin-bottom: 10px; }
.faq-card span { 
    color: #0073aa; 
    font-weight: bold; 
    font-size: 14px;
    margin-top: auto;
}
.faq-card:hover { transform: translateY(-3px); box-shadow: 0 6px 10px rgba(0,0,0,0.15); }

/* CSS for the pagination links */
#pagination {
    margin-top: 30px;
    text-align: center;
}
.page-numbers {
    display: inline-block;
    margin: 0 5px;
    padding: 6px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    text-decoration: none;
    color: #000;
    transition: 0.3s;
    margin-top:10px;
}
.page-numbers.current {
    background: #0073aa;
    color: white;
    border-color: #0073aa;
}
.page-numbers:hover {
    background: #0073aa;
    color: white;
    border-color: #0073aa;
}
.prev.page-numbers, .next.page-numbers {
    background: #0073aa;
    color: white;
    border-color: #0073aa;
}
.prev.page-numbers:hover, .next.page-numbers:hover {
    background: #005f90;
    border-color: #005f90;
}

/* Responsive design for the grid */
@media(max-width:1024px){ .faq-grid{ grid-template-columns: repeat(2,1fr); } }
@media(max-width:768px){ 
    .faq-grid{ grid-template-columns: 1fr; } 
    .faq-container {
        padding: 50px 20px;
        margin-bottom: 30px;
    }
    #pagination {
        margin-top: 30px;
        text-align: center;
        width: 100%;
    }
}
</style>
</main>
<?php get_footer();