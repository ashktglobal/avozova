<?php
/**
 * Avozova Theme - Footer Builder: Element Registry
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_footer_builder_elements' ) ) {
	function avozova_footer_builder_elements() {
		return array(
			'copyright'   => array( 'label' => __( 'Copyright', 'avozova' ) ),
			'footer_menu' => array( 'label' => __( 'Footer Menu', 'avozova' ) ),
			'social'      => array( 'label' => __( 'Social Icons', 'avozova' ) ),
			'html'        => array( 'label' => __( 'HTML / Text', 'avozova' ) ),
			'widget'      => array( 'label' => __( 'Widget Area', 'avozova' ) ),
			'button'      => array( 'label' => __( 'Button', 'avozova' ) ),
		);
	}
}