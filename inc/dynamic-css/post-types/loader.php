<?php
/**
 * File: inc/dynamic-css/post-types/loader.php
 *
 * Avozova Theme — Dynamic CSS: Post Types Loader
 *
 * single-post-options holds the shared helpers (avozova_single_post_box_css(),
 * avozova_single_post_color_css()) used by single-post-header-options,
 * single-post-footer-options, related-posts-options and comments-options,
 * so it stays first of them.
 *
 * File names are listed without ".php"; the loop adds it.
 * Every path is relative to this loader.php folder (post-types/).
 *
 * Folder structure:
 * - blog-archive/ : blog-archive-options
 * - single-post/  : single-post-options, single-post-header-options,
 *                   single-post-footer-options
 * - single-page/  : single-page-options, single-page-header-options,
 *                   single-page-footer-options
 * - search-page/  : search-page-options, search-page-header-options
 * - root          : related-posts-options, comments-options,
 *                   custom-post-types-options
 *
 * @package avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$avozova_dynamic_post_types_files = array(
    'blog-archive/blog-archive-options',
    'single-post/single-post-options',
    'single-post/single-post-header-options',
    'single-post/single-post-footer-options',
    'related-posts-options',
    'comments-options',
    'single-page/single-page-options',
    'single-page/single-page-header-options', // सिंगल पेज हेडर डायनेमिक सीएसएस
    'single-page/single-page-footer-options', // सिंगल पेज फुटर डायनेमिक सीएसएस
    'search-page/search-page-options',
    'search-page/search-page-header-options', // सर्च पेज हेडर डायनेमिक सीएसएस
    'custom-post-types-options',
);

foreach ( $avozova_dynamic_post_types_files as $avozova_dynamic_post_types_file ) {
    $avozova_dynamic_post_types_path = __DIR__ . '/' . $avozova_dynamic_post_types_file . '.php';

    if ( file_exists( $avozova_dynamic_post_types_path ) ) {
        require_once $avozova_dynamic_post_types_path;
    }
}

unset( $avozova_dynamic_post_types_files, $avozova_dynamic_post_types_file, $avozova_dynamic_post_types_path );