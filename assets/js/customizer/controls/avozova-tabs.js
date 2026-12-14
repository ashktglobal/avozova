/**
 * File: assets/js/customizer/controls/avozova-tabs.js
 */
/**
 * Avozova - Customizer Tabs Handler
 *
 * @package Avozova
 */

( function( $ ) {
	wp.customize.bind( 'ready', function() {

		// कंट्रोल आईडी के हिसाब से टैब का निर्धारण करें
		function getControlTab( controlId, sectionId ) {

			/*
			 * =====================================================
			 * TYPOGRAPHY SECTION (EXACT CONTROL IDS)
			 * =====================================================
			 */
			if ( sectionId === 'avozova_typography_section' ) {

				// Tabs control खुद दोनों स्थितियों में रहेगा
				if ( controlId === 'avozova_typography_tab_state' ) {
					return 'all';
				}

				// General Tab controls
				if (
					controlId === 'avozova_typography_preset' ||
					controlId === 'avozova_typography_preset_divider' ||
					controlId === 'avozova_heading_global_typography' ||
					controlId === 'avozova_headings' ||
					controlId === 'avozova_body' ||
					controlId === 'avozova_heading_individual_headings' ||
					controlId === 'avozova_h1' ||
					controlId === 'avozova_h2' ||
					controlId === 'avozova_h3' ||
					controlId === 'avozova_h4' ||
					controlId === 'avozova_h5' ||
					controlId === 'avozova_h6' ||
					controlId === 'avozova_paragraph_margin_bottom' ||
					controlId === 'avozova_typography_device_divider' ||
					controlId === 'avozova_paragraph_device_visibility' ||
					controlId === 'avozova_underline_content_links'
				) {
					return 'general';
				}

				// Design Tab controls (Text Colors)
				if (
					controlId === 'avozova_link_color' ||
					controlId === 'avozova_heading_color' ||
					controlId === 'avozova_text_color'
				) {
					return 'design';
				}

				// बाकी कोई भी कंट्रोल Design tab का माना जाएगा
				return 'design';
			}


			/*
			 * =====================================================
			 * PRIMARY MENU SECTION
			 * =====================================================
			 */
			if ( sectionId === 'avozova_header_primary_menu' ) {

				// Tabs control खुद दोनों स्थितियों में रहेगा
				if ( controlId === 'avozova_primary_menu_tab_state' ) {
					return 'all';
				}

				// General Tab controls (structure choices)
				if (
					controlId === 'avozova_primary_menu_configure_trigger' ||
					controlId === 'avozova_primary_menu_submenu_width' ||
					controlId === 'avozova_primary_menu_submenu_divider' ||
					controlId === 'avozova_primary_menu_item_style' ||
					controlId === 'avozova_primary_menu_icon_style' ||
					controlId === 'avozova_primary_menu_device_visibility'
				) {
					return 'general';
				}

				// बाकी सभी प्राइमरी मेनू कंट्रोल्स Design tab में जाएंगे
				// (colors, hover style, font size, padding, margin, animation,
				// top offset, border, icon fill / size / color)
				return 'design';
			}


			/*
			 * =====================================================
			 * HEADER SEARCH SECTION
			 * =====================================================
			 */
			if ( sectionId === 'avozova_header_search' ) {

				// Tabs control खुद दोनों स्थितियों में रहेगा
				if ( controlId === 'avozova_search_tab_state' ) {
					return 'all';
				}

				// General Tab controls
				if (
					controlId === 'avozova_search_style' ||
					controlId === 'avozova_search_placeholder' ||
					controlId === 'avozova_search_visibility' ||
					controlId === 'avozova_search_size'
				) {
					return 'general';
				}

				// Design Tab controls
				if (
					controlId === 'avozova_search_color' ||
					controlId === 'avozova_search_hover_color' ||
					controlId === 'avozova_search_bg_color' ||
					controlId === 'avozova_search_bg_hover_color' ||
					controlId === 'avozova_search_border_color' ||
					controlId === 'avozova_search_border_hover_color'
				) {
					return 'design';
				}

				return 'general';
			}


			/*
			 * =====================================================
			 * SOCIAL ICONS SECTIONS (HEADER AND FOOTER)
			 *
			 * Exact IDs for the General tab. Everything else is Design:
			 * colours, Icon Size, Gap Between Icons, and the Dimensions
			 * tables (Margin, Padding, Border Width, Border Radius) that
			 * the Avozova Pro plugin adds to the same sections.
			 * =====================================================
			 */
			if ( sectionId === 'avozova_header_social' || sectionId === 'avozova_footer_social' ) {

				// Tabs control stays visible in both tabs.
				if (
					controlId === 'avozova_social_tab_state' ||
					controlId === 'avozova_footer_social_tab_state'
				) {
					return 'all';
				}

				// General Tab controls.
				if (
					controlId === 'avozova_social_profiles' ||
					controlId === 'avozova_social_show_label' ||
					controlId === 'avozova_social_device_visibility' ||
					controlId === 'avozova_footer_social_items' ||
					controlId === 'avozova_footer_social_show_label' ||
					controlId === 'avozova_footer_social_device_visibility'
				) {
					return 'general';
				}

				// Everything else belongs to the Design tab.
				return 'design';
			}


			/*
			 * =====================================================
			 * BUTTONS SECTION
			 * =====================================================
			 */
			if ( sectionId === 'avozova_buttons_section' ) {

				// Color and dimension controls: DESIGN tab (tab key
				// 'secondary'). The order on screen follows the control
				// priorities in button-options.php.
				if (
					controlId === 'avozova_primary_btn_text_color' ||
					controlId === 'avozova_primary_btn_bg_color' ||
					controlId === 'avozova_primary_btn_border_color' ||
					controlId === 'avozova_primary_btn_padding' ||
					controlId === 'avozova_primary_btn_margin' ||
					controlId === 'avozova_primary_btn_border_width' ||
					controlId === 'avozova_primary_btn_border_radius'
				) {
					return 'secondary';
				}

				// Primary Button controls
				if ( controlId.indexOf( 'primary_btn' ) !== -1 ) {
					return 'primary';
				}

				// Button Presets केवल Primary में
				if ( controlId === 'avozova_button_preset' ) {
					return 'primary';
				}

				// Tabs control खुद दोनों स्थितियों में रहेगा
				if ( controlId === 'avozova_button_active_tab' ) {
					return 'all';
				}

				if ( controlId.indexOf( 'secondary_btn' ) !== -1 ) {
					return 'secondary';
				}

				return 'all';
			}


			/*
			 * =====================================================
			 * SCROLL TO TOP / GENERAL EXCEPTION FOR ICON SIZE
			 * =====================================================
			 */
			if ( controlId === 'avozova_scroll_top_icon_size' ) {
				return 'general';
			}


			/*
			 * =====================================================
			 * OTHER SECTIONS — EXISTING TAB LOGIC
			 * =====================================================
			 */
			if (
				controlId.indexOf( 'color' ) !== -1 ||
				controlId.indexOf( 'bg' ) !== -1 ||
				controlId.indexOf( 'background' ) !== -1 ||
				controlId.indexOf( 'design' ) !== -1 ||
				controlId.indexOf( 'typography' ) !== -1 ||
				controlId.indexOf( 'font' ) !== -1 ||
				controlId.indexOf( 'size' ) !== -1 ||
				controlId.indexOf( 'margin' ) !== -1 ||
				controlId.indexOf( 'padding' ) !== -1 ||
				controlId.indexOf( 'border' ) !== -1 ||
				controlId.indexOf( 'radius' ) !== -1 ||
				controlId.indexOf( 'dimension' ) !== -1
			) {
				return 'design';
			}

			// बाकी controls General tab में
			return 'general';
		}


		/*
		 * =====================================================
		 * TAB VISIBILITY
		 * =====================================================
		 */
		function applyTabVisibility( $section ) {

			var $activeBtn = $section.find(
				'.avozova-customizer-tabs-wrapper .avozova-tab-btn.active'
			);

			// अगर active tab नहीं मिला तो पहला tab active करें
			if ( ! $activeBtn.length ) {

				$activeBtn = $section.find(
					'.avozova-customizer-tabs-wrapper .avozova-tab-btn:first'
				);

				$activeBtn.addClass( 'active' );
			}

			var targetTab = $activeBtn.data( 'tab' );


			/*
			 * Section ID प्राप्त करें
			 */
			var sectionId = $section.attr( 'id' ) || '';

			sectionId = sectionId.replace(
				'sub-accordion-section-',
				''
			);


			/*
			 * सभी Customizer controls पर visibility लागू करें
			 */
			$section.find( '.customize-control' ).each(
				function() {

					var $control = $( this );


					/*
					 * Tabs control को hide नहीं करना है
					 */
					if (
						$control.hasClass(
							'customize-control-avozova_tabs'
						)
					) {
						return;
					}


					/*
					 * Control ID प्राप्त करें
					 */
					var controlId = $control.attr( 'id' ) || '';

					controlId = controlId.replace(
						'customize-control-',
						''
					);


					/*
					 * यह control किस tab का है?
					 */
					var controlTab = getControlTab(
						controlId,
						sectionId
					);


					/*
					 * Common control
					 */
					if ( controlTab === 'all' ) {

						$control.show();

					}


					/*
					 * Active tab का control
					 */
					else if ( controlTab === targetTab ) {

						$control.show();

					}


					/*
					 * बाकी सभी controls hide
					 */
					else {

						$control.hide();

					}

				}
			);
		}


		/*
		 * =====================================================
		 * TAB CLICK
		 * =====================================================
		 */
		$( document ).on(
			'click',
			'.avozova-tab-btn',
			function( e ) {

				e.preventDefault();

				var $btn = $( this );

				var $wrapper = $btn.closest(
					'.avozova-customizer-tabs-wrapper'
				);

				var $section = $wrapper.closest(
					'.control-section'
				);


				/*
				 * Active class बदलें
				 */
				$wrapper
					.find( '.avozova-tab-btn' )
					.removeClass( 'active' );

				$btn.addClass( 'active' );


				/*
				 * Controls की visibility अपडेट करें
				 */
				applyTabVisibility( $section );

			}
		);


		/*
		 * =====================================================
		 * INITIAL TAB VISIBILITY
		 * =====================================================
		 */
		setTimeout(
			function() {

				$( '.avozova-customizer-tabs-wrapper' ).each(
					function() {

						var $section = $( this ).closest(
							'.control-section'
						);

						applyTabVisibility( $section );

					}
				);

			},
			300
		);

	} );
} )( jQuery );