<?php
/**
 * Avozova Theme - Footer Menu Element
 *
 * File: inc/customizer/footer/elements/footer-menu.php
 *
 * Contains:
 *  0. Sanitize + control helpers (avozova_fm_*)
 *  1. Front-end render function called by renderer.php (avozova_render_footer_menu)
 *  2. Customizer section + controls (gear opens this section)
 *  3. Divider CSS for the Customizer panel
 *
 * General tab (structure):
 *  - avozova_footer_menu_configure_trigger  gear -> opens Menus panel
 *  - avozova_footer_menu_layout             horizontal | vertical
 *  - avozova_footer_menu_alignment          left | center | right
 *  - avozova_footer_menu_gap                5-50px
 *  - avozova_footer_menu_separator          none | line | dot
 *  - avozova_footer_menu_device_visibility  desktop / tablet / mobile
 *
 * Design tab (look):
 *  - avozova_footer_menu_color / hover_color / separator_color
 *  - avozova_footer_menu_font_size          8-30px
 *  - avozova_footer_menu_hover_style        none | underline | slide
 *  - avozova_footer_menu_padding / margin   dimensions
 *
 * NOT in this file:
 *  - Front-end dynamic CSS -> dynamic-css/footer/footer-menu.php
 *  - Default (static) CSS  -> assets/css/footer-elements.css (section 2, Footer Menu)
 *
 * Section ID must match builder.php gear link:
 * 'avozova_footer_' . 'footer_menu' = avozova_footer_footer_menu
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================
 * 0. SANITIZE + CONTROL HELPERS
 * ========================================================= */

/**
 * Device visibility: accepts array OR JSON string.
 * Returns the same type it received (array -> array, JSON -> JSON).
 */
if ( ! function_exists( 'avozova_fm_sanitize_visibility' ) ) :

	function avozova_fm_sanitize_visibility( $value ) {
		$is_json = false;

		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );
			if ( is_array( $decoded ) ) {
				$value   = $decoded;
				$is_json = true;
			} else {
				$value = array();
			}
		}

		if ( ! is_array( $value ) ) {
			$value = array();
		}

		$clean = array();
		foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
			$clean[ $device ] = isset( $value[ $device ] ) ? (bool) rest_sanitize_boolean( $value[ $device ] ) : true;
		}

		return $is_json ? wp_json_encode( $clean ) : $clean;
	}

endif;

/**
 * Dimensions (JSON): top/right/bottom/left + unit + linked.
 */
if ( ! function_exists( 'avozova_fm_sanitize_dimensions' ) ) :

	function avozova_fm_sanitize_dimensions( $value ) {
		$data = is_array( $value ) ? $value : json_decode( (string) $value, true );

		if ( ! is_array( $data ) ) {
			$data = array();
		}

		$out = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			$out[ $side ] = ( isset( $data[ $side ] ) && is_numeric( $data[ $side ] ) ) ? 0 + $data[ $side ] : 0;
		}

		$unit        = isset( $data['unit'] ) ? (string) $data['unit'] : 'px';
		$out['unit'] = in_array( $unit, array( 'px', 'em', 'rem', '%' ), true ) ? $unit : 'px';

		$linked        = isset( $data['linked'] ) ? (string) $data['linked'] : '0';
		$out['linked'] = ( '' !== $linked && '0' !== $linked && 'false' !== $linked ) ? '1' : '0';

		return wp_json_encode( $out );
	}

endif;

/**
 * Pick a value only from an allowed list.
 */
if ( ! function_exists( 'avozova_fm_sanitize_choice' ) ) :

	function avozova_fm_sanitize_choice( $value, $allowed, $default ) {
		$value = sanitize_key( $value );
		return in_array( $value, $allowed, true ) ? $value : $default;
	}

endif;

/**
 * Integer clamped between min and max.
 */
if ( ! function_exists( 'avozova_fm_sanitize_range' ) ) :

	function avozova_fm_sanitize_range( $value, $min, $max ) {
		return min( $max, max( $min, absint( $value ) ) );
	}

endif;

