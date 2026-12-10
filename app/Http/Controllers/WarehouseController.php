<?php

namespace App\Http\Controllers;

use App\Http\Requests\Warehouse\InboundStockRequest;
use App\Http\Requests\Warehouse\StockOpnameRequest;
use App\Models\OrderTracking;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Transaction::with(['user', 'courier', 'shippingMethod', 'details.product'])
            ->where('payment_status', '!=', 'void');

        if ($status === 'pending') {
            $query->where('order_status', 'pending');
        } elseif ($status === 'packing') {
            $query->where('order_status', 'packing');
        } elseif ($status === 'shipped') {
            $query->where('order_status', 'shipped');
        } elseif ($status === 'completed') {
            $query->where('order_status', 'completed');
        } else {
            $query->whereIn('order_status', ['pending', 'packing', 'shipped']);
        }

        $orders = $query->orderBy('created_at', 'asc')->paginate(12)->withQueryString();

        $pendingCount = Transaction::where('order_status', 'pending')->where('payment_status', '!=', 'void')->count();
        $packingCount = Transaction::where('order_status', 'packing')->where('payment_status', '!=', 'void')->count();
        $shippedCount = Transaction::where('order_status', 'shipped')->where('payment_status', '!=', 'void')->count();

        $couriers = User::where('role', 'kurir')->where('is_active', true)->orderBy('name', 'asc')->get();

        return view('warehouse.index', compact('orders', 'status', 'pendingCount', 'packingCount', 'shippedCount', 'couriers'));
    }

    public function updateOrderStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        if ($transaction->payment_status === 'void' || $transaction->order_status === 'cancelled') {
            return back()->withErrors(['error' => 'Pesanan yang berstatus VOID / dibatalkan tidak dapat diproses oleh gudang.']);
        }

        $validated = $request->validate([
            'order_status' => ['required', 'in:packing,shipped,completed,cancelled'],
            'courier_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'kurir')->where('is_active', true),
            ],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        DB::transaction(function () use ($transaction, $validated, $user) {
            $oldStatus = $transaction->order_status;
            $newStatus = $validated['order_status'];

            $updateData = ['order_status' => $newStatus];

            if (isset($validated['courier_id'])) {
                $updateData['courier_id'] = $validated['courier_id'];
            }

            if (! empty($validated['tracking_number'])) {
                $updateData['tracking_number'] = $validated['tracking_number'];
            }

            $transaction->update($updateData);

            $noteText = ! empty($validated['notes']) ? ' '.$validated['notes'] : '';

            if ($newStatus === 'packing') {
                OrderTracking::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => $user->id,
                    'status_title' => 'Sedang Dikemas di Gudang',
                    'description' => 'Staf gudang ('.$user->name.') menyiapkan barang dan mencetak Surat Jalan fisik.'.$noteText,
                ]);
            } elseif ($newStatus === 'shipped') {
                $courier = $transaction->courier_id ? User::find($transaction->courier_id) : null;
                $courierName = $courier ? $courier->name : 'Ekspedisi Rekanan';
                $trackingText = $transaction->tracking_number ? " Resi: {$transaction->tracking_number}." : '';

                OrderTracking::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => $user->id,
                    'status_title' => 'Diserahkan ke Kurir',
                    'description' => "Paket telah diserahkan kepada {$courierName}.{$trackingText}".$noteText,
                ]);
            } elseif ($newStatus === 'completed') {
                OrderTracking::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => $user->id,
                    'status_title' => 'Pesanan Diterima',
                    'description' => 'Paket telah selesai diserahkan kepada penerima.'.$noteText,
                ]);
            }
        });

        return back()->with('success', 'Status pesanan '.$transaction->invoice_number.' berhasil diperbarui ke '.strtoupper($validated['order_status']).'.');
    }

    /**
     * Dedicated Delivery Order / Surat Jalan view (/warehouse/orders/{transaction}/delivery-order)
     */
    public function deliveryOrder(Transaction $transaction): View
    {
        $transaction->load(['details.product', 'user', 'courier', 'shippingMethod']);

        return view('warehouse.delivery_order', compact('transaction'));
    }

    public function inbound(Request $request): View
    {
        $products = Product::with('category')->orderBy('name', 'asc')->get();
        $recentInbounds = StockMovement::with(['product', 'user'])
            ->where('type', 'in')
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        return view('warehouse.inbound', compact('products', 'recentInbounds'));
    }

    public function storeInbound(InboundStockRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        DB::transaction(function () use ($validated, $user) {
            /** @var Product $product */
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $qty = (int) $validated['qty'];

            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $qty;
            $product->stock = $stockAfter;
            $product->save();

            $ref = $validated['reference_code'] ?: 'INB-'.Carbon::now()->format('YmdHis');

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => 'in',
                'qty_change' => $qty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_code' => $ref,
                'notes' => $validated['notes'] ?: 'Penerimaan barang masuk (inbound) gudang',
            ]);
        });

        return redirect()->route('warehouse.inbound')->with('success', 'Stok masuk berhasil dicatat!');
    }

    public function opname(Request $request): View
    {
        $products = Product::with('category')->orderBy('name', 'asc')->get();
        $recentOpnames = StockMovement::with(['product', 'user'])
            ->where('type', 'opname')
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        return view('warehouse.opname', compact('products', 'recentOpnames'));
    }

    public function storeOpname(StockOpnameRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        DB::transaction(function () use ($validated, $user) {
            /** @var Product $product */
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
            $physicalStock = (int) $validated['physical_stock'];

            $stockBefore = $product->stock;
            $diff = $physicalStock - $stockBefore;

            $product->stock = $physicalStock;
            $product->save();

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'type' => 'opname',
                'qty_change' => $diff,
                'stock_before' => $stockBefore,
                'stock_after' => $physicalStock,
                'reference_code' => 'OPN-'.Carbon::now()->format('YmdHis'),
                'notes' => $validated['notes'] ?? 'Penyesuaian stok opname fisik',
            ]);
        });

        return redirect()->route('warehouse.opname')->with('success', 'Stok opname berhasil disesuaikan!');
    }

    public function stockCard(Request $request): View
    {
        $productId = $request->query('product_id');
        $type = $request->query('type');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = StockMovement::with(['product.category', 'user']);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $products = Product::orderBy('name', 'asc')->get();

        return view('warehouse.stock_card', compact('movements', 'products', 'productId', 'type', 'startDate', 'endDate'));
    }
}
