@extends('admin.layouts.app')
@section('title', 'Contact Us List')
@section('content')
    <div class="page-header mb-4">
        <h3 class="page-title">Contact Us List</h3>
        @include('partials.breadcrumb' , ['title' => 'Contact Us List'])
    </div>
    <div class="container">
        <div class="mb-4 d-flex justify-content-end align-items-center">
        </div>
        <div class="card">
            <div class="card-body p-3">
                <table class="table table-striped mb-0" id="contactUsTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Message</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css"/>
<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    table = $('#contactUsTable').DataTable({
            processing: true,
            serverSide: true,
            ordering: true,

            ajax: {
                url: "{{ route('contact-us.list') }}",
            },

            columns: [
                { data: 'name' },
                { data: 'email' },
                { data: 'phone' },
                { data: 'message', },
                { data: 'created_at' },
            ],
            order: [[4, 'desc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        });
</script>
@endsection
