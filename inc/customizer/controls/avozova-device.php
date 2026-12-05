<?php
/**
 * =========================================================
 * Avozova - Unified Device Visibility Controls
 * Single & Multi-Select
 * =========================================================
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. DEVICE DEFINITIONS
 * ========================================================= */

/**
 * Get available device definitions.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_device_definitions' ) ) {

	function avozova_get_device_definitions() {

		return array(

			'desktop' => array(
				'icon'  => 'dashicons-desktop',
				'label' => __( 'Desktop View', 'avozova' ),
			),

			'tablet' => array(
				'icon'  => 'dashicons-tablet',
				'label' => __( 'Tablet View', 'avozova' ),
			),

			'mobile' => array(
				'icon'  => 'dashicons-smartphone',
				'label' => __( 'Mobile View', 'avozova' ),
			),

		);
	}
}


/* =========================================================
 * 2. CUSTOMIZER DEVICE CONTROLS
 * ========================================================= */

if ( class_exists( 'WP_Customize_Control' ) ) {


	/* =====================================================
	 * 2.1. SINGLE-SELECT DEVICE VISIBILITY CONTROL
	 * ===================================================== */

	if ( ! class_exists( 'Avozova_Customize_Device_Visibility_Control' ) ) {

		class Avozova_Customize_Device_Visibility_Control extends WP_Customize_Control {

			public $type = 'text';


			/**
			 * Render Single-Select Device Control.
			 */
			public function render_content() {

				$value = $this->value();

				if ( empty( $value ) ) {
					$value = 'desktop';
				}

				// Build a safe class-like ID here, escape only on output.
				$unique_id = 'avozova-device-ctrl-' . sanitize_html_class(
					str_replace(
						array( '[', ']' ),
						array( '-', '' ),
						$this->id
					)
				);
				?>

				<div
					class="avozova-design-group avozova-device-control-container"
					id="<?php echo esc_attr( $unique_id ); ?>"
				>

					<?php if ( ! empty( $this->label ) ) : ?>

						<span class="customize-control-title">
							<?php echo esc_html( $this->label ); ?>
						</span>

					<?php endif; ?>


					<?php if ( ! empty( $this->description ) ) : ?>

						<span class="description customize-control-description">
							<?php echo esc_html( $this->description ); ?>
						</span>

					<?php endif; ?>


					<div class="avozova-device-switcher" data-active="<?php echo esc_attr( $value ); ?>">

						<?php

						$devices = avozova_get_device_definitions();

						foreach ( $devices as $device_key => $device_data ) :

							$is_active    = ( $value === $device_key );
							$active_class = $is_active ? ' active' : '';

							?>

							<button
								type="button"
								class="avozova-device-btn<?php echo esc_attr( $active_class ); ?>"
								data-device="<?php echo esc_attr( $device_key ); ?>"
								title="<?php echo esc_attr( $device_data['label'] ); ?>"
								aria-label="<?php echo esc_attr( $device_data['label'] ); ?>"
								aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>"
							>

								<span
									class="dashicons <?php echo esc_attr( $device_data['icon'] ); ?>"
								></span>

							</button>

						<?php endforeach; ?>

					</div>


					<input
						type="hidden"
						class="avozova-device-hidden-val"
						value="<?php echo esc_attr( $value ); ?>"
						<?php $this->link(); ?>
					/>

				</div>

				<?php
			}
		}
	}


	/* =====================================================
	 * 2.2. MULTI-SELECT DEVICE VISIBILITY CONTROL
	 * ===================================================== */

	if ( ! class_exists( 'Avozova_Device_Multi_Control' ) ) {

		class Avozova_Device_Multi_Control extends WP_Customize_Control {

			public $type = 'text';


			/**
			 * Render Multi-Select Device Control.
			 */
			public function render_content() {

				$value = $this->value();

				if ( is_string( $value ) ) {

					$selected_devices = ! empty( $value )
						? array_map( 'trim', explode( ',', $value ) )
						: array();

				} elseif ( is_array( $value ) ) {

					$selected_devices = $value;

				} else {

					$selected_devices = array();
				}

				// Build a safe class-like ID here, escape only on output.
				$unique_id = 'avozova-device-multi-ctrl-' . sanitize_html_class(
					str_replace(
						array( '[', ']' ),
						array( '-', '' ),
						$this->id
					)
				);
				?>

				<div
					class="avozova-design-group avozova-device-control-container"
					id="<?php echo esc_attr( $unique_id ); ?>"
				>

					<?php if ( ! empty( $this->label ) ) : ?>

						<span class="customize-control-title">
							<?php echo esc_html( $this->label ); ?>
						</span>

					<?php endif; ?>


					<?php if ( ! empty( $this->description ) ) : ?>

						<span class="description customize-control-description">
							<?php echo esc_html( $this->description ); ?>
						</span>

					<?php endif; ?>


					<div class="avozova-device-multi-switcher">

						<?php

						$devices = avozova_get_device_definitions();

						foreach ( $devices as $device_key => $device_data ) :

							$is_active = in_array(
								$device_key,
								$selected_devices,
								true
							);

							$active_class = $is_active ? ' active' : '';

							?>

							<button
								type="button"
								class="avozova-device-multi-btn<?php echo esc_attr( $active_class ); ?>"
								data-device="<?php echo esc_attr( $device_key ); ?>"
								title="<?php echo esc_attr( $device_data['label'] ); ?>"
								aria-label="<?php echo esc_attr( $device_data['label'] ); ?>"
								aria-pressed="<?php echo $is_active ? 'true' : 'false'; ?>"
							>

								<span
									class="dashicons <?php echo esc_attr( $device_data['icon'] ); ?>"
								></span>

							</button>

						<?php endforeach; ?>

					</div>


					<input
						type="hidden"
						class="avozova-device-hidden-val"
						value="<?php echo esc_attr(
							is_array( $value )
								? implode( ',', $value )
								: $value
						); ?>"
						<?php $this->link(); ?>
					/>

				</div>

				<?php
			}
		}
	}
}


