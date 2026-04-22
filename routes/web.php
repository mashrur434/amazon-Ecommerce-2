<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\productsController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PrimeVideoController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TotalPayWebhookController;                               

Route::post('/ratings', [RatingController::class, 'store'])->name('ratings.store')
    ->middleware('auth');

Route::post('/prime-video/paypal/pay', [PaymentController::class, 'paypalPay']);
Route::post('/prime-video/stripe/pay', [PaymentController::class, 'stripePay']);

Route::get('/prime-video/payment/success', [PaymentController::class, 'stripeSuccess']);
Route::get('/prime-video/payment/cancel', [PaymentController::class, 'stripeCancel']);    

Route::get('/', function () {
    return view('welcome');
});



Route::get('/deals/{category?}', [productsController::class, 'deals'])
    ->name('deals.category');

Route::get('/prime-video/subscription', function () {
    return view('prime.subscription');
})->middleware('auth');

Route::get('/prime-video/payment', function (Illuminate\Http\Request $request) {
    return view('prime.payment', [
        'plan' => $request->plan
    ]);
})->middleware('auth');

Route::post('/prime-video/paypal/pay', [PaymentController::class, 'paypalPay']);
Route::post('/prime-video/stripe/pay', [PaymentController::class, 'stripePay']);

// Public (guest allowed)
Route::get('/prime-video/{categorya?}', [PrimeVideoController::class, 'index'])
    ->name('prime.video');

Route::post('/rate/{id}', [PrimeVideoController::class, 'rate'])
    ->middleware('auth')
    ->name('video.rate');    

// Protected (login required)
Route::get('/watch/{id}', [PrimeVideoController::class, 'watch'])
    ->middleware('auth','prime')
    ->name('watch.video');
    
Route::get('/prime-video/search', [PrimeVideoController::class, 'index'])
    ->name('prime.search');    

Route::post('/paypal/create', [PayPalController::class, 'createOrder'])->name('paypal.create');

Route::get('/paypal/success/{id}', [PayPalController::class, 'success'])->name('paypal.success');

Route::get('/paypal/cancel/{id}', [PayPalController::class, 'cancel'])->name('paypal.cancel');

Route::get('/stripe/checkout', [StripeController::class, 'checkout'])->name('stripe.checkout');
Route::get('/success', [StripeController::class, 'success']);
Route::get('/cancel', function () {
    return "Payment Cancelled ❌";
});

// 🎬 SUBSCRIPTION ROUTES
Route::post('/stripe/subscribe', [StripeController::class, 'subscribe']);
Route::get('/stripe/subscription/success', [StripeController::class, 'subscriptionSuccess']);

Route::get('/paypal/checkout', [PayPalController::class, 'checkout'])->name('paypal.checkout');
Route::get('/paypal/success', [PayPalController::class, 'success']);
Route::get('/paypal/cancel', [PayPalController::class, 'cancel']);

Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])
    ->name('checkout.placeOrder');

Route::post('/totalpay/session', [CheckoutController::class, 'totalpayCheckout'])->name('totalpay.session');

Route::post('/totalpay/webhook', [TotalPayWebhookController::class, 'webhook'])->name('totalpay.webhook');
Route::get('/payment/success', [CheckoutController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [CheckoutController::class, 'cancel'])->name('payment.cancel');



Route::get('/payment/cancel', [CheckoutController::class, 'cancel'])
    ->name('payment.cancel');



Route::get('/CustomerService', function () {
    return view('CustomerService'); // you already have this
})->name('customer.service');
Route::get('/CustomerServicea', function () {
    return view('CustomerServicea'); // you already have this
})->name('customer.servicea');

Route::get('/Gift Cards', function () {
    return view('Gift Cards'); // you already have this
})->name('gift.cards');

Route::get('/Gift Cardsa', function () {
    return view('Gift Cardsa'); // you already have this
})->name('gift.cardsa');

Route::get('/Registry', function () {
    return view('Registry'); // you already have this
})->name('registry');

Route::get('/Registrya', function () {
    return view('Registrya'); // you already have this
})->name('registrya');

Route::get('/product/{id}', [productsController::class, 'show'])->name('products.show');


Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])
    
    ->name('cart.add');

Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/clear-all', function () {
    session()->flush();
    Auth::logout();
    return 'Cleared';
});

Route::get('/Userregister', [UserAuthController::class, 'showUserRegister'])->name('Register');

Route::get('/Userlogin', [UserAuthController::class, 'showUserLogin'])->name('login');

Route::get('/Adminlogin', [AdminAuthController::class, 'showAdminLogin'])->name('Adminlogin');
Route::get('/Adminregister', [AdminAuthController::class, 'showAdminRegister'])->name('AdminRegister');

Route::post('/Userlogin', [UserAuthController::class, 'login'])->name('UserLoginSubmit');
Route::post('/Userregister', [UserAuthController::class, 'register'])->name('UserRegisterSubmit');

Route::get('/clear-session', function () {
    session()->flush();
    return "Session cleared";
});

Route::get('/debug-auth', function () {
    return Auth::check() ? 'LOGGED IN' : 'GUEST';
});

Route::post('/Adminlogin', [AdminAuthController::class, 'login'])->name('AdminLoginSubmit');
Route::post('/Adminregister', [AdminAuthController::class, 'register'])->name('AdminRegisterSubmit');

Route::middleware('auth')->get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/auth-test', function () {
    dd(auth()->check());
})->middleware('auth');

Route::get('/checkout', [CheckoutController::class,'index'])
    ->middleware('auth')
    ->name('checkout'); 
    
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])
    ->name('checkout.placeOrder')
    ->middleware('auth'); 
    
Route::post('/place-order', [CheckoutController::class, 'placeOrder'])
    ->name('place.order');
    
Route::get('/payment/success', [CheckoutController::class, 'success']);
Route::get('/payment/cancel', [CheckoutController::class, 'cancel']);    

Route::get('/check-session', function () {
    return [
        'auth' => Auth::check(),
        'user' => Auth::user(),
        'session_id' => session()->getId(),
    ];
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('Admin');

// Route::middleware(['admin'])->group(function () {
//         Route::get('/admin/dashboard', function () {
//             return view('admin.dashboard');
//         });
//     });

Route::get('/thank-you/{order_id}', function ($order_id) {
    $order = \App\Models\Order::find($order_id);
    return view('thankyou', compact('order'));
})->name('thankyou');

Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

