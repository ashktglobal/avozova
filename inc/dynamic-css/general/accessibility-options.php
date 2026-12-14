<?php
/**
 * File: inc/dynamic-css/general/accessibility-options.php
 *
 * =========================================================
 * Avozova Theme - Accessibility Front-End Output
 * =========================================================
 *
 * Path: inc/dynamic-css/general/accessibility-options.php
 *
 * Reads the Accessibility Customizer settings
 * (inc/customizer/general/accessibility-options.php) and prints:
 *   1. CSS in <head>: focus highlight, reduced motion, link underline,
 *      large touch targets, forced-colors support, skip link, statement link.
 *   2. The Skip to Content link (wp_body_open).
 *   3. The Accessibility Statement link (wp_footer).
 *
 * Nothing is printed when "Site Accessibility" is OFF.
 *
 * The skip link needs an element with the target ID (default "primary")
 * on the main content area, for example <main id="primary" tabindex="-1">.
 *
 * Optional hook for dark sections: add the class "avozova-dark-bg" to a
 * dark wrapper and the highlight uses "Highlight Color on Dark Backgrounds".
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* =========================================================
 * 1. HELPERS
 * ========================================================= */

if ( ! function_exists( 'avozova_accessibility_enabled' ) ) {

	/**
	 * Master switch: is Site Accessibility ON?
	 *
	 * @return bool
	 */
	function avozova_accessibility_enabled() {

		if ( ! function_exists( 'avozova_get_accessibility_option' ) ) {
			return false;
		}

		return (bool) avozova_get_accessibility_option( 'avozova_site_accessibility' );
	}
}

if ( ! function_exists( 'avozova_accessibility_selectors' ) ) {

	/**
	 * Build "a:focus-visible,button:focus-visible,..." from a list of elements.
	 *
	 * @param string[] $elements Element selectors.
	 * @param string   $pseudo   Pseudo class, e.g. ':focus-visible'.
	 * @return string
	 */
	function avozova_accessibility_selectors( $elements, $pseudo ) {

		$selectors = array();

		foreach ( $elements as $element ) {
			$selectors[] = $element . $pseudo;
		}

		return implode( ',', $selectors );
	}
}

if ( ! function_exists( 'avozova_accessibility_statement_link' ) ) {

	/**
	 * Accessibility Statement link HTML, or '' if no published page is chosen.
	 *
	 * @return string
	 */
	function avozova_accessibility_statement_link() {

		$page_id = absint( avozova_get_accessibility_option( 'avozova_statement_page' ) );

		if ( ! $page_id || 'publish' !== get_post_status( $page_id ) ) {
			return '';
		}

		$text = trim( (string) avozova_get_accessibility_option( 'avozova_statement_link_text' ) );

		if ( '' === $text ) {
			$text = __( 'Accessibility Statement', 'avozova' );
		}

		return '<a class="avozova-a11y-statement-link" href="' . esc_url( get_permalink( $page_id ) ) . '">' . esc_html( $text ) . '</a>';
	}
}


/* =========================================================
 * 2. CSS BUILDER
 * ========================================================= */

