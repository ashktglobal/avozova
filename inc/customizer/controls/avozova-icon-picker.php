<?php
/**
 * Avozova Theme - Reusable Icon Picker Control
 *
 * File: inc/customizer/controls/avozova-icon-picker.php
 *
 * Provides a modular Icon Picker UI (Icon Library with Search/Modal + Custom SVG Code Area).
 * Icons come from avozova-icons.php (avozova_get_all_icons / avozova_get_icon_from_data).
 *
 * Saved value (JSON): {"type":"library","value":"facebook"}  or  {"type":"custom","value":"<svg ...>"}
 * Use 'sanitize_callback' => 'avozova_sanitize_icon_picker' on the setting.
 *
 * Assets (CSS / JS) are NOT enqueued here. They are enqueued by
 * inc/customizer/controls/loader.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. SANITIZATION CALLBACK
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_icon_picker' ) ) {

    /**
     * @param array|string $input Raw value (JSON string or array).
     * @return string JSON string: {"type":"library|custom","value":"..."}
     */
    function avozova_sanitize_icon_picker( $input ) {

        if ( is_string( $input ) ) {
            $decoded = json_decode( $input, true );
            $input   = is_array( $decoded ) ? $decoded : array( 'type' => 'library', 'value' => $input );
        }

        if ( ! is_array( $input ) ) {
            $input = array();
        }

        $type  = ( isset( $input['type'] ) && 'custom' === $input['type'] ) ? 'custom' : 'library';
        $value = isset( $input['value'] ) && is_scalar( $input['value'] ) ? (string) $input['value'] : '';

        if ( 'custom' === $type ) {
            $value = function_exists( 'avozova_kses_svg' ) ? avozova_kses_svg( $value ) : '';
        } else {
            $value = sanitize_key( $value );
            if ( '' === $value || ! function_exists( 'avozova_get_icon' ) || '' === avozova_get_icon( $value ) ) {
                $value = 'facebook';
            }
        }

        return wp_json_encode( array( 'type' => $type, 'value' => $value ) );
    }
}


/* =========================================================
 * 2. CONTROL CLASS
 * ========================================================= */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Icon_Picker_Control' ) ) :

    class Avozova_Icon_Picker_Control extends WP_Customize_Control {

        public $type = 'avozova_icon_picker';

        /**
         * Render the control content in Customizer.
         */
        public function render_content() {
            $value = $this->value();

            // Expected format: array( 'type' => 'library'|'custom', 'value' => 'icon-name' or 'svg-code' )
            if ( is_string( $value ) ) {
                $decoded = json_decode( $value, true );
                $value   = is_array( $decoded ) ? $decoded : array( 'type' => 'library', 'value' => $value );
            }
            if ( ! is_array( $value ) ) {
                $value = array();
            }

            $icon_type = ( isset( $value['type'] ) && 'custom' === $value['type'] ) ? 'custom' : 'library';
            $icon_val  = isset( $value['value'] ) && is_scalar( $value['value'] ) ? (string) $value['value'] : 'facebook';

            // Preview (custom SVG is always cleaned before printing)
            $preview_svg = function_exists( 'avozova_get_icon_from_data' )
                ? avozova_get_icon_from_data( array( 'type' => $icon_type, 'value' => $icon_val ) )
                : '';

            $all_icons    = function_exists( 'avozova_get_all_icons' ) ? avozova_get_all_icons() : array();
            $search_terms = function_exists( 'avozova_get_icon_search_terms' ) ? avozova_get_icon_search_terms() : array();
            ?>
            <div class="avozova-icon-picker-wrapper">
                <?php if ( ! empty( $this->label ) ) : ?>
                    <label class="customize-control-title"><?php echo esc_html( $this->label ); ?></label>
                <?php endif; ?>

                <?php if ( ! empty( $this->description ) ) : ?>
                    <span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
                <?php endif; ?>

                <!-- Segmented Control Tabs (Astra Style) -->
                <div class="avozova-icon-source-toggle">
                    <button type="button" class="avozova-toggle-btn<?php echo ( 'library' === $icon_type ) ? ' active' : ''; ?>" data-source="library">
                        <?php esc_html_e( 'Icon Library', 'avozova' ); ?>
                    </button>
                    <button type="button" class="avozova-toggle-btn<?php echo ( 'custom' === $icon_type ) ? ' active' : ''; ?>" data-source="custom">
                        <?php esc_html_e( 'Custom', 'avozova' ); ?>
                    </button>
                </div>

                <!-- 1. Icon Library Section -->
                <div class="avozova-icon-library-section" style="<?php echo ( 'library' === $icon_type ) ? '' : 'display: none;'; ?>">
                    <div class="avozova-icon-preview-box" role="button" tabindex="0" title="<?php esc_attr_e( 'Click to change icon', 'avozova' ); ?>" aria-label="<?php esc_attr_e( 'Click to change icon', 'avozova' ); ?>">
                        <div class="avozova-preview-render">
                            <?php echo ! empty( $preview_svg ) ? $preview_svg : '<span class="avozova-no-icon">?</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- library icon or kses-cleaned SVG. ?>
                        </div>
                    </div>
                </div>

                <!-- 2. Custom SVG Code Section -->
                <div class="avozova-icon-custom-section" style="<?php echo ( 'custom' === $icon_type ) ? '' : 'display: none;'; ?>">
                    <textarea class="avozova-custom-svg-input" placeholder="<?php esc_attr_e( 'Enter your custom SVG code here...', 'avozova' ); ?>"><?php echo ( 'custom' === $icon_type ) ? esc_textarea( $icon_val ) : ''; ?></textarea>
                </div>

                <!-- Modal Popover Gallery -->
                <div class="avozova-icon-modal" style="display: none;">
                    <div class="avozova-icon-modal-header">
                        <input type="text" class="avozova-icon-search-input" placeholder="<?php esc_attr_e( 'Search Icons...', 'avozova' ); ?>" />
                        <span class="avozova-icon-modal-close" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Close', 'avozova' ); ?>">&times;</span>
                    </div>
                    <div class="avozova-icon-modal-grid">
                        <?php
                        foreach ( $all_icons as $name => $svg ) :
                            $label = function_exists( 'avozova_get_icon_label' ) ? avozova_get_icon_label( $name ) : ucfirst( $name );
                            $terms = isset( $search_terms[ $name ] ) ? $search_terms[ $name ] : '';
                            ?>
                            <button type="button"
                                    class="avozova-modal-icon-btn<?php echo ( 'library' === $icon_type && $icon_val === $name ) ? ' active' : ''; ?>"
                                    data-icon="<?php echo esc_attr( $name ); ?>"
                                    data-terms="<?php echo esc_attr( strtolower( $name . ' ' . $label . ' ' . $terms ) ); ?>"
                                    title="<?php echo esc_attr( $label ); ?>"
                                    aria-label="<?php echo esc_attr( $label ); ?>">
                                <?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted icon library. ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Hidden Input for Customizer Data Saving -->
                <input type="hidden" class="avozova-icon-picker-saved-value" <?php $this->link(); ?> value="<?php echo esc_attr( wp_json_encode( array( 'type' => $icon_type, 'value' => $icon_val ) ) ); ?>" />
            </div>
            <?php
        }
    }

endif;