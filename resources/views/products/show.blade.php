@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div class="container py-5">

    <div class="row g-5">

        <div class="col-md-6">

            @if($product->image)

                <img
                    src="{{ asset(
                        'storage/' . $product->image
                    ) }}"
                    class="img-fluid rounded-4 shadow"
                >

            @else

                <img
                    src="https://images.unsplash.com/photo-1523275335684-37898b6baf30"
                    class="img-fluid rounded-4 shadow"
                >

            @endif

        </div>


        <div class="col-md-6">

            <span class="badge bg-primary">

                {{ $product->category->name }}

            </span>

            <h1 class="fw-bold mt-3">

                {{ $product->name }}

            </h1>

            <h2 class="text-primary mb-4">

                ${{ number_format(
                    $product->final_price,
                    2
                ) }}

            </h2>

            <p class="text-muted">

                {{ $product->description }}

            </p>

            <p>

                <strong>
                    Stock:
                </strong>

                {{ $product->stock }}

            </p>

            <form
                action="{{ route(
                    'cart.add',
                    $product
                ) }}"
                method="POST"
                class="d-flex gap-3"
            >

                @csrf

                <input
                    type="number"
                    name="quantity"
                    value="1"
                    min="1"
                    max="{{ $product->stock }}"
                    class="form-control"
                    style="width:100px"
                >

                <button
                    class="btn btn-primary px-4"
                >

                    <i class="bi bi-cart-plus"></i>

                    Add To Cart

                </button>

            </form>

        </div>

    </div>


    @if($relatedProducts->count())

        <section class="mt-5">

            <h2 class="fw-bold mb-4">
                You May Also Like
            </h2>

            <div class="row g-4">

                @foreach($relatedProducts as $related)

                    <div class="col-md-3">

                        <div class="card product-card">

                            <img
                                src="https://images.unsplash.com/photo-1523275335684-37898b6baf30"
                                class="card-img-top"
                            >

                            <div class="card-body">

                                <h5>
                                    {{ $related->name }}
                                </h5>

                                <a
                                    href="{{ route(
                                        'products.show',
                                        $related
                                    ) }}"
                                    class="btn btn-primary"
                                >
                                    View
                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

    @endif

</div>

@endsection