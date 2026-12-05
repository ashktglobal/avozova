
<?php
/**
 * Avozova Theme - Related Posts Customizer Options
 *
 * File: inc/customizer/post-types/related-posts-options.php
 *
 * Sub-panel section opened from Single Post > Related Posts (gear icon).
 * The on/off toggle (`avozova_single_post_related_posts`) lives in
 * Single Post > General (single-post-options.php), not here.
 *
 * Spacing (Margin / Padding) and Border (Radius / Width) controls are
 * Premium features, registered by the Avozova Pro plugin into this same section.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_related_posts_customizer_init' ) ) {
    function avozova_related_posts_customizer_init( $wp_customize ) {

        $section = 'avozova_single_post_related_posts_section';

        // 1. Section (opened by the gear icon, see avozova-subpanel.js).
        $wp_customize->add_section( $section, array(
            'title'    => __( 'Related Posts', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 21,
        ) );

        // 2. Tabs (General / Design).
        $wp_customize->add_setting( 'avozova_related_posts_tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Tabs_Control( $wp_customize, 'avozova_related_posts_tab_state', array(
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

        // Placeholder: number of related posts.
        $wp_customize->add_setting( 'avozova_related_posts_count', array(
            'default'           => 3,
            'sanitize_callback' => function ( $value ) {
                return min( 12, max( 1, absint( $value ) ) );
            },
        ) );
        $wp_customize->add_control( 'avozova_related_posts_count', array(
            'label'       => __( 'Number of Posts', 'avozova' ),
            'section'     => $section,
            'type'        => 'number',
            'input_attrs' => array( 'min' => 1, 'max' => 12, 'step' => 1 ),
            'priority'    => 30,
        ) );

        // --- DESIGN TAB ---
        // Colors (free). Spacing and Border controls are added by the Pro plugin.
        // Color order: Background Color → Border Color → Title Color.

        $wp_customize->add_setting( 'avozova_related_posts_design_bg', array(
            'default'           => '#ffffff',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_related_posts_design_bg', array(
                'label'    => __( 'Background Color', 'avozova' ),
                'section'  => $section,
                'default'  => '#ffffff',
                'priority' => 105,
            ) ) );
        }

        $wp_customize->add_setting( 'avozova_related_posts_design_border_color', array(
            'default'           => '#e2e8f0',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_related_posts_design_border_color', array(
                'label'    => __( 'Border Color', 'avozova' ),
                'section'  => $section,
                'default'  => '#e2e8f0',
                'priority' => 110,
            ) ) );
        }

        $wp_customize->add_setting( 'avozova_related_posts_title_color', array(
            'default'           => '#1e293b',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_related_posts_title_color', array(
                'label'    => __( 'Title Color', 'avozova' ),
                'section'  => $section,
                'default'  => '#1e293b',
                'priority' => 115,
            ) ) );
        }
    }
}
add_action( 'customize_register', 'avozova_related_posts_customizer_init' );
