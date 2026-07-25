<x-admin-layout>
    <!-- Header Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin-orders') }}" class="card text-decoration-none border-0 shadow-sm text-center py-3 {{ !isset($status) ? 'bg-primary text-white' : 'bg-white text-dark' }}">
                <div class="card-body p-2">
                    <h4 class="mb-1 font-weight-bold {{ !isset($status) ? 'text-white' : 'text-primary' }}">{{ $totalCount ?? 0 }}</h4>
                    <span class="font-xs opacity-75">All Orders</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin-orders-filter', 'pending') }}" class="card text-decoration-none border-0 shadow-sm text-center py-3 {{ isset($status) && $status == 'pending' ? 'bg-warning text-white' : 'bg-white text-dark' }}">
                <div class="card-body p-2">
                    <h4 class="mb-1 font-weight-bold {{ isset($status) && $status == 'pending' ? 'text-white' : 'text-warning' }}">{{ $pendingCount ?? 0 }}</h4>
                    <span class="font-xs opacity-75">Pending</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin-orders-filter', 'success') }}" class="card text-decoration-none border-0 shadow-sm text-center py-3 {{ isset($status) && $status == 'success' ? 'bg-success text-white' : 'bg-white text-dark' }}">
                <div class="card-body p-2">
                    <h4 class="mb-1 font-weight-bold {{ isset($status) && $status == 'success' ? 'text-white' : 'text-success' }}">{{ $successCount ?? 0 }}</h4>
                    <span class="font-xs opacity-75">Completed</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin-orders-filter', 'failed') }}" class="card text-decoration-none border-0 shadow-sm text-center py-3 {{ isset($status) && $status == 'failed' ? 'bg-danger text-white' : 'bg-white text-dark' }}">
                <div class="card-body p-2">
                    <h4 class="mb-1 font-weight-bold {{ isset($status) && $status == 'failed' ? 'text-white' : 'text-danger' }}">{{ $failedCount ?? 0 }}</h4>
                    <span class="font-xs opacity-75">Failed</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin-orders-filter', 'buy') }}" class="card text-decoration-none border-0 shadow-sm text-center py-3 {{ isset($status) && $status == 'buy' ? 'bg-info text-white' : 'bg-white text-dark' }}">
                <div class="card-body p-2">
                    <h4 class="mb-1 font-weight-bold {{ isset($status) && $status == 'buy' ? 'text-white' : 'text-info' }}">{{ $buyCount ?? 0 }}</h4>
                    <span class="font-xs opacity-75">Buy Orders</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('admin-orders-filter', 'sell') }}" class="card text-decoration-none border-0 shadow-sm text-center py-3 {{ isset($status) && $status == 'sell' ? 'bg-secondary text-white' : 'bg-white text-dark' }}">
                <div class="card-body p-2">
                    <h4 class="mb-1 font-weight-bold {{ isset($status) && $status == 'sell' ? 'text-white' : 'text-secondary' }}">{{ $sellCount ?? 0 }}</h4>
                    <span class="font-xs opacity-75">Sell Orders</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Main Orders Card -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="card-title mb-0">
                <h5 class="mb-0">
                    Orders Management 
                    @if(isset($status))
                        <span class="badge bg-primary ms-2 text-capitalize">{{ $status }}</span>
                    @endif
                </h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <form method="GET" action="{{ route('admin-orders') }}" class="d-flex gap-2">
                    <div class="input-group input-group-merge">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search Order ID, Customer, Phone..." value="{{ request('search') }}">
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin-orders') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mx-4 mt-3 alert alert-success alert-dismissible" role="alert">
                {{ session()->get('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session()->has('error'))
            <div class="mx-4 mt-3 alert alert-danger alert-dismissible" role="alert">
                {{ session()->get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card-body">
            @if(isset($orders) && count($orders) > 0)
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Payment Mode</th>
                                <th>Delivery Status</th>
                                <th>Order Status</th>
                                <th>Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin-order-detail', $order->uuid) }}" class="fw-bold text-primary">
                                            #{{ $order->order_id ?? substr($order->uuid, 0, 8) }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold color-gray-900">{{ $order->user->name ?? 'Guest User' }}</span>
                                            <small class="text-muted">{{ $order->user->mobile ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if(strtolower($order->type) == 'buy')
                                            <span class="badge bg-label-info">Buy</span>
                                        @else
                                            <span class="badge bg-label-warning">Sell</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong class="text-dark">₹{{ number_format($order->amount, 2) }}</strong>
                                        @if($order->discount > 0)
                                            <small class="text-success d-block">(-₹{{ number_format($order->discount, 2) }})</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-uppercase font-xs fw-semibold">{{ $order->payment_mode ?? 'N/A' }}</span>
                                        @if($order->payment_status)
                                            <small class="d-block text-capitalize {{ strtolower($order->payment_status) == 'success' || strtolower($order->payment_status) == 'paid' ? 'text-success' : 'text-danger' }}">
                                                {{ $order->payment_status }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-label-secondary text-capitalize">
                                            {{ $order->delivery_status ?? 'Pending' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(strtolower($order->status) == 'success')
                                            <span class="badge bg-success">Success</span>
                                        @elseif(strtolower($order->status) == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif(strtolower($order->status) == 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-xs text-muted">{{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : 'N/A' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin-order-detail', $order->uuid) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-show me-1"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-4">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bx bx-shopping-bag display-4 text-muted mb-2"></i>
                    <h5 class="text-muted">No Orders Found</h5>
                    <p class="font-xs text-muted">There are no orders matching your selected filter criteria.</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
