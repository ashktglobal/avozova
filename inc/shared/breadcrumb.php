<?php
/**
 * =========================================================
 * Avozova - Breadcrumb Renderer
 * =========================================================
 *
 * File: inc/shared/breadcrumb.php
 *
 * Builds the breadcrumb trail and loads the markup template.
 * Where it prints is decided by the Customizer setting
 * 'avozova_breadcrumb_header_position':
 *
 *   none          prints nowhere
 *   inside        inside <header>, after the Below Header row
 *   after         right after </header>
 *   before_title  before the page/post title (templates call it)
 *
 * What it prints is decided by 'avozova_breadcrumb_source':
 *
 *   default       the trail built by this file
 *   rank-math     Rank Math's breadcrumbs
 *   yoast         Yoast SEO's breadcrumbs
 *   seopress      SEOPress' breadcrumbs
 *
 * If the chosen SEO plugin is not active (or prints nothing),
 * the default trail is used, so the breadcrumb never disappears.
 *
 * The separator comes from 'avozova_breadcrumb_separator'
 * (default trail only; SEO plugins use their own separator).
 *
 * Templates call:  avozova_render_breadcrumb( 'inside' );
 * Each call prints only when it matches the saved position.
 *
 * Load this file once from functions.php:
 *   require_once get_template_directory() . '/inc/breadcrumb.php';
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. TERM TRAIL HELPER
 * ---------------------------------------------------------
 * Parent terms (oldest first), optionally ending with the
 * term itself.
 * ========================================================= */

if ( ! function_exists( 'avozova_breadcrumb_term_trail' ) ) {

    /**
     * @param WP_Term $term         Term object.
     * @param bool    $include_self Add the term itself as a link.
     * @return array
     */
    function avozova_breadcrumb_term_trail( $term, $include_self = true ) {

        $trail = array();

        if ( ! $term instanceof WP_Term ) {
            return $trail;
        }

        $ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) );

        foreach ( $ancestors as $ancestor_id ) {

            $ancestor = get_term( $ancestor_id, $term->taxonomy );
            $link     = ( $ancestor && ! is_wp_error( $ancestor ) ) ? get_term_link( $ancestor ) : '';

            if ( $ancestor && ! is_wp_error( $ancestor ) && ! is_wp_error( $link ) ) {
                $trail[] = array(
                    'label' => $ancestor->name,
                    'url'   => $link,
                );
            }
        }

        if ( $include_self ) {

            $link = get_term_link( $term );

            if ( ! is_wp_error( $link ) ) {
                $trail[] = array(
                    'label' => $term->name,
                    'url'   => $link,
                );
            }
        }

        return $trail;
    }
}


/* =========================================================
 * 2. BREADCRUMB ITEMS
 * ---------------------------------------------------------
 * Returns an array of items: array( 'label' => '', 'url' => '' ).
 * The last item is the current page (its url is empty).
 * ========================================================= */

if ( ! function_exists( 'avozova_get_breadcrumb_items' ) ) {

    /**
     * @return array
     */
    function avozova_get_breadcrumb_items() {

        $items = array(
            array(
                'label' => __( 'Home', 'avozova' ),
                'url'   => home_url( '/' ),
            ),
        );

        $current = '';

        if ( is_home() ) {

            $blog_id = (int) get_option( 'page_for_posts' );
            $current = $blog_id ? get_the_title( $blog_id ) : __( 'Blog', 'avozova' );

        } elseif ( is_singular() ) {

            $post = get_queried_object();

            if ( $post instanceof WP_Post ) {

                if ( 'post' === $post->post_type ) {

                    $blog_id = (int) get_option( 'page_for_posts' );

                    if ( $blog_id ) {
                        $items[] = array(
                            'label' => get_the_title( $blog_id ),
                            'url'   => get_permalink( $blog_id ),
                        );
                    }

                    $categories = get_the_category( $post->ID );

                    if ( ! empty( $categories ) ) {
                        $items = array_merge( $items, avozova_breadcrumb_term_trail( $categories[0] ) );
                    }

                } else {

                    $post_type = get_post_type_object( $post->post_type );

                    if ( 'page' !== $post->post_type && $post_type && $post_type->has_archive ) {

                        $archive_link = get_post_type_archive_link( $post->post_type );

                        if ( $archive_link ) {
                            $items[] = array(
                                'label' => $post_type->labels->name,
                                'url'   => $archive_link,
                            );
                        }
                    }

                    foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor_id ) {
                        $items[] = array(
                            'label' => get_the_title( $ancestor_id ),
                            'url'   => get_permalink( $ancestor_id ),
                        );
                    }
                }

                $current = get_the_title( $post );
            }

        } elseif ( is_category() || is_tag() || is_tax() ) {

            $term = get_queried_object();

            if ( $term instanceof WP_Term ) {
                $items   = array_merge( $items, avozova_breadcrumb_term_trail( $term, false ) );
                $current = $term->name;
            }

        } elseif ( is_post_type_archive() ) {

            $current = post_type_archive_title( '', false );

        } elseif ( is_author() ) {

            $author  = get_queried_object();
            $current = ( $author instanceof WP_User ) ? $author->display_name : __( 'Author', 'avozova' );

        } elseif ( is_year() ) {

            $current = get_the_date( 'Y' );

        } elseif ( is_month() ) {

            $current = get_the_date( 'F Y' );

        } elseif ( is_day() ) {

            $current = get_the_date();

        } elseif ( is_search() ) {

            /* translators: %s: search term. */
            $current = sprintf( __( 'Search results for "%s"', 'avozova' ), get_search_query() );

        } elseif ( is_404() ) {

            $current = __( 'Page not found', 'avozova' );
        }

        $current = wp_strip_all_tags( (string) $current );

        if ( '' === $current ) {
            $current = __( '(no title)', 'avozova' );
        }

        $items[] = array(
            'label' => $current,
            'url'   => '',
        );

        return apply_filters( 'avozova_breadcrumb_items', $items );
    }
}


