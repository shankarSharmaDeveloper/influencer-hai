@extends('admin.layouts.app')
@section('title', 'Influencer Details')
@section('content')
@include('partials.breadcrumb' , ['title'=>'Influencer Details'])

<div class="container mt-4">
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Influencer Details</h4>
            <div>
            @admin
            <a href="{{ route('influencer-entry.influencers.edit', $influencer->id) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-pencil-square"></i>Edit
            </a>
            @endadmin
            <a href="javascript:history.back()" class="btn btn-light btn-sm">
                ← Back to List
            </a>
            </div>
        </div>

        <div class="card-body">

            {{-- BASIC DETAILS --}}
            <h5 class="text-primary mb-3">Basic Information</h5>
            <div class="row">
                @foreach ([
                    'name' => 'Name',
                    'email' => 'Email',
                    // 'contact_mobile' => 'Contact Mobile',
                    // 'contact_country_code' => 'Contact Code',
                    // 'whatsapp' => 'WhatsApp Number',
                    // 'whatsapp_country_code' => 'Whatsapp Code',
                    'interested_in' => 'Interested In'
                ] as $field => $label)
                    <div class="col-md-4 mb-3">
                        <small class="text-muted fw-semibold">{{ $label }}</small>
                        <div class="fw-semibold">{{ $influencer->$field ?? '-' }}</div>
                    </div>
                @endforeach
                 @if(!empty($influencer->contact_mobile))
                 <div class="col-md-4 mb-3">
                    <small class="text-muted fw-semibold">Contact Mobile </small>
                    <div class="d-flex">
                        @if(!empty($influencer->contact_country_code))
                            <div class="fw-semibold">{{ "+".$influencer->contact_country_code."-" ?? '-' }}</div>
                        @endif
                            <div class="fw-semibold">{{ $influencer->contact_mobile ?? '-' }}</div>
                        </div>
                </div>
                @else
                <div class="col-md-4 mb-3">
                    <small class="text-muted fw-semibold">Contact Mobile </small>
                    <div>-</div>
                </div>
                @endif
                @if(!empty($influencer->whatsapp))
                <div class="col-md-4 mb-3">
                    <small class="text-muted fw-semibold">WhatsApp Number</small>
                    <div class="d-flex">
                    @if(!empty($influencer->whatsapp_country_code))
                        <div class="fw-semibold">{{ "+".$influencer->whatsapp_country_code."-" ?? '-' }}</div>
                    @endif
                        <div class="fw-semibold">{{ $influencer->whatsapp ?? '-' }}</div>
                    </div>
                </div>
                @else
                <div class="col-md-4 mb-3">
                    <small class="text-muted fw-semibold">WhatsApp Number </small>
                    <div>-</div>
                </div>
                @endif
            </div>

            <hr>

            {{-- SOCIAL LINKS --}}
            <h5 class="text-primary mb-3">Social Profiles</h5>
            <div class="row">
                @foreach ([
                    'instagram' => 'Instagram',
                    'insta_followers' => 'Instagram Followers',
                    'youtube' => 'YouTube',
                    'yt_subscribers' => 'YouTube Subscribers',
                    'facebook' => 'Facebook',
                    'fb_followers' => 'Facebook Followers',
                    'twitter' => 'Twitter / X',
                    'tw_followers' => 'Twitter Followers',
                    'linkedin' => 'LinkedIn',
                    'other_social' => 'Other',
                    'other_followers' => 'Other Followers'
                ] as $field => $label)
                    <div class="col-md-6 mb-3">
                        <small class="text-muted fw-semibold">{{ $label }}</small>
                        <div class="col-md-6 mb-3">
                            @if(!empty($influencer->{$field}))
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    {{-- <a href="{{ $influencer->{$field} }}"
                                    target="_blank"
                                    class="text-decoration-none">
                                    {{ $influencer->{$field} }}
                                    </a> --}}
                                    <a href="
                                    @php
                                        $value = $influencer->{$field};

                                        $socialBases = [
                                            'instagram' => 'https://www.instagram.com/',
                                            'youtube' => 'https://www.youtube.com/',
                                            'facebook' => 'https://www.facebook.com/',
                                            'twitter' => 'https://www.twitter.com/',
                                            'linkedin' => 'https://www.linkedin.com/',
                                        ];

                                        if (isset($socialBases[$field]) && !preg_match('/^https?:\/\//', $value)) {
                                            $value = $socialBases[$field] . $value;
                                        }
                                    @endphp
                                    {{ $value }}"
                                    target="_blank"
                                    class="text-decoration-none">
                                        {{ $influencer->{$field} }}
                                    </a>
                                </div>
                            @else
                                <span class="text-muted fw-semibold">—</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <hr>

            {{-- PERSONAL DETAILS --}}
            <h5 class="text-primary mb-3">Personal Details</h5>
            <div class="row">
                @if ($influencer->niche)
                    @php
                        $niches = explode('||',$influencer->niche)
                    @endphp
                    <div class="col-md-3 mb-3">
                        <small class="text-muted fw-semibold">Niches</small>
                        <ul>
                            @foreach ($niches as $niche )
                            <li>{{ $niche }}</li>
                            @endforeach
                        </ul>
                    </div>
                @else
                 <div class="col-md-3 mb-3">
                    <div class="row">
                        <small class="text-muted fw-semibold">Niches</small>
                        <span>-</span>
                    </div>
                 </div>
                @endif
                @foreach ([
                    'age' => 'Age',
                    'gender' => 'Gender',
                    'city' => 'City',
                    'state' => 'State',
                    'country' => 'Country',
                    'language' => 'Language'
                ] as $field => $label)
                    <div class="col-md-3 mb-3">
                        <small class="text-muted fw-semibold">{{ $label }}</small>
                        <div class="fw-semibold">{{ $influencer->$field ?? '—' }}</div>
                    </div>
                @endforeach
            </div>

            <hr>

            {{-- COMMERCIAL RATES --}}
            <h5 class="text-primary mb-3">Commercial Rates</h5>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <tbody>
                        @foreach ([
                            'currency' => 'Accepts',
                            'reel_commercial' => 'Reel',
                            'integrated_commercial' => 'Integrated',
                            'dedicated_commercial' => 'Dedicated',
                            'story_commercial' => 'Story',
                            'static_commercial' => 'Static',
                            'linkedin_commercial' => 'LinkedIn',
                            'facebook_commercial' => 'Facebook',
                            'twitter_commercial' => 'Twitter'
                        ] as $field => $label)
                            <tr>
                                <th width="40%" class="fw-semibold">{{ $label }}</th>
                                <td>{{ $influencer->$field ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <hr>

            {{-- UGC & VIDEO --}}
            <h5 class="text-primary mb-3">UGC & Preferences</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <small class="text-muted fw-semibold fw-semibold">UGC Creator</small><br>
                    <span class="badge bg-{{ $influencer->ugc_creator == 'Yes' ? 'success' : 'secondary' }}">
                        {{ $influencer->ugc_creator }}
                    </span>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted fw-semibold">Video Editing</small><br>
                    <span class="badge bg-{{ $influencer->video_editing == 'Yes' ? 'success' : 'secondary' }}">
                        {{ $influencer->video_editing }}
                    </span>
                </div>

                <div class="col-md-12 mb-3">
                    <small class="text-muted fw-semibold">Managed By</small>
                    <div class="fw-semibold">{{ $influencer->managed_by }}</div>
                    @if($influencer->managed_by == 'Talent_Agency')
                    <small class="text-muted fw-semibold">Agency Details</small>
                    <div class="col-md-6 d-flex gap-5">
                        <div>
                        <small class="text-muted fw-semibold">Name</small>
                        <div class="fw-semibold">{{ $influencer->manager_name }}</div>
                        </div>
                        <div>
                        <small class="text-muted fw-semibold">Mobile</small>
                        <div class="fw-semibold">{{ $influencer->manager_mobile }}</div>
                        </div>
                        <div>
                        <small class="text-muted fw-semibold">Website</small>
                        <div class="fw-semibold">{{ $influencer->manager_website }}</div>
                        </div>
                    </div>
                    @endif
                    @if($influencer->managed_by == 'Personal_Manager')
                    <small class="text-muted fw-semibold">Manager Details</small>
                    <div class="col-md-6 d-flex gap-5">
                        <div>
                        <small class="text-muted fw-semibold">Name</small>
                        <div class="fw-semibold">{{ $influencer->manager_name }}</div>
                        </div>
                        <div>
                        <small class="text-muted fw-semibold">Mobile</small>
                        <div class="fw-semibold">{{ $influencer->manager_mobile }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <hr>

            {{-- UGC CONTRACTS --}}
            <h5 class="text-primary mb-3">UGC Contracts</h5>
            @if($digitalAds->isNotEmpty())
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Duration</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($digitalAds as $ad)
                            <tr>
                                <td>{{ $ad->name }}</td>
                                <td class="text-end">₹{{ number_format($ad->amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted fw-semibold">—</p>
            @endif

            <hr>

            {{-- EXTRA INFO --}}
            <div class="row">
                <div class="col-md-4">
                    <small class="text-muted fw-semibold">Pets</small>
                    <div>{{ $influencer->pet_type ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted fw-semibold">Can Shoot With</small>
                    <div>{{ $influencer->ugc_shoot_type ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted fw-semibold">Shoot Type</small>
                    <div>{{ $influencer->shoot_type ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted fw-semibold">Tools</small>
                    <div>{{ $influencer->tools ?? '—' }}</div>
                </div>
            </div>

            <hr>

            {{-- MESSAGE --}}
            <h5 class="text-primary mb-2">Message</h5>
            <p class="text-muted fw-semibold">{{ $influencer->message ?? '—' }}</p>

            <hr>
            <div class="row justify-content-between p-2">
            {{-- SUBMISSION --}}
            <small class="text-muted fw-semibold mb-3">
                Submitted on {{ $influencer->created_at->format('d M, Y h:i A') }}
            </small>
            {{-- <a href="{{ url()->previous() }}" class="btn btn-light btn-sm back-btn">
                ← Back to List
            </a> --}}
            <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back to List
            </a>
        </div>
        </div>
    </div>
</div>
@endsection
