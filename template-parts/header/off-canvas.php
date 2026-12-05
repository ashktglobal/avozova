<?php
/**
 * Avozova Theme - Off-Canvas Markup
 *
 * File: template-parts/header/off-canvas.php
 *
 * Loaded through get_template_part() by:
 * inc/customizer/header/off-canvas.php
 *
 * Supports:
 * - Customizer enabled elements
 * - Custom wrapper classes
 * - Off-Canvas navigation
 * - Optional panel header: title (left) with the close button (right) in a
 *   header row. The header can be switched off in the Customizer
 *   ("show_header" = false): then no header row is printed, the close
 *   button is printed alone (it floats in the top corner, see
 *   off-canvas.css section 9c) and the title is not printed.
 * - Optional panel footer (real footer tag) below the scrolling content,
 *   printed only when the footer is switched on ("show_footer") and
 *   "Panel Footer" has text in the Customizer
 * - Accessible close controls
 * - One wrapper per element
 * - Reusable Divider between elements (avozova_divider()), printed only
 *   when "Item Divider" is on (class avozova-off-canvas--has-dividers).
 *   The line style (Divider Style) comes from the Customizer ("divider_type").
 *   Its color, thickness, length and opacity are CSS variables on
 *   .avozova-off-canvas__divider (off-canvas.css section 16 and
 *   inc/dynamic-css/header/off-canvas/off-canvas-boxes.php), so no color or
 *   opacity is passed here (an inline value would beat the Customizer).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. TEMPLATE ARGUMENTS
 * =========================================================
 */

$avozova_off_canvas_classes = array(
	'avozova-off-canvas',
);

$avozova_off_canvas_enabled_elements = array(
	'primary_menu',
	'search',
	'social',
);

/**
 * Panel title (optional). Empty = no title is printed.
 */
$avozova_off_canvas_title = '';

/**
 * Panel footer text (optional). Empty = no footer is printed.
 */
$avozova_off_canvas_footer = '';

/**
 * Header and footer switches (Customizer: Panel Header / Panel Footer toggles).
 * Both are on unless the Customizer passes false.
 */
$avozova_off_canvas_show_header = true;
$avozova_off_canvas_show_footer = true;

/**
 * Line style of the Divider between elements (Customizer: Divider Style).
 */
$avozova_off_canvas_divider_type = 'solid';


/**
 * Get classes passed by get_template_part().
 */
if (
	isset( $args['classes'] ) &&
	is_array( $args['classes'] )
) {
	$avozova_off_canvas_classes = array_merge(
		$avozova_off_canvas_classes,
		$args['classes']
	);
}


/**
 * Get enabled elements passed by the Customizer.
 */
if (
	isset( $args['enabled_elements'] ) &&
	is_array( $args['enabled_elements'] )
) {
	$avozova_off_canvas_enabled_elements = $args['enabled_elements'];
}


/**
 * Get the panel title passed by the Customizer.
 */
if (
	isset( $args['title'] ) &&
	is_string( $args['title'] )
) {
	$avozova_off_canvas_title = trim( $args['title'] );
}


/**
 * Get the panel footer text passed by the Customizer.
 */
if (
	isset( $args['footer'] ) &&
	is_string( $args['footer'] )
) {
	$avozova_off_canvas_footer = trim( $args['footer'] );
}


/**
 * Get the header and footer switches passed by the Customizer.
 */
if ( isset( $args['show_header'] ) ) {
	$avozova_off_canvas_show_header = (bool) $args['show_header'];
}

if ( isset( $args['show_footer'] ) ) {
	$avozova_off_canvas_show_footer = (bool) $args['show_footer'];
}


/**
 * Get the Divider line style passed by the Customizer.
 */
if (
	isset( $args['divider_type'] ) &&
	is_string( $args['divider_type'] ) &&
	in_array( $args['divider_type'], array( 'solid', 'dashed', 'dotted', 'double', 'fade' ), true )
) {
	$avozova_off_canvas_divider_type = $args['divider_type'];
}


/**
 * A switched-off header prints no title, a switched-off footer prints no text.
 * (aria-labelledby below only points to the title when it is printed.)
 */
if ( ! $avozova_off_canvas_show_header ) {
	$avozova_off_canvas_title = '';
}

if ( ! $avozova_off_canvas_show_footer ) {
	$avozova_off_canvas_footer = '';
}


/**
 * Sanitize and remove duplicate wrapper classes.
 */
$avozova_off_canvas_classes = array_unique(
	array_filter(
		array_map(
			'sanitize_html_class',
			$avozova_off_canvas_classes
		)
	)
);


/**
 * Keep only supported element keys.
 *
 * The supported list is the same one the Customizer shows
 * (Header elements, plus Pro elements when the Pro plugin is active).
 */
$avozova_off_canvas_allowed_elements = function_exists( 'avozova_off_canvas_available_elements' )
	? array_keys( avozova_off_canvas_available_elements() )
	: array( 'primary_menu', 'search', 'social', 'button' );


/**
 * Keep only supported elements and keep the order chosen in the Customizer.
 */
$avozova_off_canvas_enabled_elements = array_values(
	array_intersect(
		array_unique( $avozova_off_canvas_enabled_elements ),
		$avozova_off_canvas_allowed_elements
	)
);


/**
 * "Item Divider" switch: the Customizer adds this class when it is on.
 */
$avozova_off_canvas_has_dividers = in_array(
	'avozova-off-canvas--has-dividers',
	$avozova_off_canvas_classes,
	true
);


/**
 * Number of elements printed so far.
 * Used to print the Divider only BETWEEN elements.
 */
$avozova_off_canvas_printed = 0;


