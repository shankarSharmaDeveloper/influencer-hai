@php
require_once app_path('Helpers/HasPermission.php');
require_once app_path('Helpers/EmailStatus.php');
@endphp
@extends('admin.layouts.app')
@section('title', 'Influencers Entry List')
@section('content')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<style>
    .upload-btn,
    .upload-btn-add,
    .dropdown-toggle {
        font-size: 14px;
        height: 38px;
        display: flex;
        align-items: center;
    }

    .upload-btn {
        border-top-left-radius: 10px !important;
        border-bottom-left-radius: 10px !important;
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .upload-btn-add {
        border-radius: 10px !important;
    }

    .select2-container .select2-search--inline .select2-search__field{
        height: 35px !important;
        display: inline-flex;
        align-items: center;
    }
    /* Filter group (each label + input) */
    .filter-group {
        border: 1px solid #d1d5db;           /* light gray */
        border-radius: 6px;
        background: transparent;
        padding: 6px 10px;
        transition: border-color 0.18s ease;
        min-height: 30px;                    /* consistent collapsed height */
    }

    .filter-group:hover {
        border-color: #9ca3af;
    }

    /* Toggle button styling */
    .filter-toggle {
        background: transparent;
        border: none;
        padding: 0;
        width: 100%;
        text-align: left;
        font-size: 0.81rem;                  /* small but readable ~13px */
        font-weight: 600;
        color: #111827;                      /* near-black */
        display: flex;
        align-items: center;
        justify-content: space-between;
        line-height: 1.2;
    }

    .filter-toggle:hover,
    .filter-toggle:focus {
        color: #1d4ed8;                      /* blue accent on hover */
        text-decoration: none;
    }

    .filter-toggle .chevron {
        font-size: 0.9rem;
        margin-left: 6px;
        transition: transform 0.22s ease;
    }

    .filter-toggle[aria-expanded="true"] .chevron {
        transform: rotate(180deg);
    }

    /* Content padding when open */
    .collapse-content {
        padding-top: 8px;
        padding-bottom: 6px;
    }

    /* Prevent label text wrapping */
    .filter-toggle span.label-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        flex: 1;
    }

    /* Search / Reset buttons */
    .filter-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        padding: 6px 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: transparent;
        min-height: 52px;
    }

    .btn-search {
        font-size: 0.81rem;
        font-weight: 600;
        padding: 6px 18px;
        background-color: #3b82f6;
        border: none;
        color: white;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .btn-search:hover:not(:disabled) {
        background-color: #2563eb;
    }

    .btn-search:disabled {
        background-color: #9ca3af;
        opacity: 0.75;
    }

    .btn-reset {
        font-size: 0.81rem;
        font-weight: 600;
        padding: 6px 18px;
        background: transparent;
        border: 1px solid #d1d5db;
        color: #374151;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .btn-reset:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
    }
    .label-text{
        font-size: 1rem;
        font-weight: 100;
    }
    .form-select{
        font-size: 0.8em;
    }
    .select2-results__option {
        font-size: 0.8em !important;
        padding: 6px 12px !important;
    }

    .select2-selection__choice,
    .select2-selection__rendered {
        font-size: 0.8em !important;
    }

    .select2-search__field {
        font-size: 0.8em !important;
    }
    .form-control::placeholder,
    .form-select::placeholder,
    .form-select option[disabled] {
        font-size: 0.84rem;
        opacity: 1;
    }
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
    .btn-campaign{
        font-weight: 900;
        color: white;
        background-color: rgb(3, 126, 133);
    }
    .btn-campaign:hover{
        font-weight: 900;
        color: white;
        background-color: rgb(208, 194, 242);
    }
    .slider-container {
        position: relative;
        width: 100%;
    }
    #age-min-value , #age-max-value {
            color: #0d6efd;
            font-weight: 600;
        }
    /* Base slider styling */
    input[type="range"].slider {
        -webkit-appearance: none;
        appearance: none;
        width: 100%;
        cursor: pointer;
        outline: none;
        border-radius: 15px;
        height: 6px;
        background: #ccc;
        position: absolute;
        top: 0;
        pointer-events: auto;
    }

    /* Thumb styling */
    input[type="range"].slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        height: 15px;
        width: 15px;
        background-color: #0d6dfc;
        border-radius: 50%;
        border: none;
        pointer-events: all;
        transition: 0.2s ease-in-out;
    }

    input[type="range"].slider::-moz-range-thumb {
        height: 15px;
        width: 15px;
        background-color: #0d6dfc;
        border-radius: 50%;
        border: none;
        transition: 0.2s ease-in-out;
    }

    /* Hover / focus / active effects */
    input[type="range"].slider::-webkit-slider-thumb:hover,
    input[type="range"].slider:focus::-webkit-slider-thumb,
    input[type="range"].slider:active::-webkit-slider-thumb {
        box-shadow: 0 0 0 10px rgba(13, 109, 252, 0.3);
    }

    input[type="range"].slider::-moz-range-thumb:hover,
    input[type="range"].slider:focus::-moz-range-thumb,
    input[type="range"].slider:active::-moz-range-thumb {
        box-shadow: 0 0 0 10px rgba(13, 109, 252, 0.3);
    }

    .star-checkbox {
        display: none;
    }

    .star-label {
        cursor: pointer;
        font-size: 20px;
    }

    .star-label i {
        color: #ccc;
        transition: 0.2s;
    }

    .star-checkbox:checked + .star-label i {
        color: gold;
    }

    .emailverify{
        height: 5rem;
    }

    /* Value display */
    .value, #followers-min-value, #followers-max-value {
        font-size: 16px;
        width: auto;
        text-align: center;
    }

    :root {
        --ck-z-default: 100;
        --ck-z-modal: calc(var(--ck-z-default) + 999);
    }
    .status-dot {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .status-verified {
        background-color: #28a745;
    }

    .status-unverified {
        background-color: #dc3545;
    }

    .status-pending {
        background-color: #ffc107;
    }
    .filter-card {
        cursor: pointer;
        transition: all .2s ease;
    }

    .filter-card:hover {
        transform: translateY(-3px);
    }

    .filter-card.active {
        border: 3px solid #0d6efd !important;
    }

    a.me-2.text-decoration-none span {
        margin-left: 8px;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
<div class="page-header mb-4">
    <h3 class="page-title">Influencers Entry List</h3>
    @include('partials.breadcrumb' , ['title' => 'Influencers Entry List'])
</div>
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
<div id="import-success" class="alert alert-success d-none container"></div>
<div id="import-errors" class="alert alert-danger d-none container">
    <strong>Import Errors:</strong>
    <ul class="mb-0" id="import-error-list"></ul>
</div>
<div class="container">
    @if(auth()->user()->role == 'admin')
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="emailverify card bg-success text-white border-0 rounded-4 filter-card" data-filter="verified">
                    <div class="card-body text-center">
                        <h6 class="fw-bold">Total Verified Emails</h6>
                        <h4>{{ verifiedCount() }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="emailverify card bg-danger text-white border-0 rounded-4 filter-card" data-filter="not_verified">
                    <div class="card-body text-center">
                        <h6 class="fw-bold">Total Not Verified Emails</h6>
                        <h4>{{ notVerifiedCount() }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="emailverify card bg-warning border-0 rounded-4 filter-card" data-filter="pending">
                    <div class="card-body text-center text-white">
                        <h6 class="fw-bold">Total Pending Verification Emails</h6>
                        <h4>{{ pendingCount() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="mb-4 d-flex justify-content-end align-items-center">
        <div class="btn-group custom-upload gap-2">
            <div>
                <input type="file" id="fileInput" hidden>
                @admin
                <form action="{{ route('influencer-entry.meta-import') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="btn-group">
                        <label for="excelFile"
                            class="btn btn-primary px-3 upload-btn mb-0 d-flex align-items-center"
                            style="cursor: pointer;">
                            Meta Excel Import
                        </label>
                        <button type="button"
                                class="btn btn-primary dropdown-toggle dropdown-toggle-split"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            <span class="visually-hidden">Toggle Dropdown</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('influencer-entry.metaExcelDownload') }}">
                                    Download Format
                                </a>
                            </li>
                        </ul>
                    </div>
                    <input type="file"
                        id="excelFile"
                        name="file"
                        accept=".xlsx,.csv"
                        hidden
                        required>
                </form>
                @endadmin
            </div>
            <div>
                <input type="file" id="fileInput" hidden>
                @admin
                <form action="{{ route('influencer-entry.excel-import') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="btn-group">
                        <label for="excelFile"
                            class="btn btn-primary px-3 upload-btn mb-0 d-flex align-items-center"
                            style="cursor: pointer;">
                            Import Influencer
                        </label>
                        <button type="button"
                                class="btn btn-primary dropdown-toggle dropdown-toggle-split"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            <span class="visually-hidden">Toggle Dropdown</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('influencer-entry.download') }}">
                                    Download Format
                                </a>
                            </li>
                        </ul>
                    </div>
                    <input type="file"
                        id="excelFile"
                        name="file"
                        accept=".xlsx,.csv"
                        hidden
                        required>
                </form>
                @endadmin
            </div>
            @if(hasModulePermission([31]))
            <a href="{{ route('influencer-entry.influencers.create') }}"
               class="btn btn-primary px-3 ms-3 upload-btn-add">
                Add Influencer Entry
            </a>
            @endif
        </div>
    </div>
<div class="row mb-3">
    <form id="combinedSearchForm" class="w-100">
        <div class="row g-3">

            <!-- Name / Email -->
            <div class="col-lg-4 col-md-6">
                <label for="search" class="form-label fw-bold">Name / Email</label>
                <input type="text"
                    name="query"
                    id="search"
                    class="form-control border border-primary"
                    placeholder="Search name or email...">
            </div>

            <!-- Niche -->
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Niche</label>
                <select class="form-select border border-primary js-niche-multiple"
                        name="niche[]"
                        multiple>
                    @foreach ($niches as $niche)
                        <option value="{{ $niche }}">{{ $niche }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Platform -->
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Platform</label>
                <select class="form-select border border-primary js-platform"
                        name="platform[]"
                        multiple>
                    <option value="instagram">Instagram</option>
                    <option value="youtube">YouTube</option>
                    <option value="twitter">Twitter</option>
                    <option value="facebook">Facebook</option>
                    <option value="linkedin">LinkedIn</option>
                </select>
            </div>

            <!-- Gender -->
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Gender</label>
                <select class="form-select border border-primary"
                        id="gender"
                        name="gender">
                    <option value="" selected disabled>Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- Subadmin -->
            @if(hasModulePermission([37]))
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Subadmin</label>
                <select class="form-select border border-primary js-subadmin-multiple"
                        id="subadmin"
                        name="subadmin[]"
                        multiple>
                    @foreach($subadmins as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <!-- Favorites -->
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Favorites</label>
                <select class="form-select border border-primary"
                        id="favorites"
                        name="favorites">
                    <option value="" selected disabled>Select...</option>
                    <option value="favorites_exists">Exists</option>
                    <option value="favorites_not_exists">Not Exists</option>
                </select>
            </div>

            <!-- Mobile -->
            <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Mobile</label>
                <select class="form-select border border-primary"
                        id="mobile_exists"
                        name="mobile_exists">
                    <option value="" selected disabled>Select...</option>
                    <option value="mobile_exists">Exists</option>
                    <option value="mobile_not_exists">Not Exists</option>
                </select>
            </div>

            <!-- Age -->
            {{-- <div class="col-lg-4 col-md-6">
                <label class="form-label fw-bold">Age</label>

                <div class="slider-container position-relative mb-2">
                    <input type="range" min="15" max="61" value="15" id="age_min" class="slider">
                    <input type="range" min="15" max="61" value="61" id="age_max" class="slider">
                </div>

                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Min: <strong id="age-min-value">15</strong></span>
                    <span>Max: <strong id="age-max-value">61</strong></span>
                </div>

                <div class="d-flex gap-2">
                    <div class="flex-fill">
                        <input type="number"
                            min="15"
                            max="61"
                            id="age_min_input"
                            class="form-control border border-primary"
                            placeholder="Min">
                    </div>

                    <div class="flex-fill">
                        <input type="number"
                            min="15"
                            max="61"
                            id="age_max_input"
                            class="form-control border border-primary"
                            placeholder="Max">
                    </div>
                </div>
            </div> --}}
            <div class="col-lg-4 col-md-6">
                    <label class="form-label fw-bold">Age</label>

                    <div id="age-slider" class="mt-3"></div>

                    <div class="d-flex justify-content-between mt-3">
                        <span>Min Age: <strong id="age-min-value">15</strong></span>
                        <span>Max Age: <strong id="age-max-value">61</strong></span>
                    </div>

                    <!-- Hidden inputs for form submission -->
                    <input type="hidden" id="age_min_input" name="age_min" value="15">
                    <input type="hidden" id="age_max_input" name="age_max" value="61">
                </div>

            <!-- Buttons -->
            <div class="col-lg-4">
                <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
                    <button type="submit" class="btn btn-primary" id="searchBtn">
                        Search
                    </button>

                    <button type="button" class="btn btn-secondary" id="resetBtn">
                        Reset
                    </button>

                    @admin
                    <button type="button"
                            id="sendMailBtn"
                            class="btn btn-warning d-inline-flex align-items-center gap-1"
                            data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                        Send Mail
                        <i class="bi bi-send-fill"></i>
                    </button>
                    @endadmin
                </div>
            </div>

        </div>
</form>
</div>
 <div class="modal fade" id="exampleModal" data-focus="false" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                <textarea name="message" id="message" rows="6" class="form-control shadow-sm border"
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
    <div class="card">
        <div class="card-body p-2">
            <div id="loader" class="text-center my-3" style="display: none;">
                    <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading..." style="width: 50px;">
                </div>
            <div class="table-responsive">
                    <table id="influencerTable" class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                {{-- <th>Contact</th> --}}
                                <th>Platform</th>
                                <th>Niche</th>
                                <th>Mail Sent On</th>
                                <th>Created</th>
                                <th>Actions</th>
                                <th></th>
                            </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <button id="backBtn" class="btn btn-secondary d-none mt-2">Back to List</button>
</div>
<div id="mailLoader" class="loading-overlay" style="display: none;">
    <div class="spinner-border text-light" style="width: 4rem; height: 4rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="mt-3 text-light fs-5 fw-medium">
        Sending email... Please wait
    </div>
</div>
{{-- campaign list modal --}}
<div class="modal fade" id="campaignModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Select Campaign</h5>
            </div>

            {{-- <div class="p-2">
                <input type="text" id="campaignSearch" class="form-control" placeholder="Search Campaign...">
            </div> --}}

            <div class="modal-body">
                <div id="campaignList"></div>
            </div>

        </div>
    </div>
</div>
{{-- campaign list modal --}}
@endsection

@push('scripts')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css"/>
<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- script for closing dropdowns --}}
<script>
    function closeAllFilters() {
        document.querySelectorAll('.collapse-content.show').forEach(openCollapse => {
            bootstrap.Collapse.getOrCreateInstance(openCollapse).hide();
        });
    }

    // Close other filters when opening one
    document.querySelectorAll('.filter-toggle').forEach(button => {
        button.addEventListener('click', function () {

            const target = document.querySelector(this.dataset.bsTarget);

            document.querySelectorAll('.collapse-content.show').forEach(openCollapse => {
                if (openCollapse !== target) {
                    bootstrap.Collapse.getOrCreateInstance(openCollapse).hide();
                }
            });
        });
    });

    // Click outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.filter-group')) {
            closeAllFilters();
        }
    });

    // Search button
    document.getElementById('searchBtn')?.addEventListener('click', closeAllFilters);
