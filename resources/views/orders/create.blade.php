@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-5">

                    <h2 class="fw-bold mb-4">
                        Checkout
                    </h2>

                    <form
                        action="{{ route(
                            'orders.store'
                        ) }}"
                        method="POST"
                    >

                        @csrf

                        <div class="mb-3">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label>
                                Phone
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label>
                                Address
                            </label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="4"
                                required
                            ></textarea>

                        </div>

                        <button
                            class="btn btn-primary btn-lg w-100"
                        >

                            Place Order

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection