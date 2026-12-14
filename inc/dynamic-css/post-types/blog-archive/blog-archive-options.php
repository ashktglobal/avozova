<?php
/**
 * File: inc/dynamic-css/post-types/blog-archive/blog-archive-options.php
 *
 * Avozova Theme - Blog / Archive Dynamic CSS
 *
 * Mirrors: inc/customizer/post-types/blog-archive/blog-archive-options.php
 *
 * Only CSS output lives here.
 * - Default values : inc/customizer/post-types/blog-archive/blog-archive-defaults.php (shared, not duplicated)
 * - Selectors      : edit avozova_blog_archive_css_selectors() below if a class name differs
 *
 * CSS-based settings handled here (theme settings):
 *   avozova_blog_design_color_background / _border / _heading / _text / _link
 *   avozova_blog_design_title_size
 *   avozova_blog_data_meta_font_size
 *   avozova_blog_design_taxonomy_font_size
 *
 * Pro settings: Margin, Padding, Border Width and Border Radius are Pro settings. This
 * file prints only their DEFAULT look (from the defaults file), so the card looks right
 * without the plugin. The Avozova Pro plugin prints a saved value after this CSS, so it
 * wins (inc/dynamic-css/post-types/blog-archive/blog-archive-options.php in the plugin).
 * The Pro colors (Divider, Read More button, Heading Hover, Link Hover, Card Hover Border,
 * Badge Background, Badge Text) are printed by the plugin too.
 *
 * Shared helpers (used by the plugin, keep them here):
 *   avozova_blog_archive_css_selectors(), avozova_blog_archive_parse_dimensions(),
 *   avozova_blog_archive_box_value(), avozova_blog_archive_color_value()
 *
 * Handled here too (structure CSS): blog layout, image hover, badge / underline styles,
 * sidebar layout.
 *
 * NOT handled here (template / query work, not CSS):
 *   toggles, elements order, meta order, posts per page, Read More text / icon.
 *
 * Width (Container Layout / Content Width), Container Style and Sidebar Style are NOT
 * blog options: they live in Global > Container and General > Sidebar.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * CSS selectors used by this file (one place to edit).
 */
if ( ! function_exists( 'avozova_blog_archive_css_selectors' ) ) {
    function avozova_blog_archive_css_selectors() {
        return array(
            'card'      => '#avozova-site article.avozova-post-card',
            // Padding goes on the text area, so the featured image can still touch the card edge.
            'content'   => '#avozova-site article.avozova-post-card .avozova-post-content',
            'title'     => '#avozova-site article.avozova-post-card .avozova-post-title, #avozova-site article.avozova-post-card .avozova-post-title a',
            'meta'      => '#avozova-site article.avozova-post-card .avozova-post-meta-simple, #avozova-site article.avozova-post-card .avozova-post-meta-simple span',
            // Categories and tags are printed by the blog archive renderer (when switched on).
            'taxonomy'  => '#avozova-site article.avozova-post-card .avozova-post-categories, #avozova-site article.avozova-post-card .avozova-post-tags',
            // Body text colour: excerpt and the meta line (links inside them have their own Link Color).
            'text'      => '#avozova-site article.avozova-post-card .avozova-post-excerpt, #avozova-site article.avozova-post-card .avozova-post-excerpt p, #avozova-site article.avozova-post-card .avozova-post-meta-simple',
            // Link colour: links inside the meta line, categories, tags and the excerpt (not the title, not Read More).
            // Author and date are <span>s, but blog.css colours them like links, so they follow the Link Color too.
            'links'     => '#avozova-site article.avozova-post-card .avozova-post-meta-simple a, #avozova-site article.avozova-post-card .avozova-post-meta-simple .avozova-meta-author, #avozova-site article.avozova-post-card .avozova-post-meta-simple .avozova-meta-date, #avozova-site article.avozova-post-card .avozova-post-categories a, #avozova-site article.avozova-post-card .avozova-post-tags a, #avozova-site article.avozova-post-card .avozova-post-excerpt a',
            // Title link hover: blog.css turns the title to the primary colour on hover; keep it.
            'title_hover' => '#avozova-site article.avozova-post-card .avozova-post-title a:hover',
            // Read More button (printed by the blog archive renderer).
            'button'    => '#avozova-site article.avozova-post-card .avozova-read-more-btn',
            'button_hover' => '#avozova-site article.avozova-post-card .avozova-read-more-btn:hover',
            // Link hover: the same links as 'links'.
            'links_hover' => '#avozova-site article.avozova-post-card .avozova-post-meta-simple a:hover, #avozova-site article.avozova-post-card .avozova-post-categories a:hover, #avozova-site article.avozova-post-card .avozova-post-tags a:hover, #avozova-site article.avozova-post-card .avozova-post-excerpt a:hover',
            // Card border while hovering (the border is drawn on ::after).
            'card_hover_border' => '#avozova-site article.avozova-post-card:hover::after',
            // Category / tag labels in the Badge style.
            'badge' => '#avozova-site article.avozova-post-card .avozova-post-categories.avozova-style-badge a, #avozova-site article.avozova-post-card .avozova-post-tags.avozova-style-badge a',
            // The divider printed between the meta items ( / - | . ).
            'separator' => '#avozova-site article.avozova-post-card .avozova-post-meta-simple .avozova-meta-separator',
        );
    }
}

