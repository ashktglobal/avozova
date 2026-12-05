<?php
/**
 * Avozova Theme - Floating Actions Template
 *
 * File: template-parts/floating-actions.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_buttons = isset( $args['buttons'] ) && is_array( $args['buttons'] )
	? $args['buttons']
	: array();

if ( empty( $avozova_buttons ) ) {
	return;
}
?>

<div class="avozova-scroll-navigation">
	<?php foreach ( $avozova_buttons as $avozova_button ) : ?>

		<?php
		if ( ! is_array( $avozova_button ) ) {
			continue;
		}

		$avozova_button_id    = isset( $avozova_button['id'] ) ? $avozova_button['id'] : '';
		$avozova_button_class = isset( $avozova_button['class'] ) ? $avozova_button['class'] : '';
		$avozova_button_aria  = isset( $avozova_button['aria'] ) ? $avozova_button['aria'] : '';
		$avozova_button_icon  = isset( $avozova_button['icon'] ) ? $avozova_button['icon'] : '';
		?>

		<button
			type="button"
			id="<?php echo esc_attr( $avozova_button_id ); ?>"
			class="<?php echo esc_attr( $avozova_button_class ); ?>"
			aria-label="<?php echo esc_attr( $avozova_button_aria ); ?>"
		>
			<?php
			if ( is_string( $avozova_button_icon ) ) {
				echo $avozova_button_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG is sanitized in the renderer.
			}
			?>
		</button>

	<?php endforeach; ?>
</div>