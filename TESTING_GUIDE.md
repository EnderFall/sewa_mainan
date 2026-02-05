# 🧪 Testing Guide - Sistem Penyewaan Mainan

## ✅ Pre-Testing Checklist

Sebelum testing, pastikan sudah:
- [ ] Database `sewa_mainan` sudah dibuat
- [ ] `php artisan migrate` berhasil dijalankan
- [ ] `php artisan db:seed` berhasil dijalankan
- [ ] `php artisan storage:link` sudah dijalankan
- [ ] Server Laravel running (`php artisan serve`)

---

## 🧑‍💼 Test Customer Flow

### 1. Register & Login
```
1. Buka http://localhost:8000
2. Klik "Register" → Buat akun baru
3. Atau login dengan: customer@test.com / password
```

### 2. Browse Catalog
```
1. Di homepage, lihat daftar mainan
2. Test filter: pilih kategori "Edukasi"
3. Test search: ketik "Puzzle"
4. Test filter usia: pilih "3-5 tahun"
5. Klik mainan untuk lihat detail
```

### 3. Add to Cart
```
1. Di detail mainan:
   - Pilih jumlah: 2
   - Pilih durasi: Harian, 3 hari
   - Tanggal mulai: besok
   - Klik "Tambah ke Keranjang"
2. Lihat badge keranjang di navbar (harus bertambah)
3. Klik menu "Keranjang"
```

### 4. Cart Management
```
1. Di halaman keranjang:
   - Update quantity item
   - Hapus 1 item
   - Lihat total harga
2. Klik "Lanjut ke Checkout"
```

### 5. Checkout & Create Order
```
1. Pilih alamat pengiriman (atau tambah baru)
2. Isi catatan (optional)
3. Review ringkasan pesanan
4. Klik "Buat Pesanan"
5. Redirect ke detail pesanan
```

### 6. Upload Payment
```
1. Di detail pesanan, upload bukti transfer:
   - Pilih file gambar
   - Tambah catatan
   - Klik "Upload Bukti"
2. Status pembayaran berubah jadi "Pending"
```

### 7. View Orders
```
1. Klik menu "Pesanan Saya"
2. Lihat list pesanan
3. Klik detail pesanan
4. Test "Batalkan Pesanan" (jika masih pending)
```

**Expected Results:**
- ✅ Semua form validation bekerja
- ✅ Cart bisa add/update/remove
- ✅ Order berhasil dibuat
- ✅ Upload payment berfungsi
- ✅ Order list tampil dengan status badge

---

## 👨‍💼 Test Admin Flow

### 1. Admin Login
```
1. Logout dari customer account
2. Login dengan: admin@test.com / password
3. Redirect ke admin dashboard
```

### 2. View Dashboard
```
1. Lihat stats cards (Total Mainan, Orders, etc)
2. Lihat tabel "Pesanan Terbaru"
3. Klik "Detail" pada salah satu order
```

### 3. Manage Toys
```
1. Klik "Dashboard Admin" → "Kelola Mainan"
2. Lihat list mainan dengan filter
3. Test search mainan
4. Test filter kategori
5. Klik "Edit" pada mainan
6. Update harga/stok
7. Save changes
```

### 4. Manage Categories
```
1. Klik menu "Kelola Kategori"
2. Lihat list kategori dengan jumlah mainan
3. Klik "Edit" kategori
4. Update nama/deskripsi
5. Save
6. Test delete kategori (yang belum punya mainan)
```

### 5. Manage Orders
```
1. Klik "Kelola Pesanan"
2. Test filter by status
3. Test search by order number
4. Klik "Detail" order
```

### 6. Verify Payment
```
1. Di detail order dengan payment pending:
2. Lihat bukti transfer yang diupload customer
3. Klik "✓ Verifikasi Pembayaran"
4. Status payment berubah jadi "Paid"
5. Status order berubah jadi "Processing"
```

