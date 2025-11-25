<?php 
/** template name: Contact */
 get_header(); 
?>
    <style>
        /*======================================================
          CSS Variables (From your About Us page for consistency)
        ========================================================*/
        :root {
            --primary-blue: #0052cc;
            --primary-orange: #ff6600;
            --dark-text: #1d1d1d;  
            --light-text: #666;
            --white: #ffffff;
            --light-bg: #f8f9fc;
            --card-bg: #f8f9fa; /* Lighter gray for cards */
            --container-width: 1140px; /* Default container width */
            --spacing-md: 2rem;
            --spacing-lg: 4rem;
            --shadow-light: 0 4px 15px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.08);
            --border-radius: 12px;
        }

        /*======================================================
          Global Reset & Base Styles
        ========================================================*/
      
       
        .section-title {
            font-size: clamp(2rem, 5vw, 2.8rem);
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 1rem;
            text-align: center;
            margin-top: 64px;
        }

        /*======================================================
          Reusable Button Styles
        ========================================================*/
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            white-space: nowrap;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease, color 0.3s ease;
            border: 2px solid transparent;
            text-align: center;
            cursor: pointer;
            position: relative; 
            z-index: 1; 
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }
        .btn-primary {
            background-color: var(--primary-orange);
            color: var(--white);
        }
        .btn-primary:hover {
            background-color: #e65c00;
        }
        .btn-secondary {
            background: var(--primary-blue);
            color: var(--white);
            border-color: var(--primary-blue);
        }
        .btn-secondary:hover {
            background: #0041a3;
        }
        .btn-outline-white {
            border-color: rgba(255, 255, 255, 0.8);
            color: var(--white);
            background-color: transparent;
        }
        .btn-outline-white:hover {
            background-color: var(--white);
            color: var(--primary-blue);
        }

        /*======================================================
          Fold 1: Hero Section with Contact Form
        ========================================================*/
        .contact-hero-section {
            background: linear-gradient(135deg, #003e99 0%, #0066ff 100%);
            color: var(--white);
            padding: var(--spacing-lg) 0;
        }
        /* THIS IS THE FIX for the single-line heading. It widens the container in the hero section. */
        .contact-hero-section .container {
             max-width: 1280px;
        }
        .contact-hero-grid {
            display: grid;
            grid-template-columns: 1fr 1.1fr; /* Ratios are fine, the container width was the issue */
            align-items: center;
            gap: var(--spacing-lg);
            margin-top: 64px;
        }
        .hero-text-content .main-headline {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        .hero-text-content .subheadline {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 550px;
        }
        .quick-action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* Form Styling */
        .form-card {
            background: var(--white);
            padding: var(--spacing-md);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
        }
        .form-card .form-heading {
            color: var(--primary-blue);
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        .contact-form .form-row {
            display: flex;
            gap: 1.2rem;
            margin-bottom: 1.2rem;
        }
        .contact-form .form-group {
            flex: 1;
            margin-bottom: 1.2rem;
        }
        .contact-form label {
            display: block;
            color: var(--dark-text);
            font-weight: 500;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .contact-form .form-control {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: var(--light-bg);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .contact-form .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.2);
        }
        .contact-form textarea.form-control {
            resize: vertical;
            min-height: 90px;
        }
        .privacy-assurance {
            font-size: 0.85rem;
            color: var(--light-text);
            margin-top: 1rem;
            text-align: center;
        }

        /*======================================================
          Fold 2: Role-specific CTA Section (WITH SCROLL ANIMATION)
        ========================================================*/
        .role-cta-section {
            background-color: var(--white);
        }
        .cta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2.5rem; /* Increased gap */
            margin-top: 3rem;
        }
        .cta-card {
            background: var(--card-bg); 
            padding: 2.5rem; /* Increased padding */
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-light);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            position: relative; 
            overflow: hidden; 
            border: 1px solid #dee2e6; /* Added border */
            border-top: 3px solid var(--primary-blue); /* Thinner border */
        }
        .cta-card-content {
            position: relative;
            z-index: 2; 
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

          h3.cta-card-role {
          font-size: 14px;
        }
        h2.cta-card-headline {
            font-size: 18px;
        }
         p.cta-card-description {
         font-size: 16px;
        }
        /* Animated background - Untouched */
        .cta-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--primary-blue);
            transform: translateY(-100%); 
            transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            z-index: 1;
        }
        .cta-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }
        .cta-card:hover::before {
            transform: translateY(0); 
        }
        .cta-card h3, .cta-card h2, .cta-card p {
            transition: color 0.4s ease;
        }
        .cta-card-role {
            font-weight: 700;
            color: var(--primary-orange);
            margin-bottom: 0.5rem;
        }
        .cta-card-headline {
            font-size: 1.15rem; /* ADJUSTED: Font size significantly reduced */
            font-weight: 600; /* ADJUSTED: Font weight reduced to match screenshot */
            color: var(--dark-text);
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        .cta-card-description {
            color: var(--light-text);
            margin-bottom: 1.5rem;
            flex-grow: 1;
            font-size: 0.85rem; /* ADJUSTED: Font size significantly reduced */
            line-height: 1.6;
        }
    
        /* Hover effects - Untouched */
        .cta-card:hover .cta-card-headline,
        .cta-card:hover .cta-card-description {
            color: var(--white);
        }
        .cta-card:hover .btn-secondary {
            background-color: var(--white);
            color: var(--primary-blue);
            border-color: var(--white);
        }
        
        /*======================================================
          Responsive Design
        ========================================================*/
        @media (max-width: 1024px) {
            .contact-hero-grid {
                grid-template-columns: 1fr;
            }
            .hero-text-content {
                text-align: center;
                margin-bottom: 2rem;
            }
            .hero-text-content .subheadline {
                margin-left: auto;
                margin-right: auto;
            }
            .quick-action-buttons {
                justify-content: center;
            }
            .cta-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .contact-form .form-row {
                flex-direction: column;
                gap: 1.2rem;
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body>

    <main>
        <!-- Fold 1: Hero Section with Integrated Contact Form -->
        <section class="contact-hero-section">
            <div class="container">
                <div class="contact-hero-grid">
                    
                    <!-- Left Side: Hero Content -->
                    <div class="hero-text-content">
                        <h1 class="main-headline text-white">Let's Connect and Accelerate Your SEO Success</h1>
                        <p class="subheadline text-white">India’s leading SEO community is here to help you achieve your business goals.</p>
                        <div class="quick-action-buttons">
                            <a href="<?php echo esc_url( home_url( '/join-us/' ) ); ?>
" class="btn btn-outline-white">List Your Agency</a>
                            <a href="<?php echo esc_url( home_url( '/join-us/' ) ); ?>
" class="btn btn-outline-white">Create SEO Profile</a>
                            <!--<a href="#" class="btn btn-outline-white">Post a Job</a>-->
                            <a href="<?php echo esc_url( home_url( '/coming-soon/' ) ); ?>
" class="btn btn-outline-white">Partnership & Media</a>
                            <!--<a href="#" class="btn btn-outline-white">Get Support</a>-->
                        </div>
                    </div>

                    <!-- Right Side: Contact Form Card -->
                    <div class="form-card">
                        <h2 class="form-heading">Have Questions or Special Requests? We're Here to Help!</h2>
                       <?php echo do_shortcode( '[contact-form-7 id="4f13a6e" title="Contact form 1"]' ); ?>
                    </div>

                </div>
            </div>
        </section>

        <!-- Fold 2: Role-specific CTA Section -->
        <section class="role-cta-section section">
            <div class="container">
                <h2 class="section-title">Get Started Based on Your Role</h2>
                <div class="cta-grid">
                    
                    <div class="cta-card">
                        <div class="cta-card-content">
                            <h3 class="cta-card-role">For Agency Owners</h3>
                            <h2 class="cta-card-headline">Showcase Your Agency to Thousands of Potential Clients</h2>
                            <p class="cta-card-description">Gain premium visibility, attract high-quality leads, and grow your agency’s client base.</p>
                            <a href="https://seoanalyst.in/join-us/" class="btn btn-secondary">List My Agency</a>
                        </div>
                    </div>

                    <div class="cta-card">
                        <div class="cta-card-content">
                            <h3 class="cta-card-role">For SEO Professionals</h3>
                            <h2 class="cta-card-headline">Elevate Your SEO Career & Build Your Brand</h2>
                            <p class="cta-card-description">Create your verified profile, enhance your professional credibility, and attract lucrative opportunities.</p>
                            <a href="https://seoanalyst.in/join-us/" class="btn btn-secondary">Create My SEO Profile</a>
                        </div>
                    </div>

                    <div class="cta-card">
                        <div class="cta-card-content">
                            <h3 class="cta-card-role">For HR & Recruiters</h3>
                            <h2 class="cta-card-headline">Hire Top Verified SEO Talent Quickly and Easily</h2>
                            <p class="cta-card-description">Post your job and get connected to pre-screened SEO professionals and experts immediately.</p>
                            <a href="https://seoanalyst.in/coming-soon/" class="btn btn-secondary">Post a Job</a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>
<?php get_footer();