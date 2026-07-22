<div class="mb-3">
    <label class="fw-bold">Subject</label>
    <div class="border rounded p-2">
        {{ $template->subject }}
    </div>
</div>

<div class="mb-3">
    <label class="fw-bold">Mail Content</label>
    <div class="border rounded p-3">
        {!! $template->content !!}
    </div>
</div>
