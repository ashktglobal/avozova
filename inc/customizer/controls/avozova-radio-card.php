<?php
/**
 * Avozova - Radio Cards (Customizer)
 *
 * File: inc/customizer/controls/avozova-radio-card.php
 *
 * Reusable radio-cards system for Customizer visual grid layouts.
 *
 * A choice can be a plain label, or an array with these optional keys:
 *   label    => string  Card title.
 *   icon     => string  Icon name or inline SVG.
 *   preview  => array   Sample text ("Aa") in its own font.
 *   swatches => array   Hex colors shown as a row of color dots.
 *   data     => array   Extra values, printed on the input as
 *                       data-avozova-values (JSON) for other scripts.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * =========================================================
 * 1. HELPER FUNCTIONS
 * =========================================================
 */

if ( ! function_exists( 'avozova_sanitize_radio_card' ) ) {
    function avozova_sanitize_radio_card( $value, $setting ) {
        $value   = sanitize_key( $value );
        $control = $setting->manager->get_control( $setting->id );
        $choices = ( $control && isset( $control->choices ) )
            ? (array) $control->choices
            : array();

        return array_key_exists( $value, $choices )
            ? $value
            : $setting->default;
    }
}

if ( ! function_exists( 'avozova_radio_card_kses_svg' ) ) {
    function avozova_radio_card_kses_svg( $svg ) {
        $common = array(
            'class'           => true,
            'fill'            => true,
            'fill-opacity'    => true,
            'fill-rule'       => true,
            'clip-rule'       => true,
            'stroke'          => true,
            'stroke-width'    => true,
            'stroke-linecap'  => true,
            'stroke-linejoin' => true,
            'opacity'         => true,
            'transform'       => true,
        );

        $allowed = array(
            'svg' => array_merge(
                $common,
                array(
                    'xmlns'       => true,
                    'viewbox'     => true,
                    'width'       => true,
                    'height'      => true,
                    'role'        => true,
                    'focusable'   => true,
                    'aria-hidden' => true,
                )
            ),
            'g' => $common,
            'path' => array_merge(
                $common,
                array( 'd' => true )
            ),
            'rect' => array_merge(
                $common,
                array(
                    'x'      => true,
                    'y'      => true,
                    'width'  => true,
                    'height' => true,
                    'rx'     => true,
                    'ry'     => true,
                )
            ),
            'circle' => array_merge(
                $common,
                array(
                    'cx' => true,
                    'cy' => true,
                    'r'  => true,
                )
            ),
            'line' => array_merge(
                $common,
                array(
                    'x1' => true,
                    'y1' => true,
                    'x2' => true,
                    'y2' => true,
                )
            ),
            'polyline' => array_merge(
                $common,
                array( 'points' => true )
            ),
            'polygon' => array_merge(
                $common,
                array( 'points' => true )
            ),
        );

        return wp_kses( $svg, $allowed );
    }
}

if ( ! function_exists( 'avozova_radio_card_get_icon' ) ) {
    function avozova_radio_card_get_icon( $icon ) {
        if ( empty( $icon ) || ! is_string( $icon ) ) {
            return '';
        }

        if ( false !== strpos( $icon, '<' ) ) {
            $svg = $icon;
        } elseif ( function_exists( 'avozova_get_icon' ) ) {
            $svg = avozova_get_icon( $icon );
        } else {
            $svg = '';
        }

        return is_string( $svg )
            ? avozova_radio_card_kses_svg( $svg )
            : '';
    }
}

/**
 * Clean one preview sample.
 *
 * @param mixed $part Preview configuration.
 * @return array
 */
if ( ! function_exists( 'avozova_radio_card_clean_preview_part' ) ) {
    function avozova_radio_card_clean_preview_part( $part ) {
        if ( empty( $part ) || ! is_array( $part ) ) {
            return array();
        }

        $text = (
            isset( $part['text'] ) &&
            is_string( $part['text'] ) &&
            '' !== $part['text']
        ) ? $part['text'] : 'Aa';

        $styles = array();

        if ( isset( $part['font-family'] ) && is_string( $part['font-family'] ) ) {
            $family = trim(
                preg_replace(
                    '/[^A-Za-z0-9 ,\-]/',
                    '',
                    $part['font-family']
                )
            );

            if ( '' !== $family ) {
                $styles[] = 'font-family: ' . $family . ';';
            }
        }

        if ( isset( $part['font-weight'] ) && is_scalar( $part['font-weight'] ) ) {
            $weight = trim( (string) $part['font-weight'] );

            if ( preg_match( '/^(normal|bold|inherit|[1-9]00)$/', $weight ) ) {
                $styles[] = 'font-weight: ' . $weight . ';';
            }
        }

        return array(
            'text'  => $text,
            'style' => implode( ' ', $styles ),
        );
    }
}

/**
 * Clean preview configuration.
 *
 * @param mixed $preview Preview configuration.
 * @return array
 */
