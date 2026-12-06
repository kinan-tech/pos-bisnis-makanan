<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Rekap Penjualan Harian
     */
    public function daily(Request $request)
    {
        $selectedDate = $request->input('date', Carbon::today()->toDateString());
        $carbonDate = Carbon::parse($selectedDate);

        $transactionsQuery = Transaction::with(['user', 'items'])
            ->whereDate('created_at', $carbonDate)
            ->where('status', 'completed');

        $totalTransactions = (clone $transactionsQuery)->count();
        $totalRevenue = (clone $transactionsQuery)->sum('total_amount');

        // Total produk terjual hari ini
        $totalItemsSold = TransactionItem::whereHas('transaction', function ($q) use ($carbonDate) {
            $q->whereDate('created_at', $carbonDate)->where('status', 'completed');
        })->sum('quantity');

        // Total produk tunggal terjual hari ini
        $totalSingleItemsSold = TransactionItem::whereHas('transaction', function ($q) use ($carbonDate) {
            $q->whereDate('created_at', $carbonDate)->where('status', 'completed');
        })
        ->whereHas('product', function ($q) {
            $q->where('product_type', 'tunggal');
        })
        ->sum('quantity');

        // Total produk paket terjual hari ini
        $totalPackageItemsSold = TransactionItem::whereHas('transaction', function ($q) use ($carbonDate) {
            $q->whereDate('created_at', $carbonDate)->where('status', 'completed');
        })
        ->whereHas('product', function ($q) {
            $q->where('product_type', 'paket');
        })
        ->sum('quantity');

        // Breakdown per metode pembayaran
        $cashTotal = (clone $transactionsQuery)->where('payment_method', 'cash')->sum('total_amount');
        $transferTotal = (clone $transactionsQuery)->where('payment_method', 'transfer')->sum('total_amount');
        $qrisTotal = (clone $transactionsQuery)->where('payment_method', 'qris')->sum('total_amount');
        $ewalletTotal = (clone $transactionsQuery)->where('payment_method', 'ewallet')->sum('total_amount');

        // Daftar transaksi hari tersebut
        $transactions = (clone $transactionsQuery)->latest()->get();

        return view('reports.daily', compact(
            'selectedDate',
            'totalTransactions',
            'totalRevenue',
            'totalItemsSold',
            'totalSingleItemsSold',
            'totalPackageItemsSold',
            'cashTotal',
            'transferTotal',
            'qrisTotal',
            'ewalletTotal',
            'transactions'
        ));
    }

    /**
     * Rekap Penjualan Bulanan
     */
    public function monthly(Request $request)
    {
        $selectedMonth = $request->input('month', Carbon::now()->format('m'));
        $selectedYear = $request->input('year', Carbon::now()->format('Y'));

        $startDate = Carbon::createFromDate($selectedYear, $selectedMonth, 1)->startOfMonth();
        $endDate = (clone $startDate)->endOfMonth();

        $transactionsQuery = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed');

        $totalTransactions = (clone $transactionsQuery)->count();
        $totalRevenue = (clone $transactionsQuery)->sum('total_amount');

        // Total Produk Tunggal terjual bulan ini
        $totalSingleItemsSold = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'completed');
        })
        ->whereHas('product', function ($q) {
            $q->where('product_type', 'tunggal');
        })
        ->sum('quantity');

        // Total Produk Paket terjual bulan ini
        $totalPackageItemsSold = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'completed');
        })
        ->whereHas('product', function ($q) {
            $q->where('product_type', 'paket');
        })
        ->sum('quantity');

        // Breakdown metode pembayaran bulan ini
        $paymentMethods = [
            'cash' => (clone $transactionsQuery)->where('payment_method', 'cash')->sum('total_amount'),
            'transfer' => (clone $transactionsQuery)->where('payment_method', 'transfer')->sum('total_amount'),
            'qris' => (clone $transactionsQuery)->where('payment_method', 'qris')->sum('total_amount'),
            'ewallet' => (clone $transactionsQuery)->where('payment_method', 'ewallet')->sum('total_amount'),
        ];

        // Produk paling banyak terjual bulan ini
        $topProducts = TransactionItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate])->where('status', 'completed');
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Rekap Penjualan Per Hari dalam bulan tersebut (untuk tabel & grafik)
        $dailyBreakdown = [];
        $daysInMonth = $startDate->daysInMonth;
        $chartLabels = [];
        $chartData = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDay = Carbon::createFromDate($selectedYear, $selectedMonth, $day);
            $dayTrx = Transaction::whereDate('created_at', $currentDay)->where('status', 'completed');
            
            $trxCount = (clone $dayTrx)->count();
            $revenue = (clone $dayTrx)->sum('total_amount');

            $dailyBreakdown[] = [
                'date' => $currentDay->format('d/m/Y'),
                'day_name' => $currentDay->translatedFormat('l'),
                'transactions_count' => $trxCount,
                'revenue' => $revenue,
            ];

            $chartLabels[] = (string)$day;
            $chartData[] = (float)$revenue;
        }

        return view('reports.monthly', compact(
            'selectedMonth',
            'selectedYear',
            'totalTransactions',
            'totalRevenue',
            'totalSingleItemsSold',
            'totalPackageItemsSold',
            'paymentMethods',
            'topProducts',
            'dailyBreakdown',
            'chartLabels',
            'chartData'
        ));
    }

    /**
     * Laporan Produk: Terlaris, Slow-Moving, Stok Rendah & Stok Habis
     */
    public function products()
    {
        // Produk terlaris sepanjang waktu
        $topSelling = TransactionItem::select('product_id', 'product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->whereHas('transaction', fn($q) => $q->where('status', 'completed'))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        // Produk dengan stok menipis (1 - 5)
        $lowStock = Product::with('category')
            ->where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->get();

        // Produk dengan stok habis (0)
        $outOfStock = Product::with('category')
            ->where('stock', '<=', 0)
            ->get();

        // Seluruh produk beserta total terjual
        $allProductsReport = Product::with('category')
            ->withCount(['transactionItems as total_sold' => function ($q) {
                $q->select(DB::raw('coalesce(sum(quantity), 0)'));
            }])
            ->orderBy('name')
            ->get();

        return view('reports.products', compact(
            'topSelling',
            'lowStock',
            'outOfStock',
            'allProductsReport'
        ));
    }

    /**
     * Ringkasan Keuangan Sederhana
     */
    public function finance()
    {
        $today = Carbon::today();
        $thisWeek = [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()];
        $thisMonth = [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()];
        $thisYear = [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()];

        $todayRevenue = Transaction::whereDate('created_at', $today)->where('status', 'completed')->sum('total_amount');
        $weekRevenue = Transaction::whereBetween('created_at', $thisWeek)->where('status', 'completed')->sum('total_amount');
        $monthRevenue = Transaction::whereBetween('created_at', $thisMonth)->where('status', 'completed')->sum('total_amount');
        $yearRevenue = Transaction::whereBetween('created_at', $thisYear)->where('status', 'completed')->sum('total_amount');

        $totalTransactions = Transaction::where('status', 'completed')->count();
        $totalLifetimeRevenue = Transaction::where('status', 'completed')->sum('total_amount');

        // Metode pembayaran bulan ini
        $paymentDistribution = Transaction::whereBetween('created_at', $thisMonth)
            ->where('status', 'completed')
            ->select('payment_method', DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(id) as count'))
            ->groupBy('payment_method')
            ->get();

        return view('finance.index', compact(
            'todayRevenue',
            'weekRevenue',
            'monthRevenue',
            'yearRevenue',
            'totalTransactions',
            'totalLifetimeRevenue',
            'paymentDistribution'
        ));
    }
}
