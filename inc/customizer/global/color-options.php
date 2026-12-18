<?php
/**
 * File: inc/customizer/global/color-options.php
 *
 * Avozova Theme Customizer - Color Options & Device Visibility
 *
 * NOTE: The text colors (Links + Hover, Headings, Body Text) are no longer
 * registered here. They now live in Global > Typography > Design tab
 * (typography-options.php), with the same setting and control IDs.
 *
 * NOTE: The device switcher control is a reusable component.
 * It lives in controls/avozova-device.php and is loaded by controls/loader.php.
 * Do not define it again in this file.
 *
 * NOTE: The Global Palette preset cards use the reusable Radio Cards control
 * (controls/avozova-radio-card.php). The presets are defined once, in
 * avozova_get_palette_presets(). Choosing a preset only changes the swatches
 * in the color popups (avozova_global_palette); the site colors are still
 * chosen by hand. The click is handled by the palette presets script.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * =========================================================
 * SANITIZE COLOR PALETTE
 *
 * Always returns a JSON string.
 * =========================================================
 */

if ( ! function_exists( 'avozova_sanitize_color_palette' ) ) {

    function avozova_sanitize_color_palette( $value ) {

        if ( is_string( $value ) ) {

            $decoded = json_decode( $value, true );

            if ( is_array( $decoded ) ) {
                $value = $decoded;
            }
        }

        if ( ! is_array( $value ) ) {
            return wp_json_encode( array() );
        }

        $sanitized = array();

        foreach ( $value as $key => $color ) {

            $clean_color = is_string( $color )
                ? sanitize_hex_color( $color )
                : '';

            $sanitized[ sanitize_key( $key ) ] =
                $clean_color ? $clean_color : '#000000';
        }

        return wp_json_encode( $sanitized );
    }
}


/**
 * =========================================================
 * GLOBAL PALETTE PRESETS
 *
 * The ONLY place where the presets are defined. The preset cards and the
 * default palette both read from here.
 *
 * All presets use the same 12-color order:
 *
 * 1. Background
 * 2. Surface
 * 3. Header
 * 4. Footer
 * 5. Border
 * 6. Border Hover
 * 7. Heading
 * 8. Text
 * 9. Link
 * 10. Primary
 * 11. Secondary
 * 12. White
 *
 * The Radio Cards control shows 2 to 6 cards
 * (Avozova_Radio_Cards_Control::MAX_CARDS). Keep this list within that limit.
 * =========================================================
 */

