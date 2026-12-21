<?php
/**
 * Line page: the live preview (assets/js/preview.js) with the device
 * buttons, the page drawn in the device's screen (the drawings are Relevant
 * Slider's, assets/images/preview/).
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wpsp-editor__preview" data-wp-scroll-progress-ignore>
	<div class="wpsp-preview" data-sizes="<?php echo esc_attr( wp_json_encode( WP_Scroll_Progress_Preview::SIZES ) ); ?>" data-devices="<?php echo esc_attr( wp_json_encode( WP_Scroll_Progress_Preview::frames() ) ); ?>">
		<div class="wpsp-preview__bar">
			<span class="wpsp-preview__title"><?php esc_html_e( 'Preview', 'wp-scroll-progress' ); ?></span>
			<div class="wpsp-segmented wpsp-preview__devices" role="group" aria-label="<?php esc_attr_e( 'Device', 'wp-scroll-progress' ); ?>">
				<?php foreach ( WP_Scroll_Progress_Preview::devices() as $wpsp_device => $wpsp_meta ) : ?>
					<button type="button" class="wpsp-segmented__btn" data-device="<?php echo esc_attr( $wpsp_device ); ?>" title="<?php echo esc_attr( $wpsp_meta[1] ); ?>" aria-pressed="<?php echo 'desktop' === $wpsp_device ? 'true' : 'false'; ?>"><span class="dashicons <?php echo esc_attr( $wpsp_meta[2] ); ?>" aria-hidden="true"></span><span class="screen-reader-text"><?php echo esc_html( $wpsp_meta[0] ); ?></span></button>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="wpsp-preview__stage">
			<iframe class="wpsp-preview__frame" sandbox="allow-scripts" title="<?php esc_attr_e( 'Preview of the line on a sample page', 'wp-scroll-progress' ); ?>"></iframe>
			<?php foreach ( WP_Scroll_Progress_Preview::DEVICES as $wpsp_device => $wpsp_drawing ) : ?>
				<img class="wpsp-preview__device" data-device="<?php echo esc_attr( $wpsp_device ); ?>" src="<?php echo esc_url( WP_SCROLL_PROGRESS_URL . $wpsp_drawing['src'] ); ?>" alt="" hidden>
			<?php endforeach; ?>
		</div>
		<p class="wpsp-preview__status" role="status"></p>
		<p class="wpsp-preview__note"><?php esc_html_e( 'A sample page, with the settings as they are now (not saved yet). Scroll it to see the line move. Your points show here only if their anchor is on the sample page.', 'wp-scroll-progress' ); ?></p>
	</div>
</div>
