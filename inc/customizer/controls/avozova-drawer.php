<?php
/**
 * Avozova - Reusable Drawer Control
 *
 * File: inc/customizer/controls/avozova-drawer.php
 *
 * Reusable Drawer Trigger + Content Component
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_define_drawer_control_class' ) ) :

    function avozova_define_drawer_control_class() {

        if ( class_exists( 'Avozova_Drawer_Control' ) ) {
            return;
        }

        if ( ! class_exists( 'WP_Customize_Control' ) ) {
            return;
        }

        class Avozova_Drawer_Control extends WP_Customize_Control {

            public $type = 'avozova_drawer';

            public $drawer_title = '';

            public $drawer_id = '';

            public $drawer_target = '';

            public $show_visibility = false;

            /**
             * Show or hide the gear icon. Default is true.
             *
             * @var bool
             */
            public $show_gear = true;

            /**
             * Render the drag handle icon. Default is true.
             * The handle is only visible inside a sortable list (.avozova-sortable,
             * e.g. Blog Archive); avozova-drawer.css hides it everywhere else.
             * Set to false to never render it.
             *
             * @var bool
             */
            public $show_drag_handle = true;

            /**
             * Render a cross (close / remove) button in the trigger row,
             * next to the eye and gear icons. Icon comes from avozova-icons.php
             * (avozova_get_cross_icon_svg). Default is false: normal drawers
             * keep only the gear. Turn it on only where an item can be
             * removed or closed (e.g. Social Icons repeater rows).
             * The click action is handled by the component that uses it.
             *
             * @var bool
             */
            public $show_close = false;

            /**
             * Custom HTML or callback for drawer content.
             *
             * @var mixed
             */
            public $drawer_content = '';

            /**
             * Check whether the drawer content should be executed as a callback.
             *
             * A plain HTML string must never be treated as a function name
             * (e.g. "date" or "next" are valid PHP callables), so strings
             * containing markup are always printed as HTML.
             *
             * @return bool
             */
            protected function is_drawer_content_callback() {

                $content = $this->drawer_content;

                if ( empty( $content ) || ! is_callable( $content ) ) {
                    return false;
                }

                if ( is_string( $content ) && false !== strpos( $content, '<' ) ) {
                    return false;
                }

                return true;
            }

            public function render_content() {

                $title = ! empty( $this->drawer_title )
                    ? $this->drawer_title
                    : $this->label;

                $drawer_id = ! empty( $this->drawer_id )
                    ? sanitize_html_class( $this->drawer_id )
                    : 'avozova-drawer-' . sanitize_html_class( $this->id );

                $drawer_target = ! empty( $this->drawer_target )
                    ? $this->drawer_target
                    : '';

                $show_gear        = wp_validate_boolean( $this->show_gear );
                $show_visibility  = wp_validate_boolean( $this->show_visibility );
                $show_drag_handle = wp_validate_boolean( $this->show_drag_handle );
                $show_close       = wp_validate_boolean( $this->show_close );

                $has_drawer = ! empty( $drawer_target ) || $show_gear;

                $drawer_attr = '';

                if ( $has_drawer ) {
                    $drawer_attr = ' role="button" tabindex="0" aria-expanded="false"'
                        . ' aria-controls="' . esc_attr( $drawer_id ) . '"'
                        . ' data-drawer-target="' . esc_attr( $drawer_id ) . '"';
                }

                $target_attr = '';

                if ( ! empty( $drawer_target ) ) {
                    $target_attr = ' data-drawer-control="' . esc_attr( $drawer_target ) . '"';
                }

                // Gear Icon.
                $drawer_icon = '';

                if ( $show_gear && function_exists( 'avozova_get_drawer_gear_icon_svg' ) ) {
                    $drawer_icon = avozova_get_drawer_gear_icon_svg();
                }

                // Drag Handle Icon.
                $drag_handle_icon = '';

                if ( $show_drag_handle && function_exists( 'avozova_get_drag_handle_icon_svg' ) ) {
                    $drag_handle_icon = avozova_get_drag_handle_icon_svg();
                }

                // Eye Icon.
                $show_eye   = $show_visibility && isset( $this->settings['default'] );
                $is_visible = $show_eye ? wp_validate_boolean( $this->value() ) : true;
                $eye_icon   = '';

                if ( $show_eye && function_exists( 'avozova_get_eye_icon_svg' ) ) {
                    $eye_icon = avozova_get_eye_icon_svg();
                }

                // Cross (Close) Icon.
                $cross_icon = '';

                if ( $show_close && function_exists( 'avozova_get_cross_icon_svg' ) ) {
                    $cross_icon = avozova_get_cross_icon_svg();
                }

                $content_class  = 'avozova-drawer-trigger-content';
                $content_class .= $show_gear ? ' has-gear' : ' no-gear';
                $content_class .= $show_eye ? ' has-eye' : '';
                $content_class .= $show_close ? ' has-close' : '';
                ?>

                <div class="avozova-drawer">

                    <div
                        class="avozova-drawer-trigger"
                        <?php echo $drawer_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    >

                        <div class="<?php echo esc_attr( $content_class ); ?>">

                            <?php if ( ! empty( $drag_handle_icon ) ) : ?>
                                <span class="avozova-sortable-handle" aria-hidden="true">
                                    <?php echo $drag_handle_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </span>
                            <?php endif; ?>

                            <span class="avozova-drawer-title">
                                <?php echo esc_html( $title ); ?>
                            </span>

                            <?php if ( $show_eye ) : ?>

                                <input
                                    type="checkbox"
                                    value="1"
                                    <?php $this->link(); ?>
                                    <?php checked( $is_visible ); ?>
                                    style="display: none;"
                                />

                                <button
                                    type="button"
                                    class="avozova-drawer-visibility<?php echo $is_visible ? '' : ' inactive'; ?>"
                                    aria-pressed="<?php echo $is_visible ? 'true' : 'false'; ?>"
                                    title="<?php esc_attr_e( 'Toggle Visibility', 'avozova' ); ?>"
                                    aria-label="<?php esc_attr_e( 'Toggle Visibility', 'avozova' ); ?>"
                                >
                                    <?php echo $eye_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>

                            <?php endif; ?>

                            <?php if ( ! empty( $cross_icon ) ) : ?>
                                <button
                                    type="button"
                                    class="avozova-drawer-close"
                                    title="<?php esc_attr_e( 'Remove', 'avozova' ); ?>"
                                    aria-label="<?php esc_attr_e( 'Remove', 'avozova' ); ?>"
                                >
                                    <?php echo $cross_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </button>
                            <?php endif; ?>

                            <?php if ( ! empty( $drawer_icon ) ) : ?>
                                <span
                                    class="avozova-drawer-icon"
                                    aria-hidden="true"
                                >
                                    <?php echo $drawer_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </span>
                            <?php endif; ?>

                        </div>

                    </div>

                    <?php if ( $has_drawer ) : ?>
                        <div
                            id="<?php echo esc_attr( $drawer_id ); ?>"
                            class="avozova-drawer-content"
                            hidden
                        >
                            <div class="avozova-drawer-inner">
                                <?php
                                if ( ! empty( $this->drawer_content ) ) {
                                    if ( $this->is_drawer_content_callback() ) {
                                        call_user_func( $this->drawer_content, $this );
                                    } else {
                                        echo $this->drawer_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <?php
            }
        }
    }

endif;

if ( class_exists( 'WP_Customize_Control' ) ) {
    avozova_define_drawer_control_class();
} else {
    add_action( 'customize_register', 'avozova_define_drawer_control_class', 1 );
}