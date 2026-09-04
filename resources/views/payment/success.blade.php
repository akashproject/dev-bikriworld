<x-guest-layout>
    <main class="main">
        <div class="section-box">
            <div class="breadcrumbs-div">
                <div class="container">
                    <ul class="breadcrumb">
                        <li><a class="font-xs color-gray-1000" href="/">Home</a></li>
                        <li><a class="font-xs color-gray-500" href="javascript:void(0)">Checkout</a></li>
                        <li><a class="font-xs color-gray-500" href="javascript:void(0)">Order Confirmation</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <section class="section-box shop-template mt-30 mb-50">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="box-border p-4 shadow-sm rounded-4 text-center bg-white mb-30">
                            <div class="mb-20">
                                <span class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 70px; height: 70px; font-size: 32px;">✓</span>
                            </div>
                            <h3 class="font-xl-bold color-brand-3 mb-10">Thank You For Your Order!</h3>
                            <p class="font-md color-gray-600 mb-20">Your payment has been successfully processed and your order is confirmed.</p>
                            
                            <div class="p-3 bg-light rounded-3 d-inline-block mb-30">
                                <span class="font-sm color-gray-500">Order ID:</span>
                                <strong class="font-md color-brand-3 ms-2">{{ $order->order_id }}</strong>
                            </div>

                            <div class="row text-start border-top pt-25 mt-10">
                                <div class="col-md-6 mb-20">
                                    <h6 class="font-md-bold color-brand-3 mb-10">Shipping Address</h6>
                                    @if($order->address)
                                        <p class="font-sm color-gray-700 mb-5"><strong>{{ $order->address->name }}</strong></p>
                                        <p class="font-xs color-gray-600 mb-5">Phone: {{ $order->address->mobile }}</p>
                                        <p class="font-xs color-gray-600 mb-0">{{ $order->address->address }}, {{ $order->address->city }}{{ $order->address->state ? ', '.$order->address->state : '' }} - {{ $order->address->zipcode }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-20 text-md-end">
                                    <h6 class="font-md-bold color-brand-3 mb-10">Payment Info</h6>
                                    <p class="font-xs color-gray-600 mb-5">Payment Mode: <strong>{{ $order->payment_mode ?? 'PayU' }}</strong></p>
                                    <p class="font-xs color-gray-600 mb-5">Payment Status: <span class="badge bg-success text-white px-2 py-1">Paid</span></p>
                                    <p class="font-xs color-gray-600 mb-0">Txn Ref ID: {{ $order->payment_id }}</p>
                                </div>
                            </div>

                            <div class="border-top pt-20 mt-10 text-start">
                                <h6 class="font-md-bold color-brand-3 mb-15">Order Items</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Product</th>
                                                <th class="text-center">Price</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->orderItems as $item)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if($item->product)
                                                                <span class="font-sm-bold color-brand-3">{{ $item->product->title }}</span>
                                                            @else
                                                                <span class="font-sm-bold color-brand-3">Item #{{ $item->product_id }}</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td class="text-center font-sm">₹{{ number_format($item->price) }}</td>
                                                    <td class="text-center font-sm">{{ $item->quantity }}</td>
                                                    <td class="text-end font-sm-bold">₹{{ number_format($item->price * $item->quantity) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end font-md-bold">Total Paid:</td>
                                                <td class="text-end font-lg-bold color-brand-3">₹{{ number_format($order->amount) }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="mt-30 d-flex justify-content-center gap-3 flex-wrap">
                                <a href="{{ route('order.invoice.download', $order->uuid) }}" class="btn btn-buy w-auto px-4 d-inline-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                    </svg>
                                    Save PDF Invoice
                                </a>
                                <a href="{{ route('order.invoice', $order->uuid) }}" target="_blank" class="btn btn-border w-auto px-4 d-inline-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                        <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                                        <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
                                    </svg>
                                    View Tax Invoice
                                </a>
                                <a href="/" class="btn btn-border w-auto px-4">Continue Shopping</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
