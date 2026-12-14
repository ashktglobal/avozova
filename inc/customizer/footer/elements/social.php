<?php
/**
 * File: inc/customizer/footer/elements/social.php
 *
 * Avozova Theme - Footer Social Icons Element
 *
 * File name - social.php
 *
 * Contains BOTH parts of the element:
 *  1. Front-end render function called by renderer.php (avozova_render_footer_social)
 *  2. Customizer section + controls (General & Design tabs with Repeater)
 *
 * Works like the header Social Icons element: same repeater, same item
 * format, same controls, same icon library (avozova-icons.php).
 * Styling is NOT printed here. The Customizer values are printed as CSS
 * variables by inc/dynamic-css/footer/social.php.
 *
 * Shared helpers (defaults, sanitizers, item normalizer) live in
 * inc/customizer/social-helpers.php, see
 * avozova_footer_social_get_required_functions(). The header Social Icons
 * use the same file, so both elements always behave the same and neither
 * depends on the other.
 *
 * Old data is still supported: items saved with a 'network' key and the
 * old single theme mods (avozova_footer_social_facebook, ...).
 *
 * The two sliders (Icon Size, Gap Between Icons) and the four Dimensions
 * controls (Margin, Padding, Border Width, Border Radius) are registered by
 * the Avozova Pro plugin in its own footer social.php, in the same section,
 * with the same setting IDs.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 0. HELPERS
 * ========================================================= */

/**
 * Names of the shared helper functions this element depends on.
 *
 * Only the helpers used by this file are listed. The Icon Size and Gap
 * helpers are used by the Avozova Pro plugin.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_footer_social_get_required_functions' ) ) {
	function avozova_footer_social_get_required_functions() {
		return array(
			'avozova_get_icon_from_data',
			'avozova_kses_svg',
			'avozova_normalize_social_item',
			'avozova_social_get_default_profiles',
			'avozova_social_get_link_url',
			'avozova_sanitize_social_profiles',
		);
	}
}

/**
 * Check that every shared helper is available.
 *
 * @return bool
 */
if ( ! function_exists( 'avozova_footer_social_has_dependencies' ) ) {
	function avozova_footer_social_has_dependencies() {
		foreach ( avozova_footer_social_get_required_functions() as $function_name ) {
			if ( ! function_exists( $function_name ) ) {
				return false;
			}
		}

		return true;
	}
}

/**
 * Convert an old repeater item ('network' key) to the current icon slug.
 *
 * Items saved by the old footer repeater use the names x-twitter / twitter,
 * the icon library uses 'x'. Items in the current format are returned
 * unchanged.
 *
 * @param mixed $item One raw repeater item.
 * @return mixed
 */
if ( ! function_exists( 'avozova_footer_social_prepare_item' ) ) {
	function avozova_footer_social_prepare_item( $item ) {
		if ( ! is_array( $item ) || ! isset( $item['network'] ) || isset( $item['icon_value'] ) ) {
			return $item;
		}

		$legacy_slugs = array(
			'x-twitter' => 'x',
			'twitter'   => 'x',
		);

		$network = is_scalar( $item['network'] ) ? sanitize_key( (string) $item['network'] ) : '';

		$item['network'] = isset( $legacy_slugs[ $network ] ) ? $legacy_slugs[ $network ] : $network;

		return $item;
	}
}

/**
 * Read the old single theme mods (one URL per network).
 *
 * The first non-empty mod of each network wins, so x-twitter is preferred
 * over twitter and the X icon is never printed twice.
 *
 * @return array Profiles in the current item format.
 */
if ( ! function_exists( 'avozova_footer_social_get_legacy_profiles' ) ) {
	function avozova_footer_social_get_legacy_profiles() {
		$legacy_mods = array(
			'facebook'  => array( 'avozova_footer_social_facebook' ),
			'instagram' => array( 'avozova_footer_social_instagram' ),
			'x'         => array( 'avozova_footer_social_x-twitter', 'avozova_footer_social_twitter' ),
			'youtube'   => array( 'avozova_footer_social_youtube' ),
			'linkedin'  => array( 'avozova_footer_social_linkedin' ),
		);

		$profiles = array();

		foreach ( $legacy_mods as $slug => $mod_names ) {
			foreach ( $mod_names as $mod_name ) {
				$url = get_theme_mod( $mod_name, '' );

				if ( is_string( $url ) && '' !== $url ) {
					$profiles[] = array(
						'icon_type'  => 'library',
						'icon_value' => $slug,
						'url'        => $url,
						'visibility' => true,
					);
					break;
				}
			}
		}

		return $profiles;
	}
}

/**
 * Get the raw profiles to render.
 *
 * Order: saved repeater value, then the old single theme mods, then the
 * default placeholder profiles (no URL, so they show only in the Customizer
 * preview). A saved but empty repeater means the user
 * removed every icon, so nothing is rendered.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_footer_social_get_profiles' ) ) {
	function avozova_footer_social_get_profiles() {
		$saved = get_theme_mod( 'avozova_footer_social_items', '' );

		if ( is_string( $saved ) && '' !== $saved ) {
			$decoded = json_decode( $saved, true );
			return is_array( $decoded ) ? $decoded : array();
		}

		$legacy = avozova_footer_social_get_legacy_profiles();
		if ( ! empty( $legacy ) ) {
			return $legacy;
		}

		return avozova_social_get_default_profiles();
	}
}

/**
 * Turn raw profiles into a clean list of links ready to print.
 *
 * @param array $profiles Raw profiles.
 * @return array List of array( url, label, icon, new_tab, rel ).
 */
