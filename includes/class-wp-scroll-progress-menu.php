<?php
/**
 * The plugin's menu in the admin: "Scroll Progress", its first page "Line"
 * (how the line looks and its points), for the roles with access. Settings
 * (the roles) is added under it by WP_Scroll_Progress_Roles_Page.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Menu {

	const SLUG = 'wp-scroll-progress';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function menu() {
		add_menu_page(
			__( 'WP Scroll Progress', 'wp-scroll-progress' ),
			__( 'Scroll Progress', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Roles::ACCESS,
			self::SLUG,
			array( __CLASS__, 'render' ),
			self::icon(),
			61
		);
		// The first item under the menu: "Line", not the menu's own name again.
		add_submenu_page(
			self::SLUG,
			__( 'WP Scroll Progress', 'wp-scroll-progress' ),
			__( 'Line', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Roles::ACCESS,
			self::SLUG,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * The menu icon as a data URI (not a file URL), so WordPress repaints it
	 * in the admin color scheme like the dashicons.
	 *
	 * @return string
	 */
	public static function icon() {
		$svg = (string) file_get_contents( WP_SCROLL_PROGRESS_DIR . 'assets/images/menu-icon.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local plugin file.
		return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- an image, not code.
	}

	/**
	 * Whether the current admin screen is one of the plugin's pages.
	 *
	 * @return bool
	 */
	public static function is_plugin_screen() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		return $screen && false !== strpos( (string) $screen->id, self::SLUG );
	}

	/**
	 * @param string $hook The admin page.
	 */
	public static function enqueue( $hook ) {
		if ( false !== strpos( (string) $hook, self::SLUG ) ) {
			wp_scroll_progress_enqueue_style( 'admin' );
		}
	}

	public static function render() {
		if ( ! current_user_can( WP_Scroll_Progress_Roles::ACCESS ) ) {
			return;
		}
		wp_scroll_progress_view( 'line-page' );
	}
}
