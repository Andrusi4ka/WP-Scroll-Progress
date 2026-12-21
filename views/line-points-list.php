<?php
/**
 * The points typed by hand: their rows, the empty row new ones are made
 * from, and the Add button (assets/js/line-page.js).
 *
 * @package WP_Scroll_Progress
 *
 * @var array $points [ [ 'label' => …, 'target' => … ], … ].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wpsp-points-box">
<ol class="wpsp-points" data-max="<?php echo esc_attr( WP_Scroll_Progress_Settings::MAX_POINTS ); ?>">
	<?php foreach ( $points as $wpsp_index => $wpsp_point ) : ?>
		<?php wp_scroll_progress_view( 'line-point', array( 'point' => $wpsp_point, 'index' => $wpsp_index ) ); ?>
	<?php endforeach; ?>
</ol>
<template id="wpsp-point-template">
	<?php wp_scroll_progress_view( 'line-point', array( 'point' => array( 'label' => '', 'target' => '' ), 'index' => 0 ) ); ?>
</template>
<button type="button" class="button wpsp-points__add"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span> <?php esc_html_e( 'Add a point', 'wp-scroll-progress' ); ?></button>
</div>
