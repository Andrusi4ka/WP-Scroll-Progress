<?php
/**
 * Line page, card "Points": where the points come from, the list typed by
 * hand (assets/js/line-page.js adds, removes and moves its rows) and where
 * they go on the line.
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
	<h2 class="wpsp-card__title"><?php esc_html_e( 'Points', 'wp-scroll-progress' ); ?></h2>
	<?php
	WP_Scroll_Progress_Fields::row(
		__( 'Find points', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::select(
			'source',
			$settings['source'],
			array(
				'headings' => __( 'From the headings', 'wp-scroll-progress' ),
				'sections' => __( 'From the sections', 'wp-scroll-progress' ),
				'none'     => __( 'Only the points below', 'wp-scroll-progress' ),
			)
		),
		array(
			'for'  => 'wpsp-source',
			'help' => __( 'Sections: elements with data-scroll-progress="Name", and <section> elements with an id and a heading.', 'wp-scroll-progress' ),
		)
	);
	WP_Scroll_Progress_Fields::row(
		__( 'Headings', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::segments(
			'heading',
			$settings['heading'],
			array(
				'h2'   => 'H2',
				'h3'   => 'H3',
				'h2h3' => __( 'H2 and H3', 'wp-scroll-progress' ),
			)
		),
		array( 'when' => 'source=headings' )
	);
	WP_Scroll_Progress_Fields::row(
		__( 'Look in', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::text( 'area', $settings['area'], 'main' ),
		array(
			'for'  => 'wpsp-area',
			'help' => __( 'A CSS selector, such as .entry-content. Empty: the page\'s <main>. Headers, footers, menus and sidebars are always left out.', 'wp-scroll-progress' ),
			'when' => 'source=headings|sections',
		)
	);
	?>
	<div class="wpsp-field">
		<span class="wpsp-field__label"><?php esc_html_e( 'Your points', 'wp-scroll-progress' ); ?></span>
		<div class="wpsp-field__control">
			<ol class="wpsp-points" data-max="<?php echo esc_attr( WP_Scroll_Progress_Settings::MAX_POINTS ); ?>">
				<?php foreach ( $settings['points'] as $wpsp_index => $wpsp_point ) : ?>
					<?php wp_scroll_progress_view( 'line-point', array( 'point' => $wpsp_point, 'index' => $wpsp_index ) ); ?>
				<?php endforeach; ?>
			</ol>
			<template id="wpsp-point-template">
				<?php wp_scroll_progress_view( 'line-point', array( 'point' => array( 'label' => '', 'target' => '' ), 'index' => 0 ) ); ?>
			</template>
			<button type="button" class="button wpsp-points__add"><?php esc_html_e( 'Add a point', 'wp-scroll-progress' ); ?></button>
			<p class="wpsp-field__help"><?php esc_html_e( 'Where it goes: an anchor on the page (#prices), or a link (/contact/ or https://…). Links are shown below the line.', 'wp-scroll-progress' ); ?></p>
		</div>
	</div>
	<?php
	WP_Scroll_Progress_Fields::row(
		__( 'Your points go', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::segments(
			'manual',
			$settings['manual'],
			array(
				'add'     => __( 'With the found ones', 'wp-scroll-progress' ),
				'replace' => __( 'Instead of them', 'wp-scroll-progress' ),
			)
		),
		array( 'when' => 'source=headings|sections' )
	);
	WP_Scroll_Progress_Fields::row(
		__( 'On the line', 'wp-scroll-progress' ),
		WP_Scroll_Progress_Fields::segments(
			'placement',
			$settings['placement'],
			array(
				'proportional' => __( 'As on the page', 'wp-scroll-progress' ),
				'even'         => __( 'Evenly', 'wp-scroll-progress' ),
			)
		),
		array( 'help' => __( 'As on the page: a point is as far down the line as its section is down the page.', 'wp-scroll-progress' ) )
	);
	?>
</div>
