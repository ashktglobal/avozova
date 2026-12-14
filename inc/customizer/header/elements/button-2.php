<?php
/**
 * File: inc/customizer/header/elements/button-2.php
 *
 * Avozova Theme - Header Button 2 Element
 *
 * Contains BOTH parts of the element:
 *  1. Front-end render function called by renderer.php (avozova_render_header_button_2)
 *  2. Customizer section + controls (gear opens this section)
 *
 * Section ID must match builder.php gear link:
 * 'avozova_header_' . 'button_2' = avozova_header_button_2
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
 * 1. FRONT-END RENDERER
 *    Called by renderer.php when case is 'button_2'
 * ========================================================= */

if ( ! function_exists( 'avozova_render_header_button_2' ) ) :

    function avozova_render_header_button_2() {
        $text       = get_theme_mod( 'avozova_header_button_2_text', __( 'Button 2', 'avozova' ) );
        $url        = get_theme_mod( 'avozova_header_button_2_url', home_url( '/' ) );
        $target     = get_theme_mod( 'avozova_header_button_2_target', false );
        $font_size  = get_theme_mod( 'avozova_header_button_2_font_size', 14 );
        $text_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_button_2_text_color', '' ) );
        $bg_color   = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_button_2_bg_color', '' ) );
        $text_hover = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_button_2_text_hover_color', '' ) );
        $bg_hover   = sanitize_hex_color( (string) get_theme_mod( 'avozova_header_button_2_bg_hover_color', '' ) );

        if ( empty( $text ) && ! is_customize_preview() ) {
            return;
        }

        /* Build inline styles from customizer settings (only valid values are added) */
        $styles = array();
        if ( $font_size ) {
            $styles[] = 'font-size:' . absint( $font_size ) . 'px';
        }
        if ( $text_color ) {
            $styles[] = '--avozova-btn-2-text-color:' . $text_color;
        }
        if ( $bg_color ) {
            $styles[] = '--avozova-btn-2-bg-color:' . $bg_color;
        }
        if ( $text_hover ) {
            $styles[] = '--avozova-btn-2-text-hover:' . $text_hover;
        }
        if ( $bg_hover ) {
            $styles[] = '--avozova-btn-2-bg-hover:' . $bg_hover;
        }

        $style_value = implode( ';', $styles );
        ?>
        <div class="avozova-header-button-2-wrap">
            <a
                href="<?php echo esc_url( $url ); ?>"
                class="avozova-button avozova-button-2"
                <?php if ( '' !== $style_value ) : ?>
                    style="<?php echo esc_attr( $style_value ); ?>"
                <?php endif; ?>
                <?php if ( $target ) : ?>
                    target="_blank" rel="noopener noreferrer"
                <?php endif; ?>
            >
                <?php echo esc_html( $text ); ?>
            </a>
        </div>
        <?php
    }

endif;


/* =========================================================
 * 2. BUTTON 2 SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_header_button_2_customizer' ) ) {

    function avozova_register_header_button_2_customizer( $wp_customize ) {

        /* Double-run guard */
        static $done = false;
        if ( $done ) {
            return;
        }
        $done = true;

        $section_id = 'avozova_header_button_2';

        /* -----------------------------------------------------
         * SECTION
         * ----------------------------------------------------- */
        $wp_customize->add_section(
            $section_id,
            array(
                'title'    => __( 'Button 2', 'avozova' ),
                'priority' => 51,
            )
        );

        /* -----------------------------------------------------
         * TABS (General / Design)
         * ----------------------------------------------------- */
        $wp_customize->add_setting(
            'avozova_header_button_2_tab_state',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Tabs_Control(
                    $wp_customize,
                    'avozova_header_button_2_tab_state',
                    array(
                        'section'  => $section_id,
                        'settings' => array(
                            'avozova_header_button_2_tab_state',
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
         * GENERAL TAB (priority 10 - 90)
         * ===================================================== */

        /* Button Text */
        $wp_customize->add_setting(
            'avozova_header_button_2_text',
            array(
                'default'           => __( 'Button 2', 'avozova' ),
                'sanitize_callback' => 'sanitize_text_field',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_header_button_2_text',
            array(
                'type'     => 'text',
                'section'  => $section_id,
                'label'    => __( 'Button Text', 'avozova' ),
                'priority' => 10,
            )
        );

        /* Button URL */
        $wp_customize->add_setting(
            'avozova_header_button_2_url',
            array(
                'default'           => home_url( '/' ),
                'sanitize_callback' => 'esc_url_raw',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_header_button_2_url',
            array(
                'type'     => 'url',
                'section'  => $section_id,
                'label'    => __( 'Button URL', 'avozova' ),
                'priority' => 20,
            )
        );

        /* Open in new tab */
        $wp_customize->add_setting(
            'avozova_header_button_2_target',
            array(
                'default'           => false,
                'sanitize_callback' => 'rest_sanitize_boolean',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_header_button_2_target',
            array(
                'type'     => 'checkbox',
                'section'  => $section_id,
                'label'    => __( 'Open in new tab', 'avozova' ),
                'priority' => 30,
            )
        );

        /* =====================================================
         * DESIGN TAB (priority 100+)
         * ===================================================== */

        /* -------------------------------------------------
         * DUAL COLOR CONTROLS (Using Avozova_Color_Control)
         * ------------------------------------------------- */

        // 1. Text Color + Hover Color
        $wp_customize->add_setting(
            'avozova_header_button_2_text_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_setting(
            'avozova_header_button_2_text_hover_color',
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
                    'avozova_header_button_2_text_color',
                    array(
                        'label'         => __( 'Text Color', 'avozova' ),
                        'section'       => $section_id,
                        'setting_hover' => 'avozova_header_button_2_text_hover_color',
                        'priority'      => 100,
                    )
                )
            );
        }

        // 2. Background Color + Hover Background Color
        $wp_customize->add_setting(
            'avozova_header_button_2_bg_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_setting(
            'avozova_header_button_2_bg_hover_color',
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
                    'avozova_header_button_2_bg_color',
                    array(
                        'label'         => __( 'Background Color', 'avozova' ),
                        'section'       => $section_id,
                        'setting_hover' => 'avozova_header_button_2_bg_hover_color',
                        'priority'      => 105,
                    )
                )
            );
        }

        /* Font Size */
        $wp_customize->add_setting(
            'avozova_header_button_2_font_size',
            array(
                'default'           => 14,
                'sanitize_callback' => 'absint',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_header_button_2_font_size',
            array(
                'type'        => 'number',
                'section'     => $section_id,
                'label'       => __( 'Font Size (px)', 'avozova' ),
                'input_attrs' => array(
                    'min'  => 8,
                    'max'  => 30,
                    'step' => 1,
                ),
                'priority'    => 110,
            )
        );

    }
}

add_action( 'customize_register', 'avozova_register_header_button_2_customizer', 20 );