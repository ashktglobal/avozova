<?php
/**
 * Avozova Theme
 * Blog Posts Page Template
 *
 * File: home.php
 *
 * Used for the blog posts page: the front page when Settings > Reading shows
 * "Your latest posts", or the page chosen as the "Posts page".
 * index.php stays as the last fallback of the template hierarchy.
 *
 * The post list itself (cards, pagination, Right Sidebar) lives in one place:
 * template-parts/post-types/blog-posts.php
 *
 * @package Avozova
 */

get_header();
?>
<main id="primary" class="site-main">

    <?php get_template_part( 'template-parts/post-types/blog-posts' ); ?>

</main><!-- #primary -->

<?php
get_footer();