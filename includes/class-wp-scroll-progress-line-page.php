<?php
/**
 * Scroll Progress → Line: the line's settings with a live preview. Saved by
 * WordPress's options.php (its nonce) for the roles with access to the
 * plugin, cleaned by WP_Scroll_Progress_Sanitize::settings().
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Line_Page {

	const GROUP = 'wp_scroll_progress_line';
	const HOOK  = 'toplevel_page_wp-scroll-progress';

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		// options.php asks for manage_options unless told otherwise.
		add_filter( 'option_page_capability_' . self::GROUP, array( __CLASS__, 'capability' ) );
	}

	public static function register() {
		register_setting(
			self::GROUP,
			WP_Scroll_Progress_Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'WP_Scroll_Progress_Sanitize', 'settings' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * The menu's groups, in order: name => [ title, dashicon, shown only while
	 * (as data-wpsp-when; '': always) ]. Each one's fields: views/line-{name}.php.
	 *
	 * @return array
	 */
	public static function groups() {
		return array(
			'general' => array( __( 'General', 'wp-scroll-progress' ), 'dashicons-admin-generic', '' ),
			'line'    => array( __( 'Line', 'wp-scroll-progress' ), 'dashicons-admin-appearance', '' ),
			// Only the line with points has points.
			'points'  => array( __( 'Points', 'wp-scroll-progress' ), 'dashicons-marker', 'type=sections' ),
			'marker'  => array( __( 'Marker', 'wp-scroll-progress' ), 'dashicons-location', '' ),
			'phones'  => array( __( 'Phones', 'wp-scroll-progress' ), 'dashicons-smartphone', '' ),
		);
	}

	/**
	 * @return string Who may save the Line page.
	 */
	public static function capability() {
		return WP_Scroll_Progress_Roles::ACCESS;
	}

	/**
	 * @param string $hook The admin page.
	 */
	public static function enqueue( $hook ) {
		if ( self::HOOK !== $hook ) {
			return;
		}
		WP_Scroll_Progress_Color_Picker::enqueue();
		wp_scroll_progress_enqueue_style( 'line-page' );
		// marker.js draws the marker tiles, as the site draws the marker.
		$marker = wp_scroll_progress_enqueue_script( 'marker' );
		wp_scroll_progress_enqueue_script( 'line-page', array( 'jquery', 'jquery-ui-sortable', $marker ) );
		wp_scroll_progress_enqueue_script( 'pages-field' );
		$preview = wp_scroll_progress_enqueue_script( 'preview' );
		wp_localize_script(
			$preview,
			'wpScrollProgressPreview',
			array(
				'url'   => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( WP_Scroll_Progress_Preview::ACTION ),
				'error' => __( 'The preview could not be loaded.', 'wp-scroll-progress' ),
			)
		);
	}

	public static function render() {
		if ( ! current_user_can( WP_Scroll_Progress_Roles::ACCESS ) ) {
			return;
		}
		wp_scroll_progress_view( 'line-page', array( 'settings' => WP_Scroll_Progress_Settings::get() ) );
	}
}
