<?php
/**
 * Access by role (WP_Scroll_Progress_Roles) and its page, Scroll Progress →
 * Settings (WP_Scroll_Progress_Roles_Page).
 */

class Test_WP_Scroll_Progress_Roles extends WP_Scroll_Progress_TestCase {

	public function test_administrators_always_have_access() {
		$this->log_in( 'administrator' );
		$this->assertTrue( current_user_can( WP_Scroll_Progress_Roles::ACCESS ) );
		$this->assertTrue( WP_Scroll_Progress_Roles::is_full( 'administrator' ) );
	}

	public function test_other_roles_only_when_given_it() {
		$this->log_in( 'editor' );
		$this->assertFalse( current_user_can( WP_Scroll_Progress_Roles::ACCESS ) );

		update_option( WP_Scroll_Progress_Roles::OPTION, array( 'editor' ) );
		$this->assertTrue( current_user_can( WP_Scroll_Progress_Roles::ACCESS ) );

		delete_option( WP_Scroll_Progress_Roles::OPTION );
		$this->assertFalse( current_user_can( WP_Scroll_Progress_Roles::ACCESS ) );
	}

	public function test_access_is_never_written_into_the_roles() {
		update_option( WP_Scroll_Progress_Roles::OPTION, array( 'editor' ) );
		$this->assertFalse( get_role( 'editor' )->has_cap( WP_Scroll_Progress_Roles::ACCESS ) );
		$this->assertFalse( get_role( 'administrator' )->has_cap( WP_Scroll_Progress_Roles::ACCESS ) );
	}

	public function test_only_known_roles_that_do_not_manage_the_site_are_kept() {
		$posted = array( 'editor', 'author', 'editor', 'administrator', 'no-such-role', array( 'x' ), '<b>' );
		$this->assertSame( array( 'editor', 'author' ), WP_Scroll_Progress_Roles::sanitize( $posted ) );
		$this->assertSame( array(), WP_Scroll_Progress_Roles::sanitize( 'editor' ) );
	}

	public function test_the_page_is_for_site_managers() {
		$this->log_in( 'editor' );
		update_option( WP_Scroll_Progress_Roles::OPTION, array( 'editor' ) );
		$this->assertSame( '', $this->printed( array( 'WP_Scroll_Progress_Roles_Page', 'render' ) ) );

		$this->log_in( 'administrator' );
		$html = $this->printed( array( 'WP_Scroll_Progress_Roles_Page', 'render' ) );
		$this->assertStringContainsString( 'action="options.php" data-wp-scroll-progress-unsaved', $html );
		$this->assertStringContainsString( "name='option_page' value='wp_scroll_progress_settings'", $html );
		$this->assertMatchesRegularExpression( '#name="wp_scroll_progress_roles\[\]" value="editor"\s+checked#', $html );
		// Administrators: shown on, never sent.
		$this->assertStringContainsString( 'id="wpsp-role-administrator" checked disabled', $html );
		$this->assertStringNotContainsString( 'value="administrator"', $html );
	}

	public function test_the_setting_is_saved_through_its_sanitizer() {
		WP_Scroll_Progress_Roles_Page::register();
		update_option( WP_Scroll_Progress_Roles::OPTION, array( 'author', 'administrator', 'nobody' ) );
		$this->assertSame( array( 'author' ), get_option( WP_Scroll_Progress_Roles::OPTION ) );
		// Not in the REST API.
		$this->assertFalse( get_registered_settings()[ WP_Scroll_Progress_Roles::OPTION ]['show_in_rest'] );
	}
}