/**
 * Close button markup. One source: it is printed inside the header row,
 * or alone when the header is switched off.
 */
ob_start();
?>
<button
	type="button"
	class="avozova-off-canvas__close"
	data-avozova-off-canvas-close
	aria-label="<?php esc_attr_e( 'Close Off Canvas', 'avozova' ); ?>"
>
	<svg
		class="avozova-off-canvas__close-icon"
		width="18"
		height="18"
		viewBox="0 0 24 24"
		fill="none"
		stroke="currentColor"
		stroke-width="2"
		stroke-linecap="round"
		aria-hidden="true"
		focusable="false"
	>
		<line x1="5" y1="5" x2="19" y2="19"></line>
		<line x1="19" y1="5" x2="5" y2="19"></line>
	</svg>
</button>
<?php
$avozova_off_canvas_close_button = ob_get_clean();

?>

<div
	class="avozova-off-canvas__overlay"
	data-avozova-off-canvas-close
	aria-hidden="true"
></div>

<aside
	id="avozova-off-canvas"
	class="<?php echo esc_attr( implode( ' ', $avozova_off_canvas_classes ) ); ?>"
	role="dialog"
	aria-modal="true"
	aria-hidden="true"
	<?php if ( '' !== $avozova_off_canvas_title ) : ?>
		aria-labelledby="avozova-off-canvas-title"
	<?php else : ?>
		aria-label="<?php esc_attr_e( 'Off Canvas', 'avozova' ); ?>"
	<?php endif; ?>
	tabindex="-1"
>
	<div class="avozova-off-canvas__inner">

		<?php if ( $avozova_off_canvas_show_header ) : ?>

			<?php
			/**
			 * Header row: title on the left (optional), close button on the right.
			 * Without a title the close button stays on the right
			 * (margin-inline-start: auto in the CSS).
			 */
			?>
			<header class="avozova-off-canvas__header">

				<?php if ( '' !== $avozova_off_canvas_title ) : ?>
					<div id="avozova-off-canvas-title" class="avozova-off-canvas__title">
						<?php echo esc_html( $avozova_off_canvas_title ); ?>
					</div>
				<?php endif; ?>

				<?php echo $avozova_off_canvas_close_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup built above with escaped strings. ?>

			</header>

		<?php else : ?>

			<?php
			/**
			 * Header switched off: only the close button is printed. The panel
			 * has the class avozova-off-canvas--no-header, which floats it in
			 * the top corner (off-canvas.css, section 9c).
			 */
			echo $avozova_off_canvas_close_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup built above with escaped strings.
			?>

		<?php endif; ?>

		<div class="avozova-off-canvas__content">

			<?php
			foreach ( $avozova_off_canvas_enabled_elements as $avozova_off_canvas_element ) :

				$avozova_off_canvas_html = '';

				/**
				 * Primary Menu
				 *
				 * Uses the existing Off-Canvas menu location.
				 * Printed only when a menu is actually assigned.
				 */
				if ( 'primary_menu' === $avozova_off_canvas_element ) {

					$avozova_off_canvas_menu = wp_nav_menu(
						array(
							'theme_location' => 'off-canvas',
							'container'      => false,
							'menu_class'     => 'avozova-off-canvas__navigation-list',
							'depth'          => 0,
							'fallback_cb'    => false,
							'echo'           => false,
						)
					);

					if ( $avozova_off_canvas_menu ) {
						$avozova_off_canvas_html = sprintf(
							'<nav class="avozova-off-canvas__navigation" aria-label="%1$s">%2$s</nav>',
							esc_attr__( 'Off Canvas Navigation', 'avozova' ),
							$avozova_off_canvas_menu
						);
					}

				} elseif ( function_exists( 'avozova_render_header_element' ) ) {

					/**
					 * Other Header Elements
					 *
					 * Reuse the existing Header Element renderer.
					 */
					ob_start();
					avozova_render_header_element( $avozova_off_canvas_element );
					$avozova_off_canvas_html = trim( ob_get_clean() );
				}

				/* An element that prints nothing gets no wrapper (and no divider). */
				if ( '' === $avozova_off_canvas_html ) {
					continue;
				}

				/**
				 * Divider between elements.
				 *
				 * Reusable Divider component.
				 * Printed only when "Item Divider" is on, before every
				 * element except the first one.
				 */
				if (
					$avozova_off_canvas_has_dividers &&
					$avozova_off_canvas_printed > 0 &&
					function_exists( 'avozova_divider' )
				) {
					avozova_divider(
						array(
							'type'  => $avozova_off_canvas_divider_type,
							'class' => 'avozova-off-canvas__divider',
						)
					);
				}

				++$avozova_off_canvas_printed;
				?>

				<div class="avozova-off-canvas__item avozova-off-canvas__item--<?php echo esc_attr( sanitize_html_class( $avozova_off_canvas_element ) ); ?>">
					<?php echo $avozova_off_canvas_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup from trusted theme render functions / wp_nav_menu(). ?>
				</div>

				<?php
			endforeach;
			?>

		</div>

		<?php
		/**
		 * Footer: stays at the bottom of the panel, below the scrolling content.
		 * Printed only when the footer is switched on and "Panel Footer" has
		 * text (the text is emptied above when the footer is switched off).
		 * wp_kses_post() allows the same safe tags as post content
		 * (links, bold, italic ...).
		 */
		if ( '' !== $avozova_off_canvas_footer ) :
			?>
			<footer class="avozova-off-canvas__footer">
				<?php echo wpautop( wp_kses_post( $avozova_off_canvas_footer ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped with wp_kses_post(). ?>
			</footer>
		<?php endif; ?>

	</div>
</aside>