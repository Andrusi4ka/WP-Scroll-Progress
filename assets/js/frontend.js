/**
 * WP Scroll Progress: starts the line on the page. Finds the points
 * (points.js); with at least two, puts up the line (line.js) on wide screens
 * and the bar (bar.js) on narrow ones, and follows the scroll.
 *
 * A section is the current one once its top has gone up past 45% of the
 * window; its "stop" is the scroll at which that happens.
 */
( function () {
	'use strict';

	var api = window.wpScrollProgress = window.wpScrollProgress || {};
	var config = window.wpScrollProgressConfig;
	var CURRENT_AT = 0.45;
	var still = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	api.maxScroll = function () {
		return Math.max( 0, document.documentElement.scrollHeight - window.innerHeight );
	};

	// The scroll at which each point's section becomes the current one.
	api.stops = function ( page ) {
		var max = api.maxScroll();
		return page.map( function ( point ) {
			return Math.max( 0, Math.min( max, api.top( point.el ) - window.innerHeight * CURRENT_AT ) );
		} );
	};

	// The last section reached at scroll `y`: -1 before the first.
	api.current = function ( stops, y ) {
		var found = -1;
		stops.forEach( function ( stop, i ) {
			if ( y + 1 >= stop ) {
				found = i;
			}
		} );
		return found;
	};

	// A click on a point: to its section (a link elsewhere just opens).
	api.go = function ( point, event ) {
		if ( point.link || ! point.el ) {
			return;
		}
		event.preventDefault();
		point.el.scrollIntoView( { behavior: still ? 'auto' : 'smooth', block: 'start' } );
		// The address shows the section; a page that cannot change its
		// address (the admin's preview) just goes there.
		try {
			window.history.replaceState( null, '', point.href );
		} catch ( e ) {}
		if ( ! point.el.hasAttribute( 'tabindex' ) ) {
			point.el.setAttribute( 'tabindex', '-1' );
		}
		point.el.focus( { preventScroll: true } );
	};

	function hasEnough( points ) {
		return points.length >= 2 && points.some( function ( p ) {
			return ! p.link;
		} );
	}

	function follow( line, bar, swing, page ) {
		var stops = [];
		var last = window.pageYOffset;
		var waiting = false;

		function draw() {
			waiting = false;
			var y = window.pageYOffset;
			var current = api.current( stops, y );
			line.update( y, current );
			bar.update( current );
			if ( swing ) {
				swing.kick( y - last );
			}
			last = y;
		}

		function soon() {
			if ( ! waiting ) {
				waiting = true;
				window.requestAnimationFrame( draw );
			}
		}

		function measure() {
			stops = api.stops( page );
			line.layout();
			soon();
		}

		window.addEventListener( 'scroll', soon, { passive: true } );
		return measure;
	}

	function watchSize( measure ) {
		var again = false;
		function later() {
			if ( ! again ) {
				again = true;
				window.requestAnimationFrame( function () {
					again = false;
					measure();
				} );
			}
		}
		window.addEventListener( 'resize', later );
		window.addEventListener( 'load', later );
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( later );
		}
		// Images and the like that load late make the page longer.
		if ( window.ResizeObserver ) {
			new window.ResizeObserver( later ).observe( document.body );
		}
	}

	function watchWidth( line, bar ) {
		var wide = window.matchMedia( '(min-width: ' + config.min_width + 'px)' );
		function apply() {
			line.root.hidden = ! wide.matches;
			bar.show( ! wide.matches && !! config.bar );
		}
		if ( wide.addEventListener ) {
			wide.addEventListener( 'change', apply );
		} else {
			wide.addListener( apply );
		}
		apply();
	}

	function start() {
		var points = api.findPoints( config );
		if ( ! hasEnough( points ) ) {
			return;
		}
		var page = points.filter( function ( p ) {
			return ! p.link;
		} );
		var line = new api.Line( config, points );
		var bar = new api.Bar( config, points );
		var swing = still || ! config.swing || config.marker === 'none' ? null : new api.Swing( config.swing, line.turn );
		var measure = follow( line, bar, swing, page );
		watchWidth( line, bar );
		watchSize( measure );
		measure();
		document.documentElement.classList.add( 'has-wpsp' );
	}

	if ( ! config ) {
		return;
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
