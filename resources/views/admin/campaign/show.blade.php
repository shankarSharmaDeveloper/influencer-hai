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
        background:#6f42c1 !important;
        border-color:#6f42c1 !important;
    }

    .custom-remark-btn:hover{
        background:#5a32a3 !important;
        border-color:#5a32a3 !important;
    }
    .custom-guest-remark-btn{
        background:#20c997 !important;
        border-color:#20c997 !important;
        color:#fff !important;
    }
    .custom-guest-remark-btn:hover{
        background:#18a77b !important;
        border-color:#18a77b !important;
    }
    .custom-admin-influencer-quote-btn {
        background: #4f46e5 !important;
        border-color: #4f46e5 !important;
        color: #fff;
    }
    .custom-admin-influencer-quote-btn:hover {
        background: #4338ca !important;
        border-color: #4338ca!important;
    }
    .custom-guest-brand-budget-btn {
        background: #10b981 !important;
        border-color: #10b981;
        color: #fff !important;
    }
    .custom-guest-brand-budget-btn:hover {
        background: #059669 !important;
        border-color: #059669 !important;
    }
</style>
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/theme.css">
<script src="https://cdn.ckeditor.com/ckeditor5/37.0.1/classic/ckeditor.js"></script>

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
<div class="containerr mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Campaign Details</h4>
            <div class="mediaCampaignShow">
            <button type="button" class="btn btn-sm btn-info guestBtn" data-bs-toggle="modal" data-bs-target="#guestModal" data-value="{{ $campaigns->id }}" title="Guest"><i class="bi bi-person-plus-fill"></i></i></button>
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
                {{-- <div class="col-md-6 mb-3">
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
                </div> --}}
                <div class="col-md-12 mb-3">
                    <div class="card p-3 h-100">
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
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Campaign Name</small>
                    <div class="fw-semibold">{{ $campaigns->camaping_name ?? '-'}}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Brand Name</small>
                    <div class="fw-semibold">{{ $campaigns->brand_name ?? '-'}}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted"> Client Name</small>
                    <div class="fw-semibold">{{ $campaigns->client_name ?? '-'}}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Email</small>
                    <div class="fw-semibold">{{ $campaigns->email ?? '-'}}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Niche</small>
                    <div class="fw-semibold">{{ $campaigns->niche ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Gender</small>
                    <div class="fw-semibold">{{ $campaigns->gender ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">City</small>
                    <div class="fw-semibold">{{ $campaigns->city ?? '-'}}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">State</small>
                    <div class="fw-semibold">{{ $campaigns->state ?? '-'}}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Language</small>
                    <div class="fw-semibold">{{ $campaigns->language ?? '-'}}</div>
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
            <h5 class="text-primary mb-3">Personal Details</h5>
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
            <h5 class="text-primary mb-3">Points to Remeber</h5>
            <div class="col-md-12 mb-3">
                <small class="text-muted"> Campaign Goal / Objective </small>
                <div class="fw-semibold">{!! $campaigns->campagin_goal ?? '—' !!}</div>
            </div>
            <div class="col-md-12 mb-3">
                <small class="text-muted"> Requiremments </small>
                <div class="fw-semibold">{!! $campaigns->requirements ?? '—' !!}</div>
            </div>
            <hr>
            <div class="col-md-12 mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <small class="text-muted"> Influencer List </small>
                        <div>
                            <button class="btn btn-info btn-sm d-inline-flex align-items-center gap-1 text-white"
                            id="addCommentBtn" data-bs-toggle="modal" data-bs-target="#commentModal">Comments</button>
                            @if(hasModulePermission([74]))
                                <a href="{{ route('campaign.users.finalizeInfluencerList',$campaigns->id) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1"> <i class="bi bi-check-circle-fill"></i> Finalized Influencers </a>
                            @endif
                        </div>
                    </div>
                    <div class="row gap-4">
                        <div class="w-100">
                            <table id="influencer-table" class="table table-hover">
                                <thead class="table-light">
                                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'BA')
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact Mobile</th>
                                            <th>Followers Range</th>
                                            {{-- <th>Our Budget</th> --}}
                                            <th>Influencer Quote(From IME)</th>
                                            <th>Influencer Quote(For Brand)</th>
                                            <th>Brand Budget (For IME)</th>
                                            <th>Brand Budget </th>
                                            <th>Added by</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        @elseif(auth()->user()->role === 'subadmin')
                                            <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact Mobile</th>
                                            <th>Followers Range</th>
                                            {{-- <th>Our Budget</th> --}}
                                            <th>Influencer Quote</th>
                                            <th>BA Influencer Quote</th>
                                            <th>Brand Budget</th>
                                            <th>Brand Budget</th>
                                            <th>Added by</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        @else
                                            <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact Mobile</th>
                                            <th>Followers Range</th>
                                            {{-- <th>Our Budget</th> --}}
                                            <th>Influencer Quote</th>
                                            <th>Influencer Quote</th>
                                            <th>Brand Budget</th>
                                            <th>Brand Budget</th>
                                            <th>Added by</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    @endif
                                </thead>
                            </table>
                        </div>
                        <hr>
                        <div>
                           <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted"> Influencer Entry List </small>
                                <div class="influencerEntryHeader">

                                  <button type="button" id="sendMailBtn" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                      Send Mail
                                            <i class="bi bi-send-fill me-2"></i>
                                     </button>


                                   <a href="{{ route('influencer-entry.influencers.create', ['campaign' => $campaigns->id, 'type' => 'campaign']) }}"
                                    class="btn btn-sm btn-primary px-3 ms-3 upload-btn-add" target="_blank">
                                        Add Influencer Entry
                                    </a>
                                    @if(hasModulePermission([73]))
                                        <a href="{{ route('campaign.users.finalizeInfluencerList',$campaigns->id) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1"> <i class="bi bi-check-circle-fill"></i> Finalized Influencer Entry </a>
                                    @endif
                                </div>
                            </div>
                            <table id="influencerEntryTable" class="table table-hover">
                                <thead class="table-light">
                                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'BA')
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact Mobile</th>
                                            <th>Followers Range</th>
                                            {{-- <th>Our Budget</th> --}}
                                            <th>Influencer Quote(From IME)</th>
                                            <th>Influencer Quote(For Brand)</th>
                                            <th>Brand Budget (For IME)</th>
                                            <th>Brand Budget </th>
                                            <th>Added by</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    @elseif(auth()->user()->role === 'subadmin')
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact Mobile</th>
                                            <th>Followers Range</th>
                                            {{-- <th>Our Budget</th> --}}
                                            <th>Influencer Quote</th>
                                            <th>BA Influencer Quote</th>
                                            <th>Brand Budget</th>
                                            <th>Brand Budget</th>
                                            <th>Added by</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    @else
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact Mobile</th>
                                            <th>Followers Range</th>
                                            {{-- <th>Our Budget</th> --}}
                                            <th>Influencer Quote</th>
                                            <th>Influencer Quote</th>
                                            <th>BA Brand Budget</th>
                                            <th>Brand Budget</th>
                                            <th>Added by</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    @endif

                                </thead>
                            </table>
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

{{-- model  send mail --}}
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





{{-- Brand Quote modal through ajax--}}
<div class="modal fade" id="brandQuoteModal" tabindex="-1" aria-labelledby="brandQuoteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="brandQuoteModal">Influnecner Brand Quotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="brandQuoteModal" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="influencerBudget" class="form-label">Budget Quoted by Brand</label>
                            <input type="number" name="influencerBudget" id="influencerBudget" class="form-control"
                                   placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="brandUserId" id="brandUserId" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="influencerBrandQuoteTag" id="influencerBrandQuoteTag" value="brandBudget">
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
{{-- Brand Entry Quote modal through ajax--}}
<div class="modal fade" id="entryBrandQuoteModal" tabindex="-1" aria-labelledby="brandQuoteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="entryBrandQuoteModal">Influnecner Entry Brand Quotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="entryBrandQuoteModal" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="influencerBudget" class="form-label">Budget Quoted by Brand</label>
                            <input type="number" name="influencerBudget" id="influencerBudget" class="form-control"
                                   placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="brandEntryUserId" id="brandEntryUserId" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="influencerEntryBrandQuoteTag" id="influencerEntryBrandQuoteTag" value="brandBudget">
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
{{-- influencer quote modal --}}
<div class="modal fade" id="influencerQuoteModal" tabindex="-1" aria-labelledby="influencerQuoteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="influencerQuoteModal">Influnecner Quote</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="influencerQuoteModal" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="influencerBudget" class="form-label">Budget Quoted by Influencer</label>
                            <input type="number" name="influencerBudget" id="influencerBudget" class="form-control"
                                   placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="quoteInput" id="quoteInput" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="influencerTag" id="influencerTag" value="influencerBudget">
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
{{-- admin influencer quote modal --}}
<div class="modal fade" id="adminInfluencerQuoteModal" tabindex="-1" aria-labelledby="adminInfluencerQuoteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminInfluencerQuoteModal">Admin Influencer Quote</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="adminInfluencerQuoteModal" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="adminInfluencerQuote" class="form-label">Budget Quoted by Admin For Influencer</label>
                            <input type="number" name="adminInfluencerQuoteInput" id="adminInfluencerQuoteInput" class="form-control"
                            placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="adminInfluencerQuoteID" id="adminInfluencerQuoteID" class="form-control" placeholder="adminInfluencerQuoteID">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="adminInfluencerQuote" id="adminInfluencerQuote" value="adminInfluencerQuote">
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
{{-- admin influencer Entry quote modal --}}
<div class="modal fade" id="adminInfluencerEntryQuoteModal" tabindex="-1" aria-labelledby="adminInfluencerEntryQuoteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminInfluencerEntryQuoteModal">Admin Influencer Entry Quote</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="adminInfluencerEntryQuoteModal" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="adminInfluencerEntryQuote" class="form-label">Budget Quoted by Admin For Influencer Entry</label>
                            <input type="number" name="adminInfluencerEntryQuoteInput" id="adminInfluencerEntryQuoteInput" class="form-control"
                            placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="adminInfluencerEntryQuoteID" id="adminInfluencerEntryQuoteID" class="form-control" placeholder="Admin Influencer Entry Quote ID">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="adminInfluencerEntryQuote" id="adminInfluencerEntryQuote" value="adminInfluencerEntryQuote">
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
{{-- admin brand budget modal --}}
<div class="modal fade" id="adminBrandBudgetModal" tabindex="-1" aria-labelledby="adminBrandBudgetModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminBrandBudgetModal">Admin Brand Budget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="adminBrandBudgetModal" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="adminBrandBudget" class="form-label">Budget Quoted by Admin For Brand</label>
                            <input type="number" name="adminBrandBudgetInput" id="adminBrandBudgetInput" class="form-control"
                            placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="adminBrandBudgetID" id="adminBrandBudgetID" class="form-control" placeholder="adminBrandBudgetID">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="adminBrandBudget" id="adminBrandBudget" value="adminBrandBudget">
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
{{-- admin brand budget Entry modal --}}
<div class="modal fade" id="adminBrandBudgetEntryModal" tabindex="-1" aria-labelledby="adminBrandBudgetEntryModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminBrandBudgetEntryModal">Admin Brand Budget</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="adminBrandBudgetEntryModal" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="adminBrandBudgetEntry" class="form-label">Budget Quoted by Admin For Brand</label>
                            <input type="number" name="adminBrandBudgetEntryInput" id="adminBrandBudgetEntryInput" class="form-control"
                            placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="adminBrandBudgetEntryID" id="adminBrandBudgetEntryID" class="form-control" placeholder="Admin Brand Budget ID">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="adminBrandBudgetEntry" id="adminBrandBudgetEntry" value="adminBrandBudgetEntry">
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
{{-- our quote modal --}}
<div class="modal fade" id="ourQuoteModal" tabindex="-1" aria-labelledby="ourQuoteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ourQuoteModal">Our Quotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="ourQuoteModal" action="{{ route("campaign.influencerQuote") }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="ourBudget" class="form-label">Budget Quoted by us</label>
                            <input type="text" name="influencerBudget" id="influencerBudget" class="form-control"
                                   placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                        </div>
                        <input type="hidden" name="ourquoteInput" id="ourquoteInput" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="ourTag" id="ourTag" value="ourBudget">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
</div>
{{-- influencer entry quoute modal --}}
<div class="modal fade" id="influencerEntryQuoteModal" tabindex="-1" aria-labelledby="influencerQuoteModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="influencerQuoteModal">Influnecner Quote</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
                <form id="influencerQuoteModal"  method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="influencerBudget" class="form-label">Budget Quoted by Influencer</label>
                            <input type="number" name="influencerBudget" id="influencerBudget" class="form-control"
                                   placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="quoteEntryInput" id="quoteEntryInput" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="influencerTag" id="influencerTag" value="influencerBudget">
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
<div class="modal fade" id="ourEntryQuoteModal" tabindex="-1" aria-labelledby="ourQuoteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ourQuoteModal">Our Quotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="ourQuoteModal" action="{{ route("campaign.ourQuote") }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="ourBudget" class="form-label">Budget Quoted by us</label>
                            <input type="text" name="influencerBudget" id="influencerBudget" class="form-control"
                                   placeholder="Enter budget" required autofocus min="1" max="2147483647">
                            <div class="invalid-feedback"></div>
                        </div>
                        <input type="hidden" name="ourEntryQuoteInput" id="ourEntryQuoteInput" class="form-control" placeholder="Quote">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="ourTag" id="ourTag" value="ourBudget">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
</div>
{{-- modal for adding comments --}}
<div class="modal fade" id="commentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Campaign Comments</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="commentsList">
          <div class="d-flex justify-content-between mb-2">
            <h6></h6>
            <button class="btn btn-sm btn-primary" onclick="showForm()">+ Add Comment</button>
          </div>
          <div class="table-responsive">
            <table id="commentsTable" class="table table-hover" style="width: 100% !important; word-break: break-all;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 25%">Name/Time</th>
                        <th style="width: 50%">Comment</th>
                        <th style="width: 25%">Reminder</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
          </div>
        </div>
        <div id="commentForm" style="display:none;">
          <form id="commentFormSubmit" action="{{ route('campaign.campaingComments') }}" method="POST">
            @csrf
            <label class="checkbox-container">
                <input type="checkbox" name="showDateTime" id="showDateTime">
                Add Reminder
            </label>

            <div class="mb-3">
              <label>Comment</label>
              <textarea name="comment" class="form-control" required></textarea>
            </div>
            <div id="dateTimeFields" class="d-none">
                <div class="mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control">
                </div>

                <div class="mb-3">
                <label>Time</label>
                <input type="time" name="time" class="form-control">
                </div>
            </div>
            <input type="hidden" name="campaignId" value="{{ $campaigns->id }}">
            <div class="d-flex justify-content-between">
              <button id="commentBackBtn" type="button" class="btn btn-secondary" onclick="showList()">Back</button>
              <button type="submit" class="btn btn-success">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
{{-- influencer remarks modal --}}
<div class="modal fade" id="influencerRemarkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Influencer Remarks</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="remarkList">
                    <div class="d-flex justify-content-between mb-2">
                        <h6></h6>
                        <button type="button" class="btn btn-sm btn-primary" onclick="showRemarkForm()">
                            + Add Remark
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table id="remarkTable" class="table table-bordered" style="word-break: break-all; width: 100% !important;">
                            <thead>
                                <tr>
                                    <th class="w-25">Name/Date</th>
                                    <th class="w-75">Comment</th>
                                </tr>
                            </thead>
                            <tbody id="remarkTableBody">
                                <!-- AJAX DATA WILL COME HERE -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="remarkForm" style="display:none;">
                    <form id="remarkFormSubmit" action="{{ route('campaign.influencerRemark') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Remark</label>
                            <textarea name="influencerRemark" class="form-control" placeholder="Enter Influencer remark..." required></textarea>
                        </div>
                        <input type="hidden" name="campaignId" value="{{ $campaigns->id }}">
                        <input type="hidden" name="influencerId" id="influencerId">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="showRemarkList()">Back</button>
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- influencer Entry remarks modal --}}
<div class="modal fade" id="influencerEntryRemarkModal" tabindex="-1" aria-labelledby="influencerEntryRemarkModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Influencer Entry Remarks</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="entryRemarkList">
                    <div class="d-flex justify-content-between mb-2">
                        <h6>All Remarks</h6>
                        <button type="button" class="btn btn-sm btn-primary" onclick="showEntryRemarkForm()">
                            + Add Remark
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table id="entryRemarkTable" class="table table-bordered" style="word-break: break-all; width: 100% !important;">
                            <thead>
                                <tr>
                                    <th class="w-25">Name/Date</th>
                                    <th class="w-75">Comment</th>
                                </tr>
                            </thead>
                            <tbody id="entryRemarksTableBody">
                                <!-- AJAX DATA WILL COME HERE -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="entryRemarkForm" style="display:none;">
                    <form  id="entryRemarkFormSubmit" action="{{ route("campaign.influencerEntryRemark") }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="influencerEntryRemark" class="form-label">Remark</label>
                            <textarea name="influencerEntryRemark" id="influencerRemark" class="form-control"
                                   placeholder="Enter Influencer Entry remark..." required autofocus></textarea>
                            <div class="invalid-feedback"></div>
                            <input type="hidden" name="influencerEntryRemarkInput" id="influencerEntryRemarkInput">
                            <input type="hidden" name="campaignId" id="campaignId" value="{{ $campaigns->id }}">
                            <input type="hidden" name="influencerEntryTag" id="influencerEntryTag" value="influencerEntryRemark">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" onclick="showEntryRemarkList()">Back</button>
                            <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- guest Modal --}}
