<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Mail\OrderInvoiceMail;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * Process checkout and initiate PayU Payment Gateway redirect.
     */
    public function initiatePayment(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('cart.view')->with('error', 'Please login to complete your order.');
        }

        // Fetch user's cart items from DB
        $enrichedCart = Cart::getEnrichedCart();
        if (empty($enrichedCart)) {
            return redirect()->route('cart.view')->with('error', 'Your shopping cart is empty.');
        }

        // Determine & Validate Delivery Address
        $addressId = null;
        if ($request->input('selected_address_id') === 'new' || !$request->has('selected_address_id')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'mobile' => 'required|string|max:15',
                'address' => 'required|string',
                'city' => 'required|string|max:255',
                'zipcode' => 'required|string|max:10',
            ]);

            $newAddress = Address::create([
                'user_id' => $user->id,
                'name' => $request->input('name'),
                'mobile' => $request->input('mobile'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'zipcode' => $request->input('zipcode'),
                'state' => $request->input('state', ''),
                'country' => $request->input('country', 'India'),
            ]);

            $addressId = $newAddress->id;
            $address = $newAddress;
        } else {
            $addressId = (int) $request->input('selected_address_id');
            $address = Address::where('id', $addressId)->where('user_id', $user->id)->first();
            if (!$address) {
                $address = Address::where('user_id', $user->id)->first();
                if (!$address) {
                    return redirect()->back()->with('error', 'Please select or add a valid shipping address.');
                }
                $addressId = $address->id;
            }
        }

        // Calculate order subtotal and total
        $totalAmount = 0;
        foreach ($enrichedCart as $item) {
            $qty = $item['quantity'] ?? 1;
            $price = 0;
            if (isset($item['variant']) && !empty($item['variant'])) {
                $price = $item['variant']->sale_price ?? $item['variant']->price ?? 0;
            } elseif (isset($item['product']) && !empty($item['product'])) {
                $price = $item['product']->sale_price ?? $item['product']->price ?? 0;
            } else {
                $price = $item['price'] ?? 0;
            }
            $totalAmount += ($price * $qty);
        }

        if ($totalAmount <= 0) {
            return redirect()->back()->with('error', 'Invalid order total amount.');
        }

        // Generate unique order ID
        $orderTxnId = 'ORD-' . strtoupper(Str::random(10));

        // Create Order entry in database (status = pending)
        $order = Order::create([
            'order_id' => $orderTxnId,
            'type' => 'buy',
            'user_id' => $user->id,
            'amount' => (int) round($totalAmount),
            'discount' => 0,
            'coupon_discount' => 0,
            'address_id' => $addressId,
            'payment_mode' => 'PayU',
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
            'status' => 'pending',
        ]);

        // Create OrderItem records in database
        foreach ($enrichedCart as $item) {
            $qty = $item['quantity'] ?? 1;
            $price = 0;
            if (isset($item['variant']) && !empty($item['variant'])) {
                $price = $item['variant']->sale_price ?? $item['variant']->price ?? 0;
            } elseif (isset($item['product']) && !empty($item['product'])) {
                $price = $item['product']->sale_price ?? $item['product']->price ?? 0;
            } else {
                $price = $item['price'] ?? 0;
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'variation_id' => $item['variant_id'] ?? null,
                'quantity' => $qty,
                'price' => (int) round($price),
                'discount' => 0,
                'status' => 'pending',
            ]);
        }

        // PayU Gateway Parameters (from Admin Settings with config fallback)
        $themeMerchantKey = get_theme_setting('merchant_key');
        $merchantKey = (!empty($themeMerchantKey) && $themeMerchantKey !== 'null') 
            ? $themeMerchantKey 
            : config('payu.merchant_key', 'nQFVLU');

        $themeSalt = get_theme_setting('salt');
        $salt = (!empty($themeSalt) && $themeSalt !== 'null') 
            ? $themeSalt 
            : config('payu.salt', '3LciQ6nTcVgG4p1RKxhBERuFaMoiGwDG');

        $themeActionUrl = get_theme_setting('action_url');
        $actionUrl = (!empty($themeActionUrl) && $themeActionUrl !== 'null') 
            ? $themeActionUrl 
            : config('payu.action_url', 'https://secure.payu.in/_payment');

        $amountFormatted = number_format($totalAmount, 2, '.', '');
        $productInfo = "Order #" . $orderTxnId;
        $firstName = preg_replace('/[^a-zA-Z0-9]/', '', strtok($address->name ?? $user->name ?? 'Customer', ' '));
        if (empty($firstName)) {
            $firstName = 'Customer';
        }
        $email = $user->email ?? 'customer@bikriworld.com';
        $phone = preg_replace('/[^0-9]/', '', $address->mobile ?? $user->mobile ?? '9999999999');

        $surl = route('payment.success');
        $furl = route('payment.failure');

        $udf1 = '';
        $udf2 = '';
        $udf3 = '';
        $udf4 = '';
        $udf5 = '';

        // PayU Hash Sequence: key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5||||||SALT
        $hashSequence = "{$merchantKey}|{$orderTxnId}|{$amountFormatted}|{$productInfo}|{$firstName}|{$email}|{$udf1}|{$udf2}|{$udf3}|{$udf4}|{$udf5}||||||{$salt}";
        $hash = strtolower(hash('sha512', $hashSequence));

        $payData = [
            'key' => $merchantKey,
            'txnid' => $orderTxnId,
            'amount' => $amountFormatted,
            'productinfo' => $productInfo,
            'firstname' => $firstName,
            'email' => $email,
            'phone' => $phone,
            'surl' => $surl,
            'furl' => $furl,
            'hash' => $hash,
            'service_provider' => 'payu_paisa',
            'action_url' => $actionUrl,
            'udf1' => $udf1,
            'udf2' => $udf2,
            'udf3' => $udf3,
            'udf4' => $udf4,
            'udf5' => $udf5,
        ];

        return view('payment.redirect', compact('payData'));
    }

    /**
     * Handle PayU Payment Success Callback (surl).
     */
    public function paymentSuccess(Request $request)
    {
        $data = $request->all();

        $themeMerchantKey = get_theme_setting('merchant_key');
        $merchantKey = (!empty($themeMerchantKey) && $themeMerchantKey !== 'null') 
            ? $themeMerchantKey 
            : config('payu.merchant_key', 'JPbcuh');

        $themeSalt = get_theme_setting('salt');
        $salt = (!empty($themeSalt) && $themeSalt !== 'null') 
            ? $themeSalt 
            : config('payu.salt', 'qB3sv123');

        $txnid = $data['txnid'] ?? null;
        $status = $data['status'] ?? null;
        $amount = $data['amount'] ?? null;
        $productinfo = $data['productinfo'] ?? null;
        $firstname = $data['firstname'] ?? null;
        $email = $data['email'] ?? null;
        $mihpayid = $data['mihpayid'] ?? null;
        $mode = $data['mode'] ?? 'PayU';
        $receivedHash = $data['hash'] ?? null;

        $udf1 = $data['udf1'] ?? '';
        $udf2 = $data['udf2'] ?? '';
        $udf3 = $data['udf3'] ?? '';
        $udf4 = $data['udf4'] ?? '';
        $udf5 = $data['udf5'] ?? '';

        $order = Order::where('order_id', $txnid)->first();
        if (!$order) {
            return redirect()->route('cart.view')->with('error', 'Order record not found.');
        }

        // Validate Status
        if ($status === 'success') {
            // Update Order status to success & paid
            $order->update([
                'status' => 'success',
                'payment_status' => 'paid',
                'payment_id' => $mihpayid ?? $txnid,
                'payment_mode' => $mode,
            ]);

            // Update Order Items
            OrderItem::where('order_id', $order->id)->update(['status' => 'success']);
            $this->invoice($order, $email);

            // Clear Cart Items from DB
            Cart::getCartItemsQuery()->delete();

            return redirect()->route('order.success', $order->uuid)->with('message', 'Payment successful! Your order has been placed.');
        } else {
            $order->update([
                'status' => 'failed',
                'payment_status' => 'failed',
            ]);
            OrderItem::where('order_id', $order->id)->update(['status' => 'failed']);

            return redirect()->route('checkout')->with('error', 'Payment failed or was incomplete.');
        }
    }

    /**
     * Handle PayU Payment Failure Callback (furl).
     */
    public function paymentFailure(Request $request)
    {
        $txnid = $request->input('txnid');
        if ($txnid) {
            $order = Order::where('order_id', $txnid)->first();
            if ($order) {
                $order->update([
                    'status' => 'failed',
                    'payment_status' => 'failed',
                ]);
                OrderItem::where('order_id', $order->id)->update(['status' => 'failed']);
            }
        }

        return redirect()->route('checkout')->with('error', 'Payment failed or was cancelled. Please try again.');
    }

    /**
     * Show Order Success Thank-You Page.
     */
    public function orderSuccess($uuid)
    {
        $order = Order::with(['orderItems.product', 'orderItems.variant', 'address', 'user'])->where('uuid', $uuid)->firstOrFail();
        return view('payment.success', compact('order'));
    }

    /**
     * Dispatch Tax Invoice email to customer upon successful payment.
     *
     * @param Order $order
     * @param string|null $fallbackEmail
     * @return bool
     */
    public function invoice(Order $order, ?string $fallbackEmail = null): bool
    {
        try {
            // Eager load order relationships if not already loaded
            if ($order->exists) {
                try {
                    $order->loadMissing([
                        'orderItems.product',
                        'orderItems.variant',
                        'address',
                        'user',
                        'coupon',
                    ]);
                } catch (\Throwable $e) {
                    // Fallback to currently available relations
                }
            }

            // Determine recipient email
            $recipientEmail = $order->user->email 
                ?? $order->address->email 
                ?? $fallbackEmail 
                ?? null;

            if (empty($recipientEmail)) {
                Log::warning("Order #{$order->order_id}: Customer email not found. Invoice email could not be sent.");
                return false;
            }

            // Send Invoice Email via Laravel Mailable
            Mail::to($recipientEmail)->send(new OrderInvoiceMail($order));

            Log::info("Order #{$order->order_id}: Tax invoice email successfully sent to {$recipientEmail}.");
            return true;
        } catch (\Throwable $e) {
            // Catch error and log so payment redirection is never interrupted
            Log::error("Order #{$order->order_id}: Error sending invoice email: " . $e->getMessage(), [
                'exception' => $e,
            ]);
            return false;
        }
    }

    /**
     * Display printable Tax Invoice in browser.
     *
     * @param string $uuid
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function viewInvoice(string $uuid)
    {
        if (request()->has('download') && request()->get('download') == '1') {
            return $this->downloadInvoice($uuid);
        }

        $order = Order::with(['orderItems.product', 'orderItems.variant', 'address', 'user', 'coupon'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        $mailable = new OrderInvoiceMail($order);

        return view('emails.invoice', [
            'order' => $order,
            'company' => $mailable->company,
            'taxDetails' => $mailable->taxDetails,
            'invoiceNumber' => $mailable->invoiceNumber,
            'amountInWords' => $mailable->amountInWords,
            'isPdfDownload' => false,
        ]);
    }

    /**
     * Generate and download Tax Invoice directly as a PDF file.
     *
     * @param string $uuid
     * @return \Illuminate\Http\Response
     */
    public function downloadInvoice(string $uuid)
    {
        $order = Order::with(['orderItems.product', 'orderItems.variant', 'address', 'user', 'coupon'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        $mailable = new OrderInvoiceMail($order);

        $pdf = Pdf::loadView('emails.invoice', [
            'order' => $order,
            'company' => $mailable->company,
            'taxDetails' => $mailable->taxDetails,
            'invoiceNumber' => $mailable->invoiceNumber,
            'amountInWords' => $mailable->amountInWords,
            'isPdfDownload' => true,
        ]);

        $pdf->setPaper('a4', 'portrait');

        $cleanOrderId = preg_replace('/[^a-zA-Z0-9_-]/', '', $order->order_id);
        $filename = "Tax-Invoice-{$cleanOrderId}.pdf";

        return $pdf->download($filename);
    }
}
