<?php
/**
 * File: template-parts/post-types/blog-posts.php
 *
 * Avozova - Blog Posts (list + Main Sidebar)
 *
 * The blog post list: page heading (screen readers), breadcrumb, the hooks
 * before the post cards, post cards, pagination, the hooks after the blog
 * posts and the Main Sidebar.
 *
 * Structure:
 *   .avozova-main-layout
 *   ├─ .avozova-post-area             content column
 *   │  ├─ section.avozova-blog-posts  the blog posts (cards + pagination) = Blog Posts Wrapper
 *   │  │  ├─ 'avozova_before_blog_posts'  inside the wrapper, right above the cards
 *   │  │  │                               (for example the Blog Category Bar)
 *   │  │  ├─ post cards
 *   │  │  └─ pagination
 *   │  ├─ 'avozova_after_blog_posts'  the Blog Posts' own sidebar, right below them
 *   │  │                              (Blog Posts Sidebar of the Pro plugin)
 *   │  ├─ divider                     only when the blog posts show and the next hook prints something
 *   │  └─ 'avozova_after_blog_cards'  other sections with their own wrapper
 *   │                                 (for example the Product Posts of the Pro plugin)
 *   └─ Main Sidebar (sidebar.php)
 *
 * Blog Posts on the main page are not printed when:
 *  - Customizer > Blog / Archive > Enable Blog Posts is off, or
 *  - the site has no blog posts (no "No Posts Found" message there).
 * Then the Blog Posts Wrapper and its own sidebar are not printed at all.
 * The header, footer and the sidebars still show.
 *
 * Empty content column (no blog posts and no other sections): the content
 * column and the layout grid are not printed. The Main Sidebar is printed on
 * its own and takes the full width, so no empty grid row and no grid gap is
 * left behind (on any device, with any Main Sidebar layout).
 *
 * Used by:
 *  - home.php  : the blog posts page
 *  - index.php : the fallback template
 *
 * One card: template-parts/post-types/post-card.php (through avozova_blog_archive_render_post()).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Post card renderer (element order, meta order and show/hide from Customizer).
require_once get_theme_file_path( 'inc/render/blog-archive-render.php' );

/*
 * Show the Blog Posts Wrapper?
 * - Main page (home): only when there are posts AND Enable Blog Posts is on.
 *   No posts, or switched off: nothing about posts is printed, not even
 *   "No Posts Found".
 * - Anywhere else (the index.php fallback, for example an empty search):
 *   always, with "No Posts Found" when empty, because the reader asked for posts.
 */