<div class="modal fade" id="guestModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-people-fill"></i> Guest List
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <table id="guestTable" class="table table-bordered table-striped" style="width: 100% !important">
          <thead>
            <tr>
              <th><input type="checkbox" id="selectAll"></th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <!-- Data will load here -->
          </tbody>
        </table>
      </div>
      <input type="hidden" id="campaign_id" value="{{ $campaigns->id }}">
        <div class="modal-footer">
            <button class="btn btn-success" id="assignGuests">
                Assign to Campaign
            </button>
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
            <button class="btn btn-sm btn-primary" onclick="showAdminRemarksToGuestForm()">+ Add Remark</button>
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
        <div id="adminRemarksToGuestForm" style="display:none;">
          <form id="adminRemarksToGuestFormSubmit" action= method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Remark</label>
                <textarea name="guestRemark" class="form-control" placeholder="Enter Guest remark..." required></textarea>
            </div>
            <input type="hidden" name="campaignId" value="{{ $campaigns->id }}">
            <input type="hidden" name="adminRemarksToGuestInfluencerId" id="adminRemarksToGuestInfluencerId">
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
            <button class="btn btn-sm btn-primary" onclick="showAdminRemarksToGuestEntryForm()">+ Add Remark</button>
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
        <div id="adminRemarksToGuestEntryForm" style="display:none;">
          <form id="adminRemarksToGuestEntryFormSubmit" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Remark</label>
                <textarea name="guestRemark" class="form-control" placeholder="Enter Guest remark..." required></textarea>
            </div>
            <input type="hidden" name="campaignId" value="{{ $campaigns->id }}">
            <input type="hidden" name="adminRemarksToGuestInfluencerEntryId" id="adminRemarksToGuestInfluencerEntryId">
            <input type="hidden" value="InfluencerEntry" name="adminRemarksToGuestInfluencerEntryTag" id="adminRemarksToGuestInfluencerEntryTag">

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
      </div>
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
{{-- spinner --}}
<div id="spinner" class="spinner-border text-primary d-none" role="status">
    <span class="visually-hidden">Loading...</span>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css"/>
