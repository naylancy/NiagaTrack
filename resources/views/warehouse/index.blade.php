@extends('layouts.app')

@section('title', 'Antrean Pemenuhan Gudang & Surat Jalan')

@section('content')
<div class="space-y-6" x-data="{ assignModal: false, activeOrder: null, selectedCourier: '', trackingNumber: '' }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Antrean Pemenuhan Gudang & Pengiriman</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                    Logistik
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Kelola status pemenuhan pesanan (Pending &rarr; Packing &rarr; Shipped), cetak Surat Jalan resmi, dan tugaskan kurir internal.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('warehouse.inbound') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 transition-colors">
                <span>+ Stok Masuk</span>
            </a>
            <a href="{{ route('warehouse.opname') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 transition-colors">
                <span>Stok Opname</span>
            </a>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
        <a href="{{ route('warehouse.index', ['status' => 'all']) }}"
           class="px-4 py-2 rounded-xl font-bold flex items-center gap-2 transition-colors {{ $status === 'all' ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-sm' : 'bg-white dark:bg-[#111827] text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
            <span>Semua Aktif</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-slate-700 dark:bg-slate-200 text-white dark:text-slate-900">{{ $pendingCount + $packingCount + $shippedCount }}</span>
        </a>

        <a href="{{ route('warehouse.index', ['status' => 'pending']) }}"
           class="px-4 py-2 rounded-xl font-bold flex items-center gap-2 transition-colors {{ $status === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white dark:bg-[#111827] text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
            <span>Menunggu Gudang (Pending)</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-amber-500/20 text-amber-700 dark:text-amber-300">{{ $pendingCount }}</span>
        </a>

        <a href="{{ route('warehouse.index', ['status' => 'packing']) }}"
           class="px-4 py-2 rounded-xl font-bold flex items-center gap-2 transition-colors {{ $status === 'packing' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white dark:bg-[#111827] text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
            <span>Sedang Dikemas (Packing)</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-blue-500/20 text-blue-700 dark:text-blue-300">{{ $packingCount }}</span>
        </a>

        <a href="{{ route('warehouse.index', ['status' => 'shipped']) }}"
           class="px-4 py-2 rounded-xl font-bold flex items-center gap-2 transition-colors {{ $status === 'shipped' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white dark:bg-[#111827] text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800' }}">
            <span>Sedang Dikirim (Shipped)</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-emerald-500/20 text-emerald-700 dark:text-emerald-300">{{ $shippedCount }}</span>
        </a>
    </div>

    <!-- Orders Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($orders as $order)
            <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-5 shadow-xs hover:border-slate-300 dark:hover:border-slate-700 flex flex-col justify-between transition-all">
                
                <div>
                    <!-- Card Top -->
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <span class="font-mono text-xs font-bold text-slate-900 dark:text-white block">{{ $order->invoice_number }}</span>
                            <span class="text-[10px] font-mono text-emerald-600 dark:text-emerald-400 font-semibold">{{ $order->delivery_order_number }}</span>
                        </div>
                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase
                            @if($order->order_status === 'pending') bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20
                            @elseif($order->order_status === 'packing') bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20
                            @elseif($order->order_status === 'shipped') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20
                            @else bg-slate-500/10 text-slate-600
                            @endif">
                            {{ $order->order_status }}
                        </span>
                    </div>

                    <!-- Customer & Shipping Method -->
                    <div class="text-xs space-y-1 mb-3">
                        <p class="font-bold text-slate-800 dark:text-slate-200">{{ $order->customer_name ?: 'Pelanggan Walk-In' }}</p>
                        <p class="text-[11px] text-slate-500 flex items-center gap-1">
                            <span>🛵 {{ $order->shippingMethod?->name ?? 'Kurir' }}</span>
                            @if($order->tracking_number)
                                <span>•</span>
                                <span class="font-mono font-bold text-slate-700 dark:text-slate-300">{{ $order->tracking_number }}</span>
                            @endif
                        </p>
                        <p class="text-[11px] text-slate-600 dark:text-slate-400 line-clamp-2 bg-slate-50 dark:bg-slate-800/40 p-1.5 rounded-lg">
                            📍 {{ $order->shipping_address ?: 'Ambil langsung di counter kasir.' }}
                        </p>
                    </div>

                    <!-- Items Checklist Preview -->
                    <div class="border-t border-slate-100 dark:border-slate-800 pt-2 mb-3">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Daftar Barang ({{ $order->details->count() }} Jenis):</span>
                        <ul class="text-xs space-y-1 text-slate-700 dark:text-slate-300">
                            @foreach($order->details->take(3) as $d)
                                <li class="flex items-center justify-between text-[11px]">
                                    <span class="truncate pr-2">• {{ $d->product?->name }}</span>
                                    <span class="font-bold shrink-0 font-mono">{{ $d->qty }} {{ $d->product?->unit }}</span>
                                </li>
                            @endforeach
                            @if($order->details->count() > 3)
                                <li class="text-[10px] text-slate-400 italic">+ {{ $order->details->count() - 3 }} item lainnya...</li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Action Controls -->
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                    <!-- Delivery Order (Surat Jalan) Link -->
                    <a href="{{ route('warehouse.delivery-order', $order) }}" target="_blank"
                       class="w-full py-2 px-3 rounded-xl border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-300 flex items-center justify-center gap-1.5 transition-colors">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Cetak Surat Jalan (DO Fisik)</span>
                    </a>

                    <!-- Status Step Button -->
                    @if($order->order_status === 'pending')
                        <form action="{{ route('warehouse.orders.update-status', $order) }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_status" value="packing">
                            <button type="submit"
                                    class="w-full py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold shadow-xs transition-colors">
                                Mulai Kemas di Gudang &rarr;
                            </button>
                        </form>
                    @elseif($order->order_status === 'packing')
                        <button type="button"
                                @click="activeOrder = {{ $order->id }}; selectedCourier = '{{ $order->courier_id ?? '' }}'; trackingNumber = '{{ $order->tracking_number ?? '' }}'; assignModal = true;"
                                class="w-full py-2 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-xs transition-colors flex items-center justify-center gap-1">
                            <span>Tugaskan Kurir & Kirim &rarr;</span>
                        </button>
                    @elseif($order->order_status === 'shipped')
                        <div class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 text-center">
                            <span class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 block">
                                🛵 Kurir: {{ $order->courier?->name ?? 'Kurir NiagaTrack' }}
                            </span>
                            <a href="{{ route('tracking.public', ['invoice' => $order->invoice_number]) }}" target="_blank"
                               class="text-[11px] text-emerald-600 dark:text-emerald-300 font-bold hover:underline inline-block mt-0.5">
                                Pantau Live GPS Marker &rarr;
                            </a>
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937]">
                <p class="text-sm font-semibold text-slate-400">Tidak ada pesanan dalam antrean gudang saat ini.</p>
            </div>
        @endforelse
    </div>

    @if($orders->hasPages())
        <div class="p-4 bg-white dark:bg-[#111827] rounded-2xl border border-slate-200 dark:border-[#1F2937]">
            {{ $orders->links() }}
        </div>
    @endif

    <!-- Assign Courier Modal -->
    <div x-show="assignModal"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xs"
         style="display: none;">
        <div @click.away="assignModal = false" class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 max-w-md w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">Tugaskan Kurir & Berangkatkan</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Pilih kurir internal atau masukkan nomor resi ekspedisi.</p>

            <form :action="'/warehouse/orders/' + activeOrder + '/status'" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="order_status" value="shipped">

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Pilih Kurir Internal</label>
                    <select name="courier_id" x-model="selectedCourier" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-medium">
                        <option value="">-- Tanpa Kurir Internal / Ekspedisi Luar --</option>
                        @foreach($couriers as $cr)
                            <option value="{{ $cr->id }}">{{ $cr->name }} ({{ $cr->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Nomor Resi / Pelacakan</label>
                    <input type="text"
                           name="tracking_number"
                           x-model="trackingNumber"
                           placeholder="Misal: NT-EXP-202611-01 / JNE..."
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Catatan Serah Terima</label>
                    <input type="text"
                           name="notes"
                           placeholder="Paket rapi dalam kardus, siap diberangkatkan..."
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="assignModal = false" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30">
                        Berangkatkan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

