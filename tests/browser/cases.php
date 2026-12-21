<?php
/**
 * The line's settings of each case of fixture.php (over the defaults).
 * "_sections": how many sections the page has (7 when not set).
 *
 * @package WP_Scroll_Progress
 */

return array(
	'default'  => array(),
	'even'     => array( 'placement' => 'even' ),
	'right'    => array( 'side' => 'right', 'label' => true, 'marker' => 'drop' ),
	'sections' => array( 'source' => 'sections' ),
	'links'    => array(
		'manual' => 'replace',
		'points' => array(
			array( 'label' => 'Start', 'target' => '#part-1' ),
			array( 'label' => 'Photos', 'target' => '#part-6' ),
			array( 'label' => 'Contact', 'target' => '/contact/' ),
			array( 'label' => 'Not on the page', 'target' => '#nothing-here' ),
		),
	),
	'one'      => array( '_sections' => 1 ),
	'still'    => array( 'marker' => 'none', 'swing' => 0, 'tooltips' => false ),
	'bad-area' => array( 'area' => 'main[' ),
	'plain'    => array( 'type' => 'plain', 'marker' => 'drop' ),
	'plain-1'  => array( 'type' => 'plain', '_sections' => 1 ),
	'top'      => array( 'type' => 'plain', 'side' => 'top', 'line_width' => 4 ),
	'top-dots' => array( 'side' => 'top' ),
	'fade'     => array( 'fade' => true ),
	'top-fade' => array( 'type' => 'plain', 'side' => 'top', 'fade' => true ),
	'styled'   => array( 'marker_size' => 40, 'text_size' => 18, 'label' => true, 'tip_bg' => 'rgba(0, 0, 0, 0)', 'tip_text' => '#123456', 'tip_border' => 2, 'tip_border_color' => '#ff0000', 'tip_radius' => 0 ),
	'bar-look' => array( 'bar_size' => 18, 'bar_bg' => 'rgba(0, 0, 0, 0)', 'bar_text' => '#123456', 'bar_border' => 2, 'bar_border_color' => '#ff0000', 'bar_radius' => 0, 'bar_shadow' => false ),
);
