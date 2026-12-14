<?php
/**
 * File: inc/customizer/global/typography-options.php
 *
 * Avozova Customizer - Typography Options
 * typography-options.php
 *
 * Handles Typography sub-section under Global panel securely.
 * Typography group controls use the reusable Avozova_Drawer_Control,
 * Presets use the reusable Radio Cards (avozova_add_radio_cards),
 * the section uses the reusable Tabs control (Avozova_Tabs_Control),
 * and text colors use the reusable Avozova_Color_Control.
 * Dividers use the reusable Avozova_Universal_Divider component.
 *
 * Each typography group (Body, Headings, H1-H6) is ONE setting that
 * stores a JSON string. Font Size has a Desktop, a Tablet and a Mobile
 * value inside that JSON ('font-size', 'font-size-tablet',
 * 'font-size-mobile'). An empty Tablet / Mobile value means "inherit
 * from the larger device". Old saved values without the two new keys
 * keep working.
 *
 * NOTE: This file does NOT enqueue any CSS or JS. Typography control
 * assets (typography-control.css / typography-control.js) are enqueued
 * by the Global loader (inc/customizer/global/loader.php).
 *
 * NOTE: Which control belongs to which tab is decided in the tabs JS
 * (getControlTab, section 'avozova_typography_section'), by exact control IDs.
 * Both divider controls must be listed there:
 * - 'avozova_typography_preset_divider' (after the Presets).
 * - 'avozova_typography_device_divider' (between the Paragraph Margin Bottom
 *   slider and the Device Visibility switcher).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. TYPOGRAPHY DATA AND SANITIZATION
 * ========================================================= */

