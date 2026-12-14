<?php
/**
 * File: inc/customizer/header/elements/primary-menu.php
 *
 * Avozova Theme - Primary Menu Element
 *
 * file name - primary-menu.php
 *
 * Contains:
 *  1. Sanitize helpers
 *  2. Front-end render function called by renderer.php (avozova_render_primary_menu)
 *  3. Customizer section + controls (gear opens this section)
 *  4. Divider CSS for the Customizer panel
 *
 * The gear ("Configure Menu from Here") uses Avozova_SubPanel_Trigger_Control;
 * its click is handled by assets/js/avozova-subpanel.js.
 *
 * Choice settings (Item Style, Icon Style, Submenu Animation, Hover Style)
 * use the segmented radio controls from avozova-radio.php:
 *  - 2 choices -> Avozova_Radio_2_Control
 *  - 3 choices -> Avozova_Radio_3_Control
 * If avozova-radio.php is not loaded, a normal <select> is used instead.
 *
 * Submenu Animation is a Drawer (avozova-drawer.php) with the radio field
 * helper (avozova_render_radio_field) inside, because more animation types
 * will be added. Types live in avozova_pm_submenu_animation_choices().
 *
 * Dropdown look settings (they switch parts of the boxed + / - style):
 *  General tab (structure):
 *  - avozova_primary_menu_item_style  boxed | plain
 *  - avozova_primary_menu_icon_style  box | plain | none
 *  Design tab (look):
 *  - avozova_primary_menu_icon_fill   on | off (hover / open fill)
 *  - avozova_primary_menu_icon_size   19-41px, always odd
 *  - avozova_primary_menu_icon_color  hex or empty (= link color)
 * They are turned into <body> classes and CSS variables by
 * dynamic-css/header/primary-menu.php, and styled in
 * header-elements.css (sections 1.7 - 1.9).
 *
 * NOT in this file:
 *  - Default (static) CSS        -> header-elements.css (section 1)
 *  - Front-end dynamic CSS       -> dynamic-css/header/primary-menu.php
 *  - Dropdown click script       -> script.js (section: Primary Menu Dropdown)
 *
 * Section ID must match builder.php gear link:
 * 'avozova_header_' . 'primary_menu' = avozova_header_primary_menu
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================
 * 0. SANITIZE HELPERS
 * ========================================================= */

/**
 * Device visibility: accepts array OR JSON string.
 * Returns the same type it received (array -> array, JSON -> JSON).
 */
