<?php /* Template Name: Page Not Found */ ?>
    <style>
          /* General page reset and base styles */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0052cc; /* Deep blue background */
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

        /* Keyframes for the floating particles animation */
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
        
        /* The infinite rotation for the '0' */
        @keyframes infinite-rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* Keyframes for the rocket's straight upward launch */
        @keyframes rocket-launch {
            0% {
                opacity: 1;
                transform: translate(-50%, -50%) translateY(0);
            }
            100% {
                opacity: 0;
                transform: translate(-50%, -50%) translateY(-100vh);
            }
        }

        /* Keyframes for the subtle pulsing scale for the entire 404 block */
        @keyframes scale-pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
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

        /* Main content container */
        .container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1000px;
            padding: 0 1rem;
        }
        
        /* The main error code block */
        .error-code {
            font-size: 10rem;
            font-weight: 800;
            color: white;
            line-height: 1;
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            animation: scale-pulse 4s cubic-bezier(0.5, 0, 0.5, 1) infinite;
        }

        .error-char {
            position: relative;
            display: inline-block;
        }

        /* The new container for the '0' and the rocket */
        .zero-container {
            position: relative;
            display: inline-block;
        }
        
        /* The specific '0' character that rotates infinitely */
        .error-char-0 {
            display: inline-block;
            animation: infinite-rotate 4s linear infinite;
        }
        
        /* This container correctly positions and animates the rocket */
        .rocket-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: rocket-launch 2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
            font-size: 2.5rem; /* Set the size of the emoji here */
        }

        /* Title and description styles */
        h1 {
            font-size: 2.25rem;
            line-height: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.05em;
            margin-bottom: 1rem;
            background-image: linear-gradient(to right, white, #ff6600);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .description {
            font-size: 1rem;
            line-height: 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 42rem;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 2.5rem;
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
        .button {
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 9999px;
            transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            cursor: pointer;
        }
        
        /* Specific button styles */
        .button-primary {
            background-color: #ff6600;
            color: white;
            border: 2px solid #ff6600;
        }
        .button-primary:hover {
            background-color: #ea580c;
        }

        .button-secondary {
            background-color: transparent;
            border: 2px solid white;
            color: white;
        }
        .button-secondary:hover {
            background-color: white;
            color: #0052cc;
        }
        
        .ps-section {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.5;
            margin-top: 2rem;
        }
        
        .ps-section a {
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .ps-section a:hover {
            color: #ff6600;
            text-decoration: underline;
        }
    </style>
    <section class="no-data-page">
        

    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>

    <div class="container">
        
        <div class="error-code">
            <span class="error-char">4</span>
            <div class="zero-container">
                <span class="error-char-0">0</span>
                <span class="rocket-container">🚀</span>
            </div>
            <span class="error-char">4</span>
        </div>
        
        <div>
            <h1>404: Looks like this page isn’t ranking anywhere!</h1>
            <p class="description">
                Looks like this page bounced… but we won’t let you! Explore profiles, agencies, events, jobs and more.
            </p>
        </div>

        <div class="buttons-container">
            <a href="#" class="button button-primary">Create Your Profile</a>
            <a href="#" class="button button-secondary">List Your Agency</a>
            <a href="#" class="button button-secondary">Post an Event</a>
            <a href="#" class="button button-secondary">Contact Us</a>
        </div>
        
        <p class="ps-section">
            P.S. Spotted a real broken link? Report it →
            <a href="#">earn a free 1-week sponsored listing in your city.</a>
        </p>
    </div>

    </section>