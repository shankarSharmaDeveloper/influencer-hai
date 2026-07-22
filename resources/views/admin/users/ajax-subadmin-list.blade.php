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
                    <th>Role</th>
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
                         <td class="fw-semibold">
                            {{ $user->role ?? '-' }}
                        </td>
                        @if(in_array($user->id, $selectedUsers ?? []))
                            <td>
                                <button class="btn btn-danger btn-sm remove-user" data-id="{{ $user->id }}">Remove</button>
                            </td>
                        @else
                            <td> </td>
                        @endif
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
