<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name', 'NiagaTrack') }}</title>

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
</head>
<body class="h-full bg-[#F8FAFC] dark:bg-[#0B1120] text-[#1E293B] dark:text-[#F1F5F9] font-sans antialiased transition-colors duration-300 ease-in-out flex flex-col justify-between"
      x-data="{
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
          },
          fillAccount(login, pass) {
              document.getElementById('login').value = login;
              document.getElementById('password').value = pass;
          }
      }">

    <!-- Top Bar with Logo & Theme Switcher -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-400 flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div>
                <span class="text-xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-1.5">
                    {{ config('app.name', 'NiagaTrack') }}
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                </span>
                <span class="text-xs text-slate-500 dark:text-slate-400 block -mt-0.5">Sistem Informasi Penjualan POS & Tracking Logistik</span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('tracking.public') }}"
               class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500/20 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                </svg>
                Lacak Resi / Invoice
            </a>
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>Daftar Akun</span>
            </a>
            <button @click="toggleTheme()"
                    class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors shadow-xs">
                <svg x-show="!isDark" class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                </svg>
                <svg x-show="isDark" class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Main Login Card & Demo Quick Pick -->
    <main class="w-full max-w-5xl mx-auto px-4 py-8 flex-1 flex flex-col items-center justify-center">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Left Info Panel -->
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20 mb-3">
                        Arsitektur 100% Standalone
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Sistem Penjualan & Pelacakan Kurir
                    </h1>
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Manajemen kasir POS grosir & satuan, alur pemenuhan barang gudang, cetak Surat Jalan resmi, dan pelacakan GPS kurir real-time tanpa API key berbayar.
                    </p>
                </div>

                <!-- Demo Credentials Quick Pill Box -->
                <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-sm">
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">
                        ⚡ Klik Akun Demo untuk Auto-Fill:
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button"
                                @click="fillAccount('admin@niagatrack.local', 'password')"
                                class="p-2.5 rounded-xl border border-rose-200 dark:border-rose-900/50 bg-rose-50/50 dark:bg-rose-950/20 text-left hover:scale-[1.02] active:scale-[0.98] transition-all">
                            <span class="block text-xs font-bold text-rose-700 dark:text-rose-400">👑 Admin</span>
                            <span class="block text-[11px] text-slate-500 dark:text-slate-400">admin@niagatrack.local</span>
                        </button>

                        <button type="button"
                                @click="fillAccount('kasir@niagatrack.local', 'password')"
                                class="p-2.5 rounded-xl border border-blue-200 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-950/20 text-left hover:scale-[1.02] active:scale-[0.98] transition-all">
                            <span class="block text-xs font-bold text-blue-700 dark:text-blue-400">🛒 Kasir POS</span>
                            <span class="block text-[11px] text-slate-500 dark:text-slate-400">kasir@niagatrack.local</span>
                        </button>

                        <button type="button"
                                @click="fillAccount('gudang@niagatrack.local', 'password')"
                                class="p-2.5 rounded-xl border border-amber-200 dark:border-amber-900/50 bg-amber-50/50 dark:bg-amber-950/20 text-left hover:scale-[1.02] active:scale-[0.98] transition-all">
                            <span class="block text-xs font-bold text-amber-700 dark:text-amber-400">📦 Gudang</span>
                            <span class="block text-[11px] text-slate-500 dark:text-slate-400">gudang@niagatrack.local</span>
                        </button>

                        <button type="button"
                                @click="fillAccount('kurir@niagatrack.local', 'password')"
                                class="p-2.5 rounded-xl border border-emerald-200 dark:border-emerald-900/50 bg-emerald-50/50 dark:bg-emerald-950/20 text-left hover:scale-[1.02] active:scale-[0.98] transition-all">
                            <span class="block text-xs font-bold text-emerald-700 dark:text-emerald-400">🛵 Kurir GPS</span>
                            <span class="block text-[11px] text-slate-500 dark:text-slate-400">kurir@niagatrack.local</span>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 text-center mt-2.5">Password seragam: <code class="px-1 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 font-mono">password</code></p>
                </div>
            </div>

            <!-- Right Login Form -->
            <div class="lg:col-span-7 max-w-md w-full mx-auto">
                <div class="bg-white dark:bg-[#111827] rounded-3xl p-8 border border-slate-200 dark:border-[#1F2937] shadow-xl dark:shadow-slate-900/50">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Masuk ke Sistem</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Masukkan Username atau Email serta Password Anda</p>
                    </div>

                    @if(session('info'))
                        <div class="mb-5 p-3.5 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-700 dark:text-blue-300 text-xs">
                            {{ session('info') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-5 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-700 dark:text-rose-400 text-xs">
                            @foreach($errors->all() as $err)
                                <p>{{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="login" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                                Username atau Email
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                                <input type="text"
                                       name="login"
                                       id="login"
                                       value="{{ old('login', 'admin@niagatrack.local') }}"
                                       required
                                       autofocus
                                       placeholder="admin@niagatrack.local"
                                       class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors placeholder:text-slate-400">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                                Password
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>
                                <input type="password"
                                       name="password"
                                       id="password"
                                       value="password"
                                       required
                                       placeholder="••••••••"
                                       class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors placeholder:text-slate-400">
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400 cursor-pointer">
                                <input type="checkbox" name="remember" value="1" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span>Ingat saya di perangkat ini</span>
                            </label>
                            <a href="{{ route('tracking.public') }}" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline">
                                Cek status resi?
                            </a>
                        </div>

                        <button type="submit"
                                class="w-full mt-2 py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-lg shadow-emerald-600/30 active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2">
                            <span>Masuk ke NiagaTrack</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>

                        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 text-center">
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Belum memiliki akun staf NiagaTrack?
                                <a href="{{ route('register') }}" class="font-bold text-emerald-600 dark:text-emerald-400 hover:underline inline-flex items-center gap-1 ml-1">
                                    <span>Daftar Sekarang</span>
                                    <span>&rarr;</span>
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Simple Footer -->
    <footer class="w-full text-center py-6 text-xs text-slate-500 dark:text-slate-400">
        © 2026 {{ config('app.name', 'NiagaTrack') }} — Arsitektur Standalone (No Paid Third-Party APIs).
    </footer>
</body>
</html>

