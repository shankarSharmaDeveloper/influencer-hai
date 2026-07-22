@extends('admin.layouts.app')
<style>
    body {
        background: #f5f7fa;
    }


    .form-container {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }

    .form-header {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
        padding: 35px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 25px;
        background-repeat: no-repeat;
        background-size: cover;
        height: 300px
    }

    input[type=number].no-spinner::-webkit-outer-spin-button,
    input[type=number].no-spinner::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number].no-spinner {
        -moz-appearance: textfield;
    }

    .bg-gray {
        background: #D5DCE5;
        padding: 10px 0 25px 0;
    }

    .bg-light {
        background: #F0F0F0;
        padding: 10px 0 25px 0;
    }

    @media(min-width:768px) {
        .mobile {
            display: none
        }

    }

    @media(max-width:768px) {
        .desktop {
            display: none
        }
    }

    .select2-container .select2-search--inline .select2-search__field {
        height: 35px !important;
        display: inline-flex;
        align-items: center;
    }

    /* submit button disabled */
    #submitBtn:disabled {
        background-color: #6c757d !important;
        /* Bootstrap gray */
        border-color: #6c757d !important;
        cursor: not-allowed;
        opacity: 0.7;
    }
    .pulse-loader {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    animation: pulse 1.2s infinite ease-in-out;
    box-shadow: 0 0 20px rgba(13, 110, 253, 0.4);
}

