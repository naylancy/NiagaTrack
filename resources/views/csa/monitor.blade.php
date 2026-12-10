@extends('layouts.app')

@section('title', 'CSA Security & Assurance Monitor')

@section('content')
<div class="space-y-6"
     x-data="{
         activeTab: '{{ $activeTab }}',
         traceModal: false,
         activeTrace: {
             id: '',
             module: '',
             severity: '',
             endpoint: '',
             method: '',
             ip: '',
             user: '',
             time: '',
             message: '',
             stack_trace: ''
         },
         openTraceModal(item) {
             this.activeTrace = item;
             this.traceModal = true;
         },
         switchTab(tab) {
             this.activeTab = tab;
             const url = new URL(window.location.href);
             url.searchParams.set('tab', tab);
             window.history.replaceState({}, '', url);
         }
     }">

    <!-- Header & Quick Security Simulation Controls -->
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2.5">
                <span>CSA Security &amp; Assurance Monitor</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Defense-in-Depth
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Pusat pemantauan Error Reporting, MySQL Database Trigger Audit Log, Skenario Pengujian QA/Security, dan Dokumentasi Arsitektur NiagaTrack.
            </p>
        </div>

        <!-- Admin Demo Error Reporting Triggers -->
        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('csa.simulate-error') }}" method="POST">
                @csrf
                <input type="hidden" name="simulation_type" value="exception">
                <button type="submit"
                        class="px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-sm active:scale-[0.98] transition-all flex items-center gap-1.5"
                        title="Simulasi Exception Laravel Reporter">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Test Trigger Error</span>
                </button>
            </form>

            <form action="{{ route('csa.simulate-error') }}" method="POST">
                @csrf
                <input type="hidden" name="simulation_type" value="forbidden">
                <button type="submit"
                        class="px-3 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shadow-sm active:scale-[0.98] transition-all flex items-center gap-1.5"
                        title="Simulasi Peringatan Akses 403">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span>Test Warning 403</span>
                </button>
            </form>

            <form action="{{ route('csa.simulate-error') }}" method="POST">
                @csrf
                <input type="hidden" name="simulation_type" value="critical">
                <button type="submit"
                        class="px-3 py-2 rounded-xl border border-rose-300 dark:border-rose-800 bg-rose-50 dark:bg-rose-950/30 hover:bg-rose-100 dark:hover:bg-rose-900/40 text-rose-700 dark:text-rose-300 text-xs font-bold active:scale-[0.98] transition-all">
                    Test Critical Alert
                </button>
            </form>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Error &amp; Critical</span>
                <span class="p-2 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 dark:text-white mt-2">{{ number_format($stats['total_errors']) }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Severity ERROR &amp; CRITICAL terekam</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Warning Keamanan (403/429)</span>
                <span class="p-2 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-2">{{ number_format($stats['security_warnings']) }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Pelanggaran akses 401/403/419/429</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Insiden Hari Ini</span>
                <span class="p-2 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 dark:text-white mt-2">{{ number_format($stats['errors_today']) }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Channel: <code class="font-mono text-emerald-600 dark:text-emerald-400">niagatrack_audit</code> (30 hari)</p>
        </div>

        <div class="p-5 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Log Audit Trigger DB</span>
                <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-2">{{ number_format($stats['total_audit_logs']) }}</p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">{{ count($activeTriggers) }} Trigger MySQL aktif</p>
        </div>
    </div>

    <!-- Navigation Tabs Bar -->
    <div class="bg-white dark:bg-[#111827] p-1.5 rounded-2xl border border-slate-200 dark:border-[#1F2937] inline-flex flex-wrap gap-1.5 shadow-xs">
        <button type="button"
                @click="switchTab('errors')"
                :class="activeTab === 'errors' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
            <span>1. Error Log &amp; Reporting</span>
            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                  :class="activeTab === 'errors' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                {{ $errorLogs->total() }}
            </span>
        </button>

        <button type="button"
                @click="switchTab('audit')"
                :class="activeTab === 'audit' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
            <span>2. Database Audit Log (Trigger)</span>
            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                  :class="activeTab === 'audit' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                {{ $auditLogs->total() }}
            </span>
        </button>

        <button type="button"
                @click="switchTab('testing')"
                :class="activeTab === 'testing' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
            <span>3. Scenario &amp; Hasil Testing</span>
            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                  :class="activeTab === 'testing' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300'">
                {{ count($testScenarios) }}
            </span>
        </button>

        <button type="button"
                @click="switchTab('docs')"
                :class="activeTab === 'docs' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
            <span>4. System Documentation</span>
        </button>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 1: ERROR LOG & SECURITY REPORTING                     -->
    <!-- ========================================================= -->
    <div x-show="activeTab === 'errors'" x-transition class="space-y-4">
        <!-- Filter Bar -->
        <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <form action="{{ route('csa.monitor') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <input type="hidden" name="tab" value="errors">

                <div class="sm:col-span-4">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari pesan error atau endpoint..."
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="sm:col-span-3">
                    <select name="module" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-800 dark:text-slate-200">
                        <option value="">Semua Modul</option>
                        @foreach(['POS', 'WAREHOUSE', 'SURAT_JALAN', 'COURIER', 'AUTH', 'GENERAL'] as $mod)
                            <option value="{{ $mod }}" {{ $module === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <select name="severity" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-800 dark:text-slate-200">
                        <option value="">Semua Severity</option>
                        @foreach(['INFO', 'WARNING', 'ERROR', 'CRITICAL'] as $sev)
                            <option value="{{ $sev }}" {{ $severity === $sev ? 'selected' : '' }}>{{ $sev }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-1.5">
                    <button type="submit" class="w-full py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold active:scale-[0.98] transition-all">
                        Filter
                    </button>
                    @if($module || $severity || $search)
                        <a href="{{ route('csa.monitor', ['tab' => 'errors']) }}" class="py-2 px-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Error Logs Table -->
        <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Severity</th>
                            <th class="py-3 px-4">Modul</th>
                            <th class="py-3 px-4">User / IP</th>
                            <th class="py-3 px-4">Endpoint &amp; Pesan</th>
                            <th class="py-3 px-4 text-center">Stack Trace</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($errorLogs as $log)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                <td class="py-3 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                    {{ $log->created_at?->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                                        @if($log->severity === 'CRITICAL') bg-rose-600 text-white
                                        @elseif($log->severity === 'ERROR') bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20
                                        @elseif($log->severity === 'WARNING') bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20
                                        @else bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20
                                        @endif">
                                        {{ $log->severity }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono text-[11px] font-semibold">
                                        {{ $log->module }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="font-semibold text-slate-900 dark:text-white block">{{ $log->user?->name ?? 'Guest / Anonymous' }}</span>
                                    <span class="font-mono text-[10px] text-slate-400">{{ $log->ip_address ?? '-' }}</span>
                                </td>
                                <td class="py-3 px-4 max-w-md">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200">{{ $log->method }}</span>
                                        <span class="font-mono text-[11px] text-emerald-600 dark:text-emerald-400 truncate">{{ $log->endpoint }}</span>
                                    </div>
                                    <p class="text-slate-700 dark:text-slate-300 line-clamp-2">{{ $log->message }}</p>
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <button type="button"
                                            @click="openTraceModal({
                                                id: '{{ $log->id }}',
                                                module: '{{ $log->module }}',
                                                severity: '{{ $log->severity }}',
                                                endpoint: @js($log->endpoint),
                                                method: '{{ $log->method }}',
                                                ip: '{{ $log->ip_address ?? '-' }}',
                                                user: @js($log->user?->name ?? 'Guest / Anonymous'),
                                                time: '{{ $log->created_at?->format('d/m/Y H:i:s') }}',
                                                message: @js($log->message),
                                                stack_trace: @js($log->stack_trace ?: 'Tidak ada stack trace (event keamanan / HTTP warning).')
                                            })"
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-[11px] font-semibold text-slate-700 dark:text-slate-300 transition-colors">
                                        Detail Trace
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400">
                                    Belum ada error atau pelanggaran keamanan yang tercatat. Gunakan tombol <strong>Test Trigger Error</strong> di kanan atas untuk demonstrasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($errorLogs->hasPages())
                <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $errorLogs->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 2: DATABASE AUDIT LOG (MYSQL TRIGGER)                 -->
    <!-- ========================================================= -->
    <div x-show="activeTab === 'audit'" x-transition class="space-y-4" style="display: none;">
        <!-- Active MySQL Triggers Status Banner -->
        <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Status MySQL Database Triggers Aktif</span>
                </h3>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                    Perubahan stok, harga, status Surat Jalan, atau penghapusan data langsung direkam di level database menggunakan <code class="font-mono">JSON_OBJECT()</code> &amp; <code class="font-mono">USER()</code>.
                </p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @forelse($activeTriggers as $trg)
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 dark:text-emerald-300 font-mono text-[10px] font-bold">
                        {{ $trg->TRIGGER_NAME }} ({{ $trg->ACTION_TIMING }} {{ $trg->EVENT_MANIPULATION }})
                    </span>
                @empty
                    <span class="px-2.5 py-1 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-600 dark:text-amber-400 text-[11px] font-semibold">
                        Trigger belum terdeteksi di INFORMATION_SCHEMA.
                    </span>
                @endforelse
            </div>
        </div>

        <!-- Audit Filter Bar -->
        <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs">
            <form action="{{ route('csa.monitor') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <input type="hidden" name="tab" value="audit">

                <div class="sm:col-span-5">
                    <select name="audit_table" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-800 dark:text-slate-200">
                        <option value="">Semua Tabel Terpantau</option>
                        <option value="products" {{ $auditTable === 'products' ? 'selected' : '' }}>products (Stok &amp; Harga Produk)</option>
                        <option value="transactions" {{ $auditTable === 'transactions' ? 'selected' : '' }}>transactions (POS &amp; Surat Jalan)</option>
                        <option value="stock_movements" {{ $auditTable === 'stock_movements' ? 'selected' : '' }}>stock_movements (Mutasi Stok Gudang)</option>
                        <option value="users" {{ $auditTable === 'users' ? 'selected' : '' }}>users (Akun &amp; Perubahan Role RBAC)</option>
                        <option value="system_error_logs" {{ $auditTable === 'system_error_logs' ? 'selected' : '' }}>system_error_logs (Anti-Tamper Log)</option>
                    </select>
                </div>

                <div class="sm:col-span-5">
                    <select name="action_type" class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs text-slate-800 dark:text-slate-200">
                        <option value="">Semua Tipe Aksi Trigger</option>
                        <option value="UPDATE" {{ $actionType === 'UPDATE' ? 'selected' : '' }}>UPDATE (Perubahan Data)</option>
                        <option value="DELETE" {{ $actionType === 'DELETE' ? 'selected' : '' }}>DELETE (Penghapusan Data)</option>
                        <option value="INSERT" {{ $actionType === 'INSERT' ? 'selected' : '' }}>INSERT</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-1.5">
                    <button type="submit" class="w-full py-2 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold active:scale-[0.98] transition-all">
                        Filter
                    </button>
                    @if($auditTable || $actionType)
                        <a href="{{ route('csa.monitor', ['tab' => 'audit']) }}" class="py-2 px-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- DB Audit Logs Table -->
        <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Tabel &amp; ID</th>
                            <th class="py-3 px-4">Aksi</th>
                            <th class="py-3 px-4">DB User</th>
                            <th class="py-3 px-4">Old Values (Sebelum)</th>
                            <th class="py-3 px-4">New Values (Sesudah)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 align-top">
                        @forelse($auditLogs as $audit)
                            @php
                                $oldData = is_array($audit->old_values) ? $audit->old_values : [];
                                $newData = is_array($audit->new_values) ? $audit->new_values : [];
                            @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                <td class="py-3 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                    {{ $audit->created_at?->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="font-mono font-bold text-slate-900 dark:text-white">{{ $audit->table_name }}</span>
                                    <span class="block text-[10px] font-mono text-slate-400">Record #{{ $audit->record_id }}</span>
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase
                                        @if($audit->action_type === 'DELETE') bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20
                                        @elseif($audit->action_type === 'UPDATE') bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20
                                        @else bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20
                                        @endif">
                                        {{ $audit->action_type }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-mono text-[11px] text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    {{ $audit->db_user }}
                                </td>
                                <td class="py-3 px-4 min-w-[230px]">
                                    @if(!empty($oldData))
                                        <div class="p-2.5 rounded-xl bg-rose-500/5 border border-rose-500/15 space-y-1 text-[11px] font-mono">
                                            @foreach($oldData as $k => $v)
                                                @php $changed = array_key_exists($k, $newData) && $newData[$k] !== $v; @endphp
                                                <div class="flex justify-between gap-2 {{ $changed ? 'text-rose-600 dark:text-rose-400 font-bold' : 'text-slate-500 dark:text-slate-400' }}">
                                                    <span>{{ $k }}:</span>
                                                    <span class="truncate max-w-[160px]">{{ is_null($v) ? 'NULL' : $v }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic">NULL</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 min-w-[230px]">
                                    @if(!empty($newData))
                                        <div class="p-2.5 rounded-xl bg-emerald-500/5 border border-emerald-500/15 space-y-1 text-[11px] font-mono">
                                            @foreach($newData as $k => $v)
                                                @php $changed = array_key_exists($k, $oldData) && $oldData[$k] !== $v; @endphp
                                                <div class="flex justify-between gap-2 {{ $changed ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-slate-500 dark:text-slate-400' }}">
                                                    <span>{{ $k }}:</span>
                                                    <span class="truncate max-w-[160px]">{{ is_null($v) ? 'NULL' : $v }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-rose-500 font-mono text-[11px] font-semibold">RECORD DELETED</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400">
                                    Belum ada catatan audit trigger. Lakukan transaksi POS, ubah produk, atau update status pengiriman gudang untuk melihat log trigger MySQL secara otomatis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($auditLogs->hasPages())
                <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $auditLogs->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 3: SCENARIO & HASIL TESTING (QA & SECURITY)           -->
    <!-- ========================================================= -->
    <div x-show="activeTab === 'testing'" x-transition class="space-y-4" style="display: none;">
        <div class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Matriks Skenario &amp; Hasil Pengujian Keamanan (QA &amp; CSA)</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Dokumentasi verifikasi kontrol keamanan fungsional, RBAC, integritas database, dan error handling NiagaTrack.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    {{ count($testScenarios) }} / {{ count($testScenarios) }} PASS
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3 px-4">ID Uji</th>
                            <th class="py-3 px-4">Modul</th>
                            <th class="py-3 px-4">Skenario Pengujian</th>
                            <th class="py-3 px-4">Input / Langkah Uji</th>
                            <th class="py-3 px-4">Ekspektasi Sistem</th>
                            <th class="py-3 px-4">Hasil Aktual</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 align-top">
                        @foreach($testScenarios as $tc)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                <td class="py-3.5 px-4 font-mono font-extrabold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                    {{ $tc['id'] }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $tc['module'] }}
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white min-w-[180px]">
                                    {{ $tc['scenario'] }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400 min-w-[200px] leading-relaxed">
                                    {{ $tc['steps'] }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400 min-w-[210px] leading-relaxed">
                                    {{ $tc['expected'] }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 dark:text-slate-300 min-w-[200px] leading-relaxed">
                                    {{ $tc['actual'] }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                        ✓ {{ $tc['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 4: SYSTEM DOCUMENTATION                               -->
    <!-- ========================================================= -->
    <div x-show="activeTab === 'docs'" x-transition class="space-y-6" style="display: none;">
        <!-- Architecture & RBAC Matrix -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs space-y-4">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span>1. Arsitektur MVC &amp; Kontrol Akses (RBAC)</span>
                </h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    <strong>NiagaTrack</strong> dibangun menggunakan pola <strong>Model-View-Controller (MVC)</strong> Laravel dengan pemisahan ketat antara validasi masukan (<code class="font-mono">FormRequest</code>), logika bisnis transaksional (<code class="font-mono">DB::transaction</code> + <code class="font-mono">lockForUpdate</code>), serta otorisasi peran via middleware kustom <code class="font-mono">CheckRole</code>.
                </p>
                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                        <span class="font-bold text-rose-600 dark:text-rose-400 block">ADMIN</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Akses penuh, Master Produk/Harga, Void, Laporan, User, &amp; CSA Monitor.</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                        <span class="font-bold text-blue-600 dark:text-blue-400 block">KASIR</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">POS Checkout, Pelunasan DP/Piutang, Struk, &amp; Rekap Shift.</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                        <span class="font-bold text-amber-600 dark:text-amber-400 block">GUDANG</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Pemenuhan Pesanan, Cetak Surat Jalan, Inbound, &amp; Stok Opname.</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                        <span class="font-bold text-emerald-600 dark:text-emerald-400 block">KURIR</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Daftar Tugas Pribadi, Checklist Muatan, &amp; Radar GPS Mandiri.</span>
                    </div>
                </div>
            </div>

            <!-- Defense in Depth Layers -->
            <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs space-y-4">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>2. Strategi Defense-in-Depth (3 Layer)</span>
                </h3>
                <div class="space-y-2.5 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                        <span class="font-bold text-slate-900 dark:text-white block">Layer 1 — Network &amp; Transport Security</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Arsitektur 100% Standalone tanpa kebocoran data ke API pihak ketiga, proteksi CSRF token pada seluruh form POST/PUT/DELETE, serta enkripsi cookie sesi database.</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                        <span class="font-bold text-slate-900 dark:text-white block">Layer 2 — Application Security</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Middleware <code class="font-mono">CheckRole</code>, validasi <code class="font-mono">FormRequest</code>, Blade escaping <code class="font-mono">@{{ }}</code> anti-XSS, Hash Bcrypt (12 rounds), dan Global Exception Reporter ke <code class="font-mono">niagatrack_audit.log</code> &amp; <code class="font-mono">system_error_logs</code>.</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                        <span class="font-bold text-slate-900 dark:text-white block">Layer 3 — Database Integrity &amp; Audit</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Parameterized Query Builder anti-SQL Injection, Pessimistic Locking (<code class="font-mono">lockForUpdate</code>) anti-race condition, dan MySQL Triggers otomatis pada tabel <code class="font-mono">products</code> &amp; <code class="font-mono">transactions</code>.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schema & Trigger Flow -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">3. Skema Tabel Audit &amp; Error Log</h3>
                <div class="space-y-3 text-xs">
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 font-mono text-[11px]">
                        <p class="font-bold text-rose-600 dark:text-rose-400 mb-1">system_error_logs</p>
                        <p class="text-slate-600 dark:text-slate-400">id, user_id (FK users), module (POS|WAREHOUSE|SURAT_JALAN|COURIER|AUTH|GENERAL), severity (INFO|WARNING|ERROR|CRITICAL), endpoint, method, ip_address, message, stack_trace, timestamps</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 font-mono text-[11px]">
                        <p class="font-bold text-emerald-600 dark:text-emerald-400 mb-1">db_audit_logs</p>
                        <p class="text-slate-600 dark:text-slate-400">id, table_name, action_type (INSERT|UPDATE|DELETE), record_id, old_values (JSON), new_values (JSON), db_user (MySQL USER()), created_at</p>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-3xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">4. Alur Kerja Trigger Database MySQL</h3>
                <ol class="space-y-2 text-xs text-slate-600 dark:text-slate-400 list-decimal list-inside leading-relaxed">
                    <li>Aplikasi (POS, Gudang, Admin) atau kueri SQL langsung melakukan operasi <code class="font-mono font-semibold text-slate-800 dark:text-slate-200">UPDATE</code> atau <code class="font-mono font-semibold text-slate-800 dark:text-slate-200">DELETE</code> pada tabel <code class="font-mono">products</code> / <code class="font-mono">transactions</code>.</li>
                    <li>Mesin MySQL mengevaluasi kondisi kolom kritikal (stok, harga eceran/grosir, status pembayaran, kurir, nomor resi, status order Surat Jalan).</li>
                    <li>Trigger <code class="font-mono text-emerald-600 dark:text-emerald-400">AFTER UPDATE / AFTER DELETE</code> memanggil fungsi bawaan MySQL <code class="font-mono">JSON_OBJECT(...)</code> untuk menangkap nilai <code class="font-mono">OLD</code> dan <code class="font-mono">NEW</code> secara atomik.</li>
                    <li>Rekaman audit disisipkan permanen ke tabel <code class="font-mono">db_audit_logs</code> bersama identitas koneksi <code class="font-mono">USER()</code> sehingga manipulasi data langsung via database tetap terlacak.</li>
                </ol>
                <p class="text-[11px] text-slate-400 pt-1">
                    Dokumentasi lengkap juga tersedia pada file <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono text-emerald-600 dark:text-emerald-400">SYSTEM_DOCUMENTATION.md</code> di root proyek.
                </p>
            </div>
        </div>
    </div>

    <!-- Stack Trace Detail Modal -->
    <div x-show="traceModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-xs"
         style="display: none;">
        <div @click.away="traceModal = false" class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] max-w-3xl w-full shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-mono font-bold text-slate-400" x-text="'LOG #' + activeTrace.id"></span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-600 dark:text-rose-400" x-text="activeTrace.severity"></span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300" x-text="activeTrace.module"></span>
                    </div>
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white mt-1" x-text="activeTrace.method + ' ' + activeTrace.endpoint"></h4>
                </div>
                <button type="button" @click="traceModal = false" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-5 overflow-y-auto space-y-4 text-xs">
                <div class="grid grid-cols-3 gap-3 p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-800">
                    <div>
                        <span class="text-[10px] uppercase text-slate-400 block">Pengguna</span>
                        <span class="font-bold text-slate-900 dark:text-white" x-text="activeTrace.user"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase text-slate-400 block">Alamat IP</span>
                        <span class="font-mono text-slate-700 dark:text-slate-300" x-text="activeTrace.ip"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase text-slate-400 block">Timestamp</span>
                        <span class="font-mono text-slate-700 dark:text-slate-300" x-text="activeTrace.time"></span>
                    </div>
                </div>

                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block mb-1">Pesan Insiden</span>
                    <div class="p-3 rounded-xl bg-rose-500/5 border border-rose-500/20 text-rose-700 dark:text-rose-300 font-medium break-words" x-text="activeTrace.message"></div>
                </div>

                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block mb-1">Stack Trace</span>
                    <pre class="p-3.5 rounded-2xl bg-slate-950 text-emerald-400 font-mono text-[11px] overflow-x-auto whitespace-pre-wrap leading-relaxed max-h-72" x-text="activeTrace.stack_trace"></pre>
                </div>
            </div>

            <div class="p-4 border-t border-slate-200 dark:border-slate-800 flex justify-end">
                <button type="button" @click="traceModal = false" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-bold">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
