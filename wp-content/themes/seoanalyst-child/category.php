<?php
/**
 * Category Template
 */
error_reporting(0);
get_header();

$term = get_queried_object();
$term_id = $term->term_id;

// Helper: fetch meta cleanly
function sc_get_meta($term_id, $key, $default = '')
{
  $val = get_term_meta($term_id, $key, true);
  return $val !== '' ? $val : $default;
}

// Fetch fields
$city_name = sc_get_meta($term_id, 'sc_city_name');

// Fold 1
$fold1_cta1_text = sc_get_meta($term_id, 'sc_fold1_cta1_text');
$fold1_cta1_link = sc_get_meta($term_id, 'sc_fold1_cta1_link');
$fold1_cta2_text = sc_get_meta($term_id, 'sc_fold1_cta2_text');
$fold1_cta2_link = sc_get_meta($term_id, 'sc_fold1_cta2_link');

// Fold 2
$fold2_desc = sc_get_meta($term_id, 'sc_fold2_desc');

// Fold 3
$fold3_title = sc_get_meta($term_id, 'sc_fold3_title');
$fold3_desc1 = sc_get_meta($term_id, 'sc_fold3_desc1');
$fold3_desc2 = sc_get_meta($term_id, 'sc_fold3_desc2');
$fold3_cta_text = sc_get_meta($term_id, 'sc_fold3_cta_text');

// Fold 4
$fold4_title = sc_get_meta($term_id, 'sc_fold4_title');
$fold4_desc1 = sc_get_meta($term_id, 'sc_fold4_desc1');
$fold4_cards = sc_get_meta($term_id, 'sc_fold4_cards', []);

// Fold 5
$fold5_title = sc_get_meta($term_id, 'sc_fold5_title');    
$fold5_cardsubtitle = sc_get_meta($term_id, 'sc_fold5_cardsubtitle');  

$fold5_desc = sc_get_meta($term_id, 'sc_fold5_desc');
$fold5_cards = sc_get_meta($term_id, 'sc_fold5_cards', []);

// Fold 6
$fold6_title = sc_get_meta($term_id, 'sc_fold6_title');
$fold6_desc = sc_get_meta($term_id, 'sc_fold6_desc');
$fold6_cta_text = sc_get_meta($term_id, 'sc_fold6_cta_text');
$fold6_cta_link = sc_get_meta($term_id, 'sc_fold6_cta_link');
$faq_image = sc_get_meta($term_id, 'sc_faq_image');

// Fold 7
$fold7_title = sc_get_meta($term_id, 'sc_fold7_title');
$city_image = sc_get_meta($term_id, 'sc_city_image');
$fold7_ctas = sc_get_meta($term_id, 'sc_fold7_ctas', []);
?>
 <?php
// --- START: Added code to retrieve and prepare the current city name ---

// 1. Get the current term object
$current_term = get_queried_object();

// Fallback check to ensure we are on a term page and $current_term is an object
if (is_object($current_term) && isset($current_term->term_id)) {
    // 2. Get the custom city name from the term meta (using the key from your previous code)
    $current_city_name = get_term_meta($current_term->term_id, 'sc_city_name', true);
} else {
    // Fallback if not on a term page (e.g., if this template is reused)
    $current_city_name = '';
}

// Prepare the city name for display, ensuring it's not empty and properly escaped
$city_display_name = $current_city_name ? ' ' . esc_html($current_city_name) : '';

// --- END: Added code to retrieve and prepare the current city name ---
?>
<div class="category-page">
    <style>
    
    /* base box-sizing so padding/border don't break widths */
*, *::before, *::after { box-sizing: border-box; }

.city_hero_row {
  --col-gap: 20px; /* adjust spacing between columns */
  display: flex;
  flex-wrap: nowrap;        /* keep side-by-side on desktop */
  gap: var(--col-gap);
  align-items: center;
}

/* Make sure general column class behaves correctly */
.city_hero_col {
  min-width: 0; /* prevents overflow for long content */
}

/* Desktop: left = 60%, right = 40% (subtract half the gap from each side) */
.city_hero_left {
  flex: 0 0 calc(60% - (var(--col-gap) * 0.5));
  max-width: calc(60% - (var(--col-gap) * 0.5));
}

.city_hero_img_col,
.hero-img-coll {
  flex: 0 0 calc(40% - (var(--col-gap) * 0.5));
  max-width: calc(40% - (var(--col-gap) * 0.5));
}

a.btn.btn-orange:hover .category-arrow {
    background: white;
    color: #ff5c37;
}

/* Make sure images inside the image column behave */
.city_hero_img_col img,
.hero-img-coll img {
  display: block;
  width: 100%;
  height: auto;
  max-width: 100%;
}

/* Tablet & Mobile: stack one-by-one full width */
@media (max-width: 1024px) {
  .city_hero_row {
    flex-direction: column;
    flex-wrap: wrap;
  }

  .city_hero_left,
  .city_hero_img_col,
  .hero-img-coll {
    flex: 0 0 100%;
    max-width: 100%;
    width: 100%;
  }
}
/* Target screens up to common tablet size */
@media (max-width: 768px) {
    
    /* 1. Remove Padding/Margins on Main Container (If necessary) */
    .container {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    
    /* 2. Target the button wrapper and enforce full width and correct flow */
    .all-city-buttons { 
        /* Enforce 100% width on the container */
        width: 100% !important; 
        
        display: flex; 
        flex-wrap: wrap;
        flex-direction: row;
        justify-content: center;
        padding: 0 10px; 
        box-sizing: border-box;
    }
    
    a.city-link { 
        margin: 5px 4px !important; 
        font-size: 14px; 
        padding: 4px 12px;
    }
}



</style>

  <section class="hero-fold py-76">
    <div class="container">
      <div class="city_hero_row">
        <!-- Left Content -->
        <div class="city_hero_left city_hero_col">
          <div class="hero-txt-col1">
            <h1 class="text-white">Top SEO & Digital Marketing Agency in <?php echo esc_html($city_name); ?></h1>

            <?php if ($description = sc_get_meta($term_id, 'sc_category_description')): ?>
              <p class="category-description text-white mb-24">
             <div class="text-white">
                <?php echo wp_kses_post($description); ?>
            </div>
              </p>
            <?php endif; ?>
               <div class="btn-group">              
              <?php if ($fold1_cta1_text && !empty($city_name)): ?>
                <a class="btn btn-orange" href="https://seoanalyst.in/agencies/?city='<?php echo urlencode($city_name); ?>'">
                  <?php echo esc_html($fold1_cta1_text); ?>
                </a>
              <?php endif; ?>
              
              <?php if ($fold1_cta2_text): ?>
                <a class="btn btn-outline" href="<?php echo esc_url($fold1_cta2_link ?: 'https://seoanalyst.in/join-us/'); ?>">
                  <?php echo esc_html($fold1_cta2_text); ?><span class="category-arrow text-white">→</span>
                </a>
              <?php endif; ?>
            </div>


          </div>
        </div>
        <!-- Right Image -->
            <div class="city_hero_col city_hero_img_col hero-img-coll" style="
            ">
            
            <?php
            $cat_image = get_term_meta( get_queried_object_id(), 'sc_category_image', true );
            if ( $cat_image ) {
                // Essential styles for a block-level, responsive image
            	echo '<img src="' . esc_url( $cat_image ) . '" alt="" style="max-width: 100%; height: auto; display: block;">';
            }
            ?>
        </div>
      </div>
    </div>
  </section>
  <!-- Fold 2 -->
  <style>
  
  
   
.cards {
  height: 100%; 
}
.category-page .card-curved{
    height:100%;
}

.category-page .btn-blue{
    border: 2px solid #1F2E9A;
    color: #1F2E9A;
}
a.btn.btn-blue:hover {
    background: #1F2E9A !important;
    color: white;
    border: 1px solid white !important;
}

.btn.btn-orange {
    padding-top: 15px;
    border: 2px solid white !important;
}
.btn.btn-orange:hover {
    border: 2px solid #ff5c37 !important;
    transition: 0.5s ease-all;
}
.category-arrow svg {
    padding-top: 10px;
}



    /* ===== Base Styles ===== */
   
    /* ===== Overlay ===== */
    .popup-overlay {
      display: none; 
    position: fixed;
    top: 0; left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.6);
    /*display: flex;*/
    justify-content: center;
    align-items: center;
    z-index: 9999;
    }

    /* ===== Popup Box ===== */
    .popup-box {
    position: relative;
    background: #fff;
    padding: 20px 10px;
    border-radius: 12px;
    width: 90%; 
    max-width: 1100px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    text-align: center;
    animation: fadeIn 0.3s ease;
    overflow: visible;
    margin-bottom: auto; 
    margin-top: auto; 
}
    /* ===== Close Button ===== */
    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 24px;
      color: #555;
      cursor: pointer;
      transition: color 0.3s;
    }

    .close-btn:hover {
      color: #000;
    }
    
