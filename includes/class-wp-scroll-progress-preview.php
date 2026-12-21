<?php
/**
 * The Line page's live preview: a sample page with the line as the posted
 * (not yet saved) settings would make it. AJAX, for the roles with access;
 * the settings are cleaned as for saving, and the page is shown in a
 * sandboxed iframe (assets/js/preview.js).
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Preview {

	const ACTION = 'wp_scroll_progress_preview';

	// Each device's screen in the preview, px: as Relevant Slider's.
	const SIZES = array(
		'desktop' => array( 1280, 721 ),
		'tablet'  => array( 820, 1101 ),
		'mobile'  => array( 390, 844 ),
	);

	/**
	 * The devices drawn around the page (Relevant Slider's drawings): each
	 * one's size and its screen's box and corner radius, in the drawing's
	 * units (its viewBox). Each screen has its SIZES' proportions.
	 */
	const DEVICES = array(
		'desktop' => array(
			'src'    => 'assets/images/preview/desktop.svg',
			'width'  => 1000.2,
			'height' => 793.1,
			'screen' => array( 22.89, 23.39, 954.91, 537.91 ),
			'radius' => 0,
		),
		'tablet'  => array(
			'src'    => 'assets/images/preview/tablet.svg',
			'width'  => 1379.63,
			'height' => 1789.88,
			'screen' => array( 78.02, 84.23, 1214.8, 1631.04 ),
			'radius' => 17.15,
		),
		'mobile'  => array(
			'src'    => 'assets/images/preview/phone.svg',
			'width'  => 213.04,
			'height' => 429.61,
			'screen' => array( 12.01, 10.13, 188.99, 409.35 ),
			'radius' => 24.05,
		),
	);

	/**
	 * The device buttons: name, title, dashicon.
	 *
	 * @return array device => [ name, title, icon ].
	 */
	public static function devices() {
		return array(
			'desktop' => array( __( 'Desktop', 'wp-scroll-progress' ), __( 'Desktop (1280 px)', 'wp-scroll-progress' ), 'dashicons-desktop' ),
			'tablet'  => array( __( 'Tablet', 'wp-scroll-progress' ), __( 'Tablet (820 px)', 'wp-scroll-progress' ), 'dashicons-tablet' ),
			'mobile'  => array( __( 'Phone', 'wp-scroll-progress' ), __( 'Phone (390 px)', 'wp-scroll-progress' ), 'dashicons-smartphone' ),
		);
	}

	/**
	 * DEVICES for the script: without the drawings' files.
	 *
	 * @return array
	 */
	public static function frames() {
		$frames = array();
		foreach ( self::DEVICES as $device => $drawing ) {
			unset( $drawing['src'] );
			$frames[ $device ] = $drawing;
		}
		return $frames;
	}

	public static function init() {
		add_action( 'wp_ajax_' . self::ACTION, array( __CLASS__, 'ajax' ) );
	}

	public static function ajax() {
		check_ajax_referer( self::ACTION, 'preview_nonce' );
		if ( ! current_user_can( WP_Scroll_Progress_Roles::ACCESS ) ) {
			wp_send_json_error( null, 403 );
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned by WP_Scroll_Progress_Sanitize::settings().
		$posted = isset( $_POST[ WP_Scroll_Progress_Settings::OPTION ] ) ? wp_unslash( $_POST[ WP_Scroll_Progress_Settings::OPTION ] ) : array();
		wp_send_json_success( array( 'html' => self::page( WP_Scroll_Progress_Sanitize::settings( $posted ) ) ) );
	}

	/**
	 * The sample page with the line.
	 *
	 * @param array $settings Clean settings.
	 * @return string A whole HTML document.
	 */
	public static function page( $settings ) {
		// The sample page has its own <main>: the site's area would not be on it.
		$settings['area'] = '';
		$scripts          = array();
		foreach ( array_merge( WP_Scroll_Progress_Frontend::SCRIPTS, array( 'preview-frame' ) ) as $name ) {
			$path      = 'assets/js/' . $name . '.js';
			$scripts[] = WP_SCROLL_PROGRESS_URL . $path . '?ver=' . wp_scroll_progress_asset_version( $path );
		}
		ob_start();
		wp_scroll_progress_view(
			'preview-page',
			array(
				'style'   => WP_SCROLL_PROGRESS_URL . 'assets/css/frontend.css?ver=' . wp_scroll_progress_asset_version( 'assets/css/frontend.css' ),
				'scripts' => $scripts,
				'config'  => WP_Scroll_Progress_Frontend::config_json( $settings ),
				'show'    => ! empty( $settings['enabled'] ),
			)
		);
		return (string) ob_get_clean();
	}
}
