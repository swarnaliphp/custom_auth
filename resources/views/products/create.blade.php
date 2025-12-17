@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2 class="mb-4">Add Product</h2>

    <form action="{{ route('products.create') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">


            <div class="col-md-6 mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="product_name"
                       class="form-control @error('product_name') is-invalid @enderror"
                       value="{{ old('product_name') }}">
                @error('product_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


            <div class="col-md-6 mb-3">
                <label class="form-label">Price</label>
                <input type="text"
                       name="price"
                       class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price') }}"
                       oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');">
                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


            <div class="col-md-12 mb-3">
                <label class="form-label">Size</label>

                <div class="form-control p-2 @error('size') is-invalid @enderror">
                    <label class="mr-3"><input type="checkbox" name="size[]" value="S"> S</label>
                    <label class="mr-3"><input type="checkbox" name="size[]" value="M"> M</label>
                    <label class="mr-3"><input type="checkbox" name="size[]" value="L"> L</label>
                    <label class="mr-3"><input type="checkbox" name="size[]" value="XL"> XL</label>
                </div>

                @error('size')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


            <div class="col-md-6 mb-3">
                <label class="form-label">Image</label>
                <input type="file"
                       name="image"
                       class="form-control @error('image') is-invalid @enderror">
                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


            <div class="col-md-6 mb-3">
                <label class="form-label">Description</label>
                <input type="text"
                       name="description"
                       class="form-control @error('description') is-invalid @enderror"
                       value="{{ old('description') }}">
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <button type="submit" class="btn btn-primary mt-2">Submit</button>
    </form>

</div>

@endsection
