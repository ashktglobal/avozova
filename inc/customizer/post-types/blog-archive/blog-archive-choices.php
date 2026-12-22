<?php
/**
 * File: inc/customizer/post-types/blog-archive/blog-archive-choices.php
 *
 * Avozova - Blog / Archive Choices
 *
 * All choices lists, SVG icons and drawer field definitions for Blog / Archive.
 * Loaded with require (returns an array), NOT listed in loader.php.
 *
 * Default values live in blog-archive-defaults.php, not here.
 *
 * Not here on purpose (one source only): container layout / container style
 * (Global > Container) and sidebar style (General > Sidebar).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Sample date used to build the date format labels (6 November 2010).
$avozova_date_sample = gmmktime( 12, 0, 0, 11, 6, 2010 );

/*
 * Read More button icons: the ONLY list of them.
 *
 * Saved key => label + icon name in the icon library (inc/shared/avozova-icons.php).
 * The keys are the saved values, so they never change. The 'icon' drawer field of
 * 'read_more' below builds its choices from this list.
 *
 * The free theme has one arrow. Avozova Pro adds the other arrows through the
 * 'avozova_blog_read_more_icons' filter. When Pro is switched off, a saved Pro key
 * is no longer a valid choice, so the button falls back to the default icon.
 */
$avozova_read_more_icons = array(
    'arrow' => array(
        'label' => __( 'Arrow', 'avozova' ),
        'icon'  => 'arrow-right',
    ),
);

$avozova_read_more_icons = (array) apply_filters( 'avozova_blog_read_more_icons', $avozova_read_more_icons );

// Keep only complete entries (a filter could add a broken one).
$avozova_read_more_icon_labels = array();

foreach ( $avozova_read_more_icons as $avozova_icon_key => $avozova_icon_item ) {
    if ( ! is_array( $avozova_icon_item ) || empty( $avozova_icon_item['label'] ) || empty( $avozova_icon_item['icon'] ) ) {
        unset( $avozova_read_more_icons[ $avozova_icon_key ] );
        continue;
    }

    $avozova_read_more_icon_labels[ $avozova_icon_key ] = (string) $avozova_icon_item['label'];
}

