<?php
/**
 * Dashboard notice that opens the "What's new" window.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="notice notice-info is-dismissible wpsp-news-notice">
	<p>
		<?php
		/* translators: %s: plugin version. */
		echo esc_html( sprintf( __( 'WP Scroll Progress has been updated to %s.', 'wp-scroll-progress' ), WP_SCROLL_PROGRESS_VERSION ) );
		?>
		<button type="button" class="button-link wpsp-news-open"><?php esc_html_e( 'See what\'s new', 'wp-scroll-progress' ); ?></button>
	</p>
</div>
