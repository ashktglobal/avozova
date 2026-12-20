<?php
/**
 * File: inc/customizer/post-types/blog-archive/blog-archive-defaults.php
 *
 * Avozova Theme - Blog / Archive Defaults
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

    'avozova_blog_posts_enable'        => true, // Blog Posts on the main page: on (a fresh install is a blog theme).
    'avozova_blog_sidebar_layout'      => 'default', // default = follow General > Sidebar.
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
    'avozova_blog_meta_order'     => 'meta_author,meta_date,meta_comments,meta_categories,meta_tags',

    /* ---------------------------------------------------------
     * DRAWER FIELDS (inside the gear drawers)
     * --------------------------------------------------------- */

    'avozova_blog_featured_image_ratio_type'  => '1-1', // Same square look as the theme's static CSS.
    'avozova_blog_featured_image_fit'         => 'cover',
    'avozova_blog_featured_image_hover'       => 'none',
    'avozova_blog_featured_image_overlay'     => 'none',
    'avozova_blog_featured_image_image_size'  => 'full',
    'avozova_blog_featured_image_placeholder' => 'hide',
    'avozova_blog_categories_style'          => 'default',
    'avozova_blog_post_meta_divider'         => '/',
    'avozova_blog_excerpt_type'              => 'excerpt',
    'avozova_blog_tags_style'                => 'default',
    'avozova_blog_meta_date_type'            => 'published',
    'avozova_blog_meta_date_format'          => 'default',

    // Read More button: same look as before (text + arrow after the text).
    'avozova_blog_read_more_type'            => 'text_icon',
    'avozova_blog_read_more_text'            => __( 'Read Article', 'avozova' ),
    'avozova_blog_read_more_icon'            => 'arrow',
    'avozova_blog_read_more_icon_position'   => 'after',
    'avozova_blog_read_more_box'             => 'show', // hide = no background, border or padding (bare text / icon).

    /* ---------------------------------------------------------
     * DESIGN TAB
     * --------------------------------------------------------- */

    // Colors (top of the Design tab). Each default is the same value as the matching :root token in
    // style.css, so the Customizer shows the real current color. The dynamic CSS prints a color only
    // when the user changes it away from this default (the theme tokens stay in charge otherwise).
    'avozova_blog_design_color_background' => '#F8FAFC', // --avozova-color-surface
    'avozova_blog_design_color_border'     => '#D3DEE8', // --avozova-color-border
    'avozova_blog_design_color_heading'    => '#1F2937', // --avozova-color-heading
    'avozova_blog_design_color_text'       => '#475569', // --avozova-color-text
    'avozova_blog_design_color_link'       => '#B87333', // --avozova-color-primary
    'avozova_blog_design_color_divider'    => '#475569', // --avozova-color-text

    // Read More button colors (normal + hover). Defaults match buttons.css: --avozova-color-primary
    // for background / border and --avozova-color-bg for the text and icon.
    'avozova_blog_design_color_button_bg'           => '#B87333', // --avozova-color-primary
    'avozova_blog_design_color_button_bg_hover'     => '#B87333', // --avozova-color-primary
    'avozova_blog_design_color_button_text'         => '#EEF3F7', // --avozova-color-bg
    'avozova_blog_design_color_button_text_hover'   => '#EEF3F7', // --avozova-color-bg
    'avozova_blog_design_color_button_border'       => '#B87333', // --avozova-color-primary
    'avozova_blog_design_color_button_border_hover' => '#B87333', // --avozova-color-primary

    // Hover / badge colors (Pro). Same rule: a default equals the current theme look, so nothing is printed until changed.
    'avozova_blog_design_color_heading_hover'      => '#B87333', // --avozova-color-primary
    'avozova_blog_design_color_link_hover'         => '#B89B5E', // --avozova-color-gold
    'avozova_blog_design_color_card_hover_border'  => '#CAB8A9', // blog.css hover border (primary 35% over border)
    'avozova_blog_design_color_badge_bg'           => '#B87333', // --avozova-color-primary
    'avozova_blog_design_color_badge_text'         => '#FFFFFF', // --avozova-color-white


    'avozova_blog_design_border_radius'       => wp_json_encode(
        array(
            'top'    => '6',
            'right'  => '6',
            'bottom' => '6',
            'left'   => '6',
            'linked' => '1',
        )
    ),
    'avozova_blog_design_border_width'        => wp_json_encode(
        array(
            'top'    => '1',
            'right'  => '1',
            'bottom' => '1',
            'left'   => '1',
            'linked' => '1',
        )
    ),

    // Margin and Padding: EMPTY by default. Empty sides print nothing (the theme's own CSS stays:
    // card margin from blog.css, 24px text-area padding from blog.css), so the card cannot be
    // flattened by a "0" that the user never typed. Only a value the user really sets is printed.
    'avozova_blog_design_margin'              => wp_json_encode(
        array(
            'top'    => '',
            'right'  => '',
            'bottom' => '',
            'left'   => '',
            'linked' => '1',
        )
    ),
    'avozova_blog_design_padding'             => wp_json_encode(
        array(
            'top'    => '',
            'right'  => '',
            'bottom' => '',
            'left'   => '',
            'linked' => '1',
        )
    ),
    'avozova_blog_design_title_size'          => 20,
    'avozova_blog_data_meta_font_size'        => 13,
    'avozova_blog_design_taxonomy_font_size'  => 14,
);