<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\OrderTracking;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. SEED USERS (Admin, Kasir, Gudang, Kurir)
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Utama NiagaTrack',
                'email' => 'admin@niagatrack.local',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $kasir = User::firstOrCreate(
            ['username' => 'kasir'],
            [
                'name' => 'Kasir Operasional Toko',
                'email' => 'kasir@niagatrack.local',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'is_active' => true,
            ]
        );

        $gudang = User::firstOrCreate(
            ['username' => 'gudang'],
            [
                'name' => 'Staf Gudang & Logistik',
                'email' => 'gudang@niagatrack.local',
                'password' => Hash::make('password'),
                'role' => 'gudang',
                'is_active' => true,
            ]
        );

        $kurir = User::firstOrCreate(
            ['username' => 'kurir'],
            [
                'name' => 'Budi Kurir Cepat',
                'email' => 'kurir@niagatrack.local',
                'password' => Hash::make('password'),
                'role' => 'kurir',
                'is_active' => true,
            ]
        );

        $kurir2 = User::firstOrCreate(
            ['username' => 'kurir2'],
            [
                'name' => 'Joko Kurir Kilat',
                'email' => 'kurir2@niagatrack.local',
                'password' => Hash::make('password'),
                'role' => 'kurir',
                'is_active' => true,
            ]
        );

        // 2. SEED SHIPPING METHODS
        $methodToko = ShippingMethod::firstOrCreate(
            ['name' => 'Ambil di Toko'],
            ['is_active' => true]
        );

        $methodKurir = ShippingMethod::firstOrCreate(
            ['name' => 'Kurir Internal NiagaTrack'],
            ['is_active' => true]
        );

        $methodEkspedisi = ShippingMethod::firstOrCreate(
            ['name' => 'Ekspedisi Luar Kota (JNE/J&T/SiCepat)'],
            ['is_active' => true]
        );

        // 3. SEED CATEGORIES
        $catSembako = Category::firstOrCreate(['name' => 'Sembako & Kebutuhan Pokok'], ['description' => 'Beras, minyak, gula, dan bahan pangan pokok']);
        $catMinuman = Category::firstOrCreate(['name' => 'Minuman Kemasan & Botol'], ['description' => 'Aneka minuman segar, jus, teh, dan air mineral karton']);
        $catMakanan = Category::firstOrCreate(['name' => 'Makanan Ringan & Snack'], ['description' => 'Biskuit, keripik, mie instan, dan jajanan']);
        $catRumah = Category::firstOrCreate(['name' => 'Perlengkapan Rumah Tangga'], ['description' => 'Sabun cuci, pembersih lantai, dan deterjen']);
        $catUsaha = Category::firstOrCreate(['name' => 'ATK & Perlengkapan Usaha'], ['description' => 'Kertas, lakban, plastik kemasan, dan alat tulis']);

        // 4. SEED PRODUCTS
        $productData = [
            [
                'category_id' => $catSembako->id,
                'sku' => 'SMB-BRS-001',
                'name' => 'Beras Premium Raja Platinum 5kg',
                'unit' => 'sak',
                'retail_price' => 74000,
                'wholesale_price' => 69000,
                'wholesale_min_qty' => 5,
                'stock' => 50,
                'min_stock_alert' => 10,
            ],
            [
                'category_id' => $catSembako->id,
                'sku' => 'SMB-MYK-002',
                'name' => 'Minyak Goreng Filma Pouch 2L',
                'unit' => 'pouch',
                'retail_price' => 38500,
                'wholesale_price' => 35000,
                'wholesale_min_qty' => 6,
                'stock' => 75,
                'min_stock_alert' => 15,
            ],
            [
                'category_id' => $catSembako->id,
                'sku' => 'SMB-GLA-003',
                'name' => 'Gula Pasir Gulaku Tebu Murni 1kg',
                'unit' => 'bks',
                'retail_price' => 17500,
                'wholesale_price' => 16200,
                'wholesale_min_qty' => 10,
                'stock' => 60,
                'min_stock_alert' => 12,
            ],
            [
                'category_id' => $catSembako->id,
                'sku' => 'SMB-TRG-004',
                'name' => 'Tepung Terigu Segitiga Biru 1kg',
                'unit' => 'bks',
                'retail_price' => 13000,
                'wholesale_price' => 11900,
                'wholesale_min_qty' => 10,
                'stock' => 45,
                'min_stock_alert' => 10,
            ],
            [
                'category_id' => $catMinuman->id,
                'sku' => 'MNM-KOP-005',
                'name' => 'Kopi Kapal Api Special Mix (10 Renceng)',
                'unit' => 'pak',
                'retail_price' => 145000,
                'wholesale_price' => 135000,
                'wholesale_min_qty' => 3,
                'stock' => 28,
                'min_stock_alert' => 8,
            ],
            [
                'category_id' => $catMinuman->id,
                'sku' => 'MNM-THB-006',
                'name' => 'Teh Botol Sosro Kotak 250ml Dus (24 pcs)',
                'unit' => 'dus',
                'retail_price' => 68000,
                'wholesale_price' => 62500,
                'wholesale_min_qty' => 5,
                'stock' => 32,
                'min_stock_alert' => 5,
            ],
            [
                'category_id' => $catMinuman->id,
                'sku' => 'MNM-AQU-007',
                'name' => 'Air Mineral Le Minerale 600ml Dus (24 btl)',
                'unit' => 'dus',
                'retail_price' => 46000,
                'wholesale_price' => 42000,
                'wholesale_min_qty' => 5,
                'stock' => 40,
                'min_stock_alert' => 10,
            ],
            [
                'category_id' => $catMinuman->id,
                'sku' => 'MNM-COK-008',
                'name' => 'Coca-Cola Can Sleek 330ml Dus (24 kaleng)',
                'unit' => 'dus',
                'retail_price' => 125000,
                'wholesale_price' => 118000,
                'wholesale_min_qty' => 3,
                'stock' => 3, // LOW STOCK
                'min_stock_alert' => 6,
            ],
            [
                'category_id' => $catMakanan->id,
                'sku' => 'MKN-IDM-009',
                'name' => 'Indomie Mi Goreng Spesial Dus (40 bks)',
                'unit' => 'dus',
                'retail_price' => 116000,
                'wholesale_price' => 109000,
                'wholesale_min_qty' => 5,
                'stock' => 40,
                'min_stock_alert' => 8,
            ],
            [
                'category_id' => $catMakanan->id,
                'sku' => 'MKN-CHT-010',
                'name' => 'Chitato Sapi Panggang 68g Dus (30 bks)',
                'unit' => 'dus',
                'retail_price' => 145000,
                'wholesale_price' => 136000,
                'wholesale_min_qty' => 3,
                'stock' => 4, // LOW STOCK
                'min_stock_alert' => 8,
            ],
            [
                'category_id' => $catRumah->id,
                'sku' => 'RMH-SUN-011',
                'name' => 'Sabun Cuci Piring Sunlight Lime 750ml',
                'unit' => 'pouch',
                'retail_price' => 16500,
                'wholesale_price' => 14800,
                'wholesale_min_qty' => 12,
                'stock' => 55,
                'min_stock_alert' => 10,
            ],
            [
                'category_id' => $catRumah->id,
                'sku' => 'RMH-RNS-012',
                'name' => 'Deterjen Rinso Matic Front Load 1.8kg',
                'unit' => 'bks',
                'retail_price' => 49500,
                'wholesale_price' => 44500,
                'wholesale_min_qty' => 4,
                'stock' => 2, // LOW STOCK
                'min_stock_alert' => 5,
            ],
            [
                'category_id' => $catUsaha->id,
                'sku' => 'ATK-HVS-013',
                'name' => 'Kertas HVS PaperOne A4 75gr Box (5 Rim)',
                'unit' => 'box',
                'retail_price' => 245000,
                'wholesale_price' => 225000,
                'wholesale_min_qty' => 2,
                'stock' => 18,
                'min_stock_alert' => 5,
            ],
        ];

        $createdProducts = [];
        foreach ($productData as $item) {
            $prod = Product::firstOrCreate(
                ['sku' => $item['sku']],
                $item
            );
            $createdProducts[] = $prod;

            // Initial stock movement
            StockMovement::firstOrCreate(
                [
                    'product_id' => $prod->id,
                    'reference_code' => 'INB-INIT-'.$prod->sku,
                ],
                [
                    'user_id' => $gudang->id,
                    'type' => 'in',
                    'qty_change' => $prod->stock,
                    'stock_before' => 0,
                    'stock_after' => $prod->stock,
                    'reference_code' => 'INB-INIT-'.$prod->sku,
                    'notes' => 'Stok awal setup gudang NiagaTrack',
                    'created_at' => Carbon::now()->subDays(15),
                    'updated_at' => Carbon::now()->subDays(15),
                ]
            );
        }

        // 5. SEED TRANSACTIONS SPANNING THE LAST 14 DAYS
        $dummyOrders = [
            // Shipped order with live GPS tracking for Kurir demonstration!
            [
                'days_ago' => 0,
                'inv_suffix' => '0001',
                'cust' => 'Toko Kelontong Berkah Mandiri',
                'phone' => '081298765432',
                'address' => 'Jl. Tebet Raya No. 45, Tebet Timur, Jakarta Selatan',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 15000,
                'courier_id' => $kurir->id,
                'tracking_num' => 'NT-EXP-20261113-01',
                'current_lat' => -6.225588,
                'current_lng' => 106.855210,
                'order_status' => 'shipped',
                'pay_method' => 'cash',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 0, 'qty' => 6], // Wholesale
                    ['prod_idx' => 1, 'qty' => 12], // Wholesale
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan diterima oleh kasir NiagaTrack', 'lat' => null, 'lng' => null, 'hours_ago' => 4],
                    ['status' => 'Sedang Dikemas di Gudang', 'desc' => 'Barang selesai dicek dan dikemas oleh staf gudang', 'lat' => null, 'lng' => null, 'hours_ago' => 3],
                    ['status' => 'Diserahkan ke Kurir', 'desc' => 'Paket dan Surat Jalan diserahkan kepada Kurir Budi', 'lat' => -6.208763, 'lng' => 106.845599, 'hours_ago' => 2],
                    ['status' => 'Kurir Dalam Perjalanan', 'desc' => 'Kurir sedang meluncur ke alamat penerima di Tebet', 'lat' => -6.225588, 'lng' => 106.855210, 'hours_ago' => 1],
                ],
            ],
            // Another active order - Packing in warehouse
            [
                'days_ago' => 0,
                'inv_suffix' => '0002',
                'cust' => 'Ibu Siti Rahmawati',
                'phone' => '085712349988',
                'address' => 'Komplek Permata Hijau Blok C No. 12, Kebayoran Lama, Jakarta',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 20000,
                'courier_id' => $kurir2->id,
                'tracking_num' => 'NT-EXP-20261113-02',
                'current_lat' => null,
                'current_lng' => null,
                'order_status' => 'packing',
                'pay_method' => 'transfer',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 8, 'qty' => 2], // Retail Indomie dus
                    ['prod_idx' => 5, 'qty' => 5], // Wholesale Teh Botol dus
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan berhasil diverifikasi kasir', 'lat' => null, 'lng' => null, 'hours_ago' => 2],
                    ['status' => 'Sedang Dikemas di Gudang', 'desc' => 'Petugas gudang mencetak Surat Jalan dan menyiapkan paket', 'lat' => null, 'lng' => null, 'hours_ago' => 1],
                ],
            ],
            // Pending order waiting for warehouse confirmation
            [
                'days_ago' => 0,
                'inv_suffix' => '0003',
                'cust' => 'Bapak Hendra Wijaya (Warung Kopi Jaya)',
                'phone' => '087890123456',
                'address' => 'Jl. Panglima Polim Raya No. 88, Melawai, Kebayoran Baru',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 15000,
                'courier_id' => null,
                'tracking_num' => null,
                'current_lat' => null,
                'current_lng' => null,
                'order_status' => 'pending',
                'pay_method' => 'transfer',
                'pay_status' => 'dp', // DP status to test piutang!
                'dp_paid' => 300000,
                'items' => [
                    ['prod_idx' => 4, 'qty' => 3], // Kopi wholesale
                    ['prod_idx' => 2, 'qty' => 10], // Gula wholesale
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan terdaftar dengan pembayaran DP. Menunggu persiapan gudang.', 'lat' => null, 'lng' => null, 'hours_ago' => 3],
                ],
            ],
            // In-store pickup completed today
            [
                'days_ago' => 0,
                'inv_suffix' => '0004',
                'cust' => 'Andi Saputra (Walk-in)',
                'phone' => '081344556677',
                'address' => 'Ambil langsung di Counter POS Toko NiagaTrack',
                'method_id' => $methodToko->id,
                'shipping_cost' => 0,
                'courier_id' => null,
                'tracking_num' => null,
                'current_lat' => null,
                'current_lng' => null,
                'order_status' => 'completed',
                'pay_method' => 'cash',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 3, 'qty' => 2], // Retail
                    ['prod_idx' => 10, 'qty' => 2], // Retail
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Kasir membuat struk pesanan langsung', 'lat' => null, 'lng' => null, 'hours_ago' => 5],
                    ['status' => 'Pesanan Selesai', 'desc' => 'Barang langsung diserahkan kepada pembeli di kasir', 'lat' => null, 'lng' => null, 'hours_ago' => 5],
                ],
            ],
            // Unpaid wholesale order from yesterday
            [
                'days_ago' => 1,
                'inv_suffix' => '0005',
                'cust' => 'Kantin Sehat Karyawan Sudirman',
                'phone' => '082165437890',
                'address' => 'Gedung Wisma Niaga Lt. B1, Jl. Jend Sudirman Kav 21',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 25000,
                'courier_id' => $kurir->id,
                'tracking_num' => 'NT-EXP-20261112-05',
                'current_lat' => null,
                'current_lng' => null,
                'order_status' => 'packing',
                'pay_method' => 'transfer',
                'pay_status' => 'unpaid', // Unpaid to test piutang filter!
                'items' => [
                    ['prod_idx' => 6, 'qty' => 10], // Dus aqua wholesale
                    ['prod_idx' => 8, 'qty' => 5], // Indomie wholesale
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan grosir dibuat dengan sistem tempo / jatuh tempo', 'lat' => null, 'lng' => null, 'hours_ago' => 26],
                ],
            ],
            // Historical Completed Orders over past 14 days
            [
                'days_ago' => 2,
                'inv_suffix' => '0006',
                'cust' => 'Minimarket Barokah Cilandak',
                'phone' => '081211223344',
                'address' => 'Jl. Cilandak KKO No. 19, Pasar Minggu, Jaksel',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 20000,
                'courier_id' => $kurir->id,
                'tracking_num' => 'NT-EXP-20261111-06',
                'current_lat' => -6.295123,
                'current_lng' => 106.812345,
                'order_status' => 'completed',
                'pay_method' => 'transfer',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 0, 'qty' => 10],
                    ['prod_idx' => 1, 'qty' => 8],
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan diproses', 'lat' => null, 'lng' => null, 'hours_ago' => 50],
                    ['status' => 'Sedang Dikemas di Gudang', 'desc' => 'Selesai dipacking', 'lat' => null, 'lng' => null, 'hours_ago' => 48],
                    ['status' => 'Kurir Dalam Perjalanan', 'desc' => 'Kurir Budi menuju lokasi', 'lat' => -6.280000, 'lng' => 106.820000, 'hours_ago' => 46],
                    ['status' => 'Pesanan Diterima', 'desc' => 'Paket diterima oleh Pak Barokah dalam kondisi baik', 'lat' => -6.295123, 'lng' => 106.812345, 'hours_ago' => 44],
                ],
            ],
            [
                'days_ago' => 3,
                'inv_suffix' => '0007',
                'cust' => 'Katering Ibu Haryati',
                'phone' => '081900112233',
                'address' => 'Jl. Fatmawati No. 70, Jakarta Selatan',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 15000,
                'courier_id' => $kurir2->id,
                'tracking_num' => 'NT-EXP-20261110-07',
                'current_lat' => -6.275000,
                'current_lng' => 106.795000,
                'order_status' => 'completed',
                'pay_method' => 'cash',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 2, 'qty' => 15],
                    ['prod_idx' => 3, 'qty' => 10],
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan disetujui', 'lat' => null, 'lng' => null, 'hours_ago' => 74],
                    ['status' => 'Pesanan Diterima', 'desc' => 'Paket diserahkan lengkap dengan surat jalan', 'lat' => -6.275000, 'lng' => 106.795000, 'hours_ago' => 68],
                ],
            ],
            [
                'days_ago' => 5,
                'inv_suffix' => '0008',
                'cust' => 'Restoran Sari Rasa',
                'phone' => '085877889900',
                'address' => 'Jl. Senopati No. 41, Kebayoran Baru',
                'method_id' => $methodEkspedisi->id,
                'shipping_cost' => 35000,
                'courier_id' => null,
                'tracking_num' => 'JNE-CGK-892100341',
                'current_lat' => null,
                'current_lng' => null,
                'order_status' => 'completed',
                'pay_method' => 'transfer',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 0, 'qty' => 8],
                    ['prod_idx' => 1, 'qty' => 10],
                    ['prod_idx' => 12, 'qty' => 2],
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Diverifikasi kasir', 'lat' => null, 'lng' => null, 'hours_ago' => 120],
                    ['status' => 'Pesanan Diterima', 'desc' => 'Diterima staf logistik restoran', 'lat' => null, 'lng' => null, 'hours_ago' => 110],
                ],
            ],
            [
                'days_ago' => 7,
                'inv_suffix' => '0009',
                'cust' => 'Koperasi Pegawai Makmur',
                'phone' => '081299881122',
                'address' => 'Jl. Rasuna Said Kav. B4, Kuningan, Jaksel',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 20000,
                'courier_id' => $kurir->id,
                'tracking_num' => 'NT-EXP-20261106-09',
                'current_lat' => -6.218500,
                'current_lng' => 106.831200,
                'order_status' => 'completed',
                'pay_method' => 'transfer',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 4, 'qty' => 5],
                    ['prod_idx' => 6, 'qty' => 8],
                    ['prod_idx' => 8, 'qty' => 6],
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan masuk', 'lat' => null, 'lng' => null, 'hours_ago' => 170],
                    ['status' => 'Pesanan Diterima', 'desc' => 'Paket diterima oleh bendahara koperasi', 'lat' => -6.218500, 'lng' => 106.831200, 'hours_ago' => 160],
                ],
            ],
            [
                'days_ago' => 10,
                'inv_suffix' => '0010',
                'cust' => 'Bapak Yudi Hartono',
                'phone' => '081822334455',
                'address' => 'Jl. Mampang Prapatan VIII No. 16, Jaksel',
                'method_id' => $methodToko->id,
                'shipping_cost' => 0,
                'courier_id' => null,
                'tracking_num' => null,
                'current_lat' => null,
                'current_lng' => null,
                'order_status' => 'completed',
                'pay_method' => 'cash',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 10, 'qty' => 6],
                    ['prod_idx' => 11, 'qty' => 2],
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Pesanan dibuat', 'lat' => null, 'lng' => null, 'hours_ago' => 240],
                    ['status' => 'Pesanan Diterima', 'desc' => 'Selesai diserahkan di kasir', 'lat' => null, 'lng' => null, 'hours_ago' => 239],
                ],
            ],
            [
                'days_ago' => 12,
                'inv_suffix' => '0011',
                'cust' => 'CV Mitra Sejati Abadi',
                'phone' => '081199887766',
                'address' => 'Kawasan Industri Pulogadung Blok F No. 7, Jakarta Timur',
                'method_id' => $methodKurir->id,
                'shipping_cost' => 45000,
                'courier_id' => $kurir2->id,
                'tracking_num' => 'NT-EXP-20261101-11',
                'current_lat' => -6.195000,
                'current_lng' => 106.902000,
                'order_status' => 'completed',
                'pay_method' => 'transfer',
                'pay_status' => 'paid',
                'items' => [
                    ['prod_idx' => 0, 'qty' => 15],
                    ['prod_idx' => 1, 'qty' => 20],
                    ['prod_idx' => 8, 'qty' => 10],
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'PO Grosir Diterima', 'lat' => null, 'lng' => null, 'hours_ago' => 290],
                    ['status' => 'Pesanan Diterima', 'desc' => 'Diterima bagian purchasing CV Mitra Sejati', 'lat' => -6.195000, 'lng' => 106.902000, 'hours_ago' => 280],
                ],
            ],
            // 1 Voided transaction by Admin
            [
                'days_ago' => 6,
                'inv_suffix' => '0012',
                'cust' => 'Pelanggan Dibatalkan (Salah Input)',
                'phone' => '089999999999',
                'address' => 'Jl. Kalibata Raya, Jakarta Selatan',
                'method_id' => $methodToko->id,
                'shipping_cost' => 0,
                'courier_id' => null,
                'tracking_num' => null,
                'current_lat' => null,
                'current_lng' => null,
                'order_status' => 'cancelled',
                'pay_method' => 'cash',
                'pay_status' => 'void', // Void status
                'items' => [
                    ['prod_idx' => 7, 'qty' => 2],
                ],
                'trackings' => [
                    ['status' => 'Pesanan Dibuat', 'desc' => 'Dibuat kasir', 'lat' => null, 'lng' => null, 'hours_ago' => 145],
                    ['status' => 'Pesanan Dibatalkan (Void)', 'desc' => 'Transaksi dibatalkan & di-void oleh Administrator', 'lat' => null, 'lng' => null, 'hours_ago' => 144],
                ],
            ],
        ];

        foreach ($dummyOrders as $od) {
            $date = Carbon::now()->subDays($od['days_ago'])->setTime(rand(9, 17), rand(10, 55));
            $invDate = $date->format('Ymd');
            $invoiceNumber = 'INV-'.$invDate.'-'.$od['inv_suffix'];

            // Calculate details
            $subtotal = 0;
            $detailRows = [];

            foreach ($od['items'] as $it) {
                $p = $createdProducts[$it['prod_idx']];
                $qty = $it['qty'];
                $priceInfo = $p->getPriceForQty($qty);
                $lineSubtotal = $priceInfo['price'] * $qty;
                $subtotal += $lineSubtotal;

                $detailRows[] = [
                    'product' => $p,
                    'qty' => $qty,
                    'price_type' => $priceInfo['type'],
                    'unit_price' => $priceInfo['price'],
                    'subtotal' => $lineSubtotal,
                ];
            }

            $discount = 0;
            $shippingCost = $od['shipping_cost'];
            $grandTotal = $subtotal - $discount + $shippingCost;

            if ($od['pay_status'] === 'paid') {
                $paidAmount = $grandTotal;
            } elseif ($od['pay_status'] === 'dp') {
                $paidAmount = $od['dp_paid'] ?? ($grandTotal * 0.4);
            } else {
                $paidAmount = 0;
            }

            $trx = Transaction::firstOrCreate(
                ['invoice_number' => $invoiceNumber],
                [
                    'user_id' => $kasir->id,
                    'courier_id' => $od['courier_id'],
                    'customer_name' => $od['cust'],
                    'customer_phone' => $od['phone'],
                    'shipping_address' => $od['address'],
                    'shipping_method_id' => $od['method_id'],
                    'shipping_cost' => $shippingCost,
                    'tracking_number' => $od['tracking_num'],
                    'current_lat' => $od['current_lat'],
                    'current_lng' => $od['current_lng'],
                    'last_location_updated_at' => $od['current_lat'] ? $date : null,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'grand_total' => $grandTotal,
                    'paid_amount' => $paidAmount,
                    'payment_method' => $od['pay_method'],
                    'payment_status' => $od['pay_status'],
                    'order_status' => $od['order_status'],
                    'notes' => 'Catatan pesanan otomatis dari seeder demo',
                    'created_at' => $date,
                    'updated_at' => $date,
                ]
            );

            // Details
            foreach ($detailRows as $dr) {
                TransactionDetail::firstOrCreate(
                    [
                        'transaction_id' => $trx->id,
                        'product_id' => $dr['product']->id,
                    ],
                    [
                        'qty' => $dr['qty'],
                        'price_type' => $dr['price_type'],
                        'unit_price' => $dr['unit_price'],
                        'subtotal' => $dr['subtotal'],
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]
                );
            }

            // Trackings
            foreach ($od['trackings'] as $t) {
                $trackingDate = Carbon::now()->subHours($t['hours_ago']);
                OrderTracking::create([
                    'transaction_id' => $trx->id,
                    'user_id' => ($t['status'] === 'Pesanan Diterima' || str_contains($t['status'], 'Kurir')) ? ($trx->courier_id ?? $kasir->id) : $gudang->id,
                    'status_title' => $t['status'],
                    'description' => $t['desc'],
                    'latitude' => $t['lat'],
                    'longitude' => $t['lng'],
                    'created_at' => $trackingDate,
                    'updated_at' => $trackingDate,
                ]);
            }
        }

        $this->call(CsaAuditSeeder::class);
    }
}