/**
 * Default values of one typography group.
 *
 * Single source for the settings, the sanitizer and the drawer fields.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_typography_group_defaults' ) ) {

    function avozova_get_typography_group_defaults() {

        return array(
            'font-family'      => 'inherit',
            'font-weight'      => 'inherit',
            'font-size'        => '',
            'font-size-tablet' => '',
            'font-size-mobile' => '',
            'font-size-unit'   => 'px',
            'line-height'      => '',
            'letter-spacing'   => '',
            'text-transform'   => 'none',
        );
    }
}

/**
 * Allowed font families (value => label).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_typography_font_family_choices' ) ) {

    function avozova_get_typography_font_family_choices() {

        return array(
            'inherit'                => __( 'Default', 'avozova' ),
            'Arial, sans-serif'      => 'Arial',
            'Helvetica, sans-serif'  => 'Helvetica',
            'Georgia, serif'         => 'Georgia',
            'Times New Roman, serif' => 'Times New Roman',
            'Courier New, monospace' => 'Courier New',
            'Verdana, sans-serif'    => 'Verdana',
            'Tahoma, sans-serif'     => 'Tahoma',
            'Trebuchet MS, sans-serif' => 'Trebuchet MS',
            'Palatino Linotype, Book Antiqua, Palatino, serif' => 'Palatino',
        );
    }
}

/**
 * Allowed font weights (value => label).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_typography_font_weight_choices' ) ) {

    function avozova_get_typography_font_weight_choices() {

        return array(
            'inherit' => __( 'Default', 'avozova' ),
            '300'     => __( '300 - Light', 'avozova' ),
            '400'     => __( '400 - Normal', 'avozova' ),
            '500'     => __( '500 - Medium', 'avozova' ),
            '600'     => __( '600 - Semi-Bold', 'avozova' ),
            '700'     => __( '700 - Bold', 'avozova' ),
        );
    }
}

/**
 * Allowed font size units (value => label).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_typography_unit_choices' ) ) {

    function avozova_get_typography_unit_choices() {

        return array(
            'px'  => 'px',
            'em'  => 'em',
            'rem' => 'rem',
        );
    }
}

/**
 * Allowed text transforms (value => button label).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_typography_text_transform_choices' ) ) {

    function avozova_get_typography_text_transform_choices() {

        return array(
            'none'       => __( 'Default', 'avozova' ),
            'capitalize' => 'Aa',
            'uppercase'  => 'AA',
            'lowercase'  => 'aa',
        );
    }
}

/**
 * Typography presets (the Presets cards at the top of the section).
 *
 * The ONLY place a preset is defined. For every preset:
 * - 'label'  : card title.
 * - 'values' : the settings it fills. Each entry is merged over the group
 *              defaults, so only what differs needs to be listed. To make a
 *              preset set sizes, add 'font-size', 'font-size-tablet' and
 *              'font-size-mobile' here, or add more settings (for example
 *              'avozova_h1'). Nothing else has to change.
 *
 * The sample of a card shows "A" in the headings font and weight and "a" in
 * the body font and weight, so a card shows both fonts of the preset. Keep
 * the presets visibly different from each other (only system fonts are in
 * the font list, and Arial and Helvetica look almost the same).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_typography_presets' ) ) {

    function avozova_get_typography_presets() {

        return array(
            'preset-1' => array(
                'label'  => __( 'Default', 'avozova' ),
                'values' => array(
                    'avozova_headings' => array(),
                    'avozova_body'     => array(),
                ),
            ),
            'preset-2' => array(
                'label'  => __( 'Modern', 'avozova' ),
                'values' => array(
                    'avozova_headings' => array(
                        'font-family' => 'Trebuchet MS, sans-serif',
                        'font-weight' => '700',
                    ),
                    'avozova_body'     => array(
                        'font-family' => 'Helvetica, sans-serif',
                        'font-weight' => '400',
                    ),
                ),
            ),
            'preset-3' => array(
                'label'  => __( 'Classic', 'avozova' ),
                'values' => array(
                    'avozova_headings' => array(
                        'font-family' => 'Georgia, serif',
                        'font-weight' => '700',
                    ),
                    'avozova_body'     => array(
                        'font-family' => 'Georgia, serif',
                        'font-weight' => '400',
                    ),
                ),
            ),
            'preset-4' => array(
                'label'  => __( 'Editorial', 'avozova' ),
                'values' => array(
                    'avozova_headings' => array(
                        'font-family' => 'Palatino Linotype, Book Antiqua, Palatino, serif',
                        'font-weight' => '700',
                    ),
                    'avozova_body'     => array(
                        'font-family' => 'Georgia, serif',
                        'font-weight' => '400',
                    ),
                ),
            ),
            'preset-5' => array(
                'label'  => __( 'Minimal', 'avozova' ),
                'values' => array(
                    'avozova_headings' => array(
                        'font-family' => 'Tahoma, sans-serif',
                        'font-weight' => '400',
                    ),
                    'avozova_body'     => array(
                        'font-family' => 'Tahoma, sans-serif',
                        'font-weight' => '400',
                    ),
                ),
            ),
            'preset-6' => array(
                'label'  => __( 'Corporate', 'avozova' ),
                'values' => array(
                    'avozova_headings' => array(
                        'font-family' => 'Arial, sans-serif',
                        'font-weight' => '700',
                    ),
                    'avozova_body'     => array(
                        'font-family' => 'Verdana, sans-serif',
                        'font-weight' => '400',
                    ),
                ),
            ),
        );
    }
}

/**
 * Choices of the Presets radio cards, built from avozova_get_typography_presets().
 *
 * Each card gets:
 * - 'preview' : the "A" (headings font) and "a" (body font) sample.
 * - 'data'    : the complete values of every setting the preset fills.
 *               typography-control.js reads it from the clicked card, so the
 *               values are never written a second time in JavaScript.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_typography_preset_choices' ) ) {

    function avozova_get_typography_preset_choices() {

        $defaults = avozova_get_typography_group_defaults();
        $choices  = array();

        foreach ( avozova_get_typography_presets() as $key => $preset ) {

            $payload = array();

            foreach ( $preset['values'] as $setting_id => $overrides ) {
                $payload[ $setting_id ] = array_merge( $defaults, $overrides );
            }

            $headings = isset( $payload['avozova_headings'] ) ? $payload['avozova_headings'] : $defaults;
            $body     = isset( $payload['avozova_body'] ) ? $payload['avozova_body'] : $defaults;

            $choices[ $key ] = array(
                'label'   => $preset['label'],
                'preview' => array(
                    'parts' => array(
                        array(
                            'text'        => 'A',
                            'font-family' => $headings['font-family'],
                            'font-weight' => $headings['font-weight'],
                        ),
                        array(
                            'text'        => 'a',
                            'font-family' => $body['font-family'],
                            'font-weight' => $body['font-weight'],
                        ),
                    ),
                ),
                'data'    => $payload,
            );
        }

        return $choices;
    }
}

/**
 * Sanitize a number inside the typography JSON.
 *
 * An empty or non numeric value gives an empty string (= not set).
 *
 * @param mixed $value Submitted value.
 * @param float $min   Smallest allowed number.
 * @param float $max   Largest allowed number.
 * @return string
 */
