<a href="{{ $href ?? '#' }}"
   class="btn btn-light btn-sm d-inline-flex align-items-center gap-1 confirm-back-btn"
   data-message="{{ $message ?? 'Are you sure you want to go back?' }}">
    ← {{ $slot ?? 'Back' }}
</a>
