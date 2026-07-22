@extends('admin.layouts.app')
@section('title', 'Add New Campaign')
@section('content')
<style>
    .select2-container .select2-search--inline .select2-search__field {
        height: 35px !important;
        display: inline-flex;
        align-items: center;
    }
    .followers-slider
    {
        pointer-events: none;
        -webkit-appearance: none;
        appearance: none;
        height: 100%;
        background: transparent;
    }

    .followers-slider::-webkit-slider-thumb {
        pointer-events: all;
        -webkit-appearance: none;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #0d6efd;
        border: 3px solid white;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        cursor: grab;
    }

    .followers-slider::-moz-range-thumb {
        pointer-events: all;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #0d6efd;
        border: 3px solid white;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        cursor: grab;
    }

    .followers-slider::-webkit-slider-runnable-track,
    .followers-slider::-moz-range-track {
        background: transparent;
    }
    .select2-selection.is-invalid {
        border: 1px solid #dc3545 !important;
        padding-right: calc(1.5em + .75rem);
        background-image: none;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/theme.css">
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>
<div class="page-header mb-4">
    @include('partials.breadcrumb',['title'=>'Campaign Create'])
</div>
<div id="modalSuccessMsg" class="alert alert-success d-none mb-3" role="alert">
    Campaign added successfully!
</div>
<div class="container-lg mt-4">

    <div class="card shadow">
            <!-- Header -->
            <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-pencil-square"></i> Create Campaign                </h5>

                <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                    ← Back
                </a>
            </div>
        <div class="card-body">
            <form action="{{ route('campaign.campaigns.store') }}" method="POST" id="campaignForm">
                @csrf
                <div class="col-md-12 mb-3 mt-3">
                    <label for="campaign_requirements" class="form-label">Campaign Requirements <span class="text-danger"></span></label>
                    <select class="form-select border border-primary js-campaign_requirements-multiple campaign_requirements_option" style="width: 100%;" name="campaign_requirements[]" id="campaign_requirements" multiple>
                        @foreach ($campaignRequirements as $name=>$requirement)
                            <option value="{{ $requirement }}"
                                {{ in_array($requirement, old('campaignRequirements', [])) ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden">
                    <div class="invalid-feedback" id="campaign_requirements_error"></div>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="col-md-12 g-3">
                        @php
                            // echo '<pre>';
                            // print_r($deliverables->toArray());

                            $temp_str = $str = '';
                            $temp_arr = [];
                        @endphp
                        @foreach($deliverables as $deliverable)
                            @if( !in_array($deliverable->campaign_requirements_id, $temp_arr) )
                                @php
                                    $temp_arr[] = $deliverable->campaign_requirements_id;
                                @endphp
                                {{-- <div class="col-12"><span class="fs-3">Campaign Details</span></div> --}}
                                <div class="col-md-12 row">{!! $str !!}</div>
                                @php
                                    $str = '';
                                @endphp
                            @endif
                            {{-- @php
                            print_r($temp_arr);
                            @endphp --}}
                            @php
                                $str .= "<div style='display:none;' class='col-md-6 deliverable-$deliverable->campaign_requirements_id'> $deliverable->name<input type='number' length='2' name='deliverable[$deliverable->id]' class='form-control'></div>";
                            @endphp
                                {{-- <div style="display:none;" class="col-md-6 deliverable-{{ $deliverable->campaign_requirements_id }}">
                                    {{ $deliverable->name }}
                                    <input type="number" length="2" name="deliverable[{{ $deliverable->id }}]" class="form-control">
                                </div> --}}
                        @endforeach
                        @if($str != '')
                        <div class="col-md-12 row">{!! $str !!}</div>
                        @endif
                        @php
                            // echo '<pre>';
                            // print_r($temp_arr);
                        @endphp
                        </div>
                </div>
                <hr>
                <span class="fs-3">Campaign Details</span>
                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <label for="camaping_name" class="form-label">Campaign Name  <span class="text-danger">*</span></label>
                        <input type="text" name="camaping_name" id="camaping_name" class="form-control @error('camaping_name') is-invalid @enderror" value="{{ old('camaping_name') }}" placeholder="Camapaign Name" autofocus>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="brand_client_name" class="form-label">Brand Name <span class="text-danger"></span></label>
                        <input type="text" name="brand_name" id="brand_name" class="form-control @error('brand_name') is-invalid @enderror"
                            value="{{ old('brand_name') }}" placeholder="e.g. Nike India"  autofocus>
                            <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="client_name" class="form-label">Client Name <span class="text-danger"></span></label>
                        <input type="text" name="client_name" id="client_name" class="form-control @error('client_name') is-invalid @enderror"
                            value="{{ old('client_name') }}" placeholder="e.g. Nike India"  autofocus>
                            <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="contact_person" class="form-label">Contact Person <span class="text-danger"></span></label>
                        <input type="text" name="contact_person" id="contact_person" class="form-control @error('contact_person') is-invalid @enderror"
                            value="{{ old('contact_person') }}" placeholder="Full name" >
                            <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="whats_up" class="form-label">Whatsapp Number <span class="text-danger"></span></label>
                        <input type="tel" name="whats_up" id="whats_up" class="form-control @error('whats_up') is-invalid @enderror"
                            value="{{ old('whatsup') }}" placeholder="12345-6789" >
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address <span class="text-danger"></span></label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="contact@brand.com" >
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="website" class="form-label">Website <span class="text-danger"></span></label>
                        <input type="url" name="website" id="website" class="form-control @error('website') is-invalid @enderror"
                            value="{{ old('website') }}" placeholder="https://www.brand.com">
                            <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="platform_type" class="form-label">Primary Platform <span class="text-danger"></span></label>
                        <select name="platform_type[]" id="platform_type[]" class="form-select  js-platform-multiple @error('platform_type') is-invalid @enderror" multiple>
                            <option value="">Select platform...</option>
                            <option value="Instagram" {{ old('platform_type') == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                            <option value="Facebook" {{ old('platform_type') == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                            <option value="Twitter" {{ old('platform_type') == 'Twitter' ? 'selected' : '' }}>Twitter / X</option>
                            <option value="YouTube" {{ old('platform_type') == 'YouTube' ? 'selected' : '' }}>YouTube</option>
                            <option value="LinkedIn" {{ old('platform_type') == 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                            <option value="Other" {{ old('platform_type') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <input type="hidden">
                    <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Niche/Category</label>
                        <select class="form-select js-niche-multiple" name="niche[]" multiple>
                            @foreach ($niches as $niche)
                            <option value="{{ $niche }}"
                                {{ in_array($niche, old('niche', [])) ? 'selected' : '' }}>{{ $niche }}
                            </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">Please select at least one niche.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select class="form-select js-gender-multiple" name="gender[]" multiple>
                            <option value="">Select</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <div class="invalid-feedback">Please select your gender.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}" placeholder="Select City">
                        <div class="invalid-feedback">Please enter your city.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">State</label>
                        <select name="state[]" id="state[]"  class="form-select js-state-multiple @error('state') is-invalid @enderror" multiple>
                            <option value="">Select State</option>
                            @foreach ($states as $state)
                            <option value="{{ $state }}" {{ in_array($state, old('state', [])) ? 'selected' : '' }}>
                                {{ $state }}
                            </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">Please enter your state.</div>
                    </div>
                    <div class="col-md-6">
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
                    <div class="col-md-6">
                    </div>
                    <div class="col-md-6">
                        <label for="budget_range" class="form-label">Budget Range</label>
                        <div class="slider-container position-relative mb-4" style="height: 3rem;">
                            <div class="range-track position-absolute w-100 rounded-pill"
                                style="top: 50%; height: 10px; transform: translateY(-50%); background: #e9ecef;"></div>

                            <input type="range" min="500" max="100000" step="1" value="{{ old('budget_min', 500) }}" id="budget_min" class="followers-slider min-slider position-absolute w-100">

                            <input type="range" min="500" max="100000" step="1" value="{{ old('budget_max', 100000) }}" id="budget_max" class="followers-slider max-slider position-absolute w-100">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3 small fw-medium">
                            <div>Min: <span id="budget-min-value" class="text-primary fw-bold">500</span></div>
                            <div>Max: <span id="budget-max-value" class="text-primary fw-bold">100,000</span></div>
                        </div>

                        <div class="d-flex gap-3">
                            <input type="number" min="0" id="budget_min_input" class="form-control text-center border-primary-subtle shadow-sm" placeholder="Min budget" value="{{ old('budget_min', '') }}">

                            <input type="number" min="0" id="budget_max_input" class="form-control text-center border-primary-subtle shadow-sm" placeholder="Max budget" value="{{ old('budget_max', '') }}">
                        </div>

                        <input type="hidden" name="budget_range" id="budget_range_hidden" value="{{ old('budget_range', '500-100000') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="followers_range" class="form-label">Followers Range</label>
                        <div class="slider-container position-relative mb-4" style="height: 3rem;">
                            <div class="followers-range-track position-absolute w-100 rounded-pill" style="top: 50%; height: 10px; transform: translateY(-50%); background: #e9ecef;"></div>
                            <input type="range" min="0" max="10000000" step="1000" value="{{ old('followers_min', 0) }}" id="followers_min" class="followers-slider min-slider position-absolute w-100">
                            <input type="range" min="0" max="10000000" step="1000" value="{{ old('followers_max', 10000000) }}" id="followers_max" class="followers-slider max-slider position-absolute w-100">
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 small fw-medium">
                            <div> Min: <span id="followers-min-value" class="text-primary fw-bold"> {{ old('followers_min', 0) }} </span> </div>
                            <div> Max: <span id="followers-max-value" class="text-primary fw-bold"> {{ old('followers_max', 10000000) }} </span> </div>
                        </div>
                        <div class="d-flex gap-3">
                            <input type="number" min="0" id="followers_min_input" class="form-control text-center border-primary-subtle shadow-sm" placeholder="Min followers" value="{{ old('followers_min', '') }}">
                            <input type="number" min="0" id="followers_max_input" class="form-control text-center border-primary-subtle shadow-sm" placeholder="Max followers" value="{{ old('followers_max', '') }}">
                        </div>
                        <input type="hidden" name="followers_range" id="followers_range_hidden" value="{{ old('followers_range', '0-10000000') }}">
                    </div>

                    <div class="col-12">
                        <label for="campagin_goal" class="form-label">Campaign Goal / Objective</label>
                        <textarea name="campagin_goal" id="campagin_goal" rows="4" class="form-control @error('campagin_goal') is-invalid @enderror"
                                placeholder="e.g. Increase brand awareness, drive website traffic, generate leads...">{{ old('campagin_goal') }}</textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12">
                        <label for="campagin_goal" class="form-label">Requirements</label>
                        <textarea name="requirements" id="requirements" rows="4" class="form-control @error('requirements') is-invalid @enderror"
                                placeholder="e.g. Add your requirements...">{{ old('requirements') }}</textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="target_region_city" class="form-label">Target Region / City</label>
                        <input type="text" name="target_region_city" id="target_region_city" class="form-control @error('target_region_city') is-invalid @enderror"
                            value="{{ old('target_region_city') }}" placeholder="e.g. Delhi NCR, Mumbai, Rajasthan, PAN India">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button type="submit" class="btn btn-success px-5 py-2">
                        Save Campaign
                    </button>
                    <a href="javascript:history.back()" class="btn btn-danger back-btn">
                        ← Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- script for ckeditor --}}
<script>
    ClassicEditor
        .create(document.querySelector('#campagin_goal'))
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
    ClassicEditor
        .create(document.querySelector('#requirements'))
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
{{-- ajax --}}
<script>
    let ajaxValue = true;

    $('#campaignForm').on('submit', function (e) {
    e.preventDefault();

    const form = $(this);
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('').hide();
    if(ajaxValue){
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            beforeSend: function(){
                ajaxValue = false;
            },
            success: function (res) {
                console.log(res);
                ajaxValue = true;
                $('#modalSuccessMsg')
                    .text(res.message || 'Campagin added successfully!')
                    .removeClass('d-none');
                setTimeout(() => {
                    $('#modalSuccessMsg').addClass('d-none');
                }, 3000);
                $('#addCategoryModal').modal('hide');
                form[0].reset();
                if (res.redirect) {
                    window.location.href = res.redirect;
                }
            },
            error: function (xhr) {
                ajaxValue = true;
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    form.find('.is-invalid').removeClass('is-invalid');
                    form.find('.invalid-feedback').text('').hide();
                    $.each(errors, function (field, messages) {
                        let fieldName = field.replace(/\.\d+/g, '');
                        let inputs = form.find(`[name="${fieldName}"], [name="${fieldName}[]"]`);
                        inputs.each(function () {
                            let input = $(this);
                            input.addClass('is-invalid');
                            if (input.hasClass('js-campaign_requirements-multiple')) {
                                input.next('.select2-container')
                                    .find('.select2-selection')
                                    .addClass('is-invalid');
                            }
                            let feedback = input.siblings('.invalid-feedback');
                            if (!feedback.length) {
                                feedback = input.closest('div').find('.invalid-feedback').first();
                            }
                            feedback.text(messages.join(' • ')).show();
                        });
                    });
                } else {
                    console.log('Error: ' + (xhr.responseJSON?.message || 'Server error'));
                    console.log(xhr);
                }
            },
        });
    }
    });
    $(document).ready(function() {
        $('.js-niche-multiple').select2({
            placeholder: "Select Niche / Categories",
            allowClear: true
        });
        $('.js-gender-multiple').select2({
            placeholder: "Select Gender",
            allowClear: true
        });
         $('.js-state-multiple').select2({
            placeholder: "Select State",
            allowClear: true
        });
        $('.js-language-multiple').select2({
            placeholder: "Select Language",
            allowClear: true
        });
        $('.js-platform-multiple').select2({
            placeholder: 'e.g. Instagram',
            allowClear: true
        });
        $('.js-campaign_requirements-multiple').select2({
            placeholder: 'Camaign requirements',
            allowClear: true
        });
    });
</script>
{{-- budget range --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const minSlider    = document.getElementById('budget_min');
        const maxSlider    = document.getElementById('budget_max');
        const minValueEl   = document.getElementById('budget-min-value');
        const maxValueEl   = document.getElementById('budget-max-value');
        const minInput     = document.getElementById('budget_min_input');
        const maxInput     = document.getElementById('budget_max_input');
        const track        = document.querySelector('.range-track');
        const rangeHidden  = document.getElementById('budget_range_hidden');
        const ABS_MIN = parseInt(minSlider.min);
        const ABS_MAX = parseInt(maxSlider.max);
        function formatNumber(num) {
            return Number(num).toLocaleString('en-IN');
        }
        function refreshDisplay(min, max) {
            minValueEl.textContent = formatNumber(min);
            maxValueEl.textContent = formatNumber(max);
            minInput.value = min;
            maxInput.value = max;
            rangeHidden.value = `${min}-${max}`;

            const range = ABS_MAX - ABS_MIN;
            const percentMin = ((min - ABS_MIN) / range) * 100;
            const percentMax = ((max - ABS_MIN) / range) * 100;

            track.style.background = `linear-gradient(to right,
                #dee2e6 0%,
                #dee2e6 ${percentMin}%,
                #0d6efd ${percentMin}%,
                #0d6efd ${percentMax}%,
                #dee2e6 ${percentMax}%,
                #dee2e6 100%)`;
        }

        function updateFromSlider() {
            let min = parseInt(minSlider.value);
            let max = parseInt(maxSlider.value);

            if (min > max) {
                if (document.activeElement === minSlider) {
                    min = max;
                    minSlider.value = min;
                } else {
                    max = min;
                    maxSlider.value = max;
                }
            }

            refreshDisplay(min, max);
        }

        function validateInputs() {

            let min = minInput.value === '' ? ABS_MIN : parseInt(minInput.value);
            let max = maxInput.value === '' ? ABS_MAX : parseInt(maxInput.value);

            if (isNaN(min)) min = ABS_MIN;
            if (isNaN(max)) max = ABS_MAX;

            /* Clamp to allowed limits */
            min = Math.max(ABS_MIN, min);
            max = Math.min(ABS_MAX, max);

            if (min > max) min = max;

            minSlider.value = min;
            maxSlider.value = max;

            refreshDisplay(min, max);
        }


        minSlider.addEventListener('input', updateFromSlider);
        maxSlider.addEventListener('input', updateFromSlider);

        minInput.addEventListener('blur', validateInputs);
        maxInput.addEventListener('blur', validateInputs);

        minInput.addEventListener('change', validateInputs);
        maxInput.addEventListener('change', validateInputs);

        refreshDisplay(parseInt(minSlider.value), parseInt(maxSlider.value));
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.querySelector('#followers_range_hidden')?.closest('.col-md-6');
        if (!container) return;

        const minSlider   = container.querySelector('#followers_min');
        const maxSlider   = container.querySelector('#followers_max');
        const minValueEl  = container.querySelector('#followers-min-value');
        const maxValueEl  = container.querySelector('#followers-max-value');
        const minInput    = container.querySelector('#followers_min_input');
        const maxInput    = container.querySelector('#followers_max_input');
        const track       = container.querySelector('.followers-range-track');
        const rangeHidden = container.querySelector('#followers_range_hidden');

        if (!minSlider || !maxSlider || !track) return;

        const ABS_MIN = parseInt(minSlider.min);
        const ABS_MAX = parseInt(maxSlider.max);

        function formatNumber(num) {
            return Number(num).toLocaleString('en-IN');
        }

        function refreshDisplay(min, max) {

            minValueEl.textContent = formatNumber(min);
            maxValueEl.textContent = formatNumber(max);

            minInput.value = min;
            maxInput.value = max;

            rangeHidden.value = `${min}-${max}`;

            const range = ABS_MAX - ABS_MIN;
            const percentMin = ((min - ABS_MIN) / range) * 100;
            const percentMax = ((max - ABS_MIN) / range) * 100;

            track.style.background = `linear-gradient(to right,
                #dee2e6 0%,
                #dee2e6 ${percentMin}%,
                #0d6efd ${percentMin}%,
                #0d6efd ${percentMax}%,
                #dee2e6 ${percentMax}%,
                #dee2e6 100%)`;
        }

        function updateFromSlider() {
            let min = parseInt(minSlider.value);
            let max = parseInt(maxSlider.value);

            if (min > max) {
                if (document.activeElement === minSlider) {
                    minSlider.value = max;
                    min = max;
                } else {
                    maxSlider.value = min;
                    max = min;
                }
            }

            refreshDisplay(min, max);
        }

        function validateInputs() {

            let min = minInput.value ? parseInt(minInput.value) : ABS_MIN;
            let max = maxInput.value ? parseInt(maxInput.value) : ABS_MAX;

            if (min > max) min = max;

            min = Math.max(ABS_MIN, min);
            max = Math.min(ABS_MAX, max);

            minSlider.value = min;
            maxSlider.value = max;

            refreshDisplay(min, max);
        }

        minSlider.addEventListener('input', updateFromSlider);
        maxSlider.addEventListener('input', updateFromSlider);

        minInput.addEventListener('blur', validateInputs);
        maxInput.addEventListener('blur', validateInputs);

        minInput.addEventListener('change', validateInputs);
        maxInput.addEventListener('change', validateInputs);

        refreshDisplay(parseInt(minSlider.value), parseInt(maxSlider.value));
    });
</script>
{{-- <script>
    $(document).on('change', '.campaign_requirements_option', function() {
        $('[class^="deliverable-"]').hide();
        let values = $(this).val();
        // alert(values);
        if (!Array.isArray(values)) {
            values = [values];
        }
        values.forEach(function(val) {
            $('.deliverable-' + val).show();
        });
    });
</script> --}}
{{-- script for toogling deliverables --}}
<script>
    $(document).ready(function () {

        function toggleDeliverables() {

            // Hide all deliverables first
            $('[class*="deliverable-"]').hide();

            // Get selected requirements
            let values = $('#campaign_requirements').val();

            // If empty/null, keep everything hidden
            if (!values || values.length === 0) {
                return;
            }

            // Show matching deliverables
            values.forEach(function (val) {
                $('.deliverable-' + val).show();
            });
        }

        // Run on page load
        toggleDeliverables();

        // Run when select changes
        $('#campaign_requirements').on('change', function () {
            toggleDeliverables();
        });

    });
</script>

@endsection
