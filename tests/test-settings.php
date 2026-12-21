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

	public function test_post_types_only_public_ones_that_exist() {
		register_post_type( 'wpsp_hidden', array( 'public' => false ) );
		$this->assertSame( array( 'page', 'post' ), WP_Scroll_Progress_Sanitize::types( array( 'page', 'post', 'page', 'wpsp_hidden', 'nope', array( 'x' ), '' ) ) );
		$this->assertSame( array(), WP_Scroll_Progress_Sanitize::types( 'page' ) );
		unregister_post_type( 'wpsp_hidden' );
	}

	public function test_ids_from_a_list_or_text() {
		$this->assertSame( array( 12, 40, 7 ), WP_Scroll_Progress_Sanitize::ids( ' 12, 40 7,,12 ' ) );
		$this->assertSame( array( 3 ), WP_Scroll_Progress_Sanitize::ids( array( '3', -1, 0, '2a', 1.5, array( 4 ) ) ) );
		$this->assertSame( array(), WP_Scroll_Progress_Sanitize::ids( null ) );
		$this->assertCount( 200, WP_Scroll_Progress_Sanitize::ids( range( 1, 300 ) ) );
	}
}