if ( ! function_exists( 'avozova_radio_card_get_preview' ) ) {
    function avozova_radio_card_get_preview( $preview ) {
        if ( empty( $preview ) || ! is_array( $preview ) ) {
            return array();
        }

        $raw_parts = (
            isset( $preview['parts'] ) &&
            is_array( $preview['parts'] )
        ) ? $preview['parts'] : array( $preview );

        $parts = array();

        foreach ( $raw_parts as $raw_part ) {
            $part = avozova_radio_card_clean_preview_part( $raw_part );

            if ( ! empty( $part ) ) {
                $parts[] = $part;
            }
        }

        return $parts;
    }
}

/**
 * Clean the swatches (color dots) of one card.
 *
 * Only valid hex colors are kept. Anything else is dropped.
 *
 * @param mixed $swatches Array of hex colors.
 * @return array
 */
if ( ! function_exists( 'avozova_radio_card_get_swatches' ) ) {
    function avozova_radio_card_get_swatches( $swatches ) {
        if ( empty( $swatches ) || ! is_array( $swatches ) ) {
            return array();
        }

        $clean = array();

        foreach ( $swatches as $color ) {
            $hex = is_string( $color ) ? sanitize_hex_color( $color ) : '';

            if ( $hex ) {
                $clean[] = $hex;
            }
        }

        return $clean;
    }
}

/**
 * =========================================================
 * 2. CONTROL CLASS
 * =========================================================
 */

if ( ! function_exists( 'avozova_radio_cards_load_classes' ) ) {

    /**
     * Load the Radio Cards Customizer control class.
     *
     * @return bool
     */
    function avozova_radio_cards_load_classes() {
        static $loaded = false;

        if ( $loaded && class_exists( 'Avozova_Radio_Cards_Control' ) ) {
            return true;
        }

        if ( ! class_exists( 'WP_Customize_Control' ) ) {
            return false;
        }

        if ( ! class_exists( 'Avozova_Radio_Cards_Control' ) ) {

            class Avozova_Radio_Cards_Control extends WP_Customize_Control {

                const MIN_CARDS = 2;
                const MAX_CARDS = 6;

                public $type = 'avozova-radio-cards';

                /**
                 * Get the number of cards.
                 *
                 * @return int
                 */
                protected function get_card_count() {
                    return max(
                        self::MIN_CARDS,
                        min(
                            self::MAX_CARDS,
                            count( (array) $this->choices )
                        )
                    );
                }

                /**
                 * Render the control content.
                 *
                 * @return void
                 */
                public function render_content() {
                    if ( empty( $this->choices ) ) {
                        return;
                    }

                    if ( ! empty( $this->label ) ) {
                        echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
                    }

                    if ( ! empty( $this->description ) ) {
                        echo '<span class="description customize-control-description">' . wp_kses_post( $this->description ) . '</span>';
                    }

                    if ( ! class_exists( 'AVOZOVA_Boxes_Manager' ) ) {
                        echo '<p class="description" style="color:#b32d2e;">Avozova: avozova-boxes.php is not loaded.</p>';
                        return;
                    }

                    $boxes = AVOZOVA_Boxes_Manager::get_box_instance(
                        $this->get_card_count()
                    );

                    if ( ! is_object( $boxes ) || ! method_exists( $boxes, 'render_empty_boxes' ) ) {
                        echo '<p class="description" style="color:#b32d2e;">Avozova: render_empty_boxes() is unavailable.</p>';
                        return;
                    }

                    $keys    = array_keys( $this->choices );
                    $current = $this->value();
                    $name    = '_customize-radio-' . $this->id;

                    $boxes->render_empty_boxes(
                        function ( $index ) use ( $keys, $current, $name ) {
                            $this->render_card(
                                $keys,
                                $index,
                                $current,
                                $name
                            );
                        },
                        array(
                            'wrapper_class' => 'avozova-radio-cards-wrapper',
                            'item_tag'      => 'label',
                            'item_class'    => 'avozova-radio-card-item',
                        )
                    );
                }

                /**
                 * Render one radio card.
                 *
                 * @param array  $keys    Choice keys.
                 * @param int    $index   1-based box index.
                 * @param string $current Current value.
                 * @param string $name    Radio input name.
                 * @return void
                 */
                protected function render_card( $keys, $index, $current, $name ) {
                    if ( ! isset( $keys[ $index - 1 ] ) ) {
                        return;
                    }

                    $value    = $keys[ $index - 1 ];
                    $choice   = $this->choices[ $value ];
                    $icon     = '';
                    $preview  = array();
                    $swatches = array();
                    $data     = array();

                    if ( is_array( $choice ) ) {
                        $label = isset( $choice['label'] )
                            ? $choice['label']
                            : '';

                        $icon = isset( $choice['icon'] )
                            ? avozova_radio_card_get_icon( $choice['icon'] )
                            : '';

                        $preview = isset( $choice['preview'] )
                            ? avozova_radio_card_get_preview( $choice['preview'] )
                            : array();

                        $swatches = isset( $choice['swatches'] )
                            ? avozova_radio_card_get_swatches( $choice['swatches'] )
                            : array();

                        $data = (
                            isset( $choice['data'] ) &&
                            is_array( $choice['data'] )
                        ) ? $choice['data'] : array();

                    } else {
                        $label = $choice;
                    }
                    ?>
                    <input
                        type="radio"
                        class="avozova-radio-card-input"
                        name="<?php echo esc_attr( $name ); ?>"
                        value="<?php echo esc_attr( $value ); ?>"
                        <?php if ( ! empty( $data ) ) : ?>
                            data-avozova-values="<?php echo esc_attr( wp_json_encode( $data ) ); ?>"
                        <?php endif; ?>
                        <?php $this->link(); ?>
                        <?php checked( $current, $value ); ?>
                    >
                    <span class="avozova-radio-card-face">
                        <?php if ( '' !== $icon ) : ?>
                            <span class="avozova-radio-card-icon" aria-hidden="true"><?php echo avozova_radio_card_kses_svg( $icon ); ?></span>
                        <?php endif; ?>

                        <?php if ( ! empty( $preview ) ) : ?>
                            <span class="avozova-radio-card-preview" aria-hidden="true">
                                <?php foreach ( $preview as $part ) : ?>
                                    <span
                                        class="avozova-radio-card-preview-part"
                                        <?php if ( '' !== $part['style'] ) : ?>
                                            style="<?php echo esc_attr( $part['style'] ); ?>"
                                        <?php endif; ?>
                                    ><?php echo esc_html( $part['text'] ); ?></span>
                                <?php endforeach; ?>
                            </span>
                        <?php endif; ?>

                        <?php if ( ! empty( $swatches ) ) : ?>
                            <span class="avozova-radio-card-swatches" aria-hidden="true">
                                <?php foreach ( $swatches as $swatch ) : ?>
                                    <span
                                        class="avozova-radio-card-swatch"
                                        style="background-color: <?php echo esc_attr( $swatch ); ?>;"
                                    ></span>
                                <?php endforeach; ?>
                            </span>
                        <?php endif; ?>

                        <span class="avozova-radio-card-title"><?php echo esc_html( $label ); ?></span>
                    </span>
                    <?php
                }
            }
        }

        $loaded = class_exists( 'Avozova_Radio_Cards_Control' );

        return $loaded;
    }

    if ( class_exists( 'WP_Customize_Control' ) ) {
        avozova_radio_cards_load_classes();
    } else {
        add_action(
            'customize_register',
            'avozova_radio_cards_load_classes',
            0
        );
    }
}