/**
 * Parse a Dimensions control value into 4 values (top, right, bottom, left).
 * Accepts JSON (object or array) or a "1,2,3,4" / "1|2|3|4" string.
 * Returns null when nothing usable is stored.
 */
if ( ! function_exists( 'avozova_blog_archive_parse_dimensions' ) ) {
    function avozova_blog_archive_parse_dimensions( $raw ) {

        if ( is_array( $raw ) ) {
            $data = $raw;
        } else {
            $raw  = trim( (string) $raw );
            $data = json_decode( $raw, true );

            if ( ! is_array( $data ) ) {
                $data = preg_split( '/[\s,|]+/', $raw, -1, PREG_SPLIT_NO_EMPTY );
            }
        }

        if ( empty( $data ) ) {
            return null;
        }

        $map = array(
            array( 'top', 't', 0 ),
            array( 'right', 'r', 1 ),
            array( 'bottom', 'b', 2 ),
            array( 'left', 'l', 3 ),
        );

        $out = array();
        $any = false;

        foreach ( $map as $keys ) {
            $value = null;

            foreach ( array( $keys[0], $keys[1], $keys[2] ) as $k ) {
                if ( isset( $data[ $k ] ) && '' !== $data[ $k ] ) {
                    $value = $data[ $k ];
                    break;
                }
            }

            if ( is_string( $value ) ) {
                $value = preg_replace( '/[^0-9.\-]/', '', $value ); // "6px" -> "6".
            }

            if ( null === $value || ! is_numeric( $value ) ) {
                $out[] = 0;
            } else {
                $out[] = (float) $value;
                $any   = true;
            }
        }

        return $any ? $out : null;
    }
}

/**
 * Turn a Dimensions setting into a CSS shorthand value ("10px 20px 10px 20px").
 *
 * Returns an empty string when every side is 0, so nothing is printed and the theme's own
 * static CSS stays in charge until the user really sets a value.
 *
 * Shared with the Avozova Pro plugin.
 *
 * @param string $setting_id     Theme Mod name.
 * @param array  $defaults       Blog / Archive defaults array.
 * @param bool   $allow_negative True for margin; border width and padding cannot be negative.
 * @param bool   $allow_zero     When the user saved the value, "0 0 0 0" is printed too, so the value
 *                               can really be set to 0 (used for padding, and by the plugin to override
 *                               a non-zero default). Only works when $use_saved is true.
 * @param bool   $use_saved      True (default) = read the saved value. False = use the default only
 *                               (the theme prints the default look this way).
 * @return string
 */
if ( ! function_exists( 'avozova_blog_archive_box_value' ) ) {
    function avozova_blog_archive_box_value( $setting_id, $defaults, $allow_negative = false, $allow_zero = false, $use_saved = true ) {

        $default = isset( $defaults[ $setting_id ] ) ? $defaults[ $setting_id ] : '';
        $raw     = $use_saved ? get_theme_mod( $setting_id, $default ) : $default;

        $box = avozova_blog_archive_parse_dimensions( $raw );

        if ( ! $box ) {
            return '';
        }

        if ( ! $allow_negative ) {
            $box = array_map(
                function ( $side ) {
                    return max( 0, $side );
                },
                $box
            );
        }

        if ( array_sum( array_map( 'abs', $box ) ) <= 0 ) {
            // Nothing saved and all zero: stay out of the way. Saved zero (when allowed): print it.
            if ( ! ( $use_saved && $allow_zero && null !== get_theme_mod( $setting_id, null ) ) ) {
                return '';
            }
        }

        return implode( 'px ', $box ) . 'px';
    }
}

