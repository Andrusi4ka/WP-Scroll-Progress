/**
 * WP Scroll Progress: inside the Line page's preview (a sandboxed iframe).
 * Goes to the scroll the parent asks for (the preview is rebuilt on every
 * change and keeps its place), tells the parent where it is, and keeps
 * links to other pages from opening in the preview.
 */
( function () {
	'use strict';

	var parent = window.parent;
	var timer = 0;

	window.addEventListener( 'message', function ( event ) {
		if ( event.source !== parent || ! event.data || typeof event.data.wpspScroll !== 'number' ) {
			return;
		}
		document.documentElement.style.scrollBehavior = 'auto';
		window.scrollTo( 0, event.data.wpspScroll );
	} );

	window.addEventListener( 'scroll', function () {
		clearTimeout( timer );
		timer = setTimeout( function () {
			parent.postMessage( { wpspScrolled: window.scrollY }, '*' );
		}, 100 );
	}, { passive: true } );

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest && event.target.closest( 'a[href]' );
		if ( link && link.getAttribute( 'href' ).charAt( 0 ) !== '#' ) {
			event.preventDefault();
		}
	}, true );
}() );