#customPopup .featured-container {
    position: relative; 
}
#closePopupBtn {
    /* Base Styles */
    position: absolute; 
    top: 35px;    
    right: 35px;  
    z-index: 10000; 
    color: #ffffff !important;
    font-size: 30px; 
    cursor: pointer;
    display: inline-block;
    
    /* Acceleration and Anchor */
    transform: translateZ(0); 
    transform-origin: 50% 50%; 
    transition: transform 0.4s ease-out, color 0.3s ease-in-out; 
    padding: 0 !important; /* Use !important just to be safe */
    margin: 0 !important;
}

#closePopupBtn:hover {
    transform: rotate(180deg) translateZ(0); 
    color: #f17216; 
}

#closePopupBtn:active {
    transform: scale(0.95); 
    color: #e0600a;
}

#customPopup .featured-left img {
    width: 60px !important; 
    height: 60px !important;
    display: block;
    margin: 0 auto 10px auto;
}



    /* ===== Animations ===== */
    @keyframes fadeIn {
      from { transform: scale(0.9); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    /* ===== Responsive ===== */
    @media (max-width: 480px) {
      .popup-box {
        width: 95%;
        padding: 20px;
      }
    }
  </style>
  <div id="customPopup" class="popup-overlay">
    <div class="popup-box">
        <div id="closePopupBtn">X</div>
     <!-- Featured Listing Section -->
<section class="featured-listing-section">
  <div class="featured-container">
    <!-- Left Section -->
    <div class="featured-left">
      <div class="crown-icon">👑</div>
      <h2>
        Apply for Featured<br/> Listing in <?php echo $city_display_name; ?>
      </h2>
    </div>

    <!-- Right Section -->
    <div class="featured-right">
      <!--form method="POST" action="">
        <h3>Apply for Featured Listing in Chennai</h3>

        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" id="full_name" required>

        <label for="email">Business Email</label>
        <input type="email" name="email" id="email" required>

        <label for="agency_name">Agency Name</label>
        <input type="text" name="agency_name" id="agency_name" required>

        <label for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" required>

        <button type="submit" name="submit_listing">Send My Details</button>

        <p class="note">
          Your details are secure and will only be used for this enquiry.
        </p>
      </form-->
<form id="featuredForm" method="POST">
    <?php
    // Original PHP logic to determine the current URL
    $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
    $current_url .= "://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
    //echo $current_url;
    ?>
    <input type="hidden" readonly value="<?php echo $current_url; ?>" name="city_url" id="city_url" >
    <input type="hidden" readonly value="<?php echo esc_html($city_name); ?>" name="city_name" id="city_name" >

    <label for="full_name">Full Name <span style="color: red;">*</span></label>
    <!-- Applied fixed height for consistency -->
    <input type="text" name="full_name" id="full_name" placeholder=" Smriti Mandana" required style="height: 40px;">
    
    <label for="email">Business Email <span style="color: red;">*</span></label>
    <!-- Applied fixed height for consistency -->
    <input type="email" name="email" id="email" placeholder=" smriti@seoanalyst.in" required style="height: 40px;">
    
    <label for="agency_name">Agency Name <span style="color: red;">*</span></label>
    <!-- Applied fixed height for consistency -->
    <input type="text" name="agency_name" id="agency_name" placeholder="Enter Your SEO Agency Name" required style="height: 40px;">
    
    <!-- MODIFIED PHONE NUMBER FIELD START -->
    <label for="phone">Phone Number <span style="color: red;">*</span></label>
    
    <!-- Outer container for phone input and prefix. Set explicit height for alignment -->
    <div style="display: flex; border: 1px solid #ccc; border-radius: 4px; overflow: hidden; margin-bottom: 15px; height: 40px;">
        <!-- The prefix block: Now uses line-height for vertical centering and removes margin/transform hacks -->
        <span style="
            background-color: #eee; 
            padding: 26px 8px; 
            display: flex; /* Using flex for robust centering */
            align-items: center; 
            justify-content: center; 
            white-space: nowrap; 
            font-weight: 500; 
            border-right: 1px solid #ccc; 
            color: #333; 
            font-size: 15px; 
            height: 100%;
            /* Removed margin-top and transform; relying on flex and precise element sizing */
        ">
            <!-- Content wrapper is gone; elements are direct flex children -->
            <!-- Flag adjustment with requested width -->
            <span style="display: inline-block; width: 1.4em !important; text-align: right;">🇮🇳</span>
            <span style="margin-left: 4px; display: inline-block;">+91</span>
        </span>
        <!-- The actual phone input field: remains unchanged -->
        <input 
            type="text" 
            name="phone" 
            id="phone" 
            required 
            placeholder="7550060400 *"
            style="flex-grow: 1; border: none; outline: none; padding: 0 12px; margin: 0; min-width: 0; height: 100%; box-sizing: border-box;"
        >
    </div>
    <!-- MODIFIED PHONE NUMBER FIELD END -->
    
    <button type="submit">Send My Details</button>
    <p class="note">Your details are secure and will only be used for this enquiry.</p>
    <p id="submissionSuccessMessage" style="color: green; font-weight: bold; margin-top: 10px; display: none;">
    
</p>
    
    <style>
        /* Standard browser support (most modern browsers) */
        input::placeholder {
            opacity: 0.5; /* Reduce opacity to 50% */
            color: inherit; /* Use the input's text color */
        }
        /* Firefox specific selector */
        input::-moz-placeholder {
            opacity: 0.5;
            color: inherit;
        }
        /* IE specific selector */
        input:-ms-input-placeholder {
            opacity: 0.5;
            color: inherit;
        }
    </style>
</form>
        
<!-- Message area -->
<div id="formMessage"></div>
    </div>
  </div>
</section>
<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
 $(document).ready(function() {
  $("#featuredForm").on("submit", function(e) {
    e.preventDefault();

    // Send AJAX request
    $.ajax({
      url: "<?php echo get_stylesheet_directory_uri(); ?>/insert-category.php",// PHP file to handle the insert
      type: "POST",
      data: $(this).serialize(),
      beforeSend: function() {
        $("#formMessage").html("<p style='color:blue;'>Submitting...</p>");
      },
      success: function(response) {
        response = response.trim(); // clean response text

        if (response === "success") {
          $("#formMessage").html("<p style='color:green;'>Form submitted successfully!</p>");
          $("#featuredForm")[0].reset(); // clear the form fields
        } else {
          $("#formMessage").html("<p style='color:red;'>Something went wrong. Please try again.</p>");
        }
      },
      error: function() {
        $("#formMessage").html("<p style='color:red;'>Server error. Try again later.</p>");
      }
    });
  });
});
</script>

<!-- CSS -->
<style>
/* ---------- FEATURED LISTING FORM ---------- */
#customPopup .featured-listing-section {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 60px 20px;
  background-color: #0a1a33;
  color: #fff;
  font-family: "Poppins", sans-serif;
}

/* Container */
#customPopup .featured-container {
  display: flex;
  flex-wrap: wrap;
  max-width: 900px;
  width: 100%;
  background: #fff;
  color: #000;
  border-radius: 10px;
  overflow: hidden;
 
}

/* Left Section */
#customPopup .featured-left {
  flex: 1;
  min-width: 300px;
  background: #0a1a33;
  color: #fff;
  text-align: center;
  padding: 60px 25px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

#customPopup .crown-icon {
  font-size: 50px;
  margin-bottom: 15px;
}

