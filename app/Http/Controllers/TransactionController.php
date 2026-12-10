<?php

namespace App\Http\Controllers;

use App\Models\OrderTracking;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $paymentStatus = $request->query('payment_status');
        $orderStatus = $request->query('order_status');
        $paymentMethod = $request->query('payment_method');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Transaction::with(['user', 'courier', 'shippingMethod']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%");
            });
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($orderStatus) {
            $query->where('order_status', $orderStatus);
        }

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('transactions.index', compact(
            'transactions',
            'search',
            'paymentStatus',
            'orderStatus',
            'paymentMethod',
            'startDate',
            'endDate'
        ));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'courier', 'shippingMethod', 'details.product', 'trackings.user']);

        return view('transactions.show', compact('transaction'));
    }

    public function updatePayment(Request $request, Transaction $transaction): RedirectResponse
    {
        if ($transaction->payment_status === 'void') {
            return back()->withErrors(['error' => 'Transaksi berstatus VOID tidak dapat menerima pembayaran.']);
        }

        if ($transaction->payment_status === 'paid' || $transaction->remaining_amount <= 0) {
            return back()->withErrors(['error' => 'Transaksi ini sudah lunas.']);
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:cash,transfer'],
            'additional_amount' => ['required', 'numeric', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();
        $newPaidTotal = (float) $transaction->paid_amount + (float) $validated['additional_amount'];

        DB::transaction(function () use ($transaction, $validated, $user, $newPaidTotal) {
            $grandTotal = (float) $transaction->grand_total;
            $newStatus = $newPaidTotal >= $grandTotal ? 'paid' : 'dp';

            $transaction->update([
                'paid_amount' => min($newPaidTotal, $grandTotal),
                'payment_status' => $newStatus,
                'payment_method' => $validated['payment_method'],
            ]);

            $rupiahAdd = 'Rp '.number_format($validated['additional_amount'], 0, ',', '.');
            $extraNotes = ! empty($validated['notes']) ? ' '.$validated['notes'] : '';
            OrderTracking::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'status_title' => $newStatus === 'paid' ? 'Pelunasan Pembayaran Diterima' : 'Pembayaran Tambahan Diterima',
                'description' => "Kasir {$user->name} mencatat pembayaran {$rupiahAdd} ({$validated['payment_method']}). Status: ".strtoupper($newStatus).'.'.$extraNotes,
            ]);
        });

        return back()->with('success', 'Pembayaran transaksi '.$transaction->invoice_number.' berhasil diperbarui!');
    }

    public function voidTransaction(Request $request, Transaction $transaction): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isAdmin()) {
            abort(403, 'Hanya Administrator yang memiliki wewenang membatalkan (Void) transaksi.');
        }

        if ($transaction->payment_status === 'void') {
            return back()->withErrors(['error' => 'Transaksi ini sudah berstatus VOID sebelumnya.']);
        }

        $reason = $request->input('void_reason', 'Pembatalan transaksi oleh Administrator');

        DB::transaction(function () use ($transaction, $user, $reason) {
            // Rollback stock
            foreach ($transaction->details as $detail) {
                /** @var Product $product */
                $product = Product::lockForUpdate()->find($detail->product_id);
                if ($product) {
                    $stockBefore = $product->stock;
                    $stockAfter = $stockBefore + $detail->qty;
                    $product->stock = $stockAfter;
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $user->id,
                        'type' => 'in',
                        'qty_change' => $detail->qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'reference_code' => 'VOID-'.$transaction->invoice_number,
                        'notes' => 'Restorasi stok akibat VOID transaksi #'.$transaction->invoice_number.': '.$reason,
                    ]);
                }
            }

            $transaction->update([
                'payment_status' => 'void',
                'order_status' => 'cancelled',
                'notes' => ($transaction->notes ? $transaction->notes.' | ' : '').'VOID REASON: '.$reason,
            ]);

            OrderTracking::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'status_title' => 'Pesanan Dibatalkan (Void)',
                'description' => 'Transaksi dibatalkan dan stok produk dikembalikan ke gudang. Alasan: '.$reason,
            ]);
        });

        return back()->with('success', 'Transaksi '.$transaction->invoice_number.' berhasil di-VOID dan stok telah dipulihkan.');
    }
}
