@php
require_once app_path('Helpers/HasPermission.php');
@endphp
@extends('admin.layouts.app')

@section('title', 'Campaign List')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* ===== Range Slider Wrapper ===== */
    .slider-container {
        position: relative;
        height: 36px;
        display: flex;
        align-items: center;
    }

    /* ===== Track (Background Line) ===== */
    .slider {
        position: absolute;
        width: 100%;
        height: 6px;
        background: #e9ecef;
        border-radius: 10px;
        appearance: none;
        pointer-events: none;
    }

    /* ===== Chrome / Edge / Safari Thumb ===== */
    .slider::-webkit-slider-thumb {
        appearance: none;
        pointer-events: all;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #0d6efd;
        border: 3px solid #ffffff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
        cursor: pointer;
        transition: 0.2s ease;
    }

    .slider::-webkit-slider-thumb:hover {
        transform: scale(1.15);
        background: #0b5ed7;
    }

    /* ===== Firefox Thumb ===== */
    .slider::-moz-range-thumb {
        pointer-events: all;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #0d6efd;
        border: none;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
        cursor: pointer;
    }

    /* ===== Remove Default Outline ===== */
    .slider:focus {
        outline: none;
    }

    /* ===== Optional: Add Selected Range Highlight ===== */
    .slider-track {
        position: absolute;
        height: 6px;
        background: #0d6efd;
        border-radius: 10px;
        z-index: 0;
    }

    /* ===== Value Labels ===== */
    #followers-min-value,
    #followers-max-value,#comercial-min-value,
    #comercial-max-value,#influencer-followers-min-value,
    #influencer-followers-max-value , #influencer-comercial-min-value,
    #influencer-comercial-max-value {
        color: #0d6efd;
        font-weight: 600;
    }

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
    .btn-toogle{
        font-size: 0.81rem;
        font-weight: 600;
        padding: 6px 18px;
        background: transparent;
        border: 1px solid #d1d5db;
        color: #374151;
        border-radius: 6px;
        transition: all 0.2s;
    }
    .btn-toogle:hover {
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
    .select2-container .select2-search--inline .select2-search__field{
        height: 35px !important;
        display: inline-flex;
        align-items: center;
    }
    @media (min-width: 1220px) {
        .container, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
            max-width: 1450px;
        }
        table td:nth-child(1) {
            width: 15px;
        }
    }
    .app-loader {
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: opacity .25s ease;
    }

    .app-loader.d-none {
        opacity: 0;
        pointer-events: none;
    }

    .loader-box {
        text-align: center;
    }

    .spinner {
        width: 42px;
        height: 42px;
        border: 3px solid #e5e7eb;
        border-top: 3px solid #111827;
        border-radius: 50%;
        animation: spin .7s linear infinite;
        margin: auto;
    }

    .loader-text {
        margin-top: 10px;
        font-size: 13px;
        color: #6b7280;
        letter-spacing: .3px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    @media (min-width: 992px) {
    .modal-lg, .modal-xl {
        max-width: 1820px;
    }
    }
    .btn-brand-emerald {
  --bs-btn-color: #ffffff;
  --bs-btn-bg: #5fbf9f;
  --bs-btn-border-color: #5fbf9f;

  --bs-btn-hover-bg: #4fb090;
  --bs-btn-hover-border-color: #4fb090;

  --bs-btn-active-bg: #3f9f80;
}
.btn-brand-mocha {
  --bs-btn-color: #ffffff;
  --bs-btn-bg: #a1887f;
  --bs-btn-border-color: #a1887f;

  --bs-btn-hover-bg: #92776e;
  --bs-btn-hover-border-color: #92776e;

  --bs-btn-active-bg: #7f625a;
}
</style>
<div class="page-header mb-4">
    <h3 class="page-title">Campaign List</h3>
    @include('partials.breadcrumb', ['title' => 'Campaign List'])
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
<div id="modalSuccessMsg" class="alert alert-success d-none mb-3" role="alert">
    Campaign added successfully!
</div>
{{-- user model --}}
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0 rounded-3" style="overflow: scroll">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-people me-2"></i> Influencer Entry List
                </h5>

                <input type="hidden" id="campaignId" value="{{ $campaign->id ?? '' }}">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="px-4 pt-3 pb-2 bg-white border-bottom">
                <button type="button" id="toggleFilters" class="btn btn-primary mb-3">
                    <i class="bi bi-funnel"></i> Show Filters
                </button>
                <div class="row g-3 searchFilters" id="searchFilters">
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-keyword"
                                    aria-expanded="false" aria-controls="collapse-keyword">
                                <span class="label-text">Keyword</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-keyword">
                                <input type="text" name="query" id="userSearch"
                                    class="form-control border border-primary"
                                    placeholder="Search Name, Email, Instagram or Phone...">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-niche">
                                <span class="label-text">Niche</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-niche">
                                <select class="form-select border border-primary js-niche-multiple" style="width: 100%;"  name="niche[]" id="js-niche-multiple" multiple>
                                    @foreach ($niches as $niche)
                                        <option value="{{ $niche }}">{{ $niche }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-language">
                                <span class="label-text">Lanuages</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-language">
                                <select class="form-select border border-primary js-language-multiple" id="js-language-multiple" style="width: 100%;"  name="language[]" multiple>
                                    @foreach (config('languages.list') as $laguages)
                                        <option value="{{ $laguages }}">{{ $laguages }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-intrestedIn">
                                <span class="label-text">Intrested In</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-intrestedIn">
                                <select class="form-select border border-primary js-intrestedIn" style="width: 100%;"  name="collapse-intrestedIn">
                                    <option value="" selected disabled>Selecet Intrested</option>
                                    <option value="Paid Only">Paid Only</option>
                                    <option value="Barter">Barter</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-managed">
                                <span class="label-text">Managed By</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-managed">
                                <select class="form-select border border-primary js-managed_by" style="width: 100%" name="managed_by[]" multiple>
                                    <option value="Personal_Manager">Personal Manager</option>
                                    <option value="Self_Managed">Self Managed</option>
                                    <option value="Talent_Agency">Talent Agency</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-state">
                                <span class="label-text">State</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-state">
                                <select class="form-select border border-primary js-state" style="width: 100%" name="state" id="state">
                                    <option value="" selected disabled>Select State</option>
                                    @foreach (config('states_list.india_states') as $state)
                                        <option value="{{ $state }}">{{ $state }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-city">
                                <span class="label-text">City</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-city">
                                <input type="text" name="city" id="city"
                                    class="form-control border border-primary"
                                    placeholder="Search by City">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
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
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-ugc">
                                <span class="label-text">UGC Creator</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-ugc">
                                <select class="form-select border border-primary" id="ugc_creator" name="ugc_creator">
                                    <option value="" selected disabled>Select UGC</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-shoot-type">
                                <span class="label-text">Shoot With</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-shoot-type">
                                <select class="form-select border border-primary" id="shoot_type" name="shoot_type">
                                    <option value="" selected disabled>Select Shoot Type</option>
                                    <option value="Single Person">Single Person</option>
                                    <option value="Double Person">Double Person</option>
                                    <option value="Multiple Person">Multiple Person</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-ugc-shoot">
                                <span class="label-text">Face in Shot</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-ugc-shoot">
                                <select class="form-select border border-primary" id="ugc_shoot_type" name="ugc_shoot_type">
                                    <option value="" selected disabled>Select</option>
                                    <option value="With Face">With Face</option>
                                    <option value="Without Face">Without Face</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-video-editing">
                                <span class="label-text">Video Editing</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-video-editing">
                                <select class="form-select border border-primary" id="video_editing" name="video_editing">
                                    <option value="" selected disabled>Select Option</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-pets">
                                <span class="label-text">Pets</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-pets">
                                <select class="form-select border border-primary js-pets-multiple" style="width: 100%" id="pets" name="pets[]" multiple>
                                    <option value="dog">Dog</option>
                                    <option value="cat">Cat</option>
                                    <option value="bird">Bird</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-tools">
                                <span class="label-text">Tools</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-tools">
                                <select class="form-select border border-primary js-tools-multiple" style="width: 100%" id="tools[]" name="tools[]" multiple>
                                    @foreach (config('tools.ugc_tools') as $tools)
                                        <option value="{{ $tools }}">{{ $tools }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-platform">
                                <span class="label-text">Platform</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-platform">
                                <select class="form-select border border-primary js-platform-multiple" style="width: 100%" name="platform[]" multiple>
                                    <option disabled>Select Platform</option>
                                    <option value="instagram">Instagram</option>
                                    <option value="youtube">YouTube</option>
                                    <option value="twitter">Twitter</option>
                                    <option value="facebook">Facebook</option>
                                    <option value="linkedin">LinkedIn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-platform">
                                <span class="label-text">Followers Range</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-platform">
                                <div class="slider-container position-relative mb-2">
                                    <input type="range" min="0" max="100000000001" value="0" id="followers_min" class="slider">
                                    <input type="range" min="0" max="100000000001" value="100000000001" id="followers_max" class="slider">
                                </div>
                                <div class="row justify-content-between small text-muted mb-2">
                                    <span>Min: <strong id="followers-min-value">0</strong></span>
                                    <span>Max: <strong id="followers-max-value">100,000,000</strong></span>
                                </div>
                                <div class="row gap-2">
                                    <div class="flex-fill">
                                        <label for="followers_min_input">Min</label>
                                        <input type="number" min="0" max="100000000001" id="followers_min_input" name="followers_min_input"
                                            class="form-control border border-primary" placeholder="Min">
                                    </div>
                                    <div class="flex-fill">
                                        <label for="followers_max_input">Max</label>
                                        <input type="number" min="0" max="100000000001" id="followers_max_input"
                                            class="form-control border border-primary" placeholder="Max">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-commercial">
                                <span class="label-text">Commercial</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-commercial">
                                <select class="form-select border border-primary js-commercial-multiple" style="width: 100%" name="commercial[]" multiple>
                                    <option disabled>Select commercial</option>
                                    <option value="reel_commercial">Reel Commercial</option>
                                    <option value="integrated_commercial">Integrated Commercial</option>
                                    <option value="dedicated_commercial">Dedicated Commercial</option>
                                    <option value="story_commercial">Story Commercial</option>
                                    <option value="static_commercial">Static Commercial</option>
                                    <option value="linkedin_commercial">Linkedin Commercial</option>

                                    <option value="facebook_commercial">Facebook Commercial</option>

                                    <option value="twitter_commercial">Twitter Commercial</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-commercial">
                                <span class="label-text">Commercial Range</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-commercial">
                                <div class="slider-container position-relative mb-2">
                                    <input type="range" min="0" max="100000000001" value="0" id="comercial_min" class="slider">
                                    <input type="range" min="0" max="100000000001" value="100000000001" id="comercial_max" class="slider">
                                </div>
                                <div class="row justify-content-between small text-muted mb-2">
                                    <span>Min: <strong id="comercial-min-value">0</strong></span>
                                    <span>Max: <strong id="comercial-max-value">100,000,000</strong></span>
                                </div>
                                <div class="row gap-2">
                                    <div class="flex-fill">
                                        <label for="comercial_min_input">Min</label>
                                        <input type="number" min="0" max="100000000001" id="comercial_min_input"
                                            class="form-control border border-primary" placeholder="Min">
                                    </div>
                                    <div class="flex-fill">
                                        <label for="comercial_max_input">Max</label>
                                        <input type="number" min="0" max="100000000001" id="comercial_max_input"
                                            class="form-control border border-primary" placeholder="Max">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                    <div class="col-md-12 text-start">
                            <button type="button" id="influencerEntrySearch" class="btn btn-primary px-4">
                                Apply Filter
                            </button>
                        </div>
                    </div>


                </div>
            </div>
            <div class="user-checkbox-scope modal-body bg-light">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold text-secondary">Influencer Entry  <span id="selectedCount" class="text-primary">0</span></span>
                    <div class="col-md-4 text-md-end">
                        <div class="form-check d-inline-flex align-items-center">
                            <input class="form-check-input me-2"
                                   type="checkbox"
                                   id="selectAllUsers">
                            <label class="form-check-label fw-medium">
                                Select All
                            </label>
                        </div>
                    </div>
                </div>
                <div id="user-list" class="user-container">

                    <!-- AJAX users render here -->
                </div>
            </div>

            <div class="modal-footer bg-white">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary px-4" id="saveUsers">
                    <i class="bi bi-check-circle me-1"></i> Save Selection
                </button>
            </div>

        </div>
    </div>
</div>
{{-- user model --}}
{{--Influencer  user model --}}
<div class="modal fade" id="influencerUserModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0 rounded-3" style="overflow: scroll">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-people me-2"></i> Influencer List
                </h5>

                <input type="hidden" id="campaignId" value="{{ $campaign->id ?? '' }}">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="px-4 pt-3 pb-2 bg-white border-bottom">
                <button type="button" id="toggleInfluencerFilters" class="btn btn-primary mb-3">
                    <i class="bi bi-funnel"></i> Show Filters
                </button>
                <div class="row g-3 influencerSearchFilters" id="influencerSearchFilters">
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-keyword"
                                    aria-expanded="false" aria-controls="collapse-keyword">
                                <span class="label-text">Keyword</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-keyword">
                                <input type="text" name="InfluencerQuery" id="influencerUserSearch"
                                    class="form-control border border-primary"
                                    placeholder="Search Name, Email, Instagram or Phone...">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-niche">
                                <span class="label-text">Niche</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-niche">
                                <select class="form-select border border-primary js-influemcer-niche-multiple" style="width: 100%;"  name="niche[]" id="js-influemcer-niche-multiple" multiple>
                                    @foreach ($niches as $niche)
                                        <option value="{{ $niche }}">{{ $niche }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-language">
                                <span class="label-text">Lanuages</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-language">
                                <select class="form-select border border-primary js-influemcer-language-multiple" id="js-influemcer-language-multiple" style="width: 100%;"  name="language[]" multiple>
                                    @foreach (config('languages.list') as $laguages)
                                        <option value="{{ $laguages }}">{{ $laguages }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-intrestedIn">
                                <span class="label-text">Intrested In</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-intrestedIn">
                                <select class="form-select border border-primary js-influemcer-intrestedIn" style="width: 100%;"  name="collapse-intrestedIn">
                                    <option value="" selected disabled>Selecet Intrested</option>
                                    <option value="Paid Only">Paid Only</option>
                                    <option value="Barter">Barter</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-managed">
                                <span class="label-text">Managed By</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-managed">
                                <select class="form-select border border-primary js-influemcer-managed_by" style="width: 100%" name="managed_by[]" multiple>
                                    <option value="Personal_Manager">Personal Manager</option>
                                    <option value="Self_Managed">Self Managed</option>
                                    <option value="Talent_Agency">Talent Agency</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-state">
                                <span class="label-text">State</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-state">
                                <select class="form-select border border-primary js-influemcer-state" style="width: 100%" name="influemcerState" id="influemcerState">
                                    <option value="" selected disabled>Select State</option>
                                    @foreach (config('states_list.india_states') as $state)
                                        <option value="{{ $state }}">{{ $state }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-city">
                                <span class="label-text">City</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-city">
                                <input type="text" name="influemcerCity" id="influemcerCity"
                                    class="form-control border border-primary"
                                    placeholder="Search by City">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-gender">
                                <span class="label-text">Gender</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-gender">
                                <select class="form-select border border-primary" id="influemcerGender" name="gender">
                                    <option value="" selected disabled>Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-ugc">
                                <span class="label-text">UGC Creator</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-ugc">
                                <select class="form-select border border-primary" id="influemcer-ugc_creator" name="influemcer-ugc_creator">
                                    <option value="" selected disabled>Select UGC</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-shoot-type">
                                <span class="label-text">Shoot With</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-shoot-type">
                                <select class="form-select border border-primary" id="influemcer-shoot_type" name="influemcer-shoot_type">
                                    <option value="" selected disabled>Select Shoot Type</option>
                                    <option value="Single Person">Single Person</option>
                                    <option value="Double Person">Double Person</option>
                                    <option value="Multiple Person">Multiple Person</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-ugc-shoot">
                                <span class="label-text">Face in Shot</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-ugc-shoot">
                                <select class="form-select border border-primary" id="influemcer-ugc_shoot_type" name="influemcer-ugc_shoot_type">
                                    <option value="" selected disabled>Select</option>
                                    <option value="With Face">With Face</option>
                                    <option value="Without Face">Without Face</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-video-editing">
                                <span class="label-text">Video Editing</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-video-editing">
                                <select class="form-select border border-primary" id="influemcer-video_editing" name="influemcer-video_editing">
                                    <option value="" selected disabled>Select Option</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-pets">
                                <span class="label-text">Pets</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-pets">
                                <select class="form-select border border-primary js-influemcer-pets-multiple" style="width: 100%" id="influemcerPets" name="pets[]" multiple>
                                    <option value="dog">Dog</option>
                                    <option value="cat">Cat</option>
                                    <option value="bird">Bird</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-tools">
                                <span class="label-text">Tools</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-tools">
                                <select class="form-select border border-primary js-influemcer-tools-multiple" style="width: 100%" id="tools[]" name="tools[]" multiple>
                                    @foreach (config('tools.ugc_tools') as $tools)
                                        <option value="{{ $tools }}">{{ $tools }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-platform">
                                <span class="label-text">Platform</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-platform">
                                <select class="form-select border border-primary js-influemcer-platform-multiple" style="width: 100%" name="platform[]" multiple>
                                    <option disabled>Select Platform</option>
                                    <option value="instagram">Instagram</option>
                                    <option value="youtube">YouTube</option>
                                    <option value="twitter">Twitter</option>
                                    <option value="facebook">Facebook</option>
                                    <option value="linkedin">LinkedIn</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-platform">
                                <span class="label-text">Followers Range</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-platform">
                                <div class="slider-container position-relative mb-2">
                                    <input type="range" min="0" max="100000000001" value="0" id="influencer-followers_min" class="slider">
                                    <input type="range" min="0" max="100000000001" value="100000000001" id="influencer-followers_max" class="slider">
                                </div>
                                <div class="row justify-content-between small text-muted mb-2">
                                    <span>Min: <strong id="influencer-followers-min-value">0</strong></span>
                                    <span>Max: <strong id="influencer-followers-max-value">100,000,000</strong></span>
                                </div>
                                <div class="row gap-2">
                                    <div class="flex-fill">
                                        <label for="influemcer-followers_min_input">Min</label>
                                        <input type="number" min="0" max="100000000001" id="influemcer-followers_min_input" name="influemcer-followers_min_input"
                                            class="form-control border border-primary" placeholder="Min">
                                    </div>
                                    <div class="flex-fill">
                                        <label for="influemcer-followers_max_input">Min</label>
                                        <input type="number" min="0" max="100000000001" id="influemcer-followers_max_input" name="influemcer-followers_max_input"
                                            class="form-control border border-primary" placeholder="Max">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-commercial">
                                <span class="label-text">Commercial</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-commercial">
                                <select class="form-select border border-primary js-influemcer-commercial-multiple" style="width: 100%" name="commercial[]" multiple>
                                    <option disabled>Select commercial</option>
                                    <option value="reel_commercial">Reel Commercial</option>
                                    <option value="integrated_commercial">Integrated Commercial</option>
                                    <option value="dedicated_commercial">Dedicated Commercial</option>
                                    <option value="story_commercial">Story Commercial</option>
                                    <option value="static_commercial">Static Commercial</option>
                                    <option value="linkedin_commercial">Linkedin Commercial</option>

                                    <option value="facebook_commercial">Facebook Commercial</option>

                                    <option value="twitter_commercial">Twitter Commercial</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-commercial">
                                <span class="label-text">Commercial Range</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-commercial">
                                <div class="slider-container position-relative mb-2">
                                    <input type="range" min="0" max="100000000001" value="0" id="influencer-comercial_min" class="slider">
                                    <input type="range" min="0" max="100000000001" value="100000000001" id="influencer-comercial_max" class="slider">
                                </div>
                                <div class="row justify-content-between small text-muted mb-2">
                                    <span>Min: <strong id="influencer-comercial-min-value">0</strong></span>
                                    <span>Max: <strong id="influencer-comercial-max-value">100,000,000</strong></span>
                                </div>
                                <div class="row gap-2">
                                    <div class="flex-fill">
                                        <label for="influemcer-comercial_min_input">Min</label>
                                        <input type="number" min="0" max="100000000001" id="influemcer-comercial_min_input" name="influemcer-comercial_min_input"
                                            class="form-control border border-primary" placeholder="Min">
                                    </div>
                                    <div class="flex-fill">
                                        <label for="influemcer-comercial_max_input">Max</label>
                                        <input type="number" min="0" max="100000000001" id="influemcer-comercial_max_input" name="influemcer-comercial_max_input"
                                            class="form-control border border-primary" placeholder="Max">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="col-auto">
                        <div class="col-md-12 text-start">
                                <button type="button" id="searchInfluencer" class="btn btn-primary px-4">
                                    Apply Filter
                                </button>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="user-checkbox-scope modal-body bg-light">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold text-secondary">Influencers <span id="selectedCount" class="text-primary">0</span></span>
                    <div class="col-md-4 text-md-end">
                        <div class="form-check d-inline-flex align-items-center">
                            <input class="form-check-input me-2"
                                   type="checkbox"
                                   id="selectAllUsers">
                            <label class="form-check-label fw-medium">
                                Select All
                            </label>
                        </div>
                    </div>
                </div>
                <div id="influencer-user-list" class="user-container">
                    <!-- AJAX users render here -->
                </div>
            </div>

            <div class="modal-footer bg-white">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary px-4" id="saveInfluencer">
                    <i class="bi bi-check-circle me-1"></i> Save Selection
                </button>
            </div>

        </div>
    </div>
</div>
{{-- Influencer user model --}}
{{--subAdmin  user model --}}
<div class="modal fade" id="subAdminUserModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0 rounded-3">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-people me-2 text-black"></i>
                    SubAdmin List
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="px-4 pt-3 pb-2 bg-white border-bottom">
                <div class="row g-2 align-items-center">

                    <div class="col-md-12">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text"
                                   class="form-control border-start-0"
                                   id="subadminUserSearch"
                                   placeholder="Search SubAdmin by name or email...">
                        </div>
                    </div>



                </div>
            </div>

            <div class="user-checkbox-scope modal-body bg-light">
                <div class="d-flex justify-content-start mb-3">
                    <div class="col-md-4">
                        <div class="form-check d-inline-flex">
                            <input class="form-check-input me-2"
                                   type="checkbox"
                                   id="selectAllUsers">
                            <label class="form-check-label fw-medium" for="selectAllUsers">
                                Select All
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mb-2 text-muted">
                Selected SubAdmin: <span id="selectedCount" class="text-primary">0</span>
            </div>

                <div id="subadmin-user-list" class="user-container">
                    <!-- Users load here -->
                </div>
            </div>

            <div class="modal-footer bg-white border-top">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button class="btn btn-primary px-4" id="saveSubadmin">
                    <i class="bi bi-check-circle me-1"></i>
                    Save Selection
                </button>
            </div>

        </div>
    </div>
</div>
{{-- subAdmin user model --}}
<div class="container mt-3 " style="min-width: 80%;">
    @if(hasModulePermission([41]))
    <div class="row mb-4 justify-content-end">
       <a href="{{ route('campaign.campaigns.create') }}" class="btn btn-primary w-25">
            + Add Campaign
        </a>
    </div>
    @endif
    {{-- <div class="card">
        <div id="category-x-container">
            @include('partials.campaign.index')
        </div>
    </div> --}}
    <div class="card">
        <div class="card-body">
            <table id="campaignTable" class="table table-bordered table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>Campaign Name</th>
                        <th>Email</th>
                        <th>Brand Name</th>
                        <th>Client Name</th>
                        <th>Contact Person</th>
                        <th>Whatsapp Number</th>
                        <th>Website</th>
                        <th>Platform</th>
                        <th>Sub Admins</th>
                        <th>Created By</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
{{-- campaign price log modal --}}
<div class="modal fade" id="campaignPriceLog" tabindex="-1" aria-labelledby="campaignPriceLogLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="campaignModalLabel">Campaign Price Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped w-100" id="PriceLogTable">
                    <thead>
                        <tr>
                            <th>Influencer</th>
                            <th>Influencer Entry</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Updated By</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
<div id="appLoader" class="app-loader d-none">
    <div class="loader-box">
        <div class="spinner"></div>
        <div class="loader-text">Loading...</div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css"/>
<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Data Tables --}}
<script>
    $(document).ready(function () {
        $('#campaignTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('campaign.list') }}",
            columns: [
                { data: 'camaping_name', name: 'camaping_name' },
                { data: 'email', name: 'email' },
                { data: 'brand_name', name: 'brand_name' },
                { data: 'client_name', name: 'client_name' },
                { data: 'contact_person', name: 'contact_person' },
                { data: 'whats_up', name: 'whats_up' },
                {
                    data: 'website',
                    name: 'website',
                    render: function (data) {
                        if (!data) return '-';
                        return data.length > 10 ? data.substring(0, 10) + '...' : data;
                    }
                },
                {
                    data: 'platform_type',
                    name: 'platform_type',
                    render: function (data) {
                        if (!data) return '-';
                        return data.length > 10 ? data.substring(0, 10) + '...' : data;
                    }
                },
                {
                    data: 'sub_admins',
                    name: 'sub_admins',
                    // render: function (data) {
                    //     if (!data) return '-';
                    //     return data.length > 10 ? data.substring(0, 10) + '...' : data;
                    // }
                },
                {
                    data: 'created_by',
                    name: 'created_by',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            order: [[0, 'desc']],
            pageLength: 8,
            lengthMenu: [[8, 25, 50, 100], [8, 25, 50, 100]],
        });
    });
</script>
<script>
    $('#userModal').on('shown.bs.modal', function () {

        $('#js-niche-multiple').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select Niches",
            width: '100%'
        });

        $('.js-pets-multiple').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select Pets",
            allowClear: true
        });

        $('.js-tools-multiple').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select Tools",
            allowClear: true
        });

        $('.js-managed_by').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select Managed By",
            allowClear: true
        });

        $('.js-platform-multiple').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select Platforms",
            allowClear: true
        });
        $('.js-commercial-multiple').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select Platforms",
            allowClear: true
        });
        $('.js-state-multiple').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select State",
            allowClear: true
        });
        $('.js-language-multiple').select2({
            dropdownParent: $('#userModal'),
            placeholder: "Select laguage",
            allowClear: true
        });

    });

    $('#influencerUserModal').on('shown.bs.modal', function () {

        $('.js-influemcer-niche-multiple').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select Niches",
            width: '100%'
        });
         $('.js-influemcer-pets-multiple').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select Pets",
            allowClear: true
        });

        $('.js-influemcer-tools-multiple').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select Tools",
            allowClear: true
        });

        $('.js-influemcer-managed_by').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select Managed By",
            allowClear: true
        });

        $('.js-influemcer-platform-multiple').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select Platforms",
            allowClear: true
        });
        $('.js-influemcer-commercial-multiple').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select Platforms",
            allowClear: true
        });
        $('.js-influemcer-state-multiple').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select State",
            allowClear: true
        });
        $('.js-influemcer-language-multiple').select2({
            dropdownParent: $('#influencerUserModal'),
            placeholder: "Select laguage",
            allowClear: true
        });

    });

    function showLoader() {
        $('#appLoader').removeClass('d-none');
    }

    function hideLoader() {
        $('#appLoader').addClass('d-none');
    }

    $(function () {
        function updateSelectedCount(scope) {
            let count = scope.find('.user-checkbox:checked').length;
            scope.find('#selectedCount').text(count);
        }
        $(document).on('change', '#selectAllUsers', function () {
            let scope = $(this).closest('.user-checkbox-scope');
            scope.find('.user-checkbox').prop('checked', this.checked);
            updateSelectedCount(scope);
        });
        $(document).on('change', '.user-checkbox', function () {
            let scope = $(this).closest('.user-checkbox-scope');
            let total   = scope.find('.user-checkbox').length;
            let checked = scope.find('.user-checkbox:checked').length;
            scope.find('#selectAllUsers').prop('checked', total === checked);
            updateSelectedCount(scope);
        });
        $('.user-checkbox-scope').each(function () {
            updateSelectedCount($(this));
        });
        $(document).on('shown.bs.modal', function () {
            $('.user-checkbox-scope').each(function () {
                updateSelectedCount($(this));
            });
        });
    });
