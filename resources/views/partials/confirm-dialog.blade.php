<div class="modal fade gh-confirm-modal" id="ghConfirmModal" tabindex="-1" aria-labelledby="ghConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="gh-confirm-body">
                <div class="gh-confirm-icon is-danger" id="ghConfirmIconWrap" aria-hidden="true">
                    <i class="fas fa-triangle-exclamation" id="ghConfirmIcon"></i>
                </div>
                <h5 class="gh-confirm-title" id="ghConfirmTitle">Are you sure?</h5>
                <p class="gh-confirm-message" id="ghConfirmMessage">This action cannot be undone.</p>
                <div class="gh-confirm-note" id="ghConfirmNote" hidden></div>
            </div>
            <div class="gh-confirm-actions">
                <button type="button" class="btn btn-outline-secondary" id="ghConfirmCancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="ghConfirmAccept">Confirm</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var modalElement = document.getElementById('ghConfirmModal');
        if (!modalElement || !window.bootstrap) return;

        var modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        var titleElement = document.getElementById('ghConfirmTitle');
        var messageElement = document.getElementById('ghConfirmMessage');
        var noteElement = document.getElementById('ghConfirmNote');
        var iconWrap = document.getElementById('ghConfirmIconWrap');
        var iconElement = document.getElementById('ghConfirmIcon');
        var acceptButton = document.getElementById('ghConfirmAccept');
        var cancelButton = document.getElementById('ghConfirmCancel');

        var pendingAction = null;
        var pendingVariant = 'danger';

        var defaults = {
            danger: { icon: 'fa-triangle-exclamation', button: 'btn btn-danger' },
            warning: { icon: 'fa-circle-exclamation', button: 'btn btn-warning text-dark' },
            success: { icon: 'fa-circle-check', button: 'btn btn-success' },
            primary: { icon: 'fa-circle-info', button: 'btn btn-primary' },
        };

        function read(element, name, fallback) {
            var value = element.getAttribute(name);
            return value !== null && value !== '' ? value : fallback;
        }

        function openConfirmation(element, action) {
            var variant = read(element, 'data-confirm-variant', 'danger');
            if (!defaults[variant]) variant = 'danger';

            pendingVariant = variant;
            pendingAction = action;

            titleElement.textContent = read(element, 'data-confirm-title', 'Are you sure?');
            messageElement.textContent = read(element, 'data-confirm-message', element.getAttribute('data-confirm') || '');
            acceptButton.textContent = read(element, 'data-confirm-confirm', 'Confirm');

            var note = read(element, 'data-confirm-note', '');
            noteElement.textContent = note;
            noteElement.hidden = note === '';

            iconElement.className = 'fas ' + read(element, 'data-confirm-icon', defaults[variant].icon);
            iconWrap.className = 'gh-confirm-icon is-' + variant;
            acceptButton.className = 'gh-confirm-accept ' + defaults[variant].button;

            modal.show();
        }

        acceptButton.addEventListener('click', function () {
            var action = pendingAction;
            pendingAction = null;
            modal.hide();

            if (typeof action === 'function') {
                action();
            }
        });

        modalElement.addEventListener('hidden.bs.modal', function () {
            pendingAction = null;
        });

        modalElement.addEventListener('shown.bs.modal', function () {
            (pendingVariant === 'danger' ? cancelButton : acceptButton).focus();
        });

        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;

            if (form.dataset.ghConfirmationApproved === '1') {
                delete form.dataset.ghConfirmationApproved;
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();

            var submitter = event.submitter || null;

            openConfirmation(form, function () {
                form.dataset.ghConfirmationApproved = '1';

                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit(submitter && submitter.form === form ? submitter : undefined);
                } else {
                    form.submit();
                }
            });
        }, true);

        document.addEventListener('click', function (event) {
            var link = event.target.closest('a[data-confirm]');
            if (!link) return;

            event.preventDefault();
            event.stopImmediatePropagation();

            openConfirmation(link, function () {
                window.location.href = link.href;
            });
        }, true);
    })();
</script>
