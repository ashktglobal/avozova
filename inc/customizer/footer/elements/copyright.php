<?php
/**
 * File: inc/customizer/footer/elements/copyright.php
 *
 * Avozova Theme - Footer Copyright Element
 *
 * Contains ALL parts of the element:
 *  1. Sanitize callbacks and helpers
 *  2. Front-end render function called by renderer.php (avozova_render_footer_copyright)
 *  3. Customizer section + controls (gear opens this section)
 *
 * Section ID must match builder.php gear link:
 * 'avozova_footer_' . 'copyright' = avozova_footer_copyright
 *
 * Tags available inside the text: {year}, {site_title}
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. SANITIZE CALLBACKS AND HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_footer_copyright_alignment' ) ) {

    /**
     * Only left, center or right are valid. Anything else falls back to left.
     */
    function avozova_sanitize_footer_copyright_alignment( $value ) {
        $value = (string) $value;
        return in_array( $value, array( 'left', 'center', 'right' ), true ) ? $value : 'left';
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_copyright_font_size' ) ) {

    /**
     * Returns '' when empty or 0 (so no CSS is printed), otherwise an int between 8 and 30.
     */
    function avozova_sanitize_footer_copyright_font_size( $value ) {
        $value = absint( $value );
        if ( 0 === $value ) {
            return '';
        }
        return min( 30, max( 8, $value ) );
    }
}

if ( ! function_exists( 'avozova_footer_copyright_get_default_text' ) ) {

    /**
     * Default text. It keeps the {year} and {site_title} tags (they are replaced
     * on output), so the saved value never freezes an old year or an old site name.
     */
    function avozova_footer_copyright_get_default_text() {
        /* translators: Keep the {year} and {site_title} tags unchanged. */
        return __( 'Copyright &copy; {year} {site_title}. All rights reserved.', 'avozova' );
    }
}

if ( ! function_exists( 'avozova_footer_copyright_replace_tags' ) ) {

    /**
     * Replaces the supported tags with escaped values.
     */
    function avozova_footer_copyright_replace_tags( $text ) {
        $tags = array(
            '{year}'       => date_i18n( 'Y' ),
            '{site_title}' => esc_html( get_bloginfo( 'name' ) ),
        );

        return str_replace( array_keys( $tags ), array_values( $tags ), $text );
    }
}


/* =========================================================
 * 2. FRONT-END RENDERER
 *    Called by renderer.php when case is 'copyright'
 * ========================================================= */

if ( ! function_exists( 'avozova_render_footer_copyright' ) ) :

    function avozova_render_footer_copyright() {
        $text      = (string) get_theme_mod( 'avozova_footer_copyright_text', avozova_footer_copyright_get_default_text() );
        $alignment = avozova_sanitize_footer_copyright_alignment( get_theme_mod( 'avozova_footer_copyright_alignment', 'left' ) );
        $font_size = avozova_sanitize_footer_copyright_font_size( get_theme_mod( 'avozova_footer_copyright_font_size', 14 ) );
        $color     = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_copyright_color', '' ) );

        $text = avozova_footer_copyright_replace_tags( $text );

        $classes = array(
            'avozova-footer-copyright-wrap',
            'avozova-align-' . $alignment,
        );

        $styles = array();
        if ( '' !== $font_size ) {
            $styles[] = 'font-size:' . $font_size . 'px';
        }
        if ( $color ) {
            $styles[] = 'color:' . $color;
        }

        $style_attr = ! empty( $styles ) ? ' style="' . esc_attr( implode( ';', $styles ) ) . '"' : '';
        ?>
        <div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped with esc_attr() above. ?>>
            <div class="avozova-copyright-content">
                <?php echo wp_kses_post( $text ); ?>
            </div>
        </div>
        <?php
    }

endif;