/**
 * One Design color, ready for CSS. Returns '' (print nothing) when the value is not a valid
 * hex / var() color, or when it is still the default, so the theme tokens stay in charge.
 *
 * Shared with the Avozova Pro plugin.
 *
 * @param string $color_key Color key: background, border, heading, text, link, divider, button_bg, button_text, button_border (+ _hover).
 * @param array  $defaults  Blog / Archive defaults array.
 * @return string
 */
if ( ! function_exists( 'avozova_blog_archive_color_value' ) ) {
    function avozova_blog_archive_color_value( $color_key, $defaults ) {

        $id      = 'avozova_blog_design_color_' . $color_key;
        $default = isset( $defaults[ $id ] ) ? (string) $defaults[ $id ] : '';
        $value   = get_theme_mod( $id, $default );

        if ( ! is_string( $value ) ) {
            return '';
        }

        $value = trim( $value );

        // Only a hex color or a var(--token) is printed (a palette key is not a CSS value).
        if ( '' === $value || 0 === strpos( $value, 'palette' ) || '' === avozova_sanitize_color_val( $value ) ) {
            return '';
        }

        if ( 0 === strcasecmp( $value, $default ) ) {
            return '';
        }

        return $value;
    }
}

/**
 * CSS for the theme's Design colors (card background / border, heading, text, link).
 */
if ( ! function_exists( 'avozova_blog_archive_color_css' ) ) {
    function avozova_blog_archive_color_css( $defaults, $sel ) {

        $css = '';

        $background = avozova_blog_archive_color_value( 'background', $defaults );
        $border     = avozova_blog_archive_color_value( 'border', $defaults );
        $heading    = avozova_blog_archive_color_value( 'heading', $defaults );
        $text       = avozova_blog_archive_color_value( 'text', $defaults );
        $link       = avozova_blog_archive_color_value( 'link', $defaults );

        if ( '' !== $background ) {
            $css .= $sel['card'] . '{background:' . $background . ';}';
        }

        if ( '' !== $border ) {
            // The border width is drawn on the card's ::after (see Border Width), so both get the colour.
            $css .= $sel['card'] . ',' . $sel['card'] . '::after{border-color:' . $border . ';}';
        }

        if ( '' !== $heading ) {
            $css .= $sel['title'] . '{color:' . $heading . ';}';

            // Title hover: the primary token (the theme's hover) when the Heading Color changed.
            // A Pro Heading Hover Color is printed by the plugin after this rule and wins.
            $css .= $sel['title_hover'] . '{color:var(--avozova-color-primary);}';
        }

        if ( '' !== $text ) {
            $css .= $sel['text'] . '{color:' . $text . ';}';
        }

        if ( '' !== $link ) {
            $css .= $sel['links'] . '{color:' . $link . ';}';
        }

        return $css;
    }
}

/**
 * CSS for the options that change structure, not a number:
 * blog layout (grid / list / cards), image hover, badge / underline styles.
 * The matching classes are added by the blog archive renderer.
 */
