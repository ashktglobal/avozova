<?php
/**
 * File: inc/customizer/controls/avozova-slider.php
 *
 * Avozova - Custom Unified Slider Control
 * 
 * @package Avozova
 */

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}

if ( ! class_exists( 'Avozova_Customize_Slider_Control' ) ) {

	class Avozova_Customize_Slider_Control extends WP_Customize_Control {

		public $type = 'avozova_slider';

		public function render_content() {

			$input_id = '_customize-input-' . $this->id;
			$value    = $this->value();
			$min      = isset( $this->input_attrs['min'] ) ? $this->input_attrs['min'] : 0;
			$max      = isset( $this->input_attrs['max'] ) ? $this->input_attrs['max'] : 2000;
			$step     = isset( $this->input_attrs['step'] ) ? $this->input_attrs['step'] : 1;
			$unit     = isset( $this->input_attrs['unit'] ) ? $this->input_attrs['unit'] : 'px';
			$default  = isset( $this->setting->default ) ? $this->setting->default : '';

			$unique_id = 'avozova-slider-ctrl-' . preg_replace( '/[^A-Za-z0-9_-]/', '-', $this->id );
			?>

			<div class="avozova-slider-control-container" id="<?php echo esc_attr( $unique_id ); ?>">

				<div class="avozova-slider-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">

					<?php if ( ! empty( $this->label ) ) : ?>
						<span class="customize-control-title" style="margin: 0; font-weight: 600; font-size: 13px;">
							<span><?php echo esc_html( $this->label ); ?></span>
						</span>
					<?php endif; ?>

					<div class="avozova-slider-actions" style="display: flex; align-items: center; gap: 6px;">

						<span class="avozova-unit-wrapper" title="<?php esc_attr_e( 'Change Unit', 'avozova' ); ?>">
							<span class="avozova-unit-label"><?php echo esc_html( $unit ); ?></span>

							<div class="avozova-unit-dropdown">
								<span class="avozova-unit-option" data-unit="px">px</span>
								<span class="avozova-unit-option" data-unit="%">%</span>
								<span class="avozova-unit-option" data-unit="em">em</span>
								<span class="avozova-unit-option" data-unit="rem">rem</span>
							</div>
						</span>

						<button
							type="button"
							class="avozova-reset-action avozova-slider-reset"
							data-reset_value="<?php echo esc_attr( $default ); ?>"
							title="<?php esc_attr_e( 'Reset Value', 'avozova' ); ?>"
						>
							<span class="dashicons dashicons-image-rotate"></span>
						</button>

					</div>
				</div>

				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description" style="display: block; margin-bottom: 6px;">
						<?php echo esc_html( $this->description ); ?>
					</span>
				<?php endif; ?>

				<div class="avozova-slider-wrapper">

					<div class="avozova-range-container">

						<input
							type="range"
							min="<?php echo esc_attr( $min ); ?>"
							max="<?php echo esc_attr( $max ); ?>"
							step="<?php echo esc_attr( $step ); ?>"
							value="<?php echo esc_attr( $value ); ?>"
							class="avozova-range-slider"
							aria-label="<?php echo esc_attr( $this->label ); ?>"
						>

						<output
							class="avozova-slider-value-popup"
							aria-hidden="true"
						>
							<span class="avozova-slider-popup-value"><?php echo esc_html( $value ); ?></span>
							<span class="avozova-slider-popup-unit"><?php echo esc_html( $unit ); ?></span>
						</output>

					</div>

					<div class="avozova-number-input-wrapper">

						<input
							type="number"
							id="<?php echo esc_attr( $input_id ); ?>"
							min="<?php echo esc_attr( $min ); ?>"
							max="<?php echo esc_attr( $max ); ?>"
							step="<?php echo esc_attr( $step ); ?>"
							value="<?php echo esc_attr( $value ); ?>"
							class="avozova-number-input"
							<?php $this->link(); ?>
						>

					</div>

				</div>
			</div>

			<?php
		}
	}
}
