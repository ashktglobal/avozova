<?php
/**
 * File: inc/render/blog-archive-render.php
 *
 * Avozova - Blog / Archive Post Card Renderer
 *
 * Decides what the post card shows: the elements and meta items in the order, visibility
 * and gear-drawer options chosen in Customizer -> Post Types -> Blog / Archive.
 * It builds plain data and hands it to the markup file
 * template-parts/post-types/post-card.php (HTML only, no decisions).
 *
 * Settings used:
 *   avozova_blog_posts_enable        (Blog Posts on the main page: on / off)
 *   avozova_blog_elements_order      (CSV of element keys)
 *   avozova_blog_meta_order          (CSV of meta keys)
 *   avozova_blog_{key}_toggle        (eye icon: show / hide)
 *   avozova_blog_{element}_{field}   (gear drawer fields)
 *   avozova_blog_layout_style        (grid | list | cards)
 *
 * Defaults : inc/customizer/post-types/blog-archive/blog-archive-defaults.php
 * Choices  : inc/customizer/post-types/blog-archive/blog-archive-choices.php
 * Markup   : template-parts/post-types/post-card.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Defaults (loaded once per request).
 */
if ( ! function_exists( 'avozova_blog_archive_get_defaults' ) ) {
    function avozova_blog_archive_get_defaults() {
        static $defaults = null;

        if ( null === $defaults ) {
            $defaults = require get_theme_file_path( 'inc/customizer/post-types/blog-archive/blog-archive-defaults.php' );

            if ( ! is_array( $defaults ) ) {
                $defaults = array();
            }
        }

        return $defaults;
    }
}

/**
 * Choices (loaded once per request).
 */
if ( ! function_exists( 'avozova_blog_archive_get_choices' ) ) {
    function avozova_blog_archive_get_choices() {
        static $choices = null;

        if ( null === $choices ) {
            $choices = require get_theme_file_path( 'inc/customizer/post-types/blog-archive/blog-archive-choices.php' );

            if ( ! is_array( $choices ) ) {
                $choices = array();
            }
        }

        return $choices;
    }
}

/**
 * Valid element keys (same keys as the Customizer file).
 */
if ( ! function_exists( 'avozova_blog_archive_element_keys' ) ) {
    function avozova_blog_archive_element_keys() {
        return array( 'featured_image', 'categories', 'title', 'post_meta', 'excerpt', 'tags', 'read_more' );
    }
}

if ( ! function_exists( 'avozova_blog_archive_meta_keys' ) ) {
    function avozova_blog_archive_meta_keys() {
        return array( 'meta_comments', 'meta_categories', 'meta_author', 'meta_date', 'meta_tags' );
    }
}

/**
 * Is an element / meta item switched on? (eye icon)
 */
if ( ! function_exists( 'avozova_blog_archive_is_on' ) ) {
    function avozova_blog_archive_is_on( $key ) {
        $id       = 'avozova_blog_' . $key . '_toggle';
        $defaults = avozova_blog_archive_get_defaults();
        $default  = isset( $defaults[ $id ] ) ? $defaults[ $id ] : true;

        return wp_validate_boolean( get_theme_mod( $id, $default ) );
    }
}

/**
 * Value of a gear drawer field. Falls back to the default when the saved
 * value is not one of the allowed choices. A text field has no choices, so
 * its saved value is returned as it is (it was cleaned when it was saved).
 */
if ( ! function_exists( 'avozova_blog_archive_get_field' ) ) {
    function avozova_blog_archive_get_field( $element, $field ) {
        $id       = 'avozova_blog_' . $element . '_' . $field;
        $defaults = avozova_blog_archive_get_defaults();
        $choices  = avozova_blog_archive_get_choices();
        $default  = isset( $defaults[ $id ] ) ? (string) $defaults[ $id ] : '';
        $value    = (string) get_theme_mod( $id, $default );

        if ( isset( $choices['drawer_fields'][ $element ][ $field ]['choices'] ) ) {
            $valid = array_map( 'strval', array_keys( $choices['drawer_fields'][ $element ][ $field ]['choices'] ) );

            if ( ! in_array( $value, $valid, true ) ) {
                $value = $default;
            }
        }

        return $value;
    }
}

