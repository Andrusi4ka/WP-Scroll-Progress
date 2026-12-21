<?php
/**
 * Line page, group Points (in the menu for the line with points only):
 * where they come from, the list typed by hand (assets/js/line-page.js adds,
 * removes and moves its rows) and where they go on the line.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WP_Scroll_Progress_Fields::block(
	__( 'Found on the page', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row(
			__( 'Find points', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::select(
				'source',
				$settings['source'],
				array(
					'headings' => __( 'From the headings', 'wp-scroll-progress' ),
					'sections' => __( 'From the sections', 'wp-scroll-progress' ),
					'none'     => __( 'Only the points below', 'wp-scroll-progress' ),
				)
			),
			array(
				'for'  => 'wpsp-source',
				'help' => __( 'Sections: elements with data-scroll-progress="Name", and <section> elements with an id and a heading.', 'wp-scroll-progress' ),
			)
		);
		WP_Scroll_Progress_Fields::row(
			__( 'Headings', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::segments(
				'heading',
				$settings['heading'],
				array(
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h2h3' => __( 'H2 and H3', 'wp-scroll-progress' ),
				)
			),
			array( 'when' => 'source=headings' )
		);
		WP_Scroll_Progress_Fields::row(
			__( 'Look in', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::text( 'area', $settings['area'], 'main' ),
			array(
				'for'  => 'wpsp-area',
				'help' => __( 'A CSS selector, such as .entry-content. Empty: the page\'s <main>. Headers, footers, menus and sidebars are always left out.', 'wp-scroll-progress' ),
				'when' => 'source=headings|sections',
			)
		);
	}
);
WP_Scroll_Progress_Fields::block(
	__( 'Your points', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		ob_start();
		wp_scroll_progress_view( 'line-points-list', array( 'points' => $settings['points'] ) );
		WP_Scroll_Progress_Fields::row(
			'',
			(string) ob_get_clean(),
			array( 'help' => __( 'Where it goes: an anchor on the page (#prices), or a link (/contact/ or https://…). Links are shown below the line.', 'wp-scroll-progress' ) )
		);
		WP_Scroll_Progress_Fields::row(
			__( 'Your points go', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::segments(
				'manual',
				$settings['manual'],
				array(
					'add'     => __( 'With the found ones', 'wp-scroll-progress' ),
					'replace' => __( 'Instead of them', 'wp-scroll-progress' ),
				)
			),
			array( 'when' => 'source=headings|sections' )
		);
	}
);
WP_Scroll_Progress_Fields::block(
	__( 'On the line', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row(
			__( 'Place the points', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::segments(
				'placement',
				$settings['placement'],
				array(
					'proportional' => __( 'As on the page', 'wp-scroll-progress' ),
					'even'         => __( 'Evenly', 'wp-scroll-progress' ),
				)
			),
			array( 'help' => __( 'As on the page: a point is as far down the line as its section is down the page.', 'wp-scroll-progress' ) )
		);
	}
);
