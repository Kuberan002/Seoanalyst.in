<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<?php wp_head(); ?>
	
	
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-W5S22JW5');</script>
<!-- End Google Tag Manager -->


</head>
<body <?php body_class(); ?>>
    
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W5S22JW5"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<header>
	<div class="container">
		<div class="header-wrapper">
			<?php if ( has_custom_logo() ) : ?>
				<div class="site-logo"><?php the_custom_logo(); ?></div>
			<?php endif; ?>
			<div class="menu-wrapper">
				<nav>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_class'     => 'main-menu',
						)
					);
					?>
				</nav>
				<div class="sign-join-wrapper">
    <ul>
        <?php
        global $wpdb;

        $email = isset($_SESSION['smartloginx_email']) ? sanitize_email($_SESSION['smartloginx_email']) : '';

        $show_account = false;

        if ( $email ) {
            $table_users       = 'seo_user_type';
            $table_agency      = 'agency_user_status';
            $table_professional = 'professional_users_status';

            // Step 1: Get user id from seo_user_type
            $user = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT * FROM {$table_users} WHERE email = %s LIMIT 1",
                    $email
                ),
                ARRAY_A
            );

            if ( ! empty ( $user['id'] ) ) {
                // Step 2: Check agency table
                $agency_status = $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT status FROM {$table_agency} WHERE user_id = %d LIMIT 1",
                       $user['id']
                    )
                );

                // Step 3: Check professional table
                $professional_status = $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT status FROM {$table_professional} WHERE user_id = %d LIMIT 1",
                        $user['id']
                    )
                );
                /*
                echo "Agency => ".$agency_status;
                echo "professional_status => ".$professional_status;
                die();*/

                if ( intval($agency_status) === 1 || intval($professional_status) === 1 ) {
                    $show_account = true;
                }
            }
        }

        if ( $show_account ) :
            
         $decoded_types = json_decode($user['user_types'], true);
  
        if ( intval($agency_status) === 1 && in_array('agent', $decoded_types, true) ) {
            $link = '/view-agent/';
        } elseif ( intval($professional_status) === 1 && in_array('professional', $decoded_types, true) ) {
            $link = '/view-professional/';
        } else {
            $link = '/view-professional/';
        }
        ?>
            <li class="my-account dropdown">
                <a class="my-account-text" href="<?php echo esc_url( home_url($link) ); ?>">
                    <?php esc_html_e( 'My Account', 'seoanalyst' ); ?>
                </a>
                <ul class="dropdown-menu">
                    <li>
                        <a href="<?php echo esc_url( home_url($link) ); ?>">
                            <?php esc_html_e( 'View Profile', 'seoanalyst' ); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url( add_query_arg( 'action', 'seoanalyst_logout', home_url() ) ); ?>">
                            <?php esc_html_e( 'Logout', 'seoanalyst' ); ?>
                        </a>
                    </li>
                </ul>
            </li>
        <?php else : ?>
            <li class="sign-in">
                <a href="<?php echo esc_url( home_url( '/sign-in/' ) ); ?>">
                    <?php esc_html_e( 'Log In', 'seoanalyst' ); ?>
                </a>
            </li>
            <li class="join-now">
                <a href="<?php echo esc_url( home_url( '/join-us/' ) ); ?>" class="button">
                    <?php esc_html_e( 'Join Now', 'seoanalyst' ); ?>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</div>


			</div>
			<div class="mobile-toggle" id="mobile-toggle">
				<span></span>
				<span></span>
				<span></span>
			</div>
		</div>
	</div>
</header>