<?php
/**
 * Avozova Theme
 * Main Index Template
 * Blog Posts + Right Sidebar
 *
 * @package Avozova
 */

// Post card renderer (element order, meta order and show/hide from Customizer).
require_once get_theme_file_path( 'inc/render/blog-archive-render.php' );

get_header();
?>
<main id="primary" class="site-main">

    <div class="avozova-blog-container">

        <?php
        /*
         * BREADCRUMB — Header Position: Before Title
         *
         * This template prints no page title, so the breadcrumb sits at the
         * top of the blog container, above the posts and the sidebar.
         * Prints only when Customizer > General > Breadcrumb is set to
         * "Before Title".
         */
        if ( function_exists( 'avozova_render_breadcrumb' ) ) {
            avozova_render_breadcrumb( 'before_title' );
        }
        ?>

        <div class="<?php echo esc_attr( trim( 'avozova-main-layout ' . avozova_blog_archive_wrapper_classes() ) ); ?>">

            <!-- Main Posts Area (Left Column) -->
            <div class="avozova-post-area">

                <?php if ( have_posts() ) : ?>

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

                    <!-- No Posts -->
                    <div class="avozova-no-posts">
                        <h2><?php esc_html_e( 'No Posts Found', 'avozova' ); ?></h2>
                        <p><?php esc_html_e( 'There are currently no posts available.', 'avozova' ); ?></p>
                    </div>

                <?php endif; ?>

                <?php
                /*
                 * Blog posts ke turant baad optional sections ke liye jagah.
                 * Koi bhi plugin yahan apna section jod sakta hai (jaise Pro
                 * plugin ke Products). Kuch juda na ho to yeh kuch nahi dikhata.
                 *
                 * Blog cards aur in sections ke beech divider tabhi chhapta hai
                 * jab hook ne sach mein kuch chhapa ho.
                 */
                ob_start();
                do_action( 'avozova_after_blog_cards' );
                $avozova_extra_sections = trim( ob_get_clean() );

                if ( '' !== $avozova_extra_sections ) :
                    ?>
                    <hr class="avozova-section-divider" />
                    <?php
                    echo $avozova_extra_sections; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hook output is escaped by the code that prints it.
                endif;
                ?>

            </div><!-- .avozova-post-area -->

            <!-- Right Sidebar -->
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