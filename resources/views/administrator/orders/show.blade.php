<x-admin-layout>
    <!-- Header Navigation & Action Toolbar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <a href="{{ route('admin-orders') }}" class="btn btn-outline-secondary btn-sm mb-2">
                <i class="bx bx-arrow-back me-1"></i> Back to Orders
            </a>
            <h4 class="mb-0 fw-bold">
                Order #{{ $order->order_id ?? substr($order->uuid, 0, 8) }}
                @if(strtolower($order->status) == 'success')
                    <span class="badge bg-success fs-6 ms-2">Success</span>
                @elseif(strtolower($order->status) == 'pending')
                    <span class="badge bg-warning fs-6 ms-2">Pending</span>
                @elseif(strtolower($order->status) == 'failed')
                    <span class="badge bg-danger fs-6 ms-2">Failed</span>
                @else
                    <span class="badge bg-secondary fs-6 ms-2">{{ ucfirst($order->status) }}</span>
                @endif
            </h4>
            <span class="text-muted font-xs">Placed on {{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
        </div>
        <div class="d-flex gap-2">
            @if(strtolower($order->type) == 'buy')
                <span class="badge bg-info p-2 px-3 fs-6">Type: Buy</span>
            @else
                <span class="badge bg-warning p-2 px-3 fs-6">Type: Sell</span>
            @endif
        </div>
    </div>

    <!-- Main Content Details -->
    <div class="row g-4">
        <!-- Left Column: Order Items & Pricing Breakdown -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0">Order Items ({{ count($orderItems) }})</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive text-nowrap">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Item Details</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orderItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark">{{ $item->item->title ?? $item->item->name ?? 'Item #' . $item->item_id }}</span>
                                                @if($item->variation)
                                                    <small class="text-muted">Variation: {{ $item->variation->title ?? $item->variation->name ?? 'Default' }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">₹{{ number_format($item->price, 2) }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-center">
                                            @if(strtolower($item->status) == 'success')
                                                <span class="badge bg-label-success">Success</span>
                                            @elseif(strtolower($item->status) == 'pending')
                                                <span class="badge bg-label-warning">Pending</span>
                                            @else
                                                <span class="badge bg-label-danger">{{ ucfirst($item->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-dark">
                                            ₹{{ number_format(($item->price * $item->quantity) - ($item->discount ?? 0), 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No items found for this order.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pricing Summary Footer -->
                <div class="card-footer bg-light border-top">
                    <div class="row justify-content-end">
                        <div class="col-md-6 col-lg-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal:</span>
                                <span class="fw-semibold">₹{{ number_format($orderItems->sum(function($i) { return $i->price * $i->quantity; }), 2) }}</span>
                            </div>
                            @if($order->discount > 0)
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Discount:</span>
                                    <span>-₹{{ number_format($order->discount, 2) }}</span>
                                </div>
                            @endif
                            @if($order->coupon_discount > 0)
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Coupon Discount:</span>
                                    <span>-₹{{ number_format($order->coupon_discount, 2) }}</span>
                                </div>
                            @endif
                            <hr class="my-2">
                            <div class="d-flex justify-content-between text-dark fw-bold fs-5">
                                <span>Grand Total:</span>
                                <span class="text-primary">₹{{ number_format($order->amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Customer & Payment Details -->
        <div class="col-lg-4">
            <!-- Customer Details Card -->
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0"><i class="bx bx-user me-2 text-primary"></i>Customer Info</h5>
                </div>
                <div class="card-body pt-3">
                    @if($order->user)
                        <div class="d-flex flex-column gap-2">
                            <div>
                                <span class="text-muted font-xs d-block">Full Name</span>
                                <strong class="text-dark">{{ $order->user->name }}</strong>
                            </div>
                            <div>
                                <span class="text-muted font-xs d-block">Mobile Number</span>
                                <strong class="text-dark">{{ $order->user->mobile ?? 'N/A' }}</strong>
                            </div>
                            <div>
                                <span class="text-muted font-xs d-block">Email Address</span>
                                <span class="text-dark">{{ $order->user->email ?? 'N/A' }}</span>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Guest Customer</p>
                    @endif
                </div>
            </div>

            <!-- Shipping / Address Card -->
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0"><i class="bx bx-map-pin me-2 text-primary"></i>Delivery Address</h5>
                </div>
                <div class="card-body pt-3">
                    @if($order->address)
                        <div class="d-flex flex-column gap-1">
                            <strong class="text-dark">{{ $order->address->name ?? $order->user->name ?? 'Recipient' }}</strong>
                            <span class="text-muted font-xs">{{ $order->address->address_line1 ?? $order->address->address ?? '' }}</span>
                            <span class="text-muted font-xs">{{ $order->address->city ?? '' }}, {{ $order->address->state ?? '' }} {{ $order->address->pincode ?? '' }}</span>
                            <span class="text-muted font-xs mt-1">Phone: {{ $order->address->phone ?? $order->user->mobile ?? 'N/A' }}</span>
                        </div>
                    @else
                        <p class="text-muted mb-0">No specific delivery address recorded.</p>
                    @endif
                </div>
            </div>

            <!-- Payment & Tracking Card -->
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0"><i class="bx bx-credit-card me-2 text-primary"></i>Payment & Tracking</h5>
                </div>
                <div class="card-body pt-3">
                    <div class="d-flex flex-column gap-2">
                        <div>
                            <span class="text-muted font-xs d-block">Payment Mode</span>
                            <span class="fw-bold text-uppercase text-dark">{{ $order->payment_mode ?? 'COD / Online' }}</span>
                        </div>
                        <div>
                            <span class="text-muted font-xs d-block">Payment Status</span>
                            <span class="badge {{ strtolower($order->payment_status) == 'success' || strtolower($order->payment_status) == 'paid' ? 'bg-success' : 'bg-warning' }}">
                                {{ ucfirst($order->payment_status ?? 'Pending') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-muted font-xs d-block">Delivery Status</span>
                            <span class="badge bg-secondary">{{ ucfirst($order->delivery_status ?? 'Pending') }}</span>
                        </div>
                        @if($order->payment_id)
                            <div>
                                <span class="text-muted font-xs d-block">Payment Transaction ID</span>
                                <small class="text-break text-muted">{{ $order->payment_id }}</small>
                            </div>
                        @endif
                        <div>
                            <span class="text-muted font-xs d-block">System UUID</span>
                            <small class="text-break text-muted">{{ $order->uuid }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
