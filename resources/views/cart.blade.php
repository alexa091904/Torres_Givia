@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
            <p class="text-gray-600">Review and manage your items before checkout</p>
        </div>

        @if(isset($cart) && $cart->items && $cart->items->count() > 0)
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gradient-to-r from-purple-600 to-pink-600 text-white">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-sm font-semibold">Product</th>
                                        <th class="px-6 py-4 text-center text-sm font-semibold">Price</th>
                                        <th class="px-6 py-4 text-center text-sm font-semibold">Quantity</th>
                                        <th class="px-6 py-4 text-center text-sm font-semibold">Total</th>
                                        <th class="px-6 py-4 text-center text-sm font-semibold">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($cart->items as $item)
                                        <tr data-item-id="{{ $item->id }}" class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center overflow-hidden">
                                                        @if($item->product->image_url)
                                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" 
                                                                 class="w-full h-full object-cover">
                                                        @else
                                                            <i class="fas fa-image text-2xl text-purple-400"></i>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h3 class="font-semibold text-gray-800 hover:text-purple-600 transition">
                                                            <a href="{{ route('products.show', $item->product->id) }}">
                                                                {{ $item->product->name }}
                                                            </a>
                                                        </h3>
                                                        @if($item->product->sku)
                                                            <p class="text-xs text-gray-500 mt-1">SKU: {{ $item->product->sku }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="font-semibold text-gray-800">${{ number_format($item->product->price, 2) }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-center gap-2">
                                                    <button class="decrement-qty w-8 h-8 bg-gray-100 rounded-full hover:bg-purple-100 hover:text-purple-600 transition flex items-center justify-center"
                                                            data-item-id="{{ $item->id }}">
                                                        <i class="fas fa-minus text-xs"></i>
                                                    </button>
                                                    <input type="number" class="update-quantity w-16 text-center border border-gray-200 rounded-lg py-1 focus:outline-none focus:border-purple-500" 
                                                           value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                                           data-item-id="{{ $item->id }}">
                                                    <button class="increment-qty w-8 h-8 bg-gray-100 rounded-full hover:bg-purple-100 hover:text-purple-600 transition flex items-center justify-center"
                                                            data-item-id="{{ $item->id }}">
                                                        <i class="fas fa-plus text-xs"></i>
                                                    </button>
                                                </div>
                                                <p class="text-xs text-gray-400 text-center mt-1">
                                                    Max: {{ $item->product->stock }}
                                                </p>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="item-subtotal font-bold text-purple-600">${{ number_format($item->quantity * $item->product->price, 2) }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <button class="remove-item w-8 h-8 bg-red-100 rounded-full hover:bg-red-500 hover:text-white transition flex items-center justify-center mx-auto"
                                                        data-item-id="{{ $item->id }}">
                                                    <i class="fas fa-trash-alt text-xs text-red-500 hover:text-white"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Continue Shopping Button -->
                    <div class="mt-4">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-700 font-medium">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-lg sticky top-24">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-xl font-bold text-gray-800 flex items-center">
                                <i class="fas fa-receipt text-purple-600 mr-2"></i>
                                Order Summary
                            </h2>
                        </div>
                        
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Subtotal</span>
                                <span id="subtotal" class="font-semibold text-gray-800">${{ number_format($total ?? 0, 2) }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Shipping</span>
                                <span class="text-gray-500">Calculated at checkout</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Tax</span>
                                <span class="text-gray-500">Calculated at checkout</span>
                            </div>

                            @if(isset($discount) && $discount > 0)
                                <div class="flex justify-between items-center text-green-600">
                                    <span>Discount</span>
                                    <span>-${{ number_format($discount, 2) }}</span>
                                </div>
                            @endif
                            
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold text-gray-900">Total</span>
                                    <span id="total" class="text-2xl font-bold text-purple-600">${{ number_format($total ?? 0, 2) }}</span>
                                </div>
                            </div>

                            <!-- Promo Code -->
                            <div class="pt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Promo Code</label>
                                <div class="flex gap-2">
                                    <input type="text" id="promoCode" placeholder="Enter code" 
                                           class="flex-1 px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-purple-500">
                                    <button id="applyPromo" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-purple-600 hover:text-white transition">
                                        Apply
                                    </button>
                                </div>
                            </div>
                            
                            <div class="pt-4">
                                <a href="{{ route('checkout') }}" class="w-full btn-gradient text-white py-3 rounded-xl font-semibold flex items-center justify-center gap-2 hover:shadow-lg transition-all duration-300">
                                    Proceed to Checkout <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div class="p-6 border-t border-gray-200 bg-gray-50 rounded-b-2xl">
                            <p class="text-xs text-center text-gray-500 mb-3">Secure payment methods</p>
                            <div class="flex justify-center gap-4">
                                <i class="fab fa-cc-visa text-2xl text-gray-400"></i>
                                <i class="fab fa-cc-mastercard text-2xl text-gray-400"></i>
                                <i class="fab fa-cc-amex text-2xl text-gray-400"></i>
                                <i class="fab fa-cc-paypal text-2xl text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart State -->
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <div class="w-32 h-32 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-cart text-5xl text-purple-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Your cart is empty</h2>
                <p class="text-gray-500 mb-6">Looks like you haven't added any items to your cart yet.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('products.index') }}" class="btn-gradient text-white px-6 py-3 rounded-xl font-semibold inline-flex items-center justify-center gap-2">
                        <i class="fas fa-store"></i> Start Shopping
                    </a>
                    <a href="{{ route('products.index') }}?sort=created_at&order=desc" class="border-2 border-purple-600 text-purple-600 px-6 py-3 rounded-xl font-semibold inline-flex items-center justify-center gap-2 hover:bg-purple-600 hover:text-white transition">
                        <i class="fas fa-fire"></i> View New Arrivals
                    </a>
                </div>
            </div>
        @endif

        <!-- Recommended Products -->
        @if(isset($cart) && $cart->items && $cart->items->count() > 0)
            <div class="mt-12">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">You May Also Like</h2>
                    <a href="{{ route('products.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $recommendedProducts = \App\Models\Product::where('is_active', true)
                            ->whereNotIn('id', $cart->items->pluck('product_id'))
                            ->limit(4)
                            ->get();
                    @endphp
                    @foreach($recommendedProducts as $product)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 group">
                            <div class="relative h-48 overflow-hidden">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
                                        <i class="fas fa-image text-3xl text-purple-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-800 mb-1 line-clamp-1">{{ $product->name }}</h3>
                                <p class="text-purple-600 font-bold text-lg">${{ number_format($product->price, 2) }}</p>
                                <button class="w-full mt-3 bg-gray-100 text-gray-700 py-2 rounded-lg font-semibold hover:bg-purple-600 hover:text-white transition add-to-cart"
                                        data-product-id="{{ $product->id }}">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
    }
    
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Quantity input spinner removal */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type="number"] {
        -moz-appearance: textfield;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Update cart totals function
    function updateCartTotals() {
        let subtotal = 0;
        $('.item-subtotal').each(function() {
            let value = $(this).text().replace('$', '').replace(/,/g, '');
            subtotal += parseFloat(value);
        });
        $('#subtotal').text('$' + subtotal.toFixed(2));
        $('#total').text('$' + subtotal.toFixed(2));
    }
    
    // Update quantity via AJAX
    function updateQuantity(itemId, quantity) {
        $.ajax({
            url: '/api/cart/update',
            method: 'POST',
            data: {
                item_id: itemId,
                quantity: quantity,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    let row = $(`tr[data-item-id="${itemId}"]`);
                    let price = parseFloat(row.find('td:eq(1)').text().replace('$', ''));
                    let newSubtotal = price * quantity;
                    row.find('.item-subtotal').text('$' + newSubtotal.toFixed(2));
                    updateCartTotals();
                    if (typeof updateCartCount === 'function') updateCartCount();
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.error || 'Error updating quantity';
                showNotification(errorMsg, 'error');
                location.reload();
            }
        });
    }
    
    // Increment quantity
    $('.increment-qty').click(function() {
        let itemId = $(this).data('item-id');
        let input = $(`input.update-quantity[data-item-id="${itemId}"]`);
        let currentVal = parseInt(input.val());
        let maxVal = parseInt(input.attr('max'));
        if (currentVal < maxVal) {
            input.val(currentVal + 1).trigger('change');
        }
    });
    
    // Decrement quantity
    $('.decrement-qty').click(function() {
        let itemId = $(this).data('item-id');
        let input = $(`input.update-quantity[data-item-id="${itemId}"]`);
        let currentVal = parseInt(input.val());
        if (currentVal > 1) {
            input.val(currentVal - 1).trigger('change');
        }
    });
    
    // Quantity change handler
    $('.update-quantity').change(function() {
        let itemId = $(this).data('item-id');
        let quantity = parseInt($(this).val());
        let maxVal = parseInt($(this).attr('max'));
        
        if (isNaN(quantity) || quantity < 1) {
            quantity = 1;
            $(this).val(1);
        }
        if (quantity > maxVal) {
            quantity = maxVal;
            $(this).val(maxVal);
            showNotification(`Only ${maxVal} items in stock`, 'error');
        }
        
        updateQuantity(itemId, quantity);
    });
    
    // Remove item
    $('.remove-item').click(function() {
        let itemId = $(this).data('item-id');
        
        Swal.fire({
            title: 'Remove item?',
            text: "Are you sure you want to remove this item from your cart?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, remove it'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/api/cart/remove',
                    method: 'POST',
                    data: {
                        item_id: itemId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function() {
                        location.reload();
                    },
                    error: function() {
                        showNotification('Error removing item', 'error');
                    }
                });
            }
        });
    });
    
    // Add to cart for recommended products
    $('.add-to-cart').click(function() {
        let button = $(this);
        let productId = button.data('product-id');
        let originalText = button.html();
        
        $.ajax({
            url: '/api/cart/add',
            method: 'POST',
            data: {
                product_id: productId,
                quantity: 1,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function() {
                button.html('<i class="fas fa-spinner fa-spin"></i> Adding...').prop('disabled', true);
            },
            success: function() {
                button.html('<i class="fas fa-check"></i> Added!');
                if (typeof updateCartCount === 'function') updateCartCount();
                showNotification('Product added to cart!', 'success');
                setTimeout(() => {
                    button.html(originalText).prop('disabled', false);
                }, 2000);
            },
            error: function() {
                button.html(originalText).prop('disabled', false);
                showNotification('Error adding to cart', 'error');
            }
        });
    });
    
    // Notification function
    function showNotification(message, type = 'success') {
        let bgColor = type === 'success' ? '#10B981' : '#EF4444';
        let icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        let notification = $(`
            <div class="fixed top-20 right-4 z-50 animate-slideIn">
                <div class="bg-white rounded-lg shadow-xl p-4 flex items-center gap-3 border-l-4" style="border-left-color: ${bgColor}">
                    <i class="fas ${icon} text-2xl" style="color: ${bgColor}"></i>
                    <div>
                        <p class="font-semibold text-gray-800">${type === 'success' ? 'Success!' : 'Error!'}</p>
                        <p class="text-sm text-gray-600">${message}</p>
                    </div>
                    <button onclick="$(this).closest('.fixed').remove()" class="ml-4 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }
});
</script>

<!-- SweetAlert2 for better confirm dialogs -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection