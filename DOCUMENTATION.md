# Dokumentasi Project — Aplikasi Manajemen Reservasi Glamping

## 1. Informasi Project

- **Nama Aplikasi**: Glamping Paradise (Aplikasi Manajemen Reservasi Glamping)
- **Jenis**: Full-stack Web Application (PHP Native + Vanilla JS + SQLite/MySQL)
- **Tujuan**: Sistem reservasi peralatan camping/glamping dengan manajemen stok real-time, pembayaran, pembatalan, dan dashboard staff/admin.
- **URL Web (Local/XAMPP)**: http://localhost/pemweb/UAS/frontend/index.html
- **Branch dinilai**: `main`
- **Commit awal**: `feat: initial glamping reservation system`

## 2. Tech Stack

- Backend: PHP 7.4+ (Native), PDO, JWT Auth, bcrypt
- Database: SQLite (default) / MySQL (opsional via database.sql)
- Frontend: HTML5, CSS3 (custom), Vanilla JavaScript, Fetch API
- Server: XAMPP (Apache + PHP)

## 3. Akun Demo

| Role  | Email             | Password   |
|-------|-------------------|------------|
| Admin | admin@demo.test   | Admin#2026 |
| Staff | staff@demo.test   | Staff#2026 |
| User  | user@demo.test    | User#2026  |

## 4. Jobdesk Anggota

Project dikerjakan oleh **1 (satu) anggota** (single developer) yang menangani seluruh aspek:

| No | Tugas | Detail |
|----|-------|--------|
| 1 | Perencanaan & Analisis | Analisis kebutuhan, desain flow user/staff/admin, perancangan ERD & skema DB |
| 2 | Backend Development | API PHP (auth, equipment, bookings, categories, articles, users, dashboard), JWT, validasi, business logic (stok, harga, refund, pembayaran) |
| 3 | Frontend Development | Landing page, katalog peralatan, booking modal, cek booking, profil, dashboard admin/staff, manajemen CRUD |
| 4 | Database | Skema MySQL/SQLite, seed data, migrasi (equipment, articles, booking features) |
| 5 | Integrasi & Testing | Integrasi FE-BE, uji flow booking/cancellation/payment/reschedule, uji role & auth |
| 6 | Dokumentasi | README, DEPLOYMENT, TESTING_EFFECTS, dokumentasi ini |
| 7 | Deployment | Setup XAMPP, konfigurasi DB, commit Git |

## 5. Fitur Utama

### User
- Registrasi & login (JWT)
- Browse katalog peralatan camping/glamping
- Booking dengan validasi stok real-time berdasarkan tanggal
- Pilih asuransi (refund 100% >3 hari, 50% <3 hari)
- Cek status booking via kode + email/telepon
- Cetak tiket (QR code)
- Upload bukti pembayaran
- Jadwal ulang (reschedule) booking
- Request pembatalan
- Riwayat booking & notifikasi
- Edit profil

### Staff
- Dashboard statistik
- Konfirmasi booking
- Proses pembatalan (approve/reject)
- Catat kondisi alat (checkout/return, kerusakan, biaya penggantian)
- Tandai pembayaran lunas
- CRUD peralatan & artikel

### Admin
- Semua fitur staff
- Manajemen user (CRUD)
- Staff activity logs
- Grafik penyewaan & pendapatan

## 6. Struktur Folder

```
UAS/
├── backend/
│   ├── api/        # auth, equipment, bookings, categories, articles, users, dashboard
│   └── config/     # config, migrate_*, setup_sqlite, database.sql
├── frontend/
│   ├── admin/      # dashboard, users, bookings, equipment, articles, logs
│   ├── staff/      # dashboard, bookings, equipment, articles
│   ├── assets/     # css, js, images
│   └── *.html      # index, equipment, articles, check-booking, profile, login, register
├── README.md
├── DEPLOYMENT.md
├── TESTING_EFFECTS.md
└── DOCUMENTATION.md
```

## 7. Database

- Tabel: users, categories, equipment, bookings, cancellations, articles, staff_logs, notifications
- Kolom tambahan booking: payment_proof, checkout_condition, return_condition, damage_notes, replacement_fee
- Seed: 3 user demo, 5 kategori, 11 peralatan, 3 artikel

## 8. Cara Install & Menjalankan

1. Install XAMPP, start Apache & MySQL.
2. Copy folder ke `C:\xampp\htdocs\pemweb\UAS`.
3. Buat DB `glamping_db`, import `backend/config/database.sql` (atau jalankan `backend/config/setup_sqlite.php` untuk SQLite).
4. Akses: http://localhost/pemweb/UAS/frontend/index.html

## 9. Endpoint API (ringkas)

- `auth.php` — register, login, profile
- `equipment.php` — CRUD + check_availability
- `bookings.php` — create, check, my-bookings, all, today, cancel, confirm, condition, reschedule, payment-proof, mark-paid, notifications, ticket, pending-cancellations, process-cancellation
- `categories.php`, `articles.php`, `users.php`, `dashboard.php`

## 10. Deliverables Checklist

- [x] URL Web (local XAMPP): http://localhost/pemweb/UAS/frontend/index.html
- [x] Repository Git: branch `main`, commit history tersedia
- [x] Dokumentasi lengkap (Markdown): file ini + README.md + DEPLOYMENT.md + TESTING_EFFECTS.md
- [x] Akun demo: admin@demo.test/Admin#2026, staff@demo.test/Staff#2026, user@demo.test/User#2026
- [x] Jobdesk anggota: single developer (lihat bagian 4)
- [x] Semua fitur booking: cetak tiket, upload bukti bayar, status pembayaran, reschedule, notifikasi, tandai lunas
