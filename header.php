<?php
/**
 * File: header.php
 *
 * Avozova Theme Header
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// RENAME WITH header builder: setting ID 'avozova_header_builder_data'.
$avozova_header_data = get_theme_mod(
    'avozova_header_builder_data',
    wp_json_encode( avozova_get_default_header_layout() )
);

// A saved value can be an array; json_decode() throws a TypeError on PHP 8 for non-strings, so decode strings only.
if ( is_string( $avozova_header_data ) ) {
    $avozova_header_data = json_decode( $avozova_header_data, true );
}

if ( ! is_array( $avozova_header_data ) ) {
    $avozova_header_data = avozova_get_default_header_layout();
}

// A page or post can hide the header (see inc/shared/page-settings.php and post-settings.php).
$avozova_show_header = apply_filters( 'avozova_display_header', true );
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<div id="avozova-site" class="avozova-site-wrapper">

<?php if ( $avozova_show_header ) : ?>
<header class="avozova-header">

    <?php
    /*
     * ABOVE HEADER
     */
    if ( ! empty( $avozova_header_data['above'] ) ) {
        avozova_render_header_row(
            'above',
            'Above Header',
            $avozova_header_data['above']
        );
    }

    /*
     * PRIMARY HEADER
     */
    if ( ! empty( $avozova_header_data['primary'] ) ) {
        avozova_render_header_row(
            'primary',
            'Primary Header',
            $avozova_header_data['primary']
        );
    }

    /*
     * BELOW HEADER
     */
    if ( ! empty( $avozova_header_data['below'] ) ) {
        avozova_render_header_row(
            'below',
            'Below Header',
            $avozova_header_data['below']
        );
    }

    /*
     * BREADCRUMB — Header Position: Inside
     *
     * Prints inside <header>, after the Below Header row.
     * Prints only when Customizer > General > Breadcrumb is set to "Inside".
     */
    if ( function_exists( 'avozova_render_breadcrumb' ) ) {
        avozova_render_breadcrumb( 'inside' );
    }
    ?>

</header>
<?php endif; ?>

<?php
/*
 * BREADCRUMB — Header Position: After
 *
 * Prints right after </header>, before the Top Sidebar.
 * Prints only when Customizer > General > Breadcrumb is set to "After".
 */
if ( function_exists( 'avozova_render_breadcrumb' ) ) {
    avozova_render_breadcrumb( 'after' );
}
?>

<?php
// A page or post can hide the Top Sidebar (printed by the Pro plugin through this action).
if ( apply_filters( 'avozova_display_top_sidebar', true ) ) {
    do_action( 'avozova_top_sidebar' );
}
?>  