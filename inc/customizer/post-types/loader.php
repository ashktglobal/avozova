<?php
/**
 * Avozova Theme Customizer - Post Types Master Controller
 *
 * File: inc/customizer/post-types/loader.php
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * =========================================================
 * 1. REGISTER POST TYPES PANEL
 * =========================================================
 */

if ( ! function_exists( 'avozova_register_post_types_panel' ) ) {

	function avozova_register_post_types_panel( $wp_customize ) {
		$wp_customize->add_panel(
			'avozova_post_types_panel',
			array(
				'title'    => __( 'Post Types', 'avozova' ),
				'priority' => 50,
			)
		);
	}

	add_action( 'customize_register', 'avozova_register_post_types_panel', 5 );
}


/**
 * =========================================================
 * 2. SUB-FILES (REQUIRE LOGIC)
 *
 * file_exists check ke saath, taaki koi file missing ho to
 * poori site par fatal error na aaye.
 *
 * Har path is loader.php ke folder (post-types/) se relative hai.
 *
 * Folder structure:
 * - blog-archive/  : blog-archive-options.php
 *                    (choices aur defaults file bhi isi folder mein hain)
 * - single-post/   : single-post-options.php, single-post-header-options.php,
 *                    single-post-footer-options.php
 * - single-page/   : single-page-options.php, single-page-header-options.php,
 *                    single-page-footer-options.php
 * - search-page/   : search-page-options.php, search-page-header-options.php
 * - root           : related-posts-options.php, comments-options.php
 *
 * single-post-header-options.php, single-post-footer-options.php, related-posts-options.php
 * aur comments-options.php: Single Post ke sub-panel sections hain (gear icon se khulte hain).
 *
 * search-page-header-options.php: Search Page ka sub-panel section hai
 * (Search Page Header ke gear icon se khulta hai).
 * =========================================================
 */

$avozova_post_types_files = array(

	// Blog Archive.
	'blog-archive/blog-archive-options.php',

	// Single Post.
	'single-post/single-post-options.php',
	'single-post/single-post-header-options.php',
	'single-post/single-post-footer-options.php',
	
	'related-posts-options.php',
	'comments-options.php',

	// Single Page.
	'single-page/single-page-options.php',
	'single-page/single-page-header-options.php',
	'single-page/single-page-footer-options.php',

	// Search Page.
	'search-page/search-page-options.php',
	'search-page/search-page-header-options.php',
);

foreach ( $avozova_post_types_files as $avozova_post_types_file ) {
	$avozova_post_types_path = __DIR__ . '/' . $avozova_post_types_file;

	if ( file_exists( $avozova_post_types_path ) ) {
		require_once $avozova_post_types_path;
	}
}

unset( $avozova_post_types_files, $avozova_post_types_file, $avozova_post_types_path );


/**
 * =========================================================
 * 3. POST TYPES CUSTOMIZER ASSETS (ADMIN SIDE)
 * =========================================================
 */

if ( ! function_exists( 'avozova_post_types_customizer_controls_assets' ) ) {

	/**
	 * Enqueue Customizer control styles & scripts for the Post Types module.
	 * Sirf wahi files load hoti hain jo disk par maujood hain.
	 */
	function avozova_post_types_customizer_controls_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		$css_rel = '/assets/css/customizer/post-types/';
		$js_rel  = '/assets/js/customizer/post-types/';

		$styles = array(
			'avozova-post-types-customizer-css'   => 'post-types-options.css',
			'avozova-blog-archive-control-css'    => 'blog-archive-control.css',
			'avozova-single-post-options-css'     => 'single-post-options.css',
			'avozova-single-page-options-css'     => 'single-page-options.css',
			'avozova-search-page-options-css'     => 'search-page-options.css',
		);

		$scripts = array(
			'avozova-post-types-customizer-js'    => 'post-types-options.js',
			'avozova-blog-archive-control-js'     => 'blog-archive-control.js',
			'avozova-single-post-options-js'      => 'single-post-options.js',
			'avozova-single-page-options-js'      => 'single-page-options.js',
			'avozova-search-page-options-js'      => 'search-page-options.js',
		);

		foreach ( $styles as $handle => $file ) {
			$path = $theme_dir . $css_rel . $file;

			if ( file_exists( $path ) ) {
				wp_enqueue_style(
					$handle,
					$theme_uri . $css_rel . $file,
					array(),
					filemtime( $path )
				);
			}
		}

		foreach ( $scripts as $handle => $file ) {
			$path = $theme_dir . $js_rel . $file;

			if ( file_exists( $path ) ) {
				wp_enqueue_script(
					$handle,
					$theme_uri . $js_rel . $file,
					array( 'jquery', 'customize-controls' ),
					filemtime( $path ),
					true
				);
			}
		}
	}

	add_action( 'customize_controls_enqueue_scripts', 'avozova_post_types_customizer_controls_assets' );
}


/**
 * =========================================================
 * 4. POST TYPES FRONTEND ASSETS (FRONTEND SIDE)
 *
 * Frontend CSS niyam ke hisaab se seedhe assets/css/ ki jad mein rehti hai.
 * =========================================================
 */

if ( ! function_exists( 'avozova_post_types_frontend_assets' ) ) {

	/**
	 * Enqueue frontend styles for Post Types layouts.
	 */
	function avozova_post_types_frontend_assets() {

		$theme_dir = get_template_directory();
		$theme_uri = get_template_directory_uri();

		$styles = array(
			'avozova-blog-css'        => array( '/assets/css/blog.css' ),
			'avozova-single-post-css' => array( '/assets/css/single-post.css' ),
			'avozova-page-css'        => array( '/assets/css/page.css' ),
			'avozova-search-css'      => array( '/assets/css/search.css' ),
		);

		foreach ( $styles as $handle => $candidates ) {
			foreach ( $candidates as $rel ) {
				if ( file_exists( $theme_dir . $rel ) ) {
					wp_enqueue_style(
						$handle,
						$theme_uri . $rel,
						array(),
						filemtime( $theme_dir . $rel )
					);
					break;
				}
			}
		}
	}

	add_action( 'wp_enqueue_scripts', 'avozova_post_types_frontend_assets' );
}