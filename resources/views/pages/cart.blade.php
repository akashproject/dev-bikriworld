<x-guest-layout>
    <main class="main">
      <div class="section-box">
        <div class="breadcrumbs-div">
          <div class="container">
            <ul class="breadcrumb">
              <li><a class="font-xs color-gray-1000" href="index.html">Home</a></li>
              <li><a class="font-xs color-gray-500" href="shop-grid.html">Shop</a></li>
              <li><a class="font-xs color-gray-500" href="shop-cart.html">Cart</a></li>
            </ul>
          </div>
        </div>
      </div>
      @if(Auth::user())
        @if(count($cartItems) > 0)
        @php
            $subtotal = 0;
            $totalCount = 0;
            $price = 0;
            foreach ($cartItems as $item) {
                $qty = $item['quantity'] ?? 1;
                $subtotal += ($item['variant']->sale_price * $qty);
                $price += ($item['variant']->price * $qty);
                $totalCount += $qty;
            }
            $platformFee = 100;
            $grandTotal = $subtotal + $platformFee;
            $totalDiscount = $price - $subtotal;
        @endphp
        <section class="section-box shop-template">
          <div class="container">
            <div class="row">
              <div class="col-lg-8">
                <div class="box-carts">
                  <div class="head-wishlist">
                    <div class="item-wishlist">
                      <div class="wishlist-cb">
                        <input class="cb-layout cb-all" type="checkbox">
                      </div>
                      <div class="wishlist-product"><span class="font-md-bold color-brand-3">Product</span></div>
                      <div class="wishlist-price"><span class="font-md-bold color-brand-3">Price</span></div>
                      <div class="wishlist-status"><span class="font-md-bold color-brand-3">Quantity</span></div>
                      <div class="wishlist-remove"><span class="font-md-bold color-brand-3">Remove</span></div>
                    </div>
                  </div>
                  <div class="content-wishlist mb-20">
                    @foreach ($cartItems as $key => $item)
                      @php
                        $itemOutOfStock = false;
                        if (isset($item['variant']) && $item['variant']) {
                            $itemOutOfStock = ($item['variant']->stock <= 0 || $item['variant']->status !== '1');
                        } elseif (isset($item['product']) && $item['product']) {
                            $itemOutOfStock = $item['product']->isOutOfStock();
                        }
                      @endphp
                      <div class="item-wishlist @if($itemOutOfStock) is-out-of-stock @endif">
                          <div class="wishlist-cb">
                            <input class="cb-layout cb-select" type="checkbox">
                          </div>
                          <div class="wishlist-product">
                            <div class="product-wishlist">
                              <div class="product-image">
                                @if($itemOutOfStock)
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
                                  <img src="{{ ( $item['variant']->featured_image )?$item['variant']->featured_image:$item['product']->item->featured_image }}" alt="{{$item['product']->title}}">
                                </a>
                              </div>
                              <div class="product-info"><a href="{{ route('product',$item['product']->slug) }}">
                                <h6 class="color-brand-3">{{ $item['product']->title }}</h6></a>
                                <div class="rating">
                                  <img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                                  <img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                                  <img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                                  <img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                                  <img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                                  <span class="font-xs color-gray-500"> (65)</span></div>
                                </div>
                              </div>
                            </div>
                          <div class="wishlist-price">
                            <h4 class="color-brand-3">₹{{ number_format($item['variant']->sale_price ?? $item['price'] ?? 0) }}</h4>
                            @if($itemOutOfStock)
                              <span class="stock-status-pill">Out of Stock</span>
                            @endif
                          </div>
                          <div class="wishlist-status">
                            <div class="box-quantity">
                              <div class="input-quantity">
                                <input class="font-xl color-brand-3 quantity-input" type="text" value="{{ $item['quantity'] ?? 1 }}" data-product-id="{{ $item['product_id'] }}" data-price="{{ $item['variant']->sale_price ?? $item['price'] ?? 0 }}"><span class="minus-cart"></span><span class="plus-cart"></span>
                              </div>
                            </div>
                          </div>
                          <div class="wishlist-remove"><a class="btn btn-delete" href="javascript:void(0)" onclick="remove_form_cart({{$item['product_id']}})"></a></div>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                
                <div class="summary-cart">
                  <h4 class="mb-3 border-bottom p-3"> Price Summary </h4>
                  <div class=" mb-10">
                    <div class="row">
                      <div class="col-6"><span class="font-md-bold color-gray-500">Price ( <span id="summary-item-count">{{ $totalCount }}</span> Items )</span></div>
                      <div class="col-6 text-end">
                        <p>₹<span id="summary-subtotal">{{ number_format($subtotal) }}</span></p>
                      </div>
                    </div>
                  </div>
                  <div class=" mb-10">
                    <div class="row">
                      <div class="col-6"><span class="font-md-bold color-gray-500">Discount</span></div>
                      <div class="col-6 text-end">
                        <p class="color-success">-{{ $totalDiscount }}</p>
                      </div>
                    </div>
                  </div>
                  <div class=" mb-10">
                    <div class="row">
                      <div class="col-6"><span class="font-md-bold color-gray-500">Platform Fee</span></div>
                      <div class="col-6 text-end">
                        <p>₹<span id="summary-platform-fee">100</span></p>
                      </div>
                    </div>
                  </div>
                  <div class=" mb-10">
                    <div class="row">
                      <div class="col-6"><span class="font-md-bold color-gray-500">Delivary</span></div>
                      <div class="col-6 text-end">
                        <p>₹<span id="summary-platform-fee">Free</span></p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-10">
                    <div class="row">
                      <div class="col-6"><span class="font-md-bold color-gray-500">Total</span></div>
                      <div class="col-6 text-end">
                        <p><strong>₹<span id="summary-total">{{ number_format($grandTotal) }}</span><strong></p>
                      </div>
                    </div>
                  </div>
                  <div class="box-button"><a class="btn btn-buy proceed_to_checkout" href="{{ route('checkout') }}">Proceed To CheckOut</a></div>
                </div>
                <div class="box-cart-right p-20">
                  <h5 class="font-md-bold mb-10">Apply Coupon</h5><span class="font-sm-bold mb-5 d-inline-block color-gray-500">Using A Promo Code?</span>
                  <div class="form-group d-flex">
                    <input class="form-control mr-15" placeholder="Enter Your Coupon">
                    <button class="btn btn-buy w-auto">Apply</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        @else
          <div class="empy-cart">
              <i class=" fas fa-cart"></i>
          </div>
        @endif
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
        <section class="section-box box-newsletter">
          <div class="container">
            <div class="row">
              <div class="col-lg-6 col-md-7 col-sm-12">
                <h3 class="color-white">Subscrible &amp; Get <span class="color-warning">10%</span> Discount</h3>
                <p class="font-lg color-white">Get E-mail updates about our latest shop and <span class="font-lg-bold">special offers.</span></p>
              </div>
              <div class="col-lg-4 col-md-5 col-sm-12">
                <div class="box-form-newsletter mt-15">
                  <form class="form-newsletter">
                    <input class="input-newsletter font-xs" value="" placeholder="Your email Address">
                    <button class="btn btn-brand-2">Sign Up</button>
                  </form>
                </div>
              </div>
            </div>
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
        <div class="modal fade" id="ModalQuickview" tabindex="-1" aria-hidden="true" style="display: none;">
          <div class="modal-dialog modal-xl">
            <div class="modal-content apply-job-form">
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
              <div class="modal-body p-30">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="gallery-image">
                      <div class="galleries-2">
                        <div class="detail-gallery">
                          <div class="product-image-slider-2">
                            <figure class="border-radius-10"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-1.jpg') }}" alt="product image"></figure>
                            <figure class="border-radius-10"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-2.jpg') }}" alt="product image"></figure>
                            <figure class="border-radius-10"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-3.jpg') }}" alt="product image"></figure>
                            <figure class="border-radius-10"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-4.jpg') }}" alt="product image"></figure>
                            <figure class="border-radius-10"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-5.jpg') }}" alt="product image"></figure>
                            <figure class="border-radius-10"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-6.jpg') }}" alt="product image"></figure>
                            <figure class="border-radius-10"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-7.jpg') }}" alt="product image"></figure>
                          </div>
                        </div>
                        <div class="slider-nav-thumbnails-2">
                          <div>
                            <div class="item-thumb"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-1.jpg') }}" alt="product image"></div>
                          </div>
                          <div>
                            <div class="item-thumb"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-2.jpg') }}" alt="product image"></div>
                          </div>
                          <div>
                            <div class="item-thumb"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-3.jpg') }}" alt="product image"></div>
                          </div>
                          <div>
                            <div class="item-thumb"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-4.jpg') }}" alt="product image"></div>
                          </div>
                          <div>
                            <div class="item-thumb"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-5.jpg') }}" alt="product image"></div>
                          </div>
                          <div>
                            <div class="item-thumb"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-6.jpg') }}" alt="product image"></div>
                          </div>
                          <div>
                            <div class="item-thumb"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-7.jpg') }}" alt="product image"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="box-tags">
                      <div class="d-inline-block mr-25"><span class="font-sm font-medium color-gray-900">Category:</span><a class="link" href="#">Smartphones</a></div>
                      <div class="d-inline-block"><span class="font-sm font-medium color-gray-900">Tags:</span><a class="link" href="#">Blue</a>,<a class="link" href="#">Smartphone</a></div>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="product-info">
                      <h5 class="mb-15">SAMSUNG Galaxy S22 Ultra, 8K Camera & Video, Brightest Display Screen, S Pen Pro</h5>
                      <div class="info-by"><span class="bytext color-gray-500 font-xs font-medium">by</span><a class="byAUthor color-gray-900 font-xs font-medium" href="shop-vendor-list.html"> Ecom Tech</a>
                        <div class="rating d-inline-block"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><img src="{{ url('/assets/frontend/images/template/icons/star.svg') }}" alt="Ecom"><span class="font-xs color-gray-500 font-medium"> (65 reviews)</span></div>
                      </div>
                      <div class="border-bottom pt-10 mb-20"></div>
                      <div class="box-product-price">
                        <h3 class="color-brand-3 price-main d-inline-block mr-10">$2856.3</h3><span class="color-gray-500 price-line font-xl line-througt">$3225.6</span>
                      </div>
                      <div class="product-description mt-10 color-gray-900">
                        <ul class="list-dot">
                          <li>8k super steady video</li>
                          <li>Nightography plus portait mode</li>
                          <li>50mp photo resolution plus bright display</li>
                          <li>Adaptive color contrast</li>
                          <li>premium design & craftmanship</li>
                          <li>Long lasting battery plus fast charging</li>
                        </ul>
                      </div>
                      <div class="box-product-color mt-10">
                        <p class="font-sm color-gray-900">Color:<span class="color-brand-2 nameColor">Pink Gold</span></p>
                        <ul class="list-colors">
                          <li class="disabled"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-1.jpg') }}" alt="Ecom" title="Pink"></li>
                          <li><img src="{{ url('/assets/frontend/images/page/product/img-gallery-2.jpg') }}" alt="Ecom" title="Gold"></li>
                          <li><img src="{{ url('/assets/frontend/images/page/product/img-gallery-3.jpg') }}" alt="Ecom" title="Pink Gold"></li>
                          <li><img src="{{ url('/assets/frontend/images/page/product/img-gallery-4.jpg') }}" alt="Ecom" title="Silver"></li>
                          <li class="active"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-5.jpg') }}" alt="Ecom" title="Pink Gold"></li>
                          <li class="disabled"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-6.jpg') }}" alt="Ecom" title="Black"></li>
                          <li class="disabled"><img src="{{ url('/assets/frontend/images/page/product/img-gallery-7.jpg') }}" alt="Ecom" title="Red"></li>
                        </ul>
                      </div>
                      <div class="box-product-style-size mt-10">
                        <div class="row">
                          <div class="col-lg-12 mb-10">
                            <p class="font-sm color-gray-900">Style:<span class="color-brand-2 nameStyle">S22</span></p>
                            <ul class="list-styles">
                              <li class="disabled" title="S22 Ultra">S22 Ultra</li>
                              <li class="active" title="S22">S22</li>
                              <li title="S22 + Standing Cover">S22 + Standing Cover</li>
                            </ul>
                          </div>
                          <div class="col-lg-12 mb-10">
                            <p class="font-sm color-gray-900">Size:<span class="color-brand-2 nameSize">512GB</span></p>
                            <ul class="list-sizes">
                              <li class="disabled" title="1GB">1GB</li>
                              <li class="active" title="512 GB">512 GB</li>
                              <li title="256 GB">256 GB</li>
                              <li title="128 GB">128 GB</li>
                              <li class="disabled" title="64GB">64GB</li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="buy-product mt-5">
                        <p class="font-sm mb-10">Quantity</p>
                        <div class="box-quantity">
                          <div class="input-quantity">
                            <input class="font-xl color-brand-3" type="text" value="1"><span class="minus-cart"></span><span class="plus-cart"></span>
                          </div>
                          <div class="button-buy"><a class="btn btn-cart" href="shop-cart.html">Add to cart</a><a class="btn btn-buy" href="shop-checkout.html">Buy now</a></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
    
      @endif
      
    </main>

    <!-- Cart Page Scripts -->
    <script>
      function remove_form_cart(productId) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
          $.ajax({
            url: "{{ route('remove-from-cart') }}",
            type: 'POST',
            data: {
              _token: "{{ csrf_token() }}",
              product_id: productId
            },
            success: function(response) {
              window.location.reload();
            },
            error: function() {
              alert('Error removing item from cart.');
            }
          });
        }
      }

      document.addEventListener('DOMContentLoaded', function() {
        if (typeof jQuery === 'undefined') return;
        var $ = jQuery;

        function updateCartSummary() {
          var subtotal = 0;
          var itemCount = 0;
          
          $('.quantity-input').each(function() {
            var qty = parseInt($(this).val()) || 1;
            var price = parseFloat($(this).data('price')) || 0;
            subtotal += (qty * price);
            itemCount += qty;
          });
          
          var platformFee = 100;
          var total = subtotal + platformFee;
          
          $('#summary-item-count').text(itemCount);
          $('#summary-subtotal').text(subtotal.toLocaleString('en-IN'));
          $('#summary-total').text(total.toLocaleString('en-IN'));
        }

        // Listen for change and click updates
        $(document).on('click', '.plus-cart, .minus-cart', function() {
          var $input = $(this).siblings('.quantity-input');
          var productId = $input.data('product-id');
          var qty = parseInt($input.val()) || 1;
          
          $.ajax({
            url: "{{ route('cart.update') }}",
            type: 'POST',
            data: {
              _token: "{{ csrf_token() }}",
              product_id: productId,
              quantity: qty
            },
            success: function(response) {
              updateCartSummary();
              
              // Update header cart count
              try {
                var cartItems = typeof response === 'string' ? JSON.parse(response) : response;
                var cartCount = Object.keys(cartItems).length;
                $('.icon-cart .number-item').text(cartCount);
              } catch (e) {
                console.error(e);
              }
            }
          });
        });
      });
    </script>
</x-guest-layout>