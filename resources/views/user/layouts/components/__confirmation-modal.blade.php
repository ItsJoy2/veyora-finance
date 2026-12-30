<div class="modal fade"
     id="globalConfirmationModal"
     tabindex="-1"
     aria-labelledby="globalConfirmationTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-body text-center p-4">

                <div class="confirmation-icon mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <h5 class="modal-title mb-2"
                    id="globalConfirmationTitle">
                    Are you sure?
                </h5>

                <p class="text-secondary mb-4"
                   id="globalConfirmationMessage">
                    Please confirm this action.
                </p>

                <div class="d-flex justify-content-center gap-2">

                    <button type="button"
                            class="btn btn-soft px-4"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="button"
                            class="btn btn-danger px-4"
                            id="globalConfirmationSubmit">
                        Confirm
                    </button>

                </div>

            </div>

        </div>
    </div>
</div>