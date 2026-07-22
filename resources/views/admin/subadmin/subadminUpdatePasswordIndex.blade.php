@extends('admin.layouts.app')
@section('title', 'Update Sub Admin')
@section('content')

{{-- <h2>Update Sub Admin</h2> --}}
@include('partials.breadcrumb',['title'=>'Update Sub Admin'])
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
    <ul class="mb-0">
        {{ session('success') }}
    </ul>
</div>
@endif
<div class="container-lg mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-dark">
                <i class="bi bi-pencil-square"></i> Update SubAdmin
            </h5>
            <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back
            </a>
        </div>
        <div class="card-body">
            <form method="POST" id="UpdateForm" action="{{ route('subadmin.influencers.subadmin.change-password',$user->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="form-control">
                    {{-- <div class="invalid-feedback">Password doesn't match</div> --}}
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" class="form-control">
                    {{-- <div class="invalid-feedback">Password doesn't match</div> --}}
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" id="role" class="form-select">
                        <option value="subadmin" {{ old('role',$user->role) == 'subadmin' ? 'selected' : '' }}>
                            Subadmin
                        </option>
                        <option value="sales" {{ old('role',$user->role) == 'sales' ? 'selected' : '' }}>
                            Sales
                        </option>

                        <option value="BA" {{ old('role',$user->role) == 'BA' ? 'selected' : '' }}>
                            BA
                        </option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="newpass">New Password</label>
                    <div class="d-flex align-items-center">
                        <input type="password" id="passwordInput" name="newpass" class="form-control">
                        <span class="input-group-text" name="togglePassword" id="togglePassword" style="cursor: pointer;">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                    {{-- <div class="invalid-feedback">Old Password doesn't match</div> --}}
                </div>

                <div class="mb-3">
                    <label class="form-label" for="newpass">Confirm Password</label>
                    <input type="password" name="confirmpass" class="form-control">
                    <div class="invalid-feedback">New password and confirm password do not match.</div>
                </div>

                <div class="d-flex justify-content-between">
                    <x-update-button message="Are you sure you want to update the record?">
                        Update
                    </x-update-button>
                    {{-- <button onclick="history.back()" class="btn btn-secondary">
                        ← Back
                    </button> --}}
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/confirm-update.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {

    $('#changePasswordForm').on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('subadmin.influencers.subadmin.change-password.update',$user->id) }}",
            type: "POST",
            data: formData,
            success: function (response) {
                if (response.status === true) {
                    alert(response.message);
                    $('#changePasswordForm')[0].reset();
                } else {
                    alert(response.message);
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = '';
                    $.each(errors, function (key, value) {
                        errorMsg += value[0] + "\n";
                    });
                    alert(errorMsg);
                } else {
                    alert("Something went wrong. Please try again.");
                }
            }
        });
    });

});
</script>
{{-- password toogle --}}
<script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#passwordInput');

    togglePassword.addEventListener('click', function () {
    // Toggle the type attribute
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);

    // Toggle the eye icon
    this.querySelector('i').classList.toggle('bi-eye');
    this.querySelector('i').classList.toggle('bi-eye-slash');
    });
</script>

@endsection
