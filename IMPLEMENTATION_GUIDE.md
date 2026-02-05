# Implementation Guide - Sistem Penyewaan Mainan

## Current Status

✅ **COMPLETED:**
- Database migrations (20+ tables)
- All models with relationships
- Enums (OrderStatus, PaymentStatus, ShipmentStatus)
- Seeders (roles, users, categories, toys, packages, FAQs)
- Laravel Breeze authentication
- Spatie Permission RBAC

## Quick Start

### 1. Setup Database

```bash
# Edit .env
DB_DATABASE=sewa_mainan
DB_USERNAME=root
DB_PASSWORD=

# Run migrations & seeders
php artisan migrate:fresh --seed
```

### 2. Test Login

```
Superadmin: superadmin@test.com / password
Admin: admin@test.com / password
Staff: staff@test.com / password
Customer: customer@test.com / password
```

## Remaining Implementation

### Phase 1: Core Services (Business Logic)

Create `app/Services/` directory with:

#### OrderService.php
```php
<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Toy;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder($user, $cartData, $shippingAddressId)
    {
        return DB::transaction(function () use ($user, $cartData, $shippingAddressId) {
            $order = Order::create([
                'order_number' => 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid()),
                'user_id' => $user->id,
                'shipping_address_id' => $shippingAddressId,
                'status' => OrderStatus::PENDING,
                'subtotal' => $cartData['subtotal'],
                'discount' => $cartData['discount'] ?? 0,
                'total' => $cartData['total'],
                'rental_start_date' => $cartData['start_date'],
                'rental_end_date' => $cartData['end_date'],
            ]);

            foreach ($cartData['items'] as $item) {
                $order->items()->create($item);
            }

            return $order;
        });
    }

    public function updateStatus(Order $order, $status)
    {
        $oldStatus = $order->status;
        $order->update(['status' => $status]);

        if ($status == OrderStatus::PAID && $oldStatus != OrderStatus::PAID) {
            $this->decreaseStock($order);
        }

        if ($status == OrderStatus::COMPLETED) {
            $this->increaseStock($order);
        }

        return $order;
    }

    private function decreaseStock(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->toy_id) {
                $toy = Toy::find($item->toy_id);
                $toy->decrement('stock_available', $item->quantity);
            }
        }
    }

    private function increaseStock(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->toy_id) {
                $toy = Toy::find($item->toy_id);
                $toy->increment('stock_available', $item->quantity);
            }
        }
    }
}
```

#### StockService.php
```php
<?php
namespace App\Services;

use App\Models\Toy;
use App\Models\Notification;

class StockService
{
    public function checkLowStock($threshold = 2)
    {
        $lowStockToys = Toy::where('stock_available', '<=', $threshold)
            ->where('is_active', true)
            ->get();

        foreach ($lowStockToys as $toy) {
            $this->notifyAdmins($toy);
        }

        return $lowStockToys;
    }

    private function notifyAdmins($toy)
    {
        $admins = \App\Models\User::role(['superadmin', 'admin'])->get();
        
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'stock_alert',
                'title' => 'Stok Mainan Menipis',
                'message' => "Stok {$toy->name} tinggal {$toy->stock_available} unit",
                'data' => ['toy_id' => $toy->id],
            ]);
        }
    }
}
```

#### PaymentService.php
```php
<?php
namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;

class PaymentService
{
    public function verifyPayment(Payment $payment, $verifiedBy)
    {
        $payment->update([
            'status' => PaymentStatus::VERIFIED,
            'verified_at' => now(),
            'verified_by' => $verifiedBy,
        ]);

        $order = $payment->order;
        $order->update([
            'status' => OrderStatus::PAID,
            'paid_at' => now(),
        ]);

        app(OrderService::class)->decreaseStock($order);

        return $payment;
    }

    public function rejectPayment(Payment $payment, $reason)
    {
        $payment->update([
            'status' => PaymentStatus::REJECTED,
            'notes' => $reason,
        ]);

        return $payment;
    }
}
```

### Phase 2: Controllers

#### Customer Controllers

**CatalogController.php**
```php
<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Toy;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Toy::with('category')->active()->available();

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->age) {
            $query->where('age_min', '<=', $request->age)
                  ->where('age_max', '>=', $request->age);
        }

        $toys = $query->paginate(12);
        $categories = Category::active()->get();

        return view('customer.catalog.index', compact('toys', 'categories'));
    }

    public function show(Toy $toy)
    {
        $toy->load('category', 'images');
        return view('customer.catalog.show', compact('toy'));
    }
}
```

**OrderController.php**
```php
<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService)
    {
    }

    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('items', 'payment')
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('items.toy', 'payment', 'shipment', 'return');
        return view('customer.orders.show', compact('order'));
    }

    public function invoice(Order $order)
    {
        $this->authorize('view', $order);
        $pdf = \PDF::loadView('customer.orders.invoice', compact('order'));
        return $pdf->download("invoice-{$order->order_number}.pdf");
    }
}
```

#### Admin Controllers

