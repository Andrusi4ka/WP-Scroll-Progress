<?php
/**
 * uninstall.php: everything the plugin stored goes, other plugins' options
 * and the roles stay, nothing is left in the global scope.
 */

class Test_WP_Scroll_Progress_Uninstall extends WP_Scroll_Progress_TestCase {

	public function test_uninstall_removes_everything_and_leaves_nothing_global() {
		update_option( WP_Scroll_Progress_Roles::OPTION, array( 'editor' ) );
		update_option( WP_Scroll_Progress_Whats_New::OPTION_VERSION, '1.0.0' );
		update_option( WP_Scroll_Progress_Whats_New::OPTION_FROM, '0.9.0' );
		update_option( 'wp_scroll_progress_line', array( 'side' => 'left' ) );
		set_transient( 'wp_scroll_progress_test', 1, HOUR_IN_SECONDS );
		update_site_option( 'external_updates-wp-scroll-progress', 'x' );
		update_option( 'wp_scroll_progress_other_plugin', 'kept?' );
		update_option( 'wp_swiper_version', '3.13.1' );
		update_user_meta( self::factory()->user->create(), WP_Scroll_Progress_Whats_New::META_SEEN, '1.0.0' );
		$before = array_keys( $GLOBALS );

		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'wp-scroll-progress/wp-scroll-progress.php' );
		}
		include WP_SCROLL_PROGRESS_DIR . 'uninstall.php';

		foreach ( array( WP_Scroll_Progress_Roles::OPTION, WP_Scroll_Progress_Whats_New::OPTION_VERSION, WP_Scroll_Progress_Whats_New::OPTION_FROM, 'wp_scroll_progress_line', 'wp_scroll_progress_other_plugin' ) as $option ) {
			$this->assertFalse( get_option( $option ), $option );
		}
		$this->assertFalse( get_transient( 'wp_scroll_progress_test' ) );
		$this->assertFalse( get_site_option( 'external_updates-wp-scroll-progress' ) );
		$this->assertSame( array(), get_users( array( 'meta_key' => WP_Scroll_Progress_Whats_New::META_SEEN ) ) );
		// Not ours.
		$this->assertSame( '3.13.1', get_option( 'wp_swiper_version' ) );
		// The roles were never changed.
		$this->assertFalse( get_role( 'editor' )->has_cap( WP_Scroll_Progress_Roles::ACCESS ) );
		$this->assertSame( array(), array_diff( array_keys( $GLOBALS ), $before ) );
	}
}