if ( ! function_exists( 'avozova_get_palette_presets' ) ) {

    function avozova_get_palette_presets() {

        return array(

            /* AVOZOVA - Official Brand Palette */
            'avozova' => array(
                'name'   => __( 'Avozova', 'avozova' ),
                'colors' => array(
                    '#EEF3F7',
                    '#F8FAFC',
                    '#D9E3EB',
                    '#D9E3EB',
                    '#D3DEE8',
                    '#D2DDE7',
                    '#1F2937',
                    '#475569',
                    '#3B82F6',
                    '#B87333',
                    '#B89B5E',
                    '#FFFFFF',
                ),
            ),

            /* DEFAULT - Clean & Professional */
            'default' => array(
                'name'   => __( 'Default', 'avozova' ),
                'colors' => array(
                    '#F5F5F5',
                    '#FFFFFF',
                    '#F0F0F0',
                    '#F0F0F0',
                    '#E5E7EB',
                    '#D1D5DB',
                    '#1D2327',
                    '#50575E',
                    '#0073AA',
                    '#0073AA',
                    '#9B51E0',
                    '#FFFFFF',
                ),
            ),

            /* OAK - Natural & Warm */
            'oak' => array(
                'name'   => __( 'Oak', 'avozova' ),
                'colors' => array(
                    '#F4F1EA',
                    '#FFFDF8',
                    '#E8E0D2',
                    '#E8E0D2',
                    '#D8CBB8',
                    '#BFAE95',
                    '#342F28',
                    '#62594D',
                    '#8B6F47',
                    '#6F7D4F',
                    '#B58B5B',
                    '#FFFFFF',
                ),
            ),

            /* VIOLA - Creative & Elegant */
            'viola' => array(
                'name'   => __( 'Viola', 'avozova' ),
                'colors' => array(
                    '#F5F3FF',
                    '#FFFFFF',
                    '#EDE9FE',
                    '#EDE9FE',
                    '#DDD6FE',
                    '#C4B5FD',
                    '#2E1065',
                    '#5B5475',
                    '#6366F1',
                    '#7C3AED',
                    '#A855F7',
                    '#FFFFFF',
                ),
            ),

            /* DARK - Modern Dark Interface */
            'dark' => array(
                'name'   => __( 'Dark', 'avozova' ),
                'colors' => array(
                    '#0F172A',
                    '#1E293B',
                    '#172033',
                    '#111827',
                    '#334155',
                    '#475569',
                    '#F8FAFC',
                    '#CBD5E1',
                    '#60A5FA',
                    '#3B82F6',
                    '#A78BFA',
                    '#FFFFFF',
                ),
            ),

            /* OCEAN - Fresh & Calm */
            'ocean' => array(
                'name'   => __( 'Ocean', 'avozova' ),
                'colors' => array(
                    '#EFF8F8',
                    '#F7FCFC',
                    '#D5ECEB',
                    '#D5ECEB',
                    '#C5DDDC',
                    '#A8CECB',
                    '#164E4A',
                    '#456B68',
                    '#0D9488',
                    '#0F766E',
                    '#14B8A6',
                    '#FFFFFF',
                ),
            ),

        );
    }
}


/**
 * Build the Radio Cards choices from the presets.
 *
 * Each card shows the preset name and its 12 color dots. The colors are also
 * printed on the input (data-avozova-values), where the palette presets script
 * reads them.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_palette_preset_choices' ) ) {

    function avozova_get_palette_preset_choices() {

        $choices = array();

        foreach ( avozova_get_palette_presets() as $key => $preset ) {

            $choices[ $key ] = array(
                'label'    => $preset['name'],
                'swatches' => $preset['colors'],
                'data'     => array(
                    'colors' => $preset['colors'],
                ),
            );
        }

        return $choices;
    }
}


/**
 * =========================================================
 * REGISTER COLOR OPTIONS
 * =========================================================
 */

