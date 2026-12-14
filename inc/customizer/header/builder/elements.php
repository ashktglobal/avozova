<?php
/**
 * File: inc/customizer/header/builder/elements.php
 *
 * Avozova Theme - Free Header Elements
 *
 * Only free elements are listed here. Pro elements
 * (Night Mode, Language Switcher, Account)
 * are added by the Pro plugin through the 'avozova_header_elements' filter.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_builder_elements' ) ) :

	/**
	 * Register Free Header Elements
	 *
	 * @return array
	 */
	function avozova_builder_elements() {

		$elements = array(
			'site_identity' => array(
				'label' => __( 'Site Title & Logo', 'avozova' ),
			),
			'primary_menu'  => array(
				'label' => __( 'Primary Menu', 'avozova' ),
			),
			'menu_toggle'   => array(
				'label' => __( 'Menu Toggle', 'avozova' ),
			),
			'button'        => array(
				'label' => __( 'Button', 'avozova' ),
			),
			'button_2'      => array(
				'label' => __( 'Button 2', 'avozova' ),
			),
			'search'        => array(
				'label' => __( 'Search', 'avozova' ),
			),
			'social'        => array(
				'label' => __( 'Social Icons', 'avozova' ),
			),
			'off_canvas'    => array(
				'label' => __( 'Off-Canvas', 'avozova' ),
			),
			'html'          => array(
				'label' => __( 'HTML', 'avozova' ),
			),
			'html_2'        => array(
				'label' => __( 'HTML 2', 'avozova' ),
			),
			'widget'        => array(
				'label' => __( 'Widget Area', 'avozova' ),
			),
		);

		return apply_filters( 'avozova_header_elements', $elements );
	}

endif;