/**
 * CSS class for the style variants (badge, underline, ...). 'default' adds nothing.
 */
if ( ! function_exists( 'avozova_blog_archive_style_class' ) ) {
    function avozova_blog_archive_style_class( $value ) {
        if ( '' === $value || 'default' === $value ) {
            return '';
        }

        return ' avozova-style-' . sanitize_html_class( $value );
    }
}

/**
 * Blog layout class for .avozova-post-grid (avozova-layout-grid | -list | -cards).
 */
if ( ! function_exists( 'avozova_blog_archive_layout_class' ) ) {
    function avozova_blog_archive_layout_class() {
        $defaults = avozova_blog_archive_get_defaults();
        $choices  = avozova_blog_archive_get_choices();
        $default  = isset( $defaults['avozova_blog_layout_style'] ) ? $defaults['avozova_blog_layout_style'] : 'grid';
        $value    = get_theme_mod( 'avozova_blog_layout_style', $default );

        if ( ! isset( $choices['blog_layout'][ $value ] ) ) {
            $value = isset( $choices['blog_layout'][ $default ] ) ? $default : 'grid';
        }

        return 'avozova-layout-' . sanitize_html_class( $value );
    }
}

/**
 * Sidebar Layout class for .avozova-main-layout.
 * Empty for 'default', so General > Sidebar stays in charge. The logic lives in
 * inc/dynamic-css/sidebar/common.php (shared by every page type).
 */
if ( ! function_exists( 'avozova_blog_archive_wrapper_classes' ) ) {
    function avozova_blog_archive_wrapper_classes() {
        return function_exists( 'avozova_sidebar_layout_class' ) ? avozova_sidebar_layout_class( 'blog' ) : '';
    }
}

/**
 * Saved order for a sortable list.
 * Unknown keys are dropped; keys missing from the saved order are
 * added at the end, so a new element never disappears.
 */
if ( ! function_exists( 'avozova_blog_archive_get_order' ) ) {
    function avozova_blog_archive_get_order( $setting_id, $valid_keys ) {
        $defaults = avozova_blog_archive_get_defaults();
        $default  = isset( $defaults[ $setting_id ] ) ? $defaults[ $setting_id ] : '';
        $raw      = get_theme_mod( $setting_id, $default );

        if ( is_string( $raw ) ) {
            $decoded = json_decode( $raw, true );
            $raw     = is_array( $decoded ) ? $decoded : explode( ',', $raw );
        }

        if ( ! is_array( $raw ) ) {
            $raw = array();
        }

        $order = array();

        foreach ( $raw as $key ) {
            $key = trim( (string) $key );

            if ( in_array( $key, $valid_keys, true ) && ! in_array( $key, $order, true ) ) {
                $order[] = $key;
            }
        }

        foreach ( $valid_keys as $key ) {
            if ( ! in_array( $key, $order, true ) ) {
                $order[] = $key;
            }
        }

        return $order;
    }
}

/**
 * Data of one meta item (author, date, ...). Returns an empty array when there is nothing to show.
 * The HTML for it is in template-parts/post-types/post-card.php.
 */
if ( ! function_exists( 'avozova_blog_archive_meta_item_data' ) ) {
    function avozova_blog_archive_meta_item_data( $key ) {
        switch ( $key ) {

            case 'meta_author':
                return array(
                    'type' => 'author',
                    'text' => get_the_author(),
                );

            case 'meta_date':
                $format = avozova_blog_archive_get_field( 'meta_date', 'format' );
                $format = ( 'default' === $format ) ? '' : $format;
                $type   = avozova_blog_archive_get_field( 'meta_date', 'type' );

                return array(
                    'type' => 'date',
                    'text' => ( 'last_updated' === $type ) ? get_the_modified_date( $format ) : get_the_date( $format ),
                );

            case 'meta_comments':
                $comments_count = (int) get_comments_number();

                return array(
                    'type' => 'comments',
                    'url'  => get_comments_link(),
                    'text' => sprintf(
                        /* translators: %s: number of comments. */
                        _n( '%s Comment', '%s Comments', $comments_count, 'avozova' ),
                        number_format_i18n( $comments_count )
                    ),
                );

            case 'meta_categories':
                $list = get_the_category_list( ', ' );

                return $list ? array(
                    'type' => 'categories',
                    'list' => $list,
                ) : array();

            case 'meta_tags':
                $list = get_the_tag_list( '', ', ' );

                return $list ? array(
                    'type' => 'tags',
                    'list' => $list,
                ) : array();
        }

        return array();
    }
}

