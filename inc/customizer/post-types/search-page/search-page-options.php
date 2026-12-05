<?php
/**
 * Avozova - Search Page Customizer Options
 *
 * File: inc/customizer/post-types/search-page/search-page-options.php
 *
 * Yahan: Search Page section (General + Design tab).
 * Alignment, Title Text, colours, Padding aur Margin yahan nahi hain,
 * woh sab search-page-header-options.php (Search Page Header sub-panel) mein hain.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_search_page_customizer_init' ) ) {
    function avozova_search_page_customizer_init( $wp_customize ) {

        // 1. Section.
        $wp_customize->add_section( 'avozova_search_page_section', array(
            'title'    => __( 'Search Page', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 28,
        ) );

        // 2. Reusable Tabs Control (General / Design).
        $wp_customize->add_setting( 'avozova_search_page_tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {
            $wp_customize->add_control( new Avozova_Tabs_Control( $wp_customize, 'avozova_search_page_tab_state', array(
                'section'  => 'avozova_search_page_section',
                'tabs'     => array(
                    'general' => __( 'General', 'avozova' ),
                    'design'  => __( 'Design', 'avozova' ),
                ),
                'priority' => 5,
            ) ) );
        }

        // --- GENERAL TAB ---

        // Search Page Header: reusable Sub-Panel Trigger row.
        // Toggle switch turns this boolean setting on/off.
        // Gear icon opens the sub-panel section named in 'subpanel_id'.
        // The sub-panel section is registered in search-page/search-page-header-options.php.
        $wp_customize->add_setting( 'avozova_search_page_title_toggle', array(
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        ) );

        if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {
            $wp_customize->add_control( new Avozova_SubPanel_Trigger_Control( $wp_customize, 'avozova_search_page_title_toggle', array(
                'label'           => __( 'Search Page Header', 'avozova' ),
                'section'         => 'avozova_search_page_section',
                'subpanel_id'     => 'avozova_search_page_header_section',
                'hide_in_list'    => true,
                'show_gear'       => true,
                'show_toggle'     => true,
                'toggle_style'    => 'pill',
                'toggle_size'     => 'small',
                'show_visibility' => false,
                'priority'        => 10,
            ) ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, 'avozova_search_page_section', 'avozova_search_page_div_1', 15 );
        }

        // 3. Sidebar Layout.
        if ( function_exists( 'avozova_add_radio_cards' ) && function_exists( 'avozova_sidebar_layout_choices' ) ) {
            $sidebar_choices = avozova_sidebar_layout_choices( 'none' );

            avozova_add_radio_cards(
                $wp_customize,
                'avozova_search_page_sidebar_layout',
                array(
                    'section'           => 'avozova_search_page_section',
                    'label'             => __( 'Sidebar Layout', 'avozova' ),
                    'priority'          => 20,
                    'default'           => 'default',
                    'choices'           => $sidebar_choices,
                    'sanitize_callback' => function_exists( 'avozova_get_choice_sanitizer' )
                        ? avozova_get_choice_sanitizer( $sidebar_choices, 'default' )
                        : 'sanitize_key',
                )
            );
        }

        // Top Sidebar / Bottom Sidebar.
        if ( function_exists( 'avozova_sidebar_register_area_controls' ) ) {
            avozova_sidebar_register_area_controls( $wp_customize, 'avozova_search_page_section', 'avozova_search_page', 21, 1 );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, 'avozova_search_page_section', 'avozova_search_page_div_2', 25 );
        }

        // 4. Results Layout (Grid / List).
        if ( function_exists( 'avozova_add_radio_cards' ) ) {
            $results_choices = array(
                'grid' => array(
                    'label' => __( 'Grid', 'avozova' ),
                    'icon'  => '<svg width="36" height="26" viewBox="0 0 36 26" fill="none"><rect x="1" y="1" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="19" y="1" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="1" y="14" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="19" y="14" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/></svg>',
                ),
                'list' => array(
                    'label' => __( 'List', 'avozova' ),
                    'icon'  => '<svg width="36" height="26" viewBox="0 0 36 26" fill="none"><rect x="1" y="2" width="11" height="22" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="15" y="4" width="20" height="4" rx="1" fill="currentColor" fill-opacity="0.5"/><rect x="15" y="11" width="17" height="3" rx="1" fill="currentColor" fill-opacity="0.3"/><rect x="15" y="17" width="12" height="3" rx="1" fill="currentColor" fill-opacity="0.3"/></svg>',
                ),
            );

            avozova_add_radio_cards(
                $wp_customize,
                'avozova_search_page_results_layout',
                array(
                    'section'           => 'avozova_search_page_section',
                    'label'             => __( 'Results Layout', 'avozova' ),
                    'priority'          => 30,
                    'default'           => 'grid',
                    'choices'           => $results_choices,
                    'sanitize_callback' => function_exists( 'avozova_get_choice_sanitizer' )
                        ? avozova_get_choice_sanitizer( $results_choices, 'grid' )
                        : 'sanitize_key',
                )
            );
        }

        // 5. Post Per Page.
        $wp_customize->add_setting( 'avozova_search_page_posts_per_page', array(
            'default'           => 10,
            'sanitize_callback' => function ( $value ) {
                return min( 50, max( 1, absint( $value ) ) );
            },
        ) );

        $wp_customize->add_control( 'avozova_search_page_posts_per_page', array(
            'type'        => 'number',
            'label'       => __( 'Post Per Page', 'avozova' ),
            'section'     => 'avozova_search_page_section',
            'input_attrs' => array(
                'min'  => 1,
                'max'  => 50,
                'step' => 1,
            ),
            'priority'    => 40,
        ) );


        // ============================================================
        // --- DESIGN TAB: Search title settings ---
        //
        // Title Text, Alignment, Colors, Padding aur Margin
        // search-page/search-page-header-options.php mein hain.
        // Yahan sirf Font Size hai.
        // ============================================================

        // 1. Design Heading
        $wp_customize->add_setting( 'avozova_search_page_design_heading', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        if ( class_exists( 'Avozova_Heading_Control' ) ) {
            $wp_customize->add_control( new Avozova_Heading_Control( $wp_customize, 'avozova_search_page_design_heading', array(
                'label'    => __( 'Search Title Settings', 'avozova' ),
                'section'  => 'avozova_search_page_section',
                'tab'      => 'design',
                'priority' => 105,
            ) ) );
        }

        // 2. Font size
        $wp_customize->add_setting( 'avozova_search_page_title_size', array(
            'default'           => 32,
            'sanitize_callback' => 'absint',
        ) );
        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control( new Avozova_Customize_Slider_Control( $wp_customize, 'avozova_search_page_title_size', array(
                'label'       => __( 'Font Size', 'avozova' ),
                'section'     => 'avozova_search_page_section',
                'tab'         => 'design',
                'priority'    => 115,
                'input_attrs' => array( 'min' => 14, 'max' => 60, 'step' => 1, 'unit' => 'px' ),
            ) ) );
        }

    }
}
add_action( 'customize_register', 'avozova_search_page_customizer_init' );