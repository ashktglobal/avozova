<?php
/**
 * File: inc/customizer/footer/elements/button.php
 *
 * Avozova Theme - Footer Button Element
 *
 * Contains BOTH parts of the element:
 *  1. Front-end render function called by renderer.php (avozova_render_footer_button)
 *  2. Customizer section + controls (gear opens this section)
 *
 * Section ID must match builder.php gear link:
 * 'avozova_footer_' . 'button' = avozova_footer_button
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. FRONT-END RENDERER
 *    Called by renderer.php when case is 'button'
 * ========================================================= */

if ( ! function_exists( 'avozova_render_footer_button' ) ) :

    /**
     * Renders the Footer Button element.
     *
     * @return void
     */
    function avozova_render_footer_button() {
        $button_text = get_theme_mod( 'avozova_footer_button_text', __( 'Click Here', 'avozova' ) );
        $button_url  = get_theme_mod( 'avozova_footer_button_url', home_url( '/' ) );
        $new_tab     = (bool) get_theme_mod( 'avozova_footer_button_target', false );

        $bg_color         = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_button_bg_color', '' ) );
        $bg_hover_color   = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_button_bg_hover_color', '' ) );
        $text_color       = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_button_text_color', '' ) );
        $text_hover_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_button_text_hover_color', '' ) );
        $font_size        = get_theme_mod( 'avozova_footer_button_font_size', 14 );
        $border_radius    = get_theme_mod( 'avozova_footer_button_border_radius', 4 );

        if ( empty( trim( $button_text ) ) ) {
            return;
        }

        /* Build inline styles from customizer settings (only valid values are added) */
        $styles = array();
        if ( $bg_color ) {
            $styles[] = 'background-color:' . $bg_color;
        }
        if ( $text_color ) {
            $styles[] = 'color:' . $text_color;
        }
        if ( '' !== $font_size ) {
            $styles[] = 'font-size:' . absint( $font_size ) . 'px';
        }
        if ( '' !== $border_radius ) {
            $styles[] = 'border-radius:' . absint( $border_radius ) . 'px';
        }

        $style_value = implode( ';', $styles );

        /*
         * Hover colors: inline styles cannot do :hover, so print one small
         * rule (only once). !important is needed to beat the inline styles.
         */
        static $hover_css_printed = false;

        $hover_rules = array();
        if ( $bg_hover_color ) {
            $hover_rules[] = 'background-color:' . $bg_hover_color . ' !important';
        }
        if ( $text_hover_color ) {
            $hover_rules[] = 'color:' . $text_hover_color . ' !important';
        }

        if ( ! $hover_css_printed && ! empty( $hover_rules ) ) {
            $hover_css_printed = true;
            echo '<style id="avozova-footer-button-hover">.avozova-footer-button:hover,.avozova-footer-button:focus{'
                . esc_html( implode( ';', $hover_rules ) )
                . '}</style>';
        }
        ?>

        <div class="avozova-footer-button-wrap">
            <a
                class="avozova-footer-button"
                href="<?php echo esc_url( $button_url ); ?>"
                <?php if ( '' !== $style_value ) : ?>
                    style="<?php echo esc_attr( $style_value ); ?>"
                <?php endif; ?>
                <?php if ( $new_tab ) : ?>
                    target="_blank" rel="noopener noreferrer"
                <?php endif; ?>
            >
                <?php echo esc_html( $button_text ); ?>
            </a>
        </div>

        <?php
    }

endif;


/* =========================================================
 * 2. FOOTER BUTTON SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_footer_button_customizer' ) ) {

    function avozova_register_footer_button_customizer( $wp_customize ) {

        /* Double-run guard */
        static $done = false;
        if ( $done ) {
            return;
        }
        $done = true;

        $section_id = 'avozova_footer_button';

        /* -----------------------------------------------------
         * SECTION
         * ----------------------------------------------------- */
        $wp_customize->add_section(
            $section_id,
            array(
                'title'    => __( 'Button', 'avozova' ),
                'priority' => 50,
            )
        );

        /* -----------------------------------------------------
         * TABS (General / Design)
         * ----------------------------------------------------- */
        $wp_customize->add_setting(
            'avozova_footer_button_tab_state',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Tabs_Control(
                    $wp_customize,
                    'avozova_footer_button_tab_state',
                    array(
                        'section'  => $section_id,
                        'settings' => array(
                            'avozova_footer_button_tab_state',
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
            'avozova_footer_button_text',
            array(
                'default'           => __( 'Click Here', 'avozova' ),
                'sanitize_callback' => 'sanitize_text_field',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_button_text',
            array(
                'type'     => 'text',
                'section'  => $section_id,
                'label'    => __( 'Button Text', 'avozova' ),
                'priority' => 10,
            )
        );

        /* Button URL */
        $wp_customize->add_setting(
            'avozova_footer_button_url',
            array(
                'default'           => home_url( '/' ),
                'sanitize_callback' => 'esc_url_raw',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_button_url',
            array(
                'type'     => 'url',
                'section'  => $section_id,
                'label'    => __( 'Button URL', 'avozova' ),
                'priority' => 20,
            )
        );

        /* Open in New Tab */
        $wp_customize->add_setting(
            'avozova_footer_button_target',
            array(
                'default'           => false,
                'sanitize_callback' => 'rest_sanitize_boolean',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_button_target',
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

        /* Background Color (Normal + Hover) */
        $wp_customize->add_setting(
            'avozova_footer_button_bg_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_setting(
            'avozova_footer_button_bg_hover_color',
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
                    'avozova_footer_button_bg_color',
                    array(
                        'label'         => __( 'Background Color', 'avozova' ),
                        'section'       => $section_id,
                        'default'       => '',
                        'setting_hover' => 'avozova_footer_button_bg_hover_color',
                        'priority'      => 110,
                    )
                )
            );
        }

        /* Text Color (Normal + Hover) */
        $wp_customize->add_setting(
            'avozova_footer_button_text_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_setting(
            'avozova_footer_button_text_hover_color',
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
                    'avozova_footer_button_text_color',
                    array(
                        'label'         => __( 'Text Color', 'avozova' ),
                        'section'       => $section_id,
                        'default'       => '',
                        'setting_hover' => 'avozova_footer_button_text_hover_color',
                        'priority'      => 120,
                    )
                )
            );
        }

        /* Font Size */
        $wp_customize->add_setting(
            'avozova_footer_button_font_size',
            array(
                'default'           => 14,
                'sanitize_callback' => 'absint',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_button_font_size',
            array(
                'type'        => 'number',
                'section'     => $section_id,
                'label'       => __( 'Font Size (px)', 'avozova' ),
                'input_attrs' => array(
                    'min'  => 8,
                    'max'  => 30,
                    'step' => 1,
                ),
                'priority'    => 130,
            )
        );

        /* Border Radius */
        $wp_customize->add_setting(
            'avozova_footer_button_border_radius',
            array(
                'default'           => 4,
                'sanitize_callback' => 'absint',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_button_border_radius',
            array(
                'type'        => 'number',
                'section'     => $section_id,
                'label'       => __( 'Border Radius (px)', 'avozova' ),
                'input_attrs' => array(
                    'min'  => 0,
                    'max'  => 50,
                    'step' => 1,
                ),
                'priority'    => 140,
            )
        );

    }
}

add_action( 'customize_register', 'avozova_register_footer_button_customizer', 20 );