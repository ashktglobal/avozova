<?php
/**
 * File: inc/dynamic-css/global/color-options.php
 *
 * =========================================================
 * Avozova Theme - Color Dynamic CSS
 * =========================================================
 *
 * Handles Global > Color options and their dynamic CSS
 * output.
 *
 * Text colors (Links, Link Hover, Headings, Body Text) are
 * set in Global > Typography > Design tab, but they are
 * still read here by their setting IDs.
 *
 * Accent colour is used ONLY for the text selection highlight
 * (::selection). It does not affect link colours or buttons.
 *
 * Responsive colors (Accent, Site Background, Surface Color)
 * have separate Tablet and Mobile values. They are output as
 * CSS variable overrides inside media queries, so every rule
 * that uses the variable follows the device automatically.
 *
 * An empty Tablet or Mobile value is skipped, so it inherits
 * from the larger device.
 *
 * An empty or invalid Desktop colour falls back to the default
 * colour, so a variable is never printed empty.
 *
 * Site Background and Surface Color also have a Gradient box (own settings:
 * avozova_site_background_gradient / avozova_content_background_gradient,
 * + _tablet / _mobile). Each gradient goes to its OWN variable and is drawn
 * OVER the color, as background-image only:
 *   body       { background-color: var(--avozova-site-bg);
 *                background-image: var(--avozova-site-bg-image); }
 *   post cards { background-color: var(--avozova-color-surface);
 *                background-image: var(--avozova-content-bg-image); }
 * The color variables stay solid colors (they are also used for text and
 * borders). When a gradient is set, the gradient shows; Clear brings the
 * color back.
 * - Desktop: gradient, or none.
 * - Tablet / Mobile: '' inherits the larger device (nothing printed),
 *   'none' removes the gradient on that device, a gradient replaces it.
 *
 * Device visibility (Site Title, Tagline, Logo) is not printed here:
 * it lives in inc/dynamic-css/site-identity.php, through the shared
 * engine avozova_get_visibility_css().
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * Get one colour theme_mod as a safe hex colour.
 *
 * If the stored value is empty or not a valid hex colour, the default
 * is returned.
 *
 * @param string $setting_id Theme mod name.
 * @param string $default    Default hex colour.
 * @return string Hex colour.
 */
if ( ! function_exists( 'avozova_color_options_get_color' ) ) {

    function avozova_color_options_get_color( $setting_id, $default ) {

        $value = get_theme_mod( $setting_id, $default );
        $color = is_string( $value ) ? sanitize_hex_color( $value ) : '';

        return $color ? $color : $default;
    }
}


/**
 * Get one gradient theme_mod as a value for background-image.
 *
 * Format checks: avozova_parse_gradient() / avozova_build_gradient()
 * (inc/shared/avozova-helpers.php).
 *
 * @param string $setting_id Theme mod name.
 * @return string The clean gradient, 'none', or '' (nothing set: inherit).
 */
if ( ! function_exists( 'avozova_color_options_get_gradient' ) ) {

    function avozova_color_options_get_gradient( $setting_id ) {

        $value = get_theme_mod( $setting_id, '' );

        if ( 'none' === $value ) {
            return 'none';
        }

        $gradient = avozova_parse_gradient( $value );

        return null !== $gradient ? avozova_build_gradient( $gradient ) : '';
    }
}


/**
 * Get the responsive color map.
 *
 * Setting ID => default color and the CSS variables it controls.
 * Tablet / Mobile settings are "<setting id>_tablet" and "<setting id>_mobile".
 *
 * Optional 'gradient': the color's Gradient box setting and the variable
 * its gradient goes to (Tablet / Mobile: "<gradient setting>_tablet" / "_mobile").
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_responsive_color_map' ) ) {

    function avozova_get_responsive_color_map() {

        return array(

            'avozova_accent_color' => array(
                'default' => '#0073aa',
                'vars'    => array(
                    '--avozova-accent',
                ),
            ),

            'avozova_site_background' => array(
                'default'  => '#EEF3F7', // Matches --avozova-color-bg in style.css.
                'vars'     => array(
                    '--avozova-site-bg',
                ),
                'gradient' => array(
                    'setting' => 'avozova_site_background_gradient',
                    'var'     => '--avozova-site-bg-image',
                ),
            ),

            'avozova_content_background' => array(
                'default'  => '#F8FAFC', // Matches --avozova-color-surface in style.css.
                'vars'     => array(
                    '--avozova-content-bg',
                    '--avozova-color-surface',
                ),
                'gradient' => array(
                    'setting' => 'avozova_content_background_gradient',
                    'var'     => '--avozova-content-bg-image',
                ),
            ),

        );
    }
}


/**
 * Build the Tablet and Mobile color overrides.
 *
 * Breakpoints come from avozova_get_breakpoints()
 * (avozova-helpers.php), the same source the Device Visibility engine uses.
 *
 * Defaults: Tablet 1024px and below, Mobile 575px and below.
 *
 * The breakpoints are sorted from the widest to the narrowest here, so
 * Mobile is always printed after Tablet whatever order the helper returns.
 *
 * @return string
 */
