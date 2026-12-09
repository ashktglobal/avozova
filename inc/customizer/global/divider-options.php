<?php
/**
 * Avozova - Global > Divider options for Customizer
 *
 * File: inc/customizer/global/divider-options.php
 * Mirror: inc/dynamic-css/global/divider-options.php
 *
 * Section dividers: the dividers between big parts of a page (after the blog posts;
 * the Pro plugin adds "After Top Sidebar" and "Before Bottom Sidebar" to this section).
 * They do not change the meta or single post footer dividers.
 *
 * Only registration logic lives here. The divider itself is the shared component
 * (inc/shared/avozova-divider.php): the types and their labels come from it.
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
 * Default values (one place; the dynamic CSS reads the same function).
 */
if ( ! function_exists( 'avozova_global_divider_defaults' ) ) {
    function avozova_global_divider_defaults() {
        return array(
            'avozova_global_divider_after_blog_posts_toggle' => true,
            'avozova_global_divider_design_type'             => 'solid',
            'avozova_global_divider_design_color'            => '#D3DEE8', // --avozova-color-border
            'avozova_global_divider_design_thickness'        => 1,
            'avozova_global_divider_design_spacing'          => 16, // --avozova-space-3
        );
    }
}

/**
 * Divider types for a section divider: the horizontal line types of the shared
 * component, without the types that need extra content (icon, text, diamond).
 */
if ( ! function_exists( 'avozova_global_divider_type_choices' ) ) {
    function avozova_global_divider_type_choices() {

        $choices = array();

        if ( class_exists( 'Avozova_Universal_Divider' ) ) {
            foreach ( Avozova_Universal_Divider::get_types() as $key => $info ) {
                if ( 'horizontal' === $info['orientation'] && 'none' === $info['content'] ) {
                    $choices[ $key ] = $info['label'];
                }
            }
        }

        if ( empty( $choices ) ) {
            $choices = array( 'solid' => __( 'Solid', 'avozova' ) );
        }

        return $choices;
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

        // --- GENERAL TAB: where the divider shows (eye toggle) ---
        // The Pro plugin adds its locations at priorities 11 and 12.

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

        // --- DESIGN TAB: how the divider looks (all locations) ---

        // Type.
        $type_choices = avozova_global_divider_type_choices();

        $wp_customize->add_setting(
            'avozova_global_divider_design_type',
            array(
                'default'           => $defaults['avozova_global_divider_design_type'],
                'sanitize_callback' => avozova_get_choice_sanitizer( $type_choices, $defaults['avozova_global_divider_design_type'] ),
            )
        );

        $wp_customize->add_control(
            'avozova_global_divider_design_type',
            array(
                'section'  => $section,
                'label'    => __( 'Divider Type', 'avozova' ),
                'type'     => 'select',
                'choices'  => $type_choices,
                'priority' => 100,
            )
        );

        // Color.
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
                        'priority' => 101,
                    )
                )
            );
        }

        // Thickness.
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
                        'priority'    => 102,
                        'input_attrs' => array( 'min' => 1, 'max' => 10, 'step' => 1, 'unit' => 'px' ),
                    )
                )
            );
        }

        // Spacing (space above and below the divider).
        $wp_customize->add_setting(
            'avozova_global_divider_design_spacing',
            array(
                'default'           => $defaults['avozova_global_divider_design_spacing'],
                'sanitize_callback' => avozova_get_number_sanitizer( 0, 120, $defaults['avozova_global_divider_design_spacing'] ),
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_global_divider_design_spacing',
                    array(
                        'section'     => $section,
                        'label'       => __( 'Spacing', 'avozova' ),
                        'priority'    => 103,
                        'input_attrs' => array( 'min' => 0, 'max' => 120, 'step' => 1, 'unit' => 'px' ),
                    )
                )
            );
        }
    }
}

add_action( 'customize_register', 'avozova_register_global_divider_options' );