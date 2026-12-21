/**
 * WP Scroll Progress: ask before leaving a plugin page with unsaved changes.
 *
 * Watches the forms marked data-wp-scroll-progress-unsaved. A change marks
 * the page dirty; submitting the form clears it. Fields inside
 * data-wp-scroll-progress-ignore (e.g. preview controls) do not count.
 */
( function () {
	'use strict';

	var dirty = false;

	function markDirty( event ) {
		if ( event.target && event.target.closest && event.target.closest( '[data-wp-scroll-progress-ignore]' ) ) {
			return;
		}
		dirty = true;
	}

	function watch( form ) {
		form.addEventListener( 'input', markDirty );
		form.addEventListener( 'change', markDirty );
		form.addEventListener( 'submit', function () {
			dirty = false;
		} );
	}

	function warn( event ) {
		if ( ! dirty ) {
			return undefined;
		}
		// Browsers show their own text; returnValue must be set for the dialog.
		event.preventDefault();
		event.returnValue = '';
		return '';
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var forms = document.querySelectorAll( 'form[data-wp-scroll-progress-unsaved]' );
		if ( ! forms.length ) {
			return;
		}
		Array.prototype.forEach.call( forms, watch );
		window.addEventListener( 'beforeunload', warn );
	} );

	// Other scripts (e.g. a list changed by dragging) can mark changes too.
	window.wpScrollProgressUnsaved = {
		markDirty: function () {
			dirty = true;
		},
		clear: function () {
			dirty = false;
		}
	};
}() );
