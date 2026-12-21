<?php
/**
 * The color picker's palette: the theme's colors (Woodmart's own when it is
 * the theme, and any theme's theme.json palette), then black, greys and
 * white. Each color once.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Palette {

	const WOODMART_OPTION = 'xts-woodmart-options';

	/**
	 * @return array [ [ 'color' => '#rrggbb', 'name' => string ], … ]
	 */
	public static function colors() {
		$all  = array();
		$seen = array();
		foreach ( array_merge( self::woodmart(), self::theme_json(), self::basic() ) as $entry ) {
			if ( '' === $entry['color'] || isset( $seen[ $entry['color'] ] ) ) {
				continue;
			}
			$seen[ $entry['color'] ] = true;
			$all[]                   = array(
				'color' => $entry['color'],
				'name'  => '' !== $entry['name'] ? $entry['name'] : $entry['color'],
			);
		}
		return $all;
	}

	/**
	 * "#rrggbb" from "#rgb" or "#rrggbb", or from Woodmart's [ 'idle' => color ];
	 * '' for anything else.
	 *
	 * @param mixed $value A color.
	 * @return string
	 */
	public static function hex( $value ) {
		if ( is_array( $value ) ) {
			$value = isset( $value['idle'] ) ? $value['idle'] : '';
		}
		$value = is_string( $value ) ? strtolower( trim( $value ) ) : '';
		if ( preg_match( '/^#([0-9a-f])([0-9a-f])([0-9a-f])$/', $value, $m ) ) {
			return '#' . $m[1] . $m[1] . $m[2] . $m[2] . $m[3] . $m[3];
		}
		return preg_match( '/^#[0-9a-f]{6}$/', $value ) ? $value : '';
	}

	/**
	 * Woodmart → Theme Settings: primary, secondary and link colors, through
	 * Woodmart itself or straight from its saved options.
	 *
	 * @return array
	 */
	private static function woodmart() {
		if ( ! function_exists( 'woodmart_get_opt' ) && 'woodmart' !== get_template() ) {
			return array();
		}
		$names   = array(
			'primary-color'   => __( 'Primary color', 'wp-scroll-progress' ),
			'secondary-color' => __( 'Secondary color', 'wp-scroll-progress' ),
			'link-color'      => __( 'Link color', 'wp-scroll-progress' ),
		);
		$options = get_option( self::WOODMART_OPTION );
		$colors  = array();
		foreach ( $names as $key => $name ) {
			$color = function_exists( 'woodmart_get_opt' ) ? self::hex( woodmart_get_opt( $key ) ) : '';
			if ( '' === $color && is_array( $options ) && isset( $options[ $key ] ) ) {
				$color = self::hex( $options[ $key ] );
			}
			$colors[] = array( 'color' => $color, 'name' => $name );
		}
		return $colors;
	}

	/**
	 * Any theme's palette (theme.json or its editor color palette).
	 *
	 * @return array
	 */
	private static function theme_json() {
		if ( ! function_exists( 'wp_get_global_settings' ) ) {
			return array();
		}
		$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );
		$colors  = array();
		foreach ( is_array( $palette ) ? $palette : array() as $entry ) {
			if ( is_array( $entry ) && isset( $entry['color'] ) ) {
				$colors[] = array(
					'color' => self::hex( (string) $entry['color'] ),
					'name'  => isset( $entry['name'] ) ? sanitize_text_field( (string) $entry['name'] ) : '',
				);
			}
		}
		return $colors;
	}

	/**
	 * @return array Black, greys and white, always there.
	 */
	private static function basic() {
		return array(
			array( 'color' => '#000000', 'name' => __( 'Black', 'wp-scroll-progress' ) ),
			array( 'color' => '#444444', 'name' => __( 'Dark gray', 'wp-scroll-progress' ) ),
			array( 'color' => '#888888', 'name' => __( 'Gray', 'wp-scroll-progress' ) ),
			array( 'color' => '#cccccc', 'name' => __( 'Light gray', 'wp-scroll-progress' ) ),
			array( 'color' => '#ffffff', 'name' => __( 'White', 'wp-scroll-progress' ) ),
		);
	}
}
