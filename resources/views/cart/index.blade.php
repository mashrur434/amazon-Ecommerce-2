@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Your Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(empty($cart))
        <p>Your cart is empty.</p>
    @else
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </head>
            <body>
                @foreach($cart as $item)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/'.$item['image']) }}" 
             width="50" 
             class="me-2"
             alt="{{ $item['name'] }}"
             onerror="this.src='https://via.placeholder.com/50';">
                            {{ $item['name'] }}
                            
                        </td>
                        <td>${{ number_format($item['Price'],2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-flex">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control w-50 me-2">
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                        <td>${{ number_format($item['Price'] * $item['quantity'],2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total:</td>
                    <td colspan="2" class="fw-bold">${{ number_format($total,2) }}</td>
                </tr>
            </tbody>
        </table>

        <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-warning">Clear Cart</button>
        </form>
    @endif
    <div class="text-end mt-4">
        <form action="{{ route('checkout') }}" method="GET">
   <button type="submit" class="btn btn-warning btn-lg">
        Proceed to Checkout
    </button>
</div>
</div>
@endsection