/**
 * Choice control (2 or 3 options) using the Avozova segmented radio.
 * Falls back to a normal <select> when avozova-radio.php is not loaded.
 */
if ( ! function_exists( 'avozova_fm_add_choice_control' ) ) :

	function avozova_fm_add_choice_control( $wp_customize, $control_id, $args ) {

		$count = isset( $args['choices'] ) ? count( $args['choices'] ) : 0;

		if ( 2 === $count && class_exists( 'Avozova_Radio_2_Control' ) ) {
			$wp_customize->add_control( new Avozova_Radio_2_Control( $wp_customize, $control_id, $args ) );
			return;
		}

		if ( 3 === $count && class_exists( 'Avozova_Radio_3_Control' ) ) {
			$wp_customize->add_control( new Avozova_Radio_3_Control( $wp_customize, $control_id, $args ) );
			return;
		}

		if ( $count > 3 && class_exists( 'Avozova_Radio_Control' ) ) {
			$wp_customize->add_control( new Avozova_Radio_Control( $wp_customize, $control_id, $args ) );
			return;
		}

		/* Fallback: normal dropdown */
		$args['type'] = 'select';
		$wp_customize->add_control( $control_id, $args );
	}

endif;

/**
 * Slider control (falls back to a number field).
 */
if ( ! function_exists( 'avozova_fm_add_slider_control' ) ) :

	function avozova_fm_add_slider_control( $wp_customize, $control_id, $args ) {

		if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
			$wp_customize->add_control( new AVOZOVA_Customize_Slider_Control( $wp_customize, $control_id, $args ) );
			return;
		}

		$args['type'] = 'number';
		$wp_customize->add_control( $control_id, $args );
	}

endif;

/**
 * Color control (falls back to the WordPress color picker).
 */
if ( ! function_exists( 'avozova_fm_add_color_control' ) ) :

	function avozova_fm_add_color_control( $wp_customize, $control_id, $args ) {

		if ( class_exists( 'Avozova_Color_Control' ) ) {
			$wp_customize->add_control( new Avozova_Color_Control( $wp_customize, $control_id, $args ) );
			return;
		}

		unset( $args['container_class'] );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $control_id, $args ) );
	}

endif;

/**
 * Dimensions control (falls back to a text field).
 */
if ( ! function_exists( 'avozova_fm_add_dimensions_control' ) ) :

	function avozova_fm_add_dimensions_control( $wp_customize, $control_id, $args ) {

		if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {
			$wp_customize->add_control( new AVOZOVA_Dimensions_Control( $wp_customize, $control_id, $args ) );
			return;
		}

		$args['type'] = 'text';
		$wp_customize->add_control( $control_id, $args );
	}

endif;


/* =========================================================
 * 1. FRONT-END RENDERER
 *    Called by renderer.php when case is 'footer_menu'
 * ========================================================= */

