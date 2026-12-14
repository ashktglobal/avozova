<?php
/**
 * File: inc/customizer/header/off-canvas/off-canvas.php
 *
 * Avozova Theme - Header Off Canvas
 *
 * Registers Off-Canvas Customizer settings and prepares frontend markup data.
 * Opening animations and responsive layouts are handled by frontend CSS/JS.
 *
 * Elements: the Off-Canvas elements are the SAME as the Header elements
 * (avozova_builder_elements(), which also includes the Pro plugin elements when
 * the plugin is active). Only elements that cannot work inside the drawer are
 * left out (see avozova_off_canvas_excluded_elements()).
 *
 * Elements are managed by the Off-Canvas Builder panel (same builder UI as the
 * Header Builder): "+" adds, "X" removes, drag reorders. The Elements list in
 * the General tab shows only the added elements (name + gear); the list can
 * also be dragged to reorder. Behaviour lives in customizer-builder.js
 * (data-builder="off_canvas").
 *
 * Panel header and footer: their settings live in their own files, loaded after
 * this one by inc/customizer/header/loader.php:
 * - off-canvas/off-canvas-header.php (title, title color, spacing, colors ...)
 * - off-canvas/off-canvas-footer.php (footer text, spacing, colors ...)
 * This file shows two sub-panel triggers (General tab) that open those
 * sections. Each trigger has a gear (opens the section) and an on/off toggle:
 * - avozova_off_canvas_header_enabled  (default on)  Panel Header on/off.
 * - avozova_off_canvas_footer_enabled  (default on)  Panel Footer on/off.
 * Header off = no header row and no title; the close button is still printed
 * (it floats in the top corner, panel class avozova-off-canvas--no-header).
 * Footer off = no footer, even when it has text.
 * This file also passes the saved switches, title and footer text to the
 * template part.
 * The trigger CONTROL IDs 'avozova_oc_header_subpanel' and
 * 'avozova_oc_footer_subpanel' (the toggles are their settings) must be listed
 * in the tabs JS (getControlTab, section 'avozova_header_off_canvas'), in General.
 *
 * Element boxes: every element sits in its own box (.avozova-off-canvas__item).
 * All the box settings live in their own section "Element Boxes", registered by
 * off-canvas/off-canvas-boxes.php (loaded after this file by loader.php). This
 * file only shows the sub-panel trigger that opens it (General tab, control ID
 * 'avozova_oc_boxes_subpanel', no toggle). That control ID must be listed in the
 * tabs JS (getControlTab, section 'avozova_header_off_canvas'), in General.
 *
 * Dividers in the panel use the reusable Avozova_Universal_Divider component
 * (inc/shared/avozova-divider.php). Their control IDs must be listed in the
 * tabs JS (getControlTab, section 'avozova_header_off_canvas'):
 * - 'avozova_off_canvas_builder_panel_divider' (General tab, below the panel toggle).
 * - 'avozova_off_canvas_general_divider_1' and '..._2' (General tab).
 * - 'avozova_off_canvas_design_divider_1' and '..._2' (Design tab).
 *
 * Colors: Background, Text and Overlay color have NO default. While no color
 * is chosen, the dynamic CSS prints nothing and the drawer follows the theme
 * tokens (so Night Mode and theme colors also reach the drawer).
 *
 * Pro features of this section (registered by the Avozova Pro plugin, file
 * inc/customizer/header/off-canvas.php of the plugin): the slider Overlay
 * Opacity, the panel Dimensions controls (Border Radius, Padding, Margin) and
 * the panel, animation, menu and close button settings.
 * The CSS of these settings is written by
 * inc/dynamic-css/header/off-canvas.php. The CSS of the element boxes and of the
 * line between the elements (Divider settings, in the Element Boxes section) is
 * written by inc/dynamic-css/header/off-canvas/off-canvas-boxes.php.
 *
 * Menu location: the Off-Canvas menu uses the 'off-canvas' location that
 * functions.php registers.
 * Frontend CSS and JS: enqueued once, by functions.php.
 * Markup lives in:      template-parts/header/off-canvas.php
 * Dynamic CSS lives in: inc/dynamic-css/header/off-canvas.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. ELEMENTS HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_excluded_elements' ) ) :

	/**
	 * Elements that cannot work inside the Off-Canvas drawer
	 * (the drawer cannot open itself, the logo belongs to the header).
	 *
	 * @return array
	 */
	function avozova_off_canvas_excluded_elements() {

		return apply_filters(
			'avozova_off_canvas_excluded_elements',
			array( 'off_canvas', 'menu_toggle', 'site_identity' )
		);
	}

