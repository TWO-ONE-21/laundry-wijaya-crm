# Sistem Informasi CRM & Layanan Laundry Berbasis Web — **Laundry Wijaya**

Aplikasi web **Customer Relationship Management (CRM) & Manajemen Operasional Laundry** berbasis **CodeIgniter 4 (MVC)** + **MySQL**, dibangun khusus untuk studi kasus UMKM **Laundry Wijaya** *(Pemilik: Ibu Saskia — Jl. Lintas Simpang Desa Gajah, Kab. Asahan, Sumatera Utara — Jam Operasional 08.00 – 21.00 WIB — WA: 0831-5925-3106)*.

> **Tagline UMKM:** *1 Mesin 1 Pelanggan — Bersih, Wangi & Rapi*

---

## Daftar Akun Demo & Kode Voucher

| Peran | Username | Password | Akses Utama |
| :--- | :--- | :--- | :--- |
| **Owner** | `owner` | `owner123` | Dashboard 10 KPI, Chart.js, Matriks RFM, Leaderboard PBL, Laporan Cetak, Profil Outlet, Konfigurasi Ambang RFM, Target Omzet & Backup `.sql` |
| **Admin / Kasir** | `admin` | `admin123` | Dashboard Operasional Live Polling, Kasir POS (`+`/`-` tanpa ketik manual), Verifikasi Pembayaran (Lightbox), Progres 6 Tahap Cucian, Monitoring Keranjang Aktif |
| **Member (Champions)** | `dinda` | `user123` | Katalog & Keranjang AJAX, Checkout (Transfer Bank / QRIS Statis / Tunai), Pelacakan 6 Tahap Live, Tombol *"Pesanan Diterima"*, Poin & Tier PBL, Ulasan |
| **Member Lain (11 akun)** | `rina`, `putri`, `rafi`, `budi`, `fajar`, `sari`, `indah`, `nadia`, `dimas`, `wulan`, `hendri` | `user123` | Tersebar di 5 segmen RFM (*Champions, Loyal, Potential Loyalist, At Risk, Lost / Hibernating*) |

### Kode Voucher CRM (6 Segmen termasuk Non-Member)
- `CHAMP20` — Diskon **20%** untuk segmen **Champions** (min. Rp 25.000)
- `LOYAL10` — Diskon **10%** untuk segmen **Loyal Customers** (min. Rp 20.000)
- `POTEN5K` — Potongan **Rp 5.000** untuk **Potential Loyalist** (min. Rp 20.000)
- `WINBACK15` — Diskon **15%** untuk penarikan kembali segmen **At Risk** (min. Rp 15.000)
- `WIJAYAUMUM` — Potongan **Rp 3.000** untuk **Semua Member** (min. Rp 15.000)
- `NONMEMBER3K` — Potongan **Rp 3.000** khusus **Pelanggan Non-Member / Kasir POS / Member Baru** (min. Rp 15.000)

---

## Panduan Instalasi Lokal (XAMPP / Laragon)

### Prasyarat
- PHP `>= 8.1` dengan ekstensi `intl`, `mbstring`, `mysqli`, `json`, `curl`
- MySQL / MariaDB (XAMPP atau Laragon)

### Langkah Menjalankan
1. Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Sesuaikan host/port MySQL di `.env` (standar `127.0.0.1:3306`, atau sesuaikan port MySQL lokal misalnya `3360` pada XAMPP tertentu):
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   app.appTimezone = 'Asia/Jakarta'
   database.default.hostname = 127.0.0.1
   database.default.database = db_laundry_wijaya_crm
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
2. Buat database kosong `db_laundry_wijaya_crm` di phpMyAdmin / MySQL, lalu pilih salah satu:
   - **Cara A — Migrasi & Seeder CodeIgniter 4 (Disarankan):**
     ```bash
     php spark migrate --all
     php spark db:seed LaundryWijayaSeeder
     ```
   - **Cara B — Impor File SQL Siap Pakai:**
     Impor file `database/laundry_wijaya_crm.sql` melalui phpMyAdmin atau perintah CLI MySQL.
3. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve --host=127.0.0.1 --port=8080
   ```
4. Buka `http://localhost:8080/` di browser.

---

## Panduan Deploy DOM Cloud

Proyek sudah menyertakan script helper `deploy-domcloud.sh` dan tidak memakai *build step* Node/Vite (menggunakan Tailwind CSS CDN + Alpine.js + Chart.js + Bootstrap Icons lokal):
1. Arahkan *Document Root* Nginx/Apache ke folder `public/`.
2. Pada shell deployment DOM Cloud, jalankan:
   ```bash
   . deploy-domcloud.sh
   ```
   Script otomatis membuat `.env` produksi dari environment DOM Cloud (`DOMAIN`, `DATABASE`, `USERNAME`, `PASSWORD`/`MYPASSWD`), memastikan folder `writable/` dan `public/uploads/` writable, lalu menjalankan `php spark migrate --all` dan `php spark db:seed LaundryWijayaSeeder`.

---

## Panduan Presentasi 2 Dosen (Checklist Dinda Ashary — NIM `24220315`)