**ToyController.php**
```php
<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Toy;
use App\Models\Category;
use Illuminate\Http\Request;

class ToyController extends Controller
{
    public function index()
    {
        $toys = Toy::with('category')->latest()->paginate(15);
        return view('admin.toys.index', compact('toys'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.toys.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:toys',
            'name' => 'required',
            'category_id' => 'required|exists:categories,id',
            'age_min' => 'required|integer|min:0',
            'age_max' => 'required|integer|min:0',
            'base_rental_price' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('toys', 'public');
        }

        $validated['stock_available'] = $validated['stock_total'];

        Toy::create($validated);

        return redirect()->route('admin.toys.index')
            ->with('success', 'Mainan berhasil ditambahkan');
    }

    // edit, update, destroy methods...
}
```

### Phase 3: Routes

**web.php**
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CatalogController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Admin\ToyController;

// Public routes
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/toys/{toy}', [CatalogController::class, 'show'])->name('toys.show');

// Auth routes (Breeze)
require __DIR__.'/auth.php';

// Customer routes
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('orders', OrderController::class)->only(['index', 'show']);
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])
        ->name('orders.invoice');
    
    // Cart, Checkout, Payment routes...
});

// Admin routes
Route::middleware(['auth', 'role:superadmin|admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('toys', ToyController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('packages', PackageController::class);
    
    // Order management, Payment verification, etc...
});

// Staff routes
Route::middleware(['auth', 'role:staff|admin|superadmin'])->prefix('staff')->name('staff.')->group(function () {
    // Order processing, Shipments, Returns...
});
```

### Phase 4: Blade Views Structure

```
resources/views/
├── layouts/
│   ├── app.blade.php          # Customer layout
│   ├── admin.blade.php        # Admin layout
│   └── guest.blade.php        # Guest layout
├── components/
│   ├── input.blade.php
│   ├── button.blade.php
│   ├── card.blade.php
│   └── status-badge.blade.php
├── customer/
│   ├── catalog/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── orders/
│   │   ├── index.blade.php
│   │   ├── show.blade.php
│   │   └── invoice.blade.php
│   ├── cart/
│   │   └── index.blade.php
│   └── checkout/
│       └── index.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── toys/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── categories/
    ├── packages/
    ├── orders/
    ├── payments/
    └── reports/
```

### Phase 5: Policies

**OrderPolicy.php**
```php
<?php
namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order)
    {
        return $user->id === $order->user_id 
            || $user->hasRole(['superadmin', 'admin', 'staff']);
    }

    public function cancel(User $user, Order $order)
    {
        return $user->id === $order->user_id 
            && $order->status === 'pending';
    }
}
```

Register in `AuthServiceProvider`:
```php
protected $policies = [
    Order::class => OrderPolicy::class,
    // ... other policies
];
```

### Phase 6: Commands (Scheduler)

**NotifyReturnReminderCommand.php**
```php
<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Notification;
use App\Enums\OrderStatus;

class NotifyReturnReminder extends Command
{
    protected $signature = 'notify:return-reminder';

    public function handle()
    {
        $tomorrow = now()->addDay()->toDateString();
        
        $orders = Order::where('status', OrderStatus::ACTIVE)
            ->where('rental_end_date', $tomorrow)
            ->with('user')
            ->get();

        foreach ($orders as $order) {
            Notification::create([
                'user_id' => $order->user_id,
                'type' => 'return_reminder',
                'title' => 'Reminder Pengembalian',
                'message' => "Pesanan {$order->order_number} jatuh tempo besok. Silakan kembalikan mainan.",
            ]);
        }

        $this->info("Sent {$orders->count()} return reminders");
    }
}
```

Register in `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('notify:return-reminder')->daily();
    $schedule->command('notify:stock-alert')->hourly();
}
```

## Testing Workflow

1. **As Customer:**
   - Browse catalog
   - Add to cart
   - Checkout
   - Upload payment proof
   - Track order
   - Download invoice

2. **As Staff:**
   - View orders
   - Verify payments
   - Update shipment status
   - Process returns

3. **As Admin:**
   - Manage toys & categories
   - View all orders
   - Generate reports
   - Manage FAQ

4. **As Superadmin:**
   - All admin access
   - User management
   - View activity logs

## Next Steps

1. Implement remaining controllers
2. Create all blade views with Tailwind CSS
3. Add form request validation classes
4. Implement cart functionality (session-based or database)
5. Add image upload handling
6. Complete payment upload & verification flow
7. Build reporting functionality
8. Add export to CSV/PDF
9. Implement support chat system
10. Add notification UI dropdown
11. Create activity log middleware
12. Write tests

## Pro Tips

- Use `php artisan make:controller --resource` for CRUD
- Use `php artisan make:request` for validation
- Use `php artisan make:policy` for authorization
- Keep controllers thin, logic in services
- Use DB transactions for critical operations
- Add indexes on foreign keys and frequently queried columns
- Cache category list and FAQs
- Use eager loading to prevent N+1 queries
- Log important actions
- Send email notifications (use queues)

## Deployment Checklist

- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure queue driver (database/redis)
- [ ] Setup cron for scheduler
- [ ] Configure mail driver
- [ ] Optimize autoloader: `composer install --optimize-autoloader --no-dev`
- [ ] Cache config: `php artisan config:cache`
- [ ] Cache routes: `php artisan route:cache`
- [ ] Cache views: `php artisan view:cache`
- [ ] Setup backup strategy
- [ ] Configure monitoring (Sentry, etc)

---

**Foundation is ready! Start building the remaining features step by step.**
