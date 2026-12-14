<?php
/**
 * File: inc/customizer/site-identity/site-identity.php
 *
 * Avozova - Site Identity Settings & Controls (General & Design Tabs Architecture)
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Dividers in this file use the reusable component:
 * inc/customizer/controls/avozova-divider.php
 * (avozova_add_divider_control). The old Avozova_Divider_Control class
 * and its dummy settings were removed.
 */


/* =========================================================
 * SANITIZE HELPERS
 * ========================================================= */

/**
 * Sanitize: device visibility ("desktop,tablet,mobile" whitelist).
 */
if ( ! function_exists( 'avozova_sanitize_device_visibility' ) ) {
    function avozova_sanitize_device_visibility( $value ) {
        $allowed = array( 'desktop', 'tablet', 'mobile' );
        $items   = array_map( 'trim', explode( ',', strtolower( (string) $value ) ) );
        $items   = array_values( array_intersect( $allowed, $items ) );

        return implode( ',', $items );
    }
}

/**
 * Sanitize: dimensions JSON (top/right/bottom/left/linked).
 */
if ( ! function_exists( 'avozova_sanitize_dimensions_json' ) ) {
    function avozova_sanitize_dimensions_json( $value ) {
        $default = '{"top":"0","right":"0","bottom":"0","left":"0","linked":"1"}';
        $data    = json_decode( (string) $value, true );

        if ( ! is_array( $data ) ) {
            return $default;
        }

        $out = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
            $out[ $side ] = isset( $data[ $side ] ) ? (string) intval( $data[ $side ] ) : '0';
        }

        $out['linked'] = ( ! empty( $data['linked'] ) && '0' !== (string) $data['linked'] ) ? '1' : '0';

        return wp_json_encode( $out );
    }
}

/**
 * Sanitize: Logo width (20 - 500 px).
 */
if ( ! function_exists( 'avozova_sanitize_logo_width' ) ) {
    function avozova_sanitize_logo_width( $value ) {
        return max( 20, min( 500, absint( $value ) ) );
    }
}

/**
 * Sanitize: Title font size (10 - 100 px).
 */
if ( ! function_exists( 'avozova_sanitize_title_font_size' ) ) {
    function avozova_sanitize_title_font_size( $value ) {
        return max( 10, min( 100, absint( $value ) ) );
    }
}

/**
 * Sanitize: Tagline font size (8 - 60 px).
 */
if ( ! function_exists( 'avozova_sanitize_tagline_font_size' ) ) {
    function avozova_sanitize_tagline_font_size( $value ) {
        return max( 8, min( 60, absint( $value ) ) );
    }
}


