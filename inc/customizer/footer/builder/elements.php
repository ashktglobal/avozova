<?php
/**
 * File: inc/customizer/footer/builder/elements.php
 *
 * Avozova Theme - Footer Builder: Element Registry
 *
 * Only free elements are listed here. Pro elements (for example the Icon element)
 * are added by the Pro plugin through the 'avozova_footer_elements' filter,
 * the same way as the Header ('avozova_header_elements').
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_footer_builder_elements' ) ) {

	/**
	 * Register Free Footer Elements
	 *
	 * @return array
	 */
	function avozova_footer_builder_elements() {

		$elements = array(
			'copyright'   => array( 'label' => __( 'Copyright', 'avozova' ) ),
			'footer_menu' => array( 'label' => __( 'Footer Menu', 'avozova' ) ),
			'social'      => array( 'label' => __( 'Social Icons', 'avozova' ) ),
			'html'        => array( 'label' => __( 'HTML / Text', 'avozova' ) ),
			'widget'      => array( 'label' => __( 'Widget Area', 'avozova' ) ),
			'button'      => array( 'label' => __( 'Button', 'avozova' ) ),
		);

		return apply_filters( 'avozova_footer_elements', $elements );
	}
}