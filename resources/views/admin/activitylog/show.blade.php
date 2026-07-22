@extends('admin.layouts.app')
@section('title', 'Activity Log')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<h3 class="page-title">Activity Log</h3>
@include('partials.breadcrumb' , ['title' => 'Activity log'])

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="container mt-3">
    <div class="col-lg-4 col-md-12 d-flex gap-2 mb-3 justify-content-end w-100">
        <a href="javascript:history.back()" class="btn btn-primary mt-3">Back</a>
    </div>
    <div class="card">
        <div class="card-body p-0">
            @if(is_array($content))
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <tbody>
                            @foreach($content as $key => $value)
                                <tr>
                                    <th style="width:30%" class="text-capitalize">
                                        {{ str_replace('_',' ', $key) }}
                                    </th>
                                    <td>
                                        @if(is_null($value) || $value === '')
                                            <span class="text-muted">—</span>

                                        @elseif(filter_var($value, FILTER_VALIDATE_URL))
                                            <a href="{{ $value }}" target="_blank">
                                                {{ $value }}
                                            </a>

                                        @else
                                           @if(is_array($value) || is_object($value))
                                                <pre class="mb-0">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            @else
                                                {{ $value }}
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-danger">Invalid activity data</p>
            @endif
        </div>
        <div class="col-lg-4 col-md-12 d-flex gap-2 mb-3 justify-content-start w-100">
            <a href="javascript:history.back()" class="btn btn-primary mt-3">Back</a>
        </div>
    </div>
</div>





@endsection
