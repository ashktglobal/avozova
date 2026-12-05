<?php
/**
 * Avozova Theme - Reusable Repeater Control with Icon Picker
 *
 * File: inc/customizer/controls/avozova-repeater.php
 *
 * Assets (CSS / JS) are NOT enqueued here. They are enqueued by
 * inc/customizer/controls/loader.php (handle: avozova-repeater-js).
 * This file only sends the icon list and one translatable string to that
 * script, and prints the markup of every row (also as a template for new rows).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WP_Customize_Control' ) ) {
	return;
}


/* =========================================================
 * 1. DATA FOR avozova-repeater.js (Customizer panel only)
 * =========================================================
 *
 * Priority 20 makes sure this runs after the controls loader
 * has enqueued the repeater script.
 */

/**
 * Icon shown when a row has no valid icon.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_repeater_get_generic_icon_svg' ) ) {
	function avozova_repeater_get_generic_icon_svg() {
		return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle></svg>';
	}
}

/**
 * Send the icon list and the translatable string to avozova-repeater.js.
 *
 * The icon list is sent ONCE as data (not printed per row); the JS builds
 * each row's grid the first time that row's modal opens.
 *
 * @return void
 */
if ( ! function_exists( 'avozova_repeater_localize_data' ) ) {

	function avozova_repeater_localize_data() {

		$handle = 'avozova-repeater-js';

		// The loader did not enqueue the script (file missing): nothing to do.
		if ( ! wp_script_is( $handle, 'enqueued' ) ) {
			return;
		}

		$icon_data    = array();
		$search_terms = function_exists( 'avozova_get_icon_search_terms' ) ? avozova_get_icon_search_terms() : array();

		if ( function_exists( 'avozova_get_all_icons' ) ) {
			foreach ( avozova_get_all_icons() as $name => $svg ) {
				$label = function_exists( 'avozova_get_icon_label' ) ? (string) avozova_get_icon_label( $name ) : ucfirst( $name );
				$terms = isset( $search_terms[ $name ] ) ? $search_terms[ $name ] : '';

				// The JS lowercases the terms, so accented letters match as well.
				$icon_data[ $name ] = array(
					'svg'   => $svg,
					'label' => $label,
					'terms' => $name . ' ' . $label . ' ' . $terms,
				);
			}
		}

		wp_localize_script(
			$handle,
			'avozovaRepeater',
			array(
				'customIconLabel' => __( 'Custom Icon', 'avozova' ),
				'genericIcon'     => avozova_repeater_get_generic_icon_svg(),
				'icons'           => $icon_data,
			)
		);
	}

	add_action( 'customize_controls_enqueue_scripts', 'avozova_repeater_localize_data', 20 );
}


/* =========================================================
 * 2. CONTROL CLASS
 * ========================================================= */