/**
 * Data of the whole meta line: the items in saved order and the chosen divider
 * ('' = no divider). Returns an empty array when no item has anything to show.
 */
if ( ! function_exists( 'avozova_blog_archive_meta_data' ) ) {
    function avozova_blog_archive_meta_data() {
        $items = array();

        foreach ( avozova_blog_archive_get_order( 'avozova_blog_meta_order', avozova_blog_archive_meta_keys() ) as $key ) {
            if ( ! avozova_blog_archive_is_on( $key ) ) {
                continue;
            }

            $item = avozova_blog_archive_meta_item_data( $key );

            if ( ! empty( $item ) ) {
                $items[] = $item;
            }
        }

        if ( empty( $items ) ) {
            return array();
        }

        $divider = avozova_blog_archive_get_field( 'post_meta', 'divider' );

        return array(
            'items'   => $items,
            'divider' => ( 'none' === $divider ) ? '' : $divider,
        );
    }
}

/**
 * Data of the Read More button: text, icon, or text + icon, with the icon before or
 * after the text (gear drawer of Read More).
 *
 * In "Icon" mode the text is not shown but is kept as the aria-label, so
 * screen readers still read the button.
 */
if ( ! function_exists( 'avozova_blog_archive_read_more_data' ) ) {
    function avozova_blog_archive_read_more_data() {
        $choices  = avozova_blog_archive_get_choices();
        $defaults = avozova_blog_archive_get_defaults();

        $type     = avozova_blog_archive_get_field( 'read_more', 'type' );
        $icon_key = avozova_blog_archive_get_field( 'read_more', 'icon' );
        $position = avozova_blog_archive_get_field( 'read_more', 'icon_position' );
        $text     = trim( avozova_blog_archive_get_field( 'read_more', 'text' ) );

        if ( '' === $text ) {
            $text = isset( $defaults['avozova_blog_read_more_text'] ) ? (string) $defaults['avozova_blog_read_more_text'] : '';
        }

        // The choices file only names the icon; the SVG comes from the icon library
        // (inc/shared/avozova-icons.php), the single source of every icon.
        $icon_name = isset( $choices['read_more_icons'][ $icon_key ] ) ? (string) $choices['read_more_icons'][ $icon_key ] : '';
        $icon_svg  = ( '' !== $icon_name && function_exists( 'avozova_get_icon' ) ) ? avozova_get_icon( $icon_name ) : '';
        $show_text = ( 'icon' !== $type );
        $show_icon = ( 'text' !== $type && '' !== $icon_svg );

        // Icon mode without a usable icon: show the text, never an empty button.
        if ( ! $show_text && ! $show_icon ) {
            $show_text = true;
        }

        $class = 'avozova-read-more-btn';

        if ( ! $show_text ) {
            $class .= ' avozova-read-more-icon-only';
        }

        // Button Box = Hide: no background, border or padding (bare text / icon).
        if ( 'hide' === avozova_blog_archive_get_field( 'read_more', 'box' ) ) {
            $class .= ' avozova-read-more-no-box';
        }

        return array(
            'url'           => get_permalink(),
            'class'         => $class,
            'text'          => $text,
            'show_text'     => $show_text,
            'icon'          => $icon_svg,
            'show_icon'     => $show_icon,
            'icon_position' => $position,
        );
    }
}

/**
 * Data of one post element. Returns an empty array when there is nothing to show.
 * The HTML for it is in template-parts/post-types/post-card.php.
 */