if ( ! function_exists( 'avozova_pm_sanitize_visibility' ) ) :

	function avozova_pm_sanitize_visibility( $value ) {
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
if ( ! function_exists( 'avozova_pm_sanitize_dimensions' ) ) :

	function avozova_pm_sanitize_dimensions( $value ) {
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
if ( ! function_exists( 'avozova_pm_sanitize_choice' ) ) :

	function avozova_pm_sanitize_choice( $value, $allowed, $default ) {
		$value = sanitize_key( $value );
		return in_array( $value, $allowed, true ) ? $value : $default;
	}

endif;

/**
 * Integer clamped between min and max.
 */
if ( ! function_exists( 'avozova_pm_sanitize_range' ) ) :

	function avozova_pm_sanitize_range( $value, $min, $max ) {
		return min( $max, max( $min, absint( $value ) ) );
	}

endif;

/**
 * Dropdown icon size: 19-41px, always an ODD number.
 * An odd size keeps the + / - exactly centered in its box
 * (see header-elements.css section 1.7).
 */
if ( ! function_exists( 'avozova_pm_sanitize_icon_size' ) ) :

	function avozova_pm_sanitize_icon_size( $value ) {
		$value = min( 41, max( 19, absint( $value ) ) );
		return ( 0 === $value % 2 ) ? $value + 1 : $value;
	}

endif;

/**
 * Submenu animation types (single source of truth).
 * To add a new type: add it here, then add its CSS class
 * 'avozova-submenu-anim-{key}' in header-elements.css (section 1.5).
 * The Customizer list, the sanitize check and the front-end class
 * all read from this one list.
 */
if ( ! function_exists( 'avozova_pm_submenu_animation_choices' ) ) :

	function avozova_pm_submenu_animation_choices() {
		return array(
			'none'       => __( 'None', 'avozova' ),
			'fade'       => __( 'Fade', 'avozova' ),
			'slide-down' => __( 'Slide Down', 'avozova' ),
			'scale'      => __( 'Scale', 'avozova' ),
			'flip'       => __( 'Flip', 'avozova' ),
		);
	}

endif;

/**
 * Add a choice control (2 or 3 options) using the Avozova segmented radio.
 * Falls back to a normal <select> when avozova-radio.php is not loaded.
 *
 * $choices must hold exactly 2 or 3 items to use the segmented radio;
 * any other count uses the standard Avozova_Radio_Control list.
 */
if ( ! function_exists( 'avozova_pm_add_choice_control' ) ) :

	function avozova_pm_add_choice_control( $wp_customize, $control_id, $args ) {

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


/* =========================================================
 * 1. FRONT-END RENDERER
 *    Called by renderer.php when case is 'primary_menu'
 * ========================================================= */

if ( ! function_exists( 'avozova_render_primary_menu' ) ) :

	function avozova_render_primary_menu() {
		$location          = sanitize_key( get_theme_mod( 'avozova_primary_menu_location', 'primary' ) );
		$alignment         = get_theme_mod( 'avozova_primary_menu_alignment', 'center' );
		$submenu_width     = absint( get_theme_mod( 'avozova_primary_menu_submenu_width', 180 ) );
		$submenu_divider   = get_theme_mod( 'avozova_primary_menu_submenu_divider', false );
		$hover_style       = sanitize_key( get_theme_mod( 'avozova_primary_menu_hover_style', 'none' ) );
		$submenu_anim      = sanitize_key( get_theme_mod( 'avozova_primary_menu_submenu_animation', 'none' ) );
		$device_visibility = get_theme_mod( 'avozova_primary_menu_device_visibility', array( 'desktop' => true, 'tablet' => true, 'mobile' => true ) );

		/* Control may save visibility as JSON string - decode it */
		if ( is_string( $device_visibility ) ) {
			$device_visibility = json_decode( $device_visibility, true );
		}

		$classes = array(
			'avozova-primary-menu-wrap',
			'avozova-align-' . sanitize_html_class( $alignment ),
		);

		if ( $submenu_divider ) {
			$classes[] = 'avozova-submenu-divider';
		}

		/* Hover style: slide / zoom (CSS in header-elements.css 1.6) */
		if ( in_array( $hover_style, array( 'slide', 'zoom' ), true ) ) {
			$classes[] = 'avozova-hover-' . $hover_style;
		}

		/* Submenu animation: any type from avozova_pm_submenu_animation_choices()
		 * except 'none' (CSS in header-elements.css 1.5) */
		$anim_choices = avozova_pm_submenu_animation_choices();
		if ( 'none' !== $submenu_anim && isset( $anim_choices[ $submenu_anim ] ) ) {
			$classes[] = 'avozova-submenu-anim-' . $submenu_anim;
		}

		/* Device visibility (CSS in header-elements.css section 6) */
		if ( is_array( $device_visibility ) ) {
			foreach ( $device_visibility as $device => $status ) {
				if ( ! $status ) {
					$classes[] = 'avozova-hide-' . sanitize_html_class( $device );
				}
			}
		}

		$styles = array();
		if ( $submenu_width > 0 ) {
			$styles[] = '--avozova-submenu-width:' . $submenu_width . 'px';
		}

		$style_attr = ! empty( $styles ) ? ' style="' . esc_attr( implode( ';', $styles ) ) . '"' : '';
		?>
		<nav class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already escaped above. ?> aria-label="<?php esc_attr_e( 'Primary Menu', 'avozova' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'avozova-menu',
				'fallback_cb'    => false,
			) );
			?>
		</nav>
		<?php
	}

endif;


/* =========================================================
 * 2. PRIMARY MENU SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_primary_menu_customizer' ) ) {

	function avozova_register_primary_menu_customizer( $wp_customize ) {

		/* Double-run guard (loader + own hook) */
		static $done = false;
		if ( $done ) {
			return;
		}
		$done = true;

		$section_id = 'avozova_header_primary_menu';

		/* -----------------------------------------------------
		 * SECTION
		 * ----------------------------------------------------- */
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => __( 'Primary Menu', 'avozova' ),
				'priority' => 50,
			)
		);

		/* -----------------------------------------------------
		 * TABS (General / Design)
		 * ----------------------------------------------------- */
		$wp_customize->add_setting(
			'avozova_primary_menu_tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Tabs_Control(
					$wp_customize,
					'avozova_primary_menu_tab_state',
					array(
						'section'  => $section_id,
						'settings' => array(
							'avozova_primary_menu_tab_state',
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
		 * GENERAL TAB
		 * ===================================================== */

		/* 1. Configure Menu: opens the WordPress Menus panel */
		$wp_customize->add_setting(
			'avozova_primary_menu_configure_trigger',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		/* 'subpanel_id' is REQUIRED: avozova-subpanel.js reads it from
		 * data-subpanel. Without it the gear click does nothing.
		 * Allowed values: a section ID, a panel ID, or a JS shortcut.
		 *   'nav_menus'                      = WordPress Menus panel
		 *   'avozova_primary_menu_shortcut'  = menu assigned to the
		 *                                      Primary location (needs the
		 *                                      small avozova-subpanel.js change) */
		if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_SubPanel_Trigger_Control(
					$wp_customize,
					'avozova_primary_menu_configure_trigger',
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

		/* 2. Submenu Width */
		$wp_customize->add_setting(
			'avozova_primary_menu_submenu_width',
			array(
				'default'           => 180,
				'sanitize_callback' => function ( $value ) {
					return avozova_pm_sanitize_range( $value, 100, 400 );
				},
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Customize_Slider_Control(
					$wp_customize,
					'avozova_primary_menu_submenu_width',
					array(
						'label'           => __( 'Width', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group',
						'input_attrs'     => array(
							'min'  => 100,
							'max'  => 400,
							'step' => 1,
						),
						'priority'        => 20,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_submenu_width',
				array(
					'type'            => 'number',
					'section'         => $section_id,
					'label'           => __( 'Width', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'input_attrs'     => array(
						'min'  => 100,
						'max'  => 400,
						'step' => 1,
					),
					'priority'        => 20,
				)
			);
		}

		/* 3. Submenu Item Divider */
		$wp_customize->add_setting(
			'avozova_primary_menu_submenu_divider',
			array(
				'default'           => false,
				'sanitize_callback' => 'rest_sanitize_boolean',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Toggle_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Toggle_Control(
					$wp_customize,
					'avozova_primary_menu_submenu_divider',
					array(
						'label'           => __( 'Item Divider', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group',
						'input_attrs'     => array(
							'toggle_style' => 'pill',
							'toggle_size'  => 'medium',
						),
						'priority'        => 30,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_submenu_divider',
				array(
					'type'            => 'checkbox',
					'section'         => $section_id,
					'label'           => __( 'Item Divider', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'priority'        => 30,
				)
			);
		}

		/* 4. Menu Item Style: boxed (each item in its own sharp box)
		 * or plain (text only). A layout choice, so it lives in General.
		 * 2 choices -> Avozova_Radio_2_Control.
		 * CSS: header-elements.css 1.8 / 1.9. */
		$wp_customize->add_setting(
			'avozova_primary_menu_item_style',
			array(
				'default'           => 'boxed',
				'sanitize_callback' => function ( $value ) {
					return avozova_pm_sanitize_choice( $value, array( 'boxed', 'plain' ), 'boxed' );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_pm_add_choice_control(
			$wp_customize,
			'avozova_primary_menu_item_style',
			array(
				'section'         => $section_id,
				'label'           => __( 'Menu Item Style', 'avozova' ),
				'container_class' => 'avozova-design-group',
				'choices'         => array(
					'boxed' => __( 'Boxed', 'avozova' ),
					'plain' => __( 'Plain', 'avozova' ),
				),
				'priority'        => 32,
			)
		);

		/* 5. Dropdown Icon Style: box + / - , plain + / - (no box) or none.
		 * A structure choice, so it lives in General.
		 * 3 choices -> Avozova_Radio_3_Control (labels kept short to fit).
		 * CSS: header-elements.css 1.7 / 1.9. */
		$wp_customize->add_setting(
			'avozova_primary_menu_icon_style',
			array(
				'default'           => 'box',
				'sanitize_callback' => function ( $value ) {
					return avozova_pm_sanitize_choice( $value, array( 'box', 'plain', 'none' ), 'box' );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_pm_add_choice_control(
			$wp_customize,
			'avozova_primary_menu_icon_style',
			array(
				'section'         => $section_id,
				'label'           => __( 'Dropdown Icon Style', 'avozova' ),
				'description'     => __( 'Box: + / - inside a box. Plain: + / - without a box.', 'avozova' ),
				'container_class' => 'avozova-design-group',
				'choices'         => array(
					'box'   => __( 'Box', 'avozova' ),
					'plain' => __( 'Plain', 'avozova' ),
					'none'  => __( 'None', 'avozova' ),
				),
				'priority'        => 35,
			)
		);

		/* 6. Device Visibility (Last in General Tab) */
		$wp_customize->add_setting(
			'avozova_primary_menu_device_visibility',
			array(
				'default'           => array( 'desktop' => true, 'tablet' => true, 'mobile' => true ),
				'sanitize_callback' => 'avozova_pm_sanitize_visibility',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Device_Multi_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Device_Multi_Control(
					$wp_customize,
					'avozova_primary_menu_device_visibility',
					array(
						'label'           => __( 'Visibility', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group avozova-no-divider',
						'priority'        => 40,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_device_visibility',
				array(
					'type'            => 'hidden',
					'section'         => $section_id,
					'label'           => __( 'Visibility', 'avozova' ),
					'container_class' => 'avozova-design-group avozova-no-divider',
					'priority'        => 40,
				)
			);
		}


		/* =====================================================
		 * DESIGN TAB. Shown in priority order: Colors first (100-130), then Size (140-150), then Dimensions
		 * (160-190), followed by the remaining visual options (200-230).
		 * Colors always stay at the top of the Design tab (theme rule)
		 * ===================================================== */

		/* [After Dimensions] Menu Hover Style
		 * 3 choices -> Avozova_Radio_3_Control. */
		$wp_customize->add_setting(
			'avozova_primary_menu_hover_style',
			array(
				'default'           => 'none',
				'sanitize_callback' => function ( $value ) {
					return avozova_pm_sanitize_choice( $value, array( 'none', 'slide', 'zoom' ), 'none' );
				},
				'transport'         => 'refresh',
			)
		);

		avozova_pm_add_choice_control(
			$wp_customize,
			'avozova_primary_menu_hover_style',
			array(
				'section'         => $section_id,
				'label'           => __( 'Menu Hover Style', 'avozova' ),
				'container_class' => 'avozova-design-group',
				'choices'         => array(
					'none'  => __( 'None', 'avozova' ),
					'slide' => __( 'Slide', 'avozova' ),
					'zoom'  => __( 'Zoom', 'avozova' ),
				),
				'priority'        => 200,
			)
		);

		/* [Colors 1-2] Text / Link Color, then Submenu Background */
		$colors = array(
			'avozova_primary_menu_color'      => array( __( 'Text / Link Color', 'avozova' ), '', 100 ),
			'avozova_primary_menu_submenu_bg' => array( __( 'Submenu Background', 'avozova' ), '', 110 ),
		);

		foreach ( $colors as $id => $cfg ) {
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $cfg[1],
					'sanitize_callback' => 'sanitize_hex_color',
					'transport'         => 'refresh',
				)
			);

			if ( class_exists( 'Avozova_Color_Control' ) ) {
				$wp_customize->add_control(
					new Avozova_Color_Control(
						$wp_customize,
						$id,
						array(
							'label'           => $cfg[0],
							'section'         => $section_id,
							'priority'        => $cfg[2],
							'container_class' => 'avozova-design-group',
						)
					)
				);
			} else {
				$wp_customize->add_control(
					new WP_Customize_Color_Control(
						$wp_customize,
						$id,
						array(
							'label'    => $cfg[0],
							'section'  => $section_id,
							'priority' => $cfg[2],
						)
					)
				);
			}
		}

		/* [Size 1] Font Size */
		$wp_customize->add_setting(
			'avozova_primary_menu_font_size',
			array(
				'default'           => 16,
				'sanitize_callback' => function ( $value ) {
					return avozova_pm_sanitize_range( $value, 8, 40 );
				},
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Customize_Slider_Control(
					$wp_customize,
					'avozova_primary_menu_font_size',
					array(
						'label'           => __( 'Font Size (px)', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group',
						'input_attrs'     => array(
							'min'  => 8,
							'max'  => 40,
							'step' => 1,
						),
						'priority'        => 140,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_font_size',
				array(
					'type'            => 'number',
					'section'         => $section_id,
					'label'           => __( 'Font Size (px)', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'input_attrs'     => array(
						'min'  => 8,
						'max'  => 40,
						'step' => 1,
					),
					'priority'        => 140,
				)
			);
		}

		/* [Dimensions 1-2] Margin, then Padding */
		$wp_customize->add_setting(
			'avozova_primary_menu_padding',
			array(
				'default'           => wp_json_encode( array( 'top' => 8, 'right' => 12, 'bottom' => 8, 'left' => 12, 'unit' => 'px', 'linked' => '0' ) ),
				'sanitize_callback' => 'avozova_pm_sanitize_dimensions',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Dimensions_Control(
					$wp_customize,
					'avozova_primary_menu_padding',
					array(
						'label'           => __( 'Menu Padding', 'avozova' ),
						'section'         => $section_id,
						'priority'        => 170,
						'container_class' => 'avozova-design-group',
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_padding',
				array(
					'type'            => 'text',
					'section'         => $section_id,
					'label'           => __( 'Menu Padding', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'priority'        => 170,
				)
			);
		}

		$wp_customize->add_setting(
			'avozova_primary_menu_margin',
			array(
				'default'           => wp_json_encode( array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => '0' ) ),
				'sanitize_callback' => 'avozova_pm_sanitize_dimensions',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Dimensions_Control(
					$wp_customize,
					'avozova_primary_menu_margin',
					array(
						'label'           => __( 'Menu Margin', 'avozova' ),
						'section'         => $section_id,
						'priority'        => 160,
						'container_class' => 'avozova-design-group',
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_margin',
				array(
					'type'            => 'text',
					'section'         => $section_id,
					'label'           => __( 'Menu Margin', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'priority'        => 160,
				)
			);
		}

		/* [After Dimensions] Submenu Animation
		 * More animation types will be added, so this is a Drawer (gear opens
		 * the list) with the Avozova radio field inside it.
		 * Types come from avozova_pm_submenu_animation_choices(). */
		$wp_customize->add_setting(
			'avozova_primary_menu_submenu_animation',
			array(
				'default'           => 'none',
				'sanitize_callback' => function ( $value ) {
					return avozova_pm_sanitize_choice(
						$value,
						array_keys( avozova_pm_submenu_animation_choices() ),
						'none'
					);
				},
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Drawer_Control' ) && function_exists( 'avozova_render_radio_field' ) ) {
			$wp_customize->add_control(
				new Avozova_Drawer_Control(
					$wp_customize,
					'avozova_primary_menu_submenu_animation',
					array(
						'label'           => __( 'Submenu Animation', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group',
						'drawer_content'  => function () {
							avozova_render_radio_field(
								'avozova_primary_menu_submenu_animation',
								avozova_pm_submenu_animation_choices(),
								__( 'Animation Type', 'avozova' )
							);
						},
						'priority'        => 210,
					)
				)
			);
		} else {
			/* Fallback: radio list (or normal select) without the drawer */
			avozova_pm_add_choice_control(
				$wp_customize,
				'avozova_primary_menu_submenu_animation',
				array(
					'section'         => $section_id,
					'label'           => __( 'Submenu Animation', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'choices'         => avozova_pm_submenu_animation_choices(),
					'priority'        => 210,
				)
			);
		}

		/* [After Dimensions] Submenu Top Offset */
		$wp_customize->add_setting(
			'avozova_primary_menu_submenu_top_offset',
			array(
				'default'           => 0,
				'sanitize_callback' => function ( $value ) {
					return avozova_pm_sanitize_range( $value, 0, 100 );
				},
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Customize_Slider_Control(
					$wp_customize,
					'avozova_primary_menu_submenu_top_offset',
					array(
						'label'           => __( 'Top Offset', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group',
						'input_attrs'     => array(
							'min'  => 0,
							'max'  => 100,
							'step' => 1,
						),
						'priority'        => 220,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_submenu_top_offset',
				array(
					'type'            => 'number',
					'section'         => $section_id,
					'label'           => __( 'Top Offset', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'input_attrs'     => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
					'priority'        => 220,
				)
			);
		}

		/* [Dimensions 3] Border Width */
		$wp_customize->add_setting(
			'avozova_primary_menu_border_width',
			array(
				'default'           => wp_json_encode( array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => '1' ) ),
				'sanitize_callback' => 'avozova_pm_sanitize_dimensions',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Dimensions_Control(
					$wp_customize,
					'avozova_primary_menu_border_width',
					array(
						'label'           => __( 'Border Width', 'avozova' ),
						'section'         => $section_id,
						'priority'        => 180,
						'container_class' => 'avozova-design-group',
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_border_width',
				array(
					'type'            => 'text',
					'section'         => $section_id,
					'label'           => __( 'Border Width', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'priority'        => 180,
				)
			);
		}

		/* [Colors 3] Border Color */
		$wp_customize->add_setting(
			'avozova_primary_menu_border_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					'avozova_primary_menu_border_color',
					array(
						'label'           => __( 'Border Color', 'avozova' ),
						'section'         => $section_id,
						'priority'        => 120,
						'container_class' => 'avozova-design-group',
					)
				)
			);
		} else {
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'avozova_primary_menu_border_color',
					array(
						'label'    => __( 'Border Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 120,
					)
				)
			);
		}

		/* [Dimensions 4] Border Radius */
		$wp_customize->add_setting(
			'avozova_primary_menu_border_radius',
			array(
				'default'           => wp_json_encode( array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'linked' => '1' ) ),
				'sanitize_callback' => 'avozova_pm_sanitize_dimensions',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Dimensions_Control(
					$wp_customize,
					'avozova_primary_menu_border_radius',
					array(
						'label'           => __( 'Border Radius', 'avozova' ),
						'section'         => $section_id,
						'priority'        => 190,
						'container_class' => 'avozova-design-group',
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_border_radius',
				array(
					'type'            => 'text',
					'section'         => $section_id,
					'label'           => __( 'Border Radius', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'priority'        => 190,
				)
			);
		}

		/* [After Dimensions] Icon Fill: light fill on hover, solid fill when open
		 * (only visible with the Box icon style). */
		$wp_customize->add_setting(
			'avozova_primary_menu_icon_fill',
			array(
				'default'           => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Toggle_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Toggle_Control(
					$wp_customize,
					'avozova_primary_menu_icon_fill',
					array(
						'label'           => __( 'Fill icon box on hover / open', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group',
						'input_attrs'     => array(
							'toggle_style' => 'pill',
							'toggle_size'  => 'medium',
						),
						'priority'        => 230,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_icon_fill',
				array(
					'type'            => 'checkbox',
					'section'         => $section_id,
					'label'           => __( 'Fill icon box on hover / open', 'avozova' ),
					'container_class' => 'avozova-design-group',
					'priority'        => 230,
				)
			);
		}

		/* [Size 2] Dropdown Icon Size (odd numbers only: 19, 21 ... 41) */
		$wp_customize->add_setting(
			'avozova_primary_menu_icon_size',
			array(
				'default'           => 23,
				'sanitize_callback' => 'avozova_pm_sanitize_icon_size',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
			$wp_customize->add_control(
				new AVOZOVA_Customize_Slider_Control(
					$wp_customize,
					'avozova_primary_menu_icon_size',
					array(
						'label'           => __( 'Dropdown Icon Size (px)', 'avozova' ),
						'section'         => $section_id,
						'container_class' => 'avozova-design-group avozova-no-divider',
						'input_attrs'     => array(
							'min'  => 19,
							'max'  => 41,
							'step' => 2,
						),
						'priority'        => 150,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				'avozova_primary_menu_icon_size',
				array(
					'type'            => 'number',
					'section'         => $section_id,
					'label'           => __( 'Dropdown Icon Size (px)', 'avozova' ),
					'container_class' => 'avozova-design-group avozova-no-divider',
					'input_attrs'     => array(
						'min'  => 19,
						'max'  => 41,
						'step' => 2,
					),
					'priority'        => 150,
				)
			);
		}

		/* [Colors 4] Dropdown Icon Color (empty = same as the link color) */
		$wp_customize->add_setting(
			'avozova_primary_menu_icon_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'Avozova_Color_Control' ) ) {
			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					'avozova_primary_menu_icon_color',
					array(
						'label'           => __( 'Dropdown Icon Color', 'avozova' ),
						'section'         => $section_id,
						'priority'        => 130,
						'container_class' => 'avozova-design-group',
					)
				)
			);
		} else {
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'avozova_primary_menu_icon_color',
					array(
						'label'    => __( 'Dropdown Icon Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 130,
					)
				)
			);
		}
	}
}

add_action( 'customize_register', 'avozova_register_primary_menu_customizer', 20 );


/* =========================================================
 * 3. DIVIDER UNDER EACH SETTING (Customizer panel CSS)
 *    Core controls ignore 'container_class', so the divider is
 *    applied by CSS scoped to this section only.
 * ========================================================= */

if ( ! function_exists( 'avozova_primary_menu_divider_css' ) ) {

	function avozova_primary_menu_divider_css() {
		$s = '#sub-accordion-section-avozova_header_primary_menu';
		?>
		<style id="avozova-primary-menu-dividers">
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static string. ?> .customize-control {
				padding-bottom: 14px;
				margin-bottom: 14px;
				border-bottom: 1px solid #e0e0e0;
			}
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> .customize-control.avozova-no-divider,
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> #customize-control-avozova_primary_menu_tab_state,
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> #customize-control-avozova_primary_menu_device_visibility,
			<?php echo $s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> #customize-control-avozova_primary_menu_icon_size {
				border-bottom: 0;
				margin-bottom: 0;
				padding-bottom: 0;
			}
		</style>
		<?php
	}
}

add_action( 'customize_controls_print_styles', 'avozova_primary_menu_divider_css' );