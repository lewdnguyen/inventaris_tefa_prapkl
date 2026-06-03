# Inventaris TeFa - Sistem Manajemen Peminjaman Barang

Aplikasi web berbasis Laravel 12 untuk mengelola peminjaman barang di sekolah/institusi. Dirancang dengan antarmuka yang elegan menggunakan Tailwind CSS dan fitur-fitur lengkap untuk manajemen stok barang dan peminjaman.

## 🎯 Fitur Utama

### 1. **Autentikasi & Otorisasi**
- Login dengan email dan password
- Sistem role-based access control (Admin & Petugas)
- Session management yang aman
- Middleware untuk proteksi route

### 2. **Dashboard**
- Statistik real-time: total barang, peminjam, peminjaman aktif
- Notifikasi stok barang menipis
- Peminjaman menunggu persetujuan
- Grafik dan informasi visual
- 5 peminjaman terbaru

### 3. **Manajemen Barang**
- CRUD lengkap (Create, Read, Update, Delete)
- Upload foto barang
- Filter berdasarkan kategori
- Search barang
- Tampilan status stok dengan badge warna
- Notifikasi stok menipis (≤5 unit)

### 4. **Manajemen Peminjaman**
- Pengajuan peminjaman dengan status "Menunggu"
- Persetujuan peminjaman oleh admin
- Logika stok otomatis:
  - Status Menunggu → Dipinjam: **Kurangi stok**
  - Status Dipinjam/Terlambat → Dikembalikan: **Tambah stok**
  - Status Dipinjam → Terlambat: stok tidak berubah
- Filter peminjaman berdasarkan status
- Search peminjaman
- Auto-detect terlambat (jika tanggal kembali < hari ini)

### 5. **Data Peminjam** (Admin Only)
- Daftar semua peminjam
- Statistik per peminjam (total pinjam, sedang dipinjam, terlambat)
- Riwayat peminjaman detail

### 6. **Sidebar & Navigation**
- Menu dinamis berdasarkan role user
- Badge notifikasi stok menipis di sidebar
- Responsive design (mobile-friendly)
- Quick profile dan logout

### 7. **User Experience**
- Flash messages untuk feedback
- Validasi form yang jelas
- Modal konfirmasi untuk aksi berbahaya
- Empty state yang informatif
- Pagination di semua tabel
- Loading state pada form submission

## 📋 Persyaratan Sistem

- PHP 8.2+
- Laravel 12
- MySQL 5.7+
- Node.js & npm (untuk Vite)
- Composer

## 🚀 Instalasi & Setup

### 1. **Clone Repository**
```bash
cd c:\laravel\tefa_pplg
```

### 2. **Install Dependencies**
```bash
composer install
npm install
```

### 3. **Environment Configuration**
File `.env` sudah dikonfigurasi dengan:
```
APP_NAME="Inventaris TeFa"
DB_DATABASE=inventaris_tefa
DB_USERNAME=root
DB_PASSWORD=
```

### 4. **Generate App Key**
```bash
php artisan key:generate
```

### 5. **Setup Database**

#### Pastikan MySQL sudah berjalan, lalu:

```bash
# Jalankan migrasi
php artisan migrate --fresh

# Jalankan seeder untuk data dummy
php artisan db:seed
```

### 6. **Setup Storage Link**
```bash
php artisan storage:link
```

Ini membuat symlink untuk folder `storage/app/public` ke `public/storage`, sehingga foto barang bisa diakses.

### 7. **Jalankan Development Server**

```bash
# Terminal 1: Jalankan Laravel server
php artisan serve

# Terminal 2: Jalankan Vite dev server (untuk Tailwind & JS)
npm run dev
```

Aplikasi akan berjalan di: **http://localhost:8000**

## 👤 Akun Login Demo

Setelah menjalankan seeder, gunakan akun berikut:

### Admin
- **Email**: `admin@inventaris.com`
- **Password**: `password`
- **Role**: Admin (akses penuh ke semua fitur)

### Petugas
- **Email**: `petugas@inventaris.com`
- **Password**: `password`
- **Role**: Petugas (akses terbatas, tidak bisa manage data peminjam)

## 📁 Struktur Proyek

```
tefa_pplg/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── BarangController.php
│   │   │   ├── PeminjamanController.php
│   │   │   └── PeminjamController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   ├── Models/
│   │   ├── Peminjam.php
│   │   ├── Barang.php
│   │   └── Peminjaman.php
├── database/
│   ├── migrations/
│   │   ├── create_peminjam_table.php
│   │   ├── create_barang_table.php
│   │   ├── create_peminjaman_table.php
│   │   └── add_role_to_users_table.php
│   ├── seeders/
│   │   ├── PeminjamSeeder.php
│   │   ├── BarangSeeder.php
│   │   ├── UserSeeder.php
│   │   └── DatabaseSeeder.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── auth/
│   │   │   └── login.blade.php
│   │   ├── dashboard/
│   │   │   └── index.blade.php
│   │   ├── barang/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   ├── show.blade.php
│   │   │   └── notifikasi-stok.blade.php
│   │   ├── peminjaman/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── peminjam/
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   └── errors/
│   │       └── 403.blade.php
│   ├── css/
│   │   └── app.css (Tailwind)
│   └── js/
│       └── app.tsx
├── routes/
│   └── web.php
├── bootstrap/
│   └── app.php (Middleware registration)
├── .env (Database & App Config)
└── package.json
```

## 🔒 Logika Stok Barang (Penting!)

Sistem menggunakan transaksi database untuk memastikan integritas data saat mengubah status peminjaman:

### Status Transitions & Stock Changes