#customPopup .featured-left h2 {
  font-size: 45px;
  line-height: 1.4;
  font-weight: 500;
  color: #F17216;
  padding-bottom:85px;
}

#customPopup .featured-left span {
  color: #F17216;
  font-size: 30px;
}

/* Right Section */
#customPopup .featured-right {
  flex: 1;
  min-width: 300px;
  padding: 8px 25px;
}

#customPopup .featured-right h3 {
  font-size: 20px;
  margin-bottom: 20px;
  color: #111;
  font-weight: 600;
  text-align: center;
}

/* Form Styles */
#customPopup form label {
  font-size: 14px;
  font-weight: 600;
  display: block;
  margin-bottom: 6px;
  color: #333;
}

#customPopup form input {
  width: 100%;
  padding: 12px;
  margin-bottom: 5px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  transition: all 0.3s ease;
}

#customPopup form input:focus {
  border-color: none !important;
  outline: none !important;
  box-shadow: 0 0 5px rgba(43, 83, 255, 0.3);
}

#customPopup form button {
  width: 100%;
  padding: 10px 20px;
  background-color: #2b53ff;
  border: 1px solid transparent;
  color: #fff;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

#customPopup form button:hover {
  background-color: #1e40ff;
}

#featuredForm button:hover {
    background: white !important;
    color: #F17216;
    border: 1px solid #F17216;
    transition: all 0.2s ease;
}

#customPopup .note {
  font-size: 12px;
  color: #777;
  margin-top: 10px;
  text-align: center;
  line-height: 1.5;
}

/* ---------- RESPONSIVE DESIGN ---------- */

/* This is the NEW, CLEAN FIX that should be added to your stylesheet */
@media screen and (max-width: 767px) {
    /* Target the text content inside the customPopup using the ID and the class path.
       This overrides the aggressive inline 'padding: 0 100px;' with a sensible mobile padding. 
       Note: The 'div' is targeted because the inline style is on the div, but adding 
       a small padding to the 'p' tags is often a good practice here too. */
    #customPopup .section-content > div {
        /* This rule targets the element where the padding needs fixing */
        padding: 0 20px !important; 
        text-align: center;
    }
    
    /* Optional: Targeting the actual paragraph tags (p) for extra safety/consistency */
    #customPopup .section-content p {
        padding: 0 !important; /* Ensure the p tag itself doesn't add extra padding */
        margin-left: 0;
        margin-right: 0;
    }
}


/* --- Existing Media Queries (NOT REMOVED) --- */

@media (max-width: 768px) {
  #customPopup .featured-container {
    flex-direction: 
    text-align:
  }

  #customPopup .featured-left,
  #customPopup .featured-right {
    flex: 100%;
    min-width: 100%;
    padding: 40px 25px;
  }

  #customPopup .featured-left h2 {
    font-size: 24px;
  }

  #customPopup form {
    text-align: left;
  }

  #customPopup form button {
    font-size: 15px;
  }
}

@media (max-width: 480px) {
  #customPopup .featured-left {
    padding: 30px 20px;
  }

  #customPopup .featured-left h2 {
    font-size: 22px;
  }

  #customPopup .featured-right {
    padding: 25px 20px;
  }

  #customPopup form input {
    padding: 10px;
  }

  #customPopup form button {
    padding: 10px;
    font-size: 14px;
  }
}

@media screen and (max-width: 767px) {
    
    /* Target the H2 element with the classes 'text-dark dark-blue' */
    .text-dark.dark-blue h2 {

        font-size: 24px !important; 
        line-height: 1.2; 
        text-align: center;
       padding-left: 20px !important;
        padding-right: 20px !important;
    }
}

@media screen and (max-width: 767px) {
    
    /* FIX 1: Responsive Spacing and Sizing for the Main Title Section */
    
    /* Target the H2 Title container for horizontal padding (gutter)
       This targets the element containing the title, currently <div class="col-sm-12 text-left col-lg-6"> 
       based on the surrounding code/screenshots. This ensures space on the left/right. */
    .col-sm-12.text-left.col-lg-6 {
        padding-left: 20px !important;
        padding-right: 20px !important;
        /* Ensure the text is centered within the new space */
        text-align: center !important; 
    }
    
    /* Target the H2 Title itself to reduce its font size (assuming it has the classes) */
    .text-dark.dark-blue {
        font-size: 24px !important; /* Smaller size for mobile screens */
        line-height: 1.2; 
        text-align: center;
    }


    /* FIX 2: Responsive Spacing and Sizing for the Paragraph "Let's get your agency..." */

    /* Target the wrapper for the 'Let's get your agency...' paragraph */
    .card-para {
        /* Add consistent horizontal padding for readability */
        padding-left: 20px !important;
        padding-right: 20px !important;
    }

    /* Target the paragraph text itself inside the card-para */
    .card-para p {
        /* Ensure text is centered and any excessive margins are reduced for mobile */
        text-align: center !important;
        margin-left: auto !important;
        margin-right: auto !important;
        font-size: 15px !important; /* Slightly smaller, more readable font */
        
        /* The inline 'max-width: 400px;' is already good for controlling width, 
           so we just need to ensure the parent padding applies the gutter. */
    }
}

@media screen and (max-width: 767px) {
    /* A. Fix for the main page title section */
    /* Targets the <div class="col-sm-12 text-left col-lg-6"> container */
    .col-sm-12.text-left.col-lg-6 {
        padding-left: 20px !important;
        padding-right: 20px !important;
        text-align: center !important; 
    }
    
    /* B. Fix for the main page H2 title font size */
    .text-dark.dark-blue {
        font-size: 24px !important; 
        line-height: 1.2; 
        text-align: center;
    }

    /* C. Fix for the 'SUCCESS' message paragraph (Overrides inline padding) */
    #customPopup .section-content > div[style*="padding: 0 100px"] {
        padding: 0 20px !important; 
        text-align: center;
    }

    /* D. Fix for the 'Let's get your agency...' paragraph below the cards */
    .card-para {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
    
    /* E. Image sizing fix for mobile */
    #customPopup .featured-left img {
        width: 60px !important; 
        height: 60px !important;
        display: block;
        margin: 0 auto 0 auto; 
    }
}

@media screen and (min-width: 1200px) {
    
    /* A. Lock down the internal container width */
    #customPopup .featured-container {
        max-width: 1100px !important; 
        margin-left: auto !important;
        margin-right: auto !important;
    }
    
    /* B. Ensure the right side (form) doesn't take up too much width */
    #customPopup .featured-right {
        /* Set a fixed pixel size for the form on large screens */
        flex-basis: 450px !important; 
        max-width: 450px !important;
        min-width: 450px !important;
        /* The left dark section will take the remaining space (1100px - 450px) */
    }
}

