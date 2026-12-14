<?php
/**
 * File: inc/shared/block-areas.php
 *
 * Avozova - Global Block Areas (shared registry)
 *
 * File: inc/shared/block-areas.php   (THEME)
 *
 * One list of every block area that has its own Customizer options.
 * It is read by:
 *   - the Pro plugin, inc/customizer/global/blocks/  (registers the controls)
 *   - the theme, inc/dynamic-css/global/block-options.php  (prints the CSS)
 * so a new area is added in ONE place and gets controls and CSS together.
 *
 * Every area has the same five options, named "<prefix>_<option>":
 *   border_color, border_width, margin, padding, radius
 *
 * Areas never overlap: Group, Column and Cover have their own areas, so they
 * are left out of every "inner / content / widget" area. One block is only
 * ever targeted by one area, so no option can cancel another one.
 *
 * Keys of an area:
 *   prefix    Theme mod prefix.
 *   section   Customizer section it is shown in (content, group, column,
 *             cover, widget). The Pro plugin builds one section per slug.
 *   label     Name shown in the Customizer labels.
 *   what      Which blocks it targets (used in the descriptions).
 *   priority  First control priority inside its section; the five controls
 *             use +0 ... +4.
 *   selectors CSS selectors (each starts with "body " for weight).
 *   exclusion Appended to every selector. :where() adds no selector weight.
 *   cover_overlay_radius  (optional) Cover overlay layers follow the radius.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_be_get_block_areas' ) ) {
	function avozova_be_get_block_areas() {

		// Group, Column and Cover have their own options, so they are skipped here.
		$own_option_blocks = ':where(:not(.wp-block-group):not(.wp-block-column):not(.wp-block-cover))';

		// Widget area: also skip the widget title and the Customizer pencil-button
		// wrapper (it exists only in the Customizer preview and is not a block).
		$widget_blocks = ':not(.avozova-sidebar-title):not(.avozova-top-sidebar-title):not(.avozova-bottom-sidebar-title):not(.wp-block-group):not(.wp-block-column):not(.wp-block-cover):not(.customize-partial-edit-shortcut)';

		return array(

			'content'      => array(
				'prefix'    => 'avozova_content_blocks',
				'section'   => 'content',
				'label'     => __( 'Content Blocks', 'avozova' ),
				'what'      => __( 'every block placed directly in post and page content, not inside a Group, Column or Cover (Paragraph, Heading, Image, Latest Posts, etc.)', 'avozova' ),
				'priority'  => 10,
				'selectors' => array(
					'body .entry-content>*',
					'body .wp-block-post-content>*',
				),
				'exclusion' => $own_option_blocks,
			),

			'group'        => array(
				'prefix'    => 'avozova_group',
				'section'   => 'group',
				'label'     => __( 'Group', 'avozova' ),
				'what'      => __( 'Group blocks', 'avozova' ),
				'priority'  => 10,
				'selectors' => array(
					'body .wp-block-group',
				),
				'exclusion' => '',
			),

			'group_inner'  => array(
				'prefix'    => 'avozova_group_inner',
				'section'   => 'group',
				'label'     => __( 'Group Inner Blocks', 'avozova' ),
				'what'      => __( 'every block placed directly inside a Group (Heading, Latest Posts, etc.)', 'avozova' ),
				'priority'  => 20,
				// Core outputs an inner container for some Group layouts and none for
				// others, so both cases are covered without hitting the container itself.
				'selectors' => array(
					'body .wp-block-group>:not(.wp-block-group__inner-container)',
					'body .wp-block-group>.wp-block-group__inner-container>*',
				),
				'exclusion' => $own_option_blocks,
			),

			'column'       => array(
				'prefix'    => 'avozova_column',
				'section'   => 'column',
				'label'     => __( 'Column', 'avozova' ),
				'what'      => __( 'Column blocks', 'avozova' ),
				'priority'  => 10,
				'selectors' => array(
					'body .wp-block-column',
				),
				'exclusion' => '',
			),

			'column_inner' => array(
				'prefix'    => 'avozova_column_inner',
				'section'   => 'column',
				'label'     => __( 'Column Inner Blocks', 'avozova' ),
				'what'      => __( 'every block placed directly inside a Column (Heading, Image, Latest Posts, etc.)', 'avozova' ),
				'priority'  => 20,
				'selectors' => array(
					'body .wp-block-column>*',
				),
				'exclusion' => $own_option_blocks,
			),

			'cover'        => array(
				'prefix'               => 'avozova_cover',
				'section'              => 'cover',
				'label'                => __( 'Cover', 'avozova' ),
				'what'                 => __( 'Cover blocks', 'avozova' ),
				'priority'             => 10,
				'selectors'            => array(
					'body .wp-block-cover',
				),
				'exclusion'            => '',
				'cover_overlay_radius' => true,
			),

			'cover_inner'  => array(
				'prefix'    => 'avozova_cover_inner',
				'section'   => 'cover',
				'label'     => __( 'Cover Inner Blocks', 'avozova' ),
				'what'      => __( 'every block placed directly inside a Cover (Heading, Paragraph, Buttons, etc.)', 'avozova' ),
				'priority'  => 20,
				'selectors' => array(
					'body .wp-block-cover>.wp-block-cover__inner-container>*',
				),
				'exclusion' => $own_option_blocks,
			),

			'widget'       => array(
				'prefix'    => 'avozova_widget_blocks',
				'section'   => 'widget',
				'label'     => __( 'Widget Blocks', 'avozova' ),
				'what'      => __( 'every block placed directly in a sidebar widget, not inside a Group (Latest Comments, Archives, Search, etc.)', 'avozova' ),
				'priority'  => 10,
				'selectors' => array(
					'body .avozova-sidebar-widget>*',
					'body .avozova-top-sidebar-widget>*',
					'body .avozova-bottom-sidebar-widget>*',
				),
				'exclusion' => $widget_blocks,
			),
		);
	}
}