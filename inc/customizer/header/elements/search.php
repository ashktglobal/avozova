<?php
/**
 * File: inc/customizer/header/elements/search.php
 *
 * Avozova Theme - Header Search Element
 *
 * Uses Avozova_Drawer_Control inside the General tab for search configuration & visibility,
 * the reusable radio helper avozova_render_radio_field() (avozova-radio.php) for search style,
 * along with AVOZOVA_Customize_Slider_Control for icon size, and AVOZOVA_Color_Control for design.
 *
 * Search styles: slide, inline, dropdown, overlay.
 *
 * The form itself is printed with get_search_form() and its markup lives
 * in searchform.php (theme root), so plugins can filter it.
 *
 * Note: icon size and visibility CSS is printed by the dynamic CSS file
 * (avozova_generate_header_search_css). Colour CSS must be generated elsewhere.
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
 * 1. FRONT-END RENDERER
 *    Called by avozova_render_header_element() for 'search'
 * ========================================================= */

if ( ! function_exists( 'avozova_render_search' ) ) :

    function avozova_render_search() {
        $placeholder  = get_theme_mod( 'avozova_search_placeholder', __( 'Search...', 'avozova' ) );
        $search_style = avozova_search_sanitize_style( get_theme_mod( 'avozova_search_style', 'slide' ) );

        /* Unique ID: safe even if the search is printed twice (header + mobile menu) */
        $box_id = wp_unique_id( 'avozova-search-box-' );
        ?>
        <div class="avozova-search avozova-search-style-<?php echo esc_attr( $search_style ); ?>">

            <button
                class="avozova-search-toggle"
                type="button"
                aria-label="<?php esc_attr_e( 'Open Search', 'avozova' ); ?>"
                aria-expanded="false"
                aria-controls="<?php echo esc_attr( $box_id ); ?>"
            >
                <span class="avozova-search-icon" aria-hidden="true">
                    <svg
                        class="avozova-search-svg"
                        width="1em"
                        height="1em"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        focusable="false"
                    >
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                </span>
            </button>

            <?php
            /*
             * The box starts with aria-hidden="true". Your JS must set it to "false"
             * (and the toggle's aria-expanded to "true") when opening, and the closed
             * state in CSS should also use visibility:hidden so the input cannot be
             * reached with the keyboard while closed.
             */
            ?>
            <div
                id="<?php echo esc_attr( $box_id ); ?>"
                class="avozova-search-box"
                aria-hidden="true"
            >
                <?php if ( 'overlay' === $search_style ) : ?>
                    <button
                        class="avozova-search-close"
                        type="button"
                        aria-label="<?php esc_attr_e( 'Close Search', 'avozova' ); ?>"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                <?php endif; ?>

                <?php
                /*
                 * The form markup lives in searchform.php (theme root).
                 * get_search_form() keeps it filterable by plugins.
                 * The 'header' context prints the compact input used here.
                 */
                get_search_form(
                    array(
                        'avozova_context'     => 'header',
                        'avozova_placeholder' => $placeholder,
                        'aria_label'          => __( 'Search', 'avozova' ),
                    )
                );
                ?>
            </div>

        </div>
        <?php
    }

endif;


/* =========================================================
 * 2. SANITIZE HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_search_sanitize_style' ) ) {

    function avozova_search_sanitize_style( $value ) {
        $allowed = array( 'slide', 'inline', 'dropdown', 'overlay' );
        return in_array( $value, $allowed, true ) ? $value : 'slide';
    }
}

if ( ! function_exists( 'avozova_search_sanitize_visibility' ) ) {

    function avozova_search_sanitize_visibility( $value ) {
        return absint( $value ) ? 1 : 0;
    }
}

if ( ! function_exists( 'avozova_search_sanitize_size' ) ) {

    /* Icon size is kept between 10px and 60px (same as the slider range) */
    function avozova_search_sanitize_size( $value ) {
        $value = absint( $value );
        return max( 10, min( 60, $value ) );
    }
}


