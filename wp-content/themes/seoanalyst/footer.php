<footer class="site-footer pt-80">
	<div class="container">
		<div class="footer-widgets">
			<?php if ( is_active_sidebar( 'footer-1' ) ) : dynamic_sidebar( 'footer-1' ); endif; ?>
			<?php if ( is_active_sidebar( 'footer-2' ) ) : dynamic_sidebar( 'footer-2' ); endif; ?>
			<?php if ( is_active_sidebar( 'footer-3' ) ) : dynamic_sidebar( 'footer-3' ); endif; ?>
			<?php if ( is_active_sidebar( 'footer-4' ) ) : dynamic_sidebar( 'footer-4' ); endif; ?>
		</div>

		<div class="footer-bottom text-center">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <a href="https://seoanalyst.in/">SEOAnalyst.in</a> | 
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a> 
				<!--<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Terms and Conditions</a>-->
			</p>
		</div>
	</div>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	
	<script>
document.addEventListener("DOMContentLoaded", function() {
    const links = document.querySelectorAll('a[href^="http"]'); // All external links
    links.forEach(link => {
        // Skip your own domain
        if (!link.href.includes(location.hostname)) {
            // Check if URL already has query parameters
            if (link.href.includes('?')) {
                link.href += '&utm_source=seoanalyst.in';
            } else {
                link.href += '?utm_source=seoanalyst.in';
            }
        }
    });
});
</script>
	<?php wp_footer(); ?>
</footer>
</body>
</html>