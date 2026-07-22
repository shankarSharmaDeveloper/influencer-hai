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
        .filter-toggle[aria-expanded="true"] .chevron {
            transform: rotate(180deg);
        }
        .filter-toggle .chevron {
            transition: transform 0.25s ease;
        }
        .collapse-content {
            margin-top: 0.5rem;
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
        color: white;
        background-color: rgb(208, 194, 242);
    }
    :root {
        --ck-z-default: 100;
        --ck-z-modal: calc(var(--ck-z-default) + 999);
    }
    .truncate-link {
        display: inline-block;
        max-width: 200px; /* adjust as needed */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/theme.css">
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
    <h3 class="page-title">Influencers</h3>
    @include('partials.breadcrumb' , ['title' => 'Influencers'])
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
    @admin
    <div class="d-flex justify-content-end mb-4">
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle px-3"
                    type="button"
                    id="importDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <i class="bi bi-file-earmark-excel me-1"></i> Import Options
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="importDropdown">
                <li>
                    <form id="importForm"
                        action="{{ route('influencers.import') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="px-3 py-2">
                        @csrf
                        <input type="file"
                            name="file"
                            id="excelFileInput"
                            accept=".xlsx,.csv"
                            hidden
                            required
                            onchange="this.form.submit()">
                        <label for="excelFileInput"
                            class="dropdown-item mb-0 text-primary"
                            style="cursor: pointer;">
                            <i class="bi bi-upload me-2"></i> Import Excel
                        </label>
                    </form>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('admin.download') }}">
                        <i class="bi bi-download me-2"></i> Download Format
                    </a>
                </li>
            </ul>
        </div>
    </div>
    @endadmin
    <div class="row">
        <form action="{{ route('send.mail.submit') }}" id="combinedSearchForm" class="w-100 mb-2">
            <div class="row g-3">
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
                    <div class="filter-group">
                        <button class="filter-toggle" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse-language">
                            <span class="label-text">Lanuages</span>
                            <span class="chevron">▼</span>
                        </button>
                        <div class="collapse collapse-content" id="collapse-language">
                            <select class="form-select border border-primary js-language-multiple" style="width: 100%;"  name="language[]" multiple>
                                @foreach (collect(config('languages.list'))->unique()->sort() as $laguages)
                                    <option value="{{ $laguages }}">{{ $laguages }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
                    <div class="filter-group">
                        <button class="filter-toggle" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse-state">
                            <span class="label-text">State</span>
                            <span class="chevron">▼</span>
                        </button>
                        <div class="collapse collapse-content" id="collapse-state">
                            <select class="form-select border border-primary js-state-multiple" style="width: 100%" name="state" id="state" multiple>
                                {{-- <option value="select state" selected disabled></option> --}}
                                @foreach (collect(config('states_list.india_states'))->sort() as $state)
                                    <option value="{{ $state }}">{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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

                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-2">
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
                <div class="col-auto">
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

               <div class="col-2" id="ugc_space" name="ugc_space"></div>

            </div>
        </form>
    </div>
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
                <table class="table table-striped mb-0 table-responsive">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Niche</th>
                            <th>Managed By</th>
                            <th>Instagram</th>
                            <th>Followers</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="influencersTableBody">
                        @forelse($influencers as $influencer)
                        @if($influencer->type == 1)
                            <tr>
                                <td>{{ $loop->iteration + ($influencers->currentPage() - 1) * $influencers->perPage() }}
                                </td>
                                <td>{{ $influencer->name }}</td>
                                <td>{{ $influencer->niche }}</td>
                                <td>{{ $influencer->managed_by }}</td>

                                <td><a href="{{ $influencer->instagram }}" target="_blank">{{ \Illuminate\Support\Str::limit($influencer->instagram, 20) }}</a></td>
                                <td>{{ number_format($influencer->insta_followers ?? 0) }}</td>
                                <td>{{ $influencer->created_at->format('Y-m-d H:i:s')}}</td>
                               <td class="d-flex gap-2 align-items-center" style="height: 4rem">
                                   @if(hasModulePermission([24]))
                                    <a href="{{ route('admin.influencers.show', $influencer->id) }}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"><i class="bi bi-eye"></i></a>
                                    @endif
                                    @if(hasModulePermission([22]))
                                    <a href="{{ route('admin.influencers.edit', $influencer->id) }}"
                                    class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @endif
                                    @if(hasModulePermission([49]))
                                    <button class="btn btn-sm btn-campaign d-inline-flex align-items-center gap-1 openCampaignModal" data-bs-toggle="modal" data-bs-target="#campaignModal" data-influencer-id="{{ $influencer->id }}">
                                        <i class="bi bi-patch-plus-fill"></i>
                                    </button>
                                    @endif
                                </td>
                            </tr>
                                @elseif($influencer->type == 2)
                                <tr class="table-success">
                                    <td>{{ $loop->iteration + ($influencers->currentPage() - 1) * $influencers->perPage() }}
                                    </td>
                                    <td>{{ $influencer->name }}</td>
                                    <td>{{ $influencer->email }}</td>
                                    <td>{{ $influencer->contact_mobile }}</td>
                                    <td><a href="{{ $influencer->instagram }}" target="blank">{{ \Illuminate\Support\Str::limit($influencer->instagram, 20) }}</a></td>
                                    <td>{{ number_format($influencer->insta_followers ?? 0) }}</td>
                                    <td>{{ $influencer->created_at->format('Y-m-d H:i:s')}}</td>
                                    <td class="d-flex gap-2 align-items-center" style="height: 4rem">
                                            @if(hasModulePermission([24]))
                                            <a href="{{ route('admin.influencers.show', $influencer->id) }}"  target="blank"
                                            class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"><i class="bi bi-eye"></i></a>
                                            @endif
                                            @if(hasModulePermission([22]))
                                            <a href="{{ route('admin.influencers.edit', $influencer->id) }}"
                                            class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            @endif
                                            <button class="btn btn-sm btn-campaign d-inline-flex align-items-center gap-1 openCampaignModal" data-bs-toggle="modal" data-bs-target="#campaignModal" data-influencer-id="{{ $influencer->id }}">
                                                <i class="bi bi-patch-plus-fill"></i>
                                            </button>
                                    </td>
                                </tr>
                                @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">...</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">
            <nav>
                <ul class="pagination">
                    {{ $influencers->links() }}
                </ul>
            </nav>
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
{{-- SCRIPT FOR AJAX SEARCH --}}
<script>
    window.canViewInfluencer = @json(hasModulePermission([24]));
    window.canEditInfluencer = @json(hasModulePermission([22]));
    window.canViewEmail = @json(hasModulePermission([25]));
    window.canViewMobile = @json(hasModulePermission([26]));
    window.canAddInfluencerToCampaign = @json(hasModulePermission([49]));

    window.USER_ROLE = "{{ auth()->user()->role ?? '' }}";
    $(document).ready(function () {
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
        $('#combinedSearchForm').on('input change', 'input, select', function () {
            checkFormHasValue();
        });
        $('.js-niche-multiple, .js-managed_by, .js-platform, .js-state').on('change', function () {
            checkFormHasValue();
        });

        $('#followers_min, #followers_max').on('input change', function () {
            checkFormHasValue();
        });

        let isSearching = false;
        let searchedIds = [];
        /* ------------------ SEARCH STATE ------------------ */
        let searchState = {
            query: '',
            niche: [],
            language: [],
            intrestedIn: '',
            managed_by: [],
            platform: [],
            commercial: [],
            state: [],
            city: '',
            gender: '',
            pets: [],
            tools: [],
            ugc_creator: '',
            shoot_type: '',
            ugc_shoot_type: '',
            video_editing: '',
            followers_min: 0,
            followers_max: 10000000000,
            comercial_min: 0,
            comercial_max: 10000000000,
            age_min: 15,
            age_max: 61,
            subject: '',
            message: '',
            sortBy: '',
            reel_sortBy: '',
            page: 1
        };

        function checkFormHasValue() {
            let hasValue = false;

            $('#combinedSearchForm input').each(function () {
                const v = $(this).val();
                if (v && String(v).trim() !== '') {
                    hasValue = true;
                    return false; // early exit
                }
            });

            if (!hasValue) {
                $('#combinedSearchForm select').each(function () {
                    const val = $(this).val();
                    if (Array.isArray(val) ? val.length > 0 : (val && val !== '' && val !== null)) {
                        hasValue = true;
                        return false;
                    }
                });
            }
            const minF = parseInt($('#followers_min_input').val()) || 0;
            const maxF = parseInt($('#followers_max_input').val()) || 10000000000;
            const minC = parseInt($('#comercial_min_input').val())  || 0;
            const maxC = parseInt($('#comercial_max_input').val())  || 10000000000;

            if (minF !== 0 || maxF !== 10000000000 || minC !== 0 || maxC !== 10000000000) {
                hasValue = true;
            }
            $('#searchBtn').prop('disabled', !hasValue);

            if (!hasValue) {
                searchedIds = [];
                console.log('Form cleared / empty → searchedIds reset to []');
            }
        }


        /* ------------------ FORM SUBMIT ------------------ */
        $('#combinedSearchForm').on('submit', function (e) {
            e.preventDefault();
            isSearching = true;
            $('.pagination').html('');
            $('#backBtn').removeClass('d-none');


            isSearching = true;
            searchState = {
                query: $('#search').val().trim(),
                niche: $('.js-niche-multiple').val() || [],
                language: $('.js-language-multiple').val() || [],
                intrestedIn: $('.js-intrestedIn').val() || '',
                managed_by: $('.js-managed_by').val() || [],
                platform: $('.js-platform-multiple').val() || [],
                commercial: $('.js-commercial-multiple').val() || [],
                // state: $('.js-state').val() || [],
                state: $('.js-state-multiple').val() || [],
                city: $('#city').val().trim(),
                // gender: $('#gender').val().trim(),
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
                age_min: parseInt($('#age_min_input').val()) || 15,
                age_max: parseInt($('#age_max_input').val()) || 61,
                subject: $('#subject').val().trim(),
                message: $('#message').val().trim(),
                sortBy: $('#sortBy').val() || '',
                reel_sortBy: $('#reel_sortBy').val() || '',
                page: 1
            };
                fetchInfluencers();
        });

        /* ------------------ PAGINATION CLICK ------------------ */
        $(document).on('click', '.pagination a', function (e) {
            if (!isSearching) return;
            e.preventDefault();
            const page = $(this).data('page');
            if (!page) return;

            searchState.page = page;
            fetchInfluencers();
            });

        /* ------------------ AJAX FETCH ------------------ */
    function fetchInfluencers() {
        $('#loader').show();loader
        $.ajax({
            url: "{{ route('admin.influencers.influencerSearchCombined') }}",
            type: "GET",
            data: {
                query: searchState.query || undefined,
                'niche[]': searchState.niche,
                'language[]': searchState.language,
                intrestedIn: searchState.intrestedIn,
                managed_by: searchState.managed_by,
                'platform[]': searchState.platform,
                'commercial[]': searchState.commercial,
                'state[]': searchState.state,
                city: searchState.city || undefined,
                gender: searchState.gender || undefined,
                ugc_creator: searchState.ugc_creator || undefined,
                shoot_type: searchState.shoot_type || undefined,
                ugc_shoot_type: searchState.ugc_shoot_type || undefined,
                video_editing: searchState.video_editing || undefined,
                'pets[]': searchState.pets,
                'tools[]': searchState.tools,
                followers_min: searchState.followers_min,
                followers_max: searchState.followers_max,
                comercial_min: searchState.comercial_min,
                comercial_max: searchState.comercial_max,
                age_min: searchState.age_min,
                age_max: searchState.age_max,
                subject: searchState.subject,
                message: searchState.message,
                sortBy: searchState.sortBy,
                reel_sortBy: searchState.reel_sortBy,
                page: searchState.page
            },
            traditional: true,
            success: function (res) {
                renderTable(res.data);
                if (searchState.page === 1) {
                    $('#totalRecords').text(res.total);
                }
                renderPagination(res.data);
                $('.pagination').removeClass('d-none');
                if(!checkFormHasValue()){
                    searchedIds = res.user_ids;
                }else{
                    searchedIds = [];
                }
                // console.log('Extracted IDs:', searchedIds);
                // console.log(res);
            },
            error: function (xhr) {
                console.error('Status:', xhr.status);
                console.error('Response:', xhr.responseText);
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
            // console.log(formData);

            $.ajax({
                url:      "{{ route('admin.influencers.mail.submit') }}",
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
                        selectedUserIds = [];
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

    /* ------------------ TABLE RENDER ------------------ */
    function renderTable(paginated) {
        let rows = '';

        if (paginated.data.length) {
            paginated.data.forEach((item, index) => {
                const hideForSubadmin = window.USER_ROLE === 'subadmin';
                const URL = item.instagram;
                rows += `
                    <tr>
                        <td>${index + 1 + ((paginated.current_page - 1) * paginated.per_page)}</td>
                        <td>${item.name}</td>
                        <td>${item.email}</td>
                        <td>${item.contact_mobile}</td>
                        <td><a href="${item.instagram}" target="blank" class="truncate-link">${item.instagram ?? ''}</a></td>
                        <td>${item.insta_followers}</td>
                        <td>${item.created_at}</td>
                        <td class="d-flex gap-2 align-items-center">
                            ${window.canViewInfluencer ? `
                            <a href="/admin/influencers/${item.id}" target="_blank" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                        ` : ''}

                        ${window.canEditInfluencer ? `
                            <a href="/admin/influencers/${item.id}/edit" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        ` : ''}
                        ${window.canAddInfluencerToCampaign ? `
                            <button class="btn btn-sm btn-campaign d-inline-flex align-items-center gap-1 openCampaignModal" data-bs-toggle="modal" data-bs-target="#campaignModal" data-influencer-id="${item.id}" title="Campaign">
                                <i class="bi bi-patch-plus-fill"></i>
                            </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            });
        } else {
            rows = `
                <tr>
                    <td colspan="8" class="text-center">No influencers found.</td>
                </tr>
            `;
        }

        $('#influencersTableBody').html(rows);
    }
    $('#resetBtn').on('click', function () {
        $('#searchBtn').prop('disabled', true);
        isSearching = false;
        searchedIds = [];
        checkFormHasValue();
        window.location.reload();
    });

    $('#backBtn').on('click', function () {
        isSearching = false;
        window.location.reload();
    });

    /* ------------------ PAGINATION RENDER ------------------ */
    function renderPagination(paginated) {
    if (paginated.last_page <= 1) {
        $('.pagination').html('');
        return;
    }

    let html = '';
    const current = paginated.current_page;
    const last   = paginated.last_page;
    const delta  = 2;

    // Previous arrow
    if (current > 1) {
        html += `
            <li class="page-item">
                <a class="page-link" href="#" data-page="${current - 1}">«</a>
            </li>`;
    }

    // Always show page 1
    html += `
        <li class="page-item ${1 === current ? 'active' : ''}">
            <a class="page-link" href="#" data-page="1">1</a>
        </li>`;

    // Show ... if there's a gap after page 1
    if (current > 1 + delta + 1) {
        html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
    }

    // Pages around current page
    const start = Math.max(2, current - delta);
    const end   = Math.min(last - 1, current + delta);

    for (let i = start; i <= end; i++) {
        html += `
            <li class="page-item ${i === current ? 'active' : ''}">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
            </li>`;
    }

    // Show ... if there's a gap before last page
    if (current < last - delta - 1) {
        html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
    }

    // Always show last page (if > 1)
    if (last > 1) {
        html += `
            <li class="page-item ${last === current ? 'active' : ''}">
                <a class="page-link" href="#" data-page="${last}">${last}</a>
            </li>`;
    }

    if (current < last) {
        html += `
            <li class="page-item">
                <a class="page-link" href="#" data-page="${current + 1}">»</a>
            </li>`;
    }

    $('.pagination').html(html);
    }
    });
    $('#combinedSearchForm').on('reset', function () {
        setTimeout(() => {
            minSlider.value = 0;
            maxSlider.value = MAX_RANGE;

            $('#followers_min_input').val(0);
            $('#followers_max_input').val(MAX_RANGE);

            $('#followers-min-value').text('0');
            $('#followers-max-value').text(MAX_RANGE.toLocaleString());
            updateSlider(true);
            $('.js-niche-multiple').val(null).trigger('change');
            $('.js-managed_by').val(null).trigger('change');
            $('.js-platform').val(null).trigger('change');
            $('.js-state').val(null).trigger('change');
            isSearching = false;
            $('#backBtn').addClass('d-none');
        }, 0);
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
{{-- campaign --}}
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
{{-- campaign --}}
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
@endpush

