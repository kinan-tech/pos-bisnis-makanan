<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Table;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'items']);

        if (auth()->user()->role === 'kasir') {
            $query->where('user_id', auth()->id());
        }

        $kasirs = \App\Models\User::where('role', 'kasir')
            ->orderBy('name')
            ->get();

        if ($request->filled('search')) {
            $query->where('transaction_code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        return view('transactions.index', compact('transactions', 'kasirs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'payment_method' => ['nullable', 'string'],
            'table_number' => ['nullable', 'string', 'max:20'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'items.required' => 'Keranjang pesanan masih kosong.',
            'items.min' => 'Pilih minimal satu menu untuk transaksi.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'paid_amount.required' => 'Jumlah uang yang dibayarkan wajib diisi.',
        ]);

        try {
            $transaction = DB::transaction(function () use ($request) {
                $todayDate = Carbon::now()->format('Ymd');
                $lastTrx = Transaction::whereDate('created_at', Carbon::today())
                    ->latest('id')
                    ->first();

                $nextNumber = 1;
                if ($lastTrx && preg_match('/TRX-\d{8}-(\d{4})/', $lastTrx->transaction_code, $matches)) {
                    $nextNumber = intval($matches[1]) + 1;
                }
                $transactionCode = 'TRX-' . $todayDate . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                $totalAmount = 0;
                $itemsToProcess = [];

                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['id']);
                    $qty = intval($item['qty']);

                    if ($product->stock < $qty) {
                        throw new Exception("Stok untuk '{$product->name}' tidak mencukupi. Tersedia: {$product->stock}, diminta: {$qty}.");
                    }

                    $subtotal = $product->price * $qty;
                    $totalAmount += $subtotal;

                    $itemsToProcess[] = [
                        'product' => $product,
                        'qty' => $qty,
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }

                $discountAmount = floatval($request->discount_amount ?? 0);

                $discountAmount = min($discountAmount, $totalAmount);

                $finalTotal = $totalAmount - $discountAmount;

                $paidAmount = floatval($request->paid_amount);

                if ($paidAmount < $finalTotal) {
                    throw new Exception("Uang yang dibayarkan (Rp " . number_format($paidAmount, 0, ',', '.') . ") kurang dari total belanja (Rp " . number_format($finalTotal, 0, ',', '.') . ").");
                }

                $changeAmount = $paidAmount - $finalTotal;

                $trx = Transaction::create([
                    'transaction_code' => $transactionCode,
                    'user_id' => Auth::id(),
                    'table_number' => $request->table_number,
                    'total_amount' => $finalTotal,
                    'discount_amount' => $discountAmount,
                    'payment_method' => $request->payment_method,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'status' => 'completed',
                    'kitchen_status' => 'baru',
                    'note' => $request->note,
                ]);

                if ($request->filled('table_number')) {
                    Table::updateOrCreate(
                        ['table_number' => $request->table_number],
                        ['status' => 'terisi']
                    );
                }

                foreach ($itemsToProcess as $item) {
                    $product = $item['product'];
                    $qty = $item['qty'];

                    TransactionItem::create([
                        'transaction_id' => $trx->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $item['price'],
                        'quantity' => $qty,
                        'subtotal' => $item['subtotal'],
                    ]);

                    $stockBefore = $product->stock;
                    $stockAfter = $stockBefore - $qty;

                    // Update stok fisik produk
                    $product->update(['stock' => $stockAfter]);

                    // Catat riwayat pergerakan stok (type: sale)
                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'sale',
                        'quantity' => -$qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'description' => "Penjualan transaksi {$trx->transaction_code}",
                        'user_id' => Auth::id(),
                    ]);
                }

                return $trx;
            });

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil disimpan!',
                    'transaction_id' => $transaction->id,
                    'redirect_url' => route('transactions.receipt', $transaction->id),
                ]);
            }

            return redirect()->route('transactions.receipt', $transaction->id)
                ->with('success', 'Transaksi berhasil disimpan!');

        } catch (Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'items.product']);
        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['user', 'items']);
        return view('transactions.receipt', compact('transaction'));
    }
}
