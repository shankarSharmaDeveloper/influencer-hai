@extends('admin.layouts.app')
@section('title', 'Activity Log')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
    <h3 class="page-title">Sub Admin List</h3>
    @include('partials.breadcrumb' , ['title' => 'Activity log'])
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-3 ">
    <form id="combinedSearchForm" class="w-100">
        <div class="row g-2 align-items-end " style="justify-content: center">
            <div class="col-lg-4 col-md-6">
                <label class="form-label">Search by Name</label>
                <input type="text" name="query" id="search" class="form-control border border-primary"placeholder="Search Name, Email, Instagram or Phone...">
            </div>
        </div>
    </form>
</div>
<div class="card">
    <div class="card-body p-0">
        <div id="loader" class="text-center my-3" style="display: none;">
            <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading..." style="width: 50px;">
        </div>
        <table class="table table-striped mb-0 table-responsive">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Action At</th>
                </tr>
            </thead>
            <tbody id="AcitivityLogTableBody">
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('Y-m-d H:i:s')}}</td>
                        <td>
                            <a href="{{ route('admin.influencers.activityLoglList', $user->id) }}" class="btn btn-sm btn-primary">View</a>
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
    <button id="backBtn" class="btn btn-secondary d-none mt-2">Back to List</button>
    <div class="mt-3">
        <nav>
            <ul class="pagination">
                {{ $users->links() }}
            </ul>
        </nav>
    </div>
</div>
    @push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        let searchedIds = [];
        let searchState = {query: '',page: 1};
        let isSearching = false;
        $('#search').on('input', function () {
            const query = $(this).val().trim();
            if (query === searchState.query) return;
            searchState.query = query;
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
            isSearching = true;
            fetchData();
        });
        function fetchData() {
            $('#loader').show();

            $.ajax({
                url: "{{ route('admin.influencers.activityLogSearch') }}",
                type: "GET",
                data: {
                    query: searchState.query,
                    page: searchState.page
                },
                success: function (res) {
                    renderTable(res);
                    searchedIds = res.data?.map(item => item.id) || [];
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
        function renderTable(paginated) {
            let rows = '';

            if (paginated.data.length) {
                paginated.data.forEach((item, index) => {
                    rows += `
                        <tr>
                            <td>${item.name}</td>
                            <td>${item.email}</td>
                            <td>${item.created_at}</td>
                            <td>
                                <a href="activitylog/list/${item.id}"
                                class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                    `;
                });
            } else {
                rows = `
                    <tr>
                        <td colspan="7" class="text-center">No activities found.</td>
                    </tr>
                `;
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
        $('#resetBtn, #backBtn').on('click', function () {
            searchState.query = '';
            searchState.page = 1;
            isSearching = false;
            $('#search').val('');
            $('.pagination').html('');
            $('#AcitivityLogTableBody').html('');
        });
    });
</script>
@endpush
@endsection

