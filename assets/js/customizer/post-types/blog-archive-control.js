/**
 * File: assets/js/customizer/post-types/blog-archive-control.js
 */
document.addEventListener('DOMContentLoaded', function() {
    // Gear Button Click to Toggle Sub-Options Drawer
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.avozova-row-gear')) {
            const btn = e.target.closest('.avozova-row-gear');
            const container = btn.closest('.avozova-toggle-row-container');
            const drawer = container.querySelector('.avozova-sub-options-drawer');

            if (drawer.style.display === 'none') {
                drawer.style.display = 'block';
                btn.classList.add('active');
            } else {
                drawer.style.display = 'none';
                btn.classList.remove('active');
            }
        }
    });

    // Radio Cards Switcher
    document.body.addEventListener('change', function(e) {
        if (e.target.matches('.avozova-radio-card input[type="radio"]')) {
            const grid = e.target.closest('.avozova-radio-cards-grid');
            if (grid) {
                grid.querySelectorAll('.avozova-radio-card').forEach(card => {
                    card.classList.remove('active');
                });
                e.target.closest('.avozova-radio-card').classList.add('active');
            }
        }

        if (e.target.matches('.avozova-radio-btn input[type="radio"]')) {
            const group = e.target.closest('.avozova-radio-button-group');
            if (group) {
                group.querySelectorAll('.avozova-radio-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                e.target.closest('.avozova-radio-btn').classList.add('active');
            }
        }
    });

    // Predefined Ratio Buttons Active State Handler
    document.body.addEventListener('click', function(e) {
        if (e.target.matches('.avozova-predefined-ratios .button-small')) {
            e.preventDefault();
            const parent = e.target.closest('.avozova-predefined-ratios');
            if (parent) {
                parent.querySelectorAll('.button-small').forEach(btn => {
                    btn.classList.remove('active');
                });
                e.target.classList.add('active');
            }
        }
    });

    // Number Stepper Plus/Minus
    document.body.addEventListener('click', function(e) {
        if (e.target.matches('.avozova-stepper-btn')) {
            const wrapper = e.target.closest('.avozova-stepper-wrapper');
            const input = wrapper.querySelector('.avozova-stepper-input');
            let val = parseInt(input.value) || 0;

            if (e.target.classList.contains('avozova-plus')) {
                val++;
            } else if (e.target.classList.contains('avozova-minus')) {
                val = Math.max(1, val - 1);
            }

            input.value = val;
            const event = new Event('change', { bubbles: true });
            input.dispatchEvent(event);
        }
    });
});