if ( ! function_exists( 'avozova_blog_archive_structure_css' ) ) {
    function avozova_blog_archive_structure_css() {

        $grid   = '#avozova-site .avozova-post-grid';
        $card   = '#avozova-site article.avozova-post-card';
        $accent = 'var(--avozova-color-primary,#f97316)';

        $css = '';

        // Blog layout.
        // Grid: no rule here on purpose - the theme's own CSS already draws the grid (3 columns on laptop).
        $css .= $grid . '.avozova-layout-cards{display:grid;grid-template-columns:minmax(0,1fr);}';
        $css .= $grid . '.avozova-layout-list{display:grid;grid-template-columns:minmax(0,1fr);}';
        $css .= $grid . '.avozova-layout-list article.avozova-post-card{display:flex;flex-direction:row;align-items:stretch;}';
        $css .= $grid . '.avozova-layout-list article.avozova-post-card .avozova-post-image{flex:0 0 35%;max-width:35%;}';
        $css .= $grid . '.avozova-layout-list article.avozova-post-card .avozova-post-content{flex:1 1 auto;min-width:0;}';
        $css .= '@media (max-width:768px){'
            . $grid . '.avozova-layout-list article.avozova-post-card{flex-direction:column;}'
            . $grid . '.avozova-layout-list article.avozova-post-card .avozova-post-image{flex:0 0 auto;max-width:100%;}'
            . '}';

        // Featured image hover.
        $css .= $card . ' .avozova-hover-zoom-in,' . $card . ' .avozova-hover-zoom-out{display:block;overflow:hidden;}';
        $css .= $card . ' .avozova-hover-zoom-in img,' . $card . ' .avozova-hover-zoom-out img{transition:transform .4s ease;}';
        $css .= $card . ' .avozova-hover-zoom-in:hover img{transform:scale(1.08);}';
        $css .= $card . ' .avozova-hover-zoom-out img{transform:scale(1.08);}';
        $css .= $card . ' .avozova-hover-zoom-out:hover img{transform:scale(1);}';

        // Categories / tags: badge and underline styles.
        $css .= $card . ' .avozova-post-categories.avozova-style-badge a,' . $card . ' .avozova-post-tags.avozova-style-badge a{'
            . 'display:inline-block;padding:2px 10px;border-radius:999px;background:' . $accent . ';color:#fff;text-decoration:none;}';
        $css .= $card . ' .avozova-post-categories.avozova-style-underline a{text-decoration:underline;}';

        /*
         * Sidebar Layout = an exception for the blog pages only.
         * The shared sidebar helpers live in inc/dynamic-css/sidebar/common.php.
         * Both functions are checked before they are called, so a missing helper
         * cannot cause a Fatal Error.
         */
        if (
            ! is_search()
            && function_exists( 'avozova_sidebar_layout_class' )
            && function_exists( 'avozova_sidebar_exception_css' )
            && '' !== avozova_sidebar_layout_class( 'blog' )
        ) {
            $css .= avozova_sidebar_exception_css(
                '#avozova-site .avozova-main-layout',
                769
            );
        }

        return $css;
    }
}

/**
 * CSS for the Featured Image drawer: ratio, fit, no-image placeholder, hover overlay.
 * The matching classes are added by the blog archive renderer.
 */
if ( ! function_exists( 'avozova_blog_archive_image_css' ) ) {
    function avozova_blog_archive_image_css() {

        if ( ! function_exists( 'avozova_blog_archive_get_field' ) ) {
            return '';
        }

        $card   = '#avozova-site article.avozova-post-card';
        $img    = $card . ' .avozova-post-image img';
        $ratio  = avozova_blog_archive_get_field( 'featured_image', 'ratio_type' );
        $fit    = avozova_blog_archive_get_field( 'featured_image', 'fit' );

        $ratios = array(
            '1-1'  => '1 / 1',
            '4-3'  => '4 / 3',
            '3-2'  => '3 / 2',
            '16-9' => '16 / 9',
        );

        $css = '';

        // Image ratio. 'original' keeps each photo's own shape.
        if ( 'original' === $ratio ) {
            $css      .= $img . '{aspect-ratio:auto;height:auto;}';
            $ph_ratio  = '16 / 9';
        } elseif ( isset( $ratios[ $ratio ] ) ) {
            $css      .= $img . '{aspect-ratio:' . $ratios[ $ratio ] . ';}';
            $ph_ratio  = $ratios[ $ratio ];
        } else {
            $ph_ratio = '1 / 1';
        }

        // Image fit.
        if ( 'contain' === $fit || 'cover' === $fit ) {
            $css .= $img . '{object-fit:' . $fit . ';}';
        }

        // Placeholder for posts without a featured image.
        $css .= $card . ' .avozova-image-placeholder{display:flex;align-items:center;justify-content:center;'
            . 'aspect-ratio:' . $ph_ratio . ';background:var(--avozova-color-border,#e5e7eb);color:var(--avozova-color-text,#64748b);}';
        $css .= $card . ' .avozova-image-placeholder svg{opacity:.5;}';

        // Hover overlay.
        $css .= $card . ' .avozova-overlay-dark,' . $card . ' .avozova-overlay-accent{position:relative;}';
        $css .= $card . ' .avozova-overlay-dark::after,' . $card . ' .avozova-overlay-accent::after{content:"";position:absolute;'
            . 'top:0;right:0;bottom:0;left:0;opacity:0;transition:opacity .3s ease;pointer-events:none;}';
        $css .= $card . ' .avozova-overlay-dark::after{background:rgba(0,0,0,.4);}';
        $css .= $card . ' .avozova-overlay-accent::after{background:var(--avozova-color-primary,#f97316);}';
        $css .= $card . ' .avozova-overlay-accent:hover::after{opacity:.35;}';
        $css .= $card . ' .avozova-overlay-dark:hover::after{opacity:1;}';

        return $css;
    }
}

