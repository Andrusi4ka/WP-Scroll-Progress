<?php
/**
 * Line page: the live preview (assets/js/preview.js), outside the form.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="wpsp-preview" data-mode="desktop" aria-label="<?php esc_attr_e( 'Preview', 'wp-scroll-progress' ); ?>">
	<div class="wpsp-preview__head">
		<h2 class="wpsp-preview__title"><?php esc_html_e( 'Preview', 'wp-scroll-progress' ); ?></h2>
		<div class="wpsp-preview__modes">
			<button type="button" class="button" data-wpsp-mode="desktop" aria-pressed="true"><span class="dashicons dashicons-desktop" aria-hidden="true"></span> <?php esc_html_e( 'Desktop', 'wp-scroll-progress' ); ?></button>
			<button type="button" class="button" data-wpsp-mode="phone" aria-pressed="false"><span class="dashicons dashicons-smartphone" aria-hidden="true"></span> <?php esc_html_e( 'Phone', 'wp-scroll-progress' ); ?></button>
		</div>
	</div>
	<div class="wpsp-preview__stage">
		<iframe class="wpsp-preview__frame" sandbox="allow-scripts" title="<?php esc_attr_e( 'Preview of the line on a sample page', 'wp-scroll-progress' ); ?>"></iframe>
	</div>
	<p class="wpsp-preview__status" role="status"></p>
	<p class="description"><?php esc_html_e( 'A sample page, with the settings as they are now (not saved yet). Scroll it to see the line move. Your points show here only if their anchor is on the sample page.', 'wp-scroll-progress' ); ?></p>
</aside>