@media screen and (max-width: 767px) {
    
    /* ================================================= */
    /* 1. OVERLAY & POPUP BOX CLEANUP (Fixes the White Line) */
    /* ================================================= */
    
    .popup-overlay {
        align-items: flex-start !important; 
        padding-top: 20px !important; 
        padding-bottom: 20px !important; 
        overflow-y: auto !important; 
    }

    .popup-box {
        position: relative !important; 
        margin-top: 0 !important; 
        margin-bottom: 0 !important; 
        padding: 0 !important; /* CRITICAL: Remove all padding from the box itself */
        border: none !important; /* CRITICAL: Ensure no unexpected border is showing */
        box-shadow: none !important; /* Ensure no unexpected box shadow is visible */
        width: 90% !important; /* Ensure the box fits well on the screen */
    }
    
    /* ================================================= */
    /* 2. CLOSE BUTTON VISIBILITY (THE DEFINITIVE FIX) */
    /* ================================================= */
    
    /* Make the dark section the positioning context */
    #customPopup .featured-left {
        position: relative !important; /* Parent for the button */
        min-height: 100px !important; 
        /* REMOVE TOP PADDING HERE TOO: Use internal padding for the crown/text */
        padding: 0 15px 5px 15px !important; 
        width: 100% !important; 
    }
    
    /* Position the button to the TOP-RIGHT corner of the dark background */
    #closePopupBtn {
        position: absolute !important; 
        
        /* Final perfect position */
        top: 0px !important; 
        right: 0px !important; 
        left: auto !important; 
        
        /* CRITICAL: Add padding to pull the 'X' away from the absolute edge */
        padding: 15px !important; 
        
        /* Keep color white for dark background */
        color: #ffffff !important; 
        font-size: 25px !important;
        z-index: 10002 !important; 
    }
    
  .font-size {
    font-size: 35px !important;
}

    /* ================================================= */
    /* 3. WHITE FORM SECTION FIXES */
    /* ================================================= */
    /* Ensure the white form section has correct padding after removing it from .popup-box */
    #customPopup .featured-right {
        padding: 20px 15px !important; 
    }
    
    /* Rest of the internal spacing adjustments */
    .text-dark.dark-blue {
        font-size: 24px !important; 
        margin-top: 10px !important;
        margin-bottom: 10px !important;
    }

    #customPopup h1, #customPopup h2, #customPopup p {
        margin-top: 5px !important;
        margin-bottom: 5px !important;
    }

    .form-group {
        margin-bottom: 10px !important; 
    }
    
    .col-sm-12.text-left.col-lg-6 {
        padding-left: 20px !important;
        padding-right: 20px !important;
        text-align: center !important; 
    }
}
</style>

    </div>
  </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const openButtons = document.querySelectorAll('.button-popup'); // Select all buttons
  const popup = document.getElementById('customPopup');
  const closeBtn = document.getElementById('closePopupBtn');

  // Loop through all buttons
  openButtons.forEach(button => {
    button.addEventListener('click', (e) => {
      e.preventDefault(); // prevent page jump
      popup.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    });
  });

  // Close popup on button click
  closeBtn.addEventListener('click', () => {
    popup.style.display = 'none';
    document.body.style.overflow = '';
  });

  // Prevent closing when clicking inside the popup box
  popup.addEventListener('click', (e) => {
    const box = document.querySelector('.popup-box');
    if (!box.contains(e.target)) {
      popup.style.display = 'none';
      document.body.style.overflow = '';
    }
  });
});
</script>

  <!--script>
   document.addEventListener('DOMContentLoaded', function() {
  const openBtn = document.getElementById('openPopupBtn');
  const popup = document.getElementById('customPopup');
  const closeBtn = document.getElementById('closePopupBtn');

  openBtn.addEventListener('click', () => {
    popup.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  });

  closeBtn.addEventListener('click', () => {
    popup.style.display = 'none';
    document.body.style.overflow = '';
  });

  popup.addEventListener('click', (e) => {
    const box = document.querySelector('.popup-box');
    if (!box.contains(e.target) && e.target !== closeBtn) {
      e.stopPropagation();
    }
  });
});

  </script-->

  <section class="py-40 featured-seo-agencies">
    <div class="bg-lignt-blue container category-featured-seo py-40 px-tab-40">
      <div class="row justify-content-center">
        <div class="col-12 text-left mb-24">
          <h2 class="text-dark-blue mb-12">Featured SEO Agencies in <?php echo esc_html($city_name); ?></h2>
    
        </div>
      </div>
      <?php //if ( current_user_can('administrator') ) : ?> 
      <style>
          .cards-wrapper {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
  margin: 0 auto;
  padding: 20px 0;
}

.card-column {
  flex: 1 1 calc(33.333% - 20px);
  box-sizing: border-box;
}
.text-white p {
    color: white;
}

/* Responsive */
@media (max-width: 992px) {
  .card-column {
    flex: 1 1 calc(50% - 20px);
  }
}

