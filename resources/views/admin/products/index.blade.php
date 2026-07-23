@extends('layouts.app')

@section('title', 'Manage Products')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h1>
            Manage Products
        </h1>

        <a
            href="{{ route(
                'admin.products.create'
            ) }}"
            class="btn btn-primary"
        >

            Add Product

        </a>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>

                    <tr>

                        <th>
                            Name
                        </th>

                        <th>
                            Category
                        </th>

                        <th>
                            Price
                        </th>

                        <th>
                            Stock
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <td>
                                {{ $product->name }}
                            </td>

                            <td>
                                {{ $product->category->name }}
                            </td>

                            <td>
                                ${{ $product->final_price }}
                            </td>

                            <td>
                                {{ $product->stock }}
                            </td>

                            <td>

                                <a
                                    href="{{ route(
                                        'admin.products.edit',
                                        $product
                                    ) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route(
                                        'admin.products.destroy',
                                        $product
                                    ) }}"
                                    method="POST"
                                    class="d-inline"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm(
                                            'Delete this product?'
                                        )"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="text-center"
                            >

                                No products found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-4">

        {{ $products->links() }}

    </div>

</div>

@endsection