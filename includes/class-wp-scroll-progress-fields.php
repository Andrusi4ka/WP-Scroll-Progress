<?php
/**
 * The Line page's fields, as Relevant Slider draws its own: the label over
 * the control, help behind an "i", switches, buttons side by side. Named
 * wp_scroll_progress_line[key], so options.php saves them into the option
 * and WP_Scroll_Progress_Sanitize cleans them. A row with "when" shows only
 * while another field has one of the given values (assets/js/line-page.js).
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
	 * Help behind an "i" icon: shown on hover and on focus.
	 *
	 * @param string $text Help text.
	 * @return string
	 */
	public static function tip( $text ) {
		if ( '' === $text ) {
			return '';
		}
		return sprintf(
			'<span class="wpsp-tip" tabindex="0" role="img" aria-label="%1$s" data-tip="%1$s"><span class="dashicons dashicons-info-outline" aria-hidden="true"></span></span>',
			esc_attr( $text )
		);
	}

	/**
	 * Print one row: its label (and help) over the control.
	 *
	 * @param string $label   Its label; '' for none (a switch says it itself).
	 * @param string $control The control's HTML, escaped already.
	 * @param array  $args    for (the control's id; '' for a group), help, when ("key=a|b").
	 */
	public static function row( $label, $control, $args = array() ) {
		$args = wp_parse_args( $args, array( 'for' => '', 'help' => '', 'when' => '' ) );
		$tip  = self::tip( $args['help'] );
		$head = '';
		if ( '' !== $label ) {
			$head = '' !== $args['for']
				? sprintf( '<label class="wpsp-field__label" for="%s">%s</label>', esc_attr( $args['for'] ), esc_html( $label ) )
				: sprintf( '<span class="wpsp-field__label">%s</span>', esc_html( $label ) );
			$head = '<div class="wpsp-field__head">' . $head . $tip . '</div>';
			$tip  = '';
		}
		printf(
			'<div class="wpsp-field"%1$s>%2$s<div class="wpsp-field__control">%3$s%4$s</div></div>',
			'' !== $args['when'] ? ' data-wpsp-when="' . esc_attr( $args['when'] ) . '"' : '',
			$head, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			$control, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by its builder.
			$tip // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by tip().
		);
	}

	/**
	 * A grey card of rows with its title (as Relevant Slider's blocks).
	 *
	 * @param string   $title Its title.
	 * @param callable $rows  Prints its rows.
	 * @param string   $when  Shown only while a field has one of these values ("side=left|right").
	 */
	public static function block( $title, $rows, $when = '' ) {
		printf(
			'<div class="wpsp-block"%s><p class="wpsp-subheading">%s</p>',
			'' !== $when ? ' data-wpsp-when="' . esc_attr( $when ) . '"' : '', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped here.
			esc_html( $title )
		);
		call_user_func( $rows );
		echo '</div>';
	}

	/**
	 * An on/off switch: a hidden "0" before the box, so "off" is sent too.
	 *
	 * @param string $key   Field name.
	 * @param bool   $value Now.
	 * @param string $text  Beside the switch.
	 * @return string
	 */
	public static function toggle( $key, $value, $text ) {
		return sprintf(
			'<input type="hidden" name="%1$s" value="0"><label class="wpsp-switch"><input type="checkbox" id="%2$s" name="%1$s" value="1"%3$s><span>%4$s</span></label>',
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
	 * @param array  $choices value => label, or value => [ label, when ]: that button shown
	 *                        only while another field has one of these values ("type=plain").
	 * @return string
	 */
	public static function segments( $key, $value, $choices ) {
		$items = '';
		foreach ( $choices as $choice => $label ) {
			$when   = is_array( $label ) ? ' data-wpsp-when="' . esc_attr( $label[1] ) . '"' : '';
			$label  = is_array( $label ) ? $label[0] : $label;
			$items .= sprintf(
				'<label class="wpsp-segments__item"%s><input type="radio" name="%s" value="%s"%s><span>%s</span></label>',
				$when, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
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
			'<div class="wpsp-number"><input type="range" %1$s value="%2$d" tabindex="-1" aria-hidden="true" data-wpsp-range="%3$s"><input type="number" %1$s step="1" id="%3$s" name="%4$s" value="%2$d"><span class="wpsp-number__unit">%5$s</span></div>',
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
			'<input type="text" class="wpsp-text" id="%s" name="%s" value="%s" placeholder="%s">',
			esc_attr( self::id( $key ) ),
			esc_attr( self::name( $key ) ),
			esc_attr( $value ),
			esc_attr( $placeholder )
		);
	}
}
