@php
require_once app_path('Helpers/HasPermission.php');
@endphp
@extends('admin.layouts.app')
@section('title', 'Influencers')
@section('content')
<style>
    .select2-container .select2-search--inline .select2-search__field{
            height: 35px !important;
            display: inline-flex;
            align-items: center;
        }
        /* Slider container */
    .slider-container {
        position: relative;
        width: 100%;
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
    /* ===== Value Labels ===== */
        #followers-min-value,
        #followers-max-value,#comercial-min-value,
        #comercial-max-value,#influencer-followers-min-value,
        #influencer-followers-max-value , #influencer-comercial-min-value,
        #influencer-comercial-max-value,#age-min-value , #age-max-value {
            color: #0d6efd;
            font-weight: 600;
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
    .upload-btn,
        .upload-btn-add,
        .dropdown-toggle {
            font-size: 14px;
            height: 38px;
            display: flex;
            align-items: center;
        }
   /* ===== FILTER WRAPPER (ONLY 2 ROWS) ===== */
    .filters-wrapper {
        max-height: 120px; /* adjust if needed */
        overflow: hidden;
    }

    /* Reduce spacing between items */
    .row.g-2 {
        --bs-gutter-x: 0.4rem;
        --bs-gutter-y: 0.4rem;
    }

    /* ===== FILTER GROUP ===== */
    .filter-group {
        position: relative;
        font-size: 12px;
    }

    /* ===== BUTTON (TRANSPARENT + SLIM BORDER) ===== */
    .filter-toggle {
        width: 100%;
        padding: 5px 8px;
        background: transparent;
        border: 1px solid #dcdcdc;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        color: #333;

        display: flex;
        justify-content: space-between;
        align-items: center;

        min-height: 30px;
        transition: all 0.2s ease;
    }

    .filter-toggle:hover {
        border-color: #0d6efd;
        color: #0d6efd;
    }

    /* Chevron animation */
    .filter-toggle .chevron {
        font-size: 10px;
        transition: transform 0.2s ease;
    }

    .filter-toggle[aria-expanded="true"] .chevron {
        transform: rotate(180deg);
    }

    /* ===== FLOATING DROPDOWN ===== */
    .collapse-content {
        position: absolute;
        top: 105%;
        left: 0;
        width: 100%;
        z-index: 9999;

        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 6px;

        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }

    /* ===== INPUTS (COMPACT) ===== */
    .form-control,
    .form-select {
        font-size: 12px;
        padding: 4px 6px;
        height: 28px;
        border-radius: 4px;
    }

    /* ===== SELECT2 FIX ===== */
    .select2-container {
        width: 100% !important;
        font-size: 12px;
        z-index: 99999 !important; /* above dropdown */
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 28px;
        padding: 2px;
    }

    .select2-selection__choice {
        font-size: 11px;
        padding: 2px 4px;
    }

    /* ===== SLIDER ===== */
    .slider {
        width: 100%;
        height: 3px;
    }

    /* ===== LABEL TEXT ===== */
    .label-text {
        font-size: 1rem;
    }

    /* ===== ACTION BUTTONS ===== */
    .filter-actions {
        display: flex;
        gap: 6px;
        align-items: center;
        height: 100%;
    }

    .btn-search {
        background: #0d6efd;
        color: #fff;
        border: none;
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 5px;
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

    /* ===== PREVENT OVERFLOW CUT (IMPORTANT) ===== */
    .filter-group:has(.show) {
        z-index: 100;
    }

    /* Fallback for browsers without :has */
    .filter-group .collapse.show {
        display: block !important;
    }

    /* ===== OPTIONAL: ULTRA COMPACT ===== */

    .form-control,
    .form-select {
        height: 26px;
        font-size: 11px;
    }
    .filter-toggle {
        padding: 4px 6px;
    }
    .dataTables_length select.form-select-sm {
        padding-right: 2rem !important;
        background-position: right 0.5rem center !important;
        background-size: 12px;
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
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/theme.css">
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
    @include('partials.breadcrumb' , ['title' => 'campaign create'])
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

<div class="container mt-3" style="min-width: 80%">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-pencil-square"></i> Add Influencer to the campaign</h5>

                <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                    ← Back
                </a>
            </div>
        <div class="card-body">
            <div class="row">
                <form action="{{ route('send.mail.submit') }}" id="combinedSearchForm" class="w-100 mb-2">
                    <div class="row g-3">
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-keyword"
                                        aria-expanded="false" aria-controls="collapse-keyword">
                                    <span class="label-text">Keyword</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-keyword">
                                    <input type="text" name="query" id="search"
                                        class="form-control border border-primary"
                                        placeholder="Search Name, Email, Instagram or Phone...">
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-niche">
                                    <span class="label-text">Niche</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-niche">
                                    <select class="form-select border border-primary js-niche-multiple" style="width: 100%;"  name="niche[]" multiple>
                                        @foreach ($niches as $niche)
                                            <option value="{{ $niche }}">{{ $niche }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-language">
                                    <span class="label-text">Lanuages</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-language">
                                    <select class="form-select border border-primary js-language-multiple" style="width: 100%;"  name="language[]" multiple>
                                        @foreach ($languages as $language)
                                            <option value="{{ $language }}">{{ $language }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-state">
                                    <span class="label-text">State</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-state">
                                    <select class="form-select border border-primary js-state-multiple" style="width: 100%" name="state" id="state" multiple>
                                        {{-- <option value="select state" selected disabled></option> --}}
                                        @foreach ($states as $state)
                                            <option value="{{ $state }}">{{ $state }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-followers">
                                    <span class="label-text">Followers Range</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-followers">
                                    <div class="slider-container position-relative mb-2">
                                        <input type="range" min="0" max="100000000001" value="0" id="followers_min" class="slider">
                                        <input type="range" min="0" max="100000000001" value="100000000001" id="followers_max" class="slider">
                                    </div>
                                    <div class="row justify-content-between small text-muted mb-2">
                                        <span>Min: <strong id="followers-min-value">0</strong></span>
                                        <span>Max: <strong id="followers-max-value">100,000,000</strong></span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <div class="flex-fill">
                                            <input type="number" min="0" max="100000000001" id="followers_min_input"
                                                class="form-control border border-primary" placeholder="Min">
                                        </div>
                                        <div class="flex-fill">
                                            <input type="number" min="0" max="100000000001" id="followers_max_input"
                                                class="form-control border border-primary" placeholder="Max">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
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
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-commercial-range">
                                    <span class="label-text">Commercial Range</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-commercial-range">
                                    <div class="slider-container position-relative mb-2">
                                        <input type="range" min="0" max="100000000001" value="0" id="comercial_min" class="slider">
                                        <input type="range" min="0" max="100000000001" value="100000000001" id="comercial_max" class="slider">
                                    </div>
                                    <div class="row justify-content-between small text-muted mb-2">
                                        <span>Min: <strong id="comercial-min-value">0</strong></span>
                                        <span>Max: <strong id="comercial-max-value">100,000,000</strong></span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <div class="flex-fill">
                                            <input type="number" min="0" max="100000000001" id="comercial_min_input"
                                                class="form-control border border-primary" placeholder="Min">
                                        </div>
                                        <div class="flex-fill">
                                            <input type="number" min="0" max="100000000001" id="comercial_max_input"
                                                class="form-control border border-primary" placeholder="Max">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-sortBy">
                                    <span class="label-text">Insta Follower</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-sortBy">
                                    <select class="form-select border border-primary" id="sortBy" name="sortBy">
                                        <option value="" selected disabled>Select Option</option>
                                        <option value="Low-High">Low-High</option>
                                        <option value="High-Low">High-Low</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                            <div class="filter-group">
                                <button class="filter-toggle" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse-reel-sortBy">
                                    <span class="label-text">Reel Commercial</span>
                                    <span class="chevron">▼</span>
                                </button>
                                <div class="collapse collapse-content" id="collapse-reel-sortBy">
                                    <select class="form-select border border-primary" id="reel_sortBy" name="reel_sortBy">
                                        <option value="" selected disabled>Select Option</option>
                                        <option value="Low-High">Low-High</option>
                                        <option value="High-Low">High-Low</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-6 col-6">
                        <div class="filter-group">
                            <button class="filter-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-favorites">
                                <span class="label-text">Favorites</span>
                                <span class="chevron">▼</span>
                            </button>
                            <div class="collapse collapse-content" id="collapse-favorites">
                                <select class="form-select border border-primary" id="favorites" name="favorites">
                                    <option value="" selected disabled>Select ...</option>
                                    <option value="favorites_exists">Exists</option>
                                    <option value="favorites_not_exists">Not Exists</option>
                                </select>
                            </div>
                        </div>
                    </div>
                        <div class="col-md-auto col-12">
                            <div class="filter-actions">
                                <button type="submit" class="btn-search" id="searchBtn">
                                    Search
                                </button>
                                <button type="button" class="btn-reset" id="resetBtn">
                                    Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="d-flex align-items-center gap-2 my-3">
                <label for="checkbox" class="fs-5">Select All</label>
                <input type="checkbox" class="row-checkbox mt-0" id="select-all" name="select-all" value="1" style="width:25px;height:25px;">
            </div>
            <div class="card">
                <div class="card-body p-2">
                    <table id="influencersTable" class="table table-striped table-responsive w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Niche</th>
                                <th>Managed By</th>
                                <th>Instagram</th>
                                <th>Followers</th>
                                <th>Created</th>
                                {{-- <th width="15%">Actions</th> --}}
                                {{-- <th></th> --}}
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-center gap-2">
                    <button id="assignInfluencers" class="btn btn-primary">
                        Assign Influencers
                    </button>
                    <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('campaign.campaigns.index') }}'">
                        Skip Assigning Influencers
                    </button>
                </div>
            </div>
            <button id="backBtn" class="btn btn-secondary d-none mt-2">Back to List</button>
            </div>
        </div>
    </div>

    <div id="appLoader" class="app-loader d-none">
        <div class="loader-box">
            <div class="spinner"></div>
            <div class="loader-text">Loading...</div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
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
{{-- Script for loading datatables --}}
<script>
    let table;
    $(document).on('click', '.openCampaignModal', function () {
    let id = $(this).data('id');
    $('#influencer_id').val(id);
    let modal = new bootstrap.Modal(document.getElementById('campaignModal'));
    modal.show();
    });
    $(document).ready(function () {
        let allSelected = false;
        let selectedInfluencers = [];
        let excludedInfluencers = [];

        let filter = true;

        function getFilterPayload() {
            const payload = {
                query: $('#search').val().trim(),
                niche: $('.js-niche-multiple').val() || [],
                language: $('.js-language-multiple').val() || [],
                intrestedIn: $('.js-intrestedIn').val() || '',
                managed_by: $('.js-managed_by').val() || [],
                platform: $('.js-platform-multiple').val() || [],
                commercial: $('.js-commercial-multiple').val() || [],
                state: $('.js-state-multiple').val() || [],
                city: $('#city').val().trim(),
                gender: $('#gender').val() || '',
                ugc_creator: $('#ugc_creator').val() || '',
                shoot_type: $('#shoot_type').val() || '',
                ugc_shoot_type: $('#ugc_shoot_type').val() || '',
                video_editing: $('#video_editing').val() || '',
                pets: $('.js-pets-multiple').val() || [],
                tools: $('.js-tools-multiple').val() || [],
                followers_min: parseInt($('#followers_min_input').val()) || 0,
                followers_max: parseInt($('#followers_max_input').val()) || 10000000000,
                comercial_min: parseInt($('#comercial_min_input').val()) || 0,
                comercial_max: parseInt($('#comercial_max_input').val()) || 10000000000,
                favorites: $('#favorites').val(),
                age_min: parseInt($('#age_min_input').val()) || 15,
                age_max: parseInt($('#age_max_input').val()) || 61,
                sortBy: $('#sortBy').val() || '',
                reel_sortBy: $('#reel_sortBy').val() || '',
                all_selected: allSelected ? 1 : 0,
                selected_ids: selectedInfluencers,
                excluded_ids: excludedInfluencers
            };
            const hasFrontendFilters =
                payload.query !== '' ||
                payload.niche.length > 0 ||
                payload.language.length > 0 ||
                payload.intrestedIn !== '' ||
                payload.managed_by.length > 0 ||
                payload.platform.length > 0 ||
                payload.commercial.length > 0 ||
                payload.state.length > 0 ||
                payload.city !== '' ||
                payload.gender !== '' ||
                payload.ugc_creator !== '' ||
                payload.shoot_type !== '' ||
                payload.ugc_shoot_type !== '' ||
                payload.video_editing !== '' ||
                payload.pets.length > 0 ||
                payload.tools.length > 0 ||
                payload.followers_min > 0 ||
                payload.followers_max < 10000000000 ||
                payload.comercial_min > 0 ||
                payload.comercial_max < 10000000000 ||
                payload.favorites != null ||
                payload.age_min > 15 ||
                payload.age_max < 61 ||
                payload.sortBy !== '' ||
                payload.reel_sortBy !== '';
            // true => campaign filters
            // false => frontend filters
            payload.filter = !hasFrontendFilters;
            return payload;
        }

        table = $('#influencersTable').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            dom: 'lrtip',

            ajax: {
                url: "{{ route('campaign.campaign.createCampaignInfluencerList',['id'=>$campaign->id]) }}",
                type: "GET",
                data: function (d) {
                    Object.assign(d, getFilterPayload());
                },
            },
            columns: [
                {
                    data: 'select',
                    name: 'select',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name',
                    render: function(data, type, row) {
                        let url = "{{ route('admin.influencers.show', ':id') }}";
                        url = url.replace(':id', row.id);

                        return `<a href="${url}" target="_blank">${data}</a>`;
                    }
                },
                {
                    data: 'niche',
                    name: 'niche' ,
                    render: function (data) {
                        if (!data) return '';
                        let niches = data.split('||');
                        let html = '<ul class="mb-0 ps-3">';
                        niches.forEach(n => html += `<li>${n.trim()}</li>`);
                        html += '</ul>';
                        return html;
                    }},
                { data: 'managed_by', name: 'managed_by' },
                {
                    data: 'instagram',
                    name: 'instagram',
                    render: function (data) {
                        if (!data) return '';
                        let text = data.length > 20 ? data.substring(0, 20) + '....' : data;
                        return `<a href="${data}" target="_blank" class="truncate-link">${text}</a>`;
                    }
                },
                {
                    data: 'insta_followers',
                    name: 'insta_followers',
                    render: function (data) {
                        return data ? Number(data).toLocaleString() : '0';
                    }
                },
                { data: 'created_at', name: 'created_at' },
            ],
            // order: [[5, 'desc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                 paginate: {
                    previous: '<i class="bi bi-chevron-left"></i>',
                    next: '<i class="bi bi-chevron-right"></i>'
                }
            },
        });

        // Trigger reload when Search button is clicked
        $('#combinedSearchForm').on('submit', function (e) {
            e.preventDefault();
            table.ajax.reload();
        });

        // Reset button
        $('#resetBtn').on('click', function () {
            location.reload();
        });

        /* ------------------ SELECT2 ------------------ */
            $('.js-niche-multiple').select2({
                placeholder: "Select Niche / Categories",
                allowClear: true
            });
            $('.js-pets-multiple').select2({
                placeholder: "Select Pets",
                allowClear: true
            });
            $('.js-tools-multiple').select2({
                placeholder: "Select Tools",
                allowClear: true
            });
            $('.js-managed_by').select2({
                placeholder: "Select Managed By",
                allowClear: true
            });
            $('.js-platform-multiple').select2({
                placeholder: "Select Platforms",
                allowClear: true
            });
            $('.js-commercial-multiple').select2({
                placeholder: "Select Platforms",
                allowClear: true
            });
            $('.js-state-multiple').select2({
                placeholder: "Select State",
                allowClear: true
            });
            $('.js-language-multiple').select2({
                placeholder: "Select laguage",
                allowClear: true
            });

             // {{-- SCRIPT FOR STORING MAIL TO CAMPAIGN --}}
        $(document).on('change', '.influencer-checkbox', function () {
            console.log("changed", $(this).val());
            let id = $(this).val();
            if (allSelected) {
                if ($(this).is(':checked')) {
                    excludedInfluencers = excludedInfluencers.filter(item => item != id);
                } else {
                    if (!excludedInfluencers.includes(id)) {
                        excludedInfluencers.push(id);
                    }
                }
            } else {
                if ($(this).is(':checked')) {
                    if (!selectedInfluencers.includes(id)) {
                        selectedInfluencers.push(id);
                    }
                } else {
                    selectedInfluencers = selectedInfluencers.filter(item => item != id);
                }
            }
            console.log("Selected:", selectedInfluencers);
        });
        $('#select-all').on('change', function () {
            allSelected = this.checked;
            selectedInfluencers = [];
            excludedInfluencers = [];
            $('.influencer-checkbox').prop('checked', allSelected);
        });
        table.on('draw', function () {
            $('.influencer-checkbox:checked').each(function () {
                let id = $(this).val();
                if (!selectedInfluencers.includes(id)) {
                    selectedInfluencers.push(id);
                }
            });
            $('.influencer-checkbox').each(function () {
                let id = $(this).val();
                $(this).prop(
                    'checked',
                    allSelected
                        ? !excludedInfluencers.includes(id)
                        : selectedInfluencers.includes(id)
                );
            });
        });
        $('#assignInfluencers').click(function () {
            const payload = getFilterPayload();
            payload._token = $('meta[name="csrf-token"]').attr('content');
            payload.campaign_id = {{ $campaign->id }};

            // For assignments, only send selected ids when not all selected.
            if (!allSelected) {
                payload.influencer_ids = selectedInfluencers;
            }

            $.ajax({
                url: "{{ route('campaign.campaign.saveCampaignInfluencer') }}",
                type: "POST",
                data: payload,
                beforeSend: function () {
                    $('#appLoader').removeClass('d-none');
                },
                success: function (response) {
                    if (response.success) {
                        window.location.href = response.redirect;
                    }
                },
                complete: function () {
                    $('#appLoader').addClass('d-none');
                },
            });

        });
    });
