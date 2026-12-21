<?php
/**
 * File: inc/shared/avozova-icons.php
 *
 * Avozova Theme - Customizer Icons Library
 *
 * The single source of every icon used in the Customizer.
 * Each icon is its own function that RETURNS an SVG string.
 * Other components (Radio Card, Boxes, Social Drawer, ...) never keep SVG of
 * their own; they ask this file by icon name:
 *
 *   avozova_get_icon( 'left-sidebar' );
 *
 * The free theme keeps the Customizer UI / layout icons, the contact and
 * utility icons and the 5 main social logos. More brand icons are added by
 * Avozova Pro through these filters:
 *
 *   avozova_icon_aliases        - alias => real icon name
 *   avozova_picker_icon_names   - names shown in the Icon Picker
 *   avozova_icon_search_terms   - icon name => extra search words
 *   avozova_icon_labels         - icon name => human readable label
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
 * 1. THIRD-PARTY ICON LICENSE NOTICES
 * ========================================================= */

/*
 * This file includes icons derived from open-source icon
 * libraries, distributed under their respective licenses.
 *
 * ---------------------------------------------------------
 * Simple Icons - CC0 1.0 Universal (Public Domain Dedication)
 * https://github.com/simple-icons/simple-icons
 *
 * Used for the brand / social logos. The icon artwork is CC0, but
 * each logo remains a trademark of its respective owner and its use
 * is subject to that owner's brand guidelines.
 *
 * ---------------------------------------------------------
 * Feather Icons - MIT License
 * Copyright (c) 2013-2023 Cole Bemis
 *
 * Permission is hereby granted, free of charge, to any person
 * obtaining a copy of this software and associated
 * documentation files (the "Software"), to deal in the Software
 * without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense,
 * and/or sell copies of the Software, and to permit persons to
 * whom the Software is furnished to do so, subject to the
 * following conditions:
 *
 * The above copyright notice and this permission notice shall
 * be included in all copies or substantial portions of the
 * Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY
 * KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE
 * WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR
 * PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR
 * COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR
 * OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE
 * SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 *
 * ---------------------------------------------------------
 * Lucide Icons - ISC License
 * Copyright (c) for portions of Lucide are held by Cole Bemis
 * 2013-2022 as part of Feather (MIT). All other copyright (c)
 * for Lucide are held by Lucide Contributors 2022.
 *
 * Permission to use, copy, modify, and/or distribute this
 * software for any purpose with or without fee is hereby
 * granted, provided that the above copyright notice and this
 * permission notice appear in all copies.
 *
 * THE SOFTWARE IS PROVIDED "AS IS" AND THE AUTHOR DISCLAIMS ALL
 * WARRANTIES WITH REGARD TO THIS SOFTWARE INCLUDING ALL IMPLIED
 * WARRANTIES OF MERCHANTABILITY AND FITNESS. IN NO EVENT SHALL
 * THE AUTHOR BE LIABLE FOR ANY SPECIAL, DIRECT, INDIRECT, OR
 * CONSEQUENTIAL DAMAGES OR ANY DAMAGES WHATSOEVER RESULTING FROM
 * LOSS OF USE, DATA OR PROFITS, WHETHER IN AN ACTION OF
 * CONTRACT, NEGLIGENCE OR OTHER TORTIOUS ACTION, ARISING OUT OF
 * OR IN CONNECTION WITH THE USE OR PERFORMANCE OF THIS SOFTWARE.
 */

/* =========================================================
 * 2. GENERAL UI & SYSTEM ICONS
 * ========================================================= */

if ( ! function_exists( 'avozova_get_gear_icon_svg' ) ) {
    function avozova_get_gear_icon_svg() {
        return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>';
    }
}

if ( ! function_exists( 'avozova_get_eye_icon_svg' ) ) {
    function avozova_get_eye_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    }
}

if ( ! function_exists( 'avozova_get_cross_icon_svg' ) ) {
    function avozova_get_cross_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M12 4L4 12M4 4L12 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_drawer_gear_icon_svg' ) ) {
    function avozova_get_drawer_gear_icon_svg() {
        return avozova_get_gear_icon_svg();
    }
}

