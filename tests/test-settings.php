<?php
/**
 * The line's settings (WP_Scroll_Progress_Settings) and their cleaning
 * (WP_Scroll_Progress_Sanitize).
 */

class Test_WP_Scroll_Progress_Settings extends WP_Scroll_Progress_TestCase {

	public function test_nothing_saved_gives_the_defaults() {
		$settings = WP_Scroll_Progress_Settings::get();
		$this->assertSame( WP_Scroll_Progress_Settings::defaults(), $settings );
		$this->assertTrue( $settings['enabled'] );
		$this->assertSame( array( 'headings', 'h2', 'proportional', 'left', 'plumb', 1100 ), array( $settings['source'], $settings['heading'], $settings['placement'], $settings['side'], $settings['marker'], $settings['min_width'] ) );
	}

	public function test_every_default_is_allowed_by_its_own_field() {
		foreach ( WP_Scroll_Progress_Settings::fields() as $name => $field ) {
			$this->assertSame( $field['default'], WP_Scroll_Progress_Sanitize::value( $field['default'], $field ), $name );
		}
	}

	public function test_saved_values_are_cleaned_again_and_unknown_keys_dropped() {
		update_option( WP_Scroll_Progress_Settings::OPTION, array( 'side' => 'right', 'offset' => '999', 'marker' => 'skull', 'evil' => '<script>' ) );
		$settings = WP_Scroll_Progress_Settings::get();
		$this->assertSame( 'right', $settings['side'] );
		$this->assertSame( 200, $settings['offset'] );
		$this->assertSame( 'plumb', $settings['marker'] );
		$this->assertArrayNotHasKey( 'evil', $settings );

		update_option( WP_Scroll_Progress_Settings::OPTION, 'not an array' );
		$this->assertSame( WP_Scroll_Progress_Settings::defaults(), WP_Scroll_Progress_Settings::get() );
	}

	public function test_bools_ints_and_choices() {
		$fields = WP_Scroll_Progress_Settings::fields();
		$this->assertFalse( WP_Scroll_Progress_Sanitize::value( '0', $fields['bar'] ) );
		$this->assertTrue( WP_Scroll_Progress_Sanitize::value( '1', $fields['bar'] ) );
		$this->assertTrue( WP_Scroll_Progress_Sanitize::value( array( 1 ), $fields['bar'] ), 'an array: the default' );
		$this->assertSame( 0, WP_Scroll_Progress_Sanitize::value( '-5', $fields['swing'] ) );
		$this->assertSame( 13, WP_Scroll_Progress_Sanitize::value( '12.6', $fields['point_size'] ) );
		$this->assertSame( 8, WP_Scroll_Progress_Sanitize::value( '8px', $fields['point_size'] ) );
		$this->assertSame( 'even', WP_Scroll_Progress_Sanitize::value( 'even', $fields['placement'] ) );
		$this->assertSame( 'proportional', WP_Scroll_Progress_Sanitize::value( 'EVEN', $fields['placement'] ) );
	}

	public function test_colors_only_as_css_takes_them() {
		foreach ( array( '#fff', '#FCC93A', '#fcc93a80', 'rgb(1, 2, 3)', 'rgba(0,0,0,.5)', 'rgba(10, 20, 30, 1)' ) as $good ) {
			$this->assertSame( strtolower( $good ), WP_Scroll_Progress_Sanitize::color( $good, 'x' ), $good );
		}
		foreach ( array( 'red;}body{display:none', 'url(x)', '#ggg', 'rgba(0,0,0,2)', 'expression(1)', '', array( '#fff' ) ) as $bad ) {
			$this->assertSame( 'x', WP_Scroll_Progress_Sanitize::color( $bad, 'x' ) );
		}
	}

	public function test_the_area_is_a_selector_and_nothing_else() {
		$this->assertSame( '.site-main article', WP_Scroll_Progress_Sanitize::selector( "  .site-main \n article " ) );
		$this->assertSame( '#content > [data-x="1"]', WP_Scroll_Progress_Sanitize::selector( '#content > [data-x="1"]' ) );
		foreach ( array( '</script><script>alert(1)</script>', 'main { color: red }', 'main; x', str_repeat( 'a', 201 ), array( 'main' ) ) as $bad ) {
			$this->assertSame( '', WP_Scroll_Progress_Sanitize::selector( $bad ) );
		}
	}

	public function test_points_typed_by_hand() {
		$posted = array(
			array( 'label' => ' <b>Prices</b> ', 'target' => '#prices' ),
			array( 'label' => 'Contact', 'target' => '/contact/' ),
			array( 'label' => 'Shop', 'target' => 'https://example.com/shop?a=1&b=2' ),
			array( 'label' => 'Bad', 'target' => 'javascript:alert(1)' ),
			array( 'label' => 'Also bad', 'target' => '//evil.example' ),
			array( 'label' => 'No anchor', 'target' => '#1st' ),
			array( 'label' => '', 'target' => '#empty' ),
			array( 'label' => 'No target' ),
			'not a point',
		);
		$this->assertSame(
			array(
				array( 'label' => 'Prices', 'target' => '#prices' ),
				array( 'label' => 'Contact', 'target' => '/contact/' ),
				array( 'label' => 'Shop', 'target' => 'https://example.com/shop?a=1&b=2' ),
			),
			WP_Scroll_Progress_Sanitize::points( $posted )
		);
	}

