/**
 * File: assets/js/customizer/controls/avozova-slider.js
 */
/**
 * Avozova Theme - Slider Control JavaScript
 *
 * @package Avozova
 */

(function($) {
	'use strict';

	// Unique popup namespace counter.
	var popupCounter = 0;

	// Update the left-side slider progress fill.
	function updateSliderFill($range) {
		if (!$range.length) {
			return;
		}

		var min = parseFloat($range.attr('min'));
		var max = parseFloat($range.attr('max'));
		var val = parseFloat($range.val());

		if (isNaN(min)) {
			min = 0;
		}

		if (isNaN(max)) {
			max = 100;
		}

		if (isNaN(val)) {
			val = min;
		}

		var span        = max - min;
		var percentage = span > 0 ? ((val - min) / span) * 100 : 0;

		percentage = Math.min(100, Math.max(0, percentage));

		$range[0].style.setProperty('--avozova-fill', percentage + '%');
	}

	// Update the live popup value and unit.
	function updateSliderPopup($control) {
		var $range     = $control.find('.avozova-range-slider');
		var $popup     = $control.find('.avozova-slider-value-popup');
		var $value     = $popup.find('.avozova-slider-popup-value');
		var $unit      = $popup.find('.avozova-slider-popup-unit');
		var $unitLabel = $control.find('.avozova-unit-label');

		if (!$range.length || !$popup.length) {
			return;
		}

		var value = $range.val();
		var unit  = $unitLabel.length ? $unitLabel.text() : '';

		$value.text(value);
		$unit.text(unit);

		positionSliderPopup($control);
	}

	// Position popup directly above the slider thumb.
	function positionSliderPopup($control) {
		var $range     = $control.find('.avozova-range-slider');
		var $container = $control.find('.avozova-range-container');
		var $popup     = $control.find('.avozova-slider-value-popup');

		if (!$range.length || !$container.length || !$popup.length) {
			return;
		}

		var min = parseFloat($range.attr('min'));
		var max = parseFloat($range.attr('max'));
		var val = parseFloat($range.val());

		if (isNaN(min)) {
			min = 0;
		}

		if (isNaN(max)) {
			max = 100;
		}

		if (isNaN(val)) {
			val = min;
		}

		var span  = max - min;
		var ratio = span > 0 ? (val - min) / span : 0;

		ratio = Math.min(1, Math.max(0, ratio));

		var containerWidth = $container.innerWidth();

		// Keep the popup aligned with the actual thumb center.
		var thumbWidth = 16;

		var thumbPosition = (thumbWidth / 2) +
			(ratio * Math.max(0, containerWidth - thumbWidth));

		var popupWidth = $popup.outerWidth();

		// Prevent the popup from overflowing the container.
		var minPosition = popupWidth / 2;
		var maxPosition = containerWidth - (popupWidth / 2);

		if (maxPosition < minPosition) {
			thumbPosition = containerWidth / 2;
		} else {
			thumbPosition = Math.min(
				maxPosition,
				Math.max(minPosition, thumbPosition)
			);
		}

		$popup.css('left', thumbPosition + 'px');
	}

	// Show the popup while interacting with the slider.
	function showSliderPopup($control) {
		var $container = $control.find('.avozova-range-container');
		var $popup     = $container.find('.avozova-slider-value-popup');

		if (!$container.length || !$popup.length) {
			return;
		}

		$container.addClass('is-active');
		$popup.attr('aria-hidden', 'false');

		updateSliderPopup($control);
	}

	// Hide the popup after slider interaction.
	function hideSliderPopup($control) {
		var $container = $control.find('.avozova-range-container');
		var $popup     = $container.find('.avozova-slider-value-popup');

		$container.removeClass('is-active');
		$popup.attr('aria-hidden', 'true');
	}

	function initAvozovaSlider($control) {
		if ($control.data('slider-initialized')) {
			return;
		}

		var $range = $control.find('.avozova-range-slider');

		if (!$range.length) {
			return;
		}

		$control.data('slider-initialized', true);

		var $number = $control.find('.avozova-number-input');
		var minVal  = parseFloat($range.attr('min'));

		if (isNaN(minVal)) {
			minVal = 0;
		}

		var rafId = null;

		// Unique popup event namespace for this slider.
		popupCounter += 1;

		var popupNamespace = '.avozovaSliderPopup' + popupCounter;

		// Set initial fill and popup value.
		updateSliderFill($range);
		updateSliderPopup($control);

		hideSliderPopup($control);

		// 1. Show popup when slider interaction begins.
		$range.on('pointerdown.avozovaSliderPopup', function() {
			showSliderPopup($control);
		});

		// Hide popup when pointer is released anywhere.
		$(document).on(
			'pointerup' + popupNamespace +
			' pointercancel' + popupNamespace,
			function() {
				hideSliderPopup($control);
			}
		);

		// Hide popup if the browser window loses focus.
		$(window).on('blur' + popupNamespace, function() {
			hideSliderPopup($control);
		});

		// 2. Slider dragging: real-time value and fill updates.
		$range.on('input.avozovaSlider', function(e) {
			e.stopPropagation();

			var value = this.value;

			updateSliderFill($(this));

			// Update popup immediately.
			updateSliderPopup($control);

			if (rafId) {
				cancelAnimationFrame(rafId);
			}

			rafId = requestAnimationFrame(function() {
				$number.val(value);
				rafId = null;
			});
		});

		// 3. Commit the WordPress setting after dragging.
		$range.on('change.avozovaSlider', function() {
			if (rafId) {
				cancelAnimationFrame(rafId);
				rafId = null;
			}

			updateSliderFill($(this));
			updateSliderPopup($control);

			$number.val(this.value).trigger('change');
		});

		// 4. Update slider and fill when the number is typed directly.
		$number.on('input.avozovaSlider', function() {
			var value = $(this).val();

			$range.val(value);
			updateSliderFill($range);
		});

		// 5. Reset button.
		$control.on('click.avozovaReset', '.avozova-slider-reset', function(e) {
			e.preventDefault();

			var resetValue = $(this).attr('data-reset_value');

			if (resetValue === '' || typeof resetValue === 'undefined') {
				resetValue = minVal;
			}

			$range.val(resetValue);
			$number.val(resetValue).trigger('change');

			updateSliderFill($range);
			updateSliderPopup($control);
		});

		// 6. Keep popup position correct if the control is resized.
		$(window).on('resize' + popupNamespace, function() {
			if ($control.find('.avozova-range-container').hasClass('is-active')) {
				positionSliderPopup($control);
			}
		});
	}

	// Initialize all existing slider controls.
	function initAllAvozovaSliders() {
		$('.avozova-slider-control-container').each(function() {
			initAvozovaSlider($(this));
		});
	}

	$(document).ready(function() {
		initAllAvozovaSliders();
	});

	// Initialize slider controls added dynamically by WordPress Customizer.
	if (typeof wp !== 'undefined' && wp.customize && wp.customize.control) {
		wp.customize.control.bind('add', function(control) {
			if (control.params.type !== 'avozova_slider') {
				return;
			}

			control.deferred.embedded.done(function() {
				var $container = control.container.find('.avozova-slider-control-container');

				if ($container.length) {
					initAvozovaSlider($container);
				}
			});
		});
	}

	// Unit dropdown events.
	$(document)
		.off('click.avozovaUnit')
		.on(
			'click.avozovaUnit',
			'.avozova-slider-control-container .avozova-unit-wrapper',
			function(e) {
				e.stopPropagation();

				var $dropdown = $(this).find('.avozova-unit-dropdown');

				$('.avozova-slider-control-container .avozova-unit-dropdown')
					.not($dropdown)
					.removeClass('open');

				$dropdown.toggleClass('open');
			}
		);

	// Unit selection.
	$(document)
		.off('click.avozovaOption')
		.on(
			'click.avozovaOption',
			'.avozova-slider-control-container .avozova-unit-option',
			function(e) {
				e.stopPropagation();

				var $wrapper = $(this).closest('.avozova-unit-wrapper');
				var $control = $(this).closest('.avozova-slider-control-container');

				$wrapper.find('.avozova-unit-label').text($(this).data('unit'));
				$wrapper.find('.avozova-unit-dropdown').removeClass('open');

				// Refresh the popup unit if the slider is being dragged.
				if ($control.find('.avozova-range-container').hasClass('is-active')) {
					updateSliderPopup($control);
				}
			}
		);

	// Close dropdowns when clicking outside.
	if (typeof window.avozovaGlobalCloseInitialized === 'undefined') {
		window.avozovaGlobalCloseInitialized = true;

		$(document).on('click.avozovaGlobalClose', function() {
			$('.avozova-slider-control-container .avozova-unit-dropdown')
				.removeClass('open');
		});
	}

})(jQuery);
