<?php
/**
 * "What's new" window after an update: the changelog of the versions since
 * the one a user last saw. It opens by itself on the plugin's pages; the
 * Dashboard gets a notice that opens it. Once per user with access, never
 * after a first install.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Whats_New {

	// The version the site ran last (an update shows when it changes).
	const OPTION_VERSION = 'wp_scroll_progress_version';
	// The version updated from: the changes after it are new.
	const OPTION_FROM = 'wp_scroll_progress_updated_from';
	// Per user: the version whose changes they have seen.
	const META_SEEN = 'wp_scroll_progress_seen_version';
	const AJAX      = 'wp_scroll_progress_whats_new_seen';

	/** @var array Versions to show (entries()), per user ID, once worked out. */
	private static $entries = array();

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'track_version' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
		add_action( 'admin_footer', array( __CLASS__, 'modal' ) );
		add_action( 'wp_ajax_' . self::AJAX, array( __CLASS__, 'ajax_seen' ) );
	}

	/**
	 * Remember a new version and the one before it. A first install has
	 * nothing new to show.
	 */
	public static function track_version() {
		$stored = get_option( self::OPTION_VERSION );
		if ( WP_SCROLL_PROGRESS_VERSION === $stored ) {
			return;
		}
		$from = false === $stored ? WP_SCROLL_PROGRESS_VERSION : (string) $stored;
		update_option( self::OPTION_VERSION, WP_SCROLL_PROGRESS_VERSION );
		update_option( self::OPTION_FROM, $from );
		self::$entries = array();
	}

	/**
	 * @return array version => items, for the current user.
	 */
	public static function entries() {
		$user = get_current_user_id();
		if ( ! isset( self::$entries[ $user ] ) ) {
			self::$entries[ $user ] = self::work_out();
		}
		return self::$entries[ $user ];
	}

	/**
	 * @return array See entries().
	 */
	private static function work_out() {
		if ( ! current_user_can( WP_Scroll_Progress_Roles::ACCESS ) ) {
			return array();
		}
		$seen = (string) get_user_meta( get_current_user_id(), self::META_SEEN, true );
		$from = '' !== $seen ? $seen : (string) get_option( self::OPTION_FROM, WP_SCROLL_PROGRESS_VERSION );
		if ( version_compare( $from, WP_SCROLL_PROGRESS_VERSION, '>=' ) ) {
			return array();
		}
		return WP_Scroll_Progress_Changelog::between( WP_Scroll_Progress_Changelog::read(), $from, WP_SCROLL_PROGRESS_VERSION );
	}

	/**
	 * @return string 'plugin' (opens by itself), 'dashboard' (notice) or ''.
	 */
	private static function place() {
		if ( WP_Scroll_Progress_Menu::is_plugin_screen() ) {
			return 'plugin';
		}
		$screen = get_current_screen();
		return $screen && 'dashboard' === $screen->id ? 'dashboard' : '';
	}

	public static function enqueue() {
		if ( ! self::place() || ! self::entries() ) {
			return;
		}
		wp_scroll_progress_enqueue_style( 'whats-new' );
		$handle = wp_scroll_progress_enqueue_script( 'whats-new' );
		wp_localize_script(
			$handle,
			'wpScrollProgressWhatsNew',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'action'   => self::AJAX,
				'nonce'    => wp_create_nonce( self::AJAX ),
				'autoOpen' => 'plugin' === self::place(),
			)
		);
	}

	public static function notice() {
		if ( 'dashboard' === self::place() && self::entries() ) {
			wp_scroll_progress_view( 'whats-new-notice' );
		}
	}

	public static function modal() {
		if ( self::place() && self::entries() ) {
			wp_scroll_progress_view( 'whats-new-modal', array( 'entries' => self::entries() ) );
		}
	}

	/**
	 * Seen: not again for this user until the next version.
	 */
	public static function mark_seen() {
		update_user_meta( get_current_user_id(), self::META_SEEN, WP_SCROLL_PROGRESS_VERSION );
		unset( self::$entries[ get_current_user_id() ] );
	}

	public static function ajax_seen() {
		check_ajax_referer( self::AJAX );
		if ( ! current_user_can( WP_Scroll_Progress_Roles::ACCESS ) ) {
			wp_send_json_error( null, 403 );
		}
		self::mark_seen();
		wp_send_json_success();
	}
}
