<?php
/**
 * Line page, card "Narrow screens": from which width the line shows, and
 * the bar below it.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wpsp-card">
	<h2 class="wpsp-card__title"><?php esc_html_e( 'Narrow screens', 'wp-scroll-progress' ); ?></h2>
	<?php
	WP_Scroll_Progress_Fields::row(
		__( 'Line from', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::number( 'min_width', $settings['min_width'], 'px' ),
		array(
			'for'  => 'wpsp-min-width',
			'help' => __( 'The window\'s width from which the line shows. Narrower windows (phones, tablets) get the bar.', 'wp-scroll-progress' ),
		)
	);
	WP_Scroll_Progress_Fields::row( __( 'Bar', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::toggle( 'bar', $settings['bar'], __( 'Show a bar at the bottom: "3/7 Section", with all sections on a tap', 'wp-scroll-progress' ) ) );
	WP_Scroll_Progress_Fields::row( __( 'Background', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'bar_bg', $settings['bar_bg'], __( 'Background', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-bar-bg', 'when' => 'bar=1' ) );
	WP_Scroll_Progress_Fields::row( __( 'Text', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::color( 'bar_text', $settings['bar_text'], __( 'Text', 'wp-scroll-progress' ) ), array( 'for' => 'wpsp-bar-text', 'when' => 'bar=1' ) );
	?>
</div>
