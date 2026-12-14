<?php
/**
 * File: inc/dynamic-css/footer/rows.php
 *
 * Avozova Theme - Dynamic CSS: Footer Rows
 *
 * Builds the frontend CSS from the Customizer settings of the
 * Above / Primary / Below footer rows.
 * (Mirror of customizer/footer/rows.php.)
 *
 * Design tab: Background Color, Border Color, Margin, Padding,
 * Border Width (all four sides), Border Radius (all four corners).
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. CONFIG - SELECTORS & BREAKPOINTS
 * ---------------------------------------------------------
 * To change a class name, change it here only.
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_footer_rows_selectors' ) ) :

	function avozova_dynamic_footer_rows_selectors( $row_id ) {

		$row_id = sanitize_html_class( $row_id );

		return array(
			'row'   => '.avozova-footer-row.avozova-footer-row-' . $row_id,
			'inner' => '.avozova-footer-row.avozova-footer-row-' . $row_id . ' .avozova-footer-container',
		);
	}

endif;

if ( ! function_exists( 'avozova_dynamic_footer_rows_breakpoints' ) ) :

	function avozova_dynamic_footer_rows_breakpoints() {

		return array(
			'desktop' => '@media (min-width: 1025px)',
			'tablet'  => '@media (min-width: 769px) and (max-width: 1024px)',
			'mobile'  => '@media (max-width: 768px)',
		);
	}

endif;


/* =========================================================
 * 2. HELPERS
 * ========================================================= */

/**
 * Reads the settings of a row straight from theme_mod.
 *
 * The default Border Width is 1px on the top side (the mirror of the
 * Header rows) and matches the default border in style.css.
 */
if ( ! function_exists( 'avozova_dynamic_footer_rows_get' ) ) :

	function avozova_dynamic_footer_rows_get( $row_id ) {

		$prefix = 'avozova_footer_' . sanitize_key( $row_id ) . '_footer_';

		$default_border_width = wp_json_encode(
			array(
				'top'    => 1,
				'right'  => 0,
				'bottom' => 0,
				'left'   => 0,
				'unit'   => 'px',
				'linked' => '0',
			)
		);

		return array(
			'height'           => get_theme_mod( $prefix . 'height', 60 ),
			'width_mode'       => get_theme_mod( $prefix . 'width_mode', 'full' ),
			'background_color' => get_theme_mod( $prefix . 'design_background_color', '' ),
			'border_color'     => get_theme_mod( $prefix . 'design_border_color', '' ),
			'border_width'     => get_theme_mod( $prefix . 'design_border_width', $default_border_width ),
			'border_radius'    => get_theme_mod( $prefix . 'design_border_radius', '' ),
			'padding'          => get_theme_mod( $prefix . 'design_padding', '' ),
			'margin'           => get_theme_mod( $prefix . 'design_margin', '' ),
			'devices'          => get_theme_mod( $prefix . 'device_visibility', 'desktop,tablet,mobile' ),
		);
	}

endif;

/**
 * Turns a number into a clean CSS string (never exponent notation like 1.0E+25).
 */
if ( ! function_exists( 'avozova_dynamic_footer_rows_num' ) ) :

	function avozova_dynamic_footer_rows_num( $number ) {

		$text = number_format( (float) $number, 2, '.', '' );
		$text = rtrim( rtrim( $text, '0' ), '.' );

		return ( '' === $text ) ? '0' : $text;
	}

endif;

/**
 * Reads a four-sided value (JSON string or array).
 *
 * Every side is kept between 0 and $max; an empty side stays null.
 * The unit is always one of $units, otherwise the first unit is used.
 * When $legacy_to_bottom is true, an old single number becomes the
 * bottom value (the old "Bottom Border Size").
 *
 * @param mixed    $raw              JSON string, array or number.
 * @param int      $max              Highest allowed value per side.
 * @param string[] $units            Allowed units.
 * @param bool     $legacy_to_bottom Whether an old single number is the bottom value.
 * @return array|null array( 'sides' => array, 'unit' => string ) or null.
 */
