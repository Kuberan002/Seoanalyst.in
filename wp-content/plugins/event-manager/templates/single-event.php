<?php
// Plugin template for single event
if (!defined('ABSPATH')) exit;


global $wpdb;
$tbl = em_get_table_name();
$slug = get_query_var('event_slug');

if (empty($slug)) {
    status_header(404);
    echo '<div class="wrap"><h1>Event not found</h1></div>';
    get_footer();
    exit;
}

$event = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$tbl} WHERE slug = %s", sanitize_text_field($slug)));

// After fetching $event
if ( isset($event) && !empty($event->title) ) {

    // ✅ Keep your original meta title logic unchanged
    add_filter('rank_math/frontend/title', function($title) use ($event) {
        $event_name  = $event->title;
        $start_date  = date_i18n('F j, Y', strtotime($event->start_datetime));
        $title = sprintf('%s - %s | SEO Events in India', $event_name, $start_date);
        return $title;
    });

    // ✅ Meta description in your requested format
    add_filter('rank_math/frontend/description', function($description) use ($event) {
        $event_name  = $event->title;
        $start_date  = date_i18n('F j, Y', strtotime($event->start_datetime));
        $city        = !empty($event->location) ? $event->location : 'India';

        // 👉 Meta description as you specified
        $description = sprintf(
            'Join %s on %s in %s. Explore the latest in SEO, AI, and growth marketing with India’s leading professionals -- all with your hub for SEO events & networking in India.',
            $event_name,
            $start_date,
            $city
        );

        return $description;
    }, 99);
}

