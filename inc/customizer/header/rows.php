<?php
/**
 * Avozova Theme - Header Rows
 *
 * File: inc/customizer/header/rows.php
 *
 * Header row settings and Customizer controls.
 *
 * Handles:
 * - Above Header
 * - Primary Header
 * - Below Header
 *
 * Design tab (all four-sided options use the reusable Avozova_Dimensions_Control):
 * - Background Color, Border Color
 * - Margin, Padding
 * - Border Width (top / right / bottom / left)
 * - Border Radius (top-left / top-right / bottom-right / bottom-left)
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. HEADER ROW CONFIGURATION
 * ========================================================= */

/**
 * Returns the available Header rows.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_header_rows' ) ) :

    function avozova_get_header_rows() {

        return array(
            'above'   => array(
                'title'    => __( 'Above Header Settings', 'avozova' ),
                'priority' => 20,
            ),
            'primary' => array(
                'title'    => __( 'Primary Header Settings', 'avozova' ),
                'priority' => 30,
            ),
            'below'   => array(
                'title'    => __( 'Below Header Settings', 'avozova' ),
                'priority' => 40,
            ),
        );
    }

endif;


/* =========================================================
 * 2. ROW SETTINGS DEFAULTS
 * ========================================================= */

/**
 * Returns default settings for a Header row.
 *
 * Border Width and Border Radius are stored as a JSON string
 * (top, right, bottom, left, unit, linked), the same format
 * as Padding and Margin.
 *
 * Border Width default: 1px on the bottom side only. This is the
 * same border that style.css draws by default, so the Customizer
 * control shows what the frontend really displays. The footer rows
 * use the mirror default (1px on the top side).
 *
 * @param string $row_id Header row ID.
 * @return array
 */
if ( ! function_exists( 'avozova_get_row_settings' ) ) :

    function avozova_get_row_settings( $row_id ) {

        $defaults = array(
            'height'                  => 90,
            'width_mode'              => 'full',
            'design_background_color' => '',
            'design_border_color'     => '',
            'design_border_width'     => wp_json_encode(
                array(
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 1,
                    'left'   => 0,
                    'unit'   => 'px',
                    'linked' => '0',
                )
            ),
            'design_border_radius'    => wp_json_encode(
                array(
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                    'unit'   => 'px',
                    'linked' => '1',
                )
            ),
            'design_padding'          => wp_json_encode(
                array(
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                    'unit'   => 'px',
                    'linked' => '1',
                )
            ),
            'design_margin'           => wp_json_encode(
                array(
                    'top'    => 0,
                    'right'  => 0,
                    'bottom' => 0,
                    'left'   => 0,
                    'unit'   => 'px',
                    'linked' => '1',
                )
            ),
            'device_visibility'       => array(
                'desktop' => true,
                'tablet'  => true,
                'mobile'  => true,
            ),
        );

        $settings = array();

        foreach ( $defaults as $key => $default ) {

            $option_name = 'avozova_header_' . $row_id . '_' . $key;

            $settings[ $key ] = get_theme_mod(
                $option_name,
                $default
            );
        }

        /*
         * Normalize device visibility so frontend code
         * always receives the same structure.
         */
        if ( ! is_array( $settings['device_visibility'] ) ) {

            $settings['device_visibility'] = array(
                'desktop' => true,
                'tablet'  => true,
                'mobile'  => true,
            );
        }

        return $settings;
    }

endif;


/* =========================================================
 * 2b. SANITIZE CALLBACKS (Border Width, Border Radius)
 * ========================================================= */

