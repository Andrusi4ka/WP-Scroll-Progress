<?php
/**
 * The line on the site's pages: its script and style, and its settings for
 * the script. The script finds the points on the page itself and shows the
 * line only when there are at least two (assets/js/frontend.js).
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Frontend {

	// In the order they run: each one needs the ones before it.
	const SCRIPTS = array( 'points', 'marker', 'line', 'bar', 'frontend' );

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	/**
	 * Whether the line goes on this page.
	 *
	 * @param array $settings WP_Scroll_Progress_Settings::get().
	 * @return bool
	 */
	public static function shows( $settings ) {
		$shows = ! empty( $settings['enabled'] ) && ! is_admin() && ! is_feed() && ! is_embed() && self::on_this_page( $settings );
		/**
		 * Filters whether the scroll progress line goes on the current page.
		 *
		 * @param bool  $shows    By the settings.
		 * @param array $settings The line's settings.
		 */
		return (bool) apply_filters( 'wp_scroll_progress_shows', $shows, $settings );
	}

	/**
	 * Whether the settings' "where" lets the line on the current page: every
	 * page, or only single posts of the chosen types; never an excluded ID.
	 *
	 * @param array $settings WP_Scroll_Progress_Settings::get().
	 * @return bool
	 */
	private static function on_this_page( $settings ) {
		$exclude = isset( $settings['exclude'] ) ? (array) $settings['exclude'] : array();
		$id      = (int) get_queried_object_id();
		if ( $id && is_singular() && in_array( $id, $exclude, true ) ) {
			return false;
		}
		if ( isset( $settings['show_on'] ) && 'singular' === $settings['show_on'] ) {
			$types = isset( $settings['post_types'] ) ? (array) $settings['post_types'] : array();
			return ! empty( $types ) && is_singular( $types );
		}
		return true;
	}

	public static function enqueue() {
		$settings = WP_Scroll_Progress_Settings::get();
		if ( ! self::shows( $settings ) ) {
			return;
		}
		wp_scroll_progress_enqueue_style( 'frontend' );
		$before = array();
		foreach ( self::SCRIPTS as $name ) {
			$before = array( wp_scroll_progress_enqueue_script( $name, $before ) );
		}
		wp_add_inline_script( 'wp-scroll-progress-points', 'window.wpScrollProgressConfig = ' . self::config_json( $settings ) . ';', 'before' );
	}

	/**
	 * The settings the script needs, and its texts, as JSON for a <script>.
	 *
	 * @param array $settings WP_Scroll_Progress_Settings::get().
	 * @return string
	 */
	public static function config_json( $settings ) {
		// The page decides these on the server; the script needs none of them.
		unset( $settings['enabled'], $settings['show_on'], $settings['post_types'], $settings['exclude'] );
		$settings['text'] = array(
			'nav'   => __( 'Sections of the page', 'wp-scroll-progress' ),
			'open'  => __( 'All sections', 'wp-scroll-progress' ),
			'close' => __( 'Close', 'wp-scroll-progress' ),
			'list'  => __( 'Sections', 'wp-scroll-progress' ),
		);
		// No "</script>" or "&" from a text can close the tag.
		return (string) wp_json_encode( $settings, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE );
	}
}
