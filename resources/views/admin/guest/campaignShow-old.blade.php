@extends('admin.layouts.app')
@section('title', 'Campaign Details')
@section('content')
@include('partials.breadcrumb' , ['title'=>'Campaign Details'])
<style>
    .modal-dialog{
        max-width: 900px !important;
    }
    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        user-select: none;
    }

    .checkbox-container input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .datetime-fields {
        margin-top: 15px;
        display: none;
        gap: 10px;
    }

    .datetime-fields input {
        padding: 8px;
        font-size: 14px;
    }
    .custom-remark-btn{
        background:#6f42c1;
        border-color:#6f42c1;
    }

    .custom-remark-btn:hover{
        background:#5a32a3;
        border-color:#5a32a3;
    }
    .blur-row {
        background: #f8f9fa;
    }
    .blur-row td {
        cursor: not-allowed;
         user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }
    .blur-row .btn,
    .blur-row button,
    .blur-row a {
        pointer-events: none;
        cursor: not-allowed !important;
        opacity: 0.6;
    }
</style>
@if(session('success') || session('error'))
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">
    @if(session('success'))
    <div class="toast align-items-center text-white bg-success border-0 show shadow-lg" id="sessionToast" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                ✔ {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="toast align-items-center text-white bg-danger border-0 show shadow-lg" id="sessionToast" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                ✖ {{ session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>
@endif
<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Campaign Details</h4>
            <div>
            {{-- <button type="button" class="btn btn-sm btn-info guestBtn" data-bs-toggle="modal" data-bs-target="#guestModal" data-value="{{ $campaigns->id }}" title="Guest"><i class="bi bi-person-plus-fill"></i></i></button> --}}
            {{-- <a href="{{ route('campaign.campaigns.edit', $campaigns->id) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-pencil-square"></i> Edit
            </a> --}}
            <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back
            </a>
            </div>
        </div>
        <div class="card-body">
            <h5 class="text-primary mb-3">Brand Requirements</h5>
            <div class="card p-3 h-100 mb-4">
                <small class="text-muted">Deliverables</small>
                <div class="row">
                    @foreach($grouped as $requirement => $items)
                        <div class="col-md-4 mb-4"> {{-- 3 per row --}}
                            <div class="card shadow-sm h-100 border-0">

                                <div class="card-header bg-light fw-bold text-dark">
                                    {{ $requirement }}
                                </div>

                                <div class="card-body p-0">
                                    @foreach($items as $item)
                                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                            <span class="text-muted">
                                                {{ $item->deliverable->name ?? '-' }}
                                            </span>
                                            <span class="fw-semibold text-dark">
                                                {{ $item->value ?? '-' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- BASIC DETAILS --}}
            <h5 class="text-primary mb-3">Brand personal detail</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Campaign Name</small>
                    <div class="fw-semibold">{{ $campaigns->camaping_name }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Brand Name</small>
                    <div class="fw-semibold">{{ $campaigns->brand_name }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Client Name</small>
                    <div class="fw-semibold">{{ $campaigns->client_name }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted">Email</small>
                    <div class="fw-semibold">{{ $campaigns->email }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Contact Person</small>
                    <div class="fw-semibold">{{ $campaigns->contact_person ?? '-' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Whatsapp Number</small>
                    <div class="fw-semibold">{{ $campaigns->whats_up ?? '-' }}</div>
                </div>
            </div>
            <hr>
            {{-- PERSONAL DETAILS --}}

            <div class="row">
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Website</small>
                    <div class="fw-semibold">{{ $campaigns->website ?? '—' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Primary Platform </small>
                    <div class="fw-semibold">{{ $campaigns->platform_type ?? '—' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted">Budget Range</small>
                    <div class="fw-semibold">{{ $campaigns->budget_range ?? '—' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted">Followers Range</small>
                    <div class="fw-semibold">{{ $campaigns->followers_range ?? '—' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Target Region / City </small>
                    <div class="fw-semibold">{{ $campaigns->target_region_city ?? '—' }}</div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <small class="text-muted"> Campaign Goal / Objective </small>
                <div class="fw-semibold">{{ $campaigns->campagin_goal ?? '—' }}</div>
            </div>
            <div class="col-md-12 mb-3">
                <small class="text-muted"> Requiremments </small>
                <div class="fw-semibold">{{ $campaigns->requirements ?? '—' }}</div>
            </div>
            <hr>
            <div class="col-md-12 mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <div>
                        </div>
                    </div>
                    <div class="row gap-4">
                        <div class="w-100">
                            <table id="influencerTable" class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Influencer Budget</th>
                                        <th>Our Budget</th>
                                        <th>Contact Mobile</th>
                                        <th>Interested In</th>
                                        <th>Whatsapp</th>
                                        <th>Instagram</th>
                                        <th>Youtube</th>
                                        <th>Facebook</th>
                                        <th>Linkedin</th>
                                        <th>Twitter</th>
                                        <th>Other Social</th>
                                        <th>Instagram Followers</th>
                                        <th>Youtube Subscribers</th>
                                        <th>Facebook Followers</th>
                                        <th>Twitter Followers</th>
                                        <th>Other Followers</th>
                                        <th>Niche</th>
                                        <th>Age</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Country</th>
                                        <th>Language</th>
                                        <th>Gender</th>
                                        <th>Currency</th>
                                        <th>Reel Commercial</th>
                                        <th>Integrated Commercial</th>
                                        <th>Dedicated Commercial</th>
                                        <th>Story Commercial</th>
                                        <th>Static Commercial</th>
                                        <th>Linkedin Commercial</th>
                                        <th>Facebook Commercial</th>
                                        <th>Twitter Commercial</th>
                                        <th>Message</th>
                                        <th>UGC Creator</th>
                                        <th>Video Editing</th>
                                        <th>Managed By</th>
                                        <th>Manager Name</th>
                                        <th>Manager Mobile</th>
                                        <th>Manager Website</th>
                                        <th>Pet Type</th>
                                        <th>Shoot Type</th>
                                        <th>Tools</th>
                                        <th>UGC Shoot Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <hr>
                        <div>
                           <div class="d-flex justify-content-between mb-2">
                                <div>
                                </div>
                            </div>
                            <table id="influencerEntryTable" class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Influencer Budget</th>
                                        <th>Our Budget</th>
                                        <th>Contact Mobile</th>
                                        <th>Interested In</th>
                                        <th>Whatsapp</th>
                                        <th>Instagram</th>
                                        <th>Youtube</th>
                                        <th>Facebook</th>
                                        <th>Linkedin</th>
                                        <th>Twitter</th>
                                        <th>Other Social</th>
                                        <th>Instagram Followers</th>
                                        <th>Youtube Subscribers</th>
                                        <th>Facebook Followers</th>
                                        <th>Twitter Followers</th>
                                        <th>Other Followers</th>
                                        <th>Niche</th>
                                        <th>Age</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Country</th>
                                        <th>Language</th>
                                        <th>Gender</th>
                                        <th>Currency</th>
                                        <th>Reel Commercial</th>
                                        <th>Integrated Commercial</th>
                                        <th>Dedicated Commercial</th>
                                        <th>Story Commercial</th>
                                        <th>Static Commercial</th>
                                        <th>Linkedin Commercial</th>
                                        <th>Facebook Commercial</th>
                                        <th>Twitter Commercial</th>
                                        <th>Message</th>
                                        <th>UGC Creator</th>
                                        <th>Video Editing</th>
                                        <th>Managed By</th>
                                        <th>Manager Name</th>
                                        <th>Manager Mobile</th>
                                        <th>Manager Website</th>
                                        <th>Pet Type</th>
                                        <th>Shoot Type</th>
                                        <th>Tools</th>
                                        <th>UGC Shoot Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                            {{-- <div class="mt-3">
                                <nav>
                                    <ul class="pagination">
                                        {{ $influencerEntryUser->links() }}
                                    </ul>
                                </nav>
                            </div> --}}
                        </div>
                    </div>
                </div>
            <hr>
            <div class="row justify-content-between p-2">
                <small class="text-muted mb-3">
                    Submitted on {{ $campaigns->created_at->format('d M, Y h:i A') }}
                </small>
                <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                    ← Back to List
                </a>
            </div>
        </div>
    </div>
</div>
{{-- Admin remarks to guest Influencer --}}
<div class="modal fade" id="adminRemarksToGuestModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Admin to Guest Remarks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="adminRemarksToGuestList">
          <div class="d-flex justify-content-between mb-2">
            <h6></h6>
          </div>
          <div class="table-responsive">
            <table id="adminRemarksToGuestTable" class="table table-hover" style="width: 100% !important; word-break: break-all;">
                <thead class="table-light">
                    <tr>
                        <th class="w-25">Name/Date</th>
                        <th class="w-75">Comment</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- Admin remarks to guest Influencer Entry--}}
<div class="modal fade" id="adminRemarksToGuestEntryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Admin to Guest Remarks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="adminRemarksToGuestEntryList">
          <div class="d-flex justify-content-between mb-2">
            <h6></h6>
          </div>
          <div class="table-responsive">
            <table id="adminRemarksToGuestEntryTable" class="table table-hover" style="width: 100% !important; word-break: break-all;">
                <thead class="table-light">
                    <tr>
                        <th class="w-25">Name/Date</th>
                        <th class="w-75">Comment</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- Guest remarks to admin Influencer --}}
<div class="modal fade" id="guestRemarksToAdminModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Guest to Admin Remarks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="guestRemarksToAdminList">
          <div class="d-flex justify-content-between mb-2">
            <h6></h6>
            <button class="btn btn-sm btn-primary" onclick="showAdminRemarksToGuestForm()">+ Add Remark</button>
          </div>
          <div class="table-responsive">
            <table id="guestRemarksToAdminTable" class="table table-hover" style="width: 100% !important; word-break: break-all;">
                <thead class="table-light">
                    <tr>
                        <th class="w-25">Name/Date</th>
                        <th class="w-75">Comment</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
          </div>
        </div>
        <div id="guestRemarksToAdminForm" style="display:none;">
          <form id="guestRemarksToAdminFormSubmit" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Remark</label>
                <textarea name="guestRemark" class="form-control" placeholder="Enter Guest remark..." required></textarea>
            </div>
            <input type="hidden" name="campaignId" value="{{ $campaigns->id }}">
            <input type="hidden" name="guestRemarksToAdminInfluencerId" id="guestRemarksToAdminInfluencerId">
            <div class="d-flex justify-content-between">
              <button id="commentBackBtn" type="button" class="btn btn-secondary" onclick="showAdminRemarksToGuestList()">Back</button>
              <button type="submit" class="btn btn-success">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- Guest remarks to admin Influencer Entry--}}
<div class="modal fade" id="guestRemarksToAdminEntryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Guest to Admin Remarks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="guestRemarksToAdminEntryList">
          <div class="d-flex justify-content-between mb-2">
            <h6></h6>
            <button class="btn btn-sm btn-primary" onclick="showAdminRemarksToGuestEntryForm()">+ Add Remark</button>
          </div>
          <div class="table-responsive">
            <table id="guestRemarksToAdminEntryTable" class="table table-hover" style="width: 100% !important; word-break: break-all;">
                <thead class="table-light">
                    <tr>
                        <th class="w-25">Name/Date</th>
                        <th class="w-75">Comment</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
          </div>
        </div>
        <div id="guestRemarksToAdminEntryForm" style="display:none;">
          <form id="guestRemarksToAdminEntryFormSubmit" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Remark</label>
                <textarea name="guestRemark" class="form-control" placeholder="Enter Guest remark..." required></textarea>
            </div>
            <input type="hidden" name="campaignId" value="{{ $campaigns->id }}">
            <input type="hidden" name="guestRemarksToAdminInfluencerEntryId" id="guestRemarksToAdminInfluencerEntryId">
            <input type="hidden" value="InfluencerEntry" name="guestRemarksToAdminInfluencerEntryTag" id="guestRemarksToAdminInfluencerEntryTag">

            <div class="d-flex justify-content-between">
              <button id="commentBackBtn" type="button" class="btn btn-secondary" onclick="showAdminRemarksToGuestEntryList()">Back</button>
              <button type="submit" class="btn btn-success">Save</button>
            </div>
          </form>
        </div>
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
    // admin to guest remark model Influencer
    document.querySelectorAll('.guestRemarksToAdminbtn').forEach(btn => {
    btn.addEventListener('click', function () {
        let value = this.dataset.value;
        console.log(value);
        document.getElementById('guestRemarksToAdminInfluencerId').value = value;
    });
    });
    function showAdminRemarksToGuestForm() {
        document.getElementById('guestRemarksToAdminList').style.display = 'none';
        document.getElementById('guestRemarksToAdminForm').style.display = 'block';
    }
    function showAdminRemarksToGuestList() {
        document.getElementById('guestRemarksToAdminList').style.display = 'block';
        document.getElementById('guestRemarksToAdminForm').style.display = 'none';
        document.getElementById('guestRemarksToAdminFormSubmit').reset();
    }
    // admin to guest remark model Influencer Entry
    document.querySelectorAll('.guestRemarksToAdminEntrybtn').forEach(btn => {
    btn.addEventListener('click', function () {
        let value = this.dataset.value;
        console.log(value);
        document.getElementById('guestRemarksToAdminInfluencerEntryId').value = value;
    });
    });
    function showAdminRemarksToGuestEntryForm() {
        document.getElementById('guestRemarksToAdminEntryList').style.display = 'none';
        document.getElementById('guestRemarksToAdminEntryForm').style.display = 'block';
    }
    function showAdminRemarksToGuestEntryList() {
        document.getElementById('guestRemarksToAdminEntryList').style.display = 'block';
        document.getElementById('guestRemarksToAdminEntryForm').style.display = 'none';
        document.getElementById('guestRemarksToAdminEntryFormSubmit').reset();
    }
</script>
{{-- admin to guest remarks --}}
<script>
    function formatDate(date) {
        let d = new Date(date);
        return d.toLocaleString();
    }

    let adminRemarksToGuestTable;
    let adminRemarksToGuestEntryTable;

    let currentInfluencerId = null;
    let currentCampaignId = null;

    function openAdminGuestRemarkModal(influencerId, campaignId, type) {
        currentInfluencerId = influencerId;
        currentCampaignId = campaignId;

        if (type === 'influencer') {

            $('#adminRemarksToGuestInfluencerId').val(influencerId);

            if (!$.fn.DataTable.isDataTable('#adminRemarksToGuestTable')) {

                adminRemarksToGuestTable = $('#adminRemarksToGuestTable').DataTable({
                    processing: true,
                    destroy: true,
                    ajax: {
                        url: "/campaign/getadminGuestInfluencerRemark/" + currentInfluencerId,
                        type: "GET"
                    },
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row) {
                                return `
                                    ${row.users?.name ?? '-'}<br>
                                    ${formatDate(row.created_at)}
                                `;
                            }
                        },
                        {
                            data: 'comment'
                        }
                    ],
                    order: [[0, 'desc']]
                });

            } else {
                adminRemarksToGuestTable.ajax.url(
                    "/campaign/getadminGuestInfluencerRemark/" + currentInfluencerId
                ).load();
            }

        } else {

            if (!$.fn.DataTable.isDataTable('#adminRemarksToGuestEntryTable')) {

                adminRemarksToGuestEntryTable = $('#adminRemarksToGuestEntryTable').DataTable({
                    processing: true,
                    destroy: true,
                    ajax: {
                        url: "/campaign/getadminGuestInfluencerEntryRemark/" + currentInfluencerId,
                        type: "GET"
                    },
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row) {
                                return `
                                    ${row.users?.name ?? '-'}<br>
                                    ${formatDate(row.created_at)}
                                `;
                            }
                        },
                        {
                            data: 'comment'
                        }
                    ],
                    order: [[0, 'desc']]
                });

            } else {
                adminRemarksToGuestEntryTable.ajax.url(
                    "/campaign/getadminGuestInfluencerEntryRemark/" + currentInfluencerId
                ).load();
            }
        }
    }
</script>
{{-- guest to admin remarks --}}
<script>
    function formatDate(date) {
        let d = new Date(date);
        return d.toLocaleString();
    }

    let guestRemarksToAdminTable;
    let guestRemarksToAdminEntryTable;

    let guestCurrentInfluencerId = null;
    let guestCurrentCampaignId = null;

    function openGuestToAdminRemarkModal(influencerId, campaignId, type) {
        guestCurrentInfluencerId = influencerId;
        guestCurrentCampaignId = campaignId;

        if (type === 'influencer') {

            $('#guestRemarksToAdminInfluencerId').val(influencerId);

            if (!$.fn.DataTable.isDataTable('#guestRemarksToAdminTable')) {

                guestRemarksToAdminTable = $('#guestRemarksToAdminTable').DataTable({
                    processing: true,
                    destroy: true,
                    ajax: {
                        url: "/getGuestAdminInfluencerRemark/" + guestCurrentInfluencerId,
                        type: "GET"
                    },
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row) {
                                return `
                                    ${row.users?.name ?? '-'}<br>
                                    ${formatDate(row.created_at)}
                                `;
                            }
                        },
                        {
                            data: 'comment'
                        }
                    ],
                    order: [[0, 'desc']]
                });

            } else {
                guestRemarksToAdminTable.ajax.url(
                    "/getGuestAdminInfluencerRemark/" + guestCurrentInfluencerId
                ).load();
            }

        } else {

            if (!$.fn.DataTable.isDataTable('#guestRemarksToAdminEntryTable')) {

                guestRemarksToAdminEntryTable = $('#guestRemarksToAdminEntryTable').DataTable({
                    processing: true,
                    destroy: true,
                    ajax: {
                        url: "/getGuestAdminInfluencerEntryRemark/" + guestCurrentInfluencerId,
                        type: "GET"
                    },
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row) {
                                return `
                                    ${row.users?.name ?? '-'}<br>
                                    ${formatDate(row.created_at)}
                                `;
                            }
                        },
                        {
                            data: 'comment'
                        }
                    ],
                    order: [[0, 'desc']]
                });

            } else {
                guestRemarksToAdminEntryTable.ajax.url(
                    "/getGuestAdminInfluencerEntryRemark/" + guestCurrentInfluencerId
                ).load();
            }
        }
    }