if ( ! function_exists( 'avozova_get_drag_handle_icon_svg' ) ) {
    function avozova_get_drag_handle_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M8 6a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm0 6a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm0 6a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm10-12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm0 6a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm0 6a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/></svg>';
    }
}

/* =========================================================
 * 3. SIDEBAR & LAYOUT ICONS
 * ========================================================= */

if ( ! function_exists( 'avozova_get_no_sidebar_icon_svg' ) ) {
    function avozova_get_no_sidebar_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="4" y="4" width="28" height="18" rx="2" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_left_sidebar_icon_svg' ) ) {
    function avozova_get_left_sidebar_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="4" y="4" width="8" height="18" rx="1.5" fill="currentColor"/><rect x="14" y="4" width="18" height="18" rx="1.5" fill="currentColor" fill-opacity="0.5"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_right_sidebar_icon_svg' ) ) {
    function avozova_get_right_sidebar_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="4" y="4" width="18" height="18" rx="1.5" fill="currentColor" fill-opacity="0.5"/><rect x="24" y="4" width="8" height="18" rx="1.5" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_bottom_sidebar_icon_svg' ) ) {
    function avozova_get_bottom_sidebar_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="4" y="4" width="28" height="11" rx="1.5" fill="currentColor" fill-opacity="0.5"/><rect x="4" y="16" width="28" height="6" rx="1.5" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_both_sidebars_icon_svg' ) ) {
    function avozova_get_both_sidebars_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="4" y="4" width="7" height="18" rx="1.5" fill="currentColor"/><rect x="13" y="4" width="10" height="18" rx="1.5" fill="currentColor" fill-opacity="0.5"/><rect x="25" y="4" width="7" height="18" rx="1.5" fill="currentColor"/></svg>';
    }
}

/* =========================================================
 * 4. COLUMN & CONTAINER ICONS
 * ========================================================= */

if ( ! function_exists( 'avozova_get_columns_1_icon_svg' ) ) {
    function avozova_get_columns_1_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="6" y="5" width="24" height="16" rx="1" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_columns_2_icon_svg' ) ) {
    function avozova_get_columns_2_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="5" y="5" width="12" height="16" rx="1" fill="currentColor"/><rect x="19" y="5" width="12" height="16" rx="1" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_columns_3_icon_svg' ) ) {
    function avozova_get_columns_3_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="4" y="5" width="8" height="16" rx="1" fill="currentColor"/><rect x="14" y="5" width="8" height="16" rx="1" fill="currentColor"/><rect x="24" y="5" width="8" height="16" rx="1" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_columns_4_icon_svg' ) ) {
    function avozova_get_columns_4_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="3" y="5" width="6" height="16" rx="1" fill="currentColor"/><rect x="11" y="5" width="6" height="16" rx="1" fill="currentColor"/><rect x="19" y="5" width="6" height="16" rx="1" fill="currentColor"/><rect x="27" y="5" width="6" height="16" rx="1" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_columns_2x2_icon_svg' ) ) {
    function avozova_get_columns_2x2_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="4" y="4" width="13" height="8" rx="1" fill="currentColor"/><rect x="19" y="4" width="13" height="8" rx="1" fill="currentColor"/><rect x="4" y="14" width="13" height="8" rx="1" fill="currentColor"/><rect x="19" y="14" width="13" height="8" rx="1" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_container_default_icon_svg' ) ) {
    function avozova_get_container_default_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="6" y="4" width="24" height="18" rx="1.5" fill="currentColor" fill-opacity="0.5"/><rect x="6" y="4" width="24" height="5" rx="1.5" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_container_normal_icon_svg' ) ) {
    function avozova_get_container_normal_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="6" y="4" width="24" height="18" rx="1.5" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_container_full_icon_svg' ) ) {
    function avozova_get_container_full_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="0" y="4" width="36" height="18" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_container_fluid_icon_svg' ) ) {
    function avozova_get_container_fluid_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="2" y="4" width="32" height="18" rx="1.5" fill="currentColor" fill-opacity="0.5"/><rect x="2" y="11" width="32" height="4" fill="currentColor"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_container_narrow_icon_svg' ) ) {
    function avozova_get_container_narrow_icon_svg() {
        return '<svg width="36" height="26" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><rect width="36" height="26" rx="3" fill="currentColor" fill-opacity="0.15"/><rect x="11" y="4" width="14" height="18" rx="1.5" fill="currentColor"/></svg>';
    }
}

