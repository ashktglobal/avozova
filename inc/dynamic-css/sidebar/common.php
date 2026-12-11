<?php
/**
 * Avozova - Sidebar Dynamic CSS (Common)
 *
 * File: inc/dynamic-css/sidebar/common.php
 *
 * Base of the dynamic CSS for Main / Top / Section / Bottom sidebars:
 *   1. Shared helpers (Theme Mod reader, length, color, padding).
 *   2. Sidebar layout resolver for every page type.
 *   3. Top / Bottom Sidebar area settings.
 *   4. Collector for Main / Top / Section / Bottom sidebar CSS.
 *   5. Dynamic CSS output in wp_head.
 *
 * Builder function names:
 *   main.php    -> avozova_main_sidebar_dynamic_css()
 *   top.php     -> avozova_top_sidebar_dynamic_css()
 *   section.php -> avozova_section_sidebar_dynamic_css()
 *   bottom.php  -> avozova_bottom_sidebar_dynamic_css()
 *
 * A builder that is not defined is skipped silently.
 *
 * Top / Section / Bottom Sidebar live in the Avozova Pro plugin.
 *
 * Load order: common.php first.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. SHARED HELPERS
 * ========================================================= */

/**
 * Read an Avozova Theme Mod.
 *
 * Returns $default only when the setting has never been saved.
 *
 * @param string $mod     Theme Mod ID.
 * @param mixed  $default Default value.
 * @return mixed
 */
if ( ! function_exists( 'avozova_sidebar_get_theme_mod' ) ) {

    function avozova_sidebar_get_theme_mod( $mod, $default = false ) {

        $value = get_theme_mod( $mod, null );

        return ( null !== $value ) ? $value : $default;
    }
}


/**
 * Convert a padding-like value into a safe CSS length.
 *
 * @param mixed  $value    Raw value.
 * @param string $fallback Value used when the raw value is invalid.
 * @return string
 */
if ( ! function_exists( 'avozova_sidebar_css_length' ) ) {

    function avozova_sidebar_css_length( $value, $fallback = '0px' ) {

        $value = trim( (string) $value );

        if ( '' === $value ) {
            return $fallback;
        }

        if ( is_numeric( $value ) ) {
            return ( (float) $value >= 0 ) ? $value . 'px' : $fallback;
        }

        if ( preg_match( '/^\d*\.?\d+(px|em|rem|%)$/i', $value ) ) {
            return $value;
        }

        return $fallback;
    }
}


/**
 * Return a sanitized hex color from a Theme Mod.
 *
 * @param string $mod     Theme Mod setting ID.
 * @param string $default Default hex color.
 * @return string
 */
if ( ! function_exists( 'avozova_sidebar_css_color' ) ) {

    function avozova_sidebar_css_color( $mod, $default ) {

        $color = sanitize_hex_color(
            avozova_sidebar_get_theme_mod( $mod, $default )
        );

        return $color ? $color : $default;
    }
}


/**
 * Check whether the user has actually saved a setting.
 *
 * @param string $mod Theme Mod setting ID.
 * @return bool
 */
if ( ! function_exists( 'avozova_sidebar_mod_is_set' ) ) {

    function avozova_sidebar_mod_is_set( $mod ) {

        $value = avozova_sidebar_get_theme_mod( $mod, null );

        return (
            null !== $value
            && '' !== $value
            && array() !== $value
        );
    }
}


/**
 * Return a hex color only when the user has saved that setting.
 *
 * @param string $mod Theme Mod setting ID.
 * @return string
 */
if ( ! function_exists( 'avozova_sidebar_css_color_set' ) ) {

    function avozova_sidebar_css_color_set( $mod ) {

        if ( ! avozova_sidebar_mod_is_set( $mod ) ) {
            return '';
        }

        $color = sanitize_hex_color(
            avozova_sidebar_get_theme_mod( $mod )
        );

        return $color ? $color : '';
    }
}


