<?php
/**
 * File: inc/customizer/controls/avozova-color.php
 *
 * Avozova - Reusable Color Control
 * 
 * Modes:
 * 1. Single color            (no extra arguments)
 * 2. Dual color + hover      ('setting_hover')
 * 3. Responsive color        ('setting_tablet' and/or 'setting_mobile')
 * 4. Color + gradient        ('setting_gradient'; in Responsive mode also
 *                            'setting_gradient_tablet' / 'setting_gradient_mobile')
 *
 * The row has only these three shapes:
 *   [Normal]             [↺]
 *   [Normal] [Hover]     [↺]
 *   [Normal] [Gradient]  [↺]
 * - Normal always comes first.
 * - Normal, Hover and Gradient are never together: with a Hover setting the
 *   gradient arguments are ignored (and a WP_DEBUG log line says so).
 * - The Gradient box itself (box, popup, behaviour) lives in its own files:
 *   avozova-gradient.php / .js / .css. This control only places it in the
 *   Hover slot by calling avozova_render_gradient_box().
 * - Gradients are only for backgrounds without hover (site, rows, wrappers,
 *   banners), never for text, links or borders.
 *
 * Empty boxes:
 * - Every square box of the row (Normal, Hover, Gradient) carries the shared
 *   class avozova-swatch-btn, styled once in avozova-color.css, so all boxes
 *   look like one family.
 * - A box shows what really applies on the site. When nothing applies
 *   (no value and no default) it shows its first letter: N (Normal),
 *   H (Hover), G (Gradient), like the T / R / B / L placeholders of the
 *   Dimensions control. A box with a default color always shows that color.
 * - No default never means black or white: the value stays empty.
 *
 * Responsive mode:
 * - Desktop value  = the control's own setting ($id).
 * - Tablet / Mobile values are optional. Empty = inherit from the larger device.
 * - Each device field is the same markup as the Single mode (title in front
 *   of the color box), and only the active device's field is visible, so
 *   the UI looks exactly like the original Single control.
 * - This control has NO switcher of its own. The single reusable device
 *   control (avozova-device.php) in the section picks the device, and
 *   avozova-device.js shows the matching field here. The native Customizer
 *   Desktop / Tablet / Mobile buttons do the same.
 * - Hover (dual) and Responsive are not combined on the same control.
 *
 * Shared helpers (inc/shared/avozova-helpers.php):
 * - avozova_get_global_palette_colors() : popup swatches
 * - avozova_get_color_input_value()     : value of <input type="color">
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * =========================================================
 * CUSTOM UNIFIED SMART COLOR CONTROL
 * SINGLE + DUAL HOVER + RESPONSIVE + GRADIENT BOX SUPPORT
 * =========================================================
 */