<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
{{-- toaster configuration --}}
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-center",
        "timeOut": "3000",
        "extendedTimeOut": "1000",
        "preventDuplicates": true,
        "newestOnTop": true
    };
</script>
{{-- script for ckeditor --}}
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
{{-- function for toogling the list to form comments --}}
<script>
    function showForm() {
        document.getElementById('commentsList').style.display = 'none';
        document.getElementById('commentForm').style.display = 'block';
    }

    function showList() {
        document.getElementById('commentsList').style.display = 'block';
        document.getElementById('commentForm').style.display = 'none';
        document.getElementById('commentFormSubmit').reset();
        // document.getElementById('dateTimeFields').style.display = 'none';
        const fields = document.getElementById("dateTimeFields");
        fields.classList.add("d-none");

    }
    // {{-- function for toogling the list to form remark --}}
    function showEntryRemarkForm() {
        document.getElementById('entryRemarkList').style.display = 'none';
        document.getElementById('entryRemarkForm').style.display = 'block';
    }
    function showEntryRemarkList() {
        document.getElementById('entryRemarkList').style.display = 'block';
        document.getElementById('entryRemarkForm').style.display = 'none';
    }
    //  function for toogling the list to form remark--}}
    function showRemarkForm() {
        document.getElementById('remarkList').style.display = 'none';
        document.getElementById('remarkForm').style.display = 'block';
    }
    function showRemarkList() {
        document.getElementById('remarkList').style.display = 'block';
        document.getElementById('remarkForm').style.display = 'none';
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('.influencerQuotebtn')) {
            let btn = e.target.closest('.influencerQuotebtn');
            let value = btn.getAttribute('data-value'); // or btn.dataset.value

            // console.log(value);
            document.getElementById('quoteInput').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.adminInfluencerQuotebtn')) {
            let btn = e.target.closest('.adminInfluencerQuotebtn');
            let value = btn.getAttribute('data-value'); // or btn.dataset.value

            document.getElementById('adminInfluencerQuoteID').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.adminInfluencerEntryQuotebtn')) {
            let btn = e.target.closest('.adminInfluencerEntryQuotebtn');
            let value = btn.getAttribute('data-value'); // or btn.dataset.value

            document.getElementById('adminInfluencerEntryQuoteID').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.adminBrandBudgetbtn')) {
            let btn = e.target.closest('.adminBrandBudgetbtn');
            let value = btn.getAttribute('data-value'); // or btn.dataset.value

            document.getElementById('adminBrandBudgetID').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.adminBrandBudgetEntrybtn')) {
            let btn = e.target.closest('.adminBrandBudgetEntrybtn');
            let value = btn.getAttribute('data-value'); // or btn.dataset.value

            document.getElementById('adminBrandBudgetEntryID').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.ourQuotebtn')) {
            let btn = e.target.closest('.ourQuotebtn');
            let value = btn.dataset.value;

            // console.log(value);
            document.getElementById('ourquoteInput').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        let btn = e.target.closest('.influencerEntryQuotebtn');
        if (btn) {
            let value = btn.dataset.value;
            // console.log(value);
            document.getElementById('quoteEntryInput').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        let btn = e.target.closest('.ourEntryQuotebtn');
        if (btn) {
            let value = btn.dataset.value;
            // console.log(value);
            document.getElementById('ourEntryQuoteInput').value = value;
        }
    });
    document.querySelectorAll('.influencerRemarkbtn').forEach(btn => {
    btn.addEventListener('click', function () {
        let value = this.dataset.value;
        // console.log(value);
        document.getElementById('influencerId').value = value;
    });
    });
    document.querySelectorAll('.influencerEntryRemarkbtn').forEach(btn => {
        btn.addEventListener('click', function () {
            let value = this.dataset.value;
            // console.log(value);
            document.getElementById('influencerEntryRemarkInput').value = value;
        });
    });
    document.addEventListener('click', function (e) {
        let btn = e.target.closest('.brandQuotebtn');
        if (btn) {
            let value = btn.dataset.value;
            // console.log(value);
            document.getElementById('brandUserId').value = value;
        }
    });
    document.addEventListener('click', function (e) {
        let btn = e.target.closest('.entryBrandQuotebtn');
        if (btn) {
            let value = btn.dataset.value;
            // console.log(value);
            document.getElementById('brandEntryUserId').value = value;
        }
    });
    // admin to guest remark model Influencer
    document.querySelectorAll('.adminRemarksToGuestbtn').forEach(btn => {
    btn.addEventListener('click', function () {
        let value = this.dataset.value;
        console.log(value);
        document.getElementById('adminRemarksToGuestInfluencerId').value = value;
    });
    });
    function showAdminRemarksToGuestForm() {
        document.getElementById('adminRemarksToGuestList').style.display = 'none';
        document.getElementById('adminRemarksToGuestForm').style.display = 'block';
    }
    function showAdminRemarksToGuestList() {
        document.getElementById('adminRemarksToGuestList').style.display = 'block';
        document.getElementById('adminRemarksToGuestForm').style.display = 'none';
        document.getElementById('adminRemarksToGuestFormSubmit').reset();
    }
    // admin to guest remark model Influencer Entry
    document.addEventListener('click', function (e) {
        let btn = e.target.closest('.adminRemarksToGuestEntrybtn');
        if (btn) {
            let value = btn.dataset.value;
            console.log(value);
            document.getElementById('adminRemarksToGuestInfluencerEntryId').value = value;
        }
    });
    function showAdminRemarksToGuestEntryForm() {
        document.getElementById('adminRemarksToGuestEntryList').style.display = 'none';
        document.getElementById('adminRemarksToGuestEntryForm').style.display = 'block';
    }
    function showAdminRemarksToGuestEntryList() {
        document.getElementById('adminRemarksToGuestEntryList').style.display = 'block';
        document.getElementById('adminRemarksToGuestEntryForm').style.display = 'none';
        document.getElementById('adminRemarksToGuestEntryFormSubmit').reset();
    }
    // {{-- script for hiding session message --}}
    setTimeout(() => {

        const alertBox = document.getElementById('sessionToast');
        alertBox.classList.add('fade-slide-out');

        setTimeout(() => {
            alertBox.classList.add('d-none');
        }, 200);

    }, 2000);
