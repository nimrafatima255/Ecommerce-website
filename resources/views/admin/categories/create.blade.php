@extends('layouts.app')

@section('title', 'Create Category')

@section('content')

<div class="container py-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <h2>
                Create Category
            </h2>

            <form
                action="{{ route(
                    'admin.categories.store'
                ) }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="mb-3">

                    <label>
                        Category Name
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
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                    ></textarea>

                </div>

                <div class="mb-3">

                    <label>
                        Category Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                    >

                </div>

                <div class="form-check mb-4">

                    <input
                        type="checkbox"
                        name="status"
                        class="form-check-input"
                        checked
                    >

                    <label>
                        Active Category
                    </label>

                </div>

                <button
                    class="btn btn-primary"
                >

                    Create Category

                </button>

            </form>

        </div>

    </div>

</div>

@endsection