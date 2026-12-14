/**
 * File: assets/js/customizer/global/button-control.js
 */
/**
 * Avozova Customizer - Button Controls Interactivity (Optimized & Bug-Free)
 */
( function( $ ) {
	$( document ).ready( function() {

		// 1. Primary / Secondary Tab Switcher
		$( document ).on( 'click', '.avozova-button-tab', function() {
			var $tab = $( this );
			var tabValue = $tab.attr( 'data-tab' );

			$tab.addClass( 'active' ).siblings().removeClass( 'active' );

			var $hiddenInput = $tab.closest( '.avozova-button-tabs-wrapper' ).next( 'input[type="hidden"]' );
			if ( $hiddenInput.length ) {
				$hiddenInput.val( tabValue ).trigger( 'change' );

				var controlId = $hiddenInput.closest( '.customize-control' ).attr( 'id' );
				if ( controlId ) {
					var settingName = controlId.replace( 'customize-control-', '' );
					if ( typeof wp !== 'undefined' && wp.customize && wp.customize.has( settingName ) ) {
						wp.customize( settingName ).set( tabValue );
					}
				}
			}
		});

		// 2. Button Preset Selection Grid Click
		$( document ).on( 'click', '.avozova-preset-item', function() {
			var $item = $( this );
			var presetKey = $item.attr( 'data-preset' );

			$item.addClass( 'active' ).siblings().removeClass( 'active' );

			var $hiddenInput = $item.closest( '.customize-control' ).find( 'input[type="hidden"]' );
			if ( $hiddenInput.length ) {
				$hiddenInput.val( presetKey ).trigger( 'change' );

				var controlId = $hiddenInput.closest( '.customize-control' ).attr( 'id' );
				if ( controlId ) {
					var settingName = controlId.replace( 'customize-control-', '' );
					if ( typeof wp !== 'undefined' && wp.customize && wp.customize.has( settingName ) ) {
						wp.customize( settingName ).set( presetKey );
					}
				}
			}
		});

		// 3. Reset Button Action for Button Presets & Color Controls
		$( document ).on( 'click', '.customize-control-avozova_button_presets .avozova-reset-btn, .avozova-color-control-wrap .avozova-reset-btn', function() {
			var $icon = $( this );
			var defaultValue = $icon.attr( 'data-default' );

			var $controlContainer = $icon.closest( '.customize-control-avozova_button_presets' );
			if ( $controlContainer.length && defaultValue ) {
				$controlContainer.find( '.avozova-preset-item' ).removeClass( 'active' );
				$controlContainer.find( '.avozova-preset-item[data-preset="' + defaultValue + '"]' ).addClass( 'active' );

				var $hiddenPresetInput = $controlContainer.find( 'input[type="hidden"]' );
				$hiddenPresetInput.val( defaultValue ).trigger( 'change' );
			}

			var controlId = $icon.closest( '.customize-control' ).attr( 'id' );
			if ( controlId ) {
				var settingName = controlId.replace( 'customize-control-', '' );
				if ( typeof wp !== 'undefined' && wp.customize && wp.customize.has( settingName ) ) {
					wp.customize( settingName ).set( defaultValue );
				}
			}
		});

	});

} )( jQuery );