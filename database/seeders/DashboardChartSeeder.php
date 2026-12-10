<?php

namespace Database\Seeders;

use App\Models\OrderTracking;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DashboardChartSeeder extends Seeder
{
    /**
     * Populate realistic daily transactions across the last 14 days so the Dashboard Chart.js graph displays live trends.
     */
    public function run(): void
    {
        $kasir = User::where('role', 'kasir')->first() ?? User::first();
        $kurir = User::where('role', 'kurir')->first();
        $products = Product::all();
        $shippingMethods = ShippingMethod::where('is_active', true)->get();

        if (! $kasir || $products->isEmpty() || $shippingMethods->isEmpty()) {
            return;
        }

        $customers = [
            'Warung Berkah Jaya',
            'Toko Sembako Makmur',
            'Kantin Karyawan Sejahtera',
            'Minimarket Harmoni',
            'Ibu Dewi Lestari',
            'Bapak Agus Santoso',
            'Kedai Kopi Nusantara',
            'Katering Rasa Utama',
            'Toko Sumber Rejeki',
            'Bapak Hendra Kusuma',
        ];

        $takeawayMethod = $shippingMethods->first(fn ($m) => str_contains(strtolower($m->name), 'ambil di toko')) ?? $shippingMethods->first();
        $deliveryMethod = $shippingMethods->first(fn ($m) => str_contains(strtolower($m->name), 'kurir')) ?? $shippingMethods->first();

        // Seed 1 to 3 transactions per day for the past 14 days (daysAgo: 13 down to 0)
        for ($daysAgo = 13; $daysAgo >= 0; $daysAgo--) {
            $date = Carbon::today()->subDays($daysAgo);
            $dateCode = $date->format('Ymd');

            // Skip if this date already has transactions so re-running seeder is idempotent
            if (Transaction::whereDate('created_at', $date->format('Y-m-d'))->exists()) {
                continue;
            }

            $dailyTxCount = $daysAgo === 0 ? 3 : (($daysAgo % 3) + 1);

            for ($seq = 1; $seq <= $dailyTxCount; $seq++) {
                $txTime = $date->copy()->setTime(9 + ($seq * 3), ($seq * 17) % 60, 0);
                $counter = Transaction::whereDate('created_at', $date->format('Y-m-d'))->count() + 1;
                $invoiceNumber = 'INV-'.$dateCode.'-'.str_pad((string) $counter, 4, '0', STR_PAD_LEFT);

                while (Transaction::where('invoice_number', $invoiceNumber)->exists()) {
                    $counter++;
                    $invoiceNumber = 'INV-'.$dateCode.'-'.str_pad((string) $counter, 4, '0', STR_PAD_LEFT);
                }

                $pickedProducts = $products->random(min(3, $products->count()));
                $subtotal = 0;
                $details = [];

                foreach ($pickedProducts as $prod) {
                    $qty = (($daysAgo + $seq) % 2 === 0) ? max(1, $prod->wholesale_min_qty) : rand(1, 3);
                    $pricing = $prod->getPriceForQty($qty);
                    $lineTotal = $pricing['price'] * $qty;
                    $subtotal += $lineTotal;

                    $details[] = [
                        'product_id' => $prod->id,
                        'qty' => $qty,
                        'price_type' => $pricing['type'],
                        'unit_price' => $pricing['price'],
                        'subtotal' => $lineTotal,
                    ];
                }

                $isDelivery = ($seq % 2 === 0);
                $shippingCost = $isDelivery ? 15000 : 0;
                $grandTotal = $subtotal + $shippingCost;

                $paymentMethod = ($seq % 2 === 1) ? 'cash' : 'transfer';
                $isDpToday = ($daysAgo === 0 && $seq === 2);
                $paymentStatus = $isDpToday ? 'dp' : 'paid';
                $paidAmount = $isDpToday ? round($grandTotal * 0.5, -3) : $grandTotal;

                $orderStatus = $daysAgo > 0
                    ? 'completed'
                    : ($isDelivery ? ($seq === 2 ? 'shipped' : 'packing') : 'completed');

                $trx = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => $kasir->id,
                    'courier_id' => $isDelivery ? $kurir?->id : null,
                    'customer_name' => $customers[($daysAgo + $seq) % count($customers)],
                    'customer_phone' => '0812'.str_pad((string) (($daysAgo * 1000) + $seq * 321), 8, '0', STR_PAD_LEFT),
                    'shipping_address' => $isDelivery ? 'Jl. Niaga Raya No. '.(10 + $daysAgo + $seq).', Semarang' : 'Ambil di Toko Langsung',
                    'shipping_method_id' => $isDelivery ? $deliveryMethod->id : $takeawayMethod->id,
                    'shipping_cost' => $shippingCost,
                    'tracking_number' => $isDelivery ? 'NT-EXP-'.$dateCode.'-'.str_pad((string) $seq, 2, '0', STR_PAD_LEFT) : null,
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'grand_total' => $grandTotal,
                    'paid_amount' => $paidAmount,
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentStatus,
                    'order_status' => $orderStatus,
                    'notes' => 'Transaksi operasional harian NiagaTrack',
                    'created_at' => $txTime,
                    'updated_at' => $txTime,
                ]);

                foreach ($details as $d) {
                    TransactionDetail::create([
                        'transaction_id' => $trx->id,
                        'product_id' => $d['product_id'],
                        'qty' => $d['qty'],
                        'price_type' => $d['price_type'],
                        'unit_price' => $d['unit_price'],
                        'subtotal' => $d['subtotal'],
                        'created_at' => $txTime,
                        'updated_at' => $txTime,
                    ]);
                }

                OrderTracking::create([
                    'transaction_id' => $trx->id,
                    'user_id' => $kasir->id,
                    'status_title' => $orderStatus === 'completed' ? 'Pesanan Selesai' : 'Pesanan Dibuat',
                    'description' => $orderStatus === 'completed'
                        ? 'Transaksi selesai dan barang telah diterima pelanggan.'
                        : 'Pesanan berhasil dibuat melalui kasir POS.',
                    'created_at' => $txTime,
                    'updated_at' => $txTime,
                ]);
            }
        }
    }
}
