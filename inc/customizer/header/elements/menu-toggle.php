<?php
/**
 * File: inc/customizer/header/elements/menu-toggle.php
 *
 * Avozova Theme - Header Menu Toggle Element
 *
 * Contains:
 * 1. Presets
 * 2. Sanitize callbacks
 * 3. Content helpers
 * 4. Front-end renderer
 * 5. Customizer registration helpers
 * 6. Customizer section and controls
 *
 * Off-Canvas integration:
 * - Adds data-avozova-off-canvas-open to the toggle button.
 * - Uses avozova-off-canvas as the default aria-controls target.
 * - Keeps aria-expanded available for the frontend JavaScript.
 *
 * Existing presets and design controls are preserved.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. PRESETS
 * ========================================================= */

if ( ! function_exists( 'avozova_menu_toggle_get_presets' ) ) {

	function avozova_menu_toggle_get_presets() {

		$svg_open  = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
		$svg_close = '</svg>';

		$presets = array(

			'classic' => array(
				'label'     => __( 'Classic', 'avozova' ),
				'has_label' => false,
				'x'         => true,
				'icon'      => $svg_open . '<rect x="1.5" y="1.5" width="13" height="13" rx="3" stroke="currentColor" stroke-width="1.2"/><rect x="4" y="5" width="8" height="1.4" rx=".7" fill="currentColor"/><rect x="4" y="7.3" width="8" height="1.4" rx=".7" fill="currentColor"/><rect x="4" y="9.6" width="8" height="1.4" rx=".7" fill="currentColor"/>' . $svg_close,
				'css'       => '',
			),

			'staggered' => array(
				'label'     => __( 'Staggered', 'avozova' ),
				'has_label' => false,
				'x'         => true,
				'icon'      => $svg_open . '<rect x="1.5" y="1.5" width="13" height="13" rx="3" stroke="currentColor" stroke-width="1.2"/><rect x="4" y="5" width="8" height="1.4" rx=".7" fill="currentColor"/><rect x="4" y="7.3" width="5.6" height="1.4" rx=".7" fill="currentColor"/><rect x="4" y="9.6" width="3.6" height="1.4" rx=".7" fill="currentColor"/>' . $svg_close,
				'css'       => '{b} .avozova-menu-icon i:nth-child(2){width:70%;}'
							. '{b} .avozova-menu-icon i:nth-child(3){width:45%;}',
			),

			'circle' => array(
				'label'     => __( 'Circle', 'avozova' ),
				'has_label' => false,
				'x'         => true,
				'icon'      => $svg_open . '<circle cx="8" cy="8" r="6.9" stroke="currentColor" stroke-width="1.2"/><rect x="4.5" y="5" width="7" height="1.4" rx=".7" fill="currentColor"/><rect x="4.5" y="7.3" width="7" height="1.4" rx=".7" fill="currentColor"/><rect x="4.5" y="9.6" width="7" height="1.4" rx=".7" fill="currentColor"/>' . $svg_close,
				'css'       => '{b}{border-radius:50%;}',
			),

			'minimal' => array(
				'label'     => __( 'Minimal', 'avozova' ),
				'has_label' => false,
				'x'         => true,
				'icon'      => $svg_open . '<rect x="2" y="3.5" width="12" height="2" rx="1" fill="currentColor"/><rect x="2" y="7" width="12" height="2" rx="1" fill="currentColor"/><rect x="2" y="10.5" width="12" height="2" rx="1" fill="currentColor"/>' . $svg_close,
				'css'       => '{b}{background-color:transparent;border-color:transparent;}'
							. '{b}:hover{background-color:transparent;border-color:transparent;transform:none;color:var(--avozova-color-primary);}',
			),

			'text' => array(
				'label'     => __( 'Text Only', 'avozova' ),
				'has_label' => true,
				'x'         => false,
				'icon'      => $svg_open . '<rect x="1.5" y="1.5" width="13" height="13" rx="3" stroke="currentColor" stroke-width="1.2"/><path d="M5 11V5.5l3 3 3-3V11" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>' . $svg_close,
				'css'       => '{b}{width:auto;padding:0 16px;gap:8px;border-radius:10px;}'
							. '{b} .avozova-menu-icon{display:none;}',
			),

			'icon-text' => array(
				'label'     => __( 'Icon + Text', 'avozova' ),
				'has_label' => true,
				'x'         => true,
				'icon'      => $svg_open . '<rect x="1.5" y="4" width="7" height="1.6" rx=".8" fill="currentColor"/><rect x="1.5" y="7.2" width="7" height="1.6" rx=".8" fill="currentColor"/><rect x="1.5" y="10.4" width="7" height="1.6" rx=".8" fill="currentColor"/><rect x="10.5" y="7.2" width="4" height="1.6" rx=".8" fill="currentColor"/>' . $svg_close,
				'css'       => '{b}{width:auto;padding:0 16px;gap:8px;border-radius:10px;}',
			),
		);

		return apply_filters( 'avozova_menu_toggle_presets', $presets );
	}
}


