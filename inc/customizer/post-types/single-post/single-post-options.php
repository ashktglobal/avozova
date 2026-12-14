<?php
/**
 * File: inc/customizer/post-types/single-post/single-post-options.php
 *
 * Avozova Theme - Single Post Customizer Options
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_post_customizer_init' ) ) {
    function avozova_single_post_customizer_init( $wp_customize ) {

        // 1. Section.
        $wp_customize->add_section( 'avozova_single_post_section', array(
            'title'    => __( 'Single Post', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 20,
        ) );

        // 2. Reusable Tabs Control (General / Design).
        $wp_customize->add_setting( 'avozova_single_post_tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Tabs_Control( $wp_customize, 'avozova_single_post_tab_state', array(
                'section'  => 'avozova_single_post_section',
                'tabs'     => array(
                    'general' => __( 'General', 'avozova' ),
                    'design'  => __( 'Design', 'avozova' ),
                ),
                'priority' => 10,
            ) ) );
        }

        // --- 3. GENERAL TAB ---

        // Post Header
        $wp_customize->add_setting( 'avozova_single_post_title_toggle', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
        if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
            $wp_customize->add_control( new Avozova_SubPanel_Trigger_Control( $wp_customize, 'avozova_single_post_header_trigger', array(
                'label'         => __( 'Post Header', 'avozova' ),
                'section'       => 'avozova_single_post_section',
                'settings'      => 'avozova_single_post_title_toggle',
                'show_toggle'   => true,
                'toggle_style'  => 'pill',
                'toggle_size'   => 'small',
                'subpanel_id'   => 'avozova_single_post_header_section',
                'hide_in_list'  => true,
                'priority'      => 20,
            ) ) );
        }

        // Post Footer
        $wp_customize->add_setting( 'avozova_single_post_footer_toggle', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
        if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
            $wp_customize->add_control( new Avozova_SubPanel_Trigger_Control( $wp_customize, 'avozova_single_post_footer_trigger', array(
                'label'         => __( 'Post Footer', 'avozova' ),
                'section'       => 'avozova_single_post_section',
                'settings'      => 'avozova_single_post_footer_toggle',
                'show_toggle'   => true,
                'toggle_style'  => 'pill',
                'toggle_size'   => 'small',
                'subpanel_id'   => 'avozova_single_post_footer_section',
                'hide_in_list'  => true,
                'priority'      => 22,
            ) ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, 'avozova_single_post_section', 'avozova_single_post_div_1', 25 );
        }

        // Sidebar Layout
        if ( function_exists( 'avozova_add_radio_cards' ) && function_exists( 'avozova_sidebar_layout_choices' ) ) {
            $sidebar_choices = avozova_sidebar_layout_choices( 'none' );

            avozova_add_radio_cards(
                $wp_customize,
                'avozova_single_post_sidebar_layout',
                array(
                    'section'           => 'avozova_single_post_section',
                    'label'             => __( 'Sidebar Layout', 'avozova' ),
                    'priority'          => 30,
                    'default'           => 'default',
                    'choices'           => $sidebar_choices,
                    'sanitize_callback' => function_exists( 'avozova_get_choice_sanitizer' )
                        ? avozova_get_choice_sanitizer( $sidebar_choices, 'default' )
                        : 'sanitize_key',
                )
            );
        }

        // Top / Bottom Sidebar
        if ( function_exists( 'avozova_sidebar_register_area_controls' ) ) {
            avozova_sidebar_register_area_controls( $wp_customize, 'avozova_single_post_section', 'avozova_single_post', 40 );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, 'avozova_single_post_section', 'avozova_single_post_div_2', 75 );
        }

        // Related Posts
        $wp_customize->add_setting( 'avozova_single_post_related_posts', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
        if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
            $wp_customize->add_control( new Avozova_SubPanel_Trigger_Control( $wp_customize, 'avozova_single_post_related_posts_trigger', array(
                'label'         => __( 'Related Posts', 'avozova' ),
                'section'       => 'avozova_single_post_section',
                'settings'      => 'avozova_single_post_related_posts',
                'show_toggle'   => true,
                'toggle_style'  => 'pill',
                'toggle_size'   => 'small',
                'subpanel_id'   => 'avozova_single_post_related_posts_section',
                'hide_in_list'  => true,
                'priority'      => 90,
            ) ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, 'avozova_single_post_section', 'avozova_single_post_div_6', 95 );
        }

        // Comments
        $wp_customize->add_setting( 'avozova_single_post_comments', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
        if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
            $wp_customize->add_control( new Avozova_SubPanel_Trigger_Control( $wp_customize, 'avozova_single_post_comments_trigger', array(
                'label'         => __( 'Comments', 'avozova' ),
                'section'       => 'avozova_single_post_section',
                'settings'      => 'avozova_single_post_comments',
                'show_toggle'   => true,
                'toggle_style'  => 'pill',
                'toggle_size'   => 'small',
                'subpanel_id'   => 'avozova_single_post_comments_section',
                'hide_in_list'  => true,
                'priority'      => 100,
            ) ) );
        }


        // ============================================================
        // --- 4. DESIGN TAB ---
        // ============================================================

        // 1. Background Color (Sabse upar - Priority 100)
        $wp_customize->add_setting( 'avozova_single_post_design_container_bg', array(
            'default'           => '#ffffff',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_single_post_design_container_bg', array(
                'label'    => __( 'Background Color', 'avozova' ),
                'section'  => 'avozova_single_post_section',
                'default'  => '#ffffff',
                'priority' => 100,
            ) ) );
        }

        // 2. Border Color (Empty by default; Global Border Color is used until a custom color is saved)
        $wp_customize->add_setting( 'avozova_single_post_design_border_color', array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_single_post_design_border_color', array(
                'label'    => __( 'Border Color', 'avozova' ),
                'section'  => 'avozova_single_post_section',
                'default'  => '',
                'priority' => 102,
            ) ) );
        }

        // 3. Text & Heading Colors (Single colors - Inke niche)
        $text_color_controls = array(
            'text_color'    => array( __( 'Text Color', 'avozova' ), 105 ),
            'heading_color' => array( __( 'Heading Color', 'avozova' ), 106 ),
        );

        foreach ( $text_color_controls as $control_key => $control_data ) {
            $control_id = 'avozova_single_post_design_' . $control_key;

            $wp_customize->add_setting( $control_id, array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
            ) );

            if ( class_exists( 'Avozova_Color_Control' ) ) {
                $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, $control_id, array(
                    'label'    => $control_data[0],
                    'section'  => 'avozova_single_post_section',
                    'default'  => '',
                    'priority' => $control_data[1],
                ) ) );
            }
        }

        // 4. Link Color (Normal + Hover, ek hi control me).
        // Dono settings pehle register hona zaroori hai.
        $wp_customize->add_setting( 'avozova_single_post_design_link_color', array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );

        $wp_customize->add_setting( 'avozova_single_post_design_link_hover_color', array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );

        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_single_post_design_link_color', array(
                'label'         => __( 'Link Color', 'avozova' ),
                'section'       => 'avozova_single_post_section',
                'default'       => '',
                'setting_hover' => 'avozova_single_post_design_link_hover_color',
                'priority'      => 107,
            ) ) );
        }

    }
}
add_action( 'customize_register', 'avozova_single_post_customizer_init' );