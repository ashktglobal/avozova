<?php
/**
 * Avozova Theme - Alignment Customizer Control
 *
 * File: inc/customizer/controls/avozova-alignment.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Alignment_Control' ) ) :

	class Avozova_Alignment_Control extends WP_Customize_Control {

		public $type = 'avozova_alignment';

		public function render_content() {
			if ( empty( $this->choices ) ) {
				$this->choices = array(
					'left'   => __( 'Left', 'avozova' ),
					'center' => __( 'Center', 'avozova' ),
					'right'  => __( 'Right', 'avozova' ),
				);
			}

			// Ultra-Modern Rounded Pill SVG Alignment Icons.
			$default_icons = array(
				'left'    => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="3.5" width="12" height="2" rx="1" fill="currentColor"/><rect x="2" y="7.5" width="8" height="2" rx="1" fill="currentColor"/><rect x="2" y="11.5" width="10" height="2" rx="1" fill="currentColor"/></svg>',
				'center'  => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="3.5" width="12" height="2" rx="1" fill="currentColor"/><rect x="4" y="7.5" width="8" height="2" rx="1" fill="currentColor"/><rect x="3" y="11.5" width="10" height="2" rx="1" fill="currentColor"/></svg>',
				'right'   => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="3.5" width="12" height="2" rx="1" fill="currentColor"/><rect x="6" y="7.5" width="8" height="2" rx="1" fill="currentColor"/><rect x="4" y="11.5" width="10" height="2" rx="1" fill="currentColor"/></svg>',
				'justify' => '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="3.5" width="12" height="2" rx="1" fill="currentColor"/><rect x="2" y="7.5" width="12" height="2" rx="1" fill="currentColor"/><rect x="2" y="11.5" width="12" height="2" rx="1" fill="currentColor"/></svg>',
			);
			?>
			<div class="avozova-alignment-control-wrapper">
				<?php if ( ! empty( $this->label ) ) : ?>
					<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>

				<div class="avozova-alignment-button-group">
					<?php foreach ( $this->choices as $value => $data ) :
						$active_class = ( $this->value() === $value ) ? 'active' : '';

						if ( is_array( $data ) ) {
							$item_label = isset( $data['label'] ) ? $data['label'] : $value;
							$item_icon  = isset( $data['icon'] ) ? $data['icon'] : ( isset( $default_icons[ $value ] ) ? $default_icons[ $value ] : '' );
						} else {
							$item_label = $data;
							$item_icon  = isset( $default_icons[ $value ] ) ? $default_icons[ $value ] : '';
						}
						?>
						<label class="avozova-alignment-btn <?php echo esc_attr( $active_class ); ?>" title="<?php echo esc_attr( $item_label ); ?>">
							<input type="radio" name="<?php echo esc_attr( $this->id ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php $this->link(); ?> <?php checked( $this->value(), $value ); ?> style="display: none;">
							<span class="avozova-alignment-icon"><?php echo function_exists( 'avozova_kses_svg' ) ? avozova_kses_svg( $item_icon ) : ''; ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		}
	}

endif;