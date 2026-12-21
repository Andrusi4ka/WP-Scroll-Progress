<?php
/**
 * Scroll Progress → Line: the settings on the left, in cards; the live
 * preview on the right.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $settings WP_Scroll_Progress_Settings::get().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap wpsp-line">
	<h1><?php esc_html_e( 'Scroll progress line', 'wp-scroll-progress' ); ?></h1>
	<?php settings_errors(); ?>
	<div class="wpsp-line__layout">
		<form id="wpsp-line-form" class="wpsp-line__settings" method="post" action="options.php" data-wp-scroll-progress-unsaved>
			<?php settings_fields( WP_Scroll_Progress_Line_Page::GROUP ); ?>
			<div class="wpsp-card wpsp-card--plain">
				<?php WP_Scroll_Progress_Fields::row( __( 'Line', 'wp-scroll-progress' ), WP_Scroll_Progress_Fields::toggle( 'enabled', $settings['enabled'], __( 'Show the line on the site', 'wp-scroll-progress' ) ) ); ?>
			</div>
			<?php
			foreach ( array( 'line-points', 'line-where', 'line-look', 'line-phone' ) as $wpsp_part ) {
				wp_scroll_progress_view( $wpsp_part, array( 'settings' => $settings ) );
			}
			submit_button( __( 'Save Changes', 'wp-scroll-progress' ) );
			?>
		</form>
		<?php wp_scroll_progress_view( 'line-preview' ); ?>
	</div>
</div>
