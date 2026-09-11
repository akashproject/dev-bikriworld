<x-guest-layout>
@push('styles')
<style>
  /* Out of Stock Card & Band Design */
  .card-grid-style-3.is-out-of-stock {
    position: relative;
  }
  .card-grid-style-3.is-out-of-stock .image-box {
    position: relative;
  }
  .card-grid-style-3.is-out-of-stock .image-box img {
    opacity: 0.52;
    filter: grayscale(40%);
    transition: opacity 0.3s ease, filter 0.3s ease;
  }
  .card-grid-style-3.is-out-of-stock:hover .image-box img {
    opacity: 0.68;
    filter: grayscale(20%);
  }
  /* Corner Badge */
  .card-grid-style-3 .image-box .label.label-out-of-stock {
    background-color: #dc2626 !important;
    color: #ffffff !important;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 4px;
    letter-spacing: 0.3px;
    box-shadow: 0 2px 6px rgba(220, 38, 38, 0.35);
  }
  /* Horizontal Sash Band across Product Image */
  .product-out-of-stock-band {
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    transform: translateY(-50%);
    background: linear-gradient(135deg, rgba(220, 38, 38, 0.95) 0%, rgba(185, 28, 28, 0.95) 100%);
    color: #ffffff;
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 7px 10px;
    line-height: 1.2;
    z-index: 10;
    box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
    pointer-events: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border-top: 1px solid rgba(255, 255, 255, 0.28);
    border-bottom: 1px solid rgba(255, 255, 255, 0.28);
    backdrop-filter: blur(2px);
  }
  .product-out-of-stock-band .band-text {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
  }
  .product-out-of-stock-band .band-icon {
    display: inline-block;
    vertical-align: middle;
    flex-shrink: 0;
  }
  /* Out of Stock status indicator in price area */
  .stock-status-pill {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    color: #dc2626;
    background-color: #fee2e2;
    padding: 2px 7px;
    border-radius: 4px;
    margin-left: 8px;
    vertical-align: middle;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
</style>
@endpush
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
                <div class="row mt-20">
                   @foreach($products as $value)
                   <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                      <div class="card-grid-style-3 {{ $value->is_out_of_stock ? 'is-out-of-stock' : '' }}">
                          <div class="card-grid-inner">
                          <div class="tools">
                              <a class="btn btn-trend btn-tooltip mb-10" href="#" aria-label="Trend"></a>
                              <a class="btn btn-wishlist btn-tooltip mb-10" href="javascript:void(0)" aria-label="Add To Wishlist" onclick="addToWishlist({{$value->id}})"></a>
                              <a class="btn btn-compare btn-tooltip mb-10" href="javascript:void(0)" aria-label="Compare" onclick="addToCompare({{$value->id}})"></a>
                              <a class="btn btn-quickview btn-tooltip" aria-label="Quick view" href="#ModalQuickview" data-bs-toggle="modal"></a>
                          </div>
                          <div class="image-box">
                              @if($value->is_out_of_stock)
                                  <span class="label label-out-of-stock">Out of Stock</span>
                                  <div class="product-out-of-stock-band">
                                      <span class="band-text">
                                          <svg class="band-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                              <circle cx="12" cy="12" r="10"></circle>
                                              <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                                          </svg>
                                          Out of Stock
                                      </span>
                                  </div>
                              @else
                                  <span class="label bg-brand-2">-12%</span>
                              @endif
                              <a href="{{route('product',$value->slug)}}">
                              <img src="{{ url($value->item->featured_image ?? $value->featured_image ?? 'assets/frontend/images/page/product/img-gallery-1.jpg') }}" alt="{{ $value->title }}">
                              </a>
                          </div>
                          <div class="info-right"><span class="font-xs color-gray-500">{{ $value->item->brand->name ?? 'Refurbished' }}</span><br>
                          <a class="color-brand-3 font-sm-bold product-title" href="{{route('product',$value->slug)}}">
                              {{ $value->title }}
                          </a>
                              <div class="price-info">
                              <strong class="font-lg-bold color-brand-3 price-main">₹{{ $value->getLowestPrice() }}</strong>
                              <span class="color-gray-500 price-line">₹{{ $value->mrp }}</span>
                              @if($value->is_out_of_stock)
                                  <span class="stock-status-pill">Out of Stock</span>
                              @endif
                              </div>
                          </div>
                          </div>
                      </div>
                  </div>
                  @endforeach
                </div>
              @endif
              @if ($products->hasPages())
              <nav>
                <ul class="pagination">
                  {{-- Previous Page Link --}}
                  @if ($products->onFirstPage())
                    <li class="page-item"><a class="page-link page-prev disabled" href="javascript:void(0)"></a></li>
                  @else
                    <li class="page-item"><a class="page-link page-prev" href="{{ $products->previousPageUrl() }}" rel="prev"></a></li>
                  @endif

                  {{-- Pagination Elements --}}
                  @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if ($page == $products->currentPage())
                      <li class="page-item"><a class="page-link active" href="javascript:void(0)">{{ $page }}</a></li>
                    @else
                      <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                  @endforeach

                  {{-- Next Page Link --}}
                  @if ($products->hasMorePages())
                    <li class="page-item"><a class="page-link page-next" href="{{ $products->nextPageUrl() }}" rel="next"></a></li>
                  @else
                    <li class="page-item"><a class="page-link page-next disabled" href="javascript:void(0)"></a></li>
                  @endif
                </ul>
              </nav>
              @endif
            </div>
            <div class="col-lg-3 order-last order-lg-first">
              <form id="filter-form" method="GET" action="{{ url()->current() }}">
                <div class="sidebar-border mb-40">
                  <div class="sidebar-head">
                    <h6 class="color-gray-900">Products Filter</h6>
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
                    
                    <ul class="list-checkbox">
                      <li>
                        <label class="cb-container">
                          <input type="checkbox" checked="checked"><span class="text-small">Free - $100</span><span class="checkmark"></span>
                        </label><span class="number-item">145</span>
                      </li>
                      <li>
                        <label class="cb-container">
                          <input type="checkbox"><span class="text-small">$100 - $200</span><span class="checkmark"></span>
                        </label><span class="number-item">56</span>
                      </li>
                      <li>
                        <label class="cb-container">
                          <input type="checkbox"><span class="text-small">$200 - $400</span><span class="checkmark"></span>
                        </label><span class="number-item">23</span>
                      </li>
                      <li>
                        <label class="cb-container">
                          <input type="checkbox"><span class="text-small">$400 - $600</span><span class="checkmark"></span>
                        </label><span class="number-item">43</span>
                      </li>
                      <li>
                        <label class="cb-container">
                          <input type="checkbox"><span class="text-small">$600 - $800</span><span class="checkmark"></span>
                        </label><span class="number-item">65</span>
                      </li>
                      <li>
                        <label class="cb-container">
                          <input type="checkbox"><span class="text-small">Over $1000</span><span class="checkmark"></span>
                        </label><span class="number-item">56</span>
                      </li>
                    </ul>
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
</x-guest-layout>
