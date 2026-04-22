<h2>Payment Successful ✅</h2>
<br>
<br>
@if($order)
    <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
    <p><strong>Amount:</strong> ${{ $order->amount }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Transaction ID:</strong> {{ $order->transaction_id }}</p>
@endif
<br>
<br>
<p>Thank you for your order.</p>