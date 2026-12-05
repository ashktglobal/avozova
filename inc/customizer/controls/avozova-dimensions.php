<?php
/**
 * Avozova Theme Customizer - Dimensions / Box Model Control Component
 *
 * File: inc/customizer/controls/avozova-dimensions.php
 *
 * @version 2.0 (empty box = '' , 0 = real value)
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Dimensions_Control' ) ) {

    /**
     * Custom Control for Box Model / Dimensions (Padding, Margin, Border Width, Radius) using a Single Clean HTML Table
     *
     * Rule: an empty box means "no value" (saved as ''), so the CSS files'
     * default is used. A typed 0 is a real value and is shown as 0.
     */
    class Avozova_Dimensions_Control extends WP_Customize_Control {
        public $type = 'avozova_box_model';

        public function render_content() {

            /* ---------------------------------------------
             * 1. Turn the saved value into an array (JSON string or array)
             * --------------------------------------------- */
            $value  = $this->value();
            $values = array();

            if ( is_array( $value ) ) {
                $values = $value;
            } elseif ( is_string( $value ) && '' !== $value ) {
                $decoded = json_decode( $value, true );
                if ( is_array( $decoded ) ) {
                    $values = $decoded;
                }
            }

            $values = wp_parse_args(
                $values,
                array(
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                    'unit'   => '',
                    'linked' => '1',
                )
            );

            /* ---------------------------------------------
             * 2. Unit: saved value first, then input_attrs, then px
             * --------------------------------------------- */
            $allowed_units = array( 'px', '%', 'em', 'rem' );

            $unit = 'px';

            if ( in_array( $values['unit'], $allowed_units, true ) ) {
                $unit = $values['unit'];
            } elseif (
                isset( $this->input_attrs['unit'] ) &&
                in_array( $this->input_attrs['unit'], $allowed_units, true )
            ) {
                $unit = $this->input_attrs['unit'];
            }

            /* ---------------------------------------------
             * 3. Linked state: '1', 1 and true all count as linked
             * --------------------------------------------- */
            $is_linked = in_array( (string) $values['linked'], array( '1', 'true' ), true );

            /* ---------------------------------------------
             * 4. Default value (for the Reset button)
             * The default is an array; esc_attr( array ) would print "Array"
             * (and raise a PHP warning), so an array is turned into a JSON string.
             * --------------------------------------------- */
            $default_val = isset( $this->setting->default ) ? $this->setting->default : '';

            if ( is_array( $default_val ) ) {
                $default_val = wp_json_encode( $default_val );
            }
            ?>
            <div class="avozova-box-model-wrapper">
                <div class="avozova-box-model-header">
                    <span class="customize-control-title">
                        <?php echo esc_html( $this->label ); ?>
                    </span>
                    <div class="avozova-header-right-actions">
                        <div class="avozova-unit-wrapper">
                            <span class="avozova-unit-label"><?php echo esc_html( $unit ); ?></span>
                            <div class="avozova-unit-dropdown" style="display: none;">
                                <?php foreach ( $allowed_units as $unit_option ) : ?>
                                    <span class="avozova-unit-option <?php echo ( $unit_option === $unit ) ? 'active' : ''; ?>" data-unit="<?php echo esc_attr( $unit_option ); ?>"><?php echo esc_html( $unit_option ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php
                        /*
                         * Square (boxed) reset button, same markup as the single reset of the
                         * Color control: the outer .avozova-reset-box-field is the square box,
                         * the inner .avozova-reset-btn is the icon. The JS listens for the click
                         * on the box and reads data-default from the inner icon.
                         */
                        ?>
                        <div class="avozova-color-picker-field avozova-reset-box-field" title="<?php esc_attr_e( 'Reset to default', 'avozova' ); ?>" style="cursor: pointer;">
                            <span class="dashicons dashicons-image-rotate avozova-reset-btn" data-default="<?php echo esc_attr( $default_val ); ?>"></span>
                        </div>
                    </div>
                </div>

                <?php if ( ! empty( $this->description ) ) : ?>
                    <span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
                <?php endif; ?>

                <table class="avozova-single-box-table" cellspacing="0" cellpadding="0">
                    <tr>
                        <?php
                        $sides = array(
                            'top'    => 'T',
                            'right'  => 'R',
                            'bottom' => 'B',
                            'left'   => 'L',
                        );

                        foreach ( $sides as $side => $short ) {
                            // Empty stays empty (placeholder T/R/B/L), 0 is shown as "0".
                            $side_val = $values[ $side ];

                            echo '<td>';
                            echo '<input type="number" class="avozova-box-input" data-side="' . esc_attr( $side ) . '" value="' . esc_attr( $side_val ) . '" placeholder="' . esc_attr( $short ) . '" />';
                            echo '</td>';
                        }
                        ?>
                        <td class="avozova-link-cell">
                            <button type="button" class="avozova-link-btn avozova-link-sides-btn <?php echo $is_linked ? 'linked' : ''; ?>" title="<?php esc_attr_e( 'Link/Unlink values', 'avozova' ); ?>">
                                <span class="dashicons <?php echo $is_linked ? 'dashicons-admin-links' : 'dashicons-editor-unlink'; ?>"></span>
                            </button>
                        </td>
                    </tr>
                </table>

                <input type="hidden" class="avozova-box-model-hidden-val" <?php $this->link(); ?> value="<?php echo esc_attr( is_array( $value ) ? wp_json_encode( $value ) : $value ); ?>" />
            </div>
            <?php
        }
    }
}