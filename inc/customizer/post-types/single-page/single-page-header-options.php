<?php
/**
 * File: inc/customizer/post-types/single-page/single-page-header-options.php
 *
 * Avozova - Single Page Header Customizer Options
 *
 * Sub-panel section opened from Single Page > Page Header (gear icon).
 * The on/off toggle (`avozova_single_page_title_toggle`) lives in
 * Single Page > General (single-page-options.php), not here.
 *
 * "Page Header" = the top part of a single page: featured image and title (a page has no meta).
 * Same pattern, same controls and same layout as the Single Post Header
 * (single-post-header-options.php); only the setting IDs and the elements differ.
 *
 * Setting IDs: avozova_single_page_header_{name}
 * Tab rule (see Tabs JS): IDs containing color / design / border / margin / padding ...
 * go to the Design tab, everything else to the General tab.
 *
 * Design tab (theme): Colors (Background, Border, Title, Overlay) and the Spacing slider
 * (Space Between Elements). The Dimensions controls (Margin, Padding, Border Width, Border Radius)
 * are registered by the Avozova Pro plugin in its own single-page-header-options.php, in the same
 * section, with the same setting IDs.
 *
 * Gear drawers: Header Layout (layout radio), Featured Image (size, ratio, fit) and Title
 * (Alignment). The Featured Image fields, their choices and their defaults come from
 * inc/single-page-header-render.php (avozova_single_page_header_drawer_fields() and
 * avozova_single_page_header_drawer_defaults()), so this file, the dynamic CSS file and
 * the front end read one source.
 *
 * Title Alignment is inside the gear drawer of the Title row (same as Post Header).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_page_header_customizer_init' ) ) {
    function avozova_single_page_header_customizer_init( $wp_customize ) {

        $section = 'avozova_single_page_header_section';
        $p       = 'avozova_single_page_header_';

        /* ---------------------------------------------------------
         * DEFAULTS AND CHOICES (inc/single-page-header-render.php)
         * --------------------------------------------------------- */

        $layout_choices = avozova_single_page_header_layout_choices();

        $alignment_choices = array(
            'left'   => __( 'Left', 'avozova' ),
            'center' => __( 'Center', 'avozova' ),
            'right'  => __( 'Right', 'avozova' ),
        );

        $elements = avozova_single_page_header_elements();

        // Gear drawer fields and their defaults (inc/single-page-header-render.php).
        $drawer_fields   = avozova_single_page_header_drawer_fields();
        $drawer_defaults = avozova_single_page_header_drawer_defaults();

        /* ---------------------------------------------------------
         * SECTION + TABS
         * --------------------------------------------------------- */

        $wp_customize->add_section( $section, array(
            'title'    => __( 'Page Header', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 20,
        ) );

        $wp_customize->add_setting( $p . 'tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {
            $wp_customize->add_control( new Avozova_Tabs_Control( $wp_customize, $p . 'tab_state', array(
                'section'  => $section,
                'tabs'     => array(
                    'general' => __( 'General', 'avozova' ),
                    'design'  => __( 'Design', 'avozova' ),
                ),
                'priority' => 10,
            ) ) );
        }

        /* ---------------------------------------------------------
         * DRAWER FIELD SETTINGS
         *
         * Setting / control ID: avozova_single_page_header_{element}_{field}
         * --------------------------------------------------------- */

        foreach ( $drawer_fields as $element_key => $fields ) {
            foreach ( $fields as $field_key => $field ) {

                $field_setting_id = $p . $element_key . '_' . $field_key;

                $wp_customize->add_setting( $field_setting_id, array(
                    'default'           => $drawer_defaults[ $field_setting_id ],
                    'sanitize_callback' => avozova_get_choice_sanitizer(
                        $field['choices'],
                        $drawer_defaults[ $field_setting_id ]
                    ),
                ) );
            }
        }

        /* =========================================================
         * GENERAL TAB
         * ========================================================= */

        // Layout.
        $wp_customize->add_setting( $p . 'layout', array(
            'default'           => 'default',
            'sanitize_callback' => avozova_get_choice_sanitizer( $layout_choices, 'default' ),
        ) );

        if ( class_exists( 'Avozova_Drawer_Control' ) && class_exists( 'Avozova_Radio_Control' ) ) {

            // Drawer row (gear only, no eye).
            $wp_customize->add_setting( $p . 'layout_drawer', array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_text_field',
            ) );

            $wp_customize->add_control( new Avozova_Drawer_Control( $wp_customize, $p . 'layout_drawer', array(
                'section'         => $section,
                'label'           => __( 'Header Layout', 'avozova' ),
                'show_visibility' => false,
                'show_gear'       => true,
                'drawer_target'   => $p . 'layout',
                'priority'        => 20,
            ) ) );

            // The radio options (moved into the drawer by avozova-drawer.js).
            $wp_customize->add_control( new Avozova_Radio_Control( $wp_customize, $p . 'layout', array(
                'section'  => $section,
                'choices'  => $layout_choices,
                'priority' => 21,
            ) ) );

        } else {

            // Fallback: plain dropdown if the reusable controls are not loaded.
            $wp_customize->add_control( $p . 'layout', array(
                'label'    => __( 'Header Layout', 'avozova' ),
                'section'  => $section,
                'type'     => 'select',
                'choices'  => $layout_choices,
                'priority' => 20,
            ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_1', 28 );
        }

        // --- Structure (drag and drop order + eye toggles + gear drawers) ---

        $priority = 30;

        $wp_customize->add_setting( $p . 'structure_heading', array(
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'Avozova_Heading_Control' ) ) {
            $wp_customize->add_control( new Avozova_Heading_Control( $wp_customize, $p . 'structure_heading', array(
                'label'    => __( 'Structure', 'avozova' ),
                'section'  => $section,
                'priority' => $priority++,
            ) ) );
        }

        $element_items = array();

        foreach ( array_keys( $elements ) as $key ) {
            $element_items[ $key ] = $p . $key . '_toggle';
        }

        $wp_customize->add_setting( $p . 'elements_order', array(
            'default'           => implode( ',', array_keys( $elements ) ),
            'sanitize_callback' => avozova_get_order_sanitizer( array_keys( $elements ) ),
        ) );

        if ( class_exists( 'Avozova_Sortable_Control' ) ) {
            $wp_customize->add_control( new Avozova_Sortable_Control( $wp_customize, $p . 'elements_order', array(
                'section'  => $section,
                'priority' => $priority++,
                'items'    => $element_items,
            ) ) );
        }

        foreach ( $elements as $key => $label ) {
            $toggle_id = $p . $key . '_toggle';

            // Drawer fields for this element (Featured Image: size, ratio, fit).
            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = $p . $key . '_' . $field_key;
            }

            // The Title row gets its own Alignment inside its gear drawer.
            if ( 'title' === $key ) {
                $target_ids[] = $p . 'title_alignment';
            }

            $wp_customize->add_setting( $toggle_id, array(
                'default'           => true,
                'sanitize_callback' => 'wp_validate_boolean',
            ) );

            if ( class_exists( 'Avozova_Drawer_Control' ) ) {
                $wp_customize->add_control( new Avozova_Drawer_Control( $wp_customize, $toggle_id, array(
                    'section'         => $section,
                    'label'           => $label,
                    'show_visibility' => true,
                    'show_gear'       => ! empty( $target_ids ),
                    'drawer_target'   => implode( ',', $target_ids ),
                    'priority'        => $priority++,
                ) ) );
            }

            // The drawer fields themselves (moved into the drawer by avozova-drawer.js).
            foreach ( $fields as $field_key => $field ) {
                $wp_customize->add_control( $p . $key . '_' . $field_key, array(
                    'label'    => $field['label'],
                    'section'  => $section,
                    'type'     => 'select',
                    'choices'  => $field['choices'],
                    'priority' => $priority++,
                ) );
            }
        }

        // Title Alignment (moves the title only).
        $wp_customize->add_setting( $p . 'title_alignment', array(
            'default'           => 'left',
            'sanitize_callback' => avozova_get_choice_sanitizer( $alignment_choices, 'left' ),
        ) );

        if ( class_exists( 'Avozova_Alignment_Control' ) ) {
            $wp_customize->add_control( new Avozova_Alignment_Control( $wp_customize, $p . 'title_alignment', array(
                'label'    => __( 'Alignment', 'avozova' ),
                'section'  => $section,
                'choices'  => $alignment_choices,
                'priority' => $priority++,
            ) ) );
        }

        /* =========================================================
         * DESIGN TAB
         * Order: Colors (Background, Border, Title, Overlay Color, Overlay Opacity),
         * Divider, Spacing slider. The Dimensions controls (Margin, Padding, Border Width,
         * Border Radius) are registered by the Avozova Pro plugin.
         * ========================================================= */

        $colors = array(
            'design_bg'            => array( __( 'Background Color', 'avozova' ), '#ffffff', 105 ),
            'design_border_color'  => array( __( 'Border Color', 'avozova' ), '#e2e8f0', 106 ),
            'title_color'          => array( __( 'Title Color', 'avozova' ), '#1e293b', 107 ),
            'design_overlay_color' => array( __( 'Overlay Color (Cover layout)', 'avozova' ), '#000000', 108 ),
        );

        foreach ( $colors as $color_key => $color_data ) {
            $color_id = $p . $color_key;

            $wp_customize->add_setting( $color_id, array(
                'default'           => $color_data[1],
                'sanitize_callback' => 'sanitize_hex_color',
            ) );

            if ( class_exists( 'Avozova_Color_Control' ) ) {
                $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, $color_id, array(
                    'label'    => $color_data[0],
                    'section'  => $section,
                    'default'  => $color_data[1],
                    'priority' => $color_data[2],
                ) ) );
            }
        }

        // Overlay opacity (stays right below Overlay Color).
        $wp_customize->add_setting( $p . 'design_overlay_opacity', array(
            'default'           => 50,
            'sanitize_callback' => function ( $value ) {
                return min( 100, max( 0, absint( $value ) ) );
            },
        ) );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control( new Avozova_Customize_Slider_Control( $wp_customize, $p . 'design_overlay_opacity', array(
                'section'     => $section,
                'label'       => __( 'Overlay Opacity', 'avozova' ),
                'priority'    => 109,
                'input_attrs' => array(
                    'min'  => 0,
                    'max'  => 100,
                    'step' => 1,
                    'unit' => '%',
                ),
            ) ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'design_div_1', 116 );
        }

        // --- Spacing ---

        $wp_customize->add_setting( $p . 'design_spacing_heading', array(
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'Avozova_Heading_Control' ) ) {
            $wp_customize->add_control( new Avozova_Heading_Control( $wp_customize, $p . 'design_spacing_heading', array(
                'label'    => __( 'Spacing', 'avozova' ),
                'section'  => $section,
                'priority' => 120,
            ) ) );
        }

        // Space between the header elements (image, title).
        $wp_customize->add_setting( $p . 'design_gap', array(
            'default'           => 12,
            'sanitize_callback' => function ( $value ) {
                return min( 80, absint( $value ) );
            },
        ) );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control( new Avozova_Customize_Slider_Control( $wp_customize, $p . 'design_gap', array(
                'section'     => $section,
                'label'       => __( 'Space Between Elements', 'avozova' ),
                'priority'    => 122,
                'input_attrs' => array(
                    'min'  => 0,
                    'max'  => 80,
                    'step' => 1,
                    'unit' => 'px',
                ),
            ) ) );
        }

        // Margin and Padding (priority 125, 130), the divider (132), the Border heading (134)
        // and Border Width / Border Radius (136, 138) are registered by the Avozova Pro plugin.
    }
}

add_action( 'customize_register', 'avozova_single_page_header_customizer_init' );