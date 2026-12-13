<?php
/**
 * Single Post Header - Render (front end)
 *
 * File: inc/render/single-post-header-render.php
 * 
 * Customizer file : inc/customizer/post-types/single-post-header-options.php
 * Dynamic CSS file: inc/dynamic-css/post-types/single-post-header-options.php
 *
 * Prints the top of a single post (featured image, title, meta) in the order saved by the
 * drag and drop lists in the Customizer, and skips every element that is switched off.
 *
 * Use in single.php, in place of the old title / meta / featured image markup:
 *
 *     avozova_single_post_header_render();
 *
 * Settings read here (prefix avozova_single_post_header_):
 *   avozova_single_post_title_toggle   whole header on / off (Single Post > General)
 *   layout                           default | cover
 *   elements_order                   featured_image,title,meta
 *   {element}_toggle                 featured_image, title, meta
 *   meta_order                       meta_author,meta_date,meta_comments,meta_categories
 *   {meta item}_toggle               one switch per meta item
 *   {element}_{field}                gear drawer fields:
 *                                      featured_image_image_size
 *                                      meta_divider
 *                                      meta_date_type, meta_date_format 
 *
 * Gear drawer fields (one source for the Customizer file, the dynamic CSS file and this file):
 *   avozova_single_post_header_drawer_fields()    labels, control types, choices
 *   avozova_single_post_header_drawer_defaults()  default values
 *   avozova_single_post_header_get_field()        saved value, checked against the choices
 *
 * Classes printed (the dynamic CSS file styles these):
 *   .avozova-single-header, .avozova-single-header--cover, .avozova-single-header-image,
 *   .avozova-single-featured-image, .avozova-single-title, .avozova-single-meta
 *
 * Alignment, colours, spacing, border, image ratio and image fit are CSS only (dynamic CSS file).
 * Image size, meta divider and date type / format change what is printed, so they are used here.
 *
 * @package AVOZOVA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Gear drawer fields: element key => field key => label, control, choices.
 *
 * Setting / control ID: avozova_single_post_header_{element}_{field}
 * control: select | radio | radio_2
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_post_header_drawer_fields' ) ) {
    function avozova_single_post_header_drawer_fields() {

        // Sample date used to build the date format labels (6 November 2010).
        $date_sample = gmmktime( 12, 0, 0, 11, 6, 2010 );

        return array(

            'featured_image' => array(
                'image_size' => array(
                    'label'   => __( 'Image Size', 'avozova' ),
                    'control' => 'select',
                    'choices' => array(
                        'full'      => __( 'Full Size', 'avozova' ),
                        'large'     => __( 'Large', 'avozova' ),
                        'medium'    => __( 'Medium', 'avozova' ),
                        'thumbnail' => __( 'Thumbnail', 'avozova' ),
                    ),
                ),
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
                'fit'        => array(
                    'label'   => __( 'Image Fit', 'avozova' ),
                    'control' => 'radio_2',
                    'choices' => array(
                        'cover'   => __( 'Cover', 'avozova' ),
                        'contain' => __( 'Contain', 'avozova' ),
                    ),
                ),
            ),

            'meta'           => array(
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

            'meta_date'      => array(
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
 * The defaults match the look of assets/css/single-post.css (16:9, cover, large image)
 * and the meta line the header printed before the drawers existed (published date, "/" divider).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_post_header_drawer_defaults' ) ) {
    function avozova_single_post_header_drawer_defaults() {

        return array(
            'avozova_single_post_header_featured_image_image_size' => 'large',
            'avozova_single_post_header_featured_image_ratio_type' => '16-9',
            'avozova_single_post_header_featured_image_fit'        => 'cover',
            'avozova_single_post_header_meta_divider'              => '/',
            'avozova_single_post_header_meta_date_type'            => 'published',
            'avozova_single_post_header_meta_date_format'          => 'default',
        );
    }
}

/**
 * Value of a gear drawer field. Falls back to the default when the saved value
 * is not one of the allowed choices.
 *
 * @param string $element Element key (featured_image, meta, meta_date).
 * @param string $field   Field key (image_size, ratio_type, fit, divider, type, format).
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_header_get_field' ) ) {
    function avozova_single_post_header_get_field( $element, $field ) {

        $id       = 'avozova_single_post_header_' . $element . '_' . $field;
        $defaults = avozova_single_post_header_drawer_defaults();
        $fields   = avozova_single_post_header_drawer_fields();
        $default  = (string) $defaults[ $id ];
        $value    = (string) get_theme_mod( $id, $default );
        $valid    = array_map( 'strval', array_keys( $fields[ $element ][ $field ]['choices'] ) );

        if ( ! in_array( $value, $valid, true ) ) {
            $value = $default;
        }

        return $value;
    }
}

/**
 * Item keys in the saved order, without the ones that are switched off.
 *
 * Same rule as the sortable control: unknown keys and duplicates are dropped and a key missing
 * from the saved value is appended, so an item can never disappear.
 *
 * @param string $order_id Setting ID that stores the order.
 * @param string $default  Default order (CSV of every key).
 * @return string[]
 */