@media (max-width: 600px) {
  .card-column {
    flex: 1 1 100%;
  }
}

      </style>
            <div class="row justify-content-center">
                <div class="cards-wrapper" style="display: flex; flex-wrap: wrap; margin-left: -5px; margin-right: -5px;"> 
                    <div class="card-column" style="width: 100%; padding: 0 5px; margin-bottom: 20px;">
                        <div style="background-color: #ffffff; border-radius: 16px; padding: 20px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); text-align: center; min-height: 400px;">
                            
                            <div style="margin-bottom: 3px;">
                                <img src="https://seoanalyst.in/wp-content/uploads/2025/11/city-icon-scaled.jpg" alt="Crown Icon" width="80" height="80">
                            </div>
                            
                            <h3 style="font-size: 22px; color: #333; margin-bottom: 15px; line-height: 1.2;">Your Agency Deserves the Premium Spotlight</h3>
                            
                            <p style="font-size: 16px; color: #6c757d; margin-bottom: 18px; max-width: 400px; margin-left: auto; margin-right: auto;">
                                Stand out where brands search for SEO partners. Become a Featured Agency in <?php echo $city_display_name;?> and showcase your results-driven success.
                            </p>
                            
                            <a href="#" id="openPopupBtn" class="button-popup" 
                               style="background-color: #F17216; color: #ffffff; border: none; text-decoration: none;  font-size: 18px; display: inline-block; padding: 12px 32px; border-radius: 8px; font-weight: bold; margin-bottom: 48px; cursor: pointer;border: 2px solid transparent;">
                                Get Featured Here
                            </a>
        
                        </div>
                    </div>
                    <div class="card-column" style="width: 100%; padding: 0 5px; margin-bottom: 20px;">
                        <div style="background-color: #ffffff; border-radius: 16px; padding: 20px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); text-align: center; min-height: 400px;">
                            
                            <div style="margin-bottom: 3px;">
                                <img src="https://seoanalyst.in/wp-content/uploads/2025/11/city-icon-scaled.jpg" alt="Crown Icon" width="80" height="80">
                            </div>
                            
                            <h3 style="font-size: 22px; color: #333; margin-bottom: 15px; line-height: 1.2;">Your Agency Deserves the Premium Spotlight</h3>
                            
                            <p style="font-size: 16px; color: #6c757d; margin-bottom: 18px; max-width: 400px; margin-left: auto; margin-right: auto;">
                                Stand out where brands search for SEO partners. Become a Featured Agency in <?php echo $city_display_name; ?> and showcase your results-driven success.
                            </p>
                            
                            <a href="#" id="openPopupBtn" class="button-popup" 
                               style="background-color: #F17216; color: #ffffff; border: none; text-decoration: none;  font-size: 18px; display: inline-block; padding: 12px 32px; border-radius: 8px; font-weight: bold; margin-bottom: 48px; cursor: pointer;border: 2px solid transparent;">
                                Get Featured Here
                            </a>
        
                        </div>
                    </div>
                    <div class="card-column" style="width: 100%; padding: 0 5px; margin-bottom: 20px;">
                        <div style="background-color: #ffffff; border-radius: 16px; padding: 20px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); text-align: center; min-height: 400px;">
                            
                            <div style="margin-bottom: 3px;">
                                <img src="https://seoanalyst.in/wp-content/uploads/2025/11/city-icon-scaled.jpg" alt="Crown Icon" width="80" height="80">
                            </div>
                            
                            <h3 style="font-size: 22px; color: #333; margin-bottom: 15px; line-height: 1.2;">Your Agency Deserves the Premium Spotlight</h3>
                            
                            <p style="font-size: 16px; color: #6c757d; margin-bottom: 18px; max-width: 400px; margin-left: auto; margin-right: auto;">
                                Stand out where brands search for SEO partners. Become a Featured Agency in <?php echo $city_display_name;?> and showcase your results-driven success.
                            </p>
                            
                            <a href="#" id="openPopupBtn" class="button-popup" 
                               style="background-color: #F17216; color: #ffffff; border: none; text-decoration: none;  font-size: 18px; display: inline-block; padding: 12px 32px; border-radius: 8px; font-weight: bold; margin-bottom: 48px; cursor: pointer;border: 2px solid transparent;">
                                Get Featured Here
                            </a>
        
                        </div>
                    </div>
                </div>
            </div>
      <?php // endif; ?>
      
      <div class="row justify-content-center" style="display:none;">
        <div class="col-12 col-tab-6 col-xl-4 overflow-hidden mb-24">
          <div class="bg-white  border-radius-16 p-24 shadow-default">
            <div class="d-flex justify-content-space-between align-items-center mb-16">
              <div class="logo-holder">
                <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-logo.png"
                  alt="Wave Pattern">
              </div>
              <div class="d-flex align-items-center gap-12">
                <span class="score-badge text-white px-8 py-4 border-radius-16 font-12">
                  100%
                </span>
                <div class="agent_budget agent_prev_card">
                  <div class="agent_budget_title agent_small_title">Budget</div>
                  <div class="agent_budget_priz agent_small">0</div>
                </div>
                <div class="agent_team_siz agent_prev_card">
                  <div class="agent_team_title agent_small_title">Team size</div>
                  <div class="agent_team_count agent_small">
                    2 </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-space-between gap-12">
              <div class="mb-8">
                <span class="font-14 text-black">5 </span><span class="text-orange font-16">★</span> <span
                  class="font-14 text-grey">(60 reviews)</span>
              </div>
              <div class="mb-8 card-location d-flex align-items-center gap-8">
                <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/map-pin.png" alt="Map Icon"
                  width="16" height="16">
                <span class="font-14 text-grey mb-0">Delhi</span>
              </div>
            </div>

            <div class="d-flex flex-direction-row gap-12">
                          <h3 class="font-20 mb-8">Techno Tech</h3>
                          <div>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/rs-badge.png" alt="RS Badge" width="26" height="26"></span>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/so-badge.png" alt="SO Badge" width="26" height="26"></span>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/sp-badge.png" alt="SP Badge" width="26" height="26"></span>
                          </div>
                        </div>
            <p class="font-14 mb-8 text-grey">Technical SEO for SaaS Startups</p>
            <p class="font-14 mb-16">❝ Ranked 28 keywords in 3 months – Fintech SaaS ❞</p>

            <a href="#" class="d-flex justify-content-space-between align-items-center mb-16">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
            </a>

            <div class="d-flex justify-content-space-between align-items-center mt-20">
              <a href="#" class="btn-orange-outline btn px-12 py-8 border-radius-16 cursor-pointer">Message</a>
              <a href="#" class="px-12 py-8 btn btn-orange border-radius-16 cursor-pointer text-white">Get a Quote</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-tab-6 col-xl-4 overflow-hidden mb-24">
          <div class="bg-white  border-radius-16 p-24 shadow-default">
            <div class="d-flex justify-content-space-between align-items-center mb-16">
              <div class="logo-holder">
                <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-logo.png"
                  alt="Wave Pattern">
              </div>
              <div class="d-flex align-items-center gap-12">
                <span class="score-badge text-white px-8 py-4 border-radius-16 font-12">
                  100%
                </span>
                <div class="agent_budget agent_prev_card">
                  <div class="agent_budget_title agent_small_title">Budget</div>
                  <div class="agent_budget_priz agent_small">0</div>
                </div>
                <div class="agent_team_siz agent_prev_card">
                  <div class="agent_team_title agent_small_title">Team size</div>
                  <div class="agent_team_count agent_small">
                    2 </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-space-between gap-12">
              <div class="mb-8">
                <span class="font-14 text-black">5 </span><span class="text-orange font-16">★</span> <span
                  class="font-14 text-grey">(60 reviews)</span>
              </div>
              <div class="mb-8 card-location d-flex align-items-center gap-8">
                <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/map-pin.png" alt="Map Icon"
                  width="16" height="16">
                <span class="font-14 text-grey mb-0">Delhi</span>
              </div>
            </div>

            <div class="d-flex flex-direction-row gap-12">
                          <h3 class="font-20 mb-8">Techno Tech</h3>
                          <div>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/rs-badge.png" alt="RS Badge" width="26" height="26"></span>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/so-badge.png" alt="SO Badge" width="26" height="26"></span>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/sp-badge.png" alt="SP Badge" width="26" height="26"></span>
                          </div>
                        </div>
            <p class="font-14 mb-8 text-grey">Technical SEO for SaaS Startups</p>
            <p class="font-14 mb-16">❝ Ranked 28 keywords in 3 months – Fintech SaaS ❞</p>

            <a href="#" class="d-flex justify-content-space-between align-items-center mb-16">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
            </a>

            <div class="d-flex justify-content-space-between align-items-center mt-20">
              <a href="#" class="btn-orange-outline btn px-12 py-8 border-radius-16 cursor-pointer">Message</a>
              <a href="#" class="px-12 py-8 btn btn-orange border-radius-16 cursor-pointer text-white">Get a Quote</a>
            </div>

          </div>
        </div>
        <div class="col-12 col-tab-6 col-xl-4 overflow-hidden mb-24">
          <div class="bg-white  border-radius-16 p-24 shadow-default">
            <div class="d-flex justify-content-space-between align-items-center mb-16">
              <div class="logo-holder">
                <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-logo.png"
                  alt="Wave Pattern">
              </div>
              <div class="d-flex align-items-center gap-12">
                <span class="score-badge text-white px-8 py-4 border-radius-16 font-12">
                  100%
                </span>
                <div class="agent_budget agent_prev_card">
                  <div class="agent_budget_title agent_small_title">Budget</div>
                  <div class="agent_budget_priz agent_small">0</div>
                </div>
                <div class="agent_team_siz agent_prev_card">
                  <div class="agent_team_title agent_small_title">Team size</div>
                  <div class="agent_team_count agent_small">
                    2 </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-space-between gap-12">
              <div class="mb-8">
                <span class="font-14 text-black">5 </span><span class="text-orange font-16">★</span> <span
                  class="font-14 text-grey">(60 reviews)</span>
              </div>
              <div class="mb-8 card-location d-flex align-items-center gap-8">
                <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/map-pin.png" alt="Map Icon"
                  width="16" height="16">
                <span class="font-14 text-grey mb-0">Delhi</span>
              </div>
            </div>

           <div class="d-flex flex-direction-row gap-12">
                          <h3 class="font-20 mb-8">Techno tech</h3>
                          <div>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/rs-badge.png" alt="RS Badge" width="26" height="26"></span>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/so-badge.png" alt="SO Badge" width="26" height="26"></span>
                            <span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/sp-badge.png" alt="SP Badge" width="26" height="26"></span>
                          </div>
                        </div>
            <p class="font-14 mb-8 text-grey">Technical SEO for SaaS Startups</p>
            <p class="font-14 mb-16">❝ Ranked 28 keywords in 3 months – Fintech SaaS ❞</p>

            <a href="#" class="d-flex justify-content-space-between align-items-center mb-16">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
              <img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/dummy-man.png" width="40"
                class="border-radius-8">
            </a>

            <div class="d-flex justify-content-space-between align-items-center mt-20">
              <a href="#" class="btn-orange-outline btn px-12 py-8 border-radius-16 cursor-pointer">Message</a>
              <a href="#" class="px-12 py-8 btn btn-orange border-radius-16 cursor-pointer text-white">Get a Quote</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- SEO Agencies List -->
  <section class="py-60">
    <div class="container mb-40">

      <!-- Section Title -->
      <div class="row justify-content-center mb-24 text-center">
        <div class="col-12 col-tab-8">
          <h2 class="font-48 text-dark-blue mb-16">
            <?php echo esc_html($fold3_title); ?>
          </h2>
          <p class="font-16 page-subtitle text-grey">
            <?php echo esc_html($fold3_desc1); ?>
          </p>
        </div>
      </div>

      <!-- Cards -->
      <div class="row justify-content-center">
        <?php
        rewind_posts();
        if (have_posts()):
          while (have_posts()):
            the_post();
            $pid = get_the_ID();
            $logo = get_post_meta($pid, 'sc_logo', true);
            $short_desc = get_post_meta($pid, 'sc_short_desc', true);
            $reviews_count = (int) get_post_meta($pid, 'sc_reviews_count', true);
            $rating = (float) get_post_meta($pid, 'sc_rating', true);
            $location = get_post_meta($pid, 'sc_location', true);
            $website_url = get_post_meta($pid, 'sc_website_url', true);
            $profile_url = get_post_meta($pid, 'sc_profile_url', true);
            $quote_url = get_post_meta($pid, 'sc_quote_url', true);
            $retainer_value = get_post_meta($pid, 'sc_retainer_value', true);

            $stars = str_repeat('★', floor($rating)) . ($rating - floor($rating) >= 0.5 ? '☆' : '');
            $stars .= str_repeat('☆', 5 - ceil($rating));
            ?>
            <div class="category_agency_card single-post-card">
            	<div class="left-col-wrapper">
            		<div class="logo-holder">
            			<img src="<?php echo esc_url( $logo ); ?>" alt="Agency Logo" width="48" height="48"  />
            		</div>
        			<div class="agent_team_siz agent_prev_card" style="display:none;">
        				<div class="agent_team_title agent_small_title">Retainer</div>
        				<div class="agent_team_count agent_small font-14"><?php echo esc_html( $retainer_value ); ?></div>
        			</div> 
            		<div class="ratings">
            			<span class="text-orange font-20 d-block mb-0"><?php echo $stars; ?></span>
            	<!--<span class="font-14 text-grey d-block mb-0"><?php echo esc_html( $reviews_count ); ?> reviews</span><-->
            			

            		</div>
            		<div class="card-location d-flex align-items-center mt-8 gap-8">
            			<img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/map-pin.png" alt="Map Icon" width="16" height="16">
            			<span class="font-12 text-grey mb-0"><?php echo esc_html( $location ); ?></span>
            		</div>
            	</div>
            	<div class="right-col-wrapper">
            		<div class="right-top-section">
            			<div class="title_col d-flex gap-100 flex-wrap">
            				<h3 class="font-20 mb-8"><?php the_title(); ?></h3>
            				<div class="d-flex gap-100 flex-wrap">
            					<span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/rs-badge.png" alt="RS Badge" width="26" height="26"></span>
            					<span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/so-badge.png" alt="SO Badge" width="26" height="26"></span>
            					<span class="mx-2 d-inline-block"><img src="/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/sp-badge.png" alt="SP Badge" width="26" height="26"></span>
            				</div>
            			</div>
            			<div class="agent_team_siz agent_prev_card">
            				<div class="agent_team_title agent_small_title">Retainer</div>
            				<div class="agent_team_count agent_small font-14"><?php echo esc_html( $retainer_value ); ?></div>
            			</div> 
            		</div>
            	<div class="right-bottom-section mt-16 gap-16">
    <div class="col-7 short-desc"><?php echo $short_desc; ?></div>
    <div class="d-flex flex-direction-row justify-content-end gap-12 w-full button-wrappers">
        <a href="<?php echo esc_url( $profile_url ?: '#' ); ?>" class="btn btn-plain btn border-radius-16 cursor-pointer" style="display: none;">View Profile</a>
        <a href="<?php echo esc_url( $website_url ?: '#' ); ?>" class="btn btn-orange-outline border-radius-16 cursor-pointer">Visit Website</a>
        <a href="<?php echo esc_url( $quote_url ?: '#' ); ?>" class="btn btn-orange border-radius-16 cursor-pointer text-white" style="display: none;">Get a Quote</a>
    </div>
