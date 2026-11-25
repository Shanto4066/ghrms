{{-- Shared confirmation modal for Policy & Advisory admin pages. Pair with policy.partials.confirm-js. --}}
<style>
    .pa-confirm { --pc: #dc2626; --pc-soft: #fef2f2; background: var(--pa-surface); color: var(--pa-text); border: 0; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,.15); }
    .pa-confirm.is-warning { --pc: #d97706; --pc-soft: #fffbeb; }
    .pa-confirm.is-primary { --pc: #2563eb; --pc-soft: #eff6ff; }
    .pa-confirm.is-success { --pc: #15803d; --pc-soft: #dcfce7; }
    html.dark .pa-confirm { --pc-soft: rgba(255,255,255,.08); }
    .pa-confirm-bar { height: 5px; background: var(--pc); }
    .pa-confirm-icon { flex: 0 0 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; background: var(--pc-soft); color: var(--pc); }
    .pa-confirm-ok, .pa-confirm-ok:hover { background: var(--pc); border-color: var(--pc); color: #fff; }
</style>

<div class="modal fade pa-scope" id="paConfirmModal" tabindex="-1" aria-labelledby="paConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px">
        <div class="modal-content pa-confirm is-danger">
            <div class="pa-confirm-bar"></div>
            <div class="modal-body d-flex gap-3" style="padding:24px 24px 10px">
                <div class="pa-confirm-icon"><i id="paConfirmIcon" class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1" id="paConfirmTitle" style="font-size:16px">Are you sure?</h5>
                    <p class="mb-0" id="paConfirmMessage" style="font-size:14px;line-height:1.6"></p>
                    <p class="mb-0 mt-2 text-muted" id="paConfirmSub" style="font-size:13px"></p>
                </div>
            </div>
            <div class="modal-footer border-0 gap-2" style="padding:12px 24px 22px">
                <button type="button" class="pa-btn" id="paConfirmCancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="pa-btn pa-confirm-ok" id="paConfirmOk"><span>Yes, continue</span></button>
            </div>
        </div>
    </div>
</div>