/* =========================================================
 * 2. SANITIZE CALLBACKS
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_menu_toggle_style' ) ) {

	function avozova_sanitize_menu_toggle_style( $value ) {

		$value = sanitize_key( (string) $value );

		if ( 'hamburger' === $value ) {
			return 'classic';
		}

		$presets = avozova_menu_toggle_get_presets();

		return isset( $presets[ $value ] ) ? $value : 'classic';
	}
}

if ( ! function_exists( 'avozova_menu_toggle_clamp_int' ) ) {

	function avozova_menu_toggle_clamp_int( $value, $min, $max, $default ) {

		$value = absint( $value );

		if ( 0 === $value ) {
			return $default;
		}

		return min( $max, max( $min, $value ) );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_size' ) ) {

	function avozova_sanitize_menu_toggle_size( $value ) {
		return avozova_menu_toggle_clamp_int( $value, 12, 40, 18 );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_bar' ) ) {

	function avozova_sanitize_menu_toggle_bar( $value ) {
		return avozova_menu_toggle_clamp_int( $value, 1, 8, 2 );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_gap' ) ) {

	function avozova_sanitize_menu_toggle_gap( $value ) {
		return avozova_menu_toggle_clamp_int( $value, 2, 16, 4 );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_label_size' ) ) {

	function avozova_sanitize_menu_toggle_label_size( $value ) {
		return avozova_menu_toggle_clamp_int( $value, 8, 40, 14 );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_label' ) ) {

	function avozova_sanitize_menu_toggle_label( $value ) {
		return function_exists( 'mb_substr' )
			? mb_substr( sanitize_text_field( (string) $value ), 0, 40 )
			: substr( sanitize_text_field( (string) $value ), 0, 40 );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_checkbox' ) ) {

	function avozova_sanitize_menu_toggle_checkbox( $value ) {
		return ( true === $value || 1 === $value || '1' === $value || 'true' === $value ) ? 1 : 0;
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_visibility' ) ) {

	function avozova_sanitize_menu_toggle_visibility( $value ) {

		$devices = is_array( $value ) ? $value : explode( ',', (string) $value );

		$devices = array_map( 'trim', $devices );

		$devices = array_values(
			array_unique(
				array_intersect( $devices, array( 'desktop', 'tablet', 'mobile' ) )
			)
		);

		return implode( ',', $devices );
	}
}

if ( ! function_exists( 'avozova_menu_toggle_clean_dimensions' ) ) {

	function avozova_menu_toggle_clean_dimensions( $value, $allow_negative, $allowed_units = array( 'px', 'em', 'rem', '%' ) ) {

		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );

			if ( is_array( $decoded ) ) {
				$value = $decoded;
			}
		}

		if ( is_numeric( $value ) ) {
			$number = (string) $value;

			$value = array(
				'top'    => $number,
				'right'  => $number,
				'bottom' => $number,
				'left'   => $number,
				'unit'   => 'px',
				'linked' => '1',
			);
		}

		if ( ! is_array( $value ) ) {
			return array();
		}

		$unit = isset( $value['unit'] ) ? (string) $value['unit'] : $allowed_units[0];

		if ( ! in_array( $unit, $allowed_units, true ) ) {
			$unit = $allowed_units[0];
		}

		$min    = $allow_negative ? -1000 : 0;
		$result = array();

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			$raw = isset( $value[ $side ] ) ? trim( (string) $value[ $side ] ) : '';

			if ( '' === $raw || ! is_numeric( $raw ) ) {
				$result[ $side ] = '';
				continue;
			}

			$result[ $side ] = (string) round(
				max( $min, min( 1000, (float) $raw ) ),
				2
			);
		}

		$result['unit']   = $unit;
		$result['linked'] = ( isset( $value['linked'] ) && '1' === (string) $value['linked'] ) ? '1' : '0';

		return $result;
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_margin' ) ) {

	function avozova_sanitize_menu_toggle_margin( $value ) {
		return avozova_menu_toggle_clean_dimensions( $value, true );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_padding' ) ) {

	function avozova_sanitize_menu_toggle_padding( $value ) {
		return avozova_menu_toggle_clean_dimensions( $value, false );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_border_width' ) ) {

	function avozova_sanitize_menu_toggle_border_width( $value ) {
		return avozova_menu_toggle_clean_dimensions( $value, false, array( 'px', 'em', 'rem' ) );
	}
}

if ( ! function_exists( 'avozova_sanitize_menu_toggle_border_radius' ) ) {

	function avozova_sanitize_menu_toggle_border_radius( $value ) {
		return avozova_menu_toggle_clean_dimensions( $value, false, array( 'px', 'em', 'rem', '%' ) );
	}
}


/* =========================================================
 * 3. CONTENT HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_menu_toggle_register_translation' ) ) {

	function avozova_menu_toggle_register_translation() {

		$label = (string) get_theme_mod( 'avozova_menu_toggle_label', 'Menu' );

		if ( '' === trim( $label ) ) {
			return;
		}

		if ( function_exists( 'pll_register_string' ) ) {
			pll_register_string( 'Menu Toggle Label', $label, 'Avozova Theme' );
		}

		if ( has_action( 'wpml_register_single_string' ) ) {
			do_action( 'wpml_register_single_string', 'Avozova Theme', 'Menu Toggle Label', $label );
		}
	}
}

add_action( 'init', 'avozova_menu_toggle_register_translation' );

if ( ! function_exists( 'avozova_menu_toggle_get_label' ) ) {

	function avozova_menu_toggle_get_label() {

		$label = (string) get_theme_mod( 'avozova_menu_toggle_label', 'Menu' );

		if ( '' === trim( $label ) ) {
			return __( 'Menu', 'avozova' );
		}

		if ( function_exists( 'pll__' ) ) {
			return pll__( $label );
		}

		return apply_filters(
			'wpml_translate_single_string',
			$label,
			'Avozova Theme',
			'Menu Toggle Label'
		);
	}
}


/* =========================================================
 * 4. FRONT-END RENDERER
 * ========================================================= */

