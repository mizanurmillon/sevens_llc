<?php
namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderInvoice;
use Illuminate\Http\Request;
use Stripe\Stripe;

class StripePaymentController extends Controller
{
    public function __construct()
    {
        // load from confive services
        Stripe::setApiKey(env('STRIPE_SECRET'));

    }

    public function checkout(Request $request)
    {
        $order_id = $request->input('order_id');
        $email = $request->input('email');
        $product_name = $request->input('product_name');
        $amount = $request->input('amount');
        $quantity = $request->input('quantity');
        $invoice_number = $request->input('invoice_number');
        $invoice_id = $request->input('invoice_id');
        
        // Do something with the data

        $checkoutSession = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items[]'         => [
                'price_data' => [
                    'currency'     => 'USD',
                    'unit_amount'  => $amount * 100,
                    'product_data' => [
                        'name' => $product_name,
                    ],
                ],
                'quantity'   => $quantity,
            ],
            'customer_email'       => $email,
            'metadata'             => [
                'order_id' => $order_id,
                'invoice_id' => $invoice_id,
            ],

            'mode'                 => 'payment',
            'success_url'          => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'           => route('stripe.cancel'),
        ]);


        return redirect($checkoutSession->url);
    }


    public function success(Request $request) 
    {
        $sessionId = $request->query('session_id');
        $checkoutSession = \Stripe\Checkout\Session::retrieve($sessionId);
        $metaData = $checkoutSession->metadata;

        $order_id = $metaData->order_id;
        $invoice_id = $metaData->invoice_id;

        if ($checkoutSession->payment_status == 'paid') {
            $order = Order::findOrFail($order_id);
            $order->update([
                'status' => 'paid',
            ]);

            $orderInvoice = OrderInvoice::findOrFail($invoice_id);
            $orderInvoice->update([
                'status' => 'paid',
            ]);

            return view('stripe-payment-success.index');
        }
    }

    public function cancel()
    {
        return view('stripe-payment-cencel.index');
    }
}
