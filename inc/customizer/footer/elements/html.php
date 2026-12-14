<?php
/**
 * File: inc/customizer/footer/elements/html.php
 *
 * Avozova Theme - Footer HTML / Text Element
 *
 * Contains ALL parts of the element:
 *  1. Sanitize callbacks
 *  2. Content helpers (empty check, translation, dynamic tags, wpautop, shortcodes)
 *  3. Front-end render function (avozova_render_footer_html) called by renderer.php
 *  4. Front-end CSS output (design settings + device visibility)
 *  5. Customizer control classes (WP editor, divider)
 *  6. Customizer registration helpers (color, font size)
 *  7. Customizer section + controls (gear opens this section)
 *
 * Section ID must match builder.php gear link:
 * 'avozova_footer_' . 'html' = avozova_footer_html
 *
 * Dynamic tags available inside the content: {year}, {site_name}, {site_url}
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* =========================================================
 * 1. SANITIZE CALLBACKS (named functions, explicit rules)
 * ========================================================= */

if ( ! function_exists( 'avozova_sanitize_footer_html_content' ) ) {

    /**
     * Users with the unfiltered_html capability (normally administrators) may save
     * full HTML (script, iframe, style, forms). Everybody else is limited to wp_kses_post.
     * DISALLOW_UNFILTERED_HTML (and Multisite for non-super-admins) makes the
     * capability check fail, so script/iframe tags are removed silently.
     */
    function avozova_sanitize_footer_html_content( $value ) {
        $value = (string) $value;

        if ( current_user_can( 'unfiltered_html' ) ) {
            return $value;
        }

        return wp_kses_post( $value );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_visibility' ) ) {

    /**
     * Device list (comma separated) = devices where the element is VISIBLE.
     * An empty string is valid and means: hidden on every device.
     * Same format as AVOZOVA_Device_Multi_Control.
     */
    function avozova_sanitize_footer_html_visibility( $value ) {
        if ( is_array( $value ) ) {
            $devices = $value;
        } else {
            $devices = explode( ',', (string) $value );
        }

        $devices = array_map( 'trim', $devices );
        $allowed = array( 'desktop', 'tablet', 'mobile' );
        $devices = array_values( array_unique( array_intersect( $devices, $allowed ) ) );

        return implode( ',', $devices );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_alignment' ) ) {

    /**
     * Only left, center or right are valid. Anything else falls back to left.
     */
    function avozova_sanitize_footer_html_alignment( $value ) {
        $value = (string) $value;
        return in_array( $value, array( 'left', 'center', 'right' ), true ) ? $value : 'left';
    }
}

if ( ! function_exists( 'avozova_footer_html_sanitize_choice' ) ) {

    /**
     * Returns $value when it is one of $allowed, otherwise an empty string.
     */
    function avozova_footer_html_sanitize_choice( $value, $allowed ) {
        $value = (string) $value;
        return in_array( $value, $allowed, true ) ? $value : '';
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_font_weight' ) ) {

    function avozova_sanitize_footer_html_font_weight( $value ) {
        return avozova_footer_html_sanitize_choice( $value, array( '', '300', '400', '500', '600', '700', '800' ) );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_border_style' ) ) {

    function avozova_sanitize_footer_html_border_style( $value ) {
        return avozova_footer_html_sanitize_choice( $value, array( '', 'solid', 'dashed', 'dotted', 'double' ) );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_font_size' ) ) {

    /**
     * Returns '' when empty (so no CSS is printed), otherwise an int between 8 and 100.
     */
    function avozova_sanitize_footer_html_font_size( $value ) {
        $value = absint( $value );
        if ( 0 === $value ) {
            return '';
        }
        return min( 100, max( 8, $value ) );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_line_height' ) ) {

    /**
     * Returns '' when empty, otherwise a unitless number between 0.8 and 3.
     */
    function avozova_sanitize_footer_html_line_height( $value ) {
        if ( ! is_numeric( $value ) ) {
            return '';
        }

        $number = (float) $value;
        if ( $number <= 0 ) {
            return '';
        }

        return (string) round( min( 3, max( 0.8, $number ) ), 2 );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_border_width' ) ) {

    /**
     * Returns '' when 0 or empty, otherwise an int between 1 and 20 (px).
     */
    function avozova_sanitize_footer_html_border_width( $value ) {
        $value = absint( $value );
        if ( 0 === $value ) {
            return '';
        }
        return min( 20, $value );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_border_radius' ) ) {

    /**
     * Returns '' when 0 or empty, otherwise an int between 1 and 100 (px).
     */
    function avozova_sanitize_footer_html_border_radius( $value ) {
        $value = absint( $value );
        if ( 0 === $value ) {
            return '';
        }
        return min( 100, $value );
    }
}

if ( ! function_exists( 'avozova_footer_html_clean_dimensions' ) ) {

    /**
     * Accepts array or JSON string. Every side must be numeric (or empty),
     * unit must be from the allowed list. Values are clamped to -1000..1000
     * (0..1000 for padding) and rounded, so exponent notation like 1e25
     * can never reach the CSS output.
     *
     * @param mixed $value          Raw value.
     * @param bool  $allow_negative Whether negative numbers are allowed (margin) or not (padding).
     * @return array
     */
    function avozova_footer_html_clean_dimensions( $value, $allow_negative ) {
        if ( is_string( $value ) ) {
            $decoded = json_decode( $value, true );
            if ( is_array( $decoded ) ) {
                $value = $decoded;
            }
        }

        if ( ! is_array( $value ) ) {
            return array();
        }

        $allowed_units = array( 'px', 'em', 'rem', '%' );
        $unit          = isset( $value['unit'] ) ? (string) $value['unit'] : 'px';
        if ( ! in_array( $unit, $allowed_units, true ) ) {
            $unit = 'px';
        }

        $min    = $allow_negative ? -1000 : 0;
        $max    = 1000;
        $result = array();

        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
            $raw = isset( $value[ $side ] ) ? trim( (string) $value[ $side ] ) : '';

            if ( '' === $raw || ! is_numeric( $raw ) ) {
                $result[ $side ] = '';
                continue;
            }

            $number = (float) $raw;
            $number = round( max( $min, min( $max, $number ) ), 2 );

            $result[ $side ] = (string) $number;
        }

        $result['unit']   = $unit;
        $result['linked'] = ( isset( $value['linked'] ) && '1' === (string) $value['linked'] ) ? '1' : '0';

        return $result;
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_margin' ) ) {

    function avozova_sanitize_footer_html_margin( $value ) {
        return avozova_footer_html_clean_dimensions( $value, true );
    }
}

if ( ! function_exists( 'avozova_sanitize_footer_html_padding' ) ) {

    function avozova_sanitize_footer_html_padding( $value ) {
        return avozova_footer_html_clean_dimensions( $value, false );
    }
}


/* =========================================================
 * 2. CONTENT HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_html_get_content' ) ) {

    /**
     * Saved content. The default is the site tagline (same default as the Customizer setting).
     */
    function avozova_footer_html_get_content() {
        return (string) get_theme_mod( 'avozova_footer_html_content', get_bloginfo( 'description' ) );
    }
}

if ( ! function_exists( 'avozova_footer_html_is_empty' ) ) {

    /**
     * Single source of truth for "is there any content to output?".
     * Used by the renderer and by the CSS printer so they can never disagree.
     */
    function avozova_footer_html_is_empty() {
        return ( '' === trim( avozova_footer_html_get_content() ) );
    }
}

if ( ! function_exists( 'avozova_footer_html_should_output' ) ) {

    /**
     * True when the element (or its Customizer placeholder) must be output.
     */
    function avozova_footer_html_should_output() {
        return ! avozova_footer_html_is_empty() || is_customize_preview();
    }
}

if ( ! function_exists( 'avozova_footer_html_register_translation' ) ) {

    /**
     * Registers the content with Polylang and WPML so it shows up in their
     * string translation screens.
     */
    function avozova_footer_html_register_translation() {
        if ( avozova_footer_html_is_empty() ) {
            return;
        }

        $content = avozova_footer_html_get_content();

        /* Polylang */
        if ( function_exists( 'pll_register_string' ) ) {
            pll_register_string( 'Footer HTML Content', $content, 'Avozova Theme', true );
        }

        /* WPML */
        if ( has_action( 'wpml_register_single_string' ) ) {
            do_action( 'wpml_register_single_string', 'Avozova Theme', 'Footer HTML Content', $content );
        }
    }
}

add_action( 'init', 'avozova_footer_html_register_translation' );

if ( ! function_exists( 'avozova_footer_html_translate' ) ) {

    function avozova_footer_html_translate( $content ) {
        if ( function_exists( 'pll__' ) ) {
            return pll__( $content );
        }

        return apply_filters( 'wpml_translate_single_string', $content, 'Avozova Theme', 'Footer HTML Content' );
    }
}

if ( ! function_exists( 'avozova_footer_html_replace_tags' ) ) {

    /**
     * Replaces the supported dynamic tags with escaped values.
     */
    function avozova_footer_html_replace_tags( $content ) {
        $tags = array(
            '{year}'      => wp_date( 'Y' ),
            '{site_name}' => esc_html( get_bloginfo( 'name' ) ),
            '{site_url}'  => esc_url( home_url( '/' ) ),
        );

        return str_replace( array_keys( $tags ), array_values( $tags ), $content );
    }
}

if ( ! function_exists( 'avozova_footer_html_protect_blocks' ) ) {

    /**
     * Swaps <script> and <style> blocks for block-level placeholders so that
     * wpautop() cannot inject <p> or <br> tags inside them.
     *
     * @param string $content Content.
     * @param array  $blocks  Filled by reference: placeholder => original block.
     * @return string
     */
    function avozova_footer_html_protect_blocks( $content, &$blocks ) {
        $blocks = array();

        $result = preg_replace_callback(
            '#<(script|style)\b[^>]*>.*?</\1\s*>#is',
            function ( $matches ) use ( &$blocks ) {
                $placeholder            = '<div data-avozova-block="' . count( $blocks ) . '"></div>';
                $blocks[ $placeholder ] = $matches[0];
                return $placeholder;
            },
            $content
        );

        /* preg_replace_callback returns null on error: fall back to the original. */
        return ( null === $result ) ? $content : $result;
    }
}

if ( ! function_exists( 'avozova_footer_html_prepare_content' ) ) {

    /**
     * Translation -> dynamic tags -> protect script/style -> paragraphs ->
     * restore script/style -> shortcodes.
     * The content was already sanitized when it was saved (see avozova_sanitize_footer_html_content).
     */
    function avozova_footer_html_prepare_content( $content ) {
        $content = avozova_footer_html_translate( (string) $content );
        $content = avozova_footer_html_replace_tags( $content );

        $blocks  = array();
        $content = avozova_footer_html_protect_blocks( $content, $blocks );

        $content = wpautop( $content );
        $content = shortcode_unautop( $content );

        if ( ! empty( $blocks ) ) {
            $content = str_replace( array_keys( $blocks ), array_values( $blocks ), $content );
        }

        return do_shortcode( $content );
    }
}


/* =========================================================
 * 3. FRONT-END RENDERER
 *    Called by renderer.php when case is 'html'
 * ========================================================= */

if ( ! function_exists( 'avozova_render_footer_html' ) ) {

    function avozova_render_footer_html() {

        if ( ! avozova_footer_html_should_output() ) {
            return;
        }

        $alignment = avozova_sanitize_footer_html_alignment( get_theme_mod( 'avozova_footer_html_alignment', 'left' ) );
        $classes   = 'avozova-footer-html-wrap avozova-align-' . $alignment;

        /* Customizer preview only: visible placeholder so the empty element can be found and clicked. */
        if ( avozova_footer_html_is_empty() ) {
            ?>
            <div class="<?php echo esc_attr( $classes . ' avozova-footer-html--empty' ); ?>">
                <span><?php esc_html_e( 'HTML / Text: add your content in the Customizer.', 'avozova' ); ?></span>
            </div>
            <?php
            return;
        }
        ?>
        <div class="<?php echo esc_attr( $classes ); ?>">
            <div class="avozova-html-content">
                <?php echo avozova_footer_html_prepare_content( avozova_footer_html_get_content() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized on save, see avozova_sanitize_footer_html_content(). ?>
            </div>
        </div>
        <?php
    }
}


/* =========================================================
 * 4. FRONT-END CSS OUTPUT
 *    Visibility uses the same breakpoints and the same helper
 *    (avozova_get_active_visibility_devices) as the theme's device visibility
 *    engine: desktop >= 1025px, tablet 768-1024px, mobile <= 767px.
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_html_get_visibility_css' ) ) {

    /**
     * Selected devices stay visible, unselected devices are hidden.
     * Requires avozova_get_active_visibility_devices() from the device visibility file.
     *
     * NOTE: an empty saved value must mean "hidden everywhere". Make sure the helper
     * does NOT return its fallback ('desktop') for an empty string, only for a missing value.
     */
    function avozova_footer_html_get_visibility_css() {

        if ( ! function_exists( 'avozova_get_active_visibility_devices' ) ) {
            return '';
        }

        $saved_value    = get_theme_mod( 'avozova_footer_html_visibility', 'desktop,tablet,mobile' );
        $active_devices = avozova_get_active_visibility_devices( $saved_value, 'desktop' );
        $selector       = '.avozova-footer-html-wrap';
        $css            = '';

        if ( ! in_array( 'desktop', $active_devices, true ) ) {
            $css .= '@media screen and (min-width:1025px){' . $selector . '{display:none !important;}}';
        }

        if ( ! in_array( 'tablet', $active_devices, true ) ) {
            $css .= '@media screen and (min-width:768px) and (max-width:1024px){' . $selector . '{display:none !important;}}';
        }

        if ( ! in_array( 'mobile', $active_devices, true ) ) {
            $css .= '@media screen and (max-width:767px){' . $selector . '{display:none !important;}}';
        }

        return $css;
    }
}

if ( ! function_exists( 'avozova_footer_html_get_box_css' ) ) {

    /**
     * Builds margin-* / padding-* declarations from a dimensions setting.
     */
    function avozova_footer_html_get_box_css( $setting_id, $property, $allow_negative ) {
        $box = avozova_footer_html_clean_dimensions( get_theme_mod( $setting_id, array() ), $allow_negative );

        if ( empty( $box ) ) {
            return '';
        }

        $css = '';
        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
            if ( '' !== $box[ $side ] ) {
                $css .= $property . '-' . $side . ':' . $box[ $side ] . $box['unit'] . ';';
            }
        }

        return $css;
    }
}

if ( ! function_exists( 'avozova_footer_html_print_css' ) ) {

    function avozova_footer_html_print_css() {

        if ( ! avozova_footer_html_should_output() ) {
            return;
        }

        $wrapper   = '.avozova-footer-html-wrap';
        $inner     = $wrapper . ' :where(p,li,blockquote)';
        $inner_all = $wrapper . ' :where(p,h1,h2,h3,h4,h5,h6,li,blockquote)';
        $css       = '';

        /* No extra space above the first and below the last block of the content */
        $css .= $wrapper . ' .avozova-html-content > :first-child{margin-top:0;}';
        $css .= $wrapper . ' .avozova-html-content > :last-child{margin-bottom:0;}';

        /* Placeholder style (Customizer preview only) */
        if ( is_customize_preview() ) {
            $css .= $wrapper . '.avozova-footer-html--empty{outline:1px dashed #8c8f94;outline-offset:2px;padding:6px 10px;opacity:.7;font-style:italic;}';
        }

        /* ---------- Wrapper declarations ---------- */
        $rules = '';

        $text_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_html_color', '' ) );
        if ( $text_color ) {
            $rules .= 'color:' . $text_color . ';';
        }

        $font_size_desktop = (int) avozova_sanitize_footer_html_font_size( get_theme_mod( 'avozova_footer_html_font_size', 14 ) );
        $font_size_tablet  = (int) avozova_sanitize_footer_html_font_size( get_theme_mod( 'avozova_footer_html_font_size_tablet', '' ) );
        $font_size_mobile  = (int) avozova_sanitize_footer_html_font_size( get_theme_mod( 'avozova_footer_html_font_size_mobile', '' ) );

        if ( $font_size_desktop > 0 ) {
            $rules .= 'font-size:' . $font_size_desktop . 'px;';
        }

        $font_weight = avozova_sanitize_footer_html_font_weight( get_theme_mod( 'avozova_footer_html_font_weight', '' ) );
        if ( '' !== $font_weight ) {
            $rules .= 'font-weight:' . $font_weight . ';';
        }

        $line_height = avozova_sanitize_footer_html_line_height( get_theme_mod( 'avozova_footer_html_line_height', '' ) );
        if ( '' !== $line_height ) {
            $rules .= 'line-height:' . $line_height . ';';
        }

        $background = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_html_bg_color', '' ) );
        if ( $background ) {
            $rules .= 'background-color:' . $background . ';';
        }

        $rules .= avozova_footer_html_get_box_css( 'avozova_footer_html_padding', 'padding', false );
        $rules .= avozova_footer_html_get_box_css( 'avozova_footer_html_margin', 'margin', true );

        /* Border: printed only when a style and a width are chosen */
        $border_style = avozova_sanitize_footer_html_border_style( get_theme_mod( 'avozova_footer_html_border_style', '' ) );
        $border_width = (int) avozova_sanitize_footer_html_border_width( get_theme_mod( 'avozova_footer_html_border_width', '' ) );
        if ( '' !== $border_style && $border_width > 0 ) {
            $border_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_html_border_color', '' ) );
            $rules       .= 'border-style:' . $border_style . ';';
            $rules       .= 'border-width:' . $border_width . 'px;';
            $rules       .= 'border-color:' . ( $border_color ? $border_color : 'currentColor' ) . ';';
        }

        $border_radius = (int) avozova_sanitize_footer_html_border_radius( get_theme_mod( 'avozova_footer_html_border_radius', '' ) );
        if ( $border_radius > 0 ) {
            $rules .= 'border-radius:' . $border_radius . 'px;';
        }

        if ( '' !== $rules ) {
            $css .= $wrapper . '{' . $rules . '}';
        }

        /* ---------- Inner tags must follow the wrapper settings (theme CSS can override them) ---------- */
        if ( $text_color ) {
            $css .= $inner_all . '{color:inherit;}';
        }

        /*
         * Headings (h1-h6) are intentionally NOT forced to inherit font-size,
         * font-weight and line-height, so their natural hierarchy is kept.
         * Colour is the only property that also applies to headings.
         */
        $inherit = '';
        if ( $font_size_desktop > 0 || $font_size_tablet > 0 || $font_size_mobile > 0 ) {
            $inherit .= 'font-size:inherit;';
        }
        if ( '' !== $font_weight ) {
            $inherit .= 'font-weight:inherit;';
        }
        if ( '' !== $line_height ) {
            $inherit .= 'line-height:inherit;';
        }
        if ( '' !== $inherit ) {
            $css .= $inner . '{' . $inherit . '}';
        }

        /* ---------- Responsive font size (desktop value is the base above) ---------- */
        if ( $font_size_tablet > 0 ) {
            $css .= '@media screen and (max-width:1024px){' . $wrapper . '{font-size:' . $font_size_tablet . 'px;}}';
        }

        if ( $font_size_mobile > 0 ) {
            $css .= '@media screen and (max-width:767px){' . $wrapper . '{font-size:' . $font_size_mobile . 'px;}}';
        }

        /* ---------- Links (doubled class = higher specificity than typical theme link rules) ---------- */
        $link_selector = $wrapper . $wrapper . ' a';

        $link_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_html_link_color', '' ) );
        if ( $link_color ) {
            $css .= $link_selector . '{color:' . $link_color . ';}';
        }

        $link_hover_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_footer_html_link_hover_color', '' ) );
        if ( $link_hover_color ) {
            $css .= $link_selector . ':hover{color:' . $link_hover_color . ';}';
        }

        /* ---------- Visibility ---------- */
        $css .= avozova_footer_html_get_visibility_css();

        echo '<style id="avozova-footer-html-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
    }
}

add_action( 'wp_head', 'avozova_footer_html_print_css', 100 );


/* =========================================================
 * 5. CUSTOMIZER CONTROL CLASSES
 *    Same classes as in the header HTML file. The class_exists() guard
 *    lets whichever file loads first define them, so the footer does not
 *    depend on the header file.
 * ========================================================= */

/* ---------- 5.1 WP editor control ----------
 * The editor is created with wp.editor.initialize() (JavaScript),
 * the same way core's Text widget does it. wp_editor() in PHP does
 * not start TinyMCE inside the Customizer.
 */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'AVOZOVA_WP_Editor_Control' ) ) {

    class AVOZOVA_WP_Editor_Control extends WP_Customize_Control {
        public $type = 'avozova_wp_editor';

        /**
         * Loads the editor scripts and the control's JS file
         * (assets/js/customizer/controls/avozova-wp-editor.js).
         * The JS file starts TinyMCE + Quicktags on this control's textarea
         * when its section opens.
         */
        public function enqueue() {
            wp_enqueue_editor();
            wp_enqueue_media();

            $js_path = '/assets/js/customizer/controls/avozova-wp-editor.js';
            $js_file = get_template_directory() . $js_path;

            wp_enqueue_script(
                'avozova-wp-editor-control',
                get_template_directory_uri() . $js_path,
                array( 'jquery', 'customize-controls' ),
                file_exists( $js_file ) ? filemtime( $js_file ) : null,
                true
            );
        }

        public function render_content() {
            ?>
            <div class="avozova-wp-editor-wrap">
                <?php if ( ! empty( $this->label ) ) : ?>
                    <label for="<?php echo esc_attr( $this->id ); ?>" class="customize-control-title" style="margin-bottom: 8px; display: block; font-weight: 600;">
                        <?php echo esc_html( $this->label ); ?>
                    </label>
                <?php endif; ?>

                <?php if ( ! empty( $this->description ) ) : ?>
                    <span class="description customize-control-description" style="margin-bottom: 8px; display: block;">
                        <?php echo esc_html( $this->description ); ?>
                    </span>
                <?php endif; ?>

                <textarea id="<?php echo esc_attr( $this->id ); ?>" class="widefat" rows="8" <?php $this->link(); ?>><?php echo esc_textarea( $this->value() ); ?></textarea>
            </div>
            <?php
        }
    }
}


/* ---------- 5.2 Divider control ---------- */

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'AVOZOVA_Customize_Divider_Control' ) ) {

    class AVOZOVA_Customize_Divider_Control extends WP_Customize_Control {
        public $type = 'avozova_divider';

        public function render_content() {
            ?>
            <div class="avozova-control-divider" style="border-top: 1px solid #dcdcde; margin: 15px 0;"></div>
            <?php
        }
    }
}


/* =========================================================
 * 6. CUSTOMIZER REGISTRATION HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_footer_html_add_color_control' ) ) {

    /**
     * Registers one color setting + control (Avozova_Color_Control, with core fallback).
     */
    function avozova_footer_html_add_color_control( $wp_customize, $section_id, $setting_id, $label, $priority ) {

        $wp_customize->add_setting(
            $setting_id,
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
                    $setting_id,
                    array(
                        'label'    => $label,
                        'section'  => $section_id,
                        'priority' => $priority,
                    )
                )
            );
        } else {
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
        }
    }
}

