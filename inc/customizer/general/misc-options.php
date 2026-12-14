<?php
/**
 * File: inc/customizer/general/misc-options.php
 *
 * Avozova - General > Misc options
 *
 * Uses the reusable Avozova_Toggle_Control for on/off settings.
 * Falls back to the core checkbox if the toggle class is not loaded.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
 * 1. SANITIZE HELPER
 *    Always saves 1 or 0 (accepts true/false, '1'/'0', 'on')
 * ========================================================= */

if ( ! function_exists( 'avozova_misc_sanitize_onoff' ) ) {

    function avozova_misc_sanitize_onoff( $value ) {
        return ( true === $value || 'on' === $value || 1 === absint( $value ) ) ? 1 : 0;
    }
}


/* =========================================================
 * 2. CUSTOMIZER REGISTRATION
 * ========================================================= */

if ( ! function_exists( 'avozova_register_misc_options' ) ) {

    function avozova_register_misc_options( $wp_customize ) {

        $section_id = 'avozova_misc_section';

        $wp_customize->add_section(
            $section_id,
            array(
                'title'    => __( 'Misc', 'avozova' ),
                'panel'    => 'avozova_general_settings',
                'priority' => 60,
            )
        );

        /* Enable Smooth Scroll */
        $wp_customize->add_setting(
            'avozova_smooth_scroll',
            array(
                'default'           => 1,
                'sanitize_callback' => 'avozova_misc_sanitize_onoff',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Toggle_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Toggle_Control(
                    $wp_customize,
                    'avozova_smooth_scroll',
                    array(
                        'label'    => __( 'Enable Smooth Scroll', 'avozova' ),
                        'section'  => $section_id,
                        'settings' => 'avozova_smooth_scroll',
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                'avozova_smooth_scroll',
                array(
                    'label'    => __( 'Enable Smooth Scroll', 'avozova' ),
                    'section'  => $section_id,
                    'settings' => 'avozova_smooth_scroll',
                    'type'     => 'checkbox',
                )
            );
        }
    }
}

add_action( 'customize_register', 'avozova_register_misc_options' );


/* =========================================================
 * 3. FRONT-END CHECK (use this wherever the option is read)
 *
 * if ( 1 === absint( get_theme_mod( 'avozova_smooth_scroll', 1 ) ) ) {
 *     // smooth scroll ON
 * }
 * ========================================================= */