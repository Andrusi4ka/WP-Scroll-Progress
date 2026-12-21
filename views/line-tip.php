<?php
/**
 * Line page, group Marker: how the name on hover looks. A transparent
 * background and no border leave only its text.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WP_Scroll_Progress_Fields::block(
	__( 'Name on hover', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		echo '<div class="wpsp-colors">';
		WP_Scroll_Progress_Fields::row( __( 'Background', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'tip_bg', $settings['tip_bg'], __( 'Background', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-tip-bg', 'help' => __( 'Transparent, with no border: only the text.', 'wp-scroll-progress' ) ) );
		WP_Scroll_Progress_Fields::row( __( 'Text', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'tip_text', $settings['tip_text'], __( 'Text', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-tip-text' ) );
		echo '</div>';
		wp_scroll_progress_view( 'line-frame', array( 'settings' => $settings, 'prefix' => 'tip' ) );
	},
	'type=sections tooltips=1'
);
