<?php
/**
 * Small helpers for the plugin's files: asset versions, enqueueing the
 * plugin's own scripts and styles, and its views.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version string for a plugin asset: the plugin version plus the file's
 * modification time, so browsers fetch it again whenever it changes.
 *
 * @param string $path Path relative to the plugin folder.
 * @return string
 */
function wp_scroll_progress_asset_version( $path ) {
	$time = @filemtime( WP_SCROLL_PROGRESS_DIR . $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- a missing file just keeps the plain version.
	return $time ? WP_SCROLL_PROGRESS_VERSION . '.' . $time : WP_SCROLL_PROGRESS_VERSION;
}

/**
 * Enqueue assets/css/{name}.css as "wp-scroll-progress-{name}".
 *
 * @param string $name File name without ".css".
 * @return string The handle.
 */
function wp_scroll_progress_enqueue_style( $name ) {
	$handle = 'wp-scroll-progress-' . $name;
	$path   = 'assets/css/' . $name . '.css';
	wp_enqueue_style( $handle, WP_SCROLL_PROGRESS_URL . $path, array(), wp_scroll_progress_asset_version( $path ) );
	return $handle;
}

/**
 * Enqueue assets/js/{name}.js as "wp-scroll-progress-{name}", in the footer.
 *
 * @param string   $name File name without ".js".
 * @param string[] $deps Handles it needs first.
 * @return string The handle.
 */
function wp_scroll_progress_enqueue_script( $name, $deps = array() ) {
	$handle = 'wp-scroll-progress-' . $name;
	$path   = 'assets/js/' . $name . '.js';
	wp_enqueue_script( $handle, WP_SCROLL_PROGRESS_URL . $path, $deps, wp_scroll_progress_asset_version( $path ), true );
	return $handle;
}

/**
 * Print views/{name}.php with the given variables. Only the plugin's own
 * views: the name is a fixed word from the code, never from a request.
 *
 * @param string $name View name.
 * @param array  $args Variables for the view.
 */
function wp_scroll_progress_view( $name, $args = array() ) {
	$file = WP_SCROLL_PROGRESS_DIR . 'views/' . $name . '.php';
	if ( ! preg_match( '/^[a-z0-9-]+$/', $name ) || ! is_readable( $file ) ) {
		return;
	}
	( function ( $file, $args ) {
		extract( $args, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- the plugin's own variables.
		include $file;
	} )( $file, $args );
}
