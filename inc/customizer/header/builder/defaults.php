<?php
/**
 * File: inc/customizer/header/builder/defaults.php
 *
 * Avozova Theme - Header Builder: Default Layout
 *
 * The theme default holds only the free elements.
 * Social Icons are not pre-added: a new site has no profile links yet, so
 * the user adds the element with the plus icon when the links are ready.
 * Pro elements (night_mode, language, widget) are added by the Pro plugin
 * through the 'avozova_default_header_builder' filter.
 *
 * Example (in the Pro plugin):
 *
 * add_filter( 'avozova_default_header_builder', function ( $layout ) {
 *     $layout['primary']['right'] = array_merge( array( 'night_mode' ), $layout['primary']['right'] );
 *     $layout['below']['left'][]  = 'language';
 *     return $layout;
 * } );
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the default Header Builder layout.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_default_header_builder' ) ) :

	function avozova_default_header_builder() {

		$layout = array(

			'above' => array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			),

			'primary' => array(
				'left'   => array( 'site_identity' ),
				'center' => array(),
				'right'  => array( 'menu_toggle' ),
			),

			'below' => array(
				'left'   => array(),
				'center' => array(),
				'right'  => array( 'search' ),
			),
		);

		/**
		 * Lets the Pro plugin add its elements to the default layout.
		 *
		 * @param array $layout Default layout.
		 */
		$filtered = apply_filters( 'avozova_default_header_builder', $layout );

		return is_array( $filtered ) ? $filtered : $layout;
	}

endif;