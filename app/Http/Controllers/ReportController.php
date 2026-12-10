<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date', Carbon::today()->subDays(30)->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::today()->format('Y-m-d'));
        $paymentMethod = $request->query('payment_method');
        $paymentStatus = $request->query('payment_status');

        $query = $this->buildFilteredQuery($startDate, $endDate, $paymentMethod, $paymentStatus);

        $allMatching = (clone $query)->get();

        $totalOmzet = $allMatching->where('payment_status', '!=', 'void')->sum('paid_amount');
        $totalCash = $allMatching->where('payment_status', '!=', 'void')->where('payment_method', 'cash')->sum('paid_amount');
        $totalTransfer = $allMatching->where('payment_status', '!=', 'void')->where('payment_method', 'transfer')->sum('paid_amount');

        $receivablesList = $allMatching->whereIn('payment_status', ['unpaid', 'dp'])->where('order_status', '!=', 'cancelled');
        $totalReceivables = $receivablesList->sum(fn ($t) => $t->remaining_amount);

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('reports.index', compact(
            'transactions',
            'startDate',
            'endDate',
            'paymentMethod',
            'paymentStatus',
            'totalOmzet',
            'totalCash',
            'totalTransfer',
            'totalReceivables',
            'receivablesList'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->query('start_date', Carbon::today()->subDays(30)->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::today()->format('Y-m-d'));
        $paymentMethod = $request->query('payment_method');
        $paymentStatus = $request->query('payment_status');

        $query = $this->buildFilteredQuery($startDate, $endDate, $paymentMethod, $paymentStatus);
        $transactions = $query->orderBy('created_at', 'asc')->get();

        $fileName = 'Laporan_Penjualan_NiagaTrack_'.Carbon::now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');

            // Write UTF-8 BOM for Microsoft Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            // CSV Header Row
            fputcsv($handle, [
                'No',
                'No Invoice',
                'Tanggal',
                'Waktu',
                'Kasir',
                'Nama Pelanggan',
                'No Telepon',
                'Metode Pengiriman',
                'Subtotal (Rp)',
                'Diskon (Rp)',
                'Ongkos Kirim (Rp)',
                'Grand Total (Rp)',
                'Jumlah Dibayar (Rp)',
                'Sisa Piutang (Rp)',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Status Pesanan',
                'Catatan',
            ]);

            $i = 1;
            foreach ($transactions as $trx) {
                fputcsv($handle, [
                    $i++,
                    $trx->invoice_number,
                    $trx->created_at->format('Y-m-d'),
                    $trx->created_at->format('H:i:s'),
                    $this->sanitizeCsvCell($trx->user?->name ?? '-'),
                    $this->sanitizeCsvCell($trx->customer_name ?? 'Walk-In'),
                    $this->sanitizeCsvCell($trx->customer_phone ?? '-'),
                    $this->sanitizeCsvCell($trx->shippingMethod?->name ?? '-'),
                    (float) $trx->subtotal,
                    (float) $trx->discount,
                    (float) $trx->shipping_cost,
                    (float) $trx->grand_total,
                    (float) $trx->paid_amount,
                    $trx->remaining_amount,
                    strtoupper($trx->payment_method),
                    strtoupper($trx->payment_status),
                    strtoupper($trx->order_status),
                    $this->sanitizeCsvCell($trx->notes ?? '-'),
                ]);
            }

            fclose($handle);
        }, $fileName, $headers);
    }

    public function printReport(Request $request): View
    {
        $startDate = $request->query('start_date', Carbon::today()->subDays(30)->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::today()->format('Y-m-d'));
        $paymentMethod = $request->query('payment_method');
        $paymentStatus = $request->query('payment_status');

        $query = $this->buildFilteredQuery($startDate, $endDate, $paymentMethod, $paymentStatus);
        $transactions = $query->orderBy('created_at', 'asc')->get();

        $totalOmzet = $transactions->where('payment_status', '!=', 'void')->sum('paid_amount');
        $totalCash = $transactions->where('payment_status', '!=', 'void')->where('payment_method', 'cash')->sum('paid_amount');
        $totalTransfer = $transactions->where('payment_status', '!=', 'void')->where('payment_method', 'transfer')->sum('paid_amount');
        $totalReceivables = $transactions->whereIn('payment_status', ['unpaid', 'dp'])->where('order_status', '!=', 'cancelled')->sum(fn ($t) => $t->remaining_amount);

        return view('reports.print', compact(
            'transactions',
            'startDate',
            'endDate',
            'paymentMethod',
            'paymentStatus',
            'totalOmzet',
            'totalCash',
            'totalTransfer',
            'totalReceivables'
        ));
    }

    private function buildFilteredQuery($startDate, $endDate, $paymentMethod, $paymentStatus)
    {
        $query = Transaction::with(['user', 'shippingMethod', 'courier', 'details.product']);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        return $query;
    }

    /**
     * Neutralize spreadsheet formula prefixes (=, +, -, @, tab, CR) on CSV export.
     */
    private function sanitizeCsvCell(?string $value): string
    {
        $text = (string) ($value ?? '');
        if ($text !== '' && preg_match('/^[=+\-@\t\r]/', $text) === 1) {
            return "'".$text;
        }

        return $text;
    }
}
