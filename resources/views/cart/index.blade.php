@extends('layouts.shop')

@section('content')
<div x-data="{
    items: {{ json_encode(array_values($cart)) }},
    loading: false,

    get subtotal() {
        return this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },

    get total() {
        return this.subtotal; /* Can add tax/shipping here if needed */
    },

    get totalItemsCount() {
        return this.items.reduce((sum, item) => sum + item.quantity, 0);
    },

    updateQty(item, newQty) {
        if (newQty < 1) return;
        if (newQty > item.stock) {
            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { message: 'Cannot add more. Only ' + item.stock + ' items in stock.', type: 'warning' } 
            }));
            return;
        }

        this.loading = true;
        axios.post('{{ route('cart.update') }}', {
            variant_id: item.id,
            quantity: newQty
        })
        .then(response => {
            if (response.data.success) {
                item.quantity = newQty;
                /* Update header cart count */
                window.dispatchEvent(new CustomEvent('cart-updated', { 
                    detail: { count: response.data.cart_count } 
                }));
            } else {
                window.dispatchEvent(new CustomEvent('toast', { 
                    detail: { message: response.data.message, type: 'error' } 
                }));
            }
        })
        .catch(error => {
            let msg = 'Error updating quantity.';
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
    },

    removeItem(item) {
        this.loading = true;
        axios.post('{{ route('cart.remove') }}', {
            variant_id: item.id
        })
        .then(response => {
            if (response.data.success) {
                this.items = this.items.filter(i => i.id !== item.id);
                /* Update header cart count */
                window.dispatchEvent(new CustomEvent('cart-updated', { 
                    detail: { count: response.data.cart_count } 
                }));
                window.dispatchEvent(new CustomEvent('toast', { 
                    detail: { message: 'Item removed from cart.', type: 'success' } 
                }));
            } else {
                window.dispatchEvent(new CustomEvent('toast', { 
                    detail: { message: response.data.message, type: 'error' } 
                }));
            }
        })
        .catch(error => {
            window.dispatchEvent(new CustomEvent('toast', { 
                detail: { message: 'Error removing item.', type: 'error' } 
            }));
        })
        .finally(() => {
            this.loading = false;
        });
    },

    checkout() {
        window.dispatchEvent(new CustomEvent('toast', { 
            detail: { message: 'Checkout functionality is coming soon!', type: 'warning' } 
        }));
    }
}" class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-8">Shopping Cart</h1>

    <!-- Empty State -->
    <div x-show="items.length === 0" class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm" x-cloak>
        <div class="flex justify-center mb-6 text-gray-300">
            <svg class="w-24 h-24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-2">Your cart is empty</h2>
        <p class="text-gray-500 mb-8 max-w-sm mx-auto">Looks like you haven't added any products to your cart yet. Let's go find some awesome devices!</p>
        <a href="{{ route('buying-category') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition shadow-lg shadow-indigo-600/10">
            Continue Shopping
        </a>
    </div>

    <!-- Cart Layout Grid -->
    <div x-show="items.length > 0" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start" x-cloak>
        
        <!-- Left 2 Columns: Items List -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 lg:p-8 divide-y divide-gray-100">
                <template x-for="item in items" :key="item.id">
                    <div class="py-6 first:pt-0 last:pb-0 flex flex-col sm:flex-row gap-6 items-start sm:items-center justify-between">
                        
                        <!-- Item Image & Title -->
                        <div class="flex gap-4 items-center flex-1">
                            <div class="w-20 h-20 bg-gray-50 border border-gray-100 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
                                <template x-if="item.featured_image">
                                    <img :src="item.featured_image" :alt="item.product_title" class="w-full h-full object-cover" />
                                </template>
                                <template x-if="!item.featured_image">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </template>
                            </div>
                            
                            <div>
                                <a :href="'/buy/old-used-product/' + item.product_slug" class="font-bold text-gray-900 hover:text-indigo-600 transition block text-base" x-text="item.product_title"></a>
                                <div class="flex flex-wrap gap-x-3 gap-y-1 mt-1 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    <template x-for="(val, attr) in item.attributes" :key="attr">
                                        <span>
                                            <span x-text="attr" class="text-gray-400"></span>: <span x-text="val"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Item Actions & Price -->
                        <div class="flex items-center justify-between sm:justify-end gap-8 w-full sm:w-auto shrink-0">
                            <!-- Quantity adjustment -->
                            <div class="flex items-center border border-gray-200 rounded-xl bg-gray-50">
                                <button @click="updateQty(item, item.quantity - 1)" 
                                        :disabled="loading" 
                                        class="px-3 py-2 text-gray-500 hover:text-gray-900 transition disabled:opacity-50">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4" />
                                    </svg>
                                </button>
                                <span class="w-8 text-center font-bold text-gray-800 text-sm select-none" x-text="item.quantity"></span>
                                <button @click="updateQty(item, item.quantity + 1)" 
                                        :disabled="loading" 
                                        class="px-3 py-2 text-gray-500 hover:text-gray-900 transition disabled:opacity-50">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Prices -->
                            <div class="text-right">
                                <div class="font-extrabold text-gray-900 text-base">
                                    &#x20B9;<span x-text="Number(item.price * item.quantity).toLocaleString('en-IN')"></span>
                                </div>
                                <div x-show="item.quantity > 1" class="text-xs text-gray-400 font-semibold mt-0.5">
                                    &#x20B9;<span x-text="Number(item.price).toLocaleString('en-IN')"></span> each
                                </div>
                            </div>

                            <!-- Remove Button -->
                            <button @click="removeItem(item)" 
                                    :disabled="loading" 
                                    class="p-2 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition cursor-pointer disabled:opacity-50">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>

                    </div>
                </template>
            </div>
        </div>

        <!-- Right 1 Column: Summary Panel -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 lg:p-8 flex flex-col gap-6">
            <h2 class="text-xl font-bold text-gray-900">Order Summary</h2>

            <div class="flex flex-col gap-4 text-sm font-semibold">
                <div class="flex justify-between text-gray-500">
                    <span>Subtotal (<span x-text="totalItemsCount"></span> items)</span>
                    <span class="text-gray-900">&#x20B9;<span x-text="Number(subtotal).toLocaleString('en-IN')"></span></span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Shipping</span>
                    <span class="text-emerald-600 font-bold uppercase tracking-wider text-xs bg-emerald-50 px-2 py-1 rounded-md">Free</span>
                </div>
                <div class="border-t border-gray-100 pt-4 flex justify-between text-base font-extrabold text-gray-900">
                    <span>Grand Total</span>
                    <span class="text-indigo-600 text-xl">&#x20B9;<span x-text="Number(total).toLocaleString('en-IN')"></span></span>
                </div>
            </div>

            <button @click="checkout" 
                    :disabled="loading"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-600/10 hover:shadow-indigo-600/20 transition cursor-pointer flex justify-center items-center gap-2">
                Proceed to Checkout
            </button>
        </div>

    </div>
</div>
@endsection
