<?php
/**
 * Avozova - Section Divider Render
 *
 * File: inc/render/divider-render.php
 *
 * Prints a section divider (between big parts of a page) with the shared
 * Divider component (inc/shared/avozova-divider.php). Decides only:
 * is this location switched on, and which type. The look (color, thickness,
 * spacing) comes from inc/dynamic-css/global/divider-options.php.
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

        $defaults = function_exists( 'avozova_global_divider_defaults' ) ? avozova_global_divider_defaults() : array();
        $default  = isset( $defaults['avozova_global_divider_design_type'] ) ? $defaults['avozova_global_divider_design_type'] : 'solid';
        $type     = (string) get_theme_mod( 'avozova_global_divider_design_type', $default );
        $choices  = function_exists( 'avozova_global_divider_type_choices' ) ? avozova_global_divider_type_choices() : array( 'solid' => '' );

        if ( ! isset( $choices[ $type ] ) ) {
            $type = 'solid';
        }

        avozova_divider(
            array(
                'type'  => $type,
                'class' => 'avozova-section-divider',
            )
        );
    }
}