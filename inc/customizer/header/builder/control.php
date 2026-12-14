<?php
/**
 * File: inc/customizer/header/builder/control.php
 *
 * Avozova Theme - Header Builder: Customizer Control
 *
 * Icons (drag handle, cross) come from the single icon source:
 * avozova-icons.php  ->  avozova_get_icon( 'drag-handle' ), avozova_get_icon( 'cross' ).
 *
 * Fixed elements (Off-Canvas): they are always shown in the Elements list
 * (left list) and open their own section from there. They can NOT be added
 * to a row with the "+" button, because they do not sit inside a header row.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) ) :

	/**
	 * Header Builder Customizer Control.
	 */
	if ( ! class_exists( 'Avozova_Builder_Control' ) ) :

		class Avozova_Builder_Control extends WP_Customize_Control {

			/**
			 * Control type.
			 *
			 * @var string
			 */
			public $type = 'avozova_builder';


			/**
			 * Element keys that are always present in the Elements list and
			 * never go into the header rows or the "+" popover.
			 *
			 * @var string[]
			 */
			protected $fixed_elements = array( 'off_canvas' );


			/**
			 * Get an icon from the reusable icon library.
			 *
			 * The SVG comes from avozova-icons.php (trusted theme code),
			 * so it is printed as is. If the library is not loaded,
			 * the old text symbol is used so the UI never breaks.
			 *
			 * @param string $name     Icon name registered in avozova-icons.php.
			 * @param string $fallback Text shown when the icon is missing.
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
			 * Whether an element is a fixed element (always in the list,
			 * never in a row).
			 *
			 * @param string $element_id Element key.
			 * @return bool
			 */
			protected function is_fixed_element( $element_id ) {

				return in_array( $element_id, $this->fixed_elements, true );
			}


			/**
			 * Print one item of the Elements list (left list).
			 *
			 * @param string $elem_id Element key.
			 * @param array  $elem    Element data (needs 'label').
			 * @return void
			 */
			protected function render_sidebar_item( $elem_id, $elem ) {

				$section_id = (
					'site_identity' === $elem_id
				)
					? 'title_tagline'
					: 'avozova_header_' . $elem_id;

				$is_fixed = $this->is_fixed_element( $elem_id );

				$item_classes = 'avozova-sidebar-element-item';

				if ( $is_fixed ) {
					$item_classes .= ' avozova-sidebar-element-fixed';
				}
				?>

				<li
					class="<?php echo esc_attr( $item_classes ); ?>"
					data-element="<?php echo esc_attr( $elem_id ); ?>"
					data-section="<?php echo esc_attr( $section_id ); ?>"
					<?php if ( $is_fixed ) : ?>
						data-fixed="1"
					<?php endif; ?>
				>

					<?php
					if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {

						Avozova_SubPanel_Trigger_Control::render_trigger(
							$elem['label'],
							$section_id
						);

					} else {
						?>

						<span class="avozova-element-fallback-title">
							<?php echo esc_html( $elem['label'] ); ?>
						</span>

						<?php
					}
					?>

				</li>

				<?php
			}


			/**
			 * Render Builder control.
			 *
			 * @return void
			 */
			public function render_content() {

				$elements = avozova_builder_elements();

				$value = $this->value();
				$data  = json_decode( $value, true );

				if ( ! is_array( $data ) ) {
					$data = avozova_default_header_builder();
				}

				$rows = array(
					'above'   => __( 'Above Header', 'avozova' ),
					'primary' => __( 'Primary Header', 'avozova' ),
					'below'   => __( 'Below Header', 'avozova' ),
				);

				/* Reusable icons (from avozova-icons.php). */
				$drag_icon  = $this->get_builder_icon( 'drag-handle', '☷' );
				$cross_icon = $this->get_builder_icon( 'cross', '×' );
				$gear_icon  = $this->get_builder_icon( 'gear', '⚙' );
				?>

				<p class="description">
					<?php
					esc_html_e(
						'Header Elements & Components',
						'avozova'
					);
					?>
				</p>

				<?php
				/*
				 * Elements list order:
				 * 1. Fixed elements (Off-Canvas): always present, no "+" needed.
				 * 2. Divider.
				 * 3. Elements that are added with the "+" button.
				 */
				$fixed_list   = array();
				$addable_list = array();

				foreach ( $elements as $elem_id => $elem ) {

					if ( $this->is_fixed_element( $elem_id ) ) {
						$fixed_list[ $elem_id ] = $elem;
					} else {
						$addable_list[ $elem_id ] = $elem;
					}
				}
				?>

				<ul class="avozova-sidebar-elements-list">

					<?php foreach ( $fixed_list as $elem_id => $elem ) : ?>
						<?php $this->render_sidebar_item( $elem_id, $elem ); ?>
					<?php endforeach; ?>

					<?php if ( ! empty( $fixed_list ) && ! empty( $addable_list ) ) : ?>
						<li
							class="avozova-sidebar-elements-divider"
							role="separator"
							aria-hidden="true"
							style="list-style:none;border-top:1px solid #dcdcde;margin:12px 0;padding:0;height:0;"
						></li>
					<?php endif; ?>

					<?php foreach ( $addable_list as $elem_id => $elem ) : ?>
						<?php $this->render_sidebar_item( $elem_id, $elem ); ?>
					<?php endforeach; ?>

				</ul>


				<div
					class="avozova-builder"
					data-setting="<?php echo esc_attr( $this->settings['default']->id ); ?>"
					data-builder="header"
				>

					<div class="avozova-builder-rows">

						<?php foreach ( $rows as $row_id => $row_name ) : ?>

							<div class="avozova-builder-row">

								<?php
								$row_section_id =
									'avozova_header_' .
									$row_id .
									'_header';
								?>

								<button
									type="button"
									class="avozova-row-settings"
									data-section="<?php echo esc_attr( $row_section_id ); ?>"
									title="<?php echo esc_attr( $row_name . ' Settings' ); ?>"
								>
									<?php echo $gear_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted SVG from avozova-icons.php. ?>
								</button>


								<div class="avozova-builder-row-label">
									<?php
									echo esc_html( $row_name );
									?>
								</div>


								<div class="avozova-builder-columns">

									<?php foreach ( array( 'left', 'center', 'right' ) as $column ) : ?>

										<div
											class="avozova-builder-column <?php echo esc_attr( $column ); ?>"
											data-row="<?php echo esc_attr( $row_id ); ?>"
											data-column="<?php echo esc_attr( $column ); ?>"
										>

											<div class="avozova-builder-items">

												<?php
												$column_elements = array();

												if (
													isset(
														$data[ $row_id ][ $column ]
													) &&
													is_array(
														$data[ $row_id ][ $column ]
													)
												) {
													$column_elements =
														$data[ $row_id ][ $column ];
												}
												?>

												<?php foreach ( $column_elements as $element ) : ?>

													<?php
													if (
														! isset(
															$elements[ $element ]
														)
													) {
														continue;
													}

													/* Fixed elements never sit in a row (also hides old saved data). */
													if ( $this->is_fixed_element( $element ) ) {
														continue;
													}
													?>

													<div
														class="avozova-builder-item"
														data-element="<?php echo esc_attr( $element ); ?>"
													>

														<span class="avozova-drag" aria-hidden="true">
															<?php echo $drag_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted SVG from avozova-icons.php. ?>
														</span>

														<span class="avozova-element-name">
															<?php
															echo esc_html(
																$elements[ $element ]['label']
															);
															?>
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

									<?php endforeach; ?>

								</div>

							</div>

						<?php endforeach; ?>

					</div>


					<div class="avozova-global-element-popover">

						<div class="avozova-popover-header">

							<span>
								<?php
								esc_html_e(
									'Select Element',
									'avozova'
								);
								?>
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

							<?php foreach ( $elements as $element_id => $element ) : ?>

								<?php
								/* Fixed elements (Off-Canvas) cannot be added with "+". */
								if ( $this->is_fixed_element( $element_id ) ) {
									continue;
								}
								?>

								<a
									href="#"
									class="avozova-popover-item"
									data-element="<?php echo esc_attr( $element_id ); ?>"
								>
									<?php
									echo esc_html(
										$element['label']
									);
									?>
								</a>

							<?php endforeach; ?>

						</div>

					</div>


					<?php
					/*
					 * Item template.
					 *
					 * Elements added with the "+" button are created by
					 * customizer-builder.js. This inert template holds the
					 * exact same markup (with the same reusable icons), so
					 * the JS can clone it instead of writing its own
					 * drag / cross symbols.
					 */
					?>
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
					><?php echo esc_textarea( wp_json_encode( $data ) ); ?></textarea>

				</div>

				<?php
			}
		}

	endif;


	/**
	 * Backward-compatible class name.
	 *
	 * This prevents the old inc/header-builder.php file
	 * from creating a duplicate Builder control class
	 * while the migration is in progress.
	 */
	if ( ! class_exists( 'Avozova_Header_Builder_Control' ) ) :

		class Avozova_Header_Builder_Control extends Avozova_Builder_Control {

			/**
			 * Legacy control type.
			 *
			 * @var string
			 */
			public $type = 'avozova_header_builder';
		}

	endif;

endif;