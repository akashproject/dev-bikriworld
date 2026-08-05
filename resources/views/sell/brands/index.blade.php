<x-guest-layout>
    <section class="section-box pt-70">
          <div class="container">
            <div class="head-main">
              <div class="row">
                <div class="col-xl-5 col-lg-5">
                  <h3 class="mb-5">Sell Old {{$contentMain->name}}s </h3>
                  <p class="font-base color-gray-500">Select Brands.</p>
                </div>
              </div>
            </div>
            <div class="brand-grid-container">
                @foreach($brands as $brand)
                <div class="brand-grids">
                    <a href="{{ route('sell-devices', ['brand' => $brand->slug]) }}"> 
                       <img src="{{ ($brand->featured_image != null) ? url($brand->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}" alt="">
                       <div  class="title-content text-center">
                            <h3> {{ $brand->name }} </h3>
                       </div>
                    </a>
                </div>    
                @endforeach
            </div>
          </div>
        </section>
</x-guest-layout>