</div>

            	</div>
            </div>          
          <?php endwhile;
          wp_reset_postdata(); endif; ?>
      </div>

      <!-- Section Bottom Text + CTA -->
      <div class="row justify-content-center my-24 text-center">
  <div class="col-12 col-tab-8">
    <p class="font-16 mb-32 page-subtitle text-grey">
      <?php echo esc_html($fold3_desc2); ?>
    </p>
    <?php
// Define the prefix to remove
$prefix_to_remove = 'best-seo-agencies-in-';

// 1. Get the requested URI path (e.g., /best-seo-agencies-in/erode/)
$request_uri = $_SERVER['REQUEST_URI'];
    
// 2. Clean the path, explode it by slashes, and filter out empty elements.
$segments = array_filter(explode('/', trim($request_uri, '/')));
    
// 3. The full slug is the last segment (e.g., 'best-seo-agencies-in-erode')
$full_slug = end($segments);

// 4. *** CRUCIAL STEP: Remove the unwanted prefix from the slug ***
$city_slug = str_replace($prefix_to_remove, '', $full_slug);

// 5. Capitalize the first letter (e.g., 'erode' becomes 'Erode')
$city_name_to_use = ucwords($city_slug);

// 6. Wrap the city name in single quotes and URL-encode the result.
// This ensures the final output is ?city=%27Erode%27
$encoded_city_param = urlencode("'" . $city_name_to_use . "'");

// 7. Construct the final target URL with the 'city' query parameter.
$target_url = 'https://seoanalyst.in/agencies/?city=' . $encoded_city_param;

?>

<a href="<?php echo esc_url($target_url); ?>" class="btn btn-blue">
      <?php echo esc_html($fold3_cta_text); ?><span class="text-blue category-arrow">→</span>
</a>
  </div>
</div>

    </div>
  </section>



  <!-- Why City is Growing Section -->
  <section class="py-60 position-relative why-city-growing overflow-hidden"
    style="background: url('/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/bg-wave.png') no-repeat bottom center / cover;">
    <div class="container text-center mb-40">
      <div class="row justify-content-center">
        <div class="col-12 col-tab-8 mb-24">
          <h2 class=" font-size font-36 text-blue mb-16"><?php echo esc_html($fold4_title); ?></h2>
          <p class="font-16 page-subtitle text-grey">
            <?php echo esc_html($fold4_desc1); ?>
          </p>
        </div>
      </div>
    </div>

    <div class="container">
      <div class="row justify-content-center">
        <?php foreach ($fold4_cards as $card): ?>
          <?php if (!empty($card['title']) || !empty($card['description'])): ?>
            <div class="col-12 col-tab-6 col-xl-4 mb-20">
              <div class="cards bg-white border-radius-16 p-24 shadow-default text-center">
                <?php if (!empty($card['icon'])): ?>
                  <img width="60" height="60" src="<?php echo esc_url($card['icon']); ?>" alt="Icon" class="icon">
                <?php endif; ?>
                <?php if (!empty($card['title'])): ?>
                  <h3 class="font-20 mt-16 text-black"><?php echo esc_html($card['title']); ?></h3>
                <?php endif; ?>
                <?php if (!empty($card['description'])): ?>
                  <p class="font-14 text-black mt-16"><?php echo esc_html($card['description']); ?></p>
                <?php endif; ?>
                <?php if (!empty($card['cta_text'])): ?>
                  <a class="btn btn-blue-gradient mt-20 d-block" href="<?php echo esc_url($card['cta_link'] ?: '#'); ?>">
                    <?php echo esc_html($card['cta_text']); ?><span class="text-white category-arrow"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="23" viewBox="0 0 22 23" fill="none">
<path d="M3.4375 11.9297H18.5625" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.375 5.74219L18.5625 11.9297L12.375 18.1172" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg></span>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>





  <!-- How to Choose Section -->
  <section class="py-60">
    <div class="container text-center mb-40">
      <div class="row justify-content-center">
        <div class="col-12 col-tab-8 mb-24">
          <h2 class="font-48 text-blue mb-16 font-size"><?php echo esc_html($fold5_title); ?></h2>
          <p class="font-16 page-subtitle text-grey">
    <?php 
    $new_prefix = "Before hiring an SEO agency in " . esc_html($city_name) . ", use this checklist to make sure you’re making the right choice. ";
    echo $new_prefix . esc_html($fold5_desc); 
    ?>