</script>
{{-- function to toogle data time --}}
<script>
  const checkbox = document.getElementById("showDateTime");
  const fields = document.getElementById("dateTimeFields");

  checkbox.addEventListener("change", function () {
    if (this.checked) {
      fields.classList.remove("d-none");
    } else {
      fields.classList.add("d-none");
    }
  });
</script>
{{-- toogle status influencer --}}
<script>
    $(document).on('change', '.toggle-status', function () {

        let checkbox = $(this);
        let id = checkbox.data('id');

        $.ajax({
            url: "{{ route('campaign.influencerUpdateStatus') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                campaignId:"{{ $campaigns->id }}"
            },
            success: function(response){
                // location.reload();
                $('#influencer-table').DataTable().ajax.reload(null, false);
            },
            error: function () {
                alert('Something went wrong');

                // revert toggle if failed
                checkbox.prop('checked', !checkbox.prop('checked'));
            }
        });

    });
</script>
{{-- toogle status influencer --}}
<script>
    $(document).on('change', '.toggle-entry-status', function () {

        let checkbox = $(this);
        let id = checkbox.data('id');

        $.ajax({
            url: "{{ route('campaign.influencerEntryUpdateStatus') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                campaignId:"{{ $campaigns->id }}"
            },
            success: function(response){
                // location.reload();
                $('#influencerEntryTable').DataTable().ajax.reload(null, false);
            },
            error: function () {
                alert('Something went wrong');

                // revert toggle if failed
                checkbox.prop('checked', !checkbox.prop('checked'));
            }
        });

    });
