<?php
/**
 * Avozova - Social Icons Shared Helpers (Customizer side)
 *
 * File name - social-helpers.php
 * Location  - inc/customizer/social-helpers.php
 *
 * Defaults, sanitizers and the item normalizer shared by the header and the
 * footer Social Icons elements. Neither element depends on the other, both
 * depend on this file.
 *
 * Must be loaded on the front-end too (the renderers use these functions),
 * before the header and footer loaders.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. DEFAULTS
 * ========================================================= */

/**
 * Default device visibility (all devices visible).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_social_get_default_device_visibility' ) ) {
	function avozova_social_get_default_device_visibility() {
		return array(
			'desktop' => true,
			'tablet'  => true,
			'mobile'  => true,
		);
	}
}

/**
 * Default value of every Dimensions control (nothing set, unit px).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_social_get_default_dimensions' ) ) {
	function avozova_social_get_default_dimensions() {
		return array(
			'top'    => '',
			'right'  => '',
			'bottom' => '',
			'left'   => '',
			'unit'   => 'px',
		);
	}
}

/**
 * Default icon size (px), the same for the header and the footer.
 *
 * @return int
 */
if ( ! function_exists( 'avozova_social_get_default_icon_size' ) ) {
	function avozova_social_get_default_icon_size() {
		return 16;
	}
}

/**
 * Default gap between icons (px), the same for the header and the footer.
 *
 * @return int
 */
if ( ! function_exists( 'avozova_social_get_default_item_gap' ) ) {
	function avozova_social_get_default_item_gap() {
		return 8;
	}
}

/**
 * Placeholder profiles used until the user saves the repeater.
 *
 * They have no URL on purpose, so they are not printed on the front-end
 * (see avozova_social_get_link_url()). The Customizer preview shows them,
 * so the user can see where the icons will appear.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_social_get_default_profiles' ) ) {
	function avozova_social_get_default_profiles() {
		return array(
			array(
				'icon_type'  => 'library',
				'icon_value' => 'facebook',
				'url'        => '',
				'visibility' => true,
			),
			array(
				'icon_type'  => 'library',
				'icon_value' => 'instagram',
				'url'        => '',
				'visibility' => true,
			),
			array(
				'icon_type'  => 'library',
				'icon_value' => 'x',
				'url'        => '',
				'visibility' => true,
			),
			array(
				'icon_type'  => 'library',
				'icon_value' => 'youtube',
				'url'        => '',
				'visibility' => true,
			),
		);
	}
}


/**
 * URL to print for one social link, or an empty string when the link must
 * not be printed.
 *
 * An item without a real URL (empty or only '#') is a placeholder. It is not
 * printed on the front-end, so visitors never see an icon that goes nowhere.
 * The Customizer preview prints it with '#', so the user can see where the
 * icons will appear. The header and the footer Social Icons both use this
 * function, so they always behave the same.
 *
 * @param mixed $url Raw item URL.
 * @return string URL to print, '#' for a placeholder in the Customizer preview, or ''.
 */
if ( ! function_exists( 'avozova_social_get_link_url' ) ) {
	function avozova_social_get_link_url( $url ) {
		$url = is_string( $url ) ? trim( $url ) : '';

		if ( '' !== $url && '#' !== $url ) {
			return $url;
		}

		return is_customize_preview() ? '#' : '';
	}
}


/* =========================================================
 * 2. SANITIZERS
 * ========================================================= */

/**
 * Device visibility: accepts array or JSON string, always returns
 * array( desktop, tablet, mobile ) of booleans.
 *
 * @param array|string $input Raw value.
 * @return array
 */
if ( ! function_exists( 'avozova_sanitize_social_device_visibility' ) ) {
	function avozova_sanitize_social_device_visibility( $input ) {
		$defaults = avozova_social_get_default_device_visibility();

		if ( is_string( $input ) ) {
			$decoded = json_decode( $input, true );
			$input   = is_array( $decoded ) ? $decoded : array();
		}
		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$output = array();
		foreach ( $defaults as $device => $default ) {
			$output[ $device ] = isset( $input[ $device ] ) ? rest_sanitize_boolean( $input[ $device ] ) : $default;
		}
		return $output;
	}
}

/**
 * Sanitize dimension values (Top, Right, Bottom, Left, Unit).
 *
 * Only the four sides and the unit are kept. A side must be numeric,
 * anything else becomes an empty string (= not set).
 *
 * @param array|string $values Raw value.
 * @return array
 */
