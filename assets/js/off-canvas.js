/**
 * File: assets/js/off-canvas.js
 */
/**
 * Avozova Theme - Off-Canvas Frontend Script
 *
 * Features:
 * - Open and close Off-Canvas
 * - Overlay click to close
 * - Close button support
 * - Escape key support
 * - Keyboard focus trap
 * - Body scroll lock (CSS class on <html>)
 * - Focus restoration
 * - Accessible ARIA state management
 *
 * Smoothness rules:
 * - Opening: only the CSS classes are added first, so the animation
 *   starts at once. Scroll lock and focus run two frames later.
 * - No layout reads (getComputedStyle, clientWidth ...) while opening.
 * - Scroll lock is the class .avozova-oc-open on <html>
 *   (off-canvas.css, section 2b). It also lets other scripts (the
 *   ticker in script.js) pause heavy work while the panel is open.
 * - Closing: focus is moved out of the panel before aria-hidden is set.
 *
 * @package Avozova
 */

(function () {
	'use strict';

	const ROOT_SELECTOR = '#avozova-off-canvas';
	const OVERLAY_SELECTOR = '.avozova-off-canvas__overlay';
	const CLOSE_BUTTON_SELECTOR = '.avozova-off-canvas__close';

	const OPEN_SELECTOR = '[data-avozova-off-canvas-open]';
	const CLOSE_SELECTOR = '[data-avozova-off-canvas-close]';

	const LOCK_CLASS = 'avozova-oc-open';

	const FOCUSABLE_SELECTOR = [
		'a[href]',
		'area[href]',
		'button:not([disabled])',
		'input:not([disabled]):not([type="hidden"])',
		'select:not([disabled])',
		'textarea:not([disabled])',
		'[tabindex]:not([tabindex="-1"])'
	].join(',');

	let activeInstance = null;

	/**
	 * Return visible, enabled focusable elements.
	 * Used only for the Tab key focus trap (never while opening).
	 *
	 * @param {HTMLElement} root Root element.
	 * @return {HTMLElement[]}
	 */
	function getFocusableElements(root) {
		return Array.from(
			root.querySelectorAll(FOCUSABLE_SELECTOR)
		).filter(function (element) {
			return (
				element.getAttribute('aria-hidden') !== 'true' &&
				element.getClientRects().length > 0 &&
				window.getComputedStyle(element).visibility !== 'hidden'
			);
		});
	}

	/**
	 * Update the expanded state of all opening triggers.
	 *
	 * @param {boolean} expanded Expanded state.
	 */
	function setTriggersExpanded(expanded) {
		document.querySelectorAll(OPEN_SELECTOR).forEach(function (trigger) {
			trigger.setAttribute('aria-expanded', String(expanded));
		});
	}

	/**
	 * Lock background page scrolling (CSS does the work).
	 */
	function lockBodyScroll() {
		document.documentElement.classList.add(LOCK_CLASS);
	}

	/**
	 * Unlock background page scrolling.
	 */
	function unlockBodyScroll() {
		document.documentElement.classList.remove(LOCK_CLASS);
	}

	/**
	 * Set the open or closed accessibility state.
	 *
	 * @param {Object} instance Off-Canvas instance.
	 * @param {boolean} isOpen Open state.
	 */
	function setAccessibilityState(instance, isOpen) {
		instance.root.setAttribute('aria-hidden', String(!isOpen));
		instance.root.setAttribute('aria-modal', isOpen ? 'true' : 'false');

		if (instance.overlay) {
			instance.overlay.setAttribute('aria-hidden', 'true');
		}

		setTriggersExpanded(isOpen);
	}

	/**
	 * Move focus into the panel without scrolling and without
	 * reading layout.
	 *
	 * @param {Object} instance Off-Canvas instance.
	 */
	function focusPanel(instance) {
		const target =
			instance.root.querySelector(
				CLOSE_BUTTON_SELECTOR + ', ' + CLOSE_SELECTOR
			) ||
			instance.root.querySelector(FOCUSABLE_SELECTOR);

		if (target) {
			target.focus({ preventScroll: true });
		} else {
			instance.root.focus({ preventScroll: true });
		}
	}

	/**
	 * Open an Off-Canvas panel.
	 *
	 * @param {Object} instance Off-Canvas instance.
	 * @param {HTMLElement|null} trigger Opening trigger.
	 */
	function openOffCanvas(instance, trigger) {
		if (!instance || !instance.root) {
			return;
		}

		if (activeInstance && activeInstance !== instance) {
			closeOffCanvas(activeInstance, false);
		}

		if (instance.root.classList.contains('is-open')) {
			return;
		}

		instance.lastTrigger = trigger || document.activeElement;
		activeInstance = instance;

		/* 1. Start the animation first. */
		instance.root.classList.add('is-open');

		if (instance.overlay) {
			instance.overlay.classList.add('is-open');
		}

		setAccessibilityState(instance, true);

		/* 2. Everything else after the animation has started. */
		window.requestAnimationFrame(function () {
			window.requestAnimationFrame(function () {
				if (activeInstance !== instance) {
					return;
				}

				lockBodyScroll();
				focusPanel(instance);
			});
		});
	}

	/**
	 * Close an Off-Canvas panel.
	 *
	 * @param {Object} instance Off-Canvas instance.
	 * @param {boolean} restoreFocus Restore focus to trigger.
	 */
	function closeOffCanvas(instance, restoreFocus) {
		if (!instance || !instance.root) {
			return;
		}

		/* Move focus out first, so aria-hidden is never set on a focused element. */
		if (
			restoreFocus &&
			instance.lastTrigger &&
			typeof instance.lastTrigger.focus === 'function' &&
			document.contains(instance.lastTrigger)
		) {
			instance.lastTrigger.focus({ preventScroll: true });
		} else if (
			document.activeElement &&
			instance.root.contains(document.activeElement)
		) {
			document.activeElement.blur();
		}

		/* Start the closing animation. */
		instance.root.classList.remove('is-open');

		if (instance.overlay) {
			instance.overlay.classList.remove('is-open');
		}

		setAccessibilityState(instance, false);

		if (activeInstance === instance) {
			activeInstance = null;
		}

		/* Unlock one frame later, only if no other panel was opened. */
		window.requestAnimationFrame(function () {
			if (!activeInstance) {
				unlockBodyScroll();
			}
		});
	}

	/**
	 * Initialize an Off-Canvas instance.
	 *
	 * @param {HTMLElement} root Off-Canvas root.
	 */
	function initializeOffCanvas(root) {
		if (root.dataset.avozovaOffCanvasInitialized === 'true') {
			return;
		}

		root.dataset.avozovaOffCanvasInitialized = 'true';

		const instance = {
			root: root,
			overlay: document.querySelector(OVERLAY_SELECTOR),
			lastTrigger: null
		};

		/* Ensure the closed state on initial load. */
		root.classList.remove('is-open');

		if (instance.overlay) {
			instance.overlay.classList.remove('is-open');
			instance.overlay.setAttribute('aria-hidden', 'true');
		}

		setAccessibilityState(instance, false);

		/* Close button clicks. */
		root.addEventListener('click', function (event) {
			const closeButton = event.target.closest(CLOSE_SELECTOR);

			if (closeButton && root.contains(closeButton)) {
				event.preventDefault();
				closeOffCanvas(instance, true);
			}
		});

		/* Overlay click closes the panel. */
		if (instance.overlay) {
			instance.overlay.addEventListener('click', function (event) {
				if (event.target === instance.overlay) {
					closeOffCanvas(instance, true);
				}
			});
		}

		/* Escape key and keyboard focus trap. */
		document.addEventListener('keydown', function (event) {
			if (activeInstance !== instance) {
				return;
			}

			if (event.key === 'Escape') {
				event.preventDefault();
				closeOffCanvas(instance, true);
				return;
			}

			if (event.key !== 'Tab') {
				return;
			}

			const focusableElements = getFocusableElements(root);

			if (focusableElements.length === 0) {
				event.preventDefault();
				root.focus({ preventScroll: true });
				return;
			}

			const firstElement = focusableElements[0];
			const lastElement =
				focusableElements[focusableElements.length - 1];

			if (
				event.shiftKey &&
				(
					document.activeElement === firstElement ||
					!root.contains(document.activeElement)
				)
			) {
				event.preventDefault();
				lastElement.focus();
			} else if (
				!event.shiftKey &&
				(
					document.activeElement === lastElement ||
					!root.contains(document.activeElement)
				)
			) {
				event.preventDefault();
				firstElement.focus();
			}
		});

		/* Open triggers. */
		document.addEventListener('click', function (event) {
			const trigger = event.target.closest(OPEN_SELECTOR);

			if (!trigger) {
				return;
			}

			const targetId = trigger.getAttribute('aria-controls');

			if (targetId && targetId !== root.id) {
				return;
			}

			event.preventDefault();
			openOffCanvas(instance, trigger);
		});
	}

	/**
	 * Initialize all Off-Canvas panels.
	 */
	function initializeAll() {
		document.querySelectorAll(ROOT_SELECTOR).forEach(
			initializeOffCanvas
		);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initializeAll);
	} else {
		initializeAll();
	}
})();