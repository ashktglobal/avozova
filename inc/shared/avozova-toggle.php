<?php
/**
 * Avozova Reusable Toggle Control
 *
 * File: inc/shared/avozova-toggle.php
 *
 * Assets (CSS / JS) are NOT enqueued here. They are enqueued by
 * inc/shared/loader.php.
 *
 * Two parts:
 * 1. Plain functions (available on the front end AND in the Customizer):
 *    - avozova_toggle_modifier_classes()
 *    - avozova_render_toggle_switch()
 * 2. Avozova_Toggle_Control (Customizer only). Its static helpers call
 *    the plain functions, so the markup lives in one place.
 *
 * Usage in the Customizer:
 *
 * $wp_customize->add_setting(
 *     'avozova_example_toggle',
 *     array(
 *         'default'           => false,
 *         'sanitize_callback' => 'avozova_sanitize_toggle',
 *     )
 * );
 *
 * $wp_customize->add_control(
 *     new Avozova_Toggle_Control(
 *         $wp_customize,
 *         'avozova_example_toggle',
 *         array(
 *             'label'       => __( 'Example', 'avozova' ),
 *             'section'     => 'avozova_example_section',
 *             'input_attrs' => array(
 *                 'toggle_style' => 'pill',
 *                 'toggle_size'  => 'medium',
 *             ),
 *         )
 *     )
 * );
 *
 * Usage anywhere else (front end, Pro plugin, cards):
 *
 * if ( function_exists( 'avozova_render_toggle_switch' ) ) {
 *     $classes = avozova_toggle_modifier_classes( 'pill', 'medium' );
 *     ?>
 *     <div class="avozova-toggle-control <?php echo esc_attr( $classes ); ?>">
 *         <?php
 *         avozova_render_toggle_switch(
 *             'my-checkbox-id',
 *             '',
 *             false,
 *             __( 'Toggle', 'avozova' ),
 *             array(
 *                 'input_class' => 'my-hook-class',
 *                 'attributes'  => array( 'data-my-attr' => 'value' ),
 *             )
 *         );
 *         ?>
 *     </div>
 *     <?php
 * }
 *
 * The wrapper MUST carry "avozova-toggle-control" (it holds the CSS
 * variables) plus the classes from avozova_toggle_modifier_classes().
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a toggle (checkbox) value.
 *
 * Use as the setting's sanitize_callback.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
if ( ! function_exists( 'avozova_sanitize_toggle' ) ) {
	function avozova_sanitize_toggle( $value ) {
		return wp_validate_boolean( $value );
	}
}

/**
 * Build the style and size modifier classes of a toggle.
 *
 * Supported styles: pill, rounded, square, outline, custom.
 * Supported sizes: small, medium, large.
 * Anything else falls back to pill / medium.
 *
 * @param string $style Toggle style.
 * @param string $size  Toggle size.
 * @return string Space separated class names.
 */
if ( ! function_exists( 'avozova_toggle_modifier_classes' ) ) {
	function avozova_toggle_modifier_classes( $style = 'pill', $size = 'medium' ) {
		$allowed_styles = array(
			'pill',
			'rounded',
			'square',
			'outline',
			'custom',
		);

		$allowed_sizes = array(
			'small',
			'medium',
			'large',
		);

		$style = sanitize_key( $style );
		$size  = sanitize_key( $size );

		if ( ! in_array( $style, $allowed_styles, true ) ) {
			$style = 'pill';
		}

		if ( ! in_array( $size, $allowed_sizes, true ) ) {
			$size = 'medium';
		}

		return 'avozova-toggle--' . $style . ' avozova-toggle-size--' . $size;
	}
}

/**
 * Print the switch itself (label, checkbox, track and thumb).
 *
 * The caller prints the wrapper that carries "avozova-toggle-control"
 * and the modifier classes from avozova_toggle_modifier_classes().
 *
 * Optional $args:
 * - input_class (string): extra class(es) for the checkbox, as a hook
 *   for the caller's own JavaScript or CSS.
 * - attributes (array): extra attributes for the checkbox, for example
 *   array( 'data-night-mode' => '1' ). Names are sanitized, values escaped.
 *
 * @param string $input_id   ID of the checkbox (the label points to it).
 * @param string $link_attr  data-customize-setting-link attribute, from
 *                           WP_Customize_Control::get_link(). Pass an empty
 *                           string outside the Customizer.
 * @param bool   $is_checked Current value.
 * @param string $aria_label Accessible name. Pass an empty string when a
 *                           visible label already points to the checkbox.
 * @param array  $args       Optional extras (see above).
 * @return void
 */
