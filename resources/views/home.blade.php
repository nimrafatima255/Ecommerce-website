@extends('layouts.app')

@section('title', 'Home - Ecommerce')

@section('content')

<section class="hero">

    <div class="container text-white">

        <div class="col-lg-7">

            <span class="badge bg-primary mb-3">
                New Collection 2026
            </span>

            <h1>
                Shop Smarter.
                Live Better.
            </h1>

            <p class="lead">

                Discover premium products,
                amazing prices and an unforgettable
                shopping experience.

            </p>

            <a
                href="{{ route('products.index') }}"
                class="btn btn-primary btn-lg"
            >
                Explore Products
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Why Shop With Us?
            </h2>

            <p class="text-muted">
                Everything you need in one place.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card text-center p-4 border-0 shadow-sm">

                    <i class="bi bi-truck fs-1 text-primary"></i>

                    <h5 class="mt-3">
                        Fast Delivery
                    </h5>

                    <p class="text-muted">
                        Get your products delivered quickly.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card text-center p-4 border-0 shadow-sm">

                    <i class="bi bi-shield-check fs-1 text-primary"></i>

                    <h5 class="mt-3">
                        Secure Shopping
                    </h5>

                    <p class="text-muted">
                        Your shopping experience is safe.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card text-center p-4 border-0 shadow-sm">

                    <i class="bi bi-headset fs-1 text-primary"></i>

                    <h5 class="mt-3">
                        Customer Support
                    </h5>

                    <p class="text-muted">
                        We are always here to help.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection