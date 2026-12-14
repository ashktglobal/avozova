<?php
/**
 * File: inc/customizer/header/elements/social.php
 *
 * Avozova Theme - Header Social Icons Element
 *
 * File name - social.php
 *
 * Contains BOTH parts of the element:
 *  1. Front-end render function called by renderer.php (avozova_render_social)
 *  2. Customizer section + controls (General & Design tabs with Repeater)
 *
 * Styling is NOT printed here. Layout lives in social-icons.css and the
 * Customizer values are printed as CSS variables by
 * inc/dynamic-css/header/social.php.
 *
 * Defaults, sanitizers and the item normalizer are shared with the footer
 * Social Icons and live in inc/customizer/social-helpers.php.
 *
 * Icons come from avozova-icons.php (library icons or cleaned custom SVG).
 * avozova-icons.php must be loaded on the front-end too, not only in the Customizer.
 *
 * The two sliders (Icon Size, Gap Between Icons) and the four Dimensions
 * controls (Margin, Padding, Border Width, Border Radius) are registered by
 * the Avozova Pro plugin in its own social.php, in the same section, with
 * the same setting IDs.
 *
 * Design Tab Priority Order:
 * Background Color (100) -> Icon Color (110)
 * -> Icon Size (120) -> Gap (130)
 * -> Margin (140) -> Padding (150)
 * -> Border Width (160) -> Border Radius (170).
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 0. SHARED HELPERS CHECK
 * ========================================================= */

/**
 * Check that the shared helpers of inc/customizer/social-helpers.php are loaded.
 *
 * Only the helpers used by this file are checked. The Icon Size and Gap
 * helpers are used by the Avozova Pro plugin.
 *
 * @return bool
 */
if ( ! function_exists( 'avozova_social_has_shared_helpers' ) ) {
	function avozova_social_has_shared_helpers() {
		$required = array(
			'avozova_normalize_social_item',
			'avozova_social_get_default_profiles',
			'avozova_social_get_link_url',
			'avozova_sanitize_social_profiles',
		);

		foreach ( $required as $function_name ) {
			if ( ! function_exists( $function_name ) ) {
				return false;
			}
		}

		return true;
	}
}


/* =========================================================
 * 1. FRONT-END RENDERER (Dynamic Loop)
 * ========================================================= */

/**
 * Print the header social icons.
 *
 * Step 1 builds a clean list of links, step 2 prints the markup.
 * Nothing is printed when there is no visible link. An item without a
 * real URL is a placeholder and is printed only in the Customizer preview.
 */
