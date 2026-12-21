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
);