@keyframes pulse {
    0% {
        transform: scale(0.8);
        opacity: 0.7;
    }
    50% {
        transform: scale(1.1);
        opacity: 1;
    }
    100% {
        transform: scale(0.8);
        opacity: 0.7;
    }
}
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@section('content')
@section('title', 'Add Influecner Entry')
@include('partials.breadcrumb' , ['title'=>'Add Influecner Entry'])
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="container md:py-5 py-0">
    <div class="form-container">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center p-2 mb-2">
        <h5 class="mb-0 text-dark">
            <i class="bi bi-pencil-square"></i> Basic Information
        </h5>
        <x-confirm-back-button message="Unsaved changes will be lost. Continue?">
            Go Back
        </x-confirm-back-button>
        </div>
        @if($type && $campaignId)
            <span class="text-info fs-6">*Storing the user to campaign as well*</span>
        @endif
        <form action="{{ route('influencer-entry.influencers.store') }}" method="POST" class="needs-validation" id="form" novalidate>
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}">
                    <div class="invalid-feedback">Please enter your name.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email ID *</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}">
                    <div class="d-none mt-2" id="email-error" style="color:#dc3545">
                        <span id="email-error-text"></span>
                        <a href="#" target="_blank" id="view-email-btn" class="btn btn-sm btn-primary ms-2">
                            View
                        </a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid email.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Secondary Email ID</label>
                    <input type="email" name="secondary_email" id="secondary_email" class="form-control @error('secondary_email') is-invalid @enderror"
                        value="{{ old('secondary_email') }}">
                    {{-- <div class="d-none mt-2" id="email-error" style="color:#dc3545">
                        <span id="email-error-text"></span>
                        <a href="#" target="_blank" id="view-email-btn" class="btn btn-sm btn-primary ms-2">
                            View
                        </a>
                    </div> --}}
                    <div class="invalid-feedback">Please enter a valid email.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Contact Mobile Number *</label>
                    <br>
                    <input type="hidden" name="old_contact_mobile" id="old_contact_mobile" value="{{ old('contact_mobile') }}">
                    <input type="tel" name="contact_mobile" id="contact_mobile"
                        class="form-control no-spinner @error('contact_mobile') is-invalid @enderror">
                        <input type="hidden" name="contact_country_code" id="contact_country_code"  value="{{ old('contact_country_code') }}">
                    <div class="d-none mt-2" id="mobile-error" style="color:#dc3545">
                        <span id="mobile-error-text"></span>
                        <a href="#" target="_blank" id="view-mobile-btn"
                            class="btn btn-sm btn-primary ms-2">
                            View
                        </a>
                    </div>
                    <div class="invalid-feedback">Please enter a 10-digit mobile number.</div>
                </div>
                <div class="col-md-6 radio-group">
                    <label class="form-label">Campaign You are Looking for?*</label>
                    <div class="col-md-12 d-flex align-items-center">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="interested_in" id="interested_paid"
                                value="Paid Only" {{ old('interested_in') == 'Paid Only' ? 'checked' : '' }} >
                            <label class="form-check-label" for="interested_paid">Paid Only</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="interested_in" id="interested_barter"
                                value="Barter" {{ old('interested_in') == 'Barter' ? 'checked' : '' }}>
                            <label class="form-check-label" for="interested_barter">Barter</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="interested_in" id="interested_both"
                                value="Both" {{ old('interested_in') == 'Both' ? 'checked' : '' }}>
                            <label class="form-check-label" for="interested_both">Both</label>
                        </div>
                    </div>
                    <input class="form-check-input" hidden type="radio" name="interested_in">
                    <div class="invalid-feedback">Please select an option.</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Whatsapp Number *</label>
                    <br>
                    <input type="hidden" name="old_whatsapp" id="old_whatsapp" value="{{ old('whatsapp') }}">
                    <input type="tel" name="whatsapp" id="whatsapp"
                        class="form-control no-spinner @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp') }}">
                <input type="hidden" name="whatsapp_country_code" id="whatsapp_country_code" value="{{ old('whatsapp_country_code') }}">
                    <div class="invalid-feedback">Please enter a 10-digit WhatsApp number.</div>
                </div>
            </div>
            <hr class="my-4">
            <h5 class="mb-3 fw-bold">Social Media Handles</h5>
            <div class="row g-3">
                <div class="col-md-6 bg-gray">
                    <label class="form-label">Instagram ID *</label>
                    <input type="text" name="instagram" id="instagram" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('instagram') is-invalid @enderror"
                        value="{{ old('instagram') }}" data-type="instagram">
                    <div class="d-none mt-2 text-danger social-error">
                        <span class="error-text"></span>
                        <a href="#" target="_blank" class="btn btn-sm btn-primary ms-2 view-btn">View</a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid Instagram ID.</div>
                </div>
                <div class="col-md-6 bg-gray">
                    <label class="form-label">Instagram Followers *</label>
                    <input type="number" name="insta_followers"
                        class="form-control no-spinner @error('insta_followers') is-invalid @enderror min=" 10000000000"
                        max="99999999999" oninput="this.value=this.value.slice(0,11)"
                        value="{{ old('insta_followers') }}">
                    <div class="invalid-feedback">Please enter Instagram followers.</div>
                </div>
                <div class="col-md-6 bg-light">
                    {{-- <label class="form-label">Facebook Page/Profile Link</label> --}}
                    <label class="form-label">Facebook ID</label>
                    <input type="text" name="facebook" id="facebook" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('facebook') is-invalid @enderror"
                        value="{{ old('facebook') }}" data-type="facebook">
                    <div class="d-none mt-2 text-danger social-error">
                        <span class="error-text"></span>
                        <a href="#" target="_blank" class="btn btn-sm btn-primary ms-2 view-btn">View</a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid Facebook ID.</div>
                </div>
                <div class="col-md-6 bg-light">
                    <label class="form-label">Facebook Followers</label>
                    <input type="number" name="fb_followers" class="form-control no-spinner min=" 10000000000"
                        max="99999999999" oninput="this.value=this.value.slice(0,11)"
                        value="{{ old('fb_followers') }}">
                </div>
                <div class="col-md-6 bg-light">
                    <label class="form-label">Youtube ID</label>
                    <input type="text" name="youtube" id="youtube" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('youtube') is-invalid @enderror"
                        value="{{ old('youtube') }}" data-type="youtube">
                    <div class="d-none mt-2 text-danger social-error">
                        <span class="error-text"></span>
                        <a href="#" target="_blank" class="btn btn-sm btn-primary ms-2 view-btn">View</a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid YouTube ID.</div>
                </div>
                <div class="col-md-6 bg-light">
                    <label class="form-label">Youtube Subscribers</label>
                    <input type="number" name="yt_subscribers" class="form-control no-spinner min=" 10000000000"
                        max="99999999999" oninput="this.value=this.value.slice(0,11)"
                        value="{{ old('yt_subscribers') }}">
                </div>
                <div class="col-md-6 bg-gray">
                    <label class="form-label">LinkedIn ID</label>
                    <input type="text" name="linkedin" id="linkedin" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('linkedin') is-invalid @enderror"
                        value="{{ old('linkedin') }}" data-type="linkedin">
                    <div class="d-none mt-2 text-danger social-error">
                        <span class="error-text"></span>
                        <a href="#" target="_blank" class="btn btn-sm btn-primary ms-2 view-btn">View</a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid LinkedIn ID.</div>
                </div>
                <div class="col-md-6 bg-gray">
                    <label class="form-label">Twitter ID</label>
                    <input type="texts" name="twitter" id="twitter" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('twitter') is-invalid @enderror"
                        value="{{ old('twitter') }}" data-type="twitter">
                    <div class="d-none mt-2 text-danger social-error">
                        <span class="error-text"></span>
                        <a href="#" target="_blank" class="btn btn-sm btn-primary ms-2 view-btn">View</a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid Twitter ID.</div>
                </div>
                <div class="col-md-6 bg-gray">
                    <label class="form-label">Twitter Followers</label>
                    <input type="number" name="tw_followers" class="form-control no-spinner min=" 10000000000"
                        max="99999999999" oninput="this.value=this.value.slice(0,11)"
                        value="{{ old('tw_followers') }}">
                </div>
                <div class="col-md-3 bg-light">
                    <label class="form-label">Other Social ID</label>
                    <input type="texts" name="other_social" class="form-control"
                        value="{{ old('other_social') }}">
                </div>
                <div class="col-md-3 bg-light">
                    <label class="form-label">Other Platform Followers</label>
                    <input type="number" name="other_followers" class="form-control no-spinner min=" 10000000000"
                        max="99999999999" oninput="this.value=this.value.slice(0,11)"
                        value="{{ old('other_followers') }}">
                </div>
            </div>
            <hr class="my-4">
            <h5 class="fw-bold">Personal & Niche Details</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Niche/Category *</label>
                    <select class="form-select js-niche-multiple" name="niche[]" multiple>
                        @foreach ($niches as $niche)
                        <option value="{{ $niche }}"
                            {{ in_array($niche, old('niche', [])) ? 'selected' : '' }}>{{ $niche }}
                        </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please select at least one niche.</div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date of Birth</label>
                    <input type="text" id="dob" name="age"
                        class="form-control @error('age') is-invalid @enderror" placeholder="dd-mm-yyyy"
                        value="{{ old('age') }}">
                    <div class="invalid-feedback">Please enter your Date of Birth.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Gender *</label>
                    <select class="form-select" name="gender">
                        <option value="">Select</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    <div class="invalid-feedback">Please select your gender.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Country (If outside India)</label>
                    <select name="country" id="country" class="form-select">
                        @foreach (config('country_list.countries') as $country)
                        <option value="{{ $country }}"
                            {{ old('country', 'India') == $country ? 'selected' : '' }}>{{ $country }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">State *</label>
                    <select name="state" id="state" class="form-select @error('state') is-invalid @enderror">
                        <option value="">Select State</option>
                        @foreach (config('states_list.india_states') as $state)
                        <option value="{{ $state }}" {{ old('state') == $state ? 'selected' : '' }}>
                            {{ $state }}
                        </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please enter your state.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">City *</label>
                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                        value="{{ old('city') }}">
                    <div class="invalid-feedback">Please enter your city.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Language *</label>
                    @php $oldLanguages = old('language', []) @endphp
                    <select class="form-select js-language-multiple" name="language[]" multiple >
                        @foreach (collect($languages)->unique()->sort() as $language)
                        <option value="{{ $language }}" {{ in_array($language, $oldLanguages) ? 'selected' : '' }}>
                            {{ $language }}
                        </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please enter your language.</div>
                </div>
            </div>
            <hr class="my-4">
            <h5 class="fw-bold">Commercials (Lower Rates = More Collaboration)</h5>
            <div class="col-md-6 mb-3">
                <select name="currency" id="currency" class="form-select">
                    <option value="INR" {{ old('currency') == 'INR' ? 'selected' : '' }}>INR</option>
                    <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD</option>
                </select>
            </div>
            <div class="row g-3">
                <!-- @php $fields = ['reel_commercial','integrated_commercial','dedicated_commercial','story_commercial','static_commercial','linkedin_commercial','facebook_commercial','twitter_commercial'] @endphp
                @foreach ($fields as $field)
                    <div class="col-md-6">
                        <label class="form-label">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                        <input type="number" name="{{ $field }}" class="form-control no-spinner min="10000000000"
                        max="99999999999" oninput="this.value=this.value.slice(0,11)"
                            min="0" value="{{ old($field) ?? 0 }}"
                            oninput="this.value=this.value<0?0:this.value;">
                    </div>
                @endforeach -->
                @php
                $fields = [
                'reel_commercial' => 'Reel Commercial (Instagram)',
                'integrated_commercial' => 'Integrated Commercial (Youtube)',
                'dedicated_commercial' => 'Dedicated Commercial. (Youtube)',
                'story_commercial' => 'Story Commercial. (Instagram)',
                'static_commercial' => 'Static Commercial. (Instagram)',
                'linkedin_commercial' => 'Linkedin Commercial',
                'facebook_commercial' => 'Facebook Commercial',
                'twitter_commercial' => 'Twitter Commercial',
                ];
                @endphp
                @foreach ($fields as $key => $label)
                <div class="col-md-6">
                    <label class="form-label">{{ $label }}</label>
                    <input
                        type="number"
                        name="{{ $key }}"
                        class="form-control no-spinner"
                        min="0"
                        max="99999999999"
                        value="{{ old($key, 0) }}"
                        oninput="this.value=this.value.slice(0,11); if(this.value<0)this.value=0;">
                </div>
                @endforeach
            </div>
            <hr class="my-4">
            <h5 class="fw-bold">Extra Information</h5>
            <div class="mb-3">
                <label class="form-label">Anything you want to tell us</label>
                <textarea class="form-control" name="message" rows="3">{{ old('message') }}</textarea>
            </div>
            <div class="col-md-12 radio-group">
                <label class="form-label">Are You UGC Creator? *</label>
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="ugc_creator" id="ugcYes" value="Yes"
                                {{ old('ugc_creator') == 'Yes' ? 'checked' : '' }} >
                            <label class="form-check-label" for="ugcYes">Yes</label>
                        </div>
                        <div class="form-check me-3">
                            <input class="form-check-input" type="radio" name="ugc_creator" id="ugcNo" value="No"
                                {{ old('ugc_creator') == 'No' ? 'checked' : '' }}>
                            <label class="form-check-label" for="ugcNo">No</label>
                        </div>
                    </div>
                    <!-- UGC EXTRA FIELDS -->
                <div id="ugc_extra_box" class="d-none">
                    <!-- UGC Duration Label -->
                    <div class="row mb-1">
                        <div class="col-12">
                            <label class="form-label">
                                UGC Digital Ads Rights Duration and Commercial  <span class="text-danger">*</span>
                            </label>
                        </div>
                    </div>
                    <!-- UGC Duration + Amount Row -->
                    <div id="ugc_duration_wrapper">
                        <div class="row g-2 ugc-row mb-3">
                            <div class="col-md-5">
                                <select name="ugc_duration[]" class="form-select">
                                    <option value="">Select Duration</option>
                                    <option value="1 Month">1 Month</option>
                                    <option value="3 Months">3 Months</option>
                                    <option value="6 Months">6 Months</option>
                                    <option value="12 Months">12 Months</option>
                                    <option value="Lifetime">Lifetime</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <input type="text"
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    name="ugc_amount[]"
                                    class="form-control ugc_amount"
                                    min="0"
                                    max="10000000"
                                    placeholder="Amount (₹)"
                                    min="0"
                                    required>
                            </div>
                            <div class="col-md-2 d-flex align-items-center">
                                <button type="button" class="btn btn-success add-ugc-row">+</button>
                            </div>
                        </div>
                        <div id="ugc_error_wrapper">
                            <input type="radio" name="digitalads" class="d-none">
                            <div class="invalid-feedback" id="digitalads_error">
                                You can add up to 5 additional UGC contracts only.
                            </div>
                        </div>
                    </div>
                    <!-- Do You Shoot -->
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Do you shoot *</label>
                            <select name="ugc_shoot_type" class="form-select">
                                <option value="">Select</option>
                                <option value="With Face">With Face</option>
                                <option value="Without Face">Without Face</option>
                                <option value="Both">Both</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Can you shoot with *</label>
                            <select name="shoot_type" class="form-select">
                                <option value="">Select</option>
                                <option value="Single Person">Single Person</option>
                                <option value="Double Person">Double Person</option>
                                <option value="Multiple Person">Multiple Person</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <input class="form-check-input" hidden type="radio" name="ugc_creator">
            <div class="invalid-feedback">Please select an option.</div>
            <label class="form-label">Are you Interested for Video Editing Job As A Freelancer too? *</label>
            <div class="d-flex align-items-center mb-3">
                <div class="form-check me-3">
                    <input class="form-check-input" type="radio" name="video_editing" id="videoYes"
                        value="Yes" {{ old('video_editing') == 'Yes' ? 'checked' : '' }}>
                    <label class="form-check-label" for="videoYes">Yes</label>
                </div>
                <div class="form-check me-3">
                    <input class="form-check-input" type="radio" name="video_editing" id="videoNo"
                        value="No" {{ old('video_editing') == 'No' ? 'checked' : '' }}>
                    <label class="form-check-label" for="videoNo">No</label>
                </div>
            </div>
            <input class="form-check-input" hidden type="radio" name="video_editing">
            <div class="invalid-feedback">Please select an option.</div>
            <div class="col-md-6">
                <label class="form-label">Do you have a pet? *</label>
                <div class="d-flex align-items-center mb-2">
                    <div class="form-check me-3">
                        <input class="form-check-input" type="radio" name="has_pet" id="petYes"
                            value="Yes" {{ old('has_pet') == 'Yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="petYes">Yes</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="has_pet" id="petNo"
                            value="No" {{ old('has_pet') == 'No' ? 'checked' : '' }}>
                        <label class="form-check-label" for="petNo">No</label>
                    </div>
                </div>
                <div class="row">
                    <div id="pet_type_box" class="col-md-12 mt-2 d-none">
                        <label class="form-label">Type of Pet *</label><br>
                        <select name="pet_type[]" class="form-select js-pet-multiple" multiple>
                            <option value="Dog" {{ in_array('Dog', old('pet_type', [])) ? 'selected' : '' }}>Dog</option>
                            <option value="Cat" {{ in_array('Cat', old('pet_type', [])) ? 'selected' : '' }}>Cat</option>
                            <option value="Bird" {{ in_array('Bird', old('pet_type', [])) ? 'selected' : '' }}>Bird</option>
                            <option value="Small Animals" {{ in_array('Small Animals', old('pet_type', [])) ? 'selected' : '' }}>Small Animals</option>
                            <option value="Other" {{ in_array('Other', old('pet_type', [])) ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                </div>
                <input class="form-check-input" hidden type="radio" name="has_pet">
                <div class="invalid-feedback">Please select an option.</div>
            </div>
            <div class="row mb-3">
                <div id="tools_box" class="col-md-12 mt-2">
                    <label class="form-label">Tools Do You Have *</label>
                    <select name="tools[]" class="form-select js-tools-multiple" multiple>
                        @foreach (config('tools.ugc_tools') as $tool)
                            <option value="{{ $tool }}"
                                {{ in_array($tool, old('tools', $influencer->tools ?? [])) ? 'selected' : '' }}>
                                {{ $tool }}
                            </option>
                        @endforeach
                    </select>
                    {{-- <input class="form-check-input" hidden type="radio" name="ugc_creator"> --}}
                    <div class="invalid-feedback">Please select an option.</div>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">
                    What Handles your Business/Collab Conversations?*
                </label>
                <div class="col-md-12 d-flex flex-column flex-md-row align-items-start align-items-md-center">
                    <div class="form-check me-md-3 mb-2 mb-md-0">
                        <input class="form-check-input" type="radio" name="managed_by" id="Self_Managed"
                            value="Self_Managed" {{ old('managed_by') == 'Self_Managed' ? 'checked' : '' }}>
                        <label class="form-check-label" for="Self_Managed">Self Managed</label>
                    </div>
                    <div class="form-check me-md-3 mb-2 mb-md-0">
                        <input class="form-check-input" type="radio" name="managed_by" id="Personal_Manager"
                            value="Personal_Manager" {{ old('managed_by') == 'Personal_Manager' ? 'checked' : '' }}>
                        <label class="form-check-label" for="Personal_Manager">Personal Manager</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="managed_by" id="Talent_Agency"
                            value="Talent_Agency" {{ old('managed_by') == 'Talent_Agency' ? 'checked' : '' }}>
                        <label class="form-check-label" for="Talent_Agency">Managed By Talent Agency</label>
                    </div>
                </div>
                <input class="form-check-input" hidden type="radio" name="managed_by">
                <div class="invalid-feedback">Please select an option.</div>
                {{-- Personal Manager Fields --}}
                <div id="personal_manager_fields" class="row mt-3 d-none">
                    <div class="col-md-6">
                        <label class="form-label">Manager Name</label>
                        <input type="text" name="manager_name" class="form-control"
                            value="{{ old('manager_name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Manager Mobile</label>
                        <input
                            type="text"
                            name="manager_mobile"
                            class="form-control no-spinner @error('manager_mobile') is-invalid @enderror"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="10"
                            value="{{ old('manager_mobile') }}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" />
                    </div>
                    {{-- Talent Agency Fields --}}
                    <div id="agency_fields" class="col-md-6 mt-3 d-none">
                        <label class="form-label">Agency Website</label>
                        <input type="text" name="manager_website" class="form-control"
                            value="{{ old('manager_website') }}">
                    </div>
                </div>
            </div>
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="campaignId" value="{{ $campaignId }}">
            <div class="text-center mt-4">
                <button class="btn btn-primary btn-lg px-5" type="submit" name="submitBtn" id="submitBtn">Submit Form</button>
            </div>
        </form>
    </div>
</div>
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div id="loader" class="position-fixed top-0 start-0 w-100 vh-100 d-none justify-content-center align-items-center text-center" style="z-index: 999999; -webkit-backdrop-filter: blur(2px); backdrop-filter: blur(2px); display: flex">
    <span class="spinner-border text-primary" role="status"></span>
</div>
<script src="{{ asset('js/confirm-back.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const selfRadio = document.getElementById('Self_Managed');
        const personalRadio = document.getElementById('Personal_Manager');
        const agencyRadio = document.getElementById('Talent_Agency');

        const personalFields = document.getElementById('personal_manager_fields'); // name + mobile
        const agencyFields = document.getElementById('agency_fields'); // website only

        // Labels
        const nameLabel = personalFields.querySelector('label[for="manager_name"], label');
        const mobileLabel = personalFields.querySelectorAll('label')[1];

        function toggleFields() {
            if (personalRadio.checked) {
                // Show Name + Mobile
                personalFields.classList.remove('d-none');
                // Hide Website
                agencyFields.classList.add('d-none');

                // Set labels for Personal Manager
                nameLabel.innerText = 'Manager Name';
                mobileLabel.innerText = 'Manager Mobile';
            } else if (agencyRadio.checked) {
                // Show Name + Mobile
                personalFields.classList.remove('d-none');
                // Show Website
                agencyFields.classList.remove('d-none');

                // Set labels for Talent Agency
                nameLabel.innerText = 'Agency Name';
                mobileLabel.innerText = 'Agency Mobile';
            } else {
                // Self Managed → Hide All
                personalFields.classList.add('d-none');
                agencyFields.classList.add('d-none');
            }
        }

        // Run on page load (for old() values after validation)
        toggleFields();

        selfRadio.addEventListener('change', toggleFields);
        personalRadio.addEventListener('change', toggleFields);
        agencyRadio.addEventListener('change', toggleFields);
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ugcYes = document.getElementById('ugcYes');
    const ugcNo = document.getElementById('ugcNo');
    const ugcBox = document.getElementById('ugc_extra_box');
    const wrapper = document.getElementById('ugc_duration_wrapper');
    const maxRows = 4; // max additional rows

    // Old values from Laravel
    const oldUgcCreator = @json(old('ugc_creator'));
    const oldUgcShootType = @json(old('ugc_shoot_type'));
    const oldShootType = @json(old('shoot_type'));
    const oldUgcDurations = @json(old('ugc_duration', []));
    const oldUgcAmounts = @json(old('ugc_amount', []));

    const shootSelect = document.querySelector('[name="ugc_shoot_type"]');
    const typeSelect = document.querySelector('[name="shoot_type"]');

    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('ugc-amount')) {
            const min = 0;
            const max = 10000000;
            let value = parseInt(e.target.value) || 0;

            if (value < min) value = min;
            if (value > max) value = max;

            e.target.value = value;
        }
    });
    function toggleUGC() {
        if (ugcYes.checked || oldUgcCreator === 'Yes') {
            ugcBox.classList.remove('d-none');

            // Set required for validation
            shootSelect.setAttribute('required', 'required');
            typeSelect.setAttribute('required', 'required');

            // Clear wrapper
            wrapper.innerHTML = '';

            // Restore old rows if available
            if (oldUgcDurations.length) {
                oldUgcDurations.forEach((duration, index) => {
                    const amount = oldUgcAmounts[index] ?? '';
                    const row = `
                        <div class="row g-2 ugc-row mb-2">
                            <div class="col-md-5">
                                <select name="ugc_duration[]" class="form-select" required>
                                    <option value="">Select Duration</option>
                                    <option value="1 Month" ${duration=='1 Month'?'selected':''}>1 Month</option>
                                    <option value="3 Months" ${duration=='3 Months'?'selected':''}>3 Months</option>
                                    <option value="6 Months" ${duration=='6 Months'?'selected':''}>6 Months</option>
                                    <option value="12 Months" ${duration=='12 Months'?'selected':''}>12 Months</option>
                                    <option value="Lifetime" ${duration=='Lifetime'?'selected':''}>Lifetime</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <input type="number" name="ugc_amount[]" class="form-control" placeholder="Amount (₹)" min="0" value="${amount}" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-center">
                                <button type="button" class="btn ${index === 0 ? 'btn-success add-ugc-row' : 'btn-danger remove-ugc-row'}">
                                    ${index === 0 ? '+' : '-'}
                                </button>
                            </div>
                        </div>`;
                    wrapper.insertAdjacentHTML('beforeend', row);
                });
            } else {
                // No old rows → keep 1 empty row
                wrapper.innerHTML = `
                    <div class="row g-2 ugc-row mb-2">
                        <div class="col-md-5">
                            <select name="ugc_duration[]" class="form-select" required>
                                <option value="">Select Duration</option>
                                <option value="1 Month">1 Month</option>
                                <option value="3 Months">3 Months</option>
                                <option value="6 Months">6 Months</option>
                                <option value="12 Months">12 Months</option>
                                <option value="Lifetime">Lifetime</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="number" name="ugc_amount[]" class="form-control" placeholder="Amount (₹)" min="0" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            <button type="button" class="btn btn-success add-ugc-row">+</button>
                        </div>
                    </div>`;
            }

            // Restore shoot type selects
            shootSelect.value = oldUgcShootType || '';
            typeSelect.value = oldShootType || '';

        } else {
            ugcBox.classList.add('d-none');

            // Remove required when hidden
            shootSelect.removeAttribute('required');
            typeSelect.removeAttribute('required');

            wrapper.innerHTML = '';
            shootSelect.value = '';
            typeSelect.value = '';
        }
    }

    ugcYes.addEventListener('change', toggleUGC);
    ugcNo.addEventListener('change', toggleUGC);
    toggleUGC();

    // Add/remove dynamic rows
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-ugc-row')) {
            const currentRows = wrapper.querySelectorAll('.ugc-row').length;
            if (currentRows < maxRows + 1) { // +1 because first row already exists
                const row = `
                    <div class="row g-2 ugc-row mb-2">
                        <div class="col-md-5">
                            <select name="ugc_duration[]" class="form-select" required>
                                <option value="">Select Duration</option>
                                <option value="1 Month">1 Month</option>
                                <option value="3 Months">3 Months</option>
                                <option value="6 Months">6 Months</option>
                                <option value="12 Months">12 Months</option>
                                <option value="Lifetime">Lifetime</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="number" name="ugc_amount[]" class="form-control" placeholder="Amount (₹)" min="0" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            <button type="button" class="btn btn-danger remove-ugc-row">-</button>
                        </div>
                    </div>`;
                wrapper.insertAdjacentHTML('beforeend', row);
            } else {
                // alert('You can add up to 5 additional UGC contracts only.');
            }
        }

        if (e.target.classList.contains('remove-ugc-row')) {
            const rows = wrapper.querySelectorAll('.ugc-row');
            if (rows.length > 1) {
                e.target.closest('.ugc-row').remove();
            } else {
                rows[0].querySelectorAll('input, select').forEach(input => input.value = '');
            }
        }
    });
});