/**
 * =========================================================
 * 3. ONE-CALL REGISTER HELPER
 * =========================================================
 */

if ( ! function_exists( 'avozova_add_radio_cards' ) ) {

    /**
     * Register a Radio Cards control.
     *
     * @param WP_Customize_Manager $wp_customize Customizer manager.
     * @param string               $id           Setting ID.
     * @param array                $args         Control arguments.
     * @return void
     */
    function avozova_add_radio_cards( $wp_customize, $id, $args = array() ) {

        $args = wp_parse_args(
            $args,
            array(
                'section'           => '',
                'label'             => '',
                'description'       => '',
                'default'           => '',
                'choices'           => array(),
                'priority'          => 10,
                'transport'         => 'refresh',
                'active_callback'   => null,
                'sanitize_callback' => 'avozova_sanitize_radio_card',
            )
        );

        $wp_customize->add_setting(
            $id,
            array(
                'default'           => $args['default'],
                'transport'         => $args['transport'],
                'sanitize_callback' => $args['sanitize_callback'],
            )
        );

        $control_args = array(
            'section'     => $args['section'],
            'label'       => $args['label'],
            'description' => $args['description'],
            'choices'     => $args['choices'],
            'priority'    => $args['priority'],
        );

        if ( is_callable( $args['active_callback'] ) ) {
            $control_args['active_callback'] = $args['active_callback'];
        }

        $count = count( (array) $args['choices'] );

        if (
            avozova_radio_cards_load_classes() &&
            $count >= Avozova_Radio_Cards_Control::MIN_CARDS &&
            $count <= Avozova_Radio_Cards_Control::MAX_CARDS
        ) {
            $wp_customize->add_control(
                new Avozova_Radio_Cards_Control(
                    $wp_customize,
                    $id,
                    $control_args
                )
            );

            return;
        }

        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            error_log(
                'Avozova Radio Cards: could not build cards for "' .
                $id .
                '" (choices: ' .
                $count .
                '). Using plain radio fallback.'
            ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Debug only.
        }

        $plain = array();

        foreach ( (array) $args['choices'] as $value => $choice ) {
            $plain[ $value ] = is_array( $choice )
                ? ( isset( $choice['label'] ) ? $choice['label'] : (string) $value )
                : $choice;
        }

        $control_args['choices'] = $plain;
        $control_args['type']    = 'radio';

        $wp_customize->add_control(
            $id,
            $control_args
        );
    }
}