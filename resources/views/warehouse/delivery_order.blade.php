<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Jalan {{ $transaction->delivery_order_number }} — {{ config('app.name', 'NiagaTrack') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .do-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased p-4 sm:p-8">

    <!-- Action Bar (No Print) -->
    <div class="no-print max-w-4xl mx-auto mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('warehouse.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white text-slate-700 border border-slate-300 hover:bg-slate-50 text-xs font-semibold shadow-xs">
            &larr; Kembali ke Antrean Gudang
        </a>

        <button onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 active:scale-[0.98] transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Surat Jalan (Print DO)</span>
        </button>
    </div>

    <!-- Printable Delivery Order Container (A4 Clean White Document) -->
    <div class="do-container max-w-4xl mx-auto bg-white text-slate-900 rounded-3xl p-8 sm:p-12 shadow-xl border border-slate-200">
        
        <!-- Header Kop NiagaTrack Formal -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-5">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-slate-900 text-white font-black text-2xl flex items-center justify-center">
                    NT
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 uppercase">
                        {{ config('app.name', 'NiagaTrack') }}
                    </h1>
                    <p class="text-xs text-slate-600 font-medium">
                        Divisi Logistik, Pergudangan & Distribusi Pengiriman
                    </p>
                    <p class="text-[11px] text-slate-500">
                        Kawasan Industri Niaga Center Blok B-12 — Telp: (021) 7890-1234
                    </p>
                </div>
            </div>

            <div class="text-right">
                <h2 class="text-xl font-extrabold uppercase tracking-widest text-slate-900">
                    SURAT JALAN
                </h2>
                <p class="text-xs font-mono font-bold text-emerald-700 mt-1">
                    No: {{ $transaction->delivery_order_number }}
                </p>
                <p class="text-[11px] text-slate-500">
                    Ref Invoice: {{ $transaction->invoice_number }}
                </p>
            </div>
        </div>

        <!-- Meta Identitas Pengiriman (2 Kolom) -->
        <div class="grid grid-cols-2 gap-6 py-6 border-b border-slate-200 text-xs">
            <div class="space-y-1.5">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Identitas Penerima (Tujuan):</span>
                <p class="text-base font-bold text-slate-900">{{ $transaction->customer_name ?: 'Pelanggan Walk-In' }}</p>
                <p class="text-slate-700"><strong>No. Telepon / WA:</strong> {{ $transaction->customer_phone ?: '-' }}</p>
                <p class="text-slate-700 leading-relaxed">
                    <strong>Alamat Lengkap:</strong><br>
                    {{ $transaction->shipping_address ?: 'Ambil langsung di Counter NiagaTrack' }}
                </p>
            </div>

            <div class="space-y-1.5 bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Informasi Logistik & Pengiriman:</span>
                <div class="flex justify-between py-0.5 border-b border-slate-200">
                    <span class="text-slate-500">Tanggal Terbit:</span>
                    <span class="font-bold text-slate-900">{{ $transaction->created_at->format('d F Y') }}</span>
                </div>
                <div class="flex justify-between py-0.5 border-b border-slate-200">
                    <span class="text-slate-500">Metode Pengiriman:</span>
                    <span class="font-bold text-slate-900">{{ $transaction->shippingMethod?->name ?? 'Kurir Internal' }}</span>
                </div>
                <div class="flex justify-between py-0.5 border-b border-slate-200">
                    <span class="text-slate-500">Kurir Ditugaskan:</span>
                    <span class="font-bold text-slate-900">{{ $transaction->courier?->name ?? 'Armada Gudang' }}</span>
                </div>
                <div class="flex justify-between py-0.5">
                    <span class="text-slate-500">Nomor Resi / DO:</span>
                    <span class="font-mono font-bold text-emerald-700">{{ $transaction->tracking_number ?: $transaction->delivery_order_number }}</span>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Fisik Barang (TANPA NOMINAL HARGA, DENGAN CHECKBOX FISIK) -->
        <div class="py-6 border-b border-slate-200">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                    Daftar Fisik Muatan Barang (Harap Cek Fisik Bersama):
                </h3>
                <span class="text-[11px] text-slate-500 italic">
                    * Dokumen Surat Jalan Gudang resmi tidak mencantumkan nominal harga.
                </span>
            </div>

            <table class="w-full text-xs border border-slate-300">
                <thead>
                    <tr class="bg-slate-100 text-slate-900 font-bold uppercase border-b border-slate-300">
                        <th class="py-2.5 px-3 text-center w-12 border-r border-slate-300">No.</th>
                        <th class="py-2.5 px-3 w-32 border-r border-slate-300">Kode SKU</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Nama Barang / Deskripsi</th>
                        <th class="py-2.5 px-3 text-center w-36 border-r border-slate-300">Jumlah (Qty + Satuan)</th>
                        <th class="py-2.5 px-3 text-center w-28">Cek Fisik</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($transaction->details as $index => $detail)
                        <tr>
                            <td class="py-3 px-3 text-center border-r border-slate-200 font-mono">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3 px-3 font-mono font-bold text-slate-900 border-r border-slate-200">
                                {{ $detail->product?->sku }}
                            </td>
                            <td class="py-3 px-3 border-r border-slate-200 font-semibold text-slate-900">
                                {{ $detail->product?->name }}
                            </td>
                            <td class="py-3 px-3 text-center font-bold text-slate-900 border-r border-slate-200 text-sm font-mono">
                                {{ $detail->qty }} {{ $detail->product?->unit }}
                            </td>
                            <td class="py-3 px-3 text-center">
                                <!-- Kotak Checklist Fisik [ ] -->
                                <div class="inline-flex items-center justify-center w-5 h-5 border-2 border-slate-400 rounded-sm">
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Catatan Khusus Pengantaran -->
        <div class="py-4 border-b border-slate-200 text-xs">
            <span class="font-bold text-slate-700 block mb-1">Catatan Tambahan / Instruksi Khusus:</span>
            <p class="text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-200">
                {{ $transaction->notes ?: 'Harap periksa segel kemasan dan kuantiti barang saat penyerahan. Bila ada kerusakan fisik, segera buat berita acara.' }}
            </p>
        </div>

        <!-- 3-Party Signatures Block (Gudang, Kurir, Penerima) -->
        <div class="pt-8">
            <div class="grid grid-cols-3 gap-6 text-center text-xs">
                <!-- Pihak 1: Bagian Gudang -->
                <div class="flex flex-col justify-between h-36 border border-slate-200 rounded-xl p-3">
                    <div>
                        <span class="font-bold text-slate-900 block">Bagian Gudang</span>
                        <span class="text-[10px] text-slate-400">Yang Menyerahkan</span>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 w-32 mx-auto"></div>
                        <span class="text-[11px] font-semibold text-slate-800 block mt-1">( ................................ )</span>
                        <span class="text-[10px] text-slate-400">Staf Gudang NiagaTrack</span>
                    </div>
                </div>

                <!-- Pihak 2: Kurir -->
                <div class="flex flex-col justify-between h-36 border border-slate-200 rounded-xl p-3">
                    <div>
                        <span class="font-bold text-slate-900 block">Kurir Pengantar</span>
                        <span class="text-[10px] text-slate-400">Yang Membawa Muatan</span>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 w-32 mx-auto"></div>
                        <span class="text-[11px] font-semibold text-slate-800 block mt-1">
                            ( {{ $transaction->courier?->name ?? '................................' }} )
                        </span>
                        <span class="text-[10px] text-slate-400">Petugas Distribusi</span>
                    </div>
                </div>

                <!-- Pihak 3: Penerima -->
                <div class="flex flex-col justify-between h-36 border border-slate-200 rounded-xl p-3">
                    <div>
                        <span class="font-bold text-slate-900 block">Penerima Barang</span>
                        <span class="text-[10px] text-slate-400">Tanda Tangan & Cap Toko</span>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 w-32 mx-auto"></div>
                        <span class="text-[11px] font-semibold text-slate-800 block mt-1">
                            ( {{ $transaction->customer_name ?: '................................' }} )
                        </span>
                        <span class="text-[10px] text-slate-400">Tanggal: ......................</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>

