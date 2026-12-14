<?php
/**
 * File: archive.php
 *
 * The template for displaying archive pages
 * (category, tag, author, date)
 *
 * Uses the same markup, post card renderer and Blog / Archive settings as index.php,
 * so the blog home and the archives always look the same.
 *
 * @package Avozova
 */

// Post card renderer (element order, meta order and show/hide from Customizer).
require_once get_theme_file_path( 'inc/render/blog-archive-render.php' );

get_header();
?>

<main id="primary" class="site-main avozova-archive-area">

    <div class="avozova-blog-container">

        <?php
        /*
         * BREADCRUMB — Header Position: Before Title
         *
         * Same place as in index.php (top of the blog container, above the
         * posts and the sidebar), so the blog home and the archives match.
         * Prints on every archive, also when it has no posts. Prints only
         * when Customizer > General > Breadcrumb is set to "Before Title".
         */
        if ( function_exists( 'avozova_render_breadcrumb' ) ) {
            avozova_render_breadcrumb( 'before_title' );
        }
        ?>

        <div class="<?php echo esc_attr( trim( 'avozova-main-layout ' . avozova_blog_archive_wrapper_classes() ) ); ?>">

            <!-- Main Posts Area -->
            <div class="avozova-post-area">

                <?php if ( have_posts() ) : ?>

                    <header class="page-header">
                        <?php
                        the_archive_title( '<h1 class="page-title">', '</h1>' );
                        the_archive_description( '<div class="archive-description">', '</div>' );
                        ?>
                    </header>

                    <div class="avozova-post-grid <?php echo esc_attr( avozova_blog_archive_layout_class() ); ?>">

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

                    <?php get_template_part( 'template-parts/content', 'none' ); ?>

                <?php endif; ?>

            </div><!-- .avozova-post-area -->

            <!-- Sidebar (Blog / Archive Sidebar Layout, then General > Sidebar) -->
            <?php
            if ( avozova_blog_archive_has_sidebar() ) {
                get_sidebar();
            }
            ?>

        </div><!-- .avozova-main-layout -->

    </div><!-- .avozova-blog-container -->

</main><!-- #primary -->

<?php
get_footer();