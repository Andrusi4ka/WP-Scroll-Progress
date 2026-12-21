<?php
/**
 * Cleaning the line's settings (WP_Scroll_Progress_Settings::fields()):
 * every value by its field's type; an unknown key is dropped, a missing or
 * wrong value becomes the default.
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Sanitize {

	/**
	 * @param mixed $input Posted or saved: name => value.
	 * @return array Every field, clean.
	 */
	public static function settings( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = array();
		foreach ( WP_Scroll_Progress_Settings::fields() as $name => $field ) {
			$clean[ $name ] = array_key_exists( $name, $input ) ? self::value( $input[ $name ], $field ) : $field['default'];
		}
		return $clean;
	}

	/**
	 * One value by its field's type.
	 *
	 * @param mixed $value Posted.
	 * @param array $field Its field.
	 * @return mixed
	 */
	public static function value( $value, $field ) {
		switch ( $field['type'] ) {
			case 'bool':
				return is_scalar( $value ) ? in_array( (string) $value, array( '1', 'true', 'on', 'yes' ), true ) : $field['default'];
			case 'choice':
				return is_scalar( $value ) && in_array( (string) $value, $field['choices'], true ) ? (string) $value : $field['default'];
			case 'int':
				return is_numeric( $value ) ? max( $field['min'], min( $field['max'], (int) round( (float) $value ) ) ) : $field['default'];
			case 'color':
				return self::color( $value, $field['default'] );
			case 'selector':
				return self::selector( $value );
			case 'points':
				return self::points( $value );
			case 'types':
				return self::types( $value );
			case 'ids':
				return self::ids( $value );
		}
		return $field['default'];
	}

	/**
	 * Post types the line may go on: only public ones that exist.
	 *
	 * @param mixed $value Posted: names.
	 * @return string[]
	 */
	public static function types( $value ) {
		$public = get_post_types( array( 'public' => true ) );
		$clean  = array();
		foreach ( is_array( $value ) ? $value : array() as $type ) {
			if ( is_string( $type ) && isset( $public[ $type ] ) && ! in_array( $type, $clean, true ) ) {
				$clean[] = $type;
			}
		}
		return $clean;
	}

	/**
	 * Post IDs: a list, or text with commas or spaces ("12, 40 7").
	 *
	 * @param mixed $value Posted.
	 * @return int[] Positive, each once, at most 200.
	 */
	public static function ids( $value ) {
		if ( is_string( $value ) ) {
			$value = preg_split( '/[\s,]+/', $value, -1, PREG_SPLIT_NO_EMPTY );
		}
		$clean = array();
		foreach ( is_array( $value ) ? $value : array() as $id ) {
			if ( is_scalar( $id ) && ctype_digit( (string) $id ) && (int) $id > 0 ) {
				$clean[] = (int) $id;
			}
		}
		return array_slice( array_values( array_unique( $clean ) ), 0, 200 );
	}

	/**
	 * A color as CSS takes it: #rgb, #rrggbb, #rrggbbaa, rgb() or rgba().
	 *
	 * @param mixed  $value   Posted.
	 * @param string $default If it is none of those.
	 * @return string
	 */
	public static function color( $value, $default ) {
		if ( ! is_string( $value ) ) {
			return $default;
		}
		$value = strtolower( trim( $value ) );
		$hex   = '/^#(?:[0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/';
		$rgb   = '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(?:,\s*(?:0|1|0?\.\d+)\s*)?\)$/';
		return preg_match( $hex, $value ) || preg_match( $rgb, $value ) ? $value : $default;
	}

	/**
	 * A CSS selector for the area the points are looked for in: only the
	 * characters selectors need (no "<", braces or ";"), at most 200.
	 *
	 * @param mixed $value Posted.
	 * @return string '' when it is none.
	 */
	public static function selector( $value ) {
		if ( ! is_string( $value ) ) {
			return '';
		}
		$value = trim( preg_replace( '/\s+/', ' ', $value ) );
		if ( strlen( $value ) > 200 || ! preg_match( '/^[\w\s#.,:>~+*\[\]="\'()^$|-]*$/', $value ) ) {
			return '';
		}
		return $value;
	}

	/**
	 * The points typed by hand: a name and where it goes, at most
	 * MAX_POINTS. Ones without a name or a place are dropped.
	 *
	 * @param mixed $value Posted: [ [ label, target ], … ].
	 * @return array [ [ 'label' => …, 'target' => … ], … ]
	 */
	public static function points( $value ) {
		$clean = array();
		foreach ( is_array( $value ) ? $value : array() as $point ) {
			if ( ! is_array( $point ) || ! isset( $point['label'], $point['target'] ) || ! is_scalar( $point['label'] ) ) {
				continue;
			}
			$label  = mb_substr( sanitize_text_field( (string) $point['label'] ), 0, 80 );
			$target = self::target( $point['target'] );
			if ( '' !== $label && '' !== $target ) {
				$clean[] = array( 'label' => $label, 'target' => $target );
			}
		}
		return array_slice( $clean, 0, WP_Scroll_Progress_Settings::MAX_POINTS );
	}

	/**
	 * Where a point goes: an anchor on the page ("#prices") or a link
	 * (http, https, or a path of the site such as "/contact/").
	 *
	 * @param mixed $value Posted.
	 * @return string '' when it is none of those.
	 */
	public static function target( $value ) {
		if ( ! is_string( $value ) ) {
			return '';
		}
		$value = trim( $value );
		if ( preg_match( '/^#[A-Za-z][\w:.-]{0,99}$/', $value ) ) {
			return $value;
		}
		if ( ! preg_match( '#^(https?://|/)#i', $value ) || 0 === strpos( $value, '//' ) ) {
			return '';
		}
		return esc_url_raw( $value, array( 'http', 'https' ) );
	}
}
