@extends('admin.layouts.app')
@section('title', 'Add Sub Admin')
@section('content')

<h2>Add Sub Admin</h2>
@include('partials.breadcrumb',['title'=>'Add Sub Admin'])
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
<div class="container-lg mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-dark">
                <i class="bi bi-pencil-square"></i> Add SubAdmin
            </h5>
            <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
                ← Back
            </a>
        </div>
        <form method="POST" id="UpdateForm" action="{{ route('subadmin.influencers.subadmin.store') }}">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="name">Name</label>
                    <input type="text" name="name" class="form-control" required>
                    <div class="invalid-feedback">Name must be filled</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" class="form-control" required>
                    <div class="invalid-feedback">Email must be filled</div>
                </div>
                <div class="mb-3">
                    <label for="sales" class="form-label">Sales</label>
                    <select name="role" id="role" class="form-select">
                        <option value="subadmin" selected>Subadmin</option>
                        <option value="sales">Sales</option>
                        <option value="BA">BA</option>
                    </select>
                </div>
                {{-- <div class="mb-3">
                    <label class="form-label" for="role">Role</label>
                    <input type="text" class="form-control" name="role" value="subadmin" disabled>
                </div> --}}
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <div class="d-flex align-items-center">
                        <input type="password" name="password" id="passwordInput" class="form-control" required>
                        <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                    <div class="invalid-feedback">Password must be filled</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="confirmpass">Confirm Password</label>
                    <input type="password" name="confirmpass" class="form-control" required>
                    <div class="invalid-feedback">Password and confirm password dosen't match</div>
                </div>
                <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success">Submit</button>
                {{-- <button onclick="history.back()" class="btn btn-secondary">
                    ← Back
                </button> --}}
                </div>
            </div>
        </form>
    </div>
</div>
<script src="{{ asset('js/confirm-update.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
