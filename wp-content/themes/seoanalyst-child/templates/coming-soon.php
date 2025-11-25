<?php
/* Template Name: Coming Soon */
get_header();?>
<style>
 /* General page reset and base styles */
        .coming_soon_sec {
            font-family: 'Inter', sans-serif;
            background-color: #1e40af; /* Deep blue background */
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            padding: 1rem;
            overflow: hidden; /* Hide overflow to prevent scrollbars from animation */
            margin: 0;
        }

        /* Keyframes for the floating animation */
        @keyframes float {
            0% {
                transform: translate(0, 0) scale(0.8);
                opacity: 0.5;
            }
            50% {
                transform: translate(100px, 50px) scale(1.2);
                opacity: 0.8;
            }
            100% {
                transform: translate(0, 0) scale(0.8);
                opacity: 0.5;
            }
        }

        /* Particle styles */
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            pointer-events: none;
            animation: float linear infinite;
        }
        .particle:nth-child(1) {
            width: 30px;
            height: 30px;
            top: 20%;
            left: 10%;
            animation-duration: 25s;
            animation-delay: -2s;
        }
        .particle:nth-child(2) {
            width: 50px;
            height: 50px;
            top: 50%;
            left: 80%;
            animation-duration: 30s;
            animation-delay: -5s;
        }
        .particle:nth-child(3) {
            width: 40px;
            height: 40px;
            top: 70%;
            left: 30%;
            animation-duration: 20s;
            animation-delay: -10s;
        }
        .particle:nth-child(4) {
            width: 60px;
            height: 60px;
            top: 10%;
            left: 60%;
            animation-duration: 35s;
            animation-delay: -15s;
        }
        .particle:nth-child(5) {
            width: 35px;
            height: 35px;
            top: 85%;
            left: 50%;
            animation-duration: 28s;
            animation-delay: -8s;
        }

       
        
        /* Title and description styles */
        .coming_soon_sec h1 {
            font-size: 2.25rem;
            line-height: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.05em;
            margin-bottom: 1rem;
            background-image: linear-gradient(to right, white, #ff4500); /* Stronger orange gradient */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
    display: inline;
        }
        @media (min-width: 768px) {
            .coming_soon_sec h1 {
                font-size: 3rem;
                line-height: 1;
            }
        }
        @media (min-width: 1024px) {
            .coming_soon_sec h1 {
                font-size: 3.75rem;
                line-height: 1;
            }
        }

        .coming_soon_sec .description {
            font-size: 1rem;
            line-height: 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 2.5rem;
    margin-top: 1.5rem;
        }
        @media (min-width: 768px) {
            .coming_soon_sec .description {
                font-size: 1.125rem;
                line-height: 1.75rem;
            }
        }
        @media (min-width: 1024px) {
            .coming_soon_sec .description {
                font-size: 1.25rem;
                line-height: 1.75rem;
            }
        }

        /* Buttons container */
        .buttons-container {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        /* Button base styles */
        .coming_soon_sec .button {
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 9999px;
            transition-property: background-color, border-color, color, box-shadow, transform;
            transition-duration: 300ms;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            cursor: pointer;
        }
        .coming_soon_sec .button:hover {
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        .coming_soon_sec .button:focus {
            outline: 2px solid transparent;
            outline-offset: 2px;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.5);
        }

        /* Specific button styles */
        .coming_soon_sec .button-primary {
            background-color: #f97316;
            color: white;
        }
        .coming_soon_sec .button-primary:hover {
            background-color: #ea580c;
        }
        .coming_soon_sec .button-primary:focus {
            box-shadow: 0 0 0 2px #f97316, 0 0 0 4px rgba(251, 146, 60, 0.5);
        }

        .coming_soon_sec .button-secondary {
            background-color: transparent;
            border: 2px solid white;
            color: white;
        }
        .coming_soon_sec .button-secondary:hover {
            background: transparent;
            color: #fff;
        }
        .coming_soon_sec .button-secondary:focus {
            box-shadow: 0 0 0 2px white, 0 0 0 4px rgba(255, 255, 255, 0.5);
        }
</style>
    <main>
        <section class="coming_soon_sec">
          
    <!-- Particles for animation -->
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>

    <!-- Main content container -->
    <div class="container">
        
        <!-- Hero section with title and description -->
        <div>
            <!-- Title with gradient colors -->
            <h1>We’re Building Something Awesome!</h1>
            <p class="description">
               This feature isn’t live yet, but the rest of SEOAnalyst.in is ready for you. Take the next step and grow your presence today.

            </p>
        </div>

        <!-- Buttons container -->
        <div class="buttons-container">
            <!-- Join Now Button - solid orange background -->
            <a href="<?php echo esc_url( home_url( '/join-us/' ) ); ?>
" class="button button-primary">Create Your Profile</a>

            <!-- Sign Up Button - white border and text, blue text/white bg on hover -->
            <a href="<?php echo esc_url( home_url( '/join-us/' ) ); ?>
" class="button button-secondary">List Your Agency</a>

            <!-- Events Button - white border and text, blue text/white bg on hover -->
            <a href="<?php echo esc_url( home_url( '/add-events/' ) ); ?>
" class="button button-secondary">Post an Event</a>

            <!-- Contact Us Button - white border and text, blue text/white bg on hover -->
            <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>
" class="button button-secondary">Contact Us</a>
        </div>
    </div>

        </section>
    </main>
<?php get_footer();