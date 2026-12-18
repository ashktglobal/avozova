<?php
/**
 * File: inc/customizer/header/wrapper.php
 *
 * Avozova Theme - Header Wrapper
 *
 * Customizer settings of the <header class="avozova-header"> element that
 * wraps all three Header rows (Above / Primary / Below).
 *
 * Handles (Design tab of the Header Builder section):
 * - Background Color
 * - Border Color
 * - Margin
 * - Padding
 * - Border Width
 * - Border Radius
 *
 * Mirror of the footer (inc/customizer/footer/wrapper.php): same helper names,
 * same sanitizers, same order, same priorities and same defaults.
 *
 * Design tab order. Rule: Colors -> Size -> Divider -> Dimensions.
 * - Colours: Background Color (110), Border Color (111)
 * - Dimensions: Margin (112), Padding (113), Border Width (114), Border Radius (115)
 *
 * The settings after the Dimensions (Box Shadow, Sticky Header, Sticky
 * Background Color, Sticky Shadow) are Pro features. They are registered by
 * the Avozova Pro plugin in its own inc/customizer/header/wrapper.php.
 *
 * Border Width default: 0 on all sides. The three header rows already draw
 * their own 1px bottom border (style.css 10.5), so a default wrapper border
 * would stack on the last row's border and make a 2px line.
 *
 * Margin default: Bottom 32px, the other sides 0. This is the same space
 * style.css gives .avozova-header (margin-bottom: var(--avozova-space-5)),
 * so the Dimensions table shows the margin that is really applied. The
 * Dynamic CSS (inc/dynamic-css/header/wrapper.php) uses the same default.
 *
 * builder/customizer.php calls avozova_register_header_wrapper_controls(), so
 * the "avozova_header" section always exists before these controls are added.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. DEFAULTS
 * ========================================================= */

if ( ! function_exists( 'avozova_header_wrapper_box_default' ) ) :

    /**
     * Default JSON of a four-sided value.
     *
     * @param string $linked '1' or '0'.
     * @return string
     */
    function avozova_header_wrapper_box_default( $linked = '1' ) {

        return wp_json_encode(
            array(
                'top'    => 0,
                'right'  => 0,
                'bottom' => 0,
                'left'   => 0,
                'unit'   => 'px',
                'linked' => $linked,
            )
        );
    }

endif;

if ( ! function_exists( 'avozova_header_wrapper_margin_default' ) ) :

    /**
     * Default JSON of the wrapper Margin: Bottom 32px, the other sides 0.
     *
     * Same value as style.css (.avozova-header margin-bottom: var(--avozova-space-5)).
     * Not linked, because the sides are not equal.
     *
     * @return string
     */
    function avozova_header_wrapper_margin_default() {

        return wp_json_encode(
            array(
                'top'    => 0,
                'right'  => 0,
                'bottom' => 32,
                'left'   => 0,
                'unit'   => 'px',
                'linked' => '0',
            )
        );
    }

endif;


/* =========================================================
 * 2. SANITIZERS
 * ========================================================= */

if ( ! function_exists( 'avozova_header_wrapper_clean_box' ) ) :

    /**
     * Cleans a four-sided value and returns a JSON string.
     *
     * Every side must be a finite number (or empty). Numbers are clamped
     * between $min and $max. The unit must be one of $units, otherwise
     * the first one is used.
     *
     * @param mixed    $value Raw value (array or JSON string).
     * @param float    $min   Lowest allowed number per side.
     * @param float    $max   Highest allowed number per side.
     * @param string[] $units Allowed CSS units.
     * @return string
     */
    function avozova_header_wrapper_clean_box( $value, $min, $max, $units ) {

        $data = is_array( $value ) ? $value : json_decode( (string) $value, true );

        if ( ! is_array( $data ) ) {
            $data = array();
        }

        $clean = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $clean[ $side ] = '';

            // is_numeric() accepts values like "1e999" (INF), so also check is_finite().
            if ( isset( $data[ $side ] ) && is_numeric( $data[ $side ] ) ) {

                $number = 0 + $data[ $side ];

                if ( is_finite( $number ) ) {
                    $clean[ $side ] = (string) round( max( $min, min( $max, $number ) ), 2 );
                }
            }
        }

        $unit = isset( $data['unit'] ) ? (string) $data['unit'] : '';

        $clean['unit']   = in_array( $unit, $units, true ) ? $unit : $units[0];
        $clean['linked'] = ( isset( $data['linked'] ) && in_array( (string) $data['linked'], array( '1', 'true' ), true ) ) ? '1' : '0';

        return wp_json_encode( $clean );
    }

endif;

if ( ! function_exists( 'avozova_sanitize_header_wrapper_border_width' ) ) :

    /**
     * Border Width: 0 to 20 per side. The Dynamic CSS always draws borders in px.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function avozova_sanitize_header_wrapper_border_width( $value ) {

        return avozova_header_wrapper_clean_box( $value, 0, 20, array( 'px' ) );
    }

endif;

if ( ! function_exists( 'avozova_sanitize_header_wrapper_border_radius' ) ) :

    /**
     * Border Radius: 0 to 1000 per corner, units px / % / em / rem.
     * top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function avozova_sanitize_header_wrapper_border_radius( $value ) {

        return avozova_header_wrapper_clean_box( $value, 0, 1000, array( 'px', '%', 'em', 'rem' ) );
    }

endif;

if ( ! function_exists( 'avozova_sanitize_header_wrapper_margin' ) ) :

    /**
     * Margin: -1000 to 1000 per side, units px / % / em / rem.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function avozova_sanitize_header_wrapper_margin( $value ) {

        return avozova_header_wrapper_clean_box( $value, -1000, 1000, array( 'px', '%', 'em', 'rem' ) );
    }

endif;

if ( ! function_exists( 'avozova_sanitize_header_wrapper_padding' ) ) :

    /**
     * Padding: 0 to 1000 per side, units px / % / em / rem.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function avozova_sanitize_header_wrapper_padding( $value ) {

        return avozova_header_wrapper_clean_box( $value, 0, 1000, array( 'px', '%', 'em', 'rem' ) );
    }

endif;


/* =========================================================
 * 3. REGISTER WRAPPER CONTROLS
 *
 * Called from builder/customizer.php, after the Header Builder
 * section is available. Controls stay in the Design tab (the
 * "design" keyword in the ID is what the tabs JS looks for).
 * ========================================================= */

