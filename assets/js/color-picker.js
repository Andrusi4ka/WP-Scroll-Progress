/**
 * WP Scroll Progress: the color fields (WP_Scroll_Progress_Fields::color()).
 *
 * A field is a swatch button over a hidden input holding "#rrggbb" or
 * "rgba(r,g,b,a)". The first click opens Pickr with opacity, the theme's
 * palette, an eyedropper (where the browser has one), Default and Cancel.
 * Every change fires input/change on the hidden input, so the preview and
 * the unsaved-changes check see it.
 */
( function () {
	'use strict';

	var config = window.wpScrollProgressColors || {};
	var i18n = config.i18n || {};
	var palette = config.swatches || [];
	var DROPPER = '<svg viewBox="314 314 380 380" aria-hidden="true" focusable="false" fill="currentColor"><rect x="480.78" y="406.64" width="177.31" height="63.87" rx="31.93" ry="31.93" transform="translate(476.9 -274.19) rotate(45)"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="20" d="M621.5,373.23c7.35-7.35,19.25-7.35,26.6,0"/><path d="M653.93,354.08c13.82,13.82,13.82,36.32,0,50.15l-194.31,194.31c-8.98,8.98-22.19,12.47-34.48,9.11l-11.21-3.06-57.7,57.7c-2.72,2.72-7.13,2.72-9.84,0-3.08-3.08-3.08-8.1,0-11.17l57.04-57.04-3.06-11.21c-3.37-12.29.13-25.5,9.11-34.48l194.31-194.31c13.82-13.82,36.32-13.82,50.15,0M668.07,339.94h0c-21.66-21.66-56.77-21.66-78.43,0l-194.31,194.31c-14.6,14.6-19.35,35.31-14.26,53.9l-48.82,48.82c-10.9,10.9-10.9,28.56,0,39.46h0c10.53,10.53,27.6,10.53,38.13,0l49.48-49.48c18.59,5.08,39.3.34,53.9-14.26l194.31-194.31c21.66-21.66,21.66-56.77,0-78.43h0Z"/></svg>';

	function hex2( value ) {
		return ( '0' + Math.max( 0, Math.min( 255, Math.round( value ) ) ).toString( 16 ) ).slice( -2 );
	}

	// "#rrggbb" when opaque, else "rgba(r,g,b,a)".
	function format( r, g, b, alpha ) {
		alpha = Math.round( alpha * 100 ) / 100;
		if ( alpha >= 1 ) {
			return '#' + hex2( r ) + hex2( g ) + hex2( b );
		}
		return 'rgba(' + [ r, g, b ].map( Math.round ).join( ',' ) + ',' + alpha + ')';
	}

	function fromPickr( color ) {
		var c = color.toRGBA();
		return format( c[ 0 ], c[ 1 ], c[ 2 ], c[ 3 ] );
	}

	function valueInput( field ) {
		return field.querySelector( '.wpsp-color__value' );
	}

	function paint( field ) {
		field.querySelector( '.wpsp-color__chip' ).style.boxShadow = 'inset 0 0 0 60px ' + valueInput( field ).value;
	}

	function setValue( field, value ) {
		var input = valueInput( field );
		if ( input.value === value ) {
			return;
		}
		input.value = value;
		paint( field );
		input.dispatchEvent( new Event( 'input', { bubbles: true } ) );
		input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
	}

	function nameSwatches( app ) {
		app.querySelectorAll( '.pcr-swatches > button' ).forEach( function ( button, index ) {
			if ( palette[ index ] ) {
				button.title = palette[ index ].name;
				button.setAttribute( 'aria-label', palette[ index ].name );
			}
		} );
	}

	function addDefault( field, pickr, app ) {
		var button = document.createElement( 'input' );
		button.type = 'button';
		button.className = 'pcr-clear wpsp-pcr__default';
		button.value = i18n.default || 'Default';
		button.setAttribute( 'aria-label', i18n.defaultLabel || '' );
		button.addEventListener( 'click', function () {
			pickr.setColor( field.dataset.default, true );
			setValue( field, field.dataset.default );
		} );
		app.querySelector( '.pcr-interaction' ).appendChild( button );
	}

	// The picked color, with the opacity the field has now.
	function useDropped( field, pickr, picked ) {
		var rgb = /^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec( picked ) || /^rgba?\((\d+),\s*(\d+),\s*(\d+)/.exec( picked );
		if ( ! rgb ) {
			return;
		}
		var base = '#' === picked.charAt( 0 ) ? 16 : 10;
		var alpha = pickr.getColor() ? pickr.getColor().toRGBA()[ 3 ] : 1;
		var value = format( parseInt( rgb[ 1 ], base ), parseInt( rgb[ 2 ], base ), parseInt( rgb[ 3 ], base ), alpha );
		pickr.setColor( value, true );
		setValue( field, value );
	}

	function addDropper( field, pickr, app ) {
		if ( ! window.EyeDropper ) {
			return;
		}
		var button = document.createElement( 'button' );
		var gap = document.createElement( 'span' );
		button.type = 'button';
		button.className = 'wpsp-pcr__dropper';
		button.title = i18n.eyedropper || '';
		button.setAttribute( 'aria-label', i18n.eyedropper || '' );
		// The plugin's own fixed icon, parsed as SVG (no innerHTML).
		button.appendChild( document.importNode( new DOMParser().parseFromString( DROPPER.replace( '<svg ', '<svg xmlns="http://www.w3.org/2000/svg" ' ), 'image/svg+xml' ).documentElement, true ) );
		gap.className = 'wpsp-pcr__break';
		button.addEventListener( 'click', function () {
			new window.EyeDropper().open().then( function ( result ) {
				useDropped( field, pickr, String( result && result.sRGBHex || '' ) );
			} ).catch( function () {} );
		} );
		app.querySelector( '.pcr-result' ).after( button, gap );
	}

	function bind( field, pickr, swatch ) {
		var opened = '';
		pickr.on( 'init', function ( instance ) {
			var app = instance.getRoot().app;
			nameSwatches( app );
			addDropper( field, instance, app );
			addDefault( field, instance, app );
			instance.show();
		} );
		// Pickr's events: show( color, instance ), cancel( instance ).
		pickr.on( 'show', function () {
			closeOthers( field );
			opened = valueInput( field ).value;
			pickr.setColor( opened, true );
			swatch.setAttribute( 'aria-expanded', 'true' );
		} );
		pickr.on( 'hide', function () {
			swatch.setAttribute( 'aria-expanded', 'false' );
		} );
		pickr.on( 'change', function ( color ) {
			if ( color ) {
				setValue( field, fromPickr( color ) );
			}
		} );
		pickr.on( 'swatchselect', function ( color ) {
			setValue( field, fromPickr( color ) );
		} );
		// Cancel: back to the color the field had when the picker opened.
		pickr.on( 'cancel', function () {
			pickr.setColor( opened, true );
			setValue( field, opened );
			pickr.hide();
		} );
	}

	// One picker open at a time.
	function closeOthers( field ) {
		document.querySelectorAll( '.wpsp-color' ).forEach( function ( other ) {
			if ( other !== field && other.wpspPickr && other.wpspPickr.isOpen() ) {
				other.wpspPickr.hide();
			}
		} );
	}

	function create( field ) {
		var swatch = field.querySelector( '.wpsp-color__swatch' );
		var pickr = window.Pickr.create( {
			el: swatch,
			useAsButton: true,
			theme: 'classic',
			appClass: 'wpsp-pcr',
			position: 'bottom-start',
			default: valueInput( field ).value,
			defaultRepresentation: 'HEXA',
			swatches: palette.map( function ( entry ) {
				return entry.color;
			} ),
			i18n: Object.assign( {}, i18n, { 'btn:toggle': swatch.getAttribute( 'aria-label' ) } ),
			components: {
				preview: false,
				opacity: true,
				hue: true,
				interaction: { hex: true, rgba: true, hsla: true, input: true, cancel: true }
			}
		} );
		field.wpspPickr = pickr;
		bind( field, pickr, swatch );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '.wpsp-color' ).forEach( paint );
	} );

	// Pickr is created on the first click (many fields, most never opened).
	document.addEventListener( 'click', function ( event ) {
		var swatch = event.target.closest( '.wpsp-color__swatch' );
		var field = swatch && swatch.closest( '.wpsp-color' );
		if ( field && ! field.wpspPickr && window.Pickr ) {
			create( field );
		}
	} );
}() );
