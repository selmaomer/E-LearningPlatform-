<div class="modal fade" id="submitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Submit Quiz</h5>
            </div>

            <div class="modal-body">
                <p id="answered-count"></p>
                <p id="unanswered-list" class="text-danger"></p>
                <p>Are you sure you want to submit?</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Go Back
                </button>

                <button class="btn btn-danger"
                        onclick="document.getElementById('quiz-form').submit()">
                    Submit Anyway
                </button>
            </div>

        </div>
    </div>
</div>
