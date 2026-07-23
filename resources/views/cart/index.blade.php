@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold mb-5">
        Shopping Cart
    </h1>

    @if(empty($cart))

        <div class="text-center py-5">

            <i class="bi bi-cart-x fs-1"></i>

            <h3 class="mt-3">
                Your cart is empty.
            </h3>

            <a
                href="{{ route('products.index') }}"
                class="btn btn-primary mt-3"
            >
                Start Shopping
            </a>

        </div>

    @else

        <div class="row g-4">

            <div class="col-lg-8">

                @foreach($cart as $id => $item)

                    <div class="card mb-3 border-0 shadow-sm">

                        <div class="card-body">

                            <div class="row align-items-center">

                                <div class="col-md-4">

                                    <h5>
                                        {{ $item['name'] }}
                                    </h5>

                                </div>

                                <div class="col-md-2">

                                    ${{ number_format(
                                        $item['price'],
                                        2
                                    ) }}

                                </div>

                                <div class="col-md-3">

                                    <form
                                        action="{{ route(
                                            'cart.update',
                                            $id
                                        ) }}"
                                        method="POST"
                                    >

                                        @csrf

                                        @method('PATCH')

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            class="form-control"
                                        >

                                        <button
                                            class="btn btn-sm btn-primary mt-2"
                                        >
                                            Update
                                        </button>

                                    </form>

                                </div>

                                <div class="col-md-3">

                                    <form
                                        action="{{ route(
                                            'cart.remove',
                                            $id
                                        ) }}"
                                        method="POST"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            class="btn btn-danger"
                                        >

                                            Remove

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h4>
                            Order Summary
                        </h4>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <strong>
                                Total
                            </strong>

                            <strong class="text-primary">

                                ${{ number_format(
                                    $total,
                                    2
                                ) }}

                            </strong>

                        </div>

                        <a
                            href="{{ route(
                                'orders.create'
                            ) }}"
                            class="btn btn-primary w-100 mt-4"
                        >

                            Proceed To Checkout

                        </a>

                    </div>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection