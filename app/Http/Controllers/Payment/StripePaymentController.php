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
        // if(!auth()->check()){
        //     return redirect()->route('login')->with('error', 'You need to login to checkout');
        // }

        // if(auth()->user()->role == 'admin'){
        //     return redirect()->back()->with('error', 'Admin can not checkout');
        // }
        $order_id       = $request->input('order_id');
        $email          = $request->input('email');
        $product_name   = $request->input('product_name');
        $amount         = $request->input('amount');
        $quantity       = $request->input('quantity');
        $invoice_number = $request->input('invoice_number');
        $invoice_id     = $request->input('invoice_id');

        // Do something with the data

        $checkoutSession = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items[]'         => [
                'price_data' => [
                    'currency'     => 'USD',
                    'unit_amount'  => intval( $amount  * 100 ),
                    'product_data' => [
                        'name' => 'Invoice #' . $invoice_number . ' for ' . $product_name,
                    ],
                ],
                'quantity'   => $quantity,
            ],
            'customer_email'       => $email,
            'metadata'             => [
                'order_id'   => $order_id,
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
        try {
            $sessionId = $request->query('session_id');

            // if (!$sessionId) {
            //     return redirect()->route('payment.error')->with('error', 'Invalid session ID.');
            // }

            $checkoutSession = \Stripe\Checkout\Session::retrieve($sessionId);
            $metaData        = $checkoutSession->metadata;

            $order_id   = $metaData->order_id ?? null;
            $invoice_id = $metaData->invoice_id ?? null;

            if ($checkoutSession->payment_status === 'paid' && $order_id && $invoice_id) {
                $order        = Order::find($order_id);
                $orderInvoice = OrderInvoice::find($invoice_id);

                if ($order) {
                    $order->update([
                        'status' => 'paid',
                    ]);
                }

                if ($orderInvoice) {
                    $orderInvoice->update([
                        'status' => 'paid',
                        'payment_date' => now(),
                        'payment_method' => $checkoutSession['payment_method_types'][0],
                    ]);
                }

                return view('stripe-payment-success.index');
            }

            // return redirect()->route('payment.failed')->with('error', 'Payment verification failed.');
        } catch (\Exception $e) {
            // return redirect()->route('payment.error')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function cancel()
    {
        return view('stripe-payment-cencel.index');
    }
}
