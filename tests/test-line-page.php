<?php
/**
 * Scroll Progress → Line (WP_Scroll_Progress_Line_Page): saved by the roles
 * with access, its form and fields (WP_Scroll_Progress_Fields), its files,
 * and the color picker's palette (WP_Scroll_Progress_Palette).
 */

class Test_WP_Scroll_Progress_Line_Page extends WP_Scroll_Progress_TestCase {

	public function tear_down() {
		foreach ( array( 'pickr', 'color-picker', 'marker', 'line-page', 'pages-field', 'preview' ) as $name ) {
			wp_dequeue_script( 'wp-scroll-progress-' . $name );
			wp_deregister_script( 'wp-scroll-progress-' . $name );
		}
		parent::tear_down();
	}

	public function test_saved_through_options_php_cleaned() {
		WP_Scroll_Progress_Line_Page::register();
		$registered = get_registered_settings();
		$this->assertSame( WP_Scroll_Progress_Line_Page::GROUP, $registered[ WP_Scroll_Progress_Settings::OPTION ]['group'] );
		$this->assertFalse( $registered[ WP_Scroll_Progress_Settings::OPTION ]['show_in_rest'] );

		update_option( WP_Scroll_Progress_Settings::OPTION, array( 'side' => 'right', 'offset' => '5000', 'evil' => 'x' ) );
		$saved = get_option( WP_Scroll_Progress_Settings::OPTION );
		$this->assertSame( 'right', $saved['side'] );
		$this->assertSame( 200, $saved['offset'] );
		$this->assertArrayNotHasKey( 'evil', $saved );
	}

	public function test_roles_with_access_may_save_it() {
		$this->assertSame( WP_Scroll_Progress_Roles::ACCESS, apply_filters( 'option_page_capability_' . WP_Scroll_Progress_Line_Page::GROUP, 'manage_options' ) );
		update_option( WP_Scroll_Progress_Roles::OPTION, array( 'editor' ) );
		$this->log_in( 'editor' );
		$this->assertTrue( current_user_can( apply_filters( 'option_page_capability_' . WP_Scroll_Progress_Line_Page::GROUP, 'manage_options' ) ) );
	}

	public function test_the_form_with_every_field() {
		$this->log_in( 'administrator' );
		update_option( WP_Scroll_Progress_Settings::OPTION, array( 'points' => array( array( 'label' => 'A <b>', 'target' => '#a' ), array( 'label' => 'B', 'target' => '/b/' ) ) ) );
		$html = $this->printed( array( 'WP_Scroll_Progress_Line_Page', 'render' ) );
		$this->assertStringContainsString( 'action="options.php"', $html );
		$this->assertStringContainsString( 'data-wp-scroll-progress-unsaved', $html );
		$this->assertStringContainsString( "name='option_page' value='" . WP_Scroll_Progress_Line_Page::GROUP . "'", $html );
		$this->assertStringContainsString( 'name="_wpnonce"', $html );
		foreach ( array_keys( WP_Scroll_Progress_Settings::fields() ) as $key ) {
			$this->assertStringContainsString( 'name="wp_scroll_progress_line[' . $key . ']', $html, $key );
		}
		$this->assertStringContainsString( 'name="wp_scroll_progress_line[points][1][target]" value="/b/"', $html );
		$this->assertStringContainsString( 'value="A"', $html, 'the name was cleaned when saved' );
		$this->assertStringContainsString( 'class="wpsp-preview__frame" sandbox="allow-scripts"', $html );
	}

	public function test_nothing_without_access() {
		$this->log_in( 'editor' );
		$this->assertSame( '', $this->printed( array( 'WP_Scroll_Progress_Line_Page', 'render' ) ) );
	}

