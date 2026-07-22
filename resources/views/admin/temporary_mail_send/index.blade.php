@extends('admin.layouts.app')
@section('title', 'Saved Template')
<style>
    #pageLoader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.7);
    z-index: 99999;
    display: none;
    justify-content: center;
    align-items: center;
}

.loader-spinner {
    width: 60px;
    height: 60px;
    border: 6px solid #ddd;
    border-top: 6px solid #0d6efd;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    100% {
        transform: rotate(360deg);
    }
}
</style>
@section('content')

<h2>Saved Template</h2>
@include('partials.breadcrumb',['title'=>'Saved Template'])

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
    <div class="row mb-4 justify-content-end">
        <a href="{{ route('temporary-mail-send.create') }}" class="btn btn-primary w-25">
            + Add Template
        </a>
    </div>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped" id="templateTable" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Slug</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="viewMailModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mail Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="sendMailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Mail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="sendMailForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="template_id" name="template_id">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter recipient email" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        Send Mail
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="pageLoader" style="display: none;">
    <div class="loader-spinner"></div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#mailcontent'))
        .catch(error => console.error(error));

    $('#templateTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('temporary-mail-send.index') }}",
        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                searchable: false,
                orderable: false
            },
            {
                data: 'subject',
                name: 'subject'
            },
            {
                data: 'slug',
                name: 'slug'
            },
            {
                data: 'created_at',
                name: 'created_at'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ]
    });

    $(document).on('click', '.viewMailBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('temporary-mail-send.show', ':id') }}";
        url = url.replace(':id', id);

        $('#modalBody').html('Loading...');

        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                $('#modalBody').html(response);
            },
            error: function () {
                $('#modalBody').html('<p class="text-danger">Failed to load data.</p>');
            }
        });
    });

    $(document).on('click', '.sendMailBtn', function () {
        $('#template_id').val($(this).data('id'));
    });

    $('#sendMailForm').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('temporary-mail-send.send') }}",
            type: "POST",
            data: $(this).serialize(),
            beforeSend: function () {
                $('#pageLoader').css('display', 'flex');
            },
            success: function (response) {
                if (response.status) {
                    alert(response.message);
                    $('#sendMailModal').modal('hide');
                    $('#sendMailForm')[0].reset();
                } else {
                    alert(response.message);
                }
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    alert(xhr.responseJSON.message);
                } else {
                    alert("Something went wrong.");
                }
            },
            complete: function () {
                $('#pageLoader').hide();
            }
        });
    });
</script>

@endsection
