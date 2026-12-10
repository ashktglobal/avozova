<?php
/**
 * Avozova - Responsive Device Switcher Control
 *
 * File: inc/customizer/controls/avozova-responsive.php
 *
 * A single-select Desktop / Tablet / Mobile switcher for the Customizer.
 * It saves nothing: a click changes the Customizer preview device (like the
 * WordPress Desktop / Tablet / Mobile icons), so the Responsive controls
 * (.avozova-responsive-control) show the field of that device.
 *
 * The device list comes from avozova_get_device_definitions().
 * The multi-select Device Visibility control (which does save a value) lives in
 * inc/customizer/controls/avozova-device.php.
 *
 * Note: the class name still says "Device_Visibility" for older code that uses it;
 * renaming it is a separate step.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Customize_Device_Visibility_Control' ) ) {

	class Avozova_Customize_Device_Visibility_Control extends WP_Customize_Control {

		public $type = 'text';


		/**
		 * Render the Responsive Device Switcher.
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


				<div class="avozova-device-switcher" data-active="<?php echo esc_attr( $value ); ?>">

					<?php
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