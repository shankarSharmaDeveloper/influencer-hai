@extends('admin.layouts.app')
<style>
    .select2-container .select2-search--inline .select2-search__field{
        height: 35px !important;
        display: inline-flex;
        align-items: center;
    }
        .followers-slider {
    pointer-events: none;
    -webkit-appearance: none;
    appearance: none;
    height: 100%;
    background: transparent;
}

.followers-slider::-webkit-slider-thumb {
    pointer-events: all;
    -webkit-appearance: none;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #0d6efd;
    border: 3px solid white;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    cursor: grab;
}

.followers-slider::-moz-range-thumb {
    pointer-events: all;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #0d6efd;
    border: 3px solid white;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    cursor: grab;
}

.followers-slider::-webkit-slider-runnable-track,
.followers-slider::-moz-range-track {
    background: transparent;
}
    </style>
@section('title', 'Category edit')
@section('content')
@include('partials.breadcrumb',['title'=>'Category Edit'])
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
   <div class="container-lg mt-4">
    <form method="POST" id="form" action="{{ route('category.categories.update', $categories->id) }}">
        @csrf
        @method('PUT')

        <div class="card shadow">
            <!-- Header -->
            <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-pencil-square"></i> Edit Category
                </h5>

                <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                    ← Back
                </a>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" value="{{ old('name', $categories->name) }}" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="text-end mt-3">
                    <button type="submit" id="updateBtn" class="btn btn-success px-4">
                        <i class="bi bi-check-circle"></i> Update Influencer
                    </button>
                </div>
            </form>
        </div>
<script src="{{ asset('js/confirm-back.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $('#campaignForm').on('submit', function (e) {
    e.preventDefault();

    const form = $(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('').hide();

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        success: function (res) {
            $('#modalSuccessMsg')
                .text(res.message || 'Campagin added successfully!')
                .removeClass('d-none');
            setTimeout(() => {
                $('#modalSuccessMsg').addClass('d-none');
            }, 3000);
            $('#addCategoryModal').modal('hide');
            form[0].reset();
            if (res.redirect) {
                window.location.href = res.redirect;
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                $.each(errors, function (field, msg) {
                    const input = form.find(`[name="${field}"]`);
                    input.addClass('is-invalid');
                    input.next('.invalid-feedback')
                         .text(msg.join(' • '))
                         .show();
                });
            } else {
                console.log('Error: ' + (xhr.responseJSON?.message || 'Server error'));
            }
        },
        complete: function () {
            // btn.prop('disabled', false).text('Save');
        }
    });
});
</script>
@endsection