$avozova_show_blog_posts = is_home() ? ( have_posts() && avozova_is_blog_posts_enabled() ) : true;
?>
<div class="avozova-blog-container">

    <?php
    /*
     * Page heading for screen readers and search engines. The cards use <h2>
     * titles, so the page needs one <h1> above them. It is visually hidden.
     * Posts page: its own title. Blog on the front page: the site name.
     */
    $avozova_page_heading = ( is_home() && ! is_front_page() ) ? single_post_title( '', false ) : get_bloginfo( 'name' );
    ?>
    <h1 class="screen-reader-text"><?php echo esc_html( $avozova_page_heading ); ?></h1>

    <?php
    /*
     * BREADCRUMB — Header Position: Before Title
     *
     * This template prints no visible page title, so the breadcrumb sits at the
     * top of the blog container, above the posts and the sidebar.
     * Prints only when Customizer > General > Breadcrumb is set to
     * "Before Title".
     */
    if ( function_exists( 'avozova_render_breadcrumb' ) ) {
        avozova_render_breadcrumb( 'before_title' );
    }
    ?>

    <?php
    /*
     * CONTENT COLUMN
     *
     * Built first and kept in a buffer, so the template knows whether the
     * content column has anything in it before the layout grid is printed.
     */
    ob_start();
    ?>

    <?php if ( $avozova_show_blog_posts ) : ?>

        <!-- Blog Posts (its own wrapper: a <section>, with a name for screen readers) -->
        <section class="avozova-blog-posts" aria-label="<?php esc_attr_e( 'Blog Posts', 'avozova' ); ?>">

            <?php
            /*
             * Inside the Blog Posts Wrapper, right above the post cards (for
             * example the Blog Category Bar). It runs before the have_posts()
             * check, so it also shows above "No Posts Found" and the reader
             * can move on to another category. Nothing is printed when
             * nothing is hooked.
             */
            do_action( 'avozova_before_blog_posts' );
            ?>

            <?php if ( have_posts() ) : ?>

                <div class="avozova-post-grid <?php echo esc_attr( avozova_blog_archive_layout_class() ); ?>">

                    <?php while ( have_posts() ) : the_post(); ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'avozova-post-card' ); ?>>

                            <?php avozova_blog_archive_render_post(); ?>

                        </article>

                    <?php endwhile; ?>

                </div>

                <?php
                /*
                 * Pagination: the wrapper is printed only when there is more than one page,
                 * so a single page leaves no empty box (and no empty margin) behind.
                 */
                $avozova_pagination = get_the_posts_pagination(
                    array(
                        'mid_size'  => 1,
                        'prev_text' => esc_html__( '← Previous', 'avozova' ),
                        'next_text' => esc_html__( 'Next →', 'avozova' ),
                    )
                );

                if ( '' !== $avozova_pagination ) :
                    ?>
                    <div class="avozova-pagination">
                        <?php echo $avozova_pagination; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by WordPress (get_the_posts_pagination). ?>
                    </div>
                    <?php
                endif;
                ?>

            <?php else : ?>

                <!-- No Posts -->
                <div class="avozova-no-posts">
                    <h2><?php esc_html_e( 'No Posts Found', 'avozova' ); ?></h2>
                    <p><?php esc_html_e( 'There are currently no posts available.', 'avozova' ); ?></p>
                </div>

            <?php endif; ?>

        </section><!-- .avozova-blog-posts -->

        <?php
        /*
         * The Blog Posts' own sidebar, right below them and before the divider to
         * the next section, so widgets about the posts (tags, categories) come
         * right after the posts, also on mobile. Not printed when the blog posts
         * are not printed. Nothing is printed when nothing is hooked (the free theme).
         */
        do_action( 'avozova_after_blog_posts' );
        ?>

    <?php endif; ?>

    <?php
    /*
     * Space for optional sections right after the blog posts, each with its
     * own wrapper (for example the Product Posts of the Pro plugin). They sit
     * next to the blog posts, not inside them. Nothing is printed when nothing
     * is hooked.
     *
     * The section divider (Customizer > Global > Divider, "After Blog Posts")
     * sits between the blog posts and these sections, so it is printed only
     * when the blog posts show and the hook really printed something.
     */
    ob_start();
    do_action( 'avozova_after_blog_cards' );
    $avozova_extra_sections = trim( ob_get_clean() );

    if ( '' !== $avozova_extra_sections ) :

        if ( $avozova_show_blog_posts && function_exists( 'avozova_render_section_divider' ) ) {
            avozova_render_section_divider( 'after_blog_posts' );
        }

        echo $avozova_extra_sections; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hook output is escaped by the code that prints it.
    endif;
    ?>

    <?php
    $avozova_post_area   = trim( ob_get_clean() );
    $avozova_has_sidebar = avozova_blog_archive_has_sidebar();

    if ( '' !== $avozova_post_area ) :
        ?>

        <div class="<?php echo esc_attr( trim( 'avozova-main-layout ' . avozova_blog_archive_wrapper_classes() ) ); ?>">

            <!-- Content Column -->
            <div class="avozova-post-area">
                <?php echo $avozova_post_area; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above in this template; every part is escaped where it is printed. ?>
            </div><!-- .avozova-post-area -->

            <!-- Main Sidebar -->
            <?php
            if ( $avozova_has_sidebar ) {
                get_sidebar();
            }
            ?>

        </div><!-- .avozova-main-layout -->

        <?php
    elseif ( $avozova_has_sidebar ) :

        /*
         * Empty content column: the Main Sidebar alone, outside the layout
         * grid, so it takes the full width and leaves no empty row or gap.
         */
        get_sidebar();

    endif;
    ?>

</div><!-- .avozova-blog-container -->