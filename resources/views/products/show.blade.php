@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6">
             <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/500' }}" 
         alt="{{ $product->name }}" 
         class="img-fluid rounded shadow"> 
                 alt="{{ $product->name }}" class="img-fluid rounded shadow">
        </div>

        <!-- Product Details -->
        <div class="col-md-6">
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p class="text-muted mb-1">Category: {{ $product->category->name ?? '-' }}</p>
            <p class="text-muted mb-1">Brand: {{ $product->brand->name ?? '-' }}</p>
            <p class="text-muted mb-1">Type: {{ $product->type->name ?? '-' }}</p>
            
            @if($product->ratings_avg_rating ?? false)
                <p>Rating: {{ number_format($product->ratings_avg_rating,1) }}/5</p>
            @endif

            <h4 class="text-primary my-3">${{ number_format($product->Price,2) }}</h4>
            
            <p>{{ $product->description ?? 'No description available.' }}</p>

            <!-- Add to Cart Button -->
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity:</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control w-25">
                </div>
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                </button>
            </form>
        </div>
    </div>
</div>
@endsection