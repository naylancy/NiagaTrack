# NiagaTrack

**Sistem Informasi Penjualan POS, Manajemen Toko & Gudang, Surat Jalan, Pelacakan Kurir Real-Time, & CSA Security Monitor**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%208.0-4479A1?style=flat&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind%20CSS-v4-06B6D4?style=flat&logo=tailwindcss&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-100%25%20Standalone-10B981?style=flat)

**NiagaTrack** adalah aplikasi web manajemen operasional ritel dan grosir berbasis **Laravel** dan **MySQL** dengan arsitektur **100% Standalone** — seluruh modul berjalan mandiri tanpa API berbayar pihak ketiga, tanpa Google Maps API key, tanpa payment gateway eksternal, tanpa API ongkir, dan tanpa OAuth.

---

## Daftar Isi

1. [Gambaran Umum & Arsitektur Standalone](#1-gambaran-umum--arsitektur-standalone)
2. [Fitur Utama & Desain UI/UX](#2-fitur-utama--desain-uiux)
3. [Keamanan & Modul CSA (Computer Security & Assurance)](#3-keamanan--modul-csa-computer-security--assurance)
4. [Alur Kerja Operasional](#4-alur-kerja-operasional)
5. [Matriks Hak Akses Pengguna (RBAC)](#5-matriks-hak-akses-pengguna-rbac)
6. [Struktur Database MySQL](#6-struktur-database-mysql)
7. [Panduan Instalasi Lokal](#7-panduan-instalasi-lokal)
8. [Akun Demo & Pengujian](#8-akun-demo--pengujian)
9. [Catatan Pengujian GPS di HP (HTTPS)](#9-catatan-pengujian-gps-di-hp-https)

---

## 1. Gambaran Umum & Arsitektur Standalone

NiagaTrack adalah aplikasi web terintegrasi untuk manajemen operasional perdagangan grosir (Wholesale Point of Sale), pengelolaan stok gudang (Warehouse Inventory), penerbitan dokumen pengiriman (Surat Jalan), serta pemantauan lokasi pengiriman kurir secara real-time (Courier Tracking). Website ini dibangun menggunakan framework Laravel dan basis data MySQL dengan arsitektur mandiri (standalone) yang memadukan visualisasi peta interaktif berbasis Leaflet.js dan OpenStreetMap. 

Untuk menjamin keandalan dan keamanan operasional, NiagaTrack dilengkapi pembagian hak akses berbasis peran (Admin/Pemilik, Kasir/Staf Gudang, dan Kurir), pencatatan error aplikasi secara terstruktur (Error Log), 
serta mekanisme audit dan validasi integritas data langsung di tingkat basis data menggunakan MySQL Trigger.

- **Peta & Pelacakan Kurir Gratis:** Menggunakan **Leaflet.js** dan **OpenStreetMap (OSM)** untuk menampilkan peta interaktif tanpa API key, serta **HTML5 Geolocation API** (`navigator.geolocation.watchPosition()`) bawaan browser kurir.
- **Transaksi & Pembayaran Internal:** Mendukung pencatatan Tunai (*Cash*) dengan kalkulator kembalian otomatis, Transfer Manual, Uang Muka (*DP*), dan piutang tempo.
- **Export Laporan Native:** Ekspor Excel/CSV dibuat menggunakan PHP native stream (`fopen('php://output', 'w')`) ber-UTF-8 BOM (`\xEF\xBB\xBF`) serta sanitasi formula CSV.
- **Multi-User High Concurrency:** Menggunakan `SESSION_DRIVER=database` dan `DB::transaction()` dengan `Product::lockForUpdate()` agar aman digunakan beberapa kasir/staf secara bersamaan tanpa bentrok stok atau duplikasi faktur.

---

## 2. Fitur Utama & Desain UI/UX

- **Dual-Theme Modern Industrial Slate & Emerald:** Persistent Sidebar (`w-64`), Fixed Footer, dukungan Light & Dark Mode berbasis `localStorage` tanpa flicker, serta animasi micro-interactions Alpine.js.
- **Dashboard Analitik Live Real-Time (`/dashboard`):** 4 kartu KPI (*Omzet Kas Masuk Hari Ini*, *Jumlah Transaksi*, *Peringatan Stok Menipis*, *Piutang Belum Lunas*) + grafik **Chart.js** (*Bar/Line* 7/14 hari) yang melakukan sinkronisasi tema otomatis dan *auto-polling* data.
- **Autentikasi, Registrasi Mandiri, & Edit Profil:** Login via username/email, registrasi staf operasional (`kasir`, `gudang`, `kurir`) di `/register`, dan halaman pengaturan profil & ganti password di `/profile`.
- **Katalog Produk Grosir & Satuan (`/products`):** Pengaturan `retail_price`, `wholesale_price`, `wholesale_min_qty`, live search SKU/nama, serta tombol satu-klik **Salin Kode SKU**.
- **Kasir Point of Sale (`/pos`):** *Auto-tier pricing* otomatis saat qty mencapai minimal grosir, kalkulator kembalian, pelunasan DP/piutang, cetak struk siap print (`@media print`), dan rekap shift harian (`/pos/daily-shift`).
- **Gudang, Surat Jalan, & Stok (`/warehouse`):** Antrean pemenuhan (`pending -> packing -> shipped`), cetak **Surat Jalan (`SJ-YYYYMMDD-XXXX`)** tanpa nominal harga dengan 3 blok tanda tangan, *Inbound*, *Stok Opname*, *Kartu Mutasi Stok*, serta dropdown pemilihan *searchable* terurut `ASC`.
- **Antarmuka Kurir & Lacak Pesanan Publik (`/courier/tasks` & `/track-order`):** Kurir memiliki *checklist* muatan barang interaktif, pemancar **Live GPS Radar**, dan tombol checkpoint; pembeli dapat melacak resi via peta OpenStreetMap + timeline vertikal gaya Shopee tanpa perlu login.
- **Laporan Keuangan (`/reports`):** Filter tanggal/metode/status bayar, daftar piutang, export CSV native, dan cetak PDF A4 Landscape.

---

## 3. Keamanan & Modul CSA (Computer Security & Assurance)

- **Role-Based Access Control (RBAC):** Middleware kustom `CheckRole` membatasi akses berdasarkan peran (`admin`, `kasir`, `gudang`, `kurir`) disertai validasi kepemilikan tugas di level controller.
- **Error Log & Security Reporting:** Exception sistem dan pelanggaran akses HTTP (`401`, `403`, `419`, `429`) otomatis dicatat oleh `SecurityLogger` ke channel harian `niagatrack_audit` (retensi 30 hari) dan tabel `system_error_logs`.
- **12 MySQL Audit Triggers (`db_audit_logs`):** Mencatat perubahan `INSERT`, `UPDATE`, dan `DELETE` langsung di level database (`JSON_OBJECT()` + `USER()`) pada tabel `products`, `transactions`, `stock_movements`, `users`, serta proteksi anti-tampering pada `system_error_logs`.
- **Proteksi OWASP:** Rate limiting pada `/login` (`10/menit`), `/register` (`5/menit`), dan API tracking (`60/menit`); parameter binding anti-SQLi; Blade escaping & hex-safe JSON anti-XSS; sanitasi formula CSV; serta validasi state transaksi.
- **CSA Security Monitor (`/csa-monitor`):** Dashboard khusus Admin berisi 4 tab (*Error Log & Reporting*, *Database Audit Log*, *Scenario & Hasil Testing QA*, dan *System Documentation*) lengkap dengan tombol simulasi error untuk demonstrasi.

---

## 4. Alur Kerja Operasional

```mermaid
flowchart LR
    A["Stok Masuk & Opname (Gudang)"] --> B["Checkout POS Auto-Tier (Kasir)"]
    B -->|"Ambil di Toko"| C["Selesai & Cetak Struk"]
    B -->|"Perlu Pengiriman"| D["Packing & Cetak Surat Jalan SJ-... (Gudang)"]
    D --> E["Checklist Muatan & Live GPS Radar (Kurir)"]
    E --> F["Lacak Resi Real-Time /track-order (Publik)"]
    E --> G["Pesanan Diterima (Completed)"]
    B --> H["Pelunasan DP / Void Admin / Laporan & CSA Monitor"]
```

---

## 5. Matriks Hak Akses Pengguna (RBAC)

| Modul / Fitur | Admin | Kasir | Gudang | Kurir | Publik |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Dashboard Analitik & Grafik** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Katalog Produk & Salin SKU** | ✅ | ✅ | ✅ | ❌ | ❌ |
| **Master Produk, Kategori, & Metode Kirim** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Kasir POS, Struk, & Pelunasan DP** | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Void Transaksi** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Antrean Gudang, Surat Jalan, Inbound, Opname** | ✅ | ❌ | ✅ | ❌ | ❌ |
| **Tugas Kurir, Checklist, & Live GPS Radar** | ✅ | ❌ | ❌ | ✅ | ❌ |
| **Laporan Keuangan (CSV & Print PDF)** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Manajemen User & CSA Security Monitor** | ✅ | ❌ | ❌ | ❌ | ❌ |
| **Lacak Pesanan Real-Time (`/track-order`)** | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Edit Profil Saya (`/profile`)** | ✅ | ✅ | ✅ | ✅ | ❌ |

---

## 6. Struktur Database MySQL

NiagaTrack menggunakan **10 tabel utama** beserta tabel infrastruktur Laravel (`sessions`, `cache`, `jobs`) dan **12 MySQL Triggers**:

1. `users` — Akun staf (`admin`, `kasir`, `gudang`, `kurir`) dan status `is_active`.
2. `categories` — Kategori barang.
3. `products` — Master barang, kode `sku`, harga eceran & grosir, `wholesale_min_qty`, `stock`, dan `min_stock_alert`.
4. `shipping_methods` — Pilihan pengiriman toko/kurir/ekspedisi.
5. `transactions` — Induk transaksi POS, pembayaran (`cash`/`transfer`, `paid`/`dp`/`unpaid`/`void`), status order, kurir, dan koordinat GPS terakhir.
6. `transaction_details` — Rincian item transaksi beserta tipe harga (`retail`/`wholesale`).
7. `stock_movements` — Kartu audit mutasi stok (`in`, `out`, `opname`).
8. `order_trackings` — Timeline checkpoint perjalanan paket dan koordinat historis.
9. `system_error_logs` — Log exception aplikasi dan insiden keamanan (`401`/`403`/`419`/`429`).
10. `db_audit_logs` — Rekaman snapshot JSON (`old_values`, `new_values`, `db_user`) dari 12 MySQL Triggers.

---

## 7. Panduan Instalasi Lokal

### Prasyarat
- **PHP >= 8.3** (Direkomendasikan **PHP 8.4**) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`
- **MySQL >= 8.0** (Laragon / XAMPP)
- **Composer >= 2.4** & **Node.js >= 18**

### Langkah Setup

```bash
# 1. Masuk ke direktori proyek
cd NiagaTrack

# 2. Install dependensi PHP & JavaScript
composer install
npm install

# 3. Salin file environment & generate application key
cp .env.example .env
php artisan key:generate
```

Atur konfigurasi database pada `.env`:

```env
APP_NAME="NiagaTrack"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=niagatrack
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
```

Buat database `niagatrack` di MySQL, lalu jalankan migrasi, seeder, dan build frontend:

```bash
# 4. Jalankan migrasi (termasuk 12 MySQL Triggers) & seeder awal
php artisan migrate --seed

# 5. (Opsional) Isi data transaksi 14 hari terakhir untuk grafik dashboard
php artisan db:seed --class=DashboardChartSeeder

# 6. Build aset frontend (Tailwind CSS, Alpine.js, Chart.js, Leaflet)
npm run build

# 7. Jalankan server lokal
php artisan serve
```

> **Catatan PowerShell Windows:** Jika `npm run build` terblokir `ExecutionPolicy`, jalankan `npm.cmd run build`.

---

## 8. Akun Demo & Pengujian

### Kredensial Akun Demo

| Role | Username | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin@niagatrack.local` | `password` |
| **Kasir** | `kasir` | `kasir@niagatrack.local` | `password` |
| **Gudang** | `gudang` | `gudang@niagatrack.local` | `password` |
| **Kurir** | `kurir` | `kurir@niagatrack.local` | `password` |

*(Halaman `/login` menyediakan tombol **Quick Fill** satu klik untuk menguji masing-masing peran.)*

### Menjalankan Automated Tests (PHPUnit)

Pastikan database test (`niagatrack_test` sesuai `phpunit.xml`) tersedia dan MySQL aktif:

```bash
php artisan test
```

---

## 9. Catatan Pengujian GPS di HP (HTTPS)

> [!IMPORTANT]
> Browser modern membatasi akses sensor GPS (`navigator.geolocation`) hanya pada **Secure Contexts** (`http://localhost` / `http://127.0.0.1` atau **HTTPS**).
> Jika membuka aplikasi dari HP kurir melalui IP jaringan lokal (`http://192.168.x.x:8000`), browser akan memblokir izin lokasi GPS. Gunakan **Laragon Share**, **Ngrok** (`ngrok http 8000`), atau **Cloudflare Tunnel** agar HP kurir mengakses melalui URL `https://...`.

---

© 2026 **NiagaTrack** — *Sistem Informasi Penjualan POS, Manajemen Toko Gudang, & Real-Time Courier Tracking Standalone.*
