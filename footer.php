<?php
/**
 * Avozova Theme Footer
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_footer_data = get_theme_mod(
	'avozova_footer_builder_data',
	wp_json_encode( avozova_get_default_footer_layout() )
);

// A saved value can be an array; json_decode() throws a TypeError on PHP 8 for non-strings, so decode strings only.
if ( is_string( $avozova_footer_data ) ) {
	$avozova_footer_data = json_decode( $avozova_footer_data, true );
}

if ( ! is_array( $avozova_footer_data ) ) {
	$avozova_footer_data = avozova_get_default_footer_layout();
}

do_action( 'avozova_bottom_sidebar' );
?>

<footer class="avozova-footer">

	<?php
	/*
	 * ABOVE FOOTER
	 */
	if ( ! empty( $avozova_footer_data['above'] ) ) {
		avozova_render_footer_row(
			'above',
			'Above Footer',
			$avozova_footer_data['above']
		);
	}

	/*
	 * PRIMARY FOOTER
	 */
	if ( ! empty( $avozova_footer_data['primary'] ) ) {
		avozova_render_footer_row(
			'primary',
			'Primary Footer',
			$avozova_footer_data['primary']
		);
	}

	/*
	 * BELOW FOOTER
	 */
	if ( ! empty( $avozova_footer_data['below'] ) ) {
		avozova_render_footer_row(
			'below',
			'Below Footer',
			$avozova_footer_data['below']
		);
	}
	?>

</footer>

</div><!-- /.avozova-site-wrapper -->

<?php wp_footer(); ?>

</body>
</html>