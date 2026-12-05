<?php
/**
 * Avozova Theme - GitHub Auto Updater
 *
 * File: inc/updater.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_github_config' ) ) {

	/**
	 * GitHub repository settings.
	 */
	function avozova_github_config() {
		return array(
			'username' => 'ashktglobal',
			'repo'     => 'avozova',
			'branch'   => 'main',
			'token'    => '',
		);
	}
}

if ( ! function_exists( 'avozova_check_theme_update' ) ) {

	function avozova_check_theme_update( $transient ) {
		if ( ! is_object( $transient ) ) {
			$transient = new stdClass();
		}

		$config = avozova_github_config();
		if ( empty( $config['username'] ) ) {
			return $transient;
		}

		$theme_slug      = get_template();
		$current_version = wp_get_theme( $theme_slug )->get( 'Version' );
		$cache_key       = 'avozova_github_update_version';
		$force_check     = isset( $_GET['force-check'] );

		if ( $force_check ) {
			delete_transient( $cache_key );
		}

		$remote_version = get_transient( $cache_key );

		if ( false === $remote_version ) {
			$style_url = sprintf(
				'https://raw.githubusercontent.com/%s/%s/%s/style.css?t=%d',
				$config['username'],
				$config['repo'],
				$config['branch'],
				$force_check ? time() : floor( time() / 300 )
			);

			$args = array( 'timeout' => 10 );
			if ( ! empty( $config['token'] ) ) {
				$args['headers'] = array(
					'Authorization' => 'token ' . $config['token'],
				);
			}

			$response = wp_remote_get( $style_url, $args );

			if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
				return $transient;
			}

			$body = wp_remote_retrieve_body( $response );
			if ( preg_match( '/^[ \t\/*#@]*Version:\s*(.*)$/mi', $body, $matches ) ) {
				$remote_version = trim( $matches[1] );
				set_transient( $cache_key, $remote_version, 6 * HOUR_IN_SECONDS );
			}
		}

		if ( ! empty( $remote_version ) && version_compare( $current_version, $remote_version, '<' ) ) {
			$package_url = sprintf(
				'https://github.com/%s/%s/archive/refs/heads/%s.zip',
				$config['username'],
				$config['repo'],
				$config['branch']
			);

			if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
				$transient->response = array();
			}

			$transient->response[ $theme_slug ] = array(
				'theme'       => $theme_slug,
				'new_version' => sanitize_text_field( $remote_version ),
				'url'         => sprintf( 'https://github.com/%s/%s', $config['username'], $config['repo'] ),
				'package'     => esc_url_raw( $package_url ),
			);
		}

		return $transient;
	}

	add_filter( 'site_transient_update_themes', 'avozova_check_theme_update' );
}

// GitHub zip ke andar folder ka naam (avozova-main) ko wapas 'avozova' karne ke liye.
if ( ! function_exists( 'avozova_fix_github_folder_name' ) ) {

	function avozova_fix_github_folder_name( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		$theme_slug = get_template();

		if ( empty( $hook_extra['theme'] ) || $theme_slug !== $hook_extra['theme'] ) {
			return $source;
		}

		$corrected_source = trailingslashit( $remote_source ) . $theme_slug . '/';

		if ( $source !== $corrected_source && $wp_filesystem->move( $source, $corrected_source ) ) {
			return $corrected_source;
		}

		return $source;
	}

	add_filter( 'upgrader_source_selection', 'avozova_fix_github_folder_name', 10, 4 );
}

// Sabhi websites par automatic update chalu karne ke liye.
if ( ! function_exists( 'avozova_enable_auto_update' ) ) {

	function avozova_enable_auto_update( $update, $item ) {
		if ( isset( $item->theme ) && get_template() === $item->theme ) {
			return true;
		}
		return $update;
	}

	add_filter( 'auto_update_theme', 'avozova_enable_auto_update', 10, 2 );
}