</script>
{{-- SCRIPT FOR INITIALISING THE RANGE VALUES --}}
<script>
    (function () {
        'use strict';

        // FORM VALIDATION
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });

        // ELEMENTS
        const minSlider = document.getElementById('followers_min');
        const maxSlider = document.getElementById('followers_max');
        const comercialminSlider = document.getElementById('comercial_min');
        const comercialmaxSlider = document.getElementById('comercial_max');

        const minValueEl = document.getElementById('followers-min-value');
        const maxValueEl = document.getElementById('followers-max-value');
        const comercialminValueEl = document.getElementById('comercial-min-value');
        const comercialmaxValueEl = document.getElementById('comercial-max-value');

        const minInput = document.getElementById('followers_min_input');
        const maxInput = document.getElementById('followers_max_input');
        const comercialminInput = document.getElementById('comercial_min_input');
        const comercialmaxInput = document.getElementById('comercial_max_input');

        const MAX_RANGE = parseInt(maxSlider.max);

        let isTypingMin = false;
        let isTypingMax = false;
        let isTypingComMin = false;
        let isTypingComMax = false;

        function updateSlider(strict = false) {
            let min = parseInt(minSlider.value);
            let max = parseInt(maxSlider.value);
            let comercialmin = parseInt(comercialminSlider.value);
            let comercialmax = parseInt(comercialmaxSlider.value);

            // Handle NaN safely
            if (isNaN(min)) min = 0;
            if (isNaN(max)) max = MAX_RANGE;
            if (isNaN(comercialmin)) comercialmin = 0;
            if (isNaN(comercialmax)) comercialmax = MAX_RANGE;

            // Smart range adjustment
            if (min > max) max = min;
            if (comercialmin > comercialmax) comercialmax = comercialmin;

            if (strict) {
                if (min < 0) min = 0;
                if (max > MAX_RANGE) max = MAX_RANGE;
                if (comercialmin < 0) comercialmin = 0;
                if (comercialmax > MAX_RANGE) comercialmax = MAX_RANGE;
            }

            // Apply values
            minSlider.value = min;
            maxSlider.value = max;
            comercialminSlider.value = comercialmin;
            comercialmaxSlider.value = comercialmax;

            // Update labels
            minValueEl.textContent = min.toLocaleString();
            maxValueEl.textContent = max.toLocaleString();
            comercialminValueEl.textContent = comercialmin.toLocaleString();
            comercialmaxValueEl.textContent = comercialmax.toLocaleString();

            // Don't override while typing
            if (!isTypingMin && minInput) minInput.value = min;
            if (!isTypingMax && maxInput) maxInput.value = max;
            if (!isTypingComMin && comercialminInput) comercialminInput.value = comercialmin;
            if (!isTypingComMax && comercialmaxInput) comercialmaxInput.value = comercialmax;

            // Gradients
            const minPercent = (min / MAX_RANGE) * 100;
            const maxPercent = (max / MAX_RANGE) * 100;
            const comercialminPercent = (comercialmin / MAX_RANGE) * 100;
            const comercialmaxPercent = (comercialmax / MAX_RANGE) * 100;

            const gradient = `linear-gradient(to right,
                #ccc ${minPercent}%,
                #0d6dfc ${minPercent}%,
                #0d6dfc ${maxPercent}%,
                #ccc ${maxPercent}%)`;

            const comercialgradient = `linear-gradient(to right,
                #ccc ${comercialminPercent}%,
                #0d6dfc ${comercialminPercent}%,
                #0d6dfc ${comercialmaxPercent}%,
                #ccc ${comercialmaxPercent}%)`;

            minSlider.style.background = gradient;
            maxSlider.style.background = gradient;
            comercialminSlider.style.background = comercialgradient;
            comercialmaxSlider.style.background = comercialgradient;
        }

        // INPUT EVENTS

        if (minInput) {
            minInput.addEventListener('focus', () => isTypingMin = true);
            minInput.addEventListener('input', function () {
                minSlider.value = this.value;
                updateSlider(false);
            });
            minInput.addEventListener('blur', function () {
                isTypingMin = false;
                updateSlider(true);
            });
        }

        if (maxInput) {
            maxInput.addEventListener('focus', () => isTypingMax = true);
            maxInput.addEventListener('input', function () {
                maxSlider.value = this.value;
                updateSlider(false);
            });
            maxInput.addEventListener('blur', function () {
                isTypingMax = false;
                updateSlider(true);
            });
        }

        if (comercialminInput) {
            comercialminInput.addEventListener('focus', () => isTypingComMin = true);
            comercialminInput.addEventListener('input', function () {
                comercialminSlider.value = this.value;
                updateSlider(false);
            });
            comercialminInput.addEventListener('blur', function () {
                isTypingComMin = false;
                updateSlider(true);
            });
        }

        if (comercialmaxInput) {
            comercialmaxInput.addEventListener('focus', () => isTypingComMax = true);
            comercialmaxInput.addEventListener('input', function () {
                comercialmaxSlider.value = this.value;
                updateSlider(false);
            });
            comercialmaxInput.addEventListener('blur', function () {
                isTypingComMax = false;
                updateSlider(true);
            });
        }

        // SLIDER EVENTS
        minSlider.addEventListener('input', () => updateSlider(true));
        maxSlider.addEventListener('input', () => updateSlider(true));
        comercialminSlider.addEventListener('input', () => updateSlider(true));
        comercialmaxSlider.addEventListener('input', () => updateSlider(true));

        // INIT
        updateSlider(true);

    })();
