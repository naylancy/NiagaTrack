@extends('layouts.app')

@section('title', 'Penerimaan Barang Masuk (Inbound)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Penerimaan Barang Masuk (Inbound Gudang)</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Stok Masuk
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Catat kedatangan pasokan dari supplier / distributor. Stok produk bertambah secara otomatis dan tercatat pada kartu mutasi.
            </p>
        </div>

        <a href="{{ route('warehouse.stock-card') }}" class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
            Lihat Kartu Stok &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Inbound (4 Cols) -->
        <div class="lg:col-span-4 p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">
                + Form Penerimaan Barang
            </h3>
            <form action="{{ route('warehouse.inbound.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Pilih Produk (Cari/ASC) *</label>
                    @php
                        $productOptions = $products->map(fn($p) => [
                            'id' => $p->id,
                            'name' => $p->name,
                            'sub' => $p->sku . ' • Stok: ' . $p->stock . ' ' . $p->unit,
                        ]);
                    @endphp
                    <x-searchable-select name="product_id" :options="$productOptions" :selected="old('product_id')" placeholder="-- Ketik untuk Cari Produk Masuk (ASC) --" :required="true" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Jumlah Masuk (Qty) *</label>
                    <input type="number" name="qty" min="1" value="{{ old('qty', 10) }}" required class="w-full px-3 py-2 rounded-xl border border-emerald-300 dark:border-emerald-700 bg-white dark:bg-slate-800 text-sm font-bold text-emerald-600 dark:text-emerald-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">No. Surat Jalan Supplier / Ref Code</label>
                    <input type="text" name="reference_code" value="{{ old('reference_code') }}" placeholder="Contoh: SJ-SUPPLIER-889" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono uppercase">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Catatan Inbound</label>
                    <textarea name="notes" rows="2" placeholder="Kondisi kemasan baik, segel utuh..." class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-600/30">
                    Simpan & Tambah Stok
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Inbound Terbaru (8 Cols) -->
        <div class="lg:col-span-8 bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-200 dark:border-slate-800">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                    Riwayat Penerimaan Barang Terbaru
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-slate-500 font-bold uppercase">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Produk</th>
                            <th class="py-3 px-4">Ref Code</th>
                            <th class="py-3 px-4 text-center">Qty Masuk</th>
                            <th class="py-3 px-4 text-center">Stok (Sblm &rarr; Ssdh)</th>
                            <th class="py-3 px-4">Pencatat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($recentInbounds as $inb)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                <td class="py-3 px-4 font-mono text-slate-500">
                                    {{ $inb->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-bold text-slate-900 dark:text-white block">{{ $inb->product?->name }}</span>
                                    <span class="font-mono text-[10px] text-slate-400">{{ $inb->product?->sku }}</span>
                                </td>
                                <td class="py-3 px-4 font-mono font-medium text-slate-700 dark:text-slate-300">
                                    {{ $inb->reference_code ?: '-' }}
                                </td>
                                <td class="py-3 px-4 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    +{{ $inb->qty_change }} {{ $inb->product?->unit }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-slate-600 dark:text-slate-400">
                                    {{ $inb->stock_before }} &rarr; <strong>{{ $inb->stock_after }}</strong>
                                </td>
                                <td class="py-3 px-4 text-slate-600 dark:text-slate-400">
                                    {{ $inb->user?->name ?? 'Gudang' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">Belum ada riwayat barang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

