@php
require_once app_path('Helpers/HasPermission.php');
@endphp
@extends('admin.layouts.app')

@section('title', 'Category List')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="page-header mb-4">
        <h3 class="page-title">Category List</h3>
        @include('partials.breadcrumb', ['title' => 'Category List'])
    </div>

    <div class="container">
        <div class="categoryIndex d-flex gap-3 mb-4 justify-content-end">
            <input type="text" id="search" class="form-control" placeholder="Search category...">

            <div class="col-md-3">
                <input type="date" id="dateFilter" class="form-control">
            </div>
            @if(hasModulePermission([1]))
            <a href="{{ route('categorynew.create') }}" class="btn btn-primary w-25">
                + Add Category
            </a>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="categoryTable">
                <thead>
                    <tr>
                        {{-- <th width="5%">S.no</th> --}}
                        <th>Name</th>
                        {{-- <th>Status</th> --}}
                        <th>Created At</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <!-- Datatable JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            let table = $('#categoryTable').DataTable({

                processing: true,
                serverSide: true,
                dom: 'lrtip',
                order: [[1,'desc']],

                ajax: {
                    url: "{{ route('categorynew.list') }}",
                    // sending the filters data
                    data: function(d) {
                        d.name = $('#search').val();
                        d.status = $('#statusFilter').val();
                        d.date = $('#dateFilter').val();
                    }
                },
                columns: [
                    // {
                    //     data: 'DT_RowIndex',
                    //     name: 'id',
                    //     orderable: false,
                    //     searchable: false
                    // },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    // {
                    //     data: 'status',
                    //     name: 'status'
                    // },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
            /* SEARCH */
            $('#search').keyup(function() {
                table.draw();
            });
            $('#statusFilter,#dateFilter').change(function() {
                table.draw();
            });
        });
        //on toggle update status code
        $(document).on('change', '.toggle-status', function() {
            let id = $(this).data('id');
            $.ajax({
                url: "{{ url('categorynew/status') }}/" + id,
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        table.draw(false);
                    }
                }
            });
        });
        //delete confirm
        $(document).on('click','.deleteBtn',function(){
            let id = $(this).data('id');
            let table = $('#categoryTable').DataTable();
            let row = $(this).closest('tr');
            Swal.fire({
                title: "Are you sure?",
                text: "This category will be deleted!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if(result.isConfirmed){
                        $.ajax({
                            url: "{{ url('categorynew/delete') }}/"+id,
                            type: "DELETE",
                            data:{
                            _token:$('meta[name="csrf-token"]').attr('content')
                            },
                            success:function(response){
                                if(response.success){
                                    Swal.fire(
                                        'Deleted!',
                                        'Category deleted successfully.',
                                        'success'
                                    );
                                    table.row(row).remove().draw(false);
                                }
                            }
                        });
                    }
                });
            });
    </script>

@endsection
