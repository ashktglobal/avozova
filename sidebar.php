<?php
/**
 * Avozova Theme
 * Sidebar Template (Right Column), split out of index.php
 *
 * Prints the Main Sidebar widget area. When no widgets are added yet, a
 * default set (Search, Recent Posts, Categories) is shown so the sidebar
 * is never empty.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<aside class="avozova-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'avozova' ); ?>">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="avozova-sidebar-widget">
			<h2 class="avozova-sidebar-title"><?php esc_html_e( 'Search', 'avozova' ); ?></h2>
			<?php get_search_form(); ?>
		</section>

		<section class="avozova-sidebar-widget">
			<h2 class="avozova-sidebar-title"><?php esc_html_e( 'Recent Posts', 'avozova' ); ?></h2>
			<?php
			$avozova_recent_posts = wp_get_recent_posts(
				array(
					'numberposts' => 5,
					'post_status' => 'publish',
				)
			);
			?>
			<?php if ( ! empty( $avozova_recent_posts ) ) : ?>
				<ul class="avozova-sidebar-list">
					<?php foreach ( $avozova_recent_posts as $avozova_recent_post ) : ?>
						<?php
						$avozova_post_id    = (int) $avozova_recent_post['ID'];
						$avozova_post_title = ! empty( $avozova_recent_post['post_title'] )
							? $avozova_recent_post['post_title']
							: __( '(no title)', 'avozova' );
						?>
						<li>
							<a href="<?php echo esc_url( get_permalink( $avozova_post_id ) ); ?>">
								<?php echo esc_html( $avozova_post_title ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="avozova-sidebar-empty"><?php esc_html_e( 'No recent posts found.', 'avozova' ); ?></p>
			<?php endif; ?>
		</section>

		<section class="avozova-sidebar-widget">
			<h2 class="avozova-sidebar-title"><?php esc_html_e( 'Categories', 'avozova' ); ?></h2>
			<ul class="avozova-sidebar-list">
				<?php
				wp_list_categories(
					array(
						'title_li' => '',
					)
				);
				?>
			</ul>
		</section>
	<?php endif; ?>
</aside>