if ( ! function_exists( 'avozova_header_row_clean_dimensions' ) ) :

    /**
     * Cleans a four-sided dimensions value and returns it as a JSON string.
     *
     * Accepts an array, a JSON string, or (only when $legacy_to_bottom is true)
     * a plain number. A plain number is the old single Border Width value,
     * which was drawn on the bottom side only, so it becomes the bottom value.
     *
     * Every side must be numeric (or empty). Values are rounded and clamped
     * between 0 and $max, so exponent notation like 1e25 can never reach the CSS.
     * The unit must be one of $allowed_units, otherwise the first one is used.
     *
     * @param mixed    $value            Raw value.
     * @param int      $max              Highest allowed number per side.
     * @param string[] $allowed_units    Allowed CSS units.
     * @param bool     $legacy_to_bottom Whether a plain number is the old bottom-only width.
     * @return string JSON string.
     */
    function avozova_header_row_clean_dimensions( $value, $max, $allowed_units, $legacy_to_bottom ) {

        if ( is_string( $value ) ) {

            $decoded = json_decode( $value, true );

            if ( is_array( $decoded ) ) {
                $value = $decoded;
            }
        }

        if ( $legacy_to_bottom && is_numeric( $value ) ) {

            $value = array(
                'bottom' => $value,
                'unit'   => 'px',
            );
        }

        if ( ! is_array( $value ) ) {
            $value = array();
        }

        $unit = isset( $value['unit'] ) ? (string) $value['unit'] : '';

        if ( ! in_array( $unit, $allowed_units, true ) ) {
            $unit = $allowed_units[0];
        }

        $result = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $raw = isset( $value[ $side ] ) ? trim( (string) $value[ $side ] ) : '';

            if ( '' === $raw || ! is_numeric( $raw ) ) {
                $result[ $side ] = '';
                continue;
            }

            $number          = round( max( 0, min( $max, (float) $raw ) ), 2 );
            $result[ $side ] = (string) $number;
        }

        $result['unit']   = $unit;
        $result['linked'] = ( isset( $value['linked'] ) && '1' === (string) $value['linked'] ) ? '1' : '0';

        return wp_json_encode( $result );
    }

endif;


if ( ! function_exists( 'avozova_sanitize_header_row_border_width' ) ) :

    /**
     * Border Width: 0 to 20 per side, units px / em / rem.
     * A single plain number is kept as the bottom width.
     *
     * @param mixed $value Raw value.
     * @return string JSON string.
     */
    function avozova_sanitize_header_row_border_width( $value ) {

        return avozova_header_row_clean_dimensions(
            $value,
            20,
            array( 'px', 'em', 'rem' ),
            true
        );
    }

endif;


if ( ! function_exists( 'avozova_sanitize_header_row_border_radius' ) ) :

    /**
     * Border Radius: 0 to 1000 per corner, units px / em / rem / %.
     * Control sides map to corners: top = top-left, right = top-right,
     * bottom = bottom-right, left = bottom-left.
     *
     * @param mixed $value Raw value.
     * @return string JSON string.
     */
    function avozova_sanitize_header_row_border_radius( $value ) {

        return avozova_header_row_clean_dimensions(
            $value,
            1000,
            array( 'px', 'em', 'rem', '%' ),
            false
        );
    }

endif;


/* =========================================================
 * 3. REGISTER ROW SETTINGS CONTROLS
 * ========================================================= */

/**
 * Register Customizer controls for a Header row.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 * @param string              $row_id        Header row ID.
 * @param string              $section_id    Customizer section ID.
 * @return void
 */