</script>
{{-- SCRIPT FOR UGC TOOGLE --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ugcCreator = document.getElementById('ugc_creator');
        const shootTypeCol = document.getElementById('shoot_type').closest('.col-2');
        const ugcShootTypeCol = document.getElementById('ugc_shoot_type').closest('.col-2');
        const spaceCol = document.getElementById('ugc_space');
        function toggleUGCFields() {
            const isYes = ugcCreator.value === 'Yes';
            shootTypeCol.style.display = isYes ? 'block' : 'none';
            ugcShootTypeCol.style.display = isYes ? 'block' : 'none';
            spaceCol.style.display = isYes ? 'none' : 'block';
            if (!isYes) {
                document.getElementById('shoot_type').value = '';
                document.getElementById('ugc_shoot_type').value = '';
            }
        }
        toggleUGCFields();
        ugcCreator.addEventListener('change', toggleUGCFields);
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

    const AGE_MIN = 15;
    const AGE_MAX_RANGE = parseInt(ageMaxSlider.max);

    let isTypingMin = false;
    let isTypingMax = false;

    function updateAgeSlider(strict = false) {
        let min = parseInt(ageMinSlider.value);
        let max = parseInt(ageMaxSlider.value);

        if (isNaN(min)) min = AGE_MIN;
        if (isNaN(max)) max = AGE_MAX_RANGE;

        if (strict) {
            if (min < AGE_MIN) min = AGE_MIN;
            if (max > AGE_MAX_RANGE) max = AGE_MAX_RANGE;
            if (min > max) min = max;
        }

        ageMinSlider.value = min;
        ageMaxSlider.value = max;

        ageMinValueEl.textContent = min;
        ageMaxValueEl.textContent = max;

        // ❗ Only update inputs if user is NOT typing
        if (!isTypingMin && ageMinInput) {
            ageMinInput.value = min;
        }
        if (!isTypingMax && ageMaxInput) {
            ageMaxInput.value = max;
        }

        const minPercent = ((min - AGE_MIN) / (AGE_MAX_RANGE - AGE_MIN)) * 100;
        const maxPercent = ((max - AGE_MIN) / (AGE_MAX_RANGE - AGE_MIN)) * 100;

        const gradient = `linear-gradient(to right,
            #ccc ${minPercent}%,
            #0d6dfc ${minPercent}%,
            #0d6dfc ${maxPercent}%,
            #ccc ${maxPercent}%)`;

        ageMinSlider.style.background = gradient;
        ageMaxSlider.style.background = gradient;
    }

    // MIN INPUT
    if (ageMinInput) {
        ageMinInput.addEventListener('focus', () => isTypingMin = true);

        ageMinInput.addEventListener('input', function () {
            ageMinSlider.value = this.value;
            updateAgeSlider(false);
        });

        ageMinInput.addEventListener('blur', function () {
            isTypingMin = false;
            updateAgeSlider(true);
        });
    }

    // MAX INPUT
    if (ageMaxInput) {
        ageMaxInput.addEventListener('focus', () => isTypingMax = true);

        ageMaxInput.addEventListener('input', function () {
            ageMaxSlider.value = this.value;
            updateAgeSlider(false);
        });

        ageMaxInput.addEventListener('blur', function () {
            isTypingMax = false;
            updateAgeSlider(true);
        });
    }

    // SLIDERS
    ageMinSlider.addEventListener('input', () => updateAgeSlider(true));
    ageMaxSlider.addEventListener('input', () => updateAgeSlider(true));

    updateAgeSlider(true);
</script>
@endpush