	public function test_at_most_so_many_points_and_so_long_names() {
		$many = array_fill( 0, 50, array( 'label' => str_repeat( 'й', 100 ), 'target' => '#a' ) );
		$clean = WP_Scroll_Progress_Sanitize::points( $many );
		$this->assertCount( WP_Scroll_Progress_Settings::MAX_POINTS, $clean );
		$this->assertSame( 80, mb_strlen( $clean[0]['label'] ) );
	}

	public function test_the_pages_saved_as_ids_and_nothing_else_of_where() {
		$clean = WP_Scroll_Progress_Sanitize::settings( array( 'pages' => array( '', '12', 'x', '40' ), 'show_on' => 'singular', 'exclude' => '3' ) );
		$this->assertSame( array( 12, 40 ), $clean['pages'] );
		$this->assertArrayNotHasKey( 'show_on', $clean );
		$this->assertArrayNotHasKey( 'exclude', $clean );
		$this->assertSame( array(), WP_Scroll_Progress_Settings::defaults()['pages'] );
	}
	public function test_the_type_with_points_unless_chosen() {
		$this->assertSame( 'sections', WP_Scroll_Progress_Settings::defaults()['type'] );
		foreach ( array( 'sections', 'plain' ) as $type ) {
			$this->assertSame( $type, WP_Scroll_Progress_Sanitize::settings( array( 'type' => $type ) )['type'] );
		}
		$this->assertSame( 'sections', WP_Scroll_Progress_Sanitize::settings( array( 'type' => 'top' ) )['type'] );
		// Saved before there was a type: the line with points, as it was.
		$this->assertSame( 'sections', WP_Scroll_Progress_Sanitize::settings( array( 'side' => 'right' ) )['type'] );
	}

	public function test_only_the_plain_line_goes_across_the_top() {
		$this->assertSame( 'top', WP_Scroll_Progress_Sanitize::settings( array( 'type' => 'plain', 'side' => 'top' ) )['side'] );
		$this->assertSame( 'left', WP_Scroll_Progress_Sanitize::settings( array( 'type' => 'sections', 'side' => 'top' ) )['side'] );
		$this->assertSame( 'left', WP_Scroll_Progress_Sanitize::settings( array( 'side' => 'top' ) )['side'] );
		$this->assertSame( 'right', WP_Scroll_Progress_Sanitize::settings( array( 'type' => 'plain', 'side' => 'right' ) )['side'] );
	}

	public function test_the_ends_fade_only_when_asked() {
		$this->assertFalse( WP_Scroll_Progress_Settings::defaults()['fade'] );
		$this->assertTrue( WP_Scroll_Progress_Sanitize::settings( array( 'fade' => '1' ) )['fade'] );
		$this->assertFalse( WP_Scroll_Progress_Sanitize::settings( array( 'fade' => '0' ) )['fade'] );
		$config = json_decode( WP_Scroll_Progress_Frontend::config_json( WP_Scroll_Progress_Sanitize::settings( array( 'fade' => '1' ) ) ), true );
		$this->assertTrue( $config['fade'] );
	}

	public function test_sizes_and_boxes_by_default_look_as_before() {
		$d = WP_Scroll_Progress_Settings::defaults();
		$this->assertSame( array( 24, 13, '#1d2327', '#ffffff', 0, 4 ), array( $d['marker_size'], $d['text_size'], $d['tip_bg'], $d['tip_text'], $d['tip_border'], $d['tip_radius'] ) );
		$this->assertSame( array( 15, 0, 12, true ), array( $d['bar_size'], $d['bar_border'], $d['bar_radius'], $d['bar_shadow'] ) );
		$clean = WP_Scroll_Progress_Sanitize::settings( array( 'marker_size' => 500, 'tip_border' => -3, 'tip_bg' => 'rgba(0, 0, 0, 0)', 'bar_border_color' => 'red;}' ) );
		$this->assertSame( 48, $clean['marker_size'] );
		$this->assertSame( 0, $clean['tip_border'] );
		$this->assertSame( 'rgba(0, 0, 0, 0)', $clean['tip_bg'] );
		$this->assertSame( $d['bar_border_color'], $clean['bar_border_color'] );
	}

	public function test_ids_from_a_list_or_text() {
		$this->assertSame( array( 12, 40, 7 ), WP_Scroll_Progress_Sanitize::ids( ' 12, 40 7,,12 ' ) );
		$this->assertSame( array( 3 ), WP_Scroll_Progress_Sanitize::ids( array( '3', -1, 0, '2a', 1.5, array( 4 ) ) ) );
		$this->assertSame( array(), WP_Scroll_Progress_Sanitize::ids( null ) );
		$this->assertCount( 200, WP_Scroll_Progress_Sanitize::ids( range( 1, 300 ) ) );
	}
}
