<?php
/**
 * The border and the corners of a box: the name on hover (prefix "tip") or
 * the bar on phones ("bar"); fields {prefix}_border, _border_color, _radius.
 *
 * @package WP_Scroll_Progress
 *
 * @var array  $settings WP_Scroll_Progress_Settings::get().
 * @var string $prefix   tip or bar.
 * @var string $when     Optional: shown only while (data-wpsp-when).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wpsp_when = isset( $when ) ? $when : '';
WP_Scroll_Progress_Fields::row( __( 'Border', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( $prefix . '_border', $settings[ $prefix . '_border' ], 'px' ), array( 'for' => 'wpsp-' . $prefix . '-border', 'help' => __( '0: no border.', 'wp-scroll-progress' ), 'when' => $wpsp_when ) );
WP_Scroll_Progress_Fields::row( __( 'Border color', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( $prefix . '_border_color', $settings[ $prefix . '_border_color' ], __( 'Border color', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-' . $prefix . '-border-color', 'when' => trim( $wpsp_when . ' ' . $prefix . '_border=1|2|3|4|5|6' ) ) );
WP_Scroll_Progress_Fields::row( __( 'Corners', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( $prefix . '_radius', $settings[ $prefix . '_radius' ], 'px' ), array( 'for' => 'wpsp-' . $prefix . '-radius', 'when' => $wpsp_when ) );
