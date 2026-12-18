<?php
/**
 * File: inc/customizer/controls/avozova-gradient.php
 *
 * Avozova - Gradient Box (shared part of the Color control row)
 *
 * The gradient is not a control of its own. It is one box that the Color
 * control (avozova-color.php) places in the Hover slot of its row:
 *
 *   [Normal]             [↺]   <- default
 *   [Normal] [Hover]     [↺]   <- clickable things
 *   [Normal] [Gradient]  [↺]   <- chosen large backgrounds only
 *
 * Rules:
 * - Normal, Hover and Gradient are never together. Hover wins; the Color
 *   control does not render this box when a Hover setting is given.
 * - Only for backgrounds without hover (site, header/footer rows, wrappers,
 *   title banners). Never for text, links or borders.
 * - The box shows what really applies on the site. With nothing applied it
 *   shows its letter "G" (same idea as the T / R / B / L placeholders of
 *   the Dimensions control).
 * - The gradient is drawn over the background color (background-image over
 *   background-color). Reset (↺) removes it, so the color shows again.
 *
 * Saved values:
 *   ''      no gradient of its own (Desktop: none; Tablet / Mobile: inherit)
 *   'none'  Tablet / Mobile only: no gradient on this device, even if a
 *           larger device has one
 *   linear-gradient(90deg, #aabbcc 0%, #ddeeff 100%)
 *   radial-gradient(circle, #aabbcc 0%, #ddeeff 100%)
 *
 * The swatch carries the row's shared class avozova-swatch-btn (size, border,
 * radius, shadow, empty letter), styled once in avozova-color.css, so the
 * Gradient box looks like one family with the Normal box.
 *
 * Popup (compact, gradients only - no plain color dots). Same frame as
 * the Color popup: header with the control's name and ×, small section
 * titles, a divider between the sections.
 *   Site Background                 ×
 *   ─────────────────────────────────
 *   GRADIENT PRESETS
 *   ◐ ◐ ◐ ◐ ◐ ◐    12 ready-made gradients (two rows of six:
 *   ◐ ◐ ◐ ◐ ◐ ◐    vivid / soft and dark)
 *   ─────────────────────────────────
 *   CUSTOM GRADIENT                 ↺
 *   [ preview strip                 ]
 *   [ Linear | Radial ]   [ angle ° ]
 *   ■ [ #hex ] [ % ]      Color 1
 *   ■ [ #hex ] [ % ]      Color 2
 * Two buttons, two jobs (same as the Color popup):
 * - ↺  back to the default ('', no gradient of its own); the popup stays open.
 *      Open reset look: .avozova-reset-action (avozova-customizer.css).
 *      The inner icon does NOT carry .avozova-reset-btn: that class is a JS
 *      hook of the Color and Dimensions controls.
 * - ×  closes the popup.
 * Header, title, section titles and divider use the Color popup's own
 * classes (avozova-popup-*, styled in avozova-color.css), so both popups
 * look the same from one place. The × keeps its own class
 * (avozova-gradient-close): .avozova-popup-close carries the Color JS.
 * The × icon comes from the icon library (inc/shared/avozova-icons.php).
 * A ready-made gradient applies at once and fills the fields below, so it
 * can be fine-tuned. The list: avozova_get_gradient_presets().
 *
 * This file holds only the markup. Everything else of the gradient lives in:
 * - assets/js/customizer/controls/avozova-gradient.js   (popup, flyout, saving)
 * - assets/css/customizer/controls/avozova-gradient.css (box, popup)
 * - inc/shared/avozova-sanitize.php : avozova_sanitize_gradient()
 * - inc/shared/avozova-icons.php    : avozova_get_icon( 'close' ), avozova_kses_svg()
 * - inc/shared/avozova-helpers.php  : avozova_parse_gradient(), avozova_build_gradient(),
 *                                     avozova_get_gradient_presets(),
 *                                     avozova_get_color_input_value()
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


if ( ! function_exists( 'avozova_render_gradient_box' ) ) {

    /**
     * Render one Gradient box: swatch + hidden setting input + compact popup.
     *
     * Called by the Color control for the Single field and for every device
     * field in Responsive mode. The Color control's reset (↺) also resets
     * this box (avozova-color.js sends the reset event, avozova-gradient.js
     * listens for it), so the box has no reset button of its own.
     *
     * @param array $args {
     *     @type string $link      Setting link attribute, from the control's
     *                             get_link( '<settings key>' ).
     *     @type string $value     Saved value ('', 'none' or a gradient).
     *     @type string $display   Gradient that really applies now (own or
     *                             inherited); '' when none applies.
     *     @type bool   $inherited The shown gradient comes from a larger device.
     *     @type string $label     The Color control's label (for screen readers).
     *     @type array  $palette   Global palette colors (starting colors of
     *                             the two stops only).
     * }
     * @return void
     */
    function avozova_render_gradient_box( $args ) {

        $args = wp_parse_args(
            $args,
            array(
                'link'      => '',
                'value'     => '',
                'display'   => '',
                'inherited' => false,
                'label'     => '',
                'palette'   => array(),
            )
        );

        $display   = is_string( $args['display'] ) ? $args['display'] : '';
        $palette   = is_array( $args['palette'] ) ? array_values( $args['palette'] ) : array();
        $is_active = '' !== $display && 'none' !== $display;


        /*
         * -------------------------------------------------
         * SWATCH
         * -------------------------------------------------
         */

        // avozova-swatch-btn: the shared look of every square box in the
        // Color control row (styled once in avozova-color.css), so the
        // Gradient box looks like the Normal box next to it.
        $btn_class = 'avozova-swatch-btn avozova-gradient-select-btn';

        if ( ! $is_active ) {
            $btn_class .= ' avozova-is-empty';
        }

        if ( $is_active && $args['inherited'] ) {
            $btn_class .= ' avozova-is-inherited';
        }

        $btn_label = sprintf(
            /* translators: %s: color control label. */
            __( 'Gradient: %s', 'avozova' ),
            $args['label']
        );


        /*
         * -------------------------------------------------
         * POPUP STARTING FIELDS
         *
         * Neutral start (Linear, 90deg, first two palette colors).
         * avozova-gradient.js fills the fields from the gradient that
         * applies when the popup opens. Nothing is saved until a field
         * is changed.
         * -------------------------------------------------
         */

        $stops = array(
            array(
                'color'    => isset( $palette[0] ) ? $palette[0] : '#000000',
                'position' => 0,
            ),
            array(
                'color'    => isset( $palette[1] ) ? $palette[1] : '#ffffff',
                'position' => 100,
            ),
        );

        $preview = $is_active
            ? $display
            : sprintf(
                'linear-gradient(90deg, %1$s 0%%, %2$s 100%%)',
                $stops[0]['color'],
                $stops[1]['color']
            );
        ?>

        <span class="avozova-gradient-box<?php echo $is_active ? ' is-active' : ''; ?>">

            <button
                type="button"
                class="<?php echo esc_attr( $btn_class ); ?>"
                data-letter="<?php echo esc_attr( _x( 'G', 'First letter of Gradient, shown in an empty gradient box', 'avozova' ) ); ?>"
                <?php if ( $is_active ) : ?>
                    style="background: <?php echo esc_attr( $display ); ?>;"
                <?php endif; ?>
                aria-haspopup="dialog"
                aria-expanded="false"
                aria-label="<?php echo esc_attr( $btn_label ); ?>"
                title="<?php esc_attr_e( 'Gradient (shows over the color)', 'avozova' ); ?>"
            >
            </button>


            <input
                type="hidden"
                class="avozova-gradient-hidden-val"
                value="<?php echo esc_attr( $args['value'] ); ?>"
                <?php echo $args['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core get_link() output, already escaped. ?>
            />


            <span
                class="avozova-gradient-popup"
                role="dialog"
                aria-label="<?php echo esc_attr( $btn_label ); ?>"
                style="display: none;"
            >

                <span class="avozova-popup-header">

                    <span class="avozova-popup-main-title">
                        <?php echo esc_html( $args['label'] ); ?>
                    </span>

                    <button
                        type="button"
                        class="avozova-gradient-close"
                        aria-label="<?php esc_attr_e( 'Close', 'avozova' ); ?>"
                        title="<?php esc_attr_e( 'Close', 'avozova' ); ?>"
                    >
                        <?php
                        echo function_exists( 'avozova_get_icon' )
                            ? avozova_kses_svg( avozova_get_icon( 'close' ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- cleaned by avozova_kses_svg() (wp_kses).
                            : '&times;';
                        ?>
                    </button>

                </span>


                <?php
                /*
                 * Ready-made gradients (12, two rows of six).
                 * Only when the list is available; the divider belongs to it.
                 */
                $gradient_presets = function_exists( 'avozova_get_gradient_presets' )
                    ? avozova_get_gradient_presets()
                    : array();
                ?>

                <?php if ( ! empty( $gradient_presets ) ) : ?>

                    <span class="avozova-gradient-section">

                        <span class="avozova-popup-subtitle">
                            <?php esc_html_e( 'Gradient Presets', 'avozova' ); ?>
                        </span>

                        <span
                            class="avozova-gradient-presets"
                            role="group"
                            aria-label="<?php esc_attr_e( 'Ready-made gradients', 'avozova' ); ?>"
                        >

                            <?php foreach ( $gradient_presets as $preset ) : ?>

                                <button
                                    type="button"
                                    class="avozova-gradient-preset"
                                    data-gradient="<?php echo esc_attr( $preset['value'] ); ?>"
                                    style="background: <?php echo esc_attr( $preset['value'] ); ?>;"
                                    title="<?php echo esc_attr( $preset['label'] ); ?>"
                                    aria-label="<?php echo esc_attr( $preset['label'] ); ?>"
                                ></button>

                            <?php endforeach; ?>

                        </span>

                    </span>


                    <span class="avozova-popup-separator avozova-gradient-separator" role="separator"></span>

                <?php endif; ?>


                <span class="avozova-gradient-section avozova-gradient-custom">

                    <span class="avozova-gradient-section-head">

                        <span class="avozova-popup-subtitle">
                            <?php esc_html_e( 'Custom Gradient', 'avozova' ); ?>
                        </span>

                        <button
                            type="button"
                            class="avozova-reset-action avozova-gradient-reset"
                            aria-label="<?php esc_attr_e( 'Reset gradient', 'avozova' ); ?>"
                            title="<?php esc_attr_e( 'Reset', 'avozova' ); ?>"
                        >
                            <span class="dashicons dashicons-image-rotate" aria-hidden="true"></span>
                        </button>

                    </span>

                    <span
                        class="avozova-gradient-preview"
                        style="background: <?php echo esc_attr( $preview ); ?>;"
                    ></span>

                    <span class="avozova-gradient-row">

                        <span
                            class="avozova-gradient-type"
                            role="group"
                            aria-label="<?php esc_attr_e( 'Gradient type', 'avozova' ); ?>"
                        >

                            <button
                                type="button"
                                class="avozova-gradient-type-btn is-active"
                                data-type="linear"
                                aria-pressed="true"
                            >
                                <?php esc_html_e( 'Linear', 'avozova' ); ?>
                            </button>

                            <button
                                type="button"
                                class="avozova-gradient-type-btn"
                                data-type="radial"
                                aria-pressed="false"
                            >
                                <?php esc_html_e( 'Radial', 'avozova' ); ?>
                            </button>

                        </span>


                        <span class="avozova-gradient-angle-wrap avozova-gradient-number">

                            <input
                                type="number"
                                class="avozova-gradient-angle"
                                min="0"
                                max="360"
                                step="1"
                                value="90"
                                aria-label="<?php esc_attr_e( 'Angle', 'avozova' ); ?>"
                            />

                            <span class="avozova-gradient-unit">°</span>

                        </span>

                    </span>


                    <?php foreach ( $stops as $index => $stop ) : ?>

                        <?php
                        $stop_label = sprintf(
                            /* translators: %d: gradient color stop number. */
                            __( 'Color %d', 'avozova' ),
                            $index + 1
                        );
                        ?>

                        <span
                            class="avozova-gradient-stop"
                            data-stop="<?php echo esc_attr( $index ); ?>"
                        >

                            <input
                                type="color"
                                class="avozova-gradient-stop-color"
                                value="<?php echo esc_attr( avozova_get_color_input_value( $stop['color'] ) ); ?>"
                                aria-label="<?php echo esc_attr( $stop_label ); ?>"
                            />

                            <input
                                type="text"
                                class="avozova-gradient-stop-hex"
                                value="<?php echo esc_attr( $stop['color'] ); ?>"
                                placeholder="#HEX"
                                aria-label="<?php echo esc_attr( $stop_label ); ?>"
                            />

                            <span class="avozova-gradient-pos-wrap avozova-gradient-number">

                                <input
                                    type="number"
                                    class="avozova-gradient-stop-pos"
                                    min="0"
                                    max="100"
                                    step="1"
                                    value="<?php echo esc_attr( $stop['position'] ); ?>"
                                    aria-label="<?php esc_attr_e( 'Position', 'avozova' ); ?>"
                                />

                                <span class="avozova-gradient-unit">%</span>

                            </span>

                        </span>

                    <?php endforeach; ?>

                </span>

            </span>

        </span>

        <?php
    }
}