if ( ! function_exists( 'avozova_single_post_header_ordered_keys' ) ) {
    function avozova_single_post_header_ordered_keys( $order_id, $default ) {

        $allowed = explode( ',', $default );
        $saved   = array_map( 'trim', explode( ',', (string) get_theme_mod( $order_id, $default ) ) );
        $keys    = array_values( array_unique( array_intersect( $saved, $allowed ) ) );
        $keys    = array_merge( $keys, array_diff( $allowed, $keys ) );

        $visible = array();

        foreach ( $keys as $key ) {
            if ( wp_validate_boolean( get_theme_mod( 'avozova_single_post_header_' . $key . '_toggle', true ) ) ) {
                $visible[] = $key;
            }
        }

        return $visible;
    }
}

/**
 * HTML of the meta items in the saved order (empty string when none is on).
 *
 * The divider between the items and the date type / format come from the gear drawers.
 *
 * @param int $post_id Post ID.
 * @return string
 */
if ( ! function_exists( 'avozova_single_post_header_meta_html' ) ) {
    function avozova_single_post_header_meta_html( $post_id ) {

        $keys  = avozova_single_post_header_ordered_keys(
            'avozova_single_post_header_meta_order',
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
                    $date_format = avozova_single_post_header_get_field( 'meta_date', 'format' );
                    $date_format = ( 'default' === $date_format ) ? '' : $date_format;
                    $is_updated  = ( 'last_updated' === avozova_single_post_header_get_field( 'meta_date', 'type' ) );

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
        $divider = avozova_single_post_header_get_field( 'meta', 'divider' );

        if ( 'none' === $divider ) {
            return implode( '', $items );
        }

        return implode( '<span class="avozova-meta-sep" aria-hidden="true">' . esc_html( $divider ) . '</span>', $items );
    }
}

/**
 * Print the Single Post Header.
 *
 * @param int $post_id Post ID. Default: the current post.
 * @return void
 */
if ( ! function_exists( 'avozova_single_post_header_render' ) ) {
    function avozova_single_post_header_render( $post_id = 0 ) {

        $post_id = $post_id ? (int) $post_id : (int) get_the_ID();

        if ( ! $post_id ) {
            return;
        }

        // Whole header on / off (Single Post > General).
        if ( ! wp_validate_boolean( get_theme_mod( 'avozova_single_post_title_toggle', true ) ) ) {
            return;
        }

        $elements = avozova_single_post_header_ordered_keys(
            'avozova_single_post_header_elements_order',
            'featured_image,title,meta'
        );

        if ( empty( $elements ) ) {
            return;
        }

        $classes = array( 'avozova-single-header' );
        $style   = '';

        // Cover layout: the featured image becomes the background of the header.
        $is_cover = ( 'cover' === get_theme_mod( 'avozova_single_post_header_layout', 'default' ) ) && has_post_thumbnail( $post_id );

        if ( $is_cover ) {
            $image_url = get_the_post_thumbnail_url( $post_id, 'full' );

            if ( $image_url ) {
                $classes[] = 'avozova-single-header--cover';
                $style     = ' style="background-image:url(' . esc_url( $image_url ) . ');"';
            } else {
                $is_cover = false;
            }
        }

        echo '<header class="' . esc_attr( implode( ' ', $classes ) ) . '"' . $style . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $style is built with esc_url().

        foreach ( $elements as $element ) {

            switch ( $element ) {

                case 'featured_image':
                    // In the cover layout the image is already the background.
                    if ( $is_cover || ! has_post_thumbnail( $post_id ) ) {
                        break;
                    }

                    // Image Size comes from the gear drawer (Single Post > Post Header Settings > Featured Image).
                    $image_size = avozova_single_post_header_get_field( 'featured_image', 'image_size' );

                    echo '<div class="avozova-single-header-image">'
                        . get_the_post_thumbnail( $post_id, $image_size, array( 'class' => 'avozova-single-featured-image' ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        . '</div>';
                    break;

                case 'title':
                    echo '<h1 class="avozova-single-title">' . esc_html( get_the_title( $post_id ) ) . '</h1>';
                    break;

                case 'meta':
                    $meta_html = avozova_single_post_header_meta_html( $post_id );

                    if ( '' !== $meta_html ) {
                        echo '<div class="avozova-single-meta">' . $meta_html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every part is escaped when built.
                    }
                    break;
            }
        }

        echo '</header>';
    }
}