if ( ! function_exists( 'avozova_register_row_settings_controls' ) ) :

    function avozova_register_row_settings_controls(
        $wp_customize,
        $row_id,
        $section_id
    ) {

        $prefix = 'avozova_header_' . $row_id . '_';


        /* =====================================================
         * 3.1 TAB STATE
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'tab_state',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_key',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Tabs_Control(
                    $wp_customize,
                    $prefix . 'tab_state',
                    array(
                        'section' => $section_id,
                        'label'   => '',
                        'tabs'    => array(
                            'general' => __( 'General', 'avozova' ),
                            'design'  => __( 'Design', 'avozova' ),
                        ),
                    )
                )
            );
        }


        /* =====================================================
         * 3.2 GENERAL - HEIGHT
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'height',
            array(
                'default'           => 90,
                'sanitize_callback' => 'absint',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    $prefix . 'height',
                    array(
                        'section'     => $section_id,
                        'label'       => __( 'Height', 'avozova' ),
                        'input_attrs' => array(
                            'min'  => 30,
                            'max'  => 200,
                            'step' => 1,
                        ),
                    )
                )
            );

        } else {

            $wp_customize->add_control(
                $prefix . 'height',
                array(
                    'section'     => $section_id,
                    'type'        => 'number',
                    'label'       => __( 'Height', 'avozova' ),
                    'input_attrs' => array(
                        'min'  => 30,
                        'max'  => 200,
                        'step' => 1,
                    ),
                )
            );
        }


        /* =====================================================
         * 3.3 GENERAL - WIDTH
         *
         * Uses the reusable 2-button segmented radio control
         * (Avozova_Radio_2_Control). Saved values stay the same:
         * 'full' and 'content'.
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'width_mode',
            array(
                'default'           => 'full',
                'sanitize_callback' => 'sanitize_key',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Radio_2_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Radio_2_Control(
                    $wp_customize,
                    $prefix . 'width_mode',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Width', 'avozova' ),
                        'choices' => array(
                            'full'    => __( 'Full Width', 'avozova' ),
                            'content' => __( 'Content Width', 'avozova' ),
                        ),
                    )
                )
            );

        } else {

            $wp_customize->add_control(
                $prefix . 'width_mode',
                array(
                    'section' => $section_id,
                    'type'    => 'radio',
                    'label'   => __( 'Width', 'avozova' ),
                    'choices' => array(
                        'full'    => __( 'Full Width', 'avozova' ),
                        'content' => __( 'Content Width', 'avozova' ),
                    ),
                )
            );
        }


        /* =====================================================
         * 3.4 GENERAL - DEVICE VISIBILITY
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'device_visibility',
            array(
                'default'           => array(
                    'desktop' => true,
                    'tablet'  => true,
                    'mobile'  => true,
                ),
                'sanitize_callback' => function ( $value ) {

                    $defaults = array(
                        'desktop' => true,
                        'tablet'  => true,
                        'mobile'  => true,
                    );

                    if ( ! is_array( $value ) ) {
                        return $defaults;
                    }

                    return array(
                        'desktop' => ! empty( $value['desktop'] ),
                        'tablet'  => ! empty( $value['tablet'] ),
                        'mobile'  => ! empty( $value['mobile'] ),
                    );
                },
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Device_Multi_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Device_Multi_Control(
                    $wp_customize,
                    $prefix . 'device_visibility',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Device Visibility', 'avozova' ),
                    )
                )
            );
        }


        /* =====================================================
         * DESIGN TAB ORDER:
         * colours first, then Margin above Padding, then the
         * border options together (Border Width, Border Radius).
         * ===================================================== */


        /* =====================================================
         * 3.5 DESIGN - BACKGROUND COLOR
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'design_background_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    $prefix . 'design_background_color',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Background Color', 'avozova' ),
                    )
                )
            );

        } elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    $prefix . 'design_background_color',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Background Color', 'avozova' ),
                    )
                )
            );
        }


        /* =====================================================
         * 3.6 DESIGN - BORDER COLOR
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'design_border_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    $prefix . 'design_border_color',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Border Color', 'avozova' ),
                    )
                )
            );

        } elseif ( class_exists( 'WP_Customize_Color_Control' ) ) {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    $prefix . 'design_border_color',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Border Color', 'avozova' ),
                    )
                )
            );
        }


        /* =====================================================
         * 3.7 DESIGN - MARGIN
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'design_margin',
            array(
                'default'           => wp_json_encode(
                    array(
                        'top'    => 0,
                        'right'  => 0,
                        'bottom' => 0,
                        'left'   => 0,
                        'unit'   => 'px',
                        'linked' => '1',
                    )
                ),
                'sanitize_callback' => 'sanitize_text_field',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    $prefix . 'design_margin',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Margin', 'avozova' ),
                    )
                )
            );
        }


        /* =====================================================
         * 3.8 DESIGN - PADDING
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'design_padding',
            array(
                'default'           => wp_json_encode(
                    array(
                        'top'    => 0,
                        'right'  => 0,
                        'bottom' => 0,
                        'left'   => 0,
                        'unit'   => 'px',
                        'linked' => '1',
                    )
                ),
                'sanitize_callback' => 'sanitize_text_field',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    $prefix . 'design_padding',
                    array(
                        'section' => $section_id,
                        'label'   => __( 'Padding', 'avozova' ),
                    )
                )
            );
        }


        /* =====================================================
         * 3.9 DESIGN - BORDER WIDTH (reusable Dimensions control)
         *
         * Four sides (top, right, bottom, left). A single plain
         * number is understood too: it becomes the bottom width.
         *
         * Default: 1px on the bottom side, the same as the default
         * border in style.css (the footer rows use the top side).
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'design_border_width',
            array(
                'default'           => wp_json_encode(
                    array(
                        'top'    => 0,
                        'right'  => 0,
                        'bottom' => 1,
                        'left'   => 0,
                        'unit'   => 'px',
                        'linked' => '0',
                    )
                ),
                'sanitize_callback' => 'avozova_sanitize_header_row_border_width',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    $prefix . 'design_border_width',
                    array(
                        'section'     => $section_id,
                        'label'       => __( 'Border Width', 'avozova' ),
                        'input_attrs' => array(
                            'unit' => 'px',
                        ),
                    )
                )
            );
        }


        /* =====================================================
         * 3.10 DESIGN - BORDER RADIUS (reusable Dimensions control)
         *
         * Four corners. Control sides map to corners:
         * top = top-left, right = top-right,
         * bottom = bottom-right, left = bottom-left.
         * ===================================================== */

        $wp_customize->add_setting(
            $prefix . 'design_border_radius',
            array(
                'default'           => wp_json_encode(
                    array(
                        'top'    => 0,
                        'right'  => 0,
                        'bottom' => 0,
                        'left'   => 0,
                        'unit'   => 'px',
                        'linked' => '1',
                    )
                ),
                'sanitize_callback' => 'avozova_sanitize_header_row_border_radius',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    $prefix . 'design_border_radius',
                    array(
                        'section'     => $section_id,
                        'label'       => __( 'Border Radius', 'avozova' ),
                        'input_attrs' => array(
                            'unit' => 'px',
                        ),
                    )
                )
            );
        }
    }

endif;


/* =========================================================
 * 4. HEADER ROW CUSTOMIZER SECTIONS
 * ========================================================= */

/**
 * Register Header row Customizer sections.
 *
 * The main "avozova_header" object is a section, not a panel.
 * Therefore row sections are registered independently.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 * @return void
 */
if ( ! function_exists( 'avozova_register_header_rows_customizer' ) ) :

    function avozova_register_header_rows_customizer( $wp_customize ) {

        $rows = avozova_get_header_rows();

        /*
         * Only attach the row sections to avozova_header when
         * avozova_header is actually registered as a panel.
         */
        $has_header_panel = (bool) $wp_customize->get_panel(
            'avozova_header'
        );


        foreach ( $rows as $row_id => $row ) {

            $section_id =
                'avozova_header_' .
                $row_id .
                '_header';

            $section_args = array(
                'title'    => $row['title'],
                'priority' => $row['priority'],
            );

            if ( $has_header_panel ) {
                $section_args['panel'] = 'avozova_header';
            }

            $wp_customize->add_section(
                $section_id,
                $section_args
            );

            avozova_register_row_settings_controls(
                $wp_customize,
                $row_id,
                $section_id
            );
        }
    }

endif;