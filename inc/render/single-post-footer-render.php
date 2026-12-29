<?php
/**
 * File: inc/render/single-post-footer-render.php
 *
 * Avozova Theme - Single Post Footer Render
 *
 * Required from functions.php (next to inc/render/single-post-header-render.php).
 *
 * "Post Footer" = the bottom part INSIDE the post card, under the content.
 * Elements (order and on / off come from the Customizer): Social Share, Tags, Author Box, Post Meta.
 * Called from single.php: avozova_single_post_footer_render();
 *
 * Social Share is a Pro plugin feature: it is printed only when the Avozova Theme Pro plugin
 * is active and its template-parts/components/social-share.php exists.
 *
 * Other plugins (for example Avozova Likes) can add their own element with the filter
 * avozova_single_post_footer_elements, see avozova_single_post_footer_plugin_elements() below.
 *
 * Reads (Customizer: Single Post > Post Footer):
 *   avozova_single_post_footer_toggle              whole footer on / off (set in single-post-options.php)
 *   avozova_single_post_footer_elements_order      social_share,tags,author_box,meta
 *   avozova_single_post_footer_{element}_toggle    social_share, tags, author_box, meta
 *   avozova_single_post_footer_share_title         text above the share buttons (used in social-share.php)
 *   avozova_single_post_footer_dividers_toggle     divider between the elements on / off (default on)
 *   avozova_single_post_footer_meta_order          meta_author,meta_date,meta_comments,meta_categories
 *   avozova_single_post_footer_{meta item}_toggle  one switch per meta item
 *   avozova_single_post_footer_{element}_{field}   gear drawer fields:
 *                                                  tags_style          pill | plain          (CSS only)
 *                                                  author_box_avatar_size  small | medium | large
 *                                                  author_box_show_bio     show | hide
 *                                                  meta_divider            / | - | | | . | none
 *                                                  meta_date_type          published | last_updated
 *                                                  meta_date_format        default | F j, Y | Y-m-d | d/m/Y
 *
 * Post Meta is a copy of the Post Header meta with its own settings: it prints the same
 * classes (.avozova-single-meta, .avozova-meta-item, .avozova-meta-sep), so the base look comes
 * from assets/css/single-post.css, and the footer settings do not touch the header.
 *
 * Gear drawer fields (one source for the Customizer file, the dynamic CSS file and this file):
 *   avozova_single_post_footer_drawer_fields()    labels, control types, choices
 *   avozova_single_post_footer_drawer_defaults()  default values
 *   avozova_single_post_footer_get_field()        saved value, checked against the choices
 * Same pattern as the Post Header (single-post-header-render.php).
 *
 * Classes printed (the dynamic CSS file styles these):
 *   .avozova-single-footer, .avozova-single-tags, .avozova-single-author-box,
 *   .avozova-author-avatar, .avozova-author-info, .avozova-author-name, .avozova-author-bio
 *
 * Colours, spacing, border, alignment and tag style: inc/dynamic-css/post-types/single-post-footer-options.php
 * Avatar size and bio change what is printed, so they are used here.
 *
 * @package AVOZOVA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Is Social Share available? True only when the Pro plugin is active and its file exists.
 * The Customizer file uses the same check, so the drag and drop row and the front end agree.
 *
 * @return bool
 */
if ( ! function_exists( 'avozova_single_post_footer_social_share_available' ) ) {
    function avozova_single_post_footer_social_share_available() {

        return defined( 'AVOZOVA_PRO_PATH' )
            && file_exists( trailingslashit( AVOZOVA_PRO_PATH ) . 'template-parts/components/social-share.php' );
    }
}