get_header();
if (!$event) {
    status_header(404);
    echo '<div class="wrap"><h1>Event not found</h1></div>';
    get_footer();
    exit;
}
?>
<style>
      /* Event Hero Section */
      .event-detailhero {
            background: linear-gradient(90deg, #1d4ed8, #0ea5e9);
            color: white;
            padding: 4rem 2rem 3rem;
            position: relative;
            overflow: hidden;
        }

        .event-detailhero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="tech-pattern" width="30" height="30" patternUnits="userSpaceOnUse"><circle cx="15" cy="15" r="2" fill="rgba(255,255,255,0.1)"/><rect x="10" y="10" width="3" height="3" fill="rgba(255,255,255,0.05)"/><polygon points="20,12 22,15 20,18" fill="rgba(255,255,255,0.08)"/></pattern></defs><rect width="100" height="100" fill="url(%23tech-pattern)"/></svg>');
            opacity: 0.3;
        }
        svg.eventdetails-meta-icon path {
    color: #fff;
}
        .eventdetail-hero-content {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

      
        .eventdetail-badges {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .eventdetail-badge {
            background: rgba(255, 107, 53, 0.9);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .eventdetail-category-badge  {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .eventdetail-title  {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .eventdetail-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            max-width: 700px;
            line-height: 1.5;
        }

        .eventdetails-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .eventdetails-meta-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 1.1rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .eventdetails-meta-icon {
            width: 24px;
            height: 24px;
            opacity: 0.9;
            flex-shrink: 0;
        }

        .eventdetails-meta-content {
            flex: 1;
        }

        .eventdetails-meta-label {
            font-size: 0.85rem;
            opacity: 0.8;
            margin-bottom: 0.2rem;
        }
.event_img {
    top: -140px;
}
        .eventdetails-meta-value {
            font-weight: 600;
        }

        .eventdetails-event-actions {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: #ff6b35;
            color: white;
            padding: 1rem 2rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
        }

        .btn-primary:hover {
            background: #e55a2b;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 107, 53, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 1rem 2rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            /* background: white; */
            margin-top: -2rem;
            border-radius: 25px 25px 0 0;
            min-height: calc(100vh - 200px);
            position: relative;
            z-index: 3;
        }

        .content-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 4rem;
        }

        .eventdetails-main-details {
            min-width: 0;
        }

        .eventdetails-detail-section {
            /* margin-bottom: 3rem; */
            /* padding: 2.5rem; */
            /* background: #f8f9fa; */
            /* border-radius: 20px; */
            /* border: 1px solid #e9ecef; */
        }

        .eventdetails-section-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #333;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .eventdetails-section-icon {
            width: 32px;
            height: 32px;
            background: #ff6b35;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .eventdetails-description-content {
            line-height: 1.7;
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .eventdetails-description-content p {
            margin-bottom: 1.5rem;
        }

</style>

<div class="wrap event-single pt-0" >
    
    
    
    <!-- Event Hero Section -->
 <section class="event-detailhero mt-80">
        <div class="eventdetail-hero-content text-white">
           

            <div class="eventdetail-badges">
                <div class="eventdetail-badge">
                    ðŸš€  <?php echo esc_html($event->category); ?>
                </div>
                <!--<div class="eventdetail-badge eventdetail-category-badge ">-->
                <!--    SEO Conference-->
                <!--</div>-->
                <!--<div class="eventdetail-badge eventdetail-category-badge ">-->
                <!--    <?php echo esc_html($event->category); ?>-->
                <!--</div>-->
            </div>
            <?php if (!empty($event->title)): ?>
                <h1 class="eventdetail-title text-white"><?php echo esc_html($event->title); ?></h1>
            <?php endif; ?>
            <!--<p class="eventdetail-subtitle text-white">Join India's largest SEO conference featuring industry experts, networking opportunities, and hands-on workshops designed to elevate your digital marketing strategy and drive organic growth.</p>-->
            <?php if (!empty($event->start_datetime)): ?>
            <div class="eventdetails-meta">
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 11H7v6h2v-6zm4 0h-2v6h2v-6zm4 0h-2v6h2v-6zm2.5-9H18V0h-2v2H8V0H6v2H3.5A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM20 20H4V7h16v13z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">Start Date</div>
                        <div class="eventdetails-meta-value text-white"><?php echo esc_html($event->start_datetime); ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($event->end_datetime)): ?>
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 11H7v6h2v-6zm4 0h-2v6h2v-6zm4 0h-2v6h2v-6zm2.5-9H18V0h-2v2H8V0H6v2H3.5A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM20 20H4V7h16v13z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">End Date</div>
                        <div class="eventdetails-meta-value text-white"><?php echo esc_html($event->end_datetime); ?></div>
                    </div>
                </div>
                <?php endif ?>
                <?php if (!empty($event->location)): ?>
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">Location</div>
                        <div class="eventdetails-meta-value text-white"><?php echo esc_html($event->location); ?></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($event->type)): ?>
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">Event Type</div>
                        <div class="eventdetails-meta-value text-white"><?php echo esc_html($event->type); ?></div>
                    </div>
                </div>
                <?php endif ?>
                <!--<div class="eventdetails-meta-item">-->
                <!--    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">-->
                <!--        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>-->
                <!--    </svg>-->
                <!--    <div class="eventdetails-meta-content">-->
                <!--        <div class="eventdetails-meta-label text-white">Attendees</div>-->
                <!--        <div class="eventdetails-meta-value text-white">500+ Expected</div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>

            <div class="eventdetails-event-actions">
                <?php if (!empty($event->registration_link)): ?>
                <a href="<?php echo $event->registration_link; ?>?utm_reference=seoanalyt.in" target="_blank" class="btn-primary">
                    ðŸŽ« Register Now 
                </a>
                <!--  <a href="<?php echo $event->registration_link; ?>" onclick="return false;" class="btn-primary">-->
                <!--    ðŸŽ« Register Now - â‚¹2,999-->
                <!--</a>-->
                <?php endif; ?>
                <!--a href="#" onclick="return false;" class="btn-secondary">
                    ðŸ“‹ Download Brochure
                </a-->
            </div>
        </div>
    </section>



    <section class="event_event_details_sec">
        <div class="container">
            <div class="d-flex event_data_box gap-20  pt-40">
                
                <div class="event_content w-50">
                    
                    <div class="event-description">
                        <?php echo wp_kses_post( wpautop($event->description) ); ?>
                    </div>
                </div>
                <div class="event_img position-relative  w-50 border-radius-8 overflow-hidden mt-40">
                    <!--<img src="https://img.freepik.com/free-vector/seo-optimization-banner_33099-1690.jpg" alt="" class="event_banner w-100 border-radius-8" />-->
                    <?php if (!empty($event->banner_image)): ?>
                        <p><img src="<?php echo esc_url($event->banner_image); ?>" alt="<?php echo esc_attr($event->title); ?>" style="max-width:100%;height:auto;"></p>
                    <?php endif; ?>
                </div>
            </div> 
           
        
            <!--<p><strong>Category:</strong> <?php echo esc_html($event->category); ?></p>-->
            <!--<p><strong>Type:</strong> <?php echo esc_html($event->type); ?></p>-->
            <!--<p><strong>Start:</strong> <?php echo esc_html($event->start_datetime); ?></p>-->
            <!--<p><strong>End:</strong> <?php echo esc_html($event->end_datetime); ?></p>-->
            <!--<?php if (!empty($event->location)): ?>-->
            <!--    <p><strong>Location:</strong> <?php echo esc_html($event->location); ?></p>-->
            <!--<?php endif; ?>-->
        
            <!--<div class="event-description">-->
            <!--    <?php echo wp_kses_post( wpautop($event->description) ); ?>-->
            <!--</div>-->
        
            <!--<?php if (!empty($event->registration_link)): ?>-->
            <!--    <p><a class="button" href="<?php echo esc_url($event->registration_link); ?>" target="_blank">Register</a></p>-->
            <!--<?php endif; ?>-->
        
            <hr>
            <p><em>Published: <?php echo esc_html($event->created_at ?? ''); ?></em></p>
            
        </div>
    </section>
</div>

<?php

get_footer();
?>
