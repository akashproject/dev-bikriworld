@foreach($products as $value)
<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 product-item-col">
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
                @endif
                <a href="{{route('product',$value->slug)}}">
                    <img src="{{ url($value->item->featured_image ?? $value->featured_image ?? 'assets/frontend/images/page/product/img-gallery-1.jpg') }}" alt="{{ $value->title }}">
                </a>
            </div>
            <div class="info-right">
                <span class="font-xs color-gray-500">{{ $value->item->brand->name ?? 'Refurbished' }}</span><br>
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