/**
 * Footer elements added by plugins: element key => label, render.
 *
 * A plugin adds its element with the filter avozova_single_post_footer_elements:
 *
 *     add_filter( 'avozova_single_post_footer_elements', function ( $elements ) {
 *         $elements['likes'] = array(
 *             'label'  => 'Like',          // Row name in the Customizer.
 *             'render' => 'my_like_html',  // Gets the post ID, returns escaped HTML ('' = nothing).
 *         );
 *         return $elements;
 *     } );
 *
 * The element gets its own drag and drop row with an eye toggle, and comes first until
 * the user moves it. The row exists only while the plugin is active.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_post_footer_plugin_elements' ) ) {
    function avozova_single_post_footer_plugin_elements() {

        $elements = array();

        foreach ( (array) apply_filters( 'avozova_single_post_footer_elements', array() ) as $key => $element ) {

            // The theme's own elements cannot be replaced.
            if ( sanitize_key( $key ) !== $key || in_array( $key, array( 'social_share', 'tags', 'author_box', 'meta' ), true ) ) {
                continue;
            }

            if ( ! empty( $element['label'] ) && isset( $element['render'] ) && is_callable( $element['render'] ) ) {
                $elements[ $key ] = $element;
            }
        }

        return $elements;
    }
}

/**
 * Default order of the footer elements (CSV of every key).
 *
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_footer_default_order' ) ) {
    function avozova_single_post_footer_default_order() {

        return implode(
            ',',
            array_merge(
                array_keys( avozova_single_post_footer_plugin_elements() ),
                array( 'social_share', 'tags', 'author_box', 'meta' )
            )
        );
    }
}

/**
 * Gear drawer fields: element key => field key => label, control, choices.
 *
 * Setting / control ID: avozova_single_post_footer_{element}_{field}
 * control: select | radio | radio_2
 * Social Share has no drawer fields (its own settings live in the Pro plugin).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_post_footer_drawer_fields' ) ) {
    function avozova_single_post_footer_drawer_fields() {

        // Sample date used to build the date format labels (6 November 2010).
        $date_sample = gmmktime( 12, 0, 0, 11, 6, 2010 );

        return array(

            'tags'       => array(
                'style' => array(
                    'label'   => __( 'Tag Style', 'avozova' ),
                    'control' => 'radio_2',
                    'choices' => array(
                        'pill'  => __( 'Pill', 'avozova' ),
                        'plain' => __( 'Plain Text', 'avozova' ),
                    ),
                ),
            ),

            'author_box' => array(
                'avatar_size' => array(
                    'label'   => __( 'Avatar Size', 'avozova' ),
                    'control' => 'select',
                    'choices' => array(
                        'small'  => __( 'Small (48px)', 'avozova' ),
                        'medium' => __( 'Medium (64px)', 'avozova' ),
                        'large'  => __( 'Large (96px)', 'avozova' ),
                    ),
                ),
                'show_bio'    => array(
                    'label'   => __( 'Author Bio', 'avozova' ),
                    'control' => 'radio_2',
                    'choices' => array(
                        'show' => __( 'Show', 'avozova' ),
                        'hide' => __( 'Hide', 'avozova' ),
                    ),
                ),
            ),

            'meta'       => array(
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

            'meta_date'  => array(
                'type'   => array(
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
                        'F j, Y'  => date_i18n( 'F j, Y', $date_sample, true ),
                        'Y-m-d'   => date_i18n( 'Y-m-d', $date_sample, true ),
                        'd/m/Y'   => date_i18n( 'd/m/Y', $date_sample, true ),
                    ),
                ),
            ),
        );
    }
}

/**
 * Default value of every gear drawer field (setting ID => default).
 *
 * The defaults match the look the footer had before the drawers existed
 * (pill tags, 64px avatar, bio shown).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_post_footer_drawer_defaults' ) ) {
    function avozova_single_post_footer_drawer_defaults() {

        return array(
            'avozova_single_post_footer_tags_style'            => 'pill',
            'avozova_single_post_footer_author_box_avatar_size' => 'medium',
            'avozova_single_post_footer_author_box_show_bio'    => 'show',
            'avozova_single_post_footer_meta_divider'           => '/',
            'avozova_single_post_footer_meta_date_type'         => 'published',
            'avozova_single_post_footer_meta_date_format'       => 'default',
        );
    }
}

/**
 * Value of a gear drawer field. Falls back to the default when the saved value
 * is not one of the allowed choices.
 *
 * @param string $element Element key (tags, author_box, meta, meta_date).
 * @param string $field   Field key (style, avatar_size, show_bio, divider, type, format).
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_footer_get_field' ) ) {
    function avozova_single_post_footer_get_field( $element, $field ) {

        $id       = 'avozova_single_post_footer_' . $element . '_' . $field;
        $defaults = avozova_single_post_footer_drawer_defaults();
        $fields   = avozova_single_post_footer_drawer_fields();

        if ( ! isset( $defaults[ $id ], $fields[ $element ][ $field ] ) ) {
            return '';
        }

        $default = (string) $defaults[ $id ];
        $value   = (string) get_theme_mod( $id, $default );
        $valid   = array_map( 'strval', array_keys( $fields[ $element ][ $field ]['choices'] ) );

        if ( ! in_array( $value, $valid, true ) ) {
            $value = $default;
        }

        return $value;
    }
}

/**
 * Are the dividers between the footer elements switched on?
 * False when the switch is off or the reusable Divider component (avozova_get_divider) is not loaded.
 * The Customizer, the dynamic CSS file and the front end all use this one check.
 *
 * @return bool
 */
