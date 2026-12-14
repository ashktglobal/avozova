/**
 * File: assets/js/customizer/customizer-builder.js
 */
/**
 * Avozova Theme - Customizer Builder
 *
 * Drives the Header, Footer and Off-Canvas builder panels inside the
 * Customizer (add / remove / drag, panel placement, section state).
 *
 * Strings are translated through wp.i18n (text domain "avozova").
 * Debug messages are printed only when window.avozovaBuilderConfig.debug is true.
 *
 * @package Avozova
 * @license GPL-2.0-or-later
 */
( function ( $, wp ) {
	'use strict';

	if ( ! wp || ! wp.customize ) {
		return;
	}

	var api = wp.customize;

	/* ---------------------------------------------------------
	 * i18n helpers. Fall back to plain English if wp.i18n is missing.
	 * --------------------------------------------------------- */
	var i18n = wp.i18n || {};
	var __ = i18n.__ || function ( text ) {
		return text;
	};
	var sprintf = i18n.sprintf || function ( format ) {
		var args = Array.prototype.slice.call( arguments, 1 );
		return String( format ).replace( /%[ds]/g, function () {
			return args.shift();
		} );
	};

	/* ---------------------------------------------------------
	 * Config (printed from PHP) and debug logging.
	 * --------------------------------------------------------- */
	var config = window.avozovaBuilderConfig || {};
	var DEBUG = !! config.debug;

	function logError( label, err ) {
		if ( DEBUG && window.console && console.error ) {
			console.error( 'Avozova ' + label + ':', err );
		}
	}

	function logNotice( message ) {
		if ( DEBUG && window.console && console.log ) {
			console.log( 'Avozova: ' + message );
		}
	}

	/* ---------------------------------------------------------
	 * Constants
	 * --------------------------------------------------------- */

	// Minimum gap between a popover and the screen edge (px).
	var POPOVER_EDGE_MARGIN = 8;

	// Gap between a popover and its parent (px). Must match the CSS
	// `bottom: calc(100% + 12px)` of .avozova-global-element-popover.
	var POPOVER_GAP = 12;

	var OFF_CANVAS_SECTION = 'avozova_header_off_canvas';

	var BUILDER_TYPES = [ 'header', 'footer', 'off_canvas' ];

	var BUILDER_CONTROLS = [
		'avozova_header_builder_data',
		'avozova_footer_builder_data',
		'avozova_off_canvas_builder_data'
	];

	// Which section was open when a gear was clicked (used by the Back button).
	var sectionParents = {};

	// True for a moment after a drag in the Off-Canvas elements list.
	var sidebarJustDragged = false;

	function panelIdFor( type ) {
		return 'avozova-' + type.replace( /_/g, '-' ) + '-builder-panel';
	}

	function panelLabelFor( type ) {
		if ( 'footer' === type ) {
			return __( 'Footer Builder', 'avozova' );
		}

		if ( 'off_canvas' === type ) {
			return __( 'Off Canvas Builder', 'avozova' );
		}

		return __( 'Header Builder', 'avozova' );
	}

	/* ---------------------------------------------------------
	 * A drag in the Off-Canvas list is followed by a click event.
	 * Stop that click (capture phase) so it does not open a section.
	 * --------------------------------------------------------- */
	document.addEventListener( 'click', function ( e ) {
		if (
			sidebarJustDragged &&
			e.target.closest &&
			e.target.closest( '.avozova-sidebar-elements-list[data-builder="off_canvas"]' )
		) {
			e.stopPropagation();
			e.preventDefault();
		}
	}, true );

	/* ---------------------------------------------------------
	 * Back target: where to go when a sub-section is closed.
	 *
	 * 1. The section the gear was clicked from.
	 * 2. The main header / footer section.
	 * 3. null (close the section and return to the root).
	 *
	 * The Off-Canvas section opened directly from the root menu has no
	 * remembered parent, so it returns to the root (not to the header).
	 * --------------------------------------------------------- */
	function getBackTarget( secId ) {
		var remembered = sectionParents[ secId ];

		if ( remembered && api.section( remembered ) ) {
			return remembered;
		}

		if ( OFF_CANVAS_SECTION === secId ) {
			return null;
		}

		var candidates = [];

		if ( 0 === secId.indexOf( 'avozova_header_' ) ) {
			candidates = [ 'avozova_header_builder', 'avozova_header' ];
		} else if ( 0 === secId.indexOf( 'avozova_footer_' ) ) {
			candidates = [ 'avozova_footer_builder', 'avozova_footer' ];
		}

		for ( var i = 0; i < candidates.length; i++ ) {
			if ( api.section( candidates[ i ] ) ) {
				return candidates[ i ];
			}
		}

		return null;
	}

	/* ---------------------------------------------------------
	 * POPOVER: hide elements that are already inside the builder.
	 * An element removed from the builder shows up in the popover again.
	 * --------------------------------------------------------- */
	function syncPopoverElements( $builder ) {
		try {
			var used = {};

			$builder.find( '.avozova-builder-item' ).each( function () {
				var id = $( this ).attr( 'data-element' );

				if ( id ) {
					used[ id ] = true;
				}
			} );

			$builder.find( '.avozova-popover-item' ).each( function () {
				var $item = $( this );
				var isUsed = !! used[ $item.attr( 'data-element' ) ];

				$item.toggleClass( 'avozova-popover-item-used', isUsed );
				$item.css( 'display', isUsed ? 'none' : '' );
			} );
		} catch ( err ) {
			logError( 'Popover sync', err );
		}
	}

	/* ---------------------------------------------------------
	 * SIDEBAR SYNC
	 *
	 * The Elements list (left sidebar) shows only the elements that are
	 * inside the matching builder. Others get the class
	 * "avozova-sidebar-element-inactive" and an inline display:none.
	 *
	 * Fixed elements (data-fixed="1", e.g. Off-Canvas) are always shown.
	 *
	 * Off-Canvas: the list items also follow the builder order.
	 * --------------------------------------------------------- */
	function syncSidebarElements( $builder ) {
		try {
			var type = $builder.attr( 'data-builder' );

			if ( ! type ) {
				return;
			}

			syncPopoverElements( $builder );

			var used = {};
			var usedOrder = [];

			$builder.find( '.avozova-builder-item' ).each( function () {
				var id = $( this ).attr( 'data-element' );

				if ( id ) {
					used[ id ] = true;
					usedOrder.push( id );
				}
			} );

			var $lists = $( '.avozova-sidebar-elements-list[data-builder="' + type + '"]' );

			// Older header control: its list has no data-builder attribute.
			if ( ! $lists.length && 'header' === type ) {
				$lists = $( '.avozova-sidebar-elements-list' ).not( '[data-builder]' );
			}

			$lists.find( '.avozova-sidebar-element-item' ).each( function () {
				var $item = $( this );

				if ( '1' === $item.attr( 'data-fixed' ) ) {
					$item.removeClass( 'avozova-sidebar-element-inactive' );
					$item.css( 'display', '' );
					return;
				}

				var isInactive = ! used[ $item.attr( 'data-element' ) ];

				$item.toggleClass( 'avozova-sidebar-element-inactive', isInactive );
				$item.css( 'display', isInactive ? 'none' : '' );
			} );

			if ( 'off_canvas' === type ) {
				$lists.each( function () {
					var $list = $( this );

					usedOrder.forEach( function ( id ) {
						var $li = $list.children( '.avozova-sidebar-element-item' ).filter( function () {
							return $( this ).attr( 'data-element' ) === id;
						} );

						if ( $li.length ) {
							$list.append( $li );
						}
					} );
				} );
			}
		} catch ( err ) {
			logError( 'Sidebar sync', err );
		}
	}

	function syncAllSidebars() {
		try {
			$( '.avozova-builder' ).each( function () {
				syncSidebarElements( $( this ) );
			} );
		} catch ( err ) {
			logError( 'Sidebar sync', err );
		}
	}

	/* ---------------------------------------------------------
	 * POPOVER HELPERS
	 *
	 * The popover opens with the ".is-open" class AND inline styles, so it
	 * works with both the current and older CSS.
	 * --------------------------------------------------------- */

	// Close every popover. With restoreFocus the "+" button that opened it
	// gets the focus back.
	function closeAllPopovers( restoreFocus ) {
		var $openButton = $( '.avozova-add-element[aria-expanded="true"]' ).first();

		$( '.avozova-global-element-popover' )
			.removeClass( 'is-open is-below' )
			.css( { display: 'none', visibility: 'hidden' } );

		$( '.avozova-builder-column' ).removeClass( 'avozova-column-active' );
		$( '.avozova-add-element' ).attr( 'aria-expanded', 'false' );

		if ( restoreFocus && $openButton.length ) {
			$openButton.trigger( 'focus' );
		}
	}

	// Place an open popover: above its parent when there is room, otherwise
	// below; shift sideways when it would leave the screen.
	// Call this only AFTER the popover is visible (offsetParent is null otherwise).
	function positionPopover( $popover ) {
		try {
			var popover = $popover[ 0 ];
			var offsetParent = popover ? popover.offsetParent : null;

			if ( ! offsetParent ) {
				return;
			}

			$popover.removeClass( 'is-below' );
			popover.style.setProperty( '--avozova-popover-shift-x', '0px' );

			var parentRect = offsetParent.getBoundingClientRect();
			var width = $popover.outerWidth();
			var height = $popover.outerHeight();
			var viewportWidth = document.documentElement.clientWidth;
			var viewportHeight = document.documentElement.clientHeight;

			var fitsAbove = ( parentRect.top - POPOVER_GAP - height ) >= POPOVER_EDGE_MARGIN;
			var fitsBelow = ( parentRect.bottom + POPOVER_GAP + height ) <= ( viewportHeight - POPOVER_EDGE_MARGIN );

			if ( ! fitsAbove && fitsBelow ) {
				$popover.addClass( 'is-below' );
			}

			var centerX = parentRect.left + ( parentRect.width / 2 );
			var leftEdge = centerX - ( width / 2 );
			var rightEdge = leftEdge + width;
			var shiftX = 0;

			if ( leftEdge < POPOVER_EDGE_MARGIN ) {
				shiftX = POPOVER_EDGE_MARGIN - leftEdge;
			} else if ( rightEdge > viewportWidth - POPOVER_EDGE_MARGIN ) {
				shiftX = ( viewportWidth - POPOVER_EDGE_MARGIN ) - rightEdge;
			}

			popover.style.setProperty( '--avozova-popover-shift-x', shiftX + 'px' );
		} catch ( err ) {
			logError( 'Popover position', err );
		}
	}

	// Vertical mouse wheel scrolls the popover chips sideways.
	// A native listener with passive:false is needed for preventDefault().
	function bindPopoverWheelScroll() {
		try {
			var bodies = document.querySelectorAll( '.avozova-popover-body, .avozova-popover-body-slider' );

			Array.prototype.forEach.call( bodies, function ( body ) {
				if ( '1' === body.getAttribute( 'data-avozova-wheel-bound' ) ) {
					return;
				}

				body.setAttribute( 'data-avozova-wheel-bound', '1' );

				body.addEventListener( 'wheel', function ( e ) {
					var canScrollSideways = body.scrollWidth > body.clientWidth;
					var isVerticalWheel = Math.abs( e.deltaY ) > Math.abs( e.deltaX );

					if ( ! canScrollSideways || ! isVerticalWheel ) {
						return;
					}

					body.scrollLeft += e.deltaY;
					e.preventDefault();
				}, { passive: false } );
			} );
		} catch ( err ) {
			logError( 'Popover wheel', err );
		}
	}

	/* =========================================================
	 * EVERYTHING BELOW NEEDS THE CUSTOMIZER TO BE READY
	 * ========================================================= */
	api.bind( 'ready', function () {

		/* -----------------------------------------------------
		 * Alert dialog (accessible, text only)
		 * ----------------------------------------------------- */
		var alertReturnFocus = null;

		function showCustomAlert( message ) {
			var $alert = $( '#avozova-custom-alert' );

			if ( ! $alert.length ) {
				$alert = $( '<div></div>', {
					id: 'avozova-custom-alert',
					'class': 'avozova-modal-overlay',
					role: 'alertdialog',
					'aria-modal': 'true',
					'aria-labelledby': 'avozova-custom-alert-message'
				} ).append(
					$( '<div class="avozova-custom-modal"></div>' ).append(
						$( '<div class="avozova-modal-icon" aria-hidden="true"></div>' ).text( '\u26A0\uFE0F' ),
						$( '<p class="avozova-modal-message" id="avozova-custom-alert-message"></p>' ),
						$( '<button type="button" id="avozova-close-modal"></button>' ).text( __( 'OK', 'avozova' ) )
					)
				);

				$( 'body' ).append( $alert );
			}

			$alert.find( '.avozova-modal-message' ).text( message );

			alertReturnFocus = document.activeElement;

			$alert.css( 'display', 'flex' ).hide().fadeIn( 200, function () {
				$( '#avozova-close-modal' ).trigger( 'focus' );
			} );
		}

		function hideCustomAlert() {
			$( '#avozova-custom-alert' ).fadeOut( 150, function () {
				if ( alertReturnFocus && alertReturnFocus.focus ) {
					alertReturnFocus.focus();
				}

				alertReturnFocus = null;
			} );
		}

		$( document ).on( 'click', '#avozova-close-modal', function ( e ) {
			e.preventDefault();
			hideCustomAlert();
		} );

		/* -----------------------------------------------------
		 * Column limits. A column can carry data-max (Off-Canvas uses
		 * the number of available elements); the default is 4.
		 * ----------------------------------------------------- */
		function columnLimit( $col ) {
			var max = parseInt( $col.attr( 'data-max' ), 10 );

			return max > 0 ? max : 4;
		}

		function limitMessage( $col ) {
			return sprintf(
				/* translators: %d: maximum number of elements in one column. */
				__( 'Maximum %d elements allowed per column!', 'avozova' ),
				columnLimit( $col )
			);
		}

		// "+" button state and the "column is full" look.
		function checkAndUpdatePlusButtons( $scope ) {
			var $columns = $scope ? $scope.find( '.avozova-builder-column' ) : $( '.avozova-builder-column' );

			$columns.each( function () {
				var $col = $( this );
				var limit = columnLimit( $col );
				var count = $col.find( '.avozova-builder-item' ).length;
				var $plus = $col.find( '.avozova-add-element' );

				if ( count >= limit ) {
					$col.addClass( 'avozova-column-full' );
					$plus
						.addClass( 'avozova-disabled' )
						.attr( 'aria-disabled', 'true' )
						.attr(
							'title',
							sprintf(
								/* translators: %d: maximum number of elements in one column. */
								__( 'Column limit reached (Max %d)', 'avozova' ),
								limit
							)
						);
				} else {
					$col.removeClass( 'avozova-column-full' );
					$plus
						.removeClass( 'avozova-disabled' )
						.removeAttr( 'aria-disabled' )
						.attr( 'title', __( 'Add Element', 'avozova' ) );
				}
			} );
		}

		/* -----------------------------------------------------
		 * Off-Canvas: drag the Elements list to reorder.
		 *
		 * The builder order is the real order; the list is a second view of
		 * it. After a drag the builder chips are re-ordered and the data is
		 * saved through updateBuilderData().
		 * ----------------------------------------------------- */
		function initSidebarSortable() {
			try {
				if ( ! $.fn.sortable ) {
					return;
				}

				$( '.avozova-sidebar-elements-list[data-builder="off_canvas"]' ).each( function () {
					var $list = $( this );

					if ( $list.data( 'avozovaSidebarSortable' ) ) {
						return;
					}

					$list.data( 'avozovaSidebarSortable', true );
					$list.children( '.avozova-sidebar-element-item' ).css( 'cursor', 'grab' );

					$list.sortable( {
						// Only visible rows (elements inside the builder) can be dragged.
						items: '> .avozova-sidebar-element-item:not(.avozova-sidebar-element-inactive)',
						axis: 'y',

						// Start dragging only after 5px, so a plain click still opens the section.
						distance: 5,
						tolerance: 'pointer',
						forcePlaceholderSize: true,
						placeholder: {
							element: function () {
								return $( '<li class="avozova-sidebar-element-placeholder" style="border:1px dashed currentColor;opacity:.4;list-style:none;"></li>' )[ 0 ];
							},
							update: function () {}
						},
						start: function () {
							sidebarJustDragged = true;
						},
						stop: function () {
							// The click that follows a drag is blocked by the capture listener above.
							setTimeout( function () {
								sidebarJustDragged = false;
							}, 150 );
						},
						update: function () {
							var $builder = $( '.avozova-builder[data-builder="off_canvas"]' );
							var $container = $builder.find( '.avozova-builder-items' ).first();

							if ( ! $container.length ) {
								return;
							}

							$list.children( '.avozova-sidebar-element-item:not(.avozova-sidebar-element-inactive)' ).each( function () {
								var id = $( this ).attr( 'data-element' );
								var $chip = $container.children( '.avozova-builder-item' ).filter( function () {
									return $( this ).attr( 'data-element' ) === id;
								} );

								if ( $chip.length ) {
									$container.append( $chip );
								}
							} );

							updateBuilderData( $builder );
						}
					} );
				} );
			} catch ( err ) {
				logError( 'Sidebar sortable', err );
			}
		}

		/* -----------------------------------------------------
		 * Builders: move each one into its floating panel and prepare it.
		 * Panel ids: avozova-header-builder-panel, avozova-footer-builder-panel,
		 * avozova-off-canvas-builder-panel.
		 * ----------------------------------------------------- */
		function initBuilders() {
			BUILDER_TYPES.forEach( function ( type ) {
				var panelId = panelIdFor( type );
				var $builder = $( '.avozova-builder[data-builder="' + type + '"]' );

				if ( ! $builder.length ) {
					return;
				}

				if ( ! $( '#' + panelId ).length ) {
					$( 'body' ).append(
						$( '<div></div>', {
							id: panelId,
							'class': 'avozova-builder-floating-panel',
							role: 'region',
							'aria-label': panelLabelFor( type )
						} )
					);
				}

				if ( ! $( '#' + panelId ).has( $builder ).length ) {
					$builder.appendTo( '#' + panelId );
				}

				if ( 'off_canvas' === type ) {
					syncSidebarElements( $builder );
					initSidebarSortable();
				}
			} );

			// Keyboard access and popover semantics for everything that exists now.
			$( '.avozova-builder-item' ).not( '[tabindex]' ).attr( 'tabindex', '0' );

			$( '.avozova-add-element' ).each( function () {
				var $btn = $( this );

				if ( ! $btn.attr( 'aria-haspopup' ) ) {
					$btn.attr( { 'aria-haspopup': 'true', 'aria-expanded': 'false' } );
				}
			} );

			// The builders are now inside their panels: enable drag & drop in their columns.
			initSortable();
		}

		/* -----------------------------------------------------
		 * Start. Instead of guessing a delay, wait until each builder
		 * control has really been rendered.
		 * ----------------------------------------------------- */
		initBuilders();
		bindPopoverWheelScroll();
		syncAllSidebars();

		BUILDER_CONTROLS.forEach( function ( controlId ) {
			api.control( controlId, function ( control ) {
				control.deferred.embedded.done( function () {
					initBuilders();
					bindPopoverWheelScroll();
					syncAllSidebars();
					updateHeaderFooterState();
				} );
			} );
		} );

		/* -----------------------------------------------------
		 * PANEL AND SECTION STATE
		 * ----------------------------------------------------- */

		// The section that holds a builder control (so both 'avozova_header'
		// and 'avozova_header_builder' style ids work).
		function mainSectionId( controlId ) {
			var control = api.control ? api.control( controlId ) : null;

			return ( control && 'function' === typeof control.section ) ? control.section() : null;
		}

		function anySectionExpanded( ids ) {
			var found = false;

			ids.forEach( function ( id ) {
				if ( api.section( id ) && api.section( id ).expanded() ) {
					found = true;
				}
			} );

			return found;
		}

		function updateHeaderFooterState() {
			var headerActive = false;
			var footerActive = false;

			if ( api.panel && api.panel( 'avozova_header_panel' ) && api.panel( 'avozova_header_panel' ).expanded() ) {
				headerActive = true;
			} else {
				var headerSections = [
					'avozova_header_builder',
					'avozova_header_above_header',
					'avozova_header_primary_header',
					'avozova_header_below_header',
					'avozova_header_design_section',
					'avozova_header'
				];
				var mainHeader = mainSectionId( 'avozova_header_builder_data' );

				if ( mainHeader && -1 === headerSections.indexOf( mainHeader ) ) {
					headerSections.push( mainHeader );
				}

				headerActive = anySectionExpanded( headerSections );
			}

			if ( api.panel && api.panel( 'avozova_footer_panel' ) && api.panel( 'avozova_footer_panel' ).expanded() ) {
				footerActive = true;
			} else {
				var footerSections = [
					'avozova_footer_builder',
					'avozova_footer_above_footer',
					'avozova_footer_primary_footer',
					'avozova_footer_below_footer',
					'avozova_footer_design_section',
					'avozova_footer'
				];
				var mainFooter = mainSectionId( 'avozova_footer_builder_data' );

				if ( mainFooter && -1 === footerSections.indexOf( mainFooter ) ) {
					footerSections.push( mainFooter );
				}

				footerActive = anySectionExpanded( footerSections );
			}

			// When the Off-Canvas section is open only its own panel is shown.
			var offCanvasActive = !! (
				api.section( OFF_CANVAS_SECTION ) &&
				api.section( OFF_CANVAS_SECTION ).expanded()
			);

			if ( offCanvasActive ) {
				headerActive = false;
				footerActive = false;
			}

			if ( headerActive ) {
				initBuilders();
				$( '#avozova-footer-panel' ).removeClass( 'active' );
				$( '#' + panelIdFor( 'footer' ) ).removeClass( 'active' );
				$( '#' + panelIdFor( 'header' ) ).addClass( 'active' );
				$( 'body' ).addClass( 'avozova-builder-active' );
				checkAndUpdatePlusButtons( $( '#' + panelIdFor( 'header' ) ) );
			} else {
				$( '#' + panelIdFor( 'header' ) ).removeClass( 'active' );
			}

			if ( footerActive ) {
				initBuilders();
				$( '#' + panelIdFor( 'header' ) ).removeClass( 'active' );
				$( '#' + panelIdFor( 'footer' ) ).addClass( 'active' );
				$( 'body' ).addClass( 'avozova-builder-active' );
				checkAndUpdatePlusButtons( $( '#' + panelIdFor( 'footer' ) ) );
			} else {
				$( '#' + panelIdFor( 'footer' ) ).removeClass( 'active' );
			}

			if ( offCanvasActive ) {
				initBuilders();
				$( '#' + panelIdFor( 'header' ) ).removeClass( 'active' );
				$( '#' + panelIdFor( 'footer' ) ).removeClass( 'active' );
				$( '#' + panelIdFor( 'off_canvas' ) ).addClass( 'active' );
				$( 'body' ).addClass( 'avozova-builder-active' );
				checkAndUpdatePlusButtons( $( '#' + panelIdFor( 'off_canvas' ) ) );
			} else {
				$( '#' + panelIdFor( 'off_canvas' ) ).removeClass( 'active' );
			}

			if ( ! headerActive && ! footerActive && ! offCanvasActive ) {
				$( 'body' ).removeClass( 'avozova-builder-active' );
			}
		}

		var watchedSections = [
			'avozova_header_builder',
			'avozova_header_above_header',
			'avozova_header_primary_header',
			'avozova_header_below_header',
			'avozova_header_design_section',
			'avozova_footer_builder',
			'avozova_footer_above_footer',
			'avozova_footer_primary_footer',
			'avozova_footer_below_footer',
			'avozova_footer_design_section',
			'avozova_header',
			'avozova_footer',
			OFF_CANVAS_SECTION
		];

		[ 'avozova_header_builder_data', 'avozova_footer_builder_data' ].forEach( function ( controlId ) {
			var id = mainSectionId( controlId );

			if ( id && -1 === watchedSections.indexOf( id ) ) {
				watchedSections.push( id );
			}
		} );

		watchedSections.forEach( function ( id ) {
			if ( api.section( id ) ) {
				api.section( id ).expanded.bind( function () {
					setTimeout( updateHeaderFooterState, 50 );
				} );
			}
		} );

		if ( api.panel ) {
			[ 'avozova_header_panel', 'avozova_footer_panel' ].forEach( function ( panelId ) {
				if ( api.panel( panelId ) ) {
					api.panel( panelId ).expanded.bind( function () {
						setTimeout( updateHeaderFooterState, 50 );
					} );
				}
			} );
		}

		/* -----------------------------------------------------
		 * Sidebar tab switcher
		 * ----------------------------------------------------- */
		$( document ).on( 'click', '.avozova-tab-btn', function ( e ) {
			e.preventDefault();

			var targetTab = $( this ).data( 'tab' );
			var $control = $( this ).closest( '.customize-control' );

			$( this ).closest( '.avozova-sidebar-tabs' ).find( '.avozova-tab-btn' ).removeClass( 'active' );
			$( this ).addClass( 'active' );

			$control.find( '.avozova-tab-content' ).removeClass( 'active' );
			$control.find( '#avozova-tab-' + targetTab ).addClass( 'active' );
		} );

		/* -----------------------------------------------------
		 * Drag & drop of the chips between the builder columns
		 * ----------------------------------------------------- */
		function initSortable() {
			if ( ! $.fn.sortable ) {
				return;
			}

			// Columns that are already sortable are skipped, so builders that
			// appear later are picked up without double initialisation.
			$( '.avozova-builder-items' ).not( '.ui-sortable' ).sortable( {
				// All columns of all rows are connected: an element can go anywhere.
				connectWith: '.avozova-builder-items',
				placeholder: 'avozova-builder-placeholder',
				items: '.avozova-builder-item',

				// Start only after 5px, so a plain click on a chip opens its section.
				distance: 5,

				// Dropping on an empty column works; position follows the pointer.
				dropOnEmpty: true,
				tolerance: 'pointer',
				forcePlaceholderSize: true,

				// The dragged chip is a clone that lives in <body>: it is never
				// cut by a column's overflow and always stays on top.
				helper: 'clone',
				appendTo: document.body,
				zIndex: 9999999,
				scroll: false,

				// The chip settles gently into place when dropped.
				revert: 120,
				cursor: 'grabbing',

				start: function ( event, ui ) {
					$( 'body' ).addClass( 'avozova-is-dragging' );

					// The original chip stays hidden while its clone is dragged.
					// The CSS uses display with !important, so it must be set the same way.
					if ( ui.item && ui.item[ 0 ] ) {
						ui.item[ 0 ].style.setProperty( 'display', 'none', 'important' );
					}

					if ( ui.helper && ui.helper[ 0 ] ) {
						ui.helper[ 0 ].style.setProperty( 'box-shadow', '0 8px 20px rgba(15, 23, 42, 0.28)', 'important' );
						ui.helper[ 0 ].style.setProperty( 'opacity', '0.96', 'important' );
					}
				},
				stop: function ( event, ui ) {
					$( 'body' ).removeClass( 'avozova-is-dragging' );
					$( '.avozova-builder-column' ).removeClass( 'avozova-column-drop-over' );

					if ( ui.item && ui.item[ 0 ] ) {
						ui.item[ 0 ].style.removeProperty( 'display' );
					}
				},
				over: function () {
					$( this ).closest( '.avozova-builder-column' ).addClass( 'avozova-column-drop-over' );
				},
				out: function () {
					$( this ).closest( '.avozova-builder-column' ).removeClass( 'avozova-column-drop-over' );
				},
				receive: function ( event, ui ) {
					var $column = $( this ).closest( '.avozova-builder-column' );

					if ( $column.find( '.avozova-builder-item' ).length > columnLimit( $column ) ) {
						showCustomAlert( limitMessage( $column ) );
						$( ui.sender ).sortable( 'cancel' );
					}
				},
				update: function ( event, ui ) {
					var $builder = ui.item.closest( '.avozova-builder' );

					updateBuilderData( $builder );
					checkAndUpdatePlusButtons( $builder );
				}
			} ).disableSelection();
		}

		/* -----------------------------------------------------
		 * "+" button and the element popover
		 * ----------------------------------------------------- */
		$( document ).on( 'click', '.avozova-add-element', function ( e ) {
			e.preventDefault();
			e.stopPropagation();

			var $btn = $( this );
			var $builder = $btn.closest( '.avozova-builder' );
			var $column = $btn.closest( '.avozova-builder-column' );

			if ( $btn.hasClass( 'avozova-disabled' ) ) {
				showCustomAlert( limitMessage( $column ) );
				return;
			}

			// Nothing left to add: do not open an empty popover.
			syncPopoverElements( $builder );

			if ( ! $builder.find( '.avozova-popover-item' ).not( '.avozova-popover-item-used' ).length ) {
				showCustomAlert( __( 'All elements are already added!', 'avozova' ) );
				return;
			}

			var $target = $btn.siblings( '.avozova-builder-items' );

			if ( ! $target.length ) {
				$target = $column.find( '.avozova-builder-items' );
			}

			if ( $target.find( '.avozova-builder-item' ).length >= columnLimit( $column ) ) {
				showCustomAlert( limitMessage( $column ) );
				return false;
			}

			$builder.data( 'active-target-container', $target );

			$( '.avozova-builder-column' ).removeClass( 'avozova-column-active' );
			$column.addClass( 'avozova-column-active' );

			var $popover = $builder.find( '.avozova-global-element-popover' );

			// Close the popovers of the other builders.
			$( '.avozova-global-element-popover' ).not( $popover )
				.removeClass( 'is-open is-below' )
				.css( { display: 'none', visibility: 'hidden' } );

			$( '.avozova-add-element' ).attr( 'aria-expanded', 'false' );
			$btn.attr( 'aria-expanded', 'true' );

			$popover
				.addClass( 'is-open' )
				.css( { display: 'block', opacity: '1', visibility: 'visible' } );

			positionPopover( $popover );

			// Keyboard users land on the first choice.
			$popover.find( '.avozova-popover-item:visible' ).first().trigger( 'focus' );
		} );

		$( document ).on( 'click', '.avozova-close-popover', function ( e ) {
			e.preventDefault();
			closeAllPopovers( true );
		} );

		// Build a new chip from the inert <template> printed by the control
		// (so the drag / cross icons come from the same icon source).
		function buildItem( $builder, elementId, label ) {
			var $tpl = $builder.find( '.avozova-builder-item-template' );
			var $item;

			if ( $tpl.length && $tpl[ 0 ].content && $tpl[ 0 ].content.firstElementChild ) {
				$item = $( $tpl[ 0 ].content.firstElementChild.cloneNode( true ) );
			} else {
				$item = $( '<div class="avozova-builder-item"></div>' ).append(
					$( '<span class="avozova-drag" aria-hidden="true"></span>' ).text( '\u2637' ),
					$( '<span class="avozova-element-name"></span>' ),
					$( '<button type="button" class="avozova-remove-element"></button>' )
						.attr( 'aria-label', __( 'Remove Element', 'avozova' ) )
						.text( '\u00D7' )
				);
			}

			$item.attr( { 'data-element': elementId, tabindex: '0' } );
			$item.find( '.avozova-element-name' ).text( label );

			return $item;
		}

		// Insert the chosen element.
		$( document ).on( 'click', '.avozova-popover-item', function ( e ) {
			e.preventDefault();

			var elementId = $( this ).data( 'element' );
			var label = $.trim( $( this ).text() );
			var $builder = $( this ).closest( '.avozova-builder' );
			var $target = $builder.data( 'active-target-container' );

			if ( ! elementId || ! $target || ! $target.length ) {
				return;
			}

			var $column = $target.closest( '.avozova-builder-column' );

			if ( $target.find( '.avozova-builder-item' ).length >= columnLimit( $column ) ) {
				showCustomAlert( limitMessage( $column ) );
				return false;
			}

			// One element can be used only once per builder (any row, any column).
			var alreadyUsed = $builder.find( '.avozova-builder-item' ).filter( function () {
				return $( this ).attr( 'data-element' ) === String( elementId );
			} ).length;

			if ( alreadyUsed ) {
				showCustomAlert( __( 'This element is already added!', 'avozova' ) );
				return false;
			}

			var $newItem = buildItem( $builder, elementId, label );

			$target.append( $newItem );

			closeAllPopovers( false );

			initSortable();
			updateBuilderData( $builder );
			checkAndUpdatePlusButtons( $builder );

			$newItem.trigger( 'focus' );
		} );

		// Click outside the popover closes it.
		$( document ).on( 'click', function ( e ) {
			if ( ! $( e.target ).closest( '.avozova-global-element-popover, .avozova-add-element' ).length ) {
				closeAllPopovers( false );
			}
		} );

		// Escape closes the alert first, then the popover.
		$( document ).on( 'keydown', function ( e ) {
			if ( 'Escape' !== e.key ) {
				return;
			}

			if ( $( '#avozova-custom-alert' ).is( ':visible' ) ) {
				hideCustomAlert();
				return;
			}

			if ( $( '.avozova-global-element-popover.is-open' ).length ) {
				closeAllPopovers( true );
			}
		} );

		// Re-position an open popover after a resize (debounced).
		var resizeTimer = null;

		$( window ).on( 'resize', function () {
			clearTimeout( resizeTimer );

			resizeTimer = setTimeout( function () {
				$( '.avozova-global-element-popover.is-open' ).each( function () {
					positionPopover( $( this ) );
				} );
			}, 100 );
		} );

		/* -----------------------------------------------------
		 * Remove a chip (cross button or Delete key)
		 * ----------------------------------------------------- */
		function removeItem( $item ) {
			var $builder = $item.closest( '.avozova-builder' );
			var $column = $item.closest( '.avozova-builder-column' );
			var $next = $item.next( '.avozova-builder-item' );

			if ( ! $next.length ) {
				$next = $item.prev( '.avozova-builder-item' );
			}

			$item.remove();

			updateBuilderData( $builder );
			checkAndUpdatePlusButtons( $builder );

			// Keep the keyboard focus inside the builder.
			if ( $next.length ) {
				$next.trigger( 'focus' );
			} else {
				$column.find( '.avozova-add-element' ).first().trigger( 'focus' );
			}
		}

		$( document ).on( 'click', '.avozova-remove-element', function () {
			removeItem( $( this ).closest( '.avozova-builder-item' ) );
		} );

		/* -----------------------------------------------------
		 * A click on a chip opens that element's section.
		 * The section id is taken from the matching Elements list row,
		 * never guessed.
		 * ----------------------------------------------------- */
		$( document ).on( 'click', '.avozova-builder-item', function ( e ) {
			if ( $( e.target ).closest( '.avozova-remove-element' ).length ) {
				return;
			}

			var type = $( this ).closest( '.avozova-builder' ).attr( 'data-builder' );
			var elementId = $( this ).attr( 'data-element' );
			var $lists = $( '.avozova-sidebar-elements-list[data-builder="' + type + '"]' );

			if ( ! $lists.length && 'header' === type ) {
				$lists = $( '.avozova-sidebar-elements-list' ).not( '[data-builder]' );
			}

			var $row = $lists
				.find( '.avozova-sidebar-element-item' )
				.filter( function () {
					return $( this ).attr( 'data-element' ) === elementId;
				} )
				.first();

			if ( $row.length ) {
				$row.trigger( 'click' );
			}
		} );

		/* -----------------------------------------------------
		 * Keyboard on a chip:
		 *   Enter / Space      open the element's section
		 *   Arrow keys         move it one step inside its column
		 *   Delete / Backspace remove it
		 * ----------------------------------------------------- */
		$( document ).on( 'keydown', '.avozova-builder-item', function ( e ) {
			// Ignore keys pressed on the remove button inside the chip.
			if ( e.target !== this ) {
				return;
			}

			var $item = $( this );
			var step = 0;

			switch ( e.key ) {
				case 'Enter':
				case ' ':
					e.preventDefault();
					$item.trigger( 'click' );
					return;

				case 'ArrowLeft':
				case 'ArrowUp':
					step = -1;
					break;

				case 'ArrowRight':
				case 'ArrowDown':
					step = 1;
					break;

				case 'Delete':
				case 'Backspace':
					e.preventDefault();
					removeItem( $item );
					return;

				default:
					return;
			}

			e.preventDefault();

			var $other = step < 0 ? $item.prev( '.avozova-builder-item' ) : $item.next( '.avozova-builder-item' );

			if ( ! $other.length ) {
				return;
			}

			if ( step < 0 ) {
				$item.insertBefore( $other );
			} else {
				$item.insertAfter( $other );
			}

			updateBuilderData( $item.closest( '.avozova-builder' ) );
			$item.trigger( 'focus' );
		} );

		/* -----------------------------------------------------
		 * Save the builder layout into its setting.
		 *
		 * Header / Footer: { row: { column: [ element, ... ] } }, built from
		 * the data-row / data-column attributes, so a new row or column added
		 * later is saved too.
		 * Off-Canvas: { offcanvas: { content: [ element, ... ] } }.
		 * ----------------------------------------------------- */
		function updateBuilderData( $builder ) {
			try {
				var settingId = $builder.attr( 'data-setting' ) || $builder.data( 'setting' );

				if ( ! settingId ) {
					settingId = $builder.find( '.avozova-builder-data' ).attr( 'data-customize-setting-link' );
				}

				var data;

				if ( 'off_canvas' === $builder.attr( 'data-builder' ) ) {

					data = { offcanvas: { content: [] } };

					$builder.find( '.avozova-builder-item' ).each( function () {
						var element = $( this ).attr( 'data-element' );

						if ( element && -1 === data.offcanvas.content.indexOf( element ) ) {
							data.offcanvas.content.push( element );
						}
					} );

				} else {

					data = {};

					$builder.find( '.avozova-builder-column' ).each( function () {
						var row = $( this ).attr( 'data-row' );
						var column = $( this ).attr( 'data-column' );

						if ( ! row || ! column ) {
							return;
						}

						data[ row ] = data[ row ] || {};
						data[ row ][ column ] = data[ row ][ column ] || [];

						$( this ).find( '.avozova-builder-item' ).each( function () {
							var element = $( this ).attr( 'data-element' );

							if ( element ) {
								data[ row ][ column ].push( element );
							}
						} );
					} );
				}

				var json = JSON.stringify( data );

				if ( settingId && api.has( settingId ) ) {
					api( settingId ).set( json );
				}

				var $hidden = $builder.find( '.avozova-builder-data' );

				if ( $hidden.length ) {
					$hidden.val( json ).trigger( 'change' );
				}

				checkAndUpdatePlusButtons( $builder );
			} catch ( err ) {
				logError( 'Builder save', err );
			}

			// Sidebar sync runs after the data is saved, so an error here never blocks saving.
			syncSidebarElements( $builder );
		}

		checkAndUpdatePlusButtons();

		/* -----------------------------------------------------
		 * Back button of header / footer sub-sections.
		 * Goes to getBackTarget() instead of a fixed section.
		 * ----------------------------------------------------- */
		function bindBackButton( section ) {
			var secId = section.id;

			var isHeaderSub = 0 === secId.indexOf( 'avozova_header_' ) &&
				'avozova_header_builder' !== secId && 'avozova_header_panel' !== secId;
			var isFooterSub = 0 === secId.indexOf( 'avozova_footer_' ) &&
				'avozova_footer_builder' !== secId && 'avozova_footer_panel' !== secId;

			if ( ! isHeaderSub && ! isFooterSub ) {
				return;
			}

			section.expanded.bind( function ( isExpanded ) {
				if ( ! isExpanded ) {
					return;
				}

				// Remove the old handler first, so it is never bound twice.
				section.container.find( '.customize-section-back' )
					.off( 'click.avozovaFix' )
					.on( 'click.avozovaFix', function ( e ) {
						e.preventDefault();
						e.stopImmediatePropagation();

						var targetId = getBackTarget( secId );

						if ( targetId ) {
							api.section( targetId ).focus();
						} else {
							section.collapse();
						}

						return false;
					} );
			} );
		}

		if ( api.section ) {
			api.section.each( bindBackButton );
			api.section.bind( 'add', bindBackButton );
		}

		/* -----------------------------------------------------
		 * Row gear: "active" class while the row section is open.
		 * ----------------------------------------------------- */
		function bindRowGearState( section ) {
			section.expanded.bind( function ( isExpanded ) {
				$( '.avozova-row-settings[data-section="' + section.id + '"]' ).toggleClass( 'active', isExpanded );
			} );
		}

		if ( api.section ) {
			api.section.each( bindRowGearState );
			api.section.bind( 'add', bindRowGearState );
		}

	} );

	/* =========================================================
	 * Click on an Elements list row, a row gear or an
	 * ".avozova-open-section" trigger: open that section.
	 * ========================================================= */
	$( document ).on( 'click', '.avozova-sidebar-element-item, .avozova-open-section, .avozova-row-settings', function ( e ) {
		e.preventDefault();

		var $trigger = $( this );
		var sectionId = $trigger.data( 'section' );

		if ( ! sectionId ) {
			return;
		}

		var section = api.section( sectionId );

		if ( ! section ) {
			logNotice( 'Section not registered: ' + sectionId );
			return;
		}

		// A row gear clicked again closes its section and goes back.
		if ( $trigger.hasClass( 'avozova-row-settings' ) && section.expanded() ) {
			var backId = getBackTarget( sectionId );

			if ( backId ) {
				api.section( backId ).focus();
			} else {
				section.collapse();
			}

			return;
		}

		// Remember which avozova section is open now, so Back returns to it.
		var currentId = null;

		api.section.each( function ( s ) {
			if ( s.expanded() && s.id !== sectionId && 0 === s.id.indexOf( 'avozova_' ) ) {
				currentId = s.id;
			}
		} );

		if ( currentId ) {
			sectionParents[ sectionId ] = currentId;
		}

		section.focus();
	} );

} )( jQuery, window.wp );