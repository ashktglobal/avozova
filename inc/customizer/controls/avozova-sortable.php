<?php
/**
 * Avozova Theme - Reusable Sortable (Drag & Drop) Control
 *
 * File: inc/customizer/controls/avozova-sortable.php
 *
 * Makes a group of EXISTING controls (for example the drawer rows) draggable.
 * The new order is saved in the control's own setting as a comma separated list
 * of item keys, e.g. "featured_image,categories,title".
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sanitize callback for the sortable order setting.
 *
 * Usage when registering the setting:
 *     'sanitize_callback' => 'avozova_sanitize_sortable_order',
 *
 * The setting's default value (a CSV of all item keys) is used as the
 * whitelist. Unknown keys and duplicates are dropped, and any item that is
 * missing from the saved value is appended, so no item can ever disappear.
 *
 * @param mixed                     $value   Submitted CSV.
 * @param WP_Customize_Setting|null $setting Setting instance.
 * @return string
 */
if ( ! function_exists( 'avozova_sanitize_sortable_order' ) ) :

    function avozova_sanitize_sortable_order( $value, $setting = null ) {

        $allowed = array();

        if ( $setting instanceof WP_Customize_Setting && is_string( $setting->default ) ) {
            $allowed = array_filter( array_map( 'trim', explode( ',', $setting->default ) ), 'strlen' );
        }

        $keys = array_map( 'trim', explode( ',', (string) $value ) );

        if ( ! empty( $allowed ) ) {
            $keys = array_intersect( $keys, $allowed );
        } else {
            $keys = array_map( 'sanitize_key', $keys );
        }

        $keys = array_values( array_unique( array_filter( $keys, 'strlen' ) ) );

        if ( ! empty( $allowed ) ) {
            $keys = array_merge( $keys, array_diff( $allowed, $keys ) );
        }

        return implode( ',', $keys );
    }

endif;

if ( ! function_exists( 'avozova_define_sortable_control_class' ) ) :

    function avozova_define_sortable_control_class() {

        if ( class_exists( 'Avozova_Sortable_Control' ) ) {
            return;
        }

        if ( ! class_exists( 'WP_Customize_Control' ) ) {
            return;
        }

        class Avozova_Sortable_Control extends WP_Customize_Control {

            public $type = 'avozova-sortable';

            /**
             * Items that can be reordered: item key => control ID.
             *
             * @var array
             */
            public $items = array();

            public function render_content() {

                if ( empty( $this->items ) || ! isset( $this->settings['default'] ) ) {
                    return;
                }

                // The drag handle icon is rendered by avozova-drawer.php, not here.
                ?>

                <div
                    class="avozova-sortable"
                    data-setting="<?php echo esc_attr( $this->settings['default']->id ); ?>"
                    data-items="<?php echo esc_attr( wp_json_encode( $this->items ) ); ?>"
                    data-saved-label="<?php esc_attr_e( 'Order saved', 'avozova' ); ?>"
                >

                    <?php if ( ! empty( $this->label ) ) : ?>
                        <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                    <?php endif; ?>

                    <?php if ( ! empty( $this->description ) ) : ?>
                        <span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
                    <?php endif; ?>

                    <div class="avozova-sortable-list"></div>

                    <input
                        type="hidden"
                        value="<?php echo esc_attr( $this->value() ); ?>"
                        <?php $this->link(); ?>
                    />

                </div>

                <?php
            }
        }
    }

endif;

if ( class_exists( 'WP_Customize_Control' ) ) {
    avozova_define_sortable_control_class();
} else {
    add_action( 'customize_register', 'avozova_define_sortable_control_class', 1 );
}