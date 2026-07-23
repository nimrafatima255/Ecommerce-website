@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h1>
            Manage Categories
        </h1>

        <a
            href="{{ route(
                'admin.categories.create'
            ) }}"
            class="btn btn-primary"
        >

            Add Category

        </a>

    </div>

    <div class="card border-0 shadow-sm">

        <table class="table align-middle mb-0">

            <thead>

                <tr>

                    <th>
                        Name
                    </th>

                    <th>
                        Products
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($categories as $category)

                    <tr>

                        <td>
                            {{ $category->name }}
                        </td>

                        <td>
                            {{ $category->products_count }}
                        </td>

                        <td>

                            @if($category->status)

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        <td>

                            <a
                                href="{{ route(
                                    'admin.categories.edit',
                                    $category
                                ) }}"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route(
                                    'admin.categories.destroy',
                                    $category
                                ) }}"
                                method="POST"
                                class="d-inline"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                >
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection