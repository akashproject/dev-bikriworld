@extends('layouts.shop')

@section('content')
    <div x-data="{
                            variants: {{ json_encode($product->variants) }},
                            selected: {},
                            quantity: 1,
                            loading: false,

                            init() {
                                /* Initialize selected options with the first variant's attributes if available */
                                if (this.variants.length > 0) {
                                    this.selected = Object.assign({}, this.variants[0].attributes);
                                }
                            },

                            get activeVariant() {
                                if (!this.selected || Object.keys(this.selected).length === 0) return null;
                                return this.variants.find(v => {
                                    if (!v.attributes) return false;
                                    for (let key in this.selected) {
                                        if (v.attributes[key] !== this.selected[key]) return false;
                                    }
                                    for (let key in v.attributes) {
                                        if (v.attributes[key] !== this.selected[key]) return false;
                                    }
                                    return true;
                                }) || null;
                            },

                            selectOption(key, value) {
                                this.selected[key] = value;
                                // Reset quantity if it exceeds new variant's stock
                                if (this.activeVariant && this.quantity > this.activeVariant.stock) {
                                    this.quantity = Math.max(1, this.activeVariant.stock);
                                }
                            },

                            incrementQty() {
                                if (this.activeVariant && this.quantity < this.activeVariant.stock) {
                                    this.quantity++;
                                }
                            },

                            decrementQty() {
                                if (this.quantity > 1) {
                                    this.quantity--;
                                }
                            },

                            addToCart() {
                                if (!this.activeVariant || this.activeVariant.stock <= 0) return;
                                this.loading = true;

                                axios.post('{{ route('cart.add') }}', {
                                    variant_id: this.activeVariant.id,
                                    quantity: this.quantity
                                })
                                .then(response => {
                                    if (response.data.success) {
                                        /* Dispatch event to update navbar cart count */
                                        window.dispatchEvent(new CustomEvent('cart-updated', { 
                                            detail: { count: response.data.cart_count } 
                                        }));
                                        /* Dispatch toast event for notification */
                                        window.dispatchEvent(new CustomEvent('toast', { 
                                            detail: { message: response.data.message, type: 'success' } 
                                        }));
                                    } else {
                                        window.dispatchEvent(new CustomEvent('toast', { 
                                            detail: { message: response.data.message, type: 'error' } 
                                        }));
                                    }
                                })
                                .catch(error => {
                                    let msg = 'Something went wrong. Please try again.';
                                    if (error.response && error.response.data && error.response.data.message) {
                                        msg = error.response.data.message;
                                    }
                                    window.dispatchEvent(new CustomEvent('toast', { 
                                        detail: { message: msg, type: 'error' } 
                                    }));
                                })
                                .finally(() => {
                                    this.loading = false;
                                });
                            }
                        }" class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 p-8 lg:p-12">

            <!-- Left Column: Product Media/Image -->
            <div class="flex flex-col gap-6">
                <div
                    class="relative aspect-square w-full rounded-2xl bg-gray-50 border border-gray-100 overflow-hidden flex items-center justify-center group">
                    <!-- Main Video if active variant has video -->
                    <template x-if="activeVariant?.video_url">
                        <div class="w-full h-full">
                            <video :src="activeVariant.video_url" controls class="w-full h-full object-cover"></video>
                        </div>
                    </template>
                    <!-- Main Image if active variant has no video but has image -->
                    <template x-if="!activeVariant?.video_url && activeVariant?.featured_image_url">
                        <img :src="activeVariant.featured_image_url" alt="{{ $product->title }}"
                            class="w-full h-full object-cover transition duration-300 group-hover:scale-105" />
                    </template>
                    <!-- Fallback to Product Featured Image if variant has no media -->
                    <template x-if="!activeVariant?.video_url && !activeVariant?.featured_image_url && {{ $product->featured_image ? 'true' : 'false' }}">
                        <img src="{{ $product->featured_image }}" alt="{{ $product->title }}"
                            class="w-full h-full object-cover transition duration-300 group-hover:scale-105" />
                    </template>
                    <!-- Default fallback if absolutely no media is set -->
                    <template x-if="!activeVariant?.video_url && !activeVariant?.featured_image_url && {{ $product->featured_image ? 'false' : 'true' }}">
                        <div class="flex flex-col items-center justify-center text-gray-300">
                            <svg class="w-20 h-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm mt-2 font-medium">No image available</span>
                        </div>
                    </template>

                    <!-- Stock Badges -->
                    <span x-show="activeVariant?.stock > 0"
                        class="absolute top-4 left-4 bg-emerald-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full uppercase tracking-wider shadow"
                        x-cloak>
                        In Stock
                    </span>
                    <span x-show="activeVariant && activeVariant?.stock <= 0"
                        class="absolute top-4 left-4 bg-rose-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full uppercase tracking-wider shadow"
                        x-cloak>
                        Out of Stock
                    </span>
                </div>
            </div>

            <!-- Right Column: Product Info & Actions -->
            <div class="flex flex-col justify-between">
                <div>
                    <!-- Breadcrumbs & Category info -->
                    <div
                        class="flex items-center gap-2 text-xs font-semibold text-indigo-600 uppercase tracking-widest mb-3">
                        <span>{{ $product->item->name ?? 'Mobile' }}</span>
                    </div>

                    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-4">{{ $product->title }}</h1>

                    <!-- Rating -->
                    @if($product->rating > 0)
                        <div class="flex items-center gap-2 mb-6">
                            <div class="flex items-center text-amber-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= $product->rating ? 'fill-current' : 'stroke-current fill-none' }}"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-sm font-semibold text-gray-600">{{ $product->rating }} / 5
                                ({{ $product->review_count }} reviews)</span>
                        </div>
                    @endif

                    <!-- Excerpt -->
                    @if($product->excerpt)
                        <div class="text-gray-500 text-sm mb-8 leading-relaxed prose prose-indigo">
                            {!! $product->excerpt !!}
                        </div>
                    @endif

                    <!-- Variation Selectors -->
                    <div class="border-t border-b border-gray-100 py-6 mb-8 flex flex-col gap-6">
                        @foreach($options as $key => $values)
                            <div>
                                <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">{{ $key }}</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($values as $value)
                                        <button @click="selectOption('{{ $key }}', '{{ $value }}')"
                                            :class="selected['{{ $key }}'] === '{{ $value }}' 
                                                                                ? 'border-indigo-600 bg-indigo-50 text-indigo-700 ring-2 ring-indigo-600/20' 
                                                                                : 'border-gray-200 hover:border-gray-300 text-gray-600 hover:bg-gray-50'"
                                            class="px-4 py-2 border rounded-xl text-sm font-semibold transition cursor-pointer">
                                            {{ $value }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Price and availability section -->
                    <div class="flex items-baseline gap-4 mb-6">
                        <!-- Strikethrough Original Price (MRP) -->
                        <span x-show="activeVariant && {{ $product->mrp }} > activeVariant?.price"
                            class="text-lg text-gray-400 line-through" x-cloak>
                            &#x20B9; <span x-text="activeVariant.price"></span>
                        </span>
                        <!-- Variant price (Dynamic) -->
                        <span x-show="activeVariant" class="text-4xl font-extrabold text-indigo-600" x-cloak>
                            &#x20B9;<span
                                x-text="activeVariant ? Number(activeVariant.sale_price).toLocaleString('en-IN') : ''"></span>
                        </span>



                        <!-- If combination doesn't exist -->
                        <span x-show="!activeVariant" class="text-red-500 font-semibold text-sm">
                            This combination is not available. Please choose other options.
                        </span>
                    </div>

                    <div x-show="activeVariant" class="text-sm font-medium text-gray-500 mb-8" x-cloak>
                        Availability:
                        <span :class="activeVariant?.stock > 0 ? 'text-emerald-600' : 'text-rose-600'"
                            x-text="activeVariant?.stock > 0 ? activeVariant?.stock + ' items left' : 'Out of Stock'">
                        </span>
                    </div>
                </div>

                <!-- Buy Buttons -->
                <div x-show="activeVariant?.stock > 0" class="flex flex-col sm:flex-row gap-4 items-center" x-cloak>
                    <!-- Quantity selector -->
                    <div class="flex items-center border border-gray-200 rounded-xl bg-gray-50 shrink-0">
                        <button @click="decrementQty" class="px-4 py-3 text-gray-500 hover:text-gray-900 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4" />
                            </svg>
                        </button>
                        <span class="w-12 text-center font-bold text-gray-800 text-sm select-none" x-text="quantity"></span>
                        <button @click="incrementQty" class="px-4 py-3 text-gray-500 hover:text-gray-900 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                    </div>

                    <!-- Add to Cart CTA -->
                    <button @click="addToCart" :disabled="loading"
                        class="w-full flex justify-center items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg shadow-indigo-600/10 hover:shadow-indigo-600/20 transition cursor-pointer disabled:opacity-50">
                        <template x-if="loading">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                </circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                        </template>
                        <span x-text="loading ? 'Adding...' : 'Add to Cart'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Product Description Tab Section -->
        @if($product->description || $product->specification)
            <div class="bg-gray-50/50 border-t border-gray-100 p-8 lg:p-12">
                <div x-data="{ tab: 'description' }">
                    <div class="flex gap-6 border-b border-gray-200 mb-6">
                        @if($product->description)
                            <button @click="tab = 'description'"
                                :class="tab === 'description' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-800'"
                                class="pb-3 border-b-2 text-sm font-semibold tracking-wide transition cursor-pointer">
                                Description
                            </button>
                        @endif
                        @if($product->specification)
                            <button @click="tab = 'specifications'"
                                :class="tab === 'specifications' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-800'"
                                class="pb-3 border-b-2 text-sm font-semibold tracking-wide transition cursor-pointer">
                                Specifications
                            </button>
                        @endif
                    </div>

                    @if($product->description)
                        <div x-show="tab === 'description'"
                            class="prose prose-indigo max-w-none text-gray-600 text-sm leading-relaxed" x-cloak>
                            {!! $product->description !!}
                        </div>
                    @endif

                    @if($product->specification)
                        <div x-show="tab === 'specifications'"
                            class="prose prose-indigo max-w-none text-gray-600 text-sm leading-relaxed" x-cloak>
                            {!! $product->specification !!}
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection