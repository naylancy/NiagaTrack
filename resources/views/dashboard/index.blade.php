@extends('layouts.app')

@section('title', 'Dashboard Analitik')

@section('content')
<div class="space-y-6" x-data="dashboardApp()">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Dashboard Analitik NiagaTrack</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Live Real-Time
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Ikhtisar performa penjualan POS, status piutang, stok gudang, dan pemenuhan pesanan hari ini.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('pos.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-medium text-xs sm:text-sm shadow-md shadow-emerald-600/20 active:scale-[0.98] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Transaksi Kasir (POS)</span>
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('reports.index') }}"
                   class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-xs sm:text-sm font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan</span>
                </a>
            @endif
        </div>
    </div>

    <!-- 4 Main KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- KPI 1: Omzet Hari Ini -->
        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs hover:-translate-y-0.5 hover:shadow-md dark:hover:shadow-slate-900/50 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Omzet Kas Masuk Hari Ini</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white truncate" x-text="'Rp ' + formatRupiah(kpis.today_sales)">
                    Rp {{ number_format($todaySales, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-1">
                    <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Total dana kasir diterima</span>
                </p>
            </div>
        </div>

        <!-- KPI 2: Jumlah Transaksi -->
        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs hover:-translate-y-0.5 hover:shadow-md dark:hover:shadow-slate-900/50 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jumlah Transaksi Hari Ini</span>
                <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    <span x-text="kpis.today_transactions_count">{{ $todayTransactionsCount }}</span> <span class="text-sm font-normal text-slate-500 dark:text-slate-400">Nota</span>
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Faktur terbit hari ini
                </p>
            </div>
        </div>

        <!-- KPI 3: Produk Menipis (Low-Stock Alert) -->
        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs hover:-translate-y-0.5 hover:shadow-md dark:hover:shadow-slate-900/50 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Peringatan Stok Menipis</span>
                <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-xl sm:text-2xl font-bold" :class="kpis.low_stock_count > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-900 dark:text-white'">
                    <span x-text="kpis.low_stock_count">{{ $lowStockCount }}</span> <span class="text-sm font-normal text-slate-500 dark:text-slate-400">SKU</span>
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    <span x-show="kpis.low_stock_count > 0" class="text-amber-600 dark:text-amber-400 font-semibold">Perlu restock segera</span>
                    <span x-show="kpis.low_stock_count <= 0" style="display: none;">Semua stok aman terkendali</span>
                </p>
            </div>
        </div>

        <!-- KPI 4: Piutang Belum Lunas (DP & Unpaid) -->
        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs hover:-translate-y-0.5 hover:shadow-md dark:hover:shadow-slate-900/50 transition-all duration-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Piutang Belum Lunas</span>
                <div class="w-9 h-9 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-xl sm:text-2xl font-bold text-rose-600 dark:text-rose-400 truncate" x-text="'Rp ' + formatRupiah(kpis.unpaid_receivables)">
                    Rp {{ number_format($unpaidReceivables, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Dari pesanan DP & Belum Lunas
                </p>
            </div>
        </div>
    </div>

    <!-- Interactive Chart Section (Chart.js + Adaptive Theme Sync + Bar/Line Switch) -->
    <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>Grafik Tren Penjualan Harian</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Menampilkan total penerimaan kas harian (Rp) & frekuensi transaksi
                </p>
            </div>

            <!-- Controls: Days Range & Chart Type Toggle -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Days Range Pills -->
                <div class="flex items-center rounded-xl bg-slate-100 dark:bg-slate-800 p-1 border border-slate-200 dark:border-slate-700/60 text-xs">
                    <button type="button"
                            @click="changeDays(7)"
                            :class="days === 7 ? 'bg-white dark:bg-[#111827] text-emerald-600 dark:text-emerald-400 shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition-all duration-150">
                        7 Hari
                    </button>
                    <button type="button"
                            @click="changeDays(14)"
                            :class="days === 14 ? 'bg-white dark:bg-[#111827] text-emerald-600 dark:text-emerald-400 shadow-xs font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                            class="px-3 py-1.5 rounded-lg transition-all duration-150">
                        14 Hari
                    </button>
                </div>

                <!-- Chart Type Switch (Bar vs Line) -->
                <div class="flex items-center rounded-xl bg-slate-100 dark:bg-slate-800 p-1 border border-slate-200 dark:border-slate-700/60 text-xs">
                    <button type="button"
                            @click="setChartType('bar')"
                            :class="chartType === 'bar' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                            class="px-2.5 py-1.5 rounded-lg flex items-center gap-1.5 transition-all duration-150">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Bar</span>
                    </button>
                    <button type="button"
                            @click="setChartType('line')"
                            :class="chartType === 'line' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                            class="px-2.5 py-1.5 rounded-lg flex items-center gap-1.5 transition-all duration-150">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>Line</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Canvas Container -->
        <div class="mt-4 relative h-72 sm:h-80 w-full">
            <div x-show="loading" class="absolute inset-0 bg-white/50 dark:bg-slate-900/50 backdrop-blur-xs flex items-center justify-center z-10">
                <div class="w-6 h-6 border-2 border-emerald-500 border-t-transparent rounded-full animate-spin"></div>
            </div>
            <canvas id="salesChartCanvas" class="w-full h-full"></canvas>
        </div>
    </div>

    <!-- 2 Column Section: Low Stock Warning & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left: Low Stock Alerts (5 Cols) -->
        <div class="lg:col-span-5 p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-amber-500 animate-pulse"></span>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Peringatan Stok Menipis</h3>
                    </div>
                    <a href="{{ route('warehouse.inbound') }}" class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
                        + Input Masuk
                    </a>
                </div>

                @if($lowStockProducts->isEmpty())
                    <div class="p-8 text-center text-slate-500 dark:text-slate-400">
                        <svg class="w-12 h-12 mx-auto text-emerald-500/50 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm font-medium">Semua stok barang berada di atas ambang minimum.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($lowStockProducts as $prod)
                            <div class="py-3 flex items-center justify-between group">
                                <div class="min-w-0 pr-3">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate group-hover:text-emerald-500 transition-colors">
                                        {{ $prod->name }}
                                    </p>
                                    <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                        <span class="font-mono">{{ $prod->sku }}</span>
                                        <span>•</span>
                                        <span>Min: {{ $prod->min_stock_alert }} {{ $prod->unit }}</span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-bold
                                        {{ $prod->stock <= 0 ? 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20' }}">
                                        Sisa: {{ $prod->stock }} {{ $prod->unit }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 mt-4">
                <a href="{{ route('products.index', ['stock_status' => 'low']) }}"
                   class="w-full py-2 px-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 flex items-center justify-center gap-1.5 transition-colors">
                    <span>Lihat Semua Produk Menipis</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Right: Recent Transactions Table (7 Cols) -->
        <div class="lg:col-span-7 p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Transaksi Terbaru</h3>
                    <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-500">
                                <th class="pb-2.5 font-semibold">Invoice</th>
                                <th class="pb-2.5 font-semibold">Pelanggan</th>
                                <th class="pb-2.5 font-semibold text-right">Total</th>
                                <th class="pb-2.5 font-semibold text-center">Bayar</th>
                                <th class="pb-2.5 font-semibold text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                            @forelse($recentTransactions as $t)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                    <td class="py-3 font-mono font-medium text-slate-900 dark:text-white">
                                        <a href="{{ route('transactions.show', $t) }}" class="hover:text-emerald-500 hover:underline">
                                            {{ $t->invoice_number }}
                                        </a>
                                    </td>
                                    <td class="py-3 text-slate-600 dark:text-slate-300">
                                        {{ $t->customer_name ?? 'Walk-In' }}
                                    </td>
                                    <td class="py-3 font-semibold text-right text-slate-900 dark:text-white">
                                        Rp {{ number_format($t->grand_total, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                            @if($t->payment_status === 'paid') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20
                                            @elseif($t->payment_status === 'dp') bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20
                                            @elseif($t->payment_status === 'void') bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20
                                            @else bg-slate-500/10 text-slate-600 dark:text-slate-400 border border-slate-500/20
                                            @endif">
                                            {{ $t->payment_status }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-medium uppercase
                                            @if($t->order_status === 'completed') bg-emerald-500/10 text-emerald-600 dark:text-emerald-400
                                            @elseif($t->order_status === 'shipped') bg-indigo-500/10 text-indigo-600 dark:text-indigo-400
                                            @elseif($t->order_status === 'packing') bg-blue-500/10 text-blue-600 dark:text-blue-400
                                            @elseif($t->order_status === 'cancelled') bg-rose-500/10 text-rose-600 dark:text-rose-400
                                            @else bg-slate-500/10 text-slate-600 dark:text-slate-400
                                            @endif">
                                            {{ $t->order_status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400">Belum ada riwayat transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 mt-4">
                <a href="{{ route('transactions.index') }}"
                   class="w-full py-2 px-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-300 flex items-center justify-center gap-1.5 transition-colors">
                    <span>Lihat Rekap Penjualan Lengkap</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function dashboardApp() {
    return {
        chartInstance: null,
        days: 7,
        chartType: 'bar',
        loading: false,
        rawChartData: @json($chartData),
        kpis: {
            today_sales: {{ (float) $todaySales }},
            today_transactions_count: {{ (int) $todayTransactionsCount }},
            low_stock_count: {{ (int) $lowStockCount }},
            unpaid_receivables: {{ (float) $unpaidReceivables }},
        },

        formatRupiah(value) {
            return new Intl.NumberFormat('id-ID').format(Math.round(Number(value || 0)));
        },

        init() {
            this.renderChart();
            this.startLivePolling();

            // Adaptive Theme Sync: listen to custom theme-changed event
            window.addEventListener('theme-changed', () => {
                this.updateThemeColors();
            });

            // Also observe dark class mutations on <html>
            const observer = new MutationObserver(() => {
                this.updateThemeColors();
            });
            observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        },

        startLivePolling() {
            setInterval(async () => {
                if (document.hidden) return;
                await this.refreshDashboard(false);
            }, 10000);
        },

        async refreshDashboard(showLoader = false) {
            if (showLoader) this.loading = true;
            try {
                const res = await fetch(`{{ route('dashboard.sales-chart') }}?days=${this.days}`);
                if (!res.ok) return;
                const data = await res.json();
                this.rawChartData = data;
                if (data.kpis) {
                    this.kpis = data.kpis;
                }
                if (this.chartInstance) {
                    this.chartInstance.data.labels = data.labels;
                    this.chartInstance.data.datasets[0].data = data.sales;
                    this.chartInstance.update('none');
                }
            } catch (err) {
                console.error('Error refreshing dashboard:', err);
            } finally {
                if (showLoader) this.loading = false;
            }
        },

        getThemeOptions() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                gridColor: isDark ? 'rgba(51, 65, 85, 0.3)' : 'rgba(226, 232, 240, 0.8)',
                textColor: isDark ? '#94A3B8' : '#64748B',
                tooltipBg: isDark ? '#0F172A' : '#1E293B',
                tooltipText: '#FFFFFF',
            };
        },

        renderChart() {
            const canvas = document.getElementById('salesChartCanvas');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const theme = this.getThemeOptions();

            // Gradient for Line/Bar fill
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(16, 185, 129, 0.45)');
            gradient.addColorStop(1, 'rgba(16, 185, 129, 0.02)');

            if (this.chartInstance) {
                this.chartInstance.destroy();
            }

            this.chartInstance = new Chart(ctx, {
                type: this.chartType,
                data: {
                    labels: this.rawChartData.labels,
                    datasets: [
                        {
                            label: 'Omzet Penjualan (Rp)',
                            data: this.rawChartData.sales,
                            borderColor: '#10B981',
                            backgroundColor: this.chartType === 'line' ? gradient : '#10B981',
                            borderWidth: 2.5,
                            borderRadius: this.chartType === 'bar' ? 6 : 0,
                            fill: this.chartType === 'line',
                            tension: 0.35,
                            pointBackgroundColor: '#10B981',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            backgroundColor: theme.tooltipBg,
                            titleColor: theme.tooltipText,
                            bodyColor: theme.tooltipText,
                            padding: 12,
                            cornerRadius: 10,
                            callbacks: {
                                label: function(context) {
                                    let val = context.parsed.y || 0;
                                    return ' Omzet: Rp ' + new Intl.NumberFormat('id-ID').format(val);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: theme.gridColor,
                                drawBorder: false,
                            },
                            ticks: {
                                color: theme.textColor,
                                font: {
                                    family: "'Instrument Sans', sans-serif",
                                    size: 11
                                }
                            }
                        },
                        y: {
                            grid: {
                                color: theme.gridColor,
                                drawBorder: false,
                            },
                            ticks: {
                                color: theme.textColor,
                                font: {
                                    family: "'Instrument Sans', sans-serif",
                                    size: 11
                                },
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return (value / 1000000) + ' Jt';
                                    } else if (value >= 1000) {
                                        return (value / 1000) + ' Rb';
                                    }
                                    return value;
                                }
                            }
                        }
                    }
                }
            });
        },

        updateThemeColors() {
            if (!this.chartInstance) return;
            const theme = this.getThemeOptions();

            this.chartInstance.options.scales.x.grid.color = theme.gridColor;
            this.chartInstance.options.scales.x.ticks.color = theme.textColor;
            this.chartInstance.options.scales.y.grid.color = theme.gridColor;
            this.chartInstance.options.scales.y.ticks.color = theme.textColor;
            this.chartInstance.options.plugins.tooltip.backgroundColor = theme.tooltipBg;
            this.chartInstance.update('none');
        },

        setChartType(type) {
            this.chartType = type;
            this.renderChart();
        },

        async changeDays(num) {
            this.days = num;
            await this.refreshDashboard(true);
            this.renderChart();
        }
    }
}
</script>
@endpush

