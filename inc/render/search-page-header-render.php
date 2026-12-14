<?php
/**
 * File: inc/render/search-page-header-render.php
 *
 * Search Page Header - Render (front end)
 *
 * Customizer file : inc/customizer/post-types/search-page/search-page-header-options.php
 * Dynamic CSS file: inc/dynamic-css/post-types/search-page/search-page-header-options.php
 *
 * Prints the results header of the search page (breadcrumb, title, results count,
 * search form, divider) in the order saved by the drag and drop list in the Customizer,
 * and skips every element that is switched off.
 *
 * Use in search.php (results state only):
 *
 *     avozova_search_page_header_render();
 *
 * Settings read here:
 *   avozova_search_page_title_toggle             whole header on / off (Search Page > General)
 *   avozova_search_page_title_text               Title Text, %s = searched word
 *   avozova_search_page_count_text               Results Count text, %d = number of results
 *   avozova_search_page_header_elements_order    title,divider,count,form
 *   avozova_search_page_header_{element}_toggle  title, divider, count, form
 *   avozova_search_page_header_{element}_{field} gear drawer fields:
 *                                                title_text_transform, title_font_weight,
 *                                                divider_type, divider_thickness
 *   avozova_search_page_header_divider_color     Divider colour (Design tab)
 *
 * Divider: the reusable component (inc/shared/avozova-divider.php), avozova_get_divider().
 *
 * Classes printed: header.page-header, h1.page-title, p.avozova-search-count,
 * div.avozova-search-header-form, div.avozova-divider.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Header elements: key => label.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_search_page_header_elements' ) ) {
    function avozova_search_page_header_elements() {

        return array(
            'title'   => __( 'Title', 'avozova' ),
            'divider' => __( 'Divider', 'avozova' ),
            'count'   => __( 'Results Count', 'avozova' ),
            'form'    => __( 'Search Form', 'avozova' ),
        );
    }
}

/**
 * Default on / off of every element. Only the title is on, so the old look stays.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_search_page_header_toggle_defaults' ) ) {
    function avozova_search_page_header_toggle_defaults() {

        return array(
            'title'   => true,
            'divider' => false,
            'count'   => false,
            'form'    => false,
        );
    }
}

/**
 * Gear drawer fields: element key => field key => label, control, choices.
 *
 * Setting / control ID: avozova_search_page_header_{element}_{field}
 * control: select | radio | radio_2
 *
 * @return array
 */
if ( ! function_exists( 'avozova_search_page_header_drawer_fields' ) ) {
    function avozova_search_page_header_drawer_fields() {

        return array(

            'title'   => array(
                'text_transform' => array(
                    'label'   => __( 'Text Transform', 'avozova' ),
                    'control' => 'select',
                    'choices' => array(
                        'default'    => __( 'Default', 'avozova' ),
                        'none'       => __( 'Normal', 'avozova' ),
                        'uppercase'  => __( 'UPPERCASE', 'avozova' ),
                        'lowercase'  => __( 'lowercase', 'avozova' ),
                        'capitalize' => __( 'Capitalize', 'avozova' ),
                    ),
                ),
                'font_weight'    => array(
                    'label'   => __( 'Font Weight', 'avozova' ),
                    'control' => 'select',
                    'choices' => array(
                        'default' => __( 'Default', 'avozova' ),
                        '400'     => __( 'Regular (400)', 'avozova' ),
                        '500'     => __( 'Medium (500)', 'avozova' ),
                        '600'     => __( 'Semi Bold (600)', 'avozova' ),
                        '700'     => __( 'Bold (700)', 'avozova' ),
                        '800'     => __( 'Extra Bold (800)', 'avozova' ),
                    ),
                ),
            ),

            'divider' => array(
                'type'      => array(
                    'label'   => __( 'Divider Type', 'avozova' ),
                    'control' => 'select',
                    'choices' => array(
                        'solid'        => __( 'Solid', 'avozova' ),
                        'dashed'       => __( 'Dashed', 'avozova' ),
                        'dotted'       => __( 'Dotted', 'avozova' ),
                        'double'       => __( 'Double', 'avozova' ),
                        'gradient'     => __( 'Gradient', 'avozova' ),
                        'fade'         => __( 'Fade', 'avozova' ),
                        'center-short' => __( 'Center Short', 'avozova' ),
                    ),
                ),
                'thickness' => array(
                    'label'   => __( 'Thickness', 'avozova' ),
                    'control' => 'select',
                    'choices' => array(
                        '1' => __( '1px', 'avozova' ),
                        '2' => __( '2px', 'avozova' ),
                        '3' => __( '3px', 'avozova' ),
                        '4' => __( '4px', 'avozova' ),
                    ),
                ),
            ),
        );
    }
}

