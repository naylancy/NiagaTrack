@extends('layouts.app')

@section('title', 'Tugas Pengiriman & Live GPS Radar Kurir')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto" x-data="courierApp()">
    
    <!-- Top Mobile-Friendly Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Tugas Pengiriman & Radar GPS</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Kurir NiagaTrack
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Kirim posisi GPS real-time via HTML5 Geolocation tanpa API key dan catat checkpoint status pengantaran.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('tracking.public') }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-300">
                <span>Buka Peta Pelacakan</span>
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Live GPS Radar Control Box -->
    <div class="p-6 rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white border border-slate-700 shadow-xl relative overflow-hidden">
        <!-- Background Radar Ring Decoration -->
        <div class="absolute -right-10 -bottom-10 w-44 h-44 rounded-full border border-emerald-500/20 pointer-events-none"
             :class="isTracking ? 'animate-ping' : ''"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-3.5 h-3.5 rounded-full"
                         :class="isTracking ? 'bg-emerald-400 animate-pulse ring-4 ring-emerald-500/30' : 'bg-slate-500'"></div>
                    <h3 class="text-lg font-bold tracking-tight">
                        <span x-text="isTracking ? 'Live GPS Radar: AKTIF' : 'Live GPS Radar: NON-AKTIF'"></span>
                    </h3>
                </div>

                <p class="text-xs text-slate-300 max-w-lg leading-relaxed">
                    Saat aktif, browser akan memancarkan koordinat satelit GPS Anda setiap beberapa detik ke server NiagaTrack agar pembeli & staf kantor dapat memantau pergerakan Anda secara real-time.
                </p>

                <!-- GPS Status Pills -->
                <div class="pt-2 flex flex-wrap items-center gap-2 text-xs font-mono">
                    <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-slate-300">
                        Lat: <strong class="text-white" x-text="coords.lat || '-'"></strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-slate-300">
                        Lng: <strong class="text-white" x-text="coords.lng || '-'"></strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-slate-300">
                        Akurasi: <strong class="text-emerald-400" x-text="coords.accuracy ? (Math.round(coords.accuracy) + 'm') : '-'"></strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-slate-300">
                        Ping Terakhir: <strong class="text-emerald-400" x-text="lastPing || 'Belum ada ping'"></strong>
                    </span>
                </div>
            </div>

            <!-- Master Toggle Button -->
            <div class="shrink-0 flex flex-col items-center gap-2">
                <button type="button"
                        @click="toggleGpsTracking()"
                        class="px-6 py-3.5 rounded-2xl font-bold text-sm shadow-lg active:scale-[0.98] transition-all duration-200 flex items-center gap-2"
                        :class="isTracking ? 'bg-rose-600 hover:bg-rose-500 text-white shadow-rose-600/30 ring-2 ring-rose-400' : 'bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-emerald-500/30'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span x-text="isTracking ? 'Matikan GPS Radar' : 'Mulai Live Tracking GPS'"></span>
                </button>
                <span class="text-[10px] text-slate-400 text-center" x-text="statusMessage || 'HTML5 Geolocation Standalone'"></span>
            </div>
        </div>
    </div>

    <!-- Active Tasks Section -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <span>Tugas Pengantaran Aktif</span>
                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-500 text-white">
                    {{ $activeDeliveries->count() }} Paket
                </span>
            </h2>
        </div>

        @forelse($activeDeliveries as $deliv)
            <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm space-y-4"
                 x-data="{
                     checkedItems: {},
                     showTrackings: false,
                     totalItems: {{ $deliv->details->count() }},
                     get checkedCount() {
                         return Object.values(this.checkedItems).filter(Boolean).length;
                     },
                     toggleAll(check) {
                         @foreach($deliv->details as $d)
                             this.checkedItems['{{ $d->id }}'] = check;
                         @endforeach
                     }
                 }">
                
                <!-- Card Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 dark:border-slate-800 pb-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-base text-slate-900 dark:text-white">{{ $deliv->invoice_number }}</span>
                            <span class="text-xs font-mono font-semibold text-emerald-600 dark:text-emerald-400">({{ $deliv->delivery_order_number }})</span>
                        </div>
                        <span class="text-[11px] text-slate-400">Diterbitkan: {{ $deliv->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold uppercase
                            {{ $deliv->order_status === 'shipped' ? 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/20' : 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20' }}">
                            {{ $deliv->order_status === 'shipped' ? 'Dalam Perjalanan' : 'Sedang Dikemas' }}
                        </span>
                        <a href="{{ route('warehouse.delivery-order', $deliv) }}" target="_blank"
                           class="px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                            Surat Jalan
                        </a>
                    </div>
                </div>

                <!-- Customer Details & Address -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-0.5">Nama & Kontak Penerima:</span>
                        <p class="font-bold text-slate-900 dark:text-white text-sm">{{ $deliv->customer_name ?: 'Pelanggan Walk-In' }}</p>
                        @if($deliv->customer_phone)
                            <a href="tel:{{ $deliv->customer_phone }}" class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400 font-bold mt-1 hover:underline">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span>Hubungi: {{ $deliv->customer_phone }}</span>
                            </a>
                        @endif
                    </div>

                    <div>
                        <span class="text-slate-400 block mb-0.5">Alamat Tujuan Pengantaran:</span>
                        <p class="text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-slate-800/50 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 leading-relaxed">
                            📍 {{ $deliv->shipping_address ?: 'Tidak ada alamat tercantum' }}
                        </p>
                    </div>
                </div>

                <!-- Interactive Checklist Muatan Barang -->
                <div class="border-t border-slate-100 dark:border-slate-800 pt-3 space-y-2.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                                📋 Checklist Barang yang Diantar:
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-mono font-bold"
                                  :class="checkedCount === totalItems ? 'bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400'"
                                  x-text="checkedCount + ' / ' + totalItems + ' Siap Diantar'">
                            </span>
                        </div>

                        <div class="flex items-center gap-2 text-xs">
                            <button type="button"
                                    @click="toggleAll(true)"
                                    class="text-emerald-600 dark:text-emerald-400 font-semibold hover:underline text-[11px]">
                                ✓ Centang Semua
                            </button>
                            <span class="text-slate-300 dark:text-slate-700">|</span>
                            <button type="button"
                                    @click="toggleAll(false)"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 text-[11px]">
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full transition-all duration-300 rounded-full"
                             :style="'width: ' + ((checkedCount / totalItems) * 100) + '%'"></div>
                    </div>

                    <!-- Checklist Items List -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                        @foreach($deliv->details as $d)
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border transition-all cursor-pointer select-none"
                                   :class="checkedItems['{{ $d->id }}'] ? 'bg-emerald-50/70 dark:bg-emerald-950/20 border-emerald-300 dark:border-emerald-800' : 'bg-slate-50 dark:bg-slate-800/40 border-slate-200 dark:border-slate-800 hover:border-slate-300'">
                                <input type="checkbox"
                                       x-model="checkedItems['{{ $d->id }}']"
                                       class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 dark:border-slate-700">
                                <div class="min-w-0 flex-1 text-xs">
                                    <div class="flex items-center justify-between gap-1">
                                        <span class="font-bold text-slate-900 dark:text-white truncate"
                                              :class="checkedItems['{{ $d->id }}'] ? 'line-through text-slate-400 dark:text-slate-500' : ''">
                                            {{ $d->product?->name }}
                                        </span>
                                        <span class="font-mono font-bold text-emerald-600 dark:text-emerald-400 shrink-0">
                                            {{ $d->qty }} {{ $d->product?->unit }}
                                        </span>
                                    </div>
                                    <span class="font-mono text-[10px] text-slate-400 block -mt-0.5">SKU: {{ $d->product?->sku }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Tracking Timeline & Checkpoints Collapsible -->
                <div class="border-t border-slate-100 dark:border-slate-800 pt-3">
                    <button type="button"
                            @click="showTrackings = !showTrackings"
                            class="flex items-center justify-between w-full text-xs font-semibold text-slate-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <span>Lacak Riwayat Checkpoint Pesanan ({{ $deliv->trackings->count() }})</span>
                        </span>
                        <svg class="w-3.5 h-3.5 transition-transform" :class="showTrackings ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="showTrackings"
                         x-transition
                         class="mt-3 pl-4 border-l-2 border-emerald-500/40 space-y-2 text-xs"
                         style="display: none;">
                        @forelse($deliv->trackings->reverse() as $tr)
                            <div class="relative pb-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-bold text-slate-900 dark:text-white">{{ $tr->status_title }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $tr->created_at->format('H:i, d M Y') }}</span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $tr->description }}</p>
                                @if($tr->latitude && $tr->longitude)
                                    <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-mono">📍 {{ number_format($tr->latitude, 4) }}, {{ number_format($tr->longitude, 4) }}</span>
                                @endif
                            </div>
                        @empty
                            <p class="text-[11px] text-slate-400 italic">Belum ada riwayat checkpoint perjalanan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Checkpoints & Completion Action Controls -->
                <div class="border-t border-slate-100 dark:border-slate-800 pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <!-- Quick Checkpoints -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-[11px] font-bold text-slate-500 uppercase mr-1">Update Status:</span>

                        <button type="button"
                                @click="sendCheckpoint({{ $deliv->id }}, 'Kurir Menuju Lokasi', 'Kurir sedang dalam perjalanan menuju alamat pembeli.')"
                                class="px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-[11px] font-semibold text-slate-700 dark:text-slate-300 transition-colors">
                            🛵 Menuju Lokasi
                        </button>

                        <button type="button"
                                @click="sendCheckpoint({{ $deliv->id }}, 'Tertahan Kemacetan', 'Kurir mengabarkan keterlambatan singkat karena lalu lintas padat.')"
                                class="px-2.5 py-1.5 rounded-lg border border-amber-300 dark:border-amber-700 hover:bg-amber-50 dark:hover:bg-amber-950/20 text-[11px] font-semibold text-amber-700 dark:text-amber-400 transition-colors">
                            ⚠️ Macet
                        </button>

                        <button type="button"
                                @click="sendCheckpoint({{ $deliv->id }}, 'Kurir Tiba di Alamat', 'Kurir telah sampai di depan alamat tujuan penerima.')"
                                class="px-2.5 py-1.5 rounded-lg border border-blue-300 dark:border-blue-700 hover:bg-blue-50 dark:hover:bg-blue-950/20 text-[11px] font-semibold text-blue-700 dark:text-blue-400 transition-colors">
                            📍 Sampai di Lokasi
                        </button>
                    </div>

                    <!-- Complete Delivery Button -->
                    <div>
                        <button type="button"
                                @click="openCompleteModal({{ $deliv->id }}, '{{ $deliv->invoice_number }}')"
                                class="w-full sm:w-auto px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-600/20 flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Selesaikan Pengiriman</span>
                        </button>
                    </div>
                </div>

            </div>
        @empty
            <div class="py-12 text-center bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937]">
                <p class="text-sm font-semibold text-slate-400">Tidak ada tugas pengantaran aktif saat ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Completed Today History -->
    @if($completedToday->isNotEmpty())
        <div class="space-y-3 pt-4">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                Pengantaran Selesai Hari Ini ({{ $completedToday->count() }})
            </h3>

            <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] divide-y divide-slate-100 dark:divide-slate-800 overflow-hidden">
                @foreach($completedToday as $c)
                    <div class="p-4 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-mono font-bold text-slate-900 dark:text-white">{{ $c->invoice_number }}</span>
                            <span class="text-slate-400 block mt-0.5">Penerima: {{ $c->customer_name ?: 'Walk-In' }}</span>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                Selesai {{ $c->updated_at->format('H:i') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Complete Delivery Modal -->
    <div x-show="completeModalOpen"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-xs"
         style="display: none;">
        <div @click.away="completeModalOpen = false" class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 max-w-md w-full shadow-2xl">
            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">Konfirmasi Selesai Pengantaran</h3>
            <p class="text-xs text-slate-500 mb-4">Invoice: <strong class="text-slate-900 dark:text-white font-mono" x-text="completingInvoice"></strong></p>

            <form :action="'/courier/orders/' + completingOrderId + '/complete'" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="latitude" :value="coords.lat || ''">
                <input type="hidden" name="longitude" :value="coords.lng || ''">

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Catatan Penerima / Bukti Serah Terima</label>
                    <input type="text"
                           name="receiver_note"
                           required
                           placeholder="Diterima oleh Pak Andi langsung / Ditaruh di pos satpam..."
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="completeModalOpen = false" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30">
                        Selesaikan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function courierApp() {
    return {
        isTracking: false,
        watchId: null,
        coords: { lat: null, lng: null, accuracy: null },
        lastPing: null,
        statusMessage: '',
        activeOrders: @json($activeDeliveries->pluck('id')),
        completeModalOpen: false,
        completingOrderId: null,
        completingInvoice: '',

        toggleGpsTracking() {
            if (this.isTracking) {
                this.stopGps();
            } else {
                this.startGps();
            }
        },

        startGps() {
            if (!("geolocation" in navigator)) {
                alert('Browser Anda tidak mendukung HTML5 Geolocation.');
                return;
            }

            this.statusMessage = 'Menghubungkan ke satelit GPS...';

            this.watchId = navigator.geolocation.watchPosition(
                (position) => {
                    this.isTracking = true;
                    this.coords.lat = position.coords.latitude;
                    this.coords.lng = position.coords.longitude;
                    this.coords.accuracy = position.coords.accuracy;
                    this.statusMessage = 'Radar GPS aktif & memancarkan koordinat.';

                    // Send coordinates to server for all active deliveries
                    this.broadcastLocation(position.coords.latitude, position.coords.longitude);
                },
                (error) => {
                    console.error('GPS Error:', error);
                    let msg = 'Gagal mengakses GPS: ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            msg += 'Izin akses lokasi ditolak oleh pengguna.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            msg += 'Sinyal lokasi tidak tersedia.';
                            break;
                        case error.TIMEOUT:
                            msg += 'Waktu permintaan lokasi habis.';
                            break;
                        default:
                            msg += error.message;
                    }
                    this.statusMessage = msg;
                    alert(msg + '\n\nCatatan: Pastikan browser diakses via HTTPS atau localhost agar GPS diizinkan.');
                    this.stopGps();
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 5000
                }
            );
        },

        stopGps() {
            if (this.watchId !== null) {
                navigator.geolocation.clearWatch(this.watchId);
                this.watchId = null;
            }
            this.isTracking = false;
            this.statusMessage = 'Pelacakan GPS dihentikan.';
        },

        async broadcastLocation(lat, lng) {
            if (!this.activeOrders || this.activeOrders.length === 0) return;

            // Broadcast for primary active order
            const targetOrderId = this.activeOrders[0];

            try {
                const response = await fetch("{{ route('courier.update-location') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        transaction_id: targetOrderId,
                        latitude: lat,
                        longitude: lng,
                        status_note: 'Update posisi GPS kurir otomatis'
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    this.lastPing = data.updated_at || new Date().toLocaleTimeString();
                }
            } catch (err) {
                console.error('Ping GPS error:', err);
            }
        },

        async sendCheckpoint(orderId, statusTitle, description) {
            try {
                const response = await fetch("{{ route('courier.add-checkpoint') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        transaction_id: orderId,
                        status_title: statusTitle,
                        description: description,
                        latitude: this.coords.lat,
                        longitude: this.coords.lng
                    })
                });

                if (response.ok) {
                    alert('Checkpoint: "' + statusTitle + '" berhasil diperbarui!');
                }
            } catch (err) {
                alert('Gagal mengirim checkpoint: ' + err.message);
            }
        },

        openCompleteModal(orderId, invoice) {
            this.completingOrderId = orderId;
            this.completingInvoice = invoice;
            this.completeModalOpen = true;
        }
    };
}
</script>
@endpush