/* =========================================================
 * 5. SOCIAL MEDIA & BRAND ICONS (real logos - Simple Icons, CC0)
 * ---------------------------------------------------------
 * The free theme keeps the 5 main networks only.
 * All other brand logos live in Avozova Pro
 * (avozova-pro/inc/shared/avozova-icons.php).
 * ========================================================= */

if ( ! function_exists( 'avozova_get_social_facebook_icon_svg' ) ) {
    function avozova_get_social_facebook_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_social_x_icon_svg' ) ) {
    function avozova_get_social_x_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_social_instagram_icon_svg' ) ) {
    function avozova_get_social_instagram_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_social_youtube_icon_svg' ) ) {
    function avozova_get_social_youtube_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_social_linkedin_icon_svg' ) ) {
    function avozova_get_social_linkedin_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>';
    }
}

/* =========================================================
 * 6. CONTACT & UTILITY ICONS
 * ========================================================= */

if ( ! function_exists( 'avozova_get_mail_icon_svg' ) ) {
    function avozova_get_mail_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>';
    }
}

if ( ! function_exists( 'avozova_get_phone_icon_svg' ) ) {
    function avozova_get_phone_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>';
    }
}

if ( ! function_exists( 'avozova_get_globe_icon_svg' ) ) {
    function avozova_get_globe_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>';
    }
}

if ( ! function_exists( 'avozova_get_map_pin_icon_svg' ) ) {
    function avozova_get_map_pin_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>';
    }
}

if ( ! function_exists( 'avozova_get_user_icon_svg' ) ) {
    function avozova_get_user_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>';
    }
}

if ( ! function_exists( 'avozova_get_star_icon_svg' ) ) {
    function avozova_get_star_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>';
    }
}

if ( ! function_exists( 'avozova_get_heart_icon_svg' ) ) {
    function avozova_get_heart_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>';
    }
}

if ( ! function_exists( 'avozova_get_shopping_cart_icon_svg' ) ) {
    function avozova_get_shopping_cart_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>';
    }
}

if ( ! function_exists( 'avozova_get_share_icon_svg' ) ) {
    function avozova_get_share_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>';
    }
}

if ( ! function_exists( 'avozova_get_link_icon_svg' ) ) {
    function avozova_get_link_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>';
    }
}

if ( ! function_exists( 'avozova_get_calendar_icon_svg' ) ) {
    function avozova_get_calendar_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>';
    }
}

if ( ! function_exists( 'avozova_get_clock_icon_svg' ) ) {
    function avozova_get_clock_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>';
    }
}

if ( ! function_exists( 'avozova_get_download_icon_svg' ) ) {
    function avozova_get_download_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>';
    }
}

if ( ! function_exists( 'avozova_get_upload_icon_svg' ) ) {
    function avozova_get_upload_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>';
    }
}

if ( ! function_exists( 'avozova_get_check_icon_svg' ) ) {
    function avozova_get_check_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="20 6 9 17 4 12"></polyline></svg>';
    }
}

if ( ! function_exists( 'avozova_get_arrow_up_icon_svg' ) ) {
    function avozova_get_arrow_up_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>';
    }
}

if ( ! function_exists( 'avozova_get_chevron_up_icon_svg' ) ) {
    function avozova_get_chevron_up_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="18 15 12 9 6 15"></polyline></svg>';
    }
}

if ( ! function_exists( 'avozova_get_info_icon_svg' ) ) {
    function avozova_get_info_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>';
    }
}

