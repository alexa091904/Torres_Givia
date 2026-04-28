@extends('layouts.app')

@section('title', 'All Products')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Our Products</h1>
            <p class="text-gray-600">Discover our curated collection of premium products</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <div class="lg:w-1/4">
                <!-- Mobile Filter Button -->
                <div class="lg:hidden mb-4">
                    <button id="mobileFilterButton" class="w-full btn-gradient text-white px-4 py-2 rounded-lg flex items-center justify-center">
                        <i class="fas fa-filter mr-2"></i> Filter Products
                    </button>
                </div>

                <!-- Filter Content -->
                <div id="filterContent" class="hidden lg:block space-y-6">
                    <!-- Categories -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-tags text-purple-600 mr-2"></i>
                            Categories
                        </h3>
                        <div class="space-y-2">
                            <a href="{{ route('products.index') }}" 
                               class="flex items-center justify-between p-2 rounded-lg transition-all duration-300 {{ !request('category') ? 'bg-purple-50 text-purple-600 font-semibold' : 'hover:bg-gray-50' }}">
                                <span>All Categories</span>
                                <span class="text-sm text-gray-500">{{ $categories->sum('products_count') }}</span>
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                                   class="flex items-center justify-between p-2 rounded-lg transition-all duration-300 {{ request('category') == $category->id ? 'bg-purple-50 text-purple-600 font-semibold' : 'hover:bg-gray-50' }}">
                                    <span>{{ $category->name }}</span>
                                    <span class="text-sm text-gray-500">{{ $category->products_count ?? 0 }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Search -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-search text-purple-600 mr-2"></i>
                            Search
                        </h3>
                        <form method="GET" action="{{ route('products.index') }}" class="relative">
                            <input type="text" name="search" 
                                   class="w-full px-4 py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200"
                                   placeholder="Search products..." value="{{ request('search') }}">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            @if(request('search'))
                                <a href="{{ route('products.index') }}" class="absolute right-3 top-3 text-gray-400 hover:text-red-500">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </form>
                    </div>

                    <!-- Price Range -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-dollar-sign text-purple-600 mr-2"></i>
                            Price Range
                        </h3>
                        <form method="GET" action="{{ route('products.index') }}">
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm text-gray-600">Min Price</label>
                                    <input type="number" name="min_price" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500"
                                           placeholder="$0" value="{{ request('min_price') }}">
                                </div>
                                <div>
                                    <label class="text-sm text-gray-600">Max Price</label>
                                    <input type="number" name="max_price" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500"
                                           placeholder="Any" value="{{ request('max_price') }}">
                                </div>
                                <button type="submit" class="w-full btn-gradient text-white py-2 rounded-lg">
                                    Apply Filter
                                </button>
                                <a href="{{ route('products.index') }}" class="block text-center text-purple-600 hover:text-purple-700 text-sm">
                                    Clear All Filters
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Promo Banner -->
                    <div class="gradient-bg rounded-xl p-6 text-white text-center">
                        <i class="fas fa-gem text-3xl mb-3"></i>
                        <h4 class="font-bold text-lg mb-2">Premium Quality</h4>
                        <p class="text-sm opacity-90">All products are carefully selected for you</p>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:w-3/4">
                <!-- Sorting Bar -->
                <div class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap justify-between items-center gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">
                            Showing <span class="font-semibold">{{ $products->firstItem() ?? 0 }}</span> - 
                            <span class="font-semibold">{{ $products->lastItem() ?? 0 }}</span> 
                            of <span class="font-semibold">{{ $products->total() }}</span> products
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <select id="sortSelect" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 text-sm">
                            <option value="created_at_desc" {{ request('sort') == 'created_at' && request('order') == 'desc' ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc" {{ request('sort') == 'price' && request('order') == 'asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price' && request('order') == 'desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name_asc" {{ request('sort') == 'name' && request('order') == 'asc' ? 'selected' : '' }}>Name: A to Z</option>
                        </select>
                        <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                            <button id="gridViewBtn" class="px-3 py-2 {{ session('view_mode', 'grid') == 'grid' ? 'bg-purple-600 text-white' : 'bg-white text-gray-600' }}">
                                <i class="fas fa-th"></i>
                            </button>
                            <button id="listViewBtn" class="px-3 py-2 {{ session('view_mode', 'grid') == 'list' ? 'bg-purple-600 text-white' : 'bg-white text-gray-600' }}">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Products Container -->
                @if($products->count() > 0)
                    <div id="productsContainer" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="product-card group bg-white rounded-xl shadow-sm overflow-hidden hover-lift transition-all duration-300">
                                <!-- Product Image -->
                                <div class="relative overflow-hidden">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        @if($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                                 class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-64 bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
                                                <i class="fas fa-image text-4xl text-purple-400"></i>
                                            </div>
                                        @endif
                                    </a>
                                    
                                    <!-- Badges -->
                                    <div class="absolute top-3 left-3 flex flex-col gap-2">
                                        @if($product->stock > 0 && $product->stock < 5)
                                            <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full">Low Stock</span>
                                        @elseif($product->stock > 0)
                                            <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">In Stock</span>
                                        @else
                                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">Out of Stock</span>
                                        @endif
                                        
                                        @if($product->created_at > now()->subDays(7))
                                            <span class="bg-purple-600 text-white text-xs px-2 py-1 rounded-full">New</span>
                                        @endif
                                    </div>
                                    
                                    <!-- Wishlist Button -->
                                    <button class="add-to-wishlist absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center hover:bg-red-50 transition shadow-md"
                                            data-product-id="{{ $product->id }}">
                                        <i class="fas fa-heart text-gray-400 hover:text-red-500"></i>
                                    </button>
                                    
                                    <!-- Quick View Button -->
                                    <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <a href="{{ route('products.show', $product->id) }}" class="bg-white text-purple-600 px-4 py-2 rounded-lg font-semibold hover:bg-purple-600 hover:text-white transition">
                                            Quick View
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Product Info -->
                                <div class="p-4">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <h3 class="font-bold text-gray-900 mb-1 hover:text-purple-600 transition line-clamp-1">
                                            {{ $product->name }}
                                        </h3>
                                    </a>
                                    <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ Str::limit($product->description, 80) }}</p>
                                    
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-2xl font-bold text-purple-600">${{ number_format($product->price, 2) }}</span>
                                            @if($product->old_price)
                                                <span class="text-sm text-gray-400 line-through">${{ number_format($product->old_price, 2) }}</span>
                                            @endif
                                        </div>
                                        @if($product->old_price)
                                            <span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded-full">
                                                -{{ round((1 - $product->price/$product->old_price) * 100) }}%
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="flex gap-2">
                                        @if($product->stock > 0)
                                            <button class="add-to-cart flex-1 btn-gradient text-white py-2 rounded-lg font-semibold flex items-center justify-center gap-2"
                                                    data-product-id="{{ $product->id }}">
                                                <i class="fas fa-shopping-cart"></i> Add to Cart
                                            </button>
                                            <button class="quick-buy w-10 bg-purple-100 text-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition flex items-center justify-center"
                                                    data-product-id="{{ $product->id }}">
                                                <i class="fas fa-bolt"></i>
                                            </button>
                                        @else
                                            <button class="flex-1 bg-gray-300 text-gray-500 py-2 rounded-lg font-semibold cursor-not-allowed" disabled>
                                                Out of Stock
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                        <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">No Products Found</h3>
                        <p class="text-gray-500 mb-6">We couldn't find any products matching your criteria.</p>
                        <a href="{{ route('products.index') }}" class="btn-gradient text-white px-6 py-2 rounded-lg inline-block">
                            Clear Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
    }
    
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Animation for cart button */
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .btn-gradient:active {
        animation: pulse 0.3s ease;
    }
    
    /* Custom pagination styling */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
    }
    
    .page-item .page-link {
        padding: 8px 16px;
        border-radius: 8px;
        color: #4B5563;
        border: 1px solid #E5E7EB;
        transition: all 0.3s ease;
    }
    
    .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        color: white;
    }
    
    .page-item .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-2px);
    }
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Mobile filter toggle
    $('#mobileFilterButton').click(function() {
        $('#filterContent').toggleClass('hidden');
    });
    
    // Sort functionality
    $('#sortSelect').change(function() {
        let value = $(this).val();
        let params = new URLSearchParams(window.location.search);
        
        if (value === 'created_at_desc') {
            params.set('sort', 'created_at');
            params.set('order', 'desc');
        } else if (value === 'price_asc') {
            params.set('sort', 'price');
            params.set('order', 'asc');
        } else if (value === 'price_desc') {
            params.set('sort', 'price');
            params.set('order', 'desc');
        } else if (value === 'name_asc') {
            params.set('sort', 'name');
            params.set('order', 'asc');
        }
        
        window.location.href = window.location.pathname + '?' + params.toString();
    });
    
    // Grid/List view toggle
    $('#gridViewBtn').click(function() {
        $('#productsContainer').removeClass('list-view').addClass('grid-cols-1 md:grid-cols-2 xl:grid-cols-3');
        localStorage.setItem('view_mode', 'grid');
        $(this).addClass('bg-purple-600 text-white').removeClass('bg-white text-gray-600');
        $('#listViewBtn').removeClass('bg-purple-600 text-white').addClass('bg-white text-gray-600');
    });
    
    $('#listViewBtn').click(function() {
        $('#productsContainer').addClass('list-view').removeClass('grid-cols-1 md:grid-cols-2 xl:grid-cols-3');
        localStorage.setItem('view_mode', 'list');
        $(this).addClass('bg-purple-600 text-white').removeClass('bg-white text-gray-600');
        $('#gridViewBtn').removeClass('bg-purple-600 text-white').addClass('bg-white text-gray-600');
    });
    
    // Load saved view preference
    let savedView = localStorage.getItem('view_mode');
    if (savedView === 'list') {
        $('#listViewBtn').click();
    }
    
    // Add to cart
    $('.add-to-cart').click(function() {
        let productId = $(this).data('product-id');
        let button = $(this);
        let originalHtml = button.html();
        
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
            success: function(response) {
                button.html('<i class="fas fa-check"></i> Added!');
                if (typeof updateCartCount === 'function') {
                    updateCartCount();
                }
                showNotification('Product added to cart!', 'success');
                setTimeout(() => {
                    button.html(originalHtml).prop('disabled', false);
                }, 2000);
            },
            error: function(xhr) {
                showNotification('Error adding to cart', 'error');
                button.html(originalHtml).prop('disabled', false);
            }
        });
    });
    
    // Quick buy
    $('.quick-buy').click(function() {
        let productId = $(this).data('product-id');
        
        $.ajax({
            url: '/api/cart/add',
            method: 'POST',
            data: {
                product_id: productId,
                quantity: 1,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                window.location.href = '/cart';
            },
            error: function() {
                showNotification('Error adding to cart', 'error');
            }
        });
    });
    
    // Add to wishlist
    $('.add-to-wishlist').click(function() {
        let heart = $(this).find('i');
        heart.toggleClass('text-red-500');
        showNotification('Added to wishlist!', 'success');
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
@endpush