if ( ! function_exists( 'avozova_get_responsive_color_css' ) ) {

    function avozova_get_responsive_color_css() {

        $breakpoints = function_exists( 'avozova_get_breakpoints' )
            ? avozova_get_breakpoints()
            : array(
                'tablet' => 1024,
                'mobile' => 575,
            );

        $breakpoints = array_map( 'absint', (array) $breakpoints );

        // Widest first, narrowest last (desktop-first cascade).
        arsort( $breakpoints );

        $map = avozova_get_responsive_color_map();

        $css = '';

        foreach ( $breakpoints as $device => $max_width ) {

            $declarations = '';

            foreach ( $map as $setting_id => $data ) {

                $value = get_theme_mod( $setting_id . '_' . $device, '' );
                $color = is_string( $value ) ? sanitize_hex_color( $value ) : '';

                // Empty = inherit from the larger device.
                if ( ! empty( $color ) ) {

                    foreach ( $data['vars'] as $variable ) {
                        $declarations .= "        {$variable}: {$color};\n";
                    }
                }

                // Gradient box: '' inherits, 'none' removes, a gradient replaces.
                if ( ! empty( $data['gradient'] ) ) {

                    $image = avozova_color_options_get_gradient(
                        $data['gradient']['setting'] . '_' . $device
                    );

                    if ( '' !== $image ) {
                        $declarations .= "        {$data['gradient']['var']}: {$image};\n";
                    }
                }
            }

            if ( '' === $declarations ) {
                continue;
            }

            $css .= "@media screen and (max-width: {$max_width}px) {\n";
            $css .= "    :root {\n";
            $css .= $declarations;
            $css .= "    }\n";
            $css .= "}\n";
        }

        return $css;
    }
}


/**
 * Output Color Dynamic CSS & Variables in <head>.
 */
