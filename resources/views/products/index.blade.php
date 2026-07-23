@extends('layouts.app')

@section('title', 'Products - Ecommerce')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="fw-bold">
                Explore Products
            </h1>

            <p class="text-muted">
                Find your perfect product.
            </p>

        </div>

    </div>


    <form
        action="{{ route('products.index') }}"
        method="GET"
        class="row g-3 mb-5"
    >

        <div class="col-md-6">

            <input
                type="text"
                name="search"
                class="form-control form-control-lg"
                placeholder="Search products..."
                value="{{ request('search') }}"
            >

        </div>

        <div class="col-md-4">

            <select
                name="category"
                class="form-select form-select-lg"
            >

                <option value="">
                    All Categories
                </option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        @selected(
                            request('category')
                            == $category->id
                        )
                    >

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-2">

            <button
                class="btn btn-primary btn-lg w-100"
            >
                Search
            </button>

        </div>

    </form>


    <div class="row g-4">

        @forelse($products as $product)

            <div class="col-md-6 col-lg-3">

                <div class="card product-card h-100 shadow-sm">

                    @if($product->image)

                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            class="card-img-top"
                        >

                    @else

                        <img
                            src="https://images.unsplash.com/photo-1523275335684-37898b6baf30"
                            class="card-img-top"
                        >

                    @endif

                    <div class="card-body">

                        <small class="text-muted">

                            {{ $product->category->name }}

                        </small>

                        <h5 class="mt-2">

                            {{ $product->name }}

                        </h5>

                        <h5 class="text-primary">

                            ${{ number_format(
                                $product->final_price,
                                2
                            ) }}

                        </h5>

                        <a
                            href="{{ route(
                                'products.show',
                                $product
                            ) }}"
                            class="btn btn-outline-primary w-100"
                        >

                            View Product

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">

                <h4>
                    No products found.
                </h4>

            </div>

        @endforelse

    </div>

    <div class="mt-5">

        {{ $products->links() }}

    </div>

</div>

@endsection