| Dari Status | Ke Status | Stok Barang | Catatan |
|---|---|---|---|
| Menunggu | Dipinjam | Berkurang | Admin approve peminjaman |
| Dipinjam | Dikembalikan | Bertambah | Barang dikembalikan |
| Dipinjam | Terlambat | Tetap | Auto-update jika tanggal kembali > hari ini |
| Terlambat | Dikembalikan | Bertambah | Barang dikembalikan meski terlambat |

### Validasi Stok
- Saat peminjaman dibuat (status Menunggu): stok harus cukup
- Saat approval (Menunggu → Dipinjam): validasi stok lagi (untuk keamanan)
- Jika stok tidak cukup: transaksi dibatalkan, menampilkan pesan error

## 🎨 Desain & UI

- **Warna Primer**: Biru (#1e40af) dan gradien biru navy untuk header
- **Framework**: Tailwind CSS (utility-first CSS)
- **Responsive**: Mobile-first design, teruji di berbagai ukuran layering
- **Icons**: SVG inline (tidak bergantung external icon library)
- **Typography**: System default fonts (modern & performa optimal)

### Komponen UI
- Cards dengan shadow dan hover effects
- Badges berwarna untuk status
- Forms dengan validasi error display
- Modal confirmation untuk aksi berbahaya
- Breadcrumb navigation
- Pagination yang user-friendly

## 🚦 Kontrol Akses (Role-Based)

### Admin
✅ Lihat dashboard
✅ Manage barang (CRUD)
✅ Manage peminjaman (CRUD + approve/tolak)
✅ Lihat data peminjam & history
✅ Update status peminjaman
✅ Akses notifikasi stok

### Petugas
✅ Lihat dashboard
✅ Lihat barang
✅ Buat pengajuan peminjaman (status Menunggu)
✅ Lihat riwayat peminjaman
❌ Tidak bisa approve peminjaman
❌ Tidak bisa manage data peminjam
❌ Tidak bisa delete peminjaman

## 📱 Responsive Design

- Desktop (1024px+): Full layout dengan sidebar tetap
- Tablet (768px-1023px): Sidebar collapsible
- Mobile (<768px): Mobile menu dengan overlay, optimized touch targets

## 🔐 Keamanan

- CSRF token pada semua form (otomatis via Blade)
- Password hashing dengan bcrypt
- Rate limiting available (konfigurasi di ThrottleRequests middleware)
- SQL injection prevention (eloquent ORM)
- Authorization checks dengan middleware role
- Input validation di semua endpoint

## 📊 Database Schema

### users
- id, name, email, password, role (enum: admin/petugas), timestamps

### peminjam
- id, nama_peminjam, kelas, jurusan, no_hp, timestamps

### barang
- id, nama_barang, kategori_barang, stok, kondisi_barang, foto_barang, timestamps

### peminjaman
- id, peminjam_id (FK), barang_id (FK), tanggal_pinjam, tanggal_kembali, jumlah_pinjam, status_peminjaman (enum), timestamps

## 🛠️ Development Tips

### Menambah Route Baru
Edit `routes/web.php`:
```php
Route::middleware('auth')->group(function () {
    Route::get('/new-page', [NewController::class, 'index'])->name('new.index');
    // Gunakan middleware('role:admin') untuk admin only
    Route::get('/admin-page', [AdminController::class, 'index'])->middleware('role:admin');
});
```

### Membuat Controller Baru
```bash
php artisan make:controller NameController --resource
```

### Membuat Model Baru
```bash
php artisan make:model Name -m  # -m untuk generate migration
```

### Membuat View Baru
Buat file `.blade.php` di `resources/views/`, gunakan layout:
```blade
@extends('layouts.app')
@section('title', 'Judul Halaman')
@section('content')
    <!-- Konten di sini -->
@endsection
```

### Testing Database
```bash
# Buat fresh database dengan seeder
php artisan migrate:fresh --seed

# Rollback & re-migrate
php artisan migrate:rollback
php artisan migrate

# Lihat status migrasi
php artisan migrate:status
```

## 🐛 Troubleshooting

### Database Connection Error
```
SQLSTATE[HY000] [2002] No connection could be made
```
**Solusi**: Pastikan MySQL service sudah berjalan
- Windows: Services → MySQL80 → Start
- Atau: `mysqld --console` di terminal

### Storage Link Error
```
ln -s ../storage/app/public storage
```
**Solusi**: Jalankan `php artisan storage:link` lagi

### Vite Asset Not Found
**Solusi**: 
```bash
npm run dev
# atau untuk production:
npm run build
```

### Migration Foreign Key Error
**Solusi**: Pastikan tabel parent sudah ada sebelum migrasi yang referencing

## 📝 Catatan Pengembangan

- Semua password di seed: `password`
- Foto barang disimpan di `storage/app/public/barang/`
- Pagination default 10-15 items per halaman
- Timestamp otomatis untuk created_at & updated_at
- Soft delete tidak diimplementasikan (delete permanent)

## 🎓 Pembelajaran

Proyek ini mencakup konsep Laravel 12:
- ✅ Eloquent ORM & relationships
- ✅ Route model binding
- ✅ Middleware (Auth, Custom Role)
- ✅ Validation & Form requests
- ✅ Seeding & factories
- ✅ Blade templating
- ✅ Asset bundling (Vite)
- ✅ Database transactions
- ✅ File storage & uploads
- ✅ Eloquent eager loading
- ✅ Query scopes

## 📞 Support

Jika ada pertanyaan atau bug, silakan buat issue di repository ini.

---

**Developed with ❤️ for TeFa**

**Version**: 1.0.0  
**Last Updated**: June 3, 2026

## Official Documentation

Documentation for all Laravel starter kits can be found on the [Laravel website](https://laravel.com/docs/starter-kits).

## Contributing

Thank you for considering contributing to our starter kit! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## License

The Laravel + React starter kit is open-sourced software licensed under the MIT license.
