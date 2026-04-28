<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController; // Add this
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;

// ============= DEBUG ROUTES =============
Route::get('/debug-views', function() {
    $views = [
        'products',
        'welcome',
        'home',
        'product-list'
    ];
    
    $results = [];
    foreach ($views as $view) {
        if (View::exists($view)) {
            $results[$view] = '✅ EXISTS';
        } else {
            $results[$view] = '❌ NOT FOUND';
        }
    }
    
    return response()->json([
        'message' => 'View check results',
        'available_views' => $results,
        'current_root_route' => 'Now shows welcome.blade.php',
    ]);
});

// ============= AUTHENTICATION ROUTES =============
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [LoginController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [LoginController::class, 'register']);

// ============= PUBLIC ROUTES (No login required) =============
// Root route shows welcome.blade.php
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Products routes - accessible at /products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/api/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/api/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/api/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// ============= AUTHENTICATED ROUTES =============
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Updated dashboard route using DashboardController
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ============= ADMIN ROUTES =============
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('/products', AdminProductController::class);
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/{product}/adjust', [AdminInventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/users/{user}/clear-cart', [AdminUserController::class, 'clearCart'])->name('users.clear-cart');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/inventory', [AdminReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/general', [AdminSettingsController::class, 'updateGeneral'])->name('settings.general');
    Route::post('/settings/payment', [AdminSettingsController::class, 'updatePayment'])->name('settings.payment');
    Route::post('/settings/shipping', [AdminSettingsController::class, 'updateShipping'])->name('settings.shipping');
    Route::post('/settings/cache', [AdminSettingsController::class, 'clearCache'])->name('settings.cache');
});

// ============= AUTH ROUTES =============
// Comment out or remove this line since we added routes above
// require __DIR__.'/auth.php';

// ============= TESTING ROUTES (Remove in production) =============

// List all available views
Route::get('/list-views', function() {
    $viewsPath = resource_path('views');
    $allFiles = [];
    
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsPath));
    foreach ($files as $file) {
        if ($file->getExtension() === 'php') {
            $relativePath = str_replace($viewsPath . '/', '', $file->getPathname());
            $allFiles[] = $relativePath;
        }
    }
    
    $html = '<h1>Available Blade Files</h1><ul>';
    foreach ($allFiles as $file) {
        $isWelcome = str_contains($file, 'welcome');
        $isProducts = str_contains($file, 'product');
        $color = $isWelcome ? 'green' : ($isProducts ? 'blue' : 'black');
        $bold = ($isWelcome || $isProducts) ? 'bold' : 'normal';
        $html .= "<li style='color: {$color}; font-weight: {$bold}'>{$file}</li>";
    }
    $html .= '</ul><a href="/">Back to Home</a><br>';
    $html .= '<a href="/products">View Products Page</a>';
    return $html;
});

// Force display products directly
Route::get('/force-products', function() {
    if (view()->exists('products')) {
        return view('products', [
            'products' => \App\Models\Product::paginate(12),
            'categories' => \App\Models\Category::withCount('products')->get(),
            'priceRange' => [
                'min' => \App\Models\Product::min('price') ?? 0,
                'max' => \App\Models\Product::max('price') ?? 1000
            ]
        ]);
    } elseif (view()->exists('product')) {
        return view('product', [
            'products' => \App\Models\Product::paginate(12)
        ]);
    } else {
        return "products.blade.php not found!";
    }
});

Route::get('/make-admin', function () {
    $adminExists = User::where('role', 'admin')->exists();
    
    if ($adminExists) {
        return "✅ Admin user already exists!<br>
                <a href='/login' style='display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Click here to login</a>";
    }
    
    $user = User::create([
        'name' => 'Administrator',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);
    
    return "✅ Admin user created successfully!<br>
            <strong>Email:</strong> admin@example.com<br>
            <strong>Password:</strong> password<br><br>
            <a href='/login' style='display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Click here to login</a>";
});

Route::get('/check-views', function() {
    $views = [
        'layouts.app',
        'welcome',
        'products',
        'product-detail',
        'cart',
        'checkout',
        'order-history',
        'order-details',
        'profile',
        'dashboard',
        'admin.layouts.admin',
        'admin.dashboard',
        'admin.users.index',
        'admin.users.show'
    ];
    
    $results = [];
    foreach ($views as $view) {
        try {
            view($view);
            $results[$view] = '✅ EXISTS';
        } catch (\Exception $e) {
            $results[$view] = '❌ NOT FOUND';
        }
    }
    
    $html = '<h1>View Checker Results</h1><ul>';
    foreach ($results as $view => $status) {
        $color = str_contains($status, 'EXISTS') ? 'green' : 'red';
        $html .= "<li style='color: {$color}'><strong>{$view}</strong>: {$status}</li>";
    }
    $html .= '</ul><a href="/">Back to Home</a>';
    return $html;
});

Route::get('/test-cart', function() {
    return view('cart', [
        'cart' => null,
        'subtotal' => 0,
        'discount' => 0,
        'total' => 0,
        'coupon' => null
    ]);
});

Route::get('/test-user/{id}', function($id) {
    $user = User::findOrFail($id);
    return view('admin.users.show', compact('user'));
})->middleware('auth', 'admin');