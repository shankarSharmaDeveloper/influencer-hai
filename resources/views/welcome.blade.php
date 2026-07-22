@extends('home.layouts.app')

@section('title', 'Influencers')

@section('content')

<!-- HERO SECTION -->
<section class="bg-light py-5">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Become an Influencer with Us</h1>
        <p class="lead mb-4">
            Join our growing community of influencers and collaborate with top brands across India.
        </p>

        <a href="{{ route('influencer.create') }}" class="btn btn-primary btn-lg">
            Start Your Registration →
        </a>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Join Us?</h2>

        <div class="row text-center">

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Work With Top Brands</h5>
                        <p>Get exclusive collaborations and paid brand deals.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Grow Your Influence</h5>
                        <p>Increase your reach and engagement with strategic campaigns.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">Fast & Easy Registration</h5>
                        <p>Submit your details in minutes and start receiving offers.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
