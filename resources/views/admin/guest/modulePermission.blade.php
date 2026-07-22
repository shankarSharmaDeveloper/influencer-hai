@php
require_once app_path('Helpers/HasPermission.php');
@endphp
@extends('admin.layouts.app')

@section('title', 'Modules')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
.fade-slide-out{
    opacity: 0;
    transform: translateY(-15px);
    transition: opacity 0.4s ease, transform 0.4s ease;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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
<div class="page-header mb-4">
    <h3 class="page-title">Modules</h3>
    @include('partials.breadcrumb', ['title' => 'Modules'])
</div>
<div class="text-center mb-2">
    <span class="fs-5">Subadmin: <span class="text-info">{{ $subadmin->name }}, {{ $subadmin->email }}</span></span>
</div>

<div class="container">
<form id="permissionsForm" action="{{ route('guest.permissions.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="mb-3">
            <input type="checkbox" id="selectAllGlobal">
            <label for="selectAllGlobal" class="fw-semibold ms-1">Select All Permissions</label>
        </div>
        @foreach($modules as $module => $items)
        <div class="col-md-12 ">
            <div class="card p-3 h-100">
                <div class="fs-2 p-2 px-3 border-bottom d-flex justify-content-between align-items-center">
                    <span>{{ $module }}</span>
                    <div class="d-flex gap-2">
                        <span class="fs-6">Select All</span>
                        <input type="checkbox" class="select-module">
                    </div>
                </div>
                <div class="row">
                @foreach($items as $item)
                <div class="col-md-6">
                    <div class="d-flex justify-content-between p-2 px-3 border-bottom flex-row">
                        <span>{{ $item->name }}</span>
                        <span>
                            <input type="hidden" name="modules[{{ $item->id }}]" value="0">

                            <input type="checkbox"
                                class="permission-checkbox"
                                name="modules[{{ $item->id }}]"
                                value="1"
                                {{ isset($permissions[$item->id]) && $permissions[$item->id]->guest_id ? 'checked' : '' }}>
                        </span>
                    </div>
                </div>
                @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <input type="hidden" name="subadminId" id="subadminId" value="{{ $subadmin->id }}">
    <div class="d-flex justify-content-between mt-4">
        <button type="submit" class="btn btn-primary">Save Selected Permissions</button>
        <a href="javascript:history.back()" class="btn btn-light btn-sm back-btn">
            ← Back
        </a>
    </div>
</form>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
{{-- script for select all checkbox --}}
<script>
    $(document).ready(function () {

        //Global Select All
        $('#selectAllGlobal').on('change', function () {
            $('.permission-checkbox, .select-module').prop('checked', $(this).prop('checked'));
        });

        //Module-wise Select All
        $('.select-module').on('change', function () {
            let card = $(this).closest('.card');
            card.find('.permission-checkbox').prop('checked', $(this).prop('checked'));
        });

        //Sync module checkbox when individual changes
        $('.permission-checkbox').on('change', function () {
            let card = $(this).closest('.card');
            let total = card.find('.permission-checkbox').length;
            let checked = card.find('.permission-checkbox:checked').length;

            card.find('.select-module').prop('checked', total === checked);
        });

        //Sync global checkbox
        $('.permission-checkbox').on('change', function () {
            let total = $('.permission-checkbox').length;
            let checked = $('.permission-checkbox:checked').length;

            $('#selectAllGlobal').prop('checked', total === checked);
        });

    });
</script>
@endsection