</script>
<script>
    $('#addCategoryModal').on('show.bs.modal', function () {
        const form = $('#addCategoryForm')[0];
        form.reset();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('').hide();
    });
    $('#addCategoryForm').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const btn = $('#saveBtn');
        btn.prop('disabled', true).text('Saving...');

        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('').hide();

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function (res) {
                $('#modalSuccessMsg').text(res.message || 'Category added successfully!').removeClass('d-none alert-danger').addClass('alert-success').fadeIn(300);
                setTimeout(() => {
                    $('#modalSuccessMsg').addClass('d-none');
                }, 3000);
                $('#addCategoryModal').modal('hide');
                form[0].reset();
                loadTable();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, msg) {
                        const input = form.find(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        input.next('.invalid-feedback')
                            .text(msg.join(' • '))
                            .show();
                    });
                } else {
                    console.log('Error: ' + (xhr.responseJSON?.message || 'Server error'));
                }
            },
            complete: function () {
                btn.prop('disabled', false).text('Save');
            }
        });
    });
    function loadTable() {
        $.ajax({
            url: '{{ route("campaign.campaigns.index") }}',
            type: 'GET',
            success: function (html) {
                const $html = $(html);
                $('#category-table-container').html($html.find('#category-table-container').html());
                $('#pagination').html($html.find('#pagination').html());
            },
            error: function () {
                $('#category-table-container').html('<p class="text-danger">Failed to load table</p>');
            }
        });
    }

    let campaignId = null;
    $('#userModal, #influencerUserModal, #subAdminUserModal').on('show.bs.modal', function (event) {
        let button = event.relatedTarget;
        campaignId = button.getAttribute('data-campaign-id');

        // Clear old data
        $(this).find('.user-container').html(
            '<div class="text-center text-muted py-4">Search to load users</div>'
        );

        $(this).find('#selectedCount').text(0);
        $(this).find('#selectAllUsers').prop('checked', false);
    });
    $(document).ready(function(){
        // remove the stored subadmin
        $(document).on('click', '.remove-user', function () {
            let userId = $(this).data('id');
            $.ajax({
                url: '{{ route("campaign.users.removeSubAdmin") }}', // your route
                type: 'GET',
                data: {
                    id: userId,
                    campaign_id: campaignId,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        alert("User Removed");
                        $('#subadmin-user-list').html(response);
                        $('#subadminUserSearch').trigger('keyup');
                    }
                }
            });
        });
        // remove the stored influencer
        $(document).on('click', '.remove-influencer', function () {
            let userId = $(this).data('id');
            $.ajax({
                url: '{{ route("campaign.users.removeInfluencer") }}', // your route
                type: 'GET',
                data: {
                    id: userId,
                    campaign_id: campaignId,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        alert("User Removed");
                        $('#influencer-user-list').html(response);
                        $('#searchInfluencer').trigger('click');
                    }
                }
            });
        });
        // remove the stored influencer
        $(document).on('click', '.remove-influencer-entry', function () {
            let userId = $(this).data('id');
            $.ajax({
                url: '{{ route("campaign.users.removeInfluencerEntry") }}', // your route
                type: 'GET',
                data: {
                    id: userId,
                    campaign_id: campaignId,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        alert("User Removed");
                        $('#user-list').html(response);
                        $('#influencerEntrySearch').trigger('click');
                    }
                }
            });
        });
        //influencer-entry store
        $('#saveUsers').click(function(){
            let selectedUsers = [];
            $('.user-checkbox:checked').each(function(){
                selectedUsers.push($(this).val());
            });
            $.ajax({
                url: '{{ route("campaign.users.storeSelected") }}',
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    campaign_id: campaignId,
                    users: JSON.stringify(selectedUsers)
                },
                success: function(res){
                    let modalEl = document.getElementById('userModal');
                    let modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    alert('Users Saved Successfully');
                }
            });
        });
        //influencer store
        $('#saveInfluencer').click(function(){
            let selectedUsers = [];
            $('.user-checkbox:checked').each(function(){
                selectedUsers.push($(this).val());
            });
            $.ajax({
                url: '{{ route("campaign.users.storeSelected") }}',
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    campaign_id: campaignId ,
                    users: JSON.stringify(selectedUsers),
                    saveTag: 'saveInfluencer',
                },
                success: function(res){
                    let modalEl = document.getElementById('influencerUserModal');
                    let modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    alert('Users Saved Successfully');
                }
            });
        });
        //subadmin store
        $('#saveSubadmin').click(function(){
            let selectedUsers = [];
            $('.user-checkbox:checked').each(function(){
                selectedUsers.push($(this).val());
            });
            $.ajax({
                url: '{{ route("campaign.users.storeSubAdminSelected") }}',
                type: "GET",
                data: {
                    _token: "{{ csrf_token() }}",
                    campaign_id: campaignId ,
                    users: selectedUsers,
                    subadminTag: 'saveSubAdmin',
                },
                success: function(res){
                    let modalEl = document.getElementById('subAdminUserModal');
                    let modalInstance = bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                    alert('Users Saved Successfully');
                }
            });
        });
        //influencer entry search
        $('#toggleFilters').hide();
        $('#influencerEntrySearch').on('click', function () {
            let filters = {
                query: $('#userSearch').val(),
                niche: $('#js-niche-multiple').val() || [],
                language: $('#js-language-multiple').val() || [],
                interested_in: $('.js-intrestedIn').val(),
                managed_by: $('.js-managed_by').val(),
                state: $('#state').val(),
                city: $('#city').val(),
                gender: $('#gender').val(),
                ugc_creator: $('#ugc_creator').val(),
                shoot_type: $('#shoot_type').val(),
                ugc_shoot_type: $('#ugc_shoot_type').val(),
                video_editing: $('#video_editing').val(),
                pets: $('#pets').val(),
                tools: $('.js-tools-multiple').val(),
                platform: $('.js-platform-multiple').val(),
                commercial: $('.js-commercial-multiple').val() || [],
                followers_min: parseInt($('#followers_min_input').val()) || 0,
                followers_max: parseInt($('#followers_max_input').val()) || 100000000001,
                comercial_min: parseInt($('#comercial_min_input').val()) || 0,
                comercial_max: parseInt($('#comercial_max_input').val()) || 0,
            };
            $.ajax({
                url: "{{ route('campaign.users.listSearch') }}",
                type: "Get",
                data: {
                    campaign_id: campaignId,
                    filters:filters,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function(){
                    showLoader();
                },
                success: function (response) {
                    $('#user-list').html(response);
                    $('.searchFilters').hide();
                    $('#toggleFilters').show();

                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                },
                complete: function(){
                    hideLoader();
                },
            });
        });
        //influencer search
        $('#toggleInfluencerFilters').hide();
        $('#searchInfluencer').on('click', function () {
            let filters = {
                query: $('#influencerUserSearch').val(),
                niche: $('#js-influemcer-niche-multiple').val() || [],
                language: $('#js-influemcer-language-multiple').val() || [],
                interested_in: $('.js-influemcer-intrestedIn').val(),
                managed_by: $('.js-influemcer-managed_by').val(),
                state: $('#influemcerState').val(),
                city: $('#influemcerCity').val(),
                gender: $('#influemcerGender').val(),
                ugc_creator: $('#influemcer-ugc_creator').val(),
                shoot_type: $('#influemcer-shoot_type').val(),
                ugc_shoot_type: $('#influemcer-ugc_shoot_type').val(),
                video_editing: $('#influemcer-video_editing').val(),
                pets: $('#influemcerPets').val(),
                tools: $('.js-influemcer-tools-multiple').val(),
                platform: $('.js-influemcer-platform-multiple').val(),
                commercial: $('.js-influemcer-commercial-multiple').val() || [],
                followers_min: parseInt($('#influemcer-followers_min_input').val()) || 0,
                followers_max: parseInt($('#influemcer-followers_max_input').val()) || 0,
                comercial_min: parseInt($('#influemcer-comercial_min_input').val()) || 0,
                comercial_max: parseInt($('#influemcer-comercial_max_input').val()) || 0,
            };
            $.ajax({
                url: "{{ route('campaign.users.influencerListSearch') }}",
                type: "Get",
                data: {
                    campaign_id: campaignId,
                    filters:filters,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function(){
                    showLoader();
                },
                success: function (response) {
                    $('#influencer-user-list').html(response);
                    $('.influencerSearchFilters').hide();
                    $('#toggleInfluencerFilters').show();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                },
                 complete: function(){
                    hideLoader();
                },
            });
        });
    });
    //check box
    $(document).on('change', '#selectAllUsers', function () {
        $('.user-checkbox').prop('checked', $(this).is(':checked'));
    });
    //subadmin
    $(document).on('keyup', '#subadminUserSearch', function () {
        let keyword = $(this).val();
        $.ajax({
            url: "{{ route('campaign.users.subAdminListSearch') }}",
            type: "GET",
            data: { subadminSearch: keyword,campaign_id: campaignId , },
            beforeSend: function(){
                    showLoader();
                },
            success: function(response){
                $('#subadmin-user-list').html(response);
            },
            complete: function(){
                    hideLoader();
            },
        });
    });
    $(document).on('change', '#selectAllUsers', function () {
        $('.user-checkbox').prop('checked', $(this).is(':checked'));
    });

    $('#influencerUserModal').on('show.bs.modal', function () {
        $('#selectAllUsers').prop('checked', false);
        $('.user-checkbox').prop('checked', false);
        $('#influencerUserSearch').val('');
    });
    //UGC toogle
    $(document).ready(function () {
        const shootCol = $('#collapse-shoot-type').closest('.col-2');
        const faceCol  = $('#collapse-ugc-shoot').closest('.col-2');
        function toggleUGC(value) {
            if (value === 'Yes') {
                shootCol.show();
                faceCol.show();
            } else {
                shootCol.hide();
                faceCol.hide();
                $('#shoot_type').val('');
                $('#ugc_shoot_type').val('');
            }
        }
        // On change
        $(document).on('change', '#ugc_creator', function () {
            toggleUGC($(this).val());
        });
        // Run once on load
        toggleUGC($('#ugc_creator').val());
    });

    $(function () {
        $('#toggleFilters').on('click', function () {
            $('#searchFilters').slideToggle(200);
            if ($('#searchFilters').is(':visible')) {
                $(this).text('Hide Filters');
            } else {
                $(this).text('Show Filters');
            }
        });
    });
    $(function () {
        $('#toggleInfluencerFilters').on('click', function () {
            $('#influencerSearchFilters').slideToggle(200);
            if ($('#influencerSearchFilters').is(':visible')) {
                $(this).text('Hide Filters');
            } else {
                $(this).text('Show Filters');
            }
        });
    });