</script>
{{-- to load remrks according to influencer --}}
<script>
    function formatDate(date) {
        let d = new Date(date);
        return d.toLocaleString();
    }
    let remarkTable;
    let entryRemarkTable;

    let currentRemarkId = null;
    let currentRemarkType = null;

    function openRemarkModal(id, type) {
        currentRemarkId = id;
        currentRemarkType = type;

        let campaignId = $('#campaignId').val();

        if (type === 'influencer') {
            $('#influencerId').val(id);
            if (!$.fn.DataTable.isDataTable('#remarkTable')) {
                remarkTable = $('#remarkTable').DataTable({
                    processing: true,
                    destroy: true,
                    ajax: {
                        url: "{{ route('campaign.getRemarks') }}",
                        type: "GET",
                        data: function (d) {
                            d.id = currentRemarkId;
                            d.type = 'influencer';
                            d.campaign_id = campaignId;
                        }
                    },
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row) {
                                return `
                                    ${row.user?.name ?? '-'}<br>
                                    ${formatDate(row.created_at)}
                                `;
                            }
                        },
                        { data: 'comment' }
                    ],
                    order:[[0,'desc']],
                });
            } else {
                remarkTable.ajax.reload();
            }
        } else {
            $('#influencerEntryRemarkInput').val(id);

            if (!$.fn.DataTable.isDataTable('#entryRemarkTable')) {
                entryRemarkTable = $('#entryRemarkTable').DataTable({
                    processing: true,
                    destroy: true,
                    ajax: {
                        url: "{{ route('campaign.getRemarks') }}",
                        type: "GET",
                        data: function (d) {
                            d.id = currentRemarkId;
                            d.type = 'entry';
                            d.campaign_id = campaignId;
                        }
                    },
                    columns: [
                        {
                            data: null,
                            render: function (data, type, row) {
                                return `
                                    ${row.user?.name ?? '-'}<br>
                                    ${formatDate(row.created_at)}
                                `;
                            }
                        },
                        { data: 'comment' }
                    ],
                    order:[[0,'desc']],
                });
            } else {
                entryRemarkTable.ajax.reload();
            }
        }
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
{{-- script for loading data through data tables --}}
<script>
    let selectedEmails = [];
    let commentsTable;
    let userRole = "{{ auth()->user()->role }}";
    // alert(userRole);
    let campaignId = "{{ $campaigns->id }}";
    $(document).ready(function () {
        commentsTable = $('#commentsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('campaign.getComments', $campaigns->id) }}",
            columns: [
                {
                    data: 'users.name',
                    defaultContent: 'Unknown User',
                    render: function (data, type, row) {
                        let name = data || 'Unknown User';
                        let date = new Date(row.created_at);
                        return `${name}<br>${date.toLocaleString()}`;
                    }
                },
                {
                    data: 'comment'
                },
                {
                    data: 'reminder'
                }
            ],
            order:[[2,'asc']],
        });
        let influencerTable = $('#influencer-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],

            ajax: {
                url: "{{ route('campaign.getInfluencerDataList') }}",
                type: "GET",
                data: function (d) {
                    d.campaign_id = campaignId;
                }
            },

            columns: [
                { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false },
                { data: 'influencers.name', name: 'influencers.name', orderable: true},
                { data: 'influencers.email', name: 'influencers.email', orderable: true },
                { data: 'influencers.contact_mobile', name: 'influencers.contact_mobile', orderable: true },
                { data: 'influencers.insta_followers', name: 'influencers.insta_followers', orderable: true },
                // { data: 'our_quote' },
                {
                    data: 'influencer_quote',
                    name: 'campaign_influencers.influencer_quote',
                    visible: ['admin', 'subadmin','BA'].includes(userRole),
                    orderable: true
                },
                {
                    data: 'admin_influencer_quote',
                    name: 'campaign_influencers.admin_influencer_quote',
                    visible: ['admin', 'guest', 'sales','BA'].includes(userRole.trim()),
                    orderable: true
                },
                {
                    data: 'admin_brand_budget',
                    name: 'campaign_influencers.admin_brand_budget',
                    visible: ['admin', 'subadmin','BA'].includes(userRole),
                    orderable: true
                },
                {
                    data: 'brand_budget',
                    name: 'campaign_influencers.brand_budget',
                    visible: ['admin', 'guest', 'sales','BA'].includes(userRole),
                    orderable: true
                },
                {
                    data: 'store_by',
                    name: 'users.name',
                    searchable: true,
                    orderable: true,
                    render: function (data, type, row) {
                                return `
                                    ${row.store_by ?? '-'}<br>
                                    ${row.created_at ? new Date(row.created_at).toLocaleString() : '-'}
                                `;
                            }
                },
                { data: 'status', orderable: false, searchable: false },
                { data: 'action', orderable: false, searchable: false }
            ],
            responsive: true,
            pageLength: 5,
            lengthMenu: [[5,10, 25, 50, 100], [5,10, 25, 50, 100]],
        });

         let influencerEntryTable = $('#influencerEntryTable').DataTable({
            processing: true,
            serverSide: true,
            order: [],

            ajax: {
                url: "{{ route('campaign.getInfluencerEntryDataList') }}",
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

            columns: [
                { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false },
                { data: 'influencer_entry.name', name: 'influencer_entry.name', orderable: true },
                { data: 'influencer_entry.email', name: 'influencer_entry.email', orderable: true },
                { data: 'influencer_entry.contact_mobile', name: 'influencer_entry.contact_mobile', orderable: true },
                { data: 'influencer_entry.insta_followers', name: 'influencer_entry.insta_followers', orderable: true },
                // { data: 'our_quote' },
                {
                    data: 'influencer_quote',
                    name: 'campaign_influencers.influencer_quote',
                    visible: ['admin', 'subadmin','BA'].includes(userRole),
                    orderable: true
                },
                {
                    data: 'admin_influencer_quote',
                    name: 'campaign_influencers.admin_influencer_quote',
                    visible: ['admin', 'guest', 'sales','BA'].includes(userRole),
                    orderable: true
                },
                {
                    data: 'admin_brand_budget',
                    name: 'campaign_influencers.admin_brand_budget',
                    visible: ['admin', 'subadmin','BA'].includes(userRole)
                    ,orderable: true
                },
                {
                    data: 'brand_budget',
                    name: 'campaign_influencers.brand_budget',
                    visible: ['admin', 'guest', 'sales','BA'].includes(userRole)
                    ,orderable: true
                },
                {
                    data: 'store_by',
                    name: 'users.name',
                    orderable: true,
                    render: function (data, type, row) {
                        return `
                            ${row.store_by || '-'}<br>
                            ${row.created_at ? new Date(row.created_at).toLocaleString() : '-'}
                        `;
                    }
                 },
                { data: 'status', orderable: false, searchable: false },
                { data: 'action', orderable: false, searchable: false }
            ],
            responsive: true,
            pageLength: 5,
            lengthMenu: [[5,10, 25, 50, 100], [5,10, 25, 50, 100]],
        });
    });
