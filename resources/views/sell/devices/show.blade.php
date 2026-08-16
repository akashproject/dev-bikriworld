<x-guest-layout>
    <main class="main">
        <div class="section-box">
            <div class="breadcrumbs-div">
                <div class="container">
                    <ul class="breadcrumb">
                        <li><a class="font-xs color-gray-1000" href="{{ url('/') }}">Home</a></li>
                        <li><a class="font-xs color-gray-500" href="#">{{ ($contentMain->title) ? $contentMain->title : "" }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <section class="section-box shop-template">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="gallery-image">
                            <div class="galleries">
                                <div class="detail-gallery">
                                    <div class="product-image-slider">
                                        <figure class="border-radius-10">
                                            <img src="{{ url($contentMain->item->featured_image) }}" alt="product image">
                                        </figure>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <h3 class="color-brand-3 mb-25">{{ $contentMain->title }}</h3>
                        <form class="sell_device" action="{{ route('set-device-configuration') }}" method="POST">
                            @csrf
                            <div class="border-bottom pt-10 mb-20"></div>
                            <div class="box-product-price">
                                <h5 class="color-gray-500 font-xs font-medium"> Get UPTO </h5>
                                <h3 class="color-brand-3 price-main d-inline-block mr-10 device_price">₹{{ $contentMain->max_price }}</h3>
                            </div>
                            <div class="attributes config-radio-container mt-20">
                                @foreach($contentMain->configurations as $configuration)
                                    <label class="config-radio-label">
                                        <input type="radio" value="{{ $configuration->id }}" name="configurations" class="config-radio-input" data-price="{{ $configuration->price }}" required> 
                                        <span class="config-radio-text">
                                            {{ is_array($configuration->attributes) ? implode(' | ', $configuration->attributes) : $configuration->attributes }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="buy-product mt-30">
                                <div class="box-quantity">
                                    <div class="button-buy">
                                        <input type="hidden" name="device_id" value="{{ $contentMain->id }}">
                                        <input type="hidden" name="configuration_id" value="" class="config_input">
                                        <button type="submit" class="btn btn-buy get_exact_value">Get Exact Value</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>