</script>
<script>
   $(document).ready(function () {

    // FOLLOWERS RANGE

    const minSlider  = $('#followers_min');
    const maxSlider  = $('#followers_max');

    const minInput   = $('#followers_min_input');
    const maxInput   = $('#followers_max_input');

    const minLabel   = $('#followers-min-value');
    const maxLabel   = $('#followers-max-value');

    const MAX = parseInt(maxSlider.attr('max'));
    const RANGE_GAP = 1000;

    function formatNumber(num) {
        return Number(num).toLocaleString('en-IN');
    }

    function updateSliderColor(min, max, sliderMin, sliderMax) {
        const minPercent = (min / MAX) * 100;
        const maxPercent = (max / MAX) * 100;

        const gradient = `linear-gradient(to right,
            #e5e7eb 0%,
            #e5e7eb ${minPercent}%,
            #2563eb ${minPercent}%,
            #06b6d4 ${maxPercent}%,
            #e5e7eb ${maxPercent}%,
            #e5e7eb 100%)`;

        sliderMin.css('background', gradient);
        sliderMax.css('background', gradient);
    }

    function updateFollowers(min, max) {
        minLabel.text(formatNumber(min));
        maxLabel.text(formatNumber(max));
        updateSliderColor(min, max, minSlider, maxSlider);
    }

    minSlider.on('input', function () {
        let minVal = parseInt(minSlider.val());
        let maxVal = parseInt(maxSlider.val());

        if (minVal > maxVal - RANGE_GAP) {
            minVal = maxVal - RANGE_GAP;
            minSlider.val(minVal);
        }

        minInput.val(minVal);
        updateFollowers(minVal, maxVal);
    });

    maxSlider.on('input', function () {
        let minVal = parseInt(minSlider.val());
        let maxVal = parseInt(maxSlider.val());

        if (maxVal < minVal + RANGE_GAP) {
            maxVal = minVal + RANGE_GAP;
            maxSlider.val(maxVal);
        }

        maxInput.val(maxVal);
        updateFollowers(minVal, maxVal);
    });

    minInput.on('input', function () {
        let minVal = parseInt($(this).val()) || 0;
        let maxVal = parseInt(maxSlider.val());

        minSlider.val(minVal);
        updateFollowers(minVal, maxVal);
    });

    maxInput.on('input', function () {
        let maxVal = parseInt($(this).val()) || 0;
        let minVal = parseInt(minSlider.val());

        maxSlider.val(maxVal);
        updateFollowers(minVal, maxVal);
    });

    //commercial
    const cMinSlider  = $('#comercial_min');
    const cMaxSlider  = $('#comercial_max');

    const cMinInput   = $('#comercial_min_input');
    const cMaxInput   = $('#comercial_max_input');

    const cMinLabel   = $('#comercial-min-value');
    const cMaxLabel   = $('#comercial-max-value');

    function updateCommercial(min, max) {
        cMinLabel.text(formatNumber(min));
        cMaxLabel.text(formatNumber(max));
        updateSliderColor(min, max, cMinSlider, cMaxSlider);
    }

    cMinSlider.on('input', function () {
        let minVal = parseInt(cMinSlider.val());
        let maxVal = parseInt(cMaxSlider.val());

        if (minVal > maxVal - RANGE_GAP) {
            minVal = maxVal - RANGE_GAP;
            cMinSlider.val(minVal);
        }

        cMinInput.val(minVal);
        updateCommercial(minVal, maxVal);
    });

    cMaxSlider.on('input', function () {
        let minVal = parseInt(cMinSlider.val());
        let maxVal = parseInt(cMaxSlider.val());

        if (maxVal < minVal + RANGE_GAP) {
            maxVal = minVal + RANGE_GAP;
            cMaxSlider.val(maxVal);
        }

        cMaxInput.val(maxVal);
        updateCommercial(minVal, maxVal);
    });

    cMinInput.on('input', function () {
        let minVal = parseInt($(this).val()) || 0;
        let maxVal = parseInt(cMaxSlider.val());

        cMinSlider.val(minVal);
        updateCommercial(minVal, maxVal);
    });

    cMaxInput.on('input', function () {
        let maxVal = parseInt($(this).val()) || 0;
        let minVal = parseInt(cMinSlider.val());

        cMaxSlider.val(maxVal);
        updateCommercial(minVal, maxVal);
    });


    /* ============================================================
       INITIAL LOAD
    ============================================================ */

    updateFollowers(minSlider.val(), maxSlider.val());
    updateCommercial(cMinSlider.val(), cMaxSlider.val());



    });
