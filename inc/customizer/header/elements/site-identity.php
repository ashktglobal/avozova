<?php
/**
 * File: inc/customizer/header/elements/site-identity.php
 *
 * Avozova Theme - Header Site Identity Renderer
 *
 * Renders Site Logo, Site Title and Tagline
 * inside the Header Builder.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * SITE IDENTITY FRONT-END RENDERER
 * ========================================================= */

if ( ! function_exists( 'avozova_render_site_identity' ) ) {

	/**
	 * Render Site Identity in Header Builder.
	 *
	 * Uses the existing WordPress Site Identity data:
	 * - Custom Logo
	 * - Site Title
	 * - Tagline
	 *
	 * Existing Site Identity Customizer and Dynamic CSS
	 * continue to control the appearance.
	 *
	 * @return void
	 */
	function avozova_render_site_identity() {
		?>


	<div class="avozova-header-element avozova-site-identity">

		<?php
		/*
		 * Custom Logo
		 */
		the_custom_logo();
		?>

		<div class="avozova-site-title-wrap">

			<a
				class="avozova-site-title"
				href="<?php echo esc_url( home_url( '/' ) ); ?>"
			>
				<?php bloginfo( 'name' ); ?>
			</a>

			<?php
			$description = get_bloginfo(
				'description',
				'display'
			);

			if (
				$description ||
				is_customize_preview()
			) :
				?>

				<p class="site-description">
					<?php echo esc_html( $description ); ?>
				</p>

			<?php endif; ?>

		</div>

	</div>

	<?php
}

}