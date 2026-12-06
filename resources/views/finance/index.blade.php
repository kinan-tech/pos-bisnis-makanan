@extends('layouts.app')

@section('title', 'Pencatatan Keuangan')
@section('page-title', 'Pencatatan Pendapatan Keuangan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-0 bg-white shadow-sm">
            <span class="text-muted small fw-semibold">Pendapatan Hari Ini</span>
            <h4 class="fw-bold mb-0 text-success mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h4>
            <small class="text-muted">Total omzet hari ini</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-0 bg-white shadow-sm">
            <span class="text-muted small fw-semibold">Pendapatan Minggu Ini</span>
            <h4 class="fw-bold mb-0 text-primary mt-1">Rp {{ number_format($weekRevenue, 0, ',', '.') }}</h4>
            <small class="text-muted">Senin s/d Minggu</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-0 bg-white shadow-sm">
            <span class="text-muted small fw-semibold">Pendapatan Bulan Ini</span>
            <h4 class="fw-bold mb-0 text-warning mt-1">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</h4>
            <small class="text-muted">{{ Carbon\Carbon::now()->translatedFormat('F Y') }}</small>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-0 bg-white shadow-sm">
            <span class="text-muted small fw-semibold">Pendapatan Tahun Ini</span>
            <h4 class="fw-bold mb-0 text-dark mt-1">Rp {{ number_format($yearRevenue, 0, ',', '.') }}</h4>
            <small class="text-muted">Tahun {{ date('Y') }}</small>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Distribusi Metode Pembayaran Bulan Ini -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2 text-primary"></i>Distribusi Metode Pembayaran (Bulan Ini)</h6>
            </div>
            <div class="card-body">
                @if($paymentDistribution->isEmpty())
                    <p class="text-muted text-center py-4 mb-0">Belum ada transaksi di bulan ini.</p>
                @else
                    @foreach($paymentDistribution as $item)
                        @php
                            $percentage = $monthRevenue > 0 ? ($item->total / $monthRevenue) * 100 : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-capitalize">{{ $item->payment_method }} ({{ $item->count }} transaksi)</span>
                                <span class="fw-bold">Rp {{ number_format($item->total, 0, ',', '.') }} ({{ round($percentage, 1) }}%)</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Ringkasan Keseluruhan Akumulasi -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-cash-coin me-2 text-success"></i>Akumulasi Seluruh Penjualan</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light mb-3">
                    <div>
                        <span class="text-muted small d-block">Total Seluruh Transaksi Berhasil</span>
                        <h4 class="fw-bold mb-0 text-dark">{{ $totalTransactions }} Transaksi</h4>
                    </div>
                    <i class="bi bi-receipt-cutoff fs-1 text-primary opacity-50"></i>
                </div>

                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light">
                    <div>
                        <span class="text-muted small d-block">Total Seluruh Pendapatan Bersih (Lifetime)</span>
                        <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($totalLifetimeRevenue, 0, ',', '.') }}</h4>
                    </div>
                    <i class="bi bi-wallet-fill fs-1 text-success opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
