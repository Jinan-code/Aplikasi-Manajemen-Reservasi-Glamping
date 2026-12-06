# Aplikasi Manajemen Reservasi Glamping

Aplikasi web full-stack untuk manajemen reservasi glamping dengan sistem booking, manajemen peralatan camping, artikel tips & trik, dan dashboard admin/staff.

## 🎯 Fitur Utama

### User/Pengunjung
- ✅ Registrasi & Login dengan email + password
- ✅ Browse peralatan camping dan paket sewa
- ✅ Booking dengan validasi stok real-time
- ✅ Pilih tanggal mulai & selesai, jumlah unit
- ✅ Asuransi opsional (refund 100% jika batal >3 hari, 50% jika <3 hari)
- ✅ Cek booking dengan kode booking + email/telepon
- ✅ Tampilan kartu pengambilan alat dengan QR code dummy
- ✅ Request pembatalan booking
- ✅ Riwayat booking & status pembatalan
- ✅ Edit profil pribadi
- ✅ Baca artikel tips camping (minimal 3 artikel)

### Staff
- ✅ Dashboard dengan statistik:
  - Booking hari ini
  - Pembatalan menunggu persetujuan
  - Pendapatan dummy
  - Tabel transaksi
- ✅ Terima/tolak permintaan pembatalan
- ✅ CRUD Artikel
- ✅ CRUD Peralatan camping (nama, kategori, stok, tarif harian)

### Admin
- ✅ Semua fitur Staff
- ✅ Manajemen akun (admin, staff, user) - CRUD
- ✅ Staff activity logs
- ✅ Grafik penyewaan per periode
- ✅ Tingkat pemakaian stok
- ✅ Grafik pendapatan 6 bulan terakhir

## 🛠️ Teknologi

**Backend:**
- PHP 7.4+ (Native)
- MySQL (Database)
- JWT Authentication
- Password Hashing (bcrypt)

**Frontend:**
- HTML5
- CSS3 (Custom, Responsive)
- JavaScript (Vanilla)
- Fetch API

**Server:**
- XAMPP (Apache + MySQL)

## 📁 Struktur Folder

```
UAS/
├── backend/
│   ├── api/
│   │   ├── auth.php          # Registrasi, login, profil
│   │   ├── bookings.php      # Booking, pembatalan
│   │   ├── equipment.php     # CRUD peralatan
│   │   ├── articles.php      # CRUD artikel
│   │   ├── categories.php    # Kategori peralatan
│   │   ├── users.php         # Manajemen user (admin)
│   │   └── dashboard.php     # Statistik & logs
│   └── config/
│       ├── config.php        # Database & JWT config
│       └── database.sql      # SQL schema & data dummy
├── frontend/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       └── app.js
│   ├── admin/                # Dashboard admin
│   │   ├── dashboard.html
│   │   ├── users.html
│   │   ├── bookings.html
│   │   ├── equipment.html
│   │   ├── articles.html
│   │   └── logs.html
│   ├── staff/                # Dashboard staff
│   │   ├── dashboard.html
│   │   ├── bookings.html
│   │   ├── equipment.html
│   │   └── articles.html
│   ├── index.html            # Landing page
│   ├── equipment.html        # Katalog peralatan
│   ├── articles.html         # Daftar artikel
│   ├── article-detail.html   # Detail artikel
│   ├── check-booking.html    # Cek status booking
│   ├── login.html
│   ├── register.html
│   └── profile.html          # Profil user
└── README.md
```

## 🚀 Cara Install & Menjalankan

### 1. Persiapan
- Install XAMPP (https://www.apachefriends.org/)
- Pastikan Apache dan MySQL berjalan

### 2. Setup Database
1. Buka XAMPP Control Panel
2. Start Apache & MySQL
3. Buka phpMyAdmin: http://localhost/phpmyadmin
4. Import database:
   - Create database `glamping_db`
   - Import file: `backend/config/database.sql`
   
   **ATAU** jalankan via command line:
   ```bash
   cd C:\xampp\mysql\bin
   mysql.exe -u root -e "CREATE DATABASE glamping_db;"
   mysql.exe -u root glamping_db < C:\xampp\htdocs\pemweb\UAS\backend\config\database.sql
   ```

### 3. Konfigurasi
File `backend/config/config.php` sudah dikonfigurasi untuk XAMPP default:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'glamping_db');
```

### 4. Akses Aplikasi
Buka browser:
- **Frontend User**: http://localhost/pemweb/UAS/frontend/index.html
- **Admin Dashboard**: http://localhost/pemweb/UAS/frontend/admin/dashboard.html
- **Staff Dashboard**: http://localhost/pemweb/UAS/frontend/staff/dashboard.html

## 👤 Akun Demo

### Admin
- Email: `admin@demo.test`
- Password: `Admin#2026`