### 7. Update Order Status
```
1. Di detail order:
2. Pilih status baru dari dropdown
3. Tambah catatan
4. Klik "Update Status"
5. Status badge berubah
```

### 8. Reject Payment
```
1. Di order lain dengan payment pending:
2. Klik "✗ Tolak Pembayaran"
3. Isi alasan penolakan
4. Submit
5. Status berubah jadi "Rejected"
```

**Expected Results:**
- ✅ Dashboard stats tampil benar
- ✅ CRUD mainan/kategori bekerja
- ✅ Filter & search berfungsi
- ✅ Payment verification berhasil
- ✅ Status update bekerja
- ✅ Reject payment dengan reason

---

## 🔍 Test Authorization

### Test Customer Access
```
1. Login sebagai customer
2. Coba akses: http://localhost:8000/admin
   Expected: Redirect atau 403 Forbidden
3. Coba akses: http://localhost:8000/admin/toys
   Expected: 403 Forbidden
```

### Test Admin Access
```
1. Login sebagai admin
2. Coba akses order customer lain:
   Expected: Bisa akses (admin can view all)
3. Coba delete user:
   Expected: 403 Forbidden (only superadmin)
```

### Test Superadmin Access
```
1. Login sebagai: superadmin@test.com / password
2. Akses semua menu
   Expected: Full access
```

---

## 🐛 Common Issues & Solutions

### Issue: "Connection refused" saat migrate
**Solution:**
```bash
# Start MySQL service
# Windows: services.msc → cari MySQL → Start
# Linux: sudo systemctl start mysql
```

### Issue: Storage images tidak muncul
**Solution:**
```bash
php artisan storage:link
# Check folder public/storage ada
```

### Issue: Validation error saat create order
**Solution:**
- Pastikan ada shipping address di customer
- Atau buat dummy address di seeder

### Issue: Cart kosong setelah refresh
**Solution:**
- Cart menggunakan session, normal behavior
- Test dengan add to cart lagi

### Issue: Payment verification tidak berhasil
**Solution:**
- Pastikan file upload tersimpan di storage/app/public
- Check permissions folder storage

---

## 📊 Test Checklist Summary

### Customer Features
- [ ] Register/Login
- [ ] Browse catalog dengan filter
- [ ] View toy detail
- [ ] Add to cart dengan duration
- [ ] Update cart quantity
- [ ] Remove from cart
- [ ] Checkout dengan address
- [ ] Create order
- [ ] Upload payment proof
- [ ] View order history
- [ ] Cancel order (pending status)

### Admin Features
- [ ] Login admin
- [ ] View dashboard stats
- [ ] List toys dengan filter
- [ ] Edit toy
- [ ] List categories
- [ ] Edit category
- [ ] List orders dengan filter
- [ ] View order detail
- [ ] Verify payment
- [ ] Reject payment
- [ ] Update order status

### Authorization
- [ ] Customer tidak bisa akses admin
- [ ] Admin bisa manage orders
- [ ] Policies bekerja (own orders only for customer)

### Performance
- [ ] Pages load < 2 seconds
- [ ] Images load properly
- [ ] No SQL errors di log
- [ ] Session persists

---

## 🎯 Success Criteria

Sistem dianggap berhasil jika:
1. ✅ Customer bisa browse → cart → checkout → order
2. ✅ Admin bisa verify payment & update status
3. ✅ Authorization policies bekerja
4. ✅ No critical errors di log
5. ✅ UI responsive & clean

---

## 📝 Test Report Template

```
Date: [Date]
Tester: [Name]

Customer Flow: ✅ / ❌
- Browse: ✅
- Cart: ✅
- Checkout: ❌ (Error: ...)
- Payment: ✅

Admin Flow: ✅ / ❌
- Dashboard: ✅
- Toys CRUD: ✅
- Orders: ✅
- Verify Payment: ✅

Issues Found:
1. [Issue description]
2. [Issue description]

Notes:
[Additional notes]
```

---

**Happy Testing! 🚀**
