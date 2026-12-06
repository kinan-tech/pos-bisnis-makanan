@extends('layouts.app')

@section('title', 'Rekap Penjualan Harian')
@section('page-title', 'Laporan Rekap Penjualan Harian')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('reports.daily') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-sm-6 col-md-4">
                <label class="form-label small fw-semibold mb-1">Pilih Tanggal Penjualan:</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                    <input type="date" name="date" class="form-control" value="{{ $selectedDate }}">
                </div>
            </div>
            <div class="col-auto align-self-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Tampilkan Rekap
                </button>
            </div>
            <div class="col text-end align-self-end">
                <button onclick="window.print()" class="btn btn-outline-secondary">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">

    {{-- Card Total Pendapatan --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Total Pendapatan
                </small>

                <h4 class="fw-bold text-success mt-2 mb-1">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h4>

                <small class="text-muted">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}
                </small>
            </div>
        </div>
    </div>

    {{-- Card Jumlah Transaksi --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Jumlah Transaksi
                </small>

                <h4 class="fw-bold text-primary mt-2 mb-1">
                    {{ $totalTransactions }} Transaksi
                </h4>

                <small class="text-muted">
                    <i class="bi bi-receipt me-1"></i>
                    Total struk selesai
                </small>
            </div>
        </div>
    </div>

    {{-- Card Total Produk Terjual --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Total Produk Terjual 1 Hari
                </small>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <h5 class="fw-bold text-warning mb-1">
                            {{ $totalSingleItemsSold }}
                        </h5>
                        <small class="text-muted">Produk Tunggal</small>
                    </div>

                    <div class="text-end">
                        <h5 class="fw-bold text-primary mb-1">
                            {{ $totalPackageItemsSold }}
                        </h5>
                        <small class="text-muted">Produk Paket</small>
                    </div>
                </div>

                <hr class="my-2">

                <small class="text-muted">
                    Total seluruh produk: {{ $totalItemsSold }}
                </small>
            </div>
        </div>
    </div>

    {{-- Card Rata-rata Transaksi --}}
    <div class="col-6 col-xl-3">
        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
            <div class="card-body p-3">
                <small class="text-muted fw-semibold">
                    Rata-rata Transaksi
                </small>

                <h4 class="fw-bold text-dark mt-2 mb-1">
                    Rp {{ number_format($totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0, 0, ',', '.') }}
                </h4>

                <small class="text-muted">
                    <i class="bi bi-graph-up me-1"></i>
                    Nilai per transaksi
                </small>
            </div>
        </div>
    </div>

</div>


<!-- Tabel Rincian Transaksi Tanggal Tersebut -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-receipt me-2 text-primary"></i>Daftar Transaksi Tanggal {{ Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Waktu</th>
                    <th>No. Transaksi</th>
                    <th>Kasir</th>
                    <th>Menu Dipesan</th>
                    <th>Metode</th>
                    <th>Total Tagihan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td>{{ $trx->created_at->format('H:i') }} WIB</td>
                        <td class="fw-bold">{{ $trx->transaction_code }}</td>
                        <td>{{ $trx->user->name ?? 'Kasir' }}</td>
                        <td>
                            <small class="text-muted">
                                @foreach($trx->items as $item)
                                    {{ $item->product_name }} ({{ $item->quantity }}x){{ !$loop->last ? ', ' : '' }}
                                @endforeach
                            </small>
                        </td>
                        <td>{!! $trx->payment_method_badge !!}</td>
                        <td class="fw-bold text-success">{{ $trx->formatted_total }}</td>
                        <td class="text-end">
                            <a href="{{ route('transactions.receipt', $trx->id) }}" class="btn btn-sm btn-light border" title="Cetak Struk">
                                <i class="bi bi-printer"></i> Cetak
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Tidak ada transaksi yang tercatat pada tanggal {{ Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection