# 📁 Arsiparis - Sistem Manajemen Arsip & Persuratan Elektronik

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

**Sistem manajemen arsip dan persuratan elektronik berbasis web untuk mengelola surat masuk, surat keluar berverifikasi berjenjang, disposisi, arsip digital (JRA), dan penyusutan arsip.**

[Fitur](#-fitur) • [Instalasi](#-instalasi) • [Penggunaan](#-penggunaan) • [Teknologi](#-teknologi) • [Dokumentasi Lengkap](DOCUMENTATION.md)

</div>

---

## 📋 Tentang Arsiparis

**Arsiparis** adalah aplikasi web berbasis **Laravel 10** yang dirancang untuk membantu instansi/organisasi dalam mengelola persuratan dan arsip elektronik secara aman, terstruktur, dan selaras dengan prinsip kearsipan (**ANRI/SRIKANDI**). Sistem ini menyediakan manajemen surat masuk, surat keluar dengan verifikasi berjenjang, disposisi, klasifikasi arsip & JRA, penyusutan arsip beserta Berita Acara PDF, hingga audit log yang bersifat immutable.

### 🎯 Tujuan

- ✅ Digitalisasi proses manajemen persuratan dan kearsipan
- ✅ Pengendalian siklus hidup arsip dengan Jadwal Retensi Arsip (JRA) & penyusutan
- ✅ Keamanan berkas berbasis klasifikasi keamanan dan penyimpanan privat
- ✅ Transparansi & akuntabilitas melalui log aktivitas immutable (read-only)
- ✅ Mengurangi penggunaan kertas (paperless)

---

## ✨ Fitur

### 🔐 **Manajemen User & Keamanan**
- Autentikasi berbasis **Laravel Breeze** dengan role-based access control (**Admin**, **Pimpinan**, **Staff**)
- Registrasi publik dinonaktifkan — pembuatan akun dikelola penuh oleh Admin
- Dukungan `kode_unit` per pengguna untuk penomoran naskah dinas
- Penyimpanan berkas privat di `storage/app/private/` melalui `PrivateFileService`
- Klasifikasi keamanan akses (`biasa`, `terbatas`, `rahasia`, `sangat_rahasia`)

### 📨 **Surat Masuk**
- Input dan kelola surat masuk dengan kode klasifikasi (kategori)
- Auto-generate nomor agenda & upload file surat privat (PDF, DOC, DOCX, JPG, PNG)
- Filter status (`pending`, `disposisi`, `selesai`), kategori, rentang tanggal, dan pencarian
- Prioritas (`biasa`, `penting`, `segera`), sifat (`biasa`, `rahasia`, `sangat_rahasia`), dan Soft Delete

### 📤 **Surat Keluar (Verifikasi Berjenjang)**
- Penomoran surat berbasis kode klasifikasi & kode unit kerja
- Alur verifikasi berjenjang: `draft` → `menunggu_verifikasi` → `diverifikasi` / `ditolak` → `approved` (Pimpinan) → `sent` (Terkirim)
- Upload & download file surat secara privat + Soft Delete

### 📋 **Disposisi**
- Buat disposisi langsung dari surat masuk dan tugaskan ke user terkait
- Tracking status (`pending`, `dibaca`, `proses`, `selesai`), batas waktu, dan file lampiran
- Notifikasi otomatis kepada penerima disposisi + Soft Delete

### 🗄️ **Arsip Dokumen, Klasifikasi Berjenjang & JRA**
- Kode klasifikasi arsip berjenjang (`parent_id` & `tingkat`: primer → sekunder → tersier)
- Pengaturan **Jadwal Retensi Arsip (JRA)**: retensi aktif, retensi inaktif, dan nasib akhir (`musnah`, `permanen`, `dinilai_kembali`)
- Pelacakan status siklus hidup arsip (`aktif`, `inaktif`, `musnah`, `statis`), tagging, dan klasifikasi keamanan
- Penyimpanan dokumen privat (maks. 10 MB) + Soft Delete

### ♻️ **Penyusutan Arsip & Berita Acara PDF**
- Pengelolaan usulan penyusutan arsip (`pemindahan`, `pemusnahan`, `penyerahan`)
- Alur persetujuan (`draft` / `diajukan` → `disetujui` / `ditolak` → `eksekusi`)
- Cetak **Berita Acara Penyusutan** otomatis dalam format **PDF**

### 📊 **Laporan & Statistik**
- Dashboard statistik sesuai role & halaman statistik terpusat
- Export **PDF**: Surat Masuk, Surat Keluar, Disposisi, Arsip, dan Laporan Lengkap
- Export **Excel**: Surat Masuk, Surat Keluar, Disposisi, dan Arsip

### 🔔 **Notifikasi, Pengaturan & Log Aktivitas**
- Notifikasi in-app dengan counter belum dibaca & tandai semua terbaca
- Pengaturan identitas aplikasi, instansi, batas upload, dan notifikasi (Admin)
- **Log Aktivitas Immutable (Read-Only)**: mencatat semua aksi user, modul, IP address, dan user agent — tidak dapat dihapus untuk menjaga integritas audit

---

## 🚀 Instalasi

### **Persyaratan Sistem**

- PHP >= 8.1 (ekstensi: `pdo_mysql`, `mbstring`, `xml`, `gd`, `zip`, `fileinfo`)
- Composer
- Node.js & NPM
- MySQL / MariaDB
- Web Server (Apache / Nginx)

### **Langkah Instalasi**

1. **Clone Repository**
   ```bash
   git clone https://github.com/IzraRR/Arsiparis.git
   cd Arsiparis
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**

   Edit file `.env` dan sesuaikan konfigurasi database:
   ```env
   APP_NAME=Arsiparis
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_arsiparis
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan Migration & Seeder**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   *(Opsional) Tambah data dummy lengkap (penyusutan, JRA, surat, arsip, disposisi, dan file PDF):*
   ```bash
   php artisan db:seed --class=PenyusutanJraDummySeeder
   php artisan db:seed --class=BulkDummyDataSeeder
   php artisan db:seed --class=AttachDummyFilesSeeder
   ```

6. **Build Assets**
   ```bash
   npm run build
   # atau untuk development:
   npm run dev
   ```

7. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

### **Default Login**

Setelah menjalankan `DemoDataSeeder`, gunakan kredensial berikut:

- **Admin:** `admin@example.com` / `password123`
- **Pimpinan:** `user2@example.com` / `password123`
- **Staff:** `user3@example.com` / `password123`

> ⚠️ **PENTING:** Ganti password default setelah login pertama kali melalui menu **Profile** (`/profile`).

---

## 📖 Penggunaan

- **Admin**: Kelola user (`/admin/users`), klasifikasi & JRA (`/admin/kategori`), pantau log aktivitas immutable (`/admin/log-aktivitas`), dan atur sistem (`/admin/pengaturan`).
- **Pimpinan**: Pantau statistik, buat disposisi, lakukan verifikasi/approve surat keluar, setujui penyusutan arsip, dan unduh laporan.
- **Staff**: Input surat masuk, buat & ajukan verifikasi surat keluar, tindak lanjuti disposisi, dan kelola arsip dokumen.

Detail lengkap tersedia di [DOCUMENTATION.md](DOCUMENTATION.md).

---

## 🛠️ Teknologi

- **Backend**: Laravel 10.x, Laravel Breeze, Laravel Sanctum, MySQL/MariaDB
- **Frontend**: Blade, Bootstrap 5.3, Bootstrap Icons, Tailwind CSS 3, Alpine.js, Vite
- **Export & Utilitas**: `barryvdh/laravel-dompdf` (PDF), `maatwebsite/excel` (Excel), Carbon

---

## 📁 Struktur Proyek

```text
arsiparis/
├── app/
│   ├── Exports/             # Excel Export Classes
│   ├── Http/Controllers/    # Controller aplikasi (termasuk PenyusutanController)
│   ├── Models/              # Model Eloquent (Arsip, SuratMasuk, SuratKeluar, Disposisi, Kategori, Penyusutan, User)
│   ├── Services/            # PrivateFileService (penyimpanan berkas privat)
│   └── View/Components/     # Blade Components
├── database/
│   ├── migrations/          # Skema tabel & fitur ANRI/JRA
│   └── seeders/             # PengaturanSeeder, DemoDataSeeder, BulkDummyDataSeeder, AttachDummyFilesSeeder
├── resources/
│   ├── views/               # Blade templates (surat-masuk, surat-keluar, disposisi, arsip, penyusutan, laporan, admin)
│   ├── css/                 # Stylesheet
│   └── js/                  # JavaScript
├── routes/
│   ├── web.php              # Web routes
│   └── auth.php             # Auth routes (registrasi publik nonaktif)
├── storage/app/private/     # Penyimpanan berkas privat (surat_masuk, surat_keluar, arsip)
├── public/uploads/          # Lampiran disposisi
└── tests/Feature/           # AnriComplianceTest & feature tests lainnya
```

---

## 📊 Database

Sistem menggunakan **11 tabel utama**:

1. **users** — Data pengguna, role, unit kerja, dan `kode_unit`
2. **kategori** — Kode klasifikasi arsip berjenjang & Jadwal Retensi Arsip (JRA)
3. **surat_masuk** — Data surat masuk (soft delete)
4. **surat_keluar** — Data surat keluar & riwayat verifikasi berjenjang (soft delete)
5. **disposisi** — Disposisi surat masuk (soft delete)
6. **arsip** — Arsip dokumen, klasifikasi keamanan, & status retensi (soft delete)
7. **penyusutan** — Usulan penyusutan arsip & data Berita Acara
8. **penyusutan_arsip** — Tabel pivot relasi penyusutan dan arsip
9. **notifikasi** — Notifikasi pengguna
10. **log_aktivitas** — Log audit aktivitas (immutable / read-only)
11. **pengaturan** — Konfigurasi sistem & instansi

---

## 🧪 Testing

```bash
php artisan test
```

---

## 📝 Lisensi

Proyek ini menggunakan lisensi **MIT License**.

## 👥 Developer

- **Izra Rafif Rabbani | 231011401731**

---

<div align="center">

**Arsiparis — Made with Laravel**

</div>
