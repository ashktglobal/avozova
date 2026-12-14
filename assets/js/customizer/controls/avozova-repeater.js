/**
 * File: assets/js/customizer/controls/avozova-repeater.js
 */
/**
 * Avozova Theme - Repeater Control (Customizer script)
 *
 * Behaviour of Avozova_Repeater_Control (inc/customizer/controls/avozova-repeater.php):
 * add / remove / sort rows, toggle visibility, pick a library icon or paste
 * a custom SVG, and write all rows as one JSON string into the setting.
 *
 * Data from PHP (wp_localize_script, global "avozovaRepeater"):
 *   icons           { name: { svg, label, terms } }
 *   genericIcon     SVG shown when a row has no valid icon
 *   customIconLabel Row title for a custom icon
 *
 * New rows are copied from the <script type="text/html"> template that PHP
 * prints inside every control, so the markup exists in one place only.
 *
 * @package Avozova
 */

( function( api, $ ) {
	'use strict';

	var data        = window.avozovaRepeater || {};
	var icons       = data.icons || {};
	var genericIcon = data.genericIcon || '';
	var customLabel = data.customIconLabel || '';
	var SAVE_DELAY  = 400;
	var rowCounter  = 0;


	/* ---------------------------------------------------------
	 * Helpers
	 * --------------------------------------------------------- */

	// Escape text before it is put into an HTML string.
	function escapeHtml( value ) {
		var map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

		return String( value ).replace( /[&<>"']/g, function( character ) {
			return map[ character ];
		} );
	}

	// Library icon by exact name, or null.
	function getLibraryIcon( name ) {
		return Object.prototype.hasOwnProperty.call( icons, name ) ? icons[ name ] : null;
	}

	// Preview-only cleaning of a pasted SVG inside the Customizer.
	// The real protection is avozova_kses_svg() on the server.
	function cleanSvg( code ) {
		var doc;
		var svg;
		var nodes;

		if ( ! code || -1 === code.toLowerCase().indexOf( '<svg' ) ) {
			return '';
		}

		try {
			doc = new DOMParser().parseFromString( code, 'image/svg+xml' );
		} catch ( error ) {
			return '';
		}

		if ( doc.getElementsByTagName( 'parsererror' ).length ) {
			return '';
		}

		svg = doc.documentElement;

		if ( ! svg || 'svg' !== svg.nodeName.toLowerCase() ) {
			return '';
		}

		$( svg ).find( 'script, foreignObject, use, style, iframe, object, embed' ).remove();

		nodes = [ svg ].concat( Array.prototype.slice.call( svg.querySelectorAll( '*' ) ) );

		nodes.forEach( function( element ) {
			Array.prototype.slice.call( element.attributes ).forEach( function( attribute ) {
				var name  = attribute.name.toLowerCase();
				var value = ( attribute.value || '' ).toLowerCase();

				if ( 0 === name.indexOf( 'on' ) || 'href' === name || 'xlink:href' === name || -1 !== value.indexOf( 'javascript:' ) ) {
					element.removeAttribute( attribute.name );
				}
			} );
		} );

		return new XMLSerializer().serializeToString( svg );
	}

	// Icon type and value of a row (kept in two hidden inputs).
	function getRowIcon( $item ) {
		return {
			type: 'custom' === $item.find( '.avozova-icon-type-hidden' ).val() ? 'custom' : 'library',
			value: $item.find( '.avozova-icon-hidden-val' ).val() || ''
		};
	}

	// Refresh the row header icon and title from the current row state.
	function refreshRowHeader( $item ) {
		var icon        = getRowIcon( $item );
		var isCustom    = 'custom' === icon.type;
		var library     = isCustom ? null : getLibraryIcon( icon.value );
		var svg         = isCustom ? cleanSvg( icon.value ) : ( library ? library.svg : '' );
		var defaultName = isCustom ? customLabel : ( library ? library.label : icon.value );
		var label       = $.trim( $item.find( '.avozova-repeater-field[data-field="label"]' ).val() || '' );

		$item.find( '.avozova-network-icon' ).html( svg || genericIcon );
		$item.find( '.avozova-drawer-title' ).text( label || defaultName );
	}

	// Copy the textarea into the hidden value of a custom icon.
	function applyCustomSvg( $textarea ) {
		var $wrapper = $textarea.closest( '.avozova-icon-picker-wrapper' );

		$wrapper.find( '.avozova-icon-type-hidden' ).val( 'custom' );
		$wrapper.find( '.avozova-icon-hidden-val' ).val( $textarea.val() );
		refreshRowHeader( $textarea.closest( '.avozova-repeater-item' ) );
	}


	/* ---------------------------------------------------------
	 * Icon modal
	 * --------------------------------------------------------- */

	// The grid of a row is built the first time its modal opens.
	function fillGrid( $grid ) {
		var html = '';

		if ( $grid.data( 'filled' ) ) {
			return;
		}

		$.each( icons, function( name, icon ) {
			html += '<button type="button" class="avozova-modal-icon-btn"' +
				' data-icon="' + escapeHtml( name ) + '"' +
				' data-terms="' + escapeHtml( icon.terms.toLowerCase() ) + '"' +
				' title="' + escapeHtml( icon.label ) + '"' +
				' aria-label="' + escapeHtml( icon.label ) + '">' + icon.svg + '</button>';
		} );

		$grid.html( html ).data( 'filled', true );
	}

	function openModal( $wrapper ) {
		var $modal   = $wrapper.find( '.avozova-icon-modal' );
		var $search  = $modal.find( '.avozova-icon-search-input' );
		var $grid    = $modal.find( '.avozova-icon-modal-grid' );
		var isLibrary = 'library' === $wrapper.find( '.avozova-icon-type-hidden' ).val();
		var current   = isLibrary ? $wrapper.find( '.avozova-icon-hidden-val' ).val() : '';

		fillGrid( $grid );

		// Highlight the current icon and reset the search.
		$grid.find( '.avozova-modal-icon-btn' ).show().removeClass( 'active' ).filter( function() {
			return $( this ).attr( 'data-icon' ) === current;
		} ).addClass( 'active' );

		$search.val( '' );
		$modal.show();
		$search.trigger( 'focus' );
	}

	function closeModal( $wrapper, restoreFocus ) {
		$wrapper.find( '.avozova-icon-modal' ).hide();

		if ( restoreFocus ) {
			$wrapper.find( '.avozova-icon-preview-box' ).trigger( 'focus' );
		}
	}


	/* ---------------------------------------------------------
	 * Control
	 * --------------------------------------------------------- */

	api.controlConstructor.avozova_repeater = api.Control.extend( {

		writeTimer: null,

		ready: function() {
			var control  = this;
			var $control = control.container;
			var $list    = $control.find( '.avozova-repeater-list' );

			// Sortable list.
			$list.sortable( {
				items: '> .avozova-repeater-item',
				axis: 'y',
				cursor: 'move',
				tolerance: 'pointer',
				forceHelperSize: true,
				forcePlaceholderSize: true,
				opacity: 0.8,
				cancel: 'input, select, button, textarea, .avozova-drawer-content, .avozova-drawer-visibility, .avozova-drawer-icon, .avozova-drawer-close, .avozova-repeater-remove',
				update: function() {
					control.writeValue();
				}
			} );

			// Eye button: show / hide the icon on the site.
			$control.on( 'click', '.avozova-repeater-visibility', function( event ) {
				var $button     = $( this );
				var makeVisible = $button.hasClass( 'inactive' );

				event.preventDefault();
				event.stopPropagation();

				$button.toggleClass( 'inactive', ! makeVisible ).attr( 'aria-pressed', makeVisible ? 'true' : 'false' );
				$button.closest( '.avozova-repeater-item' ).find( '.avozova-item-visibility' ).val( makeVisible ? '1' : '0' );
				control.writeValue();
			} );

			// Add Item: copy the template printed by PHP.
			$control.on( 'click', '.avozova-repeater-add', function( event ) {
				var template = $control.find( '.avozova-repeater-template' ).html();

				event.preventDefault();
				event.stopPropagation();

				if ( ! template ) {
					return;
				}

				rowCounter += 1;
				$list.append( template.replace( /__UID__/g, 'new-' + rowCounter ) ).sortable( 'refresh' );
				control.writeValue();
			} );

			// Remove Item.
			$control.on( 'click', '.avozova-repeater-remove', function( event ) {
				event.preventDefault();
				event.stopPropagation();

				$( this ).closest( '.avozova-repeater-item' ).remove();
				control.writeValue();
			} );

			// Fields: typing is debounced, blur / Enter / checkbox saves at once.
			$control.on( 'input', '.avozova-repeater-field', function() {
				var $field = $( this );

				if ( 'label' === $field.attr( 'data-field' ) ) {
					refreshRowHeader( $field.closest( '.avozova-repeater-item' ) );
				}

				control.writeValueDebounced();
			} );

			$control.on( 'change', '.avozova-repeater-field', function() {
				control.writeValue();
			} );

			// Icon source: Icon Library / Custom.
			$control.on( 'change', '.avozova-toggle-radio', function() {
				var $radio    = $( this );
				var $wrapper  = $radio.closest( '.avozova-icon-picker-wrapper' );
				var isLibrary = 'library' === $radio.attr( 'data-source' );

				$wrapper.find( '.avozova-icon-library-section' ).toggle( isLibrary );
				$wrapper.find( '.avozova-icon-custom-section' ).toggle( ! isLibrary );
				$wrapper.find( '.avozova-icon-type-hidden' ).val( isLibrary ? 'library' : 'custom' );

				if ( isLibrary ) {
					$wrapper.find( '.avozova-icon-hidden-val' ).val( $wrapper.attr( 'data-library-icon' ) );
				} else {
					closeModal( $wrapper, false );
					$wrapper.find( '.avozova-icon-hidden-val' ).val( $wrapper.find( '.avozova-custom-svg-input' ).val() );
				}

				refreshRowHeader( $radio.closest( '.avozova-repeater-item' ) );
				control.writeValue();
			} );

			// Modal: open / close.
			$control.on( 'click', '.avozova-icon-preview-box', function( event ) {
				var $wrapper = $( this ).closest( '.avozova-icon-picker-wrapper' );

				event.preventDefault();

				if ( $wrapper.find( '.avozova-icon-modal' ).is( ':visible' ) ) {
					closeModal( $wrapper, false );
				} else {
					openModal( $wrapper );
				}
			} );

			$control.on( 'click', '.avozova-icon-modal-close', function() {
				closeModal( $( this ).closest( '.avozova-icon-picker-wrapper' ), true );
			} );

			// Keyboard: Enter / Space on the preview box and the close button.
			$control.on( 'keydown', '.avozova-icon-preview-box, .avozova-icon-modal-close', function( event ) {
				if ( 'Enter' === event.key || ' ' === event.key ) {
					event.preventDefault();
					$( this ).trigger( 'click' );
				}
			} );

			// Escape closes the modal (and must not close the Customizer section).
			$control.on( 'keydown', '.avozova-icon-modal', function( event ) {
				if ( 'Escape' === event.key ) {
					event.stopPropagation();
					closeModal( $( this ).closest( '.avozova-icon-picker-wrapper' ), true );
				}
			} );

			// A click outside an open modal closes it.
			$( document ).on( 'mousedown', function( event ) {
				if ( $( event.target ).closest( '.avozova-icon-modal, .avozova-icon-preview-box' ).length ) {
					return;
				}

				$control.find( '.avozova-icon-modal:visible' ).hide();
			} );

			// Pick an icon from the grid.
			$control.on( 'click', '.avozova-modal-icon-btn', function( event ) {
				var $button  = $( this );
				var $wrapper = $button.closest( '.avozova-icon-picker-wrapper' );
				var name     = $button.attr( 'data-icon' );
				var library  = getLibraryIcon( name );

				event.preventDefault();

				if ( ! library ) {
					return;
				}

				$wrapper.attr( 'data-library-icon', name );
				$wrapper.find( '.avozova-icon-type-hidden' ).val( 'library' );
				$wrapper.find( '.avozova-icon-hidden-val' ).val( name );
				$wrapper.find( '.avozova-preview-render' ).html( library.svg );
				closeModal( $wrapper, true );

				refreshRowHeader( $button.closest( '.avozova-repeater-item' ) );
				control.writeValue();
			} );

			// Live search: name, label and extra search words.
			$control.on( 'input', '.avozova-icon-search-input', function() {
				var term = $.trim( $( this ).val().toLowerCase() );

				$( this ).closest( '.avozova-icon-modal' ).find( '.avozova-modal-icon-btn' ).each( function() {
					$( this ).toggle( '' === term || -1 !== $( this ).attr( 'data-terms' ).indexOf( term ) );
				} );
			} );

			// Custom SVG textarea.
			$control.on( 'input', '.avozova-custom-svg-input', function() {
				applyCustomSvg( $( this ) );
				control.writeValueDebounced();
			} );

			$control.on( 'change', '.avozova-custom-svg-input', function() {
				applyCustomSvg( $( this ) );
				control.writeValue();
			} );
		},

		// Write all rows as one JSON string into the setting.
		writeValue: function() {
			var items = [];

			window.clearTimeout( this.writeTimer );

			this.container.find( '.avozova-repeater-item' ).each( function() {
				var $item = $( this );
				var icon  = getRowIcon( $item );

				items.push( {
					icon_type: icon.type,
					icon_value: icon.value,
					label: $item.find( '.avozova-repeater-field[data-field="label"]' ).val() || '',
					url: $item.find( '.avozova-repeater-field[data-field="url"]' ).val() || '',
					new_tab: !! $item.find( '.avozova-repeater-field[data-field="new_tab"]' ).prop( 'checked' ),
					nofollow: !! $item.find( '.avozova-repeater-field[data-field="nofollow"]' ).prop( 'checked' ),
					visibility: '1' === $item.find( '.avozova-item-visibility' ).val()
				} );
			} );

			this.container.find( '.avozova-repeater-hidden-val' ).val( JSON.stringify( items ) ).trigger( 'change' );
		},

		// Same as writeValue(), but waits while the user is still typing.
		writeValueDebounced: function() {
			var control = this;

			window.clearTimeout( this.writeTimer );

			this.writeTimer = window.setTimeout( function() {
				control.writeValue();
			}, SAVE_DELAY );
		}
	} );

}( wp.customize, jQuery ) );