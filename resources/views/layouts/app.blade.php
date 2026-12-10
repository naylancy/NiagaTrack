<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'NiagaTrack') }}</title>

    <!-- Anti-flicker Theme Init Script -->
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

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Scripts and Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="h-full bg-[#F8FAFC] dark:bg-[#0B1120] text-[#1E293B] dark:text-[#F1F5F9] font-sans antialiased transition-colors duration-300 ease-in-out selection:bg-emerald-500 selection:text-white"
      x-data="{
          sidebarOpen: false,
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
              window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark: this.isDark } }));
          }
      }">

    <!-- Backdrop for mobile sidebar -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-900/80 backdrop-blur-xs z-40 lg:hidden"
         style="display: none;"></div>

    <!-- Fixed Left Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="w-64 fixed inset-y-0 left-0 bg-[#0F172A] dark:bg-[#090D16] border-r border-slate-800 dark:border-[#1E293B] z-50 flex flex-col justify-between text-slate-300 transition-transform duration-300 ease-in-out shadow-xl lg:shadow-none">
        
        <!-- Top Section: Brand & User Info -->
        <div class="flex flex-col flex-1 overflow-y-auto">
            <!-- Brand Logo -->
            <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800 dark:border-slate-800/80">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-400 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight text-white flex items-center gap-1.5">
                            {{ config('app.name', 'NiagaTrack') }}
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        </span>
                        <span class="text-[10px] uppercase tracking-wider text-slate-400 block -mt-0.5">Standalone POS & GPS</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- User Mini Profile (Clickable to Edit Profile) -->
            <a href="{{ route('profile.edit') }}"
               class="group p-3 mx-3 my-2.5 rounded-xl bg-slate-800/60 dark:bg-slate-900/60 border border-slate-700/50 dark:border-slate-800 hover:border-emerald-500/50 hover:bg-slate-800/90 transition-all flex items-center gap-3"
               title="Klik untuk Edit Profil">
                <div class="w-10 h-10 rounded-lg bg-slate-700 dark:bg-slate-800 flex items-center justify-center text-emerald-400 font-bold text-sm shrink-0 border border-emerald-500/30 group-hover:scale-105 transition-transform">
                    {{ strtoupper(substr(auth()->user()->name ?? 'N', 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-white truncate group-hover:text-emerald-400 transition-colors">{{ auth()->user()->name ?? 'User' }}</p>
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-emerald-400 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </div>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider
                            @if(auth()->user()?->role === 'admin') bg-rose-500/20 text-rose-300 border border-rose-500/30
                            @elseif(auth()->user()?->role === 'kasir') bg-blue-500/20 text-blue-300 border border-blue-500/30
                            @elseif(auth()->user()?->role === 'gudang') bg-amber-500/20 text-amber-300 border border-amber-500/30
                            @else bg-emerald-500/20 text-emerald-300 border border-emerald-500/30
                            @endif">
                            {{ auth()->user()->role ?? 'guest' }}
                        </span>
                        <span class="text-[11px] text-slate-400 truncate">@<span>{{ auth()->user()->username ?? 'user' }}</span></span>
                    </div>
                </div>
            </a>

            <!-- Dynamic Navigation Links -->
            <nav class="px-3 space-y-1 py-1">
                @php
                    $role = auth()->user()->role ?? 'guest';
                @endphp

                <!-- Admin & Kasir: Dashboard -->
                @if(in_array($role, ['admin', 'kasir']))
                    <a href="{{ route('dashboard') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('dashboard') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard Utama</span>
                    </a>
                @endif

                <!-- Kasir & Admin: POS Kasir -->
                @if(in_array($role, ['admin', 'kasir']))
                    <a href="{{ route('pos.index') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('pos.index') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Kasir (POS & Checkout)</span>
                    </a>

                    <a href="{{ route('pos.daily-shift') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('pos.daily-shift') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Rekap Shift Kasir</span>
                    </a>
                @endif

                <!-- Admin & Kasir: Transactions -->
                @if(in_array($role, ['admin', 'kasir']))
                    <a href="{{ route('transactions.index') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('transactions.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Riwayat Transaksi</span>
                    </a>
                @endif

                <!-- All (Admin, Kasir, Gudang): Products Catalog -->
                @if(in_array($role, ['admin', 'kasir', 'gudang']))
                    <a href="{{ route('products.index') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('products.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>Katalog Produk Grosir</span>
                    </a>
                @endif

                <!-- Warehouse Module (Admin & Gudang) -->
                @if(in_array($role, ['admin', 'gudang']))
                    <div class="pt-2 pb-1">
                        <span class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Gudang & Logistik</span>
                    </div>

                    <a href="{{ route('warehouse.index') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('warehouse.index') || request()->routeIs('warehouse.delivery-order') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Antrean Pemenuhan & DO</span>
                    </a>

                    <a href="{{ route('warehouse.inbound') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('warehouse.inbound') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                        </svg>
                        <span>Barang Masuk (Inbound)</span>
                    </a>

                    <a href="{{ route('warehouse.opname') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('warehouse.opname') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>Stok Opname</span>
                    </a>

                    <a href="{{ route('warehouse.stock-card') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('warehouse.stock-card') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>Kartu Mutasi Stok</span>
                    </a>
                @endif

                <!-- Courier Module (Admin & Kurir) -->
                @if(in_array($role, ['admin', 'kurir']))
                    <div class="pt-2 pb-1">
                        <span class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Kurir & Pelacakan</span>
                    </div>

                    <a href="{{ route('courier.index') }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('courier.index') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Tugas Pengiriman & GPS</span>
                    </a>
                @endif

                <!-- Tracking Monitor Link (Non-Courier roles) -->
                @if($role !== 'kurir')
                    <a href="{{ route('tracking.public') }}" target="_blank"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1 text-slate-300 hover:bg-slate-800/80 hover:text-white">
                        <svg class="w-5 h-5 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Lacak Pesanan (Publik)</span>
                        <span class="ml-auto text-[10px] bg-slate-700 text-slate-300 px-1.5 py-0.5 rounded">Map</span>
                    </a>
                @endif

                <!-- Admin Only Masters & Reports -->
                @if($role === 'admin')
                    <div class="pt-2 pb-1">
                        <span class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Administrasi & Laporan</span>
                    </div>

                    <a href="{{ route('categories.index') }}"
                       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('categories.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-4.5 h-4.5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Master Kategori</span>
                    </a>

                    <a href="{{ route('shipping-methods.index') }}"
                       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('shipping-methods.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-4.5 h-4.5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        <span>Metode Kirim</span>
                    </a>

                    <a href="{{ route('reports.index') }}"
                       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('reports.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-4.5 h-4.5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Laporan Keuangan</span>
                    </a>

                    <a href="{{ route('users.index') }}"
                       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('users.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-4.5 h-4.5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Manajemen Pengguna</span>
                    </a>

                    <a href="{{ route('csa.monitor') }}"
                       class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                              {{ request()->routeIs('csa.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        <svg class="w-4.5 h-4.5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>CSA Security Monitor</span>
                        <span class="ml-auto text-[10px] bg-emerald-500/20 text-emerald-300 px-1.5 py-0.5 rounded font-bold">CSA</span>
                    </a>
                @endif

                <div class="pt-2 pb-1">
                    <span class="px-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Pengaturan Akun</span>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="group flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 hover:translate-x-1
                          {{ request()->routeIs('profile.*') ? 'bg-emerald-500/15 text-emerald-400 border-l-4 border-[#10B981] font-semibold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-4.5 h-4.5 shrink-0 text-slate-400 group-hover:text-emerald-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Edit Profil Saya</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Controls: Theme Switcher & Logout -->
        <div class="p-3 border-t border-slate-800 dark:border-[#1E293B] space-y-2 bg-[#0C1222] dark:bg-[#070B14]">
            <!-- Theme Toggle Switcher -->
            <button @click="toggleTheme()"
                    type="button"
                    class="w-full flex items-center justify-between px-3 py-2 rounded-lg bg-slate-800/80 hover:bg-slate-800 text-xs text-slate-300 hover:text-white transition-colors duration-150">
                <span class="flex items-center gap-2">
                    <svg x-show="!isDark" class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                    </svg>
                    <svg x-show="isDark" class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                    </svg>
                    <span x-text="isDark ? 'Mode Gelap (Dark)' : 'Mode Terang (Light)'"></span>
                </span>
                <span class="text-[10px] uppercase font-bold text-slate-400" x-text="isDark ? 'ON' : 'OFF'"></span>
            </button>

            <!-- Logout Form -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="lg:ml-64 flex flex-col min-h-screen pb-16 transition-colors duration-300 ease-in-out">
        
        <!-- Mobile Top Navbar -->
        <header class="h-16 lg:hidden flex items-center justify-between px-4 bg-white dark:bg-[#111827] border-b border-slate-200 dark:border-[#1F2937] sticky top-0 z-30">
            <button @click="sidebarOpen = true" class="p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <a href="{{ url('/') }}" class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                {{ config('app.name', 'NiagaTrack') }}
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            </a>
            <button @click="toggleTheme()" class="p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                <svg x-show="!isDark" class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                </svg>
                <svg x-show="isDark" class="w-5 h-5 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                </svg>
            </button>
        </header>

        <!-- Flash Toast Notification Container -->
        <div class="px-4 sm:px-6 lg:px-8 pt-4">
            @if(session('success'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="mb-4 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 dark:text-emerald-300 flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-emerald-600 dark:text-emerald-400 hover:opacity-75">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div x-data="{ show: true }"
                     x-show="show"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="mb-4 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-800 dark:text-rose-300 flex items-start justify-between shadow-xs">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm">
                            <p class="font-semibold">{{ session('error') ?? 'Terjadi kesalahan input data:' }}</p>
                            @if($errors->any())
                                <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs text-rose-700 dark:text-rose-300">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                    <button @click="show = false" class="text-rose-600 dark:text-rose-400 hover:opacity-75">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        <!-- Page Dynamic Body -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-4">
            @yield('content')
        </main>
    </div>

    <!-- Fixed Bottom Footer -->
    <footer class="fixed bottom-0 right-0 left-0 lg:left-64 bg-[#F1F5F9] dark:bg-[#0F172A] border-t border-[#CBD5E1] dark:border-[#1E293B] h-12 flex items-center justify-between px-6 z-20 text-xs text-slate-600 dark:text-slate-400 transition-colors duration-300 ease-in-out">
        <div class="flex items-center gap-2">
            <span class="font-medium">© 2026 {{ config('app.name', 'NiagaTrack') }} — v1.0</span>
            <span class="hidden sm:inline text-slate-400 dark:text-slate-600">|</span>
            <span class="hidden sm:inline">Sistem Operasional Toko & Logistik Standalone</span>
        </div>
        <div class="hidden md:flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-slate-500 dark:text-slate-400">Status Server: <strong class="text-emerald-600 dark:text-emerald-400 font-medium">Standalone Engine Active</strong></span>
        </div>
        <div>
            <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

