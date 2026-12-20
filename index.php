<?php
/**
 * File: index.php
 *
 * Avozova Theme
 * Fallback Template
 *
 * The last fallback of the template hierarchy: WordPress uses it only when no
 * more specific template (home.php, archive.php, search.php, single.php,
 * page.php ...) exists for the request.
 *
 * It shows the same post list as home.php. The list itself (cards,
 * pagination, Main Sidebar) lives in one place:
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