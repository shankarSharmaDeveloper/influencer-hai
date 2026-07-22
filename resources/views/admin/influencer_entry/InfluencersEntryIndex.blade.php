@php
require_once app_path('Helpers/HasPermission.php');
@endphp
@extends('admin.layouts.app')
@section('title', 'Influencers Entry List')
@section('content')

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
    min-height: 52px;                    /* consistent collapsed height */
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
    font-size: 1.3em;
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
    <div class="mb-4 d-flex justify-content-end align-items-center">
        <div class="btn-group custom-upload">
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
            @if(hasModulePermission([31]))
            <a href="{{ route('influencer-entry.create') }}"
               class="btn btn-primary px-3 ms-3 upload-btn-add">
                Add Influencer Entry
            </a>
            @endif
        </div>
    </div>
<div class="row mb-3">
    <form id="combinedSearchForm" class="w-100">
        <div class="row g-2">
            <div class="col-lg-4 col-md-6">
                <div class="filter-group">
                    <button class="filter-toggle" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-keyword"
                            aria-expanded="false" aria-controls="collapse-keyword">
                        <span class="label-text">Name / Email</span>
                        <span class="chevron">▼</span>
                    </button>
                    <div class="collapse collapse-content" id="collapse-keyword">
                        <input type="text" name="query" id="search"
                               class="form-control border border-primary"
                               placeholder="Search name or email...">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="filter-group">
                    <button class="filter-toggle" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-niche">
                        <span class="label-text">Niche</span>
                        <span class="chevron">▼</span>
                    </button>
                    <div class="collapse collapse-content" id="collapse-niche">
                        <select class="form-select border border-primary js-niche-multiple" name="niche[]" multiple>
                            @foreach ($niches as $niche)
                                <option value="{{ $niche }}">{{ $niche }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
             <div class="col-lg-4 col-md-6">
                    <div class="filter-group">
                        <button class="filter-toggle" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse-age">
                            <span class="label-text">Age</span>
                            <span class="chevron">▼</span>
                        </button>
                        <div class="collapse collapse-content" id="collapse-age">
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
                                    <input type="number" min="15" max="61" id="age_min_input"
                                           class="form-control border border-primary" placeholder="Min">
                                </div>
                                <div class="flex-fill">
                                    <input type="number" min="15" max="61" id="age_max_input"
                                           class="form-control border border-primary" placeholder="Max">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="col-lg-4 col-md-6">
                <div class="filter-group">
                    <button class="filter-toggle" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-platform">
                        <span class="label-text">Platform</span>
                        <span class="chevron">▼</span>
                    </button>
                    <div class="collapse collapse-content" id="collapse-platform">
                        <select class="form-select border border-primary js-platform" name="platform[]" multiple>
                            <option value="instagram">Instagram</option>
                            <option value="youtube">YouTube</option>
                            <option value="twitter">Twitter</option>
                            <option value="facebook">Facebook</option>
                            <option value="linkedin">LinkedIn</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="filter-group">
                    <button class="filter-toggle" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-gender">
                        <span class="label-text">Gender</span>
                        <span class="chevron">▼</span>
                    </button>
                    <div class="collapse collapse-content" id="collapse-gender">
                        <select class="form-select border border-primary" id="gender" name="gender">
                            <option value="" selected disabled>Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            @if(hasModulePermission([37]))
            <div class="col-lg-4 col-md-6">
                <div class="filter-group">
                    <button class="filter-toggle" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-subadmin">
                        <span class="label-text">Subadmin</span>
                        <span class="chevron">▼</span>
                    </button>
                    <div class="collapse collapse-content" id="collapse-subadmin">
                        <select class="form-select border border-primary js-subadmin-multiple" id="subadmin" name="subadmin" multiple>
                            @foreach($subadmins as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endif
            <div class="col-lg-4 col-md-6">
                <div class="filter-actions">
                    <button type="submit" class="btn-search" id="searchBtn" disabled>
                        Search
                    </button>
                    <button type="button" class="btn-reset" id="resetBtn">
                        Reset
                    </button>
                    @admin
                         <button type="button" id="sendMailBtn" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Send Mail
                            <i class="bi bi-send-fill me-2"></i>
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
    <div class="d-flex justify-content-end align-items-center mb-3">
        <span class="badge bg-primary fs-6 px-2 py-1">
            Total:
        <span class="badge bg-primary fs-6 px-2 py-1" id="totalRecords">
            @admin
            {{ $total }}
            @endadmin
        </span>
        </span>
    </div>
    <div class="card">
        <div class="card-body p-0">
            <div id="loader" class="text-center my-3" style="display: none;">
                    <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading..." style="width: 50px;">
                </div>
            <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Instagram</th>
                                <th>Niche</th>
                                <th>Mail Sent On</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($influencers as $influencer)
                                <tr>
                                    <td>{{ $influencer->name }}</td>
                                    <td>{{ $influencer->email }}</td>
                                    <td>{{ $influencer->contact_mobile }}</td>
                                    <td><a href="https://www.instagram.com/{{ $influencer->instagram }}" target="blank">{{ $influencer->instagram }}</a></td>
                                    <td>
                                        <ul class="mb-0 ps-3">
                                            @foreach (explode('||', $influencer->niche) as $niche)
                                                <li>{{ trim($niche) }}</li>
                                            @endforeach
                                        </ul>
                                    <td>
                                        {{ $influencer->mailing_date
                                            ? \Carbon\Carbon::parse($influencer->mailing_date)->format('Y-m-d H:i:s')
                                            : '-' }}
                                    </td>
                                    <td>{{ $influencer->created_at->format('Y-m-d H:i:s')}}</td>
                                    <td class="d-flex gap-2 align-items-center" style="padding: 1rem">
                                        @if(hasModulePermission([34]))
                                        <a href="{{ route('influencer-entry.show', $influencer->id) }}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"><i class="bi bi-eye"></i></a>
                                        @endif
                                        @if(hasModulePermission([32]))
                                        <a href="{{ route('influencer-entry.edit', $influencer->id) }}"
                                            class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @endif
                                        @if(hasModulePermission([50]))
                                        <button class="btn btn-sm btn-campaign d-inline-flex align-items-center gap-1 openCampaignModal" data-bs-toggle="modal" data-bs-target="#campaignModal" data-influencer-id="{{ $influencer->id }}">
                                            <i class="bi bi-patch-plus-fill"></i>
                                        </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">...</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
    <button id="backBtn" class="btn btn-secondary d-none mt-2">Back to List</button>
    <div class="mt-3 pagination">
        {{ $influencers->links() }}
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
{{-- campaign list modal --}}
<div class="modal fade" id="campaignModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Select Campaign</h5>
            </div>

            <div class="p-2">
                <input type="text" id="campaignSearch" class="form-control" placeholder="Search Campaign...">
            </div>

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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
<script>
    window.USER_ROLE = "{{ auth()->user()->role ?? '' }}";
    $(document).ready(function () {
        $('.js-niche-multiple').select2({
            placeholder: "Select Niche",
            allowClear: true
        });
        $('.js-subadmin-multiple').select2({
            placeholder: "Order By Subadmin",
            allowClear: true
        });
        $('.js-platform').select2({
            placeholder: "Select Platform",
            allowClear: true
        });
        $('#combinedSearchForm').on('input change', 'input, select', function () {
            checkFormHasValue();
        });
        $('.js-niche-multiple, .js-managed_by, .js-platform, .js-state').on('change', function () {
            checkFormHasValue();
        });
    });
</script>
<script>
    window.canViewInfluencer = @json(hasModulePermission([34]));
    window.canEditInfluencer = @json(hasModulePermission([32]));
    window.canAddInfluencerToCampaign = @json(hasModulePermission([50]));
    window.canViewEmail = @json(hasModulePermission([35]));
    window.canViewMobile = @json(hasModulePermission([36]));
    let searchState = {
        query: '',
        niche: [],
        platform: [],
        gender: '',
        age_min: 15,
        age_max: 61,
        subadmin: [],
        page: 1
    };
    function checkFormHasValue() {
            let hasValue = false;
            $('#combinedSearchForm input').each(function () {
                if ($(this).val() && $(this).val().toString().trim() !== '') {
                    hasValue = true;
                }
            });
            $('#combinedSearchForm select').each(function () {
                const val = $(this).val();
                if (Array.isArray(val) ? val.length > 0 : val) {
                    hasValue = true;
                }
            });
            const min = parseInt($('#followers_min_input').val()) || 0;
            const max = parseInt($('#followers_max_input').val()) || 10000000000;

            if (min !== 0 || max !== 10000000000) {
                hasValue = true;
            }
            $('#searchBtn').prop('disabled', !hasValue);
        }
    let isSearching = false;
    let searchedIds = [];
    $('#combinedSearchForm').on('submit', function(e) {
        $('.js-niche-multiple').select2({ placeholder: "Select Niche", allowClear: true });
        $('.js-platform').select2({ placeholder: "Select Platform", allowClear: true });

        e.preventDefault();
        isSearching = true;
        searchState = {
            query: $('#search').val(),
            niche: $('.js-niche-multiple').val() || [],
            platform: $('.js-platform').val() || [],
            gender: $('#gender').val() || '',
            age_min: parseInt($('#age_min_input').val()) || 15,
            age_max: parseInt($('#age_max_input').val()) || 61,
            subadmin: $('.js-subadmin-multiple').val() || [],
            page: 1
        };
        $('#backBtn').removeClass('d-none');
        SubfetchInfluencers();
    });

    $('#resetBtn').on('click', function() {
        $('#searchBtn').prop('disabled', true);
        isSearching = false;
        location.reload();
    });
    $('#backBtn').on('click', function() {
        isSearching = false;
        location.reload();
    });

    $(document).on('click', '.pagination a', function(e) {
        if (!isSearching) return;
        e.preventDefault();
        const page = $(this).attr('href').split('page=')[1];
        if (!page) return;
        searchState.page = page;
        SubfetchInfluencers();
    });

    function SubfetchInfluencers() {
            $('#loader').show();
        $.ajax({
            url: "{{ route('influencer-entry.searchIE') }}",
            type: "GET",
            data: {
                query: searchState.query,
                niche: searchState.niche,
                platform: searchState.platform,
                gender: searchState.gender,
                age_min: searchState.age_min,
                age_max: searchState.age_max,
                subadmin: searchState.subadmin,
                page: searchState.page
            },
            success: function(res) {
                // console.log(res.data.data);
                renderTable(res.data.data, res.data.current_page, res.data.per_page);
                if (searchState.page === 1) {
                    $('#totalRecords').text(res.total);
                }
                renderPagination(res.data);
                searchedIds = res.user_ids;
                // console.log (res.data);
                // console.log('Extracted IDs:', searchedIds);
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            },
            complete: function() {
                $('#loader').hide();
            }
        });
    }
    //mail sending ajax
    $(document).ready(function() {
     $('#message-form').on('submit', function(e) {
         e.preventDefault();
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
            console.log(formData);
            $.ajax({
                url:      "{{ route('influencer-entry.influencerEntry.mail.submit') }}",
                type:     "POST",
                data:     formData,
                // dataType: "json",
                beforeSend: function(){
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
                // complete: function(){
                //     // $('#mailLoader').show();
                // }
            });
        });
    });
    function formatNicheList(nicheString) {
        if (!nicheString) return '';

        let niches = nicheString.split(',');
        let html = '<ul class="mb-0 ps-3">';

        $.each(niches, function(index, niche) {
            html += `<li>${niche.trim()}</li>`;
        });

        html += '</ul>';

        return html;
    }

    function renderTable(data, currentPage, perPage) {
        let tbody = '';
        if (data.length > 0) {
            data.forEach((item, index) => {
                    const hideForSubadmin = window.USER_ROLE === 'subadmin';
                tbody += `
                    <tr>
                        <td>${item.name}</td>
                        <td>${item.email}</td>
                        <td>${item.contact_mobile}</td>
                        <td><a href="https://www.instagram.com/${item.instagram}" target="blank">${item.instagram ?? ''}</a></td>
                         <td>${formatNicheList(item.niche)}</td>
                        <td>${item.mailing_date_formatted}</td>
                        <td>${item.created_at_formatted}</td>
                        <td class="d-flex gap-2 align-items-center">
                            ${window.canViewInfluencer ? `
                                <a href="/influencer-entry/${item.id}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" title="View">
                                <i class="bi bi-eye"></i>
                                </a>
                            ` : ''}
                            ${window.canEditInfluencer ? `
                                <a href="/influencer-entry/${item.id}/edit"
                                class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                                </a>
                            ` : ''}
                            ${window.canAddInfluencerToCampaign ? `
                                <button class="btn btn-sm btn-campaign d-inline-flex align-items-center gap-1 openCampaignModal" data-bs-toggle="modal" data-bs-target="#campaignModal" data-influencer-id="${item.id }" title="Campaign">
                                    <i class="bi bi-patch-plus-fill"></i>
                                </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            });
        } else {
            tbody = `<tr><td colspan="7" class="text-center">No influencers found.</td></tr>`;
        }
        $('tbody').html(tbody);
    }
   function renderPagination(paginated) {
        if (paginated.last_page <= 1) {
            $('.pagination').html('');
            return;
        }
        let html = '';
        let current = paginated.current_page;
        let last = paginated.last_page;
        let delta = 2;
        let rangeStart = Math.max(1, current - delta);
        let rangeEnd   = Math.min(last, current + delta);

        if (current > 1) {
            html += `<li class="page-item">
                        <a class="page-link" href="?page=${current - 1}">«</a>
                    </li>`;
        }
        if (rangeStart > 1) {
            html += `<li class="page-item">
                        <a class="page-link" href="?page=1">1</a>
                    </li>`;
            if (rangeStart > 2) {
                html += `<li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>`;
            }
        }
        for (let i = rangeStart; i <= rangeEnd; i++) {
            html += `<li class="page-item ${i === current ? 'active' : ''}">
                        <a class="page-link" href="?page=${i}">${i}</a>
                    </li>`;
        }
        if (rangeEnd < last) {
            if (rangeEnd < last - 1) {
                html += `<li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>`;
            }
            html += `<li class="page-item">
                        <a class="page-link" href="?page=${last}">${last}</a>
                    </li>`;
        }
        if (current < last) {
            html += `<li class="page-item">
                        <a class="page-link" href="?page=${current + 1}">»</a>
                    </li>`;
        }
        $('.pagination').html(html);
    }
</script>
<script>
    function loadCampaigns(){
        $.ajax({
            url:"{{ route('campaign.users.campaignList') }}",
            type:"GET",
            success:function(data){
                let html = `
                <table class="table table-striped table-responsive">
                    <thead>
                        <tr>
                            <th>Campaign Name</th>
                            <th>Brand/Client Name</th>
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
                        <td>${campaign.brand_client_name}</td>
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
{{-- age --}}
<script>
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
</script>
{{-- age --}}
{{-- search --}}
<script>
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
                            <th>Brand/Client Name</th>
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
                        <td>${campaign.brand_client_name}</td>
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
</script>
{{-- search --}}
@endpush
