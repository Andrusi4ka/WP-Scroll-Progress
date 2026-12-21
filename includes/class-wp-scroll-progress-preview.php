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
