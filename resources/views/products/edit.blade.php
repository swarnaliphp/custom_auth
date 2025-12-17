@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4">Edit Product</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
  

        <div class="row">

            {{-- Product Name --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="product_name"
                       class="form-control @error('product_name') is-invalid @enderror"
                       value="{{ old('product_name', $product->product_name) }}">
                @error('product_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Price --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Price</label>
                <input type="text"
                       name="price"
                       class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $product->price) }}"
                       oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1');">
                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Sizes --}}
            @php
                    $sizesList = ['S','M','L','XL'];
                    $selectedSizes = is_array($product->size)
                        ? $product->size
                        : json_decode($product->size, true);
                @endphp

            <div class="col-md-12 mb-3">
                <label class="form-label">Size</label>

                <div class="form-control p-2 @error('size') is-invalid @enderror">

                    @foreach($sizesList as $size)
                        <label class="mr-3">
                            <input type="checkbox" name="size[]" value="{{ $size }}"
                                {{ in_array($size, $selectedSizes) ? 'checked' : '' }}>
                            {{ $size }}
                        </label>
                    @endforeach

                </div>

                @error('size')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Image --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Image</label>
                <input type="file"
                       name="image"
                       class="form-control @error('image') is-invalid @enderror">

                @if($product->image)
                    <img src="{{ asset('uploads/'.$product->image) }}" 
                         width="120" class="mt-2 rounded">
                @endif

                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Description --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Description</label>
                <input type="text"
                       name="description"
                       class="form-control @error('description') is-invalid @enderror"
                       value="{{ old('description', $product->description) }}">
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <button type="submit" class="btn btn-primary mt-2">Update</button>
    </form>

</div>
@endsection
