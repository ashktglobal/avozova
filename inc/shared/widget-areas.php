<?php
/**
 * Avozova Theme - Widget Areas (Central Registry)
 *
 * File: inc/shared/widget-areas.php
 * Loaded by: inc/shared/loader.php
 *
 * This is the ONE place where every widget area of the theme is registered.
 * Element files (header widget, footer widget, ...) only render the area
 * and hold its Customizer controls. They never call register_sidebar().
 *
 * Adding a new free widget area:
 *   Add one entry to the array in avozova_get_widget_areas().
 *
 * Adding a Pro widget area:
 *   The Pro plugin hooks the 'avozova_widget_areas' filter and appends its
 *   own entries (see the example at the bottom of this file).
 *
 * ID naming rule for NEW areas: avozova-{location}-widget
 * Existing IDs (sidebar-1, footer-widget-area) must never change, otherwise
 * widgets already added by users disappear.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. WIDGET AREA LIST
 * ========================================================= */

if ( ! function_exists( 'avozova_get_widget_areas' ) ) :

	/**
	 * Returns every widget area handled by this registry.
	 *
	 * Supported keys per area:
	 *  name         (required) Label shown in Appearance > Widgets.
	 *  description  Help text under the label.
	 *  class        Extra CSS class(es) added to each widget wrapper.
	 *  tag          Wrapper tag of each widget. Default: section.
	 *  title_tag    Tag of the widget title. Default: h2.
	 *  title_class  CSS class of the widget title.
	 *
	 * @return array
	 */
	function avozova_get_widget_areas() {

		$areas = array(

			// Main Sidebar. Keep this ID unchanged.
			'sidebar-1'             => array(
				'name'        => __( 'Main Sidebar', 'avozova' ),
				'description' => __( 'Main sidebar widget area.', 'avozova' ),
				'class'       => 'avozova-sidebar-widget',
				'title_class' => 'avozova-sidebar-title',
			),

			// Header Builder > Widget Area element.
			'avozova-header-widget' => array(
				'name'        => __( 'Header Widget Area', 'avozova' ),
				'description' => __( 'Widgets shown by the Header Builder "Widget Area" element.', 'avozova' ),
				'class'       => 'avozova-header-widget-item',
				'title_class' => 'avozova-header-widget-title',
			),

			// Footer Builder > Widget Area element. Keep this ID unchanged.
			'footer-widget-area'    => array(
				'name'        => __( 'Footer Widget Area', 'avozova' ),
				'description' => __( 'Widgets shown by the Footer Builder "Widget Area" element.', 'avozova' ),
				'class'       => 'avozova-footer-widget',
				'title_class' => 'avozova-footer-widget-title',
			),

		);

		/**
		 * Filter: lets the Pro plugin (or a child theme) add or change areas.
		 *
		 * @param array $areas Widget areas keyed by sidebar ID.
		 */
		$areas = apply_filters( 'avozova_widget_areas', $areas );

		return is_array( $areas ) ? $areas : array();
	}

endif;


/* =========================================================
 * 2. REGISTER ALL AREAS
 * ========================================================= */

if ( ! function_exists( 'avozova_register_widget_areas' ) ) :

	function avozova_register_widget_areas() {

		global $wp_registered_sidebars;

		$defaults = array(
			'name'        => '',
			'description' => '',
			'class'       => '',
			'tag'         => 'section',
			'title_tag'   => 'h2',
			'title_class' => '',
		);

		foreach ( avozova_get_widget_areas() as $id => $area ) {

			$id = sanitize_key( $id );

			if ( '' === $id || ! is_array( $area ) || empty( $area['name'] ) ) {
				continue;
			}

			// Do not register twice if another file already did.
			if ( isset( $wp_registered_sidebars[ $id ] ) ) {
				continue;
			}

			$area = wp_parse_args( $area, $defaults );

			$tag         = tag_escape( $area['tag'] );
			$title_tag   = tag_escape( $area['title_tag'] );
			$class       = preg_replace( '/[^A-Za-z0-9_\- ]/', '', (string) $area['class'] );
			$title_class = preg_replace( '/[^A-Za-z0-9_\- ]/', '', (string) $area['title_class'] );

			register_sidebar(
				array(
					'name'          => $area['name'],
					'id'            => $id,
					'description'   => $area['description'],
					'before_widget' => '<' . $tag . ' id="%1$s" class="widget %2$s ' . $class . '">',
					'after_widget'  => '</' . $tag . '>',
					'before_title'  => '<' . $title_tag . ' class="widget-title ' . $title_class . '">',
					'after_title'   => '</' . $title_tag . '>',
				)
			);
		}
	}

endif;

add_action( 'widgets_init', 'avozova_register_widget_areas', 20 );


/* =========================================================
 * 3. PRO PLUGIN EXAMPLE (for reference only, do not uncomment here)
 *
 * In the Pro plugin (wrap the name and description in __() with the
 * plugin's own text domain):
 *
 * add_filter( 'avozova_widget_areas', function ( $areas ) {
 *     $areas['avozova-header-widget-2'] = array(
 *         'name'        => 'Header Widget Area 2 (Pro)',
 *         'description' => 'Second header widget area.',
 *         'class'       => 'avozova-header-widget-item',
 *         'title_class' => 'avozova-header-widget-title',
 *     );
 *     return $areas;
 * } );
 * ========================================================= */