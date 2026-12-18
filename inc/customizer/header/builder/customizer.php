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
 * The Design tab controls of the <header> wrapper (Background Color, Border
 * Color, Sticky Background Color, Margin, Padding, Border Width, Border Radius,
 * Box Shadow, Sticky Header, Sticky Shadow) are registered in
 * inc/customizer/header/wrapper.php, by avozova_register_header_wrapper_controls().
 * Same split as the footer (inc/customizer/footer/wrapper.php).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. HEADER BUILDER CUSTOMIZER CONTROLS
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
         * 1.1 HEADER ROW REGISTRATION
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
         * 1.2 BUILDER DATA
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
         * 1.3 BUILDER TAB STATE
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
         * 1.3b BUILDER PANEL ON/OFF TOGGLE (Elements tab, top)
         *
         * Square toggle: hides / shows the builder panel (to see the
         * preview clearly). It comes right after the tabs (priority 5).
         * The body class is added by the JS in section 2 below, and its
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
         * 1.3b.1 DIVIDER AFTER THE PANEL TOGGLE (Priority 7)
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
         * 1.3c BUILDER PANEL POSITION (Top / Bottom)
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
         * 1.3c.1 DIVIDER AFTER PANEL POSITION (Priority 9)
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
         * 1.4 BUILDER CONTROL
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
         * 1.5 DESIGN TAB: HEADER WRAPPER CONTROLS (priority 110-119)
         *
         * Background Color, Border Color, Sticky Background Color,
         * Margin, Padding, Border Width, Border Radius, Box Shadow,
         * Sticky Header and Sticky Shadow live in
         * inc/customizer/header/wrapper.php.
         * ===================================================== */

        if ( function_exists( 'avozova_register_header_wrapper_controls' ) ) {
            avozova_register_header_wrapper_controls( $wp_customize, $section_id );
        }
    }

endif;


/* =========================================================
 * 2. BUILDER PANEL POSITION - SANITIZE + JS (inside the Customizer only)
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