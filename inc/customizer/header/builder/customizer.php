<?php
/**
 * File: inc/customizer/header/builder/customizer.php
 *
 * Avozova Theme - Header Builder: Customizer Registration
 *
 * Registers Header Builder settings and controls.
 * Row-specific controls are handled by rows.php.
 *
 * The dividers below the "Show Builder Panel" toggle and below "Panel Position"
 * use the reusable Avozova_Universal_Divider component
 * (inc/customizer/controls/avozova-divider.php).
 *
 * The Design tab controls of the <header> wrapper are registered by
 * avozova_register_header_wrapper_controls() in section 1 of this file.
 * It follows the same pattern as the footer (inc/customizer/footer/wrapper.php):
 * same helper names, same sanitizers, same order and same defaults.
 *
 * Design tab order. Rule: Colors -> Size -> Divider -> Dimensions.
 * - Colours: Background Color (110), Border Color (111), Sticky Background Color (112)
 * - Dimensions: Margin (113), Padding (114), Border Width (115), Border Radius (116)
 * - Box Shadow (117)
 * - Sticky Header (118), Sticky Shadow (119)
 *
 * Defaults: the colours are empty because style.css already gives the header
 * its colour tokens. The wrapper Border Width is 0 on every side, because the
 * three header rows already draw a 1px bottom border (a wrapper border would
 * make a double line).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. HEADER WRAPPER (Design tab)
 * ========================================================= */


/* ---------------------------------------------------------
 * 1.1 DEFAULTS
 * --------------------------------------------------------- */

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


/* ---------------------------------------------------------
 * 1.2 SANITIZERS
 * --------------------------------------------------------- */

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

if ( ! function_exists( 'avozova_sanitize_header_shadow' ) ) :

    /**
     * Allows only the shadow presets. Anything else becomes none.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function avozova_sanitize_header_shadow( $value ) {

        $allowed = array( 'none', 'soft', 'medium', 'strong' );

        return in_array( $value, $allowed, true ) ? $value : 'none';
    }

endif;


/* ---------------------------------------------------------
 * 1.3 REGISTER WRAPPER CONTROLS
 *
 * Controls stay in the Design tab (the "design" keyword in
 * the ID is what the tabs JS looks for).
 * --------------------------------------------------------- */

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


        /* ---------- Sticky Background Color (priority 112) ----------
         *
         * Header only. It is a colour, so it stays with the other colours.
         */

        $wp_customize->add_setting(
            'avozova_header_design_sticky_background',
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
                    'avozova_header_design_sticky_background',
                    array(
                        'label'    => __( 'Sticky Background Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 112,
                        'default'  => '',
                    )
                )
            );

        } elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_header_design_sticky_background',
                    array(
                        'label'    => __( 'Sticky Background Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 112,
                    )
                )
            );
        }


        /* ---------- Border Width, T R B L (priority 115) ----------
         *
         * Default: 0 on all sides (the rows already have a border).
         * Shown after Margin (113) and Padding (114).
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
                        'priority'    => 115,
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
                    'priority' => 115,
                )
            );
        }


        /* ---------- Border Radius, 4 corners (priority 116) ---------- */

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
                        'priority'    => 116,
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
                    'priority' => 116,
                )
            );
        }


        /* ---------- Margin (113) & Padding (114) ---------- */

        $spacing_fields = array(
            'avozova_header_design_margin'  => array( __( 'Margin', 'avozova' ), 113, 'avozova_sanitize_header_wrapper_margin' ),
            'avozova_header_design_padding' => array( __( 'Padding', 'avozova' ), 114, 'avozova_sanitize_header_wrapper_padding' ),
        );

        foreach ( $spacing_fields as $field_id => $field ) {

            $wp_customize->add_setting(
                $field_id,
                array(
                    'default'           => avozova_header_wrapper_box_default( '1' ),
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


        /* ---------- Box Shadow (priority 117) ---------- */

        $wp_customize->add_setting(
            'avozova_header_design_shadow',
            array(
                'default'           => 'none',
                'sanitize_callback' => 'avozova_sanitize_header_shadow',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_header_design_shadow',
            array(
                'label'    => __( 'Box Shadow', 'avozova' ),
                'section'  => $section_id,
                'type'     => 'select',
                'priority' => 117,
                'choices'  => array(
                    'none'   => __( 'None', 'avozova' ),
                    'soft'   => __( 'Soft', 'avozova' ),
                    'medium' => __( 'Medium', 'avozova' ),
                    'strong' => __( 'Strong', 'avozova' ),
                ),
            )
        );


        /* ---------- Sticky Header on/off (priority 118) ----------
         *
         * Header only.
         */

        $wp_customize->add_setting(
            'avozova_header_design_sticky',
            array(
                'default'           => false,
                'sanitize_callback' => 'wp_validate_boolean',
                'transport'         => 'refresh',
            )
        );

        $sticky_args = array(
            'label'       => __( 'Sticky Header', 'avozova' ),
            'description' => __( 'The header stays fixed at the top while scrolling.', 'avozova' ),
            'section'     => $section_id,
            'priority'    => 118,
        );

        if ( class_exists( 'Avozova_Toggle_Control' ) ) {

            $sticky_args['input_attrs'] = array(
                'toggle_style' => 'square',
                'toggle_size'  => 'medium',
            );

            $wp_customize->add_control(
                new Avozova_Toggle_Control(
                    $wp_customize,
                    'avozova_header_design_sticky',
                    $sticky_args
                )
            );

        } else {

            $sticky_args['type'] = 'checkbox';

            $wp_customize->add_control( 'avozova_header_design_sticky', $sticky_args );
        }


        /* ---------- Sticky Shadow (priority 119) ---------- */

        $wp_customize->add_setting(
            'avozova_header_design_sticky_shadow',
            array(
                'default'           => 'soft',
                'sanitize_callback' => 'avozova_sanitize_header_shadow',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_header_design_sticky_shadow',
            array(
                'label'    => __( 'Sticky Shadow (after scrolling)', 'avozova' ),
                'section'  => $section_id,
                'type'     => 'select',
                'priority' => 119,
                'choices'  => array(
                    'none'   => __( 'None', 'avozova' ),
                    'soft'   => __( 'Soft', 'avozova' ),
                    'medium' => __( 'Medium', 'avozova' ),
                    'strong' => __( 'Strong', 'avozova' ),
                ),
            )
        );
    }

endif;


/* =========================================================
 * 2. HEADER BUILDER CUSTOMIZER CONTROLS
 * ========================================================= */

/**
 * Registers Header Builder Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
if ( ! function_exists( 'avozova_register_builder_customizer_controls' ) ) :

    function avozova_register_builder_customizer_controls(
        $wp_customize
    ) {

        $section_id = 'avozova_header';


        /* =====================================================
         * 2.1 HEADER ROW REGISTRATION
         * ===================================================== */

        if (
            function_exists(
                'avozova_register_header_rows_customizer'
            )
        ) {

            avozova_register_header_rows_customizer(
                $wp_customize
            );
        }


        /* =====================================================
         * 2.2 BUILDER DATA
         * ===================================================== */

        $wp_customize->add_setting(
            'avozova_header_builder_data',
            array(
                'default'           => wp_json_encode(
                    avozova_default_header_builder()
                ),
                'sanitize_callback' => 'avozova_sanitize_header_builder_data',
                'transport'         => 'refresh',
            )
        );


        /* =====================================================
         * 2.3 BUILDER TAB STATE
         * ===================================================== */

        $wp_customize->add_setting(
            'avozova_header_builder_tab_state',
            array(
                'default'           => 'elements',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );


        if ( class_exists( 'Avozova_Tabs_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Tabs_Control(
                    $wp_customize,
                    'avozova_header_builder_tab_state',
                    array(
                        'section'  => $section_id,
                        'settings' => array(
                            'avozova_header_builder_tab_state',
                        ),
                        'tabs'     => array(
                            'general' => __( 'Elements', 'avozova' ),
                            'design'  => __( 'Design', 'avozova' ),
                        ),
                        'priority' => 5,
                    )
                )
            );
        }


        /* =====================================================
         * 2.3b BUILDER PANEL ON/OFF TOGGLE (Elements tab, top)
         *
         * Square toggle: hides / shows the builder panel (to see the
         * preview clearly). It comes right after the tabs (priority 5).
         * The body class is added by the JS in section 3 below, and its
         * CSS is in customizer-builder.css (1.2).
         * ===================================================== */

        $wp_customize->add_setting(
            'avozova_header_builder_panel_visible',
            array(
                'default'           => true,
                'sanitize_callback' => 'wp_validate_boolean',
                'transport'         => 'postMessage',
            )
        );


        $panel_visible_args = array(
            'label'       => __( 'Show Builder Panel', 'avozova' ),
            'description' => __( 'Hide the panel to see the preview clearly.', 'avozova' ),
            'section'     => $section_id,
            'priority'    => 6,
        );

        if ( class_exists( 'Avozova_Toggle_Control' ) ) {

            $panel_visible_args['input_attrs'] = array(
                'toggle_style' => 'square',
                'toggle_size'  => 'medium',
            );

            $wp_customize->add_control(
                new Avozova_Toggle_Control(
                    $wp_customize,
                    'avozova_header_builder_panel_visible',
                    $panel_visible_args
                )
            );

        } else {

            $panel_visible_args['type'] = 'checkbox';

            $wp_customize->add_control(
                'avozova_header_builder_panel_visible',
                $panel_visible_args
            );
        }


        /* =====================================================
         * 2.3b.1 DIVIDER AFTER THE PANEL TOGGLE (Priority 7)
         *
         * Reusable Divider control (saves nothing). The ID has no
         * "design" keyword, so the tabs JS keeps it in the Elements tab.
         * ===================================================== */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_header_builder_panel_divider',
                $section_id,
                array( 'type' => 'solid' ),
                7
            );
        }


        /* =====================================================
         * 2.3c BUILDER PANEL POSITION (Top / Bottom)
         *
         * 2-button radio. The Header default is Bottom (below the
         * preview). It comes right below the divider (priority 7).
         * ===================================================== */

        $wp_customize->add_setting(
            'avozova_header_builder_panel_position',
            array(
                'default'           => 'bottom',
                'sanitize_callback' => function_exists( 'avozova_sanitize_builder_panel_position' )
                    ? 'avozova_sanitize_builder_panel_position'
                    : 'sanitize_key',
                'transport'         => 'postMessage',
            )
        );


        $panel_position_args = array(
            'label'    => __( 'Panel Position', 'avozova' ),
            'section'  => $section_id,
            'priority' => 8,
            'choices'  => array(
                'top'    => __( 'Top', 'avozova' ),
                'bottom' => __( 'Bottom', 'avozova' ),
            ),
        );

        if ( class_exists( 'Avozova_Radio_2_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Radio_2_Control(
                    $wp_customize,
                    'avozova_header_builder_panel_position',
                    $panel_position_args
                )
            );

        } else {

            $panel_position_args['type'] = 'radio';

            $wp_customize->add_control(
                'avozova_header_builder_panel_position',
                $panel_position_args
            );
        }


        /* =====================================================
         * 2.3c.1 DIVIDER AFTER PANEL POSITION (Priority 9)
         *
         * Reusable Divider control (saves nothing). The ID has no
         * "design" keyword, so the tabs JS keeps it in the Elements tab.
         * The Builder control follows at priority 10.
         * ===================================================== */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_header_builder_position_divider',
                $section_id,
                array( 'type' => 'solid' ),
                9
            );
        }


        /* =====================================================
         * 2.4 BUILDER CONTROL
         * ===================================================== */

        if ( class_exists( 'Avozova_Builder_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Builder_Control(
                    $wp_customize,
                    'avozova_header_builder_data',
                    array(
                        'label'    => __( 'Header Builder', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 10,
                    )
                )
            );
        }


        /* =====================================================
         * 2.5 DESIGN TAB: HEADER WRAPPER CONTROLS (priority 110-119)
         *
         * Background Color, Border Color, Sticky Background Color,
         * Margin, Padding, Border Width, Border Radius, Box Shadow,
         * Sticky Header and Sticky Shadow live in section 1 above.
         * ===================================================== */

        if ( function_exists( 'avozova_register_header_wrapper_controls' ) ) {
            avozova_register_header_wrapper_controls( $wp_customize, $section_id );
        }
    }