</script>
{{-- script for sending data through ajax --}}
<script>
    $(document).ready(function () {
        // campaign comments submit
        $('#commentFormSubmit').on('submit', function (e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');
            let formData = form.serialize();

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                success: function (response) {
                    if(!response.status){
                        alert(response.message);
                    }else{
                        form[0].reset();
                        commentsTable.ajax.reload(null, false);
                        showList();
                        $('#dateTimeFields').addClass('d-none');
                        $('input[type="checkbox"]').prop('checked', false);
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });
        });
        // remarks submit
        $('#remarkFormSubmit').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let formData = form.serialize();

            let influencerId = $('#influencerId').val();
            let campaignId = $('input[name="campaignId"]').val();

            $.ajax({
                url: form.attr('action'),
                type: "POST",
                data: formData,
                success: function (response) {
                    form[0].reset();
                    openRemarkModal(influencerId, 'influencer');
                    showRemarkList();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });
        });

        $('#entryRemarkFormSubmit').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let formData = form.serialize();

            let influencerEntryId = $('#influencerEntryRemarkInput').val();
            let campaignId = $('#campaignId').val();

            $.ajax({
                url: form.attr('action'),
                type: "POST",
                data: formData,
                success: function (response) {
                    form[0].reset();
                    openRemarkModal(influencerEntryId, 'entry');
                    showEntryRemarkList();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });
        });
        // admin to guest remark submit
        $('#adminRemarksToGuestFormSubmit').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let formData = form.serialize();

            let influencerEntryId = $('#influencerEntryRemarkInput').val();
            let influencerEntryTag = $('adminRemarksToGuestInfluencerEntryTag').val();
            let campaignId = $('#campaignId').val();

            $.ajax({
                url: "{{ route('campaign.adminGuestRemark') }}",
                type: "POST",
                data: formData,
                beforeSend: function() {
                    $("#spinner").show();
                },
                success: function (response) {
                    form[0].reset();
                    adminRemarksToGuestTable.ajax.reload(null, false);
                    showAdminRemarksToGuestList();
                },
                compelete: function() {
                    $("#spinner").hide();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });
        });
        $('#adminRemarksToGuestEntryFormSubmit').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let formData = form.serialize();

            let influencerEntryId = $('#adminRemarksToGuestInfluencerEntryId').val();
            let influencerEntryTag = $('adminRemarksToGuestInfluencerEntryTag').val();
            let campaignId = $('#campaignId').val();

            $.ajax({
                url: "{{ route('campaign.adminGuestRemark') }}",
                type: "POST",
                data: formData,
                success: function (response) {
                    form[0].reset();
                    adminRemarksToGuestEntryTable.ajax.reload(null, false);
                    showAdminRemarksToGuestEntryList();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Something went wrong!');
                }
            });
        });
    });
    $(document).on('change', '.select-user-checkbox', function () {

        let userId = $(this).data('id');
        let isSelected = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('campaign.user.select') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                user_id: userId,
                campaign_id: "{{ $campaigns->id }}",
                is_selected: isSelected
            },
            success: function(response) {
                $('#influencer-table').DataTable().ajax.reload(null , false);
                $('#influencerEntryTable').DataTable().ajax.reload(null , false);
                // console.log(response.message);
            },
            error: function(xhr) {
                alert('Something went wrong!');
            }
        });

    });
    // brand budget
    $(document).on('submit', '#brandQuoteModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.influencerQuote") }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#brandQuoteModal').modal('hide');
                form[0].reset();
                $('#influencer-table').DataTable().ajax.reload(null , false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
        });
    });
    // entry brand budget
    $(document).on('submit', '#entryBrandQuoteModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.ourQuote") }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#entryBrandQuoteModal').modal('hide');
                form[0].reset();
                $('#influencerEntryTable').DataTable().ajax.reload(null, false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
        });
    });
    // influencerQuoteModal
    $(document).on('submit', '#influencerQuoteModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.influencerQuote") }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#influencerQuoteModal').modal('hide');
                form[0].reset();
                $('#influencer-table').DataTable().ajax.reload(null , false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
        });
    });
    // influencerQuoteModal
    $(document).on('submit', '#influencerEntryQuoteModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.ourQuote") }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#influencerEntryQuoteModal').modal('hide');
                form[0].reset();
                $('#influencerEntryTable').DataTable().ajax.reload(null, false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
        });
    });
    // adminInfluencerQuoteModal
    $(document).on('submit', '#adminInfluencerQuoteModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.adminInfluencerQuote") }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#adminInfluencerQuoteModal').modal('hide');
                form[0].reset();
                $('#influencer-table').DataTable().ajax.reload(null , false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
        });
    });
    // adminInfluencerEntryQuoteModal
    $(document).on('submit', '#adminInfluencerEntryQuoteModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.adminInfluencerQuote") }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#adminInfluencerEntryQuoteModal').modal('hide');
                form[0].reset();
                $('#influencerEntryTable').DataTable().ajax.reload(null, false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
        });
    });
    // adminBrandBudgetModal
    $(document).on('submit', '#adminBrandBudgetModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.adminBrandBudget") }}",
            type: 'POST',
            data: formData,
            success: function (response) {
                $('#adminBrandBudgetModal').modal('hide');
                form[0].reset();
                $('#influencer-table').DataTable().ajax.reload(null , false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
        });
    });
    // adminBrandBudgetEntryModal
    $(document).on('submit', '#adminBrandBudgetEntryModal form', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        // Reset validation
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: "{{ route("campaign.adminBrandBudget") }}",
            type: 'POST',
            data: formData,
            beforeSend: function () {
                $("#spinner").removeClass("d-none");
                $("#saveBtn").prop("disabled", true);
            },
            success: function (response) {
                $('#adminBrandBudgetEntryModal').modal('hide');
                form[0].reset();
                $('#influencerEntryTable').DataTable().ajax.reload(null, false);
                toastr.success(response.message || "Quote saved successfully!");
            },
            error: function (xhr) {

                // Hide loader
                $("#spinner").hide();

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, value) {
                        let input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(value[0]);
                    });
                }else{
                    toastr.error("An error occurred while saving the quote. Please try again.");
                }
            },
            complete: function () {
                $("#spinner").addClass("d-none");
                $("#saveBtn").prop("disabled", false);
            }
        });
    });
