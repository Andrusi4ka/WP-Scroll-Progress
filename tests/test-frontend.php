<?php
/**
 * The line on the site (WP_Scroll_Progress_Frontend): its files where it
 * shows, in order, and its settings for the script, safe in a <script>.
 */

class Test_WP_Scroll_Progress_Frontend extends WP_Scroll_Progress_TestCase {

	public function tear_down() {
		foreach ( WP_Scroll_Progress_Frontend::SCRIPTS as $name ) {
			wp_dequeue_script( 'wp-scroll-progress-' . $name );
			wp_deregister_script( 'wp-scroll-progress-' . $name );
		}
		wp_dequeue_style( 'wp-scroll-progress-frontend' );
		remove_all_filters( 'wp_scroll_progress_shows' );
		parent::tear_down();
	}

	public function test_its_files_on_the_site_in_order() {
		WP_Scroll_Progress_Frontend::enqueue();
		$this->assertTrue( wp_style_is( 'wp-scroll-progress-frontend', 'enqueued' ) );
		$before = array();
		foreach ( WP_Scroll_Progress_Frontend::SCRIPTS as $name ) {
			$handle = 'wp-scroll-progress-' . $name;
			$this->assertTrue( wp_script_is( $handle, 'enqueued' ), $handle );
			$this->assertSame( $before, wp_scripts()->registered[ $handle ]->deps, $handle );
			$this->assertFileExists( WP_SCROLL_PROGRESS_DIR . 'assets/js/' . $name . '.js' );
			$before = array( $handle );
		}
		$inline = implode( '', wp_scripts()->get_data( 'wp-scroll-progress-points', 'before' ) );
		$this->assertStringStartsWith( 'window.wpScrollProgressConfig = {', $inline );
	}

	public function test_not_when_switched_off_or_filtered_out() {
		update_option( WP_Scroll_Progress_Settings::OPTION, array( 'enabled' => '0' ) );
		WP_Scroll_Progress_Frontend::enqueue();
		$this->assertFalse( wp_script_is( 'wp-scroll-progress-frontend', 'enqueued' ) );

		delete_option( WP_Scroll_Progress_Settings::OPTION );
		add_filter( 'wp_scroll_progress_shows', '__return_false' );
		WP_Scroll_Progress_Frontend::enqueue();
		$this->assertFalse( wp_script_is( 'wp-scroll-progress-frontend', 'enqueued' ) );
	}

	public function test_not_in_feeds() {
		$this->go_to( get_feed_link() );
		$this->assertFalse( WP_Scroll_Progress_Frontend::shows( WP_Scroll_Progress_Settings::get() ) );
	}

	public function test_the_settings_for_the_script_cannot_close_the_tag() {
		$settings           = WP_Scroll_Progress_Settings::defaults();
		$settings['points'] = array( array( 'label' => '</script><script>alert("x")</script> & \'', 'target' => '#a' ) );
		$json               = WP_Scroll_Progress_Frontend::config_json( $settings );
		$this->assertStringNotContainsString( '<', $json );
		$this->assertStringNotContainsString( '&', $json );
		$this->assertStringNotContainsString( "'", $json );
		$config = json_decode( $json, true );
		$this->assertSame( $settings['points'], $config['points'] );
		$this->assertArrayNotHasKey( 'enabled', $config );
		$this->assertSame( array( 'nav', 'open', 'close', 'list' ), array_keys( $config['text'] ) );
	}

	public function test_the_browser_fixture_is_closed_to_other_addresses() {
		$fixture = (string) file_get_contents( WP_SCROLL_PROGRESS_DIR . 'tests/browser/fixture.php' );
		$this->assertStringContainsString( "0 !== strpos( \$wpsp_remote, '127.' )", $fixture );
		$this->assertMatchesRegularExpression( '#^/tests\s+export-ignore#m', (string) file_get_contents( WP_SCROLL_PROGRESS_DIR . '.gitattributes' ) );
	}

	public function test_only_on_single_posts_of_the_chosen_types() {
		$page     = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$post     = self::factory()->post->create();
		$settings = array_merge( WP_Scroll_Progress_Settings::defaults(), array( 'show_on' => 'singular', 'post_types' => array( 'page' ) ) );

		$this->go_to( get_permalink( $page ) );
		$this->assertTrue( WP_Scroll_Progress_Frontend::shows( $settings ) );
		$this->go_to( get_permalink( $post ) );
		$this->assertFalse( WP_Scroll_Progress_Frontend::shows( $settings ) );
		$this->go_to( home_url( '/' ) );
		$this->assertFalse( WP_Scroll_Progress_Frontend::shows( $settings ), 'the blog home is not a single post' );

		$settings['post_types'] = array();
		$this->go_to( get_permalink( $page ) );
		$this->assertFalse( WP_Scroll_Progress_Frontend::shows( $settings ), 'no types chosen: nowhere' );
	}

	public function test_never_on_an_excluded_page_and_everywhere_else() {
		$page     = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$settings = array_merge( WP_Scroll_Progress_Settings::defaults(), array( 'exclude' => array( $page ) ) );
		$this->go_to( get_permalink( $page ) );
		$this->assertFalse( WP_Scroll_Progress_Frontend::shows( $settings ) );
		$this->go_to( home_url( '/' ) );
		$this->assertTrue( WP_Scroll_Progress_Frontend::shows( $settings ) );
	}

	public function test_the_script_gets_no_where_settings() {
		$config = json_decode( WP_Scroll_Progress_Frontend::config_json( WP_Scroll_Progress_Settings::defaults() ), true );
		foreach ( array( 'show_on', 'post_types', 'exclude' ) as $key ) {
			$this->assertArrayNotHasKey( $key, $config );
		}
	}
}