function avozova_site_identity_section_register( $wp_customize ) {

    /* =========================================================
     * 1. REGISTER DIRECT ROOT-LEVEL SECTION
     * ========================================================= */

    $wp_customize->add_section(
        'avozova_site_title_logo_section',
        array(
            'title'    => __( 'Site Title & Logo', 'avozova' ),
            'priority' => 20,
        )
    );


    /* =========================================================
     * 2. FORCE SITE ICON TO THE TOP (Priority 10)
     * ========================================================= */

    $site_icon_control = $wp_customize->get_control( 'site_icon' );

    if ( $site_icon_control ) {
        $site_icon_control->priority = 10;
        $site_icon_control->section  = 'title_tagline';
    }


    /* =========================================================
     * 3. SUB-PANEL TRIGGER CONTROL
     * ========================================================= */

    if ( class_exists( 'Avozova_SubPanel_Trigger_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_site_title_logo_trigger',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        $wp_customize->add_control(
            new Avozova_SubPanel_Trigger_Control(
                $wp_customize,
                'avozova_site_title_logo_trigger',
                array(
                    'label'       => __( 'Site Title & Logo', 'avozova' ),
                    'section'     => 'title_tagline',
                    'subpanel_id' => 'avozova_site_title_logo_section',
                    'priority'    => 20,
                )
            )
        );
    }


    /* =========================================================
     * 4. REUSABLE TABS CONTROL (General & Design)
     * ========================================================= */

    if ( class_exists( 'Avozova_Tabs_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_site_identity_tabs',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        $wp_customize->add_control(
            new Avozova_Tabs_Control(
                $wp_customize,
                'avozova_site_identity_tabs',
                array(
                    'section'  => 'avozova_site_title_logo_section',
                    'tabs'     => array(
                        'general' => __( 'General', 'avozova' ),
                        'design'  => __( 'Design', 'avozova' ),
                    ),
                    'priority' => 1,
                )
            )
        );
    }


    /* =========================================================
     * [GENERAL TAB CONTROLS] (Priority 10 to 45)
     * ========================================================= */


    /* ---------------------------------------------------------
     * 5. SITE TITLE (Priority 10)
     * --------------------------------------------------------- */

    $blogname_control = $wp_customize->get_control( 'blogname' );

    if ( $blogname_control ) {
        $blogname_control->section  = 'avozova_site_title_logo_section';
        $blogname_control->priority = 10;
    }


    /* ---------------------------------------------------------
     * 6. SITE TITLE DIVIDER (Priority 12)
     * --------------------------------------------------------- */

    if ( function_exists( 'avozova_add_divider_control' ) ) {

        avozova_add_divider_control(
            $wp_customize,
            'avozova_title_divider_setting',
            'avozova_site_title_logo_section',
            array( 'type' => 'solid' ),
            12
        );
    }


    /* ---------------------------------------------------------
     * 7. SITE TITLE DEVICE VISIBILITY (Priority 15)
     * Default: sabhi devices par dikhe.
     * transport 'refresh': front-end CSS '!important' use karti hai.
     * --------------------------------------------------------- */

    $wp_customize->add_setting(
        'avozova_site_title_visibility',
        array(
            'default'           => 'desktop,tablet,mobile',
            'sanitize_callback' => 'avozova_sanitize_device_visibility',
            'transport'         => 'refresh',
        )
    );

    if ( class_exists( 'Avozova_Device_Multi_Control' ) ) {

        $wp_customize->add_control(
            new Avozova_Device_Multi_Control(
                $wp_customize,
                'avozova_site_title_visibility',
                array(
                    'label'    => __( 'Site Title Visibility', 'avozova' ),
                    'section'  => 'avozova_site_title_logo_section',
                    'priority' => 15,
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 8. TAGLINE (Priority 20)
     * --------------------------------------------------------- */

    $blogdesc_control = $wp_customize->get_control( 'blogdescription' );

    if ( $blogdesc_control ) {
        $blogdesc_control->section  = 'avozova_site_title_logo_section';
        $blogdesc_control->priority = 20;
    }


    /* ---------------------------------------------------------
     * 9. TAGLINE DIVIDER (Priority 22)
     * --------------------------------------------------------- */

    if ( function_exists( 'avozova_add_divider_control' ) ) {

        avozova_add_divider_control(
            $wp_customize,
            'avozova_tagline_divider_setting',
            'avozova_site_title_logo_section',
            array( 'type' => 'solid' ),
            22
        );
    }


    /* ---------------------------------------------------------
     * 10. TAGLINE DEVICE VISIBILITY (Priority 25)
     * --------------------------------------------------------- */

    $wp_customize->add_setting(
        'avozova_tagline_visibility',
        array(
            'default'           => 'desktop,tablet,mobile',
            'sanitize_callback' => 'avozova_sanitize_device_visibility',
            'transport'         => 'refresh',
        )
    );

    if ( class_exists( 'Avozova_Device_Multi_Control' ) ) {

        $wp_customize->add_control(
            new Avozova_Device_Multi_Control(
                $wp_customize,
                'avozova_tagline_visibility',
                array(
                    'label'    => __( 'Tagline Visibility', 'avozova' ),
                    'section'  => 'avozova_site_title_logo_section',
                    'priority' => 25,
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 11. CUSTOM LOGO UPLOADER (Priority 30)
     * --------------------------------------------------------- */

    $logo_control = $wp_customize->get_control( 'custom_logo' );

    if ( $logo_control ) {
        $logo_control->section  = 'avozova_site_title_logo_section';
        $logo_control->priority = 30;
    } else {
        if ( ! $wp_customize->get_setting( 'custom_logo' ) ) {
            $wp_customize->add_setting(
                'custom_logo',
                array(
                    'default'           => '',
                    'sanitize_callback' => 'absint',
                    'transport'         => 'postMessage',
                    'theme_supports'    => array( 'custom-logo' ),
                )
            );
        }

        $logo_control = $wp_customize->get_control( 'custom_logo' );

        if ( ! $logo_control ) {
            $custom_logo_support = get_theme_support( 'custom-logo' );
            $custom_logo_args    = ( is_array( $custom_logo_support ) && isset( $custom_logo_support[0] ) && is_array( $custom_logo_support[0] ) ) ? $custom_logo_support[0] : array();

            $control_args = array(
                'label'       => __( 'Logo', 'avozova' ),
                'section'     => 'avozova_site_title_logo_section',
                'priority'    => 30,
                'flex_width'  => true,
                'flex_height' => true,
                'width'       => 400,
                'height'      => 100,
            );

            if ( isset( $custom_logo_args['width'] ) ) {
                $control_args['width'] = absint( $custom_logo_args['width'] );
            }

            if ( isset( $custom_logo_args['height'] ) ) {
                $control_args['height'] = absint( $custom_logo_args['height'] );
            }

            if ( isset( $custom_logo_args['flex-width'] ) ) {
                $control_args['flex_width'] = (bool) $custom_logo_args['flex-width'];
            }

            if ( isset( $custom_logo_args['flex-height'] ) ) {
                $control_args['flex_height'] = (bool) $custom_logo_args['flex-height'];
            }

            $wp_customize->add_control(
                new WP_Customize_Cropped_Image_Control(
                    $wp_customize,
                    'custom_logo',
                    $control_args
                )
            );
        }
    }


    /* ---------------------------------------------------------
     * 12. LOGO WIDTH SLIDER CONTROL (Priority 40)
     * --------------------------------------------------------- */

    $wp_customize->add_setting(
        'avozova_logo_width',
        array(
            'default'           => 150,
            'sanitize_callback' => 'avozova_sanitize_logo_width',
            'transport'         => 'postMessage',
        )
    );

    if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {

        $wp_customize->add_control(
            new Avozova_Customize_Slider_Control(
                $wp_customize,
                'avozova_logo_width',
                array(
                    'label'       => __( 'Logo Width', 'avozova' ),
                    'section'     => 'avozova_site_title_logo_section',
                    'priority'    => 40,
                    'input_attrs' => array(
                        'min'  => 20,
                        'max'  => 500,
                        'step' => 1,
                        'unit' => 'px',
                    ),
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 13. LOGO VISIBILITY (Priority 45)
     * --------------------------------------------------------- */

    $wp_customize->add_setting(
        'avozova_logo_visibility',
        array(
            'default'           => 'desktop,tablet,mobile',
            'sanitize_callback' => 'avozova_sanitize_device_visibility',
            'transport'         => 'refresh',
        )
    );

    if ( class_exists( 'Avozova_Device_Multi_Control' ) ) {

        $wp_customize->add_control(
            new Avozova_Device_Multi_Control(
                $wp_customize,
                'avozova_logo_visibility',
                array(
                    'label'    => __( 'Logo Visibility', 'avozova' ),
                    'section'  => 'avozova_site_title_logo_section',
                    'priority' => 45,
                )
            )
        );
    }


    /* =========================================================
     * [DESIGN TAB CONTROLS] (Priority 100 to 150)
     * Order: Title Color → Tagline Color → Logo Color → Font Sizes → Margin
     * ========================================================= */


    /* ---------------------------------------------------------
     * 14. TITLE COLOR (Priority 100)
     * --------------------------------------------------------- */

    if ( class_exists( 'Avozova_Color_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_site_title_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Avozova_Color_Control(
                $wp_customize,
                'avozova_site_title_color',
                array(
                    'label'    => __( 'Title Color', 'avozova' ),
                    'section'  => 'avozova_site_title_logo_section',
                    'priority' => 100,
                    'default'  => '',
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 15. TAGLINE COLOR (Priority 110)
     * --------------------------------------------------------- */

    if ( class_exists( 'Avozova_Color_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_tagline_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Avozova_Color_Control(
                $wp_customize,
                'avozova_tagline_color',
                array(
                    'label'    => __( 'Tagline Color', 'avozova' ),
                    'section'  => 'avozova_site_title_logo_section',
                    'priority' => 110,
                    'default'  => '',
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 16. LOGO COLOR (Priority 120)
     * --------------------------------------------------------- */

    if ( class_exists( 'Avozova_Color_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_logo_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Avozova_Color_Control(
                $wp_customize,
                'avozova_logo_color',
                array(
                    'label'    => __( 'Logo Color', 'avozova' ),
                    'section'  => 'avozova_site_title_logo_section',
                    'priority' => 120,
                    'default'  => '',
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 17. TITLE FONT SIZE (Priority 130)
     * --------------------------------------------------------- */

    if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_title_font_size',
            array(
                'default'           => 24,
                'sanitize_callback' => 'avozova_sanitize_title_font_size',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Avozova_Customize_Slider_Control(
                $wp_customize,
                'avozova_title_font_size',
                array(
                    'label'       => __( 'Title Font Size', 'avozova' ),
                    'section'     => 'avozova_site_title_logo_section',
                    'priority'    => 130,
                    'input_attrs' => array(
                        'min'  => 10,
                        'max'  => 100,
                        'step' => 1,
                        'unit' => 'px',
                    ),
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 18. TAGLINE FONT SIZE (Priority 140)
     * --------------------------------------------------------- */

    if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_tagline_font_size',
            array(
                'default'           => 14,
                'sanitize_callback' => 'avozova_sanitize_tagline_font_size',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Avozova_Customize_Slider_Control(
                $wp_customize,
                'avozova_tagline_font_size',
                array(
                    'label'       => __( 'Tagline Font Size', 'avozova' ),
                    'section'     => 'avozova_site_title_logo_section',
                    'priority'    => 140,
                    'input_attrs' => array(
                        'min'  => 8,
                        'max'  => 60,
                        'step' => 1,
                        'unit' => 'px',
                    ),
                )
            )
        );
    }


    /* ---------------------------------------------------------
     * 19. TYPOGRAPHY & MARGIN DIVIDER (Priority 145)
     * --------------------------------------------------------- */

    if ( function_exists( 'avozova_add_divider_control' ) ) {

        avozova_add_divider_control(
            $wp_customize,
            'avozova_typography_divider_setting',
            'avozova_site_title_logo_section',
            array( 'type' => 'solid' ),
            145
        );
    }


    /* ---------------------------------------------------------
     * 20. MARGIN / SPACING (Priority 150)
     * --------------------------------------------------------- */

    if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

        $wp_customize->add_setting(
            'avozova_site_identity_margin',
            array(
                'default'           => '{"top":"0","right":"0","bottom":"0","left":"0","linked":"1"}',
                'sanitize_callback' => 'avozova_sanitize_dimensions_json',
                'transport'         => 'postMessage',
            )
        );

        $wp_customize->add_control(
            new Avozova_Dimensions_Control(
                $wp_customize,
                'avozova_site_identity_margin',
                array(
                    'label'       => __( 'Margin', 'avozova' ),
                    'section'     => 'avozova_site_title_logo_section',
                    'priority'    => 150,
                    'input_attrs' => array(
                        'unit' => 'px',
                    ),
                )
            )
        );
    }
}

add_action(
    'customize_register',
    'avozova_site_identity_section_register',
    20
);