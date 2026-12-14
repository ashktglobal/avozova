<?php
/**
 * File: inc/customizer/footer/elements/widgets.php
 *
 * Avozova Theme - Footer Widgets Element
 *
 * Contains ALL parts of the element:
 *  1. Sanitize callbacks
 *  2. Front-end render function called by renderer.php (avozova_render_footer_widgets)
 *  3. Customizer control class (button that opens the Widget panel)
 *  4. Customizer registration helpers
 *  5. Customizer section + controls
 *
 * The widget area itself ('footer-widget-area') is registered in
 * inc/shared/widget-areas.php, not here.
 *
 * The CSS of the saved settings is written by the Footer Widgets
 * dynamic CSS file (attached to the 'avozova-footer-elements' handle).
 * The static CSS is section 5 of assets/css/footer-elements.css.
 *
 * Layout (Side by Side / Stacked) is not dynamic CSS: the renderer adds the
 * class 'avozova-widget-layout-column' and the static CSS reads it.
 *
 * Section ID must match builder.php gear link:
 * 'avozova_footer_' . 'widget' = avozova_footer_widget
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. SANITIZE CALLBACKS
 *    The Dimensions value is saved as an array, an empty
 *    side stays '', 0 is a real value.
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_footer_widgets_layout' ) ) {

    /**
     * Only 'row' (Side by Side) and 'column' (Stacked) are valid.
     */
    function avozova_sanitize_footer_widgets_layout( $value ) {
        return ( 'column' === $value ) ? 'column' : 'row';
    }
}