endif;


if ( ! function_exists( 'avozova_off_canvas_available_elements' ) ) :

	/**
	 * Elements available in the Off-Canvas: the same Header elements registry
	 * (avozova_builder_elements()), minus the excluded ones.
	 *
	 * Premium elements are in the registry only while the premium plugin is
	 * active, so with the plugin off they are not offered here either.
	 *
	 * @return array id => label
	 */
	function avozova_off_canvas_available_elements() {

		$registry = function_exists( 'avozova_builder_elements' )
			? avozova_builder_elements()
			: array();

		$excluded = avozova_off_canvas_excluded_elements();
		$elements = array();

		foreach ( $registry as $element_id => $element ) {

			$element_id = sanitize_key( $element_id );

			if ( '' === $element_id || in_array( $element_id, $excluded, true ) ) {
				continue;
			}

			$elements[ $element_id ] = (
				is_array( $element ) && ! empty( $element['label'] )
			) ? $element['label'] : $element_id;
		}

		/* If the registry is not available, offer only the basic free elements. */
		if ( empty( $elements ) ) {
			$elements = array(
				'primary_menu' => __( 'Primary Menu', 'avozova' ),
				'search'       => __( 'Search', 'avozova' ),
				'social'       => __( 'Social Icons', 'avozova' ),
				'button'       => __( 'Button', 'avozova' ),
			);
		}

		return $elements;
	}

endif;


if ( ! function_exists( 'avozova_off_canvas_default_elements' ) ) :

	function avozova_off_canvas_default_elements() {
		return array( 'primary_menu', 'search', 'social' );
	}

endif;


if ( ! function_exists( 'avozova_off_canvas_default_builder' ) ) :

	/**
	 * Default builder data.
	 * Format: { "offcanvas": { "content": [ "primary_menu", ... ] } }
	 *
	 * @return array
	 */
	function avozova_off_canvas_default_builder() {
		return array(
			'offcanvas' => array(
				'content' => avozova_off_canvas_default_elements(),
			),
		);
	}

endif;


if ( ! function_exists( 'avozova_sanitize_off_canvas_builder_data' ) ) :

	/**
	 * Cleans the builder JSON: allowed elements only, same order, no duplicates.
	 *
	 * @param mixed $value Raw value.
	 * @return string JSON.
	 */
	function avozova_sanitize_off_canvas_builder_data( $value ) {

		$data = is_string( $value ) ? json_decode( $value, true ) : $value;

		if ( ! is_array( $data ) ) {
			return wp_json_encode( avozova_off_canvas_default_builder() );
		}

		$allowed = array_keys( avozova_off_canvas_available_elements() );
		$clean   = array();

		if (
			isset( $data['offcanvas']['content'] ) &&
			is_array( $data['offcanvas']['content'] )
		) {
			foreach ( $data['offcanvas']['content'] as $element ) {

				if ( ! is_string( $element ) ) {
					continue;
				}

				$element = sanitize_key( $element );

				if (
					in_array( $element, $allowed, true ) &&
					! in_array( $element, $clean, true )
				) {
					$clean[] = $element;
				}
			}
		}

		return wp_json_encode(
			array(
				'offcanvas' => array(
					'content' => $clean,
				),
			)
		);
	}

endif;


if ( ! function_exists( 'avozova_off_canvas_get_enabled_elements' ) ) :

	/**
	 * The Off-Canvas elements, in the builder order.
	 *
	 * @return array
	 */
	function avozova_off_canvas_get_enabled_elements() {

		$raw = get_theme_mod(
			'avozova_off_canvas_builder_data',
			wp_json_encode( avozova_off_canvas_default_builder() )
		);

		$data = is_string( $raw ) ? json_decode( $raw, true ) : array();

		if (
			! is_array( $data ) ||
			! isset( $data['offcanvas']['content'] ) ||
			! is_array( $data['offcanvas']['content'] )
		) {
			return avozova_off_canvas_default_elements();
		}

		return array_values(
			array_intersect(
				array_unique( $data['offcanvas']['content'] ),
				array_keys( avozova_off_canvas_available_elements() )
			)
		);
	}

