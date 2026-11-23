/**
 * Global Tooltip Engine (Reusable Tippy.js Wrapper)
 * Automatically applies the application's signature theme ('custom'),
 * animation ('scale'), and top placement across all tooltips.
 */
(function (window, $) {
    'use strict';

    // 1. Set global defaults so any tippy() call automatically uses the theme
    if (typeof tippy !== 'undefined') {
        tippy.setDefaultProps({
            theme: 'custom',
            animation: 'scale',
            placement: 'top',
            arrow: true
        });
    }

    /**
     * Initializes tooltips on all matching elements inside a container.
     * Safe to call repeatedly on dynamic/AJAX rendered elements.
     *
     * @param {string|Element} [container=document] - Scope element or selector
     * @param {Object} [customOptions={}]          - Optional Tippy overrides
     */
    function initTooltips(container, customOptions) {
        if (typeof tippy === 'undefined') return;

        var root = container ? $(container)[0] : document;
        if (!root) return;

        // Select elements having data-tippy-content, data-tooltip, or .action-btn[title]
        var elements = root.querySelectorAll(
            '[data-tippy-content], [data-tooltip], .action-btn[title], [data-toggle="tooltip"][title]'
        );

        elements.forEach(function (el) {
            // Auto-convert standard title attribute to avoid browser's default tooltip clash
            if (!el.getAttribute('data-tippy-content')) {
                var title = el.getAttribute('title') || el.getAttribute('data-tooltip');
                if (title) {
                    el.setAttribute('data-tippy-content', title);
                    el.removeAttribute('title');
                }
            }

            // Only initialize if not already initialized
            if (!el._tippy && el.getAttribute('data-tippy-content')) {
                tippy(el, customOptions || {});
            }
        });
    }

    // 2. Auto-initialize on page load
    $(document).ready(function () {
        initTooltips();
    });

    // 3. Expose globally
    window.initTooltips = initTooltips;

})(window, jQuery);
