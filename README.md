# NiagaTrack — Sistem Informasi Penjualan POS, Manajemen Toko Gudang, & Real-Time Courier Tracking

[![Laravel Version](https://img.shields.io/badge/Laravel-12%2F13-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat&logo=php&logoColor=white)](https://php.net)
[![Database](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat&logo=mysql&logoColor=white)](https://mysql.com)
[![Architecture](https://img.shields.io/badge/Architecture-100%25%20Standalone-10B981?style=flat)](https://github.com)
[![License](https://img.shields.io/badge/License-Proprietary-0F172A?style=flat)](LICENSE)

**NiagaTrack** adalah aplikasi web manajemen perdagangan terintegrasi berbasis **Laravel** dan **MySQL** yang mencakup penjualan kasir (Point of Sale), multi-tier pricing grosir & eceran, kontrol inventaris gudang (Inbound & Opname fisik), pencetakan Surat Jalan resmi (*Delivery Order*), serta pelacakan kurir secara langsung (*Real-Time GPS Tracking*).

Aplikasi ini mengadopsi arsitektur **100% Standalone**, di mana seluruh modul berjalan mandiri tanpa ketergantungan pada API berbayar pihak ketiga, tanpa Google Maps API key, tanpa payment gateway eksternal, tanpa API ongkos kirim, dan tanpa OAuth.

---

## DAFTAR ISI
1. [Gambaran Umum & Arsitektur Standalone](#1-gambaran-umum--arsitektur-standalone)
2. [Fitur UI/UX, Dual-Theme, & Analitik Interaktif](#2-fitur-uiux-dual-theme--analitik-interaktif)
3. [Alur Kerja Operasional Sistem (End-to-End Workflow)](#3-alur-kerja-operasional-sistem-end-to-end-workflow)
4. [Matriks Hak Akses Pengguna (Role Permissions Matrix)](#4-matriks-hak-akses-pengguna-role-permissions-matrix)
5. [Skema Database & Relasi Tabel MySQL](#5-skema-database--relasi-tabel-mysql)
6. [Panduan Instalasi & Menjalankan Aplikasi](#6-panduan-instalasi--menjalankan-aplikasi)
7. [Tabel Kredensial Akun Demo](#7-tabel-kredensial-akun-demo)
8. [Catatan Teknis Pengujian GPS Geolocation pada Perangkat HP / Laptop](#8-catatan-teknis-pengujian-gps-geolocation-pada-perangkat-hp--laptop)

---

## 1. GAMBARAN UMUM & ARSITEKTUR STANDALONE

Di dunia ritel dan grosir skala menengah ke atas, biaya langganan API berbayar (seperti Google Maps Platform, Payment Gateway fee per transaksi, dan layanan SMS/OTP) dapat menjadi beban biaya rutin yang signifikan. **NiagaTrack** dirancang sebagai solusi mandiri yang menekan biaya operasional hingga titik nol:

- **Pelacakan Posisi Kurir Gratis:** Memanfaatkan standar **W3C HTML5 Geolocation API** (`navigator.geolocation.watchPosition()`) bawaan browser smartphone kurir untuk membaca sensor GPS perangkat dan memancarkannya via AJAX ke backend Laravel.
- **Visualisasi Peta Satelit Interaktif:** Menampilkan koordinat pergerakan kurir menggunakan **Leaflet.js** dan peta **OpenStreetMap (OSM)** tanpa perlu registrasi kartu kredit atau API key.
- **Pencatatan Keuangan & Arus Kas Internal:** Mendukung pencatatan pembayaran Tunai (*Cash*) dengan kalkulator kembalian instan, pembayaran Transfer Bank manual, penanganan Uang Muka (*DP*), serta piutang tempo.
- **Export Data Native:** Ekspor data penjualan format CSV/Excel dibuat secara murni menggunakan native PHP stream (`fopen('php://output', 'w')`) dengan penambahan UTF-8 BOM (`\xEF\xBB\xBF`) agar tabel terbaca rapi di Microsoft Excel tanpa library tambahan.

---

## 2. FITUR UI/UX, DUAL-THEME, & ANALITIK INTERAKTIF

Tampilan antarmuka NiagaTrack menerapkan desain operasional modern bertema **Modern Industrial Slate & Emerald**:

### A. Persistent Layout Shell
- **Fixed Left Sidebar (`w-64`, `fixed inset-y-0 left-0`):** Menampilkan identitas brand **NiagaTrack**, profil pengguna yang aktif, status peran (*role badge*), menu navigasi role-based, tombol toggle tema, dan tombol keluar.
- **Fixed Bottom Footer (`fixed bottom-0 right-0 left-64`):** Menampilkan copyright `© 2026 NiagaTrack — v1.0`, indikator denyut server standalone engine aktif, dan tanggal hari ini dalam format Bahasa Indonesia.
- **Main Working Area:** Dilengkapi margin kiri dan padding bawah (`pb-16`) yang terukur agar seluruh konten, grafik, dan tabel tidak terhalang oleh floating bar.

### B. Palet Dual-Theme (Light & Dark Mode)
Perpindahan tema dikendalikan oleh Alpine.js yang tersinkronisasi dengan `localStorage` (`niagatrack_theme`), dilengkapi script inisialisasi anti-flicker pada elemen `<head>`:
- **Light Mode:**
  - Sidebar: `#0F172A` (Deep Slate Navy) dengan menu aktif `#10B981` (Emerald Teal).
  - Main Background: `#F8FAFC` (Cool Off-White).
  - Surface Card/Table: `#FFFFFF` dengan border `#E2E8F0` dan teks `#1E293B`.
  - Footer: `#F1F5F9` dengan border atas `#CBD5E1`.
- **Dark Mode (`class="dark"`):**
  - Sidebar: `#090D16` (Obsidian Slate) dengan border `#1E293B` dan menu aktif `#10B981`.
  - Main Background: `#0B1120` (Deep Midnight Slate).
  - Surface Card/Table: `#111827` (Dark Charcoal) dengan border `#1F2937` dan teks `#F1F5F9`.
  - Footer: `#0F172A` dengan border atas `#1E293B`.

### C. Visualisasi Tren Penjualan Harian (Chart.js)
- **Mode Bar vs Line:** Pengguna dapat beralih antara grafik batang (*Bar Chart*) dan grafik kurva luasan (*Line Chart*) dengan gradien Emerald (`#10B981`).
- **Rentang Waktu Dinamis:** Pilihan rentang 7 Hari atau 14 Hari terakhir yang dimuat secara asinkronus via endpoint `/api/dashboard/sales-chart`.
- **Adaptive Theme Sync:** Garis grid (`grid.color`), warna sumbu (`ticks.color`), dan latar tooltip bereaksi dan ter-update secara otomatis saat pengguna menekan switch Light / Dark Mode tanpa me-reload browser.

---

## 3. ALUR KERJA OPERASIONAL SISTEM (END-TO-END WORKFLOW)

```
[ PENGADAAN BARANG ]
        │
        ▼
Stok Masuk (Inbound) / Penyesuaian Opname Fisik
        │
        ├───────────────────────────────────────────────────────┐
        ▼                                                       ▼
[ PENJUALAN KASIR (POS) ]                               [ GUDANG LOGISTIK ]
  - Kasir memilih barang                                  - Status: Pending
  - Auto-Tier: Qty >= Min Grosir ──► Harga Grosir Aktif   - Gudang proses: Packing
  - Pembayaran: Lunas / DP / Piutang                      - Cetak Surat Jalan (DO)
  - Otomatis potong stok & log kartu stok                 - Tugaskan Kurir Internal
        │                                                       │
        └──────────────────────────┬────────────────────────────┘
                                   │
                                   ▼
                        [ PENGIRIMAN & GPS RADAR ]
                          - Status: Shipped
                          - Kurir menyalakan Live GPS Radar
                          - Sinyal GPS dikirim ke server
                          - Pembeli lacak di /track-order
                          - Kurir selesaikan pesanan: Completed
                                   │
                                   ▼
                        [ KEUANGAN & AUDIT ]
                          - Pelunasan Piutang / DP
                          - Void Transaksi (Admin Only)
                          - Export Laporan CSV & Cetak PDF
```

### 1. Alur Pengadaan Stok Masuk (*Inbound*) & Stok Opname
1. Petugas gudang membuka modul **Barang Masuk (Inbound)** saat kiriman supplier tiba.
2. Memasukkan SKU produk, jumlah barang masuk, dan nomor surat jalan supplier.
3. Database menjalankan `DB::transaction` untuk menambah `products.stock` dan menerbitkan audit log pada tabel `stock_movements` (tipe `in`).
4. Jika terjadi ketidaksesuaian jumlah riil di rak, petugas menggunakan modul **Stok Opname** untuk mencatat jumlah fisik hasil perhitungan riil beserta alasan selisihnya (tipe `opname`).

### 2. Alur Transaksi Kasir POS (*Auto-Tier Pricing*)
1. Kasir memilih produk dari kartu katalog atau melalui live search SKU/nama.
2. **Auto-Tier Pricing:** Saat kuantiti item di keranjang mencapai `wholesale_min_qty`, harga satuan otomatis berubah menjadi `wholesale_price` disertai badge hijau *Grosir*.
3. Kasir mengisi identitas pembeli, metode pengiriman (Ambil di Toko / Kurir Internal / Ekspedisi), ongkos kirim manual, diskon, dan metode bayar (Tunai dengan kalkulator kembalian otomatis / Transfer Bank).
4. Status pembayaran dapat ditentukan:
   - **Lunas (`paid`):** Uang diterima penuh sesuai grand total.
   - **Uang Muka (`dp`):** Pembeli membayar sejumlah DP; sisa pembayaran dicatat sebagai saldo piutang.
   - **Belum Bayar (`unpaid`):** Pembelian sistem tempo; total tagihan menjadi piutang.
5. Saat checkout dieksekusi:
   - Invoice unik berformat `INV-YYYYMMDD-XXXX` diterbitkan.
   - Stok fisik dikurangi secara otomatis dengan penguncian baris (`lockForUpdate`).
   - Log mutasi keluar (`type = 'out'`) dicatat ke `stock_movements`.
   - Log timeline pelacakan pertama *"Pesanan Dibuat"* otomatis dibuat pada `order_trackings`.
   - Kasir diarahkan ke halaman **Cetak Struk / Invoice** berkop NiagaTrack siap cetak.

### 3. Alur Pemenuhan Pesanan Gudang & Cetak Surat Jalan
1. Pesanan yang memerlukan pengiriman masuk ke antrean **Antrean Pemenuhan Gudang** berstatus `pending`.
2. Petugas gudang menekan tombol *"Mulai Kemas di Gudang"* (mengubah status menjadi `packing` dan mencatat timeline tracking).
3. Staf mencetak dokumen fisik **Surat Jalan Gudang (Delivery Order)** melalui rute `/warehouse/orders/{id}/delivery-order`.
   - **Format Nomor:** `SJ-YYYYMMDD-XXXX` (dikonversi dinamis dari nomor `INV-...`).
   - **Fitur Khusus:** Memuat identitas penerima, alamat pengiriman, tabel barang lengkap dengan kuantiti dan kotak checklist fisik `[ ]`, **100% bebas dari nominal harga**, serta 3 kolom tanda tangan resmi (**Bagian Gudang**, **Kurir**, dan **Penerima**).
4. Staf gudang menugaskan kurir internal (`courier_id`) atau menginput nomor resi ekspedisi luar, lalu memberangkatkan pesanan (`shipped`).

### 4. Alur Pelacakan Real-Time Kurir & Checkpoint
1. Kurir membuka antarmuka mobile **Tugas Pengiriman & GPS** (`/courier/tasks`) pada smartphone.
2. Kurir menyalakan tombol toggle **"Mulai Live Tracking GPS"**.
3. JavaScript mengaktifkan `navigator.geolocation.watchPosition()` untuk memancarkan koordinat lintang & bujur (`lat`, `lng`) terkini ke endpoint `POST /courier/update-location`.
4. Kurir dapat menekan tombol status kilat (seperti *"Kurir Menuju Lokasi"*, *"Tertahan Kemacetan"*, *"Kurir Sampai di Lokasi"*).
5. Pembeli maupun manajer toko dapat memantau pergerakan kurir secara publik pada rute `/track-order` cukup dengan memasukkan Nomor Invoice. Halaman ini melakukan auto-polling tiap 6 detik dan memperbarui pin kurir yang berdenyut (*pulsing marker*) di peta OpenStreetMap.
6. Setelah barang diserahterimakan, kurir menekan *"Selesaikan Pengiriman"*, mengisi nama/catatan penerima, dan pesanan ditandai sebagai `completed`.

### 5. Alur Pembatalan (*Void*), Pelunasan Piutang, & Laporan Keuangan
- **Pelunasan Piutang / DP:** Kasir atau Admin dapat membuka transaksi berstatus `dp` atau `unpaid`, memasukkan nominal uang yang disetorkan pembeli, dan status pembayaran otomatis diperbarui menjadi `paid` begitu saldo piutang habis.
- **Void Transaksi (Admin Only):** Jika terjadi kekeliruan fatal atau pembatalan sepihak oleh pembeli, Administrator memiliki wewenang khusus untuk melakukan *Void*. Sistem secara atomik mengembalikan seluruh stok barang ke gudang, mencatat log mutasi `VOID-INV-...`, menandai transaksi sebagai `void`, dan membatalkan pesanan.
- **Export CSV Native:** Administrator dapat mengunduh seluruh data penjualan dengan filter rentang tanggal ke dalam berkas CSV berstandar Excel (`Laporan_Penjualan_NiagaTrack_YYYY-MM-DD.csv`).
- **Cetak Laporan PDF:** Menghasilkan dokumen formal cetak A4 berorientasi *Landscape* dengan kop resmi NiagaTrack dan lembar pengesahan tanda tangan ganda.

---

## 4. MATRIKS HAK AKSES PENGGUNA (ROLE PERMISSIONS MATRIX)

| Modul & Fitur | Admin | Kasir | Gudang | Kurir |
| :--- | :---: | :---: | :---: | :---: |
| **Dashboard Analitik & Grafik Penjualan** | ✅ Penuh | ✅ Ringkas | ❌ | ❌ |
| **Katalog Produk (Melihat Daftar & Stok)** | ✅ | ✅ | ✅ | ❌ |
| **Master Produk (Tambah, Edit, Hapus, Ubah Harga)** | ✅ | ❌ | ❌ | ❌ |
| **Master Kategori & Metode Pengiriman** | ✅ | ❌ | ❌ | ❌ |
| **Kasir Point of Sale (POS Checkout)** | ✅ | ✅ | ❌ | ❌ |
| **Cetak Struk / Faktur Kasir** | ✅ | ✅ | ✅ | ❌ |
| **Rekap Shift Operasional Kasir** | ✅ | ✅ | ❌ | ❌ |
| **Pencatatan Pelunasan Piutang / Uang Muka** | ✅ | ✅ | ❌ | ❌ |
| **Pembatalan / Validasi Void Transaksi** | ✅ | ❌ | ❌ | ❌ |
| **Antrean Pemenuhan Pesanan (Packing & Kirim)** | ✅ | ❌ | ✅ | ❌ |
| **Cetak Surat Jalan Gudang (Delivery Order)** | ✅ | ❌ | ✅ | ❌ |
| **Input Barang Masuk (Inbound) & Stok Opname** | ✅ | ❌ | ✅ | ❌ |
| **Kartu Mutasi Stok (Stock Movements Audit)** | ✅ | ❌ | ✅ | ❌ |
| **Antarmuka Tugas Pengiriman Saya (Mobile)** | ✅ | ❌ | ❌ | ✅ |
| **Pemancar Live GPS Radar (HTML5 Geolocation)** | ✅ | ❌ | ❌ | ✅ |
| **Update Checkpoint Perjalanan & Selesaikan Order** | ✅ | ❌ | ❌ | ✅ |
| **Lacak Pesanan Publik (Peta Leaflet & Timeline)** | ✅ Publik | ✅ Publik | ✅ Publik | ✅ Publik |
| **Laporan Keuangan, Export CSV, & Print Dokumen** | ✅ | ❌ | ❌ | ❌ |
| **Manajemen Pengguna & Kontrol Status Akun** | ✅ | ❌ | ❌ | ❌ |

---

## 5. SKEMA DATABASE & RELASI TABEL MYSQL

Sistem ini didukung oleh 8 tabel database utama MySQL dengan relasi Eloquent yang ketat:

1. **`users`:** Menyimpan akun pengguna, password terenkripsi bcrypt, status aktif (`is_active`), dan hak akses (`role: 'admin', 'kasir', 'gudang', 'kurir'`).
2. **`categories`:** Klasifikasi kelompok barang (misal: Sembako & Kebutuhan Pokok, Minuman Kemasan, dll.).
3. **`products`:** Master data produk yang memuat `category_id`, kode `sku` unik, satuan (`unit`), harga eceran (`retail_price`), harga grosir (`wholesale_price`), batas minimal kuantiti grosir (`wholesale_min_qty`), stok fisik saat ini (`stock`), dan ambang peringatan stok menipis (`min_stock_alert`).
4. **`shipping_methods`:** Pilihan logistik toko (Ambil di Toko, Kurir Internal NiagaTrack, Ekspedisi Luar Kota).
5. **`transactions`:** Tabel induk penjualan yang mencatat `invoice_number` (`INV-YYYYMMDD-XXXX`), `user_id` (kasir), `courier_id` (kurir yang ditugaskan), identitas penerima, alamat kirim, ongkos kirim, nomor resi, koordinat GPS terakhir (`current_lat`, `current_lng`), kalkulasi total, metode pembayaran (`cash`/`transfer`), status pembayaran (`paid`/`dp`/`unpaid`/`void`), dan status pemenuhan pesanan (`pending`/`packing`/`shipped`/`completed`/`cancelled`).
6. **`transaction_details`:** Rincian barang yang dibeli per transaksi, mencatat `product_id`, `qty`, tipe harga yang diterapkan (`retail` atau `wholesale`), harga satuan, dan subtotal.
7. **`stock_movements`:** Buku pembantu mutasi fisik stok barang (audit trail). Mencatat jenis pergerakan (`in`, `out`, `opname`), kuantiti selisih (`qty_change`), stok sebelum (`stock_before`), stok sesudah (`stock_after`), kode referensi invoice/inbound, dan nama petugas pencatat.
8. **`order_trackings`:** Log perjalanan paket gaya Shopee. Mencatat tahapan status (`status_title`), uraian peristiwa (`description`), koordinat geografis lintang bujur kurir pada saat checkpoint dibuat, serta timestamp waktu kejadian.

---

## 6. PANDUAN INSTALASI & MENJALANKAN APLIKASI

### Prasyarat Sistem
- PHP >= 8.2 (Direkomendasikan PHP 8.4) dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`.
- MySQL Server >= 8.0 (Bawaan Laragon / XAMPP).
- Composer >= 2.4.
- Node.js >= 18 & NPM.

### Langkah Instalasi

1. **Buka Direktori Proyek:**
   ```bash
   cd c:\laragon\www\NiagaTrack
   ```

2. **Salin & Konfigurasi File Environment (`.env`):**
   Pastikan pengaturan basis data mengarah ke database MySQL `niagatrack`:
   ```env
   APP_NAME="NiagaTrack"
   APP_ENV=local
   APP_KEY=base64:KgnZIX/RAd0jo6GeKh5w6PeeWH5BKX6lvH7pXbpy1KY=
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=niagatrack
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Buat Database MySQL:**
   Buka terminal atau MySQL client:
   ```sql
   CREATE DATABASE IF NOT EXISTS niagatrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Jalankan Migrasi & Database Seeder:**
   Perintah ini akan membuat 8 tabel sistem dan mengisinya dengan data dummy pengguna, master produk grosir, riwayat pesanan 14 hari terakhir, dan log tracking:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Build Aset Frontend (Tailwind CSS, Alpine.js, Chart.js, Leaflet):**
   ```bash
   npm run build
   ```

6. **Jalankan Web Server Lokal:**
   ```bash
   php artisan serve
   ```
   Aplikasi kini dapat diakses melalui peramban web di alamat: `http://localhost:8000` atau melalui virtual host Laragon di `http://niagatrack.test`.

7. **Menjalankan Pengujian Otomatis (PHPUnit Feature Tests):**
   ```bash
   php artisan test
   ```

---

## 7. TABEL KREDENSIAL AKUN DEMO

Aplikasi telah dilengkapi akun demo siap pakai untuk menguji keempat peran pengguna secara langsung:

| Peran (Role) | Username | Alamat Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin@niagatrack.local` | `password` | Akses penuh: Analitik, Master Data, Validasi Void, Laporan CSV/PDF, Manajemen User |
| **Kasir Toko** | `kasir` | `kasir@niagatrack.local` | `password` | Kasir POS, Auto-Tier Grosir, Update Pembayaran / Pelunasan, Rekap Shift Harian |
| **Staf Gudang** | `gudang` | `gudang@niagatrack.local` | `password` | Antrean Packing, Cetak Surat Jalan (DO Tanpa Harga), Inbound Stok, Stok Opname |
| **Kurir Internal** | `kurir` | `kurir@niagatrack.local` | `password` | Antarmuka Mobile, Pemancar Live GPS Radar, Checkpoint Status, Selesaikan Order |

> **Catatan Pengujian Kasir:** Di halaman login telah disediakan tombol kartu kilat (*Quick Fill Card*) untuk masing-masing role agar tester dapat mengisi kredensial dengan satu kali klik.

---

## 8. CATATAN TEKNIS PENGUJIAN GPS GEOLOCATION PADA PERANGKAT HP / LAPTOP

> [!IMPORTANT]
> ### ⚠️ Kebijakan Keamanan Browser Mengenai Akses GPS (HTML5 Geolocation)
> 
> Fitur pelacakan kurir NiagaTrack menggunakan fungsi native browser:
> ```javascript
> navigator.geolocation.watchPosition(successCallback, errorCallback, options);
> ```
> Sesuai standar keamanan konsorsium W3C dan browser modern (Google Chrome, Safari iOS, Mozilla Firefox, Microsoft Edge), akses sensor lokasi **hanya diizinkan pada Secure Contexts**, yaitu:
> 
> 1. **Localhost:** Diakses langsung pada mesin lokal via `http://localhost:8000` atau `http://127.0.0.1:8000`.
> 2. **Protokol HTTPS:** Jika aplikasi diakses dari perangkat smartphone (HP Kurir) melalui jaringan Wi-Fi lokal (misal: `http://192.168.1.xxx:8000`), **browser di HP akan otomatis memblokir permintaan izin lokasi GPS** karena koneksi HTTP non-localhost dianggap tidak aman (*Insecure Origin*).
> 
> **Solusi untuk Pengujian Kurir Menggunakan HP Asli:**
> - Gunakan fitur **Laragon Share** (didukung oleh Ngrok) atau **Cloudflare Tunnel**:
>   ```bash
>   ngrok http 8000
>   ```
> - Buka URL HTTPS publik yang dihasilkan Ngrok (misal: `https://xxxx.ngrok-free.app/login`) pada browser HP kurir.
> - Dengan protokol **HTTPS**, browser smartphone akan memunculkan dialog pop-up resmi *"Izinkan NiagaTrack mengakses lokasi perangkat Anda?"*. Begitu disetujui, radar GPS kurir akan langsung aktif dan memancarkan koordinat secara real-time ke database toko!

---

© 2026 **NiagaTrack** — *Sistem Informasi Penjualan POS, Manajemen Toko Gudang, & Real-Time Courier Tracking Standalone*.
Dibuat dengan standar performa tinggi, kebersihan arsitektur MVC Laravel, dan integritas transaksi finansial.
#   N i a g a T r a c k  
 