endif;


/* =========================================================
 * 1c. CONTROL CLASS CHECK
 * ========================================================= */

if ( ! function_exists( 'avozova_off_canvas_control_exists' ) ) :

	function avozova_off_canvas_control_exists( $class_name ) {

		if ( class_exists( $class_name ) ) {
			return true;
		}

		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
				'Avozova Off-Canvas: missing control class ' . $class_name
			);
		}

		return false;
	}

endif;


/* =========================================================
 * 1d. SANITIZE: DIMENSIONS CONTROL
 * (also used by the Avozova Pro Dimensions controls)
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_dimensions' ) ) :

	function avozova_sanitize_dimensions( $value ) {

		if ( is_string( $value ) ) {
			$decoded = json_decode( $value, true );

			if ( is_array( $decoded ) ) {
				$value = $decoded;
			}
		}

		if ( ! is_array( $value ) ) {
			return array();
		}

		$unit = isset( $value['unit'] )
			? sanitize_text_field( $value['unit'] )
			: 'px';

		if ( ! in_array( $unit, array( 'px', 'em', 'rem', '%' ), true ) ) {
			$unit = 'px';
		}

		$out = array();

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

			$side_val = isset( $value[ $side ] )
				? sanitize_text_field( $value[ $side ] )
				: '';

			$out[ $side ] = (
				'' === $side_val || is_numeric( $side_val )
			) ? $side_val : '';
		}

		$out['unit']   = $unit;
		$out['linked'] = (
			isset( $value['linked'] )
			&& '0' === (string) $value['linked']
		) ? '0' : '1';

		return $out;
	}

endif;


/* =========================================================
 * 1e. SANITIZE: CONTENT ALIGNMENT
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_off_canvas_align' ) ) :

	function avozova_sanitize_off_canvas_align( $value ) {
		return in_array(
			$value,
			array( 'left', 'center', 'right' ),
			true
		) ? $value : 'left';
	}

endif;


/* =========================================================
 * 1f. SANITIZE: OPENING STYLE
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_off_canvas_opening_style' ) ) :

	/**
	 * Accept only supported Off-Canvas opening styles.
	 *
	 * slide-right  : Slide in from the right.
	 * slide-left   : Slide in from the left.
	 * full-screen  : Cover the full screen.
	 * dropdown     : Open downward.
	 * fade         : Fade in.
	 */
	function avozova_sanitize_off_canvas_opening_style( $value ) {

		$allowed_styles = array(
			'slide-right',
			'slide-left',
			'full-screen',
			'dropdown',
			'fade',
		);

		return in_array( $value, $allowed_styles, true )
			? $value
			: 'slide-right';
	}

endif;


/* =========================================================
 * 1g. SANITIZE: COLOR AND OPACITY
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_off_canvas_color' ) ) :

	function avozova_sanitize_off_canvas_color( $value, $setting = null ) {

		if ( function_exists( 'avozova_sanitize_color_val' ) ) {
			$color = avozova_sanitize_color_val( $value );
		} else {
			$color = sanitize_hex_color( $value );
		}

		if ( $color ) {
			return $color;
		}

		return ( $setting && isset( $setting->default ) )
			? $setting->default
			: '';
	}

endif;


/* =========================================================
 * 1h. BUILDER CONTROL
 *
 * Same pattern as avozova-sortable.php: the class is defined inside a
 * function, so it is only declared once WP_Customize_Control exists.
 *
 * The control prints two things (like the Header Builder control):
 *  1. Elements list (name + gear). Only elements that are currently
 *     inside the builder stay visible (customizer-builder.js syncs it).
 *     The gear opens that element's own section.
 *  2. The builder itself (.avozova-builder, data-builder="off_canvas").
 *     customizer-builder.js moves it into the floating panel.
 * ========================================================= */

if ( ! function_exists( 'avozova_define_off_canvas_builder_control_class' ) ) :

	function avozova_define_off_canvas_builder_control_class() {

		if ( class_exists( 'Avozova_Off_Canvas_Builder_Control' ) ) {
			return;
		}

		if ( ! class_exists( 'WP_Customize_Control' ) ) {
			return;
		}

		class Avozova_Off_Canvas_Builder_Control extends WP_Customize_Control {

			/**
			 * Control type.
			 *
			 * @var string
			 */
			public $type = 'avozova_off_canvas_builder';


			/**
			 * Icon from avozova-icons.php, with a text fallback.
			 *
			 * @param string $name     Icon name.
			 * @param string $fallback Fallback text.
			 * @return string
			 */
			protected function get_builder_icon( $name, $fallback ) {

				if ( function_exists( 'avozova_get_icon' ) ) {

					$svg = avozova_get_icon( $name );

					if ( '' !== $svg ) {
						return $svg;
					}
				}

				return esc_html( $fallback );
			}


			/**
			 * Render the control.
			 *
			 * @return void
			 */
			public function render_content() {

				$elements = avozova_off_canvas_available_elements();
				$data     = json_decode( (string) $this->value(), true );

				if (
					is_array( $data ) &&
					isset( $data['offcanvas']['content'] ) &&
					is_array( $data['offcanvas']['content'] )
				) {
					$active = array_values(
						array_intersect(
							array_unique( $data['offcanvas']['content'] ),
							array_keys( $elements )
						)
					);
				} else {
					$active = avozova_off_canvas_default_elements();
				}

				$drag_icon  = $this->get_builder_icon( 'drag-handle', '☷' );
				$cross_icon = $this->get_builder_icon( 'cross', '×' );
				?>

				<p class="description">
					<?php esc_html_e( 'Off-Canvas Elements & Components', 'avozova' ); ?>
				</p>

				<ul class="avozova-sidebar-elements-list" data-builder="off_canvas">

					<?php foreach ( $elements as $elem_id => $elem_label ) : ?>

						<?php
						$section_id = 'avozova_header_' . $elem_id;
						$is_active  = in_array( $elem_id, $active, true );
						?>

						<li
							class="avozova-sidebar-element-item<?php echo $is_active ? '' : ' avozova-sidebar-element-inactive'; ?>"
							data-element="<?php echo esc_attr( $elem_id ); ?>"
							data-section="<?php echo esc_attr( $section_id ); ?>"
							<?php echo $is_active ? '' : 'style="display:none;"'; ?>
						>

							<?php
							if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {

								Avozova_SubPanel_Trigger_Control::render_trigger(
									$elem_label,
									$section_id
								);

							} else {
								?>

								<span class="avozova-element-fallback-title">
									<?php echo esc_html( $elem_label ); ?>
								</span>

								<?php
							}
							?>

						</li>

					<?php endforeach; ?>

				</ul>


				<div
					class="avozova-builder avozova-off-canvas-builder"
					data-setting="<?php echo esc_attr( $this->settings['default']->id ); ?>"
					data-builder="off_canvas"
				>

					<div class="avozova-builder-rows">

						<div class="avozova-builder-row">

							<div class="avozova-builder-row-label">
								<?php esc_html_e( 'Off Canvas', 'avozova' ); ?>
							</div>

							<div class="avozova-builder-columns">

								<div
									class="avozova-builder-column content"
									data-row="offcanvas"
									data-column="content"
									data-max="<?php echo esc_attr( count( $elements ) ); ?>"
								>

									<div class="avozova-builder-items">

										<?php foreach ( $active as $element ) : ?>

											<div
												class="avozova-builder-item"
												data-element="<?php echo esc_attr( $element ); ?>"
											>

												<span class="avozova-drag" aria-hidden="true">
													<?php echo $drag_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted SVG from avozova-icons.php. ?>
												</span>

												<span class="avozova-element-name">
													<?php echo esc_html( $elements[ $element ] ); ?>
												</span>

												<button
													type="button"
													class="avozova-remove-element"
													aria-label="<?php esc_attr_e( 'Remove Element', 'avozova' ); ?>"
												>
													<?php echo $cross_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted SVG from avozova-icons.php. ?>
												</button>

											</div>

										<?php endforeach; ?>

									</div>

									<button
										type="button"
										class="avozova-add-element"
										title="<?php esc_attr_e( 'Add Element', 'avozova' ); ?>"
										aria-label="<?php esc_attr_e( 'Add Element', 'avozova' ); ?>"
									>
										+
									</button>

								</div>

							</div>

						</div>

					</div>


					<div class="avozova-global-element-popover">

						<div class="avozova-popover-header">

							<span>
								<?php esc_html_e( 'Select Element', 'avozova' ); ?>
							</span>

							<button
								type="button"
								class="avozova-close-popover"
								aria-label="<?php esc_attr_e( 'Close', 'avozova' ); ?>"
							>
								<?php echo $cross_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted SVG from avozova-icons.php. ?>
							</button>

						</div>


						<div class="avozova-popover-body">

							<?php foreach ( $elements as $element_id => $element_label ) : ?>

								<a
									href="#"
									class="avozova-popover-item"
									data-element="<?php echo esc_attr( $element_id ); ?>"
								>
									<?php echo esc_html( $element_label ); ?>
								</a>

							<?php endforeach; ?>

						</div>

					</div>


					<template class="avozova-builder-item-template">
						<div class="avozova-builder-item" data-element="">

							<span class="avozova-drag" aria-hidden="true">
								<?php echo $drag_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted SVG from avozova-icons.php. ?>
							</span>

							<span class="avozova-element-name"></span>

							<button
								type="button"
								class="avozova-remove-element"
								aria-label="<?php esc_attr_e( 'Remove Element', 'avozova' ); ?>"
							>
								<?php echo $cross_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted SVG from avozova-icons.php. ?>
							</button>

						</div>
					</template>


					<textarea
						class="avozova-builder-data"
						<?php $this->link(); ?>
						style="display:none;"
					><?php echo esc_textarea( wp_json_encode( array( 'offcanvas' => array( 'content' => $active ) ) ) ); ?></textarea>

				</div>

				<?php
			}
		}
	}

endif;

if ( class_exists( 'WP_Customize_Control' ) ) {
	avozova_define_off_canvas_builder_control_class();
} else {
	add_action( 'customize_register', 'avozova_define_off_canvas_builder_control_class', 1 );
}


/* =========================================================
 * 2. FRONTEND RENDERER
 * ========================================================= */

if ( ! function_exists( 'avozova_render_off_canvas_elements' ) ) :

	/**
	 * Renders the Off-Canvas elements, in the given order.
	 *
	 * Kept so template-parts/header/off-canvas.php can call it
	 * (same markup for the page and for any live preview).
	 *
	 * @param array $elements Element IDs, already validated and ordered.
	 * @return void
	 */
	function avozova_render_off_canvas_elements( $elements ) {

		if ( ! is_array( $elements ) ) {
			return;
		}

		foreach ( $elements as $element ) {

			/* Primary Menu: uses the Off-Canvas menu location. */
			if ( 'primary_menu' === $element ) :
				?>

				<nav
					class="avozova-off-canvas__navigation"
					aria-label="<?php esc_attr_e( 'Off Canvas Navigation', 'avozova' ); ?>"
				>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'off-canvas',
							'container'      => false,
							'menu_class'     => 'avozova-off-canvas__navigation-list',
							'depth'          => 0,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>

				<?php
			/* Other elements: reuse the existing Header element renderer. */
			elseif ( function_exists( 'avozova_render_header_element' ) ) :

				avozova_render_header_element( $element );

			endif;
		}
	}

endif;


if ( ! function_exists( 'avozova_render_off_canvas' ) ) :

	function avozova_render_off_canvas() {

		$item_divider = get_theme_mod(
			'avozova_off_canvas_item_divider',
			true
		);

		/* Panel Header / Panel Footer toggles (General tab, both on by default). */
		$show_header = (bool) get_theme_mod( 'avozova_off_canvas_header_enabled', true );
		$show_footer = (bool) get_theme_mod( 'avozova_off_canvas_footer_enabled', true );

		/*
		 * The selected opening style is added as a CSS class.
		 * The frontend CSS/JS handles animation and positioning.
		 */
		$opening_style = avozova_sanitize_off_canvas_opening_style(
			get_theme_mod(
				'avozova_off_canvas_opening_style',
				'slide-right'
			)
		);

		$classes = array(
			'avozova-off-canvas',
			'avozova-off-canvas--opening-' . $opening_style,
		);

		if ( $item_divider ) {
			$classes[] = 'avozova-off-canvas--has-dividers';
		}

		/* No header row: the close button floats in the top corner (off-canvas.css, 9c). */
		if ( ! $show_header ) {
			$classes[] = 'avozova-off-canvas--no-header';
		}

		get_template_part(
			'template-parts/header/off-canvas',
			null,
			array(
				'classes'          => $classes,
				'enabled_elements' => avozova_off_canvas_get_enabled_elements(),
				'opening_style'    => $opening_style,
				'show_header'      => $show_header,
				'show_footer'      => $show_footer,
				'divider_type'     => get_theme_mod( 'avozova_off_canvas_divider_style', 'solid' ),
				'title'            => get_theme_mod( 'avozova_off_canvas_title', '' ),
				'footer'           => get_theme_mod( 'avozova_off_canvas_footer', '' ),
			)
		);
	}