if ( ! function_exists( 'avozova_sanitize_dimensions' ) ) {
	function avozova_sanitize_dimensions( $values ) {
		if ( is_string( $values ) ) {
			$decoded = json_decode( $values, true );
			$values  = is_array( $decoded ) ? $decoded : array();
		}

		$sanitized = array();

		if ( ! is_array( $values ) ) {
			return $sanitized;
		}

		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			if ( isset( $values[ $side ] ) ) {
				$sanitized[ $side ] = is_numeric( $values[ $side ] ) ? (string) (float) $values[ $side ] : '';
			}
		}

		if ( isset( $values['unit'] ) ) {
			$sanitized['unit'] = in_array( $values['unit'], array( 'px', 'em', 'rem', '%' ), true ) ? $values['unit'] : 'px';
		}

		return $sanitized;
	}
}

/**
 * Icon size (px): clamp to the slider range.
 *
 * @param mixed $value Raw value.
 * @return int
 */
if ( ! function_exists( 'avozova_sanitize_social_icon_size' ) ) {
	function avozova_sanitize_social_icon_size( $value ) {
		return min( 50, max( 10, absint( $value ) ) );
	}
}

/**
 * Gap between icons (px): clamp to the slider range.
 *
 * @param mixed $value Raw value.
 * @return int
 */
if ( ! function_exists( 'avozova_sanitize_social_item_gap' ) ) {
	function avozova_sanitize_social_item_gap( $value ) {
		return min( 50, max( 0, absint( $value ) ) );
	}
}


/* =========================================================
 * 3. ITEM NORMALIZER + REPEATER SANITIZER
 * ========================================================= */

/**
 * Turn one saved repeater item into a clean item.
 *
 * @param mixed $item One raw repeater item.
 * @return array|false Clean item, or false when the item is not an array.
 */
if ( ! function_exists( 'avozova_normalize_social_item' ) ) {
	function avozova_normalize_social_item( $item ) {
		if ( ! is_array( $item ) ) {
			return false;
		}

		// Old format: only 'network' was saved.
		if ( isset( $item['network'] ) && ! isset( $item['icon_value'] ) ) {
			$item['icon_type']  = 'library';
			$item['icon_value'] = $item['network'];
		}

		$icon_type  = ( isset( $item['icon_type'] ) && 'custom' === $item['icon_type'] ) ? 'custom' : 'library';
		$icon_value = ( isset( $item['icon_value'] ) && is_scalar( $item['icon_value'] ) ) ? (string) $item['icon_value'] : '';

		if ( 'custom' === $icon_type ) {
			$icon_value = function_exists( 'avozova_kses_svg' ) ? avozova_kses_svg( $icon_value ) : '';
			if ( '' === $icon_value ) {
				$icon_type  = 'library';
				$icon_value = 'link';
			}
		} else {
			$icon_value = sanitize_key( $icon_value );
			if ( '' === $icon_value || ! function_exists( 'avozova_get_icon' ) || '' === avozova_get_icon( $icon_value ) ) {
				$icon_value = 'link';
			}
		}

		return array(
			'icon_type'  => $icon_type,
			'icon_value' => $icon_value,
			'label'      => isset( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '',
			'url'        => isset( $item['url'] ) ? esc_url_raw( $item['url'] ) : '',
			'new_tab'    => isset( $item['new_tab'] ) ? rest_sanitize_boolean( $item['new_tab'] ) : true,
			'nofollow'   => isset( $item['nofollow'] ) ? rest_sanitize_boolean( $item['nofollow'] ) : false,
			'visibility' => isset( $item['visibility'] ) ? rest_sanitize_boolean( $item['visibility'] ) : true,
		);
	}
}

/**
 * Sanitize the repeater value (array or JSON string) and return clean JSON.
 *
 * @param array|string $input Raw value.
 * @return string Clean JSON, or an empty string when the input is invalid.
 */
if ( ! function_exists( 'avozova_sanitize_social_profiles' ) ) {
	function avozova_sanitize_social_profiles( $input ) {
		if ( is_array( $input ) ) {
			$input_decoded = $input;
		} elseif ( is_string( $input ) ) {
			$input_decoded = json_decode( $input, true );
		} else {
			return '';
		}

		if ( ! is_array( $input_decoded ) ) {
			return '';
		}

		$sanitized = array();

		foreach ( $input_decoded as $item ) {
			$clean = avozova_normalize_social_item( $item );
			if ( $clean ) {
				$sanitized[] = $clean;
			}
		}

		return wp_json_encode( $sanitized );
	}
}