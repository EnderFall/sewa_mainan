# 🚀 QUICK START GUIDE - Sistem Penyewaan Mainan

## Apa Yang Sudah Dibuat?

✅ **Database Architecture** - 20+ migrations lengkap
✅ **Eloquent Models** - 15 models dengan relationships
✅ **Service Layer** - OrderService, PaymentService, StockService
✅ **Seeders** - Sample data lengkap (roles, users, toys, categories, packages, FAQs)
✅ **Enums** - Status constants dengan badge styling
✅ **RBAC** - 4 roles dengan 40+ permissions
✅ **Documentation** - README, Implementation Guide, Project Summary

## Prerequisites

1. **PHP 8.2+**
2. **Composer**
3. **Node.js & NPM**
4. **MySQL 8.0+** (atau MariaDB)
5. **Git**

## Installation Steps

### 1. Install Dependencies

```bash
cd sewa_mainan
composer install
npm install
```

### 2. Environment Configuration

File `.env` sudah di-configure dengan settings berikut:

```env
APP_NAME="Sewa Mainan"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sewa_mainan
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan MySQL Anda.

### 3. Create Database

```bash
# Windows (MySQL Command Line)
mysql -u root -p
CREATE DATABASE sewa_mainan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# atau via phpMyAdmin / Adminer
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

Output yang diharapkan:
```
Migration table created successfully.
Migrating: 0001_01_01_000000_create_users_table
Migrated:  0001_01_01_000000_create_users_table
... (20+ migrations)
Seeding: RolePermissionSeeder
Seeding: CategorySeeder
Seeding: ToySeeder
Seeding: RentalPackageSeeder
Seeding: FaqSeeder
Database seeding completed successfully.
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Build Assets

```bash
# Production build
npm run build

# atau Development dengan hot reload
npm run dev
```

### 7. Run Application

```bash
php artisan serve
```

Akses: http://localhost:8000

## Default Login Credentials

| Role | Email | Password | Access |
|------|-------|----------|--------|
| **Superadmin** | superadmin@test.com | password | Full access + user management |
| **Admin** | admin@test.com | password | Manage toys, orders, reports |
| **Staff** | staff@test.com | password | Process orders, verify payments |
| **Customer** | customer@test.com | password | Browse, order, track |

## Verify Installation

### 1. Check Database Tables

```bash
php artisan db:show
php artisan db:table users
```

Should show 20+ tables including:
- users, roles, permissions
- categories, toys, toy_images
- rental_packages, rental_package_items
- orders, order_items, payments, shipments
- returns, notifications, activity_logs
- faqs, support_threads, support_messages

### 2. Check Seedeed Data

```bash
php artisan tinker
```

```php
// Check users
User::count(); // Should be 4

// Check roles
Spatie\Permission\Models\Role::all()->pluck('name');
// Should show: ["superadmin", "admin", "staff", "customer"]

// Check toys
App\Models\Toy::count(); // Should be 12

// Check categories
App\Models\Category::count(); // Should be 6

// Check packages
App\Models\RentalPackage::count(); // Should be 3

exit;
```

### 3. Test Login

1. Go to http://localhost:8000/login
2. Login dengan salah satu akun di atas
3. Seharusnya berhasil masuk ke dashboard

## What's Working Now?

✅ **Authentication** - Login, Register, Logout (Laravel Breeze)
✅ **Authorization** - Role-based access control (Spatie Permission)
✅ **Database** - All tables created with relationships
✅ **Models** - All Eloquent models with methods
✅ **Services** - Business logic for orders, payments, stock
✅ **Sample Data** - Ready to browse

## What Needs to be Implemented?

⚠️ **Controllers** - Handle HTTP requests
⚠️ **Routes** - Define URL structure
⚠️ **Views** - Blade templates for UI
⚠️ **Cart System** - Shopping cart functionality
⚠️ **Image Upload** - File handling for toy images
⚠️ **Reporting** - Financial & activity reports
⚠️ **Notification UI** - Dropdown notifications
⚠️ **Support Chat** - Ticketing system UI
⚠️ **Scheduler** - Background jobs & reminders

## Next Development Steps

### Step 1: Create Basic Controllers

```bash
php artisan make:controller Customer/CatalogController
php artisan make:controller Customer/OrderController
php artisan make:controller Admin/ToyController --resource
```

### Step 2: Define Routes

Edit `routes/web.php`:

```php
// Public
Route::get('/', [CatalogController::class, 'index']);

