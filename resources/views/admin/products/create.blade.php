@extends('layouts.app')

@section('title', 'Create Product')

@section('content')

<div class="container py-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <h2 class="mb-4">
                Add New Product
            </h2>

            <form
                action="{{ route(
                    'admin.products.store'
                ) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="mb-3">

                    <label>
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label>
                        Category
                    </label>

                    <select
                        name="category_id"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select Category
                        </option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                            >

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="5"
                        required
                    ></textarea>

                </div>

                <div class="row">

                    <div class="col-md-4">

                        <label>
                            Price
                        </label>

                        <input
                            type="number"
                            name="price"
                            step="0.01"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="col-md-4">

                        <label>
                            Sale Price
                        </label>

                        <input
                            type="number"
                            name="sale_price"
                            step="0.01"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-4">

                        <label>
                            Stock
                        </label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            required
                        >

                    </div>

                </div>

                <div class="mb-3 mt-3">

                    <label>
                        Product Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                    >

                </div>

                <div class="form-check mb-2">

                    <input
                        type="checkbox"
                        name="featured"
                        class="form-check-input"
                    >

                    <label>
                        Featured Product
                    </label>

                </div>

                <div class="form-check mb-4">

                    <input
                        type="checkbox"
                        name="status"
                        class="form-check-input"
                        checked
                    >

                    <label>
                        Active Product
                    </label>

                </div>

                <button
                    class="btn btn-primary"
                >

                    Save Product

                </button>

            </form>

        </div>

    </div>

</div>

@endsection