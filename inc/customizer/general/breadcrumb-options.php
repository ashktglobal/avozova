<?php
/**
 * Avozova - Breadcrumb Options
 *
 * File: inc/customizer/general/breadcrumb-options.php
 *
 * Registers Breadcrumb Customizer settings and controls.
 * The CSS output for these settings lives in:
 * inc/dynamic-css/general/breadcrumb-options.php
 *
 * The Customizer show/hide logic (Header Position = None, General / Design
 * tabs) lives in breadcrumb-options.js.
 *
 * Design tab order. Rule: Colors -> Size -> Divider -> Dimensions.
 * - Colours: Background (24), Text (25), Link + Link Hover (26), Separator (28)
 * - Divider 1 (29)
 * - Font Size (30), Separator Spacing (31)
 * - Divider 2 (32)
 * - Dimensions: Margin (33), Padding (34), Border Width (35), Border Radius (36)
 *
 * Dividers use the reusable Avozova_Universal_Divider component
 * (inc/customizer/controls/avozova-divider.php). Their control IDs must be
 * listed in breadcrumb-options.js, in the same tab as the controls around them:
 * - 'avozova_breadcrumb_header_divider', 'avozova_breadcrumb_source_divider' and
 *   'avozova_breadcrumb_alignment_divider' (General tab).
 * - 'avozova_breadcrumb_design_divider_1' and '..._2' (Design tab).
 * - Also list 'avozova_breadcrumb_separator_spacing', 'avozova_breadcrumb_margin',
 *   'avozova_breadcrumb_dimensions' (Padding), 'avozova_breadcrumb_border_width'
 *   and 'avozova_breadcrumb_border_radius' (Design tab) in the JS.
 *
 * Header Position, Breadcrumb Source and Separator use the reusable
 * Avozova_Drawer_Control (avozova-drawer.php). The old select dropdowns were
 * replaced by the reusable Avozova_Radio_Control (avozova-radio.php), which
 * avozova-drawer.js moves inside the drawer.
 * The drawer control IDs must also be listed in breadcrumb-options.js
 * (General tab):
 * - 'avozova_breadcrumb_header_position_drawer'
 * - 'avozova_breadcrumb_source_drawer'
 * - 'avozova_breadcrumb_separator_drawer'
 *
 * Colors (Design tab) use the reusable Avozova_Color_Control (avozova-color.php):
 * - Background, Text and Separator color = Single mode.
 * - Link color + Link Hover color         = ONE Dual (Normal + Hover) control.
 *   The control ID is 'avozova_breadcrumb_link_color'. The hover setting
 *   'avozova_breadcrumb_link_hover_color' has NO control of its own anymore,
 *   so it must NOT be listed in breadcrumb-options.js (only the link color ID).
 *
 * Border Width and Border Radius use the reusable Avozova_Dimensions_Control
 * (avozova-dimensions.php). Rule: an empty box is saved as '' (theme CSS
 * default), a typed 0 is a real value. For Border Radius the four boxes
 * T / R / B / L mean: top = top-left, right = top-right, bottom = bottom-right,
 * left = bottom-left corner.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. NOTICE CONTROL
 * ---------------------------------------------------------
 * Kept here because the current project architecture does
 * not yet have a separate reusable Notice component file.
 * ========================================================= */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Notice_Control' ) ) {

    class Avozova_Notice_Control extends WP_Customize_Control {

        /**
         * Control type.
         *
         * @var string
         */
        public $type = 'avozova-notice';


        /**
         * Render notice content.
         *
         * @return void
         */
        public function render_content() {

            if ( empty( $this->description ) ) {
                return;
            }

            ?>

            <div class="avozova-notice-control">
                <?php echo esc_html( $this->description ); ?>
            </div>

            <?php
        }
    }
}


/* =========================================================
 * 2. SANITIZE HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_breadcrumb_sanitize_header_position' ) ) :

    /**
     * Allow only known Header Position values.
     *
     * @param string $value Saved value.
     * @return string
     */
    function avozova_breadcrumb_sanitize_header_position( $value ) {

        $allowed = array( 'none', 'inside', 'after', 'before_title' );

        return in_array( $value, $allowed, true ) ? $value : 'none';
    }

endif;


if ( ! function_exists( 'avozova_breadcrumb_sanitize_source' ) ) :

    /**
     * Sanitize breadcrumb source option.
     *
     * @param string $value Saved value.
     * @return string
     */
    function avozova_breadcrumb_sanitize_source( $value ) {

        $allowed = array( 'default', 'rank-math', 'yoast', 'seopress' );

        return in_array( $value, $allowed, true ) ? $value : 'default';
    }

