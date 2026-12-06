# 📚 Dokumentasi Arsiparis

## Daftar Isi

1. [Panduan Instalasi](#panduan-instalasi)
2. [Panduan Penggunaan](#panduan-penggunaan)
3. [Fitur Detail & Kepatuhan Kearsipan (ANRI/SRIKANDI)](#fitur-detail--kepatuhan-kearsipan-anrisrikandi)
4. [Struktur Penyimpanan Berkas](#struktur-penyimpanan-berkas)
5. [Troubleshooting](#troubleshooting)

---

## 📥 Panduan Instalasi

### **Instalasi di Windows (Laragon/XAMPP)**

1. **Persiapan**
   - Install Laragon atau XAMPP (PHP >= 8.1)
   - Install Composer
   - Install Node.js & NPM

2. **Clone/Download Proyek**
   ```bash
   cd C:\laragon\www
   git clone https://github.com/IzraRR/Arsiparis.git arsiparis
   cd arsiparis
   ```

3. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

4. **Setup Environment**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. **Konfigurasi Database**

   Buat database baru di phpMyAdmin atau MySQL:
   ```sql
   CREATE DATABASE db_arsiparis;
   ```

   Edit `.env`:
   ```env
   APP_NAME=Arsiparis
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_arsiparis
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan Migration & Seeder**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   *(Opsional) Untuk menambahkan data dummy lengkap (surat, arsip, disposisi, penyusutan, JRA, dan file PDF):*
   ```bash
   php artisan db:seed --class=PenyusutanJraDummySeeder
   php artisan db:seed --class=BulkDummyDataSeeder
   php artisan db:seed --class=AttachDummyFilesSeeder
   ```

7. **Build Assets**
   ```bash
   npm run build
   ```

8. **Akses Aplikasi**

   Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Lalu buka browser di `http://127.0.0.1:8000` (atau `http://localhost/arsiparis/public`).

---

## 📖 Panduan Penggunaan

### **Login Pertama Kali**

> **Catatan:** Registrasi publik dinonaktifkan demi keamanan. Penambahan akun baru hanya dilakukan oleh **Admin** melalui menu **Manajemen User** (`/admin/users`).

1. Buka aplikasi di browser (otomatis diarahkan ke `/login`).
2. Login dengan kredensial default hasil `DemoDataSeeder`:
   - **Admin:** `admin@example.com` / `password123`
   - **Pimpinan:** `user2@example.com` / `password123`
   - **Staff:** `user3@example.com` / `password123`
3. **PENTING:** Segera ganti password setelah login pertama melalui halaman **Profile** (`/profile`) atau menu **Manajemen User**.

### **Input Surat Masuk (Staff / Pimpinan / Admin)**

1. Klik menu **Surat Masuk** (`/surat-masuk`).
2. Klik tombol **Tambah Surat Masuk**.
3. Isi form:
   - Nomor agenda (auto-generate) & Nomor surat
   - Tanggal surat & tanggal terima
   - Pengirim & Perihal
   - Kode klasifikasi (Kategori)
   - Prioritas (`biasa`, `penting`, `segera`) & Sifat (`biasa`, `rahasia`, `sangat_rahasia`)
   - Upload file surat (PDF/DOC/DOCX/JPG/PNG, maks. 5 MB — disimpan secara privat)
4. Klik **Simpan**.

### **Alur Surat Keluar & Verifikasi Berjenjang**

1. Buat draft surat keluar di menu **Surat Keluar** (`/surat-keluar`). Nomor surat dapat digenerate otomatis berbasis **kode klasifikasi** dan **`kode_unit`** pengguna.
2. **Tahap 1 — Ajukan Verifikasi**: Pembuat surat atau Admin mengklik **Ajukan Verifikasi** (`draft` → `menunggu_verifikasi`).
3. **Tahap 2 — Verifikasi / Paraf**: Pemeriksa (`admin` / `pimpinan`) memverifikasi (`diverifikasi`) atau mengembalikan untuk revisi (`ditolak` disertai catatan verifikasi).
4. **Tahap 3 — Approve Pimpinan**: Pimpinan menyetujui surat yang sudah diverifikasi (`approved` / `disetujui`).
5. **Tahap 4 — Kirim**: Tandai surat sebagai terkirim (`sent`).

### **Buat Disposisi (Pimpinan / Admin)**

1. Buka detail surat masuk atau menu **Disposisi** (`/disposisi`).
2. Klik **Buat Disposisi**.
3. Pilih surat masuk, penerima disposisi, isi instruksi, batas waktu (opsional), dan file lampiran (opsional).
4. Klik **Simpan**. Penerima akan mendapat notifikasi otomatis dan dapat memperbarui status disposisi (`pending` → `dibaca` → `proses` → `selesai`).

### **Pengelolaan Arsip & Penyusutan (JRA)**

1. **Kelola Kode Klasifikasi & JRA (Admin)** di `/admin/kategori`:
   - Mendukung hierarki berjenjang (`parent_id` & `tingkat`: primer → sekunder → tersier).
   - Atur `retensi_aktif` (tahun), `retensi_inaktif` (tahun), `nasib_akhir` (`musnah`, `permanen`, `dinilai_kembali`), dan `keterangan_jra`.
2. **Input Arsip** di `/arsip`:
   - Pilih klasifikasi arsip & klasifikasi keamanan (`biasa`, `terbatas`, `rahasia`, `sangat_rahasia`).
   - Upload file dokumen (maks. 10 MB, disimpan di storage privat).
   - Sistem mencatat siklus hidup arsip (`aktif`, `inaktif`, `musnah`, `statis`) beserta tanggal jatuh tempo retensi (`tanggal_inaktif` & `tanggal_nasib_akhir`).
3. **Penyusutan Arsip & Berita Acara PDF** di `/penyusutan`:
   - Ajukan usulan penyusutan (`pemindahan`, `pemusnahan`, atau `penyerahan`) dengan memilih arsip terkait.
   - Alur persetujuan: `draft` / `diajukan` → `disetujui` / `ditolak` → **Eksekusi**.
   - Unduh **Berita Acara Penyusutan** dalam format PDF (`/penyusutan/{id}/berita-acara-pdf`).

### **Export Laporan & Statistik**

1. Klik menu **Laporan** (`/laporan`) atau **Statistik** (`/laporan/statistik`).
2. Pilih rentang tanggal/filter yang diinginkan.
3. Pilih format export:
   - **PDF**: Surat Masuk, Surat Keluar, Disposisi, Arsip, dan Laporan Lengkap.
   - **Excel**: Surat Masuk, Surat Keluar, Disposisi, dan Arsip.

---

## 🎯 Fitur Detail & Kepatuhan Kearsipan (ANRI/SRIKANDI)

Arsiparis dilengkapi 5 pilar kepatuhan kearsipan (teruji di `tests/Feature/AnriComplianceTest.php`):

1. **Klasifikasi Berjenjang**: Kode klasifikasi primer/sekunder/tersier dipakai konsisten di Surat Masuk, Surat Keluar, dan Arsip.
2. **Jadwal Retensi Arsip (JRA), Penyusutan & Soft Delete**: Siklus hidup arsip (`aktif`, `inaktif`, `musnah`, `statis`), alur penyusutan + Berita Acara PDF, serta `SoftDeletes` pada `surat_masuk`, `surat_keluar`, `disposisi`, dan `arsip` agar riwayat tidak hilang permanen.
3. **Klasifikasi Keamanan & Penyimpanan Privat**: Akses dokumen dibatasi sesuai role dan tingkat keamanan (`biasa`, `terbatas`, `rahasia`, `sangat_rahasia`). Berkas disimpan di luar folder publik melalui `App\Services\PrivateFileService`.
4. **Penomoran Berbasis Klasifikasi & Unit Kerja + Verifikasi Berjenjang**: Penomoran otomatis menggunakan kode klasifikasi dan `kode_unit`, dengan alur paraf dan persetujuan pimpinan.
5. **Log Audit Immutable & Registrasi Tertutup**: Log aktivitas (`/admin/log-aktivitas`) bersifat **read-only / immutable** (tidak dapat diubah atau dihapus) untuk integritas audit, dan registrasi publik ditutup.

### **Ringkasan Peran (Role)**
- **Admin (`/admin/dashboard`)**: Akses penuh dashboard, manajemen user (`/admin/users`), klasifikasi/kategori & JRA (`/admin/kategori`), log aktivitas read-only (`/admin/log-aktivitas`), dan pengaturan sistem (`/admin/pengaturan`).
- **Pimpinan (`/pimpinan/dashboard`)**: Memantau statistik & disposisi, memberi disposisi, memverifikasi & menyetujui (approve) surat keluar, menyetujui penyusutan arsip, serta melihat laporan.
- **Staff (`/staff/dashboard`)**: Mengelola surat masuk, membuat draft surat keluar, menindaklanjuti disposisi yang ditugaskan, dan mengarsipkan dokumen sesuai hak akses keamanan.

---

## 📂 Struktur Penyimpanan Berkas

| Modul | Lokasi Penyimpanan | Mekanisme Akses |
| :--- | :--- | :--- |
| **Surat Masuk** | `storage/app/private/surat_masuk/` | Via `PrivateFileService` + cek otorisasi di `surat-masuk.download` |
| **Surat Keluar** | `storage/app/private/surat_keluar/` | Via `PrivateFileService` + cek otorisasi di `surat-keluar.download` |
| **Arsip** | `storage/app/private/arsip/` | Via `PrivateFileService` + cek otorisasi di `arsip.download` |
| **Lampiran Disposisi** | `public/uploads/disposisi/` | Via route `disposisi.download` |

*(Fallback otomatis ke `public/uploads/{folder}` tetap didukung oleh `PrivateFileService::resolvePath()` untuk berkas lama).*

---

## 🔧 Troubleshooting

### **Error: `No application encryption key has been specified`**
Pastikan `APP_KEY` terisi di `.env`, lalu bersihkan cache konfigurasi:
```bash
php artisan key:generate
php artisan config:clear
```

### **Error: 500 Internal Server Error (Saat Deploy ke Hosting)**
1. Pastikan file `.env` sudah ada dan `APP_KEY` terisi.
2. Hapus file cache lokal di `bootstrap/cache/*.php` (sisakan `.gitignore`).
3. Pastikan permission folder `storage/` dan `bootstrap/cache/` adalah `775`.
4. Cek log detail di `storage/logs/laravel.log`.

### **File upload / download tidak berfungsi**
1. Pastikan folder `storage/app/private/` (beserta subfolder `surat_masuk`, `surat_keluar`, `arsip`) dan `public/uploads/disposisi/` ada dan writable.
2. Cek batas ukuran di `php.ini`:
   ```ini
   upload_max_filesize = 10M
   post_max_size = 10M
   ```

### **Export PDF/Excel error**
1. Pastikan ekstensi PHP `gd`, `zip`, `xml`, `mbstring`, dan `fileinfo` aktif.
2. Bersihkan cache:
   ```bash
   php artisan optimize:clear
   ```

### **Database connection error**
1. Pastikan service MySQL/MariaDB berjalan dan kredensial di `.env` benar.
2. Uji status migrasi:
   ```bash
   php artisan migrate:status
   ```

---

## 🧪 Pengujian

Jalankan seluruh test (termasuk pengujian kepatuhan ANRI/SRIKANDI):
```bash
php artisan test
```

---

**Versi Dokumentasi:** 2.0  
**Terakhir Update:** 2026