/**
 * Convert the padding setting into a CSS shorthand value.
 *
 * Accepts an array or JSON string.
 *
 * @param string $mod     Theme Mod setting ID.
 * @param string $default Default for every side.
 * @return string
 */
if ( ! function_exists( 'avozova_sidebar_css_padding' ) ) {

    function avozova_sidebar_css_padding( $mod, $default = '20px' ) {

        $value = avozova_sidebar_get_theme_mod( $mod, array() );

        if ( is_string( $value ) ) {
            $decoded = json_decode( $value, true );
            $value   = is_array( $decoded ) ? $decoded : array();
        }

        if ( ! is_array( $value ) ) {
            $value = array();
        }

        $sides = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $sides[] = avozova_sidebar_css_length(
                isset( $value[ $side ] ) ? $value[ $side ] : '',
                $default
            );
        }

        return implode( ' ', $sides );
    }
}


/* =========================================================
 * 2. SIDEBAR LAYOUT RESOLVER
 *
 * General > Sidebar is the site-wide default.
 * A page type may have its own Sidebar Layout option.
 * ========================================================= */

/**
 * Page type => Theme Mod ID of its Sidebar Layout option.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_sidebar_context_settings' ) ) {

    function avozova_sidebar_context_settings() {

        return apply_filters(
            'avozova_sidebar_context_settings',
            array(
                'blog'        => 'avozova_blog_sidebar_layout',
                'single_post' => 'avozova_single_post_sidebar_layout',
                'single_page' => 'avozova_single_page_sidebar_layout',
                'search'      => 'avozova_search_page_sidebar_layout',
            )
        );
    }
}


/**
 * Normalize sidebar layout values.
 *
 * @param mixed $value Saved layout value.
 * @return string left | right | bottom | none | ''
 */
if ( ! function_exists( 'avozova_sidebar_normalize_layout' ) ) {

    function avozova_sidebar_normalize_layout( $value ) {

        $map = array(
            'left'           => 'left',
            'left-sidebar'   => 'left',
            'right'          => 'right',
            'right-sidebar'  => 'right',
            'bottom'         => 'bottom',
            'bottom-sidebar' => 'bottom',
            'no'             => 'none',
            'none'           => 'none',
            'no-sidebar'     => 'none',
        );

        $value = str_replace( '_', '-', sanitize_key( (string) $value ) );

        return isset( $map[ $value ] ) ? $map[ $value ] : '';
    }
}


/**
 * Does the page that is shown now allow the Main Sidebar?
 *
 * A single page or post can hide its own sidebar from the box in its editor
 * (inc/shared/page-settings.php and post-settings.php). Those files answer
 * the avozova_display_sidebar filter. The page type is passed along, so a
 * question about another page type is not affected.
 *
 * @param string $context Page type ('single_post', 'single_page', etc.).
 * @return bool
 */
if ( ! function_exists( 'avozova_sidebar_is_displayed' ) ) {

    function avozova_sidebar_is_displayed( $context = '' ) {

        if ( '' === $context ) {
            return true;
        }

        return (bool) apply_filters( 'avozova_display_sidebar', true, $context );
    }
}


/**
 * Get the layout that really applies.
 *
 * A page or post that hides its own sidebar first (always 'none'), then the
 * page type exception, then General, then Right.
 *
 * @param string $context Page type ('blog', 'single_post', etc.).
 * @return string left | right | bottom | none
 */
if ( ! function_exists( 'avozova_sidebar_get_layout' ) ) {

    function avozova_sidebar_get_layout( $context = '' ) {

        if ( ! avozova_sidebar_is_displayed( $context ) ) {
            return 'none';
        }

        $settings = avozova_sidebar_context_settings();

        if ( '' !== $context && isset( $settings[ $context ] ) ) {

            $layout = avozova_sidebar_normalize_layout(
                avozova_sidebar_get_theme_mod(
                    $settings[ $context ],
                    'default'
                )
            );

            if ( '' !== $layout ) {
                return $layout;
            }
        }

        $layout = avozova_sidebar_normalize_layout(
            avozova_sidebar_get_theme_mod(
                'avozova_sidebar_default_layout',
                ''
            )
        );

        return ( '' !== $layout ) ? $layout : 'right';
    }
}


