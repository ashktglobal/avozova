/**
 * File: assets/js/shared/avozova-toggle.js
 */
/**
 * Avozova Toggle Control
 */

(function () {
	'use strict';

	/**
	 * Synchronize the accessible state of a toggle.
	 *
	 * @param {HTMLInputElement} input Toggle checkbox.
	 */
	function syncToggleState(input) {
		if (!input || !input.matches('.avozova-toggle__input')) {
			return;
		}

		input.setAttribute(
			'aria-checked',
			input.checked ? 'true' : 'false'
		);
	}

	/**
	 * Initialize toggle controls inside a container.
	 *
	 * @param {ParentNode} container DOM container.
	 */
	function initializeToggles(container) {
		container.querySelectorAll('.avozova-toggle__input').forEach(
			function (input) {
				syncToggleState(input);
			}
		);
	}

	/**
	 * Initialize existing controls and handle changes.
	 */
	function initialize() {
		initializeToggles(document);

		/*
		 * Event delegation also handles controls rendered later
		 * by the WordPress Customizer.
		 */
		document.addEventListener('change', function (event) {
			if (
				event.target instanceof HTMLInputElement &&
				event.target.matches('.avozova-toggle__input')
			) {
				syncToggleState(event.target);
			}
		});

		/*
		 * Handle controls added dynamically by the Customizer.
		 */
		if ('MutationObserver' in window && document.body) {
			var observer = new MutationObserver(function (mutations) {
				mutations.forEach(function (mutation) {
					mutation.addedNodes.forEach(function (node) {
						if (node.nodeType !== Node.ELEMENT_NODE) {
							return;
						}

						if (node.matches('.avozova-toggle__input')) {
							syncToggleState(node);
						}

						initializeToggles(node);
					});
				});
			});

			observer.observe(document.body, {
				childList: true,
				subtree: true
			});
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initialize);
	} else {
		initialize();
	}
})();
