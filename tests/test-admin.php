<?php
/**
 * The plugin's menu and pages (WP_Scroll_Progress_Menu), the unsaved-changes
 * question (WP_Scroll_Progress_Unsaved) and the plugin's files and header.
 */

class Test_WP_Scroll_Progress_Admin extends WP_Scroll_Progress_TestCase {

	public function tear_down() {
		global $menu, $submenu, $_wp_submenu_nopriv, $_registered_pages;
		$menu               = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$submenu            = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$_wp_submenu_nopriv = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$_registered_pages  = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		set_current_screen( 'front' );
		parent::tear_down();
	}

	/**
	 * The plugin's menu items as WordPress keeps them.
	 *
	 * @return array [ page slug => menu title ] of the plugin's submenu.
	 */
	private function items() {
		global $submenu;
		WP_Scroll_Progress_Menu::menu();
		WP_Scroll_Progress_Roles_Page::menu();
		$items = isset( $submenu[ WP_Scroll_Progress_Menu::SLUG ] ) ? $submenu[ WP_Scroll_Progress_Menu::SLUG ] : array();
		return array_column( $items, 0, 2 );
	}

	public function test_an_administrator_sees_line_and_settings() {
		$this->log_in( 'administrator' );
		$this->assertSame( array( 'wp-scroll-progress' => 'Line', 'wp-scroll-progress-settings' => 'Settings' ), $this->items() );
	}

	public function test_a_role_with_access_sees_line_only() {
		update_option( WP_Scroll_Progress_Roles::OPTION, array( 'editor' ) );
		$this->log_in( 'editor' );
		$this->assertSame( array( 'wp-scroll-progress' => 'Line' ), $this->items() );
		$this->assertNotSame( '', $this->printed( array( 'WP_Scroll_Progress_Menu', 'render' ) ) );
	}

	public function test_a_role_without_access_sees_nothing() {
		$this->log_in( 'editor' );
		$this->assertSame( array(), $this->items() );
		$this->assertSame( '', $this->printed( array( 'WP_Scroll_Progress_Menu', 'render' ) ) );
	}

	public function test_the_menu_icon_repaints_with_the_admin_colors() {
		$icon = WP_Scroll_Progress_Menu::icon();
		$this->assertStringStartsWith( 'data:image/svg+xml;base64,', $icon );
		$svg = base64_decode( substr( $icon, strlen( 'data:image/svg+xml;base64,' ) ), true );
		$this->assertStringStartsWith( '<svg', $svg );
		$this->assertStringNotContainsString( '<style', $svg );
		$this->assertStringNotContainsString( 'class=', $svg );
	}

	public function test_scripts_only_on_the_plugin_pages() {
		set_current_screen( 'dashboard' );
		$this->assertFalse( WP_Scroll_Progress_Menu::is_plugin_screen() );
		WP_Scroll_Progress_Unsaved::enqueue();
		$this->assertFalse( wp_script_is( 'wp-scroll-progress-unsaved', 'enqueued' ) );

		set_current_screen( 'toplevel_page_wp-scroll-progress' );
		$this->assertTrue( WP_Scroll_Progress_Menu::is_plugin_screen() );
		WP_Scroll_Progress_Unsaved::enqueue();
		$this->assertTrue( wp_script_is( 'wp-scroll-progress-unsaved', 'enqueued' ) );
	}

	public function test_the_version_is_the_same_everywhere() {
		$header = get_file_data( WP_SCROLL_PROGRESS_FILE, array( 'version' => 'Version', 'domain' => 'Text Domain' ) );
		$this->assertSame( array( WP_SCROLL_PROGRESS_VERSION, 'wp-scroll-progress' ), array_values( $header ) );
		$this->assertMatchesRegularExpression( '/^\d+\.\d+\.\d+$/', WP_SCROLL_PROGRESS_VERSION );
	}

	public function test_every_php_file_is_closed_to_direct_requests() {
		$files = array_merge( glob( WP_SCROLL_PROGRESS_DIR . 'includes/*.php' ), glob( WP_SCROLL_PROGRESS_DIR . 'views/*.php' ), array( WP_SCROLL_PROGRESS_FILE ) );
		foreach ( $files as $file ) {
			$this->assertStringContainsString( "if ( ! defined( 'ABSPATH' ) ) {\n\texit;\n}", (string) file_get_contents( $file ), $file );
		}
		$this->assertStringContainsString( "if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {", (string) file_get_contents( WP_SCROLL_PROGRESS_DIR . 'uninstall.php' ) );
	}
}
