<?php
/**
 * File: inc/customizer/post-types/single-post/single-post-footer-options.php
 *
 * Avozova - Single Post Footer Customizer Options
 *
 * Sub-panel section opened from Single Post > Post Footer (gear icon).
 * The on/off toggle (`avozova_single_post_footer_toggle`) lives in
 * Single Post > General (single-post-options.php), not here.
 *
 * "Post Footer" = the bottom part INSIDE the post card, under the content.
 * Elements: Social Share, Tags, Author Box, Post Meta (drag and drop order + eye toggle each).
 * Post Meta has its own items (Author, Date, Comments, Categories) with their own order and
 * switches, a Divider gear, and a gear on the Date item (type, format). It does not share any
 * setting with the Post Header meta.
 * Social Share is a Pro plugin feature: its row, Share Title and Share Title Color are
 * registered only while the plugin is active (same check as the front end, see
 * avozova_single_post_footer_social_share_available() in single-post-footer-render.php).
 * Elements of other plugins (for example Avozova Likes) get a row the same way, while their plugin
 * is active, see avozova_single_post_footer_plugin_elements() in single-post-footer-render.php.
 * Prev/Next Navigation, Related Posts and Comments are separate boxes outside the card and
 * get their own sub-panels; they are not part of this file.
 *
 * Setting IDs: avozova_single_post_footer_{name}
 * Tab rule (see Tabs JS): IDs containing color / design / border / margin / padding ...
 * go to the Design tab, everything else to the General tab.
 *
 * Design tab order (all AVOZOVA Design tabs): Colors (Background, Border, then the other colors)
 * -> Size -> Divider -> Dimensions (Margin, Padding, Border Width, Border Radius).
 *
 * Same pattern as Single Post > Post Header (single-post-header-options.php):
 *   elements_order            social_share,tags,author_box   (sortable)
 *   {element}_toggle          social_share, tags, author_box (eye toggle)
 *   share_title               text above the share buttons (read in social-share.php)
 *
 * Gear drawers: Tags (style) and Author Box (avatar size, bio). The fields, their choices and
 * their defaults come from inc/render/single-post-footer-render.php
 * (avozova_single_post_footer_drawer_fields() and avozova_single_post_footer_drawer_defaults()),
 * so this file, the dynamic CSS file and the front end read one source. Social Share has no gear.
 *
 * Old setting IDs are kept (alignment, social_share_toggle, share_title, title_color,
 * design_bg, design_divider_color, design_border_color), so saved sites keep their look.
 *
 * Colour rule: every colour here belongs to something that sits inside the footer container.
 * The Social Share button colours are fixed brand colours and are not options.
 *
 * Dividers: one switch (dividers_toggle) puts the reusable Divider (inc/customizer/controls/avozova-divider.php)
 * between the footer elements: none above the first, none below the last. The switch is registered only
 * while that component is loaded. Divider Color is the colour of those dividers. This is the only divider
 * rule of the footer: no element draws a line of its own (Social Share lost its private top line in
 * assets/css/social-share.css).
 * Border Color / Width / Radius are the border of the whole footer box: keep Border Width at 0 unless a
 * box around the footer is wanted.
 *
 * New Design settings (CSS in inc/dynamic-css/post-types/single-post-footer-options.php):
 *   design_tag_color, design_tag_bg_color, design_author_name_color, design_author_text_color,
 *   design_author_bg_color, design_meta_color, design_gap
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_single_post_footer_customizer_init' ) ) {
    function avozova_single_post_footer_customizer_init( $wp_customize ) {

        $section = 'avozova_single_post_footer_section';
        $p       = 'avozova_single_post_footer_';

        /* ---------------------------------------------------------
         * CHOICES
         * --------------------------------------------------------- */

        $alignment_choices = array(
            'left'   => __( 'Left', 'avozova' ),
            'center' => __( 'Center', 'avozova' ),
            'right'  => __( 'Right', 'avozova' ),
        );

        // Social Share is a Pro plugin feature: its row exists only while the plugin is active.
        $has_social_share = avozova_single_post_footer_social_share_available();

        // Footer elements: key => label. Default order = the order of this list.
        $elements = array();

        // Elements of other plugins come first (the row exists only while the plugin is active).
        foreach ( avozova_single_post_footer_plugin_elements() as $key => $element ) {
            $elements[ $key ] = $element['label'];
        }

        if ( $has_social_share ) {
            $elements['social_share'] = __( 'Social Share', 'avozova' );
        }

        $elements['tags']       = __( 'Tags', 'avozova' );
        $elements['author_box'] = __( 'Author Box', 'avozova' );
        $elements['meta']       = __( 'Post Meta', 'avozova' );

        // Post Meta items (same four as the Post Header meta).
        $meta_elements = array(
            'meta_author'      => __( 'Author', 'avozova' ),
            'meta_date'        => __( 'Date', 'avozova' ),
            'meta_comments'    => __( 'Comments', 'avozova' ),
            'meta_categories' => __( 'Categories', 'avozova' ),
        );

        // Gear drawer fields and their defaults (inc/render/single-post-footer-render.php).
        $drawer_fields   = avozova_single_post_footer_drawer_fields();
        $drawer_defaults = avozova_single_post_footer_drawer_defaults();

        /* ---------------------------------------------------------
         * SECTION + TABS
         * --------------------------------------------------------- */

        $wp_customize->add_section( $section, array(
            'title'    => __( 'Post Footer', 'avozova' ),
            'panel'    => 'avozova_post_types_panel',
            'priority' => 30, // Post Header uses 20.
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
         * DRAWER FIELD SETTINGS (fields that live inside the gear drawers)
         *
         * Setting / control ID: avozova_single_post_footer_{element}_{field}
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

        // Alignment of the footer content. Same control as Post Header.
        $wp_customize->add_setting( $p . 'alignment', array(
            'default'           => 'left',
            'sanitize_callback' => avozova_get_choice_sanitizer( $alignment_choices, 'left' ),
        ) );

        if ( class_exists( 'AVOZOVA_Alignment_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Alignment_Control( $wp_customize, $p . 'alignment', array(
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

        $wp_customize->add_setting( $p . 'structure_heading', array( 'sanitize_callback' => 'sanitize_text_field' ) );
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
            'default'              => implode( ',', array_keys( $elements ) ),
            'sanitize_callback'    => avozova_get_order_sanitizer( array_keys( $elements ) ),
            // An order saved before a plugin was installed: show the rows as the front end prints them.
            'sanitize_js_callback' => function ( $value ) use ( $elements ) {
                return implode( ',', avozova_single_post_footer_sort_keys( $value, array_keys( $elements ) ) );
            },
        ) );
        if ( class_exists( 'Avozova_Sortable_Control' ) ) {
            $wp_customize->add_control( new Avozova_Sortable_Control( $wp_customize, $p . 'elements_order', array(
                'section'  => $section,
                'priority' => $priority++,
                'items'    => $element_items,
            ) ) );
        }

        // Eye toggle rows. Tags and Author Box also get a gear (drawer fields); Social Share is eye only.
        // social_share_toggle keeps its old ID.
        foreach ( $elements as $key => $label ) {
            $toggle_id = $p . $key . '_toggle';

            // Drawer fields for this element (empty for eye-only rows: social_share).
            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = $p . $key . '_' . $field_key;
            }

            $wp_customize->add_setting( $toggle_id, array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );

            if ( class_exists( 'Avozova_Drawer_Control' ) ) {
                $wp_customize->add_control( new Avozova_Drawer_Control( $wp_customize, $toggle_id, array(
                    'section'         => $section,
                    'label'           => $label,
                    'show_visibility' => true,
                    'show_gear'       => ! empty( $fields ),
                    'drawer_target'   => implode( ',', $target_ids ),
                    'priority'        => $priority++,
                ) ) );
            } elseif ( class_exists( 'AVOZOVA_Toggle_Control' ) ) {
                $wp_customize->add_control( new AVOZOVA_Toggle_Control( $wp_customize, $toggle_id, array(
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

        // Dividers between the footer elements: one switch, the rule itself is fixed (between elements only).
        if ( function_exists( 'avozova_get_divider' ) ) {

            $dividers_id = $p . 'dividers_toggle';

            $wp_customize->add_setting( $dividers_id, array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );

            if ( class_exists( 'AVOZOVA_Toggle_Control' ) ) {
                $wp_customize->add_control( new AVOZOVA_Toggle_Control( $wp_customize, $dividers_id, array(
                    'label'    => __( 'Dividers Between Elements', 'avozova' ),
                    'section'  => $section,
                    'priority' => $priority++,
                ) ) );
            } else {
                $wp_customize->add_control( $dividers_id, array(
                    'label'    => __( 'Dividers Between Elements', 'avozova' ),
                    'section'  => $section,
                    'type'     => 'checkbox',
                    'priority' => $priority++,
                ) );
            }
        }

        // --- Meta items (drag and drop order + eye toggles + gear drawer on Date) ---

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'div_meta', $priority++ );
        }

        $wp_customize->add_setting( $p . 'meta_heading', array( 'sanitize_callback' => 'sanitize_text_field' ) );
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

            // Drawer fields for this item (empty for eye-only rows: author, comments, categories).
            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = $p . $key . '_' . $field_key;
            }

            $wp_customize->add_setting( $toggle_id, array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );

            if ( class_exists( 'Avozova_Drawer_Control' ) ) {
                $wp_customize->add_control( new Avozova_Drawer_Control( $wp_customize, $toggle_id, array(
                    'section'         => $section,
                    'label'           => $label,
                    'show_visibility' => true,
                    'show_gear'       => ! empty( $fields ),
                    'drawer_target'   => implode( ',', $target_ids ),
                    'priority'        => $priority++,
                ) ) );
            } elseif ( class_exists( 'AVOZOVA_Toggle_Control' ) ) {
                $wp_customize->add_control( new AVOZOVA_Toggle_Control( $wp_customize, $toggle_id, array(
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

            // Share title text (default = the text the theme already prints).
            $share_title_default = __( 'इस पोस्ट को शेयर करें', 'avozova' );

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
         * Order: Colors (Background, Border, then the other colors), Divider,
         * then Dimensions (registered elsewhere, see below).
         * Color labels stay plain and short.
         * ========================================================= */

        $colors = array(
            'design_bg'                => array( __( 'Background Color', 'avozova' ), '#ffffff', 105 ),
            'design_border_color'      => array( __( 'Border Color', 'avozova' ), '#e2e8f0', 106 ),
            'title_color'              => array( __( 'Share Title Color', 'avozova' ), '#1e293b', 107 ),
            'design_tag_color'         => array( __( 'Tag Text Color', 'avozova' ), '#475569', 108 ),
            'design_tag_bg_color'      => array( __( 'Tag Background Color', 'avozova' ), '#f1f5f9', 109 ),
            'design_author_name_color' => array( __( 'Author Name Color', 'avozova' ), '#1e293b', 110 ),
            'design_author_text_color' => array( __( 'Author Text Color', 'avozova' ), '#64748b', 111 ),
            'design_author_bg_color'   => array( __( 'Author Box Background', 'avozova' ), '#f8fafc', 112 ),
            'design_divider_color'     => array( __( 'Divider Color', 'avozova' ), '#e2e8f0', 113 ),
            'design_meta_color'        => array( __( 'Meta Color', 'avozova' ), '#64748b', 114 ),
        );

        // Share Title Color only makes sense while Social Share is available.
        if ( ! $has_social_share ) {
            unset( $colors['title_color'] );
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

        if ( function_exists( 'avozova_sidebar_add_divider' ) ) {
            avozova_sidebar_add_divider( $wp_customize, $section, $p . 'design_div_1', 116 );
        }

        // --- Spacing ---
        // Margin, Padding, Border Width and Border Radius are NOT registered here: the dynamic CSS
        // file reads them as 4-side controls (design_margin, design_padding, design_border_width,
        // design_border_radius) registered elsewhere, same as Post Header.
        // Their display order must stay: Margin, Padding, Border Width, Border Radius.

        $wp_customize->add_setting( $p . 'design_spacing_heading', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        if ( class_exists( 'AVOZOVA_Heading_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Heading_Control( $wp_customize, $p . 'design_spacing_heading', array(
                'label'    => __( 'Spacing', 'avozova' ),
                'section'  => $section,
                'priority' => 120,
            ) ) );
        }

        // Space between the footer elements (social share, tags, author box). Same as Post Header.
        $wp_customize->add_setting( $p . 'design_gap', array(
            'default'           => 20,
            'sanitize_callback' => function ( $value ) {
                return min( 80, absint( $value ) );
            },
        ) );
        if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
            $wp_customize->add_control( new AVOZOVA_Customize_Slider_Control( $wp_customize, $p . 'design_gap', array(
                'section'     => $section,
                'label'       => __( 'Space Between Elements', 'avozova' ),
                'priority'    => 122,
                'input_attrs' => array( 'min' => 0, 'max' => 80, 'step' => 1, 'unit' => 'px' ),
            ) ) );
        }
    }
}

add_action( 'customize_register', 'avozova_single_post_footer_customizer_init' );