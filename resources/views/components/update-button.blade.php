<a href="{{ $href ?? '#' }}"
   class="btn btn-success btn-sm d-inline-flex align-items-center gap-1 confirm-Update-btn"
   data-message="{{ $message ?? 'Are you sure you want to Update the records?' }}">
    ← {{ $slot ?? 'Update' }}
</a>
