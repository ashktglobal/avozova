<?php
/**
 * Avozova - Post Settings (data)
 *
 * File: inc/shared/post-settings.php
 *
 * Which parts of the theme are hidden on a single blog post: header, footer,
 * sidebar and post title. This file registers the saved options and
 * answers the display filters that the templates ask.
 *
 * The box in the post editor is in inc/admin/post-settings-box.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The parts of a post that can be hidden.
 *
 * Each part has its own display filter: avozova_display_{part}.
 */
if ( ! function_exists( 'avozova_post_settings_parts' ) ) {

	/**
	 * Get the parts that can be hidden on a post.
	 *
	 * @return string[]
	 */
	function avozova_post_settings_parts() {
		return array( 'header', 'footer', 'sidebar', 'top_sidebar', 'bottom_sidebar', 'title' );
	}
}

/**
 * Check if a part exists on this site.
 *
 * The Top and Bottom Sidebars are printed by an add-on (the Pro plugin) that hooks
 * into avozova_top_sidebar / avozova_bottom_sidebar. Without it there is nothing to hide.
 */
if ( ! function_exists( 'avozova_post_settings_part_available' ) ) {

	/**
	 * Is this part available, so that the editor should offer to hide it?
	 *
	 * @param string $part Part name.
	 * @return bool
	 */
	function avozova_post_settings_part_available( $part ) {

		$hooks = array(
			'top_sidebar'    => 'avozova_top_sidebar',
			'bottom_sidebar' => 'avozova_bottom_sidebar',
		);

		if ( isset( $hooks[ $part ] ) ) {
			return (bool) has_action( $hooks[ $part ] );
		}

		return true;
	}
}

/**
 * Get the post meta key that stores one option.
 */
if ( ! function_exists( 'avozova_post_settings_meta_key' ) ) {

	/**
	 * Get the post meta key of a part.
	 *
	 * @param string $part Part name (header, footer, sidebar, title).
	 * @return string
	 */
	function avozova_post_settings_meta_key( $part ) {
		return '_avozova_post_hide_' . $part;
	}
}

/**
 * Register the options, so the editor and REST clients (page builders) can read and write them.
 */
if ( ! function_exists( 'avozova_post_settings_register_meta' ) ) {

	/**
	 * Register one boolean post meta per part for the Post post type.
	 *
	 * @return void
	 */
	function avozova_post_settings_register_meta() {

		foreach ( avozova_post_settings_parts() as $part ) {

			register_post_meta(
				'post',
				avozova_post_settings_meta_key( $part ),
				array(
					'type'              => 'boolean',
					'single'            => true,
					'default'           => false,
					'show_in_rest'      => true,
					'sanitize_callback' => 'rest_sanitize_boolean',
					'auth_callback'     => 'avozova_post_settings_can_edit',
				)
			);
		}
	}
}

add_action( 'init', 'avozova_post_settings_register_meta' );

/**
 * Only people who can edit the post may change its options.
 */
if ( ! function_exists( 'avozova_post_settings_can_edit' ) ) {

	/**
	 * Permission check for the registered meta.
	 *
	 * @param bool   $allowed  Whether the user can add the meta.
	 * @param string $meta_key Meta key.
	 * @param int    $post_id  Post ID.
	 * @return bool
	 */
	function avozova_post_settings_can_edit( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', $post_id );
	}
}

/**
 * Check if a part is hidden on the post that is shown now.
 */
if ( ! function_exists( 'avozova_post_settings_is_hidden' ) ) {

	/**
	 * Is this part hidden on the current post?
	 *
	 * @param string $part Part name (header, footer, sidebar, title).
	 * @return bool
	 */
	function avozova_post_settings_is_hidden( $part ) {

		if ( ! is_singular( 'post' ) || ! in_array( $part, avozova_post_settings_parts(), true ) ) {
			return false;
		}

		return wp_validate_boolean(
			get_post_meta( get_queried_object_id(), avozova_post_settings_meta_key( $part ), true )
		);
	}
}

/**
 * Answer the display filter of a part (avozova_display_{part}).
 */
if ( ! function_exists( 'avozova_post_settings_filter_display' ) ) {

	/**
	 * Turn a part off when the post hides it. A part that is already off stays off.
	 *
	 * @param bool   $display Whether the part is shown.
	 * @param string $context Optional. The page type the caller asks about ('single_post').
	 *                        Questions about another page type are not answered here.
	 * @return bool
	 */
	function avozova_post_settings_filter_display( $display, $context = '' ) {

		if ( '' !== $context && 'single_post' !== $context ) {
			return $display;
		}

		$part = substr( current_filter(), strlen( 'avozova_display_' ) );

		if ( $display && avozova_post_settings_is_hidden( $part ) ) {
			return false;
		}

		return $display;
	}
}

foreach ( avozova_post_settings_parts() as $avozova_part ) {
	add_filter( 'avozova_display_' . $avozova_part, 'avozova_post_settings_filter_display', 10, 2 );
}

unset( $avozova_part );