<style>
    #commonConfirmModal {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 1060 !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    #commonConfirmModal .modal-dialog {
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        margin: 0 !important;
        width: calc(100% - 32px) !important;
        max-width: 420px !important;
        min-height: 0 !important;
    }

    .modal-backdrop {
        z-index: 9 !important;
    }
</style>
{{-- Global Reusable Confirmation Modal --}}
<div class="modal fade" id="commonConfirmModal" tabindex="-1" aria-labelledby="commonConfirmTitle" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 420px;">
        <div class="modal-content" style="border-radius: 14px; border: none; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.12);">

            {{-- Accent colored top bar --}}
            <div id="commonConfirmBar" style="height: 5px; background: linear-gradient(90deg, #ef4444, #fca5a5);"></div>

            <div class="modal-body" style="padding: 26px 26px 12px;">
                <div style="display: flex; align-items: flex-start; gap: 14px;">
                    {{-- Icon Circle --}}
                    <div id="commonConfirmIconWrap" style="
                        min-width: 44px; height: 44px; border-radius: 50%;
                        background: #fef2f2; color: #ef4444;
                        display: flex; align-items: center; justify-content: center;
                        font-size: 20px;">
                        <i id="commonConfirmIcon" class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <div style="flex: 1;">
                        <h5 id="commonConfirmTitle" style="font-weight: 700; color: #1e293b; margin-bottom: 6px; font-size: 16px;">
                            Are you sure?
                        </h5>
                        <p id="commonConfirmMessage" style="font-size: 14px; color: #64748b; margin: 0; line-height: 1.6;">
                            Do you really want to proceed?
                        </p>
                        <p id="commonConfirmSubMessage" style="font-size: 13px; color: #94a3b8; margin: 6px 0 0 0;">
                            This action cannot be undone.
                        </p>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="border: none; padding: 14px 26px 24px; gap: 10px;">
                <button type="button" class="btn btn-light" id="commonConfirmCancelBtn"
                    style="border-radius: 8px; font-weight: 600; padding: 8px 18px;"
                    data-bs-dismiss="modal">
                    No, keep it
                </button>
                <button type="button" id="commonConfirmSubmitBtn"
                    style="
                        border-radius: 8px; font-weight: 600; padding: 8px 20px;
                        background: #ef4444; color: #fff; border: none;
                        cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <span id="commonConfirmSubmitText">Yes, proceed</span>
                </button>
            </div>

        </div>
    </div>
</div>