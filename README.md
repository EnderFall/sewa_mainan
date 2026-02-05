# Sistem Informasi Penyewaan Mainan

Aplikasi web lengkap untuk sistem penyewaan mainan dengan multi-role (Superadmin, Admin, Staff, Customer).

## 🎯 Fitur Utama

### Customer
✅ Browse katalog mainan dengan filter
✅ Keranjang & checkout
✅ Upload bukti pembayaran
✅ Tracking order & pengiriman
✅ Download invoice PDF
✅ Customer support chat
✅ Notifikasi real-time

### Staff
✅ Update status order
✅ Verifikasi pembayaran
✅ Input kondisi barang saat dikembalikan
✅ Hitung denda keterlambatan & kerusakan

### Admin
✅ CRUD mainan, kategori, paket sewa
✅ Manajemen transaksi
✅ Laporan keuangan & aktivitas
✅ FAQ management
✅ Support inbox

### Superadmin
✅ Full access
✅ User & role management
✅ Activity logs
✅ System settings

## 🛠️ Tech Stack

- **Laravel 11** + PHP 8.2+
- **MySQL** database
- **Blade + Tailwind CSS** (minimalis, clean)
- **Laravel Breeze** authentication
- **Spatie Permission** RBAC
- **DomPDF** invoice generation
- **Queue & Scheduler** untuk notifikasi

## 📦 Instalasi

### 1. Clone & Dependencies
```bash
cd sewa_mainan
composer install
npm install
```

### 2. Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_DATABASE=sewa_mainan
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Database & Seeder
```bash
php artisan migrate:fresh --seed
```

### 4. Storage & Assets
```bash
php artisan storage:link
npm run build
```

### 5. Run
```bash
php artisan serve
# Buka http://localhost:8000
```

## 👤 Akun Default

| Role | Email | Password |
|------|-------|----------|
| **Superadmin** | superadmin@test.com | password |
| **Admin** | admin@test.com | password |
| **Staff** | staff@test.com | password |
| **Customer** | customer@test.com | password |

## 📊 Database Schema

### Users & Auth
- `users` (extended dengan phone, address, is_active)
- `roles`, `permissions` (Spatie)

### Catalog
- `categories` (nama, slug, icon, description)
- `toys` (code, nama, kategori, usia, harga, stok, foto)
- `toy_images` (multiple images per toy)
- `rental_packages` (paket bundling: harian/mingguan/bulanan)
- `rental_package_items` (mainan dalam paket)

### Transactions
- `shipping_addresses` (alamat pengiriman customer)
- `orders` (order_number, user, status, total, tanggal sewa)
- `order_items` (toy/package, qty, price, duration)
- `payments` (method, amount, status, proof, verifikasi)
- `shipments` (tracking, status, jadwal, logs)
- `returns` (pengembalian, kondisi, denda, late_fee)

### Support & Logs
- `notifications` (user notifications)
- `activity_logs` (semua aktivitas penting)
- `faqs` (pertanyaan umum)
- `support_threads` (ticket support)
- `support_messages` (pesan dalam ticket)

## 🔐 Permissions

**Superadmin:** all access  
**Admin:** manage toys, orders, payments, reports, faq  
**Staff:** view orders, update status, process returns  
**Customer:** browse, order, payment, support  

## 📱 Routes Utama

- `/` - Landing & katalog
- `/login`, `/register` - Auth
- `/dashboard` - Customer dashboard
- `/admin` - Admin panel
- `/cart` - Keranjang
- `/orders` - Daftar order
- `/orders/{id}` - Detail order
- `/orders/{id}/invoice` - Invoice
- `/support` - Customer support

## 🎨 Design System

- **Layout:** Clean, minimalis, putih/abu
- **Accent:** Biru (#3B82F6)
- **Typography:** System fonts
- **Components:** Tailwind CSS
- **Responsive:** Mobile-first

## 🔄 Business Logic

### Stock Management
- Stok berkurang saat order **PAID**
- Stok kembali saat **COMPLETED**
- DB transaction untuk prevent race condition

### Order Flow
```
PENDING → PAID → PROCESSING → SHIPPED → ACTIVE → COMPLETED
     ↓
 CANCELLED
```

### Late Fee Calculation
```
Days Late × Rp 10,000/hari
```

## ⚙️ Queue & Scheduler

Run queue worker:
```bash
php artisan queue:work
```

Run scheduler (for reminders):
```bash
php artisan schedule:work
```

Scheduled tasks:
- Reminder pengembalian (H-1 & H)
- Alert stok menipis (stok ≤ 2)

## 📂 Struktur Code

```
app/
├── Enums/          # OrderStatus, PaymentStatus, ShipmentStatus
├── Models/         # Eloquent models dengan relasi lengkap
├── Services/       # Business logic (OrderService, StockService, dll)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/   # Admin CRUD controllers
│   │   └── Customer/ # Customer controllers
│   ├── Requests/    # Form Request validation
│   └── Middleware/  # Role middleware
├── Policies/       # Authorization policies
└── Observers/      # Activity log observer

resources/views/
├── layouts/        # app, admin, guest
├── components/     # Reusable Blade components
├── admin/          # Admin panel views
├── customer/       # Customer views
└── livewire/       # (optional) untuk interaktivitas
```

## 🧪 Testing

```bash
php artisan test
```

## 🐛 Troubleshooting

**Cache issues:**
```bash
php artisan optimize:clear
```

**Permission error (Unix):**
```bash
chmod -R 775 storage bootstrap/cache
```

**Assets not loading:**
```bash
npm run build
php artisan storage:link
```

## 📝 Development Notes

- Controller tipis, logic di Service layer
- Validation dengan Form Request
- Authorization dengan Policy/Gate
- Activity logging via Observer/Middleware
- Consistent naming convention
- Code comments untuk complex logic

## 🚀 Production Checklist

- [ ] Enable email verification
- [ ] Real payment gateway (Midtrans/Xendit)
- [ ] Real-time notifications (Pusher/WebSocket)
- [ ] Enhanced security (rate limiting, CSRF)
- [ ] Monitoring (Sentry, Telescope)
- [ ] Database backup strategy
- [ ] SSL certificate
- [ ] Performance optimization

## 📚 Resources

- [Laravel Docs](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [Spatie Permission](https://spatie.be/docs/laravel-permission)
- [DomPDF](https://github.com/barryvdh/laravel-dompdf)

---

**Built with Laravel & Tailwind CSS**  
*Full-Stack Implementation by Senior Engineer*
