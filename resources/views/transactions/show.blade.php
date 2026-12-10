@extends('layouts.app')

@section('title', 'Detail Transaksi: ' . $transaction->invoice_number)

@section('content')
<div class="space-y-6" x-data="{ payModal: false, voidModal: false }">
    <!-- Top Header & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('transactions.index') }}" class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                    &larr; Riwayat
                </a>
                <span class="text-slate-300 dark:text-slate-700">/</span>
                <span class="font-mono text-xs font-bold text-slate-500 uppercase">{{ $transaction->invoice_number }}</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-3 mt-1">
                <span>Faktur #{{ $transaction->invoice_number }}</span>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold uppercase
                    @if($transaction->payment_status === 'paid') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20
                    @elseif($transaction->payment_status === 'dp') bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20
                    @elseif($transaction->payment_status === 'void') bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20
                    @else bg-slate-500/10 text-slate-600 dark:text-slate-400 border border-slate-500/20
                    @endif">
                    {{ $transaction->payment_status === 'paid' ? 'LUNAS' : ($transaction->payment_status === 'dp' ? 'UANG MUKA (DP)' : strtoupper($transaction->payment_status)) }}
                </span>
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Print Struk -->
            <a href="{{ route('pos.receipt', $transaction) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-semibold hover:bg-slate-50">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Struk POS</span>
            </a>

            <!-- Print Delivery Order (Surat Jalan Gudang) -->
            @if(in_array(auth()->user()->role, ['admin', 'gudang']))
                <a href="{{ route('warehouse.delivery-order', $transaction) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-blue-200 dark:border-blue-900 bg-blue-50/50 dark:bg-blue-950/20 text-blue-700 dark:text-blue-400 text-xs font-semibold hover:bg-blue-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Cetak Surat Jalan (DO)</span>
                </a>
            @endif

            <!-- Pelunasan Pembayaran Button -->
            @if($transaction->remaining_amount > 0 && $transaction->payment_status !== 'void' && in_array(auth()->user()->role, ['admin', 'kasir']))
                <button type="button"
                        @click="payModal = true"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/20">
                    <span>+ Catat Pelunasan</span>
                </button>
            @endif

            <!-- Void Transaction Button (Admin Only) -->
            @if(auth()->user()->isAdmin() && $transaction->payment_status !== 'void')
                <button type="button"
                        @click="voidModal = true"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-rose-300 dark:border-rose-900/60 bg-rose-50/60 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 text-xs font-semibold hover:bg-rose-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                    <span>Void Transaksi</span>
                </button>
            @endif
        </div>
    </div>

    <!-- 2 Column Details: Left (Items & Payment Info), Right (Customer & Shopee-Style Timeline) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left: Items & Financial Breakdown (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Items Table Card -->
            <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 shadow-sm">
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4 flex items-center justify-between">
                    <span>Rincian Barang yang Dipesan</span>
                    <span class="text-xs font-normal text-slate-400">{{ $transaction->details->count() }} Jenis Item</span>
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-400 font-semibold">
                                <th class="pb-2.5">Produk</th>
                                <th class="pb-2.5 text-center">Tipe Harga</th>
                                <th class="pb-2.5 text-right">Harga Satuan</th>
                                <th class="pb-2.5 text-center">Qty</th>
                                <th class="pb-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($transaction->details as $d)
                                <tr class="py-3">
                                    <td class="py-3 pr-2">
                                        <span class="font-bold text-slate-900 dark:text-white block">{{ $d->product?->name ?? 'Produk' }}</span>
                                        <span class="font-mono text-[10px] text-slate-400">{{ $d->product?->sku }}</span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-extrabold uppercase
                                            {{ $d->price_type === 'wholesale' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
                                            {{ $d->price_type === 'wholesale' ? 'Grosir' : 'Eceran' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right text-slate-600 dark:text-slate-300">
                                        Rp {{ number_format($d->unit_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-center font-bold text-slate-900 dark:text-white">
                                        {{ $d->qty }} {{ $d->product?->unit }}
                                    </td>
                                    <td class="py-3 text-right font-bold text-slate-900 dark:text-white">
                                        Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Financial Sums -->
                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-500">
                        <span>Subtotal Barang:</span>
                        <span class="font-semibold text-slate-900 dark:text-white">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($transaction->discount > 0)
                        <div class="flex justify-between text-rose-500">
                            <span>Potongan Diskon:</span>
                            <span class="font-semibold">- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($transaction->shipping_cost > 0)
                        <div class="flex justify-between text-slate-500">
                            <span>Ongkos Kirim Manual:</span>
                            <span class="font-semibold text-slate-900 dark:text-white">Rp {{ number_format($transaction->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-slate-900 dark:text-white">Total Tagihan:</span>
                        <span class="text-lg font-extrabold text-slate-900 dark:text-white">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-baseline pt-1">
                        <span class="font-bold text-emerald-600 dark:text-emerald-400">Total Dibayar:</span>
                        <span class="text-base font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                    </div>

                    @if($transaction->remaining_amount > 0)
                        <div class="flex justify-between items-baseline text-rose-600 dark:text-rose-400 font-bold pt-1 border-t border-dashed border-rose-200 dark:border-rose-900">
                            <span>SISA PIUTANG TEMPO:</span>
                            <span class="text-base">Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Meta details (Kasir, Kurir, Catatan) -->
            <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 shadow-sm text-xs space-y-3">
                <h4 class="font-bold text-slate-900 dark:text-white uppercase tracking-wider">Informasi Operasional:</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-slate-400 block">Petugas Kasir:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $transaction->user?->name ?? 'Kasir Utama' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Kurir Ditugaskan:</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $transaction->courier?->name ?? 'Belum Ditugaskan / Ambil Mandiri' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Metode Pembayaran:</span>
                        <span class="font-bold uppercase text-slate-800 dark:text-slate-200">{{ $transaction->payment_method }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Waktu Dibuat:</span>
                        <span class="text-slate-800 dark:text-slate-200">{{ $transaction->created_at->format('d F Y, H:i:s') }}</span>
                    </div>
                </div>
                @if($transaction->notes)
                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                        <span class="text-slate-400 block">Catatan Transaksi:</span>
                        <p class="text-slate-700 dark:text-slate-300 font-medium mt-0.5">{{ $transaction->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Customer, Shipping & Shopee-Style Vertical Stepper (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Customer Card -->
            <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 shadow-sm text-xs space-y-3">
                <h4 class="font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center justify-between">
                    <span>Identitas Penerima</span>
                    <span class="font-normal text-emerald-600 dark:text-emerald-400 font-mono">{{ $transaction->delivery_order_number }}</span>
                </h4>
                <div>
                    <span class="text-slate-400 block">Nama Penerima:</span>
                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $transaction->customer_name ?: 'Pelanggan Walk-In' }}</p>
                </div>
                <div>
                    <span class="text-slate-400 block">Nomor HP / WhatsApp:</span>
                    <p class="font-medium text-slate-800 dark:text-slate-200">{{ $transaction->customer_phone ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-slate-400 block">Metode Pengiriman:</span>
                    <p class="font-semibold text-emerald-600 dark:text-emerald-400">{{ $transaction->shippingMethod?->name ?? 'Ambil di Toko' }}</p>
                </div>
                <div>
                    <span class="text-slate-400 block">Alamat Tujuan Pengiriman:</span>
                    <p class="text-slate-700 dark:text-slate-300 font-medium mt-0.5">{{ $transaction->shipping_address ?: 'Ambil langsung di counter kasir.' }}</p>
                </div>
            </div>

            <!-- Shopee-Style Vertical Stepper Timeline -->
            <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span>Timeline Pelacakan Pengiriman</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </h4>
                    <a href="{{ route('tracking.public', ['invoice' => $transaction->invoice_number]) }}" target="_blank"
                       class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold hover:underline">
                        Lihat Peta GPS &rarr;
                    </a>
                </div>

                <!-- Stepper Container -->
                <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-800">
                    @forelse($transaction->trackings as $index => $track)
                        <div class="relative group">
                            <!-- Bullet Marker -->
                            <div class="absolute -left-6 top-1 w-4.5 h-4.5 rounded-full flex items-center justify-center
                                {{ $loop->last ? 'bg-emerald-500 text-white ring-4 ring-emerald-500/20' : 'bg-slate-300 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}">
                                <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3" />
                                </svg>
                            </div>

                            <!-- Content -->
                            <div class="text-xs">
                                <div class="flex items-center justify-between">
                                    <h5 class="font-bold text-slate-900 dark:text-white {{ $loop->last ? 'text-emerald-600 dark:text-emerald-400' : '' }}">
                                        {{ $track->status_title }}
                                    </h5>
                                    <span class="text-[10px] text-slate-400 font-mono">
                                        {{ $track->created_at->format('d M H:i') }}
                                    </span>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
                                    {{ $track->description }}
                                </p>
                                @if($track->latitude && $track->longitude)
                                    <div class="mt-1 flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 font-mono">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        </svg>
                                        <span>GPS: {{ number_format($track->latitude, 5) }}, {{ number_format($track->longitude, 5) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada catatan status logistik.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Catat Pelunasan Pembayaran -->
    <div x-show="payModal"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xs"
         style="display: none;">
        <div @click.away="payModal = false" class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 max-w-md w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">Catat Pembayaran / Pelunasan</h3>
            <p class="text-xs text-slate-500 mb-4">Sisa piutang tertunggak: <strong class="text-rose-600">Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}</strong></p>

            <form action="{{ route('transactions.update-payment', $transaction) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Metode Pembayaran *</label>
                    <select name="payment_method" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold">
                        <option value="cash">💵 Tunai (Cash)</option>
                        <option value="transfer">💳 Transfer Bank</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Jumlah Uang Diterima (Rp) *</label>
                    <input type="number"
                           name="additional_amount"
                           value="{{ $transaction->remaining_amount }}"
                           max="{{ $transaction->remaining_amount }}"
                           min="1"
                           required
                           class="w-full px-3 py-2 rounded-xl border border-emerald-300 dark:border-emerald-700 bg-white dark:bg-slate-800 text-sm font-bold text-emerald-600 dark:text-emerald-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Catatan Pelunasan</label>
                    <input type="text" name="notes" placeholder="Contoh: Diterima lunas di toko" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="payModal = false" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30">
                        Simpan Pelunasan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Void Transaksi (Admin Only) -->
    @if(auth()->user()->isAdmin())
        <div x-show="voidModal"
             x-transition
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xs"
             style="display: none;">
            <div @click.away="voidModal = false" class="bg-white dark:bg-[#111827] rounded-3xl border border-rose-200 dark:border-rose-900/50 p-6 max-w-md w-full shadow-2xl">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Batalkan & Void Transaksi?</h3>
                        <p class="text-xs text-rose-600 dark:text-rose-400">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">
                    Sistem akan secara otomatis <strong>mengembalikan seluruh stok produk</strong> ke inventaris gudang dan mencatat log mutasi pembatalan.
                </p>

                <form action="{{ route('transactions.void', $transaction) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Alasan Pembatalan / Void *</label>
                        <input type="text" name="void_reason" required placeholder="Contoh: Kesalahan input kasir / Pembeli membatalkan" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="voidModal = false" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md shadow-rose-600/30">
                            Ya, Konfirmasi VOID
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