if ( ! class_exists( 'Avozova_Repeater_Control' ) ) :

	/**
	 * Repeater control: a sortable list of icon links with an icon picker.
	 *
	 * The value is a JSON string. Each item has: icon_type (library|custom),
	 * icon_value, label, url, new_tab, nofollow, visibility.
	 */
	class Avozova_Repeater_Control extends WP_Customize_Control {

		/**
		 * Control type (the JS side registers the same name).
		 *
		 * @var string
		 */
		public $type = 'avozova_repeater';

		/**
		 * Items shown while nothing has been saved yet (value is an empty string).
		 * Same item format as the saved value. When empty, four library icons are used.
		 *
		 * @var array
		 */
		public $default_items = array();

		/**
		 * Items shown while nothing has been saved yet.
		 *
		 * @return array
		 */
		protected function get_default_items() {
			if ( ! empty( $this->default_items ) && is_array( $this->default_items ) ) {
				return $this->default_items;
			}

			$defaults = array();

			foreach ( array( 'facebook', 'instagram', 'x', 'youtube' ) as $icon_value ) {
				$defaults[] = array(
					'icon_type'  => 'library',
					'icon_value' => $icon_value,
					'url'        => '',
					'new_tab'    => true,
					'nofollow'   => false,
					'visibility' => true,
				);
			}

			return $defaults;
		}

		/**
		 * A new row added with the "Add Item" button.
		 *
		 * @return array
		 */
		protected function get_new_item() {
			return array(
				'icon_type'  => 'library',
				'icon_value' => 'link',
				'url'        => '',
				'new_tab'    => true,
				'nofollow'   => false,
				'visibility' => true,
			);
		}

		/**
		 * Turn one saved item into a clean item with the correct type for every key.
		 *
		 * @param mixed $item One raw item.
		 * @return array|false Clean item, or false when the item is not an array.
		 */
		protected function prepare_item( $item ) {
			if ( ! is_array( $item ) ) {
				return false;
			}

			// Old format: only 'network' was saved.
			if ( isset( $item['network'] ) && ! isset( $item['icon_value'] ) ) {
				$item['icon_type']  = 'library';
				$item['icon_value'] = $item['network'];
			}

			$icon_type  = ( isset( $item['icon_type'] ) && 'custom' === $item['icon_type'] ) ? 'custom' : 'library';
			$icon_value = ( isset( $item['icon_value'] ) && is_scalar( $item['icon_value'] ) ) ? (string) $item['icon_value'] : '';

			if ( 'library' === $icon_type ) {
				// The script knows icons by their real name only, so an alias (x-twitter) becomes the real name (x).
				$icon_value = function_exists( 'avozova_resolve_icon_alias' ) ? avozova_resolve_icon_alias( $icon_value ) : sanitize_key( $icon_value );

				if ( '' === $icon_value ) {
					$icon_value = 'link';
				}
			}

			return array(
				'icon_type'  => $icon_type,
				'icon_value' => $icon_value,
				'label'      => ( isset( $item['label'] ) && is_scalar( $item['label'] ) ) ? sanitize_text_field( (string) $item['label'] ) : '',
				'url'        => ( isset( $item['url'] ) && is_string( $item['url'] ) ) ? $item['url'] : '',
				'new_tab'    => isset( $item['new_tab'] ) ? rest_sanitize_boolean( $item['new_tab'] ) : true,
				'nofollow'   => isset( $item['nofollow'] ) ? rest_sanitize_boolean( $item['nofollow'] ) : false,
				'visibility' => isset( $item['visibility'] ) ? rest_sanitize_boolean( $item['visibility'] ) : true,
			);
		}

		/**
		 * Print one repeater row (header + collapsible drawer).
		 *
		 * @param string $uid   Unique part of the ids: the row position, or __UID__ for the template.
		 * @param array  $item  Clean item from prepare_item().
		 * @param array  $icons SVG strings for the drawer buttons: drag, eye, gear, cross.
		 * @return void
		 */
		protected function render_item( $uid, $item, $icons ) {
			$icon_type  = $item['icon_type'];
			$icon_value = $item['icon_value'];
			$url        = $item['url'];
			$label_val  = $item['label'];
			$new_tab    = $item['new_tab'];
			$nofollow   = $item['nofollow'];
			$visibility = $item['visibility'];

			// Icon shown in the row header and in the preview box.
			// Custom SVG is always cleaned before it is printed.
			$icon_svg = function_exists( 'avozova_get_icon_from_data' )
				? avozova_get_icon_from_data(
					array(
						'type'  => $icon_type,
						'value' => $icon_value,
					)
				)
				: '';

			$header_svg = ! empty( $icon_svg ) ? $icon_svg : avozova_repeater_get_generic_icon_svg();

			if ( 'custom' === $icon_type ) {
				$default_title = __( 'Custom Icon', 'avozova' );
			} elseif ( function_exists( 'avozova_get_icon_label' ) ) {
				$default_title = (string) avozova_get_icon_label( $icon_value );
			} else {
				$default_title = ucfirst( $icon_value );
			}
			$display_title = '' !== $label_val ? $label_val : $default_title;

			$base_id    = sanitize_html_class( $this->id ) . '-' . sanitize_html_class( (string) $uid );
			$drawer_id  = 'avozova-repeater-drawer-' . $base_id;
			$label_id   = $drawer_id . '-label';
			$url_id     = $drawer_id . '-url';
			$radio_name = 'avozova_icon_source_' . $base_id;

			$trigger_classes = array( 'avozova-drawer-trigger-content' );
			if ( '' !== $icons['gear'] ) {
				$trigger_classes[] = 'has-gear';
			}
			if ( '' !== $icons['eye'] ) {
				$trigger_classes[] = 'has-eye';
			}
			if ( '' !== $icons['cross'] ) {
				$trigger_classes[] = 'has-close';
			}
			?>
			<div class="avozova-repeater-item avozova-drawer">

				<!-- Drawer Trigger Header -->
				<div
					class="avozova-drawer-trigger"
					role="button"
					tabindex="0"
					aria-expanded="false"
					aria-controls="<?php echo esc_attr( $drawer_id ); ?>"
					data-drawer-target="<?php echo esc_attr( $drawer_id ); ?>"
				>
					<div class="<?php echo esc_attr( implode( ' ', $trigger_classes ) ); ?>">

						<?php if ( '' !== $icons['drag'] ) : ?>
							<span class="avozova-sortable-handle" aria-hidden="true" title="<?php esc_attr_e( 'Drag to reorder', 'avozova' ); ?>">
								<?php echo $icons['drag']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG from avozova-icons.php. ?>
							</span>
						<?php endif; ?>

						<span class="avozova-network-icon" aria-hidden="true">
							<?php echo $header_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- library icon or kses-cleaned SVG. ?>
						</span>

						<span class="avozova-drawer-title">
							<?php echo esc_html( $display_title ); ?>
						</span>

						<?php if ( '' !== $icons['eye'] ) : ?>
							<button
								type="button"
								class="avozova-drawer-visibility avozova-repeater-visibility<?php echo $visibility ? '' : ' inactive'; ?>"
								aria-pressed="<?php echo $visibility ? 'true' : 'false'; ?>"
								title="<?php esc_attr_e( 'Toggle Visibility', 'avozova' ); ?>"
								aria-label="<?php esc_attr_e( 'Toggle Visibility', 'avozova' ); ?>"
							>
								<?php echo $icons['eye']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG from avozova-icons.php. ?>
							</button>
						<?php endif; ?>

						<?php if ( '' !== $icons['cross'] ) : ?>
							<button
								type="button"
								class="avozova-drawer-close avozova-repeater-remove"
								title="<?php esc_attr_e( 'Remove', 'avozova' ); ?>"
								aria-label="<?php esc_attr_e( 'Remove', 'avozova' ); ?>"
							>
								<?php echo $icons['cross']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG from avozova-icons.php. ?>
							</button>
						<?php endif; ?>

						<?php if ( '' !== $icons['gear'] ) : ?>
							<span class="avozova-drawer-icon" aria-hidden="true">
								<?php echo $icons['gear']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG from avozova-icons.php. ?>
							</span>
						<?php endif; ?>

					</div>
				</div>

				<!-- Collapsible Drawer Content Area -->
				<div
					id="<?php echo esc_attr( $drawer_id ); ?>"
					class="avozova-drawer-content"
					hidden
				>
					<div class="avozova-drawer-inner">

						<!-- 1. Custom Label -->
						<div class="avozova-field-row avozova-field-row--spaced">
							<label class="avozova-field-label" for="<?php echo esc_attr( $label_id ); ?>">
								<?php esc_html_e( 'Custom Label', 'avozova' ); ?>
							</label>
							<input
								type="text"
								id="<?php echo esc_attr( $label_id ); ?>"
								class="avozova-repeater-field widefat"
								data-field="label"
								value="<?php echo esc_attr( $label_val ); ?>"
								placeholder="<?php esc_attr_e( 'Leave empty to use the icon name', 'avozova' ); ?>"
							/>
						</div>

						<!-- 2. Icon: Icon Library / Custom SVG -->
						<div class="avozova-field-row avozova-field-row--spaced avozova-icon-picker-wrapper" data-library-icon="<?php echo esc_attr( 'library' === $icon_type ? $icon_value : 'link' ); ?>">
							<span class="avozova-field-label avozova-field-label--icon">
								<?php esc_html_e( 'ICON', 'avozova' ); ?>
							</span>

							<!-- 2-Button Segmented Radio Group -->
							<div class="avozova-segmented-radio-group avozova-radio-col-2">
								<label class="avozova-segmented-label">
									<input
										type="radio"
										class="avozova-toggle-radio"
										name="<?php echo esc_attr( $radio_name ); ?>"
										value="library"
										data-source="library"
										<?php checked( $icon_type, 'library' ); ?>
									/>
									<span class="avozova-radio-text"><?php esc_html_e( 'Icon Library', 'avozova' ); ?></span>
								</label>

								<label class="avozova-segmented-label">
									<input
										type="radio"
										class="avozova-toggle-radio"
										name="<?php echo esc_attr( $radio_name ); ?>"
										value="custom"
										data-source="custom"
										<?php checked( $icon_type, 'custom' ); ?>
									/>
									<span class="avozova-radio-text"><?php esc_html_e( 'Custom', 'avozova' ); ?></span>
								</label>
							</div>

							<!-- Icon Library Section (display is switched by the script) -->
							<div class="avozova-icon-library-section" style="<?php echo ( 'library' === $icon_type ) ? '' : 'display: none;'; ?>">
								<div class="avozova-icon-preview-box" role="button" tabindex="0" title="<?php esc_attr_e( 'Click to change icon', 'avozova' ); ?>" aria-label="<?php esc_attr_e( 'Click to change icon', 'avozova' ); ?>">
									<div class="avozova-preview-render">
										<?php echo ( 'library' === $icon_type && ! empty( $icon_svg ) ) ? $icon_svg : '<span class="avozova-no-icon">?</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- library icon. ?>
									</div>
								</div>
							</div>

							<!-- Custom SVG Section (not a saved field itself: the script copies it into the hidden value below) -->
							<div class="avozova-icon-custom-section" style="<?php echo ( 'custom' === $icon_type ) ? '' : 'display: none;'; ?>">
								<textarea class="avozova-custom-svg-input" placeholder="<?php esc_attr_e( 'Enter your custom SVG code here...', 'avozova' ); ?>"><?php echo ( 'custom' === $icon_type ) ? esc_textarea( $icon_value ) : ''; ?></textarea>
							</div>

							<!-- Modal Popover Gallery (grid is filled by the script on first open) -->
							<div class="avozova-icon-modal" style="display: none;">
								<div class="avozova-icon-modal-header">
									<input type="text" class="avozova-icon-search-input" placeholder="<?php esc_attr_e( 'Search Icons...', 'avozova' ); ?>" />
									<span class="avozova-icon-modal-close" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Close', 'avozova' ); ?>">&times;</span>
								</div>
								<div class="avozova-icon-modal-grid"></div>
							</div>

							<!-- Hidden fields for repeater serialization -->
							<input type="hidden" class="avozova-icon-type-hidden" data-field="icon_type" value="<?php echo esc_attr( $icon_type ); ?>" />
							<input type="hidden" class="avozova-icon-hidden-val" data-field="icon_value" value="<?php echo esc_attr( $icon_value ); ?>" />
						</div>

						<!-- 3. URL -->
						<div class="avozova-field-row avozova-field-row--spaced">
							<label class="avozova-field-label" for="<?php echo esc_attr( $url_id ); ?>">
								<?php esc_html_e( 'URL', 'avozova' ); ?>
							</label>
							<input
								type="url"
								id="<?php echo esc_attr( $url_id ); ?>"
								class="avozova-repeater-field widefat"
								data-field="url"
								value="<?php echo esc_url( $url ); ?>"
								placeholder="https://..."
							/>
						</div>

						<!-- 4. Open in New Tab -->
						<div class="avozova-field-row avozova-field-row--check">
							<label class="avozova-field-check">
								<input
									type="checkbox"
									class="avozova-repeater-field"
									data-field="new_tab"
									value="1"
									<?php checked( $new_tab ); ?>
								/>
								<?php esc_html_e( 'Open in new tab', 'avozova' ); ?>
							</label>
						</div>

						<!-- 5. Add nofollow -->
						<div class="avozova-field-row avozova-field-row--last">
							<label class="avozova-field-check">
								<input
									type="checkbox"
									class="avozova-repeater-field"
									data-field="nofollow"
									value="1"
									<?php checked( $nofollow ); ?>
								/>
								<?php esc_html_e( 'Add nofollow', 'avozova' ); ?>
							</label>
						</div>

					</div>
				</div>

				<input type="hidden" class="avozova-item-visibility" value="<?php echo $visibility ? '1' : '0'; ?>" />
			</div>
			<?php
		}

		/**
		 * Render the repeater control content.
		 *
		 * @return void
		 */
		public function render_content() {
			$value = $this->value();

			if ( is_array( $value ) ) {
				$value = (string) wp_json_encode( $value );
			} elseif ( ! is_string( $value ) ) {
				$value = '';
			}

			// Default items ONLY when nothing was ever saved ('').
			// A saved '[]' means the user removed every item on purpose.
			if ( '' === $value ) {
				$items = $this->get_default_items();
			} else {
				$decoded = json_decode( $value, true );
				$items   = is_array( $decoded ) ? $decoded : array();
			}

			// Plain 0, 1, 2... positions, so every row gets a unique id.
			$items = array_values( $items );

			// Drawer SVGs.
			$icons = array(
				'drag'  => function_exists( 'avozova_get_drag_handle_icon_svg' ) ? avozova_get_drag_handle_icon_svg() : '',
				'eye'   => function_exists( 'avozova_get_eye_icon_svg' ) ? avozova_get_eye_icon_svg() : '',
				'gear'  => function_exists( 'avozova_get_drawer_gear_icon_svg' ) ? avozova_get_drawer_gear_icon_svg() : '',
				'cross' => function_exists( 'avozova_get_cross_icon_svg' ) ? avozova_get_cross_icon_svg() : '',
			);

			// Row template for the "Add Item" button. __UID__ is replaced by the script.
			ob_start();
			$this->render_item( '__UID__', $this->prepare_item( $this->get_new_item() ), $icons );
			$template_html = ob_get_clean();
			?>
			<span class="customize-control-title">
				<?php echo esc_html( $this->label ); ?>
			</span>

			<?php if ( ! empty( $this->description ) ) : ?>
				<span class="description customize-control-description">
					<?php echo esc_html( $this->description ); ?>
				</span>
			<?php endif; ?>

			<div class="avozova-repeater-container">
				<div class="avozova-repeater-list avozova-sortable">
					<?php
					foreach ( $items as $index => $raw_item ) {
						$item = $this->prepare_item( $raw_item );

						if ( $item ) {
							$this->render_item( (string) $index, $item, $icons );
						}
					}
					?>
				</div>

				<!-- Add New Item Button Area -->
				<div class="avozova-repeater-add-area">
					<button type="button" class="button button-secondary avozova-repeater-add" title="<?php esc_attr_e( 'Add Item', 'avozova' ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
						<?php esc_html_e( 'Add Item', 'avozova' ); ?>
					</button>
				</div>

				<script type="text/html" class="avozova-repeater-template">
					<?php echo $template_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by render_item(), every value is escaped there. ?>
				</script>
			</div>

			<input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr( $value ); ?>" class="avozova-repeater-hidden-val" />
			<?php
		}
	}

endif;