### Staff
- Email: `staff@demo.test`
- Password: `Staff#2026`

### User
- Email: `user@demo.test`
- Password: `User#2026`

## 📊 Flow Aplikasi

### 1. User Flow
```
Register/Login → Browse Peralatan → Pilih Peralatan → 
Input Tanggal & Jumlah → Validasi Stok → Pilih Asuransi (Opsional) → 
Input Data Kontak → Booking → Dapat Kode Booking → 
Cek Status via Kode Booking → Request Pembatalan (Jika Perlu)
```

### 2. Staff Flow
```
Login → Dashboard (Lihat Booking Hari Ini) → 
Kelola Permintaan Pembatalan (Approve/Reject) → 
CRUD Peralatan → CRUD Artikel
```

### 3. Admin Flow
```
Login → Dashboard (Statistik Lengkap + Grafik) → 
Manajemen User (CRUD) → Lihat Staff Logs → 
Semua Fitur Staff
```

## 🔐 Keamanan

- ✅ Password hashing menggunakan bcrypt
- ✅ JWT token untuk autentikasi
- ✅ Input validation di backend
- ✅ Role-based access control (user/staff/admin)
- ✅ Protected routes (hanya user yang login bisa akses)
- ✅ SQL injection prevention (PDO prepared statements)

## 📱 Responsive Design

Aplikasi fully responsive untuk:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## 🎨 Fitur Tambahan

### Sistem Asuransi
- User bisa pilih asuransi (5% dari total biaya)
- Pembatalan >3 hari sebelum: Refund 100%
- Pembatalan <3 hari sebelum: Refund 50%
- Tanpa asuransi: Tidak ada refund

### Validasi Stok Real-time
- Cek ketersediaan berdasarkan tanggal yang dipilih
- Hitung stok yang sudah dibooking
- Tampilkan sisa stok available

### Dashboard Analytics
- Grafik pendapatan 6 bulan terakhir
- Top 5 peralatan paling populer
- Booking hari ini
- Pending cancellations
- Total bookings & revenue bulan ini

## 🧪 Testing

### Test User Journey
1. Register akun baru
2. Login dengan akun tersebut
3. Browse peralatan
4. Booking peralatan (pilih tanggal, jumlah, asuransi)
5. Cek booking dengan kode booking
6. Request pembatalan
7. Lihat riwayat di profil

### Test Staff Journey
1. Login sebagai staff
2. Lihat dashboard
3. Process cancellation (approve/reject)
4. Tambah/edit peralatan
5. Tambah/edit artikel

### Test Admin Journey
1. Login sebagai admin
2. Lihat dashboard lengkap dengan grafik
3. Manajemen user (tambah staff/admin baru)
4. Lihat staff activity logs
5. Semua fitur staff

## 📝 Catatan Penting

1. **Password Demo**: Semua password demo menggunakan format `Role#2026` (contoh: Admin#2026)

2. **Artikel Default**: Database sudah terisi 3 artikel:
   - Tips Memilih Tenda untuk Pemula
   - Checklist Alat Camping Lengkap
   - Glamping Minimalis: Camping Nyaman dengan Budget Terbatas

3. **Peralatan Default**: Database sudah terisi 6 peralatan sample dengan kategori berbeda

4. **Payment**: Sistem pembayaran menggunakan dummy/sandbox (tidak real payment gateway)

5. **Refund**: Refund hanya catatan administrasi, tidak ada transfer dana real

## 🐛 Troubleshooting

### MySQL Connection Error
```
Solusi: Pastikan MySQL di XAMPP sudah running
```

### 404 Not Found untuk API
```
Solusi: Pastikan path `C:\xampp\htdocs\pemweb\UAS\` sudah benar
```

### Token Invalid
```
Solusi: Logout dan login ulang. Clear localStorage browser
```

### CORS Error
```
Solusi: Sudah di-handle di config.php dengan header CORS
```

## 📞 Kontak

Untuk pertanyaan teknis atau bug report, silakan buat issue atau hubungi developer.

## 📄 Lisensi

Project ini dibuat untuk keperluan UAS Pemrograman Web 2026.

---

**Dibuat dengan ❤️ menggunakan PHP Native + Vanilla JavaScript**

**Responsive ✓ | Secure ✓ | Clean Code ✓**
