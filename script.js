/**
 * File: script.js
 */
/**
 * Avozova Theme - Frontend Script
 *
 * SECTIONS
 *   1. Latest Posts Ticker
 *   2. Search Toggle
 *   3. Primary Menu Dropdown (Header + Off-Canvas)
 *   4. Scroll Navigation (visibility, scroll to top, scroll to bottom)
 *   5. Footer Menu Submenu (Dropdown Up + Accordion)
 *
 * DOM selectors must match the PHP markup and CSS:
 *   - Ticker:            .avozova-post-ticker, .avozova-post-ticker-track, .avozova-ticker-card
 *   - Search:            .avozova-search, .avozova-search-toggle, .avozova-search-box,
 *                        .avozova-search-open, .avozova-search-close (overlay only),
 *                        .avozova-search-style-overlay, body.avozova-search-overlay-open
 *   - Primary Menu:      .avozova-primary-menu-wrap, .avozova-off-canvas__navigation-list,
 *                        li.menu-item-has-children, .is-open
 *   - Off-Canvas:        #avozova-off-canvas (open/close is handled by off-canvas.js,
 *                        which also sets html.avozova-oc-open while the panel is open)
 *   - Scroll navigation: #avozova-scroll-top, #avozova-scroll-bottom
 *   - Footer Menu:       .avozova-footer-menu-wrap, .avozova-footer-submenu-up,
 *                        .avozova-footer-submenu-accordion, .avozova-footer-submenu-toggle,
 *                        li.menu-item-has-children, .is-open, .is-enhanced
 *
 * @package Avozova
 */

document.addEventListener('DOMContentLoaded', function () {

    'use strict';


    /* =========================================================
       1. LATEST POSTS TICKER
       ---------------------------------------------------------
       - Card width / gap are measured only when the first card
         changes (not on every frame), so there is no forced layout.
       - The ticker pauses while the Off-Canvas is open
         (html.avozova-oc-open is set by off-canvas.js).
       ========================================================= */

    const ticker = document.querySelector('.avozova-post-ticker');
    const track = document.querySelector('.avozova-post-ticker-track');

    if (ticker && track) {

        let position = 0;
        const speed = 0.35;
        let currentFirst = null;
        let distance = 0;

        window.addEventListener('resize', function () {
            currentFirst = null;
        }, { passive: true });

        function moveTicker() {

            if (!document.documentElement.classList.contains('avozova-oc-open')) {

                const firstCard = track.querySelector('.avozova-ticker-card');

                if (!firstCard) {
                    return;
                }

                position -= speed;

                if (firstCard !== currentFirst) {
                    currentFirst = firstCard;
                    const gap = parseFloat(window.getComputedStyle(firstCard).marginRight) || 24;
                    distance = firstCard.offsetWidth + gap;
                }

                if (Math.abs(position) >= distance) {
                    track.appendChild(firstCard);
                    position += distance;
                }

                track.style.transform = 'translate3d(' + position + 'px, 0, 0)';
            }

            requestAnimationFrame(moveTicker);
        }

        moveTicker();
    }


    /* =========================================================
       2. SEARCH TOGGLE
       ---------------------------------------------------------
       Works for all styles: slide, inline, dropdown, overlay.
       ========================================================= */

    const searchWrappers = document.querySelectorAll('.avozova-search');

    // Time (ms) to wait before focusing the input. Matches the CSS open transition (0.3s).
    const SEARCH_FOCUS_DELAY = 300;

    function isOverlay(wrapper) {
        return wrapper.classList.contains('avozova-search-style-overlay');
    }

    function isSearchOpen(wrapper) {
        const box = wrapper.querySelector('.avozova-search-box');
        return !!box && box.classList.contains('avozova-search-open');
    }

    function openSearch(wrapper) {

        const toggle = wrapper.querySelector('.avozova-search-toggle');
        const box = wrapper.querySelector('.avozova-search-box');

        if (!toggle || !box) {
            return;
        }

        box.classList.add('avozova-search-open');
        toggle.setAttribute('aria-expanded', 'true');
        box.setAttribute('aria-hidden', 'false');

        // Overlay: lock the page scroll while it is open.
        if (isOverlay(wrapper)) {
            document.body.classList.add('avozova-search-overlay-open');
        }

        const searchInput = box.querySelector('input[type="search"]');

        if (searchInput) {
            setTimeout(function () {
                searchInput.focus();
            }, SEARCH_FOCUS_DELAY);
        }
    }

    /**
     * Close one search box.
     * returnFocus = true sends the keyboard focus back to the search icon.
     */
    function closeSearch(wrapper, returnFocus) {

        const toggle = wrapper.querySelector('.avozova-search-toggle');
        const box = wrapper.querySelector('.avozova-search-box');

        if (!toggle || !box) {
            return;
        }

        box.classList.remove('avozova-search-open');
        toggle.setAttribute('aria-expanded', 'false');
        box.setAttribute('aria-hidden', 'true');

        // Overlay: unlock the page scroll.
        if (isOverlay(wrapper)) {
            document.body.classList.remove('avozova-search-overlay-open');
        }

        if (returnFocus) {
            toggle.focus();
        }
    }

    searchWrappers.forEach(function (wrapper) {

        const toggle = wrapper.querySelector('.avozova-search-toggle');
        const box = wrapper.querySelector('.avozova-search-box');

        if (!toggle || !box) {
            return;
        }

        toggle.addEventListener('click', function () {

            const searchInputNow = box.querySelector('input[type="search"]');
            const searchFormNow = box.querySelector('form');

            // Box is open and has text: the icon works as the submit button.
            if (
                isSearchOpen(wrapper) &&
                searchInputNow &&
                searchFormNow &&
                searchInputNow.value.trim() !== ''
            ) {
                if (typeof searchFormNow.requestSubmit === 'function') {
                    searchFormNow.requestSubmit();
                } else {
                    searchFormNow.submit();
                }
                return;
            }

            if (isSearchOpen(wrapper)) {
                closeSearch(wrapper, false);
            } else {
                openSearch(wrapper);
            }
        });

        // Overlay: close button (x) at the top corner.
        const closeBtn = box.querySelector('.avozova-search-close');

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                closeSearch(wrapper, true);
            });
        }

        // Overlay: clicking the empty blurred area (not the form) closes it.
        if (isOverlay(wrapper)) {
            box.addEventListener('click', function (event) {
                if (event.target === box) {
                    closeSearch(wrapper, true);
                }
            });
        }

        const form = box.querySelector('form');

        if (form) {
            form.addEventListener('submit', function (event) {

                const input = form.querySelector('input[name="s"]');

                if (input && input.value.trim() === '') {
                    event.preventDefault();
                    input.focus();
                }
            });
        }
    });

    // Close the search box when clicking outside of it.
    document.addEventListener('click', function (event) {

        searchWrappers.forEach(function (wrapper) {

            if (!wrapper.contains(event.target)) {
                closeSearch(wrapper, false);
            }
        });
    });

    // Close the search box when Escape is pressed.
    // If the focus was inside the search, it goes back to the search icon.
    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') {
            return;
        }

        searchWrappers.forEach(function (wrapper) {

            if (!isSearchOpen(wrapper)) {
                return;
            }

            const hadFocus = wrapper.contains(document.activeElement);

            closeSearch(wrapper, hadFocus);
        });
    });


    /* =========================================================
       3. PRIMARY MENU DROPDOWN (click to open)
       ---------------------------------------------------------
       Belongs to the HEADER ELEMENT "Primary Menu" and to the
       same menu shown inside the OFF-CANVAS:
         PHP:  primary-menu.php   (avozova_render_primary_menu)
               markup: nav.avozova-primary-menu-wrap > ul.avozova-menu
               Off-Canvas: .avozova-off-canvas__navigation-list
         CSS:  header-elements.css, section 1
               (1.3 submenu opens on li.is-open, 1.7 dropdown arrow,
               shared by Header and Off-Canvas) and section 6.3
               (header menu hidden up to 1024px)
               off-canvas.css, section 11 (Off-Canvas submenus)

       HEADER menu, desktop (>= 1025px): clicking a menu item that has
       child items opens or closes its dropdown. The script only toggles
       the class .is-open on the parent <li>; the CSS does the
       showing/hiding. On tablet / mobile (<= 1024px) the header menu is
       hidden by CSS, so the script does nothing there.

       OFF-CANVAS menu (any screen size): same click behaviour, the
       submenu opens under its parent like an accordion.

       - A parent link does NOT follow its URL, it only toggles.
         Use a "Custom Link" with # as URL for parent items.
       - Opening one item closes its siblings.
       - Header: click outside the menu, or Escape, closes everything
         and restores focus to the parent link when closed via Escape.
       - Off-Canvas: active parent branches (.current-menu-ancestor)
         open on load. When the panel is closed, the submenus go back
         to that start state (after the closing animation).
       - aria-expanded is kept up to date.

       The 1025px value must match header-elements.css section 6.3.
       ========================================================= */

    /* ---------- 3.1 Selectors and constants ---------- */

    const PM_HEADER_ITEM = '.avozova-primary-menu-wrap li.menu-item-has-children';
    const PM_OFFCANVAS_LIST = '.avozova-off-canvas__navigation-list';
    const PM_OFFCANVAS_ITEM = PM_OFFCANVAS_LIST + ' li.menu-item-has-children';
    const PM_ITEM_SELECTOR = PM_HEADER_ITEM + ', ' + PM_OFFCANVAS_ITEM;
    const PM_OFFCANVAS_PANEL = '#avozova-off-canvas';

    // Wait (ms) before the Off-Canvas submenus reset. Longer than the panel's closing animation (0.35s).
    const PM_RESET_DELAY = 450;

    const pmDesktop = window.matchMedia('(min-width: 1025px)');


    /* ---------- 3.2 Helpers ---------- */

    function pmSetExpanded(li, state) {

        const link = li.querySelector(':scope > a');

        if (link) {
            link.setAttribute('aria-expanded', state ? 'true' : 'false');
        }
    }

    function pmOpenItem(li) {

        li.classList.add('is-open');
        pmSetExpanded(li, true);
    }

    // Closes the item and every open item inside it.
    function pmCloseItem(li) {

        li.classList.remove('is-open');
        pmSetExpanded(li, false);

        li.querySelectorAll('li.is-open').forEach(function (child) {
            child.classList.remove('is-open');
            pmSetExpanded(child, false);
        });
    }

    // Opens a closed item (closing its siblings first), or closes an open one.
    function pmToggleItem(li) {

        if (li.classList.contains('is-open')) {
            pmCloseItem(li);
            return;
        }

        if (li.parentElement) {
            for (const sibling of li.parentElement.children) {
                if (sibling !== li) {
                    pmCloseItem(sibling);
                }
            }
        }

        pmOpenItem(li);
    }

    // Returns the parent <li> of a link if it is a dropdown item that this
    // script handles right now (Header: desktop only, Off-Canvas: always).
    function pmGetHandledItem(link) {

        const li = link ? link.parentElement : null;

        if (!li || !li.matches(PM_ITEM_SELECTOR)) {
            return null;
        }

        const inOffCanvas = !!li.closest(PM_OFFCANVAS_LIST);

        if (!inOffCanvas && !pmDesktop.matches) {
            return null;
        }

        return li;
    }


    /* ---------- 3.3 Header: close everything ---------- */

    // Closes every open HEADER item (the Off-Canvas menu is left alone).
    function pmCloseAll(restoreFocus) {

        const activeEl = document.activeElement;

        document
            .querySelectorAll('.avozova-primary-menu-wrap li.is-open')
            .forEach(function (li) {

                const shouldFocusParent =
                    restoreFocus && activeEl && li.contains(activeEl);

                li.classList.remove('is-open');
                pmSetExpanded(li, false);

                if (shouldFocusParent) {
                    const parentLink = li.querySelector(':scope > a');

                    if (parentLink) {
                        parentLink.focus();
                    }
                }
            });
    }


    /* ---------- 3.4 Off-Canvas: start state and reset ---------- */

    // Start state: only the active parent branch (.current-menu-ancestor) is open.
    function pmResetOffCanvas() {

        document.querySelectorAll(PM_OFFCANVAS_ITEM).forEach(function (li) {

            const shouldOpen = li.classList.contains('current-menu-ancestor');

            li.classList.toggle('is-open', shouldOpen);
            pmSetExpanded(li, shouldOpen);
        });
    }


    /* ---------- 3.5 Start: aria attributes + initial state ---------- */

    document.querySelectorAll(PM_ITEM_SELECTOR).forEach(function (li) {

        const link = li.querySelector(':scope > a');

        if (link) {
            link.setAttribute('aria-haspopup', 'true');
        }
    });

    pmResetOffCanvas();

    // Header items start closed.
    document
        .querySelectorAll(PM_HEADER_ITEM)
        .forEach(function (li) {
            pmSetExpanded(li, li.classList.contains('is-open'));
        });


    /* ---------- 3.6 Click handler ---------- */

    document.addEventListener('click', function (event) {

        // Click outside any dropdown item: close the header dropdowns.
        const insideItem = event.target.closest(PM_ITEM_SELECTOR);

        if (!insideItem) {
            pmCloseAll(false);
            return;
        }

        // Only the link itself toggles the dropdown.
        const link = event.target.closest('a');

        if (!link || !insideItem.contains(link)) {
            return;
        }

        // A normal link inside a dropdown: let it navigate.
        const li = pmGetHandledItem(link);

        if (!li) {
            return;
        }

        event.preventDefault();
        pmToggleItem(li);
    });


    /* ---------- 3.7 Keyboard: Escape and Space ---------- */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            pmCloseAll(true);
            return;
        }

        // Space on a "#" parent link toggles it (and does not scroll the page).
        if (event.key === ' ' || event.code === 'Space') {

            const link = event.target.closest ? event.target.closest('a') : null;

            if (!link || link.getAttribute('href') !== '#') {
                return;
            }

            const li = pmGetHandledItem(link);

            if (!li) {
                return;
            }

            event.preventDefault();
            pmToggleItem(li);
        }
    });


    /* ---------- 3.8 Breakpoint change (Header reset) ---------- */

    function pmOnBreakpointChange() {
        pmCloseAll(false);
    }

    if (pmDesktop.addEventListener) {
        pmDesktop.addEventListener('change', pmOnBreakpointChange);
    } else if (pmDesktop.addListener) {
        pmDesktop.addListener(pmOnBreakpointChange);
    }


    /* ---------- 3.9 Off-Canvas closed: reset its submenus ---------- */

    const pmOffCanvasPanel = document.querySelector(PM_OFFCANVAS_PANEL);
    let pmResetTimer = null;

    if (pmOffCanvasPanel && 'MutationObserver' in window) {

        new MutationObserver(function () {

            window.clearTimeout(pmResetTimer);

            if (pmOffCanvasPanel.classList.contains('is-open')) {
                return;
            }

            // Wait for the closing animation, so the submenus do not
            // collapse in front of the user's eyes.
            pmResetTimer = window.setTimeout(function () {
                if (!pmOffCanvasPanel.classList.contains('is-open')) {
                    pmResetOffCanvas();
                }
            }, PM_RESET_DELAY);

        }).observe(pmOffCanvasPanel, {
            attributes: true,
            attributeFilter: ['class']
        });
    }


    /* =========================================================
       4. SCROLL NAVIGATION
       ========================================================= */

    const scrollTopBtn =
        document.getElementById('avozova-scroll-top');

    const scrollBottomBtn =
        document.getElementById('avozova-scroll-bottom');


    /* ---------- 4.1 Button visibility ---------- */

    function updateScrollNavigation() {

        const scrollPosition = window.scrollY;
        const documentHeight = document.documentElement.scrollHeight;
        const viewportHeight = window.innerHeight;

        const hasScrollableContent =
            documentHeight > viewportHeight;

        // Scroll to Top.
        if (scrollTopBtn) {

            if (hasScrollableContent && scrollPosition > 300) {

                scrollTopBtn.classList.add('is-visible');

            } else {

                scrollTopBtn.classList.remove('is-visible');

            }
        }

        // Scroll to Bottom.
        if (scrollBottomBtn) {

            const remainingScroll =
                documentHeight - (scrollPosition + viewportHeight);

            if (hasScrollableContent && remainingScroll > 300) {

                scrollBottomBtn.classList.add('is-visible');

            } else {

                scrollBottomBtn.classList.remove('is-visible');

            }
        }
    }

    // Scroll and resize events.
    if (scrollTopBtn || scrollBottomBtn) {

        window.addEventListener(
            'scroll',
            updateScrollNavigation,
            { passive: true }
        );

        window.addEventListener(
            'resize',
            updateScrollNavigation,
            { passive: true }
        );

        // Initial visibility check.
        updateScrollNavigation();
    }


    /* ---------- 4.2 Scroll to top ---------- */

    if (scrollTopBtn) {

        scrollTopBtn.addEventListener('click', function () {

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        });
    }


    /* ---------- 4.3 Scroll to bottom ---------- */

    if (scrollBottomBtn) {

        scrollBottomBtn.addEventListener('click', function () {

            window.scrollTo({
                top: document.documentElement.scrollHeight,
                behavior: 'smooth'
            });

        });
    }


    /* =========================================================
       5. FOOTER MENU SUBMENU (Dropdown Up + Accordion)
       ---------------------------------------------------------
       Belongs to the FOOTER ELEMENT "Footer Menu":
         PHP:  inc/customizer/footer/elements/footer-menu.php
               (avozova_render_footer_menu)
               markup: nav.avozova-footer-menu-wrap > ul.avozova-footer-menu-list
               The Customizer "Submenu Style" adds one class to the nav:
               .avozova-footer-submenu-up or .avozova-footer-submenu-accordion
               (Off and Nested need no script). The label of the toggle
               button comes from the nav's data-toggle-label attribute.
         CSS:  footer-elements.css, section 2.6 (Submenu)
               (.is-open shows the submenu, .is-enhanced tells the CSS
               that this script is running, so Accordion may stay closed)

       Difference to the Primary Menu (section 3): the footer parent
       link is a normal link and keeps its URL. This script adds a
       separate small toggle <button> after it, and the button opens
       and closes the submenu.

       - Adds the toggle button, aria-expanded and aria-controls.
       - Dropdown Up: opening one item closes its siblings; a click
         outside the menu closes everything. (Without this script the
         dropdown still opens on hover / focus through the CSS.)
       - Accordion: items open and close one by one.
       - Escape closes everything and gives the focus back to the
         toggle button of the deepest open item.
       - Without this script Accordion is shown like Nested.
       ========================================================= */

    /* ---------- 5.1 Selectors and constants ---------- */

    const FM_NAV_SELECTOR =
        '.avozova-footer-menu-wrap.avozova-footer-submenu-up, ' +
        '.avozova-footer-menu-wrap.avozova-footer-submenu-accordion';
    const FM_TOGGLE_CLASS = 'avozova-footer-submenu-toggle';
    const FM_DEFAULT_LABEL = 'Toggle submenu';

    const fmNavs = document.querySelectorAll(FM_NAV_SELECTOR);
    let fmCounter = 0;


    /* ---------- 5.2 Helpers ---------- */

    function fmGetToggle(li) {
        return li.querySelector(':scope > .' + FM_TOGGLE_CLASS);
    }

    function fmSetOpen(li, state) {

        const button = fmGetToggle(li);

        li.classList.toggle('is-open', state);

        if (button) {
            button.setAttribute('aria-expanded', state ? 'true' : 'false');
        }
    }

    // Closes every open item of one footer menu.
    function fmCloseAll(nav) {

        nav.querySelectorAll('li.is-open').forEach(function (li) {
            fmSetOpen(li, false);
        });
    }

    // Closes the open siblings of an item (Dropdown Up: one open item per level).
    function fmCloseSiblings(li) {

        if (!li.parentElement) {
            return;
        }

        for (const sibling of li.parentElement.children) {
            if (sibling !== li && sibling.classList.contains('is-open')) {
                fmSetOpen(sibling, false);
            }
        }
    }


    /* ---------- 5.3 Start: toggle buttons ---------- */

    fmNavs.forEach(function (nav) {

        const isDropdown = nav.classList.contains('avozova-footer-submenu-up');
        const label = nav.getAttribute('data-toggle-label') || FM_DEFAULT_LABEL;
        const items = nav.querySelectorAll('li.menu-item-has-children');

        if (!items.length) {
            return;
        }

        items.forEach(function (li) {

            const link = li.querySelector(':scope > a');
            const submenu = li.querySelector(':scope > .sub-menu');

            if (!link || !submenu || fmGetToggle(li)) {
                return;
            }

            fmCounter += 1;

            if (!submenu.id) {
                submenu.id = 'avozova-footer-submenu-' + fmCounter;
            }

            const button = document.createElement('button');

            button.type = 'button';
            button.className = FM_TOGGLE_CLASS;
            button.setAttribute('aria-expanded', 'false');
            button.setAttribute('aria-controls', submenu.id);
            button.setAttribute('aria-label', label + ': ' + link.textContent.trim());

            link.insertAdjacentElement('afterend', button);

            button.addEventListener('click', function () {

                const shouldOpen = !li.classList.contains('is-open');

                if (shouldOpen && isDropdown) {
                    fmCloseSiblings(li);
                }

                fmSetOpen(li, shouldOpen);
            });
        });

        nav.classList.add('is-enhanced');
    });


    /* ---------- 5.4 Click outside (Dropdown Up) ---------- */

    if (fmNavs.length) {

        document.addEventListener('click', function (event) {

            fmNavs.forEach(function (nav) {

                if (
                    nav.classList.contains('avozova-footer-submenu-up') &&
                    !nav.contains(event.target)
                ) {
                    fmCloseAll(nav);
                }
            });
        });


        /* ---------- 5.5 Keyboard: Escape ---------- */

        document.addEventListener('keydown', function (event) {

            if (event.key !== 'Escape') {
                return;
            }

            fmNavs.forEach(function (nav) {

                const opened = nav.querySelectorAll('li.is-open');

                if (!opened.length) {
                    return;
                }

                const deepest = opened[opened.length - 1];
                const button = fmGetToggle(deepest);

                fmCloseAll(nav);

                if (button && nav.contains(document.activeElement)) {
                    button.focus();
                }
            });
        });
    }

});