<x-guest-layout>
    <main class="main">
      <div class="section-box">
        <div class="breadcrumbs-div">
          <div class="container">
            <ul class="breadcrumb">
              <li><a class="font-xs color-gray-1000" href="index.html">Home</a></li>
              <li><a class="font-xs color-gray-500" href="shop-grid-2.html">Electronics</a></li>
              <li><a class="font-xs color-gray-500" href="shop-grid-2.html">Cell phone</a></li>
              <li><a class="font-xs color-gray-500" href="shop-grid-2.html">Accessories</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="section-box shop-template mt-30">
        <div class="container">
          <div class="row">
            <div class="col-lg-3">
              <div class="sidebar-ads">
                <div class="bg-electronic"><span class="big-deal mb-5">Big deal</span>
                  <h4 class="font-25">Electronic</h4>
                  <p class="font-16 color-brand-3">Hot devices, Latest trending</p>
                </div>
              </div>
            </div>
            <div class="col-lg-9">
              <div class="banner-top-gray-100">
                <div class="banner-ads-top mb-30"><a href="#"><img src="/assets/frontend/images/page/shop/grid-2/banner.png" alt="Ecom"></a></div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-9 order-first order-lg-last">
              <div class="box-filters mt-0 pb-5 border-bottom">
                <div class="row">
                  <div class="col-xl-2 col-lg-3 mb-10 text-lg-start text-center"></div>
                  <div class="col-xl-10 col-lg-9 mb-10 text-lg-end text-center"><span class="font-sm color-gray-900 font-medium border-1-right span">
                    @if($products->total() > 0)
                      Showing {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} of {{ $products->total() }} results
                    @else
                      Showing 0 results
                    @endif
                  </span>
                    <div class="d-inline-block"><span class="font-sm color-gray-500 font-medium">Sort by:</span>
                      <div class="dropdown dropdown-sort border-1-right">
                        <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort" type="button" data-bs-toggle="dropdown" aria-expanded="false">Latest products</button>
                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort" style="margin: 0px;">
                          <li><a class="dropdown-item active" href="#">Latest products</a></li>
                          <li><a class="dropdown-item" href="#">Oldest products</a></li>
                          <li><a class="dropdown-item" href="#">Comments products</a></li>
                        </ul>
                      </div>
                    </div>
                    <div class="d-inline-block"><span class="font-sm color-gray-500 font-medium">Show</span>
                      <div class="dropdown dropdown-sort border-1-right">
                        <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort2" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-display="static"><span>30 items</span></button>
                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort2">
                          <li><a class="dropdown-item active" href="#">30 items</a></li>
                          <li><a class="dropdown-item" href="#">50 items</a></li>
                          <li><a class="dropdown-item" href="#">100 items</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @if($products->isEmpty())
                <div class="row mt-20">
                  <div class="col-12 text-center py-5 my-5">
                      <div class="no-products-content p-40 card-grid-style-3" style="border: 1px solid #eee; border-radius: 16px; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                          <div class="icon-box mb-20">
                              <svg class="color-brand-3" width="80" height="80" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="color: #fd963d;">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                              </svg>
                          </div>
                          <h4 class="color-gray-900 mb-15">No Products Found</h4>
                          <p class="font-md color-gray-500 mb-30" style="max-width: 450px; margin: 0 auto 30px; line-height: 1.6;">
                              We couldn't find any products matching your selected filters. Try adjusting your filter settings or resetting them to view other options.
                          </p>
                          <div class="action-buttons">
                              <a href="{{ url()->current() }}" class="btn btn-buy w-auto" style="border-radius: 8px; padding: 12px 30px;">Reset Filters</a>
                          </div>
                      </div>
                  </div>
                </div>
              @else
                <div class="row mt-20" id="product-grid-list">
                   @include('product._items', ['products' => $products])
                </div>

                <!-- Infinite Scroll Loading Spinner -->
                <div id="infinite-scroll-loader" class="text-center py-30 my-20 d-none" style="width: 100%;">
                    <div class="d-inline-flex align-items-center justify-content-center gap-2 px-25 py-12" style="background: #ffffff; border-radius: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #f1f5f9;">
                        <span class="spinner-border spinner-border-sm" style="color: #fd963d; width: 1.25rem; height: 1.25rem;" role="status"></span>
                        <span class="font-sm color-brand-3 font-semibold ms-2">Loading more products...</span>
                    </div>
                </div>

                <!-- Infinite Scroll Sentinel Trigger -->
                <div id="infinite-scroll-sentinel" style="height: 2px; width: 100%;"></div>

                <!-- End of Products Notice -->
                <div id="infinite-scroll-end" class="text-center py-30 my-10 {{ $products->hasMorePages() ? 'd-none' : '' }}" style="width: 100%;">
                    <p class="font-sm color-gray-500 mb-0">
                        <span style="display: inline-block; width: 35px; height: 1px; background: #e2e8f0; vertical-align: middle; margin-right: 12px;"></span>
                        Showing all {{ $products->total() }} products
                        <span style="display: inline-block; width: 35px; height: 1px; background: #e2e8f0; vertical-align: middle; margin-left: 12px;"></span>
                    </p>
                </div>

                <!-- Fallback / Retry Error Notice -->
                <div id="infinite-scroll-error" class="text-center py-20 d-none" style="width: 100%;">
                    <p class="text-danger font-sm mb-10">Couldn't load more products.</p>
                    <button type="button" class="btn btn-buy w-auto" id="infinite-scroll-retry-btn" style="border-radius: 6px; padding: 6px 20px; font-size: 13px;">Retry</button>
                </div>
              @endif
            </div>
            <div class="col-lg-3 order-last order-lg-first">
              <form id="filter-form" method="GET" action="{{ url()->current() }}">
                <div class="sidebar-border mb-40">
                  <div class="sidebar-head d-flex justify-content-between align-items-center">
                    <h6 class="color-gray-900 mb-0">Products Filter</h6>
                    @if(request()->filled('brands') || request()->filled('stock_status') || request()->filled('stock') || !empty(array_intersect(array_keys(request()->all()), array_keys($availableOptions ?? []))))
                      <a href="{{ url()->current() }}" class="font-xs color-brand-3 font-semibold" style="text-decoration: underline;">Clear All</a>
                    @endif
                  </div>
                  <div class="sidebar-content">
                    <h6 class="color-gray-900 mt-20 mb-10">Brands</h6>
                    <ul class="list-checkbox">
                      @foreach(getBrands($category->id ?? null) as $brand)
                      <li>
                        <label class="cb-container">
                          <input type="checkbox" name="brands[]" value="{{ $brand->slug }}" {{ in_array($brand->slug, request()->input('brands', [])) ? 'checked' : '' }}><span class="text-small">{{ $brand->name }}</span><span class="checkmark"></span>
                        </label>
                      </li>
                      @endforeach
                    </ul>

                    @foreach(getAttributes() as $attribute)
                        @if(isset($availableOptions[$attribute->name]))
                        <h6 class="color-gray-900 mt-10 mb-10">{{$attribute->name}}</h6>
                        <ul class="list-checkbox">
                            @foreach($attribute->variations as $variation)
                                @if(in_array($variation->name, $availableOptions[$attribute->name]))
                                <li>
                                  <label class="cb-container">
                                    <input type="checkbox" name="{{ $attribute->name }}[]" value="{{ $variation->id }}" {{ in_array($variation->id, request()->input($attribute->name, [])) ? 'checked' : '' }}><span class="text-small">{{ $variation->name }}</span><span class="checkmark"></span>
                                  </label>
                                </li>
                                @endif
                            @endforeach
                        </ul>
                        @endif
                    @endforeach

                    <h6 class="color-gray-900 mt-20 mb-10">Availability</h6>
                    <ul class="list-checkbox">
                      <li>
                        <label class="cb-container">
                          <input type="checkbox" name="stock_status[]" value="in_stock" {{ in_array('in_stock', (array) request()->input('stock_status', [])) || in_array('instock', (array) request()->input('stock_status', [])) ? 'checked' : '' }}><span class="text-small">In Stock</span><span class="checkmark"></span>
                        </label>
                        @if(isset($stockCounts['in_stock']))
                          <span class="number-item">{{ $stockCounts['in_stock'] }}</span>
                        @endif
                      </li>
                      <li>
                        <label class="cb-container">
                          <input type="checkbox" name="stock_status[]" value="out_of_stock" {{ in_array('out_of_stock', (array) request()->input('stock_status', [])) || in_array('outstock', (array) request()->input('stock_status', [])) ? 'checked' : '' }}><span class="text-small">Out of Stock</span><span class="checkmark"></span>
                        </label>
                        @if(isset($stockCounts['out_of_stock']))
                          <span class="number-item">{{ $stockCounts['out_of_stock'] }}</span>
                        @endif
                      </li>
                    </ul>

                    <h6 class="color-gray-900 mt-10 mb-10">Price</h6>
                    <div class="box-slider-range mt-20 mb-15">
                      <div class="row mb-20">
                        <div class="col-sm-12">
                          <div id="slider-range"></div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-lg-12">
                          <label class="lb-slider font-sm color-gray-500">Price Range:</label><span class="min-value-money font-sm color-gray-1000"></span>
                          <label class="lb-slider font-sm font-medium color-gray-1000"></label>-
                          <span class="max-value-money font-sm font-medium color-gray-1000"></span>
                        </div>
                        <div class="col-lg-12">
                          <input class="form-control min-value" type="hidden" name="min-value" value="">
                          <input class="form-control max-value" type="hidden" name="max-value" value="">
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
              </form>
              <div class="box-slider-item">
                <div class="head pb-15 border-brand-2">
                  <h5 class="color-gray-900">Product Tags</h5>
                </div>
                <div class="content-slider mb-50"><a class="btn btn-border mr-5" href="shop-grid.html">Games</a><a class="btn btn-border mr-5" href="shop-grid.html">Electronics</a><a class="btn btn-border mr-5" href="shop-grid.html">Video</a><a class="btn btn-border mr-5" href="shop-grid.html">Cellphone</a><a class="btn btn-border mr-5" href="shop-grid.html">Indoor</a><a class="btn btn-border mr-5" href="shop-grid.html">VGA Card</a><a class="btn btn-border mr-5" href="shop-grid.html">USB</a><a class="btn btn-border mr-5" href="shop-grid.html">Lightning</a><a class="btn btn-border mr-5" href="shop-grid.html">Camera</a><a class="btn btn-border" href="shop-grid.html">Window</a><a class="btn btn-border mr-5" href="shop-grid.html">Air Vent</a><a class="btn btn-border mr-5" href="shop-grid.html">Bedroom</a><a class="btn btn-border mr-5" href="shop-grid.html">Laptop</a><a class="btn btn-border mr-5" href="shop-grid.html">Dashboard</a><a class="btn btn-border mr-5" href="shop-grid.html">Keyboard</a></div>
              </div>
              <div class="sidebar-border mb-0">
                <div class="sidebar-head">
                  <h6 class="color-gray-900">Product Categories</h6>
                </div>
                <div class="sidebar-content">
                  <ul class="list-nav-arrow">
                    @foreach(getCategories() as $category) 
                        <li><a href="">{{ $category->name }}</span></a></li>
                    @endforeach
                  </ul>
                </div>
              </div>
              <div class="banner-right h-500 text-center mb-30"><span class="text-no font-11">No.9</span>
                <h5 class="font-23 mt-20">Sensitive Touch<br class="d-none d-lg-block">without fingerprint</h5>
                <p class="text-desc font-16 mt-15">Smooth handle and accurate click</p><a href="shop-single-product-2.html">View Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>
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
    </main>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let nextPageUrl = @json($products->nextPageUrl());
        let hasMorePages = {{ $products->hasMorePages() ? 'true' : 'false' }};
        let isLoading = false;

        const productGrid = $('#product-grid-list');
        const loader = $('#infinite-scroll-loader');
        const endNotice = $('#infinite-scroll-end');
        const errorNotice = $('#infinite-scroll-error');
        const retryBtn = $('#infinite-scroll-retry-btn');
        const sentinel = document.getElementById('infinite-scroll-sentinel');

        function loadMoreProducts() {
            if (isLoading || !hasMorePages || !nextPageUrl) {
                return;
            }

            isLoading = true;
            loader.removeClass('d-none');
            errorNotice.addClass('d-none');

            $.ajax({
                url: nextPageUrl,
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: {
                    ajax: 1
                },
                success: function(response) {
                    if (response && response.success && response.html) {
                        productGrid.append(response.html);
                        hasMorePages = Boolean(response.hasMorePages);
                        nextPageUrl = response.nextPageUrl;

                        if (!hasMorePages) {
                            endNotice.removeClass('d-none');
                            if (observer) {
                                observer.disconnect();
                            }
                        }
                    } else {
                        hasMorePages = false;
                        endNotice.removeClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Infinite scroll error:', error);
                    errorNotice.removeClass('d-none');
                },
                complete: function() {
                    isLoading = false;
                    loader.addClass('d-none');
                }
            });
        }

        // 1. Modern IntersectionObserver for smooth auto load on scroll
        let observer = null;
        if ('IntersectionObserver' in window && sentinel) {
            observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting && hasMorePages && !isLoading) {
                        loadMoreProducts();
                    }
                });
            }, {
                root: null,
                rootMargin: '450px 0px',
                threshold: 0
            });

            observer.observe(sentinel);
        }

        // 2. Window scroll event fallback
        let scrollTimer = null;
        $(window).on('scroll', function() {
            if (!hasMorePages || isLoading) return;
            if (scrollTimer) return;

            scrollTimer = setTimeout(function() {
                scrollTimer = null;
                if (sentinel) {
                    const rect = sentinel.getBoundingClientRect();
                    const winHeight = window.innerHeight || document.documentElement.clientHeight;
                    if (rect.top <= winHeight + 450) {
                        loadMoreProducts();
                    }
                }
            }, 100);
        });

        // 3. Retry click handler
        retryBtn.on('click', function() {
            errorNotice.addClass('d-none');
            loadMoreProducts();
        });
    });
    </script>
    @endpush
</x-guest-layout>
