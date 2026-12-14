<?php
/**
 * File: inc/customizer/post-types/single-page/single-page-options.php
 *
 * Avozova Theme - Single Page Customizer Options
 *
 * Not here on purpose (one source only, no duplicates):
 * - Container width / layout / style : Global > Container
 * - Sidebar style                    : General > Sidebar
 *
 * Top / Bottom Sidebar: "Default" follows General, "Hide" hides that area on single pages.
 *
 * Sidebar Layout: "Default" follows General > Sidebar, any other choice is an exception
 * for single pages only. The cards come from avozova_sidebar_layout_choices()
 * (inc/dynamic-css/sidebar/common.php), shared with every page type.
 *
 * Page Header / Page Footer: each is one sub-panel row (toggle = on/off, gear = opens its
 * sub-panel, reusable Avozova_SubPanel_Trigger_Control). Their other options are in sub-panels, with
 * sections in single-page-header-options.php and single-page-footer-options.php, opened by the gear
 * triggers below. Same pattern as Single Post (single-post-options.php).
 *
 * Design tab (theme): Colors only (Background, Border, Text, Heading, Link, Link Hover).
 * The Dimensions controls (Spacing: Margin, Padding / Border: Width, Radius) are registered by the
 * Avozova Pro plugin in its own single-page-options.php, in the same section, with the same setting IDs.
 * Title Color lives in Page Header (one source only). Colour labels stay plain and short.
 * Text / Heading / Link / Link Hover colours apply to the page content (.avozova-single-content) only.
 * An empty default means "follow the global color".
 *
 * Setting IDs of the Design tab: avozova_single_page_design_{name}
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_page_customizer_init' ) ) {
    function avozova_single_page_customizer_init( $wp_customize ) {

        // 1. Section.
        $wp_customize->add_section( 'avozova_single_page_section', array(
            'title'    => __( 'Single Page', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 25,
        ) );

        // 2. Reusable Tabs Control (General / Design).
        $wp_customize->add_setting( 'avozova_single_page_tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {
            $wp_customize->add_control( new Avozova_Tabs_Control( $wp_customize, 'avozova_single_page_tab_state', array(
                'section'  => 'avozova_single_page_section',
                'tabs'     => array(
                    'general' => __( 'General', 'avozova' ),
                    'design'  => __( 'Design', 'avozova' ),
                ),
                'priority' => 10,
            ) ) );
        }

        // --- 3. GENERAL TAB ---

        // Page Header (top of the page: featured image and title): reusable Sub-Panel Trigger row.
        // Toggle switch turns this boolean setting on/off.
        // Gear icon opens the sub-panel section named in 'subpanel_id' (single-page-header-options.php).
        // The old setting ID stays so page.php and saved values keep working.
        $wp_customize->add_setting( 'avozova_single_page_title_toggle', array(
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        ) );

        if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
            $wp_customize->add_control( new Avozova_SubPanel_Trigger_Control( $wp_customize, 'avozova_single_page_title_toggle', array(
                'label'           => __( 'Page Header', 'avozova' ),
                'section'         => 'avozova_single_page_section',
                'subpanel_id'     => 'avozova_single_page_header_section',
                'hide_in_list'    => true,
                'show_gear'       => true,
                'show_toggle'     => true,
                'toggle_style'    => 'pill',
                'toggle_size'     => 'small',
                'show_visibility' => false,
                'priority'        => 20,
            ) ) );
        }

        // Page Footer (bottom of the page card: Social Share): same sub-panel row, its sub-panel is
        // in single-page-footer-options.php. page.php reads the toggle inside the render function.
        $wp_customize->add_setting( 'avozova_single_page_footer_toggle', array(
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        ) );

        if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
            $wp_customize->add_control( new Avozova_SubPanel_Trigger_Control( $wp_customize, 'avozova_single_page_footer_toggle', array(
                'label'           => __( 'Page Footer', 'avozova' ),
                'section'         => 'avozova_single_page_section',
                'subpanel_id'     => 'avozova_single_page_footer_section',
                'hide_in_list'    => true,
                'show_gear'       => true,
                'show_toggle'     => true,
                'toggle_style'    => 'pill',
                'toggle_size'     => 'small',
                'show_visibility' => false,
                'priority'        => 22,
            ) ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, 'avozova_single_page_section', 'avozova_single_page_div_1', 25 );
        }

        // Sidebar Layout (exception for single pages; "Default" = General > Sidebar).
        if ( function_exists( 'avozova_add_radio_cards' ) && function_exists( 'avozova_sidebar_layout_choices' ) ) {
            $sidebar_choices = avozova_sidebar_layout_choices( 'none' );

            avozova_add_radio_cards(
                $wp_customize,
                'avozova_single_page_sidebar_layout',
                array(
                    'section'           => 'avozova_single_page_section',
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

        // Top Sidebar / Bottom Sidebar: Default (follow General) or Hide on single pages.
        if ( function_exists( 'avozova_sidebar_register_area_controls' ) ) {
            avozova_sidebar_register_area_controls( $wp_customize, 'avozova_single_page_section', 'avozova_single_page', 40 );
        }


        // ============================================================
        // --- 4. DESIGN TAB ---
        // Order: Colors (Background, Border, Text, Heading, Link, Link Hover).
        // Spacing (Margin, Padding) and Border (Width, Radius) Dimensions controls
        // are registered by the Avozova Pro plugin.
        // ============================================================

        // Content colors: avozova_single_page_design_{key}. Empty default = follow the global color.
        // Title Color is NOT here: it lives in Single Page > Page Header (one source only).
        $content_color_controls = array(
            'text_color'       => array( __( 'Text Color', 'avozova' ), 107 ),
            'heading_color'    => array( __( 'Heading Color', 'avozova' ), 108 ),
            'link_color'       => array( __( 'Link Color', 'avozova' ), 109 ),
            'link_hover_color' => array( __( 'Link Hover Color', 'avozova' ), 110 ),
        );

        foreach ( $content_color_controls as $control_key => $control_data ) {
            $control_id = 'avozova_single_page_design_' . $control_key;

            $wp_customize->add_setting( $control_id, array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
            ) );

            if ( class_exists( 'Avozova_Color_Control' ) ) {
                $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, $control_id, array(
                    'label'    => $control_data[0],
                    'section'  => 'avozova_single_page_section',
                    'default'  => '',
                    'priority' => $control_data[1],
                ) ) );
            }
        }

        // Background Color of the page card.
        $wp_customize->add_setting( 'avozova_single_page_design_container_bg', array(
            'default'           => '#ffffff',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_single_page_design_container_bg', array(
                'label'    => __( 'Background Color', 'avozova' ),
                'section'  => 'avozova_single_page_section',
                'default'  => '#ffffff',
                'priority' => 105,
            ) ) );
        }

        // Border Color of the page card.
        $wp_customize->add_setting( 'avozova_single_page_design_border_color', array(
            'default'           => '#e2e8f0',
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        if ( class_exists( 'Avozova_Color_Control' ) ) {
            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, 'avozova_single_page_design_border_color', array(
                'label'    => __( 'Border Color', 'avozova' ),
                'section'  => 'avozova_single_page_section',
                'default'  => '#e2e8f0',
                'priority' => 106,
            ) ) );
        }

    }
}
add_action( 'customize_register', 'avozova_single_page_customizer_init' );