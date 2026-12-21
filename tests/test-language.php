<?php
/**
 * The plugin's own language (WP_Scroll_Progress_Language): English or
 * Ukrainian whatever WordPress's language, and a Ukrainian translation of
 * every text.
 */

require_once ABSPATH . WPINC . '/pomo/po.php';

class Test_WP_Scroll_Progress_Language extends WP_Scroll_Progress_TestCase {

	public function tear_down() {
		delete_option( WP_Scroll_Progress_Language::OPTION );
		unload_textdomain( 'wp-scroll-progress' );
		parent::tear_down();
	}

	public function test_only_english_or_ukrainian() {
		$this->assertSame( 'en', WP_Scroll_Progress_Language::current() );
		$this->assertSame( 'uk', WP_Scroll_Progress_Language::sanitize( 'uk' ) );
		foreach ( array( 'de', 'UK', '', array( 'uk' ), null ) as $bad ) {
			$this->assertSame( 'en', WP_Scroll_Progress_Language::sanitize( $bad ) );
		}
		update_option( WP_Scroll_Progress_Language::OPTION, 'xx' );
		$this->assertSame( 'en', WP_Scroll_Progress_Language::current() );
	}

	public function test_saved_with_the_roles_by_site_managers() {
		WP_Scroll_Progress_Language::register();
		$registered = get_registered_settings();
		$this->assertSame( WP_Scroll_Progress_Roles_Page::GROUP, $registered[ WP_Scroll_Progress_Language::OPTION ]['group'] );
		update_option( WP_Scroll_Progress_Language::OPTION, '<b>uk' );
		$this->assertSame( 'en', get_option( WP_Scroll_Progress_Language::OPTION ) );
	}

	public function test_ukrainian_whatever_the_language_of_wordpress() {
		$this->assertSame( 'Line', __( 'Line', 'wp-scroll-progress' ) );
		update_option( WP_Scroll_Progress_Language::OPTION, 'uk' );
		WP_Scroll_Progress_Language::load();
		$this->assertSame( 'Лінія', __( 'Line', 'wp-scroll-progress' ) );
		$this->assertSame( 'Усі розділи', json_decode( WP_Scroll_Progress_Frontend::config_json( WP_Scroll_Progress_Settings::defaults() ), true )['text']['open'], 'the texts on the site too' );
		$this->assertSame( 'Default', __( 'Default' ), 'WordPress\'s own texts stay as they are' );
	}

	public function test_english_never_takes_another_translation() {
		$this->assertSame( '', WP_Scroll_Progress_Language::mofile( WP_LANG_DIR . '/plugins/wp-scroll-progress-uk.mo', 'wp-scroll-progress' ) );
		$this->assertSame( '/x/default-uk.mo', WP_Scroll_Progress_Language::mofile( '/x/default-uk.mo', 'default' ) );
		update_option( WP_Scroll_Progress_Language::OPTION, 'uk' );
		$this->assertSame( WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress-uk.mo', WP_Scroll_Progress_Language::mofile( '/elsewhere.mo', 'wp-scroll-progress' ) );
	}

	public function test_every_text_has_its_ukrainian() {
		$pot = new PO();
		$po  = new PO();
		$this->assertTrue( $pot->import_from_file( WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress.pot' ) );
		$this->assertTrue( $po->import_from_file( WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress-uk.po' ) );
		foreach ( $pot->entries as $key => $entry ) {
			$this->assertArrayHasKey( $key, $po->entries, $entry->singular );
			$this->assertNotSame( '', (string) $po->entries[ $key ]->translations[0], $entry->singular );
			$this->assertSame( substr_count( $entry->singular, '%s' ), substr_count( $po->entries[ $key ]->translations[0], '%s' ), $entry->singular );
		}
		$this->assertFileExists( WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress-uk.mo' );
		$this->assertGreaterThanOrEqual( filemtime( WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress-uk.po' ), filemtime( WP_SCROLL_PROGRESS_DIR . 'languages/wp-scroll-progress-uk.mo' ), '.mo made from the latest .po' );
	}

	public function test_the_choice_on_the_settings_page() {
		$this->log_in( 'administrator' );
		update_option( WP_Scroll_Progress_Language::OPTION, 'uk' );
		$html = $this->printed( array( 'WP_Scroll_Progress_Roles_Page', 'render' ) );
		$this->assertStringContainsString( 'name="wp_scroll_progress_language"', $html );
		$this->assertMatchesRegularExpression( '#value="uk" lang="uk"\s+selected#', $html );
		$this->assertStringContainsString( '>English<', $html );
	}
}