if ( ! function_exists( 'avozova_footer_html_add_font_size_control' ) ) {

    /**
     * Registers one font size setting + control (slider, with number input fallback).
     *
     * @param mixed $default Default value of the setting ('' = no CSS printed).
     */
    function avozova_footer_html_add_font_size_control( $wp_customize, $section_id, $setting_id, $label, $priority, $default ) {

        $wp_customize->add_setting(
            $setting_id,
            array(
                'default'           => $default,
                'sanitize_callback' => 'avozova_sanitize_footer_html_font_size',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'AVOZOVA_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Customize_Slider_Control(
                    $wp_customize,
                    $setting_id,
                    array(
                        'label'       => $label,
                        'section'     => $section_id,
                        'priority'    => $priority,
                        'input_attrs' => array(
                            'min'  => 8,
                            'max'  => 100,
                            'step' => 1,
                            'unit' => 'px',
                        ),
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                $setting_id,
                array(
                    'type'        => 'number',
                    'section'     => $section_id,
                    'label'       => $label,
                    'priority'    => $priority,
                    'input_attrs' => array(
                        'min'  => 8,
                        'max'  => 100,
                        'step' => 1,
                    ),
                )
            );
        }
    }
}


/* =========================================================
 * 7. HTML / TEXT SECTION + CONTROLS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_footer_html_customizer' ) ) {

    function avozova_register_footer_html_customizer( $wp_customize ) {

        /* Double-run guard */
        static $done = false;
        if ( $done ) {
            return;
        }
        $done = true;

        $section_id = 'avozova_footer_html';

        /* -----------------------------------------------------
         * SECTION
         * ----------------------------------------------------- */
        $wp_customize->add_section(
            $section_id,
            array(
                'title'    => __( 'HTML / Text', 'avozova' ),
                'priority' => 50,
            )
        );

        /* -----------------------------------------------------
         * TABS (General / Design)
         * ----------------------------------------------------- */
        $wp_customize->add_setting(
            'avozova_footer_html_tab_state',
            array(
                'default'           => 'general',
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'AVOZOVA_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Tabs_Control(
                    $wp_customize,
                    'avozova_footer_html_tab_state',
                    array(
                        'section'  => $section_id,
                        'settings' => array(
                            'avozova_footer_html_tab_state',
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
        /* Without AVOZOVA_Tabs_Control all controls are simply listed one after another (General first, then Design). */

        /* =====================================================
         * GENERAL TAB (priority 10 - 90)
         * ===================================================== */

        /* HTML Content Area (live preview through selective refresh) */
        $wp_customize->add_setting(
            'avozova_footer_html_content',
            array(
                'default'           => get_bloginfo( 'description' ),
                'sanitize_callback' => 'avozova_sanitize_footer_html_content',
                'transport'         => isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh',
            )
        );

        $content_description = __( 'Shortcodes work here. Tags: {year}, {site_name}, {site_url}. Script, iframe and style tags are only kept for users with the unfiltered_html capability.', 'avozova' );

        if ( class_exists( 'AVOZOVA_WP_Editor_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_WP_Editor_Control(
                    $wp_customize,
                    'avozova_footer_html_content',
                    array(
                        'label'       => __( 'HTML / Text Content', 'avozova' ),
                        'description' => $content_description,
                        'section'     => $section_id,
                        'priority'    => 10,
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                'avozova_footer_html_content',
                array(
                    'type'        => 'textarea',
                    'section'     => $section_id,
                    'label'       => __( 'HTML / Text Content', 'avozova' ),
                    'description' => $content_description,
                    'priority'    => 10,
                )
            );
        }

        if ( isset( $wp_customize->selective_refresh ) ) {
            $wp_customize->selective_refresh->add_partial(
                'avozova_footer_html_content',
                array(
                    'selector'            => '.avozova-footer-html-wrap',
                    'settings'            => array( 'avozova_footer_html_content' ),
                    'render_callback'     => 'avozova_render_footer_html',
                    'container_inclusive' => true,
                    'fallback_refresh'    => true,
                )
            );
        }

        /* Visibility Control (multi device select: selected devices = visible) */
        $wp_customize->add_setting(
            'avozova_footer_html_visibility',
            array(
                'default'           => 'desktop,tablet,mobile',
                'sanitize_callback' => 'avozova_sanitize_footer_html_visibility',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'AVOZOVA_Device_Multi_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Device_Multi_Control(
                    $wp_customize,
                    'avozova_footer_html_visibility',
                    array(
                        'label'       => __( 'Visibility', 'avozova' ),
                        'description' => __( 'Selected devices show this element.', 'avozova' ),
                        'section'     => $section_id,
                        'priority'    => 20,
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                'avozova_footer_html_visibility',
                array(
                    'type'        => 'text',
                    'section'     => $section_id,
                    'label'       => __( 'Visibility', 'avozova' ),
                    'description' => __( 'Comma separated devices that show this element: desktop,tablet,mobile', 'avozova' ),
                    'priority'    => 20,
                )
            );
        }

        /* Alignment (footer specific, reusable AVOZOVA_Alignment_Control, with radio fallback) */
        $wp_customize->add_setting(
            'avozova_footer_html_alignment',
            array(
                'default'           => 'left',
                'sanitize_callback' => 'avozova_sanitize_footer_html_alignment',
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
                    'avozova_footer_html_alignment',
                    array(
                        'label'    => __( 'Alignment', 'avozova' ),
                        'section'  => $section_id,
                        'choices'  => $alignment_choices,
                        'priority' => 30,
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                'avozova_footer_html_alignment',
                array(
                    'type'     => 'radio',
                    'section'  => $section_id,
                    'label'    => __( 'Alignment', 'avozova' ),
                    'choices'  => $alignment_choices,
                    'priority' => 30,
                )
            );
        }


        /* =====================================================
         * DESIGN TAB (priority 100+)
         * ===================================================== */

        /* Text Color */
        avozova_footer_html_add_color_control(
            $wp_customize,
            $section_id,
            'avozova_footer_html_color',
            __( 'Text Color', 'avozova' ),
            110
        );

        /* Link Color & Link Hover Color */
        $wp_customize->add_setting(
            'avozova_footer_html_link_color',
            array(
                'default'           => '',
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_setting(
            'avozova_footer_html_link_hover_color',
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
                    'avozova_footer_html_link_color',
                    array(
                        'label'         => __( 'Link Color', 'avozova' ),
                        'section'       => $section_id,
                        'setting_hover' => 'avozova_footer_html_link_hover_color',
                        'priority'      => 120,
                    )
                )
            );
        } else {
            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_footer_html_link_color',
                    array(
                        'label'    => __( 'Link Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 120,
                    )
                )
            );

            $wp_customize->add_control(
                new WP_Customize_Color_Control(
                    $wp_customize,
                    'avozova_footer_html_link_hover_color',
                    array(
                        'label'    => __( 'Link Hover Color', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 125,
                    )
                )
            );
        }

        /* Font Size: Desktop (default 14, same as before) / Tablet / Mobile */
        avozova_footer_html_add_font_size_control(
            $wp_customize,
            $section_id,
            'avozova_footer_html_font_size',
            __( 'Font Size (Desktop)', 'avozova' ),
            130,
            14
        );

        avozova_footer_html_add_font_size_control(
            $wp_customize,
            $section_id,
            'avozova_footer_html_font_size_tablet',
            __( 'Font Size (Tablet)', 'avozova' ),
            131,
            ''
        );

        avozova_footer_html_add_font_size_control(
            $wp_customize,
            $section_id,
            'avozova_footer_html_font_size_mobile',
            __( 'Font Size (Mobile)', 'avozova' ),
            132,
            ''
        );

        /* Font Weight */
        $wp_customize->add_setting(
            'avozova_footer_html_font_weight',
            array(
                'default'           => '',
                'sanitize_callback' => 'avozova_sanitize_footer_html_font_weight',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_html_font_weight',
            array(
                'type'     => 'select',
                'section'  => $section_id,
                'label'    => __( 'Font Weight', 'avozova' ),
                'priority' => 133,
                'choices'  => array(
                    ''    => __( 'Default', 'avozova' ),
                    '300' => __( 'Light (300)', 'avozova' ),
                    '400' => __( 'Normal (400)', 'avozova' ),
                    '500' => __( 'Medium (500)', 'avozova' ),
                    '600' => __( 'Semi Bold (600)', 'avozova' ),
                    '700' => __( 'Bold (700)', 'avozova' ),
                    '800' => __( 'Extra Bold (800)', 'avozova' ),
                ),
            )
        );

        /* Line Height */
        $wp_customize->add_setting(
            'avozova_footer_html_line_height',
            array(
                'default'           => '',
                'sanitize_callback' => 'avozova_sanitize_footer_html_line_height',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_html_line_height',
            array(
                'type'        => 'number',
                'section'     => $section_id,
                'label'       => __( 'Line Height', 'avozova' ),
                'priority'    => 134,
                'input_attrs' => array(
                    'min'  => 0.8,
                    'max'  => 3,
                    'step' => 0.1,
                ),
            )
        );

        /* Divider (control only, no setting needed) */
        if ( class_exists( 'AVOZOVA_Customize_Divider_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Customize_Divider_Control(
                    $wp_customize,
                    'avozova_footer_html_divider_after_typography',
                    array(
                        'section'  => $section_id,
                        'settings' => array(),
                        'priority' => 135,
                    )
                )
            );
        }

        /* Background Color */
        avozova_footer_html_add_color_control(
            $wp_customize,
            $section_id,
            'avozova_footer_html_bg_color',
            __( 'Background Color', 'avozova' ),
            140
        );

        /* Padding (Dimensions Control) */
        $wp_customize->add_setting(
            'avozova_footer_html_padding',
            array(
                'default'           => array(
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                    'unit'   => 'px',
                    'linked' => '1',
                ),
                'sanitize_callback' => 'avozova_sanitize_footer_html_padding',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Dimensions_Control(
                    $wp_customize,
                    'avozova_footer_html_padding',
                    array(
                        'label'    => __( 'Padding', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 150,
                    )
                )
            );
        }

        /* Margin (Dimensions Control) */
        $wp_customize->add_setting(
            'avozova_footer_html_margin',
            array(
                'default'           => array(
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                    'unit'   => 'px',
                    'linked' => '1',
                ),
                'sanitize_callback' => 'avozova_sanitize_footer_html_margin',
                'transport'         => 'refresh',
            )
        );

        if ( class_exists( 'AVOZOVA_Dimensions_Control' ) ) {
            $wp_customize->add_control(
                new AVOZOVA_Dimensions_Control(
                    $wp_customize,
                    'avozova_footer_html_margin',
                    array(
                        'label'    => __( 'Margin', 'avozova' ),
                        'section'  => $section_id,
                        'priority' => 160,
                    )
                )
            );
        }

        /* Border Style */
        $wp_customize->add_setting(
            'avozova_footer_html_border_style',
            array(
                'default'           => '',
                'sanitize_callback' => 'avozova_sanitize_footer_html_border_style',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_html_border_style',
            array(
                'type'     => 'select',
                'section'  => $section_id,
                'label'    => __( 'Border Style', 'avozova' ),
                'priority' => 170,
                'choices'  => array(
                    ''       => __( 'None', 'avozova' ),
                    'solid'  => __( 'Solid', 'avozova' ),
                    'dashed' => __( 'Dashed', 'avozova' ),
                    'dotted' => __( 'Dotted', 'avozova' ),
                    'double' => __( 'Double', 'avozova' ),
                ),
            )
        );

        /* Border Width */
        $wp_customize->add_setting(
            'avozova_footer_html_border_width',
            array(
                'default'           => '',
                'sanitize_callback' => 'avozova_sanitize_footer_html_border_width',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_html_border_width',
            array(
                'type'        => 'number',
                'section'     => $section_id,
                'label'       => __( 'Border Width (px)', 'avozova' ),
                'priority'    => 171,
                'input_attrs' => array(
                    'min'  => 0,
                    'max'  => 20,
                    'step' => 1,
                ),
            )
        );

        /* Border Color */
        avozova_footer_html_add_color_control(
            $wp_customize,
            $section_id,
            'avozova_footer_html_border_color',
            __( 'Border Color', 'avozova' ),
            172
        );

        /* Border Radius */
        $wp_customize->add_setting(
            'avozova_footer_html_border_radius',
            array(
                'default'           => '',
                'sanitize_callback' => 'avozova_sanitize_footer_html_border_radius',
                'transport'         => 'refresh',
            )
        );

        $wp_customize->add_control(
            'avozova_footer_html_border_radius',
            array(
                'type'        => 'number',
                'section'     => $section_id,
                'label'       => __( 'Border Radius (px)', 'avozova' ),
                'priority'    => 173,
                'input_attrs' => array(
                    'min'  => 0,
                    'max'  => 100,
                    'step' => 1,
                ),
            )
        );
    }
}

add_action( 'customize_register', 'avozova_register_footer_html_customizer', 20 );