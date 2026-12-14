<?php
/**
 * File: 404.php
 *
 * The template for displaying 404 pages (not found)
 *
 * @package Avozova
 */

get_header();
?>

<div id="primary" class="content-area avozova-404-area">
    <main id="main" class="site-main">

        <section class="error-404 not-found">
            <header class="page-header">

                <?php
                /*
                 * BREADCRUMB — Header Position: Before Title
                 *
                 * Prints only when Customizer > General > Breadcrumb
                 * is set to "Before Title".
                 */
                if ( function_exists( 'avozova_render_breadcrumb' ) ) {
                    avozova_render_breadcrumb( 'before_title' );
                }
                ?>

                <h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'avozova' ); ?></h1>
            </header>

            <div class="page-content">
                <p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'avozova' ); ?></p>

                <?php get_search_form(); ?>
            </div>
        </section>

    </main>
</div>

<?php
get_footer();