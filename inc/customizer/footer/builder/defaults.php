<?php
/**
 * File: inc/customizer/footer/builder/defaults.php
 *
 * Avozova Theme - Footer Builder: Default Layout
 *
 * Starter footer: a copyright line in the Below row, centered.
 * Footer Menu, Social Icons, HTML, Widget and Button elements are not
 * pre-added; the user adds them with the plus icon in the Footer Builder.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_get_default_footer_layout' ) ) {
	function avozova_get_default_footer_layout() {
		return array(
			'above'   => array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			),
			'primary' => array(
				'left'   => array(),
				'center' => array(),
				'right'  => array(),
			),
			'below'   => array(
				'left'   => array(),
				'center' => array( 'copyright' ),
				'right'  => array(),
			),
		);
	}
}