<?php
/**
 * File: inc/customizer/post-types/single-page/single-page-footer-options.php
 *
 * Avozova - Single Page Footer Customizer Options
 *
 * Sub-panel section opened from Single Page > Page Footer (gear icon).
 * The on/off toggle (`avozova_single_page_footer_toggle`) lives in
 * Single Page > General (single-page-options.php), not here.
 *
 * "Page Footer" = the bottom part INSIDE the page card, under the content.
 * Elements: Social Share (Pro plugin) and Post Meta (drag and drop order + eye toggle each).
 * Post Meta has its own items (Author, Date, Comments) with their own order and switches, a Divider
 * gear and a gear on the Date item (type, format). Categories are left out: pages have none.
 * Same system, same controls and same layout as the Single Post Footer
 * (single-post-footer-options.php); only the setting IDs differ, so the post footer is not touched.
 *
 * Social Share is a Pro plugin feature: its row, Share Title, Share Title Color and Divider Color are
 * registered only while the plugin is active (same check as the front end, see
 * avozova_single_page_footer_social_share_available() in inc/render/single-page-footer-render.php).
 *
 * Setting IDs: avozova_single_page_footer_{name}
 * Tab rule (see Tabs JS): IDs containing color / design / border / margin / padding ...
 * go to the Design tab, everything else to the General tab.
 *
 * Gear drawers: Post Meta (Divider Type) and the Date item (Type, Format). The fields, their choices and
 * their defaults come from inc/render/single-page-footer-render.php
 * (avozova_single_page_footer_drawer_fields() and avozova_single_page_footer_drawer_defaults()),
 * so this file and the front end read one source. Social Share has no gear.
 *
 * Design tab (theme): Colors only (Background, Border, Title, Divider, Meta). The Dimensions controls
 * (Spacing: Margin, Padding / Border: Width, Radius) are registered by the Avozova Pro plugin in its
 * own single-page-footer-options.php, in the same section, with the same setting IDs.
 *
 * Alignment (left / center / right) is the same control and setting pattern as Post Header.
 *
 * Colour rule: every colour here belongs to something that sits inside the footer container
 * (share title, the line above Social Share, the meta row, the footer box itself and its border). The Social
 * Share button colours are fixed brand colours (WhatsApp green, etc.) and are not options.
 *
 * Divider Color is the line above Social Share. Border Color is the border of the whole footer box.
 * Border Width (Pro) stays 0 unless a box around the footer is wanted, so it does not add a second
 * line next to the divider.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_page_footer_customizer_init' ) ) {
    function avozova_single_page_footer_customizer_init( $wp_customize ) {

        $section = 'avozova_single_page_footer_section';
        $p       = 'avozova_single_page_footer_';

        // Social Share is a Pro plugin feature: its controls exist only while the plugin is active.
        $has_social_share = avozova_single_page_footer_social_share_available();

        // Footer elements: key => label. Default order = the order of this list.
        $elements = array();

        if ( $has_social_share ) {
            $elements['social_share'] = __( 'Social Share', 'avozova' );
        }

        $elements['meta'] = __( 'Post Meta', 'avozova' );

        // Post Meta items (the Post Footer meta without Categories: pages have none).
        $meta_elements = array(
            'meta_author'   => __( 'Author', 'avozova' ),
            'meta_date'     => __( 'Date', 'avozova' ),
            'meta_comments' => __( 'Comments', 'avozova' ),
        );

        // Gear drawer fields, their defaults and the default state of every switch
        // (inc/render/single-page-footer-render.php).
        $drawer_fields   = avozova_single_page_footer_drawer_fields();
        $drawer_defaults = avozova_single_page_footer_drawer_defaults();
        $toggle_defaults = avozova_single_page_footer_toggle_defaults();

        /* ---------------------------------------------------------
         * SECTION + TABS
         * --------------------------------------------------------- */

        $wp_customize->add_section( $section, array(
            'title'    => __( 'Page Footer', 'avozova' ),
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
         * DRAWER FIELD SETTINGS (fields that live inside the gear drawers)
         *
         * Setting / control ID: avozova_single_page_footer_{element}_{field}
         * --------------------------------------------------------- */

        foreach ( $drawer_fields as $element_key => $fields ) {
            foreach ( $fields as $field_key => $field ) {

                $field_setting_id = $p . $element_key . '_' . $field_key;

                if ( ! isset( $drawer_defaults[ $field_setting_id ] ) ) {
                    continue;
                }

                $wp_customize->add_setting( $field_setting_id, array(
                    'default'           => $drawer_defaults[ $field_setting_id ],
                    'sanitize_callback' => avozova_get_choice_sanitizer( $field['choices'], $drawer_defaults[ $field_setting_id ] ),
                ) );
            }
        }

        /* =========================================================
         * GENERAL TAB
         * ========================================================= */

        $priority = 20;

        // Alignment of the footer content (meta row, Share Title and the share buttons).
        $alignment_choices = array(
            'left'   => __( 'Left', 'avozova' ),
            'center' => __( 'Center', 'avozova' ),
            'right'  => __( 'Right', 'avozova' ),
        );

        $wp_customize->add_setting( $p . 'alignment', array(
            'default'           => 'left',
            'sanitize_callback' => avozova_get_choice_sanitizer( $alignment_choices, 'left' ),
        ) );

        if ( class_exists( 'Avozova_Alignment_Control' ) ) {
            $wp_customize->add_control( new Avozova_Alignment_Control( $wp_customize, $p . 'alignment', array(
                'label'    => __( 'Alignment', 'avozova' ),
                'section'  => $section,
                'choices'  => $alignment_choices,
                'priority' => $priority++,
            ) ) );
        }

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_0', $priority++ );
        }

        // --- Structure (drag and drop order + eye toggles + gear drawers) ---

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

        // Eye toggle rows. Post Meta also gets a gear (Divider Type); Social Share is eye only.
        // social_share_toggle keeps its old ID.
        foreach ( $elements as $key => $label ) {
            $toggle_id = $p . $key . '_toggle';

            // Drawer fields for this element (empty for eye-only rows: social_share).
            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = $p . $key . '_' . $field_key;
            }

            $wp_customize->add_setting( $toggle_id, array(
                'default'           => $toggle_defaults[ $key ],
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
            } elseif ( class_exists( 'Avozova_Toggle_Control' ) ) {
                $wp_customize->add_control( new Avozova_Toggle_Control( $wp_customize, $toggle_id, array(
                    'label'    => $label,
                    'section'  => $section,
                    'priority' => $priority++,
                ) ) );
            } else {
                $wp_customize->add_control( $toggle_id, array(
                    'label'    => $label,
                    'section'  => $section,
                    'type'     => 'checkbox',
                    'priority' => $priority++,
                ) );
            }

            // The drawer fields themselves (moved into the drawer by avozova-drawer.js).
            if ( function_exists( 'avozova_add_drawer_field_control' ) ) {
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
        }

        // --- Meta items (drag and drop order + eye toggles + gear drawer on Date) ---

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_meta', $priority++ );
        }

        $wp_customize->add_setting( $p . 'meta_heading', array(
            'sanitize_callback' => 'sanitize_text_field',
        ) );

        if ( class_exists( 'Avozova_Heading_Control' ) ) {
            $wp_customize->add_control( new Avozova_Heading_Control( $wp_customize, $p . 'meta_heading', array(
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

            // Drawer fields for this item (empty for eye-only rows: author, comments).
            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = $p . $key . '_' . $field_key;
            }

            $wp_customize->add_setting( $toggle_id, array(
                'default'           => $toggle_defaults[ $key ],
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
            } elseif ( class_exists( 'Avozova_Toggle_Control' ) ) {
                $wp_customize->add_control( new Avozova_Toggle_Control( $wp_customize, $toggle_id, array(
                    'label'    => $label,
                    'section'  => $section,
                    'priority' => $priority++,
                ) ) );
            } else {
                $wp_customize->add_control( $toggle_id, array(
                    'label'    => $label,
                    'section'  => $section,
                    'type'     => 'checkbox',
                    'priority' => $priority++,
                ) );
            }

            // The drawer fields themselves (moved into the drawer by avozova-drawer.js).
            if ( function_exists( 'avozova_add_drawer_field_control' ) ) {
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
        }

        // Share Title (and the divider above it) exist only while Social Share is available.
        if ( $has_social_share ) {

            if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
                avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_1', $priority++ );
            }

            // Share title text (default = the text the theme already prints; "page" wording for pages).
            $share_title_default = __( 'इस पेज को शेयर करें', 'avozova' );

            $wp_customize->add_setting( $p . 'share_title', array(
                'default'           => $share_title_default,
                'sanitize_callback' => 'sanitize_text_field',
            ) );

            $wp_customize->add_control( $p . 'share_title', array(
                'label'    => __( 'Share Title', 'avozova' ),
                'section'  => $section,
                'type'     => 'text',
                'priority' => $priority++,
            ) );
        }

        /* =========================================================
         * DESIGN TAB
         * Order: Colors (Background, Border, Title, Divider, Meta).
         * The Dimensions controls (Margin, Padding, Border Width, Border Radius)
         * are registered by the Avozova Pro plugin.
         * ========================================================= */

        $colors = array(
            'design_bg'            => array( __( 'Background Color', 'avozova' ), '#ffffff', 105 ),
            'design_border_color'  => array( __( 'Border Color', 'avozova' ), '#e2e8f0', 106 ),
            'title_color'          => array( __( 'Title Color', 'avozova' ), '#1e293b', 107 ),
            'design_divider_color' => array( __( 'Divider Color', 'avozova' ), '#e2e8f0', 108 ),
            'design_meta_color'    => array( __( 'Meta Color', 'avozova' ), '#64748b', 109 ),
        );

        // Title Color and Divider Color belong to Social Share, so they exist only while it is available.
        if ( ! $has_social_share ) {
            unset( $colors['title_color'], $colors['design_divider_color'] );
        }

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

        // The divider (116), the Spacing heading (120), Margin and Padding (125, 130), the divider (132),
        // the Border heading (134) and Border Width / Border Radius (136, 138) are registered by the
        // Avozova Pro plugin.
    }
}

add_action( 'customize_register', 'avozova_single_page_footer_customizer_init' );