/* =========================================================
 * 3. FRONTEND DEVICE VISIBILITY ENGINE
 * ========================================================= */


/* =========================================================
 * 3.1. DEVICE VISIBILITY RULES
 * ========================================================= */

/**
 * Get reusable frontend device visibility rules.
 *
 * Each rule contains:
 * - Customizer setting ID
 * - Frontend selector
 * - Default device(s)
 *
 * The default is "desktop,tablet,mobile" so that on a fresh
 * install (before anything is saved in the Customizer) the
 * site title, tagline and logo are visible on every device.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_device_visibility_rules' ) ) {

	function avozova_get_device_visibility_rules() {

		return array(

			'avozova_site_title_visibility' => array(
				'selector' => '.site-title, .avozova-site-title',
				'default'  => 'desktop,tablet,mobile',
			),

			'avozova_tagline_visibility' => array(
				'selector' => '.site-description, .avozova-site-description',
				'default'  => 'desktop,tablet,mobile',
			),

			'avozova_logo_visibility' => array(
				'selector' => '.custom-logo-link, .avozova-site-logo',
				'default'  => 'desktop,tablet,mobile',
			),

		);
	}
}


/* =========================================================
 * 3.2. DEVICE VALUE PROCESSING
 * ========================================================= */

/**
 * Convert saved device visibility value into a clean device array.
 *
 * Always returns only allowed devices, without duplicates, in the
 * fixed order desktop, tablet, mobile.
 *
 * @param mixed  $value   Saved Customizer value.
 * @param string $default Default device.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_active_visibility_devices' ) ) {

	function avozova_get_active_visibility_devices( $value, $default = 'desktop' ) {

		$allowed = array( 'desktop', 'tablet', 'mobile' );

		if ( is_array( $value ) ) {

			$devices = $value;

		} elseif ( is_string( $value ) ) {

			$value = trim( $value );

			// An explicitly empty value means that no device has been selected.
			if ( '' === $value ) {
				return array();
			}

			$devices = explode( ',', $value );

		} else {

			$devices = array( $default );
		}

		// Trim scalar items, drop anything else (nested arrays, objects).
		$devices = array_map(
			function ( $device ) {
				return is_scalar( $device ) ? trim( (string) $device ) : '';
			},
			$devices
		);

		// Intersecting in this direction keeps the canonical $allowed order.
		return array_values( array_intersect( $allowed, $devices ) );
	}
}


/* =========================================================
 * 3.3. DEVICE VISIBILITY CSS GENERATION
 * ========================================================= */

/**
 * Generate frontend CSS for Device Visibility settings.
 *
 * Selected devices remain visible.
 * Unselected devices are hidden.
 *
 * Breakpoints come from avozova_get_breakpoints() (avozova-helpers.php),
 * the same source the color engine uses:
 *
 * Desktop : above the tablet breakpoint
 * Tablet  : above the mobile breakpoint, up to the tablet breakpoint
 * Mobile  : up to the mobile breakpoint
 *
 * @return string
 */
if ( ! function_exists( 'avozova_get_device_visibility_css' ) ) {

	function avozova_get_device_visibility_css() {

		$rules = avozova_get_device_visibility_rules();

		if ( empty( $rules ) ) {
			return '';
		}

		$breakpoints = function_exists( 'avozova_get_breakpoints' )
			? avozova_get_breakpoints()
			: array(
				'tablet' => 1024,
				'mobile' => 575,
			);

		$tablet_max  = (int) $breakpoints['tablet'];
		$mobile_max  = (int) $breakpoints['mobile'];
		$desktop_min = $tablet_max + 1;
		$tablet_min  = $mobile_max + 1;

		$css = '';

		foreach ( $rules as $setting_id => $rule ) {

			if (
				empty( $rule['selector'] ) ||
				! isset( $rule['default'] )
			) {
				continue;
			}

			$selector = $rule['selector'];
			$default  = $rule['default'];

			$saved_value = get_theme_mod(
				$setting_id,
				$default
			);

			$active_devices = avozova_get_active_visibility_devices(
				$saved_value,
				$default
			);

			$hide_on_desktop = ! in_array( 'desktop', $active_devices, true );
			$hide_on_tablet  = ! in_array( 'tablet', $active_devices, true );
			$hide_on_mobile  = ! in_array( 'mobile', $active_devices, true );

			if ( $hide_on_desktop ) {

				$css .= "@media screen and (min-width: {$desktop_min}px) {\n";
				$css .= "    {$selector} { display: none !important; }\n";
				$css .= "}\n";
			}

			if ( $hide_on_tablet ) {

				$css .= "@media screen and (min-width: {$tablet_min}px) and (max-width: {$tablet_max}px) {\n";
				$css .= "    {$selector} { display: none !important; }\n";
				$css .= "}\n";
			}

			if ( $hide_on_mobile ) {

				$css .= "@media screen and (max-width: {$mobile_max}px) {\n";
				$css .= "    {$selector} { display: none !important; }\n";
				$css .= "}\n";
			}
		}

		return $css;
	}
}