<?php
/**
 * File: inc/customizer/header/builder/sanitize.php
 *
 * Avozova Theme - Header Builder: Data Sanitization
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pro element slugs that must survive when the Pro plugin is inactive.
 *
 * Without this, saving the Customizer while Pro is off would drop these
 * elements from the saved layout for good. The renderer ignores a slug whose
 * render function does not exist, so keeping them is harmless.
 *
 * @return string[]
 */
if ( ! function_exists( 'avozova_header_builder_reserved_elements' ) ) :

	function avozova_header_builder_reserved_elements() {

		$reserved = array( 'night_mode', 'language', 'account' );

		$filtered = apply_filters( 'avozova_header_builder_reserved_elements', $reserved );

		return is_array( $filtered ) ? array_map( 'sanitize_key', $filtered ) : $reserved;
	}

endif;


/**
 * Sanitizes Header Builder layout data.
 *
 * @param mixed $value JSON encoded Builder data (or an array).
 * @return string
 */
if ( ! function_exists( 'avozova_sanitize_header_builder_data' ) ) :

	function avozova_sanitize_header_builder_data( $value ) {

		/* json_decode() throws a TypeError on PHP 8 for non-strings. */
		if ( is_array( $value ) ) {
			$data = $value;
		} elseif ( is_string( $value ) ) {
			$data = json_decode( $value, true );
		} else {
			$data = null;
		}

		if ( ! is_array( $data ) ) {
			return wp_json_encode(
				avozova_default_header_builder()
			);
		}

		$allowed_elements = array_merge(
			array_keys( avozova_builder_elements() ),
			avozova_header_builder_reserved_elements()
		);

		$clean = array();
		$seen  = array();

		foreach ( array( 'above', 'primary', 'below' ) as $row ) {

			$clean[ $row ] = array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			);

			foreach ( array( 'left', 'center', 'right' ) as $column ) {

				if (
					! isset( $data[ $row ][ $column ] ) ||
					! is_array( $data[ $row ][ $column ] )
				) {
					continue;
				}

				foreach ( $data[ $row ][ $column ] as $element ) {

					if ( ! is_string( $element ) ) {
						continue;
					}

					$element = sanitize_key( $element );

					if ( ! in_array( $element, $allowed_elements, true ) ) {
						continue;
					}

					/* One element is used only once in the whole layout. */
					if ( isset( $seen[ $element ] ) ) {
						continue;
					}

					$seen[ $element ]             = true;
					$clean[ $row ][ $column ][] = $element;
				}
			}
		}

		return wp_json_encode( $clean );
	}

endif;