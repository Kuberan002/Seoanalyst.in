<?php
/**
 * Template Name: Agency Registration Template
 *
 * This is a custom homepage template that uses options from the settings page.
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
.agency-main-content .container {
	display: flex;
	flex-direction: column;
	justify-content: space-between;
	height: auto;
}
footer.site-footer {
    display: none;
}
</style>
<div class="agency-main-content spotlight-bg">
	<div class="container">
		<p></p>
		<div class="section-bottom-wrapper mt-80">
		<div class="card-agency-wrapper">
			<?php
				echo do_shortcode('[agent_form]');
			?>
		</div>
		<div class="copy-right">
			SEOAnalyst.in © 2025 | Privacy Policy | Terms and Conditions | 
		</div>
	</div>
	</div>
</div>

<?php

echo do_shortcode('[thanks_you_popup]');
get_footer();