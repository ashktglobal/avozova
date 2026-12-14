<?php
/**
 * File: inc/dynamic-css/site-identity/site-identity.php
 *
 * =========================================================
 * Avozova Theme - Site Identity Dynamic CSS
 * =========================================================
 *
 * Path: inc/dynamic-css/site-identity/site-identity.php
 *
 * Handles Site Identity (logo, title, tagline) options
 * and their dynamic CSS output.
 *
 * Device visibility uses the shared engine avozova_get_visibility_css()
 * (inc/shared/avozova-visibility-css.php), so the breakpoints come from
 * avozova_get_breakpoints() like every other responsive feature.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * Device visibility rules of the Site Identity elements:
 * setting ID => the element it shows / hides and its default devices.
 *
 * The default "desktop,tablet,mobile" keeps the title, tagline and logo
 * visible on every device on a fresh install.
 */
if ( ! function_exists( 'avozova_site_identity_visibility_rules' ) ) {

    function avozova_site_identity_visibility_rules() {

        return array(

            'avozova_site_title_visibility' => array(
                'selector' => '.site-title, .avozova-site-title',
                'default'  => 'desktop,tablet,mobile',
            ),

            'avozova_tagline_visibility' => array(
                'selector' => '.site-description, .avozova-site-description',
                'default'  => 'desktop,tablet,mobile',
            ),

            'avozova_logo_visibility' => array(
                'selector' => '.custom-logo-link, .avozova-site-logo',
                'default'  => 'desktop,tablet,mobile',
            ),

        );
    }
}


/**
 * Output Site Identity Dynamic CSS & Variables in <head>.
 */
if ( ! function_exists( 'avozova_site_identity_css' ) ) {

    function avozova_site_identity_css() {

        /* =================================================
         * SITE IDENTITY OPTIONS
         * (customizer slider ke min/max ke hisaab se clamp)
         * ================================================= */

        $logo_width        = max( 20, min( 500, absint( get_theme_mod( 'avozova_logo_width', 150 ) ) ) );
        $title_font_size   = max( 10, min( 100, absint( get_theme_mod( 'avozova_title_font_size', 24 ) ) ) );
        $tagline_font_size = max( 8, min( 60, absint( get_theme_mod( 'avozova_tagline_font_size', 14 ) ) ) );

        $logo_color       = sanitize_hex_color( (string) get_theme_mod( 'avozova_logo_color', '' ) );
        $site_title_color = sanitize_hex_color( (string) get_theme_mod( 'avozova_site_title_color', '' ) );
        $tagline_color    = sanitize_hex_color( (string) get_theme_mod( 'avozova_tagline_color', '' ) );


        /* -----------------------------------------
         * Site Identity Margin (JSON -> CSS)
         * intval() use kiya hai: number hi jayega (negative margin bhi chalega)
         * aur koi CSS injection nahi ho sakta.
         * Sab values 0 hon toh output skip (theme ka apna margin override na ho).
         * ----------------------------------------- */

        $margin_json = get_theme_mod( 'avozova_site_identity_margin', '' );
        $margin_css  = '';

        if ( ! empty( $margin_json ) && is_string( $margin_json ) ) {

            $margin_data = json_decode( $margin_json, true );

            if ( is_array( $margin_data ) ) {

                $top    = isset( $margin_data['top'] ) ? intval( $margin_data['top'] ) : 0;
                $right  = isset( $margin_data['right'] ) ? intval( $margin_data['right'] ) : 0;
                $bottom = isset( $margin_data['bottom'] ) ? intval( $margin_data['bottom'] ) : 0;
                $left   = isset( $margin_data['left'] ) ? intval( $margin_data['left'] ) : 0;

                if ( $top || $right || $bottom || $left ) {
                    $margin_css = $top . 'px ' . $right . 'px ' . $bottom . 'px ' . $left . 'px';
                }
            }
        }

        // Device visibility: shared engine, shared breakpoints.
        $visibility_css = function_exists( 'avozova_get_visibility_css' )
            ? avozova_get_visibility_css( avozova_site_identity_visibility_rules() )
            : '';


        /* =================================================
         * OUTPUT DYNAMIC CSS
         * ================================================= */
        ?>
        <style type="text/css" id="avozova-site-identity-css-output">

            /* ROOT VARIABLES — SITE IDENTITY */
            :root {
                --avozova-logo-width: <?php echo absint( $logo_width ); ?>px;
                --avozova-title-font-size: <?php echo absint( $title_font_size ); ?>px;
                --avozova-tagline-font-size: <?php echo absint( $tagline_font_size ); ?>px;
                <?php if ( $logo_color ) : ?>
                --avozova-logo-color: <?php echo esc_attr( $logo_color ); ?>;
                <?php endif; ?>
                <?php if ( $site_title_color ) : ?>
                --avozova-site-title-color: <?php echo esc_attr( $site_title_color ); ?>;
                <?php endif; ?>
                <?php if ( $tagline_color ) : ?>
                --avozova-tagline-color: <?php echo esc_attr( $tagline_color ); ?>;
                <?php endif; ?>
            }

            /* LOGO */
            .custom-logo-link img,
            .avozova-site-logo img {
                width: var(--avozova-logo-width);
                max-width: 100%;
                height: auto;
            }

            /* SITE TITLE — title khud <a class="avozova-site-title"> hai,
               isliye '.avozova-site-title' (bina 'a' ke) bhi joda gaya. */
            .site-title a,
            .avozova-site-title,
            .avozova-site-title a {
                font-size: var(--avozova-title-font-size);
            }

            /* TAGLINE */
            .site-description,
            .avozova-site-description {
                font-size: var(--avozova-tagline-font-size);
            }

            <?php if ( $site_title_color ) : ?>
            /* TITLE COLOR */
            .site-title a,
            .avozova-site-title,
            .avozova-site-title a {
                color: var(--avozova-site-title-color);
            }
            <?php endif; ?>

            <?php if ( $tagline_color ) : ?>
            /* TAGLINE COLOR */
            .site-description,
            .avozova-site-description {
                color: var(--avozova-tagline-color);
            }
            <?php endif; ?>

            <?php if ( $logo_color ) : ?>
            /* LOGO COLOR (sirf inline SVG / currentColor wale logo ke liye) */
            .custom-logo-link,
            .avozova-site-logo {
                color: var(--avozova-logo-color);
            }
            <?php endif; ?>

            <?php if ( '' !== $margin_css ) : ?>
            /* MARGIN */
            .avozova-site-identity,
            .site-branding {
                margin: <?php echo esc_attr( $margin_css ); ?>;
            }
            <?php endif; ?>

            <?php if ( '' !== $visibility_css ) : ?>
            /* DEVICE VISIBILITY */
            <?php echo $visibility_css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed selectors and numeric breakpoints only. ?>
            <?php endif; ?>

        </style>
        <?php
    }
}

add_action( 'wp_head', 'avozova_site_identity_css' );