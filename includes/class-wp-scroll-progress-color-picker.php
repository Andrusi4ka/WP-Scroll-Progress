<?php
/**
 * The color fields' picker (Pickr): its files, the palette and the texts.
 * The fields themselves: WP_Scroll_Progress_Fields::color(); the behaviour:
 * assets/js/color-picker.js.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Color_Picker {

	const PICKR_VERSION = '1.9.1';

	public static function enqueue() {
		$vendor = WP_SCROLL_PROGRESS_URL . 'vendor/pickr/';
		wp_enqueue_style( 'wp-scroll-progress-pickr', $vendor . 'classic.min.css', array(), self::PICKR_VERSION );
		wp_enqueue_script( 'wp-scroll-progress-pickr', $vendor . 'pickr.min.js', array(), self::PICKR_VERSION, true );
		wp_scroll_progress_enqueue_style( 'color-picker' );
		$handle = wp_scroll_progress_enqueue_script( 'color-picker', array( 'wp-scroll-progress-pickr' ) );
		wp_localize_script(
			$handle,
			'wpScrollProgressColors',
			array(
				'swatches' => WP_Scroll_Progress_Palette::colors(),
				'i18n'     => self::texts(),
			)
		);
	}

	/**
	 * Pickr's own texts (its i18n keys), plus Default and the eyedropper.
	 *
	 * @return array
	 */
	private static function texts() {
		return array(
			'ui:dialog'       => __( 'Color picker', 'wp-scroll-progress' ),
			'btn:swatch'      => __( 'Color', 'wp-scroll-progress' ),
			'btn:cancel'      => __( 'Cancel', 'wp-scroll-progress' ),
			'aria:btn:cancel' => __( 'Back to the color it had when opened', 'wp-scroll-progress' ),
			'aria:input'      => __( 'Color value', 'wp-scroll-progress' ),
			'aria:palette'    => __( 'Color and brightness', 'wp-scroll-progress' ),
			'aria:hue'        => __( 'Hue', 'wp-scroll-progress' ),
			'aria:opacity'    => __( 'Opacity', 'wp-scroll-progress' ),
			'default'         => __( 'Default', 'wp-scroll-progress' ),
			'defaultLabel'    => __( 'Back to the default color', 'wp-scroll-progress' ),
			'eyedropper'      => __( 'Pick a color from the screen', 'wp-scroll-progress' ),
		);
	}
}
