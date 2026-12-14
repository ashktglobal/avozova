<?php
/**
 * File: searchform.php
 *
 * Avozova Theme - Search Form Template
 *
 * Loaded by get_search_form(). Plugins can still change the output
 * through the core 'get_search_form' filter.
 *
 * Custom arguments (passed through get_search_form( $args )):
 *  - avozova_context     'header' prints the compact header input
 *                        (no visible label, no submit button).
 *                        Anything else prints the full form.
 *  - avozova_placeholder Placeholder text.
 *  - aria_label          Core argument: accessible name of the field.
 *
 * Used by:
 *  - inc/customizer/header/elements/search.php (context 'header')
 *  - Search widget, search results page, 404 page (default context)
 *
 * @package Avozova_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$avozova_args = ( isset( $args ) && is_array( $args ) ) ? $args : array();

$avozova_context = isset( $avozova_args['avozova_context'] )
	? $avozova_args['avozova_context']
	: 'default';

$avozova_placeholder = ! empty( $avozova_args['avozova_placeholder'] )
	? $avozova_args['avozova_placeholder']
	: __( 'Search...', 'avozova' );

$avozova_aria_label = ! empty( $avozova_args['aria_label'] )
	? $avozova_args['aria_label']
	: __( 'Search', 'avozova' );

if ( 'header' === $avozova_context ) :
	?>
	<form
		role="search"
		method="get"
		class="avozova-search-form"
		action="<?php echo esc_url( home_url( '/' ) ); ?>"
	>
		<input
			type="search"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php echo esc_attr( $avozova_placeholder ); ?>"
			aria-label="<?php echo esc_attr( $avozova_aria_label ); ?>"
			autocomplete="off"
		>
	</form>
	<?php
else :
	$avozova_input_id = wp_unique_id( 'avozova-search-field-' );
	?>
	<form
		role="search"
		method="get"
		class="search-form avozova-search-form-default"
		action="<?php echo esc_url( home_url( '/' ) ); ?>"
	>
		<label class="screen-reader-text" for="<?php echo esc_attr( $avozova_input_id ); ?>">
			<?php echo esc_html( $avozova_aria_label ); ?>
		</label>
		<input
			type="search"
			id="<?php echo esc_attr( $avozova_input_id ); ?>"
			class="search-field"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php echo esc_attr( $avozova_placeholder ); ?>"
		>
		<button type="submit" class="search-submit">
			<?php echo esc_html_x( 'Search', 'submit button', 'avozova' ); ?>
		</button>
	</form>
	<?php
endif;