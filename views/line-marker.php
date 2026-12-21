<?php
/**
 * Line page, group Marker: its shape (tiles drawn by assets/js/line-page.js
 * with the site's own marker.js), its swing, and the names.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

WP_Scroll_Progress_Fields::block(
	__( 'Marker', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		$markers = array(
			'plumb'  => __( 'Plumb', 'wp-scroll-progress' ),
			'drop'   => __( 'Drop', 'wp-scroll-progress' ),
			'circle' => __( 'Circle', 'wp-scroll-progress' ),
			'arrow'  => __( 'Arrow', 'wp-scroll-progress' ),
			'none'   => __( 'None', 'wp-scroll-progress' ),
		);
		$tiles   = '';
		foreach ( $markers as $kind => $name ) {
			$tiles .= sprintf(
				'<label class="wpsp-markers__item"><input type="radio" name="%1$s" value="%2$s"%3$s><span class="wpsp-markers__tile" data-wpsp-marker="%2$s"></span><span class="wpsp-markers__name">%4$s</span></label>',
				esc_attr( WP_Scroll_Progress_Fields::name( 'marker' ) ),
				esc_attr( $kind ),
				checked( $settings['marker'], $kind, false ),
				esc_html( $name )
			);
		}
		WP_Scroll_Progress_Fields::row( __( 'Shape', 'wp-scroll-progress' ), '<div class="wpsp-markers">' . $tiles . '</div>' );
		WP_Scroll_Progress_Fields::row( __( 'Size', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'marker_size', $settings['marker_size'], 'px' ), array( 'for' => 'wpsp-marker-size', 'when' => 'marker=plumb|drop|circle|arrow' ) );
		WP_Scroll_Progress_Fields::row(
			__( 'Swing', 'wp-scroll-progress' ),
			WP_Scroll_Progress_Fields::number( 'swing', $settings['swing'], '' ),
			array(
				'for'  => 'wpsp-swing',
				'help' => __( 'How much the marker swings when the page scrolls. 0: not at all. Never for visitors who ask for less motion.', 'wp-scroll-progress' ),
				'when' => 'marker=plumb|drop|circle|arrow',
			)
		);
	},
	'side=left|right'
);
WP_Scroll_Progress_Fields::block(
	__( 'Names', 'wp-scroll-progress' ),
	function () use ( $settings ) {
		WP_Scroll_Progress_Fields::row( '', WP_Scroll_Progress_Fields::toggle( 'tooltips', $settings['tooltips'], __( 'Show a point\'s name on hover', 'wp-scroll-progress' ) ) );
		WP_Scroll_Progress_Fields::row( '', WP_Scroll_Progress_Fields::toggle( 'label', $settings['label'], __( 'Show the current section\'s name beside the marker', 'wp-scroll-progress' ) ) );
		WP_Scroll_Progress_Fields::row( __( 'Text size', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'text_size', $settings['text_size'], 'px' ), array( 'for' => 'wpsp-text-size', 'help' => __( 'Of both names: on hover and beside the marker.', 'wp-scroll-progress' ) ) );
	},
	'type=sections'
);
wp_scroll_progress_view( 'line-tip', array( 'settings' => $settings ) );
?>
<p class="wpsp-note" data-wpsp-when="side=top"><?php esc_html_e( 'The line across the top has no marker.', 'wp-scroll-progress' ); ?></p>
