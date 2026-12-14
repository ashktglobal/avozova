<?php
/**
 * File: template-parts/post-types/related-posts.php
 *
 * Avozova — Related Posts
 *
 * Displays up to 3 related posts from the same category as the current post.
 *
 * Usage: get_template_part( 'related-posts' );
 * Call this template part only on single post pages.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_singular( 'post' ) ) {
	return;
}

$avozova_post_id = get_the_ID();

if ( ! $avozova_post_id ) {
	return;
}

$avozova_categories = wp_get_post_categories( $avozova_post_id );

// Do not render anything if the post has no categories assigned.
if ( empty( $avozova_categories ) ) {
	return;
}

$avozova_related_query = new WP_Query(
	array(
		'category__in'        => $avozova_categories,
		'post__not_in'        => array( $avozova_post_id ),
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => 1,
		'orderby'             => 'rand',
		'no_found_rows'       => true,
	)
);

// Do not render anything if no other posts are found in the same category.
if ( ! $avozova_related_query->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>

<div class="avozova-related-posts">

	<h2 class="avozova-related-posts-title"><?php esc_html_e( 'Related Posts', 'avozova' ); ?></h2>

	<div class="avozova-related-posts-grid">

		<?php
		while ( $avozova_related_query->have_posts() ) :
			$avozova_related_query->the_post();

			$avozova_current_id   = get_the_ID();
			$avozova_word_count   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $avozova_current_id ) ) );
			$avozova_reading_time = max( 1, (int) ceil( $avozova_word_count / 200 ) );
			/* translators: %d: estimated reading time in minutes. */
			$avozova_reading_text = sprintf( _n( '%d min read', '%d min read', $avozova_reading_time, 'avozova' ), $avozova_reading_time );
			$avozova_excerpt      = wp_trim_words( get_the_excerpt(), 15, '...' );
			?>

			<a href="<?php echo esc_url( get_permalink() ); ?>" class="avozova-related-post-card">

				<?php if ( has_post_thumbnail() ) : ?>

					<div class="avozova-related-post-image">
						<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
					</div>

				<?php else : ?>

					<div class="avozova-related-post-image avozova-related-post-image--placeholder" aria-hidden="true"></div>

				<?php endif; ?>

				<div class="avozova-related-post-meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
						<?php echo esc_html( get_the_date() ); ?>
					</time>
					<span aria-hidden="true">&bull;</span>
					<span><?php echo esc_html( $avozova_reading_text ); ?></span>
				</div>

				<h3 class="avozova-related-post-title">
					<?php the_title(); ?>
				</h3>

				<?php if ( ! empty( $avozova_excerpt ) ) : ?>

					<p class="avozova-related-post-excerpt">
						<?php echo esc_html( $avozova_excerpt ); ?>
					</p>

				<?php endif; ?>

			</a>

		<?php endwhile; ?>

	</div>

</div>

<?php
wp_reset_postdata();