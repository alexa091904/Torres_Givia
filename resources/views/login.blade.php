<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Givia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 5px rgba(139, 92, 246, 0.2); }
            50% { box-shadow: 0 0 20px rgba(139, 92, 246, 0.4); }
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
        .animate-glow { animation: glow 2s ease-in-out infinite; }
        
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
            background: linear-gradient(45deg, #8b5cf6, #ec4899, #06b6d4, #8b5cf6);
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
<body class="bg-gradient-to-tl from-gray-50 via-white to-gray-100">
    <div class="min-h-screen flex">
        <!-- Left Side - Welcome Section -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-purple-900 via-pink-800 to-purple-900 relative overflow-hidden">
            <!-- Abstract shapes -->
            <div class="absolute top-0 left-0 w-full h-full">
                <div class="absolute top-20 left-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 right-20 w-96 h-96 bg-pink-500/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-purple-500/20 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative z-10 flex flex-col justify-center px-12 text-white">
                <div class="mb-8">
                    <div class="flex items-center space-x-3 mb-8">
                        <i class="fas fa-gem text-3xl"></i>
                        <span class="text-2xl font-bold">Givia</span>
                    </div>
                </div>
                
                <h2 class="text-4xl font-bold mb-4">Welcome back!</h2>
                <p class="text-lg text-purple-200 mb-8">Sign in to continue your shopping journey with exclusive deals and personalized recommendations.</p>
                
                <div class="space-y-4 mb-8">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-400"></i>
                        <span>Access your order history</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-400"></i>
                        <span>Track shipments in real-time</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-400"></i>
                        <span>Get exclusive member discounts</span>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="border-t border-white/20 pt-8 mt-8">
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <div class="text-2xl font-bold">50K+</div>
                            <div class="text-sm text-purple-200">Happy Customers</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold">500+</div>
                            <div class="text-sm text-purple-200">Products</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold">24/7</div>
                            <div class="text-sm text-purple-200">Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">
            <div class="max-w-md w-full animate-slideRight">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-8">
                    <div class="inline-flex items-center space-x-2 text-purple-600">
                        <i class="fas fa-gem text-3xl"></i>
                        <span class="text-2xl font-bold">Givia</span>
                    </div>
                </div>
                
                <div class="gradient-border p-8">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Sign In</h3>
                        <p class="text-gray-500">Enter your credentials to access your account</p>
                    </div>
                    
                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('status') }}
                        </div>
                    @endif
                    
                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Error:</strong> Invalid credentials
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-envelope mr-2 text-purple-500"></i>Email Address
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all input-modern"
                                   placeholder="hello@givia.com">
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">
                                <i class="fas fa-lock mr-2 text-purple-500"></i>Password
                            </label>
                            <input type="password" name="password" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all input-modern"
                                   placeholder="••••••••">
                        </div>
                        
                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="remember" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                            
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-3 px-4 rounded-lg hover:shadow-lg transform hover:scale-[1.02] transition-all duration-300">
                            <i class="fas fa-arrow-right mr-2"></i>Sign In
                        </button>
                        
                        <div class="mt-6 text-center">
                            <p class="text-gray-600">
                                Don't have an account?
                                <a href="{{ route('register') }}" class="text-purple-600 font-semibold hover:underline ml-1">
                                    Create Account
                                </a>
                            </p>
                        </div>
                        
                        <div class="mt-8">
                            <div class="relative">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-200"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span class="px-4 bg-white text-gray-500">Or continue with</span>
                                </div>
                            </div>
                            
                            <div class="mt-6 flex space-x-3">
                                <button type="button" class="flex-1 flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                    <i class="fab fa-google text-red-500"></i>
                                    <span class="ml-2 text-sm">Google</span>
                                </button>
                                <button type="button" class="flex-1 flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                    <i class="fab fa-github text-gray-800"></i>
                                    <span class="ml-2 text-sm">GitHub</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <p class="text-center text-xs text-gray-500 mt-8">
                    By signing in, you agree to our Terms of Service and Privacy Policy
                </p>
            </div>
        </div>
    </div>
</body>
</html>