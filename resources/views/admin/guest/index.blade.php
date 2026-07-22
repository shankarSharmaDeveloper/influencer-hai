@php
require_once app_path('Helpers/HasPermission.php');
@endphp
@extends('admin.layouts.app')
@section('title', 'Guest List')
@section('content')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/theme.css">
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
<div class="page-header mb-4">
    <h3 class="page-title">Guest List</h3>
    @include('partials.breadcrumb', ['title' => 'Guest List'])
</div>
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="container mt-5 " style="min-width: 80%;">
    @admin
        <div class="w-100 d-flex flex-row-reverse mb-3">
            <button type="button" id="sendMailBtn" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Send Mail
                <i class="bi bi-send-fill me-2"></i>
            </button>
        </div>
    @endadmin
    <div class="card">
        <div class="card-body">
            <table id="guestTable" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile Number</th>
                        <th>Campaign Name</th>
                        <th>Brand Name</th>
                        <th>Client Name</th>
                        <th>Contact Person</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="campaignModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Select Campaign</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered" id="campaignTable" style="width: 100% !important">
          <thead>
            <tr>
              <th>Select</th>
              <th>Name</th>
              <th>Brand</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" id="assignCampaignBtn">Assign</button>
      </div>
    </div>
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
{{-- mail modal --}}
<div class="modal fade" data-focus="false" id="exampleModal" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                <input type="text" name="subject" id="subject" class="form-control border-start-0 shadow-sm h-auto"  placeholder="What's this about?">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted">Message </label>: <b>{user}</b>
                            <textarea name="formMessage" id="formMessage" rows="6" class="form-control shadow-sm border"
                                    placeholder="Write your message here..."></textarea>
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css"/>
<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>

    $(document).ready(function () {
        // ajax to load the guest list
        let guestTable = $('#guestTable').DataTable({
            processing: true,
            serverSide: true,
            orderable: false,
            order:[],
            ajax: "{{ route('guests.list') }}",
            columns: [
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'mobile_no', name: 'mobile_no' },
                { data: 'campaignName' },
                { data: 'brandName' },
                { data: 'clientName' },
                { data: 'contactName' },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
        $(document).on('click', '.open-campaign-modal', function () {
            selectedGuestId = $(this).data('guest');
            $('#campaignModal').modal('show');
            campaignTable.ajax.reload();
        });
        let guestId = null;
        $('#guestTable tbody').on('click', 'tr', function () {
            let data = guestTable.row(this).data();
            guestId = data.id;

            console.log(guestId);
        });
        // ajax to load the campaign list
        let campaignTable = $('#campaignTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('guest.assign.campaignList') }}",
                data: function (d) {
                    d.guest_id = guestId;
                },
            },
            columns: [
                {
                    data: null,
                    render: function (data) {
                        let checked = data.assigned == 1 ? 'checked' : '';
                        return `<input type="checkbox"
                                        class="campaign-checkbox"
                                        name="campaign[]"
                                        value="${data.id}"
                                        ${checked}>`;
                    },
                    orderable: false,
                    searchable: false
                },
                { data: 'camaping_name' },
                { data: 'brand_name' },
                {
                data: 'id',
                render: function (data, type, row) {
                    let removeBtn = '';
                    if (row.assigned == 1) {
                        removeBtn = `
                            <button class="btn btn-sm btn-danger remove-campaign"
                                    data-campaign-id="${data}"
                                    title="Remove">
                                <i class="bi bi-trash"></i>
                            </button>
                        `;
                    }
                    return `<div class="d-flex gap-1">${removeBtn}</div>`;
                },
                orderable: false,
                searchable: false
            },
            ],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        });
        let selectedCampaignId = [];
        $(document).on('change', '.campaign-checkbox', function () {
            selectedCampaignId = [];
            $('.campaign-checkbox:checked').each(function () {
                selectedCampaignId.push($(this).val());
            });
            console.log(selectedCampaignId);
        });
        // ajax to assign guest to campaign
        $('#assignCampaignBtn').on('click', function () {
            if (!selectedGuestId) {
                alert('Guest not selected');
                return;
            }
            if (!selectedCampaignId) {
                alert('Please select a campaign');
                return;
            }
            $.ajax({
                url: '/assign-campaign-to-guests',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    guest_id: selectedGuestId,
                    campaign_id: selectedCampaignId,
                },
                success: function () {
                    alert('Assigned successfully');
                    $('#campaignModal').modal('hide');
                    guestTable.ajax.reload();
                },
                error: function () {
                    alert('Something went wrong');
                }
            });
        });
        // ajax to remove the guest
        $(document).on('click', '.remove-campaign', function () {

            let campaignId = $(this).data('campaign-id');
            if (!guestId) {
                alert('Select a guest first');
                return;
            }
            $.ajax({
                url: "{{ route('guest.remove.campaign') }}",
                type: "POST",
                data: {
                    guest_id: guestId,
                    campaign_id: campaignId,
                    _token: "{{ csrf_token() }}"
                },
                success: function () {
                    campaignTable.ajax.reload();
                    selectedCampaignId = [];
                }
            });
        });
        //mail sending ajax
        $('#message-form').on('submit', function(e) {
            let search = guestTable.search();
            e.preventDefault();
            // if (searchedIds.length === 0) {
            //     alert("No users selected!");
            //     return;
            // }
            const formData = {
                searched: search,
                _token:   $('input[name="_token"]').val(),
                subject:  $('input[name="subject"]').val(),
                message:  $('textarea[name="formMessage"]').val(),
                // guestEmails: window.guestEamil,
            };
            // console.log(formData);
            $.ajax({
                url:      "{{ route('guests.sendGueestMail') }}",
                type:     "POST",
                data:     formData,
                dataType: "json",
                beforeSend: function(){
                    $('#mailLoader').show();
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message || "Message sent successfully!");
                        $('#message-form')[0].reset();
                        $('#exampleModal').modal('hide');
                        // selectedUserIds = [];
                        $('#mailLoader').hide();
                    } else {
                        console.log("Error: " + (response.message));
                    }
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON?.message || "Server error";
                    alert("Failed: " + msg);
                    console.error(xhr);
                },
                // complete: function(){
                //     $('#mailLoader').hide();
                // }
            });
        });
    });
</script>
<script>
    $(document).on('click', '.toggle-status-btn', function () {
        let button = $(this);
        let userId = button.data('id');
        let icon = button.find('i');

        button.prop('disabled', true);

        $.ajax({
            url: "{{ route('guests.toggleStatus') }}",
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
{{-- CKEditor --}}
<script>
    ClassicEditor
        .create(document.querySelector('#formMessage'))
        .catch(error => {
            console.error('CKEditor error:', error);
        });

        if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.prototype._initializeFocusTrap = function () {
            return {
                activate: function () { },
                deactivate: function () { }
            };
        };
    }
</script>
@endsection
