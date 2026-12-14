<?php
/**
 * File: sidebar.php
 *
 * Avozova Theme
 * Sidebar Template (Right Column), split out of index.php
 *
 * The right column (.avozova-sidebar) holds the Main Sidebar widget areas, the
 * same pattern as the Top and Bottom Sidebar: every widget area that has widgets
 * is its own box, an <aside> named for screen readers.
 *
 *   Main Sidebar 1  : this theme ('sidebar-1').
 *   Main Sidebar 2-4: Avozova Pro, printed through 'avozova_main_sidebar_extra_areas'.
 *
 * When no Main Sidebar area has widgets yet, a default set (Search, Recent Posts,
 * Categories) is shown in the first box so the sidebar is never empty. Avozova Pro
 * tells the theme whether its areas have widgets with the filter
 * 'avozova_main_sidebar_has_extra_widgets'.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_first_area_active = is_active_sidebar( 'sidebar-1' );

/**
 * Filters whether any extra Main Sidebar area (added by a plugin) has widgets.
 *
 * @param bool $has_widgets Default false.
 */
$avozova_extra_areas_active = (bool) apply_filters( 'avozova_main_sidebar_has_extra_widgets', false );
?>

<div class="avozova-sidebar">

	<?php if ( $avozova_first_area_active ) : ?>

		<aside class="avozova-sidebar-box" aria-label="<?php esc_attr_e( 'Main Sidebar 1', 'avozova' ); ?>">
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
		</aside>

	<?php elseif ( ! $avozova_extra_areas_active ) : ?>

		<aside class="avozova-sidebar-box" aria-label="<?php esc_attr_e( 'Main Sidebar 1', 'avozova' ); ?>">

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

		</aside>

	<?php endif; ?>

	<?php
	/**
	 * Main Sidebar 2-4 (Avozova Pro): each prints its own .avozova-sidebar-box.
	 */
	do_action( 'avozova_main_sidebar_extra_areas' );
	?>

</div>