function avozova_register_color_options( $wp_customize ) {


    /**
     * ---------------------------------------------------------
     * COLORS SECTION
     * ---------------------------------------------------------
     */

    $wp_customize->add_section(
        'avozova_colors_section',
        array(

            'title' =>
                __( 'Colors', 'avozova' ),

            /*
             * Must match the Global Panel ID registered
             * in the current global/loader.php.
             */
            'panel' =>
                'avozova_global_panel',

            'priority' =>
                20,

        )
    );


    /**
     * ---------------------------------------------------------
     * GLOBAL PALETTE PRESET (Radio Cards)
     *
     * Saves the preset key (for example "oak"), not the colors.
     * The colors are saved in avozova_global_palette below.
     * ---------------------------------------------------------
     */

    $palette_presets = avozova_get_palette_presets();

    if ( function_exists( 'avozova_add_radio_cards' ) ) {

        avozova_add_radio_cards(
            $wp_customize,
            'avozova_global_palette_preset',
            array(
                'section'  => 'avozova_colors_section',
                'label'    => __( 'Global Palette', 'avozova' ),
                'default'  => 'avozova',
                'choices'  => avozova_get_palette_preset_choices(),
                'priority' => 1,
            )
        );
    }


    /**
     * ---------------------------------------------------------
     * GLOBAL PALETTE
     *
     * Default palette is the Avozova preset (all 12 brand colors).
     * ---------------------------------------------------------
     */

    $wp_customize->add_setting(
        'avozova_global_palette',
        array(

            'default' =>
                wp_json_encode( $palette_presets['avozova']['colors'] ),

            'sanitize_callback' =>
                'avozova_sanitize_color_palette',

            'transport' =>
                'refresh',

        )
    );


    /**
     * ---------------------------------------------------------
     * COLOR CONTROLS
     *
     * Every color has its own label, default and priority.
     *
     * Dual controls:
     * Normal + Hover/Focus.
     *
     * Responsive controls:
     * Desktop / Tablet / Mobile.
     *
     * Responsive is not combined with hover on the same control.
     *
     * Gradient box ('gradient_setting'):
     * The Gradient box takes the Hover slot of the row:
     *   [Normal] [Gradient] [↺]
     * Normal, Hover and Gradient are never together, so a color has
     * either a 'hover_setting' or a 'gradient_setting', never both.
     *
     * Free theme: only Site Background gets a gradient. Avozova Pro turns
     * it on for more colors (for example Surface) through the
     * 'avozova_color_controls' filter below, by setting their
     * 'gradient_setting'. Each gradient goes to its OWN CSS variable
     * (…-image) and is printed only as a background-image over that
     * color's background-color (inc/dynamic-css/global/color-options.php).
     * The color variables themselves stay solid colors, so every rule that
     * uses them in color / border-color properties keeps working.
     * Accent and Borders stay solid (no background use).
     *
     * Gradient settings: '<gradient_setting>' (+ '_tablet' / '_mobile'
     * when responsive), default '' (no gradient), sanitized by
     * avozova_sanitize_gradient() (inc/shared/avozova-sanitize.php).
     * ---------------------------------------------------------
     */

    $color_controls = array(

        'avozova_site_background' => array(
            'label'            => __( 'Site Background', 'avozova' ),
            'default'          => '#EEF3F7', // Matches --avozova-color-bg in style.css.
            'priority'         => 10,
            'hover_setting'    => '',
            'hover_default'    => '',
            'gradient_setting' => 'avozova_site_background_gradient',
            'responsive'       => true,
        ),

        'avozova_content_background' => array(
            'label'            => __( 'Surface Color', 'avozova' ),
            'default'          => '#F8FAFC', // Matches --avozova-color-surface in style.css.
            'priority'         => 20,
            'hover_setting'    => '',
            'hover_default'    => '',
            'gradient_setting' => '',
            'responsive'       => true,
        ),

        'avozova_border_color' => array(
            'label'            => __( 'Borders', 'avozova' ),
            'default'          => '#D3DEE8', // Matches --avozova-color-border in style.css.
            'priority'         => 30,
            'hover_setting'    => 'avozova_border_focus_color',
            'hover_default'    => '#0073aa',
            'gradient_setting' => '',
        ),

        'avozova_accent_color' => array(
            'label'            => __( 'Accent', 'avozova' ),
            'default'          => '#0073aa',
            'priority'         => 40,
            'hover_setting'    => '',
            'hover_default'    => '',
            'gradient_setting' => '',
            'responsive'       => true,
        ),

    );


    /**
     * Filter the Global > Colors controls before they are registered.
     *
     * Avozova Pro uses it to give more colors a Gradient box
     * (inc/customizer/global/color-options.php in the Pro plugin).
     * Every entry keeps the keys above: label, default, priority,
     * hover_setting, hover_default, gradient_setting, responsive.
     *
     * @param array $color_controls Setting ID => control data.
     */
    $filtered_controls = apply_filters( 'avozova_color_controls', $color_controls );

    // A wrong filter result never removes the theme's own colors.
    if ( is_array( $filtered_controls ) ) {
        $color_controls = $filtered_controls;
    }


    /**
     * ---------------------------------------------------------
     * REGISTER COLOR SETTINGS & CONTROLS
     * ---------------------------------------------------------
     */

    // Reusable color control; fallback to WordPress color picker.
    $color_control_class = class_exists( 'Avozova_Color_Control' )
        ? 'Avozova_Color_Control'
        : 'WP_Customize_Color_Control';


    foreach ( $color_controls as $setting_id => $data ) {

        /*
         * Gradient box only without Hover (never Normal + Hover + Gradient).
         */

        $has_gradient = ! empty( $data['gradient_setting'] )
            && empty( $data['hover_setting'] );


        /**
         * Register Hover / Focus Setting First.
         */

        if ( ! empty( $data['hover_setting'] ) ) {

            $wp_customize->add_setting(
                $data['hover_setting'],
                array(

                    'default' =>
                        $data['hover_default'],

                    'sanitize_callback' =>
                        'sanitize_hex_color',

                    'transport' =>
                        'refresh',

                )
            );
        }


        /**
         * Register Main Color Setting.
         */

        $wp_customize->add_setting(
            $setting_id,
            array(

                'default' =>
                    $data['default'],

                'sanitize_callback' =>
                    'sanitize_hex_color',

                'transport' =>
                    'refresh',

            )
        );


        /**
         * Register Responsive Settings.
         */

        $is_responsive = ! empty( $data['responsive'] )
            && empty( $data['hover_setting'] )
            && function_exists( 'avozova_add_responsive_color_settings' );

        if ( $is_responsive ) {

            avozova_add_responsive_color_settings(
                $wp_customize,
                $setting_id
            );
        }


        /**
         * Register Gradient Settings (Desktop, then Tablet / Mobile).
         *
         * Default '' = no gradient. Tablet / Mobile: '' inherits the
         * larger device, 'none' = no gradient on that device.
         */

        if ( $has_gradient ) {

            $wp_customize->add_setting(
                $data['gradient_setting'],
                array(

                    'default' =>
                        '',

                    'sanitize_callback' =>
                        'avozova_sanitize_gradient',

                    'transport' =>
                        'refresh',

                )
            );

            if ( $is_responsive ) {

                avozova_add_responsive_color_settings(
                    $wp_customize,
                    $data['gradient_setting'],
                    'avozova_sanitize_gradient'
                );
            }
        }


        /**
         * Prepare Control Arguments.
         */

        $control_args = array(

            'label' =>
                $data['label'],

            'section' =>
                'avozova_colors_section',

            'priority' =>
                $data['priority'],

            'default' =>
                $data['default'],

        );


        if ( ! empty( $data['hover_setting'] ) ) {

            $control_args['setting_hover'] =
                $data['hover_setting'];
        }


        if ( $is_responsive ) {

            $control_args['setting_tablet'] =
                $setting_id . '_tablet';

            $control_args['setting_mobile'] =
                $setting_id . '_mobile';
        }


        if ( $has_gradient ) {

            $control_args['setting_gradient'] =
                $data['gradient_setting'];

            if ( $is_responsive ) {

                $control_args['setting_gradient_tablet'] =
                    $data['gradient_setting'] . '_tablet';

                $control_args['setting_gradient_mobile'] =
                    $data['gradient_setting'] . '_mobile';
            }
        }


        /**
         * Register Color Control.
         */

        $wp_customize->add_control(
            new $color_control_class(
                $wp_customize,
                $setting_id,
                $control_args
            )
        );
    }


    /**
     * ---------------------------------------------------------
     * DEVICE VISIBILITY
     *
     * Uses the existing reusable device control.
     * ---------------------------------------------------------
     */

    if (
        class_exists( 'Avozova_Customize_Device_Visibility_Control' ) &&
        function_exists( 'avozova_get_choice_sanitizer' ) &&
        function_exists( 'avozova_get_device_definitions' )
    ) {

        $wp_customize->add_setting(
            'avozova_colors_device_visibility',
            array(

                'default' =>
                    'desktop',

                'sanitize_callback' =>
                    avozova_get_choice_sanitizer(
                        avozova_get_device_definitions(),
                        'desktop'
                    ),

                'transport' =>
                    'refresh',

            )
        );


        $wp_customize->add_control(
            new Avozova_Customize_Device_Visibility_Control(
                $wp_customize,
                'avozova_colors_device_visibility',
                array(

                    'label' =>
                        __( 'Device Visibility', 'avozova' ),

                    'section' =>
                        'avozova_colors_section',

                    'priority' =>
                        120,

                )
            )
        );
    }
}


add_action(
    'customize_register',
    'avozova_register_color_options'
);