@extends('layouts.app')

@section('title', 'Order Confirmed')

@section('content')

<div class="container py-5">

    <div class="text-center">

        <i class="bi bi-check-circle-fill text-success display-1"></i>

        <h1 class="fw-bold mt-3">
            Order Confirmed!
        </h1>

        <p class="lead">
            Thank you for shopping with us.
        </p>

        <p>
            Order Number:
            <strong>
                #{{ $order->id }}
            </strong>
        </p>

        <a
            href="{{ route('products.index') }}"
            class="btn btn-primary"
        >
            Continue Shopping
        </a>

    </div>

</div>

@endsection