if ( ! function_exists( 'avozova_sanitize_typography_number' ) ) {

    function avozova_sanitize_typography_number( $value, $min = 0, $max = 1000 ) {

        if ( ! is_scalar( $value ) ) {
            return '';
        }

        $value = trim( (string) $value );

        if ( '' === $value || ! is_numeric( $value ) ) {
            return '';
        }

        return (string) max( $min, min( $max, (float) $value ) );
    }
}

/**
 * Sanitize a line height: a number, or a number with px, em, rem or %.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
if ( ! function_exists( 'avozova_sanitize_typography_line_height' ) ) {

    function avozova_sanitize_typography_line_height( $value ) {

        if ( ! is_scalar( $value ) ) {
            return '';
        }

        $value = strtolower( trim( (string) $value ) );

        if ( '' !== $value && preg_match( '/^\d*\.?\d+(px|em|rem|%)?$/', $value ) ) {
            return $value;
        }

        return '';
    }
}

/**
 * Sanitize Typography Group JSON Data.
 *
 * Every field is checked against its allowed choices or as a number, so
 * only safe values can reach the frontend CSS. The result is always a
 * JSON string.
 *
 * @param mixed $value JSON string (or array) from the Customizer.
 * @return string
 */
if ( ! function_exists( 'avozova_sanitize_typography_group' ) ) {

    function avozova_sanitize_typography_group( $value ) {

        $defaults = avozova_get_typography_group_defaults();

        if ( is_string( $value ) ) {
            $value = json_decode( $value, true );
        }

        if ( ! is_array( $value ) ) {
            $value = array();
        }

        // Scalar value of a key, or its default.
        $get = function ( $key ) use ( $value, $defaults ) {

            return ( isset( $value[ $key ] ) && is_scalar( $value[ $key ] ) )
                ? trim( (string) $value[ $key ] )
                : $defaults[ $key ];
        };

        // Value of a key if it is one of the allowed choices, else the default.
        $choice = function ( $key, $choices ) use ( $get, $defaults ) {

            $current = $get( $key );

            return array_key_exists( $current, $choices ) ? $current : $defaults[ $key ];
        };

        $sanitized = array(
            'font-family'      => $choice( 'font-family', avozova_get_typography_font_family_choices() ),
            'font-weight'      => $choice( 'font-weight', avozova_get_typography_font_weight_choices() ),
            'font-size'        => avozova_sanitize_typography_number( $get( 'font-size' ), 0, 1000 ),
            'font-size-tablet' => avozova_sanitize_typography_number( $get( 'font-size-tablet' ), 0, 1000 ),
            'font-size-mobile' => avozova_sanitize_typography_number( $get( 'font-size-mobile' ), 0, 1000 ),
            'font-size-unit'   => $choice( 'font-size-unit', avozova_get_typography_unit_choices() ),
            'line-height'      => avozova_sanitize_typography_line_height( $get( 'line-height' ) ),
            'letter-spacing'   => avozova_sanitize_typography_number( $get( 'letter-spacing' ), -50, 50 ),
            'text-transform'   => $choice( 'text-transform', avozova_get_typography_text_transform_choices() ),
        );

        return wp_json_encode( $sanitized );
    }
}