</script>
{{-- guest to admin remark submit --}}
<script>
    $(document).ready(function () {
    $('#guestRemarksToAdminFormSubmit').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let formData = form.serialize();

            let influencerEntryId = $('#guestRemarksToAdminRemarkInput').val();
            let influencerEntryTag = $('guestRemarksToAdminInfluencerEntryTag').val();
            let campaignId = $('#campaignId').val();

            $.ajax({
                url: "{{ route('guests.guestAdminRemark') }}",
                type: "POST",
                data: formData,
                success: function (response) {
                    form[0].reset();
                    guestRemarksToAdminTable.ajax.reload(null, false);
                    showAdminRemarksToGuestList();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });
        });
        $('#guestRemarksToAdminEntryFormSubmit').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let formData = form.serialize();

            let influencerEntryId = $('#guestRemarksToAdminRemarkInput').val();
            let influencerEntryTag = $('guestRemarksToAdminInfluencerEntryTag').val();
            let campaignId = $('#campaignId').val();

            $.ajax({
                url: "{{ route('guests.guestAdminRemark') }}",
                type: "POST",
                data: formData,
                success: function (response) {
                    form[0].reset();
                    guestRemarksToAdminEntryTable.ajax.reload(null, false);
                    showAdminRemarksToGuestEntryList();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });
        });
    });
