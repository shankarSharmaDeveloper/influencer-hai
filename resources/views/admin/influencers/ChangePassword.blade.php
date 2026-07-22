@extends('admin.layouts.app')
@section('title', 'Change Password')
@section('content')

<h2>Change Password</h2>
@include('partials.breadcrumb',['title'=>'Change Password'])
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
    <div class="container mt-5 shadow p-4 bg-white rounded-3">

    <form method="POST" action="{{ route('admin.influencers.update-password') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="oldpass">Old Password</label>
            <input type="password" name="oldpass" class="form-control" required>
             <div class="invalid-feedback">Old Password doesn't match</div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="newpass">New Password</label>
            <input type="password" name="newpass" class="form-control" required>
             <div class="invalid-feedback">Old Password doesn't match</div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="newpass">Confirm Password</label>
            <input type="password" name="confirmpass" class="form-control" required>
             <div class="invalid-feedback">New password and confirm password do not match.</div>
        </div>


        <button type="submit" class="btn btn-primary">
            Confirm
        </button>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {

    $('#changePasswordForm').on('submit', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('admin.influencers.update-password') }}",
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


@endsection
