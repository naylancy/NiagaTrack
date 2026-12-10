@extends('layouts.app')

@section('title', 'Rekap Shift Kasir')

@section('content')
<div class="space-y-6">
    <!-- Header with Date Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Rekap Shift Operasional Kasir</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                    Shift Harian
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Laporan penutupan kasir, rincian uang tunai (cash drawer), penerimaan transfer, dan daftar transaksi shift.
            </p>
        </div>

        <form action="{{ route('pos.daily-shift') }}" method="GET" class="flex items-center gap-2">
            <input type="date"
                   name="date"
                   value="{{ $date }}"
                   class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-900 dark:text-white shadow-xs">
            <button type="submit"
                    class="px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                Filter
            </button>
        </form>
    </div>

    <!-- 4 Summary KPI Cards for Shift -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Kas Diterima (Shift)</span>
            <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">
                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Dari {{ $totalTransactions }} transaksi sukses</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Uang Fisik Kasir (Cash)</span>
            <p class="text-2xl font-bold text-slate-900 dark:text-white mt-2">
                Rp {{ number_format($totalCash, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Wajib ada di laci kasir (drawer)</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penerimaan Transfer Bank</span>
            <p class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                Rp {{ number_format($totalTransfer, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Bukti mutasi rekening toko</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Petugas & Tanggal</span>
            <p class="text-lg font-bold text-slate-900 dark:text-white mt-2 truncate">
                {{ auth()->user()->name }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Shift Transactions Table -->
    <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm">
        <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4">
            Daftar Nota Penjualan Shift: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-400 font-semibold">
                        <th class="pb-3">Waktu</th>
                        <th class="pb-3">No. Invoice</th>
                        <th class="pb-3">Pelanggan</th>
                        <th class="pb-3">Metode Kirim</th>
                        <th class="pb-3">Metode Bayar</th>
                        <th class="pb-3 text-right">Grand Total</th>
                        <th class="pb-3 text-right">Uang Masuk</th>
                        <th class="pb-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                            <td class="py-3 font-mono text-slate-500">{{ $trx->created_at->format('H:i') }}</td>
                            <td class="py-3 font-mono font-bold text-slate-900 dark:text-white">{{ $trx->invoice_number }}</td>
                            <td class="py-3 text-slate-700 dark:text-slate-300">{{ $trx->customer_name ?: 'Walk-In' }}</td>
                            <td class="py-3 text-slate-500">{{ $trx->shippingMethod?->name ?? '-' }}</td>
                            <td class="py-3 font-semibold uppercase text-slate-700 dark:text-slate-300">{{ $trx->payment_method }}</td>
                            <td class="py-3 text-right font-medium text-slate-900 dark:text-white">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                            <td class="py-3 text-right font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}</td>
                            <td class="py-3 text-center">
                                <a href="{{ route('pos.receipt', $trx) }}" target="_blank" class="px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 text-[11px] font-semibold">
                                    Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">Tidak ada transaksi pada tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