</script>
{{-- script for loading data through data tables --}}
<script>
    let canInfluencerQuote = @json(guestModulePermissionHelper([18]));
    let canOurQuote = @json(guestModulePermissionHelper([19]));
    let canEntryInfluencerQuote = @json(guestModulePermissionHelper([24]));
    let canEntryOurQuote = @json(guestModulePermissionHelper([25]));
    let canContactMobile       = @json(guestModulePermissionHelper([26]));
    let canInterestedIn        = @json(guestModulePermissionHelper([27]));
    let canWhatsapp            = @json(guestModulePermissionHelper([28]));
    let canInstagram           = @json(guestModulePermissionHelper([29]));
    let canYoutube             = @json(guestModulePermissionHelper([30]));
    let canFacebook            = @json(guestModulePermissionHelper([31]));
    let canLinkedin            = @json(guestModulePermissionHelper([32]));
    let canTwitter             = @json(guestModulePermissionHelper([33]));
    let canOtherSocial         = @json(guestModulePermissionHelper([34]));
    let canInstaFollowers      = @json(guestModulePermissionHelper([35]));
    let canYtSubscribers       = @json(guestModulePermissionHelper([36]));
    let canFbFollowers         = @json(guestModulePermissionHelper([37]));
    let canTwFollowers         = @json(guestModulePermissionHelper([38]));
    let canOtherFollowers      = @json(guestModulePermissionHelper([39]));
    let canNiche               = @json(guestModulePermissionHelper([40]));
    let canAge                 = @json(guestModulePermissionHelper([41]));
    let canCity                = @json(guestModulePermissionHelper([42]));
    let canState               = @json(guestModulePermissionHelper([43]));
    let canCountry             = @json(guestModulePermissionHelper([44]));
    let canLanguage            = @json(guestModulePermissionHelper([45]));
    let canGender              = @json(guestModulePermissionHelper([46]));
    let canCurrency            = @json(guestModulePermissionHelper([47]));
    let canReelCommercial      = @json(guestModulePermissionHelper([48]));
    let canIntegratedCommercial= @json(guestModulePermissionHelper([49]));
    let canDedicatedCommercial = @json(guestModulePermissionHelper([50]));
    let canStoryCommercial     = @json(guestModulePermissionHelper([51]));
    let canStaticCommercial    = @json(guestModulePermissionHelper([52]));
    let canLinkedinCommercial  = @json(guestModulePermissionHelper([53]));
    let canFacebookCommercial  = @json(guestModulePermissionHelper([54]));
    let canTwitterCommercial   = @json(guestModulePermissionHelper([55]));
    let canMessage             = @json(guestModulePermissionHelper([56]));
    let canUgcCreator          = @json(guestModulePermissionHelper([57]));
    let canVideoEditing        = @json(guestModulePermissionHelper([58]));
    let canManagedBy           = @json(guestModulePermissionHelper([59]));
    let canManagerName         = @json(guestModulePermissionHelper([60]));
    let canManagerMobile       = @json(guestModulePermissionHelper([61]));
    let canManagerWebsite      = @json(guestModulePermissionHelper([62]));
    let canPetType             = @json(guestModulePermissionHelper([63]));
    let canShootType           = @json(guestModulePermissionHelper([64]));
    let canTools               = @json(guestModulePermissionHelper([65]));
    let canUgcShootType        = @json(guestModulePermissionHelper([66]));
    let canEntryContactMobile        = @json(guestModulePermissionHelper([67]));
    let canEntryInterestedIn         = @json(guestModulePermissionHelper([68]));
    let canEntryWhatsapp             = @json(guestModulePermissionHelper([69]));
    let canEntryInstagram            = @json(guestModulePermissionHelper([70]));
    let canEntryYoutube              = @json(guestModulePermissionHelper([71]));
    let canEntryFacebook             = @json(guestModulePermissionHelper([72]));
    let canEntryLinkedin             = @json(guestModulePermissionHelper([73]));
    let canEntryTwitter              = @json(guestModulePermissionHelper([74]));
    let canEntryOtherSocial          = @json(guestModulePermissionHelper([75]));
    let canEntryInstaFollowers       = @json(guestModulePermissionHelper([76]));
    let canEntryYtSubscribers        = @json(guestModulePermissionHelper([77]));
    let canEntryFbFollowers          = @json(guestModulePermissionHelper([78]));
    let canEntryTwFollowers          = @json(guestModulePermissionHelper([79]));
    let canEntryOtherFollowers       = @json(guestModulePermissionHelper([80]));
    let canEntryNiche                = @json(guestModulePermissionHelper([81]));
    let canEntryAge                  = @json(guestModulePermissionHelper([82]));
    let canEntryCity                 = @json(guestModulePermissionHelper([83]));
    let canEntryState                = @json(guestModulePermissionHelper([84]));
    let canEntryCountry              = @json(guestModulePermissionHelper([85]));
    let canEntryLanguage             = @json(guestModulePermissionHelper([86]));
    let canEntryGender               = @json(guestModulePermissionHelper([87]));
    let canEntryCurrency             = @json(guestModulePermissionHelper([88]));
    let canEntryReelCommercial       = @json(guestModulePermissionHelper([89]));
    let canEntryIntegratedCommercial = @json(guestModulePermissionHelper([90]));
    let canEntryDedicatedCommercial  = @json(guestModulePermissionHelper([91]));
    let canEntryStoryCommercial      = @json(guestModulePermissionHelper([92]));
    let canEntryStaticCommercial     = @json(guestModulePermissionHelper([93]));
    let canEntryLinkedinCommercial   = @json(guestModulePermissionHelper([94]));
    let canEntryFacebookCommercial   = @json(guestModulePermissionHelper([95]));
    let canEntryTwitterCommercial    = @json(guestModulePermissionHelper([96]));
    let canEntryMessage              = @json(guestModulePermissionHelper([97]));
    let canEntryUgcCreator           = @json(guestModulePermissionHelper([98]));
    let canEntryVideoEditing         = @json(guestModulePermissionHelper([99]));
    let canEntryManagedBy            = @json(guestModulePermissionHelper([100]));
    let canEntryManagerName          = @json(guestModulePermissionHelper([101]));
    let canEntryManagerMobile        = @json(guestModulePermissionHelper([102]));
    let canEntryManagerWebsite       = @json(guestModulePermissionHelper([103]));
    let canEntryPetType              = @json(guestModulePermissionHelper([104]));
    let canEntryShootType            = @json(guestModulePermissionHelper([105]));
    let canEntryTools                = @json(guestModulePermissionHelper([106]));
    let canEntryUgcShootType         = @json(guestModulePermissionHelper([107]));
    let selectedEmails = [];
    let commentsTable;
    let userRole = @json(auth()->check() ? auth()->user()->role : null);
    if (!userRole) {
        window.location.href = "{{ route('login') }}";
    }
    let campaignId = "{{ $campaigns->id }}";
    $(document).ready(function () {
       $('#influencerTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('guests.getGuestInfluencerDataList') }}",
                data: function (d) {
                    d.campaign_id = campaignId;
                }
            },
            order: [],
            columns: [
                { data: 'name' },
                { data: 'email' },
                { data: 'influencer_quote', visible: canEntryInfluencerQuote},
                { data: 'our_quote', visible: canEntryOurQuote},
                { data: 'contact_mobile', visible: canContactMobile },
                { data: 'interested_in', visible: canInterestedIn },
                { data: 'whatsapp', visible: canWhatsapp },
                { data: 'instagram', visible: canInstagram },
                { data: 'youtube', visible: canYoutube },
                { data: 'facebook', visible: canFacebook },
                { data: 'linkedin', visible: canLinkedin },
                { data: 'twitter', visible: canTwitter },
                { data: 'other_social', visible: canOtherSocial },
                { data: 'insta_followers', visible: canInstaFollowers },
                { data: 'yt_subscribers', visible: canYtSubscribers },
                { data: 'fb_followers', visible: canFbFollowers },
                { data: 'tw_followers', visible: canTwFollowers },
                { data: 'other_followers', visible: canOtherFollowers },
                { data: 'niche', visible: canNiche },
                { data: 'age', visible: canAge },
                { data: 'city', visible: canCity },
                { data: 'state', visible: canState },
                { data: 'country', visible: canCountry },
                { data: 'language', visible: canLanguage },
                { data: 'gender', visible: canGender },
                { data: 'currency', visible: canCurrency },
                { data: 'reel_commercial', visible: canReelCommercial },
                { data: 'integrated_commercial', visible: canIntegratedCommercial },
                { data: 'dedicated_commercial', visible: canDedicatedCommercial },
                { data: 'story_commercial', visible: canStoryCommercial },
                { data: 'static_commercial', visible: canStaticCommercial },
                { data: 'linkedin_commercial', visible: canLinkedinCommercial },
                { data: 'facebook_commercial', visible: canFacebookCommercial },
                { data: 'twitter_commercial', visible: canTwitterCommercial },
                { data: 'message', visible: canMessage },
                { data: 'ugc_creator', visible: canUgcCreator },
                { data: 'video_editing', visible: canVideoEditing },
                { data: 'managed_by', visible: canManagedBy },
                { data: 'manager_name', visible: canManagerName },
                { data: 'manager_mobile', visible: canManagerMobile },
                { data: 'manager_website', visible: canManagerWebsite },
                { data: 'pet_type', visible: canPetType },
                { data: 'shoot_type', visible: canShootType },
                { data: 'tools', visible: canTools },
                { data: 'ugc_shoot_type', visible: canUgcShootType },
                { data: 'action', orderable: false, searchable: false }
            ],
            responsive: true,
            pageLength: 5,
            lengthMenu: [[5,10, 25, 50, 100], [5,10, 25, 50, 100]],
        });

        let influencerEntryTable = $('#influencerEntryTable').DataTable({
            processing: true,
            serverSide: true,

            ajax: {
                url: "{{ route('guests.getGuestInfluencerEntryDataList') }}",
                type: "GET",
                data: function (d) {
                    d.campaign_id = campaignId;
                },
                dataSrc: function (json) {
                    selectedEmails = [];

                    json.data.forEach(function (row) {
                        if (row.email && row.email !== '-') {
                            selectedEmails.push(row.email);
                        }
                    });

                    // console.log("All Emails:", selectedEmails);

                    return json.data;
                }
            },

            order: [],
            columns: [
                { data: 'name' },
                { data: 'email' },

                { data: 'influencer_quote', visible: canEntryInfluencerQuote },
                { data: 'our_quote', visible: canEntryOurQuote },

                { data: 'contact_mobile', visible: canEntryContactMobile },
                { data: 'interested_in', visible: canEntryInterestedIn },
                { data: 'whatsapp', visible: canEntryWhatsapp },
                { data: 'instagram', visible: canEntryInstagram },
                { data: 'youtube', visible: canEntryYoutube },
                { data: 'facebook', visible: canEntryFacebook },
                { data: 'linkedin', visible: canEntryLinkedin },
                { data: 'twitter', visible: canEntryTwitter },
                { data: 'other_social', visible: canEntryOtherSocial },

                { data: 'insta_followers', visible: canEntryInstaFollowers },
                { data: 'yt_subscribers', visible: canEntryYtSubscribers },
                { data: 'fb_followers', visible: canEntryFbFollowers },
                { data: 'tw_followers', visible: canEntryTwFollowers },
                { data: 'other_followers', visible: canEntryOtherFollowers },

                { data: 'niche', visible: canEntryNiche },
                { data: 'age', visible: canEntryAge },
                { data: 'city', visible: canEntryCity },
                { data: 'state', visible: canEntryState },
                { data: 'country', visible: canEntryCountry },
                { data: 'language', visible: canEntryLanguage },
                { data: 'gender', visible: canEntryGender },
                { data: 'currency', visible: canEntryCurrency },

                { data: 'reel_commercial', visible: canEntryReelCommercial },
                { data: 'integrated_commercial', visible: canEntryIntegratedCommercial },
                { data: 'dedicated_commercial', visible: canEntryDedicatedCommercial },
                { data: 'story_commercial', visible: canEntryStoryCommercial },
                { data: 'static_commercial', visible: canEntryStaticCommercial },
                { data: 'linkedin_commercial', visible: canEntryLinkedinCommercial },
                { data: 'facebook_commercial', visible: canEntryFacebookCommercial },
                { data: 'twitter_commercial', visible: canEntryTwitterCommercial },

                { data: 'message', visible: canEntryMessage },
                { data: 'ugc_creator', visible: canEntryUgcCreator },
                { data: 'video_editing', visible: canEntryVideoEditing },

                { data: 'managed_by', visible: canEntryManagedBy },
                { data: 'manager_name', visible: canEntryManagerName },
                { data: 'manager_mobile', visible: canEntryManagerMobile },
                { data: 'manager_website', visible: canEntryManagerWebsite },

                { data: 'pet_type', visible: canEntryPetType },
                { data: 'shoot_type', visible: canEntryShootType },
                { data: 'tools', visible: canEntryTools },
                { data: 'ugc_shoot_type', visible: canEntryUgcShootType },
                { data: 'action', orderable: false, searchable: false }
            ],
            responsive: true,
            pageLength: 5,
            lengthMenu: [[5,10, 25, 50, 100], [5,10, 25, 50, 100]],
        });
    });
</script>
@endsection
