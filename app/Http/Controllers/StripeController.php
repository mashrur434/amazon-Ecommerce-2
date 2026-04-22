<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Order;
use App\Models\products;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class StripeController extends Controller
{
    // ==========================
    // 🛒 PRODUCT CHECKOUT (CART)
    // ==========================
    public function checkout()
    {
        
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $cart = session()->get('cart', []);

        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart is empty');
        }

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

            'success_url' => url('/stripe/success?session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('/stripe/cancel'),
        ]);

        return redirect($session->url);
    }

    // ==========================
    // 🛒 PRODUCT SUCCESS
    // ==========================
    public function success(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::retrieve($request->session_id);

        $cart = session()->get('cart', []);

        if (!$cart) {
            return redirect()->route('cart.index');
        }

        // 💾 Save order
        $order = Order::create([
            'order_id' => 'ORD-' . strtoupper(uniqid()),
            'amount' => $session->amount_total / 100,
            'payment_method' => 'stripe',
            'transaction_id' => $session->id,
            'status' => 'paid',
        ]);

        // 📈 Update sales
        foreach ($cart as $item) {
            $product = products::find($item['id']);
            if ($product) {
                $product->increment('finasell', $item['quantity']);
            }
        }

        session()->forget('cart');

        return redirect()->route('thankyou', $order->id);
    }

    // ==========================
    // ❌ CANCEL (COMMON)
    // ==========================
    public function cancel()
    {
        return redirect()->route('cart.index')
            ->with('error', 'Stripe payment cancelled');
    }

    // ==========================
    // 🎬 PRIME SUBSCRIPTION (NEW)
    // ==========================
    public function subscribe(Request $request)
    {
        
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $plan = $request->plan ?? 'monthly';

        
        $amount = $plan === 'yearly' ? 1999 : 199;

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Prime Video Subscription (' . $plan . ')',
                    ],
                    'unit_amount' => $amount * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',

            'success_url' => url('/stripe/subscription/success?session_id={CHECKOUT_SESSION_ID}&plan=' . $plan),
            'cancel_url' => url('/prime-video/subscription'),
        ]);

        return redirect($session->url);
    }

    // ==========================
    // 🎬 SUBSCRIPTION SUCCESS
    // ==========================
    public function subscriptionSuccess(Request $request)
{
    Stripe::setApiKey(env('STRIPE_SECRET'));

    $session = Session::retrieve($request->session_id);

    $plan = $request->plan;
    dd(Auth::id(), $plan);

    // 🚨 FIX: store user BEFORE anything
    $userId = Auth::id();

    if (!$userId) {
        return redirect('/login')->with('error', 'Login required after payment');
    }

    Subscription::updateOrCreate(
        [
            'user_id' => $userId,
        ],
        [
            'plan' => $plan,
            'amount' => $session->amount_total / 100,
            'payment_method' => 'stripe',
            'status' => 'active',
            'expires_at' => $plan === 'yearly'
                ? now()->addYear()
                : now()->addMonth(),
        ]
    );

    return redirect('/prime-video/home')
        ->with('success', 'Subscription activated!');
}
}