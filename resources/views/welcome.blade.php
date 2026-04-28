<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Givia - Modern E-commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .animate-float { animation: float 3s ease-in-out infinite; }
        .animate-fadeInUp { animation: fadeInUp 0.8s ease-out; }
        .animate-slideIn { animation: slideIn 0.6s ease-out; }
        .animate-pulse { animation: pulse 2s ease-in-out infinite; }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hover-lift {
            transition: all 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50">
    
    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-float" style="animation-delay: 2s"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-50 animate-float" style="animation-delay: 4s"></div>
        </div>
        
        <!-- Navigation Bar -->
        <nav class="relative z-10 bg-white shadow-md">
            <div class="container mx-auto px-6 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-gem text-3xl text-purple-600"></i>
                        <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Givia</span>
                    </div>
                    
                    <div class="hidden md:flex space-x-8">
                        <a href="#" class="text-gray-700 hover:text-purple-600 transition">Home</a>
                        <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-purple-600 transition">Shop</a>
                        <a href="#" class="text-gray-700 hover:text-purple-600 transition">Deals</a>
                        <a href="#" class="text-gray-700 hover:text-purple-600 transition">About</a>
                        <a href="#" class="text-gray-700 hover:text-purple-600 transition">Contact</a>
                    </div>
                    
                    @if (Route::has('login'))
                        <div class="flex space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-4 py-2 text-purple-600 border border-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition">
                                    Login
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </nav>
        
        <!-- Hero Content -->
        <div class="relative z-10 container mx-auto px-6 py-20 md:py-32">
            <div class="max-w-4xl mx-auto text-center">
                <div class="animate-fadeInUp">
                    <span class="inline-block px-4 py-2 bg-purple-100 text-purple-600 rounded-full text-sm font-semibold mb-6">
                        🔥 Welcome to Givia
                    </span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-gradient-to-r from-purple-600 via-pink-600 to-blue-600 bg-clip-text text-transparent animate-fadeInUp" style="animation-delay: 0.1s">
                    Discover Amazing <br>Products at Givia
                </h1>
                
                <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto animate-fadeInUp" style="animation-delay: 0.2s">
                    Your one-stop destination for premium quality products. Shop the latest trends with exclusive discounts and fast shipping.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp" style="animation-delay: 0.3s">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Shop Now
                    </a>
                    <a href="#" class="inline-flex items-center justify-center px-8 py-4 border-2 border-purple-600 text-purple-600 font-semibold rounded-lg hover:bg-purple-600 hover:text-white transition-all duration-300">
                        <i class="fas fa-play-circle mr-2"></i>
                        Watch Demo
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="relative z-10 container mx-auto px-6 py-20">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Why Choose Givia?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Experience the best shopping experience with our premium features</p>
        </div>
        
        <div class="grid md:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover-lift transition-all duration-300">
                <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-truck-fast text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Free Shipping</h3>
                <p class="text-gray-600">Free delivery on orders over $50</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover-lift transition-all duration-300">
                <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Secure Payment</h3>
                <p class="text-gray-600">100% secure payment methods</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover-lift transition-all duration-300">
                <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-undo-alt text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Easy Returns</h3>
                <p class="text-gray-600">30-day money-back guarantee</p>
            </div>
            
            <!-- Feature 4 -->
            <div class="bg-white rounded-xl p-6 text-center shadow-lg hover-lift transition-all duration-300">
                <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">24/7 Support</h3>
                <p class="text-gray-600">Dedicated customer support</p>
            </div>
        </div>
    </div>
    
    <!-- Deal of the Day -->
    <div class="gradient-bg py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="animate-float">
                <i class="fas fa-clock text-white text-5xl mb-4"></i>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Deal of the Day</h2>
            <p class="text-white text-xl mb-8 opacity-90">Up to 70% off on selected items</p>
            <div class="flex justify-center space-x-6 mb-10">
                <div class="bg-white rounded-lg p-4 text-center min-w-20">
                    <div class="text-4xl font-bold text-purple-600" id="hours">00</div>
                    <div class="text-sm text-gray-600">Hours</div>
                </div>
                <div class="bg-white rounded-lg p-4 text-center min-w-20">
                    <div class="text-4xl font-bold text-purple-600" id="minutes">00</div>
                    <div class="text-sm text-gray-600">Minutes</div>
                </div>
                <div class="bg-white rounded-lg p-4 text-center min-w-20">
                    <div class="text-4xl font-bold text-purple-600" id="seconds">00</div>
                    <div class="text-sm text-gray-600">Seconds</div>
                </div>
            </div>
            <a href="{{ route('products.index') }}" class="inline-block px-8 py-4 bg-white text-purple-600 font-semibold rounded-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                Grab the Deal →
            </a>
        </div>
    </div>
    
    <!-- Newsletter Section -->
    <div class="container mx-auto px-6 py-20">
        <div class="max-w-3xl mx-auto text-center">
            <i class="fas fa-envelope-open-text text-5xl text-purple-600 mb-4"></i>
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Subscribe to Our Newsletter</h2>
            <p class="text-gray-600 mb-8">Get the latest updates on new products and upcoming sales</p>
            
            <form class="flex flex-col sm:flex-row gap-4">
                <input type="email" placeholder="Enter your email address" class="flex-1 px-6 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all duration-300">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-gem text-2xl text-purple-400"></i>
                        <span class="text-xl font-bold">Givia</span>
                    </div>
                    <p class="text-gray-400">Your premium shopping destination for quality products.</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-purple-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Contact</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">FAQs</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Customer Service</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-purple-400 transition">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Returns</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Order Tracking</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Size Guide</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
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
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Givia. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Countdown timer for deal of the day
        function startCountdown() {
            const targetDate = new Date();
            targetDate.setHours(24, 0, 0, 0); // End of day
            
            function updateCountdown() {
                const now = new Date();
                const difference = targetDate - now;
                
                if (difference <= 0) {
                    document.getElementById('hours').innerText = '00';
                    document.getElementById('minutes').innerText = '00';
                    document.getElementById('seconds').innerText = '00';
                    return;
                }
                
                const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((difference % (1000 * 60)) / 1000);
                
                document.getElementById('hours').innerText = String(hours).padStart(2, '0');
                document.getElementById('minutes').innerText = String(minutes).padStart(2, '0');
                document.getElementById('seconds').innerText = String(seconds).padStart(2, '0');
            }
            
            updateCountdown();
            setInterval(updateCountdown, 1000);
        }
        
        startCountdown();
    </script>
</body>
</html>