if ( ! function_exists( 'avozova_render_menu_toggle' ) ) :

	function avozova_render_menu_toggle() {

		$style   = avozova_sanitize_menu_toggle_style(
			get_theme_mod( 'avozova_menu_toggle_style', 'classic' )
		);

		$presets = avozova_menu_toggle_get_presets();
		$preset  = $presets[ $style ];

		$classes = array(
			'avozova-menu-toggle',
			'avozova-menu-toggle--' . $style,
		);

		if (
			avozova_sanitize_menu_toggle_checkbox(
				get_theme_mod( 'avozova_menu_toggle_open_x', 0 )
			) &&
			! empty( $preset['x'] )
		) {
			$classes[] = 'avozova-menu-toggle--x';
		}

		$classes = array_map(
			'sanitize_html_class',
			(array) apply_filters( 'avozova_menu_toggle_classes', $classes, $style )
		);

		/*
		 * Off-Canvas target:
		 * The default target matches template-parts/header/off-canvas.php.
		 * The existing filter remains available for custom integrations.
		 */
		$controls_id = sanitize_html_class(
			(string) apply_filters(
				'avozova_menu_toggle_controls_id',
				'avozova-off-canvas'
			)
		);

		$has_label = ! empty( $preset['has_label'] );
		?>
		<button
			class="<?php echo esc_attr( implode( ' ', array_filter( $classes ) ) ); ?>"
			type="button"
			data-avozova-off-canvas-open
			aria-expanded="false"
			aria-controls="<?php echo esc_attr( $controls_id ); ?>"
			<?php if ( ! $has_label ) : ?>
				aria-label="<?php esc_attr_e( 'Open Menu', 'avozova' ); ?>"
			<?php endif; ?>
		>
			<span
				class="avozova-menu-icon"
				aria-hidden="true"
			>
				<i></i>
				<i></i>
				<i></i>
			</span>

			<?php if ( $has_label ) : ?>
				<span class="avozova-menu-label"><?php echo esc_html( avozova_menu_toggle_get_label() ); ?></span>
			<?php endif; ?>
		</button>
		<?php
	}

