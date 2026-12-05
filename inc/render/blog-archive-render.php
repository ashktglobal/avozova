<?php
/**
 * Avozova - Blog / Archive Post Card Renderer
 *
 * File: inc/render/blog-archive-render.php
 *
 * Prints the post card elements and the meta items in the order, visibility
 * and gear-drawer options chosen in Customizer -> Post Types -> Blog / Archive.
 *
 * Settings used:
 *   avozova_blog_elements_order      (CSV of element keys)
 *   avozova_blog_meta_order          (CSV of meta keys)
 *   avozova_blog_{key}_toggle        (eye icon: show / hide)
 *   avozova_blog_{element}_{field}   (gear drawer fields)
 *   avozova_blog_layout_style        (grid | list | cards)
 *
 * Defaults : inc/customizer/post-types/blog-archive/blog-archive-defaults.php
 * Choices  : inc/customizer/post-types/blog-archive/blog-archive-choices.php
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
 * One meta item (author, date, ...). Returns '' when there is nothing to show.
 */
if ( ! function_exists( 'avozova_blog_archive_meta_item_html' ) ) {
    function avozova_blog_archive_meta_item_html( $key ) {
        switch ( $key ) {

            case 'meta_author':
                return '<span class="avozova-meta-author">' . esc_html( get_the_author() ) . '</span>';

            case 'meta_date':
                $format = avozova_blog_archive_get_field( 'meta_date', 'format' );
                $format = ( 'default' === $format ) ? '' : $format;
                $type   = avozova_blog_archive_get_field( 'meta_date', 'type' );
                $date   = ( 'last_updated' === $type ) ? get_the_modified_date( $format ) : get_the_date( $format );

                return '<span class="avozova-meta-date">' . esc_html( $date ) . '</span>';

            case 'meta_comments':
                $comments_count = (int) get_comments_number();

                return '<span class="avozova-meta-comments"><a href="' . esc_url( get_comments_link() ) . '">'
                    . esc_html(
                        sprintf(
                            /* translators: %s: number of comments. */
                            _n( '%s Comment', '%s Comments', $comments_count, 'avozova' ),
                            number_format_i18n( $comments_count )
                        )
                    ) . '</a></span>';

            case 'meta_categories':
                $list = get_the_category_list( ', ' );
                return $list ? '<span class="avozova-meta-categories">' . wp_kses_post( $list ) . '</span>' : '';

            case 'meta_tags':
                $list = get_the_tag_list( '', ', ' );
                return $list ? '<span class="avozova-meta-tags">' . wp_kses_post( $list ) . '</span>' : '';
        }

        return '';
    }
}

/**
 * The whole meta line, in saved order, with the chosen divider.
 */
if ( ! function_exists( 'avozova_blog_archive_meta_html' ) ) {
    function avozova_blog_archive_meta_html() {
        $items = array();

        foreach ( avozova_blog_archive_get_order( 'avozova_blog_meta_order', avozova_blog_archive_meta_keys() ) as $key ) {
            if ( ! avozova_blog_archive_is_on( $key ) ) {
                continue;
            }

            $html = avozova_blog_archive_meta_item_html( $key );

            if ( '' !== $html ) {
                $items[] = $html;
            }
        }

        if ( empty( $items ) ) {
            return '';
        }

        $divider = avozova_blog_archive_get_field( 'post_meta', 'divider' );

        if ( 'none' === $divider || '' === $divider ) {
            $glue = ' ';
        } else {
            $glue = '<span class="avozova-meta-separator">' . esc_html( $divider ) . '</span>';
        }

        return '<div class="avozova-post-meta-simple">' . implode( $glue, $items ) . '</div>';
    }
}

/**
 * The Read More button: text, icon, or text + icon, with the icon before or
 * after the text (gear drawer of Read More).
 *
 * In "Icon" mode the text is not shown but is kept as the aria-label, so
 * screen readers still read the button.
 */
