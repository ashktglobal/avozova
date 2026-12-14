<?php
/**
 * File: inc/customizer/post-types/single-post/single-post-header-options.php
 *
 * Avozova - Single Post Header Customizer Options
 *
 * Sub-panel section opened from Single Post > Post Header Settings (gear icon).
 * The on/off toggle (`avozova_single_post_title_toggle`) lives in
 * Single Post > General (single-post-options.php), not here.
 *
 * "Post Header" = the top part of a single post: featured image, title and meta.
 *
 * Setting IDs: avozova_single_post_header_{name}
 * Tab rule (see Tabs JS): IDs containing color / design / border / margin / padding ...
 * go to the Design tab, everything else to the General tab.
 *
 * Design tab order (all AVOZOVA Design tabs): Colors (Background, Border, Title, Meta, Overlay)
 * -> Size -> Divider -> Dimensions (Margin, Padding, Border Width, Border Radius).
 * This tab has no Dimensions controls, so none are added.
 *
 * Alignment: Title and Meta each have their own control (title_alignment, meta_alignment).
 * The old single setting "alignment" is no longer registered here; the dynamic CSS still reads
 * its saved value as a fallback so sites that saved it keep their look.
 *
 * Gear drawers: Header Layout (layout radio), Featured Image (size, ratio, fit),
 * Post Meta (divider) and the Date meta item (type, format). The Featured Image,
 * Post Meta and Date fields, their choices and their defaults come from
 * inc/single-post-header-render.php (avozova_single_post_header_drawer_fields() and
 * avozova_single_post_header_drawer_defaults()), so this file, the dynamic CSS file and
 * the front end read one source. Same pattern as Blog / Archive.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_post_header_customizer_init' ) ) {
    function avozova_single_post_header_customizer_init( $wp_customize ) {

        $section = 'avozova_single_post_header_section';
        $p       = 'avozova_single_post_header_';

        /* ---------------------------------------------------------
         * DEFAULTS AND CHOICES
         * --------------------------------------------------------- */

        $layout_choices = array(
            'default' => __( 'Default', 'avozova' ),
            'cover'   => __( 'Cover (featured image as background)', 'avozova' ),
        );

        $alignment_choices = array(
            'left'   => __( 'Left', 'avozova' ),
            'center' => __( 'Center', 'avozova' ),
            'right'  => __( 'Right', 'avozova' ),
        );

        $elements = array(
            'featured_image' => __( 'Featured Image', 'avozova' ),
            'title'          => __( 'Title', 'avozova' ),
            'meta'           => __( 'Post Meta', 'avozova' ),
        );

        $meta_elements = array(
            'meta_author'      => __( 'Author', 'avozova' ),
            'meta_date'        => __( 'Date', 'avozova' ),
            'meta_comments'    => __( 'Comments', 'avozova' ),
            'meta_categories'  => __( 'Categories', 'avozova' ),
        );

        // Gear drawer fields and their defaults.
        $drawer_fields   = avozova_single_post_header_drawer_fields();
        $drawer_defaults = avozova_single_post_header_drawer_defaults();

        /* ---------------------------------------------------------
         * SECTION + TABS
         * --------------------------------------------------------- */

        $wp_customize->add_section( $section, array(
            'title'    => __( 'Post Header', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 20,
        ) );

        $wp_customize->add_setting( $p . 'tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Tabs_Control( $wp_customize, $p . 'tab_state', array(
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

            $wp_customize->add_control( new Avozova_Radio_Control( $wp_customize, $p . 'layout', array(
                'section'  => $section,
                'choices'  => $layout_choices,
                'priority' => 21,
            ) ) );

        } else {

            $wp_customize->add_control( $p . 'layout', array(
                'label'    => __( 'Header Layout', 'avozova' ),
                'section'  => $section,
                'type'     => 'select',
                'choices'  => $layout_choices,
                'priority' => 20,
            ) );
        }

        // Title Alignment.
        $wp_customize->add_setting( $p . 'title_alignment', array(
            'default'           => 'left',
            'sanitize_callback' => avozova_get_choice_sanitizer( $alignment_choices, 'left' ),
        ) );

        if ( class_exists( 'AVOZOVA_Alignment_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Alignment_Control( $wp_customize, $p . 'title_alignment', array(
                'label'    => __( 'Title Alignment', 'avozova' ),
                'section'  => $section,
                'choices'  => $alignment_choices,
                'priority' => 25,
            ) ) );
        }

        // Meta Alignment.
        $wp_customize->add_setting( $p . 'meta_alignment', array(
            'default'           => 'left',
            'sanitize_callback' => avozova_get_choice_sanitizer( $alignment_choices, 'left' ),
        ) );

        if ( class_exists( 'AVOZOVA_Alignment_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Alignment_Control( $wp_customize, $p . 'meta_alignment', array(
                'label'    => __( 'Meta Alignment', 'avozova' ),
                'section'  => $section,
                'choices'  => $alignment_choices,
                'priority' => 26,
            ) ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_1', 28 );
        }

        // --- Structure ---

        $priority = 30;

        $wp_customize->add_setting( $p . 'structure_heading', array(
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'AVOZOVA_Heading_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Heading_Control( $wp_customize, $p . 'structure_heading', array(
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

            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = $p . $key . '_' . $field_key;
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
                    'show_gear'       => ! empty( $fields ),
                    'drawer_target'   => implode( ',', $target_ids ),
                    'priority'        => $priority++,
                ) ) );
            }

            foreach ( $fields as $field_key => $field ) {
                avozova_add_drawer_field_control(
                    $wp_customize,
                    $section,
                    $p . $key . '_' . $field_key,
                    $field,
                    $priority++
                );
            }
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_2', $priority++ );
        }

        // --- Meta items ---

        $wp_customize->add_setting( $p . 'meta_heading', array(
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'AVOZOVA_Heading_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Heading_Control( $wp_customize, $p . 'meta_heading', array(
                'label'    => __( 'Meta', 'avozova' ),
                'section'  => $section,
                'priority' => $priority++,
            ) ) );
        }

        $meta_items = array();

        foreach ( array_keys( $meta_elements ) as $key ) {
            $meta_items[ $key ] = $p . $key . '_toggle';
        }

        $wp_customize->add_setting( $p . 'meta_order', array(
            'default'           => implode( ',', array_keys( $meta_elements ) ),
            'sanitize_callback' => avozova_get_order_sanitizer( array_keys( $meta_elements ) ),
        ) );

        if ( class_exists( 'Avozova_Sortable_Control' ) ) {
            $wp_customize->add_control( new Avozova_Sortable_Control( $wp_customize, $p . 'meta_order', array(
                'section'  => $section,
                'priority' => $priority++,
                'items'    => $meta_items,
            ) ) );
        }

        foreach ( $meta_elements as $key => $label ) {
            $toggle_id = $p . $key . '_toggle';

            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = $p . $key . '_' . $field_key;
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
                    'show_gear'       => ! empty( $fields ),
                    'drawer_target'   => implode( ',', $target_ids ),
                    'priority'        => $priority++,
                ) ) );
            }

            foreach ( $fields as $field_key => $field ) {
                avozova_add_drawer_field_control(
                    $wp_customize,
                    $section,
                    $p . $key . '_' . $field_key,
                    $field,
                    $priority++
                );
            }
        }

        /* =========================================================
         * DESIGN TAB
         * Order: Colors (Background, Border, Title, Meta, Overlay Color, Overlay Opacity),
         * Divider, then the spacing slider. No Dimensions controls in this tab.
         * ========================================================= */

        $colors = array(
            'design_bg'            => array( __( 'Background Color', 'avozova' ), '#ffffff', 105 ),
            'design_border_color'  => array( __( 'Border Color', 'avozova' ), '#e2e8f0', 106 ),
            'title_color'          => array( __( 'Title Color', 'avozova' ), '#1e293b', 107 ),
            'meta_color'           => array( __( 'Meta Color', 'avozova' ), '#64748b', 108 ),
            'design_overlay_color' => array( __( 'Overlay Color (Cover layout)', 'avozova' ), '#000000', 109 ),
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

        if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Customize_Slider_Control( $wp_customize, $p . 'design_overlay_opacity', array(
                'section'     => $section,
                'label'       => __( 'Overlay Opacity', 'avozova' ),
                'priority'    => 110,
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

        if ( class_exists( 'AVOZOVA_Heading_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Heading_Control( $wp_customize, $p . 'design_spacing_heading', array(
                'label'    => __( 'Spacing', 'avozova' ),
                'section'  => $section,
                'priority' => 120,
            ) ) );
        }

        // Space between the header elements.
        $wp_customize->add_setting( $p . 'design_gap', array(
            'default'           => 12,
            'sanitize_callback' => function ( $value ) {
                return min( 80, absint( $value ) );
            },
        ) );

        if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Customize_Slider_Control( $wp_customize, $p . 'design_gap', array(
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
    }
}

add_action( 'customize_register', 'avozova_single_post_header_customizer_init' );