<?php
/**
 * File: inc/updater.php
 *
 * Avozova Theme - Updates from ashkt.store
 *
 * This copy of the theme comes from ashkt.store, so its updates come from there
 * too and appear on the normal WordPress update pages. The copy for WordPress.org
 * does not have this file.
 *
 * - WordPress asks through the `Update URI` line in style.css, about twice a day.
 *   No license and no account is needed.
 * - Sent are only the name and version of the theme and the versions of WordPress
 *   and PHP. The address of the website is not sent.
 * - Every file is checked before the install: signed by the owner, for exactly
 *   this theme and this version. Otherwise it is deleted and nothing changes.
 * - The owner of the website decides about automatic updates, as with any theme.
 *
 * A developer's working copy (a folder with .git) is never overwritten.
 *
 * Only for a local test copy, wp-config.php may set AVOZOVA_STORE_SERVER and
 * AVOZOVA_STORE_PUBLIC_KEYS (key id => base64).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_theme_update_server' ) ) {

	/**
	 * Address of the shop, without a slash at the end.
	 *
	 * @return string
	 */
	function avozova_theme_update_server() {
		$is_test = defined( 'AVOZOVA_STORE_SERVER' ) && in_array( wp_get_environment_type(), array( 'local', 'development' ), true );

		return $is_test ? untrailingslashit( (string) AVOZOVA_STORE_SERVER ) : 'https://ashkt.store';
	}
}

if ( ! function_exists( 'avozova_theme_update_public_keys' ) ) {

	/**
	 * Public keys that may sign an update: key id => base64. A public key is not
	 * a secret.
	 *
	 * @return array
	 */
	function avozova_theme_update_public_keys() {
		$is_test = defined( 'AVOZOVA_STORE_PUBLIC_KEYS' ) && in_array( wp_get_environment_type(), array( 'local', 'development' ), true );

		return $is_test ? (array) AVOZOVA_STORE_PUBLIC_KEYS : array( 'main' => 'lVw6/qJYarJ00jW98HQRkUUj7U/aYGiU2ytoZ+t3XU4=' );
	}
}

if ( ! function_exists( 'avozova_theme_update_user_agent' ) ) {

	/**
	 * Do not tell the shop the address of this website, which WordPress would
	 * send along as the name of the browser.
	 *
	 * @return string
	 */
	function avozova_theme_update_user_agent() {
		return 'Avozova';
	}
}

if ( ! function_exists( 'avozova_theme_update_ask' ) ) {

	/**
	 * Ask the shop for the newest version.
	 *
	 * @return array|null The `update` object, or null if there is no answer.
	 */
	function avozova_theme_update_ask() {
		$clean = static function ( $version ) {
			return substr( (string) preg_replace( '/[^A-Za-z0-9.+-].*$/', '', (string) $version ), 0, 30 );
		};

		add_filter( 'http_headers_useragent', 'avozova_theme_update_user_agent' );

		$response = wp_remote_post(
			avozova_theme_update_server() . '/wp-json/avozova-lm/v1/update-check',
			array(
				'timeout' => 10,
				'headers' => array(
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'product'         => 'avozova',
						'product_version' => $clean( wp_get_theme( get_template() )->get( 'Version' ) ),
						'wp_version'      => $clean( get_bloginfo( 'version' ) ),
						'php_version'     => $clean( PHP_VERSION ),
					)
				),
			)
		);

		remove_filter( 'http_headers_useragent', 'avozova_theme_update_user_agent' );

		$answer = is_wp_error( $response ) ? null : json_decode( wp_remote_retrieve_body( $response ), true );

		return ! empty( $answer['success'] ) && isset( $answer['data']['update'] ) && is_array( $answer['data']['update'] ) ? $answer['data']['update'] : null;
	}
}

if ( ! function_exists( 'avozova_theme_update_text' ) ) {

	/**
	 * One text field of the `update` object.
	 *
	 * @param array  $update The object.
	 * @param string $name   Field name.
	 * @return string
	 */
	function avozova_theme_update_text( $update, $name ) {
		return isset( $update[ $name ] ) && is_string( $update[ $name ] ) ? $update[ $name ] : '';
	}
}

if ( ! function_exists( 'avozova_theme_update_check' ) ) {

	/**
	 * Answer WordPress when it looks for updates.
	 *
	 * @param mixed  $found      Value of an earlier filter.
	 * @param array  $theme_data Theme header.
	 * @param string $stylesheet Theme folder.
	 * @return mixed
	 */
	function avozova_theme_update_check( $found, $theme_data, $stylesheet ) {
		if ( get_template() !== $stylesheet ) {
			return $found;
		}

		$update = avozova_theme_update_ask();

		if ( null === $update ) {
			return $found;
		}

		$version = avozova_theme_update_text( $update, 'version' );

		return array(
			'theme'        => $stylesheet,
			'version'      => '' !== $version ? sanitize_text_field( $version ) : $theme_data['Version'],
			'url'          => 'https://ashkt.store/',
			'package'      => esc_url_raw( avozova_theme_update_text( $update, 'package' ) ),
			'requires'     => sanitize_text_field( avozova_theme_update_text( $update, 'requires_wp' ) ),
			'requires_php' => sanitize_text_field( avozova_theme_update_text( $update, 'requires_php' ) ),
		);
	}
}

