/**
 * WP Scroll Progress: the plain line, without points (type "plain"). The
 * track and the part already read: from the top of the page (0) to its end
 * (1). At the side it is drawn as the line with points (offset, start, end,
 * the marker and its swing); across the top of the window (side "top") it
 * is a bar the full width, without a marker. At the side, it goes across the
 * top on narrow windows (below "min_width").
 */
( function () {
	'use strict';

	var api = window.wpScrollProgress = window.wpScrollProgress || {};

	function make( tag, className, parent ) {
		var el = document.createElement( tag );
		el.className = className;
		if ( parent ) {
			parent.appendChild( el );
		}
		return el;
	}

	// How much of the page has been read at scroll `y`: 0…1.
	api.progress = function ( y ) {
		var max = api.maxScroll();
		return max ? Math.max( 0, Math.min( 1, y / max ) ) : 0;
	};

	api.Progress = function ( config ) {
		var root = make( 'div', 'wpsp wpsp--plain wpsp--' + config.side + ( config.fade ? ' wpsp--fade' : '' ) );
		var track = make( 'div', 'wpsp__track', root );
		var fill = make( 'div', 'wpsp__fill', root );
		var bob = make( 'div', 'wpsp__bob', root );
		var marker = api.marker( config.marker );
		var box = { top: 0, end: 0 };
		var state = { top: config.side === 'top', at: 0, angle: 0 };

		root.setAttribute( 'aria-hidden', 'true' );
		if ( marker ) {
			bob.appendChild( marker );
		}
		[ [ 'offset', config.offset + 'px' ], [ 'track', config.track_color ], [ 'accent', config.accent ], [ 'width', config.line_width + 'px' ], [ 'marker', config.marker_size + 'px' ] ].forEach( function ( v ) {
			root.style.setProperty( '--wpsp-' + v[ 0 ], v[ 1 ] );
		} );
		document.body.appendChild( root );

		function draw() {
			if ( state.top ) {
				fill.style.width = ( state.at * 100 ).toFixed( 3 ) + '%';
				return;
			}
			var end = box.top + state.at * ( box.end - box.top );
			fill.style.height = Math.max( 0, end - box.top ) + 'px';
			bob.style.transform = 'translateY(' + end + 'px) rotate(' + state.angle.toFixed( 2 ) + 'deg)';
		}

		this.root = root;

		// Across the top (true) or at the side: drawn again from scratch.
		this.setTop = function ( top ) {
			state.top = config.side === 'top' || top;
			root.classList.toggle( 'wpsp--top', state.top );
			[ track, fill, bob ].forEach( function ( el ) {
				el.removeAttribute( 'style' );
			} );
			this.layout();
		};

		// The window or the page changed size. Nothing to read: no line.
		this.layout = function () {
			root.hidden = api.maxScroll() < 1;
			if ( ! state.top ) {
				box.top = window.innerHeight * config.track_top / 100;
				box.end = window.innerHeight * config.track_end / 100;
				track.style.top = fill.style.top = box.top + 'px';
				track.style.height = ( box.end - box.top ) + 'px';
			}
			// The fade is laid over the whole track, the part read too.
			root.style.setProperty( '--wpsp-len', ( state.top ? root.clientWidth : box.end - box.top ) + 'px' );
			draw();
		};

		this.update = function ( y ) {
			state.at = api.progress( y );
			draw();
		};

		// The marker turned by the swing (at the side only).
		this.turn = function ( degrees ) {
			state.angle = degrees;
			if ( ! state.top ) {
				draw();
			}
		};

		root.classList.toggle( 'wpsp--top', state.top );
	};

	// Puts up the plain line and follows the scroll (frontend.js starts it).
	api.startProgress = function ( config, still ) {
		var line = new api.Progress( config );
		var swing = still || ! config.swing || config.marker === 'none' || config.side === 'top' ? null : new api.Swing( config.swing, line.turn );
		var last = window.pageYOffset;
		var waiting = false;

		function draw() {
			waiting = false;
			var y = window.pageYOffset;
			line.update( y );
			if ( swing ) {
				swing.kick( y - last );
			}
			last = y;
		}

		window.addEventListener( 'scroll', function () {
			if ( ! waiting ) {
				waiting = true;
				window.requestAnimationFrame( draw );
			}
		}, { passive: true } );
		if ( config.side !== 'top' ) {
			api.onWide( config, function ( wide ) {
				line.setTop( ! wide );
			} );
		}
		api.watchSize( function () {
			line.layout();
			draw();
		} );
		line.layout();
		draw();
		document.documentElement.classList.add( 'has-wpsp' );
	};
}() );
