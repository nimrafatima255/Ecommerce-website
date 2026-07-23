@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

<div class="container py-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <h2>
                Edit Category
            </h2>

            <form
                action="{{ route(
                    'admin.categories.update',
                    $category
                ) }}"
                method="POST"
            >

                @csrf

                @method('PUT')

                <div class="mb-3">

                    <label>
                        Category Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ $category->name }}"
                        class="form-control"
                    >

                </div>

                <div class="mb-3">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                    >{{ $category->description }}</textarea>

                </div>

                <div class="form-check mb-4">

                    <input
                        type="checkbox"
                        name="status"
                        class="form-check-input"
                        @checked($category->status)
                    >

                    <label>
                        Active Category
                    </label>

                </div>

                <button
                    class="btn btn-primary"
                >

                    Update Category

                </button>

            </form>

        </div>

    </div>

</div>

@endsection