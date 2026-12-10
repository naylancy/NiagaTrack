@extends('layouts.app')

@section('title', 'Ubah Produk: ' . $product->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Ubah Data Produk</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Perbarui master data SKU: <span class="font-mono font-bold">{{ $product->sku }}</span></p>
        </div>
        <a href="{{ route('products.index') }}" class="text-xs font-semibold text-slate-600 dark:text-slate-400 hover:underline">
            &larr; Kembali ke Katalog
        </a>
    </div>

    <form action="{{ route('products.update', $product) }}" method="POST" class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 sm:p-8 shadow-sm space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Kategori Barang (Cari/ASC) *</label>
                @php
                    $categoryOptions = $categories->map(fn($c) => [
                        'id' => $c->id,
                        'name' => $c->name,
                        'sub' => $c->description,
                    ]);
                @endphp
                <x-searchable-select name="category_id" :options="$categoryOptions" :selected="old('category_id', $product->category_id)" placeholder="-- Cari Kategori Barang (ASC) --" :required="true" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Kode SKU Produk *</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-mono uppercase">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Satuan *</label>
                <input type="text" name="unit" value="{{ old('unit', $product->unit) }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm">
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 space-y-4">
            <h4 class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Struktur Harga Bertingkat:</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs text-slate-500 mb-1 font-semibold">Harga Eceran (Rp) *</label>
                    <input type="number" name="retail_price" value="{{ old('retail_price', $product->retail_price) }}" min="0" step="100" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs text-emerald-600 dark:text-emerald-400 mb-1 font-semibold">Harga Grosir (Rp) *</label>
                    <input type="number" name="wholesale_price" value="{{ old('wholesale_price', $product->wholesale_price) }}" min="0" step="100" required class="w-full px-3 py-2 rounded-xl border border-emerald-300 dark:border-emerald-700 bg-white dark:bg-slate-800 text-sm font-bold text-emerald-600 dark:text-emerald-400">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1 font-semibold">Min. Qty Grosir *</label>
                    <input type="number" name="wholesale_min_qty" value="{{ old('wholesale_min_qty', $product->wholesale_min_qty) }}" min="1" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Stok Fisik Saat Ini *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-semibold">
                <span class="text-[11px] text-slate-400 mt-1 block">Jika diubah manual, sistem akan otomatis mencatat log penyesuaian kartu stok.</span>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Batas Minimum Peringatan *</label>
                <input type="number" name="min_stock_alert" value="{{ old('min_stock_alert', $product->min_stock_alert) }}" min="0" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-semibold">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3">
            <a href="{{ route('products.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

