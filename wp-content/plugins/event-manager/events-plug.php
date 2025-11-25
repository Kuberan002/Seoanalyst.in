<?php
/*
 * Plugin Name: Event management
 * Description: This plugin is used to manage a SEO Analyst events system
 * Version: 1.0
 * Author: Kaveri Sivashankar
 * Author URI:
 */
 
 
// function events_enqueue_assets() {
//     if ( is_page( '/add-events/' ) ) {
//         return;
//     }
//     wp_enqueue_style(
//         'seoevents-style',
//         plugin_dir_url(__FILE__) . 'css/addevent-style.css', // adjust name if different
//         array(),
//         time(), // cache-busting version
//         'all'
//     );
// }
// add_action('wp_enqueue_scripts', 'events_enqueue_assets');


// events admin menu code start 
// Hook admin menu
add_action('admin_menu', 'custom_events_menu');

function custom_events_menu() {
    add_menu_page(
        'Events',                // Page title
        'Events',                // Menu title
        'manage_options',        // Capability
        'custom-events',         // Slug
        'custom_events_page',    // Callback
        'dashicons-calendar-alt',// Icon
        20                       // Position
    );
}

function custom_events_page() {
    global $wpdb;
    $table_name = "events"; // change if your table has prefix like $wpdb->prefix . "events"

    // Handle status update
    if (isset($_POST['update_status']) && isset($_POST['event_id']) && isset($_POST['status'])) {
        $wpdb->update(
            $table_name,
            array('status' => sanitize_text_field($_POST['status'])), // or 'event_status' if that's your exact column
            array('id' => intval($_POST['event_id'])),
            array('%s'),
            array('%d')
        );
        echo '<div class="updated"><p>Status updated!</p></div>';
    }

    // Fetch events
    $events = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");

    echo '<div class="wrap"><h1 class="wp-heading-inline">Events</h1><hr class="wp-header-end">';
    echo '<table class="widefat fixed striped">';
    echo '<thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Type</th>
                <th>Location</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
          </thead><tbody>';

    if ($events) {
        foreach ($events as $event) {
            echo '<tr>';
            echo '<td>' . esc_html($event->id) . '</td>';
            echo '<td>' . esc_html($event->title) . '</td>';
            echo '<td>' . esc_html($event->category) . '</td>';
            echo '<td>' . esc_html($event->type) . '</td>';
            echo '<td>' . esc_html($event->location) . '</td>';
            echo '<td>' . esc_html($event->start_datetime) . '</td>';
            echo '<td>' . esc_html($event->end_datetime) . '</td>';

            // Status dropdown
            echo '<td>' . esc_html($event->status) . '</td>';
            echo '<td>
                <form method="post">
                    <input type="hidden" name="event_id" value="' . esc_attr($event->id) . '">
                    <select name="status">
                        <option value="pending" ' . selected($event->status, 'pending', false) . '>Pending</option>
                        <option value="approved" ' . selected($event->status, 'approved', false) . '>Approved</option>
                        <option value="rejected" ' . selected($event->status, 'rejected', false) . '>Rejected</option>
                    </select>
                    <input type="submit" name="update_status" class="button button-primary" value="Update">
                </form>
            </td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="9">No events found.</td></tr>';
    }

    echo '</tbody></table></div>';
}



// events admin menu code end

// Handle Event Submission
add_action('admin_post_nopriv_submit_event', 'handle_event_submission'); // For guests
add_action('admin_post_submit_event', 'handle_event_submission');        // For logged in users

function handle_event_submission() {
    global $wpdb;

    // Verify nonce
    if (!isset($_POST['event_nonce']) || !wp_verify_nonce($_POST['event_nonce'], 'submit_event_nonce')) {
        wp_die('Security check failed');
    }

    // Sanitize inputs
    $event_title       = sanitize_text_field($_POST['eventTitle']);
    $event_category    = sanitize_text_field($_POST['eventCategory']);
    $event_type        = sanitize_text_field($_POST['eventType']);
    $event_description = sanitize_textarea_field($_POST['eventDescription']);
    $event_location    = sanitize_text_field($_POST['eventLocation']);
    $start_datetime    = sanitize_text_field($_POST['startDateTime']);
    $end_datetime      = sanitize_text_field($_POST['endDateTime']);
    $organizer_name    = sanitize_text_field($_POST['organizerName']);
    $organizer_url     = esc_url_raw($_POST['organizerUrl']);
    $contact_email     = sanitize_email($_POST['contactEmail']);
    $contact_phone     = sanitize_text_field($_POST['contactPhone']);
    
    
    $eventcreatorName    = sanitize_text_field($_POST['eventcreatorName']);
    
    $eventcreatorEmail    = sanitize_text_field($_POST['eventcreatorEmail']);
    
    $eventcreatorPhone    = sanitize_text_field($_POST['eventcreatorPhone']);
    
    $registration_link = esc_url_raw($_POST['registrationLink']);
    $ticket_price      = sanitize_text_field($_POST['ticketAmount']);
    $currency          = sanitize_text_field($_POST['currency']);
    $seo_tags          = sanitize_text_field($_POST['seoTags']);
    $linkedin_url      = esc_url_raw($_POST['linkedinUrl']);
    $facebook_url      = esc_url_raw($_POST['facebookUrl']);
    $instagram_url     = esc_url_raw($_POST['instagramUrl']);
    $twitter_url       = esc_url_raw($_POST['twitterUrl']);
  //  $sponsor_amount    = sanitize_text_field($_POST['sponsorAmount']);
    $isPaid            = isset($_POST['isPaid']) ? 1 : 0;
    $isNeed_sponsors   = isset($_POST['isNeedsponsors']) ? 1 : 0;

    // Upload directory for this user
    $upload_dir = wp_upload_dir();
    $user_folder = $upload_dir['basedir'] . '/events/' . sanitize_title_with_dashes($contact_email);
    $user_url    = $upload_dir['baseurl'] . '/events/' . sanitize_title_with_dashes($contact_email);

    if (!file_exists($user_folder)) {
        wp_mkdir_p($user_folder);
    }

    $banner_path = '';
    $thumbnail_path = '';
    $proposal_path = '';

    // Banner upload
    if (!empty($_FILES['bannerFile']['name'])) {
        $banner = wp_handle_upload($_FILES['bannerFile'], ['test_form' => false]);
        if (!isset($banner['error'])) {
            $new_path = $user_folder . '/' . basename($banner['file']);
            rename($banner['file'], $new_path);
            $banner_path = $user_url . '/' . basename($new_path);
        }
    }

    // Thumbnail upload
    if (!empty($_FILES['thumbnailFile']['name'])) {
        $thumb = wp_handle_upload($_FILES['thumbnailFile'], ['test_form' => false]);
        if (!isset($thumb['error'])) {
            $new_path = $user_folder . '/' . basename($thumb['file']);
            rename($thumb['file'], $new_path);
            $thumbnail_path = $user_url . '/' . basename($new_path);
        }
    }

    // Proposal / Sponsorship file upload
    if ($isNeed_sponsors && !empty($_FILES['sponsorshipFile']['name'])) {
        $sponsor = wp_handle_upload($_FILES['sponsorshipFile'], ['test_form' => false]);
        if (!isset($sponsor['error'])) {
            $new_path = $user_folder . '/' . basename($sponsor['file']);
            rename($sponsor['file'], $new_path);
            $proposal_path = $user_url . '/' . basename($new_path);
        }
    }

    // Prepare slug
    $slug = sanitize_title($event_title) . '-' . time();

    // Insert data into DB
    $table_name = 'events';

   $inserted = $wpdb->insert(
    $table_name,
    [
        'title'               => $event_title,
        'category'            => $event_category,
        'type'                => $event_type,
        'description'         => $event_description,
        'location'            => $event_location,
        'start_datetime'      => $start_datetime,
        'end_datetime'        => $end_datetime,
        'organizer_name'      => $organizer_name,
        'organizer_url'       => $organizer_url,
        'contact_email'       => $contact_email,
        'contact_phone'       => $contact_phone,
        'event_addedby_name'  => $eventcreatorName,
        'event_addedby_phone' => $eventcreatorPhone,
        'event_addedby_email' => $eventcreatorEmail,
        'registration_link'   => $registration_link,
        'is_paid'             => $isPaid,
        'currency'            => $currency,
        'ticket_amount'       => $ticket_price,
        'banner_image'        => $banner_path,
        'thumbnail_image'     => $thumbnail_path,
        'seo_tags'            => $seo_tags,
        'linkedin_url'        => $linkedin_url,
        'facebook_url'        => $facebook_url,
        'instagram_url'       => $instagram_url,
        'twitter_url'         => $twitter_url,
        'looking_for_sponsors'=> $isNeed_sponsors,
        'proposal_file'       => $proposal_path,
        'status'              => 'pending',
        'created_at'          => current_time('mysql'),
        'updated_at'          => current_time('mysql'),
        'slug'                => $slug,
    ],
    [
        '%s','%s','%s','%s','%s',
        '%s','%s','%s','%s','%s',
        '%s','%s','%s','%s','%s',
        '%s','%s','%s','%s','%s',
        '%s','%s','%s','%s','%s',
        '%s','%s','%s'
    ]
);


    if ($inserted) {
        wp_redirect(home_url('/add-events/?event=submitted')); 
        exit;
    } else {
        wp_redirect(home_url('/add-events/?error=1'));
        exit;
    }
}


function add_events() {

    // Start buffering output
    ob_start();
    // ob_start();
    // Enqueue CSS
    wp_enqueue_style(
     'addevents-style',
     plugin_dir_url( __FILE__ ) . 'css/addevent-style.css',
     array(),
     '1.0'
 );
   ?>
   
    <!-- Main Content -->
    <main class="main-content bg-blue">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Submit Your Event</h1>
                <p class="page-subtitle">Share your SEO event with India's largest community of SEO professionals and grow your audience</p>
            </div>

            <!-- Form Container -->
            <div class="form-container">
                <div class="success-message" id="successMessage">
                    🎉 Your event has been submitted successfully! We'll review it and get back to you soon.
                </div>

                <!-- <form id="eventForm" novalidate> -->
                <form id="eventForm" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
    <input type="hidden" name="action" value="submit_event">
    <?php wp_nonce_field('submit_event_nonce', 'event_nonce'); ?>
                    <!-- Basic Information -->
                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Basic Information</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Event Title <span class="required">*</span></label>
                                <input type="text" class="form-input" id="eventTitle" name="eventTitle" maxlength="120" placeholder="BrightonSEO Mumbai 2026" required>
                                <span class="char-counter" id="titleCounter">0/120</span>
                                <div class="error-message" id="titleError">Event title is required (10-120 characters)</div>
                            </div>
                        </div>

                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">Event Category <span class="required">*</span></label>
                                <select class="form-select" name="eventCategory" id="eventCategory" required>
                                    <option value="">Select Category</option>
                                    <option value="SEO Conference">SEO Conference</option>
                                    <option value="Digital Marketing">Digital Marketing</option>
                                    <option value="Content Marketing">Content Marketing</option>
                                    <option value="Technical SEO">Technical SEO</option>
                                    <option value="Local SEO">Local SEO</option>
                                    <option value="E-commerce SEO">E-commerce SEO</option>
                                    <option value="Workshop">Workshop</option>
                                    <option value="Webinar">Webinar</option>
                                    <option value="Networking">Networking</option>
                                </select>
                                <div class="error-message" id="categoryError">Please select an event category</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Event Type <span class="required">*</span></label>
                                <div class="radio-group">
                                    <label class="radio-option">
                                        <input type="radio" name="eventType" value="Online" required>
                                        Online
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="eventType" value="Offline" required>
                                        Offline
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="eventType" value="Hybrid" required>
                                        Hybrid
                                    </label>
                                </div>
                                <div class="error-message" id="typeError">Please select an event type</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Event Description <span class="required">*</span></label>
                                <textarea class="form-textarea" name="eventDescription" id="eventDescription" maxlength="1200" placeholder="Join India's largest SEO conference featuring industry experts, networking opportunities, and hands-on workshops..." required></textarea>
                                <span class="char-counter" id="descCounter">0/1200</span>
                                <div class="error-message" id="descError">Event description is required (300-1200 characters)</div>
                            </div>
                        </div>

                        <div class="form-row" id="locationRow">
                            <div class="form-group">
                                <label class="form-label">Event Location <span class="required">*</span></label>
                                <input type="text" name="eventLocation" class="form-input" id="eventLocation" maxlength="180" placeholder="Nehru Centre, Mumbai">
                                <div class="error-message" id="locationError">Event location is required for offline/hybrid events</div>
                            </div>
                        </div>
                    </div>

                    <!-- Date & Time -->
                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Date & Time</h2>
                        
                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">Start Date & Time <span class="required">*</span></label>
                                <input type="datetime-local" name="startDateTime" class="form-input" id="startDateTime" required>
                                <div class="error-message" id="startDateError">Start date must be in the future</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">End Date & Time <span class="required">*</span></label>
                                <input type="datetime-local"  name="endDateTime" class="form-input" id="endDateTime" required>
                                <div class="error-message" id="endDateError">End date must be after start date</div>
                            </div>
                        </div>
                    </div>

                    <!-- Organizer Information -->
                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Organizer Information</h2>
                        
                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">Organizer Name <span class="required">*</span></label>
                                <input type="text" class="form-input" id="organizerName" name="organizerName" maxlength="80" placeholder="SEO India Foundation" required>
                                <div class="error-message" id="organizerError">Organizer name is required (3-80 characters)</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Organizer Profile URL</label>
                                <input type="url" class="form-input" id="organizerUrl" name="organizerUrl" placeholder="https://seoindia.org">
                                <div class="error-message" id="organizerUrlError">Please enter a valid HTTPS URL</div>
                            </div>
                        </div>

                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">Contact Email <span class="required">*</span></label>
                                <input type="email" class="form-input" name="contactEmail" id="contactEmail" placeholder="info@seoindia.org" required>
                                <div class="error-message" id="emailError">Please enter a valid email address</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Contact Phone</label>
                                <input type="tel" class="form-input" name="contactPhone" id="contactPhone" maxlength="20" placeholder="+91 98765 43210">
                                <div class="error-message" id="phoneError">Please enter a valid phone number</div>
                            </div>
                        </div>
                    </div>



                    <!-- Event added by Information -->
                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Event Added By</h2>
                        
                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">Event creator Name <span class="required">*</span></label>
                                <input type="text" class="form-input" id="eventcreatorName" name="eventcreatorName" maxlength="80" placeholder="Enter your name" required>
                                <div class="error-message" id="eventcreatorNameError">Event creator name is required (3-80 characters)</div>
                            </div>
                        </div>

                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">Event Creator Email <span class="required">*</span></label>
                                <input type="email" class="form-input" name="eventcreatorEmail" id="eventcreatorEmail" placeholder="info@seoindia.org" required>
                                <div class="error-message" id="eventcreatorNameError">Please enter a valid email address</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Event Creator Phone</label>
                                <input type="tel" class="form-input" name="eventcreatorPhone" id="eventcreatorPhone" maxlength="20" placeholder="+91 98765 43210">
                                <div class="error-message" id="eventcreatorPhoneError">Please enter a valid phone number</div>
                            </div>
                        </div>
                    </div>



                    <!-- Registration & Pricing -->
                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Registration & Pricing</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Registration Link <span class="required">*</span></label>
                                <input type="url" class="form-input" name="registrationLink" id="registrationLink" placeholder="https://events.com/seo-workshop" required>
                                <div class="error-message" id="regLinkError">Please enter a valid registration URL</div>
                            </div>
                        </div>

                        <div class="form-row">


                             <div class="form-group">

                             <style>
                                .conditional-field {
                                    display: none; /* hidden by default */
                                    margin-top: 10px;
                                }
                                </style>

                                <div class="form-row">
                                <label>
                                    <input type="checkbox" name="isPaid" id="isPaid"> Is it Paid?
                                </label>
                                </div>

                                <div class="conditional-field" id="paidFields">
                                <div class="form-row two-cols" style="margin-top: 16px;">
                                    <div class="form-group">
                                    <select name="currency" class="form-select" id="currency">
                                        <option value="INR">INR (₹)</option>
                                        <option value="USD">USD ($)</option>
                                    </select>
                                    </div>
                                    <div class="form-group">
                                    <input type="number" name="ticketAmount" class="form-input" id="ticketAmount" min="1" step="0.01" placeholder="5000.00">
                                    </div>
                                </div>
                                </div>

                                <script>
                                const isPaidCheckbox = document.getElementById("isPaid");
                                const paidFields = document.getElementById("paidFields");

                                isPaidCheckbox.addEventListener("change", function () {
                                    if (this.checked) {
                                    paidFields.style.display = "block"; // show if paid
                                    } else {
                                    paidFields.style.display = "none"; // hide if free
                                    }
                                });
                                </script>


                                <!-- <label class="form-label">Ticket Price <span class="required">*</span></label>
                                <div class="toggle-group">
                                    <span>Free</span>
                                    <div class="toggle-switch" id="priceToggle">
                                        <div class="toggle-slider"></div>
                                    </div>
                                    <span>Paid</span>
                                </div>
                                
                                <div class="conditional-field" id="paidFields">
                                    <div class="form-row two-cols" style="margin-top: 16px;">
                                        <div class="form-group">
                                            <select name="currency" class="form-select" id="currency">
                                                <option value="INR">INR (₹)</option>
                                                <option value="USD">USD ($)</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input type="number" name="ticketAmount" class="form-input" id="ticketAmount" min="1" step="0.01" placeholder="5000.00">
                                        </div>
                                    </div>
                                </div> -->
                            </div> 
                        </div>
                    </div>

                    <!-- Media Assets -->

                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Media Assets</h2>
                        
                                </div>
                    <div class="form-section form-section d-flex justify-content-space-between ">
                        <!-- <h2 class="eventdetails-section-title">Media Assets</h2> -->
                        
                        <div class="form-row w-50 pe-24">

                            <div class="form-group media-group border-1 p-24 border-radius-4">
                                <label class="form-label">Banner Image (16:9) <span class="required">*</span></label>
                                <input type="file" name="bannerFile" class="file-input" id="bannerFile" accept=".jpg,.jpeg,.png,.webp" required>
                                <!-- <div class="file-upload" id="bannerUpload">
                                    <div class="file-upload-icon">📸</div>
                                    <div class="file-upload-text">Drag & drop your banner image here</div>
                                    <div class="file-upload-hint">JPG, PNG, WebP • 16:9 ratio • Min 1200×675 • Max 2MB</div>
                                    <input type="file" name="bannerFile" class="file-input" id="bannerFile" accept=".jpg,.jpeg,.png,.webp" required>
                                </div> -->
                                <div class="error-message" id="bannerError">Banner image is required</div>
                            </div>
                        </div>

                        <div class="form-row w-50 ps-24">
                            <div class="form-group media-group border-1 p-24 border-radius-4">
                                <label class="form-label">Thumbnail Image (1:1)</label>
                                <input type="file" name="thumbnailFile"  class="file-input" id="thumbnailFile" accept=".jpg,.jpeg,.png,.webp">
                                <!-- <div class="file-upload" id="thumbnailUpload">
                                    <div class="file-upload-icon">🖼️</div>
                                    <div class="file-upload-text">Drag & drop your thumbnail image here</div>
                                    <div class="file-upload-hint">JPG, PNG, WebP • 1:1 ratio • Min 400×400 • Max 1MB</div>
                                    <input type="file" name="thumbnailFile"  class="file-input" id="thumbnailFile" accept=".jpg,.jpeg,.png,.webp">
                                </div> -->
                            </div>
                        </div>

                    </div>
<div class="form-section">

<div class="form-row">
                            <div class="form-group">
                                <label class="form-label">SEO Keywords / Tags</label>
                                <input type="text" name="seoTags" class="form-input" id="seoTags" maxlength="200" placeholder="technical SEO, schema, local search">
                                <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                                    Comma-separated keywords (1-10 tags, max 25 chars each)
                                </div>
                                <span class="char-counter" id="tagsCounter">0/200</span>
                            </div>
                        </div>
                                </div>
                    <!-- Social Links -->
                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Social Links</h2>
                        
                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" name="linkedinUrl" class="form-input" id="linkedinUrl" placeholder="https://www.linkedin.com/company/...">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Facebook</label>
                                <input type="url" name="facebookUrl" class="form-input" id="facebookUrl" placeholder="https://www.facebook.com/...">
                            </div>
                        </div>

                        <div class="form-row two-cols">
                            <div class="form-group">
                                <label class="form-label">Instagram</label>
                                <input type="url" name="instagramUrl" class="form-input" id="instagramUrl" placeholder="https://www.instagram.com/...">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Twitter/X</label>
                                <input type="url" name="twitterUrl" class="form-input" id="twitterUrl" placeholder="https://x.com/...">
                            </div>
                        </div>
                    </div>

                    <!-- Sponsorship -->
                    <div class="form-section">
                        <h2 class="eventdetails-section-title">Sponsorship Opportunities</h2>
                        

<style>
    #sponsorshipUpload {
      display: none; /* Hidden by default */
    }
    </style>
  <div class="form-group">
    <label>
      <input type="checkbox" name="isNeedsponsors" id="isNeedsponsors">
      Looking for Sponsors?
    </label>
  </div>

  <div class="form-group" id="sponsorshipUpload">
  <label class="form-label">Sponsorship Proposal (PDF) <span class="required">*</span></label>
    <input type="file" id="sponsorshipFile" name="sponsorshipFile" accept=".pdf,.jpg,.png,.docx">
  </div>

  <script>
    const isNeedsponsors = document.getElementById("isNeedsponsors");
    const sponsorshipUpload = document.getElementById("sponsorshipUpload");

    isNeedsponsors.addEventListener("change", function() {
      if (this.checked) {
        sponsorshipUpload.style.display = "block";
      } else {
        sponsorshipUpload.style.display = "none";
      }
    });
  </script>

                        <!-- <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Looking for Sponsors?</label>
                                <div class="toggle-group">
                                    <span>No</span>
                                    <div class="toggle-switch" id="sponsorToggle">
                                        <div class="toggle-slider"></div>
                                    </div>
                                    <span>Yes</span>
                                </div>
                                
                                <div class="conditional-field" id="sponsorFields">
                                    <div class="form-row" style="margin-top: 20px;">
                                        <div class="form-group">
                                            <label class="form-label">Sponsorship Proposal (PDF) <span class="required">*</span></label>
                                            <div class="file-upload" id="proposalUpload">
                                                <div class="file-upload-icon">📄</div>
                                                <div class="file-upload-text">Upload your sponsorship proposal</div>
                                                <div class="file-upload-hint">PDF only • Max 5MB</div>
                                                <input type="file" name="proposalFile" class="file-input" id="proposalFile" accept=".pdf">
                                            </div>
                                            <div class="error-message" id="proposalError">Sponsorship proposal is required</div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label class="form-label">Expected Sponsorship Amount (INR) <span class="required">*</span></label>
                                            <input type="number" name="sponsorAmount" class="form-input" id="sponsorAmount" min="5000" placeholder="50000">
                                            <div style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                                                Minimum ₹5,000
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>

                    <!-- Guidelines -->
                    <div class="form-section">
                        <div class="checkbox-group">
                            <input type="checkbox" class="checkbox" id="agreeTerms" required>
                            <label class="checkbox-label" for="agreeTerms">
                                <span class="required">*</span> I agree to the <a href="/terms" target="_blank" style="color: #3b82f6;">Terms of Service</a> and <a href="/guidelines" target="_blank" style="color: #3b82f6;">Event Submission Guidelines</a>. I confirm that all information provided is accurate and I have the rights to use all uploaded media.
                            </label>
                        </div>
                        <div class="error-message" id="termsError">You must agree to the terms and guidelines</div>
                    </div>

                    <!-- Submit Button -->
                    <div class="submit-section">
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <div class="loading" id="loadingSpinner"></div>
                            Submit Event for Review
                        </button>
                        <div style="margin-top: 16px; font-size: 14px; color: #6b7280;">
                            Your event will be reviewed within 24-48 hours
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

   <?php 
    return ob_get_clean();
}

