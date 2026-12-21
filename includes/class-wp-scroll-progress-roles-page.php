<?php
/**
 * Scroll Progress → Settings: the roles with access to the plugin. Site
 * managers only; saved by WordPress's options.php (its nonce and capability).
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Roles_Page {

	const PAGE  = 'wp-scroll-progress-settings';
	const GROUP = 'wp_scroll_progress_settings';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function register() {
		register_setting(
			self::GROUP,
			WP_Scroll_Progress_Roles::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'WP_Scroll_Progress_Roles', 'sanitize' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);
	}

	public static function menu() {
		add_submenu_page(
			WP_Scroll_Progress_Menu::SLUG,
			__( 'WP Scroll Progress settings', 'wp-scroll-progress' ),
			__( 'Settings', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Roles::MANAGE,
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	public static function render() {
		if ( ! current_user_can( WP_Scroll_Progress_Roles::MANAGE ) ) {
			return;
		}
		wp_scroll_progress_view(
			'settings-page',
			array(
				'roles'   => wp_roles()->roles,
				'allowed' => WP_Scroll_Progress_Roles::allowed(),
			)
		);
	}
}
