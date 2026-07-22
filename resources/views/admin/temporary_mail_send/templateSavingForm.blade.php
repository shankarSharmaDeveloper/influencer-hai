@extends('admin.layouts.app')
@section('title', 'Save Mailing Template')
@section('content')

<h2>Save Mailing Template</h2>
@include('partials.breadcrumb',['title'=>'Save Mailing Template'])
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
<div class="container-lg mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-dark">
                <i class="bi bi-pencil-square"></i> Save Mailing Template
            </h5>
            <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back
            </a>
        </div>
        <form method="POST" action="{{ route('temporary-mail-send.storeTemplate') }}" id="templateForm">
            @csrf
            <div class="card-body">
                <div class="mb-4">
                    <label for="subject" class="form-label fw-semibold">
                        Subject <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter email subject" required>
                    <div class="invalid-feedback">
                        Please enter the subject.
                    </div>
                </div>
                <div class="mb-4">
                    <label for="content" class="form-label fw-semibold">
                        Content <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control" id="mailcontent" name="mailcontent" rows="8" placeholder="Write your email template here..."></textarea>
                    <div class="invalid-feedback">
                        Please enter the email content.
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ url()->previous() }}" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Save Template
                </button>
            </div>
        </form>
    </div>
</div>
<script src="{{ asset('js/confirm-update.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#mailcontent'))
        .catch(error => {
            console.error(error);
        });
</script>
@endsection
