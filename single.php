<?php
/**
 * File: single.php
 *
 * The template for displaying all single posts
 *
 * Customizer: Post Types > Single Post
 *
 * Structure (the same content column as the blog and search pages):
 *   .avozova-single-layout                           grid: content column + Main Sidebar
 *   ├─ .avozova-post-area.avozova-single-post-area   content column
 *   │  └─ section.avozova-single-post                the post section = Single Post Wrapper (Global > Wrapper)
 *   │     ├─ article.avozova-single-post-card        the post (its own card)
 *   │     ├─ .avozova-post-nav                       previous / next
 *   │     ├─ related posts                           (its own box and settings)
 *   │     └─ comments                                (its own box)
 *   └─ Main Sidebar (sidebar.php)
 *
 * Related posts and comments belong to the post, so they sit inside the post
 * section, in the content column, and never run under the Main Sidebar.
 *
 * @package Avozova
 */

// A Customizer switch is "on" unless the user saved it as off.
$avozova_is_on = function ( $setting ) {
    return wp_validate_boolean( get_theme_mod( $setting, true ) );
};

$avozova_layout_class = function_exists( 'avozova_sidebar_layout_class' ) ? avozova_sidebar_layout_class( 'single_post' ) : '';
$avozova_has_sidebar  = function_exists( 'avozova_has_sidebar' ) ? avozova_has_sidebar( 'single_post' ) : false;
$avozova_layout       = function_exists( 'avozova_sidebar_get_layout' ) ? avozova_sidebar_get_layout( 'single_post' ) : 'none';

get_header();
?>

<main id="primary" class="site-main">

    <div class="avozova-single-container">

        <?php
        while ( have_posts() ) :
            the_post();

            $avozova_prev_post = get_previous_post();
            $avozova_next_post = get_next_post();
            ?>

            <div class="<?php echo esc_attr( trim( 'avozova-single-layout ' . $avozova_layout_class . ' avozova-sidebar-active-' . $avozova_layout ) ); ?>">

                <!-- Content Column -->
                <div class="avozova-post-area avozova-single-post-area">

                    <!-- Single Post (its own wrapper: the post, navigation, related posts and comments) -->
                    <section class="avozova-single-post" aria-label="<?php esc_attr_e( 'Post', 'avozova' ); ?>">

                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'avozova-single-post-card' ); ?>>

                            <?php
                            // The Customizer switch and the post's own "Hide Post Title" setting must both allow the title.
                            if ( $avozova_is_on( 'avozova_single_post_title_toggle' ) && apply_filters( 'avozova_display_title', true ) ) {
                                if ( function_exists( 'avozova_render_breadcrumb' ) ) {
                                    avozova_render_breadcrumb( 'before_title' );
                                }

                                if ( function_exists( 'avozova_single_post_header_render' ) ) {
                                    avozova_single_post_header_render();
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
                            if ( function_exists( 'avozova_single_post_footer_render' ) ) {
                                avozova_single_post_footer_render();
                            }
                            ?>

                        </article>

                        <?php
                        // Previous / next post navigation.
                        if ( $avozova_prev_post || $avozova_next_post ) :
                            ?>
                            <nav class="avozova-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'avozova' ); ?>">

                                <div class="avozova-post-nav-prev">
                                    <?php previous_post_link( '%link', '&larr; ' . esc_html__( 'PREVIOUS', 'avozova' ) ); ?>
                                </div>

                                <span class="avozova-post-nav-divider"></span>

                                <div class="avozova-post-nav-next">
                                    <?php next_post_link( '%link', esc_html__( 'NEXT', 'avozova' ) . ' &rarr;' ); ?>
                                </div>

                            </nav>
                        <?php endif; ?>

                        <?php
                        // Related posts, under the navigation, inside the post section.
                        if ( $avozova_is_on( 'avozova_single_post_related_posts' ) ) {
                            get_template_part( 'template-parts/post-types/related-posts' );
                        }

                        // Comments, last, inside the post section.
                        if ( $avozova_is_on( 'avozova_single_post_comments' ) && ( comments_open() || get_comments_number() ) ) {
                            comments_template();
                        }
                        ?>

                    </section><!-- .avozova-single-post -->

                </div><!-- .avozova-post-area -->

                <?php
                // Main Sidebar (sidebar.php). Printed only when the layout is not "No Sidebar".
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