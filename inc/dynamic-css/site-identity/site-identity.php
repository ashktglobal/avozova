<?php
/**
 * =========================================================
 * Avozova Theme - Site Identity Dynamic CSS
 * =========================================================
 *
 * Path: inc/dynamic-css/site-identity.php
 *
 * Handles Site Identity (logo, title, tagline) options
 * and their dynamic CSS output.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * Device visibility: jo devices selected NAHI hain unki list return karta hai.
 */
if ( ! function_exists( 'avozova_si_hidden_devices' ) ) {

    function avozova_si_hidden_devices( $mod_name ) {

        $all   = array( 'desktop', 'tablet', 'mobile' );
        $value = get_theme_mod( $mod_name, 'desktop,tablet,mobile' );
        $value = is_string( $value ) ? $value : 'desktop,tablet,mobile';

        $shown = array_intersect(
            $all,
            array_map( 'trim', explode( ',', strtolower( $value ) ) )
        );

        return array_values( array_diff( $all, $shown ) );
    }
}


/**
 * Visibility CSS (media queries) banata hai.
 * Breakpoints: mobile <= 767px | tablet 768-1024px | desktop >= 1025px
 */
if ( ! function_exists( 'avozova_si_visibility_css' ) ) {

    function avozova_si_visibility_css() {

        $queries = array(
            'desktop' => '@media (min-width: 1025px)',
            'tablet'  => '@media (min-width: 768px) and (max-width: 1024px)',
            'mobile'  => '@media (max-width: 767px)',
        );

        $targets = array(
            'avozova_site_title_visibility' => '.site-title, .avozova-site-title',
            'avozova_tagline_visibility'    => '.site-description, .avozova-site-description',
            'avozova_logo_visibility'       => '.custom-logo-link, .avozova-site-logo',
        );

        $css = '';

        foreach ( $targets as $mod_name => $selector ) {
            foreach ( avozova_si_hidden_devices( $mod_name ) as $device ) {
                $css .= $queries[ $device ] . ' { ' . $selector . ' { display: none !important; } }' . "\n";
            }
        }

        return $css;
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

        $visibility_css = avozova_si_visibility_css();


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
            <?php echo $visibility_css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed strings only. ?>
            <?php endif; ?>

        </style>
        <?php
    }
}

add_action( 'wp_head', 'avozova_site_identity_css' );