add_shortcode('seo-events', 'add_events');
function eventslist() {
    global $wpdb;
    ob_start();

    // Enqueue CSS
    wp_enqueue_style(
        'listevents-style',
        plugin_dir_url(__FILE__) . 'css/list-event.css',
        array(),
        '1.0'
    );

    // Get events from custom table
    $table_name = "events"; 
    $events = $wpdb->get_results("SELECT * FROM $table_name WHERE status = 'approved' ORDER BY start_datetime ASC");

    ?>
    <section class="event-hero mb-80">
      <div class="container">
          <div class="w-100  text-center d-flex flex-wrap-wrap flex-direction-column align-items-center">
        <h1 class="text-white">Discover SEO Events</h1>
        <p class="text-white">Explore upcoming SEO conferences, workshops, and webinars. Stay ahead with the latest industry insights.</p>
        <p><a href="<?php echo esc_url( home_url( '/add-events/' ) ); ?>" class="button">Add Events</a></p>
        </div>
      </div>
    </section>

    <section class="event-list container pb-80">
    <?php if ( $events ) : ?>
        <?php foreach ( $events as $event ) : ?>
          <!-- Event Card -->
          <div class="event-card">
            <div class="event-img">
              <img src="<?php echo esc_url( $event->banner_image ?: 'https://via.placeholder.com/600x300?text=Event+Banner' ); ?>" alt="Event Banner">
            </div>
            <div class="event-content">
              <h2><?php echo esc_html( $event->title ); ?></h2>
              <p class="eventdetails-meta text-blue">
                <strong>Date:</strong> 
                <?php echo date("d M Y", strtotime($event->start_datetime)); ?>
                <?php if ($event->end_datetime) : ?> - <?php echo date("d M Y", strtotime($event->end_datetime)); ?><?php endif; ?>
                | 
                <strong>Location:</strong> <?php echo $event->location ? esc_html($event->location) : 'Online'; ?>
              </p>
              <p class="event-desc">
                <?php echo wp_trim_words( $event->description, 25, '...' ); ?>
              </p>
              <a href="<?php echo esc_url( '/events/'.$event->slug ); ?>" class="btn-primary">View Details</a>
              <!--<a href="<?php //echo esc_url( $event->registration_link ?: '/seoanalyst/events/'.$event->slug ); ?>" class="btn-primary">View Details</a>-->
            </div>
          </div>
        <?php endforeach; ?>
    <?php else : ?>
    <style>
    .no_events{
    display: flex
;
    flex-wrap: wrap;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    }</style>
        <p class="text-center no_events">No upcoming events found.<br/>
        <a href="<?php echo esc_url( home_url( '/add-events/' ) ); ?>" class="button">Add Events</a></p>
    <?php endif; ?>
    </section>
    <?php 

    return ob_get_clean();
}
add_shortcode('list-events', 'eventslist');



