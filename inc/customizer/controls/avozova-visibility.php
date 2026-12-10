<?php
/**
 * =========================================================
 * Avozova - Device Visibility Control
 * =========================================================
 *
 * File: inc/customizer/controls/avozova-visibility.php
 *
 * The multi-select Device Visibility control: the user picks the devices
 * (Desktop, Tablet, Mobile) an element shows on; the value is saved as a
 * comma separated list ("desktop,tablet,mobile").
 *
 * Related files (each does one job):
 *  - Device list      : avozova_get_device_definitions()   (inc/shared/avozova-helpers.php)
 *  - Front-end CSS    : avozova_get_visibility_css()       (inc/shared/avozova-visibility-css.php)
 *  - Button behaviour : assets/js/customizer/controls/avozova-visibility.js
 *  - Button style     : assets/css/customizer/controls/avozova-visibility.css
 *
 * The single-select Responsive Device Switcher (saves nothing, switches the
 * preview device) lives in inc/customizer/controls/avozova-responsive.php.
 * The two controls do not depend on each other.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Device_Multi_Control' ) ) {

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

			$devices = function_exists( 'avozova_get_device_definitions' )
				? avozova_get_device_definitions()
				: array();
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