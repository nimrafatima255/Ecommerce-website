@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between mb-5">

        <div>

            <h1 class="fw-bold">
                Admin Dashboard
            </h1>

            <p class="text-muted">
                Manage your ecommerce business.
            </p>

        </div>

    </div>


    <div class="row g-4 mb-5">

        <div class="col-md-3">

            <div class="card border-0 shadow-sm p-4">

                <i class="bi bi-box-seam fs-1 text-primary"></i>

                <h6 class="text-muted mt-3">
                    Products
                </h6>

                <h2>
                    {{ $products }}
                </h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm p-4">

                <i class="bi bi-grid fs-1 text-success"></i>

                <h6 class="text-muted mt-3">
                    Categories
                </h6>

                <h2>
                    {{ $categories }}
                </h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm p-4">

                <i class="bi bi-cart-check fs-1 text-warning"></i>

                <h6 class="text-muted mt-3">
                    Orders
                </h6>

                <h2>
                    {{ $orders }}
                </h2>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm p-4">

                <i class="bi bi-cash-stack fs-1 text-danger"></i>

                <h6 class="text-muted mt-3">
                    Revenue
                </h6>

                <h2>
                    ${{ number_format($revenue, 2) }}
                </h2>

            </div>

        </div>

    </div>


    <div class="row g-4">

        <div class="col-md-4">

            <a
                href="{{ route(
                    'admin.products.index'
                ) }}"
                class="btn btn-primary w-100 p-3"
            >

                Manage Products

            </a>

        </div>

        <div class="col-md-4">

            <a
                href="{{ route(
                    'admin.categories.index'
                ) }}"
                class="btn btn-success w-100 p-3"
            >

                Manage Categories

            </a>

        </div>

        <div class="col-md-4">

            <a
                href="{{ route(
                    'admin.orders.index'
                ) }}"
                class="btn btn-warning w-100 p-3"
            >

                Manage Orders

            </a>

        </div>

    </div>

</div>

@endsection