/* =========================================================
 * 2. CUSTOM SECTION HEADING CONTROL
 * ========================================================= */

/**
 * Custom Section Heading Control for UI Organization
 */
if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Heading_Control' ) ) {
    class Avozova_Heading_Control extends WP_Customize_Control {
        public $type = 'avozova_heading';

        public function render_content() {
            if ( ! empty( $this->label ) ) {
                echo '<h3 class="avozova-customizer-sub-heading">' . esc_html( $this->label ) . '</h3>';
            }
        }
    }
}


/* =========================================================
 * 3. CUSTOM TYPOGRAPHY GROUP CONTROL (Reusable Drawer based)
 * ========================================================= */

/**
 * Typography Group Control.
 *
 * Extends the reusable Avozova_Drawer_Control, so the trigger row
 * (title + gear) and the open / close behavior come from the
 * reusable drawer. Only the typography fields are rendered inside the drawer.
 *
 * It is defined inside a function because Avozova_Drawer_Control must exist
 * before this class can extend it.
 */
if ( ! function_exists( 'avozova_define_typography_group_control' ) ) :

    function avozova_define_typography_group_control() {

        if ( class_exists( 'Avozova_Typography_Group_Control' ) ) {
            return;
        }

        if ( ! class_exists( 'Avozova_Drawer_Control' ) ) {
            return;
        }

        class Avozova_Typography_Group_Control extends Avozova_Drawer_Control {

            public $type = 'avozova_typography_group';

            /**
             * Render the drawer trigger (from the parent) and a divider when needed.
             */
            public function render_content() {

                // Drawer settings for this control.
                $this->show_gear        = true;
                $this->show_visibility  = false;
                $this->show_drag_handle = false;
                $this->show_close       = false;
                $this->drawer_content   = array( $this, 'render_typography_fields' );

                // Divider is required after Body Font and H6 Font.
                $has_divider = in_array(
                    $this->id,
                    array( 'avozova_body', 'avozova_h6' ),
                    true
                );
                ?>
                <div class="avozova-typography-control-wrap">
                    <?php parent::render_content(); ?>

                    <?php
                    // Reusable Divider component (replaces the old empty span).
                    if ( $has_divider && class_exists( 'Avozova_Universal_Divider' ) ) {
                        Avozova_Universal_Divider::output(
                            Avozova_Universal_Divider::get_panel_defaults()
                        );
                    }
                    ?>
                </div>
                <?php
            }

            /**
             * Typography fields. Called by the drawer, inside .avozova-drawer-inner.
             */
            public function render_typography_fields() {

                $defaults   = avozova_get_typography_group_defaults();
                $json_value = $this->value();

                $values = is_string( $json_value ) ? json_decode( $json_value, true ) : null;

                if ( ! is_array( $values ) ) {
                    $values = array();
                }

                // Old saved values may miss the Tablet / Mobile keys.
                $values = wp_parse_args( $values, $defaults );

                if ( ! is_string( $json_value ) || '' === $json_value ) {
                    $json_value = wp_json_encode( $defaults );
                }

                // The Tablet / Mobile placeholders show the size they inherit.
                $desktop_hint = '' !== $values['font-size'] ? $values['font-size'] : '16';
                $mobile_hint  = '' !== $values['font-size-tablet'] ? $values['font-size-tablet'] : $desktop_hint;

                $size_fields = array(
                    'desktop' => array(
                        'class'       => 'avozova-field-font-size',
                        'field'       => 'font-size',
                        'value'       => $values['font-size'],
                        'placeholder' => '16',
                        'label'       => __( 'Desktop', 'avozova' ),
                    ),
                    'tablet'  => array(
                        'class'       => 'avozova-field-font-size-tablet',
                        'field'       => 'font-size-tablet',
                        'value'       => $values['font-size-tablet'],
                        'placeholder' => $desktop_hint,
                        'label'       => __( 'Tablet', 'avozova' ),
                    ),
                    'mobile'  => array(
                        'class'       => 'avozova-field-font-size-mobile',
                        'field'       => 'font-size-mobile',
                        'value'       => $values['font-size-mobile'],
                        'placeholder' => $mobile_hint,
                        'label'       => __( 'Mobile', 'avozova' ),
                    ),
                );
                ?>
                <div class="avozova-typography-fields">

                    <div class="avozova-typography-field-row">
                        <label><?php esc_html_e( 'Font Family', 'avozova' ); ?></label>
                        <select class="avozova-field-font-family" data-field="font-family">
                            <?php foreach ( avozova_get_typography_font_family_choices() as $choice_value => $choice_label ) : ?>
                                <option value="<?php echo esc_attr( $choice_value ); ?>" <?php selected( $values['font-family'], $choice_value ); ?>><?php echo esc_html( $choice_label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="avozova-typography-field-row">
                        <label><?php esc_html_e( 'Font Weight', 'avozova' ); ?></label>
                        <select class="avozova-field-font-weight" data-field="font-weight">
                            <?php foreach ( avozova_get_typography_font_weight_choices() as $choice_value => $choice_label ) : ?>
                                <option value="<?php echo esc_attr( $choice_value ); ?>" <?php selected( $values['font-weight'], $choice_value ); ?>><?php echo esc_html( $choice_label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="avozova-typography-field-row">
                        <label><?php esc_html_e( 'Font Size', 'avozova' ); ?></label>
                        <div class="avozova-size-unit-wrap">

                            <?php
                            /*
                             * Desktop / Tablet / Mobile size fields. The device
                             * switcher (or the native Customizer device icons)
                             * decides which one is visible. The unit is shared.
                             */
                            ?>
                            <div class="avozova-responsive-control" data-avozova-responsive="true">

                                <?php foreach ( $size_fields as $device => $size_field ) : ?>

                                    <div
                                        class="avozova-responsive-field"
                                        data-device="<?php echo esc_attr( $device ); ?>"
                                        <?php if ( 'desktop' !== $device ) : ?>
                                            style="display: none;"
                                        <?php endif; ?>
                                    >
                                        <input
                                            type="number"
                                            min="0"
                                            step="any"
                                            class="<?php echo esc_attr( $size_field['class'] ); ?>"
                                            data-field="<?php echo esc_attr( $size_field['field'] ); ?>"
                                            value="<?php echo esc_attr( $size_field['value'] ); ?>"
                                            placeholder="<?php echo esc_attr( $size_field['placeholder'] ); ?>"
                                            aria-label="<?php
                                                echo esc_attr(
                                                    sprintf(
                                                        /* translators: %s: device name (Desktop, Tablet or Mobile). */
                                                        __( 'Font size (%s)', 'avozova' ),
                                                        $size_field['label']
                                                    )
                                                );
                                            ?>"
                                        />
                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <select class="avozova-field-font-size-unit" data-field="font-size-unit">
                                <?php foreach ( avozova_get_typography_unit_choices() as $choice_value => $choice_label ) : ?>
                                    <option value="<?php echo esc_attr( $choice_value ); ?>" <?php selected( $values['font-size-unit'], $choice_value ); ?>><?php echo esc_html( $choice_label ); ?></option>
                                <?php endforeach; ?>
                            </select>

                        </div>
                    </div>

                    <div class="avozova-typography-field-row avozova-inline-fields">
                        <div class="avozova-half-field">
                            <label><?php esc_html_e( 'Line Height', 'avozova' ); ?></label>
                            <input type="text" class="avozova-field-line-height" data-field="line-height" value="<?php echo esc_attr( $values['line-height'] ); ?>" placeholder="1.6" />
                        </div>
                        <div class="avozova-half-field">
                            <label><?php esc_html_e( 'Letter Spacing', 'avozova' ); ?></label>
                            <input type="text" class="avozova-field-letter-spacing" data-field="letter-spacing" value="<?php echo esc_attr( $values['letter-spacing'] ); ?>" placeholder="0" />
                        </div>
                    </div>

                    <div class="avozova-typography-field-row">
                        <label><?php esc_html_e( 'Text Transform', 'avozova' ); ?></label>
                        <div class="avozova-button-group avozova-field-text-transform" data-field="text-transform">
                            <?php foreach ( avozova_get_typography_text_transform_choices() as $choice_value => $choice_label ) : ?>
                                <button type="button" class="avozova-transform-btn<?php echo ( $choice_value === $values['text-transform'] ) ? ' active' : ''; ?>" data-value="<?php echo esc_attr( $choice_value ); ?>"><?php echo esc_html( $choice_label ); ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <input type="hidden" class="avozova-typography-hidden-val" value="<?php echo esc_attr( $json_value ); ?>" <?php $this->link(); ?> />
                </div>
                <?php
            }
        }
    }

endif;

if ( class_exists( 'Avozova_Drawer_Control' ) ) {
    avozova_define_typography_group_control();
} else {
    // Runs after the drawer class (priority 1) and before registration (priority 10).
    add_action( 'customize_register', 'avozova_define_typography_group_control', 5 );
}


/* =========================================================
 * 4. CUSTOM TOGGLE SWITCH CONTROL
 * ========================================================= */

/**
 * Custom Toggle Switch Control for Underline Content Links.
 *
 * Its styles live in typography-control.css (no inline CSS).
 */
if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Typography_Toggle_Control' ) ) {
    class Avozova_Typography_Toggle_Control extends WP_Customize_Control {
        public $type = 'avozova_toggle';

        public function render_content() {
            $value = $this->value();
            ?>
            <div class="avozova-design-group">
                <div class="avozova-toggle-row avozova-typography-toggle">
                    <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                    <label class="avozova-futuristic-switch">
                        <input
                            type="checkbox"
                            value="1"
                            <?php checked( $value, '1' ); ?>
                            <?php $this->link(); ?>
                            aria-label="<?php echo esc_attr( $this->label ); ?>"
                        />
                        <span class="avozova-slider-knob"></span>
                    </label>
                </div>
            </div>
            <?php
        }
    }
}


/* =========================================================
 * 5. TYPOGRAPHY SECTION REGISTRATION
 * ========================================================= */

if ( ! function_exists( 'avozova_register_typography_options' ) ) {

    function avozova_register_typography_options( $wp_customize ) {

        // Default JSON of every typography group.
        $typography_group_default = wp_json_encode( avozova_get_typography_group_defaults() );

        // Typography Section
        $wp_customize->add_section( 'avozova_typography_section', array(
            'title'    => __( 'Typography', 'avozova' ),
            'panel'    => 'avozova_global_panel',
            'priority' => 10,
        ));


        /* =========================================================
         * 5.1 TABS CONTROL (General / Design) - Top of Section
         *
         * Reusable Avozova_Tabs_Control. Tab visibility is handled by the
         * tabs JS (getControlTab, section 'avozova_typography_section').
         * ========================================================= */

        $wp_customize->add_setting( 'avozova_typography_tab_state', array(
            'default'           => 'general',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control( new Avozova_Tabs_Control( $wp_customize, 'avozova_typography_tab_state', array(
            'section'  => 'avozova_typography_section',
            'priority' => 0,
            'tabs'     => array(
                'general' => __( 'General', 'avozova' ),
                'design'  => __( 'Design', 'avozova' ),
            ),
        )));


        
/* =========================================================
 * 5.2 DESIGN TAB - TEXT COLORS (Headings, Body Text, Links + Hover)
 *
 * Moved here from Global > Colors (color-options.php).
 * Setting IDs, control IDs and defaults are the same as in
 * color-options.php, so the dynamic CSS keeps reading the same settings.
 *
 * Links is a dual control (normal + hover). The hover setting
 * (avozova_link_hover_color) must be registered BEFORE the control.
 * Colors stay at the very top of the Design tab.
 * ========================================================= */

$text_color_controls = array(
    'avozova_heading_color' => array(
        'label'         => __( 'Headings (H1-H6)', 'avozova' ),
        'default'       => '#1d2327',
        'priority'      => 2,
        'hover_setting' => '',
        'hover_default' => '',
    ),
    'avozova_text_color'    => array(
        'label'         => __( 'Body Text', 'avozova' ),
        'default'       => '#333333',
        'priority'      => 3,
        'hover_setting' => '',
        'hover_default' => '',
    ),
    'avozova_link_color'    => array(
        'label'         => __( 'Links', 'avozova' ),
        'default'       => '#0073aa',
        'priority'      => 4,
        'hover_setting' => 'avozova_link_hover_color',
        'hover_default' => '#0073aa',
    ),
);


        foreach ( $text_color_controls as $setting_id => $data ) {

            // Hover setting first (only for dual controls).
            if ( ! empty( $data['hover_setting'] ) ) {
                $wp_customize->add_setting( $data['hover_setting'], array(
                    'default'           => $data['hover_default'],
                    'sanitize_callback' => 'sanitize_hex_color',
                    'transport'         => 'refresh',
                ));
            }

            $wp_customize->add_setting( $setting_id, array(
                'default'           => $data['default'],
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            ));

            $control_args = array(
                'label'    => $data['label'],
                'section'  => 'avozova_typography_section',
                'priority' => $data['priority'],
                'default'  => $data['default'],
            );

            if ( ! empty( $data['hover_setting'] ) ) {
                $control_args['setting_hover'] = $data['hover_setting'];
            }

            $wp_customize->add_control( new Avozova_Color_Control( $wp_customize, $setting_id, $control_args ) );
        }


        /* =========================================================
         * 5.3 PRESETS CONTROL REGISTRATION
         * ========================================================= */

        // Reusable Radio Cards. 6 choices = 6 cards. Each card shows an "A" (headings
        // font) and an "a" (body font) sample and carries the values the preset applies.
        avozova_add_radio_cards( $wp_customize, 'avozova_typography_preset', array(
            'section'   => 'avozova_typography_section',
            'label'     => __( 'Presets', 'avozova' ),
            'default'   => 'preset-1',
            'priority'  => 1,
            'transport' => 'refresh',
            'choices'   => avozova_get_typography_preset_choices(),
        ) );


        /* =========================================================
         * 5.3.1 DIVIDER AFTER PRESETS (Priority 5)
         *
         * Reusable Divider control (saves nothing). Its ID must be listed
         * in the tabs JS (getControlTab), in the same tab as the Presets.
         * ========================================================= */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_typography_preset_divider',
                'avozova_typography_section',
                array( 'type' => 'solid' ),
                5
            );
        }


        /* =========================================================
         * 5.4 GLOBAL TYPOGRAPHY SECTION (Headings Font + Body Font)
         * ========================================================= */

        $wp_customize->add_setting( 'avozova_heading_global_typography', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( new Avozova_Heading_Control( $wp_customize, 'avozova_heading_global_typography', array(
            'label'    => __( 'Global Typography', 'avozova' ),
            'section'  => 'avozova_typography_section',
            'priority' => 10,
        )));

        $global_controls = array(
            'avozova_headings' => __( 'Headings Font', 'avozova' ),
            'avozova_body'     => __( 'Body Font', 'avozova' ),
        );

        $priority = 11;
        foreach ( $global_controls as $setting_id => $label ) {
            $wp_customize->add_setting( $setting_id, array(
                'default'           => $typography_group_default,
                'sanitize_callback' => 'avozova_sanitize_typography_group',
                'transport'         => 'refresh',
            ));

            $wp_customize->add_control( new Avozova_Typography_Group_Control( $wp_customize, $setting_id, array(
                'label'    => $label,
                'section'  => 'avozova_typography_section',
                'priority' => $priority++,
            )));
        }


        /* =========================================================
         * 5.5 INDIVIDUAL HEADINGS SECTION (H1 - H6 Font Controls)
         * ========================================================= */

        $wp_customize->add_setting( 'avozova_heading_individual_headings', array( 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( new Avozova_Heading_Control( $wp_customize, 'avozova_heading_individual_headings', array(
            'label'    => __( 'Individual Headings', 'avozova' ),
            'section'  => 'avozova_typography_section',
            'priority' => 20,
        )));

        $individual_controls = array(
            'avozova_h1' => __( 'H1 Font', 'avozova' ),
            'avozova_h2' => __( 'H2 Font', 'avozova' ),
            'avozova_h3' => __( 'H3 Font', 'avozova' ),
            'avozova_h4' => __( 'H4 Font', 'avozova' ),
            'avozova_h5' => __( 'H5 Font', 'avozova' ),
            'avozova_h6' => __( 'H6 Font', 'avozova' ),
        );

        $priority = 21;
        foreach ( $individual_controls as $setting_id => $label ) {
            $wp_customize->add_setting( $setting_id, array(
                'default'           => $typography_group_default,
                'sanitize_callback' => 'avozova_sanitize_typography_group',
                'transport'         => 'refresh',
            ));

            $wp_customize->add_control( new Avozova_Typography_Group_Control( $wp_customize, $setting_id, array(
                'label'    => $label,
                'section'  => 'avozova_typography_section',
                'priority' => $priority++,
            )));
        }


        /* =========================================================
         * 5.6 PARAGRAPH MARGIN BOTTOM
         * ========================================================= */

        $wp_customize->add_setting( 'avozova_paragraph_margin_bottom', array(
            'default'           => '1.5',
            'sanitize_callback' => avozova_get_number_sanitizer( 0, 5, '1.5' ),
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control( new Avozova_Customize_Slider_Control( $wp_customize, 'avozova_paragraph_margin_bottom', array(
            'label'       => __( 'Paragraph Margin Bottom', 'avozova' ),
            'section'     => 'avozova_typography_section',
            'priority'    => 50,
            'input_attrs' => array(
                'min'  => 0,
                'max'  => 5,
                'step' => 0.1,
                'unit' => 'em',
            ),
        )));


        /* =========================================================
         * 5.6.1 DIVIDER BEFORE THE DEVICE SWITCHER (Priority 51)
         *
         * Reusable Divider control (saves nothing). Its ID must be listed
         * in the tabs JS (getControlTab), in the same tab as the
         * Paragraph Margin Bottom slider.
         * ========================================================= */

        if ( function_exists( 'avozova_add_divider_control' ) ) {

            avozova_add_divider_control(
                $wp_customize,
                'avozova_typography_device_divider',
                'avozova_typography_section',
                array( 'type' => 'solid' ),
                51
            );
        }


        /* =========================================================
         * 5.7 DEVICE SWITCHER
         *
         * UI only: it picks the preview device (like the native Desktop /
         * Tablet / Mobile icons), so the Font Size fields show the matching
         * device. It has no setting ('settings' => array()), so it saves
         * nothing, never refreshes the preview and never marks the
         * Customizer as changed.
         * ========================================================= */

        $wp_customize->add_control( new Avozova_Customize_Device_Visibility_Control( $wp_customize, 'avozova_paragraph_device_visibility', array(
            'label'    => __( 'Device Visibility', 'avozova' ),
            'section'  => 'avozova_typography_section',
            'priority' => 52,
            'settings' => array(),
        )));


        /* =========================================================
         * 5.8 UNDERLINE CONTENT LINKS
         * ========================================================= */

        $wp_customize->add_setting( 'avozova_underline_content_links', array(
            'default'           => '1',
            'sanitize_callback' => 'avozova_sanitize_checkbox',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control( new Avozova_Typography_Toggle_Control( $wp_customize, 'avozova_underline_content_links', array(
            'label'    => __( 'Underline Content Links', 'avozova' ),
            'section'  => 'avozova_typography_section',
            'priority' => 53,
        )));
    }

    add_action( 'customize_register', 'avozova_register_typography_options' );
}