### 1. Mata Kuliah CRM (*Ibu Dewi Maharani, S.Kom., M.Kom.*)
Tunjukkan ketiga pilar CRM secara terstruktur:
1. **Operational CRM (Otomatisasi Alur Pelanggan & Kasir):**
   - Katalog publik di `/user/katalog` dengan pilihan berat desimal (`kg`) atau satuan (`pcs`), `min_qty` otomatis (mis. minimal `3 kg` untuk *Kilat 6 Jam*), pilihan parfum (*Reverie Night Lady, Reverie Stronger, Superzet Magic-Acha*), dan perawatan noda (*Alkalite*).
   - Keranjang AJAX tersinkronisasi ke `customer_carts` (keranjang tamu sebelum login otomatis dipulihkan saat login), Checkout dengan **Transfer Bank**, **QRIS Statis + Upload Bukti Bayar**, atau **Tunai / COD**.
   - **6 Tahap Pelacakan Cucian Live Polling:** `Menunggu Konfirmasi` &rarr; `Dicuci` &rarr; `Dikeringkan` &rarr; `Disetrika` &rarr; `Siap Diambil / Sedang Diantar` &rarr; `Selesai Diterima`, plus tombol **"Pesanan Diterima"** di portal member.
   - **Kasir POS Langsung (`/admin/kasir`):** tombol `+`/`-` (`0.5 kg` / `1 pcs`) tanpa mengetik manual, mendukung member & non-member + voucher `NONMEMBER3K`.
2. **Analytical CRM (RFM, Gamifikasi PBL, 10 KPI & Chart.js):**
   - Login `owner` &rarr; `/owner/dashboard`: **10 KPI CRM** (*Total Omzet Bersih, Member Aktif, Pelanggan Champions, Tingkat Retensi, Rata-rata CLV, AOV, Rata-rata Skor RFM, Transaksi Selesai, Kampanye Promo Aktif, Keranjang Aktif*) beserta filter periode dan 2 grafik **Chart.js** (*Tren Omzet Aktual vs Target* dan *Donut Distribusi Segmen RFM*).
   - Buka `/owner/rfm`: skoring dinamis **Recency (1–5), Frequency (1–5), Monetary (1–5)** (`RfmAnalyticsModel`), klasifikasi 5 segmen + rekomendasi aksi CRM, serta **Gamifikasi PBL** (*1 poin tiap kelipatan Rp 10.000 cucian selesai*, lencana **Bronze &lt;8, Silver &ge;8, Gold &ge;15, Platinum &ge;30**, dan Leaderboard).
   - Ambang skor RFM & target penjualan bulanan bisa diubah langsung oleh Owner di `/owner/profil` tanpa mengubah kode.
3. **Collaborative CRM (Komunikasi & Dokumentasi UMKM):**
   - Notifikasi real-time (`/notif/poll`) setiap order masuk, perubahan tahap pencucian, pendaftaran member baru, maupun balasan ulasan.
   - Monitoring *Abandoned Cart* (`/admin/keranjang` & `/owner/keranjang`) lengkap dengan tombol **Follow-Up WhatsApp** otomatis.
   - Rating 1–5 bintang + ulasan pelanggan beserta fitur balasan Admin/Owner (`/owner/ulasan`).
   - Halaman **Dokumentasi UMKM (`/dokumentasi`)** menampilkan identitas resmi Laundry Wijaya, sejarah, visi-misi, lokasi Google Maps, WhatsApp, serta galeri Lightbox **13 foto dokumentasi asli** outlet, Owner Saskia, bahan Liquid/Alkalite, 3 parfum, spanduk harga, dan hasil pengemasan rapi.

### 2. Mata Kuliah Pemrograman Framework (*Pak Nasrun*)
Tunjukkan arsitektur & fitur teknis CodeIgniter 4:
1. **Struktur MVC Murni & Modular:**
   - 8 **Migrations** (`app/Database/Migrations/`), 1 **Seeder** (`app/Database/Seeds/LaundryWijayaSeeder.php`), 11 **Models** (`app/Models/`), 3 **Libraries** (`AccountService`, `ServiceCrudService`, `PromotionCrudService`), **Helper** (`app/Helpers/crm_helper.php`), dan 5 **Controllers** (`AuthController`, `UserController`, `AdminController`, `OwnerController`, `ReportController`, `NotificationController`).
2. **Keamanan Framework (Filters, RBAC, CSRF):**
   - CSRF aktif global untuk semua request `POST`/`AJAX` dengan pembaruan token otomatis pada JavaScript (`public/assets/js/laundry-app.js`).
   - Filter RBAC (`AuthFilter`, `RoleFilter`, `GuestOrCustomerFilter`) memastikan guest bebas melihat katalog/promo/ulasan/dokumentasi namun diarahkan ke `/login` saat checkout, serta memblokir akses silang antar peran `customer`, `admin`, dan `owner`.
3. **Fitur Praktis Pengelolaan UMKM Tanpa Sentuh Kode:**
   - Upload bukti pembayaran (Transfer Bank & **QRIS Statis**), klik nama pelanggan di tabel transaksi/detail langsung membuka **Global Lightbox** untuk memverifikasi foto struk.
   - CRUD Layanan + upload foto, CRUD Voucher + target `non_member`, edit profil/rekening/QRIS Statis dari `/owner/profil`, cetak nota & laporan resmi (`/owner/laporan/cetak`), serta tombol **1-Klik Backup Database `.sql`** (`/owner/backup-db`).
