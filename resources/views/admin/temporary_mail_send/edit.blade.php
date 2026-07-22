@extends('admin.layouts.app')
@section('title', 'Update Mail Template')
@section('content')

{{-- <h2>Update Sub Admin</h2> --}}
@include('partials.breadcrumb',['title'=>'Update Mail Template'])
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
    <ul class="mb-0">
        {{ session('success') }}
    </ul>
</div>
@endif
<div class="container-lg mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-dark">
                <i class="bi bi-pencil-square"></i> Update Mail Template
            </h5>
            <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back
            </a>
        </div>
        <div class="card-body">
            <form method="PUT" name="UpdateForm" id="UpdateForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="subject">Subject</label>
                    <input type="text" name="subject" value="{{ $template->subject }}" class="form-control">
                    {{-- <div class="invalid-feedback">Password doesn't match</div> --}}
                </div>

                <div class="mb-3">
                    <label class="form-label" for="mailContent">Content</label>
                    <textarea name="mailContent" id="mailContent" class="form-control">{{ $template->content }}</textarea>
                </div>
                    {{-- <div class="invalid-feedback">Password doesn't match</div> --}}
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>
                    {{-- <button onclick="history.back()" class="btn btn-secondary">
                        ← Back
                    </button> --}}
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/confirm-update.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#mailContent'))
        .catch(error => console.error(error));

$(document).ready(function () {

    $('#UpdateForm').on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('temporary-mail-send.temporary-mail-send.update', $template->id) }}",
            type: "Put",
            data: formData,
            success: function (response) {
                if (response.success === true) {
                    alert(response.message);
                    $('#UpdateForm')[0].reset();
                    window.location.href = "{{ route('temporary-mail-send.index') }}";
                }
            },
            error: function (xhr) {
                if (xhr.status === 500 || xhr.status === 422 || xhr.status === 1062) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = '';
                    $.each(errors, function (key, value) {
                        errorMsg += value[0] + "\n";
                    });
                    alert(errorMsg);
                } else {
                    alert("Something went wrong. Please try again.");
                }
            }
        });
    });

});
</script>
@endsection
