<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\products;

class TotalPayWebhookController extends Controller
{
    public function webhook(Request $request)
{
    $data = $request->all();
    // Verify signature: SHA1(MD5(id+order_number+order_amount+order_currency+order_description+pass))【79†L1101-L1104】
    $toHash = $data['id'].$data['order_number'].$data['order_amount'].$data['order_currency'].$data['order_description'].env('TOTALPAY_MERCHANT_PASS');
    if (strtolower(hash('sha1', strtoupper(md5($toHash)))) !== strtolower($data['hash'] ?? '')) {
        return response('Invalid signature', 400);
    }
    // Process callback: only proceed if status=success and order_status=settled
    if (($data['status'] ?? '') === 'success' && ($data['order_status'] ?? '') === 'settled') {
        $amount = $data['order_amount'];
        $txnId  = $data['id'];
        Order::create([
            'order_id' => 'ORD-'.uniqid(),
            'amount' => $amount,
            'payment_method' => 'totalpay',
            'transaction_id' => $txnId,
            'status' => 'paid',
        ]);
        foreach (session('cart', []) as $item) {
            products::find($item['id'])?->increment('finasell', $item['quantity']);
        }
        session()->forget('cart');
    }
    return response('OK', 200);
}

}
