<?php

namespace App\Http\Controllers;
use App\Models\Transaction;
use App\Models\Product;

use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('items')
        ->where('status', 'completed')
        ->whereDate('created_at', today())
        ->whereHas('items')
        ->latest()
        ->get();

        $produkTunggal = Product::with('category')
            ->where('product_type', 'tunggal')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $produkPaket = Product::with('category')
            ->where('product_type', 'paket')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('kitchen.index', compact(
            'transactions',
            'produkTunggal',
            'produkPaket'
        ));
    }

    public function start(Transaction $transaction)
    {
        $transaction->update([
            'kitchen_status' => 'diproses',
        ]);
    
        return redirect()
            ->route('kitchen.index', ['tab' => 'diproses'])
            ->with('success', 'Pesanan ' . $transaction->transaction_code . ' sedang diproses.');
    }

    public function complete(Transaction $transaction)
    {
        $transaction->update([
            'kitchen_status' => 'selesai',
        ]);

        return redirect()
            ->route('kitchen.index', ['tab' => 'selesai'])
            ->with('success', 'Pesanan ' . $transaction->transaction_code . ' selesai diproses.');
    }
}