if ( ! function_exists( 'avozova_blog_archive_element_data' ) ) {
    function avozova_blog_archive_element_data( $key ) {
        switch ( $key ) {

            case 'featured_image':
                $hover       = avozova_blog_archive_get_field( 'featured_image', 'hover' );
                $overlay     = avozova_blog_archive_get_field( 'featured_image', 'overlay' );
                $placeholder = avozova_blog_archive_get_field( 'featured_image', 'placeholder' );
                $class       = 'avozova-post-image';

                if ( 'zoom-in' === $hover || 'zoom-out' === $hover ) {
                    $class .= ' avozova-hover-' . $hover;
                }

                if ( 'dark' === $overlay || 'accent' === $overlay ) {
                    $class .= ' avozova-overlay-' . $overlay;
                }

                // Post without a featured image.
                if ( ! has_post_thumbnail() ) {
                    if ( 'show' !== $placeholder ) {
                        return array();
                    }

                    return array(
                        'class'       => $class . ' avozova-image-placeholder',
                        'url'         => get_permalink(),
                        'placeholder' => true,
                        'image'       => '',
                    );
                }

                $size = avozova_blog_archive_get_field( 'featured_image', 'image_size' );
                $size = ( '' === $size ) ? 'large' : $size;

                return array(
                    'class'       => $class,
                    'url'         => get_permalink(),
                    'placeholder' => false,
                    'image'       => get_the_post_thumbnail( null, $size ),
                );

            case 'categories':
                $list = get_the_category_list( ', ' );

                return $list ? array(
                    'class' => 'avozova-post-categories' . avozova_blog_archive_style_class( avozova_blog_archive_get_field( 'categories', 'style' ) ),
                    'list'  => $list,
                ) : array();

            case 'title':
                return array(
                    'url'   => get_permalink(),
                    'title' => get_the_title(),
                );

            case 'post_meta':
                return avozova_blog_archive_meta_data();

            case 'excerpt':
                if ( 'full' === avozova_blog_archive_get_field( 'excerpt', 'type' ) ) {
                    $content = apply_filters( 'the_content', get_the_content() );
                    $content = str_replace( ']]>', ']]&gt;', $content );

                    return array( 'html' => $content );
                }

                // Same output as the_excerpt(): runs the 'the_excerpt' filter (wraps the text in <p>).
                return array( 'html' => apply_filters( 'the_excerpt', get_the_excerpt() ) );

            case 'tags':
                $list = get_the_tag_list( '', ', ' );

                return $list ? array(
                    'class' => 'avozova-post-tags' . avozova_blog_archive_style_class( avozova_blog_archive_get_field( 'tags', 'style' ) ),
                    'list'  => $list,
                ) : array();

            case 'read_more':
                return avozova_blog_archive_read_more_data();
        }

        return array();
    }
}

/**
 * Print the inside of one post card.
 *
 * The featured image stays outside the content box (as before); every run of other
 * elements becomes one 'content' section, which the markup file wraps in
 * .avozova-post-content. This function only decides; the HTML is in
 * template-parts/post-types/post-card.php.
 */
if ( ! function_exists( 'avozova_blog_archive_render_post' ) ) {
    function avozova_blog_archive_render_post() {
        $sections = array();
        $blocks   = array();

        foreach ( avozova_blog_archive_get_order( 'avozova_blog_elements_order', avozova_blog_archive_element_keys() ) as $key ) {
            if ( ! avozova_blog_archive_is_on( $key ) ) {
                continue;
            }

            $data = avozova_blog_archive_element_data( $key );

            if ( empty( $data ) ) {
                continue;
            }

            if ( 'featured_image' === $key ) {
                if ( ! empty( $blocks ) ) {
                    $sections[] = array(
                        'type'   => 'content',
                        'blocks' => $blocks,
                    );
                    $blocks     = array();
                }

                $sections[] = array(
                    'type' => 'image',
                    'data' => $data,
                );
                continue;
            }

            $blocks[] = array(
                'key'  => $key,
                'data' => $data,
            );
        }

        if ( ! empty( $blocks ) ) {
            $sections[] = array(
                'type'   => 'content',
                'blocks' => $blocks,
            );
        }

        get_template_part( 'template-parts/post-types/post-card', null, array( 'sections' => $sections ) );
    }
}

/**
 * Should the blog page print the sidebar? Blog exception first, then General > Sidebar.
 */
if ( ! function_exists( 'avozova_blog_archive_has_sidebar' ) ) {
    function avozova_blog_archive_has_sidebar() {
        return function_exists( 'avozova_has_sidebar' ) ? avozova_has_sidebar( 'blog' ) : true;
    }
}

