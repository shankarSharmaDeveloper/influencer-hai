@extends('admin.layouts.app')
@section('title', 'Sub Admin List')
@section('content')


    <div class="page-header mb-4">
        <h3 class="page-title">Sub Admin List</h3>
        @include('partials.breadcrumb' , ['title' => 'Sub Admin List'])
    </div>

    {{-- Import Success Message --}}
    <div id="import-success" class="alert alert-success d-none container">
    </div>

    {{-- Import Validation Errors --}}
    <div id="import-errors" class="alert alert-danger d-none container">
        <strong>Import Errors:</strong>
        <ul class="mb-0" id="import-error-list"></ul>
    </div>

    <div class="container">
        <div class="mb-2 d-flex justify-content-end align-items-center">
            {{-- <h3>Influencers List</h3> --}}
            <a href="{{ route('admin.influencers.create-subadmin') }}" class="btn btn-sm btn-primary" style="font-size: 14px; height: 38px; display: flex; align-items: center;">Add Sub Admin</a>
        </div>
        <div class="container mt-5">
            <input type="text" name="search" id="search" class="form-control border border-primary mb-3"
                placeholder="Search name or email...">

            <div class="list-group mt-2" id="search_list"></div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                            <td>Created At</td>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subadmin as $index => $item)
                            <tr>
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <th style="font-weight: lighter">{{ $item->created_at }}</th>
                                <td>
                                    <a href="{{ route('admin.influencers.subadmin.change-password', $item->id) }}" class="btn btn-sm btn-primary" title="Update"><i class="bi bi-pencil-square"></i></a>
                                    <a href="{{ route('permission.moduleListIndex', $item->id) }}" class="btn btn-sm btn-success" title="Permission"><i class="bi bi-person-fill-lock"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No influencers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">
            {{ $subadmin->withQueryString()->links() }}
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $('#search').on('keyup', function () {
        let query = $(this).val();
        fetchSubadmins(1, query);
    });

    $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();

        let page = $(this).data('page');
        let query = $('#search').val();

        fetchSubadmins(page, query);
    });

    function fetchSubadmins(page = 1, query = '')
    {
        $.ajax({
            url: "{{ route('admin.influencers.subadmin.search') }}",
            type: "GET",
            data: {
                page: page,
                query: query
            },
            success: function (response) {
                let rows = '';
                if (response.data.length > 0) {
                    response.data.forEach((user, index) => {
                        rows += `
                            <tr>
                                <td>${user.name}</td>
                                <td>${user.email}</td>
                                <td>${user.created_at}</td>
                                <td>
                                    <a href="/admin/influencer/subadmin/change-password/${user.id}"
                                    class="btn btn-sm btn-primary">Update</a>
                                    <a href="/permission/modules/moduleListIndex/${user.id}" class="btn btn-sm btn-success" title="Permission"><i class="bi bi-person-fill-lock"></i></a>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    rows = `<tr><td colspan="5" class="text-center">No results found.</td></tr>`;
                }
                $('tbody').html(rows);
                renderPagination(response, query);
            }
        });
    }

    function renderPagination(paginated, query) {
        if (paginated.last_page <= 1) {
            $('.pagination').html('');
            return;
        }
        let html = '';
        if (paginated.current_page > 1) {
            html += `<li class="page-item">
                        <a class="page-link" href="#" data-page="${paginated.current_page - 1}">«</a>
                    </li>`;
        }
        let start = Math.max(1, paginated.current_page - 2);
        let end = Math.min(paginated.last_page, paginated.current_page + 2);
        if (start > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`;
            if (start > 2) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        for (let i = start; i <= end; i++) {
            html += `<li class="page-item ${i === paginated.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>`;
        }
        if (end < paginated.last_page) {
            if (end < paginated.last_page - 1)
                html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                html += `<li class="page-item">
                        <a class="page-link" href="#" data-page="${paginated.last_page}">
                            ${paginated.last_page}
                        </a>
                    </li>`;
        }
        if (paginated.current_page < paginated.last_page) {
            html += `<li class="page-item">
                        <a class="page-link" href="#" data-page="${paginated.current_page + 1}">»</a>
                    </li>`;
        }
        $('.pagination').html(html);
    }
    </script>
@endsection
