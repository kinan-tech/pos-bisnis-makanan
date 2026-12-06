@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
    <h3 style="margin: 0; font-size: 20px;">Dashboard Ringkasan</h3>
    <span class="text-muted">{{ date('d F Y') }}</span>
</div>

<!-- 4 Kotak Ringkasan Menggunakan Pure CSS -->
<div class="row mb-3">
    <div class="col-3">
        <div class="stat-box">
            <div class="stat-title">Penjualan Hari Ini</div>
            <div class="stat-value text-success">Rp {{ number_format($todaySalesAmount, 0, ',', '.') }}</div>
            <small class="text-muted">{{ $todayTransactionsCount }} transaksi</small>
        </div>
    </div>

    <div class="col-3">
        <div class="stat-box">
            <div class="stat-title">Omzet Bulan Ini</div>
            <div class="stat-value text-primary">Rp {{ number_format($monthlySalesAmount, 0, ',', '.') }}</div>
            <small class="text-muted">{{ $monthlyTransactionsCount }} transaksi</small>
        </div>
    </div>

    <div class="col-3">
        <div class="stat-box">
            <div class="stat-title">Stok Menipis (≤ 5)</div>
            <div class="stat-value text-warning">{{ $lowStockProducts->count() }} Menu</div>
            <a href="{{ route('stock.index') }}?filter=low" style="font-size: 12px; color: #0066cc;">Lihat Data &rarr;</a>
        </div>
    </div>

    <div class="col-3">
        <div class="stat-box">
            <div class="stat-title">Stok Habis (0)</div>
            <div class="stat-value text-danger">{{ $outOfStockProducts->count() }} Menu</div>
            <a href="{{ route('stock.index') }}?filter=out" style="font-size: 12px; color: #dc3545;">Restok &rarr;</a>
        </div>
    </div>
</div>

<!-- Peringatan Stok Sederhana -->
@if($outOfStockProducts->count() > 0 || $lowStockProducts->count() > 0)
    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-3">
        <div>
            <strong>Perhatian:</strong> Ada {{ $outOfStockProducts->count() }} menu habis dan {{ $lowStockProducts->count() }} menu dengan stok menipis.
        </div>
        <a href="{{ route('stock.in') }}" class="btn btn-sm btn-outline-secondary">Input Barang Masuk</a>
    </div>
@endif

<div class="row">
    <!-- Tabel Transaksi Terbaru (Kolom Kiri) -->
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <span>Transaksi Terbaru Hari Ini</span>
                <a href="{{ route('transactions.index') }}" style="font-size: 12px; color: #0066cc; text-decoration: none;">Semua Transaksi</a>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Waktu</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $trx)
                            <tr>
                                <td><strong>{{ $trx->transaction_code }}</strong></td>
                                <td>{{ $trx->user->name ?? 'Kasir' }}</td>
                                <td class="fw-bold text-success">{{ $trx->formatted_total }}</td>
                                <td>{!! $trx->payment_method_badge !!}</td>
                                <td>{{ $trx->created_at->format('H:i') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('transactions.receipt', $trx->id) }}" class="btn btn-sm btn-outline-primary" style="padding: 2px 6px;">
                                        Cetak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Belum ada transaksi hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Info Pembayaran Kasir (Kolom Kanan) -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                Informasi Kasir
            </div>
            <div class="card-body">
                <div style="margin-bottom: 12px;">
                    <span class="text-muted" style="font-size: 12px; display: block;">Metode Pembayaran:</span>
                    <strong>Tunai (Cash) dan Qris</strong>
                </div>
                <div style="margin-bottom: 16px;">
                    <span class="text-muted" style="font-size: 12px; display: block;">Total Diterima Hari Ini:</span>
                    <span class="text-success fw-bold" style="font-size: 18px;">Rp {{ number_format($todaySalesAmount, 0, ',', '.') }}</span>
                </div>
                <!-- <a href="{{ route('pos.index') }}" class="btn btn-success w-100" style="padding: 8px;">
                    Buka Halaman Kasir
                </a> -->
            </div>
        </div>
    </div>
</div>
@endsection
