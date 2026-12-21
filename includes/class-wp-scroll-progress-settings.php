<?php
/**
 * The line's settings: one option for the whole site, its fields and their
 * defaults. Cleaned by WP_Scroll_Progress_Sanitize, set on the Line page.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Settings {

	const OPTION = 'wp_scroll_progress_line';

	// The most points typed by hand.
	const MAX_POINTS = 30;

	/**
	 * Every field: type, default and what is allowed. Types: bool; choice
	 * (one of `choices`); int (`min` … `max`); color (hex or rgb[a]);
	 * selector (CSS, for the area); points (the list typed by hand); types
	 * (public post types); ids (post IDs).
	 *
	 * @return array name => field
	 */
	public static function fields() {
		return array_merge( self::point_fields(), self::where_fields(), self::look_fields(), self::phone_fields() );
	}

	/**
	 * @return array Where the points come from.
	 */
	private static function point_fields() {
		return array(
			'enabled'   => array( 'type' => 'bool', 'default' => true ),
			// headings: the area's headings; sections: section[id] and [data-scroll-progress].
			'source'    => array( 'type' => 'choice', 'default' => 'headings', 'choices' => array( 'headings', 'sections', 'none' ) ),
			'heading'   => array( 'type' => 'choice', 'default' => 'h2', 'choices' => array( 'h2', 'h3', 'h2h3' ) ),
			// Where the points are looked for: '' = <main>, else the page.
			'area'      => array( 'type' => 'selector', 'default' => '' ),
			'points'    => array( 'type' => 'points', 'default' => array() ),
			// The points typed by hand: with the found ones, or instead of them.
			'manual'    => array( 'type' => 'choice', 'default' => 'add', 'choices' => array( 'add', 'replace' ) ),
			// Where on the line: as far down as on the page, or evenly.
			'placement' => array( 'type' => 'choice', 'default' => 'proportional', 'choices' => array( 'proportional', 'even' ) ),
		);
	}

	/**
	 * @return array On which pages the line goes.
	 */
	private static function where_fields() {
		return array(
			// all: every page of the site; singular: single posts and pages of the chosen types.
			'show_on'    => array( 'type' => 'choice', 'default' => 'all', 'choices' => array( 'all', 'singular' ) ),
			'post_types' => array( 'type' => 'types', 'default' => array( 'page' ) ),
			// Never on these (posts, pages: their IDs).
			'exclude'    => array( 'type' => 'ids', 'default' => array() ),
		);
	}

	/**
	 * @return array How the line looks.
	 */
	private static function look_fields() {
		return array(
			'side'        => array( 'type' => 'choice', 'default' => 'left', 'choices' => array( 'left', 'right' ) ),
			'offset'      => array( 'type' => 'int', 'default' => 32, 'min' => 0, 'max' => 200 ),
			// The track, in % of the window's height.
			'track_top'   => array( 'type' => 'int', 'default' => 20, 'min' => 0, 'max' => 45 ),
			'track_end'   => array( 'type' => 'int', 'default' => 80, 'min' => 55, 'max' => 100 ),
			// From this window width up the line shows; below it the bar.
			'min_width'   => array( 'type' => 'int', 'default' => 1100, 'min' => 0, 'max' => 3000 ),
			'track_color' => array( 'type' => 'color', 'default' => 'rgba(128, 128, 128, 0.35)' ),
			'accent'      => array( 'type' => 'color', 'default' => '#d9a40c' ),
			'line_width'  => array( 'type' => 'int', 'default' => 2, 'min' => 1, 'max' => 6 ),
			'point_size'  => array( 'type' => 'int', 'default' => 8, 'min' => 4, 'max' => 20 ),
			'marker'      => array( 'type' => 'choice', 'default' => 'plumb', 'choices' => array( 'plumb', 'drop', 'circle', 'arrow', 'none' ) ),
			// How much the marker swings when the page scrolls: 0 = not at all.
			'swing'       => array( 'type' => 'int', 'default' => 50, 'min' => 0, 'max' => 100 ),
			'tooltips'    => array( 'type' => 'bool', 'default' => true ),
			// The current section's name beside the marker.
			'label'       => array( 'type' => 'bool', 'default' => false ),
		);
	}

	/**
	 * @return array The bar on narrow screens.
	 */
	private static function phone_fields() {
		return array(
			'bar'      => array( 'type' => 'bool', 'default' => true ),
			'bar_bg'   => array( 'type' => 'color', 'default' => '#1d2327' ),
			'bar_text' => array( 'type' => 'color', 'default' => '#ffffff' ),
		);
	}

	/**
	 * @return array name => default value.
	 */
	public static function defaults() {
		return wp_list_pluck( self::fields(), 'default' );
	}

	/**
	 * The saved settings over the defaults, cleaned again (a value saved by
	 * an older version, or by hand, never reaches the page as it is).
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( self::OPTION, array() );
		return WP_Scroll_Progress_Sanitize::settings( is_array( $saved ) ? $saved : array() );
	}
}
