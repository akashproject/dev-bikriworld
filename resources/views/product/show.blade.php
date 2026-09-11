<x-guest-layout>
  <main class="main">
    <div class="section-box">
      <div class="breadcrumbs-div">
        <div class="container">
          <ul class="breadcrumb">
            <li><a class="font-xs color-gray-1000" href="index.html">Home</a></li>
            <li><a class="font-xs color-gray-500" href="shop-grid.html">{{ ($contentMain->item->name) ? "Mobile" : "" }}</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    @php
      $image = $contentMain->item->featured_image?$contentMain->item->featured_image:'/aassets/frontend/images/500.png';
      $isDefaultOutOfStock = (!$defaultVariant || $defaultVariant->stock <= 0);
    @endphp
    <section class="section-box shop-template">
        <div class="container">
          <div class="row">
            <div class="col-lg-5">
              <div class="gallery-image">
                <div class="galleries">
                  <div class="detail-gallery @if($isDefaultOutOfStock) is-out-of-stock @endif">
                    <label class="label detail-discount-label @if($isDefaultOutOfStock) d-none @endif">-17%</label>
                    <span class="label label-out-of-stock detail-stock-badge @if(!$isDefaultOutOfStock) d-none @endif">Out of Stock</span>
                    <div class="product-image-slider">
                      <figure class="border-radius-10" style="position: relative; overflow: hidden;">
                        <img src="{{ url($image) }}" alt="product image">
                        <div class="product-out-of-stock-band @if(!$isDefaultOutOfStock) d-none @endif">
                          <span class="band-text">
                            <svg class="band-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                              <circle cx="12" cy="12" r="10"></circle>
                              <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                            </svg>
                            Out of Stock
                          </span>
                        </div>
                      </figure>
                    </div>
                  </div>
                  <div class="slider-nav-thumbnails">
                    <div>
                      <div class="item-thumb">
                        <img src="{{ url($image) }}" alt="product image">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-7">
              <form action="{{ route('add-to-cart') }}" method="post" id="add_to_cart_form" data-variant-route="{{ route('get-variant') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $contentMain->id }}">
                <input type="hidden" name="variant_id" value="{{ $defaultVariant ? $defaultVariant->id : '' }}">
                <h3 class="color-brand-3 mb-25">{{ $contentMain->title }}</h3>
                <div class="row align-items-center">
                  <div class="col-lg-4 col-md-4 col-sm-3 mb-mobile">
                    <div class="rating mt-5">
                      <img src="{{ url('assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                      <img src="{{ url('assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                      <img src="{{ url('assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                      <img src="{{ url('assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                      <img src="{{ url('assets/frontend/images/template/icons/star.svg') }}" alt="Ecom">
                      <span class="font-xs color-gray-500 font-medium"> (65 reviews)</span>
                    </div>
                  </div>
                  <!-- <div class="col-lg-8 col-md-8 col-sm-9 text-start text-sm-end">
                    <a class="mr-20" href="shop-wishlist.html">
                      <span class="btn btn-wishlist mr-5 opacity-100 transform-none"></span>
                      <span class="font-md color-gray-900">Add to Wish list</span>
                    </a>
                    <a href="shop-compare.html">
                      <span class="btn btn-compare mr-5 opacity-100 transform-none"></span>
                      <span class="font-md color-gray-900">Add to Compare</span>
                    </a>
                  </div> -->
                </div>
                <div class="border-bottom pt-10 mb-20"></div>
                <div class="box-product-price">
                  <h3 class="color-brand-3 price-main d-inline-block mr-10">₹{{ $defaultVariant ? number_format($defaultVariant->sale_price, 2) : '0.00' }}</h3><span class="color-gray-500 price-line font-xl line-througt">₹{{ $defaultVariant ? number_format($defaultVariant->price, 2) : '0.00' }}</span>
                  <span class="stock-status-pill @if(!$isDefaultOutOfStock) d-none @endif">Out of Stock</span>
                </div>
                <div class="product-description mt-20 color-gray-900">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                      <ul class="list-dot">
                        <li>8k super steady video</li>
                        <li>Nightography plus portait mode</li>
                        <li>50mp photo resolution plus bright display</li>
                      </ul>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                      <ul class="list-dot">
                        <li>Adaptive color contrast</li>
                        <li>premium design & craftmanship</li>
                        <li>Long lasting battery plus fast charging</li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class=" mt-20">
                  <div class="row">
                    @foreach($options as $key => $value)
                    <div class="col-lg-6 col-md-6 mb-20 box-product-style-size">
                      <p class="font-sm color-gray-900">{{ $key }}:<span class="color-brand-2 name_{{ $key }}"> {{ ($defaultVariant && isset($defaultVariant->attributes[$key])) ? $defaultVariant->attributes[$key] : $value[0] }}</span></p>
                      <ul class="list-options">
                        @foreach($value as $valuekey => $option)
                        @php
                            $isSelected = false;
                            if ($defaultVariant && isset($defaultVariant->attributes[$key])) {
                                $isSelected = ($defaultVariant->attributes[$key] == $option);
                            } else {
                                $isSelected = ($valuekey == 0);
                            }
                        @endphp
                        <input type="radio" style="visibility: hidden;" id="variation_{{ Str::slug($key) }}_{{ Str::slug($option) }}"  name="variation[{{ $key }}]" value="{{ $option }}" {{ $isSelected ? 'checked' : '' }} class="option_value">
                        <label for="variation_{{ Str::slug($key) }}_{{ Str::slug($option) }}" title="{{ $option }}" class="{{ $isSelected ? 'active' : '' }}" data-key="{{ $key }}" >{{ $option }}</label>
                        @endforeach
                      </ul>
                    </div>
                    @endforeach
                  </div>
                </div>
                <div class="buy-product mt-30">
                  <p class="font-sm mb-20">Quantity</p>
                  <div class="box-quantity">
                    <div class="input-quantity">
                      <input class="font-xl color-brand-3" type="text" name="quantity" value="1" min="1" max="{{ $defaultVariant ? $defaultVariant->stock : 1 }}">
                      <span class="minus-cart"></span>
                      <span class="plus-cart"></span>
                    </div>
                    <div class="button-buy">
                      @if($defaultVariant && $defaultVariant->stock > 0)
                        <button type="submit" class="btn btn-cart">Add to cart</button>
                        <button id="direct_buy_now" class="btn btn-buy" type="button">Buy now</button>
                        <button id="notify_me_btn" class="btn btn-buy d-none" type="button">Notify Me</button>
                      @else
                        <button type="submit" class="btn btn-cart d-none" disabled>Add to cart</button>
                        <button id="direct_buy_now" class="btn btn-buy d-none" type="button" disabled>Buy now</button>
                        <button id="notify_me_btn" class="btn btn-buy" type="button">Notify Me</button>
                      @endif
                    </div>
                  </div>
                </div>
                <div class="info-product mt-40">
                  <div class="row align-items-end">
                    <div class="col-lg-4 col-md-4 mb-20">
                     <span class="color-gray-500 product-sku-span">{{$defaultVariant ? $defaultVariant->sku : ''}}</span>
                      <br>Tags:<span class="color-gray-500">Blue, Smartphone</span></span>
                    </div>
                    <div class="col-lg-4 col-md-4 mb-20"><span class="font-sm font-medium color-gray-900">Free Delivery<br><span class="color-gray-500">Available for all locations.</span><br><span class="color-gray-500">Delivery Options & Info</span></span></div>
                    <div class="col-lg-4 col-md-4 mb-20 text-start text-md-end">
                      <div class="d-inline-block">
                        <div class="share-link"><span class="font-md-bold color-brand-3 mr-15">Share</span><a class="facebook hover-up" href="#"></a><a class="printest hover-up" href="#"></a><a class="twitter hover-up" href="#"></a><a class="instagram hover-up" href="#"></a></div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="border-bottom pt-30 mb-40"></div>
          
        </div>
      </section>
    <section class="section-box shop-template">
      <div class="container">
        <div class="pt-30 mb-10">
          <ul class="nav nav-tabs nav-tabs-product" role="tablist">
            <li><a class="active" href="#tab-description" data-bs-toggle="tab" role="tab"
                aria-controls="tab-description" aria-selected="true">Description</a></li>
            <li><a href="#tab-specification" data-bs-toggle="tab" role="tab" aria-controls="tab-specification"
                aria-selected="true">Specification</a></li>
            <li><a href="#tab-additional" data-bs-toggle="tab" role="tab" aria-controls="tab-additional"
                aria-selected="true">Additional information</a></li>
            <li><a href="#tab-reviews" data-bs-toggle="tab" role="tab" aria-controls="tab-reviews"
                aria-selected="true">Reviews (2)</a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade active show" id="tab-description" role="tabpanel"
              aria-labelledby="tab-description-tab">{!! $contentMain->description !!}</div>
            <div class="tab-pane fade" id="tab-specification" role="tabpanel" aria-labelledby="tab-specification-tab">
              {!! $contentMain->specification !!}
            </div>
            <div class="tab-pane fade" id="tab-additional" role="tabpanel" aria-labelledby="tab-additional">
              <h5 class="mb-25">Additional information</h5>
              <div class="table-responsive">
                <table class="table table-striped">
                  <tbody>
                    <tr>
                      <td>Weight</td>
                      <td>
                        <p>0.240 kg</p>
                      </td>
                    </tr>
                    <tr>
                      <td>Dimensions</td>
                      <td>
                        <p>0.74 x 7.64 x 16.08 cm</p>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="tab-reviews" role="tabpanel" aria-labelledby="tab-reviews">
              <div class="comments-area">
                <div class="row">
                  <div class="col-lg-8">
                    <h4 class="mb-30 title-question">Customer questions &amp; answers</h4>
                    <div class="comment-list">
                      <div class="single-comment justify-content-between d-flex mb-30 hover-up">
                        <div class="user justify-content-between d-flex">
                          <div class="thumb text-center"><img
                              src="{{ url('assets/frontend/images/page/product/author-2.png') }}" alt="Ecom"><a
                              class="font-heading text-brand" href="#">Sienna</a></div>
                          <div class="desc">
                            <div class="d-flex justify-content-between mb-10">
                              <div class="d-flex align-items-center"><span class="font-xs color-gray-700">December 4,
                                  2022
                                  at 3:12 pm</span></div>
                              <div class="product-rate d-inline-block">
                                <div class="product-rating" style="width: 100%"></div>
                              </div>
                            </div>
                            <p class="mb-10 font-sm color-gray-900">
                              Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit
                              exercitationem
                              accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos
                              sequi
                              repudiandae minus ab deleniti totam officia id incidunt?<a class="reply" href="#">
                                Reply</a>
                            </p>
                          </div>
                        </div>
                      </div>
                      <div class="single-comment justify-content-between d-flex mb-30 ml-30 hover-up">
                        <div class="user justify-content-between d-flex">
                          <div class="thumb text-center"><img
                              src="{{ url('assets/frontend/images/page/product/author-3.png') }}" alt="Ecom"><a
                              class="font-heading text-brand" href="#">Brenna</a></div>
                          <div class="desc">
                            <div class="d-flex justify-content-between mb-10">
                              <div class="d-flex align-items-center"><span class="font-xs color-gray-700">December 4,
                                  2022
                                  at 3:12 pm</span></div>
                              <div class="product-rate d-inline-block">
                                <div class="product-rating" style="width: 80%"></div>
                              </div>
                            </div>
                            <p class="mb-10 font-sm color-gray-900">
                              Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit
                              exercitationem
                              accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos
                              sequi
                              repudiandae minus ab deleniti totam officia id incidunt?<a class="reply" href="#">
                                Reply</a>
                            </p>
                          </div>
                        </div>
                      </div>
                      <div class="single-comment justify-content-between d-flex hover-up">
                        <div class="user justify-content-between d-flex">
                          <div class="thumb text-center"><img
                              src="{{ url('assets/frontend/images/page/product/author-4.png') }}" alt="Ecom"><a
                              class="font-heading text-brand" href="#">Gemma</a></div>
                          <div class="desc">
                            <div class="d-flex justify-content-between mb-10">
                              <div class="d-flex align-items-center"><span class="font-xs color-gray-700">December 4,
                                  2022
                                  at 3:12 pm</span></div>
                              <div class="product-rate d-inline-block">
                                <div class="product-rating" style="width: 80%"></div>
                              </div>
                            </div>
                            <p class="mb-10 font-sm color-gray-900">
                              Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit
                              exercitationem
                              accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos
                              sequi
                              repudiandae minus ab deleniti totam officia id incidunt?<a class="reply" href="#">
                                Reply</a>
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <h4 class="mb-30 title-question">Customer reviews</h4>
                    <div class="d-flex mb-30">
                      <div class="product-rate d-inline-block mr-15">
                        <div class="product-rating" style="width: 90%"></div>
                      </div>
                      <h6>4.8 out of 5</h6>
                    </div>
                    <div class="progress"><span>5 star</span>
                      <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50"
                        aria-valuemin="0" aria-valuemax="100">50%</div>
                    </div>
                    <div class="progress"><span>4 star</span>
                      <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25"
                        aria-valuemin="0" aria-valuemax="100">25%</div>
                    </div>
                    <div class="progress"><span>3 star</span>
                      <div class="progress-bar" role="progressbar" style="width: 45%" aria-valuenow="45"
                        aria-valuemin="0" aria-valuemax="100">45%</div>
                    </div>
                    <div class="progress"><span>2 star</span>
                      <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65"
                        aria-valuemin="0" aria-valuemax="100">65%</div>
                    </div>
                    <div class="progress mb-30"><span>1 star</span>
                      <div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85"
                        aria-valuemin="0" aria-valuemax="100">85%</div>
                    </div><a class="font-xs text-muted" href="#">How are ratings calculated?</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="border-bottom pt-30 mb-50"></div>
            <h4 class="color-brand-3">Related Products</h4>
            <div class="list-products-5 mt-20">
              @foreach(products($contentMain->item->category_id,$contentMain->item->brand_id,5) as $value)       
              <div class="card-grid-style-3 {{ $value->is_out_of_stock ? 'is-out-of-stock' : '' }}">
                <div class="card-grid-inner">
                  <div class="tools">
                    <a class="btn btn-trend btn-tooltip mb-10" href="#" aria-label="Trend"></a>
                    <a class="btn btn-wishlist btn-tooltip mb-10" href="shop-wishlist.html" aria-label="Add To Wishlist"></a>
                    <a class="btn btn-compare btn-tooltip mb-10" href="shop-compare.html" aria-label="Compare"></a>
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
                      <img src="{{ url($value->item->featured_image ?? $value->featured_image ?? 'assets/frontend/images/500.png') }}" alt="{{ $value->title }}">
                    </a>
                  </div>
                  <div class="info-right">
                  <a class="color-brand-3 font-sm-bold" href="{{route('product',$value->slug)}}">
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
              @endforeach
            </div>
            <div class="border-bottom pt-20 mb-40"></div>
            <h4 class="color-brand-3">You may also like</h4>
            <div class="list-products-5 mt-20">
              @foreach(products($contentMain->item->category_id,null,5) as $value)       
              <div class="card-grid-style-3 {{ $value->is_out_of_stock ? 'is-out-of-stock' : '' }}">
                <div class="card-grid-inner">
                  <div class="tools">
                    <a class="btn btn-trend btn-tooltip mb-10" href="#" aria-label="Trend"></a>
                    <a class="btn btn-wishlist btn-tooltip mb-10" href="shop-wishlist.html" aria-label="Add To Wishlist"></a>
                    <a class="btn btn-compare btn-tooltip mb-10" href="shop-compare.html" aria-label="Compare"></a>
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
                      <img src="{{ url($value->item->featured_image ?? $value->featured_image ?? 'assets/frontend/images/500.png') }}" alt="{{ $value->title }}">
                    </a>
                  </div>
                  <div class="info-right">
                  <a class="color-brand-3 font-sm-bold" href="{{route('product',$value->slug)}}">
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
              @endforeach
            </div>
            <div class="border-bottom pt-20 mb-40"></div>
            <h4 class="color-brand-3">Recently viewed items</h4>
            <div class="row mt-40">
              <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card-grid-style-2 card-grid-none-border hover-up">
                  <div class="image-box"><a href="shop-single-product-3.html"><img
                        src="{{ url('assets/frontend/images/page/homepage1/imgsp1.png') }}" alt="Ecom"></a>
                  </div>
                  <div class="info-right"><span class="font-xs color-gray-500">Apple</span><br><a
                      class="color-brand-3 font-xs-bold" href="shop-single-product-3.html">SAMSUNG Galaxy Tab A7 Lite,
                      8.7&quot; Tablet 32GB</a>
                    <div class="rating"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><span class="font-xs color-gray-500"> (65)</span></div>
                    <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$2556.3</strong><span
                        class="color-gray-500 price-line">$3225.6</span></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card-grid-style-2 card-grid-none-border hover-up">
                  <div class="image-box"><a href="shop-single-product-3.html"><img
                        src="{{ url('assets/frontend/images/page/homepage1/imgsp2.png') }}" alt="Ecom"></a>
                  </div>
                  <div class="info-right"><span class="font-xs color-gray-500">Apple</span><br><a
                      class="color-brand-3 font-xs-bold" href="shop-single-product-3.html">Class 4K UHD (2160P) LED Roku
                      Smart TV HDR</a>
                    <div class="rating"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><span class="font-xs color-gray-500"> (65)</span></div>
                    <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$2556.3</strong><span
                        class="color-gray-500 price-line">$3225.6</span></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card-grid-style-2 card-grid-none-border hover-up">
                  <div class="image-box"><a href="shop-single-product-3.html"><img
                        src="{{ url('assets/frontend/images/page/homepage1/imgsp1.png') }}" alt="Ecom"></a>
                  </div>
                  <div class="info-right"><span class="font-xs color-gray-500">Apple</span><br><a
                      class="color-brand-3 font-xs-bold" href="shop-single-product-3.html">HP 24mh FHD Monitor -
                      Computer
                      Monitor with 23.8-Inch</a>
                    <div class="rating"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><span class="font-xs color-gray-500"> (65)</span></div>
                    <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$2556.3</strong><span
                        class="color-gray-500 price-line">$3225.6</span></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card-grid-style-2 card-grid-none-border hover-up">
                  <div class="image-box"><a href="shop-single-product-3.html"><img
                        src="{{ url('assets/frontend/images/page/homepage1/imgsp2.png') }}" alt="Ecom"></a>
                  </div>
                  <div class="info-right"><span class="font-xs color-gray-500">Apple</span><br><a
                      class="color-brand-3 font-xs-bold" href="shop-single-product-3.html">Logitech H390 Wired Headset,
                      Stereo Headphones</a>
                    <div class="rating"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><span class="font-xs color-gray-500"> (65)</span></div>
                    <div class="price-info"><strong class="font-lg-bold color-brand-3 price-main">$2556.3</strong><span
                        class="color-gray-500 price-line">$3225.6</span></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="border-bottom pt-20 mb-40"></div>
            <h4 class="color-brand-3">Similar products to compare</h4>
            <div class="list-products-5 mt-20">
              @foreach(products(null,$contentMain->item->category_id,5) as $value)       
                <div class="card-grid-style-3 {{ $value->is_out_of_stock ? 'is-out-of-stock' : '' }}">
                  <div class="card-grid-inner">
                    <div class="tools">
                      <a class="btn btn-trend btn-tooltip mb-10" href="#" aria-label="Trend"></a>
                      <a class="btn btn-wishlist btn-tooltip mb-10" href="shop-wishlist.html" aria-label="Add To Wishlist"></a>
                      <a class="btn btn-compare btn-tooltip mb-10" href="shop-compare.html" aria-label="Compare"></a>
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
                        <img src="{{ url($value->item->featured_image ?? $value->featured_image ?? 'assets/frontend/images/500.png') }}" alt="{{ $value->title }}">
                      </a>
                    </div>
                    <div class="info-right">
                    <a class="color-brand-3 font-sm-bold" href="{{route('product',$value->slug)}}">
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
              @endforeach
          </div>
        </div>
      </div>
    </section>
    <div class="container mt-20">
      <div class="text-center"><a href="#"><img src="{{ url('assets/frontend/images/page/product/banner-ads.png') }}"
            alt="Ecom"></a></div>
    </div>
    <section class="section-box mt-90 mb-50">
      <div class="container">
        <ul class="list-col-5">
          <li>
            <div class="item-list">
              <div class="icon-left"><img src="{{ url('assets/frontend/images/template/delivery.svg') }}" alt="Ecom">
              </div>
              <div class="info-right">
                <h5 class="font-lg-bold color-gray-100">Free Delivery</h5>
                <p class="font-sm color-gray-500">From all orders over $10</p>
              </div>
            </div>
          </li>
          <li>
            <div class="item-list">
              <div class="icon-left"><img src="{{ url('assets/frontend/images/template/support.svg') }}" alt="Ecom">
              </div>
              <div class="info-right">
                <h5 class="font-lg-bold color-gray-100">Support 24/7</h5>
                <p class="font-sm color-gray-500">Shop with an expert</p>
              </div>
            </div>
          </li>
          <li>
            <div class="item-list">
              <div class="icon-left"><img src="{{ url('assets/frontend/images/template/voucher.svg') }}" alt="Ecom">
              </div>
              <div class="info-right">
                <h5 class="font-lg-bold color-gray-100">Gift voucher</h5>
                <p class="font-sm color-gray-500">Refer a friend</p>
              </div>
            </div>
          </li>
          <li>
            <div class="item-list">
              <div class="icon-left"><img src="{{ url('assets/frontend/images/template/return.svg') }}" alt="Ecom">
              </div>
              <div class="info-right">
                <h5 class="font-lg-bold color-gray-100">Return &amp; Refund</h5>
                <p class="font-sm color-gray-500">Free return over $200</p>
              </div>
            </div>
          </li>
          <li>
            <div class="item-list">
              <div class="icon-left"><img src="{{ url('assets/frontend/images/template/secure.svg') }}" alt="Ecom">
              </div>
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
            <p class="font-lg color-white">Get E-mail updates about our latest shop and <span
                class="font-lg-bold">special
                offers.</span></p>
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
                      <input type="checkbox" checked="checked"><span class="text-small">Apple</span><span
                        class="checkmark"></span>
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
                      <input type="checkbox" checked="checked"><span class="text-small">FREE shipping</span><span
                        class="checkmark"></span>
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
                      <input type="checkbox"><span class="text-small">1 business day</span><span
                        class="checkmark"></span>
                    </label>
                  </li>
                  <li>
                    <label class="cb-container">
                      <input type="checkbox" checked="checked"><span class="text-small">1&ndash;3 business
                        days</span><span class="checkmark"></span>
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
                      <input type="checkbox"><span class="text-small">Accepts gift cards</span><span
                        class="checkmark"></span>
                    </label>
                  </li>
                  <li>
                    <label class="cb-container">
                      <input type="checkbox"><span class="text-small">Customizable</span><span class="checkmark"></span>
                    </label>
                  </li>
                  <li>
                    <label class="cb-container">
                      <input type="checkbox" checked="checked"><span class="text-small">Can be gift-wrapped</span><span
                        class="checkmark"></span>
                    </label>
                  </li>
                  <li>
                    <label class="cb-container">
                      <input type="checkbox"><span class="text-small">Installment 0%</span><span
                        class="checkmark"></span>
                    </label>
                  </li>
                </ul>
                <h6 class="color-gray-900 mb-0 mt-40">Rating</h6>
                <ul class="list-checkbox">
                  <li class="mb-5"><a href="#"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(5
                        stars)</span></a></li>
                  <li class="mb-5"><a href="#"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(4
                        stars)</span></a></li>
                  <li class="mb-5"><a href="#"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(3
                        stars)</span></a></li>
                  <li class="mb-5"><a href="#"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(2
                        stars)</span></a></li>
                  <li class="mb-5"><a href="#"><img src="{{ url('assets/frontend/images/template/icons/star.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><img src="{{ url('assets/frontend/images/template/icons/star-gray.svg') }}"
                        alt="Ecom"><span class="ml-10 font-xs color-gray-500 d-inline-block align-top">(1
                        star)</span></a>
                  </li>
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
                      <input type="checkbox"><span class="text-small">Tempered Glass (5)</span><span
                        class="checkmark"></span>
                    </label>
                  </li>
                  <li>
                    <label class="cb-container">
                      <input type="checkbox" checked="checked"><span class="text-small">Liquid Silicone Rubber
                        (5)</span><span class="checkmark"></span>
                    </label>
                  </li>
                  <li>
                    <label class="cb-container">
                      <input type="checkbox"><span class="text-small">Aluminium Alloy (3)</span><span
                        class="checkmark"></span>
                    </label>
                  </li>
                </ul>
                <h6 class="color-gray-900 mb-20 mt-40">Product tags</h6>
                <div><a class="btn btn-border mr-5" href="#">Games</a><a class="btn btn-border mr-5"
                    href="#">Electronics</a><a class="btn btn-border mr-5" href="#">Video</a><a
                    class="btn btn-border mr-5" href="#">Cellphone</a><a class="btn btn-border mr-5"
                    href="#">Indoor</a><a class="btn btn-border mr-5" href="#">VGA Card</a><a
                    class="btn btn-border mr-5" href="#">USB</a><a class="btn btn-border mr-5" href="#">Lightning</a><a
                    class="btn btn-border mr-5" href="#">Camera</a>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer justify-content-start pl-30"><a class="btn btn-buy w-auto" href="#">Apply
              Fillter</a><a class="btn font-sm-bold color-gray-500" href="#">Reset Fillter</a></div>
        </div>
      </div>
    </div>
  </main>

</x-guest-layout>