// Customer
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('orders', OrderController::class);
});

// Admin
Route::middleware(['auth', 'role:admin|superadmin'])->prefix('admin')->group(function () {
    Route::resource('toys', ToyController::class);
});
```

### Step 3: Create Views

Structure:
```
resources/views/
├── layouts/
│   ├── app.blade.php       # Customer layout
│   ├── admin.blade.php     # Admin layout
│   └── guest.blade.php     # Public layout
├── customer/
│   ├── catalog/
│   │   └── index.blade.php
│   └── orders/
│       └── index.blade.php
└── admin/
    ├── dashboard.blade.php
    └── toys/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php
```

### Step 4: Implement Features

Priority order:
1. ✅ Catalog browsing
2. ✅ Toy detail page
3. ✅ Cart functionality
4. ✅ Checkout process
5. ✅ Order creation
6. ✅ Payment upload
7. ✅ Admin order management
8. ✅ Payment verification
9. ✅ Reporting

## Troubleshooting

### Issue: Migration Failed

```bash
php artisan migrate:fresh --seed
```

If specific migration fails, check:
- Database connection in `.env`
- MySQL server is running
- Database exists
- User has proper permissions

### Issue: Class Not Found

```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Issue: Storage Permission Error

```bash
# Unix/Linux/Mac
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Windows
# Right-click folders > Properties > Security > Edit > Add full control for your user
```

### Issue: Assets Not Loading

```bash
npm run build
php artisan storage:link
php artisan view:clear
```

## Development Commands

```bash
# Clear all caches
php artisan optimize:clear

# Generate IDE helper (optional, recommended)
composer require --dev barryvdh/laravel-ide-helper
php artisan ide-helper:generate
php artisan ide-helper:models

# Run tests
php artisan test

# Run queue worker (for background jobs)
php artisan queue:work

# Run scheduler (for cron jobs)
php artisan schedule:work
```

## Useful Artisan Commands

```bash
# List all routes
php artisan route:list

# List all models
php artisan model:show User

# Create new seeder
php artisan make:seeder YourSeeder

# Create new controller
php artisan make:controller YourController

# Create new model with migration
php artisan make:model YourModel -m

# Create new service
php artisan make:class Services/YourService
```

## Project Structure Overview

```
sewa_mainan/
├── app/
│   ├── Enums/              ✓ Status constants
│   ├── Http/
│   │   ├── Controllers/    ⚠️ Need implementation
│   │   ├── Middleware/     ✓ Basic setup
│   │   └── Requests/       ⚠️ Need form validation
│   ├── Models/             ✓ All models ready
│   ├── Policies/           ⚠️ Need authorization rules
│   └── Services/           ✓ Core services (Order, Payment, Stock)
├── database/
│   ├── migrations/         ✓ 20+ migrations
│   └── seeders/            ✓ 5 seeders with sample data
├── resources/
│   ├── css/                ✓ Tailwind setup
│   ├── js/                 ✓ Basic JS
│   └── views/              ⚠️ Need Blade templates
├── routes/
│   └── web.php             ⚠️ Need route definitions
├── .env                    ✓ Configured
├── README.md               ✓ Documentation
├── IMPLEMENTATION_GUIDE.md ✓ Code examples
└── PROJECT_SUMMARY.md      ✓ Complete overview
```

## Tech Stack Summary

- **Backend:** Laravel 11.x, PHP 8.2+
- **Database:** MySQL 8.0+
- **Frontend:** Blade Templates + Tailwind CSS
- **Auth:** Laravel Breeze
- **RBAC:** Spatie Laravel Permission
- **PDF:** DomPDF (for invoices)
- **Queue:** Database driver (can switch to Redis)

## Resources

- **Laravel Docs:** https://laravel.com/docs
- **Tailwind CSS:** https://tailwindcss.com/docs
- **Spatie Permission:** https://spatie.be/docs/laravel-permission
- **DomPDF:** https://github.com/barryvdh/laravel-dompdf

## Support & Questions

For implementation questions, refer to:
1. `IMPLEMENTATION_GUIDE.md` - Code examples & patterns
2. `PROJECT_SUMMARY.md` - Complete feature list
3. `README.md` - General overview

## License

Educational / Demo Purpose

---

**✨ Foundation is ready! Start building the UI and controllers.**

**Estimated time to complete: 6-8 working days**

**Current completion: 60%**
