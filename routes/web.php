<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Customer\CatalogController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Admin\ToyController as AdminToyController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home - redirects based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        
        // Ensure user has a role - assign customer if none exists
        if ($user->getRoleNames()->isEmpty()) {
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
            $user->assignRole('customer');
        }
        
        // Redirect to appropriate dashboard based on role
        if ($user->hasRole('customer')) {
            return redirect()->route('customer.dashboard');
        } elseif ($user->hasRole(['admin', 'superadmin'])) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('customer.dashboard');
        }
    }
    // Show welcome page for guests
    return view('welcome');
})->name('home');

Route::redirect('/welcome', '/')->name('welcome'); // Redirect welcome to home
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index'); // Public catalog
Route::get('/toys/{toy}', [CatalogController::class, 'show'])->name('toys.show');

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $orders = $user->orders()->latest()->take(5)->get();
        return view('dashboard', compact('orders'));
    })->name('dashboard');

    // Catalog
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/{toy}', [CatalogController::class, 'show'])->name('catalog.show');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{key}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/payment', [OrderController::class, 'uploadPayment'])->name('orders.payment');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    
    // Support
    // Route::resource('support', SupportController::class);
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:superadmin|admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        $stats = [
            'toys' => \App\Models\Toy::count(),
            'orders' => \App\Models\Order::count(),
            'pending_orders' => \App\Models\Order::where('status', 'pending')->count(),
            'customers' => \App\Models\User::role('customer')->count(),
        ];
        $recentOrders = \App\Models\Order::with('user')->latest()->take(10)->get();
        return view('admin.dashboard', compact('stats', 'recentOrders'));
    })->name('dashboard');

    // Toy Management
    Route::resource('toys', AdminToyController::class);
    Route::post('toys/{id}/restore', [AdminToyController::class, 'restore'])->name('toys.restore');
    Route::delete('toys/{id}/force-destroy', [AdminToyController::class, 'forceDestroy'])->name('toys.force-destroy');
    Route::delete('toys/{toy}/images/{image}', [AdminToyController::class, 'deleteImage'])->name('toys.images.delete');
    
    // Category Management
    Route::resource('categories', CategoryController::class);
    Route::post('categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::delete('categories/{id}/force-destroy', [CategoryController::class, 'forceDestroy'])->name('categories.force-destroy');
    
    // Package Management
    Route::resource('packages', PackageController::class);
    Route::post('packages/{id}/restore', [PackageController::class, 'restore'])->name('packages.restore');
    Route::delete('packages/{id}/force-destroy', [PackageController::class, 'forceDestroy'])->name('packages.force-destroy');
    
    // Order Management
    Route::resource('orders', AdminOrderController::class);
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])->name('orders.verify-payment');
    Route::post('/orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])->name('orders.reject-payment');
    
    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserManagementController::class);
    Route::post('users/{id}/restore', [\App\Http\Controllers\Admin\UserManagementController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force-destroy', [\App\Http\Controllers\Admin\UserManagementController::class, 'forceDestroy'])->name('users.force-destroy');
    
    // FAQ Management
    Route::resource('faqs', \App\Http\Controllers\Admin\FaqController::class);
    Route::post('faqs/{id}/restore', [\App\Http\Controllers\Admin\FaqController::class, 'restore'])->name('faqs.restore');
    Route::delete('faqs/{id}/force-destroy', [\App\Http\Controllers\Admin\FaqController::class, 'forceDestroy'])->name('faqs.force-destroy');
    
    // Shipment Management
    Route::resource('shipments', \App\Http\Controllers\Admin\ShipmentController::class);
    Route::patch('shipments/{shipment}/status', [\App\Http\Controllers\Admin\ShipmentController::class, 'updateStatus'])->name('shipments.update-status');
    
    // Return Management
    Route::resource('returns', \App\Http\Controllers\Admin\ReturnController::class);
    Route::patch('returns/{return}/status', [\App\Http\Controllers\Admin\ReturnController::class, 'updateStatus'])->name('returns.update-status');
    
    // Payment Verification
    // Route::get('/payments/verify', [PaymentVerificationController::class, 'index'])->name('payments.verify');
    // Route::post('/payments/{payment}/verify', [PaymentVerificationController::class, 'verify'])->name('payments.verify.submit');
    
    // Reports
    // Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
    // Route::get('/reports/activity', [ReportController::class, 'activity'])->name('reports.activity');
    
    // Support Inbox
    // Route::get('/support', [SupportManagementController::class, 'index'])->name('support.index');
});

