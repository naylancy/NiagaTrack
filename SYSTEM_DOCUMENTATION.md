# SYSTEM DOCUMENTATION — NiagaTrack (Computer Security & Assurance)

## 1. Ringkasan Sistem
**NiagaTrack** adalah Sistem Informasi Penjualan POS, Manajemen Toko & Gudang, Surat Jalan, serta Pelacakan Kurir Real-Time berbasis **Laravel + MySQL + Blade + Tailwind CSS + Leaflet.js/OpenStreetMap** dengan arsitektur **100% Standalone** (tanpa ketergantungan API pihak ketiga berbayar).

Dokumen ini menjelaskan implementasi modul **CSA (Computer Security & Assurance)** yang mencakup *Error Logging & Security Reporting*, *MySQL Trigger-based Database Audit Logging*, *Role-Based Access Control (RBAC)*, serta hasil verifikasi skenario keamanan.

---

## 2. Arsitektur MVC & Role-Based Access Control (RBAC)

NiagaTrack menerapkan pola **MVC (Model-View-Controller)** dengan kontrol akses berlapis melalui middleware kustom `App\Http\Middleware\CheckRole`:

| Role | Hak Akses Utama | Pembatasan Keamanan |
| :--- | :--- | :--- |
| **Admin** | Dashboard analitik, CRUD Master Kategori/Produk/Metode Kirim, POS, Void Transaksi, Gudang/Opname, Laporan PDF/CSV, Manajemen User, dan **CSA Security Monitor (`/csa-monitor`)**. | Aksi `void` memerlukan pencatatan alasan & rollback stok atomik. |
| **Kasir** | Dashboard ringkas, Katalog Produk (read-only), POS Checkout, Pelunasan DP/Piutang, Cetak Struk, Rekap Shift. | Ditolak (HTTP 403) mengakses edit harga master, void transaksi, modul gudang, manajemen user, & CSA Monitor. |
| **Gudang** | Antrean pemenuhan pesanan, Cetak Surat Jalan (`SJ-YYYYMMDD-XXXX`), Barang Masuk (Inbound), Stok Opname, Kartu Mutasi Stok. | Ditolak (HTTP 403) mengubah harga produk, void transaksi, & CSA Monitor. |
| **Kurir** | Antarmuka tugas pengantaran pribadi, Checklist Muatan Barang, Live GPS Radar, Checkpoint & Penyelesaian Pengiriman. | Ditolak (HTTP 403) mengakses transaksi kurir lain, POS, Gudang, Surat Jalan, & CSA Monitor. |

---

## 3. Strategi Defense-in-Depth

### A. Layer 1 — Network & Transport Layer
- **Arsitektur Standalone:** Tidak ada pengiriman payload sensitif toko/pelanggan ke API pihak ketiga. Peta pelacakan menggunakan Leaflet.js & OpenStreetMap publik; koordinat GPS menggunakan HTML5 Geolocation API bawaan browser.
- **CSRF Protection:** Seluruh form `POST`, `PUT`, dan `DELETE` dilindungi oleh token `@csrf` Laravel (kegagalan token memicu HTTP `419 Page Expired` dan otomatis dicatat ke log keamanan).
- **Session Isolation:** `SESSION_DRIVER=database` menjaga isolasi sesi antar perangkat/pengguna meski login dengan role yang sama secara bersamaan.

### B. Layer 2 — Application Layer
- **Global Exception & Security Reporting (`bootstrap/app.php` & `App\Services\SecurityLogger`):**
  - Setiap unhandled exception dan pelanggaran HTTP (`401`, `403`, `419`, `429`) otomatis tercatat ke:
    1. File log harian **`niagatrack_audit`** (`storage/logs/niagatrack_audit.log`, retensi 30 hari).
    2. Tabel MySQL **`system_error_logs`** lengkap dengan `user_id`, `module`, `severity`, `endpoint`, `method`, `ip_address`, `message`, dan `stack_trace`.
  - Dilengkapi mekanisme *re-entrancy guard* dan blok `try-catch` aman agar kegagalan database tidak memicu *infinite exception loop*.
- **Input Validation & XSS Escaping:**
  - Seluruh input divalidasi melalui kelas `FormRequest` khusus.
  - Seluruh output Blade menggunakan sintaks escaping `{{ ... }}` untuk mencegah eksekusi skrip berbahaya (XSS).