if ( ! function_exists( 'avozova_get_help_icon_svg' ) ) {
    function avozova_get_help_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';
    }
}

/* =========================================================
 * 7. ARROW ICONS
 * ---------------------------------------------------------
 * Basic arrows for free features (Read More button ...).
 * The first four are the Read More arrows, kept exactly as
 * they were drawn. More arrow directions live in Avozova Pro.
 * ========================================================= */

if ( ! function_exists( 'avozova_get_arrow_right_icon_svg' ) ) {
    function avozova_get_arrow_right_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_arrow_long_right_icon_svg' ) ) {
    function avozova_get_arrow_long_right_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12h20M16 6l6 6-6 6"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_chevrons_right_icon_svg' ) ) {
    function avozova_get_chevrons_right_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l6 6-6 6M13 6l6 6-6 6"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_chevron_right_icon_svg' ) ) {
    function avozova_get_chevron_right_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6"/></svg>';
    }
}

if ( ! function_exists( 'avozova_get_arrow_left_icon_svg' ) ) {
    function avozova_get_arrow_left_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>';
    }
}

if ( ! function_exists( 'avozova_get_arrow_up_right_icon_svg' ) ) {
    function avozova_get_arrow_up_right_icon_svg() {
        return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>';
    }
}

/* =========================================================
 * 8. ICON LOOKUP, PICKER LIST & SVG SAFETY
 * ========================================================= */

/**
 * Alternative names that point to an existing icon.
 * 'x-twitter' is the network slug used by the old Social Icons repeater.
 * Avozova Pro adds the aliases of its own icons through the
 * 'avozova_icon_aliases' filter.
 *
 * @return array alias => real icon name.
 */
if ( ! function_exists( 'avozova_get_icon_aliases' ) ) {
	function avozova_get_icon_aliases() {
		$aliases = array(
			'close'     => 'cross',
			'x-twitter' => 'x',
		);

		return (array) apply_filters( 'avozova_icon_aliases', $aliases );
	}
}

/**
 * Turn an icon name or alias into the real icon name.
 *
 * @param string $icon_name Icon name or alias.
 * @return string Sanitized real icon name (empty when the input is not a string).
 */
if ( ! function_exists( 'avozova_resolve_icon_alias' ) ) {
	function avozova_resolve_icon_alias( $icon_name ) {
		if ( ! is_string( $icon_name ) ) {
			return '';
		}

		$icon_name = sanitize_key( $icon_name );
		$aliases   = avozova_get_icon_aliases();

		return isset( $aliases[ $icon_name ] ) ? $aliases[ $icon_name ] : $icon_name;
	}
}

/**
 * Retrieve any icon SVG string by its registered name.
 *
 * Icons added by Avozova Pro are found here too, because Pro defines
 * functions with the same naming pattern.
 *
 * @param string $icon_name The name/slug (or alias) of the icon.
 * @return string The SVG markup or empty string if not found.
 */
if ( ! function_exists( 'avozova_get_icon' ) ) {
	function avozova_get_icon( $icon_name ) {
		$icon_name = avozova_resolve_icon_alias( $icon_name );

		if ( '' === $icon_name ) {
			return '';
		}

		$slug = str_replace( '-', '_', $icon_name );

		// Direct function mapping check.
		$function_name = 'avozova_get_' . $slug . '_icon_svg';
		if ( function_exists( $function_name ) ) {
			return $function_name();
		}

		// Check if it's a social brand icon.
		$social_func = 'avozova_get_social_' . $slug . '_icon_svg';
		if ( function_exists( $social_func ) ) {
			return $social_func();
		}

		return '';
	}
}

