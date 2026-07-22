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

<h3 class="page-title">Action Performed</h3>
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
<div class="d-flex mb-3">
    <form id="combinedSearchForm" class="w-100 me-5">
        <div class="row g-2 align-items-center justify-content-center">
            <div class="col-lg-4 col-md-6 w-100">
                <label class="form-label">Search by Name</label>
                <input type="text" name="query" id="search"
                    class="form-control border border-primary"
                    placeholder="Search Name, Email, Instagram or Phone...">
            </div>
        </div>
    </form>
    <div class="w-100 align-content-end">
        @admin
        <button type="button" id="sendMailBtn" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Send Mail
            <i class="bi bi-send-fill me-2"></i>
        </button>
        @endadmin
    </div>
</div>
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
<h3 class="p-0">{{ $username }} , {{ $useremail }}</h3>
<div class="card">
    <div class="card-body p-0">
        <div id="loader" class="text-center my-3" style="display:none;">
            <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading..." style="width:50px;">
        </div>
        <table class="table table-striped mb-0 table-responsive">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Influencer Id</th>
                    <th>Influencer Entry Id</th>
                    <th>Campaign Id</th>
                    <th>Subadmin Id</th>
                    <th>Performed At</th>
                    <th>Action At</th>
                </tr>
            </thead>
            <tbody id="AcitivityLogTableBody">
                @forelse($activities as $activity)
                <tr>
                    <td>{{ $activity->title }}</td>
                    <td>{{ $activity->influencer_id ?? '-' }}</td>
                    <td>{{ $activity->influencer_entry_id ?? '-' }}</td>
                    <td>{{ $activity->campaign_id ?? '-' }}</td>
                    <td>{{ $activity->subadmin_id ?? '-' }}</td>
                    <td>{{ $activity->created_at->format('Y-m-d H:i:s') }}</td>
                    <td>
                        <a href="{{ route('admin.influencers.activitylogShow', $activity->id) }}" target="_blank"
                            class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No Activity Found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <input type="hidden" id="currentUserId" value="{{ request()->id ?? $activities->first()->user_id ?? '' }}">
    <div class="col-lg-4 col-md-12 d-flex justify-content-start w-100">
        <a href="javascript:history.back()" class="btn btn-primary mt-3">Back to Activity Log</a>
    </div>
    <div class="mt-3">
        <nav>
            <ul class="pagination">
                {{ $activities->links() }}
            </ul>
        </nav>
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
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
    let searchState = {
        query: '',
        id: '',
        page: 1
    };
    let isSearching = false;
    $('#search').on('input', function () {
        const query = $(this).val().trim();
        const currentUserId = $('#currentUserId').val() || '';
        if (query === searchState.query) return;
        searchState.query = query;
        searchState.currentUserId = currentUserId;
        searchState.page = 1;
        isSearching = true;
        fetchData();
    });
    $(document).on('click', '.pagination a', function (e) {
        if (!isSearching) return;

        e.preventDefault();

        const page = $(this).data('page');
        if (!page) return;

        searchState.page = page;
        fetchData();
    });
    function fetchData() {
        $('#loader').show();

        $.ajax({
            url: "{{ route('admin.influencers.activityLog.ListSearch') }}",
            type: "GET",
            data: {
                query: searchState.query,
                id: searchState.currentUserId,
                page: searchState.page
            },
            success: function (res) {
                renderTable(res);
                searchedIds = res.user_ids;
                renderPagination(res);
                console.log(searchedIds);
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            },
            complete: function () {
                $('#loader').hide();
            }
        });
    }
       $(document).ready(function() {
            $('#message-form').on('submit', function(e) {
                e.preventDefault();
                // $('#mailLoader').show();
                if (searchedIds.length === 0) {
                    alert("No users selected!");
                    return;
                }

                const formData = {
                    _token:   $('input[name="_token"]').val(),
                    subject:  $('input[name="subject"]').val(),
                    message:  $('textarea[name="message"]').val(),
                    user_ids: searchedIds,
                };
                // console.log(formData);

                $.ajax({
                    url:      "{{ route('admin.activityLog.influencers.activitymail') }}",
                    type:     "POST",
                    data:     formData,
                    dataType: "json",
                    beforSend: function(){
                        $('#mailLoader').show();
                    },
                    success: function(response) {
                        $('#mailLoader').hide();
                        if (response.success) {
                            alert(response.message || "Message sent successfully!");
                            $('#message-form')[0].reset();
                            $('#exampleModal').modal('hide');
                            selectedUserIds = [];
                        } else {
                            console.log("Error: " + (response.message));
                        }
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || "Server error";
                        alert("Failed: " + msg);
                        console.error(xhr);
                    },
                    complete: function(){
                        $('#mailLoader').hide();
                    }
                });
            });
        });
    function renderTable(paginated) {
        let rows = '';
        if (paginated.data.length) {
            paginated.data.forEach(item => {
                rows += `
                    <tr>
                        <td>${item.title}</td>
                        <td>${item.influencer_id ?? '-'}</td>
                        <td>${item.influencer_entry_id ?? '-'}</td>
                        <td>${item.campaign_id ?? '-'}</td>
                        <td>${item.subadmin_id ?? '-'}</td>
                        <td>${item.created_at}</td>
                        <td>
                            <a href="/admin/influencers/activitylog/details/${item.id}" target="_blank" class="btn btn-sm btn-primary">View</a>
                        </td>
                    </tr>
                `;
            });
        } else {
            rows = `<tr><td colspan="7" class="text-center">No activities found.</td></tr>`;
        }
        $('#AcitivityLogTableBody').html(rows);
    }

    function renderPagination(paginated) {
        if (paginated.last_page <= 1) {
            $('.pagination').html('');
            return;
        }
        let html = '';
        const current = paginated.current_page;
        const last = paginated.last_page;
        const delta = 2;
        if (current > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" data-page="${current - 1}">«</a></li>`;
        }
        html += `<li class="page-item ${1 === current ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="1">1</a>
                 </li>`;
        if (current > 1 + delta + 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        const start = Math.max(2, current - delta);
        const end = Math.min(last - 1, current + delta);
        for (let i = start; i <= end; i++) {
            html += `<li class="page-item ${i === current ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                     </li>`;
        }
        if (current < last - delta - 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        if (last > 1) {
            html += `<li class="page-item ${last === current ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${last}">${last}</a>
                     </li>`;
        }
        if (current < last) {
            html += `<li class="page-item"><a class="page-link" href="#" data-page="${current + 1}">»</a></li>`;
        }
        $('.pagination').html(html);
    }
});
</script>
@endpush
@endsection