</p>
        </div>
      </div>
    </div>

    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-xl-9">
          <div class="row justify-content-center">
        <?php foreach ($fold5_cards as $card): ?>
          <?php if (!empty($card['title']) || !empty($card['description'])): // Skip empty cards ?>
            <div class="col-12 col-tab-6 col-xl-4 mb-20">
              <div class="bg-white p-24 card-curved">
                <?php if (!empty($card['icon'])): ?>
                  <img src="<?php echo esc_url($card['icon']); ?>" alt="Icon" width="100" height="100" class="icon">
                <?php endif; ?>
                <?php if (!empty($card['title'])): ?>
                  <h5 class="font-16 text-black mt-8 mb-12"><?php echo esc_html($card['title']); ?></h5><?php endif; ?>
                <?php if (!empty($card['description'])): ?>
                  <p class="font-14 text-black"><?php echo esc_html($card['description']); ?></p><?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
        </div>
        <!--<h5 class="cards_sub_title"><?php echo esc_html($fold5_cardsubtitle); ?></h5><-->
        </div>
      </div>
    </div>
  </section>
  <div class="last">
  
  </div>
  <!-- FAQs Section -->
  <section class="py-50">
    <div class="container text-center mb-40">
      <h2 class="font-48 text-dark-blue mb-16">
        <?php echo esc_html($fold6_title); ?>
      </h2>
      <p class="font-16 mb-48 page-subtitle text-grey">
        <?php echo esc_html($fold6_desc); ?>
      </p>
    </div>

    <div class="container">
      <div class="row align-items-start">

        <!-- Left Image -->
        <div class="col-12 col-tab-5 mb-24">
          <img width="373" height="373"
            src="<?php echo esc_url($faq_image ?: '/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/placeholder.jpg'); ?>"
            alt="FAQ Image" class=" border-radius-16 shadow-default">
        </div>

        <!-- Right FAQs -->
        <div class="col-12 col-tab-7">
          <?php
          // Get the current city name from term meta
          $city_name = sc_get_meta($term_id, 'sc_city_name');

          // Query FAQ posts with matching city taxonomy
          $faq_args = array(
            'post_type' => 'faq',
            'posts_per_page' => -1,
            'tax_query' => array(
              array(
                'taxonomy' => 'faq_city',
                'field' => 'name',
                'terms' => $city_name,
              ),
            ),
          );
          $faq_query = new WP_Query($faq_args);
          ?>


          <?php if ($faq_query->have_posts()): ?>
            <?php while ($faq_query->have_posts()):
              $faq_query->the_post(); ?>
              <div class="faq-card d-flex flex-direction-row justify-content-space-between align-items-start mb-16">
                <div>
                  <div>
                    <h3 class="font-16 text-black mb-16 mt-16 d-block"><?php the_title(); ?></h3>
                  </div>
                  <div class="font-14 text-black faq-content">
                    <?php the_content(); ?>
                  </div>
                </div>
                <span class="faq-toggle mt-12"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="9" viewBox="0 0 15 9" fill="none">
<path d="M1.83594 1.23438L7.79104 7.18948L13.7461 1.23438" stroke="white" stroke-width="1.70146" stroke-linecap="round" stroke-linejoin="round"/>
</svg></span>
              </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          <?php else: ?>
            <p>No FAQs found for <?php echo esc_html($city_name); ?>.</p>
          <?php endif; ?>
          <script>
            jQuery(document).ready(function ($) {
              $('.faq-card').on('click', function () {
                $('.faq-card').not(this).removeClass('active');
                $(this).toggleClass('active');
              });
            });
          </script>

        </div>
      </div>
    </div>

    <!-- CTA -->
<?php
// Get current category object
$category = get_queried_object();
$full_name = $category->name;

// Extract city name dynamically after "in "
$city_name = 'your city'; // default fallback
if (strpos($full_name, 'in ') !== false) {
    $parts = explode('in ', $full_name);
    $city_name = trim(end($parts));
}
?>

<?php
// --- PHP Logic to Safely Extract and Encode the City ---

// Initialize variables to prevent "Undefined variable" warnings/errors
$city_slug = '';
$city_name_display = 'Local Area'; // Default city for display if path is invalid
$city_url_param = '';

// Define the prefix to remove from the URL slug
$prefix_to_remove = 'best-seo-agencies-in-'; 

// 1. Get the current URI path (e.g., /best-seo-agencies-in/guntur/)
$request_uri = $_SERVER['REQUEST_URI'];
    
// 2. Clean the path and get the last segment (the full slug)
$segments = array_filter(explode('/', trim($request_uri, '/')));
    
// Check if there are any segments before trying to extract the last one
if (!empty($segments)) {
    // 3. The full slug is the last segment (e.g., 'best-seo-agencies-in-guntur')
    $full_slug = end($segments);

    // 4. Remove the unwanted prefix to isolate the city name (e.g., 'guntur')
    $city_slug = str_replace($prefix_to_remove, '', $full_slug);

    // 5. Set the final variable for the button text and encoding (e.g., 'Guntur')
    $city_name_display = ucwords($city_slug);
} 

// 6. Create the URL parameter value with the single quotes, then URL-encode it.
// This guarantees the output format: ?city=%27Guntur%27
$city_url_param = urlencode("'" . $city_name_display . "'");
?>

        <div class="container pt-32 text-center mt-40">
         <button class="btn-orange-gradient px-20 py-12 text-blue cursor-pointer"
        onclick="window.location.href='https://seoanalyst.in/agencies/?city=<?php echo $city_url_param; ?>'">
        Browse Best SEO Agencies in <?php echo esc_html($city_name_display); ?>
        <span class="category-arrow">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="23" viewBox="0 0 22 23" fill="none">
         <path d="M3.4375 11.9297H18.5625" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
             <path d="M12.375 5.74219L18.5625 11.9297L12.375 18.1172" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
         </svg>
        </span>
         </button>
        </div>







  </section>
 

<section class="explore-agencies-near py-80">
   <div class="container">
     <div class="row align-items-center">
       <div class="col-12 col-tab-6">
         <h2 class="text-blue font-48 mb-24">
           <?php 
           echo esc_html($fold7_title); 
           echo $city_display_name; // Appends " [City Name]" if found
           ?>
         </h2>
         <img
           src="<?php echo esc_url($city_image ?: '/seoanalyst/wp-content/themes/seoanalyst-child/assets/images/placeholder.jpg'); ?>"
           alt="City Image" class="w-100">
       </div>
       <?php $fold7_ctas = sc_get_meta($term_id, 'sc_fold7_ctas', []); ?>
       <div class="col-12 col-tab-6">
<div class="city-buttons row">
  <?php foreach ($fold7_ctas as $index => $cta): ?>
    <?php if (!empty($cta['text'])): ?>
      <?php
        // Extract the city name from text like "Browse Chennai SEO Agencies"
        $words = explode(' ', trim($cta['text']));
        $city_name = '';
        foreach ($words as $word) {
          if (!in_array(strtolower($word), ['browse', 'seo', 'agencies', 'in', 'best'])) {
            $city_name = strtolower(preg_replace('/[^a-zA-Z]/', '', $word));
            break;
          }
        }

        // Convert city name like "navi mumbai" to "navi-mumbai"
        $city_name = str_replace(' ', '-', $city_name);

        // ✅ List of cities that have live pages
        $available_cities = [
          'ahmedabad', 'bengaluru', 'bhubaneswar', 'chandigarh', 'chennai',
          'coimbatore', 'cuttack', 'delhi', 'erode', 'faridabad',
          'ghaziabad', 'guntur', 'gurugram', 'hyderabad', 'indore',
          'jaipur', 'kalyan-dombivli', 'kanpur', 'kochi', 'kolkata',
          'kozhikode', 'lucknow', 'madurai', 'mangaluru', 'mangalore', 
          'mohali', 'mumbai', 'nagpur', 'noida', 'panchkula',
          'patna', 'pune', 'salem', 'surat', 'thane',
          'thiruvananthapuram', 'tiruchirappalli', 'trichy', 'tiruppur', 'vadodara',
          'vellore', 'vijayawada', 'visakhapatnam', 'warangal'
        ];

        // Define URLs
        $city_slug = "best-seo-agencies-in-{$city_name}";
        $city_url = "https://seoanalyst.in/{$city_slug}/";
        $coming_soon_url = "https://seoanalyst.in/coming-soon/";

        // Check if city has a live page
        if (in_array($city_name, $available_cities)) {
          $final_url = $city_url;
        } else {
          $final_url = $coming_soon_url;
        }
      ?>
      <div class="col-12 col-tab-6 <?php echo $index < 2 ? 'mb-20' : ''; ?>">
        <div class="shadow-default border-grey-color border-1 border-radius-16">
          <a href="<?php echo esc_url($final_url); ?>" class="p-20 d-block w-full explore-items">
            <?php echo esc_html($cta['text']); ?>
            <span class="text-blue category-arrow">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="23" viewBox="0 0 22 23" fill="none">
                <path d="M3.4375 11.9297H18.5625" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12.375 5.74219L18.5625 11.9297L12.375 18.1172" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
          </a>
        </div>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>