- **Password Security:** Password pengguna di-hash menggunakan **Bcrypt (12 rounds)**.

### C. Layer 3 — Database Layer
- **Anti-SQL Injection:** Seluruh query memakai Eloquent ORM dan parameterized Query Builder.
- **Concurrency & Anti-Stok Minus:** Proses checkout POS, void transaksi, inbound, dan opname dibungkus dalam `DB::transaction()` disertai Pessimistic Row Locking (`Product::lockForUpdate()`).
- **MySQL Trigger Audit Log (`db_audit_logs`):** Audit berjalan langsung di level DBMS sehingga perubahan atau penghapusan data di luar aplikasi (misal lewat SQL client langsung) tetap terekam permanen.

---

## 4. Skema Tabel Audit & Error Log

### A. `system_error_logs`
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint unsigned PK` | Primary key |
| `user_id` | `bigint unsigned nullable FK` | Referensi ke `users.id` (`ON DELETE SET NULL`) |
| `module` | `enum` | `POS`, `WAREHOUSE`, `SURAT_JALAN`, `COURIER`, `AUTH`, `GENERAL` |
| `severity` | `enum` | `INFO`, `WARNING`, `ERROR`, `CRITICAL` |
| `endpoint` | `varchar(500) nullable` | URL endpoint yang diakses |
| `method` | `varchar(15) nullable` | HTTP method (`GET`, `POST`, `PUT`, `DELETE`) |
| `ip_address` | `varchar(45) nullable` | Alamat IP klien |
| `message` | `text` | Ringkasan pesan error atau insiden keamanan |
| `stack_trace` | `longtext nullable` | Jejak stack trace exception |
| `created_at` / `updated_at` | `timestamp` | Waktu pencatatan |

### B. `db_audit_logs`
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint unsigned PK` | Primary key |
| `table_name` | `varchar(100)` | Nama tabel (`products` / `transactions`) |
| `action_type` | `enum` | `INSERT`, `UPDATE`, `DELETE` |
| `record_id` | `bigint unsigned nullable` | Primary key baris yang berubah |
| `old_values` | `json nullable` | Snapshot kolom sebelum perubahan (`JSON_OBJECT`) |
| `new_values` | `json nullable` | Snapshot kolom sesudah perubahan (`JSON_OBJECT`) |
| `db_user` | `varchar(120) nullable` | Identitas user MySQL (`USER()`) |
| `created_at` | `timestamp` | Waktu eksekusi trigger |

---

## 5. Alur Kerja MySQL Triggers

Empat trigger aktif dipasang via migration `2026_12_01_143802_create_csa_audit_triggers.php`:
1. `trg_products_after_update` — Mencatat perubahan `sku`, `name`, `retail_price`, `wholesale_price`, `wholesale_min_qty`, `stock`, dan `min_stock_alert` pada tabel `products`.
2. `trg_products_after_delete` — Mencatat data produk yang dihapus beserta stok terakhirnya.
3. `trg_transactions_after_update` — Mencatat perubahan `courier_id`, `shipping_method_id`, `tracking_number`, `grand_total`, `paid_amount`, `payment_status`, `order_status`, dan `shipping_address` pada tabel `transactions` (POS & Surat Jalan).
4. `trg_transactions_after_delete` — Mencatat data transaksi/Surat Jalan jika terjadi penghapusan record secara langsung.

---

## 6. Skenario Pengujian QA & Keamanan

| ID Uji | Modul | Skenario | Status |
| :--- | :--- | :--- | :--- |
| `NT-01` | POS & Inventory | Validasi Stok Minus & Transaksi POS dengan `DB::transaction` + `lockForUpdate` | PASS |
| `NT-02` | Database Audit | Audit Perubahan Stok, Harga & Surat Jalan via MySQL Trigger (`db_audit_logs`) | PASS |
| `NT-03` | Access Control | Broken Access Control / RBAC pada Surat Jalan & Log Admin (`403 Forbidden`) | PASS |
| `NT-04` | Courier Tracking | Validasi Koordinat GPS & Isolasi Kepemilikan Kurir | PASS |
| `NT-05` | Input Sanitization | Proteksi SQL Injection & XSS pada Form Pencarian & Pengiriman | PASS |
| `NT-06` | Error Reporting | Exception Handling (`APP_DEBUG=false`) & Pencatatan `niagatrack_audit` | PASS |