if ( ! function_exists( 'avozova_render_toggle_switch' ) ) {
	function avozova_render_toggle_switch( $input_id, $link_attr, $is_checked, $aria_label = '', $args = array() ) {
		$args = is_array( $args ) ? $args : array();

		$input_class = 'avozova-toggle__input';

		if ( ! empty( $args['input_class'] ) ) {
			$input_class .= ' ' . $args['input_class'];
		}

		$extra_attrs = '';

		if ( ! empty( $args['attributes'] ) && is_array( $args['attributes'] ) ) {
			foreach ( $args['attributes'] as $attr_name => $attr_value ) {
				$attr_name = sanitize_key( $attr_name );

				if ( '' === $attr_name ) {
					continue;
				}

				$extra_attrs .= ' ' . $attr_name . '="' . esc_attr( $attr_value ) . '"';
			}
		}
		?>
		<label
			class="avozova-toggle"
			for="<?php echo esc_attr( $input_id ); ?>"
		>
			<input
				type="checkbox"
				id="<?php echo esc_attr( $input_id ); ?>"
				class="<?php echo esc_attr( $input_class ); ?>"
				value="1"
				<?php if ( '' !== $aria_label ) : ?>
					aria-label="<?php echo esc_attr( $aria_label ); ?>"
				<?php endif; ?>
				<?php echo $link_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo $extra_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php checked( $is_checked ); ?>
			/>

			<span
				class="avozova-toggle__track"
				aria-hidden="true"
			>
				<span class="avozova-toggle__thumb"></span>
			</span>
		</label>
		<?php
	}
}

/**
 * Reusable Toggle Control (Customizer only).
 */
if (
	class_exists( 'WP_Customize_Control' )
	&& ! class_exists( 'Avozova_Toggle_Control' )
) {
	class Avozova_Toggle_Control extends WP_Customize_Control {

		/**
		 * Customizer control type.
		 *
		 * @var string
		 */
		public $type = 'avozova_toggle';

		/**
		 * Build the style and size modifier classes of a toggle.
		 *
		 * Kept for existing callers. The logic lives in
		 * avozova_toggle_modifier_classes().
		 *
		 * @param string $style Toggle style.
		 * @param string $size  Toggle size.
		 * @return string Space separated class names.
		 */
		public static function get_modifier_classes( $style = 'pill', $size = 'medium' ) {
			return avozova_toggle_modifier_classes( $style, $size );
		}

		/**
		 * Print the switch itself (label, checkbox, track and thumb).
		 *
		 * Kept for existing callers (for example the sub-panel trigger
		 * card). The markup lives in avozova_render_toggle_switch().
		 *
		 * @param string $input_id   ID of the checkbox (the label points to it).
		 * @param string $link_attr  data-customize-setting-link attribute, from
		 *                           WP_Customize_Control::get_link().
		 * @param bool   $is_checked Current value.
		 * @param string $aria_label Accessible name. Pass an empty string when a
		 *                           visible label already points to the checkbox.
		 * @param array  $args       Optional extras (input_class, attributes).
		 * @return void
		 */
		public static function render_switch( $input_id, $link_attr, $is_checked, $aria_label = '', $args = array() ) {
			avozova_render_toggle_switch( $input_id, $link_attr, $is_checked, $aria_label, $args );
		}

		/**
		 * Render the toggle control.
		 *
		 * Supported input attributes:
		 * - toggle_style: pill, rounded, square, outline, custom.
		 * - toggle_size: small, medium, large.
		 *
		 * The "custom" style outputs no preset look; style it via CSS
		 * using the .avozova-toggle--custom modifier class.
		 *
		 * @return void
		 */
		public function render_content() {
			$attrs = is_array( $this->input_attrs )
				? $this->input_attrs
				: array();

			$style = isset( $attrs['toggle_style'] )
				? $attrs['toggle_style']
				: 'pill';

			$size = isset( $attrs['toggle_size'] )
				? $attrs['toggle_size']
				: 'medium';

			$input_id   = '_customize-input-' . $this->id;
			$has_label  = ! empty( $this->label );
			$is_checked = wp_validate_boolean( $this->value() );

			$wrapper_classes = 'avozova-toggle-control ' . avozova_toggle_modifier_classes( $style, $size );
			?>

			<div class="<?php echo esc_attr( $wrapper_classes ); ?>">

				<div class="avozova-toggle-control__header">

					<?php if ( $has_label ) : ?>
						<label
							class="avozova-toggle-control__title"
							for="<?php echo esc_attr( $input_id ); ?>"
						>
							<?php echo esc_html( $this->label ); ?>
						</label>
					<?php endif; ?>

					<?php
					avozova_render_toggle_switch(
						$input_id,
						$this->get_link(),
						$is_checked,
						$has_label ? '' : __( 'Toggle', 'avozova' )
					);
					?>

				</div>

				<?php if ( ! empty( $this->description ) ) : ?>
					<p class="avozova-toggle-control__description">
						<?php echo wp_kses_post( $this->description ); ?>
					</p>
				<?php endif; ?>

			</div>

			<?php
		}
	}
}