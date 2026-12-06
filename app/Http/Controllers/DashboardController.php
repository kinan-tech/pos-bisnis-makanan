<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Metrik Hari Ini
        $todayTransactions = Transaction::whereDate('created_at', $today)
            ->where('status', 'completed');
        
        $todaySalesAmount = (clone $todayTransactions)->sum('total_amount');
        $todayTransactionsCount = (clone $todayTransactions)->count();

        // Metrik Bulan Berjalan
        $monthlyTransactions = Transaction::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->where('status', 'completed');
        
        $monthlySalesAmount = (clone $monthlyTransactions)->sum('total_amount');
        $monthlyTransactionsCount = (clone $monthlyTransactions)->count();

        // Status Produk & Stok
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->get();
        $outOfStockProducts = Product::where('stock', '<=', 0)->get();

        // Transaksi Terbaru
        $recentTransactions = Transaction::with(['user', 'items'])
            ->latest()
            ->take(6)
            ->get();

        // Pembayaran Berdasarkan Metode Hari Ini
        $paymentMethodsToday = [
            'cash' => (clone $todayTransactions)->where('payment_method', 'cash')->sum('total_amount'),
            'transfer' => (clone $todayTransactions)->where('payment_method', 'transfer')->sum('total_amount'),
            'qris' => (clone $todayTransactions)->where('payment_method', 'qris')->sum('total_amount'),
            'ewallet' => (clone $todayTransactions)->where('payment_method', 'ewallet')->sum('total_amount'),
        ];

        return view('dashboard.index', compact(
            'todaySalesAmount',
            'todayTransactionsCount',
            'monthlySalesAmount',
            'monthlyTransactionsCount',
            'totalProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'recentTransactions',
            'paymentMethodsToday'
        ));
    }
}
