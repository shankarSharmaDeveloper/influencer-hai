@extends('admin.layouts.app')
<style>
    .select2-container .select2-search--inline .select2-search__field{
        height: 35px !important;
        display: inline-flex;
        align-items: center;
    }
    </style>
@section('title', 'edit')
@section('content')
@include('partials.breadcrumb',['title'=>'Edit'])
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
   <div class="container-lg mt-4">
    <form method="POST" id="form" action="{{ route('influencer-entry.influencers.update', $influencer->id) }}">
        @csrf
        @method('PUT')

        <div class="card shadow">
            <!-- Header -->
            <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-pencil-square"></i> Edit Influencer
                </h5>

                <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back
            </a>
            </div>

            <div class="card-body">
                <div class="row">

                    <!-- BASIC DETAILS -->
                    <div class="col-12">
                        <h6 class="text-primary">Basic Details</h6>
                        <hr>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Email ID *</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email',$influencer->email) }}" required>

                    <div class="d-none mt-2" id="email-error" style="color:#dc3545">
                        <span id="email-error-text"></span>
                        <a href="#" target="_blank" id="view-email-btn" class="btn btn-sm btn-primary ms-2">
                            View
                        </a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid email.</div>
                </div>
                    @foreach ([
                        'name' => 'Name',
                        'secondary_email' => 'Secondary Email'
                    ] as $field => $label)
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="text"
                                name="{{ $field }}"
                                value="{{ old($field, $influencer->$field) }}"
                                class="form-control">
                        </div>
                    @endforeach


                    <div class="col-md-6">
                    <label class="form-label">Contact Mobile Number *</label>
                    <br>
                    <input type="tel" name="contact_mobile" id="contact_mobile"
                        class="form-control no-spinner @error('contact_mobile') is-invalid @enderror"
                        value="{{ old('contact_mobile', $influencer->contact_mobile) }}">
                        <input type="hidden"
                            id="contact_country_code"
                            name="contact_country_code"
                            value="{{ old('contact_country_code', $influencer->contact_country_code) }}">
                    <div class="d-none mt-2" id="mobile-error" style="color:#dc3545">
                        <span id="mobile-error-text"></span>
                        <a href="#" target="_blank" id="view-mobile-btn"
                            class="btn btn-sm btn-primary ms-2">
                            View
                        </a>
                    </div>
                    <div class="invalid-feedback">Please enter a 10-digit mobile number.</div>
                </div>

                    {{-- WhatsApp --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">WhatsApp Number</label>
                        <br>
                        <input type="tel"
                            name="whatsapp"
                            id="whatsapp"
                            value="{{ old('whatsapp', $influencer->whatsapp) }}"
                            class="form-control @error('whatsapp') is-invalid @enderror"">

                        <input type="hidden"
                            id="whatsapp_country_code"
                            name="whatsapp_country_code"
                            value="{{ old('whatsapp_country_code', $influencer->whatsapp_country_code) }}">
                    </div>


                    <!-- PERSONAL DETAILS -->
                    <div class="col-12 mt-3">
                        <h6 class="text-primary">Personal Details</h6>
                        <hr>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label d-block fw-semibold">
                            Interested In
                        </label>

                        @php
                            $interested = old('interested_in', $influencer->interested_in);
                        @endphp

                        <div class="d-flex align-items-center">
                            <div class="form-check me-3">
                                <input class="form-check-input"
                                    type="radio"
                                    name="interested_in"
                                    id="interested_paid"
                                    value="Paid Only"
                                    {{ $interested === 'Paid Only' ? 'checked' : '' }}>
                                <label class="form-check-label" for="interested_paid">
                                    Paid Only
                                </label>
                            </div>

                            <div class="form-check me-3">
                                <input class="form-check-input"
                                    type="radio"
                                    name="interested_in"
                                    id="interested_barter"
                                    value="Barter"
                                    {{ $interested === 'Barter' ? 'checked' : '' }}>
                                <label class="form-check-label" for="interested_barter">
                                    Barter
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                    type="radio"
                                    name="interested_in"
                                    id="interested_both"
                                    value="Both"
                                    {{ $interested === 'Both' ? 'checked' : '' }}>
                                <label class="form-check-label" for="interested_both">
                                    Both
                                </label>
                            </div>
                        </div>
                    </div>

                    @foreach ([
                        'niche' => 'Niche / Category',
                        'age' => 'Age',
                        'gender' => 'Gender',
                        'city' => 'City',
                        'state' => 'State',
                        'country' => 'Country',
                        'language' => 'Language'
                    ] as $field => $label)
                        <div class="col-md-4 mb-3">
                        <label class="form-label">{{ $label }}</label>
                            @if($field == 'state')
                            @php
                                $options = config('states_list.india_states');
                                $selected = [$influencer->state];
                            @endphp
                            <select name="state" class="form-select js-state-multiple">
                                <option value="">Select State</option>
                                @foreach($options as $option)
                                    <option value="{{ $option }}" @if(in_array($option, $selected)) selected @endif>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                             @elseif($field == 'gender')
                            @php
                                $options = ['male' , 'female'];
                                $selected = [$influencer->gender];
                            @endphp
                            <select name="gender" class="form-select js-gender-multiple">
                                <option value="">Select Gender</option>
                                @foreach($options as $option)
                                    <option value="{{ $option }}" @if(in_array($option, $selected)) selected @endif>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                            @elseif($field == 'age')
                            {{-- <label class="form-label">Date of Birth</label> --}}
                            <input
                                type="text"
                                id="dob"
                                name="age"
                                class="form-control"
                                value="{{ old('age', $influencer->age) }}"
                                placeholder="Select Date of Birth"
                                autocomplete="off">
                        @elseif($field == 'niche')
                            @php
                                $options = getAllCategories();
                                $selected = old('niche', explode('||', $influencer->niche ?? ''));
                            @endphp
                            <select name="niche[]" class="form-select js-niche-multiple" multiple>
                                @foreach($options as $option)
                                    <option value="{{ $option }}" @if(in_array($option, $selected)) selected @endif>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        @elseif($field == 'language')
                            @php
                                $options = array_unique(config('languages.list'));
                                $selected = old('language', explode(', ', $influencer->language ?? ''));
                            @endphp
                            <select name="language[]" class="form-select js-niche-multiple" multiple>
                                @foreach($options as $option)
                                    <option value="{{ $option }}" @if(in_array($option, $selected)) selected @endif>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="text"
                                name="{{ $field }}"
                                value="{{ old($field, $influencer->$field) }}"
                                class="form-control">
                        @endif
                    </div>
                    @endforeach

                    <!-- SOCIAL LINKS -->
                    <div class="col-12 mt-3">
                        <h6 class="text-primary">Social Links</h6>
                        <hr>
                    </div>

                    {{-- @foreach ([
                        'instagram' => 'Instagram',
                        'insta_followers'=>'Instagram Followers',
                        'youtube' => 'YouTube',
                        'yt_subscribers' => 'Youtube Subscribers',
                        'facebook' => 'Facebook',
                        'fb_followers' => 'Facebook Followers',
                        'twitter' => 'Twitter / X',
                        'tw_followers' => 'Twitter Followers',
                        'linkedin' => 'LinkedIn',
                        'other_social' => 'Other Social Link',
                        'other_followers' => 'Other Social Followers',
                    ] as $field => $label)
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="text"
                                   name="{{ $field }}"
                                   value="{{ old($field, $influencer->$field ) }}"
                                   class="form-control">
                        </div>
                    @endforeach --}}
                    <div class="row g-3">
                <div class="col-md-6 bg-gray">
                    <label class="form-label">Instagram ID *</label>
                    <input type="text" name="instagram" id="instagram" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('instagram') is-invalid @enderror"
                        value="{{ old('instagram',$influencer->instagram) }}" data-type="instagram">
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
                        value="{{ old('insta_followers',$influencer->insta_followers) }}">
                    <div class="invalid-feedback">Please enter Instagram followers.</div>
                </div>

                <div class="col-md-6 bg-light">
                    {{-- <label class="form-label">Facebook Page/Profile Link</label> --}}
                    <label class="form-label">Facebook ID</label>
                    <input type="text" name="facebook" id="facebook" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('facebook') is-invalid @enderror"
                        value="{{ old('facebook',$influencer->facebook) }}" data-type="facebook">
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
                        value="{{ old('fb_followers',$influencer->fb_followers) }}">
                </div>

                <div class="col-md-6 bg-light">
                    <label class="form-label">Youtube ID</label>
                    <input type="text" name="youtube" id="youtube" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('youtube') is-invalid @enderror"
                        value="{{ old('youtube',$influencer->youtube) }}" data-type="youtube">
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
                        value="{{ old('yt_subscribers',$influencer->yt_subscribers) }}">
                </div>

                <div class="col-md-6 bg-gray">
                    <label class="form-label">LinkedIn ID</label>
                    <input type="text" name="linkedin" id="linkedin" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('linkedin') is-invalid @enderror"
                        value="{{ old('linkedin',$influencer->linkedin) }}" data-type="linkedin">
                    <div class="d-none mt-2 text-danger social-error">
                        <span class="error-text"></span>
                        <a href="#" target="_blank" class="btn btn-sm btn-primary ms-2 view-btn">View</a>
                    </div>
                    <div class="invalid-feedback">Please enter a valid LinkedIn ID.</div>
                </div>

                <div class="col-md-6 bg-gray">
                    <label class="form-label">Twitter ID</label>
                    <input type="texts" name="twitter" id="twitter" pattern="^(?!https?:\/\/\S*$)(?!.*\s)(?!.*[\/\\]).+$" class="social-input form-control @error('twitter') is-invalid @enderror"
                        value="{{ old('twitter',$influencer->twitter) }}" data-type="twitter">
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
                        value="{{ old('tw_followers',$influencer->tw_followers) }}">
                </div>

                <div class="col-md-3 bg-light">
                    <label class="form-label">Other Social ID</label>
                    <input type="texts" name="other_social" class="form-control"
                        value="{{ old('other_social',$influencer->other_social) }}">
                </div>
                <div class="col-md-3 bg-light">
                    <label class="form-label">Other Platform Followers</label>
                    <input type="number" name="other_followers" class="form-control no-spinner min=" 10000000000"
                        max="99999999999" oninput="this.value=this.value.slice(0,11)"
                        value="{{ old('other_followers',$influencer->other_followers) }}">
                </div>
            </div>

                    <!-- COMMERCIAL RATES -->
                    <div class="col-12 mt-3">
                        <h6 class="text-primary">Commercial Rates</h6>
                        <hr>
                    </div>
                    @php
                    $options = ['INR' , 'USD'];
                    $selected = [$influencer->currency];
                    @endphp
                    <div class="col-md-6 mb-3">
                    <label class="form-label">Accepts</label>
                    <select name="currency" class="form-select js-state-multiple">
                        <option value="" disabled>Select currency</option>
                            @foreach($options as $option)
                                <option value="{{ $option }}" @if(in_array($option, $selected)) selected @endif>
                                {{ $option }}
                            @endforeach
                        </option>
                    </select>
                    </div>
                    @foreach ([
                        'reel_commercial' => 'Reel Commercial',
                        'integrated_commercial' => 'Integrated Commercial',
                        'dedicated_commercial' => 'Dedicated Commercial',
                        'story_commercial' => 'Story Commercial',
                        'static_commercial' => 'Static Commercial',
                        'linkedin_commercial' => 'LinkedIn Commercial',
                        'facebook_commercial' => 'Facebook Commercial',
                        'twitter_commercial' => 'Twitter Commercial'
                    ] as $field => $label)
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ $label }}</label>
                            <input type="number"
                                   name="{{ $field }}"
                                   value="{{ old($field, $influencer->$field) }}"
                                   class="form-control">
                        </div>
                    @endforeach

                    <!-- UGC / OTHER -->
                    <div class="col-12 mt-3">
                        <h6 class="text-primary">Other Information</h6>
                        <hr>
                    </div>
                    <div class="col-12 mt-4">
                        <h6 class="text-primary">UGC Contracts</h6>
                        <hr>
                    </div>

                    <div class="col-12 mb-4">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Duration</th>
                                    <th>Amount (₹)</th>
                                    <th width="80">Action</th>
                                </tr>
                            </thead>
                            <tbody id="ugcRows">
                                @foreach($influencer->digitalAds as $index => $ad)
                                    <tr>
                                        <td>
                                            <input type="hidden" name="ugc[{{ $index }}][id]" value="{{ $ad->id }}">
                                            <input type="text"
                                                name="ugc[{{ $index }}][name]"
                                                value="{{ $ad->name }}"
                                                class="form-control"
                                                required>
                                        </td>
                                        <td>
                                            <input type="number"
                                                name="ugc[{{ $index }}][amount]"
                                                value="{{ $ad->amount }}"
                                                min="0"
                                                max="10000000"
                                                class="form-control"
                                                required>
                                        </td>
                                        <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-danger removeRow"
                                                data-id="{{ $ad->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <input type="hidden" name="deleted_ugc_ids" id="deletedUgcIds">
                        <button type="button" class="btn btn-sm btn-success" id="addRow">
                            <i class="bi bi-plus-circle"></i> Add Contract
                        </button>
                    </div>

                    {{-- UGC Creator --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">UGC Creator</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="ugc_creator" id="ugcYes" value="Yes"
                                    {{ old('ugc_creator', $influencer->ugc_creator) == 'Yes' ? 'checked' : '' }}>
                                <label class="form-check-label" for="ugcYes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="ugc_creator" id="ugcNo" value="No"
                                    {{ old('ugc_creator', $influencer->ugc_creator) == 'No' ? 'checked' : '' }}>
                                <label class="form-check-label" for="ugcNo">No</label>
                            </div>
                        </div>
                    </div>

                    {{-- Video Editing --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Video Editing</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="video_editing" id="videoYes" value="Yes"
                                    {{ old('video_editing', $influencer->video_editing) == 'Yes' ? 'checked' : '' }}>
                                <label class="form-check-label" for="videoYes">Yes</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="video_editing" id="videoNo" value="No"
                                    {{ old('video_editing', $influencer->video_editing) == 'No' ? 'checked' : '' }}>
                                <label class="form-check-label" for="videoNo">No</label>
                            </div>
                        </div>
                    </div>

                    {{-- Managed By --}}
                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label">Managed By</label>
                        <select name="managed_by" class="form-select">
                            @php
                                $options = ['Self_Managed' => 'Self Managed', 'Personal_Manager' => 'Personal Manager', 'Talent_Agency' => 'Talent Agency'];
                                $selected = old('managed_by', $influencer->managed_by);
                            @endphp
                            @foreach($options as $value => $label)
                                <option value="{{ $value }}" @if($value == $selected) selected @endif>{{ $label }}</option>
                            @endforeach
                        </select>
                        @if($influencer->managed_by == 'Personal_Manager')
                            @foreach ([
                                'manager_name' => 'Manager Name',
                                'manager_mobile' => 'Manager Mobile',
                            ] as $field => $label)
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ $label }}</label>
                                <input type="text"
                                    name="{{ $field }}"
                                    value="{{ old($field, $influencer->$field) }}"
                                    class="form-control">
                            </div>
                            @endforeach
                        @endif
                        @if($influencer->managed_by == 'Talent_Agency')
                            @foreach ([
                                'manager_name' => 'Agency Name',
                                'manager_mobile' => 'Agency Mobile',
                                'manager_website' => 'Agency Website',
                            ] as $field => $label)
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ $label }}</label>
                                <input type="text"
                                    name="{{ $field }}"
                                    value="{{ old($field, $influencer->$field) }}"
                                    class="form-control">
                            </div>
                            @endforeach
                        @endif
                    </div> --}}

                   <div class="col-md-6 mb-3">
                        <label class="form-label">Managed By</label>

                        <select name="managed_by"
                                id="managed_by_select"
                                class="form-select">
                            @php
                                $options = [
                                    'Self_Managed'     => 'Self Managed',
                                    'Personal_Manager' => 'Personal Manager',
                                    'Talent_Agency'    => 'Talent Agency',
                                ];
                                $current = old('managed_by', $influencer->managed_by ?? 'Self_Managed');
                            @endphp
                            @foreach($options as $value => $label)
                                <option value="{{ $value }}" {{ $value === $current ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        <!-- COMMON + AGENCY-SPECIFIC FIELDS -->
                        <div id="manager-fields"
                            class="row mt-3"
                            style="display: {{ in_array($current, ['Personal_Manager', 'Talent_Agency']) ? 'flex' : 'none' }};">

                            <!-- Common fields – always shown when manager/agency is selected -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Manager / Agency Name</label>
                                <input type="text"
                                    name="manager_name"
                                    value="{{ old('manager_name', $influencer?->manager_name ?? '') }}"
                                    class="form-control @error('manager_name') is-invalid @enderror"
                                    placeholder="Name">
                                @error('manager_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Manager / Agency Mobile</label>
                                <input type="text"
                                    name="manager_mobile"
                                    value="{{ old('manager_mobile', $influencer?->manager_mobile ?? '') }}"
                                    class="form-control @error('manager_mobile') is-invalid @enderror"
                                    placeholder="+91 ...">
                                @error('manager_mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Website – only for Talent Agency -->
                            <div class="col-md-6 mb-3 agency-website-field"
                                style="display: {{ $current === 'Talent_Agency' ? 'block' : 'none' }};">
                                <label class="form-label">Agency Website</label>
                                <input type="url"
                                    name="manager_website"
                                    value="{{ old('manager_website', $influencer?->manager_website ?? '') }}"
                                    class="form-control @error('manager_website') is-invalid @enderror"
                                    placeholder="https://example.com">
                                @error('manager_website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    {{-- Can Shoot With --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Can Shoot With</label>
                        @php
                            // Define options, you can also put them in a config file
                            $shootOptions = ['Single Person', 'Double Person', 'Multiple Person'];
                            $selectedShoot = old('shoot_type', $influencer->shoot_type ? explode(', ', $influencer->shoot_type) : []);
                        @endphp
                        <select name="shoot_type[]" class="form-select js-canshoot-multiple">
                                <option value="" selected disabled>Select Option</option>
                            @foreach($shootOptions as $option)
                                <option value="{{ $option }}" @if(in_array($option, $selectedShoot)) selected @endif>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Shoots With --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Shoots With</label>
                        @php
                            $ugcShootOptions = ['With Face', 'Without Face', 'Both'];
                            $selectedUgcShoot = old('ugc_shoot_type', $influencer->ugc_shoot_type ? explode(', ', $influencer->ugc_shoot_type) : []);
                        @endphp
                        <select name="ugc_shoot_type[]" class="form-select js-shootw-multiple">
                                <option value="" selected disabled>Select Option</option>
                            @foreach($ugcShootOptions as $option)
                                <option value="{{ $option }}" @if(in_array($option, $selectedUgcShoot)) selected @endif>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pets</label>
                        @php
                            $petOptions = config('pets.list'); // or from config()
                            $selectedPets = old('pet_type', $influencer->pet_type ? explode(', ', $influencer->pet_type) : []);
                        @endphp
                        <select name="pet_type[]" class="form-select js-pets-multiple" multiple>
                            @foreach($petOptions as $pet)
                                <option value="{{ $pet }}" @if(in_array($pet, $selectedPets)) selected @endif>{{ $pet }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tools --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tools Available</label>
                        @php
                            $toolsOptions = config('tools.ugc_tools'); // your tools from config
                            $selectedTools = old('tools', $influencer->tools ? explode(', ', $influencer->tools) : []);
                        @endphp
                        <select name="tools[]" class="form-select js-tools-multiple" multiple>
                            @foreach($toolsOptions as $tool)
                                <option value="{{ $tool }}" @if(in_array($tool, $selectedTools)) selected @endif>{{ $tool }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- MESSAGE -->
                    <div class="col-12 mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="3">{{ old('message', $influencer->message) }}</textarea>
                    </div>

                </div>
            </div>

                <div class="text-end mt-3">
                    <button type="submit" id="updateBtn" class="btn btn-success px-4">
                        <i class="bi bi-check-circle"></i> Update Influencer
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>
    <div class="modal fade" id="UpdateActionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="UpdateActionMessage">Are you sure?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-warning" id="UpdateActionYesBtn">
                    Yes, continue
                </button>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('js/confirm-back.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('managed_by_select');
        const managerFields = document.getElementById('manager-fields');
        const websiteField  = document.querySelector('.agency-website-field');

        function updateVisibility() {
            const value = select.value;

            // Show/hide the whole manager section
            if (value === 'Personal_Manager' || value === 'Talent_Agency') {
                managerFields.style.display = 'flex';
            } else {
                managerFields.style.display = 'none';
            }

            // Show/hide website only for Talent Agency
            if (websiteField) {
                websiteField.style.display = (value === 'Talent_Agency') ? 'block' : 'none';
            }
        }

        // Run once on load
        updateVisibility();

        // Run on change
        select.addEventListener('change', updateVisibility);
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
        $('.js-state-single').select2({
            placeholder: "Select State",
            allowClear: true,
            width: '100%'
        });
        $('.js-canshoot-single').select2({
            placeholder: "Select Can Shoot With",
            allowClear: true
        });
        $('.js-shootw-single').select2({
            placeholder: "Select Shoot With",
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

    });
    $(document).on('input', 'input[type="number"][name*="[amount]"]', function() {
        const min = parseInt($(this).attr('min')) || 0;
        const max = parseInt($(this).attr('max')) || 10000000;
        let val = parseInt($(this).val()) || 0;

        if (val < min) val = min;
        if (val > max) val = max;

        $(this).val(val);
    });
    $(document).ready(function() {
        let ugcIndex = $('#ugcRows tr').length; // start index from existing rows

        // Add new contract row
        $('#addRow').on('click', function() {
            const newRow = `
                <tr>
                    <td>
                        <input type="text" name="ugc[${ugcIndex}][name]" class="form-control" required>
                    </td>
                    <td>
                        <input type="number" name="ugc[${ugcIndex}][amount]" min="0" max="10000000"class="form-control" required>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger removeRow">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            $('#ugcRows').append(newRow);
            ugcIndex++;
        });

        // Remove contract row
        $(document).on('click', '.removeRow', function () {
            $(this).closest('tr').remove();
        });
    });

    $(document).ready(function() {

        // Function to toggle UGC fields
        function toggleUgcFields() {
            const selected = $('input[name="ugc_creator"]:checked').val();

            // List of UGC fields to hide/show
            const ugcFields = [
                // UGC Contracts table + Add button
                $('#ugcRows').closest('.col-12'),

                // Can Shoot With
                $('select[name="shoot_type[]"]').closest('.col-md-6'),

                // Shoots With
                $('select[name="ugc_shoot_type[]"]').closest('.col-md-6'),
            ];

            // Show or hide based on UGC Creator
            ugcFields.forEach(function(el) {
                if (selected === 'Yes') {
                    $(el).show();
                } else {
                    $(el).hide();
                }
            });
        }

        // Run on page load
        toggleUgcFields();

        // Run on radio change
        $('input[name="ugc_creator"]').on('change', function() {
            toggleUgcFields();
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
{{-- script for managing country code --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {

        function initPhone(inputId, hiddenId, savedCode) {
            const input = document.getElementById(inputId);
            const hidden = document.getElementById(hiddenId);
            if (!input || !hidden) return;

            // Find country ISO from dial code
            let initialCountry = 'in';

            if (savedCode) {
                const match = window.intlTelInputGlobals.getCountryData()
                    .find(c => c.dialCode == savedCode);

                if (match) {
                    initialCountry = match.iso2;
                }
            }

            const iti = window.intlTelInput(input, {
                initialCountry: initialCountry, // ✅ dynamic now
                separateDialCode: true,
                nationalMode: false,
                autoPlaceholder: "off",
                formatOnDisplay: false,
                preferredCountries: ["in", "us", "gb"],
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
            });

            // Update hidden country code
            function updateCode() {
                hidden.value = iti.getSelectedCountryData().dialCode;
            }

            input.addEventListener("countrychange", updateCode);

            // Remove spaces
            input.addEventListener("input", function () {
                input.value = input.value.replace(/\s+/g, '');
            });

            // Before submit → clean number
            const form = input.closest("form");
            if (form) {
                form.addEventListener("submit", function () {
                    input.value = iti.getNumber().replace(/\s+/g, '');
                });
            }

            updateCode();
        }

        initPhone(
            "contact_mobile",
            "contact_country_code",
            "{{ old('contact_country_code', $influencer->contact_country_code) }}"
        );

        initPhone(
            "whatsapp",
            "whatsapp_country_code",
            "{{ old('whatsapp_country_code', $influencer->whatsapp_country_code) }}"
        );

    });
</script>
<script>
function confirmButtonAction({
    triggerSelectors = [],
    message = 'Are you sure you want to continue?',
    onConfirm = null
}) {
    let pendingAction = null;

    const modalEl = document.getElementById('UpdateActionModal');
    if (!modalEl) return;

    const messageEl = modalEl.querySelector('#UpdateActionMessage');
    const confirmBtn = modalEl.querySelector('#UpdateActionYesBtn');
    const modal = new bootstrap.Modal(modalEl);

    messageEl.textContent = message;

    triggerSelectors.forEach(selector => {
        document.querySelectorAll(selector).forEach(el => {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                pendingAction = () => {
                    if (typeof onConfirm === 'function') {
                        onConfirm(el);
                    }
                };

                modal.show();
            });
        });
    });
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const backBtn = document.getElementById('updateBtn');
    const modalEl = document.getElementById('UpdateActionModal');
    const modal = new bootstrap.Modal(modalEl);
    const confirmBtn = modalEl.querySelector('#UpdateActionYesBtn');
    const messageEl = modalEl.querySelector('#UpdateActionMessage');

    backBtn.addEventListener('click', function(e) {
        e.preventDefault();
        messageEl.textContent = 'Are you sure you want to Update?';
        modal.show();
    });
     confirmBtn.addEventListener('click', function() {
        modal.hide(); // hide modal
        document.getElementById('form').submit(); // submit your form
    });
});

</script>
<script>
    let emailExists = false;
    let mobileExists = false;
    let emailTimer = null;
    let mobileTimer = null;

    let socialTimer = null;
    let socialExists = {};


    $('#email').on('keyup', function() {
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
                success: function(response) {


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

    //mobile number exists check
    $('#contact_mobile').on('keyup', function() {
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
                success: function(response) {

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
    $('.social-input').on('keyup', function() {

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
                success: function(res) {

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
