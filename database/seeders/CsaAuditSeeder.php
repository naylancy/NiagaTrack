<?php

namespace Database\Seeders;

use App\Models\DbAuditLog;
use App\Models\Product;
use App\Models\SystemErrorLog;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CsaAuditSeeder extends Seeder
{
    /**
     * Seed initial CSA security error logs and trigger-generated audit logs for demo & phpMyAdmin visibility.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $kasir = User::where('role', 'kasir')->first();
        $gudang = User::where('role', 'gudang')->first();
        $kurir = User::where('role', 'kurir')->first();

        if (SystemErrorLog::count() === 0) {
            $logs = [
                [
                    'user_id' => $kurir?->id,
                    'module' => 'SURAT_JALAN',
                    'severity' => 'WARNING',
                    'endpoint' => 'http://127.0.0.1:8000/csa-monitor',
                    'method' => 'GET',
                    'ip_address' => '127.0.0.1',
                    'message' => 'HTTP 403 Forbidden: Akses ditolak: Role Anda (KURIR) tidak memiliki izin mengakses modul ini.',
                    'stack_trace' => null,
                    'created_at' => Carbon::now()->subHours(5),
                    'updated_at' => Carbon::now()->subHours(5),
                ],
                [
                    'user_id' => $kasir?->id,
                    'module' => 'WAREHOUSE',
                    'severity' => 'WARNING',
                    'endpoint' => 'http://127.0.0.1:8000/warehouse/opname',
                    'method' => 'GET',
                    'ip_address' => '127.0.0.1',
                    'message' => 'HTTP 403 Forbidden: Akses ditolak: Role Anda (KASIR) tidak memiliki izin mengakses modul ini.',
                    'stack_trace' => null,
                    'created_at' => Carbon::now()->subHours(3),
                    'updated_at' => Carbon::now()->subHours(3),
                ],
                [
                    'user_id' => null,
                    'module' => 'AUTH',
                    'severity' => 'WARNING',
                    'endpoint' => 'http://127.0.0.1:8000/login',
                    'method' => 'POST',
                    'ip_address' => '192.168.1.24',
                    'message' => 'Percobaan login gagal untuk kredensial: operator_tamu@niagatrack.local',
                    'stack_trace' => null,
                    'created_at' => Carbon::now()->subHours(2),
                    'updated_at' => Carbon::now()->subHours(2),
                ],
                [
                    'user_id' => $kasir?->id,
                    'module' => 'POS',
                    'severity' => 'ERROR',
                    'endpoint' => 'http://127.0.0.1:8000/pos/checkout',
                    'method' => 'POST',
                    'ip_address' => '127.0.0.1',
                    'message' => "Stok produk 'Minyak Goreng Bimoli 2L' tidak mencukupi (Tersisa: 3, Diminta: 10).",
                    'stack_trace' => "#0 C:\\laragon\\www\\NiagaTrack\\app\\Http\\Controllers\\PosController.php(66): App\\Http\\Controllers\\PosController->store()\n#1 C:\\laragon\\www\\NiagaTrack\\vendor\\laravel\\framework\\src\\Illuminate\\Database\\Concerns\\ManagesTransactions.php(35): DB::transaction()",
                    'created_at' => Carbon::now()->subMinutes(45),
                    'updated_at' => Carbon::now()->subMinutes(45),
                ],
                [
                    'user_id' => $gudang?->id,
                    'module' => 'GENERAL',
                    'severity' => 'CRITICAL',
                    'endpoint' => 'http://127.0.0.1:8000/warehouse/opname',
                    'method' => 'POST',
                    'ip_address' => '127.0.0.1',
                    'message' => 'Simulasi Critical Integrity Check: Verifikasi lockForUpdate pada tabel products & stock_movements.',
                    'stack_trace' => '#0 C:\\laragon\\www\\NiagaTrack\\app\\Http\\Controllers\\WarehouseController.php(183): App\\Http\\Controllers\\WarehouseController->storeOpname()',
                    'created_at' => Carbon::now()->subMinutes(15),
                    'updated_at' => Carbon::now()->subMinutes(15),
                ],
                [
                    'user_id' => $admin?->id,
                    'module' => 'AUTH',
                    'severity' => 'INFO',
                    'endpoint' => 'http://127.0.0.1:8000/csa-monitor',
                    'method' => 'GET',
                    'ip_address' => '127.0.0.1',
                    'message' => 'Inisialisasi Modul CSA Security & Assurance Monitor selesai dan aktif.',
                    'stack_trace' => null,
                    'created_at' => Carbon::now()->subMinutes(5),
                    'updated_at' => Carbon::now()->subMinutes(5),
                ],
            ];

            foreach ($logs as $row) {
                SystemErrorLog::create($row);
            }
        }

        // Trigger real MySQL Audit Log entries via database triggers if empty
        if (DbAuditLog::count() === 0) {
            $sampleProduct = Product::first();
            if ($sampleProduct) {
                $originalStock = $sampleProduct->stock;
                $sampleProduct->update(['stock' => $originalStock + 1]);
                $sampleProduct->update(['stock' => $originalStock]);
            }

            $sampleTransaction = Transaction::first();
            if ($sampleTransaction) {
                $originalStatus = $sampleTransaction->order_status;
                $sampleTransaction->update(['order_status' => $originalStatus === 'pending' ? 'packing' : 'pending']);
                $sampleTransaction->update(['order_status' => $originalStatus]);
            }
        }
    }
}
