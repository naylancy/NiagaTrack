<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');
        $filterStock = $request->query('stock_status');

        $query = Product::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($filterStock === 'low') {
            $query->whereColumn('stock', '<=', 'min_stock_alert')->where('stock', '>', 0);
        } elseif ($filterStock === 'out') {
            $query->where('stock', '<=', 0);
        } elseif ($filterStock === 'safe') {
            $query->whereColumn('stock', '>', 'min_stock_alert');
        }

        $products = $query->orderBy('name', 'asc')->paginate(15)->withQueryString();
        $categories = Category::orderBy('name', 'asc')->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'filterStock'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name', 'asc')->get();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $product = Product::create($validated);

            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'in',
                    'qty_change' => $product->stock,
                    'stock_before' => 0,
                    'stock_after' => $product->stock,
                    'reference_code' => 'INIT-'.strtoupper($product->sku),
                    'notes' => 'Pencatatan stok awal saat produk baru didaftarkan',
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk '.$validated['name'].' berhasil ditambahkan!');
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name', 'asc')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $stockBefore = $product->stock;
        $newStock = (int) $validated['stock'];

        DB::transaction(function () use ($product, $validated, $stockBefore, $newStock) {
            $product->update($validated);

            if ($newStock !== $stockBefore) {
                $diff = $newStock - $stockBefore;
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'opname',
                    'qty_change' => $diff,
                    'stock_before' => $stockBefore,
                    'stock_after' => $newStock,
                    'reference_code' => 'EDIT-ADJ-'.$product->sku,
                    'notes' => 'Penyesuaian stok saat update master produk oleh Admin',
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Data produk '.$product->name.' berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->transactionDetails()->exists()) {
            return back()->withErrors(['error' => 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.']);
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk '.$name.' berhasil dihapus.');
    }

    public function apiSearch(Request $request): JsonResponse
    {
        $q = $request->query('q', '');
        $categoryId = $request->query('category_id');

        $query = Product::with('category')->where('stock', '>', 0);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name', 'asc')->take(40)->get();

        return response()->json($products);
    }
}
