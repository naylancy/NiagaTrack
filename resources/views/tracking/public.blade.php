<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lacak Pesanan Real-Time — {{ config('app.name', 'NiagaTrack') }}</title>

    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('niagatrack_theme');
                if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .courier-pulse-marker {
            position: relative;
            width: 24px;
            height: 24px;
            background-color: #10B981;
            border: 3px solid #ffffff;
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.7);
        }
        .courier-pulse-marker::after {
            content: '';
            position: absolute;
            top: -6px;
            left: -6px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: rgba(16, 185, 129, 0.4);
            animation: pulse-ring 1.8s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.6); opacity: 1; }
            100% { transform: scale(1.8); opacity: 0; }
        }
    </style>
</head>
<body class="h-full bg-[#F8FAFC] dark:bg-[#0B1120] text-[#1E293B] dark:text-[#F1F5F9] font-sans antialiased transition-colors duration-300 ease-in-out flex flex-col justify-between"
      x-data="publicTrackingApp()">

    <!-- Standalone Top Bar -->
    <header class="w-full bg-white dark:bg-[#111827] border-b border-slate-200 dark:border-[#1F2937] sticky top-0 z-40 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-400 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-1.5">
                        {{ config('app.name', 'NiagaTrack') }}
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </span>
                    <span class="text-[10px] uppercase font-semibold text-slate-400 block -mt-0.5">Live Courier GPS Radar</span>
                </div>
            </a>

            <!-- Search Invoice Field in Nav & Theme Toggle -->
            <div class="flex items-center gap-3">
                <form action="{{ route('tracking.public') }}" method="GET" class="hidden sm:flex items-center relative">
                    <input type="text"
                           name="invoice"
                           value="{{ $invoice }}"
                           placeholder="Cek nomor invoice..."
                           class="w-56 pl-3 pr-8 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-900 dark:text-white font-mono uppercase focus:ring-2 focus:ring-emerald-500">
                    <button type="submit" class="absolute right-2 text-slate-400 hover:text-emerald-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>

                @auth
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold hover:bg-slate-800">
                        Login Petugas
                    </a>
                @endauth

                <button @click="toggleTheme()" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <svg x-show="!isDark" class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                    </svg>
                    <svg x-show="isDark" class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Tracking Area -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex-1 space-y-6">
        
        <!-- Search Banner when no transaction found or empty -->
        @if(!$transaction)
            <div class="max-w-xl mx-auto py-12 text-center space-y-4">
                <div class="w-16 h-16 rounded-3xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Lacak Pengiriman Pesanan</h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Masukkan Nomor Invoice untuk memantau pergerakan kurir di peta dan riwayat perjalanan paket.</p>
                </div>

                @if($error)
                    <div class="p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-700 dark:text-rose-400 text-xs">
                        {{ $error }}
                    </div>
                @endif

                <form action="{{ route('tracking.public') }}" method="GET" class="flex items-center gap-2 max-w-md mx-auto">
                    <input type="text"
                           name="invoice"
                           value="{{ $invoice }}"
                           required
                           placeholder="Contoh: INV-20261113-0001"
                           class="w-full px-4 py-3 rounded-2xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-mono uppercase text-slate-900 dark:text-white focus:ring-2 focus:ring-emerald-500 shadow-sm">
                    <button type="submit"
                            class="px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm shadow-md shadow-emerald-600/30 whitespace-nowrap">
                        Lacak
                    </button>
                </form>

                <p class="text-xs text-slate-400 pt-2">
                    💡 Contoh invoice demo aktif: <code class="px-1.5 py-0.5 rounded bg-slate-200 dark:bg-slate-800 text-emerald-600 font-mono font-bold">INV-20261113-0001</code>
                </p>
            </div>
        @else
            <!-- Active Tracking Display -->
            
            <!-- Order Header Card -->
            <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-mono font-semibold text-slate-400">FAKTUR:</span>
                            <span class="text-xl font-bold font-mono text-slate-900 dark:text-white">{{ $transaction->invoice_number }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                {{ $transaction->delivery_order_number }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            Penerima: <strong class="text-slate-800 dark:text-slate-200">{{ $transaction->customer_name ?: 'Pelanggan Walk-In' }}</strong> • 
                            Pengiriman: <strong class="text-emerald-600 dark:text-emerald-400">{{ $transaction->shippingMethod?->name ?? 'Kurir' }}</strong>
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 uppercase font-semibold block">Status Saat Ini:</span>
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold uppercase
                                @if($transaction->order_status === 'completed') bg-emerald-500 text-white
                                @elseif($transaction->order_status === 'shipped') bg-indigo-600 text-white animate-pulse
                                @elseif($transaction->order_status === 'packing') bg-blue-600 text-white
                                @else bg-slate-600 text-white
                                @endif"
                                x-text="orderStatus.toUpperCase()">
                                {{ strtoupper($transaction->order_status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                        <span>🛵 Kurir: <strong class="text-slate-900 dark:text-white" x-text="courierName">{{ $transaction->courier?->name ?? 'Armada NiagaTrack' }}</strong></span>
                        <span>•</span>
                        <span>Update GPS Terakhir: <strong class="text-emerald-600 dark:text-emerald-400 font-mono" x-text="lastUpdated">{{ $transaction->last_location_updated_at ? $transaction->last_location_updated_at->diffForHumans() : 'Belum ada koordinat' }}</strong></span>
                    </div>

                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span>Auto-polling live GPS aktif (tiap 6 detik)</span>
                    </div>
                </div>
            </div>

            <!-- 2 Column Layout: Interactive Leaflet Map (Left 7 Cols) + Shopee Stepper (Right 5 Cols) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- Leaflet.js Interactive Map Container (7 Cols) -->
                <div class="lg:col-span-7 bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>Posisi Satelit Kurir (OpenStreetMap Standalone)</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                Tanpa API Key
                            </span>
                        </h3>
                        <button type="button" @click="centerToCourier()" class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
                            Pusatkan Peta
                        </button>
                    </div>

                    <!-- Map Canvas Container -->
                    <div class="relative w-full h-96 sm:h-[450px] rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 shadow-inner">
                        <div id="liveTrackingMap" class="w-full h-full z-10"></div>
                        <div x-show="!hasCoords" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs flex flex-col items-center justify-center z-20 text-white p-6 text-center">
                            <svg class="w-10 h-10 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <p class="text-sm font-bold">Menunggu Pancaran GPS Kurir</p>
                            <p class="text-xs text-slate-300 mt-1 max-w-sm">Kurir belum menyalakan Live GPS Radar dari browser mereka atau paket masih dalam antrean gudang.</p>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/40 text-slate-500 dark:text-slate-400 text-[11px] flex items-center justify-between">
                        <span>Peta dirender menggunakan <strong>Leaflet.js & OpenStreetMap</strong> gratis dan mandiri.</span>
                        <span class="font-mono text-emerald-600 dark:text-emerald-400 font-semibold" x-text="coordsText"></span>
                    </div>
                </div>

                <!-- Shopee-Style Vertical Stepper Timeline (Right 5 Cols) -->
                <div class="lg:col-span-5 bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>Riwayat Perjalanan Paket</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        </h3>
                        <span class="text-xs text-slate-400" x-text="trackings.length + ' Checkpoint'"></span>
                    </div>

                    <!-- Vertical Stepper List -->
                    <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200 dark:before:bg-slate-800 max-h-[460px] overflow-y-auto pr-1">
                        <template x-for="(track, index) in trackings" :key="track.id">
                            <div class="relative">
                                <!-- Marker Bullet -->
                                <div class="absolute -left-6 top-1 w-4.5 h-4.5 rounded-full flex items-center justify-center"
                                     :class="index === 0 ? 'bg-emerald-500 text-white ring-4 ring-emerald-500/20' : 'bg-slate-300 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                                    <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 8 8">
                                        <circle cx="4" cy="4" r="3" />
                                    </svg>
                                </div>

                                <div class="text-xs">
                                    <div class="flex items-center justify-between">
                                        <h5 class="font-bold text-slate-900 dark:text-white"
                                            :class="index === 0 ? 'text-emerald-600 dark:text-emerald-400 font-extrabold' : ''"
                                            x-text="track.status_title"></h5>
                                        <span class="text-[10px] text-slate-400 font-mono" x-text="track.time + ' (' + track.date + ')'"></span>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-400 mt-1 leading-relaxed" x-text="track.description"></p>
                                    
                                    <template x-if="track.latitude && track.longitude">
                                        <div class="mt-1 flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 font-mono">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            </svg>
                                            <span x-text="'Koordinat: ' + track.latitude.toFixed(5) + ', ' + track.longitude.toFixed(5)"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

            </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="w-full text-center py-6 text-xs text-slate-500 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#0F172A] transition-colors">
        © 2026 {{ config('app.name', 'NiagaTrack') }} — Real-Time Standalone Logistics & Courier Radar.
    </footer>

    @if($transaction)
    @php
        $initialTrackingsJson = json_encode($transaction->trackings->map(function ($t) {
            return [
                'id' => $t->id,
                'status_title' => $t->status_title,
                'description' => $t->description,
                'latitude' => $t->latitude ? (float) $t->latitude : null,
                'longitude' => $t->longitude ? (float) $t->longitude : null,
                'time' => $t->created_at->format('H:i'),
                'date' => $t->created_at->format('d M Y'),
            ];
        })->reverse()->values(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    @endphp
    <script>
    function publicTrackingApp() {
        return {
            isDark: document.documentElement.classList.contains('dark'),
            invoiceNumber: '{{ $transaction->invoice_number }}',
            orderStatus: '{{ $transaction->order_status }}',
            courierName: '{{ $transaction->courier?->name ?? "Kurir NiagaTrack" }}',
            lastUpdated: '{{ $transaction->last_location_updated_at ? $transaction->last_location_updated_at->diffForHumans() : "Belum ada update GPS" }}',
            currentLat: {{ $transaction->current_lat ? (float)$transaction->current_lat : 'null' }},
            currentLng: {{ $transaction->current_lng ? (float)$transaction->current_lng : 'null' }},
            hasCoords: {{ $transaction->current_lat && $transaction->current_lng ? 'true' : 'false' }},
            trackings: {!! $initialTrackingsJson !!},
            map: null,
            courierMarker: null,
            pollTimer: null,

            get coordsText() {
                if (this.currentLat && this.currentLng) {
                    return `Posisi: ${this.currentLat.toFixed(5)}, ${this.currentLng.toFixed(5)}`;
                }
                return 'Belum ada sinyal GPS aktif';
            },

            init() {
                this.$nextTick(() => {
                    this.initMap();
                    this.startAutoPolling();
                });
            },

            toggleTheme() {
                this.isDark = !this.isDark;
                if (this.isDark) {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('niagatrack_theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('niagatrack_theme', 'light');
                }
            },

            initMap() {
                const mapEl = document.getElementById('liveTrackingMap');
                if (!mapEl) return;

                const defaultLat = this.currentLat || -6.208763;
                const defaultLng = this.currentLng || 106.845599;

                this.map = L.map('liveTrackingMap').setView([defaultLat, defaultLng], 14);

                // Add OpenStreetMap Tile Layer (Free, No API key)
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors | NiagaTrack Live',
                    maxZoom: 19
                }).addTo(this.map);

                if (this.currentLat && this.currentLng) {
                    this.createMarker(this.currentLat, this.currentLng);
                }
            },

            createMarker(lat, lng) {
                const pulseIcon = L.divIcon({
                    className: 'courier-pulse-marker',
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                this.courierMarker = L.marker([lat, lng], { icon: pulseIcon }).addTo(this.map);
                this.courierMarker.bindPopup(`<strong>🛵 ${this.courierName}</strong><br>Posisi kurir saat ini`).openPopup();
                this.hasCoords = true;
            },

            centerToCourier() {
                if (this.map && this.currentLat && this.currentLng) {
                    this.map.panTo([this.currentLat, this.currentLng]);
                }
            },

            startAutoPolling() {
                this.pollTimer = setInterval(async () => {
                    try {
                        const response = await fetch(`/api/tracking/${this.invoiceNumber}/coords`);
                        if (response.ok) {
                            const data = await response.json();
                            if (data.success) {
                                this.orderStatus = data.order_status;
                                this.courierName = data.courier_name;
                                this.lastUpdated = data.last_updated;
                                this.trackings = data.trackings;

                                if (data.current_lat && data.current_lng) {
                                    this.currentLat = data.current_lat;
                                    this.currentLng = data.current_lng;
                                    this.hasCoords = true;

                                    if (!this.courierMarker) {
                                        this.createMarker(data.current_lat, data.current_lng);
                                    } else {
                                        this.courierMarker.setLatLng([data.current_lat, data.current_lng]);
                                        this.map.panTo([data.current_lat, data.current_lng]);
                                    }
                                }
                            }
                        }
                    } catch (err) {
                        console.error('Polling error:', err);
                    }
                }, 6000); // Poll every 6 seconds
            }
        };
    }
    </script>
    @else
    <script>
    function publicTrackingApp() {
        return {
            isDark: document.documentElement.classList.contains('dark'),
            toggleTheme() {
                this.isDark = !this.isDark;
                if (this.isDark) {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('niagatrack_theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('niagatrack_theme', 'light');
                }
            }
        };
    }
    </script>
    @endif

</body>
</html>