/* =========================================================
 * 3. SEARCH SECTION + CUSTOMIZER CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_search_customizer' ) ) {

    function avozova_register_search_customizer( $wp_customize ) {

        /* Double-run guard */
        static $done = false;
        if ( $done ) {
            return;
        }
        $done = true;

        $section_id = 'avozova_header_search';

        /* -----------------------------------------------------
         * SECTION
         * ----------------------------------------------------- */
        $wp_customize->add_section(
            $section_id,
            array(
                'title'    => __( 'Search', 'avozova' ),
                'priority' => 40,
            )
        );

        /* -----------------------------------------------------
         * TABS (General / Design)
         * ----------------------------------------------------- */
        $wp_customize->add_setting(
            'avozova_search_tab_state',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Tabs_Control(
                    $wp_customize,
                    'avozova_search_tab_state',
                    array(
                        'section'  => $section_id,
                        'settings' => array(
                            'avozova_search_tab_state',
                        ),
                        'tabs'     => array(
                            'general' => __( 'General', 'avozova' ),
                            'design'  => __( 'Design', 'avozova' ),
                        ),
                        'priority' => 5,
                    )
                )
            );
        }

        /* =====================================================
         * GENERAL TAB CONTROLS (tab => general)
         * ===================================================== */

        /* Settings for Drawer Content */
        $wp_customize->add_setting(
            'avozova_search_style',
            array(
                'default'           => 'slide',
                'sanitize_callback' => 'avozova_search_sanitize_style',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_setting(
            'avozova_search_placeholder',
            array(
                'default'           => __( 'Search...', 'avozova' ),
                'sanitize_callback' => 'sanitize_text_field',
                'transport'         => 'refresh',
            )
        );

        /* Visibility Setting for Drawer Control */
        $wp_customize->add_setting(
            'avozova_search_visibility',
            array(
                'default'           => 1,
                'sanitize_callback' => 'avozova_search_sanitize_visibility',
                'transport'         => 'refresh',
            )
        );

        /* Reusable Drawer Control (General Tab - Priority 10) */
        if ( class_exists( 'Avozova_Drawer_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Drawer_Control(
                    $wp_customize,
                    'avozova_search_drawer',
                    array(
                        'label'           => __( 'Search', 'avozova' ),
                        'section'         => $section_id,
                        'tab'             => 'general',
                        'priority'        => 10,
                        'show_gear'       => true,
                        'show_visibility' => true,
                        'settings'        => array(
                            'default' => 'avozova_search_visibility',
                        ),
                        'drawer_content'  => function() {

                            /* Search Style: reusable radio helper (avozova-radio.php) */
                            if ( function_exists( 'avozova_render_radio_field' ) ) {
                                avozova_render_radio_field(
                                    'avozova_search_style',
                                    array(
                                        'slide'    => __( 'Slide (Side Expand)', 'avozova' ),
                                        'inline'   => __( 'Inline Input Box', 'avozova' ),
                                        'dropdown' => __( 'Dropdown Panel (Below Icon)', 'avozova' ),
                                        'overlay'  => __( 'Fullscreen Overlay', 'avozova' ),
                                    ),
                                    __( 'Search Style', 'avozova' )
                                );
                            }
                            ?>

                            <div class="customize-control customize-control-text">
                                <label>
                                    <span class="customize-control-title"><?php esc_html_e( 'Placeholder Text', 'avozova' ); ?></span>
                                    <input type="text" data-customize-setting-link="avozova_search_placeholder" />
                                </label>
                            </div>
                            <?php
                        },
                    )
                )
            );
        }

        /* Search Icon Size (General Tab - Priority 20) */
        $wp_customize->add_setting(
            'avozova_search_size',
            array(
                'default'           => 18,
                'sanitize_callback' => 'avozova_search_sanitize_size',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_search_size',
                    array(
                        'label'       => __( 'Icon Size', 'avozova' ),
                        'section'     => $section_id,
                        'tab'         => 'general',
                        'priority'    => 20,
                        'input_attrs' => array(
                            'min'  => 10,
                            'max'  => 60,
                            'step' => 1,
                            'unit' => 'px',
                        ),
                    )
                )
            );
        } else {
            /* Fallback: core control. The custom 'tab' arg is not supported by core, so it is omitted. */
            $wp_customize->add_control(
                'avozova_search_size',
                array(
                    'type'        => 'number',
                    'section'     => $section_id,
                    'label'       => __( 'Icon Size (px)', 'avozova' ),
                    'priority'    => 20,
                    'input_attrs' => array(
                        'min'  => 10,
                        'max'  => 60,
                        'step' => 1,
                    ),
                )
            );
        }

        /* =====================================================
         * DESIGN TAB CONTROLS (tab => design)
         * Color options use priority 100+ so they sit after the
         * General tab controls. Each group = normal + hover color.
         * ===================================================== */

        $color_groups = array(
            array(
                'control'  => 'avozova_search_color',
                'hover'    => 'avozova_search_hover_color',
                'label'    => __( 'Icon Color', 'avozova' ),
                'priority' => 100,
            ),
            array(
                'control'  => 'avozova_search_bg_color',
                'hover'    => 'avozova_search_bg_hover_color',
                'label'    => __( 'Background Color', 'avozova' ),
                'priority' => 102,
            ),
            array(
                'control'  => 'avozova_search_border_color',
                'hover'    => 'avozova_search_border_hover_color',
                'label'    => __( 'Border Color', 'avozova' ),
                'priority' => 104,
            ),
        );

        foreach ( $color_groups as $group ) {

            $wp_customize->add_setting(
                $group['control'],
                array(
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_hex_color',
                    'transport'         => 'refresh',
                )
            );

            $wp_customize->add_setting(
                $group['hover'],
                array(
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_hex_color',
                    'transport'         => 'refresh',
                )
            );

            if ( class_exists( 'AVOZOVA_Color_Control' ) ) {
                $wp_customize->add_control(
                    new AVOZOVA_Color_Control(
                        $wp_customize,
                        $group['control'],
                        array(
                            'label'    => $group['label'],
                            'section'  => $section_id,
                            'tab'      => 'design',
                            'priority' => $group['priority'],
                            'settings' => array(
                                'color'       => $group['control'],
                                'hover_color' => $group['hover'],
                            ),
                        )
                    )
                );
            }
        }

    }
}

add_action( 'customize_register', 'avozova_register_search_customizer', 20 );