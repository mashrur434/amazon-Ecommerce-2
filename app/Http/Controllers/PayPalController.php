<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Order;
use App\Models\products;

class PayPalController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
        }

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
                "return_url" => url('/paypal/success'),
                "cancel_url" => url('/paypal/cancel'),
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

    public function success(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $orderId = session()->get('paypal_order_id');

        $response = $provider->capturePaymentOrder($orderId);

        if (!isset($response['status']) || $response['status'] !== 'COMPLETED') {
            return redirect()->route('cart.index')->with('error', 'Payment failed');
        }

        $cart = session()->get('cart', []);

        if (!$cart) {
            return redirect()->route('cart.index');
        }

        // 💾 Save order
        $order = Order::create([
            'order_id' => 'ORD-' . strtoupper(uniqid()),
            'amount' => $response['purchase_units'][0]['payments']['captures'][0]['amount']['value'],
            'payment_method' => 'paypal',
            'transaction_id' => $response['id'],
            'status' => 'paid',
        ]);

        // 📈 Update sales
        foreach ($cart as $item) {
            $product = products::find($item['id']);
            if ($product) {
                $product->increment('finasell', $item['quantity']);
            }
        }

        // 🧹 Clear cart
        session()->forget('cart');

        // ✅ Redirect to success page
        return redirect()->route('thankyou', $order->order_id);
    }

    public function cancel()
    {
        return redirect()->route('cart.index')
            ->with('error', 'PayPal payment cancelled');
    }
}