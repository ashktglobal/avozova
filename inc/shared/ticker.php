<?php
/**
 * Avozova Theme
 * Latest Posts Ticker
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'avozova_render_post_ticker' ) ) {
    /**
     * Render the posts ticker.
     *
     * @return void
     */
    function avozova_render_post_ticker() {

        $avozova_ticker_query = new WP_Query(
            array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => 8,
                'orderby'             => 'date',
                'order'               => 'ASC', // Old to New chronological order
                'ignore_sticky_posts' => true,
            )
        );

        if ( $avozova_ticker_query->have_posts() ) :
            ?>

            <section class="avozova-post-ticker" aria-label="Latest Posts Ticker">

                <div class="avozova-post-ticker-track">

                    <?php
                    while ( $avozova_ticker_query->have_posts() ) :
                        $avozova_ticker_query->the_post();
                        ?>

                        <article class="avozova-ticker-card">

                            <div class="avozova-ticker-card-image">

                                <?php if ( has_post_thumbnail() ) : ?>

                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'medium' ); ?>
                                    </a>

                                <?php else : ?>

                                    <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                                        <span class="avozova-ticker-no-image"></span>
                                    </a>

                                <?php endif; ?>

                            </div>

                            <div class="avozova-ticker-card-content">

                                <h3 class="avozova-ticker-card-title">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <div class="avozova-ticker-card-excerpt">
                                    <?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?>
                                </div>

                                <a class="avozova-ticker-read-more" href="<?php the_permalink(); ?>">
                                    Read More
                                    <span aria-hidden="true">&rarr;</span>
                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

            </section>

            <?php
        endif;

        wp_reset_postdata();
    }
}