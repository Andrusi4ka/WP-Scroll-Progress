<?php
/**
 * "Leave without saving?" on the plugin's own pages: a form opts in with the
 * data-wp-scroll-progress-unsaved attribute (assets/js/unsaved.js).
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Unsaved {

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function enqueue() {
		if ( WP_Scroll_Progress_Menu::is_plugin_screen() ) {
			wp_scroll_progress_enqueue_script( 'unsaved' );
		}
	}
}