endif;

add_action( 'wp_footer', 'avozova_render_off_canvas' );


/* =========================================================
 * 3. BUILDER PANEL ON/OFF (inside the Customizer only)
 *
 * Changing the "Show Builder Panel" toggle puts a class on <body>:
 *   avozova-off-canvas-panel-off
 * The CSS that hides the panel is in customizer-builder.css (section 1.2).
 * ========================================================= */

if ( ! function_exists( 'avozova_enqueue_off_canvas_panel_toggle_assets' ) ) :

	/**
	 * Adds the live panel on/off JS to the Customizer.
	 *
	 * @return void
	 */
	function avozova_enqueue_off_canvas_panel_toggle_assets() {

		$js = '
( function ( api ) {
	"use strict";

	var SETTING_ID = "avozova_off_canvas_builder_panel_visible";
	var BODY_CLASS = "avozova-off-canvas-panel-off";

	function isOn( value ) {
		return true === value || 1 === value || "1" === value || "true" === value;
	}

	function apply( setting ) {
		document.body.classList.toggle( BODY_CLASS, ! isOn( setting.get() ) );
	}

	api.bind( "ready", function () {
		api( SETTING_ID, function ( setting ) {
			apply( setting );
			setting.bind( function () {
				apply( setting );
			} );
		} );
	} );
} )( wp.customize );';

		wp_add_inline_script( 'customize-controls', $js );
	}

endif;

add_action( 'customize_controls_enqueue_scripts', 'avozova_enqueue_off_canvas_panel_toggle_assets' );


