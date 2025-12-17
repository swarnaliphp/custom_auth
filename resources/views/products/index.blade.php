@extends('layouts.app')

@section('title', 'Product List')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h1 class="mb-4">All Products</h1>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Size</th>
                <th>Image</th>
                <th>Description</th>
                <th colspan="2">Action</th>
            </tr>
        </thead>

        <tbody>
            

            @foreach ($products as $index => $product)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->price }}</td>

                    <td>
                        @php $size = json_decode($product->size); @endphp
                        {{ $size ? implode(', ', $size) : 'N/A' }}
                    </td>

                    <td>
                        <img src="{{ asset('uploads/'.$product->image) }}" width="80" height="80">
                    </td>

                    <td>{{ $product->description }}</td>

                    <td class="d-flex">

                            <a href="{{ route('products.edit', $product->id) }}" 
                            class="btn btn-warning btn-sm mr-2">
                                Edit
                            </a>

                            <form action="{{ route('products.delete', $product->id) }}" 
                                method="POST"
                                onsubmit="return confirm('Delete this product?')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>

                        </td>

                </tr>
            @endforeach
        </tbody>
    </table>

@endsection
