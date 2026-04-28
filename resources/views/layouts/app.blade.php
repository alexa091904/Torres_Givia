<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GIVIA - @yield('title', 'Premium E-Commerce Store')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideIn {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out;
        }
        
        .animate-slideIn {
            animation: slideIn 0.5s ease-out;
        }
        
        .animate-pulse-slow {
            animation: pulse 2s ease-in-out infinite;
        }
        
        .hover-scale {
            transition: all 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.05);
        }
        
        .hover-lift {
            transition: all 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -12px;
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
            min-width: 18px;
            text-align: center;
        }
        
        .nav-item {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-item::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }
        
        .nav-item:hover::after,
        .nav-item.active::after {
            width: 80%;
        }
        
        .nav-item.active {
            color: #667eea;
            font-weight: 600;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-outline-gradient {
            background: transparent;
            border: 2px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(135deg, #667eea, #764ba2);
            background-origin: border-box;
            background-clip: padding-box, border-box;
            transition: all 0.3s ease;
        }
        
        .btn-outline-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.2);
        }
        
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .scroll-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        /* Notification badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            padding: 2px 5px;
            font-size: 9px;
            font-weight: bold;
        }
        
        /* Search bar */
        .search-input {
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            width: 300px;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        @media (min-width: 768px) {
            .search-input {
                width: 250px;
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }
        
        /* Sidebar styles */
        .sidebar-link {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-link:hover {
            background: linear-gradient(135deg, #667eea10, #764ba210);
            border-left-color: #667eea;
            padding-left: 1.5rem;
        }
        
        .sidebar-link.active {
            background: linear-gradient(135deg, #667eea15, #764ba215);
            border-left-color: #667eea;
            color: #667eea;
            font-weight: 600;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    
    <!-- Top Navigation Bar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-bg rounded-xl flex items-center justify-center animate-pulse-slow">
                        <i class="fas fa-gem text-white text-xl"></i>
                    </div>
                    <a href="{{ url('/') }}" class="text-2xl font-bold gradient-text">
                        GIVIA
                    </a>
                </div>
                
                <!-- Search Bar -->
                <div class="hidden md:flex items-center">
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <input type="text" name="search" placeholder="Search products..." 
                               class="search-input px-4 py-2 pl-10 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 transition-all duration-300"
                               value="{{ request('search') }}">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        @if(request('search'))
                            <a href="{{ route('products.index') }}" class="absolute right-3 top-3 text-gray-400 hover:text-red-500">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </form>
                </div>
                
                <!-- Right Menu -->
                <div class="flex items-center space-x-4">
                    @auth
                        <!-- Cart -->
                        <div class="relative">
                            <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-purple-600 transition text-xl relative block">
                                <i class="fas fa-shopping-bag"></i>
                                <span class="cart-badge" id="cartCount">0</span>
                            </a>
                        </div>
                        
                        <!-- Notifications -->
                        <div class="relative group">
                            <button class="text-gray-700 hover:text-purple-600 transition text-xl relative">
                                <i class="fas fa-bell"></i>
                                <span class="notification-badge">3</span>
                            </button>
                        </div>
                        
                        <!-- User Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center space-x-2 focus:outline-none group">
                                <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold text-sm">
                                        {{ substr(Auth::user()->name, 0, 2) }}
                                    </span>
                                </div>
                                <i class="fas fa-chevron-down text-gray-600 text-xs group-hover:rotate-180 transition-transform duration-300"></i>
                            </button>
                            
                            <div class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-100">
                                <div class="p-4 border-b border-gray-100">
                                    <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                    <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                                    <p class="text-xs text-purple-600 mt-1">
                                        <i class="fas fa-star"></i> Member since {{ Auth::user()->created_at->format('M Y') }}
                                    </p>
                                </div>
                                <div class="py-2">
                                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 transition">
                                        <i class="fas fa-tachometer-alt mr-3 text-purple-600"></i>
                                        Dashboard
                                    </a>
                                    <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 transition">
                                        <i class="fas fa-box mr-3 text-purple-600"></i>
                                        My Orders
                                    </a>
                                    <a href="{{ route('profile') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 transition">
                                        <i class="fas fa-user mr-3 text-purple-600"></i>
                                        Profile Settings
                                    </a>
                                    <a href="{{ route('cart.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 transition">
                                        <i class="fas fa-shopping-cart mr-3 text-purple-600"></i>
                                        Shopping Cart
                                    </a>
                                    @if(Auth::user()->role === 'admin')
                                        <div class="border-t border-gray-100 my-2"></div>
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-orange-600 hover:bg-orange-50 transition">
                                            <i class="fas fa-crown mr-3"></i>
                                            Admin Panel
                                        </a>
                                    @endif
                                    <div class="border-t border-gray-100 my-2"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                            <i class="fas fa-sign-out-alt mr-3"></i>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2 text-purple-600 border-2 border-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition-all duration-300 font-medium">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2 btn-gradient text-white rounded-lg hover:shadow-lg transition-all duration-300 font-medium">
                            Sign Up
                        </a>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobileMenuButton" class="text-gray-600 hover:text-purple-600 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Secondary Navigation - Dashboard Links -->
    @auth
    <nav class="bg-white border-b border-gray-200 sticky top-16 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between overflow-x-auto">
                <div class="flex space-x-1 md:space-x-4 py-3">
                    <a href="{{ route('dashboard') }}" class="nav-item px-3 md:px-4 py-2 text-sm md:text-base text-gray-700 hover:text-purple-600 transition whitespace-nowrap {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('products.index') }}" class="nav-item px-3 md:px-4 py-2 text-sm md:text-base text-gray-700 hover:text-purple-600 transition whitespace-nowrap {{ request()->routeIs('products.index') ? 'active' : '' }}">
                        <i class="fas fa-store mr-2"></i>Products
                    </a>
                    <a href="{{ route('orders.index') }}" class="nav-item px-3 md:px-4 py-2 text-sm md:text-base text-gray-700 hover:text-purple-600 transition whitespace-nowrap {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                        <i class="fas fa-box mr-2"></i>Orders
                    </a>
                    <a href="{{ route('cart.index') }}" class="nav-item px-3 md:px-4 py-2 text-sm md:text-base text-gray-700 hover:text-purple-600 transition whitespace-nowrap {{ request()->routeIs('cart.index') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart mr-2"></i>Cart
                    </a>
                    <a href="{{ route('profile') }}" class="nav-item px-3 md:px-4 py-2 text-sm md:text-base text-gray-700 hover:text-purple-600 transition whitespace-nowrap {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <i class="fas fa-user mr-2"></i>Profile
                    </a>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-item px-3 md:px-4 py-2 text-sm md:text-base text-orange-600 hover:text-orange-700 transition whitespace-nowrap">
                            <i class="fas fa-crown mr-2"></i>Admin
                        </a>
                    @endif
                </div>
                
                <!-- Mobile Search -->
                <div class="md:hidden">
                    <button id="mobileSearchButton" class="text-gray-600 hover:text-purple-600">
                        <i class="fas fa-search text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Mobile Search Bar -->
    <div id="mobileSearch" class="hidden md:hidden bg-white px-4 py-3 border-b border-gray-200">
        <form action="{{ route('products.index') }}" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search products..." 
                   class="w-full px-4 py-2 pl-10 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500"
                   value="{{ request('search') }}">
            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            @if(request('search'))
                <a href="{{ route('products.index') }}" class="absolute right-3 top-3 text-gray-400 hover:text-red-500">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
    </div>
    @endauth

    <!-- Main Content -->
    <main class="animate-fadeIn">
        @if(session('success'))
            <div class="fixed top-32 right-4 z-50 animate-slideIn" id="successAlert">
                <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-3">
                    <i class="fas fa-check-circle text-xl"></i>
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="fixed top-32 right-4 z-50 animate-slideIn" id="errorAlert">
                <div class="bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-3">
                    <i class="fas fa-exclamation-circle text-xl"></i>
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-gem text-2xl text-purple-400"></i>
                        <span class="text-xl font-bold">GIVIA</span>
                    </div>
                    <p class="text-gray-400 text-sm">Premium quality products for modern lifestyle. Shop with confidence and enjoy exclusive deals.</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="font-bold text-lg mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-purple-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Contact</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">FAQs</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-bold text-lg mb-4">Customer Service</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-purple-400 transition">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Returns Policy</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Order Tracking</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Size Guide</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-bold text-lg mb-4">Newsletter</h3>
                    <p class="text-gray-400 text-sm mb-3">Subscribe for exclusive offers and updates</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 bg-gray-800 border border-gray-700 rounded-l-lg focus:outline-none focus:border-purple-500">
                        <button type="submit" class="btn-gradient px-4 rounded-r-lg">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} GIVIA Store. All rights reserved. | Designed with <i class="fas fa-heart text-red-500"></i> by GIVIA Team</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up text-white"></i>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuButton')?.addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });
        
        // Mobile search toggle
        document.getElementById('mobileSearchButton')?.addEventListener('click', function() {
            const search = document.getElementById('mobileSearch');
            search.classList.toggle('hidden');
        });
        
        // Scroll to top
        const scrollTop = document.getElementById('scrollTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollTop.classList.add('show');
            } else {
                scrollTop.classList.remove('show');
            }
        });
        
        scrollTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Auto hide alerts after 5 seconds
        setTimeout(() => {
            const successAlert = document.getElementById('successAlert');
            const errorAlert = document.getElementById('errorAlert');
            if (successAlert) successAlert.remove();
            if (errorAlert) errorAlert.remove();
        }, 5000);
        
        // Update cart count
        function updateCartCount() {
            $.get('/api/cart', function(data) {
                let count = data.cart?.items?.length || 0;
                $('#cartCount').text(count);
            }).fail(function() {
                $('#cartCount').text('0');
            });
        }
        
        // Update cart count on page load
        $(document).ready(function() {
            updateCartCount();
        });
        
        // Active navigation highlighting
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-item').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>