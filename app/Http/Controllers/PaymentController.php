<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * PAYPAL PAYMENT (simple redirect demo flow)
     */
    public function paypalPay(Request $request)
    {
        $plan = $request->plan;

        // You will replace this with real PayPal SDK later
        // For now we simulate redirect flow

        $amount = $plan === 'yearly' ? 1999 : 199;

        // Save pending subscription
        Subscription::create([
            'user_id' => Auth::id(),
            'plan' => $plan,
            'amount' => $amount,
            'payment_method' => 'paypal',
            'status' => 'pending',
        ]);

        return redirect('/prime-video/home')
            ->with('success', 'PayPal payment initiated (demo). Connect PayPal SDK for real payment.');
    }

    /**
     * STRIPE PAYMENT (REAL CHECKOUT SESSION)
     */
    public function stripePay(Request $request)
    {
        $plan = $request->plan;

        $amount = $plan === 'yearly' ? 1999 : 199;

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'bdt',
                        'product_data' => [
                            'name' => 'Prime Video Subscription - ' . ucfirst($plan),
                        ],
                        'unit_amount' => $amount * 100, // Stripe uses cents
                    ],
                    'quantity' => 1,
                ]
            ],
            'mode' => 'payment',

            'success_url' => url('/prime-video/payment/success?session_id={CHECKOUT_SESSION_ID}&plan=' . $plan),
            'cancel_url' => url('/prime-video/payment/cancel'),
        ]);

        return redirect($session->url);
    }

    /**
     * STRIPE SUCCESS
     */
    public function stripeSuccess(Request $request)
    {
        $plan = $request->plan;

        $amount = $plan === 'yearly' ? 1999 : 199;
        $expiry = $plan === 'yearly'
        ? Carbon::now()->addYear()
        : Carbon::now()->addMonth();

        Subscription::create([
            'user_id' => Auth::id(),
            'plan' => $plan,
            'amount' => $amount,
            'payment_method' => 'stripe',
            'status' => 'active',
            'expires_at' => $expiry,
        ]);

        return redirect('/prime-video/home')
            ->with('success', 'Payment successful! Prime activated.');
    }

    /**
     * STRIPE CANCEL
     */
    public function stripeCancel()
    {
        return redirect('/prime-video/subscription')
            ->with('error', 'Payment cancelled.');
    }
}