if ( ! function_exists( 'avozova_render_social' ) ) {

	function avozova_render_social() {
		if ( ! avozova_social_has_shared_helpers() || ! function_exists( 'avozova_get_icon_from_data' ) || ! function_exists( 'avozova_kses_svg' ) ) {
			return;
		}

		$show_label = wp_validate_boolean( get_theme_mod( 'avozova_social_show_label', false ) );

		$profiles_json = get_theme_mod( 'avozova_social_profiles', '' );

		if ( is_string( $profiles_json ) && '' !== $profiles_json ) {
			$decoded  = json_decode( $profiles_json, true );
			$profiles = is_array( $decoded ) ? $decoded : array();
		} else {
			$profiles = avozova_social_get_default_profiles();
		}

		$aliases = function_exists( 'avozova_get_icon_aliases' ) ? avozova_get_icon_aliases() : array();

		/* Step 1: build the list of links. */
		$links = array();

		foreach ( $profiles as $item ) {
			$item = avozova_normalize_social_item( $item );

			if ( ! $item || ! $item['visibility'] ) {
				continue;
			}

			// An item without a real URL is a placeholder: it is not printed on the front-end.
			$url = avozova_social_get_link_url( $item['url'] );
			if ( '' === $url ) {
				continue;
			}

			$icon_svg = avozova_get_icon_from_data(
				array(
					'type'  => $item['icon_type'],
					'value' => $item['icon_value'],
				)
			);
			if ( '' === $icon_svg ) {
				continue;
			}

			// A placeholder link (Customizer preview only) never opens in a new tab.
			$open_in_new_tab = $item['new_tab'] && '#' !== $url;

			if ( '' !== $item['label'] ) {
				$label = $item['label'];
			} elseif ( 'library' === $item['icon_type'] && function_exists( 'avozova_get_icon_label' ) ) {
				$slug  = isset( $aliases[ $item['icon_value'] ] ) ? $aliases[ $item['icon_value'] ] : $item['icon_value'];
				$label = (string) avozova_get_icon_label( $slug );
			} else {
				$label = '';
			}

			// The link must always have an accessible name.
			if ( '' === $label ) {
				$label = __( 'Social link', 'avozova' );
			}

			$rel = array();
			if ( $open_in_new_tab ) {
				$rel[] = 'noopener';
				$rel[] = 'noreferrer';
			}
			if ( $item['nofollow'] ) {
				$rel[] = 'nofollow';
			}

			$links[] = array(
				'url'     => $url,
				'label'   => $label,
				'icon'    => $icon_svg,
				'new_tab' => $open_in_new_tab,
				'rel'     => implode( ' ', $rel ),
			);
		}

		if ( empty( $links ) ) {
			return;
		}

		/* Step 2: print the markup. */
		$classes = array( 'avozova-header-element', 'avozova-social-icons' );
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<?php foreach ( $links as $link ) : ?>
				<a href="<?php echo esc_url( $link['url'] ); ?>" aria-label="<?php echo esc_attr( $link['label'] ); ?>"<?php if ( $link['new_tab'] ) : ?> target="_blank"<?php endif; ?><?php if ( '' !== $link['rel'] ) : ?> rel="<?php echo esc_attr( $link['rel'] ); ?>"<?php endif; ?>>
					<span class="avozova-social-icon" aria-hidden="true"><?php echo avozova_kses_svg( $link['icon'] ); ?></span>
					<?php if ( $show_label ) : ?>
						<span class="avozova-social-text"><?php echo esc_html( $link['label'] ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}


/* =========================================================
 * 2. SOCIAL ICONS SECTION + CONTROLS
 * ========================================================= */

/**
 * Register the Social Icons section, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
if ( ! function_exists( 'avozova_register_social_customizer' ) ) {

	function avozova_register_social_customizer( $wp_customize ) {

		static $done = false;
		if ( $done ) {
			return;
		}

		// The shared helpers must be loaded, otherwise the section would be half built.
		if ( ! avozova_social_has_shared_helpers() ) {
			return;
		}

		// Every custom control used below must exist, otherwise the section would be half built.
		$required_controls = array(
			'AVOZOVA_Tabs_Control',
			'AVOZOVA_Repeater_Control',
			'AVOZOVA_Toggle_Control',
			'AVOZOVA_Color_Control',
		);

		foreach ( $required_controls as $control_class ) {
			if ( ! class_exists( $control_class ) ) {
				return;
			}
		}

		$done = true;

		$section_id = 'avozova_header_social';

		/* Section */
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => __( 'Social Icons', 'avozova' ),
				'priority' => 50,
			)
		);

		/* Tabs State */
		$wp_customize->add_setting(
			'avozova_social_tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new AVOZOVA_Tabs_Control(
				$wp_customize,
				'avozova_social_tab_state',
				array(
					'section'  => $section_id,
					'settings' => array( 'avozova_social_tab_state' ),
					'tabs'     => array(
						'general' => __( 'General', 'avozova' ),
						'design'  => __( 'Design', 'avozova' ),
					),
					'priority' => 5,
				)
			)
		);

		/* =====================================================
		 * GENERAL TAB CONTROLS
		 * ===================================================== */

		/* 1. Social Profiles Repeater Control */
		$wp_customize->add_setting(
			'avozova_social_profiles',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_social_profiles',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new AVOZOVA_Repeater_Control(
				$wp_customize,
				'avozova_social_profiles',
				array(
					'label'           => __( 'Social Profiles & Add Icon', 'avozova' ),
					'section'         => $section_id,
					'container_class' => 'avozova-design-group avozova-tab-target avozova-tab-general',
					'priority'        => 10,
				)
			)
		);

		/* 2. Show Label Toggle (last General control: no divider) */
		$wp_customize->add_setting(
			'avozova_social_show_label',
			array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new AVOZOVA_Toggle_Control(
				$wp_customize,
				'avozova_social_show_label',
				array(
					'section'         => $section_id,
					'label'           => __( 'Show Label', 'avozova' ),
					'container_class' => 'avozova-design-group avozova-no-divider avozova-tab-target avozova-tab-general',
					'input_attrs'     => array(
						'toggle_style' => 'pill',
						'toggle_size'  => 'medium',
					),
					'priority'        => 20,
				)
			)
		);


		/* =====================================================
		 * DESIGN TAB CONTROLS
		 *
		 * Rule order:
		 * Background Color (100)
		 * -> Icon Color (110)
		 * -> Icon Size (120)
		 * -> Gap Between Icons (130)
		 * -> Divider
		 * -> Margin (140)
		 * -> Padding (150)
		 * -> Border Width (160)
		 * -> Border Radius (170).
		 *
		 * Each colour is ONE dual control (Normal + Hover) of
		 * AVOZOVA_Color_Control.
		 *
		 * The normal setting is the control's own ID and the
		 * hover setting is passed as 'setting_hover'.
		 *
		 * The theme registers only the colours. The sliders and
		 * Dimensions controls are registered by the Avozova Pro
		 * plugin in its own social.php.
		 *
		 * Background Color is the first colour control.
		 * Icon Color follows it.
		 * ===================================================== */


		/* 1. Background Color (Normal + Hover) */
		$wp_customize->add_setting(
			'avozova_social_bg_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_setting(
			'avozova_social_bg_hover_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new AVOZOVA_Color_Control(
				$wp_customize,
				'avozova_social_bg_color',
				array(
					'label'           => __( 'Background Color', 'avozova' ),
					'section'         => $section_id,
					'setting_hover'   => 'avozova_social_bg_hover_color',
					'priority'        => 100,
					'container_class' => 'avozova-design-group avozova-tab-target avozova-tab-design',
				)
			)
		);


		/* 2. Icon Color (Normal + Hover, last theme control) */
		$wp_customize->add_setting(
			'avozova_social_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_setting(
			'avozova_social_hover_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new AVOZOVA_Color_Control(
				$wp_customize,
				'avozova_social_color',
				array(
					'label'           => __( 'Icon Color', 'avozova' ),
					'section'         => $section_id,
					'setting_hover'   => 'avozova_social_hover_color',
					'priority'        => 110,
					'container_class' => 'avozova-design-group avozova-no-divider avozova-tab-target avozova-tab-design',
				)
			)
		);
	}
}

add_action( 'customize_register', 'avozova_register_social_customizer', 20 );