if ( ! function_exists( 'avozova_dynamic_footer_rows_parse' ) ) :

	function avozova_dynamic_footer_rows_parse( $raw, $max, $units, $legacy_to_bottom ) {

		$data = is_array( $raw ) ? $raw : json_decode( (string) $raw, true );

		if ( ! is_array( $data ) ) {

			if ( $legacy_to_bottom && is_numeric( $raw ) ) {
				$data = array(
					'bottom' => $raw,
					'unit'   => 'px',
				);
			} else {
				return null;
			}
		}

		$unit = isset( $data['unit'] ) ? (string) $data['unit'] : '';

		if ( ! in_array( $unit, $units, true ) ) {
			$unit = $units[0];
		}

		$sides = array();

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			if ( ! isset( $data[ $side ] ) || '' === trim( (string) $data[ $side ] ) || ! is_numeric( $data[ $side ] ) ) {
				$sides[ $side ] = null;
				continue;
			}

			$sides[ $side ] = max( 0, min( $max, (float) $data[ $side ] ) );
		}

		return array(
			'sides' => $sides,
			'unit'  => $unit,
		);
	}

endif;

/**
 * Builds the CSS lines for each side from a dimensions value (JSON string or array).
 * Only the sides that have a value are returned; if all sides are 0 / empty,
 * nothing is returned.
 *
 * @param mixed  $raw      JSON string or array.
 * @param string $property 'padding' or 'margin'.
 * @return array
 */
if ( ! function_exists( 'avozova_dynamic_footer_rows_box' ) ) :

	function avozova_dynamic_footer_rows_box( $raw, $property ) {

		$parsed = avozova_dynamic_footer_rows_parse( $raw, 1000, array( 'px', 'em', 'rem', '%' ), false );

		if ( null === $parsed ) {
			return array();
		}

		$lines = array();
		$total = 0.0;

		foreach ( $parsed['sides'] as $side => $value ) {

			if ( null === $value ) {
				continue;
			}

			$total += $value;

			$lines[] = $property . '-' . $side . ':' . ( 0.0 === $value ? '0' : avozova_dynamic_footer_rows_num( $value ) . $parsed['unit'] );
		}

		if ( 0.0 === $total ) {
			return array();
		}

		return $lines;
	}

endif;

/**
 * Builds the four-value CSS shorthand ("1px 0 2px 0").
 * An empty side is treated as 0. If all sides are 0, an empty string is returned.
 *
 * @param array|null $parsed Result of avozova_dynamic_footer_rows_parse().
 * @param array      $order  Order of the sides (the CSS shorthand order).
 * @return string
 */
if ( ! function_exists( 'avozova_dynamic_footer_rows_shorthand' ) ) :

	function avozova_dynamic_footer_rows_shorthand( $parsed, $order ) {

		if ( null === $parsed ) {
			return '';
		}

		$parts = array();
		$total = 0.0;

		foreach ( $order as $side ) {

			$value = isset( $parsed['sides'][ $side ] ) ? (float) $parsed['sides'][ $side ] : 0.0;
			$total += $value;

			$parts[] = ( 0.0 === $value ) ? '0' : avozova_dynamic_footer_rows_num( $value ) . $parsed['unit'];
		}

		if ( 0.0 === $total ) {
			return '';
		}

		return implode( ' ', $parts );
	}

endif;


