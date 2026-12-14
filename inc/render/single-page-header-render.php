<?php
/**
 * File: inc/render/single-page-header-render.php
 *
 * Avozova Theme - Single Page Header Render
 *
 * Loaded by inc/render/loader.php (page.php calls avozova_single_page_header_render() only when it exists).
 *
 * "Page Header" = the top part of a single page: featured image and title (a page has no meta).
 * Same pattern as the Single Post Header (single-post-header-render.php); only the setting IDs
 * (avozova_single_page_header_{name}) and the elements differ. page.php uses the same markup and
 * CSS (assets/css/single-post.css) as single.php, so the class names are the same.
 *
 * One source (read by the Customizer file, the dynamic CSS file and the front end):
 *   avozova_single_page_header_drawer_fields()    gear drawer fields: Featured Image (size, ratio, fit)
 *   avozova_single_page_header_drawer_defaults()  their defaults
 *   avozova_single_page_header_get_field()        a saved value, checked against the choices
 *
 * Reads (Customizer: Single Page > Page Header):
 *   avozova_single_page_title_toggle               (whole header on / off, set in single-page-options.php)
 *   avozova_single_page_header_layout              default | cover
 *   avozova_single_page_header_elements_order      featured_image,title
 *   avozova_single_page_header_featured_image_toggle / _title_toggle
 *   avozova_single_page_header_featured_image_size (the image file WordPress prints)
 *
 * Alignment, colours, spacing, ratio and fit are CSS:
 * inc/dynamic-css/post-types/single-page-header-options.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Header Layout choices.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_page_header_layout_choices' ) ) {
    function avozova_single_page_header_layout_choices() {
        return array(
            'default' => __( 'Default', 'avozova' ),
            'cover'   => __( 'Cover (featured image as background)', 'avozova' ),
        );
    }
}

/**
 * Header elements (drag and drop order): key => label.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_page_header_elements' ) ) {
    function avozova_single_page_header_elements() {
        return array(
            'featured_image' => __( 'Featured Image', 'avozova' ),
            'title'          => __( 'Title', 'avozova' ),
        );
    }
}

/**
 * Gear drawer fields: element => field => array( label, choices ).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_page_header_drawer_fields' ) ) {
    function avozova_single_page_header_drawer_fields() {
        return array(
            'featured_image' => array(
                'size'       => array(
                    'label'   => __( 'Image Size', 'avozova' ),
                    'choices' => array(
                        'thumbnail' => __( 'Thumbnail', 'avozova' ),
                        'medium'    => __( 'Medium', 'avozova' ),
                        'large'     => __( 'Large', 'avozova' ),
                        'full'      => __( 'Full', 'avozova' ),
                    ),
                ),
                'ratio_type' => array(
                    'label'   => __( 'Image Ratio', 'avozova' ),
                    'choices' => array(
                        'original' => __( 'Original', 'avozova' ),
                        '1-1'      => '1:1',
                        '4-3'      => '4:3',
                        '3-2'      => '3:2',
                        '16-9'     => '16:9',
                    ),
                ),
                'fit'        => array(
                    'label'   => __( 'Image Fit', 'avozova' ),
                    'choices' => array(
                        'cover'   => __( 'Cover', 'avozova' ),
                        'contain' => __( 'Contain', 'avozova' ),
                    ),
                ),
            ),
        );
    }
}

/**
 * Defaults of the gear drawer fields: setting ID => default.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_single_page_header_drawer_defaults' ) ) {
    function avozova_single_page_header_drawer_defaults() {

        $p = 'avozova_single_page_header_';

        return array(
            $p . 'featured_image_size'       => 'large',
            $p . 'featured_image_ratio_type' => '16-9',
            $p . 'featured_image_fit'        => 'cover',
        );
    }
}

/**
 * A drawer field value, checked against its choices (falls back to the default).
 *
 * @param string $element Element key, e.g. featured_image.
 * @param string $field   Field key, e.g. ratio_type.
 * @return string
 */
if ( ! function_exists( 'avozova_single_page_header_get_field' ) ) {
    function avozova_single_page_header_get_field( $element, $field ) {

        $fields   = avozova_single_page_header_drawer_fields();
        $defaults = avozova_single_page_header_drawer_defaults();
        $id       = 'avozova_single_page_header_' . $element . '_' . $field;
        $default  = isset( $defaults[ $id ] ) ? $defaults[ $id ] : '';
        $value    = get_theme_mod( $id, $default );

        if ( isset( $fields[ $element ][ $field ]['choices'][ $value ] ) ) {
            return $value;
        }

        return $default;
    }
}

/**
 * Print the Page Header (inside the page card, above the content).
 * Nothing is printed when every element in it is off.
 */
if ( ! function_exists( 'avozova_single_page_header_render' ) ) {
    function avozova_single_page_header_render() {

        if ( ! is_singular( 'page' ) ) {
            return;
        }

        $p = 'avozova_single_page_header_';

        // A Customizer switch is "on" unless the user saved it as off.
        $is_on = function ( $setting ) {
            return wp_validate_boolean( get_theme_mod( $setting, true ) );
        };

        $elements = array_keys( avozova_single_page_header_elements() );

        // Order: saved order first, then any element missing from it (so none is ever lost).
        $saved_order = array_filter( array_map( 'trim', explode( ',', (string) get_theme_mod( $p . 'elements_order', implode( ',', $elements ) ) ) ) );
        $order       = array();

        foreach ( $saved_order as $key ) {
            if ( in_array( $key, $elements, true ) && ! in_array( $key, $order, true ) ) {
                $order[] = $key;
            }
        }

        foreach ( $elements as $key ) {
            if ( ! in_array( $key, $order, true ) ) {
                $order[] = $key;
            }
        }

        // Layout: Cover prints the featured image as the header background instead of an <img>.
        $layout = get_theme_mod( $p . 'layout', 'default' );
        $layout = isset( avozova_single_page_header_layout_choices()[ $layout ] ) ? $layout : 'default';

        $has_image = has_post_thumbnail();
        $is_cover  = ( 'cover' === $layout && $has_image );

        $html = '';

        foreach ( $order as $key ) {

            if ( ! $is_on( $p . $key . '_toggle' ) ) {
                continue;
            }

            if ( 'featured_image' === $key && $has_image && ! $is_cover ) {
                $size  = avozova_single_page_header_get_field( 'featured_image', 'size' );
                $html .= '<div class="avozova-single-header-image">' . get_the_post_thumbnail( null, $size ) . '</div>';
            }

            if ( 'title' === $key ) {
                $html .= the_title( '<h1 class="avozova-single-title">', '</h1>', false );
            }
        }

        if ( '' === $html ) {
            return;
        }

        $class = 'avozova-single-header';
        $style = '';

        if ( $is_cover ) {
            $class .= ' avozova-single-header--cover';
            $style  = ' style="' . esc_attr( 'background-image:url(' . esc_url_raw( get_the_post_thumbnail_url( null, 'full' ) ) . ');' ) . '"';
        }

        echo '<header class="' . esc_attr( $class ) . '"' . $style . '>' . $html . '</header>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- parts are escaped while building.
    }
}