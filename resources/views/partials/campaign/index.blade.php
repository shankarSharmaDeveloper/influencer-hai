@php
    require_once app_path('Helpers/HasPermission.php');
@endphp
<style>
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
<div id="category-table-container">
    @if($campaigns->isEmpty())
        <div class="text-center py-5 text-muted">
            No categories found.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Campaign Name</th>
                        <th>Email</th>
                        <th>Brand / Client Name</th>
                        <th>Contact Person</th>
                        <th>What's Up</th>
                        <th>Website</th>
                        <th>Platform</th>
                        <th>Budget Range</th>
                        <!-- <th>Campaign Goal / Objective</th> -->
                        <!-- <th>Target Region / City</th> -->
                        <!-- <th>Created At</th> -->
                        {{-- @admin --}}
                        <th class="text-center">Actions</th>
                        {{-- @endadmin --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach($campaigns as $campaign)
                        <tr>
                            @if(hasModulePermission([53]))
                            <td>{{ $campaign->camaping_name ?? "-"}}</td>
                            @else
                            <td>-</td>
                            @endif
                            @if(hasModulePermission([54]))
                            <td>{{ $campaign->email }}</td>
                            @else
                            <td>-</td>
                            @endif
                            @if(hasModulePermission([55]))
                            <td>{{ $campaign->brand_client_name }}</td>
                            @else
                            <td>-</td>
                            @endif
                            <td>{{ $campaign->contact_person }}</td>
                            @if(hasModulePermission([56]))
                            <td>{{ $campaign->whats_up }}</td>
                            @else
                            <td>-</td>
                            @endif
                            <td>{{ \Illuminate\Support\Str::limit(parse_url($campaign->website, PHP_URL_HOST) ?: $campaign->website ?? '', 11, '...') }}</td>
                            @if(hasModulePermission([57]))
                            <td>{{ \Illuminate\Support\Str::limit($campaign->platform_type ?? '', 11, '...') }}</td>
                            @else
                            <td>-</td>
                            @endif
                            @if(hasModulePermission([58]))
                            <td>{{ \Illuminate\Support\Str::limit($campaign->budget_range ?? '', 5, '...') }}</td>
                            @else
                            <td>-</td>
                            @endif
                            <!-- <td>{{ \Illuminate\Support\Str::limit($campaign->campagin_goal ?? '', 10, '...') }}</td> -->
                            <!-- <td>{{ $campaign->target_region_city }}</td> -->
                            <!-- <td>{{ $campaign->created_at->format('d M Y H:i') }}</td> -->
                            {{-- @admin --}}
                            <td class="d-flex gap-1" style="padding: 1rem">
                                @if(hasModulePermission([44]))
                                <a href="{{ route('campaign.campaigns.show', $campaign->id) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" title="View" target="_blank"><i class="bi bi-eye"></i> </a>
                                @endif
                                @if(hasModulePermission([42]))
                                <a href="{{ route('campaign.campaigns.edit', $campaign->id) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1" title="Edit"> <i class="bi bi-pencil-square text-white"></i> </a>
                                @endif
                                @if(hasModulePermission([50]))
                                <button type="button"
                                        class="btn btn-sm btn-info"
                                        data-bs-toggle="modal"
                                        data-bs-target="#userModal"
                                        data-campaign-id="{{ $campaign->id }}" title="Campaign Influencers Entry">
                                        <i class="bi bi-person-check text-white"></i>
                                </button>
                                @endif
                                @if(hasModulePermission([49]))
                                <button type="button"
                                        class="btn btn-sm btn-brand-emerald"
                                        data-bs-toggle="modal"
                                        data-bs-target="#influencerUserModal"
                                        data-campaign-id="{{ $campaign->id }}" title="Campaign Influencers">
                                        <i class="bi bi-person-lock text-white"></i>
                                </button>
                                @endif
                                @admin
                                <button type="button"
                                        class="btn btn-sm btn-brand-mocha"
                                        data-bs-toggle="modal"
                                        data-bs-target="#subAdminUserModal"
                                        data-campaign-id="{{ $campaign->id }}" title="SubAdmin">
                                        <i class="bi bi-person-lines-fill text-white"></i>
                                </button>
                                @endadmin
                            </td>
                            {{-- @endadmin --}}
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- <div class="d-flex justify-content-center mt-4">
            {{ $categories->links() }}
        </div> --}}
    @endif
</div>
