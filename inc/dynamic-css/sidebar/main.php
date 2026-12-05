<?php
/**
 * Main Sidebar — Dynamic CSS
 *
 * Location: inc/dynamic-css/sidebar/main.php
 * Customizer file : inc/customizer/sidebar/main.php (section avozova_sidebar_section)
 * Prefix          : avozova_sidebar
 *
 * Style default: Boxed (same as the Customizer). Unboxed tokens are printed
 * only when the user has chosen Unboxed.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'avozova_main_sidebar_dynamic_css' ) ) {

	/**
	 * Build the Main Sidebar dynamic CSS.
	 *
	 * @return string Minified CSS (empty string if nothing to output).
	 */
	function avozova_main_sidebar_dynamic_css() {

		if (
			! function_exists( 'avozova_sidebar_mod_is_set' ) ||
			! function_exists( 'avozova_sidebar_css_color_set' ) ||
			! function_exists( 'avozova_sidebar_css_padding' )
		) {
			return '';
		}

		$prefix = 'avozova_sidebar';

		// Main selectors.
		$sidebar = '.avozova-sidebar';
		$widget  = $sidebar . ' .avozova-sidebar-widget';

		// Blog / archive layout (index.php).
		$index_box     = '.avozova-main-layout';
		$index_sidebar = $index_box . ' > .avozova-sidebar';

		// Single post layout (single.php + single-post.css).
		$single_box     = '.avozova-single-layout';
		$single_sidebar = $single_box . ' > .avozova-sidebar';

		// Breakpoints: 768px for index mobile; 993px+ for single post desktop.
		$mobile_max         = 768;
		$single_desktop_min = 993;

		$css    = '';
		$tokens = '';

		/* -----------------------------------------------------
		 * 1. Layout (avozova_sidebar_default_layout) + Width (avozova_sidebar_width)
		 * ----------------------------------------------------- */
		$allowed_layouts = array( 'no-sidebar', 'left-sidebar', 'right-sidebar', 'bottom-sidebar' );
		$raw_layout      = get_theme_mod( $prefix . '_default_layout', '' );
		$layout          = is_string( $raw_layout ) ? sanitize_key( $raw_layout ) : '';

		if ( ! in_array( $layout, $allowed_layouts, true ) ) {
			$layout = '';
		}

		$width_is_set = (bool) avozova_sidebar_mod_is_set( $prefix . '_width' );

		if ( '' !== $layout || $width_is_set ) {

			if ( '' === $layout ) {
				$layout = 'right-sidebar';
			}

			$width = $width_is_set ? absint( get_theme_mod( $prefix . '_width', 30 ) ) : 30;
			$width = min( 50, max( 20, $width ) );

			$single_css = '';

			if ( 'no-sidebar' === $layout ) {

				$css .= $sidebar . '{display:none !important;}';
				$css .= $index_box . '{display:grid !important;grid-template-columns:minmax(0,1fr) !important;}';

				$single_css .= $single_box . '{grid-template-columns:minmax(0,1fr) !important;}';

			} elseif ( 'bottom-sidebar' === $layout ) {

				$css .= $index_box . '{display:grid !important;grid-template-columns:minmax(0,1fr) !important;}';

				$single_css .= $single_box . '{grid-template-columns:minmax(0,1fr) !important;}';

			} elseif ( 'left-sidebar' === $layout ) {

				$css .= $index_box . '{display:grid !important;grid-template-columns:' . $width . '% minmax(0,1fr) !important;}';
				$css .= $index_sidebar . '{order:-1 !important;}';

				$single_css .= $single_box . '{grid-template-columns:' . $width . '% minmax(0,1fr) !important;}';
				$single_css .= $single_sidebar . '{order:-1 !important;}';

			} else {

				// right-sidebar.
				$css .= $index_box . '{display:grid !important;grid-template-columns:minmax(0,1fr) ' . $width . '% !important;}';

				$single_css .= $single_box . '{grid-template-columns:minmax(0,1fr) ' . $width . '% !important;}';
			}

			// Index mobile: stack cleanly with main content first.
			if ( 'no-sidebar' !== $layout && 'bottom-sidebar' !== $layout ) {
				$css .= '@media (max-width:' . $mobile_max . 'px){'
					. $index_box . '{grid-template-columns:minmax(0,1fr) !important;}'
					. $index_sidebar . '{order:0 !important;}'
					. '}';
			}

			// Single post: apply only on desktop viewports.
			if ( '' !== $single_css ) {
				$css .= '@media (min-width:' . $single_desktop_min . 'px){' . $single_css . '}';
			}
		}

		/* -----------------------------------------------------
		 * 2. Sidebar Style (avozova_sidebar_style)
		 * ----------------------------------------------------- */
		// Default is 'boxed', same as the Customizer setting default.
		$raw_style = get_theme_mod( $prefix . '_style', 'boxed' );
		$style     = is_string( $raw_style ) ? sanitize_key( $raw_style ) : 'boxed';

		if ( ! in_array( $style, array( 'boxed', 'unboxed' ), true ) ) {
			$style = 'boxed';
		}

		if ( 'unboxed' === $style ) {
			$tokens .= '--avozova-color-surface:transparent;';
			$tokens .= '--avozova-color-border:transparent;';
			$tokens .= '--avozova-shadow:none;';
		}

		/* -----------------------------------------------------
		 * 3. Widget Background Color (only when not unboxed)
		 * ----------------------------------------------------- */
		if ( 'unboxed' !== $style ) {
			$bg = sanitize_hex_color( (string) avozova_sidebar_css_color_set( $prefix . '_bg_color' ) );

			if ( ! empty( $bg ) ) {
				$tokens .= '--avozova-color-surface:' . $bg . ';';
			}
		}

		/* -----------------------------------------------------
		 * 4. Widget Padding (only when set)
		 * ----------------------------------------------------- */
		if ( avozova_sidebar_mod_is_set( $prefix . '_padding' ) ) {
			$padding = sanitize_text_field( (string) avozova_sidebar_css_padding( $prefix . '_padding', '20px' ) );
			if ( '' !== $padding ) {
				$tokens .= '--avozova-widget-padding:' . $padding . ';';
			}
		}

		/* -----------------------------------------------------
		 * 5. Widget Title Color
		 * ----------------------------------------------------- */
		$title_color = sanitize_hex_color( (string) avozova_sidebar_css_color_set( $prefix . '_title_color' ) );

		if ( ! empty( $title_color ) ) {
			$tokens .= '--avozova-color-heading:' . $title_color . ';';
		}

		if ( '' !== $tokens ) {
			$css .= $sidebar . '{' . $tokens . '}';
		}

		/* -----------------------------------------------------
		 * 6. Text and Link Color (only when set)
		 * ----------------------------------------------------- */
		$text_color = sanitize_hex_color( (string) avozova_sidebar_css_color_set( $prefix . '_text_color' ) );

		if ( ! empty( $text_color ) ) {
			$css .= $widget . '{color:' . $text_color . ' !important;}';
		}

		$link_color = sanitize_hex_color( (string) avozova_sidebar_css_color_set( $prefix . '_link_color' ) );

		if ( ! empty( $link_color ) ) {
			$css .= $widget . ' a:not(:hover){color:' . $link_color . ' !important;}';
		}

		/* -----------------------------------------------------
		 * EXTEND HERE
		 * ----------------------------------------------------- */

		return $css;
	}
}