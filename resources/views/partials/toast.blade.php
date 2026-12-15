<div class="toast-container" id="toast-container" aria-live="polite" aria-atomic="true">
    @if (session('toast'))
        @include('partials.toast-message', ['message' => session('toast')])
    @endif
</div>
