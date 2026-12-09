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
        },
        acknowledge: {
            className: 'action-btn-success',
            icon: 'fa-solid fa-check-double',
            defaultTooltip: 'Acknowledge'
        },
        sync: {
            className: 'action-btn-warning',
            icon: 'fa-solid fa-rotate',
            defaultTooltip: 'Sync to Service Book'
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

        var className = ['action-btn', typeDef.className, options.className].filter(Boolean).join(' ');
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

    /**
     * Global Confirmation Modal Helper
     *
     * @param {Object} options
     * @param {string} [options.title='Are you sure?']
     * @param {string} [options.message='Do you really want to proceed?']
     * @param {string|boolean} [options.subMessage='This action cannot be undone.']
     * @param {string} [options.confirmText='Yes, proceed']
     * @param {string} [options.cancelText='No, keep it']
     * @param {string} [options.type='danger'] - 'danger' | 'warning' | 'primary'
     * @param {function(modal, submitBtn)} options.onConfirm - Callback triggered on confirm click
     */
    function showConfirmModal(options) {
        options = options || {};
        var modalEl = document.getElementById('commonConfirmModal');
        if (!modalEl || typeof bootstrap === 'undefined') return;

        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);

        // Dynamic Elements
        var titleEl = document.getElementById('commonConfirmTitle');
        var msgEl = document.getElementById('commonConfirmMessage');
        var subMsgEl = document.getElementById('commonConfirmSubMessage');
        var cancelBtn = document.getElementById('commonConfirmCancelBtn');
        var submitText = document.getElementById('commonConfirmSubmitText');
        var submitBtn = document.getElementById('commonConfirmSubmitBtn');
        var barEl = document.getElementById('commonConfirmBar');
        var iconWrap = document.getElementById('commonConfirmIconWrap');
        var iconEl = document.getElementById('commonConfirmIcon');

        if (titleEl) titleEl.textContent = options.title || 'Are you sure?';
        if (msgEl) msgEl.innerHTML = options.message || 'Do you really want to proceed?';

        if (subMsgEl) {
            if (options.subMessage === false) {
                subMsgEl.style.display = 'none';
            } else {
                subMsgEl.textContent = options.subMessage || 'This action cannot be undone.';
                subMsgEl.style.display = '';
            }
        }

        if (cancelBtn) cancelBtn.textContent = options.cancelText || 'No, keep it';
        if (submitText) submitText.textContent = options.confirmText || 'Yes, proceed';

        // Color theme
        var type = options.type || 'danger';
        var themeColors = {
            danger: { bar: 'linear-gradient(90deg, #ef4444, #fca5a5)', bg: '#fef2f2', fg: '#ef4444', btn: '#ef4444', icon: 'fa-solid fa-triangle-exclamation' },
            warning: { bar: 'linear-gradient(90deg, #f59e0b, #fde68a)', bg: '#fffbeb', fg: '#f59e0b', btn: '#f59e0b', icon: 'fa-solid fa-circle-exclamation' },
            primary: { bar: 'linear-gradient(90deg, #3b82f6, #93c5fd)', bg: '#eff6ff', fg: '#3b82f6', btn: '#3b82f6', icon: 'fa-solid fa-circle-question' }
        };
        var currentTheme = themeColors[type] || themeColors.danger;

        if (barEl) barEl.style.background = currentTheme.bar;
        if (iconWrap) {
            iconWrap.style.background = currentTheme.bg;
            iconWrap.style.color = currentTheme.fg;
        }
        if (iconEl) iconEl.className = options.icon || currentTheme.icon;
        if (submitBtn) {
            submitBtn.style.background = currentTheme.btn;
            submitBtn.disabled = false;
        }

        // Replace button with clone to clear any previous event listeners safely
        if (submitBtn) {
            var newSubmitBtn = submitBtn.cloneNode(true);
            submitBtn.parentNode.replaceChild(newSubmitBtn, submitBtn);

            newSubmitBtn.addEventListener('click', function () {
                if (typeof options.onConfirm === 'function') {
                    options.onConfirm(modal, newSubmitBtn);
                } else {
                    modal.hide();
                }
            });
        }

        modal.show();
    }

    // Export globally
    window.ActionButton = {
        create: renderButton,
        group: renderGroup,
        register: registerType,
        types: buttonRegistry,
        confirm: showConfirmModal
    };

    window.showConfirmModal = showConfirmModal;

})(window);
