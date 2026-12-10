<?php

namespace App\Http\Controllers;

use App\Models\DbAuditLog;
use App\Models\SystemErrorLog;
use App\Services\SecurityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CsaMonitorController extends Controller
{
    public function index(Request $request): View
    {
        $activeTab = $request->query('tab', 'errors');
        if (! in_array($activeTab, ['errors', 'audit', 'testing', 'docs'], true)) {
            $activeTab = 'errors';
        }

        // Error Log Filters
        $module = $request->query('module');
        $severity = $request->query('severity');
        $search = $request->query('search');

        $errorQuery = SystemErrorLog::with('user');

        if ($module && in_array($module, ['POS', 'WAREHOUSE', 'SURAT_JALAN', 'COURIER', 'AUTH', 'GENERAL'], true)) {
            $errorQuery->where('module', $module);
        } else {
            $module = null;
        }

        if ($severity && in_array($severity, ['INFO', 'WARNING', 'ERROR', 'CRITICAL'], true)) {
            $errorQuery->where('severity', $severity);
        } else {
            $severity = null;
        }

        if ($search) {
            $errorQuery->where(function ($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                    ->orWhere('endpoint', 'like', "%{$search}%");
            });
        }

        $errorLogs = $errorQuery->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'errors_page')
            ->withQueryString();

        // DB Audit Log Filters
        $auditTable = $request->query('audit_table');
        $actionType = $request->query('action_type');

        $auditQuery = DbAuditLog::query();

        if ($auditTable && in_array($auditTable, ['products', 'transactions', 'stock_movements', 'users', 'system_error_logs'], true)) {
            $auditQuery->where('table_name', $auditTable);
        } else {
            $auditTable = null;
        }

        if ($actionType && in_array($actionType, ['INSERT', 'UPDATE', 'DELETE'], true)) {
            $auditQuery->where('action_type', $actionType);
        } else {
            $actionType = null;
        }

        $auditLogs = $auditQuery->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'audit_page')
            ->withQueryString();

        // KPI Summary Cards
        $stats = [
            'total_errors' => SystemErrorLog::whereIn('severity', ['ERROR', 'CRITICAL'])->count(),
            'security_warnings' => SystemErrorLog::where('severity', 'WARNING')->count(),
            'errors_today' => SystemErrorLog::whereDate('created_at', Carbon::today())->count(),
            'total_audit_logs' => DbAuditLog::count(),
        ];

        // Inspect active MySQL Triggers in INFORMATION_SCHEMA
        $activeTriggers = [];
        try {
            $dbName = DB::getDatabaseName();
            $activeTriggers = DB::select(
                'SELECT TRIGGER_NAME, EVENT_MANIPULATION, EVENT_OBJECT_TABLE, ACTION_TIMING FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = ? ORDER BY EVENT_OBJECT_TABLE, TRIGGER_NAME',
                [$dbName]
            );
        } catch (Throwable) {
            $activeTriggers = [];
        }

        // Formal QA & Security Test Scenarios (Tab 3)
        $testScenarios = $this->getQaTestScenarios();

        return view('csa.monitor', compact(
            'activeTab',
            'errorLogs',
            'auditLogs',
            'stats',
            'module',
            'severity',
            'search',
            'auditTable',
            'actionType',
            'activeTriggers',
            'testScenarios'
        ));
    }

    public function simulateError(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'simulation_type' => ['required', 'in:exception,forbidden,critical'],
        ]);

        $type = $validated['simulation_type'];

        if ($type === 'exception') {
            // Invoke Laravel's real exception reporting pipeline in bootstrap/app.php
            report(new RuntimeException('Simulasi Exception Sistem NiagaTrack (CSA Audit Verification) pada modul POS/Warehouse.'));

            return redirect()->route('csa.monitor', ['tab' => 'errors'])
                ->with('success', 'Simulasi Exception (ERROR) berhasil dipicu melalui Laravel Reporter, tercatat ke niagatrack_audit.log dan system_error_logs.');
        }

        if ($type === 'critical') {
            SecurityLogger::record(
                'CRITICAL',
                'Simulasi Insiden CRITICAL: Anomali integritas transaksi atau kegagalan koneksi layanan backend.',
                new RuntimeException('Simulated critical incident stack trace for CSA presentation.'),
                $request,
                'POS'
            );

            return redirect()->route('csa.monitor', ['tab' => 'errors'])
                ->with('success', 'Simulasi Insiden CRITICAL berhasil dicatat ke system_error_logs dan niagatrack_audit.log.');
        }

        SecurityLogger::record(
            'WARNING',
            'Simulasi Pelanggaran Akses HTTP 403 Forbidden: Percobaan akses tidak sah ke dokumen Surat Jalan / Log Admin.',
            null,
            $request,
            'SURAT_JALAN'
        );

        return redirect()->route('csa.monitor', ['tab' => 'errors'])
            ->with('success', 'Simulasi Peringatan Keamanan (WARNING 403) berhasil dicatat.');
    }

    /**
     * Formal QA & Security Assurance scenarios for Tab 3.
     *
     * @return array<int, array<string, string>>
     */
    private function getQaTestScenarios(): array
    {
        return [
            [
                'id' => 'NT-01',
                'module' => 'POS & Inventory',
                'scenario' => 'Validasi Stok Minus & Transaksi POS',
                'steps' => 'Kasir melakukan checkout qty melebihi stok tersedia atau stok berubah bersamaan oleh 2 kasir.',
                'expected' => 'DB::transaction + lockForUpdate() menolak checkout, mengembalikan error validasi, dan melakukan rollback otomatis agar stok tidak pernah negatif.',
                'actual' => 'Transaksi gagal bersih dengan pesan sisa stok; tabel products & stock_movements tetap konsisten.',
                'status' => 'PASS',
            ],
            [
                'id' => 'NT-02',
                'module' => 'Database Audit (Trigger)',
                'scenario' => 'Audit Perubahan Stok & Harga via MySQL Trigger',
                'steps' => 'Mengubah stok/harga pada tabel products atau mengubah status/kurir pada transactions via Eloquent atau SQL langsung.',
                'expected' => 'Trigger AFTER UPDATE dan AFTER DELETE mencatat snapshot JSON old_values & new_values beserta db_user ke db_audit_logs secara otomatis.',
                'actual' => 'Record perubahan tersimpan otomatis di db_audit_logs lengkap dengan JSON before/after & USER().',
                'status' => 'PASS',
            ],
            [
                'id' => 'NT-03',
                'module' => 'Access Control (RBAC)',
                'scenario' => 'Broken Access Control / RBAC pada Surat Jalan & Log Admin (403 Forbidden)',
                'steps' => 'User role kurir/kasir mencoba mengakses URL /csa-monitor atau user role kurir mencoba mencetak Surat Jalan (/warehouse/orders/{id}/delivery-order) atau mem-void transaksi.',
                'expected' => 'Middleware CheckRole memblokir permintaan dengan HTTP 403 Forbidden dan handler mencatat insiden WARNING ke system_error_logs.',
                'actual' => 'Halaman ditolak (403 Forbidden) dan event tercatat otomatis pada log audit & tabel system_error_logs.',
                'status' => 'PASS',
            ],
            [
                'id' => 'NT-04',
                'module' => 'Courier Tracking (GPS)',
                'scenario' => 'Validasi Koordinat GPS Courier Tracking (Leaflet/OSM)',
                'steps' => 'Kurir mengirim koordinat latitude/longitude di luar rentang valid (-90..90 / -180..180) atau untuk transaksi milik kurir lain.',
                'expected' => 'UpdateLocationRequest memvalidasi tipe numerik & batas koordinat; CourierController memverifikasi kepemilikan courier_id (403 jika bukan miliknya).',
                'actual' => 'Payload tidak valid ditolak dengan 422 Validation Error; akses silang kurir ditolak dengan 403.',
                'status' => 'PASS',
            ],
            [
                'id' => 'NT-05',
                'module' => 'Input Sanitization',
                'scenario' => 'Proteksi SQL Injection & XSS pada Form Pencarian & Pengiriman',
                'steps' => 'Memasukkan payload "\' OR 1=1 --" atau "<script>alert(1)</script>" pada pencarian produk, catatan pengiriman, atau lacak resi.',
                'expected' => 'Query Builder / Eloquent menggunakan parameterized binding untuk mencegah SQLi dan Blade {{ }} melakukan HTML entity escaping terhadap XSS.',
                'actual' => 'Payload diperlakukan sebagai teks biasa tanpa mengeksekusi query SQL liar maupun skrip JS.',
                'status' => 'PASS',
            ],
            [
                'id' => 'NT-06',
                'module' => 'Error Reporting',
                'scenario' => 'Exception Handling & Error Reporting (APP_DEBUG=false)',
                'steps' => 'Memicu unhandled RuntimeException pada kondisi APP_DEBUG=false untuk menguji kerahasiaan trace di sisi klien dan logging di sisi server.',
                'expected' => 'Pengguna melihat halaman error generik tanpa kebocoran file/kode, sementara detail stack_trace tercatat di channel niagatrack_audit & system_error_logs.',
                'actual' => 'Respons klien bersih dari informasi sensitif; stack trace lengkap tersimpan aman di log harian & database.',
                'status' => 'PASS',
            ],
        ];
    }
}
