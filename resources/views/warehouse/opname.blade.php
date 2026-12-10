@extends('layouts.app')

@section('title', 'Penyesuaian Stok Opname Fisik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Stok Opname Fisik Gudang</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                    Audit Fisik
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Sinkronisasi hitungan fisik riil di rak gudang dengan data sistem. Selisih otomatis dihitung dan diaudit.
            </p>
        </div>

        <a href="{{ route('warehouse.stock-card') }}" class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
            Lihat Kartu Mutasi Stok &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Opname (4 Cols) -->
        <div class="lg:col-span-4 p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">
                + Input Hasil Hitung Fisik
            </h3>
            <form action="{{ route('warehouse.opname.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Pilih Produk Yang Dihitung (Cari/ASC) *</label>
                    @php
                        $productOptions = $products->map(fn($p) => [
                            'id' => $p->id,
                            'name' => $p->name,
                            'sub' => $p->sku . ' • Stok Sistem: ' . $p->stock . ' ' . $p->unit,
                        ]);
                    @endphp
                    <x-searchable-select name="product_id" :options="$productOptions" :selected="old('product_id')" placeholder="-- Ketik untuk Cari Produk (ASC) --" :required="true" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Stok Fisik Riil Terhitung *</label>
                    <input type="number" name="physical_stock" min="0" value="{{ old('physical_stock', 0) }}" required class="w-full px-3 py-2 rounded-xl border border-amber-300 dark:border-amber-700 bg-white dark:bg-slate-800 text-sm font-bold text-slate-900 dark:text-white">
                    <span class="text-[11px] text-slate-400 mt-1 block">Angka ini akan menjadi stok aktif terbaru.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Alasan Penyesuaian / Catatan Audit *</label>
                    <textarea name="notes" rows="3" required placeholder="Contoh: Barang rusak saat handling / Selisih hitung shift malam..." class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs shadow-md shadow-amber-600/30">
                    Simpan Penyesuaian Opname
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Opname (8 Cols) -->
        <div class="lg:col-span-8 bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-200 dark:border-slate-800">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                    Riwayat Audit Opname Terakhir
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-slate-500 font-bold uppercase">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Produk</th>
                            <th class="py-3 px-4 text-center">Selisih Fisik</th>
                            <th class="py-3 px-4 text-center">Stok (Sblm &rarr; Ssdh)</th>
                            <th class="py-3 px-4">Keterangan Audit</th>
                            <th class="py-3 px-4">Auditor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($recentOpnames as $opn)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                <td class="py-3 px-4 font-mono text-slate-500">
                                    {{ $opn->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="font-bold text-slate-900 dark:text-white block">{{ $opn->product?->name }}</span>
                                    <span class="font-mono text-[10px] text-slate-400">{{ $opn->product?->sku }}</span>
                                </td>
                                <td class="py-3 px-4 text-center font-bold {{ $opn->qty_change >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500' }}">
                                    {{ $opn->qty_change >= 0 ? '+' : '' }}{{ $opn->qty_change }}
                                </td>
                                <td class="py-3 px-4 text-center font-mono text-slate-600 dark:text-slate-400">
                                    {{ $opn->stock_before }} &rarr; <strong>{{ $opn->stock_after }}</strong>
                                </td>
                                <td class="py-3 px-4 text-slate-700 dark:text-slate-300 max-w-xs truncate">
                                    {{ $opn->notes }}
                                </td>
                                <td class="py-3 px-4 text-slate-600 dark:text-slate-400">
                                    {{ $opn->user?->name ?? 'Gudang' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">Belum ada riwayat penyesuaian stok opname.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

