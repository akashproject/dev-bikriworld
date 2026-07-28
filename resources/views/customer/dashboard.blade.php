<x-customer-layout>
    <main class="main">
        <div class="section-box">
            <div class="breadcrumbs-div">
                <div class="container">
                    <ul class="breadcrumb">
                        <li><a class="font-xs color-gray-1000" href="{{ route('website') }}">Home</a></li>
                        <li><a class="font-xs color-gray-500" href="#">My Profile</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <section class="section-box shop-template mt-30">
            <div class="container">
                @if(session()->has('message'))
                    <div class="alert alert-success mb-20" style="border-radius: 8px;">{{ session('message') }}</div>
                @endif
                @if(session()->has('error'))
                    <div class="alert alert-danger mb-20" style="border-radius: 8px;">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger mb-20" style="border-radius: 8px;">
                        <ul class="mb-0" style="list-style-type: disc; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <!-- Left Side Panel (col 5) -->
                    <div class="col-lg-5 col-md-5 col-12 mb-30">
                        <!-- Profile Info Card -->
                        <div class="box-border profile-card mb-30">
                            <div class="profile-header text-center">
                                <div class="profile-avatar-container">
                                    @if(Auth::user()->profile_photo_path)
                                        <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="profile-avatar">
                                    @else
                                        <div class="profile-avatar-placeholder">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <h4 class="font-lg-bold color-brand-3 mt-15">{{ Auth::user()->name }}</h4>
                                <span class="badge bg-soft-success color-success font-xs px-2 mt-5">Verified Customer</span>
                            </div>
                            <div class="profile-details mt-25">
                                <div class="detail-item">
                                    <span class="detail-label">Email Address</span>
                                    <span class="detail-value">{{ Auth::user()->email }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Mobile Number</span>
                                    <span class="detail-value">{{ Auth::user()->mobile ?? 'Not Added' }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Member Since</span>
                                    <span class="detail-value">{{ Auth::user()->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Left Sidebar Menu Box -->
                        <div class="box-border menu-sidebar">
                            <h5 class="font-md-bold color-brand-3 mb-15">Dashboard Navigation</h5>
                            <div class="nav flex-column nav-pills custom-dashboard-tabs" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                <button class="nav-link active text-start mb-2 d-flex align-items-center" id="v-pills-orders-tab" data-bs-toggle="pill" data-bs-target="#v-pills-orders" type="button" role="tab" aria-controls="v-pills-orders" aria-selected="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="nav-icon mr-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20" style="margin-right: 10px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    My Orders
                                    <span class="badge bg-secondary ms-auto font-xs rounded-pill" style="background: rgba(0,0,0,0.1); color: #000;">{{ count($orders) }}</span>
                                </button>
                                <button class="nav-link text-start d-flex align-items-center" id="v-pills-address-tab" data-bs-toggle="pill" data-bs-target="#v-pills-address" type="button" role="tab" aria-controls="v-pills-address" aria-selected="false">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="nav-icon mr-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20" style="margin-right: 10px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Saved Address
                                    <span class="badge bg-secondary ms-auto font-xs rounded-pill" style="background: rgba(0,0,0,0.1); color: #000;">{{ count($addresses) }}</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side Panel (col 7) -->
                    <div class="col-lg-7 col-md-7 col-12">
                        <div class="tab-content" id="v-pills-tabContent">
                            <!-- Orders Tab Panel -->
                            <div class="tab-pane fade show active" id="v-pills-orders" role="tabpanel" aria-labelledby="v-pills-orders-tab">
                                <div class="box-border p-30" style="border-radius: 16px;">
                                    <h4 class="font-md-bold color-brand-3 mb-20">My Orders</h4>
                                    
                                    @if(count($orders) > 0)
                                        <div class="orders-list">
                                            @foreach($orders as $order)
                                                <div class="order-card box-border mb-20 p-20 shadow-sm" style="border-radius: 12px; background: #fff; border: 1px solid #f1f5f9; transition: all 0.2s;">
                                                    <div class="order-card-header d-flex flex-wrap justify-content-between align-items-center border-bottom pb-10 mb-15">
                                                        <div class="mb-2 mb-sm-0">
                                                            <span class="font-xs color-gray-500 d-block">ORDER ID</span>
                                                            <h6 class="color-brand-3 font-sm-bold">{{ $order->order_id }}</h6>
                                                        </div>
                                                        <div class="mb-2 mb-sm-0">
                                                            <span class="font-xs color-gray-500 d-block">DATE</span>
                                                            <p class="font-xs color-brand-3 font-sm-bold m-0">{{ $order->created_at->format('M d, Y H:i') }}</p>
                                                        </div>
                                                        <div>
                                                            <span class="badge {{ $order->status === 'success' ? 'bg-soft-success color-success' : ($order->status === 'failed' ? 'bg-soft-danger color-danger' : 'bg-soft-warning color-warning') }} font-xs">
                                                                {{ ucfirst($order->status) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="order-items-container">
                                                        @foreach($order->orderItems as $item)
                                                            <div class="order-item-row d-flex align-items-center mb-10 pb-10 border-bottom-dashed">
                                                                <div class="order-item-img mr-15" style="width: 50px; height: 50px; border-radius: 8px; overflow: hidden; background: #f8fafc; flex-shrink: 0;">
                                                                    @if($item->product && $item->product->featured_image)
                                                                        <img src="{{ url($item->product->featured_image) }}" alt="{{ $item->product->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                                    @elseif($item->product && $item->product->item && $item->product->item->featured_image)
                                                                        <img src="{{ url($item->product->item->featured_image) }}" alt="{{ $item->product->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                                    @else
                                                                        <div class="no-img-placeholder d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; font-size: 10px; color: #a0aec0; background: #edf2f7;">No Img</div>
                                                                    @endif
                                                                </div>
                                                                <div class="order-item-details flex-grow-1">
                                                                    <h6 class="color-brand-3 font-xs-bold" style="font-size: 13px; line-height: 1.4;">{{ $item->product->title ?? $item->variation->name ?? 'Product' }}</h6>
                                                                    <span class="font-xs color-gray-500">Qty: {{ $item->quantity }} @ ₹{{ number_format($item->price) }}</span>
                                                                </div>
                                                                <div class="order-item-price text-end">
                                                                    <span class="font-sm-bold color-brand-3">₹{{ number_format($item->price * $item->quantity) }}</span>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    
                                                    <div class="order-card-footer d-flex flex-wrap justify-content-between align-items-center mt-15 pt-10 border-top">
                                                        <div class="mb-2 mb-sm-0">
                                                            <span class="font-xs color-gray-500 d-block">Shipping Address:</span>
                                                            <span class="font-xs color-brand-3 font-sm-bold">{{ $order->address->address ?? 'Not Specified' }}, {{ $order->address->city ?? '' }}</span>
                                                        </div>
                                                        <div class="text-sm-end">
                                                            <span class="font-xs color-gray-500 d-block">TOTAL AMOUNT</span>
                                                            <h5 class="color-brand-1 font-md-bold">₹{{ number_format($order->amount) }}</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="empty-state text-center py-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="mb-15" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="60" height="60" style="color: #cbd5e0; margin: 0 auto 15px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                            </svg>
                                            <h5 class="color-gray-500 mb-10">No Orders Found</h5>
                                            <p class="font-xs color-gray-400 mb-20">You haven't placed any orders yet.</p>
                                            <a class="btn btn-buy w-auto" href="{{ route('website') }}">Go Shopping</a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Addresses Tab Panel -->
                            <div class="tab-pane fade" id="v-pills-address" role="tabpanel" aria-labelledby="v-pills-address-tab">
                                <div class="box-border p-30" style="border-radius: 16px;">
                                    <div class="d-flex justify-content-between align-items-center mb-20">
                                        <h4 class="font-md-bold color-brand-3">Saved Addresses</h4>
                                        <button class="btn btn-buy btn-small w-auto" type="button" data-bs-toggle="collapse" data-bs-target="#addNewAddressCollapse" aria-expanded="false" aria-controls="addNewAddressCollapse">
                                            + Add New
                                        </button>
                                    </div>
                                    
                                    <!-- Add New Address Form Collapse -->
                                    <div class="collapse mb-25" id="addNewAddressCollapse">
                                        <div class="box-border p-20 bg-light" style="border-radius: 12px; border: 1px dashed #cbd5e0; background-color: #f8fafc;">
                                            <h5 class="font-sm-bold color-brand-3 mb-15">Add New Delivery Address</h5>
                                            <form action="{{ route('add-new-address') }}" method="POST" id="addAddressForm">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-md-6 col-12 mb-15">
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-xs-bold">Full Name *</label>
                                                            <input type="text" name="name" class="form-control" placeholder="Enter Full Name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-12 mb-15">
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-xs-bold">Mobile Number *</label>
                                                            <input type="text" name="mobile" class="form-control" placeholder="Enter 10-digit Mobile" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-15">
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-xs-bold">Detailed Address *</label>
                                                            <textarea name="address" class="form-control" rows="3" placeholder="Flat, House no., Building, Company, Apartment, Street" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 col-12 mb-15">
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-xs-bold">City *</label>
                                                            <input type="text" name="city" class="form-control" placeholder="City" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 col-12 mb-15">
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-xs-bold">State *</label>
                                                            <input type="text" name="state" class="form-control" placeholder="State">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 col-12 mb-15">
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-xs-bold">Pincode / Zipcode *</label>
                                                            <input type="text" name="zipcode" class="form-control" placeholder="Pincode" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-buy w-auto">Save Address</button>
                                                        <button type="button" class="btn btn-outline-secondary w-auto ms-2" data-bs-toggle="collapse" data-bs-target="#addNewAddressCollapse">Cancel</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    @if(count($addresses) > 0)
                                        <div class="row">
                                            @foreach($addresses as $addr)
                                                <div class="col-md-6 col-12 mb-20">
                                                    <div class="address-itembox box-border p-20 position-relative h-100" style="border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; transition: all 0.2s;">
                                                        <div class="d-flex align-items-center mb-10">
                                                            <h6 class="color-brand-3 font-sm-bold">{{ $addr->name }}</h6>
                                                            @if($loop->first)
                                                                <span class="badge bg-soft-success color-success ms-2 font-xs">Default</span>
                                                            @endif
                                                        </div>
                                                        <p class="font-xs color-gray-500 mb-5">
                                                            <strong>Phone:</strong> {{ $addr->mobile }}
                                                        </p>
                                                        <p class="font-xs color-brand-3 mb-0">
                                                            {{ $addr->address }}, {{ $addr->city }}{{ $addr->state ? ', '.$addr->state : '' }} - <strong>{{ $addr->zipcode }}</strong>
                                                        </p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="empty-state text-center py-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="mb-15" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="60" height="60" style="color: #cbd5e0; margin: 0 auto 15px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <h5 class="color-gray-500 mb-10">No Addresses Saved</h5>
                                            <p class="font-xs color-gray-400 mb-20">You haven't saved any shipping addresses yet.</p>
                                            <button class="btn btn-buy w-auto" type="button" data-bs-toggle="collapse" data-bs-target="#addNewAddressCollapse">Add Address</button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-customer-layout>
