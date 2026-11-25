{{-- JS for policy.partials.confirm-modal. Include inside @section('script') (after bootstrap is loaded). --}}
<script>
(function () {
    var el = document.getElementById('paConfirmModal');
    if (!el || typeof bootstrap === 'undefined') return;
    document.body.appendChild(el); // keep the fixed modal out of themed wrappers

    var modal = bootstrap.Modal.getOrCreateInstance(el);
    var pending = null;
    var themes = {
        danger:  { icon: 'fa-solid fa-triangle-exclamation', cls: 'is-danger' },
        warning: { icon: 'fa-solid fa-circle-exclamation',   cls: 'is-warning' },
        primary: { icon: 'fa-solid fa-circle-question',      cls: 'is-primary' },
        success: { icon: 'fa-solid fa-paper-plane',          cls: 'is-success' }
    };

    /**
     * Ask in the confirmation modal, then run `action(done)`; call done() to close the modal.
     * opts: { type, icon, title, message (HTML), subMessage, cancelText, confirmText, busyText }
     */
    window.paAsk = function (opts, action) {
        var t = themes[opts.type] || themes.danger;
        $(el).find('.pa-confirm').removeClass('is-danger is-warning is-primary is-success').addClass(t.cls);
        $('#paConfirmIcon').attr('class', opts.icon || t.icon);
        $('#paConfirmTitle').text(opts.title || 'Are you sure?');
        $('#paConfirmMessage').html(opts.message || '');
        $('#paConfirmSub').text(opts.subMessage || '').toggle(!!opts.subMessage);
        $('#paConfirmCancel').text(opts.cancelText || 'Cancel');
        $('#paConfirmOk').prop('disabled', false).find('span').text(opts.confirmText || 'Yes, continue');
        el.dataset.busy = opts.busyText || 'Please wait...';
        pending = action;
        modal.show();
    };

    $('#paConfirmOk').on('click', function () {
        if (!pending) return;
        var run = pending;
        pending = null;
        $(this).prop('disabled', true).find('span').text(el.dataset.busy);
        run(function () { modal.hide(); });
    });

    // <form class="js-confirm-form" data-type data-title data-message data-sub data-ok data-icon>: confirm, then submit.
    $(document).on('submit', 'form.js-confirm-form', function (e) {
        var form = this;
        if (form.dataset.confirmed === '1') return;
        e.preventDefault();
        window.paAsk({
            type: form.dataset.type || 'danger',
            icon: form.dataset.icon,
            title: form.dataset.title,
            message: form.dataset.message,
            subMessage: form.dataset.sub || false,
            confirmText: form.dataset.ok || 'Yes, continue'
        }, function () {
            form.dataset.confirmed = '1';
            form.submit();
        });
    });
})();
</script>
