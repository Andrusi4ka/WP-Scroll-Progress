/**
 * WP Scroll Progress: the Line page's live preview. On every change of the
 * form the sample page is fetched again with the unsaved settings
 * (WP_Scroll_Progress_Preview) and shown in a sandboxed iframe, at the
 * scroll it had. Desktop: 1280 px wide, scaled down to fit; phone: 390 px.
 */
( function () {
	'use strict';

	var config = window.wpScrollProgressPreview || {};
	var SIZES = { desktop: [ 1280, 800 ], phone: [ 390, 760 ] };

	function Preview( root, form ) {
		var frame = root.querySelector( '.wpsp-preview__frame' );
		var stage = root.querySelector( '.wpsp-preview__stage' );
		var status = root.querySelector( '.wpsp-preview__status' );
		var mode = 'desktop';
		var scrollY = 0;
		var asked = 0;
		var timer = 0;

		function fit() {
			var size = SIZES[ mode ];
			// As wide as the column, and never taller than the window.
			var room = Math.max( 320, window.innerHeight - 220 );
			var scale = Math.min( 1, stage.clientWidth / size[ 0 ], room / size[ 1 ] );
			frame.style.width = size[ 0 ] + 'px';
			frame.style.height = size[ 1 ] + 'px';
			frame.style.transform = 'scale(' + scale + ')';
			frame.style.left = Math.max( 0, ( stage.clientWidth - size[ 0 ] * scale ) / 2 ) + 'px';
			stage.style.height = Math.ceil( size[ 1 ] * scale ) + 'px';
		}

		function show( html ) {
			frame.srcdoc = html;
			status.textContent = '';
		}

		function load() {
			var data = new FormData( form );
			var mine = ++asked;
			data.set( 'action', 'wp_scroll_progress_preview' );
			data.set( 'preview_nonce', config.nonce );
			fetch( config.url, { method: 'POST', body: data, credentials: 'same-origin' } )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( json ) {
					if ( mine === asked ) {
						if ( json && json.success ) {
							show( json.data.html );
						} else {
							status.textContent = config.error;
						}
					}
				} )
				.catch( function () {
					status.textContent = config.error;
				} );
		}

		function later() {
			clearTimeout( timer );
			timer = setTimeout( load, 300 );
		}

		function setMode( button ) {
			mode = button.getAttribute( 'data-wpsp-mode' );
			root.querySelectorAll( '[data-wpsp-mode]' ).forEach( function ( other ) {
				other.setAttribute( 'aria-pressed', other === button ? 'true' : 'false' );
			} );
			root.setAttribute( 'data-mode', mode );
			fit();
		}

		frame.addEventListener( 'load', function () {
			frame.contentWindow.postMessage( { wpspScroll: scrollY }, '*' );
		} );
		window.addEventListener( 'message', function ( event ) {
			if ( event.source === frame.contentWindow && event.data && typeof event.data.wpspScrolled === 'number' ) {
				scrollY = event.data.wpspScrolled;
			}
		} );
		root.querySelectorAll( '[data-wpsp-mode]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				setMode( button );
			} );
		} );
		form.addEventListener( 'input', later );
		form.addEventListener( 'change', later );
		// line-page.js: the hand list changed (added, removed, moved).
		form.addEventListener( 'wpsp:changed', later );
		window.addEventListener( 'resize', fit );
		fit();
		load();
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var root = document.querySelector( '.wpsp-preview' );
		var form = document.getElementById( 'wpsp-line-form' );
		if ( root && form && window.fetch && window.FormData ) {
			Preview( root, form );
		}
	} );
}() );
