/**
 * WP Scroll Progress: the line at the edge of the screen. The track, the
 * line that grows down it with the scroll, the points (passed ones lit up),
 * the marker at the end and, if set, the current section's name beside it.
 * The links typed by hand hang below the end of the track.
 *
 * Where a point stands on the track: as far down as its section on the page
 * (proportional) or evenly. Either way the line reaches a point just as its
 * section becomes the current one (wpScrollProgress.stops()).
 */
( function () {
	'use strict';

	var api = window.wpScrollProgress = window.wpScrollProgress || {};
	var LINK_GAP = 28;

	function make( tag, className, parent ) {
		var el = document.createElement( tag );
		el.className = className;
		if ( parent ) {
			parent.appendChild( el );
		}
		return el;
	}

	function pointEl( point, config, nav ) {
		var a = make( 'a', 'wpsp__point' + ( point.link ? ' wpsp__point--link' : '' ), nav );
		a.href = point.href;
		a.setAttribute( 'aria-label', point.label );
		if ( config.tooltips ) {
			make( 'span', 'wpsp__tip', a ).textContent = point.label;
		}
		a.addEventListener( 'click', function ( event ) {
			api.go( point, event );
		} );
		return a;
	}

	function build( config, points ) {
		var root = make( 'div', 'wpsp wpsp--' + config.side + ( config.fade ? ' wpsp--fade' : '' ) );
		var parts = { root: root, track: make( 'div', 'wpsp__track', root ), fill: make( 'div', 'wpsp__fill', root ) };
		var nav = make( 'nav', 'wpsp__points', root );
		nav.setAttribute( 'aria-label', config.text.nav );
		parts.points = points.map( function ( point ) {
			return pointEl( point, config, nav );
		} );
		parts.bob = make( 'div', 'wpsp__bob', root );
		var marker = api.marker( config.marker );
		if ( marker ) {
			parts.bob.appendChild( marker );
		}
		if ( config.label ) {
			parts.label = make( 'div', 'wpsp__label', root );
			parts.label.setAttribute( 'aria-hidden', 'true' );
		}
		return parts;
	}

	function setVars( root, config ) {
		var vars = {
			offset: config.offset + 'px',
			track: config.track_color,
			accent: config.accent,
			width: config.line_width + 'px',
			point: config.point_size + 'px',
			marker: config.marker_size + 'px',
			text: config.text_size + 'px',
			'tip-bg': config.tip_bg,
			'tip-text': config.tip_text,
			'tip-border': config.tip_border + 'px',
			'tip-border-color': config.tip_border_color,
			'tip-radius': config.tip_radius + 'px'
		};
		Object.keys( vars ).forEach( function ( name ) {
			root.style.setProperty( '--wpsp-' + name, vars[ name ] );
		} );
	}

	// Where on the track (0…1) each point of the page stands.
	function places( stops, config ) {
		var max = api.maxScroll();
		return stops.map( function ( stop, i ) {
			if ( config.placement === 'even' ) {
				return stops.length > 1 ? i / ( stops.length - 1 ) : 0;
			}
			return max ? stop / max : 0;
		} );
	}

	// How far down the track (0…1) the line is at scroll `y`: through the points.
	function reach( y, stops, at, config ) {
		var knots = stops.map( function ( stop, i ) {
			return [ stop, at[ i ] ];
		} );
		if ( config.placement !== 'even' ) {
			knots = [ [ 0, 0 ] ].concat( knots, [ [ api.maxScroll(), 1 ] ] );
		}
		if ( ! knots.length || y <= knots[ 0 ][ 0 ] ) {
			return knots.length ? knots[ 0 ][ 1 ] : 0;
		}
		for ( var i = 1; i < knots.length; i++ ) {
			if ( y <= knots[ i ][ 0 ] ) {
				var span = knots[ i ][ 0 ] - knots[ i - 1 ][ 0 ];
				return knots[ i - 1 ][ 1 ] + ( span ? ( y - knots[ i - 1 ][ 0 ] ) / span : 1 ) * ( knots[ i ][ 1 ] - knots[ i - 1 ][ 1 ] );
			}
		}
		return knots[ knots.length - 1 ][ 1 ];
	}

	api.Line = function ( config, points ) {
		var parts = build( config, points );
		var page = points.filter( function ( p ) {
			return ! p.link;
		} );
		var box = { top: 0, end: 0, stops: [], at: [] };
		var angle = 0;
		var y = 0;
		var shown = -2;

		setVars( parts.root, config );
		document.body.appendChild( parts.root );

		function px( fraction ) {
			return box.top + fraction * ( box.end - box.top );
		}

		function drawMarker() {
			parts.bob.style.transform = 'translateY(' + px( reach( y, box.stops, box.at, config ) ) + 'px) rotate(' + angle.toFixed( 2 ) + 'deg)';
		}

		function placePoints() {
			points.forEach( function ( point, i ) {
				var at = point.link ? box.end + LINK_GAP * ( i - page.length + 1 ) : px( box.at[ i ] );
				parts.points[ i ].style.transform = 'translateY(' + at + 'px)';
			} );
		}

		this.root = parts.root;

		// The window or the page changed size: the track and the points again.
		this.layout = function () {
			var height = window.innerHeight;
			box.top = height * config.track_top / 100;
			box.end = height * config.track_end / 100;
			box.stops = api.stops( page );
			box.at = places( box.stops, config );
			parts.track.style.top = box.top + 'px';
			parts.track.style.height = ( box.end - box.top ) + 'px';
			// The fade is laid over the whole track, the part read too.
			parts.root.style.setProperty( '--wpsp-len', ( box.end - box.top ) + 'px' );
			placePoints();
			this.update( y, shown, true );
		};

		// The page scrolled to `scroll`; `current` is the current section (-1 none).
		this.update = function ( scroll, current, again ) {
			y = scroll;
			var end = px( reach( y, box.stops, box.at, config ) );
			parts.fill.style.top = box.top + 'px';
			parts.fill.style.height = Math.max( 0, end - box.top ) + 'px';
			drawMarker();
			if ( parts.label ) {
				parts.label.style.transform = 'translateY(' + end + 'px)';
			}
			if ( current !== shown || again ) {
				this.mark( current );
			}
		};

		this.mark = function ( current ) {
			shown = current;
			page.forEach( function ( point, i ) {
				parts.points[ i ].classList.toggle( 'is-passed', i <= current );
				parts.points[ i ].setAttribute( 'aria-current', i === current ? 'location' : 'false' );
			} );
			if ( parts.label ) {
				parts.label.textContent = current >= 0 ? page[ current ].label : '';
			}
		};

		// The marker turned by the swing.
		this.turn = function ( degrees ) {
			angle = degrees;
			drawMarker();
		};
	};
}() );
