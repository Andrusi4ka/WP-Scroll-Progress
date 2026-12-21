<?php
/**
 * Line page, group General: the line on or off, and on which pages.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WP_Scroll_Progress_Fields::block(
	__( 'Line', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row( '', WP_Scroll_Progress_Fields::toggle( 'enabled', $settings['enabled'], __( 'Show the line on the site', 'wp-scroll-progress' ) ) );
	}
);
WP_Scroll_Progress_Fields::block(
	__( 'Pages', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row(
			__( 'Show on', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Pages_Field::render( $settings['pages'] ),
			array(
				'for'  => 'wpsp-pages',
				'help' => __( 'All pages, or only the pages ticked. The line also needs at least two points on a page: without them it does not show.', 'wp-scroll-progress' ),
			)
		);
	}
);
