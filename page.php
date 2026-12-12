<?php
/**
 * The template for displaying all single pages
 *
 * Uses the same layout markup as single.php (assets/css/single-post.css), so posts and pages
 * share one design. The page is an article with the shared card class
 * (.avozova-single-post-card) plus .avozova-single-page for the page's own settings.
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

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'avozova-single-post-card avozova-single-page' ); ?>>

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
                // Sidebar (sidebar.php). Printed only when the layout is not "No Sidebar".
                if ( $avozova_has_sidebar ) {
                    get_sidebar();
                }

                // Comments: a direct child of the grid, so the order can be controlled on mobile.
                if ( comments_open() || get_comments_number() ) {
                    comments_template();
                }
                ?>

            </div><!-- .avozova-single-layout -->

        <?php endwhile; ?>

    </div><!-- .avozova-single-container -->

</main><!-- #primary -->

<?php
get_footer();