<style>
    .loading-overlay {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.6);
    z-index: 9999;
    display: none;
    align-content: center;
    text-align: center;
    flex-direction: column;
    gap: 1.25rem;
}
@supports (backdrop-filter: blur(4px)) {
    .loading-overlay {
        backdrop-filter: blur(4px);
    }
}
</style>
@extends('admin.layouts.app')
@section('title', 'Activity Log')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>

@include('partials.breadcrumb', ['title' => 'Activity log'])

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 pb-0">
                <h5 class="modal-title fw-bold" id="exampleModalLabel">
                    <i class="bi bi-envelope-fill me-2"></i> Send Email
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 p-md-5 bg-light">
                <form id="message-form" name="message-form">
                    @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted">Subject</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="bi bi-chat-left-text text-primary"></i>
                                </span>
                                <input type="text" name="subject" id="subject" class="form-control border-start-0 shadow-sm"  placeholder="What's this about?">
                            </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold text-muted">Message </label>: <b>{user}</b>
                                <textarea name="message" id="message" rows="6" class="form-control shadow-sm border" placeholder="Write your message here..."></textarea>
                            </div>
                            <div class="col-12 text-end mt-4">
                            <button type="button" class="btn btn-outline-secondary me-2 px-4" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-send-fill me-2"></i> Send Mail
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<h3 class="mb-4">
    <span id="username"></span> ,
    <span id="useremail"></span>
</h3>
<div class="container">
    <div class="activityLogList d-flex mb-4 gap-2">
        <input type="text" id="search" class="form-control border border-primary"
            placeholder="Search by title , ids and content...." >
        <input type="text" id="dateFilter" class="form-control border border-primary"
                style="max-width: 200px;" placeholder="yyyy-mm-dd">
        <div class="d-flex gap-2 w-100 justify-content-end">
            @admin
            <button type="button" id="sendMailBtn" class="btn btn-sm btn-warning  d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#exampleModal" style="height: fit-content">
                Send Mail
                <i class="bi bi-send-fill me-2"></i>
            </button>
            @endadmin
            <form id="downloadForm" method="GET" action="{{ route('admin.activity.download', $user) }}">
                <input type="hidden" name="ids" id="ids">
                <button type="button" id="downloadBtn" class="btn btn-sm btn-success">
                    Download Excel
                </button>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body p-2">
            <table class="table table-striped" id="activityTable">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Influencer Id</th>
                        <th>Influencer Entry Id</th>
                        <th>Campaign Id</th>
                        <th>Subadmin Id</th>
                        <th>Performed At</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
        <input type="hidden" id="currentUserId" value="{{ $user }}">
    </div>
    <div class="col-lg-4 col-md-12 d-flex justify-content-start w-100">
        <a href="javascript:history.back()" class="btn btn-primary mt-3">Back to Activity Log</a>
    </div>
</div>
<div id="mailLoader" class="loading-overlay" style="display: none;">
    <div class="spinner-border text-light" style="width: 4rem; height: 4rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="mt-3 text-light fs-5 fw-medium">
        Sending email... Please wait
    </div>
</div>
<div class="modal fade" id="activityModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="overflow-y: scroll; max-height: 90%;">

      <div class="modal-header">
        <h5 class="modal-title">Activity Log</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="activityModalBody">
        <p>Loading...</p>
      </div>

    </div>
  </div>
</div>
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#message'))
        .catch(error => {
            console.error('CKEditor error:', error);
        });
</script>
<script>
$(document).ready(function () {

    let searchedIds = [];

    let table = $('#activityTable').DataTable({
        processing: true,
        serverSide: true,
        dom: 'lrtip',
        ajax: {
            url: "{{ route('admin.influencers.activityLoglList', request()->id) }}",
            data: function (d) {
                d.custom_search = $('#search').val();
                d.date = $('#dateFilter').val();
                d.id = $('#currentUserId').val();
            }
        },
        columns: [
            { data: 'title', name: 'title' },
            { data: 'influencer_id', name: 'influencer_id' },
            { data: 'influencer_entry_id', name: 'influencer_entry_id' },
            { data: 'campaign_id', name: 'campaign_id' },
            { data: 'subadmin_id', name: 'subadmin_id' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[5, 'desc']], // created_at desc by default
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        drawCallback: function (settings) {
            let json = settings.json;
            if (json && json.extra_data) {
                // console.log(json.extra_data.influencer_ids);
                influencerIds = json.extra_data.influencer_ids || [];
            }
            if (json && json.mail_send_ids) {
                // console.log(json.mail_send_ids.ids);
                searchedIds = [json.mail_send_ids.ids] || [];
            }
            if (json.user_info) {
                // console.log(json.user_info.name);
                // console.log(json.user_info.email);

                $('#username').text(json.user_info.name);
                $('#useremail').text(json.user_info.email);
            }
        }
    });

    $('#search').on('keyup', function () {
        table.ajax.reload();
    });
    $('#dateFilter').on('keyup', function () {
        table.ajax.reload();
    });
    $('#message-form').on('submit', function(e) {
        e.preventDefault();

        if (searchedIds.length === 0) {
            alert("No users found!");
            return;
        }

        $.ajax({
            url: "{{ route('admin.activityLog.influencers.activitymail') }}",
            type: "POST",
            data: {
                _token: $('input[name="_token"]').val(),
                subject: $('#subject').val(),
                message: $('#message').val(),
                user_ids: searchedIds,
            },
            beforeSend: function () {
                $('#mailLoader').show();
            },
            success: function(response) {
                $('#mailLoader').hide();
                alert(response.message || "Mail sent!");
                $('#message-form')[0].reset();
                $('#exampleModal').modal('hide');
            },
            error: function(xhr) {
                $('#mailLoader').hide();
                alert("Error sending mail");
                console.error(xhr);
            }
        });
    });
    $('#downloadBtn').on('click', function () {
        let seacrchedIds = influencerIds;
        $('#ids').val(seacrchedIds);
        $('#downloadForm').submit();
    });
    $(document).on('click', '.viewActivityBtn', function () {
        let id = $(this).data('id');

        $('#activityModalBody').html('Loading...');
        let url = "{{ route('admin.influencers.activitylogShow', ':id') }}";
        url = url.replace(':id', id);
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                $('#activityModalBody').html(response);
            },
            error: function () {
                $('#activityModalBody').html('<p>Error loading data</p>');
            }
        });
    });
});
</script>
@endpush
@endsection