/* =========================================================
 * 3. CSS BUILDER (for one row)
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_footer_rows_build' ) ) :

	function avozova_dynamic_footer_rows_build( $row_id, $breakpoints ) {

		$s         = avozova_dynamic_footer_rows_get( $row_id );
		$selectors = avozova_dynamic_footer_rows_selectors( $row_id );
		$row       = $selectors['row'];
		$css       = '';


		/* ---------- Row declarations ---------- */

		$declarations = array();

		$height = is_numeric( $s['height'] ) ? (float) $s['height'] : 0;
		if ( $height > 0 ) {
			$declarations[] = 'min-height:' . avozova_dynamic_footer_rows_num( $height ) . 'px';
		}

		$bg = sanitize_hex_color( $s['background_color'] );
		if ( $bg ) {
			$declarations[] = 'background-color:' . $bg;
		}

		/* ---------- Border Width + Border Color (all four sides) ---------- */

		$border_parsed = avozova_dynamic_footer_rows_parse( $s['border_width'], 20, array( 'px', 'em', 'rem' ), true );

		$border_width = avozova_dynamic_footer_rows_shorthand(
			$border_parsed,
			array( 'top', 'right', 'bottom', 'left' )
		);

		if ( '' !== $border_width ) {

			$border_color = sanitize_hex_color( $s['border_color'] );

			/*
			 * An empty Border Color falls back to the theme border token,
			 * the same color style.css uses for the default border.
			 * (Not currentColor: that would turn the light border into the text color.)
			 */
			$declarations[] = 'border-style:solid';
			$declarations[] = 'border-width:' . $border_width;
			$declarations[] = 'border-color:' . ( $border_color ? $border_color : 'var(--avozova-color-border)' );

		} elseif ( null !== $border_parsed ) {

			/*
			 * The default border comes from this setting (1px on the top side),
			 * and style.css also draws a default border. So when a saved value has
			 * every side at 0, the border is removed here on purpose; otherwise the
			 * style.css border would stay and the 0 in the Customizer would not work.
			 * An empty or invalid value writes nothing.
			 */
			$declarations[] = 'border-width:0';
		}

		/* ---------- Border Radius ----------
		 * The control's sides map to corners:
		 * top = top-left, right = top-right,
		 * bottom = bottom-right, left = bottom-left.
		 * The border-radius order is: top-left, top-right, bottom-right, bottom-left.
		 */

		$border_radius = avozova_dynamic_footer_rows_shorthand(
			avozova_dynamic_footer_rows_parse( $s['border_radius'], 1000, array( 'px', 'em', 'rem', '%' ), false ),
			array( 'top', 'right', 'bottom', 'left' )
		);

		if ( '' !== $border_radius ) {
			$declarations[] = 'border-radius:' . $border_radius;
		}

		/* ---------- Padding ---------- */

		$padding_lines = avozova_dynamic_footer_rows_box( $s['padding'], 'padding' );

		/* ---------- Margin ---------- */

		$margin_lines = avozova_dynamic_footer_rows_box( $s['margin'], 'margin' );

		/*
		 * Left/right margin only works when the row width is "auto".
		 * So when a horizontal margin is set, width:auto and box-sizing are added.
		 */
		$has_horizontal_margin = false;

		foreach ( $margin_lines as $margin_line ) {
			if ( 0 === strpos( $margin_line, 'margin-left' ) || 0 === strpos( $margin_line, 'margin-right' ) ) {
				$has_horizontal_margin = true;
				break;
			}
		}

		if ( $has_horizontal_margin ) {
			$margin_lines[] = 'width:auto';
			$margin_lines[] = 'box-sizing:border-box';
		}

		$declarations = array_merge( $declarations, $padding_lines, $margin_lines );

		if ( ! empty( $declarations ) ) {
			$css .= $row . '{' . implode( ';', $declarations ) . '}';
		}


		/* ---------- Width mode ----------
		 * If the row width mode is "content", the container stays at content width.
		 */

		if ( 'content' === $s['width_mode'] ) {
			$css .= $selectors['inner'] . '{max-width:var(--avozova-container-width,1200px);margin-left:auto;margin-right:auto;}';
		} else {
			$css .= $selectors['inner'] . '{max-width:100%;}';
		}


		/* ---------- Device visibility ("desktop,tablet,mobile") ----------
		 * The setting is saved as a string; the old array format is understood too.
		 */

		if ( is_array( $s['devices'] ) ) {

			$visible_devices = array();

			foreach ( $s['devices'] as $key => $item ) {

				if ( is_string( $key ) ) {
					if ( ! empty( $item ) && 'false' !== $item ) {
						$visible_devices[] = $key;
					}
				} elseif ( is_string( $item ) ) {
					$visible_devices[] = trim( $item );
				}
			}

		} else {

			$visible_devices = array_map( 'trim', explode( ',', (string) $s['devices'] ) );
		}

		foreach ( $breakpoints as $device => $media ) {

			if ( ! in_array( $device, $visible_devices, true ) ) {
				$css .= $media . '{' . $row . '{display:none !important;}}';
			}
		}

		return $css;
	}

endif;


/* =========================================================
 * 4. OUTPUT
 * ========================================================= */

if ( ! function_exists( 'avozova_dynamic_footer_rows_output' ) ) :

	function avozova_dynamic_footer_rows_output() {

		$rows        = array( 'above', 'primary', 'below' );
		$breakpoints = avozova_dynamic_footer_rows_breakpoints();
		$css         = '';

		foreach ( $rows as $row_id ) {
			$css .= avozova_dynamic_footer_rows_build( $row_id, $breakpoints );
		}

		if ( '' === trim( $css ) ) {
			return;
		}

		/* Every value is whitelisted or sanitized in the builder; tags are stripped as a last safety net. */
		echo '<style id="avozova-dynamic-footer-rows">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
	}

endif;

add_action( 'wp_head', 'avozova_dynamic_footer_rows_output', 20 );