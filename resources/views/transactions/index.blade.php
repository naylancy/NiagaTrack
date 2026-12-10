@extends('layouts.app')

@section('title', 'Riwayat Transaksi Penjualan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Riwayat Transaksi & Pembayaran</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Audit Trail
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Seluruh catatan faktur penjualan, pelunasan piutang/DP, serta pembatalan (Void) transaksi.
            </p>
        </div>

        <a href="{{ route('pos.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs sm:text-sm shadow-md shadow-emerald-600/30 active:scale-[0.98] transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>+ Transaksi Kasir Baru</span>
        </a>
    </div>

    <!-- Filters Bar -->
    <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
        <form action="{{ route('transactions.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-3 relative">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="No. Invoice / Nama / Resi..."
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
            </div>

            <div class="sm:col-span-2">
                <select name="payment_status" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                    <option value="">Status Bayar</option>
                    <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>✅ Lunas (Paid)</option>
                    <option value="dp" {{ $paymentStatus === 'dp' ? 'selected' : '' }}>⏳ DP (Uang Muka)</option>
                    <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>❌ Belum Lunas</option>
                    <option value="void" {{ $paymentStatus === 'void' ? 'selected' : '' }}>🚫 VOID</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <select name="order_status" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                    <option value="">Status Pesanan</option>
                    <option value="pending" {{ $orderStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="packing" {{ $orderStatus === 'packing' ? 'selected' : '' }}>Packing (Gudang)</option>
                    <option value="shipped" {{ $orderStatus === 'shipped' ? 'selected' : '' }}>Shipped (Kurir)</option>
                    <option value="completed" {{ $orderStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $orderStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="sm:col-span-3 grid grid-cols-2 gap-1.5">
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-2 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-2 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
            </div>

            <div class="sm:col-span-2 flex items-center gap-1.5">
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-900 dark:bg-slate-700 text-white font-semibold text-xs">
                    Filter
                </button>
                @if($search || $paymentStatus || $orderStatus || $startDate || $endDate)
                    <a href="{{ route('transactions.index') }}" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-500 text-xs">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">No. Invoice & Tanggal</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Metode Kirim</th>
                        <th class="py-3 px-4 text-right">Grand Total</th>
                        <th class="py-3 px-4 text-right">Terbayar</th>
                        <th class="py-3 px-4 text-center">Status Bayar</th>
                        <th class="py-3 px-4 text-center">Status Kirim</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                            <td class="py-3.5 px-4">
                                <a href="{{ route('transactions.show', $trx) }}" class="font-mono font-bold text-slate-900 dark:text-white hover:text-emerald-500 hover:underline block">
                                    {{ $trx->invoice_number }}
                                </a>
                                <span class="text-[11px] text-slate-400">
                                    {{ $trx->created_at->format('d/m/Y H:i') }} • Oleh {{ $trx->user?->name ?? 'Kasir' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 dark:text-white block">{{ $trx->customer_name ?: 'Walk-In' }}</span>
                                <span class="text-[11px] text-slate-400">{{ $trx->customer_phone ?: '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400">
                                <span class="font-medium block">{{ $trx->shippingMethod?->name ?? '-' }}</span>
                                @if($trx->tracking_number)
                                    <span class="text-[10px] font-mono text-emerald-600 dark:text-emerald-400">Resi: {{ $trx->tracking_number }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-medium text-slate-900 dark:text-white">
                                Rp {{ number_format($trx->grand_total, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <span class="font-bold text-slate-900 dark:text-white block">
                                    Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}
                                </span>
                                @if($trx->remaining_amount > 0)
                                    <span class="text-[10px] text-rose-500 font-bold block">
                                        Sisa: Rp {{ number_format($trx->remaining_amount, 0, ',', '.') }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    @if($trx->payment_status === 'paid') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20
                                    @elseif($trx->payment_status === 'dp') bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20
                                    @elseif($trx->payment_status === 'void') bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20
                                    @else bg-slate-500/10 text-slate-600 dark:text-slate-400 border border-slate-500/20
                                    @endif">
                                    {{ $trx->payment_status === 'paid' ? 'LUNAS' : ($trx->payment_status === 'dp' ? 'DP' : strtoupper($trx->payment_status)) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-medium uppercase
                                    @if($trx->order_status === 'completed') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400
                                    @elseif($trx->order_status === 'shipped') bg-indigo-500/10 text-indigo-600 dark:text-indigo-400
                                    @elseif($trx->order_status === 'packing') bg-blue-500/10 text-blue-600 dark:text-blue-400
                                    @elseif($trx->order_status === 'cancelled') bg-rose-500/10 text-rose-600 dark:text-rose-400
                                    @else bg-slate-500/10 text-slate-600 dark:text-slate-400
                                    @endif">
                                    {{ $trx->order_status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('transactions.show', $trx) }}"
                                       class="px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                                        Detail
                                    </a>
                                    <a href="{{ route('pos.receipt', $trx) }}" target="_blank"
                                       class="p-1 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500" title="Cetak Struk">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">Tidak ada riwayat transaksi.</td>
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