if ( ! function_exists( 'avozova_color_options_css' ) ) {

    function avozova_color_options_css() {


        /* =================================================
         * COLOR OPTIONS
         *
         * Defaults must match the Customizer registration
         * (customizer/global/color-options.php and the Link /
         * Heading / Body Text colours in typography-options.php).
         * ================================================= */

        $accent_color       = avozova_color_options_get_color( 'avozova_accent_color', '#0073aa' );
        $link_color         = avozova_color_options_get_color( 'avozova_link_color', '#0073aa' );
        $link_hover_color   = avozova_color_options_get_color( 'avozova_link_hover_color', '#0073aa' );
        $heading_color      = avozova_color_options_get_color( 'avozova_heading_color', '#1d2327' );
        $text_color         = avozova_color_options_get_color( 'avozova_text_color', '#333333' );
        $border_color       = avozova_color_options_get_color( 'avozova_border_color', '#D3DEE8' ); // Matches --avozova-color-border in style.css.
        $border_focus_color = avozova_color_options_get_color( 'avozova_border_focus_color', '#0073aa' );
        $site_bg            = avozova_color_options_get_color( 'avozova_site_background', '#EEF3F7' ); // Matches --avozova-color-bg in style.css.
        $content_bg         = avozova_color_options_get_color( 'avozova_content_background', '#F8FAFC' ); // Matches --avozova-color-surface in style.css.

        // Gradients over the site background and surface colors ('' / 'none' -> none).
        $site_bg_image = avozova_color_options_get_gradient( 'avozova_site_background_gradient' );

        if ( '' === $site_bg_image ) {
            $site_bg_image = 'none';
        }

        $content_bg_image = avozova_color_options_get_gradient( 'avozova_content_background_gradient' );

        if ( '' === $content_bg_image ) {
            $content_bg_image = 'none';
        }


        /* =================================================
         * RESPONSIVE COLORS (TABLET / MOBILE)
         * ================================================= */

        $responsive_color_css = avozova_get_responsive_color_css();


        /* =================================================
         * OUTPUT DYNAMIC CSS
         * ================================================= */

        ?>

        <style
            type="text/css"
            id="avozova-color-options-css-output"
        >

            /* =================================================
             * ROOT VARIABLES — COLOR
             * ================================================= */

            :root {

                /* Accent: used ONLY for ::selection (text highlight). */
                --avozova-accent:
                    <?php echo esc_html( $accent_color ); ?>;

                --avozova-links:
                    <?php echo esc_html( $link_color ); ?>;

                --avozova-links-hover:
                    <?php echo esc_html( $link_hover_color ); ?>;

                --avozova-headings:
                    <?php echo esc_html( $heading_color ); ?>;

                --avozova-text:
                    <?php echo esc_html( $text_color ); ?>;

                --avozova-borders:
                    <?php echo esc_html( $border_color ); ?>;

                --avozova-border-focus:
                    <?php echo esc_html( $border_focus_color ); ?>;

                --avozova-site-bg:
                    <?php echo esc_html( $site_bg ); ?>;

                --avozova-site-bg-image:
                    <?php echo esc_html( $site_bg_image ); ?>;

                --avozova-content-bg:
                    <?php echo esc_html( $content_bg ); ?>;

                --avozova-content-bg-image:
                    <?php echo esc_html( $content_bg_image ); ?>;


                /* -----------------------------------------
                 * ALIAS VARIABLES
                 *
                 * Shared theme styles can use these aliases.
                 *
                 * --avozova-color-primary is linked to Link
                 * color, not Accent color.
                 * ----------------------------------------- */

                --avozova-color-surface:
                    <?php echo esc_html( $content_bg ); ?>;

                --avozova-color-border:
                    <?php echo esc_html( $border_color ); ?>;

                --avozova-color-heading:
                    <?php echo esc_html( $heading_color ); ?>;

                --avozova-color-text:
                    <?php echo esc_html( $text_color ); ?>;

                --avozova-color-primary:
                    <?php echo esc_html( $link_color ); ?>;
            }


            /* =================================================
             * RESPONSIVE COLOR OVERRIDES (TABLET / MOBILE)
             * ================================================= */

            <?php echo wp_strip_all_tags( $responsive_color_css ); ?>


            /* =================================================
             * COLOR CSS
             * ================================================= */

            body {

                background-color: var(--avozova-site-bg);
                background-image: var(--avozova-site-bg-image);
                color: var(--avozova-text);
            }


            a {

                color: var(--avozova-links);
            }


            h1,
            h2,
            h3,
            h4,
            h5,
            h6,
            .avozova-post-title a {

                color: var(--avozova-headings);
            }


            /* -----------------------------------------
             * Surface Color — Blog Post Card
             * ----------------------------------------- */

            .avozova-post-card,
            .avozova-post-content {

                background-color: var(--avozova-color-surface) !important;
                background-image: var(--avozova-content-bg-image) !important;
            }


            /* -----------------------------------------
             * Borders
             * ----------------------------------------- */

            hr,
            table,
            table td,
            table th,
            blockquote {

                border-color: var(--avozova-borders);
            }


            /* -----------------------------------------
             * Border Focus — form fields
             * ----------------------------------------- */

            input:focus,
            textarea:focus,
            select:focus {

                border-color: var(--avozova-border-focus);
            }


            /* -----------------------------------------
             * Link Hover
             * ----------------------------------------- */

            a:hover,
            a:focus {

                color: var(--avozova-links-hover);
            }


            /* -----------------------------------------
             * Accent — text selection highlight only
             * ----------------------------------------- */

            ::selection {

                background-color: var(--avozova-accent);
                color: var(--avozova-content-bg);
            }

        </style>

        <?php
    }
}

add_action(
    'wp_head',
    'avozova_color_options_css'
);