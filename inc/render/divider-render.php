<?php
/**
 * File: inc/render/divider-render.php
 *
 * Avozova - Section Divider Render
 *
 * Prints a section divider (between big parts of a page) with the shared
 * Divider component (inc/shared/avozova-divider.php). Decides only:
 * is this location switched on. Without Pro the divider is always Solid; the
 * Pro plugin sets Type, Icon, Text and Alignment through the
 * 'avozova_section_divider_args' filter. The look (color, thickness) comes from
 * inc/dynamic-css/global/divider-options.php.
 *
 * Settings: Customizer > Global > Divider (inc/customizer/global/divider-options.php).
 * Locations: after_blog_posts (theme), after_top_sidebar / before_bottom_sidebar (Pro).
 *
 * Usage: avozova_render_section_divider( 'after_blog_posts' );
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_global_divider_is_on' ) ) {

    /**
     * Is the section divider of a location switched on? (eye toggle)
     *
     * @param string $location Location key, for example 'after_blog_posts'.
     * @return bool
     */
    function avozova_global_divider_is_on( $location ) {

        $id       = 'avozova_global_divider_' . sanitize_key( $location ) . '_toggle';
        $defaults = function_exists( 'avozova_global_divider_defaults' ) ? avozova_global_divider_defaults() : array();
        $default  = isset( $defaults[ $id ] ) ? $defaults[ $id ] : true;

        return wp_validate_boolean( get_theme_mod( $id, $default ) );
    }
}

if ( ! function_exists( 'avozova_render_section_divider' ) ) {

    /**
     * Print the section divider of a location (nothing when it is switched off).
     *
     * @param string $location Location key.
     * @return void
     */
    function avozova_render_section_divider( $location ) {

        if ( ! function_exists( 'avozova_divider' ) || ! avozova_global_divider_is_on( $location ) ) {
            return;
        }

        // Without Pro a section divider is always a Solid line.
        $args = array(
            'type'  => 'solid',
            'class' => 'avozova-section-divider',
        );

        /**
         * Filters the arguments of a section divider before it is printed.
         *
         * The Avozova Pro plugin uses it to add the Global > Divider settings
         * Type, Icon, Text and Alignment (inc/render/divider-render.php in the plugin).
         * The look (color, thickness, opacity, width, margin) is CSS, not an argument.
         *
         * @param array  $args     Divider arguments (see Avozova_Universal_Divider::get_defaults()).
         * @param string $location Location key, for example 'after_blog_posts'.
         */
        $filtered = apply_filters( 'avozova_section_divider_args', $args, $location );

        if ( is_array( $filtered ) ) {
            $args = $filtered;
        }

        // The class is what the Global > Divider CSS targets: it always stays.
        $classes = isset( $args['class'] ) && is_string( $args['class'] ) ? preg_split( '/\s+/', trim( $args['class'] ), -1, PREG_SPLIT_NO_EMPTY ) : array();

        if ( ! in_array( 'avozova-section-divider', $classes, true ) ) {
            array_unshift( $classes, 'avozova-section-divider' );
        }

        $args['class'] = implode( ' ', $classes );

        avozova_divider( $args );
    }
}