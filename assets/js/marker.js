/**
 * WP Scroll Progress: the marker at the end of the line (one of the built-in
 * shapes, drawn here: nothing from outside) and its swing, like a weight on a
 * string, when the page scrolls. No swing for "reduce motion".
 */
( function () {
	'use strict';

	var api = window.wpScrollProgress = window.wpScrollProgress || {};
	var NS = 'http://www.w3.org/2000/svg';

	// Each shape in a 24 × 32 box, hung from the middle of its top edge.
	var SHAPES = {
		plumb: [ 'M9 0h6v5.5H9z', 'M5 5h14l1 6c0 6-5 11-8 17-3-6-8-11-8-17z' ],
		drop: [ 'M12 2c4 7 8 12 8 18a8 8 0 0 1-16 0c0-6 4-11 8-18z' ],
		circle: [ 'M12 4a8 8 0 1 1 0 16 8 8 0 0 1 0-16z' ],
		arrow: [ 'M12 22 4 12h5V2h6v10h5z' ]
	};

	api.marker = function ( kind ) {
		if ( ! SHAPES[ kind ] ) {
			return null;
		}
		var svg = document.createElementNS( NS, 'svg' );
		svg.setAttribute( 'viewBox', '0 0 24 32' );
		svg.setAttribute( 'class', 'wpsp__marker wpsp__marker--' + kind );
		svg.setAttribute( 'aria-hidden', 'true' );
		svg.setAttribute( 'focusable', 'false' );
		SHAPES[ kind ].forEach( function ( d ) {
			var path = document.createElementNS( NS, 'path' );
			path.setAttribute( 'd', d );
			svg.appendChild( path );
		} );
		return svg;
	};

	/**
	 * The swing: a spring pulled by the scroll's speed, slowing down until it
	 * hangs still again. `strength` 0…100; `draw( degrees )` turns the marker.
	 */
	api.Swing = function ( strength, draw ) {
		var angle = 0;
		var speed = 0;
		var frame = 0;
		var push = strength / 1000;
		var max = 6 + strength / 6;

		function step() {
			speed = ( speed - angle * 0.06 ) * 0.88;
			angle = Math.max( -max, Math.min( max, angle + speed ) );
			draw( angle );
			frame = Math.abs( angle ) > 0.02 || Math.abs( speed ) > 0.02 ? window.requestAnimationFrame( step ) : 0;
			if ( ! frame ) {
				angle = 0;
				speed = 0;
				draw( 0 );
			}
		}

		// The page moved `delta` px (down is positive): the weight lags behind.
		this.kick = function ( delta ) {
			if ( ! push ) {
				return;
			}
			speed += Math.max( -40, Math.min( 40, delta ) ) * push;
			if ( ! frame ) {
				frame = window.requestAnimationFrame( step );
			}
		};
	};
}() );