if ( ! function_exists( 'avozova_footer_widgets_clean_dimensions' ) ) {

    function avozova_footer_widgets_clean_dimensions( $value, $allow_negative, $allowed_units = array( 'px', 'em', 'rem', '%' ) ) {

        if ( is_string( $value ) ) {
            $decoded = json_decode( $value, true );

            if ( is_array( $decoded ) ) {
                $value = $decoded;
            }
        }

        if ( is_numeric( $value ) ) {
            $number = (string) $value;

            $value = array(
                'top'    => $number,
                'right'  => $number,
                'bottom' => $number,
                'left'   => $number,
                'unit'   => 'px',
                'linked' => '1',
            );
        }

        if ( ! is_array( $value ) ) {
            return array();
        }

        $unit = isset( $value['unit'] ) ? (string) $value['unit'] : $allowed_units[0];

        if ( ! in_array( $unit, $allowed_units, true ) ) {
            $unit = $allowed_units[0];
        }

        $min    = $allow_negative ? -1000 : 0;
        $result = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $raw = isset( $value[ $side ] ) ? trim( (string) $value[ $side ] ) : '';

            if ( '' === $raw || ! is_numeric( $raw ) ) {
                $result[ $side ] = '';
                continue;
            }

            $result[ $side ] = (string) round(
                max( $min, min( 1000, (float) $raw ) ),
                2
            );
        }

        $result['unit']   = $unit;
        $result['linked'] = ( isset( $value['linked'] ) && '1' === (string) $value['linked'] ) ? '1' : '0';

        return $result;
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_widgets_padding' ) ) {

    function avozova_sanitize_footer_widgets_padding( $value ) {
        return avozova_footer_widgets_clean_dimensions( $value, false );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_widgets_margin' ) ) {

    function avozova_sanitize_footer_widgets_margin( $value ) {
        return avozova_footer_widgets_clean_dimensions( $value, true );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_widgets_border_width' ) ) {

    /**
     * Border width: never negative, and no % unit (not valid for border-width).
     */
    function avozova_sanitize_footer_widgets_border_width( $value ) {
        return avozova_footer_widgets_clean_dimensions( $value, false, array( 'px', 'em', 'rem' ) );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_widgets_border_radius' ) ) {

    /**
     * Border radius: never negative. Sides map to corners:
     * top = top-left, right = top-right, bottom = bottom-right, left = bottom-left.
     */
    function avozova_sanitize_footer_widgets_border_radius( $value ) {
        return avozova_footer_widgets_clean_dimensions( $value, false );
    }
}


/* =========================================================
 * 2. FOOTER WIDGETS RENDERER
 * ========================================================= */

if ( ! function_exists( 'avozova_render_footer_widgets' ) ) :

    /**
     * Renders the Footer Widgets element.
     *
     * Uses 'footer-widget-area'; falls back to the legacy
     * 'footer-sidebar' ID so existing widgets keep working.
     * A candidate is used only when it is registered AND has widgets,
     * otherwise dynamic_sidebar() would print nothing.
     *
     * Colors and box settings are written by the Footer Widgets
     * dynamic CSS file, not as inline styles.
     *
     * @return void
     */
    function avozova_render_footer_widgets() {

        $sidebar_id = '';

        foreach ( array( 'footer-widget-area', 'footer-sidebar' ) as $candidate ) {
            if ( is_registered_sidebar( $candidate ) && is_active_sidebar( $candidate ) ) {
                $sidebar_id = $candidate;
                break;
            }
        }

        // No widgets: print nothing on the site, only a placeholder in the Customizer preview.
        if ( '' === $sidebar_id && ! is_customize_preview() ) {
            return;
        }

        $layout  = avozova_sanitize_footer_widgets_layout( get_theme_mod( 'avozova_footer_widgets_layout', 'row' ) );
        $classes = 'avozova-widget-area';

        if ( 'column' === $layout ) {
            $classes .= ' avozova-widget-layout-column';
        }
        ?>
        <div class="<?php echo esc_attr( $classes ); ?>">
            <?php
            if ( '' !== $sidebar_id ) {
                dynamic_sidebar( $sidebar_id );
            } else {
                echo '<span class="avozova-widget-placeholder">' . esc_html__( 'Footer Widget Area: Add widgets via Customizer button', 'avozova' ) . '</span>';
            }
            ?>
        </div>
        <?php
    }

endif;


/* =========================================================
 * 3. CUSTOMIZER CONTROL CLASS
 *    Button that opens the WordPress Widget section of this footer area.
 * ========================================================= */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'AVOZOVA_Footer_Widget_Area_Notice_Control' ) ) {

    class AVOZOVA_Footer_Widget_Area_Notice_Control extends WP_Customize_Control {

        public $type = 'avozova_footer_widget_notice';

        /**
         * Prints the click handler once in the Customizer footer.
         */
        public function enqueue() {
            add_action( 'customize_controls_print_footer_scripts', array( $this, 'print_click_script' ), 30 );
        }

        public function print_click_script() {
            ?>
            <script>
                ( function( $, api ) {
                    $( document ).on( 'click', '.avozova-focus-footer-widgets', function( event ) {
                        event.preventDefault();

                        var section = api.section( $( this ).data( 'section' ) );
                        if ( section ) {
                            section.focus();
                        }
                    } );
                } )( jQuery, wp.customize );
            </script>
            <?php
        }

        public function render_content() {
            ?>
            <div class="customize-control-notifications" style="padding: 5px 0;">
                <p class="description" style="margin-bottom: 12px; line-height: 1.5;">
                    <?php esc_html_e( 'Click the button below to open the WordPress Widget panel and add items to this footer area.', 'avozova' ); ?>
                </p>
                <button type="button" class="button button-primary avozova-focus-footer-widgets" data-section="sidebar-widgets-footer-widget-area" style="width: 100%; text-align: center; height: 36px; line-height: 34px;">
                    <?php esc_html_e( 'Add / Manage Widgets', 'avozova' ); ?>
                </button>
            </div>
            <?php
        }
    }
}


/* =========================================================
 * 4. CUSTOMIZER REGISTRATION HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_widgets_add_color_control' ) ) {

    /**
     * Adds a color setting + control. With $hover_id the hover color
     * is added to the same control (Avozova_Color_Control setting_hover),
     * or as a second core control when the reusable one is missing.
     */
    function avozova_footer_widgets_add_color_control( $wp_customize, $section_id, $setting_id, $label, $priority, $hover_id = '', $hover_label = '' ) {

        $ids = array( $setting_id );

        if ( '' !== $hover_id ) {
            $ids[] = $hover_id;
        }

        foreach ( $ids as $id ) {

            $wp_customize->add_setting(
                $id,
                array(
                    'default'           => '',
                    'sanitize_callback' => 'sanitize_hex_color',
                    'transport'         => 'refresh',
                )
            );
        }

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $args = array(
                'label'    => $label,
                'section'  => $section_id,
                'priority' => $priority,
            );

            if ( '' !== $hover_id ) {
                $args['setting_hover'] = $hover_id;
            }

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    $setting_id,
                    $args
                )
            );

            return;
        }

        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                $setting_id,
                array(
                    'label'    => $label,
                    'section'  => $section_id,
                    'priority' => $priority,
                )
            )
        );

        if ( '' !== $hover_id ) {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    $hover_id,
                    array(
                        'label'    => $hover_label,
                        'section'  => $section_id,
                        'priority' => $priority + 1,
                    )
                )
            );
        }
    }
}

