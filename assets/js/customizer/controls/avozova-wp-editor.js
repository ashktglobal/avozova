/**
 * File: assets/js/customizer/controls/avozova-wp-editor.js
 */
/**
 * Avozova - WP Editor Control (Customizer)
 *
 * Starts TinyMCE + Quicktags on the textarea of every
 * "avozova_wp_editor" control (header HTML, header HTML 2, footer HTML)
 * when its section opens. The editor is created with wp.editor.initialize(),
 * the same way core's Text widget does it. wp_editor() in PHP does not start
 * TinyMCE inside the Customizer.
 *
 * Loaded by AVOZOVA_WP_Editor_Control::enqueue().
 *
 * @package Avozova
 */

( function( $, api ) {
	'use strict';

	var CONTROL_TYPE = 'avozova_wp_editor';

	function initEditorControl( control ) {

		if ( control.avozovaEditorReady ) {
			return;
		}
		control.avozovaEditorReady = true;

		var controlId = control.id;

		control.deferred.embedded.done( function() {
			var $textarea = control.container.find( 'textarea' ).first();
			var started   = false;

			function startEditor() {
				if ( started ) {
					return;
				}
				started = true;

				wp.editor.initialize( controlId, {
					tinymce: {
						wpautop: true,
						setup: function( editor ) {
							/* NodeChange fires on every cursor move, so it is not used here. */
							editor.on( 'input change keyup', function() {
								editor.save();
								$textarea.trigger( 'change' );
							} );
						}
					},
					quicktags: true,
					mediaButtons: true
				} );
			}

			api.section( control.section(), function( section ) {
				if ( section.expanded() ) {
					startEditor();
				}
				section.expanded.bind( function( isExpanded ) {
					if ( isExpanded ) {
						startEditor();
					}
				} );
			} );

			/* Clean up the editor if the control is removed, to avoid duplicate IDs. */
			control.container.on( 'remove', function() {
				if ( started && window.wp && wp.editor && wp.editor.remove ) {
					wp.editor.remove( controlId );
				}
			} );
		} );
	}

	api.bind( 'ready', function() {

		/* Controls that already exist. */
		api.control.each( function( control ) {
			if ( control.params && CONTROL_TYPE === control.params.type ) {
				initEditorControl( control );
			}
		} );

		/* Controls added later. */
		api.control.bind( 'add', function( control ) {
			if ( control.params && CONTROL_TYPE === control.params.type ) {
				initEditorControl( control );
			}
		} );
	} );

} )( jQuery, wp.customize );