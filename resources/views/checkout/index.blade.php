<x-guest-layout>
    <main class="main">
      <div class="section-box">
        <div class="breadcrumbs-div">
          <div class="container">
            <ul class="breadcrumb">
              <li><a class="font-xs color-gray-1000" href="index.html">Home</a></li>
              <li><a class="font-xs color-gray-500" href="shop-grid.html">Shop</a></li>
              <li><a class="font-xs color-gray-500" href="shop-cart.html">Checkout</a></li>
            </ul>
          </div>
        </div>
      </div>
      <section class="section-box shop-template">
        <div class="container">
          <div class="row box-border">
            <div class="col-lg-8 mb-2">
                <h5 class="font-md-bold mb-20">Your Order</h5>
                @php
                  $checkoutSubtotal = 0;
                  if (isset($cartItems) && is_iterable($cartItems)) {
                      foreach ($cartItems as $item) {
                          $qty = $item['quantity'] ?? 1;
                          $itemPrice = 0;
                          if (isset($item['variant']) && !empty($item['variant'])) {
                              $itemPrice = $item['variant']->sale_price ?? $item['variant']->price ?? 0;
                          } elseif (isset($item['product']) && !empty($item['product'])) {
                              $itemPrice = $item['product']->sale_price ?? $item['product']->price ?? 0;
                          } else {
                              $itemPrice = $item['price'] ?? 0;
                          }
                          $checkoutSubtotal += ($itemPrice * $qty);
                      }
                  }
                  $checkoutTotal = $checkoutSubtotal;
                @endphp
                <div class="listCheckout">
                @foreach ($cartItems as $key => $item)
                  @php
                    $isItemOutOfStock = false;
                    if (isset($item['variant']) && $item['variant']) {
                        $isItemOutOfStock = ($item['variant']->stock <= 0 || $item['variant']->status !== '1');
                    } elseif (isset($item['product']) && $item['product']) {
                        $isItemOutOfStock = $item['product']->isOutOfStock();
                    }
                  @endphp
                  <div class="item-wishlist @if($isItemOutOfStock) is-out-of-stock @endif">
                    <div class="wishlist-product">
                      <div class="product-wishlist">
                        <div class="product-image">
                          @if($isItemOutOfStock)
                            <span class="label label-out-of-stock">Out of Stock</span>
                            <div class="product-out-of-stock-band">
                              <span class="band-text">
                                <svg class="band-icon" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                  <circle cx="12" cy="12" r="10"></circle>
                                  <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                                </svg>
                                Out of Stock
                              </span>
                            </div>
                          @endif
                          <a href="{{ route('product',$item['product']->slug) }}">
                            <img src="{{ ( $item['variant']->featured_image )?$item['variant']->featured_image:url($item['product']->item->featured_image) }}" alt="{{$item['product']->title}}">
                          </a>
                        </div>
                        <div class="product-info"><a href="{{ route('product',$item['product']->slug) }}">
                            <h6 class="color-brand-3">{{ $item['product']->title }}</h6></a>
                          <div class="rating"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><span class="font-xs color-gray-500"> (65)</span></div>
                        </div>
                      </div>
                    </div>
                    <div class="wishlist-status">
                      <h5 class="color-gray-500">x{{ $item['quantity'] ?? 1 }}</h5>
                    </div>
                    <div class="wishlist-price">
                      <h4 class="color-brand-3 font-lg-bold">₹{{ number_format($item['variant']->sale_price ?? $item['variant']->price ?? $item['price'] ?? 0) }}</h4>
                      @if($isItemOutOfStock)
                        <span class="stock-status-pill">Out of Stock</span>
                      @endif
                    </div>
                  </div>
                @endforeach
                </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group d-flex mt-15">
                  <input class="form-control mr-15" placeholder="Enter Your Coupon">
                  <button class="btn btn-buy w-auto">Apply</button>
                </div>
                <div class="form-group mb-0">
                  <div class="row mb-10">
                    <div class="col-lg-6 col-6"><span class="font-md-bold color-brand-3">Subtotal</span></div>
                    <div class="col-lg-6 col-6 text-end"><span class="font-lg-bold color-brand-3">₹{{ number_format($checkoutSubtotal) }}</span></div>
                  </div>
                  <div class="border-bottom mb-10 pb-5">
                    <div class="row">
                      <div class="col-lg-6 col-6"><span class="font-md-bold color-brand-3">Delivery Fee</span></div>
                      <div class="col-lg-6 col-6 text-end"><span class="font-lg-bold color-brand-3">Free</span></div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-lg-6 col-6"><span class="font-md-bold color-brand-3">Total</span></div>
                    <div class="col-lg-6 col-6 text-end"><span class="font-lg-bold color-brand-3">₹{{ number_format($checkoutTotal) }}</span></div>
                  </div>
                </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <form method="post" action="{{ route('payment.initiate') }}" id="checkout_place_order_form">
                @csrf
                <div class="box-border">
                  @if(session()->has('message'))
                    <div class="alert alert-success mb-20">{{ session('message') }}</div>
                  @endif
                  @if(session()->has('error'))
                    <div class="alert alert-danger mb-20">{{ session('error') }}</div>
                  @endif
                  @if($errors->any())
                    <div class="alert alert-danger mb-20">
                      <ul class="mb-0" style="list-style-type: disc; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif

                  <h5 class="font-md-bold color-brand-3 mb-20">Select Shipping Address</h5>

                  <!-- Address Cards Selection Grid -->
                  <div class="address-selection-container mb-25">
                    <div class="row g-3">
                      @if(isset($addresses) && count($addresses) > 0)
                        @foreach($addresses as $index => $addr)
                          <div class="col-md-6 col-12 mb-15">
                            <label class="address-card {{ $index === 0 ? 'active' : '' }}" for="address_{{ $addr->id }}">
                              <div class="card-radio-header">
                                <input type="radio" name="selected_address_id" id="address_{{ $addr->id }}" value="{{ $addr->id }}" class="address-radio-input" {{ $index === 0 ? 'checked' : '' }}>
                                <span class="card-title-name">{{ $addr->name }}</span>
                                @if($index === 0)
                                  <span class="badge bg-primary ms-auto font-xs">Default</span>
                                @endif
                              </div>
                              <div class="card-mobile-text">
                                Phone: {{ $addr->mobile }}
                              </div>
                              <div class="card-address-text">
                                {{ $addr->address }}, {{ $addr->city }}{{ $addr->state ? ', '.$addr->state : '' }} - <strong>{{ $addr->zipcode }}</strong>
                              </div>
                            </label>
                          </div>
                        @endforeach
                      @endif

                      <!-- Add New Address Option Card -->
                      <div class="col-md-6 col-12 mb-15">
                        <label class="address-card new-address-card {{ (!isset($addresses) || count($addresses) === 0) ? 'active' : '' }}" for="address_new">
                          <div class="card-radio-header w-100 justify-content-center">
                            <input type="radio" name="selected_address_id" id="address_new" value="new" class="address-radio-input" {{ (!isset($addresses) || count($addresses) === 0) ? 'checked' : '' }}>
                            <span class="new-address-icon">+</span>
                            <span class="font-md-bold color-brand-1">Add New Address</span>
                          </div>
                          <p class="font-xs color-gray-500 text-center mt-5 mb-0">Enter a new delivery address</p>
                        </label>
                      </div>
                    </div>
                  </div>

                  <!-- New Address Form Fields (Visible only when Add New Address is selected) -->
                  <div id="new-address-form-wrapper" style="{{ (isset($addresses) && count($addresses) > 0) ? 'display: none;' : '' }}">
                    <div class="border-top pt-20 mt-10">
                      <h6 class="font-md-bold color-brand-3 mb-15">New Address Details</h6>
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-12">
                          <div class="form-group">
                            <label class="font-xs color-gray-700 fw-bold mb-5">Full Name *</label>
                            <input class="form-control font-sm new-addr-input" type="text" placeholder="Full Name" name="name" {{ (!isset($addresses) || count($addresses) === 0) ? 'required' : '' }}>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                          <div class="form-group">
                            <label class="font-xs color-gray-700 fw-bold mb-5">Mobile Number *</label>
                            <input class="form-control font-sm new-addr-input" type="text" placeholder="10-digit mobile number" name="mobile" {{ (!isset($addresses) || count($addresses) === 0) ? 'required' : '' }}>
                          </div>
                        </div>
                        <div class="col-lg-12 col-12">
                          <div class="form-group">
                            <label class="font-xs color-gray-700 fw-bold mb-5">Street / Building / House No. *</label>
                            <input class="form-control font-sm new-addr-input" type="text" placeholder="Floor / Building / Apartment" name="address" {{ (!isset($addresses) || count($addresses) === 0) ? 'required' : '' }}>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                          <div class="form-group">
                            <label class="font-xs color-gray-700 fw-bold mb-5">City *</label>
                            <input class="form-control font-sm new-addr-input" type="text" placeholder="City" name="city" {{ (!isset($addresses) || count($addresses) === 0) ? 'required' : '' }}>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                          <div class="form-group">
                            <label class="font-xs color-gray-700 fw-bold mb-5">PostCode / ZIP *</label>
                            <input class="form-control font-sm new-addr-input" type="text" placeholder="PostCode / ZIP" name="zipcode" {{ (!isset($addresses) || count($addresses) === 0) ? 'required' : '' }}>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                          <div class="form-group">
                            <label class="font-xs color-gray-700 fw-bold mb-5">State (Optional)</label>
                            <input class="form-control font-sm" type="text" placeholder="State" name="state">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row mt-20">
                  <div class="col-lg-12 mb-20 text-end">
                    <button type="submit" class="btn btn-buy w-auto px-4 py-3 arrow-next">Place Order</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
       </div>
      </section>
      <section class="section-box mt-90 mb-50">
        <div class="container">
          <ul class="list-col-5">
            <li>
              <div class="item-list">
                <div class="icon-left"><img src="{{ url('/assets/frontend/images/template/delivery.svg') }}" alt="Ecom"></div>
                <div class="info-right">
                  <h5 class="font-lg-bold color-gray-100">Free Delivery</h5>
                  <p class="font-sm color-gray-500">From all orders over $10</p>
                </div>
              </div>
            </li>
            <li>
              <div class="item-list">
                <div class="icon-left"><img src="{{ url('/assets/frontend/images/template/support.svg') }}" alt="Ecom"></div>
                <div class="info-right">
                  <h5 class="font-lg-bold color-gray-100">Support 24/7</h5>
                  <p class="font-sm color-gray-500">Shop with an expert</p>
                </div>
              </div>
            </li>
            <li>
              <div class="item-list">
                <div class="icon-left"><img src="{{ url('/assets/frontend/images/template/voucher.svg') }}" alt="Ecom"></div>
                <div class="info-right">
                  <h5 class="font-lg-bold color-gray-100">Gift voucher</h5>
                  <p class="font-sm color-gray-500">Refer a friend</p>
                </div>
              </div>
            </li>
            <li>
              <div class="item-list">
                <div class="icon-left"><img src="{{ url('/assets/frontend/images/template/return.svg') }}" alt="Ecom"></div>
                <div class="info-right">
                  <h5 class="font-lg-bold color-gray-100">Return &amp; Refund</h5>
                  <p class="font-sm color-gray-500">Free return over $200</p>
                </div>
              </div>
            </li>
            <li>
              <div class="item-list">
                <div class="icon-left"><img src="{{ url('/assets/frontend/images/template/secure.svg') }}" alt="Ecom"></div>
                <div class="info-right">
                  <h5 class="font-lg-bold color-gray-100">Secure payment</h5>
                  <p class="font-sm color-gray-500">100% Protected</p>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </section>
      <div class="modal fade" id="ModalFiltersForm" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-xl">
          <div class="modal-content apply-job-form">
            <div class="modal-header">
              <h5 class="modal-title color-gray-1000 filters-icon">Addvance Fillters</h5>
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-30">
              <div class="row">
                <div class="col-w-1">
                  <h6 class="color-gray-900 mb-0">Brands</h6>
                  <ul class="list-checkbox">
                    <li>
                      <label class="cb-container">
                        <input type="checkbox" checked="checked"><span class="text-small">Apple</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Samsung</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Baseus</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Remax</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Handtown</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Elecom</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Razer</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Auto Focus</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Nillkin</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Logitech</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">ChromeBook</span><span class="checkmark"></span>
                      </label>
                    </li>
                  </ul>
                </div>
                <div class="col-w-1">
                  <h6 class="color-gray-900 mb-0">Special offers</h6>
                  <ul class="list-checkbox">
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">On sale</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox" checked="checked"><span class="text-small">FREE shipping</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Big deals</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Shop Mall</span><span class="checkmark"></span>
                      </label>
                    </li>
                  </ul>
                  <h6 class="color-gray-900 mb-0 mt-40">Ready to ship in</h6>
                  <ul class="list-checkbox">
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">1 business day</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox" checked="checked"><span class="text-small">1&ndash;3 business days</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">in 1 week</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Shipping now</span><span class="checkmark"></span>
                      </label>
                    </li>
                  </ul>
                </div>
                <div class="col-w-1">
                  <h6 class="color-gray-900 mb-0">Ordering options</h6>
                  <ul class="list-checkbox">
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Accepts gift cards</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Customizable</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox" checked="checked"><span class="text-small">Can be gift-wrapped</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Installment 0%</span><span class="checkmark"></span>
                      </label>
                    </li>
                  </ul>
                  <h6 class="color-gray-900 mb-0 mt-40">Rating</h6>
                  <ul class="list-checkbox">
                    <li class="mb-5"><a href="#"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(5 stars)</span></a></li>
                    <li class="mb-5"><a href="#"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(4 stars)</span></a></li>
                    <li class="mb-5"><a href="#"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(3 stars)</span></a></li>
                    <li class="mb-5"><a href="#"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(2 stars)</span></a></li>
                    <li class="mb-5"><a href="#"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star-gray.svg') }}" alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(1 star)</span></a></li>
                  </ul>
                </div>
                <div class="col-w-2">
                  <h6 class="color-gray-900 mb-0">Material</h6>
                  <ul class="list-checkbox">
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Nylon (8)</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Tempered Glass (5)</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox" checked="checked"><span class="text-small">Liquid Silicone Rubber (5)</span><span class="checkmark"></span>
                      </label>
                    </li>
                    <li>
                      <label class="cb-container">
                        <input type="checkbox"><span class="text-small">Aluminium Alloy (3)</span><span class="checkmark"></span>
                      </label>
                    </li>
                  </ul>
                  <h6 class="color-gray-900 mb-20 mt-40">Product tags</h6>
                  <div><a class="btn btn-border mr-5" href="#">Games</a><a class="btn btn-border mr-5" href="#">Electronics</a><a class="btn btn-border mr-5" href="#">Video</a><a class="btn btn-border mr-5" href="#">Cellphone</a><a class="btn btn-border mr-5" href="#">Indoor</a><a class="btn btn-border mr-5" href="#">VGA Card</a><a class="btn btn-border mr-5" href="#">USB</a><a class="btn btn-border mr-5" href="#">Lightning</a><a class="btn btn-border mr-5" href="#">Camera</a></div>
                </div>
              </div>
            </div>
            <div class="modal-footer justify-content-start pl-30"><a class="btn btn-buy w-auto" href="#">Apply Fillter</a><a class="btn font-sm-bold color-gray-500" href="#">Reset Fillter</a></div>
          </div>
        </div>
      </div>
    </main>
</x-guest-layout>    