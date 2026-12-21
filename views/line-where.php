<?php
/**
 * Line page, card "Where": every page, or single posts of some types; and
 * pages it never goes on.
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
	<h2 class="wpsp-card__title"><?php esc_html_e( 'Where', 'wp-scroll-progress' ); ?></h2>
	<?php
	WP_Scroll_Progress_Fields::row(
		__( 'Show on', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::segments(
			'show_on',
			$settings['show_on'],
			array(
				'all'      => __( 'Every page', 'wp-scroll-progress' ),
				'singular' => __( 'Single posts of these types', 'wp-scroll-progress' ),
			)
		),
		array( 'help' => __( 'The line also needs at least two points on the page: without them it does not show.', 'wp-scroll-progress' ) )
	);
	WP_Scroll_Progress_Fields::row(
		__( 'Types', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::post_types( $settings['post_types'] ),
		array( 'when' => 'show_on=singular' )
	);
	WP_Scroll_Progress_Fields::row(
		__( 'Never on', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::text( 'exclude', implode( ', ', $settings['exclude'] ), '12, 40' ),
		array(
			'for'  => 'wpsp-exclude',
			'help' => __( 'IDs of posts or pages, separated by commas.', 'wp-scroll-progress' ),
		)
	);
	?>
</div>