if ( ! function_exists( 'avozova_render_footer_menu' ) ) :

	/**
	 * Renders the Footer Menu element.
	 *
	 * Outputs nothing when no menu is assigned to the
	 * "Footer Menu" location.
	 *
	 * @return void
	 */
	function avozova_render_footer_menu() {

		if ( ! has_nav_menu( 'footer' ) ) {
			return;
		}

		$layout            = avozova_fm_sanitize_choice( get_theme_mod( 'avozova_footer_menu_layout', 'horizontal' ), array( 'horizontal', 'vertical' ), 'horizontal' );
		$alignment         = avozova_fm_sanitize_choice( get_theme_mod( 'avozova_footer_menu_alignment', 'left' ), array( 'left', 'center', 'right' ), 'left' );
		$separator         = avozova_fm_sanitize_choice( get_theme_mod( 'avozova_footer_menu_separator', 'none' ), array( 'none', 'line', 'dot' ), 'none' );
		$hover_style       = avozova_fm_sanitize_choice( get_theme_mod( 'avozova_footer_menu_hover_style', 'none' ), array( 'none', 'underline', 'slide' ), 'none' );
		$item_gap          = absint( get_theme_mod( 'avozova_footer_menu_gap', 20 ) );
		$device_visibility = get_theme_mod( 'avozova_footer_menu_device_visibility', array( 'desktop' => true, 'tablet' => true, 'mobile' => true ) );

		/* Control may save visibility as JSON string - decode it */
		if ( is_string( $device_visibility ) ) {
			$device_visibility = json_decode( $device_visibility, true );
		}

		$classes = array(
			'avozova-footer-menu',
			'avozova-footer-menu-wrap',
			'avozova-menu-layout-' . $layout,
			'avozova-footer-align-' . $alignment,
		);

		/* Separator: line / dot (CSS in static footer CSS). Not used in vertical layout. */
		if ( 'none' !== $separator ) {
			$classes[] = 'avozova-footer-sep-' . $separator;
		}

		/* Hover style: underline / slide */
		if ( 'none' !== $hover_style ) {
			$classes[] = 'avozova-footer-hover-' . $hover_style;
		}

		/* Device visibility */
		if ( is_array( $device_visibility ) ) {
			foreach ( $device_visibility as $device => $status ) {
				if ( ! $status ) {
					$classes[] = 'avozova-hide-' . sanitize_html_class( $device );
				}
			}
		}

		$styles = array();
		if ( $item_gap > 0 ) {
			$styles[] = '--avozova-footer-menu-gap:' . $item_gap . 'px';
		}

		$style_attr = ! empty( $styles ) ? ' style="' . esc_attr( implode( ';', $styles ) ) . '"' : '';

		?>

		<nav class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" aria-label="<?php esc_attr_e( 'Footer Menu', 'avozova' ); ?>"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already escaped above. ?>>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'menu avozova-footer-menu-list',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>

		</nav>

		<?php
	}

endif;