if ( ! function_exists( 'avozova_single_post_footer_dividers_enabled' ) ) {
    function avozova_single_post_footer_dividers_enabled() {

        return function_exists( 'avozova_get_divider' )
            && wp_validate_boolean( get_theme_mod( 'avozova_single_post_footer_dividers_toggle', true ) );
    }
}

/**
 * HTML of one divider between two footer elements.
 *
 * Uses the reusable Divider (inc/customizer/controls/avozova-divider.php): a solid line in the
 * theme border colour. The Divider Color saved in the Customizer, if any, is passed as its colour.
 * It takes no margin of its own: the space above and below is the footer gap ("Space Between Elements").
 *
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_footer_divider_html' ) ) {
    function avozova_single_post_footer_divider_html() {

        $args  = array(
            'type'          => 'solid',
            'margin_top'    => 0,
            'margin_bottom' => 0,
        );
        $color = get_theme_mod( 'avozova_single_post_footer_design_divider_color', '' );
        $color = is_string( $color ) ? sanitize_hex_color( $color ) : '';

        if ( $color ) {
            $args['color'] = $color;
        }

        return avozova_get_divider( $args );
    }
}

/**
 * Make sure the Divider stylesheet is loaded on a single post that prints dividers.
 * If the theme already registers or enqueues it (handle "avozova-divider"), that one is used.
 *
 * @return void
 */
