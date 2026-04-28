<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register | Givia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-slideLeft { animation: slideInLeft 0.8s ease-out; }
        .animate-slideRight { animation: slideInRight 0.8s ease-out; }
        .animate-bounce-slow { animation: bounce 2s ease-in-out infinite; }
        
        .gradient-border {
            position: relative;
            background: white;
            border-radius: 1rem;
        }
        
        .gradient-border::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #06b6d4, #8b5cf6, #ec4899, #06b6d4);
            border-radius: 1rem;
            z-index: -1;
            animation: shimmer 3s linear infinite;
            background-size: 200% 200%;
        }
        
        .input-modern {
            transition: all 0.3s ease;
        }
        
        .input-modern:focus {
            transform: translateX(5px);
        }
    </style>
</head>
<body class="bg-gradient-to-bl from-gray-50 via-white to-gray-100">
    <div class="min-h-screen flex">
        <!-- Left Side - Register Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12 order-2 lg:order-1">
            <div class="max-w-md w-full animate-slideLeft">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-8">
                    <div class="inline-flex items-center space-x-2 text-purple-600">
                        <i class="fas fa-gem text-3xl"></i>
                        <span class="text-2xl font-bold">Givia</span>
                    </div>
                </div>
                
                <div class="gradient-border p-8">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Create Account</h3>
                        <p class="text-gray-500">Join Givia and start shopping today</p>
                    </div>
                    
                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-user mr-2 text-purple-500"></i>Full Name
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all input-modern"
                                   placeholder="John Doe">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-envelope mr-2 text-purple-500"></i>Email Address
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all input-modern"
                                   placeholder="hello@givia.com">
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-lock mr-2 text-purple-500"></i>Password
                            </label>
                            <input type="password" name="password" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all input-modern"
                                   placeholder="Create a password">
                            <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-check-circle mr-2 text-purple-500"></i>Confirm Password
                            </label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all input-modern"
                                   placeholder="Confirm your password">
                        </div>
                        
                        <div class="mb-6">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" required class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-600">
                                    I agree to the 
                                    <a href="#" class="text-purple-600 hover:underline">Terms of Service</a> 
                                    and 
                                    <a href="#" class="text-purple-600 hover:underline">Privacy Policy</a>
                                </span>
                            </label>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-3 px-4 rounded-lg hover:shadow-lg transform hover:scale-[1.02] transition-all duration-300">
                            <i class="fas fa-user-plus mr-2"></i>Create Account
                        </button>
                        
                        <div class="mt-6 text-center">
                            <p class="text-gray-600">
                                Already have an account?
                                <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline ml-1">
                                    Sign In
                                </a>
                            </p>
                        </div>
                        
                        <div class="mt-8">
                            <div class="relative">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-200"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-4 bg-white text-gray-500">Or sign up with</span>
                                </div>
                            </div>
                            
                            <div class="mt-6 flex space-x-3">
                                <button type="button" class="flex-1 flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                    <i class="fab fa-google text-red-500"></i>
                                    <span class="ml-2 text-sm">Google</span>
                                </button>
                                <button type="button" class="flex-1 flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                    <i class="fab fa-facebook text-blue-600"></i>
                                    <span class="ml-2 text-sm">Facebook</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Benefits Section -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-tl from-teal-900 via-purple-900 to-pink-900 relative overflow-hidden order-1 lg:order-2">
            <!-- Abstract shapes -->
            <div class="absolute top-0 left-0 w-full h-full">
                <div class="absolute top-20 right-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 left-20 w-96 h-96 bg-pink-500/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-teal-500/20 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative z-10 flex flex-col justify-center px-12 text-white">
                <div class="mb-8">
                    <div class="flex items-center space-x-3 mb-8">
                        <i class="fas fa-gem text-3xl animate-bounce-slow"></i>
                        <span class="text-2xl font-bold">Givia</span>
                    </div>
                </div>
                
                <div class="mb-8">
                    <div class="inline-block px-4 py-1 bg-white/20 rounded-full text-sm mb-4">
                        🎉 Join 50,000+ Happy Customers
                    </div>
                </div>
                
                <h2 class="text-4xl font-bold mb-4">Start Your Shopping Journey</h2>
                <p class="text-lg text-purple-200 mb-8">Create an account and unlock exclusive benefits:</p>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-gift text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Welcome Bonus</p>
                            <p class="text-sm text-purple-200">Get $10 off your first purchase</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-truck text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Free Shipping</p>
                            <p class="text-sm text-purple-200">On orders over $50</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-percent text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Member Discounts</p>
                            <p class="text-sm text-purple-200">Exclusive deals and offers</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-pink-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Priority Support</p>
                            <p class="text-sm text-purple-200">24/7 customer service</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial -->
                <div class="border-t border-white/20 pt-8 mt-8">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="flex -space-x-2">
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">⭐</div>
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">⭐</div>
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">⭐</div>
                        </div>
                        <div class="text-sm">Trusted by thousands of shoppers</div>
                    </div>
                    <p class="text-sm text-purple-200 italic">
                        "Best shopping experience! Great products and amazing customer service."
                    </p>
                    <p class="text-sm font-semibold mt-2">- Sarah Johnson</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>