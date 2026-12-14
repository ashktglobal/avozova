<?php
/**
 * File: inc/render/single-page-footer-render.php
 *
 * Avozova Theme - Single Page Footer Render
 *
 * Required from functions.php (next to inc/render/single-page-header-render.php).
 *
 * "Page Footer" = the bottom part INSIDE the page card, under the content.
 * Elements (order and on / off come from the Customizer): Social Share and Post Meta.
 * Called from page.php: avozova_single_page_footer_render();
 * (page.php only calls it when the function exists.)
 *
 * Same system as the Single Post Footer (inc/render/single-post-footer-render.php), with the
 * Page Footer's own settings, so nothing here touches the post footer:
 *   - Post Meta has its own items (Author, Date, Comments) with their own order and switches,
 *     a Divider Type (gear of Post Meta) and a Date Type / Format (gear of Date).
 *     Categories are left out on purpose: pages have none.
 *   - Post Meta prints the same classes as every other meta of the theme (.avozova-single-meta,
 *     .avozova-meta-item, .avozova-meta-sep), so the base look comes from assets/css/single-post.css.
 *
 * Social Share is a Pro plugin feature. It is printed only when the Avozova Theme Pro plugin
 * is active and its template-parts/components/social-share.php exists. The theme itself has
 * no Social Share template, so nothing is printed when the plugin is not active.
 *
 * Reads (Customizer: Single Page > Page Footer):
 *   avozova_single_page_footer_toggle              whole footer on / off (set in single-page-options.php)
 *   avozova_single_page_footer_elements_order      social_share,meta
 *   avozova_single_page_footer_{element}_toggle    social_share, meta
 *   avozova_single_page_footer_share_title         text above the share buttons (used in social-share.php)
 *   avozova_single_page_footer_meta_order          meta_author,meta_date,meta_comments
 *   avozova_single_page_footer_{meta item}_toggle  one switch per meta item
 *   avozova_single_page_footer_{element}_{field}   gear drawer fields:
 *                                                  meta_divider            / | - | | | . | none
 *                                                  meta_date_type          published | last_updated
 *                                                  meta_date_format        default | F j, Y | Y-m-d | d/m/Y
 *
 * Gear drawer fields (one source for the Customizer file and this file):
 *   avozova_single_page_footer_drawer_fields()    labels, control types, choices
 *   avozova_single_page_footer_drawer_defaults()  default values
 *   avozova_single_page_footer_get_field()        saved value, checked against the choices
 *   avozova_single_page_footer_toggle_defaults()  default state of every switch
 *
 * Colours, spacing, border and alignment: inc/dynamic-css/post-types/single-page-footer-options.php
 *
 * @package AVOZOVA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Path of the Social Share template of the Pro plugin, or '' when it is not available.
 * The constant only exists while the plugin is active, so defined() is checked first.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_single_page_footer_social_share_file' ) ) {
    function avozova_single_page_footer_social_share_file() {

        if ( ! defined( 'AVOZOVA_PRO_PATH' ) ) {
            return '';
        }

        $file = trailingslashit( AVOZOVA_PRO_PATH ) . 'template-parts/components/social-share.php';

        return file_exists( $file ) ? $file : '';
    }
}

/**
 * Is Social Share available? True only when the Pro plugin is active and its file exists.
 * The Customizer file uses the same check, so the drag and drop row and the front end agree.
 *
 * @return bool
 */
if ( ! function_exists( 'avozova_single_page_footer_social_share_available' ) ) {
    function avozova_single_page_footer_social_share_available() {

        return '' !== avozova_single_page_footer_social_share_file();
    }
}

/**
 * Gear drawer fields: element key => field key => label, control, choices.
 *
 * Setting / control ID: avozova_single_page_footer_{element}_{field}
 * control: select | radio | radio_2
 * Social Share has no drawer fields (its own settings live in the Pro plugin).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_page_footer_drawer_fields' ) ) {
    function avozova_single_page_footer_drawer_fields() {

        // Sample date used to build the date format labels (6 November 2010).
        $date_sample = gmmktime( 12, 0, 0, 11, 6, 2010 );

        return array(

            'meta'      => array(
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

            'meta_date' => array(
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
 * A page shows when it was last changed, so the Date Type default is Last Updated.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_page_footer_drawer_defaults' ) ) {
    function avozova_single_page_footer_drawer_defaults() {

        return array(
            'avozova_single_page_footer_meta_divider'     => '/',
            'avozova_single_page_footer_meta_date_type'   => 'last_updated',
            'avozova_single_page_footer_meta_date_format' => 'default',
        );
    }
}

/**
 * Default state of every switch (key => on / off). Only the date is on by default:
 * pages rarely show an author or a comment count.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_page_footer_toggle_defaults' ) ) {
    function avozova_single_page_footer_toggle_defaults() {

        return array(
            'social_share'  => true,
            'meta'          => true,
            'meta_author'   => false,
            'meta_date'     => true,
            'meta_comments' => false,
        );
    }
}

/**
 * Value of a gear drawer field. Falls back to the default when the saved value
 * is not one of the allowed choices.
 *
 * @param string $element Element key (meta, meta_date).
 * @param string $field   Field key (divider, type, format).
 * @return string
 */