</script>
<script>
function ugcLimit(el) {
    let value = el.value.replace(/\D/g, '');

    if (value === '') {
        el.value = '';
        return;
    }

    value = parseInt(value, 10);

    if (value > 10000000) value = 10000000;

    el.value = value;
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const petYes = document.getElementById('petYes');
    const petNo = document.getElementById('petNo');
    const petBox = document.getElementById('pet_type_box');

    // Old pets from Laravel
    const oldPets = @json(old('pet_type', []));

    function togglePet() {
        if (petYes.checked || oldPets.length) {
            petBox.classList.remove('d-none');
        } else {
            petBox.classList.add('d-none');
            $('.js-pet-multiple').val(null).trigger('change');
        }
    }

    petYes.addEventListener('change', togglePet);
    petNo.addEventListener('change', togglePet);
    togglePet();

    $('.js-pet-multiple').select2({
        placeholder: "Select Pet Type",
        allowClear: true
    });

    // Restore old pet values
    if (oldPets.length) {
        $('.js-pet-multiple').val(oldPets).trigger('change');
    }

});
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const countrySelect = document.getElementById('country');
        const stateSelect = document.getElementById('state');
        const indiaStatesHTML = stateSelect.innerHTML;

        function handleCountryChange() {
            if (countrySelect.value === 'India') {
                stateSelect.innerHTML = indiaStatesHTML;
                stateSelect.disabled = false;
            } else {
                stateSelect.innerHTML = '<option value="">N/A</option>';
                stateSelect.disabled = true;
            }
        }
        handleCountryChange();
        countrySelect.addEventListener('change', handleCountryChange);
    });

    (function() {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();

    $(document).ready(function() {
        $('.js-niche-multiple').select2({
            placeholder: "Select Niche / Categories",
            allowClear: true
        });
        $('.js-language-multiple').select2({
            placeholder: "Select Language",
            allowClear: true
        });
        $('.js-pet-multiple').select2({
            placeholder: "Select Pet Type",
            allowClear: true,
            width: '100%'
        });
        $('.js-tools-multiple').select2({
            placeholder: "Select Tools   Type",
            allowClear: true,
            width: '100%'
        });
    });

    flatpickr("#dob", {
        dateFormat: "d/m/Y",
        allowInput: true,
        // maxDate: "-10y",
        // maxDate: dateTenYearsAgo,
        // yearRange:"c-100:-10",
        maxDate: new Date().fp_incr(-365 * 10),
    });

    // $("#dob").datepicker({
    //     dateFormat: "mm-dd-yy",
    //     changeMonth: true,
    //     changeYear: true,
    //     maxDate: -10, // Sets the calculated date as the maximum
    //     yearRange: "c-100:-10" // Optional: Adjusts the year dropdown range
    // })
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    function initIntl(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return null;

        const iti = window.intlTelInput(input, {
            initialCountry: "in",
            separateDialCode: true,
            autoPlaceholder: "off",
            preferredCountries: ["in", "us", "gb"],
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js"
        });

        if(inputId =="contact_mobile"){
            // ✅ Set old country code
            var oldCountryCode = document.getElementById('contact_country_code')?.value;
            oldCountryCode = (oldCountryCode>0?oldCountryCode:91);
            // var oldValue = document.getElementById('contact_mobile')?.value;
            // document.getElementById('contact_mobile').value = oldValue;
        }else{
            // ✅ Set old country code
            var oldCountryCode = document.getElementById('whatsapp_country_code')?.value;
            oldCountryCode = (oldCountryCode>0?oldCountryCode:91);
        }
        if (oldCountryCode) {
            iti.setNumber('+' + oldCountryCode);
        }
        return iti;

    }

    const mobileITI   = initIntl("contact_mobile");
    const whatsappITI = initIntl("whatsapp");
    // ✅ Set old country code
    var oldValue = document.getElementById('old_contact_mobile')?.value;
    document.getElementById('contact_mobile').value = oldValue;
    // ✅ Set old country code
    var oldValue = document.getElementById('old_whatsapp')?.value;
    document.getElementById('whatsapp').value = oldValue;

    document.getElementById("form").addEventListener("submit", function () {

        if (mobileITI) {
            const data = mobileITI.getSelectedCountryData();
            document.getElementById("contact_country_code").value = data?.dialCode || 'in';
        }

        if (whatsappITI) {
            const data = whatsappITI.getSelectedCountryData();
            document.getElementById("whatsapp_country_code").value = data?.dialCode || null;
        }
    });
});
</script>


