<?php
/**
 * Avozova - Customizer Sub-Panel & Inline Drawer Framework Controls
 * 
 * File: inc/customizer/controls/avozova-subpanel.php
 * 
 * Reusable Sub-Panel and Drawer Trigger Components.
 *
 * Sub-panel trigger options:
 * - subpanel_id      : ID of the section opened by the gear icon.
 * - hide_in_list     : true hides that section's row from the panel list, so it only
 *                      opens from this trigger. avozova-subpanel.js also uses the section
 *                      holding the trigger as the "back" target of the sub-panel.
 *
 * Sub-panel trigger icon options:
 * - show_gear        : bool, default true.
 * - show_visibility  : bool, default false.
 * - show_drag_handle : bool, default false.
 * - show_close       : bool, default false.
 * - show_toggle      : bool, default false.
 * - toggle_style     : string, default 'pill'.
 * - toggle_size      : string, default 'small'.
 *
 * Icons come from avozova-icons.php:
 * avozova_get_gear_icon_svg, avozova_get_eye_icon_svg,
 * avozova_get_drag_handle_icon_svg, avozova_get_cross_icon_svg,
 * avozova_get_drawer_gear_icon_svg.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. SUB-PANEL TRIGGER CONTROL
 * ========================================================= */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {

    class Avozova_SubPanel_Trigger_Control extends WP_Customize_Control {

        public $type = 'avozova_subpanel_trigger';
        public $subpanel_id = '';
        public $hide_in_list = false;

        /**
         * Show or hide the gear icon that opens the section.
         *
         * @var bool
         */
        public $show_gear = true;

        /**
         * Render the eye (show / hide) button.
         *
         * @var bool
         */
        public $show_visibility = false;

        /**
         * Render the drag handle icon.
         *
         * @var bool
         */
        public $show_drag_handle = false;

        /**
         * Render a cross (close / remove) button.
         *
         * @var bool
         */
        public $show_close = false;

        /**
         * Render the toggle switch.
         *
         * @var bool
         */
        public $show_toggle = false;

        /**
         * Toggle style: pill, rounded, square, outline, custom.
         *
         * @var string
         */
        public $toggle_style = 'pill';

        /**
         * Toggle size: small, medium, large.
         *
         * @var string
         */
        public $toggle_size = 'small';

        public function __construct( $manager, $id, $args = array() ) {

            if ( ! empty( $args['subpanel_id'] ) ) {
                $this->subpanel_id = sanitize_key( $args['subpanel_id'] );
            }

            parent::__construct( $manager, $id, $args );
        }

        /**
         * Pass sub-panel data to JavaScript.
         */
        public function to_json() {

            parent::to_json();

            $this->json['subpanel_id']  = $this->subpanel_id;
            $this->json['hide_in_list'] = (bool) $this->hide_in_list;
        }

        /**
         * Print the sub-panel trigger card.
         *
         * @param string $title       Card title.
         * @param string $subpanel_id Section ID opened by the gear icon.
         * @param string $description Optional description.
         * @param array  $args        Icon options.
         */
        public static function render_trigger( $title = '', $subpanel_id = '', $description = '', $args = array() ) {

            $title       = (string) $title;
            $subpanel_id = (string) $subpanel_id;
            $description = (string) $description;

            $args = wp_parse_args(
                $args,
                array(
                    'show_gear'        => true,
                    'show_visibility'  => false,
                    'show_drag_handle' => false,
                    'show_close'       => false,
                    'show_toggle'      => false,
                    'toggle_style'     => 'pill',
                    'toggle_size'      => 'small',
                    'eye_link'         => '',
                    'is_visible'       => true,
                    'toggle_link'      => '',
                    'toggle_input_id'  => '',
                    'is_on'            => false,
                )
            );

            $show_gear        = wp_validate_boolean( $args['show_gear'] );
            $show_drag_handle = wp_validate_boolean( $args['show_drag_handle'] );
            $show_close       = wp_validate_boolean( $args['show_close'] );

            $eye_link = (string) $args['eye_link'];
            $show_eye = wp_validate_boolean( $args['show_visibility'] ) && '' !== $eye_link;

            $is_visible = $show_eye
                ? wp_validate_boolean( $args['is_visible'] )
                : true;

            $toggle_link     = (string) $args['toggle_link'];
            $toggle_input_id = (string) $args['toggle_input_id'];

            $show_toggle = wp_validate_boolean( $args['show_toggle'] )
                && '' !== $toggle_link
                && '' !== $toggle_input_id
                && class_exists( 'Avozova_Toggle_Control' );

            $is_on = $show_toggle
                ? wp_validate_boolean( $args['is_on'] )
                : false;

            $subpanel_attr = '';

            if ( ! empty( $subpanel_id ) ) {
                $subpanel_attr = ' data-subpanel="' . esc_attr( $subpanel_id ) . '"';
            }

            // Gear Icon.
            $gear_icon = '';

            if ( $show_gear && function_exists( 'avozova_get_gear_icon_svg' ) ) {
                $gear_icon = avozova_get_gear_icon_svg();
            }

            // Drag Handle Icon.
            $drag_handle_icon = '';

            if ( $show_drag_handle && function_exists( 'avozova_get_drag_handle_icon_svg' ) ) {
                $drag_handle_icon = avozova_get_drag_handle_icon_svg();
            }

            // Eye Icon.
            $eye_icon = '';

            if ( $show_eye && function_exists( 'avozova_get_eye_icon_svg' ) ) {
                $eye_icon = avozova_get_eye_icon_svg();
            }

            // Cross (Close) Icon.
            $cross_icon = '';

            if ( $show_close && function_exists( 'avozova_get_cross_icon_svg' ) ) {
                $cross_icon = avozova_get_cross_icon_svg();
            }

            $has_close   = '' !== $cross_icon;
            $has_actions = $show_eye || $show_toggle || $has_close || $show_gear;

            $trigger_class  = 'avozova-subpanel-trigger avozova-futuristic-card';
            $trigger_class .= $show_gear ? ' has-gear' : ' no-gear';
            $trigger_class .= $show_eye ? ' has-eye' : '';
            $trigger_class .= $has_close ? ' has-close' : '';
            $trigger_class .= $show_toggle ? ' has-toggle' : '';

            ?>
            <div class="avozova-subpanel-trigger-wrap">

                <div class="<?php echo esc_attr( $trigger_class ); ?>"<?php echo $subpanel_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

                    <div class="avozova-card-inner">

                        <?php if ( '' !== $drag_handle_icon ) : ?>
                            <span class="avozova-sortable-handle" aria-hidden="true">
                                <?php echo $drag_handle_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </span>
                        <?php endif; ?>

                        <span class="avozova-card-title">
                            <?php echo esc_html( $title ); ?>
                        </span>

                        <?php if ( $has_actions ) : ?>
                            <span class="avozova-card-actions">

                                <?php if ( $show_eye ) : ?>

                                    <input
                                        type="checkbox"
                                        class="avozova-subpanel-visibility-input"
                                        value="1"
                                        <?php echo $eye_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                        <?php checked( $is_visible ); ?>
                                        style="display: none;"
                                    />

                                    <button
                                        type="button"
                                        class="avozova-card-action avozova-subpanel-visibility<?php echo $is_visible ? '' : ' inactive'; ?>"
                                        aria-pressed="<?php echo $is_visible ? 'true' : 'false'; ?>"
                                        title="<?php esc_attr_e( 'Toggle Visibility', 'avozova' ); ?>"
                                        aria-label="<?php esc_attr_e( 'Toggle Visibility', 'avozova' ); ?>"
                                    >
                                        <?php echo $eye_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                    </button>

                                <?php endif; ?>

                                <?php if ( $show_toggle ) : ?>

                                    <span class="avozova-toggle-control <?php echo esc_attr( Avozova_Toggle_Control::get_modifier_classes( $args['toggle_style'], $args['toggle_size'] ) ); ?> avozova-card-toggle">

                                        <?php
                                        Avozova_Toggle_Control::render_switch(
                                            $toggle_input_id,
                                            $toggle_link,
                                            $is_on,
                                            '' !== $title ? $title : __( 'Toggle', 'avozova' )
                                        );
                                        ?>

                                    </span>

                                <?php endif; ?>

                                <?php if ( $has_close ) : ?>

                                    <button
                                        type="button"
                                        class="avozova-card-action avozova-subpanel-close"
                                        title="<?php esc_attr_e( 'Remove', 'avozova' ); ?>"
                                        aria-label="<?php esc_attr_e( 'Remove', 'avozova' ); ?>"
                                    >
                                        <?php echo $cross_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                    </button>

                                <?php endif; ?>

                                <?php if ( $show_gear ) : ?>

                                    <span class="avozova-card-icon">
                                        <?php echo $gear_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                    </span>

                                <?php endif; ?>

                            </span>
                        <?php endif; ?>

                    </div>
                </div>

                <?php if ( ! empty( $description ) ) : ?>
                    <span class="description customize-control-description">
                        <?php echo esc_html( $description ); ?>
                    </span>
                <?php endif; ?>

            </div>
            <?php
        }

        public function render_content() {

            $args = array(
                'show_gear'        => $this->show_gear,
                'show_visibility'  => $this->show_visibility,
                'show_drag_handle' => $this->show_drag_handle,
                'show_close'       => $this->show_close,
                'show_toggle'      => $this->show_toggle,
                'toggle_style'     => $this->toggle_style,
                'toggle_size'      => $this->toggle_size,
            );

            // The eye button needs the control's own setting.
            if ( wp_validate_boolean( $this->show_visibility ) && isset( $this->settings['default'] ) ) {
                $args['eye_link']   = $this->get_link();
                $args['is_visible'] = $this->value();
            }

            // The toggle switch needs the control's own setting too.
            if ( wp_validate_boolean( $this->show_toggle ) && isset( $this->settings['default'] ) ) {
                $args['toggle_link']     = $this->get_link();
                $args['toggle_input_id'] = '_customize-input-' . $this->id;
                $args['is_on']           = $this->value();
            }

            self::render_trigger(
                $this->label,
                $this->subpanel_id,
                $this->description,
                $args
            );
        }
    }
}


