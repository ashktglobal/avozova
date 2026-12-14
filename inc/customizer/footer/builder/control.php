<?php
/**
 * File: inc/customizer/footer/builder/control.php
 *
 * Avozova Theme - Footer Builder: Customizer Control
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) ) {

	if ( ! class_exists( 'Avozova_Footer_Builder_Control' ) ) {

		class Avozova_Footer_Builder_Control extends WP_Customize_Control {

			public $type = 'avozova_footer_builder';

			public function render_content() {

				$elements = avozova_footer_builder_elements();

				$data = json_decode( $this->value(), true );

				if ( ! is_array( $data ) ) {
					$data = avozova_get_default_footer_layout();
				}

				$rows = array(
					'above'   => __( 'Above Footer', 'avozova' ),
					'primary' => __( 'Primary Footer', 'avozova' ),
					'below'   => __( 'Below Footer', 'avozova' ),
				);
				?>

				<p class="description">
					<?php esc_html_e( 'Footer Elements & Components', 'avozova' ); ?>
				</p>

				<?php
				/*
				 * data-builder="footer" links this list to the footer builder.
				 * The JS (customizer-builder.js) shows only the elements that
				 * are currently added in the builder.
				 */
				?>
				<ul class="avozova-sidebar-elements-list" data-builder="footer">

					<?php foreach ( $elements as $elem_id => $elem ) :

						$section_id = 'avozova_footer_' . $elem_id;
						?>

						<li
							class="avozova-sidebar-element-item"
							data-element="<?php echo esc_attr( $elem_id ); ?>"
							data-section="<?php echo esc_attr( $section_id ); ?>"
						>
							<?php
							if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
								Avozova_SubPanel_Trigger_Control::render_trigger( $elem['label'], $section_id );
							} else {
								?>
								<span class="avozova-element-fallback-title">
									<?php echo esc_html( $elem['label'] ); ?>
								</span>
								<?php
							}
							?>
						</li>

					<?php endforeach; ?>

				</ul>


				<div
					class="avozova-builder"
					data-setting="<?php echo esc_attr( $this->settings['default']->id ); ?>"
					data-builder="footer"
				>

					<div class="avozova-builder-rows">

						<?php foreach ( $rows as $row_id => $row_name ) : ?>

							<div class="avozova-builder-row">

								<?php $row_section_id = 'avozova_footer_' . $row_id . '_footer'; ?>

								<button
									type="button"
									class="avozova-row-settings"
									data-section="<?php echo esc_attr( $row_section_id ); ?>"
									title="<?php echo esc_attr( $row_name . ' Settings' ); ?>"
								>
									<span class="dashicons dashicons-admin-generic"></span>
								</button>

								<div class="avozova-builder-row-label">
									<?php echo esc_html( $row_name ); ?>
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
												if ( ! empty( $data[ $row_id ][ $column ] ) && is_array( $data[ $row_id ][ $column ] ) ) :

													foreach ( $data[ $row_id ][ $column ] as $element ) :

														if ( ! isset( $elements[ $element ] ) ) {
															continue;
														}
														?>

														<div
															class="avozova-builder-item"
															data-element="<?php echo esc_attr( $element ); ?>"
														>
															<span class="avozova-drag">☷</span>

															<span class="avozova-element-name">
																<?php echo esc_html( $elements[ $element ]['label'] ); ?>
															</span>

															<button type="button" class="avozova-remove-element">×</button>
														</div>

														<?php
													endforeach;
												endif;
												?>

											</div>

											<button
												type="button"
												class="avozova-add-element"
												title="<?php esc_attr_e( 'Add Element', 'avozova' ); ?>"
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
							<span><?php esc_html_e( 'Select Element', 'avozova' ); ?></span>
							<button type="button" class="avozova-close-popover">&times;</button>
						</div>

						<div class="avozova-popover-body">
							<?php foreach ( $elements as $element_id => $element ) : ?>
								<a
									href="#"
									class="avozova-popover-item"
									data-element="<?php echo esc_attr( $element_id ); ?>"
								>
									<?php echo esc_html( $element['label'] ); ?>
								</a>
							<?php endforeach; ?>
						</div>

					</div>


					<textarea
						class="avozova-builder-data"
						<?php $this->link(); ?>
						style="display:none;"
					><?php echo esc_textarea( wp_json_encode( $data ) ); ?></textarea>

				</div>

				<?php
			}
		}
	}
}