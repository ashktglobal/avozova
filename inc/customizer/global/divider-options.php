<?php
/**
 * File: inc/customizer/global/divider-options.php
 *
 * Avozova - Global > Divider options for Customizer
 *
 * Mirror: inc/dynamic-css/global/divider-options.php
 *
 * Section dividers: the dividers between big parts of a page (after the blog posts).
 * They do not change the meta or single post footer dividers.
 *
 * Free settings (this file):
 *   GENERAL: After Blog Posts (eye, 10)
 *   DESIGN : Divider Color (100), Thickness (111)
 *
 * The Avozova Pro plugin adds its settings to this same section
 * (inc/customizer/global/divider-options.php in the plugin): After Top Sidebar and
 * Before Bottom Sidebar (11-12), Type drawer (20), Content drawer (25), Alignment (30),
 * Gradient End Color (101), Opacity (102), Width (110), Margin (120).
 *
 * Only registration logic lives here. The divider itself is the shared component
 * (inc/shared/avozova-divider.php); without Pro it is always a Solid line.
 *
 * Tab rule (avozova-tabs.js): a control ID that contains "design" or "color"
 * goes to the DESIGN tab, everything else to GENERAL.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Default values of the free settings (one place; the render helper and the
 * dynamic CSS read the same function).
 */
if ( ! function_exists( 'avozova_global_divider_defaults' ) ) {
    function avozova_global_divider_defaults() {
        return array(
            'avozova_global_divider_after_blog_posts_toggle' => true,
            'avozova_global_divider_design_color'            => '#D3DEE8', // --avozova-color-border
            'avozova_global_divider_design_thickness'        => 1,
        );
    }
}

/**
 * Register Global > Divider.
 */
if ( ! function_exists( 'avozova_register_global_divider_options' ) ) {

    function avozova_register_global_divider_options( $wp_customize ) {

        $defaults = avozova_global_divider_defaults();
        $section  = 'avozova_global_divider_section';

        $wp_customize->add_section(
            $section,
            array(
                'title'       => __( 'Divider', 'avozova' ),
                'description' => __( 'Dividers between the parts of a page. Meta and post footer dividers are not changed here.', 'avozova' ),
                'priority'    => 40,
                'panel'       => 'avozova_global_panel',
            )
        );

        // Reusable Tabs Control (GENERAL / DESIGN).
        $wp_customize->add_setting(
            'avozova_global_divider_tabs_setting',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Tabs_Control(
                    $wp_customize,
                    'avozova_global_divider_tabs_setting',
                    array(
                        'section'  => $section,
                        'priority' => 1,
                        'tabs'     => array(
                            'general' => __( 'GENERAL', 'avozova' ),
                            'design'  => __( 'DESIGN', 'avozova' ),
                        ),
                    )
                )
            );
        }

        /* =====================================================
         * GENERAL TAB
         * ===================================================== */

        // Where the divider shows (eye toggle). The Pro plugin adds its locations at priorities 11 and 12.
        $wp_customize->add_setting(
            'avozova_global_divider_after_blog_posts_toggle',
            array(
                'default'           => $defaults['avozova_global_divider_after_blog_posts_toggle'],
                'sanitize_callback' => 'wp_validate_boolean',
            )
        );

        if ( class_exists( 'Avozova_Drawer_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Drawer_Control(
                    $wp_customize,
                    'avozova_global_divider_after_blog_posts_toggle',
                    array(
                        'section'         => $section,
                        'label'           => __( 'After Blog Posts', 'avozova' ),
                        'show_visibility' => true,
                        'show_gear'       => false,
                        'drawer_target'   => '',
                        'priority'        => 10,
                    )
                )
            );
        }

        /* =====================================================
         * DESIGN TAB: Colors (100), Size (111)
         * ===================================================== */

        // Colors: Divider Color.
        $wp_customize->add_setting(
            'avozova_global_divider_design_color',
            array(
                'default'           => $defaults['avozova_global_divider_design_color'],
                'sanitize_callback' => 'avozova_sanitize_color_val',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    'avozova_global_divider_design_color',
                    array(
                        'section'  => $section,
                        'label'    => __( 'Divider Color', 'avozova' ),
                        'default'  => $defaults['avozova_global_divider_design_color'],
                        'priority' => 100,
                    )
                )
            );
        }

        // Size: Thickness.
        $wp_customize->add_setting(
            'avozova_global_divider_design_thickness',
            array(
                'default'           => $defaults['avozova_global_divider_design_thickness'],
                'sanitize_callback' => avozova_get_number_sanitizer( 1, 10, $defaults['avozova_global_divider_design_thickness'] ),
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_global_divider_design_thickness',
                    array(
                        'section'     => $section,
                        'label'       => __( 'Thickness', 'avozova' ),
                        'priority'    => 111,
                        'input_attrs' => array( 'min' => 1, 'max' => 10, 'step' => 1, 'unit' => 'px' ),
                    )
                )
            );
        }
    }
}

add_action( 'customize_register', 'avozova_register_global_divider_options' );