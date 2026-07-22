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
        <div class="mb-2 d-flex justify-content-end">
            {{-- <h3>Influencers List</h3> --}}
            <a href="{{ route('subadmin.influencers.subadmin.create') }}" class="btn btn-sm btn-primary" style="font-size: 14px; height: 38px; display: flex; align-items: center;">Add Sub Admin</a>
        </div>
        <div class="card">
            <div class="card-body p-2">
                <table id="influencersTable" class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- campaign modal --}}
    <div class="modal fade" id="campaignModal" tabindex="-1" aria-labelledby="campaignModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="campaignModalLabel">Select Campaign</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <table class="table table-bordered table-striped w-100" id="campaignTable">
                        <thead>
                            <tr>
                                <th>Campaign Name</th>
                                <th>Brand Name</th>
                                <th>Client Name</th>
                                <th>Contact Person</th>
                                <th>Created At</th>
                                <th style="width: 110px;">Assign At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>
        </div>
    </div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        let table = $('#influencersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('subadmin.influencers.subadmin.list') }}",
                type: "GET",
                data: function (d) {
                    // Pass all your custom filters
                    // d.sales           = $('#sales').val() || '';
                    // console.log('Filter values:', d.sales);
                },
            },
            columns: [
                { data: 'name',       name: 'name' },
                { data: 'email',      name: 'email' },
                { data: 'role',      name: 'role' },
                { data: 'created_at', name: 'created_at' },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                }
            ],
            order: [[3, 'desc']], // created_at desc by default
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                processing: `<img src="https://i.gifer.com/ZZ5H.gif" width="50"> Loading...`
            }
        });
        $('#sales').on('change', function () {
            table.ajax.reload();
        });
    });
</script>
{{-- script for status --}}
<script>
    $(document).on('click', '.toggle-status-btn', function () {
        let button = $(this);
        let userId = button.data('id');
        let icon = button.find('i');

        button.prop('disabled', true);

        $.ajax({
            url: "{{ route('subadmin.toggleStatus') }}",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                id: userId },
            success: function (response) {

                if (response.status == 1) {
                    icon.removeClass('bi-toggle-off text-danger')
                        .addClass('bi-toggle-on text-success');
                    button.attr('title', 'Deactivate User');
                } else {
                    icon.removeClass('bi-toggle-on text-success')
                        .addClass('bi-toggle-off text-danger');
                    button.attr('title', 'Activate User');
                }

                button.attr('data-status', response.status);
            },
            error: function () {
                alert('Failed to update status');
            },
            complete: function () {
                button.prop('disabled', false);
            }
        });
    });
</script>
{{-- script for datatables --}}
<script>
    let influencerId = null;
    let campaignTable = null;
    $(document).on('click', '.openCampaignModal', function () {
        influencerId = $(this).data('influencer-id');
        $('#campaignModal').modal('show');
        if ($.fn.DataTable.isDataTable('#campaignTable')) {
            campaignTable.ajax.reload();
            return;
        }
        campaignTable = $('#campaignTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('subadmin.subadminCampaignList') }}", // your route
                type: "GET",
                data: function (d) {
                    d.influencer_id = influencerId;
                }
            },
            columns: [
                { data: 'camaping_name', name: 'camaping_name' },
                { data: 'brand_name', name: 'brand_name' },
                { data: 'client_name', name: 'client_name' },
                { data: 'contact_person', name: 'contact_person' },
                { data: 'created_at', name: 'created_at'},
                { data: 'assigned_at', name:'assigned_at' },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });
</script>
{{-- script for removing subadmin --}}
<script>
    let campaginId = null;
    $(document).on('click', '.removeCampaign', function () {
        influencerId = $(this).data('influencer-id');
        campaignId = $(this).data('campaign-id');
        $.ajax({
            url: "{{ route('subadmin.subadminRemveCampaign') }}",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                id: influencerId,
                campaignId: campaignId,
            },
            success: function (response) {
                alert("Subadmin Removed from Campagin")
                $('#campaignTable').DataTable().ajax.reload(null , false);
            },
            error: function () {
                alert('Failed to remove Subadmin');
            },
        });
    });
</script>
@endsection
