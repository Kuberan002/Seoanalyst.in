document.addEventListener( 'DOMContentLoaded', function () {
	const toggle = document.getElementById( 'mobile-toggle' );
	const menu = document.querySelector( '.menu-wrapper' );

	toggle.addEventListener( 'click', function () {
		menu.classList.toggle( 'active' );
	} );
} );
