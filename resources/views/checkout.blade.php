@extends('layouts.app')

@section('content')

<div class="container mt-4">

<h3 class="mb-4">Secure Checkout</h3>

<div class="row">

<!-- LEFT SECTION -->
<div class="col-lg-8">

<!-- Address -->
<div class="card mb-3 p-3">
<h5>Add delivery address</h5>
<p class="text-muted">Enter your address to see delivery options</p>

<button class="btn btn-warning">
Add a new delivery address
</button>
</div>

<form method="POST" action="{{ route('checkout.placeOrder') }}">
    @csrf

    <button type="submit" class="btn btn-success">
        Place Order
    </button>
</form>


<!-- Payment -->
<div class="card mb-3 p-3">

<div class="d-flex justify-content-between align-items-center">

<div>
<h5>Payment method</h5>
<p class="text-muted">Select your payment method</p>
</div>

<div>
<form  action="{{ route('place.order') }}" method="POST">
    @csrf

    <!-- PayPal Button -->
    <button type="submit" name="payment_method" value="paypal" style="border:none; background:none;">
        <img src="https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_111x69.jpg" width="80">
    </button>

    <!-- Stripe Button -->
    <button type="submit" name="payment_method" value="stripe" style="border:none; background:none;">
        <img src="https://stripe.com/img/v3/home/twitter.png" width="80">
    </button>
    

</form>





</div>

</div>

</div>


<!-- Review Items -->
<div class="card mb-3 p-3">

<h5 class="mb-3">Review items and shipping</h5>

@if(session('cart'))

@foreach(session('cart') as $item)

<div class="d-flex align-items-center border-bottom py-2">

<img src="{{ asset('storage/'.$item['image']) }}"
width="60"
class="me-3"
onerror="this.src='https://via.placeholder.com/60'">

<div class="flex-grow-1">

<strong>{{ $item['name'] }}</strong>

<br>

Quantity: {{ $item['quantity'] }}

</div>

<div>

${{ number_format($item['Price'] * $item['quantity'],2) }}

</div>

</div>

@endforeach

@endif

</div>

</div>


<!-- RIGHT SECTION -->
<div class="col-lg-4">

<div class="card p-3">

<button class="btn btn-warning mb-3">
Deliver to this address
</button>

<hr>

@php
$total = 0;
@endphp

@if(session('cart'))

@foreach(session('cart') as $item)

@php
$total += $item['Price'] * $item['quantity'];
@endphp

@endforeach

@endif

<p>Items: ${{ number_format($total,2) }}</p>
<p>Shipping & handling: $0.00</p>
<p>Estimated tax: $0.00</p>

<h5 class="mt-3">
Order total: ${{ number_format($total,2) }}
</h5>

</div>

</div>

</div>

</div>
 <script src="https://checkout.totalpay.global/sdk/pay-session.js"></script>
  <script>
    // Initialize PaySession on our form
    const session = new PaySession({
      formName: "paymentForm",
      validateOnInput: true,
      sandbox: false // set true to enable sandbox (demo mode)
    });
    session.begin();

    // Optional: handle success/decline events (SDK-specific)
    session.onSuccess = function(paymentData) {
      alert("Payment successful!");
      // Redirect or further processing...
    };
    session.onDecline = function(error) {
      alert("Payment declined: " + error);
    };
  </script>

@endsection