	public function test_its_files_only_on_its_page() {
		WP_Scroll_Progress_Line_Page::enqueue( 'index.php' );
		$this->assertFalse( wp_script_is( 'wp-scroll-progress-line-page', 'enqueued' ) );

		WP_Scroll_Progress_Line_Page::enqueue( WP_Scroll_Progress_Line_Page::HOOK );
		foreach ( array( 'pickr', 'color-picker', 'marker', 'line-page', 'pages-field', 'preview' ) as $name ) {
			$this->assertTrue( wp_script_is( 'wp-scroll-progress-' . $name, 'enqueued' ), $name );
		}
		$this->assertContains( 'jquery-ui-sortable', wp_scripts()->registered['wp-scroll-progress-line-page']->deps );
		$data = (string) wp_scripts()->get_data( 'wp-scroll-progress-preview', 'data' );
		$this->assertStringContainsString( wp_create_nonce( WP_Scroll_Progress_Preview::ACTION ), $data );
		$this->assertFileExists( WP_SCROLL_PROGRESS_DIR . 'vendor/pickr/pickr.min.js' );
		$this->assertFileExists( WP_SCROLL_PROGRESS_DIR . 'vendor/pickr/LICENSE' );
	}

	public function test_a_switch_sends_off_too() {
		$html = WP_Scroll_Progress_Fields::toggle( 'bar', false, 'Bar' );
		$this->assertMatchesRegularExpression( '#<input type="hidden" name="wp_scroll_progress_line\[bar\]" value="0">.*<input type="checkbox"[^>]+value="1">#', $html );
		$this->assertStringNotContainsString( 'checked', $html );
	}

	public function test_a_number_keeps_to_its_field() {
		$html = WP_Scroll_Progress_Fields::number( 'offset', 32, 'px' );
		$this->assertSame( 2, substr_count( $html, 'min="0" max="200"' ) );
		$this->assertStringContainsString( 'name="wp_scroll_progress_line[offset]" value="32"', $html );
		$this->assertSame( 1, substr_count( $html, 'name=' ), 'only the number is sent' );
	}

	public function test_the_pages_none_ticked_is_sent_too() {
		$parent = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Parent <b>' ) );
		$child  = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Child', 'post_parent' => $parent ) );
		$draft  = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Later', 'post_status' => 'draft' ) );
		self::factory()->post->create( array( 'post_type' => 'post', 'post_title' => 'A post' ) );

		$all = WP_Scroll_Progress_Pages_Field::render( array() );
		$this->assertStringContainsString( '<input type="hidden" name="wp_scroll_progress_line[pages][]" value="">', $all );
		$this->assertMatchesRegularExpression( '#class="wpsp-pages__all"[^>]*checked#', $all );
		$this->assertStringContainsString( 'Parent &lt;b&gt;', $all );
		$this->assertStringContainsString( 'Later — Draft', $all );
		$this->assertStringNotContainsString( 'A post', $all );
		$this->assertSame( 3, substr_count( $all, 'name="wp_scroll_progress_line[pages][]" value="' ) - 1 );

		$some = WP_Scroll_Progress_Pages_Field::render( array( $child ) );
		$this->assertMatchesRegularExpression( '#value="' . $child . '"[^>]*checked#', $some );
		$this->assertDoesNotMatchRegularExpression( '#class="wpsp-pages__all"[^>]*checked#', $some );
		$this->assertDoesNotMatchRegularExpression( '#value="' . $draft . '"[^>]*checked#', $some );

		$depth = wp_list_pluck( WP_Scroll_Progress_Pages_Field::pages(), 'depth', 'id' );
		$this->assertSame( 0, $depth[ $parent ] );
		$this->assertSame( 1, $depth[ $child ] );
	}

	public function test_the_menu_one_group_shown_at_a_time() {
		$this->log_in( 'administrator' );
		$html   = $this->printed( array( 'WP_Scroll_Progress_Line_Page', 'render' ) );
		$groups = array_keys( WP_Scroll_Progress_Line_Page::groups() );
		$this->assertSame( array( 'general', 'line', 'points', 'marker', 'phones' ), $groups );
		foreach ( $groups as $index => $group ) {
			$this->assertStringContainsString( 'data-group="' . $group . '"', $html );
			$this->assertMatchesRegularExpression( '#<fieldset[^>]+id="wpsp-group-' . $group . '"' . ( $index ? '[^>]* hidden' : '(?![^>]* hidden)' ) . '#', $html, $group );
		}
		$this->assertSame( 1, substr_count( $html, 'aria-current="true"' ) );
		// Points: in the menu for the line with points only (assets/js/line-page.js hides it).
		$this->assertMatchesRegularExpression( '#<button[^>]+data-group="points"[^>]+data-wpsp-when="type=sections"#', $html );
		$this->assertDoesNotMatchRegularExpression( '#<button[^>]+data-group="line"[^>]+data-wpsp-when#', $html );
	}

	public function test_the_preview_three_devices() {
		$this->log_in( 'administrator' );
		$html = $this->printed( array( 'WP_Scroll_Progress_Line_Page', 'render' ) );
		foreach ( WP_Scroll_Progress_Preview::DEVICES as $device => $frame ) {
			$this->assertStringContainsString( 'data-device="' . $device . '"', $html );
			$this->assertFileExists( WP_SCROLL_PROGRESS_DIR . $frame['src'] );
		}
		$this->assertSame( array_keys( WP_Scroll_Progress_Preview::SIZES ), array_keys( WP_Scroll_Progress_Preview::DEVICES ) );
		$this->assertSame( 1, substr_count( $html, 'aria-pressed="true"' ) );
		foreach ( WP_Scroll_Progress_Preview::frames() as $frame ) {
			$this->assertArrayNotHasKey( 'src', $frame );
		}
	}
	public function test_a_color_knows_its_default() {
		$html = WP_Scroll_Progress_Fields::color( 'accent', '#123456', 'Accent' );
		$this->assertStringContainsString( 'data-default="#d9a40c"', $html );
		$this->assertStringContainsString( 'value="#123456"', $html );
		$this->assertStringContainsString( 'aria-label="Accent: choose a color"', $html );
	}

	public function test_the_palette_each_color_once() {
		$colors = wp_list_pluck( WP_Scroll_Progress_Palette::colors(), 'color' );
		$this->assertSame( $colors, array_values( array_unique( $colors ) ) );
		foreach ( array( '#000000', '#ffffff' ) as $basic ) {
			$this->assertContains( $basic, $colors );
		}
		$this->assertSame( '#aabbcc', WP_Scroll_Progress_Palette::hex( '#ABC' ) );
		$this->assertSame( '#112233', WP_Scroll_Progress_Palette::hex( array( 'idle' => '#112233' ) ) );
		$this->assertSame( '', WP_Scroll_Progress_Palette::hex( 'red' ) );
	}

	public function test_woodmart_colors_first_when_it_is_the_theme() {
		add_filter( 'template', array( $this, 'woodmart' ) );
		update_option( WP_Scroll_Progress_Palette::WOODMART_OPTION, array( 'primary-color' => array( 'idle' => '#83B735' ) ) );
		$colors = WP_Scroll_Progress_Palette::colors();
		remove_filter( 'template', array( $this, 'woodmart' ) );
		$this->assertSame( '#83b735', $colors[0]['color'] );
		$this->assertSame( 'Primary color', $colors[0]['name'] );
	}

	public function test_the_browser_tests_login_works_from_the_command_line_only() {
		$helper = (string) file_get_contents( WP_SCROLL_PROGRESS_DIR . 'tests/browser/wp.php' );
		$this->assertMatchesRegularExpression( "#^if \( 'cli' !== PHP_SAPI#m", $helper );
		$this->assertLessThan( strpos( $helper, 'require $argv[1]' ), strpos( $helper, "'cli' !== PHP_SAPI" ) );
	}

	public function woodmart() {
		return 'woodmart';
	}
}