if ( ! function_exists( 'avozova_get_accessibility_css' ) ) {

	/**
	 * Build the Accessibility CSS. Returns '' when the master switch is OFF.
	 *
	 * @return string
	 */
	function avozova_get_accessibility_css() {

		if ( ! avozova_accessibility_enabled() ) {
			return '';
		}

		/* ---------- Read & sanitize settings ---------- */

		$global_color = sanitize_hex_color( avozova_get_accessibility_option( 'avozova_global_highlight_color' ) );
		$input_color  = sanitize_hex_color( avozova_get_accessibility_option( 'avozova_input_highlight_color' ) );
		$dark_color   = sanitize_hex_color( avozova_get_accessibility_option( 'avozova_highlight_color_dark' ) );
		$skip_bg      = sanitize_hex_color( avozova_get_accessibility_option( 'avozova_skip_link_bg' ) );
		$skip_text    = sanitize_hex_color( avozova_get_accessibility_option( 'avozova_skip_link_text_color' ) );

		$global_color = $global_color ? $global_color : '#0073aa';
		$input_color  = $input_color ? $input_color : '#0073aa';
		$dark_color   = $dark_color ? $dark_color : '#ffffff';
		$skip_bg      = $skip_bg ? $skip_bg : '#000000';
		$skip_text    = $skip_text ? $skip_text : '#ffffff';

		$width  = max( 1, min( 6, absint( avozova_get_accessibility_option( 'avozova_highlight_width' ) ) ) );
		$offset = max( 0, min( 6, absint( avozova_get_accessibility_option( 'avozova_highlight_offset' ) ) ) );

		$line_styles = array(
			'dots' => 'dotted',
			'dash' => 'dashed',
			'icon' => 'solid',
		);

		$global_key = avozova_get_accessibility_option( 'avozova_global_highlight_style' );
		$input_key  = avozova_get_accessibility_option( 'avozova_input_highlight_style' );

		$global_style = isset( $line_styles[ $global_key ] ) ? $line_styles[ $global_key ] : 'dotted';
		$input_style  = isset( $line_styles[ $input_key ] ) ? $line_styles[ $input_key ] : 'solid';

		$keyboard_only = (bool) avozova_get_accessibility_option( 'avozova_focus_visible_only' );
		$pseudo        = $keyboard_only ? ':focus-visible' : ':focus';

		$global_elements = array(
			'a',
			'button',
			'summary',
			'[role="button"]',
			'[tabindex]:not([tabindex="-1"])',
		);

		$input_elements = array(
			'input:not([type="hidden"])',
			'select',
			'textarea',
		);

		$global_selector = avozova_accessibility_selectors( $global_elements, $pseudo );
		$input_selector  = avozova_accessibility_selectors( $input_elements, $pseudo );

		$css = '';


		/* ---------- Variables (colors / size) ---------- */

		$css .= ':root{'
			. '--avozova-a11y-color:' . $global_color . ';'
			. '--avozova-a11y-input-color:' . $input_color . ';'
			. '--avozova-a11y-width:' . $width . 'px;'
			. '--avozova-a11y-offset:' . $offset . 'px;'
			. '}';

		/*
		 * Dark sections: the highlight stays visible on a dark background.
		 * There is intentionally no prefers-color-scheme rule here. The theme
		 * does not switch to a dark design by itself, so a light highlight
		 * on a light page would make the focus ring invisible.
		 */
		$css .= '.avozova-dark-bg{'
			. '--avozova-a11y-color:' . $dark_color . ';'
			. '--avozova-a11y-input-color:' . $dark_color . ';'
			. '}';


		/* ---------- Focus highlight ---------- */

		$css .= $global_selector . '{'
			. 'outline:var(--avozova-a11y-width) ' . $global_style . ' var(--avozova-a11y-color);'
			. 'outline-offset:var(--avozova-a11y-offset);'
			. '}';

		$css .= $input_selector . '{'
			. 'outline:var(--avozova-a11y-width) ' . $input_style . ' var(--avozova-a11y-input-color);'
			. 'outline-offset:var(--avozova-a11y-offset);'
			. '}';

		// Keyboard-only: no outline when the focus came from a mouse click.
		if ( $keyboard_only ) {
			$css .= avozova_accessibility_selectors( $global_elements, ':focus:not(:focus-visible)' ) . '{outline:none;}';
		}


		/* ---------- Reduced motion ---------- */

		if ( avozova_get_accessibility_option( 'avozova_respect_reduced_motion' ) ) {
			$css .= '@media (prefers-reduced-motion:reduce){'
				. '*,*::before,*::after{'
				. 'animation-duration:0.01ms !important;'
				. 'animation-iteration-count:1 !important;'
				. 'transition-duration:0.01ms !important;'
				. 'scroll-behavior:auto !important;'
				. '}}';
		}


		/* ---------- Underline content links ---------- */

		if ( avozova_get_accessibility_option( 'avozova_underline_links' ) ) {
			$css .= '.entry-content a:not(.wp-element-button):not(.button),'
				. '.comment-content a,'
				. '.widget a,'
				. '.avozova-breadcrumb a{'
				. 'text-decoration:underline;'
				. 'text-underline-offset:0.15em;'
				. '}';
		}


		/* ---------- Large touch targets (44 x 44 px) ---------- */

		if ( avozova_get_accessibility_option( 'avozova_large_touch_targets' ) ) {
			$css .= 'button,'
				. 'input[type="button"],'
				. 'input[type="submit"],'
				. 'input[type="reset"],'
				. 'select,'
				. '.button,'
				. '.wp-element-button{'
				. 'min-height:44px;'
				. 'min-width:44px;'
				. '}';

			$css .= 'nav a{'
				. 'display:inline-flex;'
				. 'align-items:center;'
				. 'min-height:44px;'
				. '}';
		}


		/* ---------- Forced colors (Windows High Contrast) ---------- */

		if ( avozova_get_accessibility_option( 'avozova_forced_colors_support' ) ) {
			$css .= '@media (forced-colors:active){'
				. $global_selector . ',' . $input_selector . '{'
				. 'outline-color:Highlight !important;'
				. 'outline-style:solid !important;'
				. '}'
				. '.avozova-skip-link{border:2px solid ButtonText;}'
				. '}';
		}


		/* ---------- Skip link ---------- */

		if ( avozova_get_accessibility_option( 'avozova_skip_link' ) ) {
			$css .= '.avozova-skip-link{'
				. 'position:absolute;'
				. 'left:-9999px;'
				. 'top:0;'
				. 'z-index:100000;'
				. 'padding:0.75rem 1rem;'
				. 'background:' . $skip_bg . ';'
				. 'color:' . $skip_text . ';'
				. 'font-weight:600;'
				. 'text-decoration:underline;'
				. 'border-radius:0 0 4px 0;'
				. '}';

			$css .= '.avozova-skip-link:focus{left:0;}';
			$css .= 'body.admin-bar .avozova-skip-link:focus{top:32px;}';
		}


		/* ---------- Statement link ---------- */

		$css .= '.avozova-a11y-statement{'
			. 'text-align:center;'
			. 'padding:0.75rem 1rem;'
			. 'font-size:0.875rem;'
			. '}';

		return $css;
	}
}


