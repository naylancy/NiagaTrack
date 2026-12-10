<?php

namespace App\Http\Controllers;

use App\Http\Requests\Transaction\StoreTransactionRequest;
use App\Models\Category;
use App\Models\OrderTracking;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Services\SecurityLogger;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $products = Product::where('stock', '>', 0)
            ->with('category')
            ->orderBy('name', 'asc')
            ->get();
        $shippingMethods = ShippingMethod::where('is_active', true)->orderBy('name', 'asc')->get();

        return view('pos.index', compact('categories', 'products', 'shippingMethods'));
    }

    public function store(StoreTransactionRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        try {
            $transaction = DB::transaction(function () use ($validated, $user) {
                $todayStr = Carbon::now()->format('Ymd');
                $countToday = Transaction::whereDate('created_at', Carbon::today())->count() + 1;
                $invoiceNumber = 'INV-'.$todayStr.'-'.str_pad((string) $countToday, 4, '0', STR_PAD_LEFT);

                // Ensure invoice uniqueness
                while (Transaction::where('invoice_number', $invoiceNumber)->exists()) {
                    $countToday++;
                    $invoiceNumber = 'INV-'.$todayStr.'-'.str_pad((string) $countToday, 4, '0', STR_PAD_LEFT);
                }

                $subtotal = 0;
                $detailsToInsert = [];

                foreach ($validated['items'] as $item) {
                    /** @var Product $product */
                    $product = Product::lockForUpdate()->find($item['product_id']);

                    if (! $product) {
                        throw new Exception("Produk dengan ID {$item['product_id']} tidak ditemukan.");
                    }

                    $qty = (int) $item['qty'];
                    if ($product->stock < $qty) {
                        throw new Exception("Stok produk '{$product->name}' tidak mencukupi (Tersisa: {$product->stock}, Diminta: {$qty}).");
                    }

                    $pricing = $product->getPriceForQty($qty);
                    $lineTotal = $pricing['price'] * $qty;
                    $subtotal += $lineTotal;

                    $stockBefore = $product->stock;
                    $stockAfter = $stockBefore - $qty;
                    $product->stock = $stockAfter;
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $user->id,
                        'type' => 'out',
                        'qty_change' => -$qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'reference_code' => $invoiceNumber,
                        'notes' => 'Penjualan POS Kasir #'.$invoiceNumber,
                    ]);

                    $detailsToInsert[] = [
                        'product_id' => $product->id,
                        'qty' => $qty,
                        'price_type' => $pricing['type'],
                        'unit_price' => $pricing['price'],
                        'subtotal' => $lineTotal,
                    ];
                }

                $discount = (float) ($validated['discount'] ?? 0);
                if ($discount > $subtotal) {
                    throw new Exception('Nominal diskon tidak boleh melebihi subtotal belanja.');
                }

                $shippingCost = (float) ($validated['shipping_cost'] ?? 0);
                $grandTotal = max(0, ($subtotal - $discount) + $shippingCost);

                $paymentStatus = $validated['payment_status'];
                $paidInput = (float) ($validated['paid_amount'] ?? 0);

                if ($paymentStatus === 'paid') {
                    $paidAmount = $grandTotal;
                } elseif ($paymentStatus === 'dp') {
                    $paidAmount = min($paidInput, $grandTotal);
                } else {
                    $paidAmount = 0;
                }

                $shippingMethod = ShippingMethod::find($validated['shipping_method_id']);
                $isTakeaway = $shippingMethod && str_contains(strtolower($shippingMethod->name), 'ambil di toko');

                $orderStatus = $isTakeaway ? 'completed' : 'pending';

                $trx = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => $user->id,
                    'courier_id' => null,
                    'customer_name' => $validated['customer_name'] ?: 'Pelanggan Walk-In',
                    'customer_phone' => $validated['customer_phone'] ?? null,
                    'shipping_address' => $validated['shipping_address'] ?? ($isTakeaway ? 'Ambil di Toko Langsung' : null),
                    'shipping_method_id' => $validated['shipping_method_id'],
                    'shipping_cost' => $shippingCost,
                    'tracking_number' => null,
                    'current_lat' => null,
                    'current_lng' => null,
                    'last_location_updated_at' => null,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'grand_total' => $grandTotal,
                    'paid_amount' => $paidAmount,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => $paymentStatus,
                    'order_status' => $orderStatus,
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($detailsToInsert as $detail) {
                    $detail['transaction_id'] = $trx->id;
                    TransactionDetail::create($detail);
                }

                OrderTracking::create([
                    'transaction_id' => $trx->id,
                    'user_id' => $user->id,
                    'status_title' => 'Pesanan Dibuat',
                    'description' => 'Transaksi POS berhasil diterbitkan oleh kasir '.$user->name.'.',
                ]);

                if ($isTakeaway) {
                    OrderTracking::create([
                        'transaction_id' => $trx->id,
                        'user_id' => $user->id,
                        'status_title' => 'Pesanan Selesai',
                        'description' => 'Barang langsung diserahkan kepada pelanggan di kasir toko.',
                    ]);
                }

                return $trx;
            });

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi '.$transaction->invoice_number.' berhasil diproses!',
                    'invoice_number' => $transaction->invoice_number,
                    'transaction_id' => $transaction->id,
                    'receipt_url' => route('pos.receipt', $transaction),
                ]);
            }

            return redirect()->route('pos.receipt', $transaction)->with('success', 'Transaksi berhasil dibuat!');
        } catch (Exception $e) {
            SecurityLogger::record('ERROR', $e->getMessage(), $e, $request, 'POS');

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function receipt(Transaction $transaction): View
    {
        $transaction->load(['user', 'shippingMethod', 'courier', 'details.product']);

        return view('pos.receipt', compact('transaction'));
    }

    public function dailyShift(Request $request): View
    {
        $user = Auth::user();
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));

        $query = Transaction::whereDate('created_at', $date);

        // If cashier, see own shift; if admin, can view all or filter by cashier
        if ($user->isKasir()) {
            $query->where('user_id', $user->id);
        }

        $transactions = $query->with(['shippingMethod', 'user'])
            ->where('payment_status', '!=', 'void')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalCash = $transactions->where('payment_method', 'cash')->sum('paid_amount');
        $totalTransfer = $transactions->where('payment_method', 'transfer')->sum('paid_amount');
        $totalOmzet = $transactions->sum('paid_amount');
        $totalTransactions = $transactions->count();

        return view('pos.daily_shift', compact(
            'transactions',
            'date',
            'totalCash',
            'totalTransfer',
            'totalOmzet',
            'totalTransactions'
        ));
    }
}
