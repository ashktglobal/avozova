<?php
/**
 * File: inc/customizer/avozova-pro-section.php
 *
 * Avozova Theme - "Avozova Pro" Section
 *
 * Shows the Avozova Pro features and a link to the website at the top of
 * the Customizer. It is not registered while the Avozova Pro plugin is active.
 *
 * Styles: assets/css/customizer/avozova-pro-section.css
 *
 * Loaded by inc/customizer/avozova-customizer.php only if this file exists.
 * Leave this file and its CSS file out of the WordPress.org zip (like
 * inc/updater.php); no other file has to change.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. CONTENT: LINK & FEATURES
 * ========================================================= */

if ( ! function_exists( 'avozova_pro_section_url' ) ) {

	/**
	 * Page opened by the button.
	 *
	 * @return string
	 */
	function avozova_pro_section_url() {
		return 'https://ashkt.store/';
	}
}

if ( ! function_exists( 'avozova_pro_section_features' ) ) {

	/**
	 * Features listed in the section.
	 *
	 * @return array[] Each item: icon (Dashicons name), name, detail.
	 */
	function avozova_pro_section_features() {
		return array(
			array(
				'icon'   => 'admin-customizer',
				'name'   => __( 'Header', 'avozova' ),
				'detail' => __( 'Sticky header, box shadow, night mode and language switcher', 'avozova' ),
			),
			array(
				'icon'   => 'cart',
				'name'   => __( 'WooCommerce', 'avozova' ),
				'detail' => __( 'Shop, product card and single product page options', 'avozova' ),
			),
			array(
				'icon'   => 'columns',
				'name'   => __( 'More sidebars', 'avozova' ),
				'detail' => __( 'Top, bottom and extra main sidebars', 'avozova' ),
			),
			array(
				'icon'   => 'editor-expand',
				'name'   => __( 'Full spacing control', 'avozova' ),
				'detail' => __( 'Margin, padding, border width and radius', 'avozova' ),
			),
			array(
				'icon'   => 'art',
				'name'   => __( 'More gradients', 'avozova' ),
				'detail' => __( 'Gradients for surfaces, wrappers and widgets', 'avozova' ),
			),
			array(
				'icon'   => 'share',
				'name'   => __( 'Social share', 'avozova' ),
				'detail' => __( 'Share buttons on posts and pages', 'avozova' ),
			),
		);
	}
}


/* =========================================================
 * 2. REGISTER SECTION & CONTROL
 * ========================================================= */

if ( ! function_exists( 'avozova_register_pro_section' ) ) {

	/**
	 * Register the section, only while Avozova Pro is not active.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @return void
	 */
	function avozova_register_pro_section( $wp_customize ) {

		if ( defined( 'AVOZOVA_PRO_VERSION' ) ) {
			return;
		}

		// WP_Customize_Control exists only while the Customizer runs, so the class is declared here.
		if ( ! class_exists( 'Avozova_Pro_Section_Control' ) ) {

			/**
			 * Feature list with a link button. Saves nothing.
			 */
			class Avozova_Pro_Section_Control extends WP_Customize_Control {

				/**
				 * Control type.
				 *
				 * @var string
				 */
				public $type = 'avozova-pro-section';

				/**
				 * Print the feature list and the button.
				 *
				 * @return void
				 */
				public function render_content() {
					?>
					<div class="avozova-pro-section">

						<div class="avozova-pro-section__head">
							<h3 class="avozova-pro-section__title"><?php echo esc_html( $this->label ); ?></h3>
							<p class="avozova-pro-section__text"><?php echo esc_html( $this->description ); ?></p>
						</div>

						<ul class="avozova-pro-section__list">
							<?php foreach ( avozova_pro_section_features() as $avozova_feature ) : ?>
								<li class="avozova-pro-section__item">
									<span class="avozova-pro-section__icon dashicons dashicons-<?php echo esc_attr( $avozova_feature['icon'] ); ?>" aria-hidden="true"></span>
									<span>
										<span class="avozova-pro-section__name"><?php echo esc_html( $avozova_feature['name'] ); ?></span>
										<span class="avozova-pro-section__detail"><?php echo esc_html( $avozova_feature['detail'] ); ?></span>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>

						<div class="avozova-pro-section__action">
							<a class="avozova-pro-section__button" href="<?php echo esc_url( avozova_pro_section_url() ); ?>" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'Get Avozova Pro', 'avozova' ); ?>
								<span class="dashicons dashicons-external" aria-hidden="true"></span>
								<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'avozova' ); ?></span>
							</a>
							<p class="avozova-pro-section__note"><?php esc_html_e( 'Your current design stays as it is.', 'avozova' ); ?></p>
						</div>

					</div>
					<?php
				}
			}
		}

		$wp_customize->add_section(
			'avozova_pro_section',
			array(
				'title'    => __( 'Avozova Pro', 'avozova' ),
				'priority' => 1,
			)
		);

		$wp_customize->add_control(
			new Avozova_Pro_Section_Control(
				$wp_customize,
				'avozova_pro_section_info',
				array(
					'label'       => __( 'Do more with Avozova Pro', 'avozova' ),
					'description' => __( 'More design control for your header, shop, sidebars and posts.', 'avozova' ),
					'section'     => 'avozova_pro_section',
					'settings'    => array(),
				)
			)
		);
	}
}

add_action( 'customize_register', 'avozova_register_pro_section' );


/* =========================================================
 * 3. STYLES
 * ========================================================= */

if ( ! function_exists( 'avozova_pro_section_assets' ) ) {

	/**
	 * Load the section CSS in the Customizer panel, only while Avozova Pro is not active.
	 *
	 * @return void
	 */
	function avozova_pro_section_assets() {

		$css = '/assets/css/customizer/avozova-pro-section.css';

		if ( defined( 'AVOZOVA_PRO_VERSION' ) || ! file_exists( get_template_directory() . $css ) ) {
			return;
		}

		wp_enqueue_style(
			'avozova-pro-section',
			get_template_directory_uri() . $css,
			array( 'dashicons' ),
			filemtime( get_template_directory() . $css )
		);
	}
}

add_action( 'customize_controls_enqueue_scripts', 'avozova_pro_section_assets' );