if ( ! function_exists( 'avozova_single_page_footer_get_field' ) ) {
    function avozova_single_page_footer_get_field( $element, $field ) {

        $id       = 'avozova_single_page_footer_' . $element . '_' . $field;
        $defaults = avozova_single_page_footer_drawer_defaults();
        $fields   = avozova_single_page_footer_drawer_fields();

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
 * Keys in the saved order, without the ones that are switched off.
 *
 * Same rule as the Post Footer: unknown keys and duplicates are dropped and a key missing
 * from the saved value is appended, so an element can never disappear.
 *
 * @param string $order_id Setting ID that stores the order.
 * @param string $default  Default order (CSV of every key).
 * @return string[]
 */
if ( ! function_exists( 'avozova_single_page_footer_ordered_keys' ) ) {
    function avozova_single_page_footer_ordered_keys( $order_id, $default ) {

        $allowed  = explode( ',', $default );
        $saved    = array_map( 'trim', explode( ',', (string) get_theme_mod( $order_id, $default ) ) );
        $keys     = array_values( array_unique( array_intersect( $saved, $allowed ) ) );
        $keys     = array_merge( $keys, array_diff( $allowed, $keys ) );
        $defaults = avozova_single_page_footer_toggle_defaults();

        $visible = array();

        foreach ( $keys as $key ) {
            $is_on = isset( $defaults[ $key ] ) ? $defaults[ $key ] : true;

            if ( wp_validate_boolean( get_theme_mod( 'avozova_single_page_footer_' . $key . '_toggle', $is_on ) ) ) {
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
if ( ! function_exists( 'avozova_single_page_footer_social_share_html' ) ) {
    function avozova_single_page_footer_social_share_html() {

        // Plugin off (or file missing): print nothing.
        if ( ! avozova_single_page_footer_social_share_available() ) {
            return '';
        }

        ob_start();
        include avozova_single_page_footer_social_share_file();

        return trim( (string) ob_get_clean() );
    }
}

/**
 * HTML of the Post Meta items in the saved order (empty string when none is on).
 *
 * Same output as the Post Footer meta, but every setting is the Page Footer's own
 * (meta_order, the item toggles, the divider and the date type / format).
 *
 * @param int $post_id Page ID.
 * @return string
 */
if ( ! function_exists( 'avozova_single_page_footer_meta_html' ) ) {
    function avozova_single_page_footer_meta_html( $post_id ) {

        $keys  = avozova_single_page_footer_ordered_keys(
            'avozova_single_page_footer_meta_order',
            'meta_author,meta_date,meta_comments'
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
                    $date_format = avozova_single_page_footer_get_field( 'meta_date', 'format' );
                    $date_format = ( 'default' === $date_format ) ? '' : $date_format;
                    $is_updated  = ( 'last_updated' === avozova_single_page_footer_get_field( 'meta_date', 'type' ) );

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
            }
        }

        if ( empty( $items ) ) {
            return '';
        }

        // Divider Type (gear drawer of Post Meta). "none" prints no separator; the CSS gap spaces the items.
        $divider = avozova_single_page_footer_get_field( 'meta', 'divider' );

        if ( 'none' === $divider ) {
            return implode( '', $items );
        }

        return implode( '<span class="avozova-meta-sep" aria-hidden="true">' . esc_html( $divider ) . '</span>', $items );
    }
}

/**
 * Print the Page Footer (inside the page card).
 *
 * Every element is built first. The wrapper is printed only when at least one element has
 * something to show, so a page with every element off prints nothing.
 *
 * @return void
 */
if ( ! function_exists( 'avozova_single_page_footer_render' ) ) {
    function avozova_single_page_footer_render() {

        if ( ! is_singular( 'page' ) ) {
            return;
        }

        $post_id = (int) get_queried_object_id();

        if ( ! $post_id ) {
            return;
        }

        // Whole footer on / off (Single Page > General).
        if ( ! wp_validate_boolean( get_theme_mod( 'avozova_single_page_footer_toggle', true ) ) ) {
            return;
        }

        $default_order = avozova_single_page_footer_social_share_available() ? 'social_share,meta' : 'meta';

        $elements = avozova_single_page_footer_ordered_keys( 'avozova_single_page_footer_elements_order', $default_order );

        if ( empty( $elements ) ) {
            return;
        }

        // Every element is built first; the empty ones (plugin off, nothing to show) are dropped.
        $parts = array();

        foreach ( $elements as $element ) {

            $html = '';

            switch ( $element ) {

                case 'social_share':
                    $html = avozova_single_page_footer_social_share_html();
                    break;

                case 'meta':
                    $meta_html = avozova_single_page_footer_meta_html( $post_id );

                    if ( '' !== $meta_html ) {
                        $html = '<div class="avozova-single-meta">' . $meta_html . '</div>';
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

        echo '<div class="avozova-single-footer">' . implode( '', $parts ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part is escaped when built.
    }
}