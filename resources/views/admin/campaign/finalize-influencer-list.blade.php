@extends('admin.layouts.app')
@section('title', 'Finalize Influemcer')
@section('content')
@include('partials.breadcrumb' , ['title'=>'Finalize Influemcer'])
@if(session('success') || session('error'))
<style>
.form-check-input {
    width: 45px !important;
    height: 22px !important;
    cursor: pointer;

    background-color: #dc3545 !important; /* RED */
    border-color: #dc3545 !important;
}

.form-check-input:checked {
    background-color: #198754 !important; /* GREEN */
    border-color: #198754 !important;
}

.form-check-input:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}
</style>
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
            <h4 class="mb-0">Finalize Influemcer</h4>
            <div>
            <a href="{{ route('campaign.campaigns.edit', $campaigns->id) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
            <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back
            </a>
            </div>
        </div>

        <div class="card-body">

            {{-- BASIC DETAILS --}}
            <h5 class="text-primary mb-3">Basic Information</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div  class="card p-3 h-100">
                        <small class="text-muted">Campaign Requirements </small>
                        @foreach ($campaignRequirements as $requirement )
                        <div class="fw-semibold py-2 border-bottom">{{ $requirement.',' }}</div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card p-3 h-100">
                        <small class="text-muted"> Deliverables </small>
                        @foreach ($campaigns->campaignRequirementsDeliverable as $pivotRecord )
                        <div class="fw-semibold d-flex align-items-center justify-content-between py-2 border-bottom"><span>{{ $pivotRecord->deliverable->name}}</span> <span>{{ $pivotRecord->value.',' }}</span></div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Brand / Client Name</small>
                    @if(hasModulePermission([55]))
                    <div class="fw-semibold">{{ $campaigns->brand_client_name }}</div>
                    @else
                    <div class="fw-semibold">-</div>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Email</small>
                    @if(hasModulePermission([54]))
                    <div class="fw-semibold">{{ $campaigns->email }}</div>
                    @else
                    <div>-</div>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Contact Person</small>
                    <div class="fw-semibold">{{ $campaigns->contact_person ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Whatsapp Number</small>
                    @if(hasModulePermission([56]))
                    <div class="fw-semibold">{{ $campaigns->whats_up ?? '-' }}</div>
                    @else
                    <div>-</div>
                    @endif
                </div>
            </div>

            <hr>

            {{-- PERSONAL DETAILS --}}
            <h5 class="text-primary mb-3">Personal Details</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Website</small>
                    <div class="fw-semibold">{{ $campaigns->website ?? '—' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Primary Platform </small>
                    @if(hasModulePermission([57]))
                    <div class="fw-semibold">{{ $campaigns->platform_type ?? '—' }}</div>
                    @else
                    <div>-</div>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Budget Range</small>
                    @if(hasModulePermission([58]))
                    <div class="fw-semibold">{{ $campaigns->budget_range ?? '—' }}</div>
                    @else
                    <div>-</div>
                    @endif
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted">Followers Range</small>
                    <div class="fw-semibold">{{ $campaigns->followers_range ?? '—' }}</div>
                </div>
                <div class="col-md-12 mb-3">
                    <small class="text-muted"> Campaign Goal / Objective </small>
                    <div class="fw-semibold">{!! $campaigns->campagin_goal ?? '—' !!}</div>
                </div>
                <div class="col-md-12 mb-3">
                    <small class="text-muted"> Requiremments </small>
                    <div class="fw-semibold">{!! $campaigns->requirements ?? '—' !!}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Target Region / City </small>
                    <div class="fw-semibold">{{ $campaigns->target_region_city ?? '—' }}</div>
                </div>
            </div>
            <hr>
            @if(hasModulePermission([74]))
            <div class="col-md-12 mb-3">
                    <div class="row gap-4">
                        <div class="w-100 table-responsive">
                            <small class="text-muted"> Influencer List</small>
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact Mobile</th>
                                        <th>Influencer Budget</th>
                                        <th>Our Budget</th>
                                        @admin
                                        <th>Brand Budget</th>
                                        @endadmin
                                        <th>Video Link</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($influencerUser as $user)
                                        <tr class="user-row">
                                            <td class="fw-semibold text-dark">
                                                {{ $user->name ?? '-' }}
                                            </td>
                                            <td class="text-muted">
                                                {{ $user->email ?? '-' }}
                                            </td>
                                            <td class="text-muted">
                                                {{ $user->contact_mobile ?? '-' }}
                                            </td>
                                            @if(hasModulePermission([61]))
                                            <td>
                                                {{ $user->influencer_quote ?? '-' }}
                                            </td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if(hasModulePermission([62]))
                                            <td>
                                                {{ $user->our_quote ?? '-' }}
                                            </td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @admin
                                            <td>
                                                {{ $user->brand_budget ?? '-' }}
                                            </td>
                                            @endadmin
                                            <td>
                                                @if($user->video_link)
                                                    <a href="{{ $user->video_link }}" target="_blank">
                                                        {{ \Illuminate\Support\Str::limit($user->video_link, 20, '...') }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="d-flex gap-2 align-items-center" style="height: 4rem">
                                                <button type="button"
                                                    class="btn btn-sm btn-info influencerVideoLinkBtn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#influencerVideoLinkModal"
                                                    data-value="{{ $user->id }}" title="Video Link"><i class="bi bi-camera-video"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No Influencer Found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-3">
                                <nav>
                                    <ul class="pagination">
                                        {{ $influencerUser->links() }}
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <hr>
                    </div>
            </div>
            @endif
            @if(hasModulePermission([73]))
            <div class="col-md-12 mb-3">
                    <div class="row gap-4">
                        <hr>
                        <div class="table-responsive">
                           <small class="text-muted"> Influencer Entry List</small>
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact Mobile</th>
                                        <th>Influencer Budget</th>
                                        <th>Our Budget</th>
                                        @admin
                                        <th>Brand Budget</th>
                                        @endadmin
                                        <th>Video Link</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($influencerEntryUser as $user)
                                        <tr class="user-row">
                                            <td class="fw-semibold text-dark">
                                                {{ $user->name ?? '-' }}
                                            </td>
                                            <td class="text-muted">
                                                {{ $user->email ?? '-' }}
                                            </td>
                                            <td class="text-muted">
                                                {{ $user->contact_mobile ?? '-' }}
                                            </td>
                                            @if(hasModulePermission([65]))
                                            <td>
                                                {{ $user->influencer_quote ?? '-' }}
                                            </td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @if(hasModulePermission([66]))
                                            <td>
                                                {{ $user->our_quote ?? '-' }}
                                            </td>
                                            @else
                                            <td>-</td>
                                            @endif
                                            @admin
                                            <td>
                                                {{ $user->brand_budget ?? '-' }}
                                            </td>
                                            @endadmin
                                            <td>
                                                @if($user->video_link)
                                                    <a href="{{ $user->video_link }}" target="_blank">
                                                        {{ \Illuminate\Support\Str::limit($user->video_link, 20, '...') }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="d-flex gap-2 align-items-center" style="height: 4rem">
                                                <button type="button"
                                                    class="btn btn-sm btn-info influencerEntryVideoLinkBtn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#influencerEntryVideoLinkModal"
                                                    data-value="{{ $user->id }}" title="Video Link"><i class="bi bi-camera-video"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No Influencer Found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-3">
                                <nav>
                                    <ul class="pagination">
                                        {{ $influencerEntryUser->links() }}
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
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
{{-- Video Link modal --}}
<div class="modal fade" id="influencerVideoLinkModal" tabindex="-1"                aria-labelledby="influencerVideoLinkModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="influencerVideoLinkModal">Influnecner Video Link</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="videoLinkForm" name="videoLinkForm" action="{{ route("campaign.users.influencerVideoLinkSave") }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="influencerBudget" class="form-label">Video Link</label>
                            <input type="url" name="videoLink" id="videoLink" class="form-control"
                                   placeholder="Enter video link" required autofocus min="1" maxlength="255">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="userId" id="userId" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
</div>
<div class="modal fade" id="influencerEntryVideoLinkModal" tabindex="-1"                aria-labelledby="influencerEntryVideoLinkModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="influencerEntryVideoLinkModal">Influnecner Video Link</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="videoLinkForm" name="videoLinkForm" action="{{ route("campaign.users.influencerEntryVideoLinkSave") }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="influencerBudget" class="form-label">Video Link</label>
                            <input type="url" name="videoLink" id="videoLink" class="form-control"
                                   placeholder="Enter video link" required autofocus min="1" maxlength="255">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="entryuserId" id="entryuserId" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script>
    document.querySelectorAll('.influencerVideoLinkBtn').forEach(btn => {
    btn.addEventListener('click', function () {
        let value = this.dataset.value;
        console.log(value);
        document.getElementById('userId').value = value;
    });
    });
    document.querySelectorAll('.influencerEntryVideoLinkBtn').forEach(btn => {
    btn.addEventListener('click', function () {
        let value = this.dataset.value;
        console.log(value);
        document.getElementById('entryuserId').value = value;
    });
    });
</script>
{{-- script for hiding session message --}}
<script>
    setTimeout(() => {

        const alertBox = document.getElementById('sessionToast');
        alertBox.classList.add('fade-slide-out');

        setTimeout(() => {
            alertBox.classList.add('d-none');
        }, 200);

    }, 2000);
</script>
{{-- script for url validation --}}
<script>
    $(document).ready(function () {
        $('#videoLinkForm').validate({
            rules: {
                videoLink: {
                    required: true,
                    url: true,
                    maxlength: 255
                }
            },
            messages: {
                videoLink: {
                    required: "Please enter a video URL",
                    url: "Enter a valid URL (include http:// or https://)",
                    maxlength: "URL must not exceed 255 characters"
                }
            },
            errorElement: 'small',
            errorClass: 'text-danger',
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            }
        });
    });
</script>
@endsection