if ( ! function_exists( 'avozova_single_post_footer_divider_assets' ) ) {
    function avozova_single_post_footer_divider_assets() {

        if ( ! is_singular( 'post' ) || ! avozova_single_post_footer_dividers_enabled() ) {
            return;
        }

        if ( wp_style_is( 'avozova-divider', 'enqueued' ) ) {
            return;
        }

        if ( wp_style_is( 'avozova-divider', 'registered' ) ) {
            wp_enqueue_style( 'avozova-divider' );
            return;
        }

        $relative = '/assets/css/customizer/controls/avozova-divider.css';
        $file     = get_template_directory() . $relative;

        if ( file_exists( $file ) ) {
            wp_enqueue_style( 'avozova-divider', get_template_directory_uri() . $relative, array(), (string) filemtime( $file ) );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'avozova_single_post_footer_divider_assets', 20 );

/**
 * Every allowed key in the saved order.
 *
 * Unknown keys and duplicates are dropped and a key missing from the saved value is added,
 * so an element can never disappear: an element of a plugin at the start (the order was saved
 * before the plugin was installed), any other at the end.
 *
 * @param string   $saved   Saved order (CSV).
 * @param string[] $allowed Every allowed key, in default order.
 * @return string[]
 */
if ( ! function_exists( 'avozova_single_post_footer_sort_keys' ) ) {
    function avozova_single_post_footer_sort_keys( $saved, $allowed ) {

        $keys    = array_map( 'trim', explode( ',', (string) $saved ) );
        $keys    = array_values( array_unique( array_intersect( $keys, $allowed ) ) );
        $missing = array_diff( $allowed, $keys );
        $first   = array_intersect( $missing, array_keys( avozova_single_post_footer_plugin_elements() ) );

        return array_merge( $first, $keys, array_diff( $missing, $first ) );
    }
}

/**
 * Element keys in the saved order, without the ones that are switched off.
 *
 * @param string $order_id Setting ID that stores the order.
 * @param string $default  Default order (CSV of every key).
 * @return string[]
 */
if ( ! function_exists( 'avozova_single_post_footer_ordered_keys' ) ) {
    function avozova_single_post_footer_ordered_keys( $order_id, $default ) {

        $keys    = avozova_single_post_footer_sort_keys( get_theme_mod( $order_id, $default ), explode( ',', $default ) );
        $visible = array();

        foreach ( $keys as $key ) {
            if ( wp_validate_boolean( get_theme_mod( 'avozova_single_post_footer_' . $key . '_toggle', true ) ) ) {
                $visible[] = $key;
            }
        }

        return $visible;
    }
}

/**
 * HTML of the Social Share element (empty string if nothing is printed).
 *
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_footer_social_share_html' ) ) {
    function avozova_single_post_footer_social_share_html() {

        // Plugin off (or file missing): print nothing.
        if ( ! avozova_single_post_footer_social_share_available() ) {
            return '';
        }

        ob_start();
        include trailingslashit( AVOZOVA_PRO_PATH ) . 'template-parts/components/social-share.php';

        return trim( (string) ob_get_clean() );
    }
}

/**
 * HTML of the Tags element (empty string when the post has no tags).
 *
 * Tag Style (pill / plain) is CSS only, see the dynamic CSS file.
 *
 * @param int $post_id Post ID.
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_footer_tags_html' ) ) {
    function avozova_single_post_footer_tags_html( $post_id ) {

        $list = get_the_tag_list( '<div class="avozova-single-tags">', '', '</div>', $post_id );

        // get_the_tag_list() can return false (no tags) or a WP_Error.
        if ( ! $list || is_wp_error( $list ) ) {
            return '';
        }

        return $list;
    }
}

/**
 * HTML of the Author Box element (empty string when the author is not found).
 *
 * Avatar Size and Author Bio come from the gear drawer. The bio line is printed only when
 * it is set to "Show" and the author has a description.
 *
 * @param int $post_id Post ID.
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_footer_author_box_html' ) ) {
    function avozova_single_post_footer_author_box_html( $post_id ) {

        $author_id = (int) get_post_field( 'post_author', $post_id );

        if ( ! $author_id ) {
            return '';
        }

        $name = get_the_author_meta( 'display_name', $author_id );

        // Deleted or missing user: nothing to show.
        if ( '' === trim( (string) $name ) ) {
            return '';
        }

        // Avatar size (gear drawer): choice key => pixels.
        $sizes       = array(
            'small'  => 48,
            'medium' => 64,
            'large'  => 96,
        );
        $size_key    = avozova_single_post_footer_get_field( 'author_box', 'avatar_size' );
        $avatar_size = isset( $sizes[ $size_key ] ) ? $sizes[ $size_key ] : 64;

        // Bio (gear drawer).
        $show_bio = ( 'show' === avozova_single_post_footer_get_field( 'author_box', 'show_bio' ) );
        $bio      = $show_bio ? get_the_author_meta( 'description', $author_id ) : '';

        $html  = '<div class="avozova-single-author-box">';
        $html .= '<div class="avozova-author-avatar">' . get_avatar( $author_id, $avatar_size ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_avatar() returns escaped HTML.
        $html .= '<div class="avozova-author-info">';
        $html .= '<a class="avozova-author-name" href="' . esc_url( get_author_posts_url( $author_id ) ) . '">' . esc_html( $name ) . '</a>';

        if ( '' !== trim( (string) $bio ) ) {
            $html .= '<p class="avozova-author-bio">' . esc_html( $bio ) . '</p>';
        }

        $html .= '</div></div>';

        return $html;
    }
}

/**
 * HTML of the Post Meta items in the saved order (empty string when none is on).
 *
 * Same output as the Post Header meta, but every setting is the footer's own
 * (meta_order, the item toggles, the divider and the date type / format).
 *
 * @param int $post_id Post ID.
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_footer_meta_html' ) ) {
    function avozova_single_post_footer_meta_html( $post_id ) {

        $keys  = avozova_single_post_footer_ordered_keys(
            'avozova_single_post_footer_meta_order',
            'meta_author,meta_date,meta_comments,meta_categories'
        );
        $items = array();

        foreach ( $keys as $key ) {

            switch ( $key ) {

                case 'meta_author':
                    $author_id = (int) get_post_field( 'post_author', $post_id );
                    $items[]   = '<span class="avozova-meta-item avozova-meta-author"><a href="' . esc_url( get_author_posts_url( $author_id ) ) . '">'
                        . esc_html( get_the_author_meta( 'display_name', $author_id ) ) . '</a></span>';
                    break;

                case 'meta_date':
                    $date_format = avozova_single_post_footer_get_field( 'meta_date', 'format' );
                    $date_format = ( 'default' === $date_format ) ? '' : $date_format;
                    $is_updated  = ( 'last_updated' === avozova_single_post_footer_get_field( 'meta_date', 'type' ) );

                    $date_text     = $is_updated ? get_the_modified_date( $date_format, $post_id ) : get_the_date( $date_format, $post_id );
                    $date_datetime = $is_updated ? get_the_modified_date( 'c', $post_id ) : get_the_date( 'c', $post_id );

                    $items[] = '<span class="avozova-meta-item avozova-meta-date"><time datetime="' . esc_attr( $date_datetime ) . '">'
                        . esc_html( $date_text ) . '</time></span>';
                    break;

                case 'meta_comments':
                    $count   = (int) get_comments_number( $post_id );
                    $items[] = '<span class="avozova-meta-item avozova-meta-comments">' . esc_html(
                        sprintf(
                            /* translators: %s: number of comments. */
                            _n( '%s comment', '%s comments', $count, 'avozova' ),
                            number_format_i18n( $count )
                        )
                    ) . '</span>';
                    break;

                case 'meta_categories':
                    $list = get_the_category_list( ', ', '', $post_id );

                    if ( $list ) {
                        $items[] = '<span class="avozova-meta-item avozova-meta-categories">' . $list . '</span>';
                    }
                    break;
            }
        }

        if ( empty( $items ) ) {
            return '';
        }

        // Divider Type (gear drawer of Post Meta). "none" prints no separator; the CSS gap spaces the items.
        $divider = avozova_single_post_footer_get_field( 'meta', 'divider' );

        if ( 'none' === $divider ) {
            return implode( '', $items );
        }

        return implode( '<span class="avozova-meta-sep" aria-hidden="true">' . esc_html( $divider ) . '</span>', $items );
    }
}

