/**
 * WP Scroll Progress: the points of the page. Found in the page (its
 * headings, or its sections) and typed by hand in the settings (an anchor on
 * the page, or a link elsewhere). Each point: { el, label, href, link }:
 * `el` is the element on the page (none for a link), `link` true for a link.
 */
( function () {
	'use strict';

	var api = window.wpScrollProgress = window.wpScrollProgress || {};
	var SKIP = 'header, footer, nav, aside, [aria-hidden="true"], .wpsp';
	var used = {};

	// Where the points are looked for: the area's selector, else <main>, else the page.
	function area( config ) {
		var found = null;
		if ( config.area ) {
			try {
				found = document.querySelector( config.area );
			} catch ( e ) {
				found = null;
			}
		}
		return found || document.querySelector( 'main' ) || document.body;
	}

	function isShown( el ) {
		return !! ( el.offsetWidth || el.offsetHeight || el.getClientRects().length ) && ! el.closest( SKIP );
	}

	function cleanText( text ) {
		text = ( text || '' ).replace( /\s+/g, ' ' ).trim();
		return text.length > 60 ? text.slice( 0, 57 ).trim() + '…' : text;
	}

	// A section's name: its data-scroll-progress, aria-label, or its first heading.
	function labelOf( el ) {
		var heading = el.querySelector( 'h1, h2, h3, h4' );
		return cleanText( el.getAttribute( 'data-scroll-progress' ) || el.getAttribute( 'aria-label' ) || ( heading ? heading.textContent : el.textContent ) );
	}

	// "Our prices" → "wpsp-our-prices", unique on the page.
	function makeId( label ) {
		var base = 'wpsp-' + ( label.toLowerCase().replace( /[^a-z0-9а-яіїєґ]+/gi, '-' ).replace( /^-+|-+$/g, '' ).slice( 0, 40 ) || 'section' );
		var id = base;
		var n = 2;
		while ( document.getElementById( id ) || used[ id ] ) {
			id = base + '-' + n++;
		}
		used[ id ] = true;
		return id;
	}

	// The element's id, given one when it has none (so the point can link to it).
	function anchorOf( el, label ) {
		if ( ! el.id ) {
			el.id = makeId( label );
		}
		return '#' + el.id;
	}

	function selectorFor( config ) {
		if ( config.source === 'sections' ) {
			return 'section[id], [data-scroll-progress]';
		}
		return { h2: 'h2', h3: 'h3', h2h3: 'h2, h3' }[ config.heading ] || 'h2';
	}

	function found( config ) {
		if ( config.source === 'none' ) {
			return [];
		}
		var list = Array.prototype.slice.call( area( config ).querySelectorAll( selectorFor( config ) ) );
		return list.filter( isShown ).map( function ( el ) {
			var label = config.source === 'sections' ? labelOf( el ) : cleanText( el.textContent );
			return label ? { el: el, label: label, href: anchorOf( el, label ), link: false } : null;
		} ).filter( Boolean );
	}

	// Only anchors and http(s) or site links: never "javascript:" and the like.
	function safeHref( target ) {
		return /^#[A-Za-z][\w:.-]*$/.test( target ) || /^(https?:\/\/|\/(?!\/))/i.test( target ) ? target : '';
	}

	function typed( config ) {
		return ( config.points || [] ).map( function ( point ) {
			var href = safeHref( String( point.target || '' ) );
			var label = cleanText( String( point.label || '' ) );
			if ( ! href || ! label ) {
				return null;
			}
			if ( href.charAt( 0 ) !== '#' ) {
				return { el: null, label: label, href: href, link: true };
			}
			var el = document.getElementById( href.slice( 1 ) );
			return el ? { el: el, label: label, href: href, link: false } : null;
		} ).filter( Boolean );
	}

	function top( el ) {
		return el.getBoundingClientRect().top + window.pageYOffset;
	}

	// The page's points in the page's order (one per element), then the links.
	function merge( auto, manual ) {
		var onPage = manual.filter( function ( p ) {
			return ! p.link;
		} );
		var links = manual.filter( function ( p ) {
			return p.link;
		} );
		var all = onPage.concat( auto.filter( function ( p ) {
			return ! onPage.some( function ( m ) {
				return m.el === p.el;
			} );
		} ) );
		all.sort( function ( a, b ) {
			return top( a.el ) - top( b.el );
		} );
		return all.concat( links );
	}

	api.findPoints = function ( config ) {
		var manual = typed( config );
		return merge( config.manual === 'replace' && manual.length ? [] : found( config ), manual );
	};

	api.top = top;
}() );