/**
 * Is the Blog Posts area of the main page switched on? (Customizer > Blog / Archive >
 * Enable Blog Posts)
 *
 * Same convention as avozova_is_top_sidebar_enabled(): reads a real bool (and old
 * '1' / '0' strings) through the shared avozova_sanitize_toggle(). It only says what
 * the setting is; the template decides that it applies to the main page (is_home()) only.
 *
 * @return bool
 */
if ( ! function_exists( 'avozova_is_blog_posts_enabled' ) ) {
    function avozova_is_blog_posts_enabled() {
        $defaults = avozova_blog_archive_get_defaults();
        $default  = isset( $defaults['avozova_blog_posts_enable'] ) ? $defaults['avozova_blog_posts_enable'] : true;
        $value    = get_theme_mod( 'avozova_blog_posts_enable', $default );

        return function_exists( 'avozova_sanitize_toggle' ) ? avozova_sanitize_toggle( $value ) : wp_validate_boolean( $value );
    }
}

/**
 * Post Per Page: changes the main query of the blog home and the post archives
 * (category, tag, author, date). Must be loaded early (before the main query
 * runs), so this file is loaded from functions.php.
 */
if ( ! function_exists( 'avozova_blog_archive_posts_per_page' ) ) {
    function avozova_blog_archive_posts_per_page( $query ) {

        if ( is_admin() || ! $query->is_main_query() ) {
            return;
        }

        if ( ! ( $query->is_home() || $query->is_archive() ) ) {
            return;
        }

        // Only normal posts (skips WooCommerce and other custom post types).
        $post_type = $query->get( 'post_type' );

        if ( ! empty( $post_type ) && 'post' !== $post_type ) {
            return;
        }

        $defaults = avozova_blog_archive_get_defaults();
        $default  = isset( $defaults['avozova_blog_posts_per_page'] ) ? $defaults['avozova_blog_posts_per_page'] : 10;
        $number   = absint( get_theme_mod( 'avozova_blog_posts_per_page', $default ) );

        if ( $number > 0 ) {
            $query->set( 'posts_per_page', $number );
        }
    }
}
add_action( 'pre_get_posts', 'avozova_blog_archive_posts_per_page' );

/**
 * Blog Posts switched off: the paged URLs of the main page (/page/2/ ...) have
 * nothing of their own to show, so they go back to page 1 of the main page.
 *
 * 302 (temporary), not 301: the switch can be turned on again at any time, and
 * browsers remember a 301, so they would keep sending /page/2/ to page 1.
 */
if ( ! function_exists( 'avozova_blog_posts_disabled_redirect' ) ) {
    function avozova_blog_posts_disabled_redirect() {

        if ( ! is_home() || ! is_paged() || avozova_is_blog_posts_enabled() ) {
            return;
        }

        wp_safe_redirect( get_pagenum_link( 1 ), 302 );
        exit;
    }
}
add_action( 'template_redirect', 'avozova_blog_posts_disabled_redirect' );

/**
 * Search page: Results Layout class for .avozova-post-grid (avozova-layout-grid | avozova-layout-list).
 * The cards themselves are the same Blog / Archive cards, so the layout CSS is shared.
 */
if ( ! function_exists( 'avozova_search_page_layout_class' ) ) {
    function avozova_search_page_layout_class() {
        $value = get_theme_mod( 'avozova_search_page_results_layout', 'grid' );

        if ( ! in_array( $value, array( 'grid', 'list' ), true ) ) {
            $value = 'grid';
        }

        return 'avozova-layout-' . $value;
    }
}

/**
 * Search page: Post Per Page for the search results query.
 */
if ( ! function_exists( 'avozova_search_page_posts_per_page' ) ) {
    function avozova_search_page_posts_per_page( $query ) {

        if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
            return;
        }

        $number = absint( get_theme_mod( 'avozova_search_page_posts_per_page', 10 ) );

        if ( $number > 0 ) {
            $query->set( 'posts_per_page', $number );
        }
    }
}
add_action( 'pre_get_posts', 'avozova_search_page_posts_per_page' );