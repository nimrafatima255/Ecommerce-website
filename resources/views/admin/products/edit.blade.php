@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

<div class="container py-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <h2 class="mb-4">
                Edit Product
            </h2>

            <form
                action="{{ route(
                    'admin.products.update',
                    $product
                ) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                @method('PUT')

                <div class="mb-3">

                    <label>
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ $product->name }}"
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
                    >

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                @selected(
                                    $product->category_id
                                    == $category->id
                                )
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
                    >{{ $product->description }}</textarea>

                </div>

                <div class="row">

                    <div class="col-md-4">

                        <label>
                            Price
                        </label>

                        <input
                            type="number"
                            name="price"
                            value="{{ $product->price }}"
                            step="0.01"
                            class="form-control"
                        >

                    </div>

                    <div class="col-md-4">

                        <label>
                            Sale Price
                        </label>

                        <input
                            type="number"
                            name="sale_price"
                            value="{{ $product->sale_price }}"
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
                            value="{{ $product->stock }}"
                            class="form-control"
                        >

                    </div>

                </div>

                <div class="mb-4 mt-3">

                    <label>
                        Replace Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                    >

                </div>

                <button
                    class="btn btn-primary"
                >

                    Update Product

                </button>

            </form>

        </div>

    </div>

</div>

@endsection