/**
 * Names shown in the Icon Picker, in display order.
 * Layout / UI icons (sidebars, columns, gear, eye ...) are deliberately NOT here.
 * Avozova Pro adds its brand icons through the 'avozova_picker_icon_names' filter.
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_picker_icon_names' ) ) {
	function avozova_get_picker_icon_names() {
		$names = array(
			'facebook',
			'x',
			'instagram',
			'youtube',
			'linkedin',
			'mail',
			'phone',
			'globe',
			'map-pin',
			'user',
			'star',
			'heart',
			'shopping-cart',
			'share',
			'link',
			'calendar',
			'clock',
			'download',
			'upload',
			'check',
			'info',
			'help',
			'arrow-right',
			'arrow-long-right',
			'chevron-right',
			'chevrons-right',
			'arrow-left',
			'arrow-up-right',
		);

		return (array) apply_filters( 'avozova_picker_icon_names', $names );
	}
}

/**
 * All icons the Icon Picker can show: array( 'name' => '<svg ...>' ).
 *
 * @return array
 */
if ( ! function_exists( 'avozova_get_all_icons' ) ) {
	function avozova_get_all_icons() {
		$icons = array();

		foreach ( avozova_get_picker_icon_names() as $name ) {
			$svg = avozova_get_icon( $name );

			if ( '' !== $svg ) {
				$icons[ $name ] = $svg;
			}
		}

		return $icons;
	}
}

/**
 * Extra search words so people can find icons by other names.
 * Avozova Pro adds words for its icons through the
 * 'avozova_icon_search_terms' filter.
 *
 * @return array icon name => extra words.
 */
if ( ! function_exists( 'avozova_get_icon_search_terms' ) ) {
	function avozova_get_icon_search_terms() {
		$terms = array(
			'x'                => 'twitter',
			'mail'             => 'email envelope',
			'phone'            => 'call telephone mobile',
			'map-pin'          => 'location address place',
			'globe'            => 'website web internet',
			'shopping-cart'    => 'cart shop store',
			'link'             => 'url chain',
			'arrow-right'      => 'next more read',
			'arrow-long-right' => 'next more read',
			'chevron-right'    => 'next',
			'chevrons-right'   => 'double next',
			'arrow-left'       => 'previous back',
			'arrow-up-right'   => 'external open',
		);

		return (array) apply_filters( 'avozova_icon_search_terms', $terms );
	}
}

/**
 * Human readable name of every icon in the picker.
 *
 * Brand names are proper names and are not translated. Generic words are.
 * Avozova Pro adds the labels of its icons through the
 * 'avozova_icon_labels' filter.
 *
 * @return array icon name => label.
 */
if ( ! function_exists( 'avozova_get_icon_labels' ) ) {
	function avozova_get_icon_labels() {
		static $labels = null;

		if ( null === $labels ) {
			$labels = array(
				'facebook'         => 'Facebook',
				'x'                => 'X',
				'instagram'        => 'Instagram',
				'youtube'          => 'YouTube',
				'linkedin'         => 'LinkedIn',
				'mail'             => __( 'Mail', 'avozova' ),
				'phone'            => __( 'Phone', 'avozova' ),
				'globe'            => __( 'Globe', 'avozova' ),
				'map-pin'          => __( 'Map Pin', 'avozova' ),
				'user'             => __( 'User', 'avozova' ),
				'star'             => __( 'Star', 'avozova' ),
				'heart'            => __( 'Heart', 'avozova' ),
				'shopping-cart'    => __( 'Shopping Cart', 'avozova' ),
				'share'            => __( 'Share', 'avozova' ),
				'link'             => __( 'Link', 'avozova' ),
				'calendar'         => __( 'Calendar', 'avozova' ),
				'clock'            => __( 'Clock', 'avozova' ),
				'download'         => __( 'Download', 'avozova' ),
				'upload'           => __( 'Upload', 'avozova' ),
				'check'            => __( 'Check', 'avozova' ),
				'info'             => __( 'Info', 'avozova' ),
				'help'             => __( 'Help', 'avozova' ),
				'arrow-right'      => __( 'Arrow Right', 'avozova' ),
				'arrow-long-right' => __( 'Long Arrow Right', 'avozova' ),
				'chevron-right'    => __( 'Chevron Right', 'avozova' ),
				'chevrons-right'   => __( 'Chevrons Right', 'avozova' ),
				'arrow-left'       => __( 'Arrow Left', 'avozova' ),
				'arrow-up-right'   => __( 'Arrow Up Right', 'avozova' ),
			);

			$labels = (array) apply_filters( 'avozova_icon_labels', $labels );
		}

		return $labels;
	}
}

