<?php
/**
 * Line page, group Line: its type (with points, or a plain line), where it
 * stands (the plain line also across the top) and how it looks.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WP_Scroll_Progress_Fields::block(
	__( 'Type', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row(
			__( 'The line shows', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::segments(
				'type',
				$settings['type'],
				array(
					'sections' => __( 'With points', 'wp-scroll-progress' ),
					'plain'    => __( 'Plain line', 'wp-scroll-progress' ),
				)
			),
			array( 'help' => __( 'With points: the page\'s sections on the line. Plain line: only how much of the page has been read; it can also go across the top.', 'wp-scroll-progress' ) )
		);
	}
);
WP_Scroll_Progress_Fields::block(
	__( 'Place', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row(
			'',
			WP_Scroll_Progress_Fields::segments(
				'side',
				$settings['side'],
				array(
					'left'  => __( 'Left', 'wp-scroll-progress' ),
					'right' => __( 'Right', 'wp-scroll-progress' ),
					'top'   => array( __( 'Top', 'wp-scroll-progress' ), 'type=plain' ),
				)
			)
		);
		WP_Scroll_Progress_Fields::row( __( 'From the edge', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'offset', $settings['offset'], 'px' ), array( 'for' => 'wpsp-offset', 'when' => 'side=left|right' ) );
		WP_Scroll_Progress_Fields::row( __( 'Starts at', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'track_top', $settings['track_top'], '%' ), array( 'for' => 'wpsp-track-top', 'help' => __( 'Of the window\'s height, from the top.', 'wp-scroll-progress' ), 'when' => 'side=left|right' ) );
		WP_Scroll_Progress_Fields::row( __( 'Ends at', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'track_end', $settings['track_end'], '%' ), array( 'for' => 'wpsp-track-end', 'help' => __( 'Of the window\'s height, from the top.', 'wp-scroll-progress' ), 'when' => 'side=left|right' ) );
	}
);
WP_Scroll_Progress_Fields::block(
	__( 'Look', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row( __( 'Line width', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'line_width', $settings['line_width'], 'px' ), array( 'for' => 'wpsp-line-width' ) );
		WP_Scroll_Progress_Fields::row( __( 'Point size', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'point_size', $settings['point_size'], 'px' ), array( 'for' => 'wpsp-point-size', 'when' => 'type=sections' ) );
		WP_Scroll_Progress_Fields::row( '', WP_Scroll_Progress_Fields::toggle( 'fade', $settings['fade'], __( 'Fade the ends', 'wp-scroll-progress' ) ), array( 'help' => __( 'The line fades out towards both of its ends. Its points and the marker stay as they are.', 'wp-scroll-progress' ) ) );
		echo '<div class="wpsp-colors">';
		WP_Scroll_Progress_Fields::row( __( 'Line', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'track_color', $settings['track_color'], __( 'Line', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-track-color' ) );
		WP_Scroll_Progress_Fields::row( __( 'Accent', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'accent', $settings['accent'], __( 'Accent', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-accent', 'help' => __( 'The part already read, the points passed and the marker.', 'wp-scroll-progress' ) ) );
		echo '</div>';
	}
);