/* =========================================================
 * 3. OUTPUT: CSS IN <head>
 * ========================================================= */

if ( ! function_exists( 'avozova_accessibility_output_css' ) ) {

	/**
	 * Print the Accessibility CSS in <head>.
	 *
	 * @return void
	 */
	function avozova_accessibility_output_css() {

		$css = avozova_get_accessibility_css();

		if ( '' === $css ) {
			return;
		}

		/* Colors, numbers and keywords are sanitized in the builder; tags are stripped as a last safety net. */
		echo '<style id="avozova-accessibility-css-output">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
	}
}

add_action( 'wp_head', 'avozova_accessibility_output_css', 20 );


/* =========================================================
 * 4. OUTPUT: SKIP LINK (right after <body>)
 * ========================================================= */

if ( ! function_exists( 'avozova_accessibility_output_skip_link' ) ) {

	/**
	 * Print the Skip to Content link. header.php calls wp_body_open().
	 *
	 * @return void
	 */
	function avozova_accessibility_output_skip_link() {

		if ( ! avozova_accessibility_enabled() || ! avozova_get_accessibility_option( 'avozova_skip_link' ) ) {
			return;
		}

		$text   = trim( (string) avozova_get_accessibility_option( 'avozova_skip_link_text' ) );
		$target = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) avozova_get_accessibility_option( 'avozova_skip_link_target' ) );

		if ( '' === $text ) {
			$text = __( 'Skip to content', 'avozova' );
		}

		if ( '' === $target ) {
			$target = 'primary';
		}

		echo '<a class="avozova-skip-link" href="#' . esc_attr( $target ) . '">' . esc_html( $text ) . '</a>' . "\n";
	}
}

add_action( 'wp_body_open', 'avozova_accessibility_output_skip_link', 5 );


/* =========================================================
 * 5. OUTPUT: STATEMENT LINK (before </body>)
 * ---------------------------------------------------------
 * Printed through wp_footer, after the site wrapper. To place the
 * link inside your footer builder instead, call
 * avozova_accessibility_statement_link() there and disable this
 * automatic output:
 *   add_filter( 'avozova_accessibility_statement_auto_output', '__return_false' );
 * ========================================================= */

if ( ! function_exists( 'avozova_accessibility_output_statement' ) ) {

	/**
	 * Print the Accessibility Statement link.
	 *
	 * @return void
	 */
	function avozova_accessibility_output_statement() {

		if ( ! avozova_accessibility_enabled() ) {
			return;
		}

		if ( ! apply_filters( 'avozova_accessibility_statement_auto_output', true ) ) {
			return;
		}

		$link = avozova_accessibility_statement_link();

		if ( '' === $link ) {
			return;
		}

		$allowed_html = array(
			'a' => array(
				'class' => array(),
				'href'  => array(),
			),
		);

		echo '<div class="avozova-a11y-statement">' . wp_kses( $link, $allowed_html ) . '</div>' . "\n";
	}
}

add_action( 'wp_footer', 'avozova_accessibility_output_statement', 5 );