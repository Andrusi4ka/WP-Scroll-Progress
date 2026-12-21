/**
 * WP Scroll Progress: the Line page's live preview. On every change of the
 * form the sample page is fetched again with the unsaved settings
 * (WP_Scroll_Progress_Preview) and shown in a sandboxed iframe, at the
 * scroll it had. Desktop, tablet or phone (kept in this browser): the page
 * at that screen's size, in the device's drawing, scaled down to the column
 * and to the window (as Relevant Slider's preview).
 */
( function () {
	'use strict';

	var config = window.wpScrollProgressPreview || {};
	var KEY = 'wpScrollProgressDevice';

	function read( root, name ) {
		try {
			return JSON.parse( root.getAttribute( name ) ) || {};
		} catch ( e ) {
			return {};
		}
	}

	// Where the device and its screen go, at what scale, for a column this wide.
	function layout( size, device, width ) {
		var unit = device ? size[ 0 ] / device.screen[ 2 ] : 1;
		var outer = device ? [ device.width * unit, device.height * unit ] : size;
		var room = Math.max( 300, window.innerHeight - 200 );
		var scale = Math.min( 1, width / outer[ 0 ], room / outer[ 1 ] );
		var left = Math.max( 0, ( width - outer[ 0 ] * scale ) / 2 );
		return {
			scale: scale,
			left: left,
			outer: outer,
			screen: device ? [ device.screen[ 0 ] * unit, device.screen[ 1 ] * unit ] : [ 0, 0 ],
			radius: device ? device.radius * unit : 0
		};
	}

	// The device: its buttons, the frame at its screen's size in its drawing, scaled to fit.
	function Devices( root ) {
		var frame = root.querySelector( '.wpsp-preview__frame' );
		var stage = root.querySelector( '.wpsp-preview__stage' );
		var drawings = root.querySelectorAll( '.wpsp-preview__device' );
		var sizes = read( root, 'data-sizes' );
		var devices = read( root, 'data-devices' );
		var mode = 'desktop';

		function fit() {
			var size = sizes[ mode ];
			var box = layout( size, devices[ mode ], stage.clientWidth );
			frame.style.width = size[ 0 ] + 'px';
			frame.style.height = size[ 1 ] + 'px';
			frame.style.transform = 'scale(' + box.scale + ')';
			frame.style.left = ( box.left + box.screen[ 0 ] * box.scale ) + 'px';
			frame.style.top = ( box.screen[ 1 ] * box.scale ) + 'px';
			frame.style.borderRadius = box.radius + 'px';
			drawings.forEach( function ( image ) {
				image.hidden = image.getAttribute( 'data-device' ) !== mode;
				image.style.left = box.left + 'px';
				image.style.width = ( box.outer[ 0 ] * box.scale ) + 'px';
				image.style.height = ( box.outer[ 1 ] * box.scale ) + 'px';
			} );
			stage.style.height = Math.ceil( box.outer[ 1 ] * box.scale ) + 'px';
		}

		function choose( device ) {
			mode = sizes[ device ] ? device : 'desktop';
			root.querySelectorAll( 'button[data-device]' ).forEach( function ( button ) {
				button.setAttribute( 'aria-pressed', button.getAttribute( 'data-device' ) === mode ? 'true' : 'false' );
			} );
			root.setAttribute( 'data-mode', mode );
			try {
				window.localStorage.setItem( KEY, mode );
			} catch ( e ) {}
			fit();
		}

		root.querySelectorAll( 'button[data-device]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				choose( button.getAttribute( 'data-device' ) );
			} );
		} );
		window.addEventListener( 'resize', fit );
		if ( window.ResizeObserver ) {
			new window.ResizeObserver( fit ).observe( stage );
		}
		try {
			mode = window.localStorage.getItem( KEY ) || mode;
		} catch ( e ) {}
		choose( mode );
	}

	// The sample page: fetched again after a change of the form, at the scroll it had.
	function Preview( root, form ) {
		var frame = root.querySelector( '.wpsp-preview__frame' );
		var status = root.querySelector( '.wpsp-preview__status' );
		var scrollY = 0;
		var asked = 0;
		var timer = 0;

		function show( json, mine ) {
			if ( mine !== asked ) {
				return;
			}
			if ( json && json.success ) {
				frame.srcdoc = json.data.html;
				status.textContent = '';
			} else {
				status.textContent = config.error;
			}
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
					show( json, mine );
				} )
				.catch( function () {
					status.textContent = config.error;
				} );
		}

		function later( event ) {
			// Not for what is no setting (the pages' search, the device buttons).
			if ( event && event.target && event.target.closest && event.target.closest( '[data-wp-scroll-progress-ignore]' ) ) {
				return;
			}
			clearTimeout( timer );
			timer = setTimeout( load, 300 );
		}

		frame.addEventListener( 'load', function () {
			frame.contentWindow.postMessage( { wpspScroll: scrollY }, '*' );
		} );
		window.addEventListener( 'message', function ( event ) {
			if ( event.source === frame.contentWindow && event.data && typeof event.data.wpspScrolled === 'number' ) {
				scrollY = event.data.wpspScrolled;
			}
		} );
		form.addEventListener( 'input', later );
		form.addEventListener( 'change', later );
		// line-page.js: the hand list changed (added, removed, moved).
		form.addEventListener( 'wpsp:changed', later );
		load();
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var root = document.querySelector( '.wpsp-preview' );
		var form = document.getElementById( 'wpsp-line-form' );
		if ( root && form && window.fetch && window.FormData ) {
			Devices( root );
			Preview( root, form );
		}
	} );
}() );
