/**
 * WP Scroll Progress: the Line page's form. The menu shows one group of
 * fields at a time. Sliders and their numbers move
 * together; rows with data-wpsp-when show only while another field has one
 * of the values; the marker tiles are drawn with the site's marker.js; the
 * list of points typed by hand can be added to, emptied and reordered (drag
 * by the handle, or the arrow buttons), its names numbered in order.
 */
( function ( $ ) {
	'use strict';

	var api = window.wpScrollProgress || {};
	var PREFIX = 'wp_scroll_progress_line';

	function changed( form ) {
		form.dispatchEvent( new Event( 'wpsp:changed' ) );
		if ( window.wpScrollProgressUnsaved ) {
			window.wpScrollProgressUnsaved.markDirty();
		}
	}

	// A field's value as the form would send it: the last one that counts.
	function valueOf( form, key ) {
		var value = '';
		form.querySelectorAll( '[name="' + PREFIX + '[' + key + ']"]' ).forEach( function ( input ) {
			if ( ( input.type !== 'checkbox' && input.type !== 'radio' ) || input.checked ) {
				value = input.value;
			}
		} );
		return value;
	}

	// Rows, blocks and buttons shown only while another field has one of their values
	// ("marker=drop|circle"); several rules, space apart, must all hold ("type=sections tooltips=1").
	// A button chosen but now hidden (Top, once the line has points): the first one shown instead.
	function showRows( form ) {
		form.querySelectorAll( '[data-wpsp-when]' ).forEach( function ( row ) {
			row.hidden = ! row.getAttribute( 'data-wpsp-when' ).split( ' ' ).every( function ( text ) {
				var rule = text.split( '=' );
				return rule[ 1 ].split( '|' ).indexOf( valueOf( form, rule[ 0 ] ) ) !== -1;
			} );
			var chosen = row.hidden && row.querySelector( ':scope > input[type="radio"]:checked' );
			if ( chosen ) {
				chosen.closest( '.wpsp-segments' ).querySelector( '.wpsp-segments__item:not([hidden]) input' ).checked = true;
				showRows( form );
			}
		} );
	}

	function syncNumbers( form ) {
		form.addEventListener( 'input', function ( event ) {
			var target = event.target;
			if ( target.hasAttribute( 'data-wpsp-range' ) ) {
				document.getElementById( target.getAttribute( 'data-wpsp-range' ) ).value = target.value;
			} else if ( target.type === 'number' ) {
				var range = form.querySelector( '[data-wpsp-range="' + target.id + '"]' );
				if ( range ) {
					range.value = target.value;
				}
			}
		} );
	}

	function drawMarkers( form ) {
		form.querySelectorAll( '[data-wpsp-marker]' ).forEach( function ( tile ) {
			var svg = api.marker ? api.marker( tile.getAttribute( 'data-wpsp-marker' ) ) : null;
			if ( svg ) {
				tile.appendChild( svg );
			}
		} );
	}

	// The menu: one group of fields shown at a time; the one chosen last
	// again after saving or coming back (kept in this browser).
	function Menu( form ) {
		var items = form.querySelectorAll( '.wpsp-menu__item' );
		var KEY = 'wpScrollProgressGroup';

		function show( group ) {
			var found = false;
			items.forEach( function ( item ) {
				found = found || ( ! item.hidden && item.getAttribute( 'data-group' ) === group );
			} );
			if ( ! found ) {
				return;
			}
			items.forEach( function ( item ) {
				item.setAttribute( 'aria-current', item.getAttribute( 'data-group' ) === group ? 'true' : 'false' );
			} );
			form.querySelectorAll( '.wpsp-section[data-group]' ).forEach( function ( section ) {
				section.hidden = section.getAttribute( 'data-group' ) !== group;
			} );
			try {
				window.localStorage.setItem( KEY, group );
			} catch ( e ) {}
		}

		items.forEach( function ( item ) {
			item.addEventListener( 'click', function () {
				show( item.getAttribute( 'data-group' ) );
			} );
		} );
		try {
			show( window.localStorage.getItem( KEY ) );
		} catch ( e ) {}
	}

	function Points( form ) {
		var list = form.querySelector( '.wpsp-points' );
		var add = form.querySelector( '.wpsp-points__add' );
		var template = document.getElementById( 'wpsp-point-template' );
		var max = parseInt( list.getAttribute( 'data-max' ), 10 ) || 30;

		function renumber() {
			Array.prototype.forEach.call( list.children, function ( row, i ) {
				row.querySelectorAll( '[data-wpsp-name]' ).forEach( function ( input ) {
					input.name = PREFIX + '[points][' + i + '][' + input.getAttribute( 'data-wpsp-name' ) + ']';
				} );
			} );
			add.disabled = list.children.length >= max;
		}

		function done() {
			renumber();
			changed( form );
		}

		add.addEventListener( 'click', function () {
			var row = template.content.firstElementChild.cloneNode( true );
			list.appendChild( row );
			done();
			row.querySelector( 'input' ).focus();
		} );

		list.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( 'button' );
			var row = button && button.closest( '.wpsp-point' );
			if ( ! row ) {
				return;
			}
			if ( button.classList.contains( 'wpsp-point__remove' ) ) {
				var next = row.nextElementSibling || row.previousElementSibling;
				row.remove();
				( next ? next.querySelector( 'input' ) : add ).focus();
			} else {
				var step = parseInt( button.getAttribute( 'data-wpsp-move' ), 10 );
				var other = step < 0 ? row.previousElementSibling : row.nextElementSibling;
				if ( ! other ) {
					return;
				}
				list.insertBefore( row, step < 0 ? other : other.nextElementSibling );
				button.focus();
			}
			done();
		} );

		if ( $ && $.fn.sortable ) {
			$( list ).sortable( { handle: '.wpsp-point__handle', axis: 'y', update: done } );
		}
		renumber();
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var form = document.getElementById( 'wpsp-line-form' );
		if ( ! form ) {
			return;
		}
		// The rows first: the menu does not open a group whose item is hidden (Points, for a plain line).
		showRows( form );
		Menu( form );
		syncNumbers( form );
		drawMarkers( form );
		form.addEventListener( 'change', function () {
			showRows( form );
		} );
		Points( form );
	} );
}( window.jQuery ) );
