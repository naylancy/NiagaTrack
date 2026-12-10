@extends('layouts.app')

@section('title', 'Laporan & Rekapitulasi Keuangan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Laporan & Rekapitulasi Keuangan</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Eksekutif
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Analisis omzet, arus kas tunai vs transfer perbankan, daftar saldo piutang tertunggak, dan export dokumen.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <!-- Native CSV Export -->
            <a href="{{ route('reports.export-csv', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-emerald-300 dark:border-emerald-700 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 text-xs font-bold hover:bg-emerald-100 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Export CSV Excel</span>
            </a>

            <!-- Print PDF Report -->
            <a href="{{ route('reports.print', request()->query()) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak PDF Laporan</span>
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
        <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-4 grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-[11px] text-slate-400 mb-0.5">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-0.5">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                </div>
            </div>

            <div class="sm:col-span-3">
                <label class="block text-[11px] text-slate-400 mb-0.5">Metode Bayar</label>
                <select name="payment_method" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                    <option value="">Semua Metode</option>
                    <option value="cash" {{ $paymentMethod === 'cash' ? 'selected' : '' }}>💵 Cash (Tunai)</option>
                    <option value="transfer" {{ $paymentMethod === 'transfer' ? 'selected' : '' }}>💳 Transfer Manual</option>
                </select>
            </div>

            <div class="sm:col-span-3">
                <label class="block text-[11px] text-slate-400 mb-0.5">Status Pembayaran</label>
                <select name="payment_status" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                    <option value="">Semua Status</option>
                    <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>✅ Lunas (Paid)</option>
                    <option value="dp" {{ $paymentStatus === 'dp' ? 'selected' : '' }}>⏳ DP (Uang Muka)</option>
                    <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>❌ Belum Bayar</option>
                    <option value="void" {{ $paymentStatus === 'void' ? 'selected' : '' }}>🚫 VOID</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-end">
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-900 dark:bg-slate-700 text-white font-semibold text-xs">
                    Filter Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- 4 Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Kas Masuk (Omzet)</span>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">
                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Total penerimaan kas bersih</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Arus Kas Tunai (Cash)</span>
            <p class="text-2xl font-bold text-slate-900 dark:text-white mt-2">
                Rp {{ number_format($totalCash, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Penerimaan fisik meja kasir</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penerimaan Transfer Bank</span>
            <p class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                Rp {{ number_format($totalTransfer, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Rekening operasional NiagaTrack</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Piutang Tertunggak</span>
            <p class="text-2xl font-bold text-rose-600 dark:text-rose-400 mt-2">
                Rp {{ number_format($totalReceivables, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Saldo DP & pesanan tempo belum lunas</p>
        </div>
    </div>

    <!-- Receivables Alert Card if any -->
    @if($receivablesList->isNotEmpty())
        <div class="p-6 rounded-3xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/50 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500 animate-pulse"></span>
                    <h3 class="text-sm font-bold text-rose-900 dark:text-rose-300 uppercase tracking-wider">
                        Daftar Piutang Yang Memerlukan Penagihan ({{ $receivablesList->count() }} Faktur)
                    </h3>
                </div>
                <span class="text-xs font-bold text-rose-700 dark:text-rose-400 font-mono">
                    Total: Rp {{ number_format($totalReceivables, 0, ',', '.') }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($receivablesList->take(6) as $rec)
                    <div class="p-3 bg-white dark:bg-[#111827] rounded-xl border border-rose-200 dark:border-rose-900/50 text-xs">
                        <div class="flex justify-between items-start">
                            <span class="font-mono font-bold text-slate-900 dark:text-white">{{ $rec->invoice_number }}</span>
                            <span class="font-bold text-rose-600">Rp {{ number_format($rec->remaining_amount, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 truncate mt-1">{{ $rec->customer_name ?: 'Walk-In' }}</p>
                        <div class="mt-2 flex justify-between items-center text-[10px]">
                            <span class="text-slate-400">{{ $rec->customer_phone ?: '-' }}</span>
                            <a href="{{ route('transactions.show', $rec) }}" class="font-bold text-emerald-600 hover:underline">
                                Proses Pelunasan &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Transactions Audit Table -->
    <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                Data Lengkap Transaksi Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-slate-500 font-bold uppercase">
                        <th class="py-3 px-4">Invoice & Waktu</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Kasir</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                        <th class="py-3 px-4 text-right">Grand Total</th>
                        <th class="py-3 px-4 text-right">Dibayar</th>
                        <th class="py-3 px-4 text-center">Metode</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                            <td class="py-3 px-4">
                                <a href="{{ route('transactions.show', $trx) }}" class="font-mono font-bold text-slate-900 dark:text-white hover:text-emerald-500 hover:underline block">
                                    {{ $trx->invoice_number }}
                                </a>
                                <span class="text-[10px] text-slate-400">{{ $trx->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 dark:text-white block">{{ $trx->customer_name ?: 'Walk-In' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $trx->customer_phone ?: '-' }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-400">
                                {{ $trx->user?->name ?? 'Kasir' }}
                            </td>
                            <td class="py-3 px-4 text-right text-slate-600 dark:text-slate-300 font-mono">
                                Rp {{ number_format($trx->subtotal, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900 dark:text-white font-mono">
                                Rp {{ number_format($trx->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-emerald-600 dark:text-emerald-400 font-mono">
                                Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center uppercase font-semibold text-slate-700 dark:text-slate-300">
                                {{ $trx->payment_method }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if($trx->payment_status === 'paid') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400
                                    @elseif($trx->payment_status === 'dp') bg-amber-500/10 text-amber-600 dark:text-amber-400
                                    @elseif($trx->payment_status === 'void') bg-rose-500/10 text-rose-600 dark:text-rose-400
                                    @else bg-slate-500/10 text-slate-600
                                    @endif">
                                    {{ $trx->payment_status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">Tidak ada data transaksi pada rentang filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-800">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

