<?php
/**
 * File: page.php
 *
 * The template for displaying all single pages
 *
 * Uses the same layout markup as single.php (assets/css/single-post.css), so posts and pages
 * share one design:
 *
 *   .avozova-single-layout
 *     > div.avozova-post-area.avozova-single-page-area   (content column)
 *       > section.avozova-single-page                    (Single Page Wrapper, Global > Wrapper)
 *         > article.avozova-single-post-card.avozova-single-page-card  (the page box)
 *         > comments                                     (its own box, inside the page section)
 *     > aside (Main Sidebar, get_sidebar())
 *
 * The card class (.avozova-single-post-card) is shared with the single post and the product;
 * .avozova-single-page-card carries the page's own settings (Customizer: Post Types > Single Page).
 * .avozova-single-page is the Single Page Wrapper, styled only by Global > Wrapper (Avozova Pro).
 * (.avozova-single-post is the Single Post Wrapper of single.php, not used here.)
 *
 * Customizer: Post Types > Single Page
 *
 * @package Avozova
 */

// The Customizer switch and the page's own "Hide Page Title" setting must both allow the title.
$avozova_show_title   = wp_validate_boolean( get_theme_mod( 'avozova_single_page_title_toggle', true ) ) && apply_filters( 'avozova_display_title', true );

$avozova_layout_class = function_exists( 'avozova_sidebar_layout_class' ) ? avozova_sidebar_layout_class( 'single_page' ) : '';
$avozova_has_sidebar  = function_exists( 'avozova_has_sidebar' ) ? avozova_has_sidebar( 'single_page' ) : false;
$avozova_layout       = function_exists( 'avozova_sidebar_get_layout' ) ? avozova_sidebar_get_layout( 'single_page' ) : 'none';

get_header();
?>

<main id="primary" class="site-main avozova-page-area">

    <div class="avozova-single-container">

        <?php
        while ( have_posts() ) :
            the_post();
            ?>

            <div class="<?php echo esc_attr( trim( 'avozova-single-layout ' . $avozova_layout_class . ' avozova-sidebar-active-' . $avozova_layout ) ); ?>">

                <div class="avozova-post-area avozova-single-page-area">

                    <!-- Single Page (its own wrapper: the page and its comments) -->
                    <section class="avozova-single-page" aria-label="<?php esc_attr_e( 'Page', 'avozova' ); ?>">

                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'avozova-single-post-card avozova-single-page-card' ); ?>>

                            <?php
                            if ( $avozova_show_title ) {
                                if ( function_exists( 'avozova_render_breadcrumb' ) ) {
                                    avozova_render_breadcrumb( 'before_title' );
                                }

                                if ( function_exists( 'avozova_single_page_header_render' ) ) {
                                    avozova_single_page_header_render();
                                }
                            }
                            ?>

                            <div class="entry-content avozova-single-content">
                                <?php
                                the_content();

                                wp_link_pages(
                                    array(
                                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'avozova' ) . ' ',
                                        'after'  => '</div>',
                                    )
                                );
                                ?>
                            </div>

                            <?php
                            if ( function_exists( 'avozova_single_page_footer_render' ) ) {
                                avozova_single_page_footer_render();
                            }
                            ?>

                        </article>

                        <?php
                        // Comments belong to the page, so they sit inside the page section,
                        // under the page, in the content column (never under the Main Sidebar).
                        if ( comments_open() || get_comments_number() ) {
                            comments_template();
                        }
                        ?>

                    </section><!-- .avozova-single-page -->

                </div><!-- .avozova-single-page-area -->

                <?php
                // Sidebar (sidebar.php). Printed only when the layout is not "No Sidebar".
                if ( $avozova_has_sidebar ) {
                    get_sidebar();
                }
                ?>

            </div><!-- .avozova-single-layout -->

        <?php endwhile; ?>

    </div><!-- .avozova-single-container -->

</main><!-- #primary -->

<?php
get_footer();