/**
 * Build and print the Blog / Archive CSS.
 */
if ( ! function_exists( 'avozova_blog_archive_dynamic_css' ) ) {
    function avozova_blog_archive_dynamic_css() {

        // Blog home, archives and the search results (they share the same post cards).
        if ( ! ( is_home() || is_archive() || is_search() ) ) {
            return;
        }

        $defaults = require get_template_directory() . '/inc/customizer/post-types/blog-archive/blog-archive-defaults.php';
        $sel      = avozova_blog_archive_css_selectors();
        $css      = '';

        // 0. Colors (Design tab): card background / border, heading, text, link.
        $css .= avozova_blog_archive_color_css( $defaults, $sel );

        // 1. Border Radius (post card): the DEFAULT look only. A saved Pro value is printed by the plugin.
        $radius = avozova_blog_archive_parse_dimensions( $defaults['avozova_blog_design_border_radius'] );

        if ( $radius ) {
            // Radius can never be negative.
            $radius = array_map(
                function ( $corner ) {
                    return max( 0, $corner );
                },
                $radius
            );

            $radius_css = implode( 'px ', $radius ) . 'px';

            // Card radius + overflow:hidden clips its inner elements consistently.
            // isolation:isolate protects the corners during hover transforms.
            // clip-path is intentionally omitted because it clips the card box-shadow.
            $css .= $sel['card'] . '{border-radius:' . $radius_css . ';overflow:hidden;isolation:isolate;}';

            // Image gets no independent radius; the card clips it.
            $img_wrap = $sel['card'] . ' .avozova-post-image';
            $css .= $img_wrap . '{display:block;border-radius:0;overflow:hidden;}';
            $css .= $img_wrap . ' img{border-radius:0;display:block;width:100%;}';
        }

        // 2. Border Width, Margin, Padding: the DEFAULT look only (Pro prints a saved value).
        // Border Width needs a style and a colour too, or the browser draws nothing.
        $box_rules = array(
            'avozova_blog_design_border_width' => array(
                // Border is on the card's ::after, above the image.
                'selector' => $sel['card'] . '::after',
                'property' => 'border-width',
                'negative' => false,
                'extra'    => 'border-style:solid;',
            ),
            'avozova_blog_design_margin' => array(
                'selector' => $sel['card'],
                'property' => 'margin',
                'negative' => true,
                'extra'    => '',
            ),
            'avozova_blog_design_padding' => array(
                'selector' => $sel['content'],
                'property' => 'padding',
                'negative' => false,
                'extra'    => '',
            ),
        );

        foreach ( $box_rules as $setting_id => $rule ) {
            $value = avozova_blog_archive_box_value(
                $setting_id,
                $defaults,
                $rule['negative'],
                false,
                false
            );

            if ( '' !== $value ) {
                $css .= $rule['selector'] . '{' . $rule['property'] . ':' . $value . ';' . $rule['extra'] . '}';
            }
        }

        // 3. Post Title Size.
        $title_size = absint( get_theme_mod( 'avozova_blog_design_title_size', $defaults['avozova_blog_design_title_size'] ) );

        if ( $title_size > 0 ) {
            $css .= $sel['title'] . '{font-size:' . $title_size . 'px;}';
        }

        // 4. Meta Font Size.
        $meta_size = absint( get_theme_mod( 'avozova_blog_data_meta_font_size', $defaults['avozova_blog_data_meta_font_size'] ) );

        if ( $meta_size > 0 ) {
            $css .= $sel['meta'] . '{font-size:' . $meta_size . 'px;}';
        }

        // 5. Taxonomy Font Size (categories / tags).
        $tax_size = absint( get_theme_mod( 'avozova_blog_design_taxonomy_font_size', $defaults['avozova_blog_design_taxonomy_font_size'] ) );

        if ( $tax_size > 0 ) {
            $css .= $sel['taxonomy'] . '{font-size:' . $tax_size . 'px;}';
        }

        // 6. Structure CSS: blog layouts, image hover, category / tag styles.
        $css .= avozova_blog_archive_structure_css();
        $css .= avozova_blog_archive_image_css();

        if ( '' === $css ) {
            return;
        }

        /* Numbers are cast or parsed, colors are hex / var() only, keywords are whitelisted above; tags are stripped as a last safety net. */
        echo '<style id="avozova-blog-archive-dynamic-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
    }
}

add_action( 'wp_head', 'avozova_blog_archive_dynamic_css', 99 );