</script>
<script>
    $(document).ready(function () {

        let minSlider = $('#influencer-followers_min');
        let maxSlider = $('#influencer-followers_max');

        let minInput  = $('#influemcer-followers_min_input');
        let maxInput  = $('#influemcer-followers_max_input');

        let minLabel  = $('#influencer-followers-min-value');
        let maxLabel  = $('#influencer-followers-max-value');

        let maxLimit = parseInt(maxSlider.attr('max'));

        function format(num){
            return Number(num).toLocaleString('en-IN');
        }

        function updateUI(min, max){
            minLabel.text(format(min));
            maxLabel.text(format(max));

            minInput.val(min);
            maxInput.val(max);

            // 🎯 Paint selected range color
            let p1 = (min / maxLimit) * 100;
            let p2 = (max / maxLimit) * 100;

            minSlider.css('background',
                'linear-gradient(to right, #e9ecef '+p1+'%, #0d6efd '+p1+'%, #0d6efd '+p2+'%, #e9ecef '+p2+'%)'
            );
            maxSlider.css('background',
                'linear-gradient(to right, #e9ecef '+p1+'%, #0d6efd '+p1+'%, #0d6efd '+p2+'%, #e9ecef '+p2+'%)'
            );

        }

        // When sliders move
        minSlider.on('input', function () {
            let min = parseInt(minSlider.val());
            let max = parseInt(maxSlider.val());

            if(min > max){
                min = max;
                minSlider.val(min);
            }

            updateUI(min, max);
        });

        maxSlider.on('input', function () {
            let min = parseInt(minSlider.val());
            let max = parseInt(maxSlider.val());

            if(max < min){
                max = min;
                maxSlider.val(max);
            }

            updateUI(min, max);
        });

        // When manual inputs change
        minInput.on('input', function(){
            let min = parseInt($(this).val()) || 0;
            let max = parseInt(maxSlider.val());

            minSlider.val(min);
            updateUI(min, max);
        });

        maxInput.on('input', function(){
            let max = parseInt($(this).val()) || maxLimit;
            let min = parseInt(minSlider.val());

            maxSlider.val(max);
            updateUI(min, max);
        });

        // Initial state
        updateUI(minSlider.val(), maxSlider.val());

    });

    $(document).ready(function () {

        let minSlider = $('#influencer-comercial_min');
        let maxSlider = $('#influencer-comercial_max');

        let minInput  = $('#influemcer-comercial_min_input');
        let maxInput  = $('#influemcer-comercial_max_input');

        let minLabel  = $('#influencer-comercial-min-value');
        let maxLabel  = $('#influencer-comercial-max-value');

        let maxLimit = parseInt(maxSlider.attr('max'));

        function format(num){
            return Number(num).toLocaleString('en-IN');
        }

        function updateUI(min, max){
            minLabel.text(format(min));
            maxLabel.text(format(max));

            minInput.val(min);
            maxInput.val(max);

            // 🎯 Paint selected range color
            let p1 = (min / maxLimit) * 100;
            let p2 = (max / maxLimit) * 100;

            minSlider.css('background',
                'linear-gradient(to right, #e9ecef '+p1+'%, #0d6efd '+p1+'%, #0d6efd '+p2+'%, #e9ecef '+p2+'%)'
            );
            maxSlider.css('background',
                'linear-gradient(to right, #e9ecef '+p1+'%, #0d6efd '+p1+'%, #0d6efd '+p2+'%, #e9ecef '+p2+'%)'
            );
        }

        // When sliders move
        minSlider.on('input', function () {
            let min = parseInt(minSlider.val());
            let max = parseInt(maxSlider.val());

            if(min > max){
                min = max;
                minSlider.val(min);
            }

            updateUI(min, max);
        });

        maxSlider.on('input', function () {
            let min = parseInt(minSlider.val());
            let max = parseInt(maxSlider.val());

            if(max < min){
                max = min;
                maxSlider.val(max);
            }

            updateUI(min, max);
        });

        // When manual inputs change
        minInput.on('input', function(){
            let min = parseInt($(this).val()) || 0;
            let max = parseInt(maxSlider.val());

            minSlider.val(min);
            updateUI(min, max);
        });

        maxInput.on('input', function(){
            let max = parseInt($(this).val()) || maxLimit;
            let min = parseInt(minSlider.val());

            maxSlider.val(max);
            updateUI(min, max);
        });

        // Initial state
        updateUI(minSlider.val(), maxSlider.val());

    });
