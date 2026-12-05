<?php
/**
 * Avozova - Universal Reusable Divider Component
 *
 * File: inc/shared/avozova-divider.php
 *
 * A universal Divider component for:
 * - WordPress Customizer
 * - Website Frontend
 *
 * One rendering class handles every registered Divider type.
 *
 * CSS:
 * .avozova-divider
 * .avozova-divider--{type}
 * .avozova-divider--is-{orientation}
 * .avozova-divider--align-{left|center|right}
 *
 * CSS custom properties:
 * --avozova-divider-color
 * --avozova-divider-color-end
 * --avozova-divider-thickness
 * --avozova-divider-width
 * --avozova-divider-height
 * --avozova-divider-opacity
 * --avozova-divider-mt
 * --avozova-divider-mb
 *
 * Usage (frontend):
 * avozova_divider( array( 'type' => 'icon', 'icon' => 'star' ) );
 *
 * Usage (Customizer):
 * avozova_add_divider_control( $wp_customize, 'my_divider', 'my_section', array( 'type' => 'dashed' ), 20 );
 *
 * Filters:
 * - avozova_divider_types
 * - avozova_divider_defaults
 * - avozova_divider_panel_defaults
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. UNIVERSAL DIVIDER CLASS
 * ========================================================= */

if ( ! class_exists( 'Avozova_Universal_Divider' ) ) :

	class Avozova_Universal_Divider {

		/**
		 * Maximum characters allowed in Divider text.
		 *
		 * @var int
		 */
		const MAX_TEXT_LENGTH = 60;


		/* =====================================================
		 * 2. TYPES
		 * ===================================================== */

		/**
		 * Registered Divider types.
		 *
		 * @return array
		 */
		protected static function get_type_map() {

			static $map = null;

			if ( null !== $map ) {
				return $map;
			}

			$horizontal = array(
				'orientation' => 'horizontal',
				'content'     => 'none',
			);

			$vertical = array(
				'orientation' => 'vertical',
				'content'     => 'none',
			);

			$types = array(
				'solid'           => $horizontal,
				'dashed'          => $horizontal,
				'dotted'          => $horizontal,
				'double'          => $horizontal,
				'gradient'        => $horizontal,
				'icon'            => array_merge( $horizontal, array( 'content' => 'icon' ) ),
				'text'            => array_merge( $horizontal, array( 'content' => 'text' ) ),
				'diamond'         => array_merge( $horizontal, array( 'content' => 'diamond' ) ),
				'center-short'    => $horizontal,
				'fade'            => $horizontal,
				'wave'            => $horizontal,
				'vertical'        => $vertical,
				'vertical-dashed' => $vertical,
			);

			/**
			 * Filters the registered Divider types.
			 *
			 * Each type needs the keys `orientation` (horizontal|vertical)
			 * and `content` (none|icon|text|diamond). An optional `label`
			 * key is used by get_types().
			 *
			 * @param array $types Divider types.
			 */
			$filtered = apply_filters( 'avozova_divider_types', $types );

			if ( ! is_array( $filtered ) || empty( $filtered ) ) {
				$filtered = $types;
			}

			$map = array();

			foreach ( $filtered as $key => $info ) {

				$key = sanitize_key( $key );

				if ( '' === $key || ! is_array( $info ) ) {
					continue;
				}

				$orientation = ( isset( $info['orientation'] ) && 'vertical' === $info['orientation'] )
					? 'vertical'
					: 'horizontal';

				$content = ( isset( $info['content'] ) && in_array( $info['content'], array( 'none', 'icon', 'text', 'diamond' ), true ) )
					? $info['content']
					: 'none';

				$map[ $key ] = array(
					'orientation' => $orientation,
					'content'     => $content,
					'label'       => ( isset( $info['label'] ) && is_string( $info['label'] ) ) ? $info['label'] : '',
				);
			}

			if ( ! isset( $map['solid'] ) ) {
				$map['solid'] = array_merge( $horizontal, array( 'label' => '' ) );
			}

			return $map;
		}


		/**
		 * Registered Divider types with translated labels.
		 *
		 * @return array
		 */
		public static function get_types() {

			$labels = array(
				'solid'           => __( 'Solid', 'avozova' ),
				'dashed'          => __( 'Dashed', 'avozova' ),
				'dotted'          => __( 'Dotted', 'avozova' ),
				'double'          => __( 'Double', 'avozova' ),
				'gradient'        => __( 'Gradient', 'avozova' ),
				'icon'            => __( 'Icon', 'avozova' ),
				'text'            => __( 'Text', 'avozova' ),
				'diamond'         => __( 'Diamond', 'avozova' ),
				'center-short'    => __( 'Center Short', 'avozova' ),
				'fade'            => __( 'Fade', 'avozova' ),
				'wave'            => __( 'Wave', 'avozova' ),
				'vertical'        => __( 'Vertical', 'avozova' ),
				'vertical-dashed' => __( 'Vertical Dashed', 'avozova' ),
			);

			$types = self::get_type_map();

			foreach ( $types as $key => $info ) {

				if ( isset( $labels[ $key ] ) ) {
					$types[ $key ]['label'] = $labels[ $key ];
				} elseif ( '' === $info['label'] ) {
					$types[ $key ]['label'] = ucwords( str_replace( '-', ' ', $key ) );
				}
			}

			return $types;
		}


		/* =====================================================
		 * 3. DEFAULT ARGUMENTS
		 * ===================================================== */

		/**
		 * Default Divider arguments.
		 *
		 * @return array
		 */
		public static function get_defaults() {

			$defaults = array(
				'type'          => 'solid',
				'color'         => '',
				'color_end'     => '',
				'thickness'     => '',
				'width'         => '',
				'height'        => '',
				'opacity'       => '',
				'align'         => 'center',
				'margin_top'    => '',
				'margin_bottom' => '',
				'icon'          => 'star',
				'text'          => '',
				'class'         => '',
				'decorative'    => null,
			);

			/**
			 * Filters the default Divider arguments.
			 *
			 * @param array $defaults Default arguments.
			 */
			$filtered = apply_filters( 'avozova_divider_defaults', $defaults );

			return is_array( $filtered ) ? wp_parse_args( $filtered, $defaults ) : $defaults;
		}


		/* =====================================================
		 * 4. SANITIZATION
		 * ===================================================== */

		/**
		 * Sanitize Divider type.
		 *
		 * @param mixed $type Divider type.
		 * @return string
		 */
		public static function sanitize_type( $type ) {

			$type  = is_string( $type ) ? sanitize_key( $type ) : '';
			$types = self::get_type_map();

			return isset( $types[ $type ] ) ? $type : 'solid';
		}


		/**
		 * Sanitize alignment.
		 *
		 * @param mixed $align Alignment value.
		 * @return string
		 */
		public static function sanitize_align( $align ) {

			$align = is_string( $align ) ? sanitize_key( $align ) : '';

			return in_array( $align, array( 'left', 'center', 'right' ), true ) ? $align : 'center';
		}


		/**
		 * Sanitize color values.
		 *
		 * Supports:
		 * - Hex colors (3, 4, 6 and 8 digits).
		 * - rgb(), rgba(), hsl(), hsla() with plain numeric values.
		 * - transparent and currentColor.
		 * - CSS custom properties, with an optional hex fallback.
		 *
		 * @param mixed $color Color value.
		 * @return string
		 */
		public static function sanitize_color( $color ) {

			if ( ! is_string( $color ) ) {
				return '';
			}

			$color = trim( $color );

			if ( '' === $color || strlen( $color ) > 80 ) {
				return '';
			}

			$hex = '#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})';

			if ( preg_match( '/^' . $hex . '$/i', $color ) ) {
				return $color;
			}

			if ( preg_match( '/^(?:transparent|currentcolor)$/i', $color ) ) {
				return $color;
			}

			if ( preg_match( '/^var\(\s*--[A-Za-z0-9_-]+\s*(?:,\s*' . $hex . '\s*)?\)$/i', $color ) ) {
				return $color;
			}

			if ( preg_match( '/^(?:rgba?|hsla?)\((?:[0-9.\s,%\/-]|deg)+\)$/i', $color ) ) {
				return $color;
			}

			return '';
		}


		/**
		 * Sanitize CSS length values.
		 *
		 * Numeric values are converted to pixels.
		 *
		 * @param mixed $value Length value.
		 * @return string
		 */
		public static function sanitize_length( $value ) {

			if ( is_int( $value ) || is_float( $value ) ) {
				$value = (string) $value;
			}

			if ( ! is_string( $value ) ) {
				return '';
			}

			$value = trim( $value );

			if ( preg_match( '/^\d+(?:\.\d+)?$/', $value ) ) {
				return $value . 'px';
			}

			if ( preg_match( '/^\d+(?:\.\d+)?(?:px|%|em|rem|vw|vh)$/', $value ) ) {
				return $value;
			}

			return '';
		}


		/**
		 * Sanitize a number and clamp it to a range.
		 *
		 * @param mixed $value Input value.
		 * @param int   $min   Minimum.
		 * @param int   $max   Maximum.
		 * @return int|null
		 */
		protected static function sanitize_range( $value, $min, $max ) {

			if ( is_string( $value ) ) {
				$value = trim( $value );
			}

			if ( '' === $value || null === $value || is_bool( $value ) || ! is_numeric( $value ) || ! is_finite( (float) $value ) ) {
				return null;
			}

			return (int) min( $max, max( $min, (int) round( (float) $value ) ) );
		}


		/**
		 * Sanitize Divider text.
		 *
		 * @param mixed $text Text value.
		 * @return string
		 */
		protected static function sanitize_text( $text ) {

			if ( ! is_string( $text ) ) {
				return '';
			}

			$text = sanitize_text_field( $text );

			if ( function_exists( 'mb_substr' ) ) {
				return mb_substr( $text, 0, self::MAX_TEXT_LENGTH, 'UTF-8' );
			}

			return substr( $text, 0, self::MAX_TEXT_LENGTH );
		}


		/* =====================================================
		 * 5. INLINE CSS VARIABLES
		 * ===================================================== */

		/**
		 * Build safe inline CSS custom properties.
		 *
		 * @param array  $args        Divider arguments.
		 * @param string $orientation Divider orientation.
		 * @return string
		 */
		protected static function build_style( $args, $orientation ) {

			$vars = array();

			$color = self::sanitize_color( $args['color'] );

			if ( '' !== $color ) {
				$vars['--avozova-divider-color'] = $color;
			}

			$color_end = self::sanitize_color( $args['color_end'] );

			if ( '' !== $color_end ) {
				$vars['--avozova-divider-color-end'] = $color_end;
			}

			$thickness = self::sanitize_range( $args['thickness'], 1, 20 );

			if ( null !== $thickness ) {
				$vars['--avozova-divider-thickness'] = $thickness . 'px';
			}

			if ( 'horizontal' === $orientation ) {

				$width = self::sanitize_length( $args['width'] );

				if ( '' !== $width ) {
					$vars['--avozova-divider-width'] = $width;
				}
			} else {

				$height = self::sanitize_length( $args['height'] );

				if ( '' !== $height ) {
					$vars['--avozova-divider-height'] = $height;
				}
			}

			$opacity = self::sanitize_range( $args['opacity'], 0, 100 );

			if ( null !== $opacity ) {
				$vars['--avozova-divider-opacity'] = number_format( $opacity / 100, 2, '.', '' );
			}

			$margin_top = self::sanitize_range( $args['margin_top'], 0, 200 );

			if ( null !== $margin_top ) {
				$vars['--avozova-divider-mt'] = $margin_top . 'px';
			}

			$margin_bottom = self::sanitize_range( $args['margin_bottom'], 0, 200 );

			if ( null !== $margin_bottom ) {
				$vars['--avozova-divider-mb'] = $margin_bottom . 'px';
			}

			$style = '';

			foreach ( $vars as $name => $value ) {
				$style .= $name . ':' . $value . ';';
			}

			return $style;
		}


		/* =====================================================
		 * 6. DIVIDER CONTENT
		 * ===================================================== */

		/**
		 * Render Divider inner content.
		 *
		 * @param array $args Divider arguments.
		 * @param array $info Divider type information.
		 * @return string
		 */
		protected static function render_content( $args, $info ) {

			$content = '';

			if ( 'icon' === $info['content'] ) {

				$icon = is_string( $args['icon'] ) ? sanitize_key( $args['icon'] ) : '';

				/*
				 * These two functions belong to the existing shared Icon
				 * Library and are intentionally not renamed here.
				 */
				if (
					'' !== $icon &&
					function_exists( 'avozova_get_icon' ) &&
					function_exists( 'avozova_kses_svg' )
				) {

					$svg = avozova_get_icon( $icon );

					if ( is_string( $svg ) && '' !== $svg ) {

						$svg = avozova_kses_svg( $svg );

						if ( is_string( $svg ) && '' !== $svg ) {
							$content = '<span class="avozova-divider__content" aria-hidden="true">' . $svg . '</span>';
						}
					}
				}
			} elseif ( 'text' === $info['content'] ) {

				$text = self::sanitize_text( $args['text'] );

				if ( '' !== $text ) {
					$content = '<span class="avozova-divider__content">' . esc_html( $text ) . '</span>';
				}
			} elseif ( 'diamond' === $info['content'] ) {

				$content = '<span class="avozova-divider__content" aria-hidden="true"></span>';
			}

			return $content;
		}


		/* =====================================================
		 * 7. RENDER DIVIDER
		 * ===================================================== */

		/**
		 * Generate Divider HTML.
		 *
		 * @param array $args Divider arguments.
		 * @return string
		 */
		public static function render( $args = array() ) {

			if ( ! is_array( $args ) ) {
				$args = array();
			}

			$args = wp_parse_args( $args, self::get_defaults() );

			$type  = self::sanitize_type( $args['type'] );
			$types = self::get_type_map();
			$info  = $types[ $type ];

			$classes = array(
				'avozova-divider',
				'avozova-divider--' . $type,
				'avozova-divider--is-' . $info['orientation'],
			);

			if ( 'horizontal' === $info['orientation'] ) {
				$classes[] = 'avozova-divider--align-' . self::sanitize_align( $args['align'] );
			}

			if ( is_string( $args['class'] ) && '' !== trim( $args['class'] ) ) {

				$extra_classes = preg_split( '/\s+/', trim( $args['class'] ), -1, PREG_SPLIT_NO_EMPTY );

				if ( is_array( $extra_classes ) ) {

					foreach ( $extra_classes as $extra_class ) {

						$extra_class = sanitize_html_class( $extra_class );

						if ( '' !== $extra_class ) {
							$classes[] = $extra_class;
						}
					}
				}
			}

			$inner = self::render_content( $args, $info );

			if ( null === $args['decorative'] ) {
				$decorative = ! ( 'text' === $info['content'] && '' !== $inner );
			} else {
				$decorative = rest_sanitize_boolean( $args['decorative'] );
			}

			if ( $decorative ) {
				$a11y = ' aria-hidden="true"';
			} elseif ( 'vertical' === $info['orientation'] ) {
				$a11y = ' role="separator" aria-orientation="vertical"';
			} elseif ( 'text' === $info['content'] && '' !== $inner ) {
				$a11y = ' role="separator" aria-label="' . esc_attr( self::sanitize_text( $args['text'] ) ) . '"';
			} else {
				$a11y = ' role="separator"';
			}

			$style      = self::build_style( $args, $info['orientation'] );
			$style_attr = '' !== $style ? ' style="' . esc_attr( $style ) . '"' : '';

			return sprintf(
				'<div class="%1$s"%2$s%3$s>%4$s</div>',
				esc_attr( implode( ' ', $classes ) ),
				$a11y,
				$style_attr,
				$inner
			);
		}


		/* =====================================================
		 * 8. OUTPUT DIVIDER
		 * ===================================================== */

		/**
		 * Default arguments for a Divider inside the Customizer panel.
		 *
		 * @return array
		 */
		public static function get_panel_defaults() {

			$defaults = array(
				'type'          => 'solid',
				'color'         => 'var(--avozova-color-border, #e0e0e0)',
				'margin_top'    => 16,
				'margin_bottom' => 16,
			);

			/**
			 * Filters the default arguments of panel Dividers.
			 *
			 * @param array $defaults Default arguments.
			 */
			$filtered = apply_filters( 'avozova_divider_panel_defaults', $defaults );

			return is_array( $filtered ) ? wp_parse_args( $filtered, $defaults ) : $defaults;
		}


		/**
		 * Print Divider HTML.
		 *
		 * @param array $args Divider arguments.
		 * @return void
		 */
		public static function output( $args = array() ) {

			echo self::render( $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML is escaped or sanitized in render().
		}
	}

endif;


/* =========================================================
 * 9. TEMPLATE HELPER FUNCTIONS
 * ========================================================= */

if ( ! function_exists( 'avozova_get_divider' ) ) {

	/**
	 * Get Divider HTML.
	 *
	 * @param array $args Divider arguments.
	 * @return string
	 */
	function avozova_get_divider( $args = array() ) {
		return Avozova_Universal_Divider::render( $args );
	}
}


if ( ! function_exists( 'avozova_divider' ) ) {

	/**
	 * Print Divider HTML.
	 *
	 * @param array $args Divider arguments.
	 * @return void
	 */
	function avozova_divider( $args = array() ) {
		Avozova_Universal_Divider::output( $args );
	}
}


/* =========================================================
 * 10. CUSTOMIZER DIVIDER CONTROL
 * ========================================================= */

if ( ! function_exists( 'avozova_register_universal_divider_control' ) ) {

	/**
	 * Register the non-saving Divider Customizer control class.
	 *
	 * @return void
	 */
	function avozova_register_universal_divider_control() {

		if (
			class_exists( 'Avozova_Universal_Divider_Control' ) ||
			! class_exists( 'WP_Customize_Control' )
		) {
			return;
		}

		class Avozova_Universal_Divider_Control extends WP_Customize_Control {

			/**
			 * Control type.
			 *
			 * @var string
			 */
			public $type = 'avozova_universal_divider';

			/**
			 * Divider configuration.
			 *
			 * @var array
			 */
			public $divider = array();

			/**
			 * Render Divider control.
			 *
			 * @return void
			 */
			public function render_content() {

				$args = wp_parse_args(
					is_array( $this->divider ) ? $this->divider : array(),
					Avozova_Universal_Divider::get_panel_defaults()
				);

				Avozova_Universal_Divider::output( $args );
			}
		}
	}
}


add_action( 'customize_register', 'avozova_register_universal_divider_control', 1 );


if ( ! function_exists( 'avozova_add_divider_control' ) ) {

	/**
	 * Add a Divider control to a Customizer section.
	 *
	 * The control saves nothing, so it is registered without settings.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $id           Unique control ID.
	 * @param string               $section      Section ID.
	 * @param array                $divider      Divider arguments.
	 * @param int                  $priority     Control priority.
	 * @return void
	 */
	function avozova_add_divider_control( $wp_customize, $id, $section, $divider = array(), $priority = 10 ) {

		if (
			! class_exists( 'Avozova_Universal_Divider_Control' ) &&
			function_exists( 'avozova_register_universal_divider_control' )
		) {
			avozova_register_universal_divider_control();
		}

		if (
			! is_object( $wp_customize ) ||
			! class_exists( 'Avozova_Universal_Divider_Control' )
		) {
			return;
		}

		$wp_customize->add_control(
			new Avozova_Universal_Divider_Control(
				$wp_customize,
				sanitize_key( $id ),
				array(
					'section'  => $section,
					'settings' => array(),
					'priority' => (int) $priority,
					'divider'  => is_array( $divider ) ? $divider : array(),
				)
			)
		);
	}
}