/**
 * Should the template print the sidebar for this page type?
 *
 * @param string $context Page type ('blog', etc.).
 * @return bool
 */
if ( ! function_exists( 'avozova_has_sidebar' ) ) {

    function avozova_has_sidebar( $context = '' ) {

        return 'none' !== avozova_sidebar_get_layout( $context );
    }
}


/**
 * Sidebar width in percent from General > Sidebar.
 *
 * @return int
 */
if ( ! function_exists( 'avozova_sidebar_get_width' ) ) {

    function avozova_sidebar_get_width() {

        $width = avozova_sidebar_mod_is_set( 'avozova_sidebar_width' )
            ? absint( avozova_sidebar_get_theme_mod( 'avozova_sidebar_width', 30 ) )
            : 30;

        return min( 50, max( 20, $width ) );
    }
}


/**
 * Return the page-type exception class for a layout wrapper.
 *
 * Returns an empty string for Default, so General stays in charge.
 * A page or post that hides its own sidebar gets the "No Sidebar" class.
 *
 * @param string $context Page type ('blog', etc.).
 * @return string e.g. avozova-sidebar-layout-left
 */
if ( ! function_exists( 'avozova_sidebar_layout_class' ) ) {

    function avozova_sidebar_layout_class( $context ) {

        $settings = avozova_sidebar_context_settings();

        if ( ! isset( $settings[ $context ] ) ) {
            return '';
        }

        if ( ! avozova_sidebar_is_displayed( $context ) ) {
            return 'avozova-sidebar-layout-none';
        }

        $layout = avozova_sidebar_normalize_layout(
            avozova_sidebar_get_theme_mod(
                $settings[ $context ],
                'default'
            )
        );

        return ( '' !== $layout ) ? 'avozova-sidebar-layout-' . $layout : '';
    }
}


/**
 * Generate CSS for page-type sidebar layout exceptions.
 *
 * @param string $wrapper     Layout wrapper selector.
 * @param int    $desktop_min Desktop breakpoint.
 * @return string
 */
if ( ! function_exists( 'avozova_sidebar_exception_css' ) ) {

    function avozova_sidebar_exception_css( $wrapper, $desktop_min = 769 ) {

        $side  = $wrapper . '.avozova-sidebar-layout-%s > .avozova-sidebar';
        $width = avozova_sidebar_get_width();
        $css   = '';

        // General > No Sidebar: restore sidebar only for page-type exceptions.
        if ( 'none' === avozova_sidebar_get_layout( '' ) ) {

            $css .= sprintf( $side, 'left' )
                . ','
                . sprintf( $side, 'right' )
                . ','
                . sprintf( $side, 'bottom' )
                . '{display:flex !important;}';
        }

        // Desktop-only column layout and sidebar order.
        $css .= '@media (min-width:' . absint( $desktop_min ) . 'px){'

            . $wrapper
            . '.avozova-sidebar-layout-right{display:grid !important;grid-template-columns:minmax(0,1fr) '
            . $width
            . '% !important;}'

            . sprintf( $side, 'right' )
            . '{order:0 !important;}'

            . $wrapper
            . '.avozova-sidebar-layout-left{display:grid !important;grid-template-columns:'
            . $width
            . '% minmax(0,1fr) !important;}'

            . sprintf( $side, 'left' )
            . '{order:-1 !important;}'

            // Bottom: one column, sidebar under the content.
            . $wrapper
            . '.avozova-sidebar-layout-bottom{display:grid !important;grid-template-columns:minmax(0,1fr) !important;}'

            . sprintf( $side, 'bottom' )
            . '{order:0 !important;}'

            . '}';

        // None: one column.
        $css .= $wrapper
            . '.avozova-sidebar-layout-none{grid-template-columns:minmax(0,1fr) !important;}';

        return $css;
    }
}


