/**
 * NovaTech: mobile menu and smooth scrolling.
 */
( function () {
	'use strict';

	var toggle = document.querySelector( '.menu-toggle' );
	var nav = document.getElementById( 'site-navigation' );

	function setMenu( open ) {
		if ( ! toggle || ! nav ) {
			return;
		}
		nav.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', String( open ) );
	}

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			setMenu( 'true' !== toggle.getAttribute( 'aria-expanded' ) );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && nav.classList.contains( 'is-open' ) ) {
				setMenu( false );
				toggle.focus();
			}
		} );
	}

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( 'a[href*="#"]' );

		if ( ! link || event.defaultPrevented || event.button || event.metaKey || event.ctrlKey || event.shiftKey ) {
			return;
		}

		// Only handle anchors that point to the current page.
		if ( link.origin !== location.origin || link.pathname !== location.pathname || link.search !== location.search || link.hash.length < 2 ) {
			return;
		}

		var target = document.getElementById( link.hash.slice( 1 ) );

		if ( ! target ) {
			return;
		}

		event.preventDefault();
		setMenu( false );

		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var header = document.querySelector( '.site-header' );
		var offset = header ? header.getBoundingClientRect().bottom : 0;

		window.scrollTo( {
			top: target.getBoundingClientRect().top + window.pageYOffset - offset,
			behavior: reduceMotion ? 'auto' : 'smooth'
		} );

		// Move keyboard focus to the destination.
		target.setAttribute( 'tabindex', '-1' );
		target.focus( { preventScroll: true } );
		history.pushState( null, '', link.hash );
	} );
}() );