</script>
{{-- guest scripts --}}
<script>
    let selectedGuests = [];
    // let campaignId = '';

    $(document).ready(function () {
        // console.log('Document ready fired');
        campaignId = $('#campaign_id').val();
        let table = $('#guestTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('guests.list') }}",
                data: function (d) {
                    d.campaign_id = campaignId;
                }
            },
            columns: [
                {
                    data: 'id',
                    render: function (data, type, row) {
                        let checked = row.is_assigned ? 'checked' : '';
                        return `<input type="checkbox" class="guest-check" value="${data}" ${checked}>`;
                    },
                    orderable: false,
                    searchable: false
                },
                { data: 'name' },
                { data: 'email' },
                { data: 'mobile_no' },
                { data: 'action', orderable: false, searchable: false,visible: false },
            ]
        });
        // Sync already checked guests on load
        table.on('draw', function () {
            $('.guest-check:checked').each(function () {
                let id = $(this).val();
                if (!selectedGuests.includes(id)) {
                    selectedGuests.push(id);
                }
            });
        });
        // Select all (FIXED CLASS)
        $('#selectAll').on('click', function () {
            let isChecked = this.checked;

            $('.guest-check').each(function () {
                $(this).prop('checked', isChecked);

                let id = $(this).val();

                if (isChecked) {
                    if (!selectedGuests.includes(id)) {
                        selectedGuests.push(id);
                    }
                } else {
                    selectedGuests = [];
                }
            });
        });
        // Track selection
        $(document).on('change', '.guest-check', function () {
            let id = $(this).val();

            if ($(this).is(':checked')) {
                if (!selectedGuests.includes(id)) {
                    selectedGuests.push(id);
                }
            } else {
                selectedGuests = selectedGuests.filter(g => g != id);
            }
        });
    });
    // Assign Guests
    $('#assignGuests').on('click', function () {
        if (selectedGuests.length === 0) {
            alert("Please select at least one guest");
            return;
        }
        $.ajax({
            url: '/assign-guests',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                guests: selectedGuests,
                campaign_id: campaignId
            },
            success: function () {
                alert('Guests assigned successfully');
                $('#guestModal').modal('hide');
            },
            error: function () {
                alert('Something went wrong');
            }
        });
    });
