<?php
/**
 * One point typed by hand: its name, where it goes, and buttons to move or
 * remove it. assets/js/line-page.js numbers the names again
 * (wp_scroll_progress_line[points][0][label] …) whenever the list changes.
 *
 * @package WP_Scroll_Progress
 *
 * @var array $point [ 'label' => …, 'target' => … ].
 * @var int   $index Its place in the list.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<li class="wpsp-point">
	<span class="wpsp-point__handle dashicons dashicons-menu" aria-hidden="true"></span>
	<input type="text" class="wpsp-point__label" data-wpsp-name="label" name="<?php echo esc_attr( WP_Scroll_Progress_Fields::name( 'points' ) . '[' . (int) $index . '][label]' ); ?>" value="<?php echo esc_attr( $point['label'] ); ?>" maxlength="80" placeholder="<?php esc_attr_e( 'Name', 'wp-scroll-progress' ); ?>" aria-label="<?php esc_attr_e( 'Point name', 'wp-scroll-progress' ); ?>">
	<input type="text" class="wpsp-point__target" data-wpsp-name="target" name="<?php echo esc_attr( WP_Scroll_Progress_Fields::name( 'points' ) . '[' . (int) $index . '][target]' ); ?>" value="<?php echo esc_attr( $point['target'] ); ?>" placeholder="#prices" aria-label="<?php esc_attr_e( 'Where it goes', 'wp-scroll-progress' ); ?>">
	<button type="button" class="button-link wpsp-point__move" data-wpsp-move="-1" aria-label="<?php esc_attr_e( 'Move up', 'wp-scroll-progress' ); ?>"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>
	<button type="button" class="button-link wpsp-point__move" data-wpsp-move="1" aria-label="<?php esc_attr_e( 'Move down', 'wp-scroll-progress' ); ?>"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>
	<button type="button" class="button-link wpsp-point__remove" aria-label="<?php esc_attr_e( 'Remove the point', 'wp-scroll-progress' ); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>
</li>