/**
 * Sidebar Layout choices for the Customizer.
 *
 * @param string $none_key Key used for the No Sidebar card.
 * @return array
 */
if ( ! function_exists( 'avozova_sidebar_layout_choices' ) ) {

    function avozova_sidebar_layout_choices( $none_key = 'no' ) {

        $frame = '<rect x="1" y="1" width="34" height="22" rx="2" stroke="currentColor" stroke-width="2"/>';
        $open  = '<svg width="36" height="24" viewBox="0 0 36 24" fill="none">';

        return array(
            'default' => array(
                'label' => __( 'Default', 'avozova' ),
                'icon'  => $open . $frame . '<rect x="4" y="4" width="28" height="16" rx="1" fill="currentColor" fill-opacity="0.2"/></svg>',
            ),
            $none_key => array(
                'label' => __( 'No Sidebar', 'avozova' ),
                'icon'  => $open . $frame . '<line x1="1" y1="9" x2="35" y2="9" stroke="currentColor" stroke-width="2"/></svg>',
            ),
            'left' => array(
                'label' => __( 'Left Sidebar', 'avozova' ),
                'icon'  => $open . $frame . '<rect x="4" y="4" width="9" height="16" rx="1" fill="currentColor" fill-opacity="0.3"/><rect x="15" y="4" width="17" height="16" rx="1" fill="currentColor" fill-opacity="0.1"/></svg>',
            ),
            'right' => array(
                'label' => __( 'Right Sidebar', 'avozova' ),
                'icon'  => $open . $frame . '<rect x="4" y="4" width="17" height="16" rx="1" fill="currentColor" fill-opacity="0.1"/><rect x="23" y="4" width="9" height="16" rx="1" fill="currentColor" fill-opacity="0.3"/></svg>',
            ),
            'bottom' => array(
                'label' => __( 'Below Content', 'avozova' ),
                'icon'  => $open . $frame . '<rect x="4" y="4" width="28" height="9" rx="1" fill="currentColor" fill-opacity="0.1"/><rect x="4" y="15" width="28" height="5" rx="1" fill="currentColor" fill-opacity="0.3"/></svg>',
            ),
        );
    }
}


/* =========================================================
 * 3. TOP / BOTTOM SIDEBAR AREA SETTINGS
 * ========================================================= */

/**
 * Page type => Theme Mod IDs for Top / Bottom Sidebar options.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_sidebar_area_settings' ) ) {

    function avozova_sidebar_area_settings() {

        return apply_filters(
            'avozova_sidebar_area_settings',
            array(
                'single_post' => array(
                    'top'    => 'avozova_single_post_top_sidebar',
                    'bottom' => 'avozova_single_post_bottom_sidebar',
                ),
                'single_page' => array(
                    'top'    => 'avozova_single_page_top_sidebar',
                    'bottom' => 'avozova_single_page_bottom_sidebar',
                ),
                'search' => array(
                    'top'    => 'avozova_search_page_top_sidebar',
                    'bottom' => 'avozova_search_page_bottom_sidebar',
                ),
            )
        );
    }
}


/**
 * Check whether a page type has chosen to hide a sidebar area.
 *
 * @param string $area    'top' or 'bottom'.
 * @param string $context Page type.
 * @return bool
 */
if ( ! function_exists( 'avozova_sidebar_area_hidden' ) ) {

    function avozova_sidebar_area_hidden( $area, $context ) {

        $settings = avozova_sidebar_area_settings();

        if ( ! isset( $settings[ $context ][ $area ] ) ) {
            return false;
        }

        return 'hide' === sanitize_key(
            (string) avozova_sidebar_get_theme_mod(
                $settings[ $context ][ $area ],
                'default'
            )
        );
    }
}


/**
 * Generate CSS to hide Top / Bottom Sidebar areas for a page type.
 *
 * @param string $context    Page type.
 * @param string $body_class WordPress body class.
 * @return string
 */