/* =========================================================
 * 3. EXTERNAL (SEO PLUGIN) BREADCRUMB
 * ---------------------------------------------------------
 * Returns the plugin's breadcrumb markup, or an empty string
 * when the source is 'default', the plugin function does not
 * exist, or the plugin printed nothing (for example Yoast
 * breadcrumbs switched off in its own settings). An empty
 * string tells the renderer to use the default trail.
 * ========================================================= */

if ( ! function_exists( 'avozova_get_external_breadcrumb' ) ) {

    /**
     * @param string $source Saved 'avozova_breadcrumb_source' value.
     * @return string
     */
    function avozova_get_external_breadcrumb( $source ) {

        $callbacks = array(
            'rank-math' => 'rank_math_the_breadcrumbs',
            'yoast'     => 'yoast_breadcrumb',
            'seopress'  => 'seopress_display_breadcrumbs',
        );

        if ( ! isset( $callbacks[ $source ] ) || ! function_exists( $callbacks[ $source ] ) ) {
            return '';
        }

        ob_start();

        if ( 'yoast' === $source ) {
            yoast_breadcrumb( '', '', true );
        } else {
            call_user_func( $callbacks[ $source ] );
        }

        return trim( (string) ob_get_clean() );
    }
}


/* =========================================================
 * 4. BREADCRUMB RENDER
 * ========================================================= */

if ( ! function_exists( 'avozova_render_breadcrumb' ) ) {

    /**
     * Print the breadcrumb if $position matches the saved Header Position.
     *
     * @param string $position inside | after | before_title.
     * @return void
     */
    function avozova_render_breadcrumb( $position ) {

        $saved = get_theme_mod( 'avozova_breadcrumb_header_position', 'none' );

        if ( 'none' === $saved || $saved !== $position ) {
            return;
        }

        // No breadcrumb on the front page — there is nowhere to go back to.
        if ( is_front_page() ) {
            return;
        }

        // Source: SEO plugin markup, or '' to use the default trail.
        $source   = get_theme_mod( 'avozova_breadcrumb_source', 'default' );
        $external = avozova_get_external_breadcrumb( $source );

        $items = array();

        if ( '' === $external ) {

            $items = avozova_get_breadcrumb_items();

            if ( count( $items ) < 2 ) {
                return;
            }
        }

        // Separator (Customizer value; '»' if nothing is saved).
        $separator = get_theme_mod( 'avozova_breadcrumb_separator', '»' );

        if ( '' === $separator || ! is_string( $separator ) ) {
            $separator = '»';
        }

        $separator = apply_filters( 'avozova_breadcrumb_separator', $separator );

        get_template_part(
            'template-parts/breadcrumb',
            null,
            array(
                'position_class' => str_replace( '_', '-', $position ),
                'use_bar'        => in_array( $position, array( 'inside', 'after' ), true ),
                'external'       => $external,
                'items'          => $items,
                'separator'      => $separator,
            )
        );
    }
}