function eventdetails() {
    ob_start();
?>
 <!-- Event Hero Section -->
 <section class="event-detailhero mt-80">
        <div class="eventdetail-hero-content text-white">
           

            <div class="eventdetail-badges">
                <div class="eventdetail-badge">
                    🚀 Featured Event
                </div>
                <div class="eventdetail-badge eventdetail-category-badge ">
                    SEO Conference
                </div>
                <div class="eventdetail-badge eventdetail-category-badge ">
                    Hybrid Event
                </div>
            </div>

            <h1 class="eventdetail-title text-white">BrighterSEO Mumbai 2026</h1>
            <p class="eventdetail-subtitle text-white">Join India's largest SEO conference featuring industry experts, networking opportunities, and hands-on workshops designed to elevate your digital marketing strategy and drive organic growth.</p>
            
            <div class="eventdetails-meta">
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 11H7v6h2v-6zm4 0h-2v6h2v-6zm4 0h-2v6h2v-6zm2.5-9H18V0h-2v2H8V0H6v2H3.5A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM20 20H4V7h16v13z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">Date</div>
                        <div class="eventdetails-meta-value text-white">March 12-13, 2026</div>
                    </div>
                </div>
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">Location</div>
                        <div class="eventdetails-meta-value text-white">Nehru Centre, Mumbai</div>
                    </div>
                </div>
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">Event Type</div>
                        <div class="eventdetails-meta-value text-white">Online & Offline</div>
                    </div>
                </div>
                <div class="eventdetails-meta-item">
                    <svg class="eventdetails-meta-icon" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                    <div class="eventdetails-meta-content">
                        <div class="eventdetails-meta-label text-white">Attendees</div>
                        <div class="eventdetails-meta-value text-white">500+ Expected</div>
                    </div>
                </div>
            </div>

            <div class="eventdetails-event-actions">
                <a href="#" onclick="return false;" class="btn-primary">
                    🎫 Register Now - ₹2,999
                </a>
                <a href="#" onclick="return false;" class="btn-secondary">
                    📋 Download Brochure
                </a>
            </div>
        </div>
    </section>


    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="eventdetails-main-details">
                <!-- About Section -->
                <section class="eventdetails-detail-section d-flex gap-20 overflow-hidden my-80">
                    <div class="events_left_box w-50">
                            <h2 class="eventdetails-section-title">
                                <span class="eventdetails-section-icon">ℹ️</span>
                                About the Event
                            </h2>
                            <div class="eventdetails-description-content">
                                <p>BrighterSEO Mumbai 2026 is India's premier SEO conference bringing together 500+ digital marketing professionals, SEO experts, and industry leaders. Over two action-packed days, you'll discover the latest SEO strategies, algorithm updates, and cutting-edge techniques that are shaping the future of search.</p>
                                
                                <p>This year's conference focuses on practical, actionable insights that you can implement immediately. Whether you're a seasoned SEO professional or just starting your digital marketing journey, this event offers valuable learning opportunities for everyone.</p>
                                
                                <p>Join us for interactive workshops, networking sessions, and exclusive insights from Google-certified experts who will share their proven strategies for achieving higher rankings and driving organic traffic growth.</p>
                            </div>
                    </div>
                    <div class="events_right_box w-50">
                        <img src="https://img.freepik.com/free-vector/seo-optimization-banner_33099-1690.jpg" alt="SEO EVents" class="eventbanner" >
                    </div>
                </section>
</div>
</div>
</main>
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
<?php 

    return ob_get_clean();
}
add_shortcode('event-details', 'eventdetails');

?>