if (
    class_exists( 'WP_Customize_Control' ) &&
    ! class_exists( 'Avozova_Color_Control' )
) {

    class Avozova_Color_Control extends WP_Customize_Control {

        public $type = 'avozova_color';

        public $default = '';

        public $setting_hover = '';

        public $setting_tablet = '';

        public $setting_mobile = '';

        public $setting_gradient = '';

        public $setting_gradient_tablet = '';

        public $setting_gradient_mobile = '';


        public function __construct(
            $manager,
            $id,
            $args = array()
        ) {

            /*
             * -------------------------------------------------
             * NATIVE WORDPRESS MULTI-SETTING SUPPORT
             * -------------------------------------------------
             */

            /*
             * -------------------------------------------------
             * RULE: NORMAL + HOVER + GRADIENT ARE NEVER TOGETHER
             * With a Hover setting, the gradient arguments are dropped.
             * -------------------------------------------------
             */

            $gradient_args = array(
                'setting_gradient',
                'setting_gradient_tablet',
                'setting_gradient_mobile',
            );

            if ( ! empty( $args['setting_hover'] ) ) {

                $dropped = false;

                foreach ( $gradient_args as $gradient_arg ) {

                    if ( ! empty( $args[ $gradient_arg ] ) ) {
                        $dropped = true;
                    }

                    unset( $args[ $gradient_arg ] );
                }

                if ( $dropped && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
                    error_log( sprintf( 'Avozova: color control "%s" has both a Hover and a Gradient setting. Hover is kept, the Gradient box is not shown.', $id ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
                }
            }


            $extra_settings = array();

            if ( ! empty( $args['setting_hover'] ) ) {
                $extra_settings['hover'] = $args['setting_hover'];
            }

            if ( ! empty( $args['setting_tablet'] ) ) {
                $extra_settings['tablet'] = $args['setting_tablet'];
            }

            if ( ! empty( $args['setting_mobile'] ) ) {
                $extra_settings['mobile'] = $args['setting_mobile'];
            }

            if ( ! empty( $args['setting_gradient'] ) ) {
                $extra_settings['gradient'] = $args['setting_gradient'];
            }

            if ( ! empty( $args['setting_gradient_tablet'] ) ) {
                $extra_settings['gradient_tablet'] = $args['setting_gradient_tablet'];
            }

            if ( ! empty( $args['setting_gradient_mobile'] ) ) {
                $extra_settings['gradient_mobile'] = $args['setting_gradient_mobile'];
            }

            if ( ! empty( $extra_settings ) ) {

                $args['settings'] = array_merge(
                    array( 'default' => $id ),
                    $extra_settings
                );
            }


            parent::__construct(
                $manager,
                $id,
                $args
            );


            if ( isset( $args['default'] ) ) {
                $this->default = $args['default'];
            }

            if ( isset( $args['setting_hover'] ) ) {
                $this->setting_hover = $args['setting_hover'];
            }

            if ( isset( $args['setting_tablet'] ) ) {
                $this->setting_tablet = $args['setting_tablet'];
            }

            if ( isset( $args['setting_mobile'] ) ) {
                $this->setting_mobile = $args['setting_mobile'];
            }

            foreach ( $gradient_args as $gradient_arg ) {

                if ( isset( $args[ $gradient_arg ] ) ) {
                    $this->$gradient_arg = $args[ $gradient_arg ];
                }
            }
        }


        /**
         * Get the global palette colors.
         *
         * Read from the shared helper, so the Color popup and the
         * Gradient box popup always show the same palette.
         *
         * @return array
         */
        private function get_global_colors() {

            return avozova_get_global_palette_colors();
        }


        /**
         * Get a saved value from one of this control's settings.
         *
         * @param string $key Settings key (default, hover, tablet, mobile).
         * @return string
         */
        private function get_setting_value( $key ) {

            if (
                empty( $this->settings[ $key ] ) ||
                ! is_object( $this->settings[ $key ] )
            ) {
                return '';
            }

            $value = $this->settings[ $key ]->value();

            return is_string( $value ) ? $value : '';
        }


        /**
         * Render one single-color field (swatch + reset + popup).
         *
         * Used by the Single mode and by every device in Responsive mode,
         * so both share exactly the same markup.
         *
         * @param string $link_key      Settings key used for $this->link().
         * @param string $value         Saved value (may be empty for tablet/mobile).
         * @param string $display_value Color shown in swatches (inherited if empty).
         * @param string $default       Reset color.
         * @param array  $global_colors Global palette.
         * @param bool   $with_header   Show title + description.
         * @param string $device        Device key, or empty when not responsive.
         * @param array  $gradient      Gradient box in the Hover slot: key, value,
         *                              display, inherited. Empty = no Gradient box.
         */
        private function render_color_field(
            $link_key,
            $value,
            $display_value,
            $default,
            $global_colors,
            $with_header = true,
            $device = '',
            $gradient = array()
        ) {

            $wrap_class = 'avozova-color-control-wrap';

            if ( '' !== $device ) {
                $wrap_class .= ' avozova-responsive-field';
            }

            // avozova-swatch-btn: shared look of every square box in the row
            // (Normal, Hover, Gradient), styled once in avozova-color.css.
            $btn_class = 'avozova-swatch-btn avozova-color-select-btn';

            if ( '' !== $device && '' === $value && '' !== $display_value ) {
                $btn_class .= ' avozova-is-inherited';
            }

            // Nothing applies: the box shows its letter (N).
            if ( '' === $display_value ) {
                $btn_class .= ' avozova-is-empty';
            }

            // A gradient applies: the color is behind it.
            if ( ! empty( $gradient['display'] ) ) {
                $btn_class .= ' avozova-is-behind-gradient';
            }

            $btn_label = sprintf(
                /* translators: %s: color control label. */
                __( 'Select color: %s', 'avozova' ),
                $this->label
            );
            ?>

            <div
                class="<?php echo esc_attr( $wrap_class ); ?>"
                <?php if ( '' !== $device ) : ?>
                    data-device="<?php echo esc_attr( $device ); ?>"
                <?php endif; ?>
                <?php if ( '' !== $device && 'desktop' !== $device ) : ?>
                    style="display: none;"
                <?php endif; ?>
            >

                <?php if ( $with_header ) : ?>

                    <span class="customize-control-title">
                        <?php echo esc_html( $this->label ); ?>
                    </span>


                    <?php if ( ! empty( $this->description ) ) : ?>

                        <span class="description customize-control-description">
                            <?php echo esc_html( $this->description ); ?>
                        </span>

                    <?php endif; ?>

                <?php endif; ?>


                <div
                    class="avozova-color-trigger-row"
                    style="display: flex; align-items: center; gap: 8px;"
                >

                    <button
                        type="button"
                        class="<?php echo esc_attr( $btn_class ); ?>"
                        data-letter="<?php echo esc_attr( _x( 'N', 'First letter of Normal, shown in an empty color box', 'avozova' ) ); ?>"
                        style="background-color: <?php echo esc_attr( $display_value ); ?>;"
                        aria-expanded="false"
                        aria-label="<?php echo esc_attr( $btn_label ); ?>"
                        title="<?php esc_attr_e( 'Select Color', 'avozova' ); ?>"
                    >
                    </button>


                    <?php
                    /*
                     * Hover slot: the Gradient box (avozova-gradient.php).
                     */
                    if ( ! empty( $gradient ) ) {

                        avozova_render_gradient_box(
                            array(
                                'link'      => $this->get_link( $gradient['key'] ),
                                'value'     => $gradient['value'],
                                'display'   => $gradient['display'],
                                'inherited' => $gradient['inherited'],
                                'label'     => $this->label,
                                'palette'   => $global_colors,
                            )
                        );
                    }
                    ?>


                    <div
                        class="avozova-color-picker-field avozova-reset-box-field avozova-color-reset-btn"
                        data-default-color="<?php echo esc_attr( $default ); ?>"
                        title="<?php esc_attr_e( 'Reset to Default', 'avozova' ); ?>"
                        style="cursor: pointer;"
                    >

                        <span class="dashicons dashicons-image-rotate avozova-reset-btn"></span>

                    </div>


                    <input
                        type="hidden"
                        class="avozova-color-hidden-val"
                        value="<?php echo esc_attr( $value ); ?>"
                        <?php $this->link( $link_key ); ?>
                    />

                </div>


                <div
                    class="avozova-color-popup"
                    style="display: none;"
                >

                    <div class="avozova-popup-header">

                        <span class="avozova-popup-main-title">
                            <?php echo esc_html( $this->label ); ?>
                        </span>

                        <button
                            type="button"
                            class="avozova-popup-close"
                            title="<?php esc_attr_e( 'Close', 'avozova' ); ?>"
                        >
                            ×
                        </button>

                    </div>


                    <div class="avozova-palette-swatches-section">

                        <span class="avozova-popup-subtitle">
                            <?php esc_html_e( 'Global Palette', 'avozova' ); ?>
                        </span>


                        <div class="avozova-global-swatches-grid">

                            <?php foreach ( $global_colors as $g_color ) : ?>

                                <span
                                    class="avozova-global-swatch-dot"
                                    data-color="<?php echo esc_attr( $g_color ); ?>"
                                    style="background-color: <?php echo esc_attr( $g_color ); ?>;"
                                    title="<?php echo esc_attr( $g_color ); ?>"
                                ></span>

                            <?php endforeach; ?>

                        </div>

                    </div>


                    <hr class="avozova-popup-separator" />


                    <div class="avozova-custom-color-section">

                        <span class="avozova-popup-subtitle">
                            <?php esc_html_e( 'Custom Color & Hex', 'avozova' ); ?>
                        </span>


                        <div class="avozova-popup-input-row">

                            <input
                                type="text"
                                class="avozova-color-input-field"
                                value="<?php echo esc_attr( $value ); ?>"
                                placeholder="#HEX"
                            />


                            <input
                                type="color"
                                class="avozova-native-color-picker"
                                value="<?php echo esc_attr( avozova_get_color_input_value( $display_value ) ); ?>"
                            />


                            <button
                                type="button"
                                class="avozova-popup-reset-btn"
                                data-default-color="<?php echo esc_attr( $default ); ?>"
                                title="<?php esc_attr_e( 'Reset to Default', 'avozova' ); ?>"
                            >

                                <span class="dashicons dashicons-image-rotate"></span>

                            </button>

                        </div>

                    </div>

                </div>

            </div>

            <?php
        }


        public function render_content() {

            $color_value = $this->value();


            if ( empty( $color_value ) ) {
                $color_value = $this->default;
            }


            /*
             * -------------------------------------------------
             * HOVER SETTING
             * -------------------------------------------------
             */

            $hover_setting = ! empty( $this->setting_hover )
                ? $this->manager->get_setting( $this->setting_hover )
                : null;


            $hover_value = $hover_setting
                ? $hover_setting->value()
                : '';


            /*
             * Hover default: the setting's own default, or '' (no color).
             * Never black: an empty Hover box shows its letter (H).
             */

            $hover_default = ( $hover_setting && is_string( $hover_setting->default ) )
                ? $hover_setting->default
                : '';

            if (
                empty( $hover_value ) &&
                $hover_setting
            ) {

                $hover_value = $hover_default;
            }


            /*
             * -------------------------------------------------
             * GLOBAL PALETTE
             * -------------------------------------------------
             */

            $global_colors = $this->get_global_colors();


            /*
             * -------------------------------------------------
             * GRADIENT BOX? (never together with Hover)
             * -------------------------------------------------
             */

            $has_gradient = ! $hover_setting && ! empty( $this->settings['gradient'] );


            /*
             * -------------------------------------------------
             * RESPONSIVE MODE?
             * -------------------------------------------------
             */

            $is_responsive = (
                ! $hover_setting &&
                (
                    ! empty( $this->settings['tablet'] ) ||
                    ! empty( $this->settings['mobile'] )
                )
            );


            /*
             * =================================================
             * CASE 3: RESPONSIVE COLOR CONTROL
             * DESKTOP + TABLET + MOBILE
             * =================================================
             */

            if ( $is_responsive ) :

                $desktop_value = $color_value;

                $tablet_value = $this->get_setting_value( 'tablet' );
                $mobile_value = $this->get_setting_value( 'mobile' );

                // Inherit chain (matches the desktop-first CSS):
                // mobile -> tablet -> desktop.
                $tablet_display = '' !== $tablet_value
                    ? $tablet_value
                    : $desktop_value;

                $mobile_display = '' !== $mobile_value
                    ? $mobile_value
                    : $tablet_display;

                $fields = array(
                    'desktop' => array(
                        'key'     => 'default',
                        'value'   => $desktop_value,
                        'display' => $desktop_value,
                        'default' => $this->default,
                    ),
                );

                if ( ! empty( $this->settings['tablet'] ) ) {
                    $fields['tablet'] = array(
                        'key'     => 'tablet',
                        'value'   => $tablet_value,
                        'display' => $tablet_display,
                        'default' => '',
                    );
                }

                if ( ! empty( $this->settings['mobile'] ) ) {
                    $fields['mobile'] = array(
                        'key'     => 'mobile',
                        'value'   => $mobile_value,
                        'display' => $mobile_display,
                        'default' => '',
                    );
                }


                /*
                 * Gradient box per device (same rule as avozova-gradient.js):
                 *   ''      inherits what applies on the larger device
                 *   'none'  no gradient on this device
                 *   gradient that gradient applies
                 */

                $gradient_keys = array(
                    'desktop' => 'gradient',
                    'tablet'  => 'gradient_tablet',
                    'mobile'  => 'gradient_mobile',
                );

                $applied_gradient = '';

                foreach ( $fields as $device => $field ) {

                    $fields[ $device ]['gradient'] = array();

                    $gradient_key = $gradient_keys[ $device ];

                    if ( ! $has_gradient || empty( $this->settings[ $gradient_key ] ) ) {
                        continue;
                    }

                    $own_gradient = $this->get_setting_value( $gradient_key );

                    if ( 'none' === $own_gradient ) {
                        $applied_gradient = '';
                    } elseif ( '' !== $own_gradient ) {
                        $applied_gradient = $own_gradient;
                    }

                    $fields[ $device ]['gradient'] = array(
                        'key'       => $gradient_key,
                        'value'     => $own_gradient,
                        'display'   => $applied_gradient,
                        'inherited' => '' === $own_gradient && '' !== $applied_gradient,
                    );
                }
                ?>

                <div
                    class="avozova-responsive-control"
                    data-avozova-responsive="true"
                >

                    <?php foreach ( $fields as $device => $field ) : ?>

                        <?php
                        $this->render_color_field(
                            $field['key'],
                            $field['value'],
                            $field['display'],
                            $field['default'],
                            $global_colors,
                            true,
                            $device,
                            $field['gradient']
                        );
                        ?>

                    <?php endforeach; ?>

                </div>

                <?php


            /*
             * =================================================
             * CASE 1: SINGLE COLOR CONTROL
             * =================================================
             */

            elseif ( ! $hover_setting ) :

                $gradient = array();

                if ( $has_gradient ) {

                    $own_gradient = $this->get_setting_value( 'gradient' );

                    $gradient = array(
                        'key'       => 'gradient',
                        'value'     => $own_gradient,
                        'display'   => 'none' === $own_gradient ? '' : $own_gradient,
                        'inherited' => false,
                    );
                }

                $this->render_color_field(
                    'default',
                    $color_value,
                    $color_value,
                    $this->default,
                    $global_colors,
                    true,
                    '',
                    $gradient
                );


            /*
             * =================================================
             * CASE 2: DUAL COLOR CONTROL
             * NORMAL + HOVER
             * =================================================
             */

            else :
                ?>

                <div class="avozova-color-control-wrap avozova-color-control-row">

                    <span class="customize-control-title">
                        <?php echo esc_html( $this->label ); ?>
                    </span>


                    <?php if ( ! empty( $this->description ) ) : ?>

                        <span class="description customize-control-description">
                            <?php echo esc_html( $this->description ); ?>
                        </span>

                    <?php endif; ?>


                    <div class="avozova-color-right-area">

                        <div class="avozova-color-pickers-wrap">


                            <!-- NORMAL COLOR -->

                            <div class="avozova-color-picker-field">

                                <button
                                    type="button"
                                    class="avozova-swatch-btn avozova-color-select-btn<?php echo '' === $color_value ? ' avozova-is-empty' : ''; ?>"
                                    data-color-target="normal"
                                    data-letter="<?php echo esc_attr( _x( 'N', 'First letter of Normal, shown in an empty color box', 'avozova' ) ); ?>"
                                    style="background-color: <?php echo esc_attr( $color_value ); ?>;"
                                    aria-expanded="false"
                                    title="<?php esc_attr_e( 'Normal Color', 'avozova' ); ?>"
                                >
                                </button>


                                <input
                                    type="hidden"
                                    class="avozova-color-hidden-val avozova-normal-hidden"
                                    data-color-target="normal"
                                    value="<?php echo esc_attr( $color_value ); ?>"
                                    <?php $this->link( 'default' ); ?>
                                />

                            </div>


                            <!-- HOVER COLOR -->

                            <div class="avozova-color-picker-field">

                                <button
                                    type="button"
                                    class="avozova-swatch-btn avozova-color-select-btn<?php echo '' === $hover_value ? ' avozova-is-empty' : ''; ?>"
                                    data-color-target="hover"
                                    data-letter="<?php echo esc_attr( _x( 'H', 'First letter of Hover, shown in an empty color box', 'avozova' ) ); ?>"
                                    style="background-color: <?php echo esc_attr( $hover_value ); ?>;"
                                    aria-expanded="false"
                                    title="<?php esc_attr_e( 'Hover Color', 'avozova' ); ?>"
                                >
                                </button>


                                <input
                                    type="hidden"
                                    class="avozova-color-hidden-val avozova-hover-hidden"
                                    data-color-target="hover"
                                    value="<?php echo esc_attr( $hover_value ); ?>"
                                    <?php $this->link( 'hover' ); ?>
                                />

                            </div>


                            <!-- DUAL RESET -->

                            <div class="avozova-color-picker-field avozova-reset-box-field">

                                <span
                                    class="dashicons dashicons-image-rotate avozova-reset-btn avozova-dual-reset-btn"
                                    data-default-color="<?php echo esc_attr( $this->default ); ?>"
                                    data-hover-default="<?php echo esc_attr( $hover_default ); ?>"
                                    title="<?php esc_attr_e( 'Reset to Default', 'avozova' ); ?>"
                                >
                                </span>

                            </div>

                        </div>

                    </div>


                    <!-- COLOR POPUP -->

                    <div
                        class="avozova-color-popup"
                        style="display: none;"
                        data-active-target="normal"
                    >

                        <div class="avozova-popup-header">

                            <span class="avozova-popup-main-title">
                                <?php echo esc_html( $this->label ); ?>
                            </span>

                            <button
                                type="button"
                                class="avozova-popup-close"
                                title="<?php esc_attr_e( 'Close', 'avozova' ); ?>"
                            >
                                ×
                            </button>

                        </div>


                        <div class="avozova-palette-swatches-section">

                            <span class="avozova-popup-subtitle">
                                <?php esc_html_e( 'Global Palette', 'avozova' ); ?>
                            </span>


                            <div class="avozova-global-swatches-grid">

                                <?php foreach ( $global_colors as $g_color ) : ?>

                                    <span
                                        class="avozova-global-swatch-dot"
                                        data-color="<?php echo esc_attr( $g_color ); ?>"
                                        style="background-color: <?php echo esc_attr( $g_color ); ?>;"
                                        title="<?php echo esc_attr( $g_color ); ?>"
                                    ></span>

                                <?php endforeach; ?>

                            </div>

                        </div>


                        <hr class="avozova-popup-separator" />


                        <div class="avozova-custom-color-section">

                            <span class="avozova-popup-subtitle">
                                <?php esc_html_e( 'Custom Color & Hex', 'avozova' ); ?>
                            </span>


                            <div class="avozova-popup-input-row">

                                <input
                                    type="text"
                                    class="avozova-color-input-field"
                                    value="<?php echo esc_attr( $color_value ); ?>"
                                    placeholder="#HEX"
                                />


                                <input
                                    type="color"
                                    class="avozova-native-color-picker"
                                    value="<?php echo esc_attr( avozova_get_color_input_value( $color_value ) ); ?>"
                                />


                                <button
                                    type="button"
                                    class="avozova-popup-reset-btn"
                                    data-default-color="<?php echo esc_attr( $this->default ); ?>"
                                    title="<?php esc_attr_e( 'Reset to Default', 'avozova' ); ?>"
                                >

                                    <span class="dashicons dashicons-image-rotate"></span>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

                <?php

            endif;
        }
    }
}