</script>
<script>
    ClassicEditor
        .create(document.querySelector('#message'))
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
<script>
    window.canViewInfluencer = @json(hasModulePermission([34]));
    window.canEditInfluencer = @json(hasModulePermission([32]));
    window.canAddInfluencerToCampaign = @json(hasModulePermission([50]));
    window.USER_ROLE = "{{ auth()->user()->role ?? '' }}";

    let table;
    let searchedIds = [];
    var emailStatus;
    // script for status card
    $('.filter-card').on('click', function () {
        $('.filter-card').removeClass('active');
        $(this).addClass('active');
        emailStatus = $(this).data('filter');
        table.ajax.reload();
    });

    $(document).ready(function () {

        // SELECT2 SAME
        $('.js-niche-multiple').select2({ placeholder: "Select Niche", allowClear: true });
        $('.js-subadmin-multiple').select2({ placeholder: "Order By Subadmin", allowClear: true });
        $('.js-platform').select2({ placeholder: "Select Platform", allowClear: true });

        // DATATABLE INIT
        table = $('#influencerTable').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            ordering: true,

            ajax: {
                url: "{{ route('influencer-entry.influencers.list') }}",
                data: function (d) {
                    d.query = $('#search').val();
                    d.niche = $('.js-niche-multiple').val();
                    d.platform = $('.js-platform').val();
                    d.gender = $('#gender').val();
                    d.mobile_exists = $('#mobile_exists').val();
                    d.mobile_not_exists = $('#mobile_not_exists').val();
                    d.favorites = $('#favorites').val();
                    d.age_min = $('#age_min_input').val();
                    d.age_max = $('#age_max_input').val();
                    d.subadmin = $('.js-subadmin-multiple').val();
                    d.email_status = emailStatus;
                },
                dataSrc: function (json) {
                    window.searchedIds = json.extra_data.influencer_ids;
                    return json.data;
                },
                beforeSend: function () {
                    $('#loader').show();
                },
                complete: function () {
                    $('#loader').hide();
                }
            },

            columns: [
                {
                    data: 'is_valid_email',
                    render: function(data, type, row) {
                        if (data == 1) {
                            return '<span class="status-dot status-verified" title="Verified"></span>';
                        }
                        if (data == 0) {
                            return '<span class="status-dot status-unverified" title="Not Verified"></span>';
                        }
                        return '<span class="status-dot status-pending" title="Pending"></span>';
                    }
                },
                { data: 'name' },
                { data: 'email' },
                // { data: 'contact_mobile' },
                {
                    data: 'platform',
                    // render: function (data) {
                    //     return `<a href="https://www.instagram.com/${data}" target="_blank">${data ?? ''}</a>`;
                    // }
                },
                {
                    data: 'niche',
                    render: function (data) {
                        if (!data) return '';
                        let niches = data.split('||');
                        let html = '<ul class="mb-0 ps-3">';
                        niches.forEach(n => html += `<li>${n.trim()}</li>`);
                        html += '</ul>';
                        return html;
                    }
                },
                { data: 'mailing_date' },
                { data: 'created_at' },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                },
                {
                    data: 'id',
                    render: function (data, type, row) {
                        // console.log(row.is_favorite)
                       return `
                            <input type="checkbox" class="star-checkbox" id="fav_${data}" ${row.is_favorite == 1 ? 'checked' : ''}>
                            <label for="fav_${data}" class="star-label m-1 p-1">
                                <i class="bi ${row.is_favorite == 1 ? 'bi-star-fill text-warning' : 'bi-star'}"></i>
                            </label>
                        `;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            order: [[6, 'desc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        });

        $(document).on('change', '.star-checkbox', function () {
            let userId = $(this).attr('id').split('_')[1];
            let isChecked = $(this).is(':checked');

            $.ajax({
                url: "{{ route('influencer-entry.influencers.favorite') }}",
                type: 'Get',
                data: {
                    user_id: userId,
                    status: isChecked,
                    tag: 'influencer_entry',
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function () {
                    $('#influencerTable').DataTable().ajax.reload(null, false);
                }
            });
        });
    });
</script>
{{-- SEARCH --}}
<script>
    $('#combinedSearchForm').on('submit', function (e) {
        e.preventDefault();
        $('#backBtn').removeClass('d-none');
        table.ajax.reload();
    });

    $('#resetBtn').on('click', function () {
        location.reload();
    });

    $('#backBtn').on('click', function () {
        location.reload();
    });
</script>
{{-- MAIL (UNCHANGED) --}}
<script>
    $('#message-form').on('submit', function(e) {
        e.preventDefault();

        if (window.searchedIds.length === 0) {
            alert("No users selected!");
            return;
        }

        $.ajax({
            url: "{{ route('influencer-entry.influencers.sendMail') }}",
            type: "POST",
            data: {
                _token: $('input[name="_token"]').val(),
                subject: $('#subject').val(),
                message: $('#message').val(),
                user_ids: window.searchedIds,
            },
            beforeSend: function(){
                $('#mailLoader').show();
            },
            success: function(res){
                $('#mailLoader').hide();
                alert(res.message || "Mail sent!");
                $('#exampleModal').modal('hide');
            }
        });
    });
</script>
{{-- age --}}
{{-- <script>
    const ageMinSlider = document.getElementById('age_min');
    const ageMaxSlider = document.getElementById('age_max');
    const ageMinValueEl = document.getElementById('age-min-value');
    const ageMaxValueEl = document.getElementById('age-max-value');
    const ageMinInput = document.getElementById('age_min_input');
    const ageMaxInput = document.getElementById('age_max_input');
    const AGE_MAX_RANGE = parseInt(ageMaxSlider.max);
    function updateAgeSlider(strict = false) {
        let min = parseInt(ageMinSlider.value) || 15;
        let max = parseInt(ageMaxSlider.value) || 61;
        if (strict) {
            if (min < 15) min = 15;
            if (max > AGE_MAX_RANGE) max = AGE_MAX_RANGE;
            if (min > max) min = max;
        }
        ageMinSlider.value = min;
        ageMaxSlider.value = max;
        ageMinValueEl.textContent = min;
        ageMaxValueEl.textContent = max;
        if (ageMinInput) ageMinInput.value = min;
        if (ageMaxInput) ageMaxInput.value = max;
        const minPercent = ((min - 15) / (AGE_MAX_RANGE - 15)) * 100;
        const maxPercent = ((max - 15) / (AGE_MAX_RANGE - 15)) * 100;
        const gradient = `linear-gradient(to right,
            #ccc ${minPercent}%,
            #0d6dfc ${minPercent}%,
            #0d6dfc ${maxPercent}%,
            #ccc ${maxPercent}%)`;
        ageMinSlider.style.background = gradient;
        ageMaxSlider.style.background = gradient;
    }
    // input box change
    if (ageMinInput) {
        ageMinInput.addEventListener('input', function () {
            ageMinSlider.value = this.value || 15;
            updateAgeSlider(false);
        });
        ageMinInput.addEventListener('blur', function () {
            updateAgeSlider(true);
        });
    }
    if (ageMaxInput) {
        ageMaxInput.addEventListener('input', function () {
            ageMaxSlider.value = this.value || 61;
            updateAgeSlider(false);
        });
        ageMaxInput.addEventListener('blur', function () {
            updateAgeSlider(true);
        });
    }
    // slider change
    ageMinSlider.addEventListener('input', () => updateAgeSlider(true));
    ageMaxSlider.addEventListener('input', () => updateAgeSlider(true));
    // initialize
    updateAgeSlider(true);
</script> --}}
<script>
    $(document).ready(function () {
    $("#age-slider").slider({
        range: true,
        min: 15,
        max: 61,
        values: [15, 61],

        slide: function (event, ui) {
            $("#age-min-value").text(ui.values[0]);
            $("#age-max-value").text(ui.values[1]);

            $("#age_min_input").val(ui.values[0]);
            $("#age_max_input").val(ui.values[1]);
        }
    });

    // Set initial values
    $("#age-min-value").text($("#age-slider").slider("values", 0));
    $("#age-max-value").text($("#age-slider").slider("values", 1));

    $("#age_min_input").val($("#age-slider").slider("values", 0));
    $("#age_max_input").val($("#age-slider").slider("values", 1));
});
</script>
{{-- age --}}
{{-- search --}}
<script>
    function loadCampaigns() {
    $.ajax({
        url: "{{ route('campaign.users.campaignList') }}",
        headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        data:{"influencer_entry_id":influencerId},
        type: "POST",
        success: function (data) {

            // destroy if already initialized
            if ($.fn.DataTable.isDataTable('#campaignTable')) {
                $('#campaignTable').DataTable().destroy();
            }

            let html = `
                <table class="table table-striped table-bordered" id="campaignTable" width="100%">
                    <thead>
                        <tr>
                            <th>Campaign Name</th>
                            <th>Brand Name</th>
                            <th>Client Name</th>
                            <th>Contact Person</th>
                            <th class="text-center">Select</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            let isChecked = '';
            data.forEach(function (campaign) {
                isChecked = '';
                if (campaign.campaign_influencer_entry !== null){
                    isChecked = 'checked';
                }
                html += `
                    <tr>
                        <td>${campaign.camaping_name ?? '-'}</td>
                        <td>${campaign.brand_name ?? '-'}</td>
                        <td>${campaign.client_name ?? '-'}</td>
                        <td>${campaign.contact_person ?? '-'}</td>
                        <td class="text-center">
                            <div class="form-check form-switch d-flex justify-content-center">
                                <input
                                    ${isChecked}
                                    class="form-check-input campaign-check"
                                    type="checkbox"
                                    value="${campaign.id}"
                                    id="campaign_${campaign.id}" >
                            </div>
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;

            $('#campaignList').html(html);

            // initialize datatable
            $('#campaignTable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                ordering: false,
                searching: true,
                autoWidth: false,
                columnDefs: [
                    { orderable: false, targets: 4 }
                ]
            });
        }
    });
    }
    $('#campaignModal').on('shown.bs.modal',function(){
        loadCampaigns();
    });
    let influencerId = null;

    $(document).on('click', '.openCampaignModal', function () {
        influencerId = $(this).data('influencer-id');
    });


    $(document).on('change','.campaign-check',function(){
        let campaignId = $(this).val();

        $.ajax({
            url:"{{ route('campaign.users.toCampaign') }}",
            type:"POST",
            data:{
                _token:"{{ csrf_token() }}",
                tag:"influencer-entry",
                campaign_id:campaignId,
                influencer_id: influencerId,
            },
            success:function(response){
                alert('Added to campaign successfully');

                $('#campaignModal').modal('hide');
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
            }
        });
    });
</script>
{{-- <script>
    $(document).ready(function(){
        // Search
        $('#campaignSearch').on('keyup', function () {
            let search = $(this).val();
            $.ajax({
                url: "{{ route('campaign.users.campaignListSearch') }}",
                type: "GET",
                data: { search: search },
                success:function(data){
                let html = `
                <table class="table table-striped table-responsive">
                    <thead>
                        <tr>
                            <th>Campaign Name</th>
                            <th>Brand Name</th>
                            <th>Client Name</th>
                            <th>Contact Person</th>
                            <th>Select</th>
                        </tr>
                    </thead>
                    <tbody>
                `;
                data.forEach(function(campaign){
                    html += `
                    <tr>
                        <td>${campaign.camaping_name ? campaign.camaping_name : '-'}</td>
                        <td>${campaign.brand_name}</td>
                        <td>${campaign.client_name}</td>
                        <td>${campaign.contact_person}</td>
                        <td class="text-center">
                            <div class="form-check form-switch d-flex justify-content-center">
                                <input
                                    class="form-check-input campaign-check"
                                    type="checkbox"
                                    value="${campaign.id}"
                                    id="campaign_${campaign.id}">
                            </div>
                        </td>
                    </tr>
                    `;
                });
                html += `
                    </tbody>
                </table>
                `;
                $('#campaignList').html(html);
            }
            });
        });
    });
</script> --}}
{{-- search --}}
{{-- excel import  --}}
<script>
    document.getElementById('excelFile').addEventListener('change', function(e) {
        if (this.files && this.files.length > 0) {
            const label = document.querySelector('label[for="excelFile"]');
            const originalText = label.innerHTML;
            label.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Importing...';
            label.style.pointerEvents = 'none';
            this.form.submit();
            setTimeout(() => {
                label.innerHTML = originalText;
                label.style.pointerEvents = 'auto';
            }, 1500);
        }
    });
</script>
@endpush
