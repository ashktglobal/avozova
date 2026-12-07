<?php
/**
 * Avozova Theme - Blog / Archive Defaults
 *
 * File: inc/customizer/post-types/blog-archive/blog-archive-defaults.php
 *
 * Single source of truth for every Blog / Archive default value.
 * Loaded with `require` (returns an array), NOT listed in loader.php.
 *
 * Use the same array on the front end:
 * $defaults = require get_theme_file_path( 'inc/customizer/post-types/blog-archive/blog-archive-defaults.php' );
 * get_theme_mod( 'avozova_blog_posts_per_page', $defaults['avozova_blog_posts_per_page'] );
 *
 * Not here on purpose (one source only): container width / layout / style
 * (Global > Container) and sidebar style (General > Sidebar).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return array(

    /* ---------------------------------------------------------
     * GENERAL TAB
     * --------------------------------------------------------- */

    'avozova_blog_sidebar_layout'      => 'default',
    'avozova_blog_layout_style'        => 'grid',
    'avozova_blog_posts_per_page'      => 10,

    /* ---------------------------------------------------------
     * POST ELEMENTS (eye toggles)
     * --------------------------------------------------------- */

    'avozova_blog_featured_image_toggle' => true,
    'avozova_blog_categories_toggle'     => true,
    'avozova_blog_title_toggle'          => true,
    'avozova_blog_post_meta_toggle'      => true,
    'avozova_blog_excerpt_toggle'        => true,
    'avozova_blog_tags_toggle'           => true,
    'avozova_blog_read_more_toggle'      => true,

    /* ---------------------------------------------------------
     * META (eye toggles)
     * --------------------------------------------------------- */

    'avozova_blog_meta_comments_toggle'   => false,
    'avozova_blog_meta_categories_toggle' => false,
    'avozova_blog_meta_author_toggle'     => true,
    'avozova_blog_meta_date_toggle'      => true,
    'avozova_blog_meta_tags_toggle'       => false,

    /* ---------------------------------------------------------
     * ORDER (drag and drop, comma separated item keys)
     * --------------------------------------------------------- */

    'avozova_blog_elements_order' => 'featured_image,categories,title,post_meta,excerpt,tags,read_more',

    'avozova_blog_meta_order' => 'meta_author,meta_date,meta_comments,meta_categories,meta_tags',

    /* ---------------------------------------------------------
     * DRAWER FIELDS (inside the gear drawers)
     * --------------------------------------------------------- */

    'avozova_blog_featured_image_ratio_type'  => '1-1',
    'avozova_blog_featured_image_fit'         => 'cover',
    'avozova_blog_featured_image_hover'       => 'none',
    'avozova_blog_featured_image_overlay'     => 'none',
    'avozova_blog_featured_image_image_size'  => 'full',
    'avozova_blog_featured_image_placeholder' => 'hide',

    'avozova_blog_categories_style'  => 'default',
    'avozova_blog_post_meta_divider' => '/',
    'avozova_blog_excerpt_type'      => 'excerpt',
    'avozova_blog_tags_style'        => 'default',

    'avozova_blog_meta_date_type'   => 'published',
    'avozova_blog_meta_date_format' => 'default',

    /* ---------------------------------------------------------
     * READ MORE BUTTON
     * --------------------------------------------------------- */

    'avozova_blog_read_more_type'          => 'icon_only',
    'avozova_blog_read_more_text'          => __( 'Read Article', 'avozova' ),
    'avozova_blog_read_more_icon'          => 'arrow',
    'avozova_blog_read_more_icon_position' => 'after',
    'avozova_blog_read_more_box'           => 'show',

    /* ---------------------------------------------------------
     * DESIGN TAB
     * --------------------------------------------------------- */

    // Main colors.

    'avozova_blog_design_color_background' => '#F8FAFC',
    'avozova_blog_design_color_border'     => '#D3DEE8',
    'avozova_blog_design_color_heading'    => '#1F2937',
    'avozova_blog_design_color_text'       => '#475569',
    'avozova_blog_design_color_link'       => '#B87333',
    'avozova_blog_design_color_divider'    => '#475569',

    // Read More button colors.

    'avozova_blog_design_color_button_bg'           => '#B87333',
    'avozova_blog_design_color_button_bg_hover'     => '#B87333',
    'avozova_blog_design_color_button_text'         => '#EEF3F7',
    'avozova_blog_design_color_button_text_hover'   => '#EEF3F7',
    'avozova_blog_design_color_button_border'       => '#B87333',
    'avozova_blog_design_color_button_border_hover' => '#B87333',

    // Hover / badge colors.

    'avozova_blog_design_color_heading_hover'     => '#B87333',
    'avozova_blog_design_color_link_hover'        => '#B89B5E',
    'avozova_blog_design_color_card_hover_border' => '#CAB8A9',
    'avozova_blog_design_color_badge_bg'           => '#B87333',
    'avozova_blog_design_color_badge_text'         => '#FFFFFF',

    /* ---------------------------------------------------------
     * BORDER RADIUS
     * --------------------------------------------------------- */

    'avozova_blog_design_border_radius' => wp_json_encode(
        array(
            'top'    => '6',
            'right'  => '6',
            'bottom' => '6',
            'left'   => '6',
            'linked' => '1',
        )
    ),

    /* ---------------------------------------------------------
     * BORDER WIDTH
     * --------------------------------------------------------- */

    'avozova_blog_design_border_width' => wp_json_encode(
        array(
            'top'    => '1',
            'right'  => '1',
            'bottom' => '1',
            'left'   => '1',
            'linked' => '1',
        )
    ),

    /* ---------------------------------------------------------
     * MARGIN
     * --------------------------------------------------------- */

    'avozova_blog_design_margin' => wp_json_encode(
        array(
            'top'    => '',
            'right'  => '',
            'bottom' => '',
            'left'   => '',
            'linked' => '1',
        )
    ),

    /* ---------------------------------------------------------
     * PADDING
     * --------------------------------------------------------- */

    'avozova_blog_design_padding' => wp_json_encode(
        array(
            'top'    => '',
            'right'  => '',
            'bottom' => '',
            'left'   => '',
            'linked' => '1',
        )
    ),

    /* ---------------------------------------------------------
     * TYPOGRAPHY
     * --------------------------------------------------------- */

    'avozova_blog_design_title_size'         => 20,
    'avozova_blog_data_meta_font_size'       => 13,
    'avozova_blog_design_taxonomy_font_size' => 14,

);