if ( ! function_exists( 'avozova_footer_widgets_add_dimensions_control' ) ) {

    /**
     * Adds a Dimensions setting + control (Padding / Margin / Border Width / Border Radius).
     * Default is an empty box: no value, so the CSS default is used.
     */
    function avozova_footer_widgets_add_dimensions_control( $wp_customize, $section_id, $setting_id, $label, $priority, $sanitize ) {

        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => array(
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                    'unit'   => 'px',
                    'linked' => '1',
                ),
                'sanitize_callback' => $sanitize,
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new AVOZOVA_Dimensions_Control(
                    $wp_customize,
                    $setting_id,
                    array(
                        'label'    => $label,
                        'section'  => $section_id,
                        'priority' => $priority,
                    )
                )
            );
        }
    }
}

if ( ! function_exists( 'avozova_footer_widgets_add_number_control' ) ) {

    /**
     * Adds a number setting + control (px value, 0 to $max).
     * Default is empty: no value, so the CSS default is used.
     */
    function avozova_footer_widgets_add_number_control( $wp_customize, $section_id, $setting_id, $label, $priority, $max ) {

        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => '',
                'sanitize_callback' => function_exists( 'avozova_get_number_sanitizer' )
                    ? avozova_get_number_sanitizer( 0, $max, '' )
                    : 'absint',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            $setting_id,
            array(
                'type'        => 'number',
                'section'     => $section_id,
                'label'       => $label,
                'input_attrs' => array(
                    'min'  => 0,
                    'max'  => $max,
                    'step' => 1,
                ),
                'priority'    => $priority,
            )
        );
    }
}

if ( ! function_exists( 'avozova_footer_widgets_add_layout_control' ) ) {

    /**
     * Adds the Layout setting + 2-button radio (Side by Side / Stacked).
     * Uses the reusable Avozova_Radio_2_Control, with the core radio as fallback.
     */
    function avozova_footer_widgets_add_layout_control( $wp_customize, $section_id, $setting_id, $label, $priority ) {

        $choices = array(
            'row'    => __( 'Side by Side', 'avozova' ),
            'column' => __( 'Stacked', 'avozova' ),
        );

        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => 'row',
                'sanitize_callback' => 'avozova_sanitize_footer_widgets_layout',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'Avozova_Radio_2_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Radio_2_Control(
                    $wp_customize,
                    $setting_id,
                    array(
                        'label'    => $label,
                        'section'  => $section_id,
                        'choices'  => $choices,
                        'priority' => $priority,
                    )
                )
            );

            return;
        }

        $wp_customize->add_control(
            $setting_id,
            array(
                'type'     => 'radio',
                'label'    => $label,
                'section'  => $section_id,
                'choices'  => $choices,
                'priority' => $priority,
            )
        );
    }
}


