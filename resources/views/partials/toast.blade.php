@if (session('toast'))
    <div class="toast-container" aria-live="polite" aria-atomic="true">
        <div class="toast bg-success text-white" role="status" data-delay="3000">
            <div class="toast-body d-flex justify-content-between align-items-center">
                {{ session('toast') }}
                <button type="button" class="ml-3 close text-white" data-dismiss="toast" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>
@endif
