@extends('layouts.app')

@section('title', 'Kartu Mutasi Stok Gudang')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Kartu Mutasi Stok (Stock Movements)</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Buku Pembantu Stok
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Lacak seluruh riwayat mutasi masuk, keluar (penjualan kasir), dan koreksi stok opname secara terperinci.
            </p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
        <form action="{{ route('warehouse.stock-card') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-4">
                @php
                    $productFilterOptions = $products->map(fn($p) => [
                        'id' => $p->id,
                        'name' => $p->name,
                        'sub' => $p->sku,
                    ]);
                @endphp
                <x-searchable-select name="product_id" :options="$productFilterOptions" :selected="$productId" placeholder="Semua Produk (Cari/ASC)" :required="false" />
            </div>

            <div class="sm:col-span-2">
                <select name="type" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                    <option value="">Semua Tipe</option>
                    <option value="in" {{ $type === 'in' ? 'selected' : '' }}>🟢 Inbound (Masuk)</option>
                    <option value="out" {{ $type === 'out' ? 'selected' : '' }}>🔴 Outbound (Keluar)</option>
                    <option value="opname" {{ $type === 'opname' ? 'selected' : '' }}>🟡 Opname (Penyesuaian)</option>
                </select>
            </div>

            <div class="sm:col-span-4 grid grid-cols-2 gap-1.5">
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-2 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-2 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
            </div>

            <div class="sm:col-span-2 flex items-center gap-1.5">
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-900 dark:bg-slate-700 text-white font-semibold text-xs">
                    Filter
                </button>
                @if($productId || $type || $startDate || $endDate)
                    <a href="{{ route('warehouse.stock-card') }}" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-500 text-xs">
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
                        <th class="py-3 px-4">Tanggal & Waktu</th>
                        <th class="py-3 px-4">Produk</th>
                        <th class="py-3 px-4 text-center">Tipe</th>
                        <th class="py-3 px-4 text-center">Mutasi (Qty)</th>
                        <th class="py-3 px-4 text-center">Stok Awal</th>
                        <th class="py-3 px-4 text-center">Stok Akhir</th>
                        <th class="py-3 px-4">Kode Referensi</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4">User</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($movements as $m)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                            <td class="py-3 px-4 font-mono text-slate-500">
                                {{ $m->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 dark:text-white block">{{ $m->product?->name }}</span>
                                <span class="font-mono text-[10px] text-slate-400">{{ $m->product?->sku }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-extrabold uppercase
                                    @if($m->type === 'in') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20
                                    @elseif($m->type === 'out') bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20
                                    @else bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20
                                    @endif">
                                    {{ $m->type }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-sm font-mono
                                {{ $m->qty_change > 0 ? 'text-emerald-600 dark:text-emerald-400' : ($m->qty_change < 0 ? 'text-rose-500' : 'text-slate-500') }}">
                                {{ $m->qty_change > 0 ? '+'.$m->qty_change : $m->qty_change }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-slate-600 dark:text-slate-400">
                                {{ $m->stock_before }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono font-bold text-slate-900 dark:text-white">
                                {{ $m->stock_after }}
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold text-slate-700 dark:text-slate-300">
                                {{ $m->reference_code ?: '-' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-400 max-w-xs truncate">
                                {{ $m->notes }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-400">
                                {{ $m->user?->name ?? 'Sistem' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400">Belum ada riwayat mutasi stok pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movements->hasPages())
            <div class="p-4 border-t border-slate-200 dark:border-slate-800">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