</div>

     </div>
   </div>
 </section>

 


  <!-- Looking Beyond Delhi Section -->
  <section class="looking-beyond py-40">
    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-12 col-tab-12">
          <h2 class="text-blue font-48 mb-12">Looking for top SEO agencies across India?</h2>
          <p class="font-16 text-black mb-24">Explore trusted SEO professionals and agencies from every major city — from Chennai to Chandigarh, from Mumbai to Madurai, from Kochi to Kolkata!
</p>
         
      <div class="all-city-buttons heap-container mb-16" id="heap">
    <?php
    // 1. GET THE CURRENT CITY NAME
    $current_term = get_queried_object();
    $current_city_name = get_term_meta($current_term->term_id, 'sc_city_name', true);
    $current_city_name = $current_city_name ? strtolower(trim($current_city_name)) : '';

    // Get all categories (We do not apply any sorting here yet)
    $categories = get_terms(array(
        'taxonomy' => 'category',
        'hide_empty' => false,
        // *** IMPORTANT: Removed 'orderby' and 'order' here ***
    ));

    // Array to hold the city data for custom sorting
    $cities_to_display = [];

    // First pass: Prepare the data and exclude the current city
    foreach ($categories as $category) {
        // Get the city name for the category in the loop (this is the value we want to sort by)
        $city_name = get_term_meta($category->term_id, 'sc_city_name', true);
        
        // 2. CHECK: Skip if the city name is empty
        if ($city_name) {
            // Sanitize the city name from the loop for exclusion check
            $loop_city_name = strtolower(trim($city_name));
            
            // Exclusion logic: Skip if it matches the current city
            if ($loop_city_name === $current_city_name) {
                continue; // Skip this city
            }

            // Store the data for the cities that should be displayed
            $cities_to_display[] = [
                'name'      => $city_name,
                'term_id'   => $category->term_id,
                'link'      => esc_url(get_category_link($category->term_id))
            ];
        }
    }

    // 3. CUSTOM SORT: Sort the prepared array alphabetically by the 'name' key
    // The usort function uses strcmp() for alphabetical string comparison
    usort($cities_to_display, function($a, $b) {
        // strcasecmp provides case-insensitive comparison, which is best for true alphabetical order
        return strcasecmp($a['name'], $b['name']);
    });

    // 4. Final loop: Print the correctly sorted buttons
    foreach ($cities_to_display as $city_data) {
        echo '<a href="' . $city_data['link'] . '" class="city-link">'
            . esc_html($city_data['name']) . '
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="23" viewBox="0 0 22 23" fill="none">
              <path d="M3.4375 11.9297H18.5625" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12.375 5.74219L18.5625 11.9297L12.375 18.1172" stroke="#0062FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>';
    }
    ?>
</div>
          <script>
        </script>

          <p class="para font-14 text-grey mb-0">Your city’s best SEO agencies are just one click away.</p>
        </div>
      </div>
    </div>
  </section>
   <section class="seo-agency-section">
    <div class="container">
      <!-- Heading -->
      <?php
// --- START: Added code to safely retrieve the current city name ---

// 1. Get the current term object
$current_term = get_queried_object();

// Fallback check to ensure we are on a term page and $current_term is an object
if (is_object($current_term) && isset($current_term->term_id)) {
    // 2. Get the custom city name from the term meta (using the key 'sc_city_name')
    $current_city_name = get_term_meta($current_term->term_id, 'sc_city_name', true);
} else {
    // Fallback if not on a term page (e.g., if this template is reused)
    $current_city_name = '';
}

// Prepare the city name for display, defaulting to 'Your City' or similar if empty
// We use esc_html() for safety and trim() to clean up spacing
$city_display_name = !empty($current_city_name) ? esc_html(trim($current_city_name)) : 'Your Location';

// --- END: Added code to safely retrieve the current city name ---
?>

<h2 class="title">
    <?php echo 'List your SEO Agency in ' . $city_display_name; ?>
</h2>
<p class="subtitle">
    Get discovered by businesses actively searching for SEO <br>
    and digital marketing partners in 
    <?php echo $city_display_name; ?>.
</p>

      <!-- Features -->
      <h3 class="font-20 mb-0 join-text text-left">Join our platform to:</h3>
      <div class="features-row">
        <div class="feature-card">
          <span class="icon mb-0">💡</span>
          <p class="text-left mb-0">Create a dedicated agency profile</p>
        </div>
        <div class="feature-card">
          <span class="icon mb-0">💡</span>
          <p class="text-left mb-0">Earn a Verified Badge for credibility</p>
        </div>
        <div class="feature-card">
          <span class="icon mb-0">💡</span>
          <p class="text-left mb-0">Get quality leads & client reviews</p>
        </div>
        <div class="feature-card">
          <span class="icon mb-0">💡</span>
          <p class="text-left mb-0">Be featured in Delhi’s Top Agency lists</p>
        </div>
      </div>

      <!-- CTA -->
      <p class="cta-text">
        Don’t miss the chance to showcase your expertise and <br>
        connect with clients who are ready to hire.
      </p>
        <a href="https://seoanalyst.in/join-us/" class="btn btn-orange">List your Agency <span class="text-white category-arrow"> →</span></a></div>
  </section>
  
  
  <script>
    // --- CRITICAL CONFIGURATION (YOU MUST UPDATE THESE!) ---
    // 1. **REPLACE** with the ID or Class of the dark blue popup box (e.g., '#myPopup', '.modal-wrapper')
    const MODAL_SELECTOR = '#featuredListingModal'; 
    
    // 2. **REPLACE** with the URL that processes the form data
    const SUBMISSION_URL = 'your_form_handler.php'; 

    // 3. **ADJUST** the property used to hide the modal (try 'display' first)
    const HIDE_METHOD = 'display'; // Options: 'display' or 'class' 
    const HIDE_CLASS = 'modal-hidden'; // Required only if HIDE_METHOD is 'class'
    // ---------------------------------------------------------
    
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('featuredForm');
        const modalContainer = document.querySelector(MODAL_SELECTOR);
        const successMessage = document.getElementById('submissionSuccessMessage');

        if (!form || !modalContainer) {
            console.error('Form or Modal container not found. Check selectors.');
            return;
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const formData = new FormData(form);
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.disabled = true;

            fetch(SUBMISSION_URL, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Assuming your PHP returns a JSON object like { success: true }
                return response.json(); 
            })
            .then(data => {
                if (data && data.success) {
                    
                    // Show success message and hide form fields
                    successMessage.style.display = 'block';
                    Array.from(form.children).forEach(child => {
                        if (child.tagName !== 'P' && child.id !== 'submissionSuccessMessage') {
                            child.style.display = 'none';
                        }
                    });

                    // CORE FIX: CLOSING LOGIC
                    setTimeout(function() {
                        if (HIDE_METHOD === 'display') {
                            // Hides the element directly using CSS
                            modalContainer.style.display = 'none';
                            
                        } else if (HIDE_METHOD === 'class') {
                            // Removes the class that keeps the modal open (e.g., 'modal-open')
                            // OR adds the class that hides the modal (e.g., 'modal-hidden')
                            
                            // Try removing 'is-open' or 'active' class (most common)
                            modalContainer.classList.remove('is-open'); 
                            modalContainer.classList.remove('active'); 

                            // If neither works, try adding the class you defined to hide it
                            modalContainer.classList.add(HIDE_CLASS); 
                        }
                        
                        form.reset(); 
                        
                    }, 2500); // 2.5 second delay
                
                } else {
                    alert('Submission failed. Server returned an error.');
                }
            })
            .catch(error => {
                alert('An unexpected error occurred during submission.');
            })
            .finally(() => {
                // Re-enable the button if an error occurred before successful close
                if (successMessage.style.display !== 'block') {
                    submitButton.disabled = false;
                }
            });
        });
    });
</script>

<script>
document.getElementById("featuredForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent normal form submit (remove if PHP handles it)

    // Show success message
    document.getElementById("submissionSuccessMessage").style.display = "block";

    // Hide the form after 2 seconds
    setTimeout(function() {
        document.getElementById("featuredForm").style.display = "none";
    }, 2000);
});
</script>


</div>
<?php get_footer();