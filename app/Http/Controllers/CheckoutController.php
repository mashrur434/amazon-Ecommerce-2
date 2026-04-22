<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\products;
use App\Models\Order;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    // 🛒 Show checkout page
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!session()->has('cart') || count(session('cart')) == 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart is empty');
        }

        return view('checkout');
    }

    // 🚀 Handle payment selection
    public function placeOrder(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!session()->has('cart') || count(session('cart')) == 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart is empty');
        }

        if (!$request->has('payment_method')) {
            return back()->with('error', 'Select payment method');
        }

        if ($request->payment_method === 'stripe') {
            return $this->stripeCheckout();
        }

        if ($request->payment_method === 'paypal') {
            return $this->paypalCheckout();
        }
        
        

        return back()->with('error', 'Invalid payment method');
    }

    // ================= STRIPE =================

    private function stripeCheckout()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $cart = session()->get('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['Price'] * $item['quantity'];
        });

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Order Payment',
                    ],
                    'unit_amount' => $total * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => url('/payment/success?type=stripe&session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('/payment/cancel'),
        ]);

        return redirect($session->url);
    }

    // ================= PAYPAL =================

    private function paypalCheckout()
    {
        $cart = session()->get('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['Price'] * $item['quantity'];
        });

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [[
                "amount" => [
                    "currency_code" => "USD",
                    "value" => $total
                ]
            ]],
            "application_context" => [
                "return_url" => url('/payment/success?type=paypal'),
                "cancel_url" => url('/payment/cancel'),
            ]
        ]);

        if (isset($response['id'])) {
            session()->put('paypal_order_id', $response['id']);

            foreach ($response['links'] as $link) {
                if ($link['rel'] == 'approve') {
                    return redirect($link['href']);
                }
            }
        }

        return back()->with('error', 'PayPal error');
    }
  







    // ================= SUCCESS =================

    public function success(Request $request)
    {
        $cart = session()->get('cart', []);

        if (!$cart) {
            return redirect()->route('cart.index');
        }

        $type = $request->type;

        // 🟣 STRIPE SUCCESS
        if ($type === 'stripe') {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $session = Session::retrieve($request->session_id);

            $amount = $session->amount_total / 100;
            $transaction_id = $session->id;
            $payment_method = 'stripe';
        }

        // 🟡 PAYPAL SUCCESS
        elseif ($type === 'paypal') {
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();

            $orderId = session()->get('paypal_order_id');
            $response = $provider->capturePaymentOrder($orderId);

            if (!isset($response['status']) || $response['status'] !== 'COMPLETED') {
                return redirect()->route('cart.index')->with('error', 'Payment failed');
            }

            $amount = $response['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
            $transaction_id = $response['id'];
            $payment_method = 'paypal';
        }
         

    
    
        // Retrieve the 'payment_id' returned by TotalPay (depends on your redirect/query setup)
        

    
    

    // Fallback for other types or failure
    


    // (Handle other types for Stripe/PayPal as before.)


        

        

        // 💾 Save Order
        Order::create([
            'amount' => $amount,
            'payment_method' => $payment_method,
            'transaction_id' => $transaction_id,
            'status' => 'paid',
        ]);

        // 📈 Update product sales
        foreach ($cart as $item) {
            $product = products::find($item['id']);
            if ($product) {
                $product->increment('finasell', $item['quantity']);
            }
        }
        // Create order AFTER payment success
$order = Order::create([
    'order_id' => 'ORD-' . strtoupper(uniqid()),
    'amount' => $amount,
    'payment_method' => 'stripe', // or paypal
    'transaction_id' => $transaction_id,
    'status' => 'paid',
]);

// Clear cart
session()->forget('cart');

// Redirect to thank you page
return redirect()->route('thankyou', $order->order_id)
       ->with('success', 'Payment successful! Order placed.');;

        
    }

    // ================= CANCEL =================

    public function cancel()
    {
        return redirect()->route('cart.index')
            ->with('error', 'Payment cancelled');
    }
}