/* =========================================================
 * 2. INLINE DRAWER TRIGGER CONTROL
 * ========================================================= */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Drawer_Trigger_Control' ) ) {

    class Avozova_Drawer_Trigger_Control extends WP_Customize_Control {

        public $type = 'avozova_drawer_trigger';
        public $drawer_id = '';

        public function __construct( $manager, $id, $args = array() ) {

            if ( ! empty( $args['drawer_id'] ) ) {
                $this->drawer_id = sanitize_key( $args['drawer_id'] );
            }

            parent::__construct( $manager, $id, $args );
        }

        /**
         * Render the inline drawer trigger.
         *
         * @param string $title       Card title.
         * @param string $drawer_id   Drawer target ID.
         * @param string $description Optional description.
         */
        public static function render_drawer_trigger( $title = '', $drawer_id = '', $description = '' ) {

            $title       = (string) $title;
            $drawer_id   = (string) $drawer_id;
            $description = (string) $description;

            $drawer_attr = '';

            if ( ! empty( $drawer_id ) ) {
                $drawer_attr = ' data-drawer-target="' . esc_attr( $drawer_id ) . '"';
            }

            // Drawer gear icon.
            $drawer_icon = function_exists( 'avozova_get_drawer_gear_icon_svg' )
                ? avozova_get_drawer_gear_icon_svg()
                : '';

            ?>

            <div class="avozova-subpanel-trigger-wrap avozova-drawer-box-wrap">

                <!-- Main Box -->
                <div class="avozova-subpanel-trigger avozova-futuristic-card avozova-drawer-trigger"<?php echo $drawer_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

                    <div class="avozova-card-inner">

                        <span class="avozova-card-title">
                            <?php echo esc_html( $title ); ?>
                        </span>

                        <span class="avozova-card-icon">
                            <?php echo $drawer_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </span>

                    </div>
                </div>

                <!-- Inline Drawer Content Container -->
                <?php if ( ! empty( $drawer_id ) ) : ?>

                    <div
                        id="<?php echo esc_attr( $drawer_id ); ?>"
                        class="avozova-inline-drawer-content"
                        style="display: none; margin-top: 8px; padding: 12px; background: rgba(0,0,0,0.03); border-radius: 4px;"
                    >
                        <div class="avozova-drawer-inner-controls">
                            <!-- Drawer controls are inserted here by the component using this container. -->
                        </div>
                    </div>

                <?php endif; ?>

                <?php if ( ! empty( $description ) ) : ?>

                    <span class="description customize-control-description">
                        <?php echo esc_html( $description ); ?>
                    </span>

                <?php endif; ?>

            </div>

            <?php
        }

        public function render_content() {

            self::render_drawer_trigger(
                $this->label,
                $this->drawer_id,
                $this->description
            );
        }
    }
}