/* =========================================================
 * 3. COPYRIGHT SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_footer_copyright_customizer' ) ) {

    function avozova_register_footer_copyright_customizer( $wp_customize ) {

        /* Double-run guard */
        static $done = false;
        if ( $done ) {
            return;
        }
        $done = true;

        $section_id = 'avozova_footer_copyright';

        /* -----------------------------------------------------
         * SECTION
         * ----------------------------------------------------- */
        $wp_customize->add_section(
            $section_id,
            array(
                'title'    => __( 'Copyright', 'avozova' ),
                'priority' => 50,
            )
        );

        /* -----------------------------------------------------
         * TABS (General / Design)
         * ----------------------------------------------------- */
        $wp_customize->add_setting(
            'avozova_footer_copyright_tab_state',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Tabs_Control(
                    $wp_customize,
                    'avozova_footer_copyright_tab_state',
                    array(
                        'section'  => $section_id,
                        'settings' => array(
                            'avozova_footer_copyright_tab_state',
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

        /* Copyright Text */
        $wp_customize->add_setting(
            'avozova_footer_copyright_text',
            array(
                'default'           => avozova_footer_copyright_get_default_text(),
                'sanitize_callback' => 'wp_kses_post',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_copyright_text',
            array(
                'type'        => 'textarea',
                'section'     => $section_id,
                'label'       => __( 'Copyright Text', 'avozova' ),
                'description' => __( 'You can use {year} and {site_title} tags.', 'avozova' ),
                'priority'    => 10,
            )
        );

        /* Alignment (reusable AVOZOVA_Alignment_Control, with radio fallback) */
        $wp_customize->add_setting(
            'avozova_footer_copyright_alignment',
            array(
                'default'           => 'left',
                'sanitize_callback' => 'avozova_sanitize_footer_copyright_alignment',
                'transport'         => 'refresh',
            )
        );

        $alignment_choices = array(
            'left'   => __( 'Left', 'avozova' ),
            'center' => __( 'Center', 'avozova' ),
            'right'  => __( 'Right', 'avozova' ),
        );

        if ( class_exists( 'AVOZOVA_Alignment_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Alignment_Control(
                    $wp_customize,
                    'avozova_footer_copyright_alignment',
                    array(
                        'label'    => __( 'Alignment', 'avozova' ),
                        'section'  => $section_id,
                        'choices'  => $alignment_choices,
                        'priority' => 20,
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                'avozova_footer_copyright_alignment',
                array(
                    'type'     => 'radio',
                    'section'  => $section_id,
                    'label'    => __( 'Alignment', 'avozova' ),
                    'choices'  => $alignment_choices,
                    'priority' => 20,
                )
            );
        }

        /* =====================================================
         * DESIGN TAB (priority 100+)
         * ===================================================== */

        /* Text Color (first control of the Design tab, reusable Avozova_Color_Control, with core fallback) */
        $wp_customize->add_setting(
            'avozova_footer_copyright_color',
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
                    'avozova_footer_copyright_color',
                    array(
                        'label'    => __( 'Text Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 110,
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_footer_copyright_color',
                    array(
                        'label'    => __( 'Text Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 110,
                    )
                )
            );
        }

        /* Font Size (reusable AVOZOVA_Customize_Slider_Control, with number input fallback) */
        $wp_customize->add_setting(
            'avozova_footer_copyright_font_size',
            array(
                'default'           => 14,
                'sanitize_callback' => 'avozova_sanitize_footer_copyright_font_size',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_footer_copyright_font_size',
                    array(
                        'label'       => __( 'Font Size', 'avozova' ),
                        'section'     => $section_id,
                        'priority'    => 120,
                        'input_attrs' => array(
                            'min'  => 8,
                            'max'  => 30,
                            'step' => 1,
                            'unit' => 'px',
                        ),
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                'avozova_footer_copyright_font_size',
                array(
                    'type'        => 'number',
                    'section'     => $section_id,
                    'label'       => __( 'Font Size (px)', 'avozova' ),
                    'priority'    => 120,
                    'input_attrs' => array(
                        'min'  => 8,
                        'max'  => 30,
                        'step' => 1,
                    ),
                )
            );
        }

    }
}

add_action( 'customize_register', 'avozova_register_footer_copyright_customizer', 20 );