if ( ! function_exists( 'avozova_blog_archive_read_more_html' ) ) {
    function avozova_blog_archive_read_more_html() {
        $choices  = avozova_blog_archive_get_choices();
        $defaults = avozova_blog_archive_get_defaults();

        $type     = avozova_blog_archive_get_field( 'read_more', 'type' );
        $icon_key = avozova_blog_archive_get_field( 'read_more', 'icon' );
        $position = avozova_blog_archive_get_field( 'read_more', 'icon_position' );
        $text     = trim( avozova_blog_archive_get_field( 'read_more', 'text' ) );

        if ( '' === $text ) {
            $text = isset( $defaults['avozova_blog_read_more_text'] ) ? (string) $defaults['avozova_blog_read_more_text'] : '';
        }

        $icon_svg  = isset( $choices['read_more_icons'][ $icon_key ] ) ? $choices['read_more_icons'][ $icon_key ] : '';
        $show_text = ( 'icon' !== $type );
        $show_icon = ( 'text' !== $type && '' !== $icon_svg );

        // Icon mode without a usable icon: show the text, never an empty button.
        if ( ! $show_text && ! $show_icon ) {
            $show_text = true;
        }

        $parts = array();

        if ( $show_text ) {
            $parts[] = '<span class="avozova-read-more-text">' . esc_html( $text ) . '</span>';
        }

        if ( $show_icon ) {
            $icon_html = '<span class="avozova-read-more-icon" aria-hidden="true">' . $icon_svg . '</span>';

            if ( 'before' === $position ) {
                array_unshift( $parts, $icon_html );
            } else {
                $parts[] = $icon_html;
            }
        }

        $class = 'avozova-read-more-btn';

        if ( ! $show_text ) {
            $class .= ' avozova-read-more-icon-only';
        }

        // Button Box = Hide: no background, border or padding (bare text / icon).
        if ( 'hide' === avozova_blog_archive_get_field( 'read_more', 'box' ) ) {
            $class .= ' avozova-read-more-no-box';
        }

        $aria = $show_text ? '' : ' aria-label="' . esc_attr( $text ) . '"';

        return '<div class="avozova-card-actions"><a href="' . esc_url( get_permalink() )
            . '" class="' . esc_attr( $class ) . '"' . $aria . '>'
            . implode( '', $parts ) . '</a></div>';
    }
}

/**
 * One post element. Returns '' when there is nothing to show.
 */
if ( ! function_exists( 'avozova_blog_archive_element_html' ) ) {
    function avozova_blog_archive_element_html( $key ) {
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
                        return '';
                    }

                    return '<a class="' . esc_attr( $class . ' avozova-image-placeholder' ) . '" href="' . esc_url( get_permalink() )
                        . '" aria-hidden="true" tabindex="-1">'
                        . '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
                        . ' stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
                        . '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg></a>';
                }

                $size = avozova_blog_archive_get_field( 'featured_image', 'image_size' );
                $size = ( '' === $size ) ? 'large' : $size;

                return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( get_permalink() ) . '">'
                    . get_the_post_thumbnail( null, $size ) . '</a>';

            case 'categories':
                $list = get_the_category_list( ', ' );
                $cls  = 'avozova-post-categories' . avozova_blog_archive_style_class( avozova_blog_archive_get_field( 'categories', 'style' ) );

                return $list ? '<div class="' . esc_attr( $cls ) . '">' . wp_kses_post( $list ) . '</div>' : '';

            case 'title':
                return '<h2 class="avozova-post-title"><a href="' . esc_url( get_permalink() ) . '">'
                    . esc_html( get_the_title() ) . '</a></h2>';

            case 'post_meta':
                return avozova_blog_archive_meta_html();

            case 'excerpt':
                if ( 'full' === avozova_blog_archive_get_field( 'excerpt', 'type' ) ) {
                    $content = apply_filters( 'the_content', get_the_content() );
                    $content = str_replace( ']]>', ']]&gt;', $content );

                    return '<div class="avozova-post-excerpt">' . $content . '</div>';
                }

                // Same output as the_excerpt(): runs the 'the_excerpt' filter (wraps the text in <p>).
                return '<div class="avozova-post-excerpt">' . apply_filters( 'the_excerpt', get_the_excerpt() ) . '</div>';

            case 'tags':
                $list = get_the_tag_list( '', ', ' );
                $cls  = 'avozova-post-tags' . avozova_blog_archive_style_class( avozova_blog_archive_get_field( 'tags', 'style' ) );

                return $list ? '<div class="' . esc_attr( $cls ) . '">' . wp_kses_post( $list ) . '</div>' : '';

            case 'read_more':
                return avozova_blog_archive_read_more_html();
        }

        return '';
    }
}

/**
 * Print the inside of one post card.
 *
 * The featured image stays outside the content box (as before);
 * every run of other elements is wrapped in .avozova-post-content.
 */
if ( ! function_exists( 'avozova_blog_archive_render_post' ) ) {
    function avozova_blog_archive_render_post() {
        $in_content = false;

        foreach ( avozova_blog_archive_get_order( 'avozova_blog_elements_order', avozova_blog_archive_element_keys() ) as $key ) {
            if ( ! avozova_blog_archive_is_on( $key ) ) {
                continue;
            }

            $html = avozova_blog_archive_element_html( $key );

            if ( '' === $html ) {
                continue;
            }

            if ( 'featured_image' === $key ) {
                if ( $in_content ) {
                    echo '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    $in_content = false;
                }
                echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped when built.
                continue;
            }

            if ( ! $in_content ) {
                echo '<div class="avozova-post-content">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                $in_content = true;
            }

            echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped when built.
        }

        if ( $in_content ) {
            echo '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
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