/**
 * Print the Post Footer (inside the post card).
 *
 * Every element is built first. The wrapper is printed only when at least one element has
 * something to show, so a post without tags and with the other elements off prints nothing.
 *
 * @param int $post_id Post ID. Default: the current post.
 * @return void
 */
if ( ! function_exists( 'avozova_single_post_footer_render' ) ) {
    function avozova_single_post_footer_render( $post_id = 0 ) {

        if ( ! is_singular( 'post' ) ) {
            return;
        }

        $post_id = $post_id ? (int) $post_id : (int) get_the_ID();

        if ( ! $post_id ) {
            return;
        }

        // Whole footer on / off (Single Post > General).
        if ( ! wp_validate_boolean( get_theme_mod( 'avozova_single_post_footer_toggle', true ) ) ) {
            return;
        }

        $elements = avozova_single_post_footer_ordered_keys(
            'avozova_single_post_footer_elements_order',
            avozova_single_post_footer_default_order()
        );

        if ( empty( $elements ) ) {
            return;
        }

        // Every element is built first; the empty ones (no tags, plugin off...) are dropped.
        $parts           = array();
        $plugin_elements = avozova_single_post_footer_plugin_elements();

        foreach ( $elements as $element ) {

            $html = '';

            switch ( $element ) {

                case 'social_share':
                    $html = avozova_single_post_footer_social_share_html();
                    break;

                case 'tags':
                    $html = avozova_single_post_footer_tags_html( $post_id );
                    break;

                case 'author_box':
                    $html = avozova_single_post_footer_author_box_html( $post_id );
                    break;

                case 'meta':
                    $meta_html = avozova_single_post_footer_meta_html( $post_id );

                    if ( '' !== $meta_html ) {
                        $html = '<div class="avozova-single-meta">' . $meta_html . '</div>';
                    }
                    break;

                default:
                    // Element of a plugin.
                    if ( isset( $plugin_elements[ $element ] ) ) {
                        $html = (string) call_user_func( $plugin_elements[ $element ]['render'], $post_id );
                    }
                    break;
            }

            if ( '' !== trim( $html ) ) {
                $parts[] = $html;
            }
        }

        if ( empty( $parts ) ) {
            return;
        }

        // Dividers go only BETWEEN two elements: none above the first, none below the last.
        $separator = avozova_single_post_footer_dividers_enabled() ? avozova_single_post_footer_divider_html() : '';
        $output    = implode( $separator, $parts );

        echo '<footer class="avozova-single-footer">' . $output . '</footer>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part is escaped when built.
    }
}