/* =========================================================
 * 2. FOOTER MENU SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_footer_menu_customizer' ) ) {

	function avozova_register_footer_menu_customizer( $wp_customize ) {

		/* Double-run guard */
		static $done = false;
		if ( $done ) {
			return;
		}
		$done = true;

		$section_id = 'avozova_footer_footer_menu';

		/* -----------------------------------------------------
		 * SECTION
		 * ----------------------------------------------------- */
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => __( 'Footer Menu', 'avozova' ),
				'priority' => 50,
			)
		);

		/* -----------------------------------------------------
		 * TABS (General / Design)
		 * ----------------------------------------------------- */
		$wp_customize->add_setting(
			'avozova_footer_menu_tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Tabs_Control(
					$wp_customize,
					'avozova_footer_menu_tab_state',
					array(
						'section'  => $section_id,
						'settings' => array(
							'avozova_footer_menu_tab_state',
						),
						'tabs'     => array(
							'general' => __( 'General', 'avozova' ),
							'design'  => __( 'Design', 'avozova' ),
						),
						'priority' => 5,
					)
				)
			);
		}

		/* =====================================================
		 * GENERAL TAB (priority 10 - 90)
		 * ===================================================== */

		/* 1. Configure Menu: opens the WordPress Menus panel */
		$wp_customize->add_setting(
			'avozova_footer_menu_configure_trigger',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		/* 'subpanel_id' is REQUIRED: avozova-subpanel.js reads it from
		 * data-subpanel. Without it the gear click does nothing. */
		if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_SubPanel_Trigger_Control(
					$wp_customize,
					'avozova_footer_menu_configure_trigger',
					array(
						'label'           => __( 'Configure Menu from Here', 'avozova' ),
						'section'         => $section_id,
						'subpanel_id'     => 'nav_menus',
						'container_class' => 'avozova-design-group',
						'priority'        => 10,
					)
				)
			);
		}

		/* 2. Layout (Horizontal / Vertical) - 2 choices */
		$wp_customize->add_setting(
			'avozova_footer_menu_layout',
			array(
				'default'           => 'horizontal',
				'sanitize_callback' => function ( $value ) {
					return avozova_fm_sanitize_choice( $value, array( 'horizontal', 'vertical' ), 'horizontal' );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_choice_control(
			$wp_customize,
			'avozova_footer_menu_layout',
			array(
				'section'         => $section_id,
				'label'           => __( 'Layout', 'avozova' ),
				'container_class' => 'avozova-design-group',
				'choices'         => array(
					'horizontal' => __( 'Horizontal', 'avozova' ),
					'vertical'   => __( 'Vertical', 'avozova' ),
				),
				'priority'        => 20,
			)
		);

		/* 3. Alignment (Left / Center / Right) - 3 choices */
		$wp_customize->add_setting(
			'avozova_footer_menu_alignment',
			array(
				'default'           => 'left',
				'sanitize_callback' => function ( $value ) {
					return avozova_fm_sanitize_choice( $value, array( 'left', 'center', 'right' ), 'left' );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_choice_control(
			$wp_customize,
			'avozova_footer_menu_alignment',
			array(
				'section'         => $section_id,
				'label'           => __( 'Alignment', 'avozova' ),
				'container_class' => 'avozova-design-group',
				'choices'         => array(
					'left'   => __( 'Left', 'avozova' ),
					'center' => __( 'Center', 'avozova' ),
					'right'  => __( 'Right', 'avozova' ),
				),
				'priority'        => 30,
			)
		);

		/* 4. Gap Between Items */
		$wp_customize->add_setting(
			'avozova_footer_menu_gap',
			array(
				'default'           => 20,
				'sanitize_callback' => function ( $value ) {
					return avozova_fm_sanitize_range( $value, 5, 50 );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_slider_control(
			$wp_customize,
			'avozova_footer_menu_gap',
			array(
				'label'           => __( 'Gap Between Items (px)', 'avozova' ),
				'section'         => $section_id,
				'container_class' => 'avozova-design-group',
				'input_attrs'     => array(
					'min'  => 5,
					'max'  => 50,
					'step' => 1,
				),
				'priority'        => 40,
			)
		);

		/* 5. Separator (None / Line | / Dot) - 3 choices.
		 * Shown only in the horizontal layout. */
		$wp_customize->add_setting(
			'avozova_footer_menu_separator',
			array(
				'default'           => 'none',
				'sanitize_callback' => function ( $value ) {
					return avozova_fm_sanitize_choice( $value, array( 'none', 'line', 'dot' ), 'none' );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_choice_control(
			$wp_customize,
			'avozova_footer_menu_separator',
			array(
				'section'         => $section_id,
				'label'           => __( 'Separator', 'avozova' ),
				'description'     => __( 'Between items. Works in the Horizontal layout.', 'avozova' ),
				'container_class' => 'avozova-design-group',
				'choices'         => array(
					'none' => __( 'None', 'avozova' ),
					'line' => __( 'Line', 'avozova' ),
					'dot'  => __( 'Dot', 'avozova' ),
				),
				'priority'        => 50,
			)
		);

		/* 6. Device Visibility (last in General tab) */
		$wp_customize->add_setting(
			'avozova_footer_menu_device_visibility',
			array(
				'default'           => array( 'desktop' => true, 'tablet' => true, 'mobile' => true ),
				'sanitize_callback' => 'avozova_fm_sanitize_visibility',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Device_Multi_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Device_Multi_Control(
					$wp_customize,
					'avozova_footer_menu_device_visibility',
					array(
						'label'           => __( 'Visibility', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group avozova-no-divider',
						'priority'        => 60,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_footer_menu_device_visibility',
				array(
					'type'            => 'hidden',
					'section'         => $section_id,
					'label'           => __( 'Visibility', 'avozova' ),
					'container_class' => 'avozova-design-group avozova-no-divider',
					'priority'        => 60,
				)
			);
		}

		/* =====================================================
		 * DESIGN TAB (priority 100+)
		 * Colors always stay at the top of the Design tab (theme rule)
		 * ===================================================== */

		/* Colors: Text / Link (100), Hover (110), Separator (120) */
		$colors = array(
			'avozova_footer_menu_color'           => array( __( 'Text / Link Color', 'avozova' ), 100 ),
			'avozova_footer_menu_hover_color'     => array( __( 'Hover Color', 'avozova' ), 110 ),
			'avozova_footer_menu_separator_color' => array( __( 'Separator Color', 'avozova' ), 120 ),
		);

		foreach ( $colors as $id => $cfg ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_hex_color',
					'transport'         => 'refresh',
				)
			);

			avozova_fm_add_color_control(
				$wp_customize,
				$id,
				array(
					'label'           => $cfg[0],
					'section'         => $section_id,
					'priority'        => $cfg[1],
					'container_class' => 'avozova-design-group',
				)
			);
		}

		/* Font Size */
		$wp_customize->add_setting(
			'avozova_footer_menu_font_size',
			array(
				'default'           => 14,
				'sanitize_callback' => function ( $value ) {
					return avozova_fm_sanitize_range( $value, 8, 30 );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_slider_control(
			$wp_customize,
			'avozova_footer_menu_font_size',
			array(
				'label'           => __( 'Font Size (px)', 'avozova' ),
				'section'         => $section_id,
				'container_class' => 'avozova-design-group',
				'input_attrs'     => array(
					'min'  => 8,
					'max'  => 30,
					'step' => 1,
				),
				'priority'        => 130,
			)
		);

		/* Hover Style (None / Underline / Slide) - 3 choices */
		$wp_customize->add_setting(
			'avozova_footer_menu_hover_style',
			array(
				'default'           => 'none',
				'sanitize_callback' => function ( $value ) {
					return avozova_fm_sanitize_choice( $value, array( 'none', 'underline', 'slide' ), 'none' );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_choice_control(
			$wp_customize,
			'avozova_footer_menu_hover_style',
			array(
				'section'         => $section_id,
				'label'           => __( 'Hover Style', 'avozova' ),
				'container_class' => 'avozova-design-group',
				'choices'         => array(
					'none'      => __( 'None', 'avozova' ),
					'underline' => __( 'Underline', 'avozova' ),
					'slide'     => __( 'Slide', 'avozova' ),
				),
				'priority'        => 140,
			)
		);

		/* Menu Padding (links) */
		$wp_customize->add_setting(
			'avozova_footer_menu_padding',
			array(
				'default'           => wp_json_encode( array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => '0' ) ),
				'sanitize_callback' => 'avozova_fm_sanitize_dimensions',
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_dimensions_control(
			$wp_customize,
			'avozova_footer_menu_padding',
			array(
				'label'           => __( 'Menu Padding', 'avozova' ),
				'section'         => $section_id,
				'priority'        => 150,
				'container_class' => 'avozova-design-group',
			)
		);

		/* Menu Margin (whole menu) */
		$wp_customize->add_setting(
			'avozova_footer_menu_margin',
			array(
				'default'           => wp_json_encode( array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => '0' ) ),
				'sanitize_callback' => 'avozova_fm_sanitize_dimensions',
				'transport'         => 'refresh',
			)
		);

		avozova_fm_add_dimensions_control(
			$wp_customize,
			'avozova_footer_menu_margin',
			array(
				'label'           => __( 'Menu Margin', 'avozova' ),
				'section'         => $section_id,
				'priority'        => 160,
				'container_class' => 'avozova-design-group avozova-no-divider',
			)
		);

	}
}

add_action( 'customize_register', 'avozova_register_footer_menu_customizer', 20 );


/* =========================================================
 * 3. DIVIDER UNDER EACH SETTING (Customizer panel CSS)
 *    Core controls ignore 'container_class', so the divider is
 *    applied by CSS scoped to this section only.
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_menu_divider_css' ) ) {

	function avozova_footer_menu_divider_css() {
		$s = '#sub-accordion-section-avozova_footer_footer_menu';
		?>
		<style id="avozova-footer-menu-dividers">
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string. ?> .customize-control {
				padding-bottom: 14px;
				margin-bottom: 14px;
				border-bottom: 1px solid #e0e0e0;
			}
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> .customize-control.avozova-no-divider,
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> #customize-control-avozova_footer_menu_tab_state,
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> #customize-control-avozova_footer_menu_device_visibility,
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> #customize-control-avozova_footer_menu_margin {
				border-bottom: 0;
				margin-bottom: 0;
				padding-bottom: 0;
			}
		</style>
		<?php
	}
}

add_action( 'customize_controls_print_styles', 'avozova_footer_menu_divider_css' );