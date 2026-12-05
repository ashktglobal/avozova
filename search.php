<?php
/**
 * The template for displaying search results pages
 *
 * Uses the same markup and post cards as index.php / archive.php (Blog / Archive options),
 * with its own options from Customizer: Post Types > Search Page
 * - Search Page Header (title, results count, search form, order, colours, spacing, border)
 *   is printed by avozova_search_page_header_render() in inc/render/search-page-header-render.php.
 *   It can be switched off (the "Nothing Found" message always stays).
 * - Results Layout: grid or list.
 * - Sidebar Layout: "Default" follows General > Sidebar (see inc/dynamic-css/sidebar/common.php).
 * - Post Per Page (inc/render/blog-archive-render.php).
 *
 * @package Avozova
 */

// Post card renderer (element order, meta order and show/hide from Customizer).
require_once get_theme_file_path( 'inc/render/blog-archive-render.php' );

$avozova_layout_class = function_exists( 'avozova_sidebar_layout_class' ) ? avozova_sidebar_layout_class( 'search' ) : '';
$avozova_has_sidebar  = function_exists( 'avozova_has_sidebar' ) ? avozova_has_sidebar( 'search' ) : true;
$avozova_grid_class   = function_exists( 'avozova_search_page_layout_class' ) ? avozova_search_page_layout_class() : '';

get_header();
?>

<main id="primary" class="site-main">

    <div class="avozova-blog-container">

        <div class="<?php echo esc_attr( trim( 'avozova-main-layout ' . $avozova_layout_class ) ); ?>">

            <!-- Main Results Area -->
            <div class="avozova-post-area avozova-search-area">

                <?php if ( have_posts() ) : ?>

                    <?php
                    // Header: breadcrumb, title, results count, search form (inc/render/search-page-header-render.php).
                    if ( function_exists( 'avozova_search_page_header_render' ) ) {
                        avozova_search_page_header_render();
                    }
                    ?>

                    <div class="avozova-post-grid <?php echo esc_attr( $avozova_grid_class ); ?>">

                        <?php while ( have_posts() ) : the_post(); ?>

                            <article id="post-<?php the_ID(); ?>" <?php post_class( 'avozova-post-card' ); ?>>

                                <?php avozova_blog_archive_render_post(); ?>

                            </article>

                        <?php endwhile; ?>

                    </div>

                    <!-- Pagination -->
                    <div class="avozova-pagination">
                        <?php
                        the_posts_pagination(
                            array(
                                'mid_size'  => 1,
                                'prev_text' => esc_html__( '← Previous', 'avozova' ),
                                'next_text' => esc_html__( 'Next →', 'avozova' ),
                            )
                        );
                        ?>
                    </div>

                <?php else : ?>

                    <section class="no-results not-found">
                        <header class="page-header">

                            <?php
                            // Breadcrumb — Header Position: Before Title (no-results state).
                            if ( function_exists( 'avozova_render_breadcrumb' ) ) {
                                avozova_render_breadcrumb( 'before_title' );
                            }
                            ?>

                            <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'avozova' ); ?></h1>
                        </header>

                        <div class="page-content">
                            <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'avozova' ); ?></p>
                            <?php get_search_form(); ?>
                        </div>
                    </section>

                <?php endif; ?>

            </div><!-- .avozova-post-area -->

            <?php
            // Sidebar (sidebar.php). Printed only when the layout is not "No Sidebar".
            if ( $avozova_has_sidebar ) {
                get_sidebar();
            }
            ?>

        </div><!-- .avozova-main-layout -->

    </div><!-- .avozova-blog-container -->

</main><!-- #primary -->

<?php
get_footer();