endif;


if ( ! function_exists( 'avozova_breadcrumb_sanitize_separator' ) ) :

    /**
     * Sanitize separator option.
     *
     * Only the values offered by the Separator control are allowed.
     *
     * @param string $value Saved value.
     * @return string
     */
    function avozova_breadcrumb_sanitize_separator( $value ) {

        $allowed = array( '>', '»', '›', '/', '|', '-', '•', '→', '~' );

        return in_array( $value, $allowed, true ) ? $value : '»';
    }

endif;


if ( ! function_exists( 'avozova_breadcrumb_sanitize_alignment' ) ) :

    /**
     * Sanitize alignment option.
     *
     * @param string $value Saved value.
     * @return string
     */
    function avozova_breadcrumb_sanitize_alignment( $value ) {

        $allowed = array( 'left', 'center', 'right' );

        return in_array( $value, $allowed, true ) ? $value : 'left';
    }

endif;


if ( ! function_exists( 'avozova_breadcrumb_sanitize_font_size' ) ) :

    /**
     * Font size in px. 0 means "use theme default".
     *
     * @param mixed $value Saved value.
     * @return int
     */
    function avozova_breadcrumb_sanitize_font_size( $value ) {

        $value = absint( $value );

        return min( $value, 100 );
    }

endif;


if ( ! function_exists( 'avozova_breadcrumb_sanitize_separator_spacing' ) ) :

    /**
     * Separator spacing in px (0 to 50). Space on the left and right of
     * the separator. 0 means "use theme default".
     *
     * @param mixed $value Saved value.
     * @return int
     */
    function avozova_breadcrumb_sanitize_separator_spacing( $value ) {

        $value = absint( $value );

        return min( $value, 50 );
    }

endif;


if ( ! function_exists( 'avozova_breadcrumb_sanitize_dimensions' ) ) :

    /**
     * Sanitize a Dimensions control value (Border Width / Border Radius).
     *
     * Rule: an empty side is saved as '' (no value, CSS default is used).
     * A typed 0 is a real value and is saved as '0'. Negative numbers
     * are not allowed for border width and radius.
     *
     * @param mixed $value Saved value (JSON string or array).
     * @return string JSON string.
     */
    function avozova_breadcrumb_sanitize_dimensions( $value ) {

        $data = is_array( $value ) ? $value : json_decode( (string) $value, true );

        if ( ! is_array( $data ) ) {
            return '';
        }

        $clean = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {

            $side_val = isset( $data[ $side ] ) ? $data[ $side ] : '';

            if ( '' === $side_val || ! is_numeric( $side_val ) ) {
                $clean[ $side ] = '';
                continue;
            }

            $clean[ $side ] = (string) max( 0, (float) $side_val );
        }

        $units         = array( 'px', '%', 'em', 'rem' );
        $clean['unit'] = ( isset( $data['unit'] ) && in_array( $data['unit'], $units, true ) ) ? $data['unit'] : 'px';

        $clean['linked'] = ( isset( $data['linked'] ) && in_array( (string) $data['linked'], array( '0', 'false' ), true ) ) ? '0' : '1';

        return wp_json_encode( $clean );
    }

endif;


/* =========================================================
 * 2.1 DRAWER HELPER
 * ---------------------------------------------------------
 * Adds a reusable drawer (Avozova_Drawer_Control) that holds an
 * existing control. avozova-drawer.js moves the target control
 * (#customize-control-{target}) inside the drawer.
 * The drawer itself saves nothing (no setting).
 * ========================================================= */

if ( ! function_exists( 'avozova_breadcrumb_add_drawer' ) ) :

    /**
     * Add a reusable drawer that holds an existing control.
     *
     * @param WP_Customize_Manager $wp_customize Customizer object.
     * @param string               $id           Drawer control ID.
     * @param string               $title        Title shown on the trigger row.
     * @param string               $target       Control ID to move inside the drawer.
     * @param int                  $priority     Control priority.
     * @return void
     */
    function avozova_breadcrumb_add_drawer( $wp_customize, $id, $title, $target, $priority ) {

        if ( ! class_exists( 'Avozova_Drawer_Control' ) ) {
            return;
        }

        $wp_customize->add_control(
            new Avozova_Drawer_Control(
                $wp_customize,
                $id,
                array(
                    'section'          => 'avozova_breadcrumb_section',
                    'settings'         => array(),
                    'drawer_title'     => $title,
                    'drawer_id'        => $id . '_panel',
                    'drawer_target'    => $target,
                    'show_gear'        => true,
                    'show_visibility'  => false,
                    'show_drag_handle' => false,
                    'show_close'       => false,
                    'priority'         => $priority,
                )
            )
        );
    }

