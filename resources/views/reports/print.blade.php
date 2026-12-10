<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan NiagaTrack — {{ $startDate }} s/d {{ $endDate }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 10pt;
            }
            .print-container {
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

    <!-- Top Action Bar (No Print) -->
    <div class="no-print max-w-6xl mx-auto mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('reports.index', request()->query()) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white text-slate-700 border border-slate-300 hover:bg-slate-50 text-xs font-semibold shadow-xs">
            &larr; Kembali ke Filter Laporan
        </a>

        <button onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 active:scale-[0.98] transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Dokumen PDF (A4 Landscape)</span>
        </button>
    </div>

    <!-- Printable Report Container -->
    <div class="print-container max-w-6xl mx-auto bg-white text-slate-900 rounded-3xl p-8 sm:p-10 shadow-xl border border-slate-200">
        
        <!-- Kop Surat Resmi NiagaTrack -->
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-slate-900 text-white font-black text-2xl flex items-center justify-center">
                    NT
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900 uppercase">
                        {{ config('app.name', 'NiagaTrack') }}
                    </h1>
                    <p class="text-xs text-slate-600 font-medium">
                        Sistem Informasi Penjualan POS, Manajemen Toko Gudang, & Tracking Logistik
                    </p>
                    <p class="text-[11px] text-slate-500">
                        Kawasan Industri Niaga Center Blok B-12 — Email: finance@niagatrack.local
                    </p>
                </div>
            </div>

            <div class="text-right">
                <h2 class="text-lg font-extrabold uppercase tracking-widest text-slate-900">
                    LAPORAN PENJUALAN & ARUS KAS
                </h2>
                <p class="text-xs text-slate-600 mt-1">
                    Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong>
                </p>
                <p class="text-[10px] text-slate-400">
                    Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y H:i') }}
                </p>
            </div>
        </div>

        <!-- Summary KPI Metrics Boxes -->
        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                <span class="text-[10px] uppercase font-bold text-slate-500 block">Total Omzet Kas Masuk</span>
                <span class="text-base font-extrabold text-emerald-700 block mt-1 font-mono">
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </span>
            </div>
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                <span class="text-[10px] uppercase font-bold text-slate-500 block">Total Kas Tunai (Cash)</span>
                <span class="text-base font-extrabold text-slate-900 block mt-1 font-mono">
                    Rp {{ number_format($totalCash, 0, ',', '.') }}
                </span>
            </div>
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                <span class="text-[10px] uppercase font-bold text-slate-500 block">Total Transfer Bank</span>
                <span class="text-base font-extrabold text-blue-700 block mt-1 font-mono">
                    Rp {{ number_format($totalTransfer, 0, ',', '.') }}
                </span>
            </div>
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                <span class="text-[10px] uppercase font-bold text-slate-500 block">Total Piutang Tertunggak</span>
                <span class="text-base font-extrabold text-rose-700 block mt-1 font-mono">
                    Rp {{ number_format($totalReceivables, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Detailed Transactions Table -->
        <div class="mb-8">
            <table class="w-full text-[11px] border border-slate-300">
                <thead>
                    <tr class="bg-slate-100 font-bold uppercase text-slate-900 border-b border-slate-300">
                        <th class="py-2 px-2 text-center border-r border-slate-300 w-8">No</th>
                        <th class="py-2 px-2 border-r border-slate-300">No. Invoice</th>
                        <th class="py-2 px-2 border-r border-slate-300">Tanggal</th>
                        <th class="py-2 px-2 border-r border-slate-300">Pelanggan</th>
                        <th class="py-2 px-2 border-r border-slate-300">Metode Kirim</th>
                        <th class="py-2 px-2 text-right border-r border-slate-300">Subtotal</th>
                        <th class="py-2 px-2 text-right border-r border-slate-300">Ongkir</th>
                        <th class="py-2 px-2 text-right border-r border-slate-300">Grand Total</th>
                        <th class="py-2 px-2 text-right border-r border-slate-300">Dibayar</th>
                        <th class="py-2 px-2 text-right border-r border-slate-300">Piutang</th>
                        <th class="py-2 px-2 text-center border-r border-slate-300">Bayar</th>
                        <th class="py-2 px-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($transactions as $index => $trx)
                        <tr>
                            <td class="py-1.5 px-2 text-center border-r border-slate-200 font-mono">{{ $index + 1 }}</td>
                            <td class="py-1.5 px-2 font-mono font-bold border-r border-slate-200">{{ $trx->invoice_number }}</td>
                            <td class="py-1.5 px-2 border-r border-slate-200 font-mono">{{ $trx->created_at->format('d/m/Y') }}</td>
                            <td class="py-1.5 px-2 border-r border-slate-200 truncate max-w-[130px]">{{ $trx->customer_name ?: 'Walk-In' }}</td>
                            <td class="py-1.5 px-2 border-r border-slate-200 truncate max-w-[110px]">{{ $trx->shippingMethod?->name ?? '-' }}</td>
                            <td class="py-1.5 px-2 text-right border-r border-slate-200 font-mono">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                            <td class="py-1.5 px-2 text-right border-r border-slate-200 font-mono">Rp {{ number_format($trx->shipping_cost, 0, ',', '.') }}</td>
                            <td class="py-1.5 px-2 text-right font-bold border-r border-slate-200 font-mono">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                            <td class="py-1.5 px-2 text-right font-bold text-emerald-800 border-r border-slate-200 font-mono">Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}</td>
                            <td class="py-1.5 px-2 text-right font-bold text-rose-700 border-r border-slate-200 font-mono">
                                {{ $trx->remaining_amount > 0 ? 'Rp ' . number_format($trx->remaining_amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="py-1.5 px-2 text-center uppercase font-semibold border-r border-slate-200">{{ $trx->payment_method }}</td>
                            <td class="py-1.5 px-2 text-center uppercase font-bold">{{ $trx->payment_status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="py-6 text-center text-slate-400">Tidak ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 2-Party Signature Blocks -->
        <div class="grid grid-cols-2 gap-12 pt-6">
            <div class="text-center text-xs">
                <span class="text-slate-500 block mb-1">Dibuat & Diverifikasi Oleh:</span>
                <span class="font-bold text-slate-900 block">Bagian Keuangan & Kasir</span>
                <div class="h-20"></div>
                <div class="border-b border-slate-400 w-48 mx-auto"></div>
                <span class="text-slate-800 font-semibold block mt-1">( {{ auth()->user()->name ?? 'Petugas Keuangan' }} )</span>
                <span class="text-[10px] text-slate-400">NiagaTrack Finance</span>
            </div>

            <div class="text-center text-xs">
                <span class="text-slate-500 block mb-1">Disetujui & Diketahui Oleh:</span>
                <span class="font-bold text-slate-900 block">Pimpinan / Direktur Operasional</span>
                <div class="h-20"></div>
                <div class="border-b border-slate-400 w-48 mx-auto"></div>
                <span class="text-slate-800 font-semibold block mt-1">( ........................................ )</span>
                <span class="text-[10px] text-slate-400">Management NiagaTrack</span>
            </div>
        </div>

    </div>

</body>
</html>

