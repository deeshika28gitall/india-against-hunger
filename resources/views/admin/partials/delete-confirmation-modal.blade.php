<div
    class="admin-delete-modal"
    data-delete-modal
    hidden
    aria-hidden="true"
    style="display:none; position:fixed; inset:0; z-index:1080; align-items:center; justify-content:center; padding:1rem; opacity:0; pointer-events:none; transition:opacity 180ms ease;"
>
    <div
        class="admin-delete-modal__backdrop"
        data-delete-backdrop
        style="position:absolute; inset:0; background:rgba(15, 23, 42, 0.55); backdrop-filter:blur(10px);"
    ></div>
    <div
        class="admin-delete-modal__dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="admin-delete-modal-title"
        aria-describedby="admin-delete-modal-description"
        tabindex="-1"
        data-delete-dialog
        style="position:relative; width:min(92vw, 400px); max-width:400px; border-radius:1rem; background:#fff; box-shadow:0 24px 70px rgba(15, 23, 42, 0.28); padding:1.25rem; transform:translateY(10px) scale(0.96); opacity:0; transition:transform 180ms ease, opacity 180ms ease; outline:none;"
    >
        <div class="admin-delete-modal__icon-wrap" style="display:flex; justify-content:center; margin-bottom:0.9rem;">
            <span class="admin-delete-modal__icon" aria-hidden="true" style="width:48px; height:48px; display:inline-flex; align-items:center; justify-content:center; border-radius:999px; background:#fef2f2; color:#dc2626;">
                <svg viewBox="0 0 24 24" fill="none" style="width:22px; height:22px;">
                    <path d="M12 8v5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
                    <path d="M12 17.5h.01" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
                    <path d="M10.3 4.8 2.9 18a1.9 1.9 0 0 0 1.7 2.9h14.8a1.9 1.9 0 0 0 1.7-2.9L13.7 4.8a1.9 1.9 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
            </span>
        </div>

        <h2 class="admin-delete-modal__title" id="admin-delete-modal-title" style="margin:0 0 0.35rem; text-align:center; font-size:1.05rem; font-weight:700; color:#0f172a;">Delete Record?</h2>
        <p class="admin-delete-modal__description" id="admin-delete-modal-description" style="margin:0; text-align:center; color:#64748b; line-height:1.5; font-size:0.92rem;">
            This action cannot be undone.
        </p>

        <div class="admin-delete-modal__actions" style="display:flex; flex-wrap:wrap; gap:0.7rem; justify-content:center; margin-top:1.15rem;">
            <button type="button" class="btn btn-outline-secondary" data-delete-cancel style="min-width:110px; border-radius:0.75rem; padding-inline:1rem;">
                Cancel
            </button>
            <button type="button" class="btn btn-danger" data-delete-confirm style="min-width:110px; border-radius:0.75rem; padding-inline:1rem;">
                Delete
            </button>
        </div>
    </div>
</div>
@php
    // Critical positioning is inline so the modal cannot fall back to inline page flow.
@endphp

@push('scripts')
    <script>
        (function () {
            const modal = document.querySelector('[data-delete-modal]');
            const dialog = modal?.querySelector('[data-delete-dialog]');
            const backdrop = modal?.querySelector('[data-delete-backdrop]');
            const cancelButton = modal?.querySelector('[data-delete-cancel]');
            const confirmButton = modal?.querySelector('[data-delete-confirm]');

            if (!modal || !dialog || !backdrop || !cancelButton || !confirmButton) {
                return;
            }

            let activeForm = null;
            let activeTrigger = null;
            let focusableElements = [];
            let lastFocusedElement = null;
            let closeTimer = null;

            const getFocusableElements = () => Array.from(dialog.querySelectorAll(
                'button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )).filter((element) => element.offsetParent !== null);

            const setOpen = (isOpen) => {
                modal.hidden = !isOpen;
                modal.setAttribute('aria-hidden', String(!isOpen));
                modal.style.display = isOpen ? 'flex' : 'none';
                modal.style.opacity = isOpen ? '1' : '0';
                modal.style.pointerEvents = isOpen ? 'auto' : 'none';
                dialog.style.opacity = isOpen ? '1' : '0';
                dialog.style.transform = isOpen ? 'translateY(0) scale(1)' : 'translateY(10px) scale(0.96)';
                document.body.classList.toggle('admin-delete-modal-open', isOpen);

                if (isOpen) {
                    if (closeTimer) {
                        window.clearTimeout(closeTimer);
                        closeTimer = null;
                    }

                    focusableElements = getFocusableElements();
                    (focusableElements[0] ?? dialog).focus();
                }
            };

            const closeModal = () => {
                if (modal.hidden) {
                    return;
                }

                setOpen(false);
                closeTimer = window.setTimeout(() => {
                    modal.style.display = 'none';
                }, 180);

                confirmButton.disabled = false;
                confirmButton.textContent = 'Delete';
                activeForm = null;

                if (lastFocusedElement instanceof HTMLElement) {
                    lastFocusedElement.focus();
                } else if (activeTrigger instanceof HTMLElement) {
                    activeTrigger.focus();
                }

                activeTrigger = null;
            };

            const openModal = (form, trigger) => {
                if (!form) {
                    return;
                }

                activeForm = form;
                activeTrigger = trigger;
                lastFocusedElement = document.activeElement instanceof HTMLElement ? document.activeElement : null;
                setOpen(true);
            };

            document.addEventListener('click', (event) => {
                const trigger = event.target.closest('[data-delete-trigger]');

                if (!trigger) {
                    return;
                }

                event.preventDefault();
                const formId = trigger.dataset.deleteFormId;
                const form = formId ? document.getElementById(formId) : null;
                openModal(form, trigger);
            });

            cancelButton.addEventListener('click', closeModal);
            backdrop.addEventListener('click', closeModal);

            confirmButton.addEventListener('click', () => {
                if (!activeForm || confirmButton.disabled) {
                    return;
                }

                confirmButton.disabled = true;
                confirmButton.textContent = 'Deleting...';
                activeForm.submit();
            });

            document.addEventListener('keydown', (event) => {
                if (modal.hidden) {
                    return;
                }

                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeModal();
                    return;
                }

                if (event.key !== 'Tab') {
                    return;
                }

                focusableElements = getFocusableElements();

                if (!focusableElements.length) {
                    event.preventDefault();
                    return;
                }

                const first = focusableElements[0];
                const last = focusableElements[focusableElements.length - 1];
                const active = document.activeElement;

                if (event.shiftKey && active === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && active === last) {
                    event.preventDefault();
                    first.focus();
                }
            });
        })();
    </script>
@endpush
