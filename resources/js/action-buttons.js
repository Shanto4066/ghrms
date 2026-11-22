/**
 * ActionButton Builder
 * Central registry for generating styled action buttons with icons, tooltips, and click events.
 */
(function (window) {
    'use strict';

    // 1. Registry of predefined button types and their defaults
    var buttonRegistry = {
        statement: {
            className: 'action-btn-statement',
            icon: 'fa-regular fa-file-lines',
            defaultTooltip: 'Statement'
        },
        view: {
            className: 'action-btn-view',
            icon: 'fa-regular fa-eye',
            defaultTooltip: 'View'
        },
        config: {
            className: 'action-btn-view',
            icon: 'fa-solid fa-gear',
            defaultTooltip: 'Configure'
        },
        edit: {
            className: 'action-btn-edit',
            icon: 'fa-regular fa-pen-to-square',
            defaultTooltip: 'Edit'
        },
        delete: {
            className: 'action-btn-delete',
            icon: 'fa-regular fa-trash-can',
            defaultTooltip: 'Delete'
        },
        status: {
            className: 'action-btn-status',
            icon: 'fa-solid fa-toggle-on',
            defaultTooltip: 'Change Status'
        },
        approve: {
            className: 'action-btn-success',
            icon: 'fa-solid fa-check',
            defaultTooltip: 'Approve'
        }
    };

    /**
     * Builds a single action button HTML string.
     *
     * @param {Object} options
     * @param {string} options.type - Predefined type name ('edit', 'delete', 'statement', etc.)
     * @param {string} [options.className] - Extra/override class names
     * @param {string} [options.icon] - FontAwesome icon class
     * @param {string} [options.tooltip] - Tooltip text (for Tippy.js)
     * @param {string} [options.href='#'] - Link URL
     * @param {string} [options.onClick] - JavaScript onclick expression
     * @param {string} [options.attr] - Additional custom HTML attributes
     * @returns {string} HTML string
     */
    function renderButton(options) {
        if (!options) return '';
        var typeDef = buttonRegistry[options.type] || {};

        var className = 'action-btn ' + (options.className || typeDef.className || '');
        var icon = options.icon || typeDef.icon || 'fa-solid fa-circle';
        var tooltip = options.tooltip || typeDef.defaultTooltip || '';
        var href = options.href || '#';
        var onClick = options.onClick ? `onclick="${options.onClick}"` : '';
        var extraAttr = options.attr || '';

        return `<a href="${href}" class="${className}" data-tippy-content="${tooltip}" aria-label="${tooltip}" ${onClick} ${extraAttr}><i class="${icon}"></i></a>`;
    }

    /**
     * Builds a container group containing multiple buttons.
     *
     * @param {Array<Object>} buttons - Array of button options
     * @returns {string} HTML string
     */
    function renderGroup(buttons) {
        if (!Array.isArray(buttons)) return '';
        var html = '<div class="action-group">';
        buttons.forEach(function (btn) {
            if (btn) html += renderButton(btn);
        });
        html += '</div>';
        return html;
    }

    /**
     * Allows registering or overriding any custom button type dynamically.
     *
     * @param {string} name - Button type name
     * @param {Object} config - { className, icon, defaultTooltip }
     */
    function registerType(name, config) {
        buttonRegistry[name] = config;
    }

    // Export globally
    window.ActionButton = {
        create: renderButton,
        group: renderGroup,
        register: registerType,
        types: buttonRegistry
    };

})(window);
