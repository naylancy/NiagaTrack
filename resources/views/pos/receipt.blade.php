<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaction->invoice_number }} — {{ config('app.name', 'NiagaTrack') }}</title>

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
            .receipt-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 dark:bg-slate-900 font-sans text-slate-800 antialiased p-4 sm:p-8">

    <!-- Top Action Bar (No Print) -->
    <div class="no-print max-w-lg mx-auto mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('pos.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 text-xs font-semibold shadow-xs transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Transaksi Baru</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('transactions.show', $transaction) }}"
               class="inline-flex items-center gap-1 px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold hover:bg-slate-50">
                Detail
            </a>
            <button onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 active:scale-[0.98] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Struk (Print)</span>
            </button>
        </div>
    </div>

    <!-- Printable Receipt Container (Always Crisp Clean White) -->
    <div class="receipt-container max-w-lg mx-auto bg-white text-slate-900 rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200">
        
        <!-- Header Kop NiagaTrack -->
        <div class="text-center pb-4 border-b border-slate-200">
            <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-600 text-white font-black text-xl mb-1.5 shadow-sm">
                NT
            </div>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-900 uppercase">
                {{ config('app.name', 'NiagaTrack') }}
            </h2>
            <p class="text-xs text-slate-500">
                Pusat Grosir & Eceran Kebutuhan Usaha & Toko Kelontong
            </p>
            <p class="text-[11px] text-slate-400 mt-0.5">
                Jl. Niaga Raya No. 88, Sentra Logistik Nasional — CS: (021) 7890-1234
            </p>
        </div>

        <!-- Meta Info -->
        <div class="py-3 border-b border-slate-200 text-xs grid grid-cols-2 gap-y-1">
            <div>
                <span class="text-slate-400">No. Invoice:</span>
                <span class="font-mono font-bold block text-slate-900">{{ $transaction->invoice_number }}</span>
            </div>
            <div class="text-right">
                <span class="text-slate-400">Tanggal:</span>
                <span class="font-medium block text-slate-900">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div>
                <span class="text-slate-400">Kasir:</span>
                <span class="font-medium block text-slate-900">{{ $transaction->user?->name ?? 'Kasir Utama' }}</span>
            </div>
            <div class="text-right">
                <span class="text-slate-400">Pelanggan:</span>
                <span class="font-bold block text-slate-900">{{ $transaction->customer_name ?: 'Pelanggan Walk-In' }}</span>
            </div>
            @if($transaction->customer_phone)
                <div>
                    <span class="text-slate-400">Telepon:</span>
                    <span class="font-medium block text-slate-900">{{ $transaction->customer_phone }}</span>
                </div>
            @endif
            <div class="{{ $transaction->customer_phone ? 'text-right' : 'col-span-2' }}">
                <span class="text-slate-400">Metode Kirim:</span>
                <span class="font-semibold block text-emerald-700">{{ $transaction->shippingMethod?->name ?? 'Ambil di Toko' }}</span>
            </div>
        </div>

        @if($transaction->shipping_address && !str_contains(strtolower($transaction->shippingMethod?->name ?? ''), 'ambil di toko'))
            <div class="py-2 border-b border-slate-200 text-[11px]">
                <span class="text-slate-400 font-medium">Alamat Antar Paket:</span>
                <p class="text-slate-800 font-medium mt-0.5">{{ $transaction->shipping_address }}</p>
            </div>
        @endif

        <!-- Itemized Table -->
        <div class="py-3 border-b border-slate-200">
            <table class="w-full text-xs">
                <thead>
                    <tr class="text-slate-400 border-b border-slate-100 text-left">
                        <th class="pb-1 font-semibold">Item & Qty</th>
                        <th class="pb-1 font-semibold text-right">Harga</th>
                        <th class="pb-1 font-semibold text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($transaction->details as $d)
                        <tr class="py-2">
                            <td class="py-2 pr-2">
                                <div class="font-bold text-slate-900">{{ $d->product?->name ?? 'Produk' }}</div>
                                <div class="text-[11px] text-slate-400 flex items-center gap-1.5 mt-0.5">
                                    <span class="font-mono">{{ $d->product?->sku }}</span>
                                    <span>•</span>
                                    <span>{{ $d->qty }} {{ $d->product?->unit }}</span>
                                    @if($d->price_type === 'wholesale')
                                        <span class="px-1 py-0.2 rounded text-[9px] font-extrabold uppercase bg-emerald-100 text-emerald-800">
                                            Grosir
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-2 text-right text-slate-600 align-top">
                                Rp {{ number_format($d->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="py-2 text-right font-bold text-slate-900 align-top">
                                Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals Calculation Block -->
        <div class="py-3 border-b border-slate-200 space-y-1 text-xs">
            <div class="flex justify-between text-slate-600">
                <span>Subtotal Barang:</span>
                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaction->discount > 0)
                <div class="flex justify-between text-rose-600">
                    <span>Potongan Diskon:</span>
                    <span>- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                </div>
            @endif
            @if($transaction->shipping_cost > 0)
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Ongkos Kirim:</span>
                    <span>Rp {{ number_format($transaction->shipping_cost, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between font-extrabold text-sm text-slate-900 pt-1 border-t border-slate-200">
                <span>TOTAL AKHIR:</span>
                <span class="text-base text-emerald-700">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Payment Breakdown -->
        <div class="py-3 border-b border-slate-200 text-xs space-y-1">
            <div class="flex justify-between">
                <span class="text-slate-500">Metode Bayar:</span>
                <span class="font-bold uppercase text-slate-800">{{ $transaction->payment_method }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Status Pembayaran:</span>
                <span class="font-extrabold uppercase
                    @if($transaction->payment_status === 'paid') text-emerald-600
                    @elseif($transaction->payment_status === 'dp') text-amber-600
                    @elseif($transaction->payment_status === 'void') text-rose-600
                    @else text-slate-600
                    @endif">
                    {{ $transaction->payment_status === 'paid' ? 'LUNAS' : ($transaction->payment_status === 'dp' ? 'UANG MUKA (DP)' : strtoupper($transaction->payment_status)) }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Jumlah Dibayar:</span>
                <span class="font-bold text-slate-900">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>

            @if($transaction->remaining_amount > 0)
                <div class="flex justify-between text-rose-600 font-bold pt-1 border-t border-dashed border-slate-200">
                    <span>SISA PIUTANG TEMPO:</span>
                    <span>Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <!-- Footer Struk & QR / Link Lacak -->
        <div class="text-center pt-4 space-y-2">
            <p class="text-xs font-semibold text-slate-700">
                Terima kasih atas kunjungan & kepercayaan Anda!
            </p>
            <p class="text-[11px] text-slate-400">
                Barang yang sudah dibeli tidak dapat ditukar kecuali dengan perjanjian tertulis.
            </p>
            <div class="pt-2 text-[10px] text-slate-400 font-mono">
                Lacak status & posisi kurir: <br>
                <span class="text-emerald-700 font-bold underline">{{ url('/track-order?invoice='.$transaction->invoice_number) }}</span>
            </div>
        </div>

    </div>

</body>
</html>

