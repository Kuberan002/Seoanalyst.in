<?php
/**
 * Template Name: Agency Template
 *
 * This is a custom Agency template.
 *
 * @package YourTheme
 */

get_header();
?>
<style>
html,body {
	margin:0;
}
.agency-main-content {
	text-align: center;
}
.agency-content h1, .agency-content p {
	color:#fff;
}
.agency-content {
	align-items: center;
	display: flex;
	justify-content: center;
	height: 400px;
}
.card-agency-wrapper {
	text-align: center;
	background: #fff;
	border-radius: 30px 30px 0 0;
	padding: 30px;
}
.copy-right {
	background: #fff;
	border-top: 1px solid rgb(17 17 17 / 50%);
	color: rgb(17 17 17 / 50%);
	font-size: 16px;
	padding: 20px 0;
}
.card-agency-wrapper .button {
	margin: 0 auto 30px;
}
.agency-main-content .container {
	display: flex;
	flex-direction: column;
	justify-content: space-between;
	height: 100vh;
}
@media only screen and (max-width:1024px) {
    .agency-content h1 {
        font-size: 30px;
    }
    .agency-content {
        padding: 50px 0;
    }
}
@media only screen and (max-width:768px) {
    .agency-content h1 {
        font-size: 30px;
    }
    .agency-content {
        padding: 50px 0;
    }
}
</style>
<div class="agency-main-content spotlight-bg">
	<div class="container">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<div class="agency-content">
				<?php the_content(); ?>
			</div>
			<?php
		endwhile;
	endif;
	?>
		<div class="section-bottom-wrapper">
			<div class="card-agency-wrapper">
				<a href="<?php echo home_url('/agency-registration/'); ?>" class="button seo-slot-button">
					Get Started - Its Free <svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none"><path d="M0.48346 6.00684L11.5817 5.98569M11.5817 5.98569L7.31568 1.12286M11.5817 5.98569L7.36763 10.4808" stroke="#F2F3E8" stroke-width="0.923077"></path></svg>
				</a>
				<p>Join 1000+ Digital marketing agencies winning new clients.</br>
				Fill this profile once, get lifetime visibility.</p>
			</div>
			<div class="copy-right">
				SEOAnalyst.in © 2025 | Privacy Policy | Terms and Conditions | 
			</div>
		</div>
	</div>
</div>