/**
 * Default value of every gear drawer field (setting ID => default).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_search_page_header_drawer_defaults' ) ) {
    function avozova_search_page_header_drawer_defaults() {

        return array(
            'avozova_search_page_header_title_text_transform' => 'default',
            'avozova_search_page_header_title_font_weight'    => 'default',
            'avozova_search_page_header_divider_type'         => 'solid',
            'avozova_search_page_header_divider_thickness'    => '1',
        );
    }
}

/**
 * Value of a gear drawer field. Falls back to the default when the saved value
 * is not one of the allowed choices.
 *
 * @param string $element Element key (title, divider).
 * @param string $field   Field key (text_transform, font_weight, type, thickness).
 * @return string
 */
if ( ! function_exists( 'avozova_search_page_header_get_field' ) ) {
    function avozova_search_page_header_get_field( $element, $field ) {

        $id       = 'avozova_search_page_header_' . $element . '_' . $field;
        $defaults = avozova_search_page_header_drawer_defaults();
        $fields   = avozova_search_page_header_drawer_fields();

        if ( ! isset( $defaults[ $id ], $fields[ $element ][ $field ] ) ) {
            return '';
        }

        $default = (string) $defaults[ $id ];
        $value   = (string) get_theme_mod( $id, $default );
        $valid   = array_map( 'strval', array_keys( $fields[ $element ][ $field ]['choices'] ) );

        return in_array( $value, $valid, true ) ? $value : $default;
    }
}

/**
 * Element keys in the saved order, without the ones that are switched off.
 *
 * Unknown keys and duplicates are dropped and a key missing from the saved value
 * (for example the new Divider) is appended, so an element can never disappear.
 *
 * @return string[]
 */
if ( ! function_exists( 'avozova_search_page_header_ordered_keys' ) ) {
    function avozova_search_page_header_ordered_keys() {

        $allowed  = array_keys( avozova_search_page_header_elements() );
        $defaults = avozova_search_page_header_toggle_defaults();
        $saved    = array_map( 'trim', explode( ',', (string) get_theme_mod( 'avozova_search_page_header_elements_order', implode( ',', $allowed ) ) ) );
        $keys     = array_values( array_unique( array_intersect( $saved, $allowed ) ) );
        $keys     = array_merge( $keys, array_diff( $allowed, $keys ) );

        $visible = array();

        foreach ( $keys as $key ) {
            $default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : true;

            if ( wp_validate_boolean( get_theme_mod( 'avozova_search_page_header_' . $key . '_toggle', $default ) ) ) {
                $visible[] = $key;
            }
        }

        return $visible;
    }
}

/**
 * Print the Search Page Header (results state).
 *
 * @return void
 */
if ( ! function_exists( 'avozova_search_page_header_render' ) ) {
    function avozova_search_page_header_render() {

        // Whole header on / off (Search Page > General).
        if ( ! wp_validate_boolean( get_theme_mod( 'avozova_search_page_title_toggle', true ) ) ) {
            return;
        }

        $elements = avozova_search_page_header_ordered_keys();

        if ( empty( $elements ) ) {
            return;
        }

        echo '<header class="page-header">';

        // Breadcrumb: Header Position "Before Title".
        if ( function_exists( 'avozova_render_breadcrumb' ) ) {
            avozova_render_breadcrumb( 'before_title' );
        }

        foreach ( $elements as $element ) {

            switch ( $element ) {

                case 'title':
                    $title_text = trim( (string) get_theme_mod( 'avozova_search_page_title_text', '' ) );

                    if ( '' === $title_text ) {
                        $title_text = __( 'Search Results for: %s', 'avozova' );
                    }

                    echo '<h1 class="page-title">'
                        . str_replace( '%s', '<span>' . get_search_query() . '</span>', esc_html( $title_text ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text escaped above, search query escaped by get_search_query().
                        . '</h1>';
                    break;

                case 'divider':
                    // Reusable divider (inc/shared/avozova-divider.php). Escaped inside the component.
                    if ( function_exists( 'avozova_get_divider' ) ) {
                        echo avozova_get_divider( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            array(
                                'type'          => avozova_search_page_header_get_field( 'divider', 'type' ),
                                'thickness'     => (int) avozova_search_page_header_get_field( 'divider', 'thickness' ),
                                'color'         => (string) get_theme_mod( 'avozova_search_page_header_divider_color', '' ),
                                'margin_top'    => 12,
                                'margin_bottom' => 12,
                                'class'         => 'avozova-search-header-divider',
                            )
                        );
                    }
                    break;

                case 'count':
                    global $wp_query;

                    $count_text = trim( (string) get_theme_mod( 'avozova_search_page_count_text', '' ) );

                    if ( '' === $count_text ) {
                        $count_text = __( '%d results found', 'avozova' );
                    }

                    $found = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;

                    echo '<p class="avozova-search-count">'
                        . str_replace( '%d', esc_html( number_format_i18n( $found ) ), esc_html( $count_text ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text and number escaped.
                        . '</p>';
                    break;

                case 'form':
                    echo '<div class="avozova-search-header-form">' . get_search_form( array( 'echo' => false ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core search form markup.
                    break;
            }
        }

        echo '</header>';
    }
}