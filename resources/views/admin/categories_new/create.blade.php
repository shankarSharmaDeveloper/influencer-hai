@extends('admin.layouts.app')
@section('title', 'Category List')
@section('content')
@include('partials.breadcrumb',['title'=>'Add Category'])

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
        {{ session('success') }}
    </div>
@endif

<div class="container-lg mt-5">
    <form method="POST" id="form" action="{{ route('categorynew.store') }}">
        @csrf
        <div class="card shadow">
                <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-dark">
                        <i class="bi bi-plus-circle"></i> Add Category
                    </h5>
                    <a href="{{ route('categorynew.index') }}" class="btn btn-light btn-sm">
                        ← Back
                    </a>
                </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter category name" maxlength="100">
                    </div>
                </div>
            </div>
            <div class="text-end mt-3 mb-3 me-3">
                <button type="submit" class="btn btn-success px-4">
                <i class="bi bi-check-circle"></i> Save Category
                </button>
            </div>
        </div>
    </form>
</div>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
    $(document).ready(function(){
        $("#form").validate({
            rules:{
                name:{
                    required:true,
                    minlength:2,
                    maxlength:100
                }
            },
            messages:{
                name:{
                    required:"Please enter category name",
                    minlength:"Category must be at least 2 characters"
                }
            },
            errorElement:"span",
            errorClass:"text-danger",
            highlight:function(element){
                $(element).addClass("is-invalid");
            },
            unhighlight:function(element){
                $(element).removeClass("is-invalid");
            }
        });
    });
</script>

@endsection
