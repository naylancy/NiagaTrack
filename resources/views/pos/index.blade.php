@extends('layouts.app')

@section('title', 'Kasir POS & Penjualan')

@section('content')
<div x-data="posApp()" class="h-full">
    <!-- Top Bar Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Point of Sale (POS Kasir)</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    Auto-Tier Grosir
                </span>
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Pilih produk, tentukan kuantiti (grosir otomatis aktif), dan proses transaksi secara instan.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('pos.daily-shift') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 text-xs font-semibold shadow-xs transition-colors">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Rekap Shift Hari Ini</span>
            </a>
            <button type="button"
                    @click="clearCart()"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-rose-200 dark:border-rose-900/50 bg-rose-50/50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 hover:bg-rose-100 text-xs font-semibold transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>Reset Keranjang</span>
            </button>
        </div>
    </div>

    <!-- Main 2-Column Grid (Products 7 cols, Cart & Checkout 5 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left Section: Search, Category Filter & Products Grid (7 cols) -->
        <div class="lg:col-span-7 space-y-4">
            <!-- Search & Filters Card -->
            <div class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs space-y-3">
                <!-- Search Box -->
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Cari SKU atau nama produk (misal: Beras, Minyak, Dus)..."
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                </div>

                <!-- Category Chips Horizontal Scroll -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
                    <button type="button"
                            @click="selectedCategory = null"
                            :class="selectedCategory === null ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200'"
                            class="px-3 py-1.5 rounded-lg whitespace-nowrap transition-colors">
                        Semua Kategori
                    </button>
                    @foreach($categories as $cat)
                        <button type="button"
                                @click="selectedCategory = {{ $cat->id }}"
                                :class="selectedCategory === {{ $cat->id }} ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200'"
                                class="px-3 py-1.5 rounded-lg whitespace-nowrap transition-colors">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div @click="addToCart(product)"
                         class="p-4 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1F2937] shadow-xs hover:border-emerald-500/50 hover:shadow-md dark:hover:shadow-slate-900/40 active:scale-[0.98] transition-all duration-150 cursor-pointer flex flex-col justify-between group">
                        
                        <div>
                            <div class="flex items-start justify-between gap-1 mb-1.5">
                                <span class="font-mono text-[10px] text-slate-400 dark:text-slate-500 uppercase truncate" x-text="product.sku"></span>
                                <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-bold"
                                      :class="product.stock <= product.min_stock_alert ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'"
                                      x-text="'Stok: ' + product.stock + ' ' + product.unit"></span>
                            </div>

                            <h4 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-2 group-hover:text-emerald-500 transition-colors"
                                x-text="product.name"></h4>
                        </div>

                        <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-slate-800">
                            <!-- Retail Price -->
                            <div class="flex items-baseline justify-between">
                                <span class="text-[11px] text-slate-500 dark:text-slate-400">Eceran:</span>
                                <span class="text-sm font-bold text-slate-900 dark:text-white"
                                      x-text="'Rp ' + formatRupiah(product.retail_price)"></span>
                            </div>

                            <!-- Wholesale Tier Badge -->
                            <div class="mt-1 flex items-center justify-between text-[11px] text-emerald-600 dark:text-emerald-400 font-medium bg-emerald-50 dark:bg-emerald-950/20 px-2 py-0.5 rounded-md">
                                <span>Grosir (≥<span x-text="product.wholesale_min_qty"></span> <span x-text="product.unit"></span>):</span>
                                <span class="font-bold" x-text="'Rp ' + formatRupiah(product.wholesale_price)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty State for Products Filter -->
            <div x-show="filteredProducts.length === 0" class="p-12 text-center bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937]">
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">Tidak ada produk yang cocok dengan pencarian.</p>
            </div>
        </div>

        <!-- Right Section: Cart, Customer, Shipping & Checkout (5 cols) -->
        <div class="lg:col-span-5 space-y-4 sticky top-4">
            
            <form @submit.prevent="submitCheckout()" class="bg-white dark:bg-[#111827] rounded-3xl border border-slate-200 dark:border-[#1F2937] shadow-xl overflow-hidden">
                <!-- Cart Header -->
                <div class="p-4 bg-slate-900 text-white flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="text-base font-bold">Keranjang Penjualan</h3>
                    </div>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-semibold"
                          x-text="cart.length + ' Item'"></span>
                </div>

                <!-- Cart Items List -->
                <div class="p-4 max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                    <template x-for="(item, index) in cart" :key="item.product_id">
                        <div class="py-3 flex items-center justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <h5 class="text-xs font-bold text-slate-900 dark:text-white truncate" x-text="item.name"></h5>
                                    <!-- Tier Badge Dynamic -->
                                    <span x-show="item.qty >= item.wholesale_min_qty"
                                          class="px-1.5 py-0.2 rounded text-[9px] font-extrabold uppercase bg-emerald-500 text-white">
                                        Grosir
                                    </span>
                                </div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 flex items-center gap-1">
                                    <span x-text="'@ Rp ' + formatRupiah(getCurrentPrice(item))"></span>
                                    <span>×</span>
                                    <span class="font-semibold text-slate-700 dark:text-slate-300" x-text="item.qty + ' ' + item.unit"></span>
                                </div>
                            </div>

                            <!-- Qty Controls & Remove -->
                            <div class="flex items-center gap-2 shrink-0">
                                <div class="flex items-center border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50 dark:bg-slate-800">
                                    <button type="button"
                                            @click="decreaseQty(index)"
                                            class="w-7 h-7 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-l-lg font-bold">
                                        -
                                    </button>
                                    <span class="w-8 text-center text-xs font-bold text-slate-900 dark:text-white" x-text="item.qty"></span>
                                    <button type="button"
                                            @click="increaseQty(index)"
                                            class="w-7 h-7 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-r-lg font-bold">
                                        +
                                    </button>
                                </div>

                                <div class="text-right w-20">
                                    <span class="text-xs font-bold text-slate-900 dark:text-white block"
                                          x-text="'Rp ' + formatRupiah(getItemSubtotal(item))"></span>
                                </div>

                                <button type="button"
                                        @click="removeItem(index)"
                                        class="p-1 text-slate-400 hover:text-rose-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>

                    <div x-show="cart.length === 0" class="py-8 text-center text-slate-400">
                        <p class="text-xs">Keranjang masih kosong.<br>Klik produk di sebelah kiri untuk menambahkan.</p>
                    </div>
                </div>

                <!-- Customer & Shipping Form Accordion -->
                <div class="p-4 bg-slate-50 dark:bg-slate-900/60 border-t border-b border-slate-200 dark:border-slate-800 space-y-3">
                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                        Data Pelanggan & Pengiriman:
                    </p>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">Nama Pembeli</label>
                            <input type="text"
                                   x-model="customer.name"
                                   placeholder="Walk-in / Nama"
                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">No. WhatsApp/HP</label>
                            <input type="text"
                                   x-model="customer.phone"
                                   placeholder="0812xxxx"
                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">Metode Pengiriman</label>
                            <select x-model="shipping.methodId"
                                    class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                                @foreach($shippingMethods as $sm)
                                    <option value="{{ $sm->id }}">{{ $sm->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">Ongkir Manual (Rp)</label>
                            <input type="number"
                                   x-model.number="shipping.cost"
                                   min="0"
                                   step="1000"
                                   class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] text-slate-500 mb-1">Alamat Lengkap Pengiriman</label>
                        <textarea x-model="customer.address"
                                  rows="1"
                                  placeholder="Alamat tujuan antar paket kurir..."
                                  class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs"></textarea>
                    </div>
                </div>

                <!-- Payment & Totals Section -->
                <div class="p-4 space-y-3">
                    <!-- Subtotal, Diskon, Ongkir, Grand Total -->
                    <div class="space-y-1.5 text-xs">
                        <div class="flex justify-between text-slate-500 dark:text-slate-400">
                            <span>Subtotal Barang:</span>
                            <span class="font-semibold text-slate-900 dark:text-white" x-text="'Rp ' + formatRupiah(calculateSubtotal())"></span>
                        </div>
                        <div class="flex justify-between items-center text-slate-500 dark:text-slate-400">
                            <span>Potongan Diskon (Rp):</span>
                            <input type="number"
                                   x-model.number="discount"
                                   min="0"
                                   class="w-24 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700 text-right text-xs">
                        </div>
                        <div class="flex justify-between text-slate-500 dark:text-slate-400">
                            <span>Biaya Kirim:</span>
                            <span class="font-semibold text-slate-900 dark:text-white" x-text="'Rp ' + formatRupiah(shipping.cost)"></span>
                        </div>
                        <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex justify-between items-baseline">
                            <span class="text-sm font-bold text-slate-900 dark:text-white">Grand Total:</span>
                            <span class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400"
                                  x-text="'Rp ' + formatRupiah(calculateGrandTotal())"></span>
                        </div>
                    </div>

                    <!-- Payment Mode & Status -->
                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">Metode Bayar</label>
                            <select x-model="payment.method"
                                    class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold">
                                <option value="cash">💵 Tunai (Cash)</option>
                                <option value="transfer">💳 Transfer Bank Manual</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">Status Bayar</label>
                            <select x-model="payment.status"
                                    class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold">
                                <option value="paid">✅ Lunas Penuh</option>
                                <option value="dp">⏳ Uang Muka (DP)</option>
                                <option value="unpaid">❌ Belum Bayar (Piutang)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Cash Calculator / DP amount box -->
                    <div x-show="payment.status === 'dp'" class="p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-xs">
                        <label class="block font-semibold text-amber-700 dark:text-amber-400 mb-1">Nominal DP Diterima (Rp):</label>
                        <input type="number"
                               x-model.number="payment.dpAmount"
                               min="1000"
                               :max="calculateGrandTotal()"
                               class="w-full px-2.5 py-1.5 rounded-lg border border-amber-300 dark:border-amber-700 bg-white dark:bg-slate-800 text-xs font-bold text-slate-900 dark:text-white">
                        <div class="flex justify-between text-[11px] text-amber-700 dark:text-amber-400 mt-1">
                            <span>Sisa Piutang:</span>
                            <span class="font-bold" x-text="'Rp ' + formatRupiah(calculateGrandTotal() - (payment.dpAmount || 0))"></span>
                        </div>
                    </div>

                    <div x-show="payment.method === 'cash' && payment.status === 'paid'" class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-xs">
                        <div class="flex justify-between items-center mb-1">
                            <label class="font-semibold text-slate-700 dark:text-slate-300">Uang Diterima (Rp):</label>
                            <input type="number"
                                   x-model.number="payment.cashGiven"
                                   min="0"
                                   class="w-32 px-2.5 py-1 rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-right text-xs font-bold">
                        </div>
                        <div class="flex justify-between text-[11px] pt-1 border-t border-slate-200 dark:border-slate-700">
                            <span class="font-semibold text-slate-600 dark:text-slate-400">Kembalian:</span>
                            <span class="font-extrabold text-sm"
                                  :class="(payment.cashGiven - calculateGrandTotal()) >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500'"
                                  x-text="'Rp ' + formatRupiah(Math.max(0, payment.cashGiven - calculateGrandTotal()))"></span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            :disabled="cart.length === 0 || isSubmitting"
                            class="w-full py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold text-sm shadow-lg shadow-emerald-600/30 active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2">
                        <span x-show="!isSubmitting">Proses Transaksi & Cetak Struk</span>
                        <span x-show="isSubmitting" class="flex items-center gap-2">
                            <span class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            Memproses...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function posApp() {
    return {
        products: @json($products),
        categories: @json($categories),
        searchQuery: '',
        selectedCategory: null,
        cart: [],
        customer: {
            name: '',
            phone: '',
            address: '',
        },
        shipping: {
            methodId: {{ $shippingMethods->first()?->id ?? 1 }},
            cost: 0,
        },
        discount: 0,
        payment: {
            method: 'cash',
            status: 'paid',
            dpAmount: 0,
            cashGiven: 0,
        },
        isSubmitting: false,

        get filteredProducts() {
            return this.products.filter(p => {
                const matchCategory = this.selectedCategory === null || p.category_id === this.selectedCategory;
                const matchSearch = this.searchQuery === '' ||
                    p.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    p.sku.toLowerCase().includes(this.searchQuery.toLowerCase());
                return matchCategory && matchSearch;
            });
        },

        addToCart(product) {
            const existing = this.cart.find(item => item.product_id === product.id);
            if (existing) {
                if (existing.qty < product.stock) {
                    existing.qty++;
                } else {
                    alert(`Stok maksimal untuk ${product.name} adalah ${product.stock} ${product.unit}.`);
                }
            } else {
                if (product.stock > 0) {
                    this.cart.push({
                        product_id: product.id,
                        sku: product.sku,
                        name: product.name,
                        unit: product.unit,
                        retail_price: parseFloat(product.retail_price),
                        wholesale_price: parseFloat(product.wholesale_price),
                        wholesale_min_qty: parseInt(product.wholesale_min_qty),
                        stock: parseInt(product.stock),
                        qty: 1
                    });
                }
            }
        },

        increaseQty(index) {
            const item = this.cart[index];
            if (item.qty < item.stock) {
                item.qty++;
            } else {
                alert(`Stok tidak mencukupi (Maks: ${item.stock})`);
            }
        },

        decreaseQty(index) {
            const item = this.cart[index];
            if (item.qty > 1) {
                item.qty--;
            } else {
                this.cart.splice(index, 1);
            }
        },

        removeItem(index) {
            this.cart.splice(index, 1);
        },

        clearCart() {
            if (this.cart.length > 0 && confirm('Kosongkan semua item di keranjang?')) {
                this.cart = [];
            }
        },

        getCurrentPrice(item) {
            return (item.qty >= item.wholesale_min_qty) ? item.wholesale_price : item.retail_price;
        },

        getItemSubtotal(item) {
            return this.getCurrentPrice(item) * item.qty;
        },

        calculateSubtotal() {
            return this.cart.reduce((sum, item) => sum + this.getItemSubtotal(item), 0);
        },

        calculateGrandTotal() {
            const sub = this.calculateSubtotal();
            const grand = (sub - (this.discount || 0)) + (this.shipping.cost || 0);
            return Math.max(0, grand);
        },

        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID').format(num || 0);
        },

        async submitCheckout() {
            if (this.cart.length === 0) {
                alert('Keranjang belanja masih kosong!');
                return;
            }

            const grandTotal = this.calculateGrandTotal();

            let paidAmount = 0;
            if (this.payment.status === 'paid') {
                paidAmount = grandTotal;
            } else if (this.payment.status === 'dp') {
                paidAmount = this.payment.dpAmount || 0;
            }

            const payload = {
                customer_name: this.customer.name,
                customer_phone: this.customer.phone,
                shipping_address: this.customer.address,
                shipping_method_id: this.shipping.methodId,
                shipping_cost: this.shipping.cost,
                discount: this.discount,
                payment_method: this.payment.method,
                payment_status: this.payment.status,
                paid_amount: paidAmount,
                notes: 'Transaksi dibuat via Point of Sale Toko',
                items: this.cart.map(it => ({
                    product_id: it.product_id,
                    qty: it.qty
                }))
            };

            this.isSubmitting = true;

            try {
                const response = await fetch("{{ route('pos.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });

                const res = await response.json();

                if (!response.ok || !res.success) {
                    throw new Error(res.message || 'Terjadi kegagalan memproses transaksi.');
                }

                // Redirect to receipt print page
                window.location.href = res.receipt_url;
            } catch (err) {
                alert('Gagal: ' + err.message);
                this.isSubmitting = false;
            }
        }
    };
}
</script>
@endpush

