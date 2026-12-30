<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script defer src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script defer src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script defer src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.min.js"></script>
<script defer src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.bootstrap5.min.js"></script>
<script defer src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>
<script defer src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.print.min.js"></script>
<script defer src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
<script defer src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.bootstrap5.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script defer src="{{ asset('assets/user/js/app.js') }}"></script>
<script src="{{ asset('assets/user/js/local-time.js') }}" defer></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /* =====================================
       GLOBAL TOAST
    ===================================== */

    document.querySelectorAll('.global-toast').forEach(function (element) {
        bootstrap.Toast.getOrCreateInstance(element).show();
    });


    /* =====================================
       GLOBAL CONFIRMATION MODAL
    ===================================== */

    const modalElement = document.getElementById(
        'globalConfirmationModal'
    );

    if (!modalElement) {
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    const titleElement = document.getElementById(
        'globalConfirmationTitle'
    );

    const messageElement = document.getElementById(
        'globalConfirmationMessage'
    );

    const confirmButton = document.getElementById(
        'globalConfirmationSubmit'
    );

    const confirmationIcon = modalElement.querySelector(
        '.confirmation-icon i'
    );

    let pendingForm = null;

    const variants = {
        danger: {
            button: 'btn-danger',
            icon: 'bi-exclamation-triangle-fill',
        },
        warning: {
            button: 'btn-warning',
            icon: 'bi-exclamation-circle-fill',
        },
        success: {
            button: 'btn-success',
            icon: 'bi-check-circle-fill',
        },
        primary: {
            button: 'btn-primary',
            icon: 'bi-question-circle-fill',
        },
    };

    function openConfirmation(form, submitter) {
        const source = submitter || form;

        const title =
            source.dataset.confirmTitle ||
            form.dataset.confirmTitle ||
            'Are you sure?';

        const message =
            source.dataset.confirm ||
            form.dataset.confirm ||
            'Please confirm this action.';

        const buttonText =
            source.dataset.confirmButton ||
            form.dataset.confirmButton ||
            'Confirm';

        const variant =
            source.dataset.confirmVariant ||
            form.dataset.confirmVariant ||
            'danger';

        const config = variants[variant] || variants.danger;

        titleElement.textContent = title;
        messageElement.textContent = message;
        confirmButton.textContent = buttonText;

        confirmButton.className = 'btn px-4 ' + config.button;
        confirmationIcon.className = config.icon;

        pendingForm = form;

        modal.show();
    }

    /* Intercept forms requiring confirmation */
    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const submitter = event.submitter;

        const requiresConfirmation =
            form.hasAttribute('data-confirm') ||
            (
                submitter &&
                submitter.hasAttribute('data-confirm')
            );

        if (!requiresConfirmation) {
            return;
        }

        event.preventDefault();

        openConfirmation(form, submitter);

    }, true);


    /* Confirm action */
    confirmButton.addEventListener('click', function () {
        if (!pendingForm) {
            return;
        }

        const form = pendingForm;

        pendingForm = null;

        modal.hide();

        HTMLFormElement.prototype.submit.call(form);
    });


    /* Clear pending action on cancel */
    modalElement.addEventListener('hidden.bs.modal', function () {
        pendingForm = null;
    });

});
</script>


@stack('scripts')