endif;


/* =========================================================
 * 3. BUILDER PANEL POSITION - SANITIZE + JS (inside the Customizer only)
 *
 * When the position / visibility setting of the Header or the Footer
 * changes, a class is added to <body>:
 *   avozova-header-panel-{top|bottom|off}
 *   avozova-footer-panel-{top|bottom|off}
 * The position / hide CSS is in customizer-builder.css (section 1.2).
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_builder_panel_position' ) ) :

    /**
     * Allows only top or bottom. Anything else becomes bottom.
     * (Hiding / showing the panel is done by a separate toggle.)
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function avozova_sanitize_builder_panel_position( $value ) {

        return ( 'top' === sanitize_key( $value ) ) ? 'top' : 'bottom';
    }

endif;


if ( ! function_exists( 'avozova_enqueue_builder_panel_position_assets' ) ) :

    /**
     * Adds the live-position JS to the Customizer.
     *
     * @return void
     */
    function avozova_enqueue_builder_panel_position_assets() {

        $js = '
( function ( api ) {
    "use strict";

    var BUILDERS = {
        header: {
            position: "avozova_header_builder_panel_position",
            visible: "avozova_header_builder_panel_visible"
        },
        footer: {
            position: "avozova_footer_builder_panel_position",
            visible: "avozova_footer_builder_panel_visible"
        }
    };

    var POSITIONS = [ "top", "bottom" ];

    function isOn( value ) {
        return true === value || 1 === value || "1" === value || "true" === value;
    }

    function apply( builder ) {
        var ids   = BUILDERS[ builder ];
        var list  = document.body.classList;
        var pos   = api.has( ids.position ) ? api( ids.position ).get() : "";
        var shown = api.has( ids.visible ) ? isOn( api( ids.visible ).get() ) : true;

        [ "top", "bottom", "off" ].forEach( function ( name ) {
            list.remove( "avozova-" + builder + "-panel-" + name );
        } );

        if ( -1 !== POSITIONS.indexOf( pos ) ) {
            list.add( "avozova-" + builder + "-panel-" + pos );
        }

        if ( ! shown ) {
            list.add( "avozova-" + builder + "-panel-off" );
        }
    }

    api.bind( "ready", function () {
        Object.keys( BUILDERS ).forEach( function ( builder ) {
            [ BUILDERS[ builder ].position, BUILDERS[ builder ].visible ].forEach( function ( id ) {
                api( id, function ( setting ) {
                    apply( builder );
                    setting.bind( function () {
                        apply( builder );
                    } );
                } );
            } );
        } );
    } );
} )( wp.customize );';

        wp_add_inline_script( 'customize-controls', $js );
    }

endif;

add_action( 'customize_controls_enqueue_scripts', 'avozova_enqueue_builder_panel_position_assets' );