/* =========================================================
 * 4. CUSTOMIZER SETTINGS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_off_canvas_customizer' ) ) {

	function avozova_register_off_canvas_customizer( $wp_customize ) {

		static $done = false;

		if ( $done ) {
			return;
		}

		$done = true;

		$section_id = 'avozova_header_off_canvas';

		/* SECTION */

		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => __( 'Off Canvas', 'avozova' ),
				'priority' => 55,
			)
		);


		/* =====================================================
		 * TABS: GENERAL / DESIGN
		 * ===================================================== */

		$wp_customize->add_setting(
			'avozova_off_canvas_tab_state',
			array(
				'default'           => 'general',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_Tabs_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Tabs_Control(
					$wp_customize,
					'avozova_off_canvas_tab_state',
					array(
						'section'  => $section_id,
						'settings' => array(
							'avozova_off_canvas_tab_state',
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

		/* 0. Show Builder Panel (panel off / on) */

		$wp_customize->add_setting(
			'avozova_off_canvas_builder_panel_visible',
			array(
				'default'           => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
				'transport'         => 'postMessage',
			)
		);

		$off_canvas_panel_visible_args = array(
			'label'       => __( 'Show Builder Panel', 'avozova' ),
			'description' => __( 'Hide the panel to see the preview clearly.', 'avozova' ),
			'section'     => $section_id,
			'priority'    => 6,
		);

		if ( class_exists( 'Avozova_Toggle_Control' ) ) {

			$off_canvas_panel_visible_args['input_attrs'] = array(
				'toggle_style' => 'square',
				'toggle_size'  => 'medium',
			);

			$wp_customize->add_control(
				new Avozova_Toggle_Control(
					$wp_customize,
					'avozova_off_canvas_builder_panel_visible',
					$off_canvas_panel_visible_args
				)
			);

		} else {

			$off_canvas_panel_visible_args['type'] = 'checkbox';

			$wp_customize->add_control(
				'avozova_off_canvas_builder_panel_visible',
				$off_canvas_panel_visible_args
			);
		}


		/* Divider after the panel toggle (reusable Divider component, saves nothing) */

		if ( function_exists( 'avozova_add_divider_control' ) ) {

			avozova_add_divider_control(
				$wp_customize,
				'avozova_off_canvas_builder_panel_divider',
				$section_id,
				array( 'type' => 'solid' ),
				7
			);
		}


		/* 1. Configure Menu Shortcut / Sub-Panel Trigger */

		$wp_customize->add_setting(
			'avozova_oc_general_subpanel',
			array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_SubPanel_Trigger_Control(
					$wp_customize,
					'avozova_oc_general_subpanel',
					array(
						'label'       => __( 'Configure Menu from Here.', 'avozova' ),
						'description' => __( 'Manage menu locations.', 'avozova' ),
						'section'     => $section_id,
						'subpanel_id' => 'nav_menus',
						'priority'    => 8,
					)
				)
			);
		}


		/* 2. Opening Style */

		$wp_customize->add_setting(
			'avozova_off_canvas_opening_style',
			array(
				'default'           => 'slide-right',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_opening_style',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'avozova_off_canvas_opening_style',
			array(
				'type'        => 'select',
				'label'       => __( 'Opening Style', 'avozova' ),
				'description' => __(
					'Choose how the Off-Canvas panel should appear.',
					'avozova'
				),
				'section'     => $section_id,
				'priority'    => 9,
				'choices'     => array(
					'slide-right' => __( 'Slide from Right', 'avozova' ),
					'slide-left'  => __( 'Slide from Left', 'avozova' ),
					'full-screen' => __( 'Full Screen', 'avozova' ),
					'dropdown'    => __( 'Drop Down', 'avozova' ),
					'fade'        => __( 'Fade In', 'avozova' ),
				),
			)
		);


		/* 3. Item Divider */

		$wp_customize->add_setting(
			'avozova_off_canvas_item_divider',
			array(
				'default'           => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
				'transport'         => 'refresh',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_Toggle_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Toggle_Control(
					$wp_customize,
					'avozova_off_canvas_item_divider',
					array(
						'label'    => __( 'Item Divider', 'avozova' ),
						'section'  => $section_id,
						'priority' => 10,
					)
				)
			);
		}


		/* Divider Line 1 (reusable Divider component, saves nothing) */

		if ( function_exists( 'avozova_add_divider_control' ) ) {

			avozova_add_divider_control(
				$wp_customize,
				'avozova_off_canvas_general_divider_1',
				$section_id,
				array( 'type' => 'solid' ),
				12
			);
		}


		/*
		 * 3b. Panel Header and Panel Footer: sub-panel triggers with an on/off
		 * toggle. The gear opens the section of the panel header / footer; the
		 * toggle switches it on or off (both on by default). The trigger control
		 * IDs stay the same (the tabs JS lists them); the toggle is bound to its
		 * own setting through 'settings'.
		 */

		foreach (
			array(
				'avozova_oc_header_subpanel' => array(
					'setting'     => 'avozova_off_canvas_header_enabled',
					'label'       => __( 'Panel Header', 'avozova' ),
					'description' => __( 'Turn the header on or off. The gear opens its title, colors and spacing.', 'avozova' ),
					'section'     => 'avozova_off_canvas_header_section',
					'priority'    => 13,
				),
				'avozova_oc_footer_subpanel' => array(
					'setting'     => 'avozova_off_canvas_footer_enabled',
					'label'       => __( 'Panel Footer', 'avozova' ),
					'description' => __( 'Turn the footer on or off. The gear opens its text, colors and spacing.', 'avozova' ),
					'section'     => 'avozova_off_canvas_footer_section',
					'priority'    => 14,
				),
			) as $shortcut_id => $shortcut
		) {

			$wp_customize->add_setting(
				$shortcut['setting'],
				array(
					'default'           => true,
					'sanitize_callback' => 'rest_sanitize_boolean',
					'transport'         => 'refresh',
				)
			);

			if ( avozova_off_canvas_control_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {

				$wp_customize->add_control(
					new Avozova_SubPanel_Trigger_Control(
						$wp_customize,
						$shortcut_id,
						array(
							'label'        => $shortcut['label'],
							'description'  => $shortcut['description'],
							'section'      => $section_id,
							'settings'     => array(
								'default' => $shortcut['setting'],
							),
							'subpanel_id'  => $shortcut['section'],
							'show_toggle'  => true,
							'toggle_style' => 'pill',
							'toggle_size'  => 'small',
							'priority'     => $shortcut['priority'],
						)
					)
				);
			}
		}


		/*
		 * 3c. Element Boxes: sub-panel trigger (gear only, no toggle). It opens the
		 * "Element Boxes" section (off-canvas/off-canvas-boxes.php) that holds all the
		 * settings of the boxes the elements sit in.
		 */

		$wp_customize->add_setting(
			'avozova_oc_boxes_subpanel',
			array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_SubPanel_Trigger_Control(
					$wp_customize,
					'avozova_oc_boxes_subpanel',
					array(
						'label'       => __( 'Element Boxes', 'avozova' ),
						'description' => __( 'Style, spacing, border and colors of the box around each element.', 'avozova' ),
						'section'     => $section_id,
						'subpanel_id' => 'avozova_off_canvas_boxes_section',
						'priority'    => 15,
					)
				)
			);
		}


		/* 4. Content Alignment */

		$wp_customize->add_setting(
			'avozova_off_canvas_content_align',
			array(
				'default'           => 'left',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_align',
				'transport'         => 'refresh',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_Alignment_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Alignment_Control(
					$wp_customize,
					'avozova_off_canvas_content_align',
					array(
						'label'    => __( 'Content Alignment', 'avozova' ),
						'section'  => $section_id,
						'priority' => 22,
						'choices'  => array(
							'left'   => __( 'Left', 'avozova' ),
							'center' => __( 'Center', 'avozova' ),
							'right'  => __( 'Right', 'avozova' ),
						),
					)
				)
			);
		}


		/* Divider Line 2 (reusable Divider component, saves nothing) */

		if ( function_exists( 'avozova_add_divider_control' ) ) {

			avozova_add_divider_control(
				$wp_customize,
				'avozova_off_canvas_general_divider_2',
				$section_id,
				array( 'type' => 'solid' ),
				25
			);
		}


		/* 5. Elements (Off-Canvas Builder: list + floating panel) */

		$wp_customize->add_setting(
			'avozova_off_canvas_builder_data',
			array(
				'default'           => wp_json_encode( avozova_off_canvas_default_builder() ),
				'sanitize_callback' => 'avozova_sanitize_off_canvas_builder_data',
				'transport'         => 'refresh',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_Off_Canvas_Builder_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Off_Canvas_Builder_Control(
					$wp_customize,
					'avozova_off_canvas_builder_data',
					array(
						'label'    => __( 'Off Canvas Builder', 'avozova' ),
						'section'  => $section_id,
						'priority' => 30,
					)
				)
			);
		}


		/* =====================================================
		 * DESIGN TAB
		 * ===================================================== */

		/* Background Color (empty = theme color, follows Night Mode) */

		$wp_customize->add_setting(
			'avozova_off_canvas_bg_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_color',
				'transport'         => 'refresh',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_Color_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					'avozova_off_canvas_bg_color',
					array(
						'label'    => __( 'Background Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 110,
					)
				)
			);
		}


		/* Text Color (empty = theme color, follows Night Mode) */

		$wp_customize->add_setting(
			'avozova_off_canvas_text_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_color',
				'transport'         => 'refresh',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_Color_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					'avozova_off_canvas_text_color',
					array(
						'label'    => __( 'Text Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 120,
					)
				)
			);
		}


		/* Overlay Color (empty = theme heading color) */

		$wp_customize->add_setting(
			'avozova_off_canvas_overlay_color',
			array(
				'default'           => '',
				'sanitize_callback' => 'avozova_sanitize_off_canvas_color',
				'transport'         => 'refresh',
			)
		);

		if ( avozova_off_canvas_control_exists( 'Avozova_Color_Control' ) ) {

			$wp_customize->add_control(
				new Avozova_Color_Control(
					$wp_customize,
					'avozova_off_canvas_overlay_color',
					array(
						'label'    => __( 'Overlay Color', 'avozova' ),
						'section'  => $section_id,
						'priority' => 130,
					)
				)
			);
		}


		/* Divider before Overlay Opacity (reusable Divider component, saves nothing) */

		if ( function_exists( 'avozova_add_divider_control' ) ) {

			avozova_add_divider_control(
				$wp_customize,
				'avozova_off_canvas_design_divider_2',
				$section_id,
				array( 'type' => 'solid' ),
				135
			);
		}


		/* Divider Line 3 (reusable Divider component, saves nothing) */

		if ( function_exists( 'avozova_add_divider_control' ) ) {

			avozova_add_divider_control(
				$wp_customize,
				'avozova_off_canvas_design_divider_1',
				$section_id,
				array( 'type' => 'solid' ),
				145
			);
		}
	}
}

add_action( 'customize_register', 'avozova_register_off_canvas_customizer', 20 );