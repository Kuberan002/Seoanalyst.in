<?php
/**
 * Template Name: Signin page
 * Description: A standalone login page without header/footer.
 */

defined( 'ABSPATH' ) || exit;

if ( is_user_logged_in() ) {
	//wp_redirect( home_url() );
	//exit;
}

// Handle error messages from query string
$login_error = isset( $_GET['login'] ) && $_GET['login'] === 'failed';

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login</title>
	<?php wp_head(); ?>
	<link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() . '/assets/css/style.css' ); ?>">
	<link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() . '/assets/css/login.css' ); ?>">
</head>
<body class="login-page">
	<div class="main-content">
		<div class="container">
			<div class="signup-row">
				<div class="signup-column signup-content">
				<h1>Join <span>India's<span></h1>
					<h1>Premier SEO Community </h1>
					<p>Build your profile, list your agency, showcase expertise or hire top talent - all in one free account.</p>

					<div class="card-content">
						<h5>Why Join?</h5>
						<ul>
							<li><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/SealCheck.png' ); ?>" 
								alt="sealcheck-1"/> Be discovered by recruiters & brands searching daily</li>
							<li><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/SealCheck.png' ); ?>" 
								alt="sealcheck-2"/> Earn trusted verified badges for tools, skills & certs<li>
							<li><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/SealCheck.png' ); ?>" 
								alt="sealcheck-3"/> Showcase client wins with reviews, proof & case studies</li>
							<li><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/SealCheck.png' ); ?>" 
								alt="sealcheck-4"/> One powerful dashboard for profiles, agencies & jobs</li>
							<li><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/SealCheck.png' ); ?>" 
								alt="sealcheck-5"/> Join events, ask questions, and grow with peer support<li>
								    <li><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/SealCheck.png' ); ?>" 
								alt="sealcheck-5"/> Boost your visibility across India’s entire SEO network<li>
						</ul>
					</div>
					<p class="mt-24">Whether you are an SEO pro, agency, or recruiter, this is your growth hub.</p>
				</div>
				<div class="signup-column">
					<div class="singup-form">
						<div class="logo">
							<img 
								src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/SEO-analyst-logo.png' ); ?>" 
								alt="SEO-analyst-logo"
								loading="lazy"
								decoding="async"
								width="120" height="auto" 
							/>
						</div>
						<div class="singup-card">
							<div class="singup-card-inner">
								<h3>Hey, Welcome Back 👋<h3>
								<p>Keep growing your SEO profile, agency presence, jobs & network.</p>
								<ul id="signup-links">
									<li  style="display:none;">
										<a href="<?php echo esc_url( wp_login_url() ); ?>" class="button button-transparent" aria-label="Login to SEO Analyst Portal">
											<img 
												src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/mobile-phone.png' ); ?>" 
												alt="mobile-phone"
												loading="lazy"
												decoding="async"
												width="120" height="auto" 
											/>
											<span>Sign up with Mobile OTP</span>
										</a>
									</li>
									<li>
										<?php
											echo do_shortcode( '[google_login_button context="signin"]' );
										?>
									</li>
									<li>
										<?php echo do_shortcode( '[linkedin_login_button]' ); ?>
									</li>
									<li class="divider"><span>OR</span><hr><li>
									<li>
										<a id="workemail" href="javascript:void(0);" class="button button-transparent" aria-label="Login to SEO Analyst Portal">
											<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/login/default-logo.png' ); ?>" 
												alt="default-logo"
												loading="lazy"
												decoding="async"
												width="120" height="auto" 
											/>
											<span>Sign up with Work email</span>
										</a>
									</li>
								</ul>
								<div class="signup-wrapper">
									<?php
										echo do_shortcode( '[manual_user_login]' );
									?>
								</div>
								<div class="already-signed">
								New here? <a href="<?php echo home_url('/join-us/') ?>">Create an account - Free!</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="copy-right">
				SEOAnalyst.in Ã‚Â© 2025 | <a href="https://seoanalyst.in/privacy-policy/" style="color:#fff;">Privacy Policy</a>  </div>
			</div>
		</div>
	</div>
	<?php
		echo do_shortcode('[user_type_popup]');
		wp_footer(); ?>
</body>
</html>