endif;


/* =========================================================
 * 2.2 RADIO HELPER
 * ---------------------------------------------------------
 * Uses the reusable Avozova_Radio_Control (avozova-radio.php).
 * Falls back to the default WordPress radio if the class
 * is not available.
 * ========================================================= */

if ( ! function_exists( 'avozova_breadcrumb_add_radio' ) ) :

    /**
     * Add a radio control (reusable Avozova_Radio_Control).
     *
     * @param WP_Customize_Manager $wp_customize Customizer object.
     * @param string               $id           Setting / control ID.
     * @param array                $choices      Value => label choices.
     * @param int                  $priority     Control priority.
     * @return void
     */
    function avozova_breadcrumb_add_radio( $wp_customize, $id, $choices, $priority ) {

        // Label is empty: the drawer trigger shows the title.
        $args = array(
            'section'  => 'avozova_breadcrumb_section',
            'label'    => '',
            'choices'  => $choices,
            'priority' => $priority,
        );

        if ( class_exists( 'Avozova_Radio_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Radio_Control( $wp_customize, $id, $args )
            );

        } else {

            $args['type'] = 'radio';

            $wp_customize->add_control( $id, $args );
        }
    }

endif;


/* =========================================================
 * 3. BREADCRUMB OPTIONS REGISTRATION
 * ========================================================= */

if ( ! function_exists( 'avozova_register_breadcrumb_options' ) ) :

    /**
     * Register Breadcrumb Customizer options.
     *
     * @param WP_Customize_Manager $wp_customize Customizer object.
     * @return void
     */
    function avozova_register_breadcrumb_options( $wp_customize ) {


        /* =====================================================
         * 3.1 BREADCRUMB SECTION
         * ===================================================== */

        $wp_customize->add_section(
            'avozova_breadcrumb_section',
            array(
                'title'    => __( 'Breadcrumb', 'avozova' ),
                'priority' => 10,
                'panel'    => 'avozova_general_settings',
            )
        );


        /* =====================================================
         * 3.2 TABS
         * ===================================================== */

        $wp_customize->add_setting(
            'avozova_breadcrumb_active_tab',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Tabs_Control(
                    $wp_customize,
                    'avozova_breadcrumb_active_tab',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'priority' => 1,
                        'tabs'     => array(
                            'general' => __( 'General', 'avozova' ),
                            'design'  => __( 'Design', 'avozova' ),
                        ),
                    )
                )
            );
        }


        /* =====================================================
         * 4. GENERAL TAB
         * ===================================================== */


        /* -----------------------------------------------------
         * 4.1 HEADER POSITION
         *
         * Reusable Avozova_Radio_Control, moved inside a reusable drawer.
         * The drawer trigger shows the title, so the label is empty.
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_header_position',
            array(
                'default'           => 'none',
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_header_position',
            )
        );

        avozova_breadcrumb_add_radio(
            $wp_customize,
            'avozova_breadcrumb_header_position',
            array(
                'none'         => __( 'None', 'avozova' ),
                'inside'       => __( 'Inside', 'avozova' ),
                'after'        => __( 'After', 'avozova' ),
                'before_title' => __( 'Before Title', 'avozova' ),
            ),
            10
        );

        avozova_breadcrumb_add_drawer(
            $wp_customize,
            'avozova_breadcrumb_header_position_drawer',
            __( 'Header Position', 'avozova' ),
            'avozova_breadcrumb_header_position',
            10
        );


        /* -----------------------------------------------------
         * 4.1.1 DIVIDER AFTER HEADER POSITION (Priority 11)
         *
         * Reusable Divider control (saves nothing).
         * ----------------------------------------------------- */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_breadcrumb_header_divider',
                'avozova_breadcrumb_section',
                array( 'type' => 'solid' ),
                11
            );
        }


        /* -----------------------------------------------------
         * 4.2 BREADCRUMB SOURCE
         *
         * Reusable Avozova_Radio_Control, moved inside a reusable drawer.
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_source',
            array(
                'default'           => 'default',
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_source',
            )
        );

        avozova_breadcrumb_add_radio(
            $wp_customize,
            'avozova_breadcrumb_source',
            array(
                'default'   => __( 'Default', 'avozova' ),
                'rank-math' => __( 'Rank Math', 'avozova' ),
                'yoast'     => __( 'Yoast SEO', 'avozova' ),
                'seopress'  => __( 'SEOPress', 'avozova' ),
            ),
            12
        );

        avozova_breadcrumb_add_drawer(
            $wp_customize,
            'avozova_breadcrumb_source_drawer',
            __( 'Breadcrumb Source', 'avozova' ),
            'avozova_breadcrumb_source',
            12
        );


        /* -----------------------------------------------------
         * 4.2.1 DIVIDER AFTER BREADCRUMB SOURCE (Priority 13)
         *
         * Reusable Divider control (saves nothing).
         * ----------------------------------------------------- */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_breadcrumb_source_divider',
                'avozova_breadcrumb_section',
                array( 'type' => 'solid' ),
                13
            );
        }


        /* -----------------------------------------------------
         * 4.3 SEPARATOR SYMBOL
         *
         * Reusable Avozova_Radio_Control, moved inside a reusable drawer.
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_separator',
            array(
                'default'           => '»',
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_separator',
            )
        );

        avozova_breadcrumb_add_radio(
            $wp_customize,
            'avozova_breadcrumb_separator',
            array(
                '>' => '>',
                '»' => '»',
                '›' => '›',
                '/' => '/',
                '|' => '|',
                '-' => '-',
                '•' => '•',
                '→' => '→',
                '~' => '~',
            ),
            14
        );

        avozova_breadcrumb_add_drawer(
            $wp_customize,
            'avozova_breadcrumb_separator_drawer',
            __( 'Separator', 'avozova' ),
            'avozova_breadcrumb_separator',
            14
        );


        /* -----------------------------------------------------
         * 4.3.1 DIVIDER ABOVE ALIGNMENT (Priority 15)
         *
         * Reusable Divider control (saves nothing).
         * ----------------------------------------------------- */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_breadcrumb_alignment_divider',
                'avozova_breadcrumb_section',
                array( 'type' => 'solid' ),
                15
            );
        }


        /* -----------------------------------------------------
         * 4.4 ALIGNMENT CONTROL
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_alignment',
            array(
                'default'           => 'left',
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_alignment',
            )
        );

        if ( class_exists( 'Avozova_Alignment_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Alignment_Control(
                    $wp_customize,
                    'avozova_breadcrumb_alignment',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Alignment', 'avozova' ),
                        'priority' => 16,
                        'choices'  => array(
                            'left'   => __( 'Left', 'avozova' ),
                            'center' => __( 'Center', 'avozova' ),
                            'right'  => __( 'Right', 'avozova' ),
                        ),
                    )
                )
            );
        } else {

            $wp_customize->add_control(
                'avozova_breadcrumb_alignment',
                array(
                    'type'     => 'select',
                    'section'  => 'avozova_breadcrumb_section',
                    'label'    => __( 'Alignment', 'avozova' ),
                    'priority' => 16,
                    'choices'  => array(
                        'left'   => __( 'Left', 'avozova' ),
                        'center' => __( 'Center', 'avozova' ),
                        'right'  => __( 'Right', 'avozova' ),
                    ),
                )
            );
        }


        /* =====================================================
         * 5. DESIGN TAB
         * ===================================================== */


        /* -----------------------------------------------------
         * 5.0 BACKGROUND COLOR (Single)
         * Empty = no background of its own (the bar shows whatever is
         * behind it, for example the header background).
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_bg_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_bg_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Background Color', 'avozova' ),
                        'default'  => '',
                        'priority' => 24,
                    )
                )
            );
        } else {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_bg_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Background Color', 'avozova' ),
                        'priority' => 24,
                    )
                )
            );
        }


        /* -----------------------------------------------------
         * 5.1 TEXT COLOR (Single)
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_text_color',
            array(
                'default'           => '#333333',
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_text_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Text Color', 'avozova' ),
                        'default'  => '#333333',
                        'priority' => 25,
                    )
                )
            );
        } else {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_text_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Text Color', 'avozova' ),
                        'priority' => 25,
                    )
                )
            );
        }


        /* -----------------------------------------------------
         * 5.2 LINK COLOR + LINK HOVER COLOR (Dual: Normal + Hover)
         *
         * ONE control, two settings:
         * - Normal = 'avozova_breadcrumb_link_color'
         * - Hover  = 'avozova_breadcrumb_link_hover_color'
         *
         * Both settings must be registered BEFORE the control, because
         * Avozova_Color_Control links them through 'setting_hover'.
         * Empty = use the theme default (handled by the dynamic CSS).
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_link_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );

        $wp_customize->add_setting(
            'avozova_breadcrumb_link_hover_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_link_color',
                    array(
                        'section'       => 'avozova_breadcrumb_section',
                        'label'         => __( 'Link Color', 'avozova' ),
                        'setting_hover' => 'avozova_breadcrumb_link_hover_color',
                        'default'       => '',
                        'priority'      => 26,
                    )
                )
            );
        } else {

            // Fallback: two separate native color controls.
            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_link_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Link Color', 'avozova' ),
                        'priority' => 26,
                    )
                )
            );

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_link_hover_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Link Hover Color', 'avozova' ),
                        'priority' => 27,
                    )
                )
            );
        }


        /* -----------------------------------------------------
         * 5.3 (removed)
         * Link Hover Color is now part of the Dual control in 5.2.
         * Priority 27 is intentionally left free.
         * ----------------------------------------------------- */


        /* -----------------------------------------------------
         * 5.4 SEPARATOR COLOR (Single)
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_separator_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );

        if ( class_exists( 'Avozova_Color_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_separator_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Separator Color', 'avozova' ),
                        'default'  => '',
                        'priority' => 28,
                    )
                )
            );
        } else {

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_breadcrumb_separator_color',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Separator Color', 'avozova' ),
                        'priority' => 28,
                    )
                )
            );
        }


        /* -----------------------------------------------------
         * 5.4.1 DIVIDER AFTER THE COLORS (Priority 29)
         *
         * Reusable Divider control (saves nothing).
         * ----------------------------------------------------- */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_breadcrumb_design_divider_1',
                'avozova_breadcrumb_section',
                array( 'type' => 'solid' ),
                29
            );
        }


        /* -----------------------------------------------------
         * 5.5 FONT SIZE
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_font_size',
            array(
                'default'           => 0,
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_font_size',
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_breadcrumb_font_size',
                    array(
                        'section'     => 'avozova_breadcrumb_section',
                        'label'       => __( 'Breadcrumb Font Size (px)', 'avozova' ),
                        'description' => __( '0 = theme default.', 'avozova' ),
                        'priority'    => 30,
                        'input_attrs' => array(
                            'min'  => 0,
                            'max'  => 100,
                            'step' => 1,
                        ),
                    )
                )
            );
        } else {

            $wp_customize->add_control(
                'avozova_breadcrumb_font_size',
                array(
                    'type'        => 'number',
                    'section'     => 'avozova_breadcrumb_section',
                    'label'       => __( 'Breadcrumb Font Size (px)', 'avozova' ),
                    'description' => __( '0 = theme default.', 'avozova' ),
                    'input_attrs' => array(
                        'min'  => 0,
                        'max'  => 100,
                        'step' => 1,
                    ),
                    'priority'    => 30,
                )
            );
        }


        /* -----------------------------------------------------
         * 5.5.1 SEPARATOR SPACING (space left and right of the separator)
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_separator_spacing',
            array(
                'default'           => 0,
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_separator_spacing',
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_breadcrumb_separator_spacing',
                    array(
                        'section'     => 'avozova_breadcrumb_section',
                        'label'       => __( 'Separator Spacing (px)', 'avozova' ),
                        'description' => __( 'Space on the left and right of the separator. 0 = theme default.', 'avozova' ),
                        'priority'    => 31,
                        'input_attrs' => array(
                            'min'  => 0,
                            'max'  => 50,
                            'step' => 1,
                        ),
                    )
                )
            );
        } else {

            $wp_customize->add_control(
                'avozova_breadcrumb_separator_spacing',
                array(
                    'type'        => 'number',
                    'section'     => 'avozova_breadcrumb_section',
                    'label'       => __( 'Separator Spacing (px)', 'avozova' ),
                    'description' => __( 'Space on the left and right of the separator. 0 = theme default.', 'avozova' ),
                    'input_attrs' => array(
                        'min'  => 0,
                        'max'  => 50,
                        'step' => 1,
                    ),
                    'priority'    => 31,
                )
            );
        }


        /* -----------------------------------------------------
         * 5.5.2 DIVIDER AFTER SEPARATOR SPACING (Priority 32)
         *
         * Reusable Divider control (saves nothing).
         * ----------------------------------------------------- */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_breadcrumb_design_divider_2',
                'avozova_breadcrumb_section',
                array( 'type' => 'solid' ),
                32
            );
        }


        /* -----------------------------------------------------
         * 5.6 PADDING (Priority 34)
         *
         * Shown after Margin (33).
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_dimensions',
            array(
                'default'           => array(
                    'desktop' => array( 'top' => '', 'right' => '', 'bottom' => '', 'left' => '' ),
                ),
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    'avozova_breadcrumb_dimensions',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Padding', 'avozova' ),
                        'priority' => 34,
                    )
                )
            );
        }


        /* -----------------------------------------------------
         * 5.7 MARGIN (Priority 33)
         *
         * Same reusable Dimensions control as Padding. Saves
         * desktop / tablet / mobile values (top, right, bottom, left).
         * Shown before Padding (34).
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_margin',
            array(
                'default'           => array(
                    'desktop' => array( 'top' => '', 'right' => '', 'bottom' => '', 'left' => '' ),
                ),
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    'avozova_breadcrumb_margin',
                    array(
                        'section'  => 'avozova_breadcrumb_section',
                        'label'    => __( 'Margin', 'avozova' ),
                        'priority' => 33,
                    )
                )
            );
        }


        /* -----------------------------------------------------
         * 5.8 BORDER WIDTH (Priority 35)
         *
         * Same reusable Dimensions control. Shown after Padding (34).
         * Empty = no border of its own (theme CSS default).
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_border_width',
            array(
                'default'           => array(
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                    'unit'   => 'px',
                    'linked' => '1',
                ),
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_dimensions',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    'avozova_breadcrumb_border_width',
                    array(
                        'section'     => 'avozova_breadcrumb_section',
                        'label'       => __( 'Border Width', 'avozova' ),
                        'priority'    => 35,
                        'input_attrs' => array( 'unit' => 'px' ),
                    )
                )
            );
        }


        /* -----------------------------------------------------
         * 5.9 BORDER RADIUS (Priority 36)
         *
         * Same reusable Dimensions control. T / R / B / L here mean
         * top-left, top-right, bottom-right, bottom-left corners
         * (see the dynamic CSS file for the exact mapping).
         * Shown after Border Width (35).
         * ----------------------------------------------------- */

        $wp_customize->add_setting(
            'avozova_breadcrumb_border_radius',
            array(
                'default'           => array(
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                    'unit'   => 'px',
                    'linked' => '1',
                ),
                'sanitize_callback' => 'avozova_breadcrumb_sanitize_dimensions',
            )
        );

        if ( class_exists( 'Avozova_Dimensions_Control' ) ) {

            $wp_customize->add_control(
                new Avozova_Dimensions_Control(
                    $wp_customize,
                    'avozova_breadcrumb_border_radius',
                    array(
                        'section'     => 'avozova_breadcrumb_section',
                        'label'       => __( 'Border Radius', 'avozova' ),
                        'priority'    => 36,
                        'input_attrs' => array( 'unit' => 'px' ),
                    )
                )
            );
        }
    }

endif;


/* =========================================================
 * 6. CUSTOMIZER HOOK
 * ========================================================= */

add_action(
    'customize_register',
    'avozova_register_breadcrumb_options'
);


/* =========================================================
 * 7. CUSTOMIZER CONTROLS SCRIPT
 * ========================================================= */

if ( ! function_exists( 'avozova_enqueue_breadcrumb_customizer_assets' ) ) :

    /**
     * Enqueue Breadcrumb Customizer controls script.
     *
     * @return void
     */
    function avozova_enqueue_breadcrumb_customizer_assets() {

        /*
         * Kept for the Customizer UI (gear icon font). Their CSS lives in
         * avozova-customizer.css (not inline here).
         */
        wp_enqueue_style( 'dashicons' );

        $candidates = array(
            'assets/js/breadcrumb-options.js',
            'assets/js/customizer/breadcrumb-options.js',
            'assets/js/avozova-breadcrumb.js',
        );

        $relative_path = '';

        foreach ( $candidates as $candidate ) {
            if ( file_exists( get_theme_file_path( $candidate ) ) ) {
                $relative_path = $candidate;
                break;
            }
        }

        if ( '' === $relative_path ) {
            return;
        }

        $file_path = get_theme_file_path( $relative_path );

        wp_enqueue_script(
            'avozova-breadcrumb-customizer',
            get_theme_file_uri( $relative_path ),
            array( 'jquery', 'customize-controls' ),
            (string) filemtime( $file_path ),
            true
        );
    }

endif;

add_action(
    'customize_controls_enqueue_scripts',
    'avozova_enqueue_breadcrumb_customizer_assets'
);