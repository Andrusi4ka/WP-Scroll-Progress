<?php
/**
 * "What's new" after an update (WP_Scroll_Progress_Whats_New) and the
 * changelog it reads (WP_Scroll_Progress_Changelog).
 */

class Test_WP_Scroll_Progress_Whats_New extends WP_Scroll_Progress_TestCase {

	const README = "=== X ===\n\n== Changelog ==\n\n= 1.2.0 =\n* Third.\n* An item\n  on two lines.\n\n= 1.1.0 =\n* Second.\n\n= 1.0.0 =\n* First.\n\n== Other ==\n* Not a change.\n";

	public function tear_down() {
		delete_option( WP_Scroll_Progress_Whats_New::OPTION_VERSION );
		delete_option( WP_Scroll_Progress_Whats_New::OPTION_FROM );
		parent::tear_down();
	}

	public function test_the_changelog_is_read_by_version() {
		$this->assertSame(
			array(
				'1.2.0' => array( 'Third.', 'An item on two lines.' ),
				'1.1.0' => array( 'Second.' ),
				'1.0.0' => array( 'First.' ),
			),
			WP_Scroll_Progress_Changelog::parse( self::README )
		);
		$this->assertSame( array(), WP_Scroll_Progress_Changelog::parse( "=== X ===\n" ) );
	}

	public function test_the_versions_since_the_one_seen() {
		$log = WP_Scroll_Progress_Changelog::parse( self::README );
		$this->assertSame( array( '1.2.0', '1.1.0' ), array_keys( WP_Scroll_Progress_Changelog::between( $log, '1.0.0', '1.2.0' ) ) );
		$this->assertSame( array( '1.1.0' ), array_keys( WP_Scroll_Progress_Changelog::between( $log, '', '1.1.0' ) ) );
		$this->assertSame( array(), WP_Scroll_Progress_Changelog::between( $log, '1.2.0', '1.2.0' ) );
	}

	public function test_the_plugin_readme_has_the_current_version() {
		$log = WP_Scroll_Progress_Changelog::read();
		$this->assertArrayHasKey( WP_SCROLL_PROGRESS_VERSION, $log );
		$this->assertSame( WP_SCROLL_PROGRESS_VERSION, (string) array_key_first( $log ) );
		$readme = get_file_data( WP_SCROLL_PROGRESS_DIR . 'readme.txt', array( 'stable' => 'Stable tag' ) );
		$this->assertSame( WP_SCROLL_PROGRESS_VERSION, $readme['stable'] );
	}

	public function test_nothing_after_a_first_install() {
		$this->log_in( 'administrator' );
		WP_Scroll_Progress_Whats_New::track_version();
		$this->assertSame( WP_SCROLL_PROGRESS_VERSION, get_option( WP_Scroll_Progress_Whats_New::OPTION_FROM ) );
		$this->assertSame( array(), WP_Scroll_Progress_Whats_New::entries() );
	}

	public function test_after_an_update_once_for_each_user_with_access() {
		update_option( WP_Scroll_Progress_Whats_New::OPTION_VERSION, '0.9.0' );
		WP_Scroll_Progress_Whats_New::track_version();
		$this->assertSame( '0.9.0', get_option( WP_Scroll_Progress_Whats_New::OPTION_FROM ) );

		$this->log_in( 'administrator' );
		$this->assertArrayHasKey( WP_SCROLL_PROGRESS_VERSION, WP_Scroll_Progress_Whats_New::entries() );
		WP_Scroll_Progress_Whats_New::mark_seen();
		$this->assertSame( array(), WP_Scroll_Progress_Whats_New::entries() );

		// Without access: nothing.
		$this->log_in( 'editor' );
		$this->assertSame( array(), WP_Scroll_Progress_Whats_New::entries() );
	}

	public function test_the_window_escapes_its_text() {
		$html = $this->printed(
			function () {
				wp_scroll_progress_view( 'whats-new-modal', array( 'entries' => array( '1.0.0' => array( '<script>x</script>' ) ) ) );
			}
		);
		$this->assertStringContainsString( '&lt;script&gt;x&lt;/script&gt;', $html );
		$this->assertStringContainsString( 'href="https://github.com/Andrusi4ka/WP-Scroll-Progress/releases"', $html );
	}

	public function test_a_view_is_only_one_of_the_plugin() {
		$this->assertSame( '', $this->printed( function () {
			wp_scroll_progress_view( '../uninstall' );
		} ) );
		$this->assertSame( '', $this->printed( function () {
			wp_scroll_progress_view( 'no-such-view' );
		} ) );
	}
}
