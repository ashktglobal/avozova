<?php
/**
 * Avozova Theme - Comments Customizer Options
 *
 * File: inc/customizer/post-types/comments-options.php
 *
 * Sub-panel section opened from Single Post > Comments (gear icon).
 * The on/off toggle (`avozova_single_post_comments`) lives in
 * Single Post > General (single-post-options.php), not here.
 *
 * Spacing (Margin / Padding) and Border (Width / Radius) controls are
 * Premium features, registered by the Avozova Pro plugin into this same section.
 *
 * Design tab order (all AVOZOVA Design tabs): Colors (Background, Border, Title)
 * -> Size -> Divider -> Dimensions (Margin, Padding, Border Width, Border Radius).
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_comments_customizer_init' ) ) {
    function avozova_comments_customizer_init( $wp_customize ) {

        $section = 'avozova_single_post_comments_section';

        // 1. Section (opened by the gear icon, see avozova-subpanel.js).
        $wp_customize->add_section( $section, array(
            'title'    => __( 'Comments', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 22,
        ) );

        // 2. Tabs (General / Design).
        $wp_customize->add_setting( 'avozova_comments_tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Tabs_Control( $wp_customize, 'avozova_comments_tab_state', array(
                'section'  => $section,
                'tabs'     => array(
                    'general' => __( 'General', 'avozova' ),
                    'design'  => __( 'Design', 'avozova' ),
                ),
                'priority' => 10,
            ) ) );
        }

        // --- GENERAL TAB ---

        // The on/off toggle lives in Single Post > General (single-post-options.php).

        // Placeholder: comments title text.
        $wp_customize->add_setting( 'avozova_comments_title_text', array(
            'default'           => __( 'Comments', 'avozova' ),
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( 'avozova_comments_title_text', array(
            'label'    => __( 'Comments Title', 'avozova' ),
            'section'  => $section,
            'type'     => 'text',
            'priority' => 30,
        ) );

        // --- DESIGN TAB ---
        // Colors (free): Background, Border, then Title. Spacing and Border controls are added by the Pro plugin.

        $wp_customize->add_setting( 'avozova_comments_design_bg', array(
            'default'           => '#ffffff',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_comments_design_bg', array(
                'label'    => __( 'Background Color', 'avozova' ),
                'section'  => $section,
                'default'  => '#ffffff',
                'priority' => 105,
            ) ) );
        }

        $wp_customize->add_setting( 'avozova_comments_design_border_color', array(
            'default'           => '#e2e8f0',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_comments_design_border_color', array(
                'label'    => __( 'Border Color', 'avozova' ),
                'section'  => $section,
                'default'  => '#e2e8f0',
                'priority' => 106,
            ) ) );
        }

        $wp_customize->add_setting( 'avozova_comments_title_color', array(
            'default'           => '#1e293b',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_comments_title_color', array(
                'label'    => __( 'Title Color', 'avozova' ),
                'section'  => $section,
                'default'  => '#1e293b',
                'priority' => 107,
            ) ) );
        }
    }
}
add_action( 'customize_register', 'avozova_comments_customizer_init' );