<!-- email exists check -->
<script>
    let emailExists = false;
    let mobileExists = false;
    let emailTimer = null;
    let mobileTimer = null;

    let socialTimer = null;
    let socialExists = {};

    $('#email').on('focusout', function() {
        clearTimeout(emailTimer);

        // ❌ disable submit
        $('#submitBtn').prop('disabled', true);

        let email = $(this).val();

        emailTimer = setTimeout(function() {

            if (email.length === 0) {
                emailExists = false;
                resetEmailError();
                toggleSubmit();
                return;
            }
            $.ajax({
                url: "{{ route('influencer-entry.check.email.exists') }}",
                type: "POST",
                data: {
                    email: email,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function () {
                     $('#loader').removeClass('d-none');
                },
                success: function(response) {
                    $('#loader').addClass('d-none');
                    if (response.exists === 1) {
                        emailExists = true;
                        $('#email-error-text').text(response.message);
                        $('#view-email-btn').attr('href', response.view_url);
                        $('#email-error').removeClass('d-none');
                    } else {
                        emailExists = false;
                        resetEmailError();
                    }
                    toggleSubmit();
                }
            });

        }, 1000); // 1 seconds delay
    });

    // mobile number exists check
    $('#contact_mobile').on('focusout', function() {
        clearTimeout(mobileTimer);

        // ❌ disable submit
        $('#submitBtn').prop('disabled', true);

        let mobile = $(this).val();

        mobileTimer = setTimeout(function() {

            if (mobile.length !== 10) {
                mobileExists = false;
                resetMobileError();
                toggleSubmit();
                return;
            }

            $.ajax({
                url: "{{ route('influencer-entry.check.mobile.exists') }}",
                type: "POST",
                data: {
                    contact_mobile: mobile,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function () {
                     $('#loader').removeClass('d-none');
                },
                success: function(response) {
                    $('#loader').addClass('d-none');
                    if (response.exists === 1) {
                        mobileExists = true;
                        $('#mobile-error-text').text(response.message);
                        $('#view-mobile-btn').attr('href', response.view_url);
                        $('#mobile-error').removeClass('d-none');
                    } else {
                        mobileExists = false;
                        resetMobileError();
                    }

                    toggleSubmit();
                }
            });

        }, 1000);
    });


    //check social exists
    $('.social-input').on('focusout', function() {

        let input = $(this);
        let type = input.data('type');
        let value = input.val();
        let errorBox = input.next('.social-error');
        let errorText = errorBox.find('.error-text');
        let viewBtn = errorBox.find('.view-btn');

        clearTimeout(socialTimer);

        // disable submit immediately while typing
        $('#submitBtn').prop('disabled', true);

        socialTimer = setTimeout(function() {

            if (value.length === 0) {
                // Reset if empty
                input.data('exists', false);
                socialExists[type] = false;
                errorBox.addClass('d-none');
                toggleSubmit();
                return;
            }

            $.ajax({
                url: "{{ route('influencer-entry.check.social.exists') }}",
                type: "POST",
                data: {
                    type: type,
                    value: value,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function () {
                     $('#loader').removeClass('d-none');
                },
                success: function(res) {
                    $('#loader').addClass('d-none');
                    if (res.exists === 1) {
                        errorText.text(res.message);
                        if (res.view_url) viewBtn.attr('href', res.view_url);
                        errorBox.removeClass('d-none');
                        socialExists[type] = true;
                    } else {

                        errorBox.addClass('d-none');
                        socialExists[type] = false;
                    }
                    toggleSubmit();
                }
            });

        }, 700); // 0.7 sec debounce
    });


    // function toggleSubmit() {
    //     if (emailExists || mobileExists) {
    //         $('#submitBtn').prop('disabled', true);
    //     } else {
    //         $('#submitBtn').prop('disabled', false);
    //     }
    // }

    function toggleSubmit() {



    let disable = emailExists || mobileExists || Object.values(socialExists).includes(true);
    $('#submitBtn').prop('disabled', disable);
}

    function resetEmailError() {
        $('#email-error').addClass('d-none');
    }

    function resetMobileError() {
        $('#mobile-error').addClass('d-none');
    }
</script>
@endsection