if ( ! function_exists( 'avozova_theme_update_is_genuine' ) ) {

	/**
	 * Is this file genuine: signed by the owner, for this theme and this version?
	 * The signature is made offline, so even a broken-into shop cannot pass on a
	 * false update.
	 *
	 * @param string $file    Path of the downloaded zip.
	 * @param string $version Version the file must be.
	 * @param array  $update  The `update` object with the signatures.
	 * @return bool
	 */
	function avozova_theme_update_is_genuine( $file, $version, $update ) {
		$sha256 = (string) hash_file( 'sha256', $file );

		// WordPress brings its own sodium when the server has none.
		if ( ! function_exists( 'sodium_crypto_sign_verify_detached' ) || ! hash_equals( $sha256, strtolower( avozova_theme_update_text( $update, 'package_sha256' ) ) ) ) {
			return false;
		}

		$message    = implode( "\n", array( 'avozova-package-v1', 'avozova', $version, $sha256 ) );
		$keys       = avozova_theme_update_public_keys();
		$signatures = isset( $update['package_signatures'] ) && is_array( $update['package_signatures'] ) ? array_slice( $update['package_signatures'], 0, 4 ) : array();

		foreach ( $signatures as $entry ) {
			$key_id    = is_array( $entry ) ? avozova_theme_update_text( $entry, 'key_id' ) : '';
			$signature = '' !== $key_id ? base64_decode( avozova_theme_update_text( $entry, 'signature' ), true ) : ''; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
			$public    = isset( $keys[ $key_id ] ) ? base64_decode( $keys[ $key_id ], true ) : ''; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode

			if ( 64 === strlen( (string) $signature ) && 32 === strlen( (string) $public ) && sodium_crypto_sign_verify_detached( $signature, $message, $public ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'avozova_theme_update_download' ) ) {

	/**
	 * Download the update with a fresh link and check it before the install.
	 *
	 * @param mixed       $reply      Value so far (false: WordPress downloads itself).
	 * @param string      $package    Link from the last update check.
	 * @param WP_Upgrader $upgrader   The upgrader.
	 * @param array       $hook_extra What is being updated.
	 * @return mixed Path of the checked file, or WP_Error.
	 */
	function avozova_theme_update_download( $reply, $package, $upgrader, $hook_extra = array() ) {
		if ( false !== $reply || empty( $hook_extra['theme'] ) || get_template() !== $hook_extra['theme'] ) {
			return $reply;
		}

		// An update deletes the old theme folder, and with it the git history of a developer's copy.
		if ( file_exists( get_template_directory() . '/.git' ) ) {
			return new WP_Error( 'avozova_working_copy', __( 'This is a developer copy of the theme (it has a .git folder), so it is not updated from here. Nothing was changed.', 'avozova' ) );
		}

		// A download link is good for a few minutes only.
		$update  = (array) avozova_theme_update_ask();
		$link    = avozova_theme_update_text( $update, 'package' );
		$version = avozova_theme_update_text( $update, 'version' );

		if ( '' === $link || ! version_compare( $version, wp_get_theme( get_template() )->get( 'Version' ), '>' ) ) {
			return new WP_Error( 'avozova_no_package', __( 'The update could not be fetched from ashkt.store, so nothing was changed. Please try again in a little while.', 'avozova' ) );
		}

		add_filter( 'http_headers_useragent', 'avozova_theme_update_user_agent' );
		$file = download_url( $link, 300 );
		remove_filter( 'http_headers_useragent', 'avozova_theme_update_user_agent' );

		if ( is_wp_error( $file ) || avozova_theme_update_is_genuine( $file, $version, $update ) ) {
			return $file;
		}

		wp_delete_file( $file );

		return new WP_Error( 'avozova_not_genuine', __( 'The update could not be confirmed as genuine, so it was not installed. Your site is unchanged.', 'avozova' ) );
	}
}

if ( ! function_exists( 'avozova_theme_update_keep_folder' ) ) {

	/**
	 * Keep the folder name of this site. A copy that was once installed by hand
	 * from GitHub can be in another folder (avozova-main) than the package.
	 *
	 * @param string      $source        Unpacked theme folder.
	 * @param string      $remote_source Folder that it is in.
	 * @param WP_Upgrader $upgrader      The upgrader.
	 * @param array       $hook_extra    What is being updated.
	 * @return string|WP_Error
	 */
	function avozova_theme_update_keep_folder( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		if ( is_wp_error( $source ) || empty( $hook_extra['theme'] ) || get_template() !== $hook_extra['theme'] || basename( $source ) === get_template() ) {
			return $source;
		}

		$wanted = trailingslashit( $remote_source ) . get_template() . '/';

		return $wp_filesystem->move( $source, $wanted ) ? $wanted : $source;
	}
}

// The name after `update_themes_` is the host of the `Update URI` line.
add_filter( 'update_themes_ashkt.store', 'avozova_theme_update_check', 10, 3 );
add_filter( 'upgrader_pre_download', 'avozova_theme_update_download', 10, 4 );
add_filter( 'upgrader_source_selection', 'avozova_theme_update_keep_folder', 10, 4 );
