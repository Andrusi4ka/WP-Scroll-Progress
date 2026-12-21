<?php
/**
 * The Line page's fields: one row each (label, control, help), named
 * wp_scroll_progress_line[key] so options.php saves them into the option and
 * WP_Scroll_Progress_Sanitize cleans them. A row with "when" shows only while
 * another field has one of the given values (assets/js/line-page.js).
 *
 * @package WP_Scroll_Progress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Scroll_Progress_Fields {

	/**
	 * @param string $key Field name.
	 * @return string The input's name.
	 */
	public static function name( $key ) {
		return WP_Scroll_Progress_Settings::OPTION . '[' . $key . ']';
	}

	/**
	 * @param string $key Field name.
	 * @return string The input's id.
	 */
	public static function id( $key ) {
		return 'wpsp-' . str_replace( '_', '-', $key );
	}

	/**
	 * Print one row.
	 *
	 * @param string $label   Its label.
	 * @param string $control The control's HTML, escaped already.
	 * @param array  $args    for (the control's id; '' for a group), help, when ("key=a|b").
	 */
	public static function row( $label, $control, $args = array() ) {
		$args  = wp_parse_args( $args, array( 'for' => '', 'help' => '', 'when' => '' ) );
		$label = '' !== $args['for']
			? sprintf( '<label class="wpsp-field__label" for="%s">%s</label>', esc_attr( $args['for'] ), esc_html( $label ) )
			: sprintf( '<span class="wpsp-field__label">%s</span>', esc_html( $label ) );
		$help  = '' !== $args['help'] ? sprintf( '<p class="wpsp-field__help">%s</p>', esc_html( $args['help'] ) ) : '';
		$when  = '' !== $args['when'] ? sprintf( ' data-wpsp-when="%s"', esc_attr( $args['when'] ) ) : '';
		printf(
			'<div class="wpsp-field"%1$s>%2$s<div class="wpsp-field__control">%3$s%4$s</div></div>',
			$when, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			$label, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			$control, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by its builder.
			$help // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		);
	}

	/**
	 * An on/off switch: a hidden "0" before the box, so "off" is sent too.
	 *
	 * @param string $key      Field name.
	 * @param bool   $value    Now.
	 * @param string $text     Beside the box.
	 * @return string
	 */
	public static function toggle( $key, $value, $text ) {
		return sprintf(
			'<input type="hidden" name="%1$s" value="0"><label class="wpsp-toggle"><input type="checkbox" id="%2$s" name="%1$s" value="1"%3$s><span>%4$s</span></label>',
			esc_attr( self::name( $key ) ),
			esc_attr( self::id( $key ) ),
			checked( $value, true, false ),
			esc_html( $text )
		);
	}

	/**
	 * A drop-down of the field's choices.
	 *
	 * @param string $key     Field name.
	 * @param string $value   Now.
	 * @param array  $choices value => label.
	 * @return string
	 */
	public static function select( $key, $value, $choices ) {
		$options = '';
		foreach ( $choices as $choice => $label ) {
			$options .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $choice ), selected( $value, $choice, false ), esc_html( $label ) );
		}
		return sprintf( '<select id="%s" name="%s">%s</select>', esc_attr( self::id( $key ) ), esc_attr( self::name( $key ) ), $options );
	}

	/**
	 * Buttons side by side, one of them on (radios).
	 *
	 * @param string $key     Field name.
	 * @param string $value   Now.
	 * @param array  $choices value => label.
	 * @return string
	 */
	public static function segments( $key, $value, $choices ) {
		$items = '';
		foreach ( $choices as $choice => $label ) {
			$items .= sprintf(
				'<label class="wpsp-segments__item"><input type="radio" name="%s" value="%s"%s><span>%s</span></label>',
				esc_attr( self::name( $key ) ),
				esc_attr( $choice ),
				checked( $value, $choice, false ),
				esc_html( $label )
			);
		}
		return '<div class="wpsp-segments">' . $items . '</div>';
	}

	/**
	 * A slider with its number beside it (only the number is sent).
	 *
	 * @param string $key   Field name (an int field: its min and max).
	 * @param int    $value Now.
	 * @param string $unit  After the number: px, %.
	 * @return string
	 */
	public static function number( $key, $value, $unit ) {
		$fields = WP_Scroll_Progress_Settings::fields();
		$limits = sprintf( 'min="%d" max="%d"', $fields[ $key ]['min'], $fields[ $key ]['max'] );
		return sprintf(
			'<div class="wpsp-number"><input type="range" %1$s value="%2$d" tabindex="-1" aria-hidden="true" data-wpsp-range="%3$s"><input type="number" %1$s step="1" id="%3$s" name="%4$s" value="%2$d" class="small-text"><span class="wpsp-number__unit">%5$s</span></div>',
			$limits, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- two ints.
			(int) $value,
			esc_attr( self::id( $key ) ),
			esc_attr( self::name( $key ) ),
			esc_html( $unit )
		);
	}

	/**
	 * A swatch that opens the color picker (assets/js/color-picker.js).
	 *
	 * @param string $key   Field name.
	 * @param string $value Now.
	 * @param string $label The field's name, for the button.
	 * @return string
	 */
	public static function color( $key, $value, $label ) {
		$fields = WP_Scroll_Progress_Settings::fields();
		return sprintf(
			'<span class="wpsp-color" data-default="%1$s"><input type="hidden" class="wpsp-color__value" name="%2$s" value="%3$s"><button type="button" class="wpsp-color__swatch" id="%4$s" aria-label="%5$s" aria-expanded="false"><span class="wpsp-color__chip"></span></button></span>',
			esc_attr( $fields[ $key ]['default'] ),
			esc_attr( self::name( $key ) ),
			esc_attr( $value ),
			esc_attr( self::id( $key ) ),
			/* translators: %s: the color's name (Line, Accent…). */
			esc_attr( sprintf( __( '%s: choose a color', 'wp-scroll-progress' ), $label ) )
		);
	}

	/**
	 * A line of text.
	 *
	 * @param string $key         Field name.
	 * @param string $value       Now.
	 * @param string $placeholder Shown while empty.
	 * @return string
	 */
	public static function text( $key, $value, $placeholder ) {
		return sprintf(
			'<input type="text" class="regular-text" id="%s" name="%s" value="%s" placeholder="%s">',
			esc_attr( self::id( $key ) ),
			esc_attr( self::name( $key ) ),
			esc_attr( $value ),
			esc_attr( $placeholder )
		);
	}

	/**
	 * Boxes for the public post types (an empty value first, so none ticked
	 * is sent too).
	 *
	 * @param string[] $value Ticked now.
	 * @return string
	 */
	public static function post_types( $value ) {
		$name  = self::name( 'post_types' ) . '[]';
		$boxes = sprintf( '<input type="hidden" name="%s" value="">', esc_attr( $name ) );
		foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type => $object ) {
			if ( 'attachment' === $type ) {
				continue;
			}
			$boxes .= sprintf(
				'<label class="wpsp-check"><input type="checkbox" name="%s" value="%s"%s> %s</label>',
				esc_attr( $name ),
				esc_attr( $type ),
				checked( in_array( $type, $value, true ), true, false ),
				esc_html( $object->labels->name )
			);
		}
		return '<div class="wpsp-checks">' . $boxes . '</div>';
	}
}