endif;


/* =========================================================
 * 5. CUSTOMIZER REGISTRATION HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_menu_toggle_add_color_control' ) ) {

	function avozova_menu_toggle_add_color_control( $wp_customize, $section_id, $setting_id, $label, $priority, $hover_id = '', $hover_label = '' ) {

		$ids = array( $setting_id );

		if ( '' !== $hover_id ) {
			$ids[] = $hover_id;
		}

		foreach ( $ids as $id ) {

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_hex_color',
					'transport'         => 'refresh',
				)
			);
		}

		if ( class_exists( 'Avozova_Color_Control' ) ) {

			$args = array(
				'label'    => $label,
				'section'  => $section_id,
				'priority' => $priority,
			);

			if ( '' !== $hover_id ) {
				$args['setting_hover'] = $hover_id;
			}

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					$setting_id,
					$args
				)
			);

			return;
		}

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'    => $label,
					'section'  => $section_id,
					'priority' => $priority,
				)
			)
		);

		if ( '' !== $hover_id ) {

			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$hover_id,
					array(
						'label'    => $hover_label,
						'section'  => $section_id,
						'priority' => $priority + 1,
					)
				)
			);
		}
	}
}

if ( ! function_exists( 'avozova_menu_toggle_add_number_control' ) ) {

	function avozova_menu_toggle_add_number_control( $wp_customize, $section_id, $setting_id, $label, $priority, $default, $sanitize, $min, $max, $unit = 'px' ) {

		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		$input_attrs = array(
			'min'  => $min,
			'max'  => $max,
			'step' => 1,
		);

		if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {

			$input_attrs['unit'] = $unit;

			$wp_customize->add_control(
				new AVOZOVA_Customize_Slider_Control(
					$wp_customize,
					$setting_id,
					array(
						'label'       => $label,
						'section'     => $section_id,
						'priority'    => $priority,
						'input_attrs' => $input_attrs,
					)
				)
			);

			return;
		}

		$wp_customize->add_control(
			$setting_id,
			array(
				'type'        => 'number',
				'section'     => $section_id,
				'label'       => $label,
				'priority'    => $priority,
				'input_attrs' => $input_attrs,
			)
		);
	}
}

if ( ! function_exists( 'avozova_menu_toggle_add_dimensions_control' ) ) {

	function avozova_menu_toggle_add_dimensions_control( $wp_customize, $section_id, $setting_id, $label, $priority, $sanitize ) {

		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
					'unit'   => 'px',
					'linked' => '1',
				),
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {

			$wp_customize->add_control(
				new AVOZOVA_Dimensions_Control(
					$wp_customize,
					$setting_id,
					array(
						'label'    => $label,
						'section'  => $section_id,
						'priority' => $priority,
					)
				)
			);
		}
	}
}

if ( ! function_exists( 'avozova_menu_toggle_add_divider' ) ) {

	function avozova_menu_toggle_add_divider( $wp_customize, $section_id, $control_id, $priority ) {

		if ( ! class_exists( 'WP_Customize_Control' ) ) {
			return;
		}

		if ( ! class_exists( 'AVOZOVA_Menu_Toggle_Divider_Control' ) ) {

			class AVOZOVA_Menu_Toggle_Divider_Control extends WP_Customize_Control {

				public $type = 'avozova_menu_toggle_divider';

				protected function render_content() {
					echo '<hr style="margin:4px 0;border:0;border-top:1px solid var(--avozova-color-border,#e0e0e0);" />';
				}
			}
		}

		$wp_customize->add_control(
			new AVOZOVA_Menu_Toggle_Divider_Control(
				$wp_customize,
				$control_id,
				array(
					'section'  => $section_id,
					'priority' => $priority,
					'settings' => array(),
				)
			)
		);
	}
}


/* =========================================================
 * 6. MENU TOGGLE SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_menu_toggle_customizer' ) ) {

	function avozova_register_menu_toggle_customizer( $wp_customize ) {

		static $done = false;

		if ( $done ) {
			return;
		}

		$done = true;

		$section_id = 'avozova_header_menu_toggle';

		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => __( 'Menu Toggle', 'avozova' ),
				'priority' => 50,
			)
		);


		/* -----------------------------------------------------
		 * TABS: GENERAL / DESIGN
		 * ----------------------------------------------------- */

		$wp_customize->add_setting(
			'avozova_menu_toggle_tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {

			$wp_customize->add_control(
				new AVOZOVA_Tabs_Control(
					$wp_customize,
					'avozova_menu_toggle_tab_state',
					array(
						'section'  => $section_id,
						'settings' => array(
							'avozova_menu_toggle_tab_state',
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


		/* -----------------------------------------------------
		 * GENERAL: TOGGLE STYLE
		 * ----------------------------------------------------- */

		$presets      = avozova_menu_toggle_get_presets();
		$card_choices = array();
		$text_choices = array();

		foreach ( $presets as $key => $preset ) {

			$card_choices[ $key ] = array(
				'label' => $preset['label'],
				'icon'  => $preset['icon'],
			);

			$text_choices[ $key ] = $preset['label'];
		}

		$card_total = count( $card_choices );

		if (
			function_exists( 'avozova_add_radio_cards' ) &&
			$card_total >= 2 &&
			$card_total <= 6
		) {

			avozova_add_radio_cards(
				$wp_customize,
				'avozova_menu_toggle_style',
				array(
					'section'           => $section_id,
					'label'             => __( 'Toggle Style', 'avozova' ),
					'default'           => 'classic',
					'choices'           => $card_choices,
					'priority'          => 10,
					'sanitize_callback' => 'avozova_sanitize_menu_toggle_style',
				)
			);

		} else {

			$wp_customize->add_setting(
				'avozova_menu_toggle_style',
				array(
					'default'           => 'classic',
					'sanitize_callback' => 'avozova_sanitize_menu_toggle_style',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				'avozova_menu_toggle_style',
				array(
					'type'     => 'select',
					'section'  => $section_id,
					'label'    => __( 'Toggle Style', 'avozova' ),
					'choices'  => $text_choices,
					'priority' => 10,
				)
			);
		}


		/* -----------------------------------------------------
		 * GENERAL: LABEL
		 * ----------------------------------------------------- */

		$wp_customize->add_setting(
			'avozova_menu_toggle_label',
			array(
				'default'           => 'Menu',
				'sanitize_callback' => 'avozova_sanitize_menu_toggle_label',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'avozova_menu_toggle_label',
			array(
				'type'        => 'text',
				'section'     => $section_id,
				'label'       => __( 'Menu Label', 'avozova' ),
				'description' => __( 'Shown by the "Text Only" and "Icon + Text" styles.', 'avozova' ),
				'priority'    => 20,
			)
		);


		/* -----------------------------------------------------
		 * GENERAL: OPEN ANIMATION
		 * ----------------------------------------------------- */

		$wp_customize->add_setting(
			'avozova_menu_toggle_open_x',
			array(
				'default'           => 0,
				'sanitize_callback' => 'avozova_sanitize_menu_toggle_checkbox',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'avozova_menu_toggle_open_x',
			array(
				'type'        => 'checkbox',
				'section'     => $section_id,
				'label'       => __( 'Turn into X when open', 'avozova' ),
				'description' => __( 'Works with Classic, Staggered, Circle, Minimal and Icon + Text.', 'avozova' ),
				'priority'    => 30,
			)
		);


		/* -----------------------------------------------------
		 * GENERAL: VISIBILITY
		 * ----------------------------------------------------- */

		$wp_customize->add_setting(
			'avozova_menu_toggle_visibility',
			array(
				'default'           => 'desktop,tablet,mobile',
				'sanitize_callback' => 'avozova_sanitize_menu_toggle_visibility',
				'transport'         => 'refresh',
			)
		);

		if ( class_exists( 'AVOZOVA_Device_Multi_Control' ) ) {

			$wp_customize->add_control(
				new AVOZOVA_Device_Multi_Control(
					$wp_customize,
					'avozova_menu_toggle_visibility',
					array(
						'label'       => __( 'Visibility', 'avozova' ),
						'description' => __( 'Selected devices show this element.', 'avozova' ),
						'section'     => $section_id,
						'priority'    => 40,
					)
				)
			);

		} else {

			$wp_customize->add_control(
				'avozova_menu_toggle_visibility',
				array(
					'type'        => 'text',
					'section'     => $section_id,
					'label'       => __( 'Visibility', 'avozova' ),
					'description' => __( 'Comma separated devices that show this element: desktop,tablet,mobile', 'avozova' ),
					'priority'    => 40,
				)
			);
		}


		/* =====================================================
		 * DESIGN CONTROLS
		 * ===================================================== */

		/* Icon size, bar thickness, bar gap and label size. */

		avozova_menu_toggle_add_number_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_size',
			__( 'Icon Size (px)', 'avozova' ),
			140,
			18,
			'avozova_sanitize_menu_toggle_size',
			12,
			40
		);

		avozova_menu_toggle_add_number_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_bar',
			__( 'Bar Thickness (px)', 'avozova' ),
			141,
			2,
			'avozova_sanitize_menu_toggle_bar',
			1,
			8
		);

		avozova_menu_toggle_add_number_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_gap',
			__( 'Bar Gap (px)', 'avozova' ),
			142,
			4,
			'avozova_sanitize_menu_toggle_gap',
			2,
			16
		);

		avozova_menu_toggle_add_number_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_label_size',
			__( 'Label Font Size (px)', 'avozova' ),
			143,
			14,
			'avozova_sanitize_menu_toggle_label_size',
			8,
			40
		);

		avozova_menu_toggle_add_divider(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_divider_sliders',
			144
		);


		/* -----------------------------------------------------
		 * DESIGN: COLORS
		 * ----------------------------------------------------- */

		avozova_menu_toggle_add_color_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_color',
			__( 'Icon Color', 'avozova' ),
			110,
			'avozova_menu_toggle_hover_color',
			__( 'Icon Hover Color', 'avozova' )
		);

		avozova_menu_toggle_add_color_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_bg_color',
			__( 'Background Color', 'avozova' ),
			120,
			'avozova_menu_toggle_bg_hover_color',
			__( 'Background Hover Color', 'avozova' )
		);

		avozova_menu_toggle_add_color_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_border_color',
			__( 'Border Color', 'avozova' ),
			130
		);


		/* -----------------------------------------------------
		 * DESIGN: DIMENSIONS
		 * ----------------------------------------------------- */

		avozova_menu_toggle_add_dimensions_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_padding',
			__( 'Padding', 'avozova' ),
			150,
			'avozova_sanitize_menu_toggle_padding'
		);

		avozova_menu_toggle_add_dimensions_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_margin',
			__( 'Margin', 'avozova' ),
			160,
			'avozova_sanitize_menu_toggle_margin'
		);

		avozova_menu_toggle_add_dimensions_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_border_width',
			__( 'Border Width', 'avozova' ),
			170,
			'avozova_sanitize_menu_toggle_border_width'
		);

		avozova_menu_toggle_add_dimensions_control(
			$wp_customize,
			$section_id,
			'avozova_menu_toggle_border_radius',
			__( 'Border Radius', 'avozova' ),
			180,
			'avozova_sanitize_menu_toggle_border_radius'
		);
	}
}

add_action( 'customize_register', 'avozova_register_menu_toggle_customizer', 20 );