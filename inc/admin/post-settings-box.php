<?php
/**
 * Avozova - Post Settings Box (editor)
 *
 * File: inc/admin/post-settings-box.php
 *
 * The "AVOZOVA Post Settings" box in the Post editor, and the saving of
 * its checkboxes. The saved options and the display filters are in
 * inc/shared/post-settings.php.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the box to the Post editor.
 */
if ( ! function_exists( 'avozova_post_settings_add_box' ) ) {

	/**
	 * Register the meta box.
	 *
	 * @return void
	 */
	function avozova_post_settings_add_box() {

		add_meta_box(
			'avozova-post-settings',
			__( 'AVOZOVA Post Settings', 'avozova' ),
			'avozova_post_settings_render_box',
			'post',
			'side',
			'default'
		);
	}
}

add_action( 'add_meta_boxes_post', 'avozova_post_settings_add_box' );

/**
 * Labels of the checkboxes.
 */
if ( ! function_exists( 'avozova_post_settings_labels' ) ) {

	/**
	 * Get the label of each part.
	 *
	 * @return string[] Part name => label.
	 */
	function avozova_post_settings_labels() {

		return array(
			'header'         => __( 'Hide Header', 'avozova' ),
			'footer'         => __( 'Hide Footer', 'avozova' ),
			'sidebar'        => __( 'Hide Main Sidebar', 'avozova' ),
			'top_sidebar'    => __( 'Hide Top Sidebar', 'avozova' ),
			'bottom_sidebar' => __( 'Hide Bottom Sidebar', 'avozova' ),
			'title'          => __( 'Hide Post Title', 'avozova' ),
		);
	}
}

/**
 * Print the box.
 */
if ( ! function_exists( 'avozova_post_settings_render_box' ) ) {

	/**
	 * Output the checkboxes.
	 *
	 * @param WP_Post $post The post that is being edited.
	 * @return void
	 */
	function avozova_post_settings_render_box( $post ) {

		$labels = avozova_post_settings_labels();

		wp_nonce_field( 'avozova_post_settings_save', 'avozova_post_settings_nonce' );

		foreach ( avozova_post_settings_parts() as $part ) {

			// Top / Bottom Sidebar are offered only when the add-on that prints them is active.
			if ( ! avozova_post_settings_part_available( $part ) ) {
				continue;
			}

			$key    = avozova_post_settings_meta_key( $part );
			$hidden = wp_validate_boolean( get_post_meta( $post->ID, $key, true ) );
			?>
			<p>
				<label>
					<input type="checkbox" name="<?php echo esc_attr( $key ); ?>" value="1" <?php checked( $hidden ); ?>>
					<?php echo esc_html( $labels[ $part ] ); ?>
				</label>
			</p>
			<?php
		}
	}
}

/**
 * Save the checkboxes.
 */
if ( ! function_exists( 'avozova_post_settings_save' ) ) {

	/**
	 * Save the options when the post is saved.
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	function avozova_post_settings_save( $post_id ) {

		if ( ! isset( $_POST['avozova_post_settings_nonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['avozova_post_settings_nonce'] ) ), 'avozova_post_settings_save' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( avozova_post_settings_parts() as $part ) {

			// A checkbox that was not shown is not sent; keep its saved value.
			if ( ! avozova_post_settings_part_available( $part ) ) {
				continue;
			}

			$key = avozova_post_settings_meta_key( $part );

			// A ticked checkbox is sent; an unticked one is not sent at all.
			if ( isset( $_POST[ $key ] ) ) {
				update_post_meta( $post_id, $key, true );
			} else {
				delete_post_meta( $post_id, $key );
			}
		}
	}
}

add_action( 'save_post_post', 'avozova_post_settings_save' );