if ( ! function_exists( 'avozova_register_header_wrapper_controls' ) ) :

    /**
     * Registers the Header Wrapper settings and controls.
     *
     * @param WP_Customize_Manager $wp_customize Customizer manager.
     * @param string               $section_id   Section ID of the Header Builder.
     */
    function avozova_register_header_wrapper_controls( $wp_customize, $section_id = 'avozova_header' ) {


        /* ---------- Background Color (priority 110) ----------
         *
         * Empty by default: style.css gives the header its color.
         */

        $wp_customize->add_setting(
            'avozova_header_design_background',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    'avozova_header_design_background',
                    array(
                        'label'    => __( 'Background Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 110,
                        'default'  => '',
                    )
                )
            );

        } elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_header_design_background',
                    array(
                        'label'    => __( 'Background Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 110,
                    )
                )
            );
        }


        /* ---------- Border Color (priority 111) ----------
         *
         * Empty by default: the theme border token is used.
         */

        $wp_customize->add_setting(
            'avozova_header_design_border_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    'avozova_header_design_border_color',
                    array(
                        'label'    => __( 'Border Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 111,
                        'default'  => '',
                    )
                )
            );

        } elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_header_design_border_color',
                    array(
                        'label'    => __( 'Border Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 111,
                    )
                )
            );
        }


        /* ---------- Border Width, T R B L (priority 114) ----------
         *
         * Default: 0 on all sides (the rows already have a border).
         * Shown after Margin (112) and Padding (113).
         */

        $wp_customize->add_setting(
            'avozova_header_design_border_width',
            array(
                'default'           => avozova_header_wrapper_box_default( '0' ),
                'sanitize_callback' => 'avozova_sanitize_header_wrapper_border_width',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    'avozova_header_design_border_width',
                    array(
                        'label'       => __( 'Border Width', 'avozova' ),
                        'section'     => $section_id,
                        'priority'    => 114,
                        'input_attrs' => array( 'unit' => 'px' ),
                    )
                )
            );

        } else {

            $wp_customize->add_control(
                'avozova_header_design_border_width',
                array(
                    'type'     => 'text',
                    'section'  => $section_id,
                    'label'    => __( 'Border Width (JSON)', 'avozova' ),
                    'priority' => 114,
                )
            );
        }


        /* ---------- Border Radius, 4 corners (priority 115) ---------- */

        $wp_customize->add_setting(
            'avozova_header_design_border_radius',
            array(
                'default'           => avozova_header_wrapper_box_default( '1' ),
                'sanitize_callback' => 'avozova_sanitize_header_wrapper_border_radius',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    'avozova_header_design_border_radius',
                    array(
                        'label'       => __( 'Border Radius', 'avozova' ),
                        'section'     => $section_id,
                        'priority'    => 115,
                        'input_attrs' => array( 'unit' => 'px' ),
                    )
                )
            );

        } else {

            $wp_customize->add_control(
                'avozova_header_design_border_radius',
                array(
                    'type'     => 'text',
                    'section'  => $section_id,
                    'label'    => __( 'Border Radius (JSON)', 'avozova' ),
                    'priority' => 115,
                )
            );
        }


        /* ---------- Margin (112) & Padding (113) ----------
         *
         * Field: label, priority, sanitizer, default.
         * Margin default: Bottom 32px (same as style.css). Padding default: 0.
         */

        $spacing_fields = array(
            'avozova_header_design_margin'  => array( __( 'Margin', 'avozova' ), 112, 'avozova_sanitize_header_wrapper_margin', avozova_header_wrapper_margin_default() ),
            'avozova_header_design_padding' => array( __( 'Padding', 'avozova' ), 113, 'avozova_sanitize_header_wrapper_padding', avozova_header_wrapper_box_default( '1' ) ),
        );

        foreach ( $spacing_fields as $field_id => $field ) {

            $wp_customize->add_setting(
                $field_id,
                array(
                    'default'           => $field[3],
                    'sanitize_callback' => $field[2],
                    'transport'         => 'refresh',
                )
            );

            if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

                $wp_customize->add_control(
                    new Avozova_Dimensions_Control(
                        $wp_customize,
                        $field_id,
                        array(
                            'label'       => $field[0],
                            'section'     => $section_id,
                            'priority'    => $field[1],
                            'input_attrs' => array( 'unit' => 'px' ),
                        )
                    )
                );

            } else {

                $wp_customize->add_control(
                    $field_id,
                    array(
                        'type'     => 'text',
                        'section'  => $section_id,
                        'label'    => $field[0] . ' (JSON)',
                        'priority' => $field[1],
                    )
                );
            }
        }
    }

endif;