/**
 * Human readable name for an icon slug (or alias).
 *
 * Layout / UI icons are not in the picker and have no entry in the label
 * list: their slug is turned into words (left-sidebar -> Left Sidebar).
 *
 * @param string $name Icon slug or alias.
 * @return string
 */
if ( ! function_exists( 'avozova_get_icon_label' ) ) {
	function avozova_get_icon_label( $name ) {
		$name   = avozova_resolve_icon_alias( $name );
		$labels = avozova_get_icon_labels();

		if ( isset( $labels[ $name ] ) ) {
			return $labels[ $name ];
		}

		return ucwords( str_replace( array( '-', '_' ), ' ', $name ) );
	}
}

/**
 * Clean user supplied SVG code. Keeps drawing tags and presentation
 * attributes only: no <script>, no on* handlers, no external links.
 *
 * @param string $svg Raw SVG code.
 * @return string Safe SVG markup (may be empty).
 */
if ( ! function_exists( 'avozova_kses_svg' ) ) {
	function avozova_kses_svg( $svg ) {
		if ( ! is_string( $svg ) || '' === trim( $svg ) ) {
			return '';
		}

		$shape_attrs = array(
			'd'                 => true,
			'fill'              => true,
			'fill-rule'         => true,
			'fill-opacity'      => true,
			'clip-rule'         => true,
			'stroke'            => true,
			'stroke-width'      => true,
			'stroke-linecap'    => true,
			'stroke-linejoin'   => true,
			'stroke-miterlimit' => true,
			'stroke-opacity'    => true,
			'opacity'           => true,
			'transform'         => true,
			'cx'                => true,
			'cy'                => true,
			'r'                 => true,
			'rx'                => true,
			'ry'                => true,
			'x'                 => true,
			'y'                 => true,
			'x1'                => true,
			'x2'                => true,
			'y1'                => true,
			'y2'                => true,
			'width'             => true,
			'height'            => true,
			'points'            => true,
		);

		$allowed = array(
			'svg'      => array(
				'xmlns'           => true,
				'width'           => true,
				'height'          => true,
				'viewbox'         => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'role'            => true,
				'aria-hidden'     => true,
				'focusable'       => true,
				'class'           => true,
			),
			'g'        => $shape_attrs,
			'path'     => $shape_attrs,
			'circle'   => $shape_attrs,
			'ellipse'  => $shape_attrs,
			'rect'     => $shape_attrs,
			'line'     => $shape_attrs,
			'polyline' => $shape_attrs,
			'polygon'  => $shape_attrs,
			'title'    => array(),
		);

		$clean = wp_kses( $svg, $allowed );

		// Must still contain an <svg> wrapper to be a usable icon.
		if ( false === stripos( $clean, '<svg' ) ) {
			return '';
		}

		return $clean;
	}
}

/**
 * Turn saved icon data ( array( 'type' => 'library'|'custom', 'value' => ... )
 * or its JSON string ) into SVG markup that is safe to print.
 *
 * @param array|string $icon Saved icon data.
 * @return string
 */
if ( ! function_exists( 'avozova_get_icon_from_data' ) ) {
	function avozova_get_icon_from_data( $icon ) {
		if ( is_string( $icon ) ) {
			$decoded = json_decode( $icon, true );
			$icon    = is_array( $decoded ) ? $decoded : array(
				'type'  => 'library',
				'value' => $icon,
			);
		}

		if ( ! is_array( $icon ) ) {
			return '';
		}

		$type  = isset( $icon['type'] ) ? $icon['type'] : 'library';
		$value = isset( $icon['value'] ) ? $icon['value'] : '';

		if ( 'custom' === $type ) {
			return avozova_kses_svg( $value );
		}

		return avozova_get_icon( $value );
	}
}