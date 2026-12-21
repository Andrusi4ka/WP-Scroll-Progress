<?php
/**
 * Updates from GitHub (Plugin Update Checker): a new release (tag "vX.Y.Z"
 * with the wp-scroll-progress.zip built by .github/workflows/release.yml)
 * shows up under Plugins like any other update. The checker also adds
 * "View details" and "Check for updates" to the plugin's row.
 *
 * The site reads the release's update.json (.github/update-json.php), a plain
 * file: GitHub's API allows 60 requests an hour from one server, too few for
 * many sites with many plugins on it.
 *
 * Not for a git working copy (a ".git" folder in the plugin folder): an
 * update replaces the whole folder and would wipe the work in progress.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Updates {

	const SLUG = 'wp-scroll-progress';

	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'start' ) );
	}

	public static function start() {
		$library = WP_SCROLL_PROGRESS_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';
		// Only where WordPress looks for updates: the admin and its cron.
		if ( ( ! is_admin() && ! wp_doing_cron() ) || ! file_exists( $library ) || self::is_working_copy() ) {
			return;
		}
		require_once $library;

		$checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker( WP_SCROLL_PROGRESS_REPOSITORY . 'releases/latest/download/update.json', WP_SCROLL_PROGRESS_FILE, self::SLUG );
		// A file takes no questions: nothing about the site (its versions, its language) goes with the request.
		$checker->addQueryArgFilter( '__return_empty_array' );
	}

	/**
	 * @return bool Whether the plugin folder is a git working copy.
	 */
	public static function is_working_copy() {
		/**
		 * Filters whether the plugin folder counts as a git working copy.
		 *
		 * @param bool $working_copy True when the folder holds ".git".
		 */
		return (bool) apply_filters( 'wp_scroll_progress_is_working_copy', file_exists( WP_SCROLL_PROGRESS_DIR . '.git' ) );
	}
}
