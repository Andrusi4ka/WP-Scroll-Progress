<?php
/**
 * General → Pages: a drop-down with boxes, "All pages" first, then the
 * site's pages (Pages), with a search (assets/js/pages-field.js). None
 * ticked: the line goes on every page. Sent as wp_scroll_progress_line[pages][].
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Pages_Field {

	// The most pages listed (a site with more types to search them).
	const MAX = 500;

	/**
	 * The site's pages, in their order, each under its parent.
	 *
	 * @return array [ [ 'id' => int, 'title' => string, 'depth' => int ], … ]
	 */
	public static function pages() {
		$found = get_pages(
			array(
				'post_status' => 'publish,private,draft',
				'sort_column' => 'menu_order,post_title',
				'number'      => self::MAX,
			)
		);
		$list  = array();
		foreach ( $found as $page ) {
			$title  = '' !== trim( $page->post_title ) ? $page->post_title : __( '(no title)', 'wp-scroll-progress' );
			$status = get_post_status_object( $page->post_status );
			if ( 'publish' !== $page->post_status && $status ) {
				$title .= ' — ' . $status->label;
			}
			$list[] = array(
				'id'    => (int) $page->ID,
				'title' => $title,
				'depth' => count( get_post_ancestors( $page ) ),
			);
		}
		return $list;
	}

	/**
	 * The field.
	 *
	 * @param int[] $value The pages ticked now.
	 * @return string
	 */
	public static function render( $value ) {
		$name  = WP_Scroll_Progress_Fields::name( 'pages' ) . '[]';
		$items = '';
		foreach ( self::pages() as $page ) {
			$items .= sprintf(
				'<li class="wpsp-pages__item" style="padding-left:%1$dpx"><label><input type="checkbox" name="%2$s" value="%3$d"%4$s> <span>%5$s</span></label></li>',
				8 + 16 * min( 5, $page['depth'] ),
				esc_attr( $name ),
				$page['id'],
				checked( in_array( $page['id'], $value, true ), true, false ),
				esc_html( $page['title'] )
			);
		}
		$all = __( 'All pages', 'wp-scroll-progress' );
		return sprintf(
			'<div class="wpsp-pages" data-all="%1$s" data-many="%2$s"><input type="hidden" name="%3$s" value=""><button type="button" class="wpsp-pages__toggle" id="wpsp-pages" aria-expanded="false" aria-controls="wpsp-pages-panel"><span class="wpsp-pages__summary">%4$s</span></button><div class="wpsp-pages__panel" id="wpsp-pages-panel" hidden><input type="search" class="wpsp-pages__search" placeholder="%5$s" aria-label="%5$s" data-wp-scroll-progress-ignore><label class="wpsp-pages__item wpsp-pages__item--all"><input type="checkbox" class="wpsp-pages__all"%6$s> <span>%4$s</span></label><ul class="wpsp-pages__list">%7$s</ul><p class="wpsp-pages__none" hidden>%8$s</p></div></div>',
			esc_attr( $all ),
			/* translators: %d: how many pages are ticked. */
			esc_attr__( '%d pages', 'wp-scroll-progress' ),
			esc_attr( $name ),
			esc_html( $all ),
			esc_attr__( 'Search pages', 'wp-scroll-progress' ),
			checked( empty( $value ), true, false ),
			$items, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			esc_html__( 'No pages found.', 'wp-scroll-progress' )
		);
	}
}