/* =========================================================
 * 5. FOOTER WIDGETS SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_footer_widgets_customizer' ) ) {

    function avozova_register_footer_widgets_customizer( $wp_customize ) {

        /* Double-run guard */
        static $done = false;

        if ( $done ) {
            return;
        }

        $done = true;

        $section_id = 'avozova_footer_widget';

        /* -----------------------------------------------------
         * SECTION
         * ----------------------------------------------------- */

        $wp_customize->add_section(
            $section_id,
            array(
                'title'    => __( 'Widget Area', 'avozova' ),
                'priority' => 50,
            )
        );

        /* -----------------------------------------------------
         * TABS (General / Design)
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_footer_widgets_tab_state',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Tabs_Control(
                    $wp_customize,
                    'avozova_footer_widgets_tab_state',
                    array(
                        'section'  => $section_id,
                        'settings' => array(
                            'avozova_footer_widgets_tab_state',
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

        /* Widget Management Button (control only, no setting needed) */
        if ( class_exists( 'AVOZOVA_Footer_Widget_Area_Notice_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Footer_Widget_Area_Notice_Control(
                    $wp_customize,
                    'avozova_footer_widgets_manage_button',
                    array(
                        'section'  => $section_id,
                        'settings' => array(),
                        'priority' => 10,
                    )
                )
            );
        }

        /* Layout: widgets side by side or one below the other (mobile always stacks) */
        avozova_footer_widgets_add_layout_control( $wp_customize, $section_id, 'avozova_footer_widgets_layout', __( 'Layout', 'avozova' ), 15 );

        /* Gap between widgets (px). Empty = default of footer-elements.css */
        avozova_footer_widgets_add_number_control( $wp_customize, $section_id, 'avozova_footer_widgets_gap', __( 'Gap Between Widgets (px)', 'avozova' ), 20, 100 );

        /* =====================================================
         * DESIGN TAB (priority 100+)
         * ===================================================== */

        avozova_footer_widgets_add_color_control( $wp_customize, $section_id, 'avozova_footer_widgets_text_color', __( 'Widget Text Color', 'avozova' ), 110 );

        avozova_footer_widgets_add_color_control( $wp_customize, $section_id, 'avozova_footer_widgets_title_color', __( 'Widget Title Color', 'avozova' ), 120 );

        avozova_footer_widgets_add_color_control(
            $wp_customize,
            $section_id,
            'avozova_footer_widgets_link_color',
            __( 'Link Color', 'avozova' ),
            130,
            'avozova_footer_widgets_link_hover_color',
            __( 'Link Hover Color', 'avozova' )
        );

        avozova_footer_widgets_add_color_control( $wp_customize, $section_id, 'avozova_footer_widgets_bg_color', __( 'Background Color', 'avozova' ), 150 );

        avozova_footer_widgets_add_dimensions_control( $wp_customize, $section_id, 'avozova_footer_widgets_padding', __( 'Padding', 'avozova' ), 160, 'avozova_sanitize_footer_widgets_padding' );

        avozova_footer_widgets_add_dimensions_control( $wp_customize, $section_id, 'avozova_footer_widgets_margin', __( 'Margin', 'avozova' ), 170, 'avozova_sanitize_footer_widgets_margin' );

        /* Border (applied to each widget box) */
        avozova_footer_widgets_add_color_control( $wp_customize, $section_id, 'avozova_footer_widgets_border_color', __( 'Border Color', 'avozova' ), 180 );

        avozova_footer_widgets_add_dimensions_control( $wp_customize, $section_id, 'avozova_footer_widgets_border_width', __( 'Border Width', 'avozova' ), 190, 'avozova_sanitize_footer_widgets_border_width' );

        avozova_footer_widgets_add_dimensions_control( $wp_customize, $section_id, 'avozova_footer_widgets_border_radius', __( 'Border Radius', 'avozova' ), 200, 'avozova_sanitize_footer_widgets_border_radius' );

    }
}

add_action( 'customize_register', 'avozova_register_footer_widgets_customizer', 20 );