<?php
/**
 * Line page, card "Look": side, place, colors, sizes, the marker and the
 * names. The marker tiles are drawn by assets/js/line-page.js with the
 * site's own marker.js.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wpsp_markers = array(
	'plumb'  => __( 'Plumb', 'wp-scroll-progress' ),
	'drop'   => __( 'Drop', 'wp-scroll-progress' ),
	'circle' => __( 'Circle', 'wp-scroll-progress' ),
	'arrow'  => __( 'Arrow', 'wp-scroll-progress' ),
	'none'   => __( 'None', 'wp-scroll-progress' ),
);
?>
<div class="wpsp-card">
	<h2 class="wpsp-card__title"><?php esc_html_e( 'Look', 'wp-scroll-progress' ); ?></h2>
	<?php
	WP_Scroll_Progress_Fields::row(
		__( 'Side', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::segments(
			'side',
			$settings['side'],
			array(
				'left'  => __( 'Left', 'wp-scroll-progress' ),
				'right' => __( 'Right', 'wp-scroll-progress' ),
			)
		)
	);
	WP_Scroll_Progress_Fields::row( __( 'From the edge', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'offset', $settings['offset'], 'px' ), array( 'for' => 'wpsp-offset' ) );
	WP_Scroll_Progress_Fields::row( __( 'Starts at', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'track_top', $settings['track_top'], '%' ), array( 'for' => 'wpsp-track-top', 'help' => __( 'Of the window\'s height, from the top.', 'wp-scroll-progress' ) ) );
	WP_Scroll_Progress_Fields::row( __( 'Ends at', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'track_end', $settings['track_end'], '%' ), array( 'for' => 'wpsp-track-end' ) );
	WP_Scroll_Progress_Fields::row( __( 'Line', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'track_color', $settings['track_color'], __( 'Line', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-track-color' ) );
	WP_Scroll_Progress_Fields::row( __( 'Accent', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'accent', $settings['accent'], __( 'Accent', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-accent', 'help' => __( 'The part already read, the points passed and the marker.', 'wp-scroll-progress' ) ) );
	WP_Scroll_Progress_Fields::row( __( 'Line width', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'line_width', $settings['line_width'], 'px' ), array( 'for' => 'wpsp-line-width' ) );
	WP_Scroll_Progress_Fields::row( __( 'Point size', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::number( 'point_size', $settings['point_size'], 'px' ), array( 'for' => 'wpsp-point-size' ) );
	?>
	<div class="wpsp-field">
		<span class="wpsp-field__label"><?php esc_html_e( 'Marker', 'wp-scroll-progress' ); ?></span>
		<div class="wpsp-field__control">
			<div class="wpsp-markers">
				<?php foreach ( $wpsp_markers as $wpsp_kind => $wpsp_name ) : ?>
					<label class="wpsp-markers__item">
						<input type="radio" name="<?php echo esc_attr( WP_Scroll_Progress_Fields::name( 'marker' ) ); ?>" value="<?php echo esc_attr( $wpsp_kind ); ?>" <?php checked( $settings['marker'], $wpsp_kind ); ?>>
						<span class="wpsp-markers__tile" data-wpsp-marker="<?php echo esc_attr( $wpsp_kind ); ?>"></span>
						<span class="wpsp-markers__name"><?php echo esc_html( $wpsp_name ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php
	WP_Scroll_Progress_Fields::row(
		__( 'Swing', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::number( 'swing', $settings['swing'], '' ),
		array(
			'for'  => 'wpsp-swing',
			'help' => __( 'How much the marker swings when the page scrolls. 0: not at all. Never for visitors who ask for less motion.', 'wp-scroll-progress' ),
			'when' => 'marker=plumb|drop|circle|arrow',
		)
	);
	WP_Scroll_Progress_Fields::row( __( 'Names', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::toggle( 'tooltips', $settings['tooltips'], __( 'Show a point\'s name on hover', 'wp-scroll-progress' ) ) );
	WP_Scroll_Progress_Fields::row( '', WP_Scroll_Progress_Fields::toggle( 'label', $settings['label'], __( 'Show the current section\'s name beside the marker', 'wp-scroll-progress' ) ) );
	?>
</div>
