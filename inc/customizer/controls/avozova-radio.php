<?php
/**
 * Avozova - Radio (Customizer)
 * 
 * File: inc/customizer/controls/avozova-radio.php
 * 
 * Description: Modular Radio Controls for Avozova Theme.
 * Package: Avozova
 * Author: Avozova Developer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}


/* ==========================================================================
   1. SECTION: Standard Radio Control
   ========================================================================== */

if ( ! class_exists( 'Avozova_Radio_Control' ) ) {

	class Avozova_Radio_Control extends WP_Customize_Control {

		public $type = 'avozova-radio';

		public function render_content() {
			if ( empty( $this->choices ) ) {
				return;
			}
			?>
			<div>
				<?php if ( ! empty( $this->label ) ) : ?>
					<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
				<?php endif; ?>

				<div class="avozova-standard-radio-wrapper">
					<?php foreach ( $this->choices as $value => $label ) : ?>
						<label class="avozova-radio-label-item">
							<input type="radio" name="<?php echo esc_attr( $this->id ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php $this->link(); ?> <?php checked( $this->value(), $value ); ?> />
							<span><?php echo esc_html( $label ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		}
	}
}


/* ==========================================================================
   2. SECTION: 2-Button Segmented Radio Control
   ========================================================================== */

if ( ! class_exists( 'Avozova_Radio_2_Control' ) ) {

	class Avozova_Radio_2_Control extends WP_Customize_Control {

		public $type = 'avozova-radio-2';

		public function render_content() {
			if ( empty( $this->choices ) ) {
				return;
			}
			?>
			<div>
				<?php if ( ! empty( $this->label ) ) : ?>
					<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
				<?php endif; ?>

				<div class="avozova-segmented-radio-group avozova-radio-col-2">
					<?php foreach ( $this->choices as $value => $label ) : ?>
						<label class="avozova-segmented-label">
							<input type="radio" name="<?php echo esc_attr( $this->id ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php $this->link(); ?> <?php checked( $this->value(), $value ); ?> />
							<span class="avozova-radio-text"><?php echo esc_html( $label ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		}
	}
}


/* ==========================================================================
   3. SECTION: 3-Button Segmented Radio Control
   ========================================================================== */

if ( ! class_exists( 'Avozova_Radio_3_Control' ) ) {

	class Avozova_Radio_3_Control extends WP_Customize_Control {

		public $type = 'avozova-radio-3';

		public function render_content() {
			if ( empty( $this->choices ) ) {
				return;
			}
			?>
			<div>
				<?php if ( ! empty( $this->label ) ) : ?>
					<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
				<?php endif; ?>

				<div class="avozova-segmented-radio-group avozova-radio-col-3">
					<?php foreach ( $this->choices as $value => $label ) : ?>
						<label class="avozova-segmented-label">
							<input type="radio" name="<?php echo esc_attr( $this->id ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php $this->link(); ?> <?php checked( $this->value(), $value ); ?> />
							<span class="avozova-radio-text"><?php echo esc_html( $label ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		}
	}
}


/* ==========================================================================
   4. SECTION: Radio Field Helper (for use inside drawers)
   Same markup as Avozova_Radio_Control, for places where a control class
   cannot be used (e.g. inside Avozova_Drawer_Control 'drawer_content').
   Usage: avozova_render_radio_field( 'setting_id', array( 'value' => 'Label' ), 'Title' );
   ========================================================================== */

if ( ! function_exists( 'avozova_render_radio_field' ) ) {

	function avozova_render_radio_field( $setting_id, $choices, $label = '' ) {
		if ( empty( $setting_id ) || empty( $choices ) || ! is_array( $choices ) ) {
			return;
		}
		?>
		<div class="customize-control customize-control-avozova-radio">
			<?php if ( '' !== $label ) : ?>
				<span class="customize-control-title"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>

			<div class="avozova-standard-radio-wrapper">
				<?php foreach ( $choices as $value => $choice_label ) : ?>
					<label class="avozova-radio-label-item">
						<input type="radio" name="<?php echo esc_attr( '_customize-radio-' . $setting_id ); ?>" value="<?php echo esc_attr( $value ); ?>" data-customize-setting-link="<?php echo esc_attr( $setting_id ); ?>" />
						<span><?php echo esc_html( $choice_label ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}