if ( ! function_exists( 'avozova_sidebar_area_hide_css' ) ) {

    function avozova_sidebar_area_hide_css( $context, $body_class ) {

        $css = '';

        foreach ( array( 'top', 'bottom' ) as $area ) {

            if ( avozova_sidebar_area_hidden( $area, $context ) ) {

                $css .= 'body.'
                    . sanitize_html_class( $body_class )
                    . ' .avozova-'
                    . $area
                    . '-sidebar-wrapper{display:none !important;}';
            }
        }

        return $css;
    }
}


/**
 * Register Top / Bottom Sidebar Default / Hide controls.
 *
 * This requires the Avozova_Radio_2_Control class from the corresponding
 * Customizer control file.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $section      Section ID.
 * @param string               $prefix       Setting prefix.
 * @param int                  $priority     First radio priority.
 * @param int                  $step         Priority increment.
 * @return void
 */
if ( ! function_exists( 'avozova_sidebar_register_area_controls' ) ) {

    function avozova_sidebar_register_area_controls( $wp_customize, $section, $prefix, $priority = 40, $step = 10 ) {

        if ( ! class_exists( 'Avozova_Radio_2_Control' ) ) {
            return;
        }

        // Without the Pro plugin these options are not needed.
        if ( ! defined( 'AVOZOVA_PRO_VERSION' ) ) {
            return;
        }

        $choices = array(
            'default' => __( 'Default', 'avozova' ),
            'hide'    => __( 'Hide', 'avozova' ),
        );

        $areas = array(
            'top'    => __( 'Top Sidebar', 'avozova' ),
            'bottom' => __( 'Bottom Sidebar', 'avozova' ),
        );

        $index = 0;

        foreach ( $areas as $area => $label ) {

            // New Avozova Theme Mod ID.
            $id = $prefix . '_' . $area . '_sidebar';

            $wp_customize->add_setting(
                $id,
                array(
                    'default'           => 'default',
                    'sanitize_callback' => 'sanitize_key',
                )
            );

            $wp_customize->add_control(
                new Avozova_Radio_2_Control(
                    $wp_customize,
                    $id,
                    array(
                        'label'    => $label,
                        'section'  => $section,
                        'priority' => $priority + ( $index * $step ),
                        'choices'  => $choices,
                    )
                )
            );

            $index++;
        }
    }
}


/* =========================================================
 * 4. DYNAMIC CSS COLLECTOR
 * ========================================================= */

/**
 * Collect CSS from Main, Top, Section and Bottom Sidebar builders.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_sidebar_build_dynamic_css' ) ) {

    function avozova_sidebar_build_dynamic_css() {

        $builders = array(
            'avozova_main_sidebar_dynamic_css',
            'avozova_top_sidebar_dynamic_css',
            'avozova_section_sidebar_dynamic_css',
            'avozova_bottom_sidebar_dynamic_css',
        );

        $css = '';

        foreach ( $builders as $builder ) {

            if ( function_exists( $builder ) ) {
                $css .= (string) call_user_func( $builder );
            }
        }

        return $css;
    }
}


/* =========================================================
 * 5. DYNAMIC CSS OUTPUT
 * ========================================================= */

/**
 * Print the combined Sidebar dynamic CSS in wp_head.
 *
 * CSS is generated by the theme's own builders.
 * Dynamic values must be sanitized before being added to the CSS.
 *
 * @return void
 */
if ( ! function_exists( 'avozova_sidebar_print_dynamic_css' ) ) {

    function avozova_sidebar_print_dynamic_css() {

        $css = avozova_sidebar_build_dynamic_css();

        if ( '' === $css ) {
            return;
        }

        echo '<style id="avozova-sidebar-dynamic-css">' . "\n";
        echo wp_strip_all_tags( $css ) . "\n";
        echo "</style>\n";
    }
}

add_action( 'wp_head', 'avozova_sidebar_print_dynamic_css', 99 );