return array(

    /* ---------------------------------------------------------
     * RADIO CARDS (label + icon)
     * --------------------------------------------------------- */

    // Same cards and order as General > Sidebar (shared helper in inc/dynamic-css/sidebar/common.php).
    'sidebar_layout' => avozova_sidebar_layout_choices( 'no' ),

    'blog_layout' => array(
        'grid'  => array(
            'label' => __( 'Grid Layout', 'avozova' ),
            'icon'  => '<svg width="36" height="26" viewBox="0 0 36 26" fill="none"><rect x="1" y="1" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="19" y="1" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="1" y="14" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="19" y="14" width="16" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/></svg>',
        ),
        'list'  => array(
            'label' => __( 'List Layout', 'avozova' ),
            'icon'  => '<svg width="36" height="26" viewBox="0 0 36 26" fill="none"><rect x="1" y="2" width="11" height="22" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="15" y="4" width="20" height="4" rx="1" fill="currentColor" fill-opacity="0.5"/><rect x="15" y="11" width="17" height="3" rx="1" fill="currentColor" fill-opacity="0.3"/><rect x="15" y="17" width="12" height="3" rx="1" fill="currentColor" fill-opacity="0.3"/></svg>',
        ),
        'cards' => array(
            'label' => __( 'Card Layout', 'avozova' ),
            'icon'  => '<svg width="36" height="26" viewBox="0 0 36 26" fill="none"><rect x="1" y="1" width="34" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/><rect x="1" y="14" width="34" height="11" rx="1.5" fill="currentColor" fill-opacity="0.3"/></svg>',
        ),
    ),

    /* ---------------------------------------------------------
     * DESIGN COLORS (key => label, in the order shown in the Design tab)
     * Setting / control ID is built as: avozova_blog_design_color_{key}
     * Default values live in blog-archive-defaults.php.
     *
     * Only the basic card colors are here. Divider, Read More button colors, hover and
     * badge colors are registered by the Pro plugin (priorities 105-113).
     * --------------------------------------------------------- */

    'design_colors' => array(
        'background' => __( 'Background Color', 'avozova' ),
        'border'     => __( 'Border Color', 'avozova' ),
        'heading'    => __( 'Heading Color', 'avozova' ),
        'text'       => __( 'Text Color', 'avozova' ),
        'link'       => __( 'Link Color', 'avozova' ),
    ),

    /* ---------------------------------------------------------
     * READ MORE BUTTON ICONS (printed on the front end)
     *
     * Saved key => array( 'label', 'icon' ). Built at the top of this file;
     * the SVG itself lives only in the icon library.
     * The size comes from buttons.css (1em).
     * --------------------------------------------------------- */

    'read_more_icons' => $avozova_read_more_icons,

    /* ---------------------------------------------------------
     * DRAWER FIELDS (fields that live inside the gear drawers)
     *
     * Structure: element key => field key => label, control, choices.
     * Setting / control ID is built as: avozova_blog_{element}_{field}
     * Default values live in blog-archive-defaults.php.
     *
     * control: radio_2 | radio_3 | radio | select | text
     * A text field has no choices; max_length is optional.
     * --------------------------------------------------------- */

    'drawer_fields' => array(

        'featured_image' => array(
            'ratio_type' => array(
                'label'   => __( 'Image Ratio', 'avozova' ),
                'control' => 'select',
                'choices' => array(
                    'original' => __( 'Original', 'avozova' ),
                    '1-1'      => __( 'Square (1:1)', 'avozova' ),
                    '4-3'      => __( 'Standard (4:3)', 'avozova' ),
                    '3-2'      => __( 'Classic (3:2)', 'avozova' ),
                    '16-9'     => __( 'Wide (16:9)', 'avozova' ),
                ),
            ),
            'fit' => array(
                'label'   => __( 'Image Fit', 'avozova' ),
                'control' => 'radio_2',
                'choices' => array(
                    'cover'   => __( 'Cover', 'avozova' ),
                    'contain' => __( 'Contain', 'avozova' ),
                ),
            ),
            'hover' => array(
                'label'   => __( 'Hover Effect', 'avozova' ),
                'control' => 'radio_3',
                'choices' => array(
                    'none'     => __( 'None', 'avozova' ),
                    'zoom-in'  => __( 'Zoom In', 'avozova' ),
                    'zoom-out' => __( 'Zoom Out', 'avozova' ),
                ),
            ),
            'overlay' => array(
                'label'   => __( 'Hover Overlay', 'avozova' ),
                'control' => 'radio_3',
                'choices' => array(
                    'none'   => __( 'None', 'avozova' ),
                    'dark'   => __( 'Dark', 'avozova' ),
                    'accent' => __( 'Accent', 'avozova' ),
                ),
            ),
            'image_size' => array(
                'label'   => __( 'Image Size', 'avozova' ),
                'control' => 'select',
                'choices' => array(
                    'full'      => __( 'Full Size', 'avozova' ),
                    'thumbnail' => __( 'Thumbnail', 'avozova' ),
                    'medium'    => __( 'Medium', 'avozova' ),
                    'large'     => __( 'Large', 'avozova' ),
                ),
            ),
            'placeholder' => array(
                'label'   => __( 'No Image Placeholder', 'avozova' ),
                'control' => 'radio_2',
                'choices' => array(
                    'hide' => __( 'Hide', 'avozova' ),
                    'show' => __( 'Show', 'avozova' ),
                ),
            ),
        ),

        'categories' => array(
            'style' => array(
                'label'   => __( 'Style', 'avozova' ),
                'control' => 'radio_3',
                'choices' => array(
                    'default'   => __( 'Default', 'avozova' ),
                    'badge'     => __( 'Badge', 'avozova' ),
                    'underline' => __( 'Underline', 'avozova' ),
                ),
            ),
        ),

        'post_meta' => array(
            'divider' => array(
                'label'   => __( 'Divider Type', 'avozova' ),
                'control' => 'radio',
                'choices' => array(
                    '/'    => '/',
                    '-'    => '-',
                    '|'    => '|',
                    '.'    => '.',
                    'none' => __( 'None', 'avozova' ),
                ),
            ),
        ),

        'excerpt' => array(
            'type' => array(
                'label'   => __( 'Post Content', 'avozova' ),
                'control' => 'radio_2',
                'choices' => array(
                    'full'    => __( 'Full Content', 'avozova' ),
                    'excerpt' => __( 'Excerpt', 'avozova' ),
                ),
            ),
        ),

        'tags' => array(
            'style' => array(
                'label'   => __( 'Style', 'avozova' ),
                'control' => 'radio_2',
                'choices' => array(
                    'default' => __( 'Default', 'avozova' ),
                    'badge'   => __( 'Badge', 'avozova' ),
                ),
            ),
        ),

        'read_more' => array(
            'type' => array(
                'label'   => __( 'Button Type', 'avozova' ),
                'control' => 'radio_3',
                'choices' => array(
                    'text'      => __( 'Text', 'avozova' ),
                    'icon'      => __( 'Icon', 'avozova' ),
                    'text_icon' => __( 'Text + Icon', 'avozova' ),
                ),
            ),
            'text' => array(
                'label'      => __( 'Button Text', 'avozova' ),
                'control'    => 'text',
                'max_length' => 40,
            ),
            'icon' => array(
                'label'   => __( 'Icon', 'avozova' ),
                'control' => 'select',
                // Built from the Read More icons list at the top of this file.
                'choices' => $avozova_read_more_icon_labels,
            ),
            'icon_position' => array(
                'label'   => __( 'Icon Position', 'avozova' ),
                'control' => 'radio_2',
                'choices' => array(
                    'before' => __( 'Before Text', 'avozova' ),
                    'after'  => __( 'After Text', 'avozova' ),
                ),
            ),
            'box' => array(
                'label'   => __( 'Button Box', 'avozova' ),
                'control' => 'radio_2',
                'choices' => array(
                    'show' => __( 'Show', 'avozova' ),
                    'hide' => __( 'Hide', 'avozova' ),
                ),
            ),
        ),

        'meta_date' => array(
            'type' => array(
                'label'   => __( 'Type', 'avozova' ),
                'control' => 'radio_2',
                'choices' => array(
                    'published'    => __( 'Published', 'avozova' ),
                    'last_updated' => __( 'Last Updated', 'avozova' ),
                ),
            ),
            'format' => array(
                'label'   => __( 'Format', 'avozova' ),
                'control' => 'select',
                'choices' => array(
                    'default' => __( 'Default', 'avozova' ),
                    'F j, Y'  => date_i18n( 'F j, Y', $avozova_date_sample, true ),
                    'Y-m-d'   => date_i18n( 'Y-m-d', $avozova_date_sample, true ),
                    'd/m/Y'   => date_i18n( 'd/m/Y', $avozova_date_sample, true ),
                ),
            ),
        ),
    ),
);