/*
|--------------------------------------------------------------------------
| Staff Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:staff|admin|superadmin'])->prefix('staff')->name('staff.')->group(function () {
    // Order Processing
    // Route::get('/orders', [StaffOrderController::class, 'index'])->name('orders.index');
    // Route::patch('/orders/{order}/status', [StaffOrderController::class, 'updateStatus'])->name('orders.status');
    
    // Payment Verification
    // Route::get('/payments', [StaffPaymentController::class, 'index'])->name('payments.index');
    
    // Shipment Management
    // Route::patch('/shipments/{shipment}', [ShipmentController::class, 'update'])->name('shipments.update');
    
    // Returns Processing
    // Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
    // Route::post('/returns/{order}', [ReturnController::class, 'process'])->name('returns.process');
});

/*
|--------------------------------------------------------------------------
| Superadmin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('superadmin.dashboard');
    })->name('dashboard');

    // Trash Management
    Route::prefix('trash')->name('trash.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Superadmin\TrashController::class, 'index'])->name('index');
        Route::get('/toys', [\App\Http\Controllers\Superadmin\TrashController::class, 'toys'])->name('toys');
        Route::get('/categories', [\App\Http\Controllers\Superadmin\TrashController::class, 'categories'])->name('categories');
        Route::get('/orders', [\App\Http\Controllers\Superadmin\TrashController::class, 'orders'])->name('orders');
        Route::get('/users', [\App\Http\Controllers\Superadmin\TrashController::class, 'users'])->name('users');
        Route::post('/restore/toy/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'restoreToy'])->name('restore.toy');
        Route::post('/restore/category/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'restoreCategory'])->name('restore.category');
        Route::post('/restore/order/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'restoreOrder'])->name('restore.order');
        Route::post('/restore/user/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'restoreUser'])->name('restore.user');
        Route::post('/force-delete/toy/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'forceDeleteToy'])->name('force-delete.toy');
        Route::post('/force-delete/category/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'forceDeleteCategory'])->name('force-delete.category');
        Route::post('/force-delete/order/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'forceDeleteOrder'])->name('force-delete.order');
        Route::post('/force-delete/user/{id}', [\App\Http\Controllers\Superadmin\TrashController::class, 'forceDeleteUser'])->name('force-delete.user');
        Route::post('/empty', [\App\Http\Controllers\Superadmin\TrashController::class, 'emptyTrash'])->name('empty');
    });

    // Database Management
    Route::prefix('database')->name('database.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Superadmin\DatabaseController::class, 'index'])->name('index');
        Route::post('/export', [\App\Http\Controllers\Superadmin\DatabaseController::class, 'export'])->name('export');
        Route::get('/import', [\App\Http\Controllers\Superadmin\DatabaseController::class, 'importForm'])->name('import.form');
        Route::post('/import', [\App\Http\Controllers\Superadmin\DatabaseController::class, 'import'])->name('import');
        Route::post('/migrate-refresh', [\App\Http\Controllers\Superadmin\DatabaseController::class, 'migrateRefresh'])->name('migrate-refresh');
    });
    
    // Activity Logs
    Route::prefix('activity-logs')->name('activity-logs.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Superadmin\ActivityLogController::class, 'index'])->name('index');
        Route::get('/{log}', [\App\Http\Controllers\Superadmin\ActivityLogController::class, 'show'])->name('show');
        Route::delete('/{log}', [\App\Http\Controllers\Superadmin\ActivityLogController::class, 'destroy'])->name('destroy');
        Route::post('/clear', [\App\Http\Controllers\Superadmin\ActivityLogController::class, 'clear'])->name('clear');
    });
    
    // User Management
    // Route::resource('users', UserController::class);
    
    // Role Management
    // Route::resource('roles', RoleController::class);
    
    // Activity Logs
    // Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