if ( ! function_exists( 'avozova_footer_social_build_links' ) ) {
	function avozova_footer_social_build_links( $profiles ) {
		$aliases = function_exists( 'avozova_get_icon_aliases' ) ? avozova_get_icon_aliases() : array();
		$links   = array();

		foreach ( $profiles as $item ) {
			$item = avozova_normalize_social_item( avozova_footer_social_prepare_item( $item ) );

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

		return $links;
	}
}


/* =========================================================
 * 1. FRONT-END RENDERER
 *    Called by renderer.php when case is 'social'
 * ========================================================= */

/**
 * Print the footer social icons.
 *
 * Nothing is printed when there is no visible link.
 *
 * @return void
 */
if ( ! function_exists( 'avozova_render_footer_social' ) ) {

	function avozova_render_footer_social() {
		if ( ! avozova_footer_social_has_dependencies() ) {
			return;
		}

		$links = avozova_footer_social_build_links( avozova_footer_social_get_profiles() );

		if ( empty( $links ) ) {
			return;
		}

		$show_label = wp_validate_boolean( get_theme_mod( 'avozova_footer_social_show_label', false ) );

		$classes = array( 'avozova-footer-social-icons' );
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<?php foreach ( $links as $link ) : ?>
				<a href="<?php echo esc_url( $link['url'] ); ?>" aria-label="<?php echo esc_attr( $link['label'] ); ?>"<?php if ( $link['new_tab'] ) : ?> target="_blank"<?php endif; ?><?php if ( '' !== $link['rel'] ) : ?> rel="<?php echo esc_attr( $link['rel'] ); ?>"<?php endif; ?>>
					<span class="avozova-footer-social-icon" aria-hidden="true"><?php echo avozova_kses_svg( $link['icon'] ); ?></span>
					<?php if ( $show_label ) : ?>
						<span class="avozova-footer-social-text"><?php echo esc_html( $link['label'] ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}


/* =========================================================
 * 2. FOOTER SOCIAL SECTION + CONTROLS
 * ========================================================= */

/**
 * Register the Social Icons section, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
if ( ! function_exists( 'avozova_register_footer_social_customizer' ) ) {

	function avozova_register_footer_social_customizer( $wp_customize ) {

		static $done = false;
		if ( $done ) {
			return;
		}

		// Every shared helper and custom control used below must exist, otherwise the section would be half built.
		if ( ! avozova_footer_social_has_dependencies() ) {
			return;
		}

		$required_controls = array(
			'Avozova_Tabs_Control',
			'Avozova_Repeater_Control',
			'Avozova_Toggle_Control',
			'Avozova_Color_Control',
		);

		foreach ( $required_controls as $control_class ) {
			if ( ! class_exists( $control_class ) ) {
				return;
			}
		}

		$done = true;

		$section_id = 'avozova_footer_social';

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
			'avozova_footer_social_tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new Avozova_Tabs_Control(
				$wp_customize,
				'avozova_footer_social_tab_state',
				array(
					'section'  => $section_id,
					'settings' => array( 'avozova_footer_social_tab_state' ),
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
			'avozova_footer_social_items',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_social_profiles',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new Avozova_Repeater_Control(
				$wp_customize,
				'avozova_footer_social_items',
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
			'avozova_footer_social_show_label',
			array(
				'default'           => false,
				'sanitize_callback' => 'wp_validate_boolean',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new Avozova_Toggle_Control(
				$wp_customize,
				'avozova_footer_social_show_label',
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
		 * Rule order: Colors (100-110) -> Size (120-130) -> Divider
		 * -> Dimensions (140-170).
		 *
		 * Each colour is ONE dual control (Normal + Hover) of
		 * Avozova_Color_Control. The normal setting is the control's own
		 * ID and the hover setting is passed as 'setting_hover'.
		 *
		 * The hover setting must be registered before the control,
		 * otherwise the control falls back to a single colour.
		 *
		 * The theme registers only the colours. The sliders (120 Icon Size,
		 * 130 Gap Between Icons) and Dimensions controls (140 Margin,
		 * 150 Padding, 160 Border Width, 170 Border Radius) are registered
		 * by the Avozova Pro plugin.
		 *
		 * Icon Color is the last theme control, so it has no divider.
		 * Avozova Pro removes that class when it adds its own controls below it.
		 * ===================================================== */

		/* 1. Background Color (Normal + Hover) */
		$wp_customize->add_setting(
			'avozova_footer_social_bg_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_setting(
			'avozova_footer_social_bg_hover_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new Avozova_Color_Control(
				$wp_customize,
				'avozova_footer_social_bg_color',
				array(
					'label'           => __( 'Background Color', 'avozova' ),
					'section'         => $section_id,
					'setting_hover'   => 'avozova_footer_social_bg_hover_color',
					'priority'        => 100,
					'container_class' => 'avozova-design-group avozova-tab-target avozova-tab-design',
				)
			)
		);

		/* 2. Icon Color (Normal + Hover, last theme control: no divider) */
		$wp_customize->add_setting(
			'avozova_footer_social_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_setting(
			'avozova_footer_social_hover_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new Avozova_Color_Control(
				$wp_customize,
				'avozova_footer_social_color',
				array(
					'label'           => __( 'Icon Color', 'avozova' ),
					'section'         => $section_id,
					'setting_hover'   => 'avozova_footer_social_hover_color',
					'priority'        => 110,
					'container_class' => 'avozova-design-group avozova-no-divider avozova-tab-target avozova-tab-design',
				)
			)
		);
	}
}

add_action( 'customize_register', 'avozova_register_footer_social_customizer', 20 );