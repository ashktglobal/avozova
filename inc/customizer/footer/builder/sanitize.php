<?php
/**
 * File: inc/customizer/footer/builder/sanitize.php
 *
 * Avozova Theme - Footer Builder: Data Sanitization
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_sanitize_footer_builder_data' ) ) {

	/**
	 * Sanitizes the saved Footer Builder layout (JSON).
	 *
	 * Keeps only the known rows and columns, and only elements that exist in the
	 * footer builder element list. Anything invalid falls back to the default layout.
	 *
	 * @param mixed $value Submitted value (JSON string).
	 * @return string JSON string.
	 */
	function avozova_sanitize_footer_builder_data( $value ) {

		// json_decode() accepts a string only; any other type gets the default layout.
		$data = is_string( $value ) ? json_decode( $value, true ) : null;

		if ( ! is_array( $data ) ) {
			return wp_json_encode( avozova_get_default_footer_layout() );
		}

		$allowed_elements = array_keys( avozova_footer_builder_elements() );
		$clean            = array();

		foreach ( array( 'above', 'primary', 'below' ) as $row ) {

			$clean[ $row ] = array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			);

			foreach ( array( 'left', 'center', 'right' ) as $column ) {

				if ( ! empty( $data[ $row ][ $column ] ) && is_array( $data[ $row ][ $column ] ) ) {

					foreach ( $data[ $row ][ $column ] as $element ) {

						if ( in_array( $element, $allowed_elements, true ) ) {
							$clean[ $row ][ $column ][] = sanitize_key( $element );
						}
					}
				}
			}
		}

		return wp_json_encode( $clean );
	}
}