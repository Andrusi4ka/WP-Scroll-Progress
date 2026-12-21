<?php
/**
 * Line page, group Phones: from which width the line shows, and the bar
 * below it: its colors, text size, border, corners and shadow.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WP_Scroll_Progress_Fields::block(
	__( 'Narrow screens', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row(
			__( 'Line from', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::number( 'min_width', $settings['min_width'], 'px' ),
			array(
				'for'  => 'wpsp-min-width',
				'help' => __( 'The window\'s width from which the line shows at the side. Narrower windows (phones, tablets) get the bar below; a plain line goes across the top.', 'wp-scroll-progress' ),
			)
		);
	},
	'side=left|right'
);
WP_Scroll_Progress_Fields::block(
	__( 'Bar', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row( '', WP_Scroll_Progress_Fields::toggle( 'bar', $settings['bar'], __( 'Show a bar at the bottom: "3/7 Section", with all sections on a tap', 'wp-scroll-progress' ) ) );
		echo '<div class="wpsp-colors">';
		WP_Scroll_Progress_Fields::row( __( 'Background', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'bar_bg', $settings['bar_bg'], __( 'Background', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-bar-bg', 'when' => 'bar=1' ) );
		WP_Scroll_Progress_Fields::row( __( 'Text', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'bar_text', $settings['bar_text'], __( 'Text', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-bar-text', 'when' => 'bar=1' ) );
		echo '</div>';
		WP_Scroll_Progress_Fields::row( __( 'Text size', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'bar_size', $settings['bar_size'], 'px' ), array( 'for' => 'wpsp-bar-size', 'when' => 'bar=1' ) );
		wp_scroll_progress_view( 'line-frame', array( 'settings' => $settings, 'prefix' => 'bar', 'when' => 'bar=1' ) );
		WP_Scroll_Progress_Fields::row( '', WP_Scroll_Progress_Fields::toggle( 'bar_shadow', $settings['bar_shadow'], __( 'Shadow', 'wp-scroll-progress' ) ), array( 'when' => 'bar=1' ) );
	},
	'type=sections'
);
?>
<p class="wpsp-note" data-wpsp-when="side=top"><?php esc_html_e( 'The line across the top shows on every screen.', 'wp-scroll-progress' ); ?></p>
