<style>
.user-row {
    transition: 0.2s ease;
    background: #fff;
}
.user-row:hover {
    background: #f8f9fa;
    border-color: #0d6efd;
}
.user-list::-webkit-scrollbar {
    width: 6px;
}
.user-list::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}
</style>

<div class="user-select-wrapper">
    <div class="user-list" style="max-height: 350px; overflow-y: auto;">

        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th style="width:40px;"></th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Followers Range</th>
                    <th>Budget Range</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr class="user-row">
                        <td>
                            <input class="form-check-input user-checkbox"
                                   type="checkbox"
                                   value="{{ $user->id }}"
                                   id="user{{ $user->id }}"
                                   {{ in_array($user->id, $selectedUsers ?? []) ? 'checked' : '' }}>
                        </td>

                        <td class="fw-semibold text-dark">
                            {{ $user->name ?? '-' }}
                        </td>

                        <td class="text-muted">
                            {{ $user->email ?? '-' }}
                        </td>

                        <td>
                            {{ $user->insta_followers ?? '-' }}
                        </td>

                        <td>
                            {{ $stringCamaignbudget ?? '-' }}
                        </td>
                         <td class="d-flex gap-2 align-items-center" style="height: 4rem">
                            <a href="{{ route('admin.influencers.show', $user->id) }}"
                            class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" target="_blank"><i class="bi bi-eye"></i> View</a>
                            @if(in_array($user->id, $selectedUsers ?? []))
                                <button class="btn btn-danger btn-sm remove-influencer" data-id="{{ $user->id }}">Remove</button>
                            @endif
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

    </div>
</div>
