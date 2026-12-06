<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('filter')) {
            if ($request->filter === 'low') {
                $query->where('stock', '>', 0)->where('stock', '<=', 5);
            } elseif ($request->filter === 'out') {
                $query->where('stock', '<=', 0);
            }
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $produkTunggal = (clone $query)
            ->where('product_type', 'tunggal')
            ->orderBy('stock', 'asc')
            ->get();

        $produkPaket = (clone $query)
            ->where('product_type', 'paket')
            ->orderBy('stock', 'asc')
            ->get();

        return view('stock.index', compact('produkTunggal', 'produkPaket'));
    }

    public function createIn()
    {
        $products = Product::where('status', 'active')->orderBy('name')->get();
        return view('stock.in', compact('products'));
    }

    public function storeIn(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'product_id.required' => 'Pilih produk yang masuk.',
            'quantity.required' => 'Jumlah barang masuk wajib diisi.',
            'quantity.min' => 'Jumlah barang masuk minimal 1.',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::lockForUpdate()->findOrFail($request->product_id);
            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $request->quantity;

            $product->update(['stock' => $stockAfter]);

            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $request->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $request->description ?: 'Barang masuk / Restok menu',
                'user_id' => Auth::id(),
            ]);
        });

        return redirect()->route('stock.index')->with('success', 'Stok barang masuk berhasil dicatat.');
    }

    public function history(Request $request)
    {
        $products = Product::orderBy('name')->get();

        $query = StockMovement::with(['product.category', 'user']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('product_type')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('product_type', $request->product_type);
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $movements = $query->latest()->paginate(15)->withQueryString();

        return view('stock.history', compact('movements', 'products'));
    }
}
