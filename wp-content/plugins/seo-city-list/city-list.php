<?php
/**
 * Plugin Name: Looking Beyond Section
 * Description: Displays the "Looking beyond Delhi?" section with dynamic city buttons from category meta (sc_city_name).
 * Version: 1.0
 * Author: Kuberan S
 */

if (!defined('ABSPATH')) {
    exit;
}

function lb_display_looking_beyond_section() {
    ob_start(); ?>
<style>
    a.city-link span {
    color: #1c2d98;
    margin-bottom: 0px !important;
}
a.city-link{
    
    align-items: center;
    justify-content: center;
    line-height: 1.5;
}.all-city-buttons{
    align-items: center;
    justify-content: center;}

</style>
    <section class="looking-beyond py-40">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-12">
                    <h2 class="text-blue font-48 mb-12">Looking for top SEO agencies across India?</h2>
                    <p class="font-16 text-black mb-24">Explore trusted SEO professionals and agencies from every major city — from Chennai to Chandigarh, from Mumbai to Madurai, from Kochi to Kolkata!

</p>

                    <div class="all-city-buttons heap-container mb-16" id="heap">
    <?php
    // Try WordPress meta ordering (requires WP version that supports termmeta ordering)
    $categories = get_terms(array(
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'meta_key'   => 'sc_city_name', // the termmeta key
        'orderby'    => 'meta_value',   // order by meta value
        'order'      => 'ASC'
    ));

    if (!empty($categories) && !is_wp_error($categories)) {
        foreach ($categories as $category) {
            $city_name = get_term_meta($category->term_id, 'sc_city_name', true);
            if (!empty($city_name)) {
                $category_link = get_term_link($category);
                echo '<a href="' . esc_url($category_link) . '" class="city-link">'
                    . esc_html($city_name) . ' <span>→</span></a>';
            }
        }
    }
    ?>
</div>


                    <!--script>
                        function buildHeap(containerId) {
                            const container = document.getElementById(containerId);
                            const items = Array.from(container.children);
                            container.innerHTML = "";

                            let rowSize = Math.min(5, items.length);
                            let index = 0;

                            while (index < items.length) {
                                const row = document.createElement("div");
                                row.className = "heap-row";

                                for (let i = 0; i < rowSize && index < items.length; i++) {
                                    row.appendChild(items[index]);
                                    index++;
                                }

                                container.appendChild(row);
                                rowSize = Math.max(1, rowSize - 1);
                            }
                        }

                        document.addEventListener("DOMContentLoaded", function() {
                            buildHeap("heap");
                        });
                    </script-->

                    <p class="font-14 text-grey mb-0">Your city’s best SEO agencies are just one click away.

</p>
                </div>
            </div>
        </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode('looking_beyond_section', 'lb_display_looking_beyond_section');