</script>
{{-- guest to admin remarks show --}}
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
{{-- script for removing influencers from main list --}}
<script>
    $(document).on('click', '#influencerRemovebtn', function () {
        let id = $(this).data('value');
        $.ajax({
            url: "{{ route('campaign.users.removeInfluencerFromMainList') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                type: 'influencer',
                campaignId: campaignId,
            },
            beforeSend: function() {
                $("#spinner").show();
            },
            success: function (response) {
                if(response.success){
                    $('#influencer-table').DataTable().ajax.reload(null , false);
                    toastr.success(response.message || "Influencer removed successfully!");
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                toastr.error("An error occurred while removing the influencer. Please try again.");
            },
            compelete: function() {
                $("#spinner").hide();
            },
        });
    });
    $(document).on('click', '#influencerEntryRemovebtn', function () {
        let id = $(this).data('value');
        $.ajax({
            url: "{{ route('campaign.users.removeInfluencerFromMainList') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                type: 'influencerEntry',
                campaignId: campaignId,
            },
            beforeSend: function() {
                $("#spinner").show();
            },
            success: function (response) {
                if(response.success){
                    $('#influencerEntryTable').DataTable().ajax.reload();
                    toaster.success(response.message || "Influencer Entry removed successfully!");
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                toastr.error("An error occurred while removing the influencer entry. Please try again.");
            },
            complete: function() {
                $("#spinner").hide();
            },
        });
    });
</script>
{{-- mail sending ajax --}}
<script>
    // collect emails on checkbox change

    function collectAllEmails() {
        selectedEmails = [];

        $('.user-email').each(function () {
            const email = $(this).text().trim();

            if (email && email !== '-') {
                selectedEmails.push(email);
            }
        });

        // console.log("All Emails:", selectedEmails);
    }

    // run on page load
    $(document).ready(function () {
        collectAllEmails();
    });

    /* =========================
    FORM SUBMIT
    ========================= */
    $('#message-form').on('submit', function(e) {
        e.preventDefault();

        if (selectedEmails.length === 0) {
            alert("No users selected!");
            return;
        }

        var formData = {
            _token: $('input[name="_token"]').val(),
            subject: $('#subject').val(),
            message: $('#message').val(),
            emails: selectedEmails
        };

        console.log("FINAL DATA:", formData);

        $.ajax({
            url: "{{ route('campaign.user.sendCampaignInfluencerEntryMail') }}",
            type: "POST",
            data: formData,
            dataType: "json",

            beforeSend: function(){
                $('#mailLoader').show();
            },

            success: function(response) {
                if (response.success) {

                    alert(response.message || "Mail sent!");

                    $('#message-form')[0].reset();
                    $('#exampleModal').modal('hide');

                    // reset
                    selectedEmails = [];
                    $('.select-user-checkbox').prop('checked', false);

                } else {
                    alert(response.message);
                }
            },

            error: function(xhr) {
                let msg = xhr.responseJSON?.message || "Server error";
                alert("Error: " + msg);
                console.error(xhr);
            },

            complete: function(){
                $('#mailLoader').hide();
            }
        });
    });
</script>
{{-- script for loading price log datatables --}}
<script>
    let id = null;
    let influencerId = null;
    let tag = null;
    let priceLogTable = null;

    $(document).on('click', '.openCampaignPriceLog', function () {

        id = $(this).data('campaign-id');
        influencerId = $(this).data('influencer-id');
        tag = $(this).data('tag');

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
                    d.influencerId = influencerId;
                    d.tag = tag;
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