</script>
{{-- script for removing campaign --}}
<script>
    let campaginId = null;
    $(document).on('click', '.removeCampaign', function () {
        let campaignId = $(this).data('campaign-id');
        Swal.fire({
            title: 'Are you sure?',
            text: 'You want to remove this campaign?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, remove it',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('campaign.campaignRemove') }}",
                    type: "POST",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        campaignId: campaignId,
                    },
                    success: function (response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Removed!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        $('#campaignTable').DataTable().ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Failed to remove the campaign.'
                        });
                    }
                });
            }
        });
    });
</script>
{{-- script for loading price log datatables --}}
<script>
    let id = null;
    let priceLogTable = null;

    $(document).on('click', '.openCampaignPriceLog', function () {

        id = $(this).data('campaign-id');

        $('#campaignPriceLog').modal('show');

        if ($.fn.DataTable.isDataTable('#PriceLogTable')) {
            priceLogTable.ajax.reload(null, false);
            return;
        }

        priceLogTable = $('#PriceLogTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('campaign.loadPriceLog') }}",
                type: "GET",
                data: function (d) {
                    d.campaignId = id;
                }
            },
            columns: [
                { data: 'influencer_name', name: 'influencer_name' },
                { data: 'influencer_entry_name', name: 'influencer_entry_name' },
                { data: 'title', name: 'title' },
                { data: 'price', name: 'price' },
                { data: 'updated_by_name', name: 'updated_by_name' },
            ]
        });

    });
</script>
@endsection
