/**
 * WP Scroll Progress: the bar at the bottom of narrow screens, where the
 * line would not fit. It shows the current section ("3/7 Our work") once
 * the page has reached the first one, and opens the list of all of them.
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

	function buildBar( config ) {
		var bar = make( 'div', 'wpsp-bar' + ( config.bar_shadow ? '' : ' wpsp-bar--flat' ) );
		bar.hidden = true;
		[ [ 'bg', config.bar_bg ], [ 'text', config.bar_text ], [ 'size', config.bar_size + 'px' ], [ 'border', config.bar_border + 'px' ], [ 'border-color', config.bar_border_color ], [ 'radius', config.bar_radius + 'px' ] ].forEach( function ( v ) {
			bar.style.setProperty( '--wpsp-bar-' + v[ 0 ], v[ 1 ] );
		} );
		var open = make( 'button', 'wpsp-bar__open', bar );
		open.type = 'button';
		open.setAttribute( 'aria-haspopup', 'dialog' );
		open.setAttribute( 'aria-label', config.text.open );
		return { bar: bar, open: open, num: make( 'span', 'wpsp-bar__num', open ), text: make( 'span', 'wpsp-bar__text', open ), chevron: make( 'span', 'wpsp-bar__chevron', open ) };
	}

	function buildSheet( config, points, close ) {
		var sheet = make( 'div', 'wpsp-sheet' );
		sheet.hidden = true;
		sheet.setAttribute( 'role', 'dialog' );
		sheet.setAttribute( 'aria-modal', 'true' );
		sheet.setAttribute( 'aria-label', config.text.list );
		sheet.style.setProperty( '--wpsp-accent', config.accent );
		make( 'div', 'wpsp-sheet__backdrop', sheet ).addEventListener( 'click', close );
		var box = make( 'div', 'wpsp-sheet__box', sheet );
		var head = make( 'div', 'wpsp-sheet__head', box );
		make( 'span', 'wpsp-sheet__title', head ).textContent = config.text.list;
		var shut = make( 'button', 'wpsp-sheet__close', head );
		shut.type = 'button';
		shut.setAttribute( 'aria-label', config.text.close );
		shut.addEventListener( 'click', close );
		var list = make( 'ol', 'wpsp-sheet__list', box );
		var links = points.map( function ( point ) {
			var a = make( 'a', 'wpsp-sheet__link', make( 'li', '', list ) );
			a.href = point.href;
			a.textContent = point.label;
			a.addEventListener( 'click', function ( event ) {
				close();
				api.go( point, event );
			} );
			return a;
		} );
		return { sheet: sheet, shut: shut, links: links };
	}

	api.Bar = function ( config, points ) {
		var page = points.filter( function ( p ) {
			return ! p.link;
		} );
		var parts = buildBar( config );
		var sheet = buildSheet( config, points, close );
		var on = false;
		var current = -1;

		document.body.appendChild( parts.bar );
		document.body.appendChild( sheet.sheet );

		function open() {
			sheet.sheet.hidden = false;
			document.documentElement.classList.add( 'wpsp-sheet-open' );
			( sheet.links[ Math.max( 0, current ) ] || sheet.shut ).focus();
		}

		function close() {
			if ( sheet.sheet.hidden ) {
				return;
			}
			sheet.sheet.hidden = true;
			document.documentElement.classList.remove( 'wpsp-sheet-open' );
			parts.open.focus( { preventScroll: true } );
		}

		function draw() {
			parts.bar.hidden = ! on || current < 0;
			if ( current >= 0 ) {
				parts.num.textContent = ( current + 1 ) + '/' + page.length;
				parts.text.textContent = page[ current ].label;
			}
			sheet.links.forEach( function ( link, i ) {
				link.setAttribute( 'aria-current', i === current ? 'location' : 'false' );
			} );
		}

		// Tab stays in the open list: from the last item to the close button and back.
		function keepFocus( event ) {
			var first = sheet.shut;
			var last = sheet.links[ sheet.links.length - 1 ] || first;
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		}

		parts.open.addEventListener( 'click', open );
		document.addEventListener( 'keydown', function ( event ) {
			if ( sheet.sheet.hidden ) {
				return;
			}
			if ( event.key === 'Escape' ) {
				close();
			} else if ( event.key === 'Tab' ) {
				keepFocus( event );
			}
		} );

		// Narrow screen or not: the bar only on narrow ones.
		this.show = function ( yes ) {
			on = yes;
			if ( ! yes ) {
				close();
			}
			draw();
		};

		this.update = function ( now ) {
			if ( now !== current ) {
				current = now;
				draw();
			}
		};
	};
}() );
