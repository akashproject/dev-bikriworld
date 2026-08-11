<x-guest-layout>
    <section class="section-box pt-70">
        <div class="container">
          <div class="head-main">
            <div class="row">
              <div class="col-xl-5 col-lg-5">
                <h3 class="mb-5">Buy Refurbished s </h3>
                  <p class="font-base color-gray-500">Special products in this month.</p>
                </div>
                <div class="col-xl-7 col-lg-7">
                  <a href="#" class="float-end"> View All</a>
                </div>
              </div>
            </div>
            <div class="list-products-5">
              @foreach($devices as $value)
                <div class="card-grid-style-3">
                    <div class="card-grid-inner">
                        <div class="image-box">
                            <a href="{{ route('device',$value->slug) }}">
                                <img src="{{ url($value->item->featured_image) }}" alt="{{ $value->title }}">
                            </a>
                        </div>
                        <a class="color-brand-3 font-sm-bold product-title" href="{{ route('device',$value->slug) }}">
                            {{ $value->title }}
                        </a>
                        <div class="price-info">
                        <strong class="font-lg-bold color-brand-3 price-main">₹{{ $value->max_price }}</strong>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
          </div>
        </div>
    </section>
</x-guest-layout>