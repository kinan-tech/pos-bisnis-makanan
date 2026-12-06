@extends('layouts.app')

@section('title', 'Laporan Analisis Produk')
@section('page-title', 'Laporan Analisis Produk & Menu Makanan')

@section('content')
<div class="row g-3 mb-4">
    <!-- Produk Terlaris (Top Selling) -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-trophy me-2 text-warning"></i>10 Menu Paling Banyak Terjual (Top Selling)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Nama Menu</th>
                            <th class="text-center">Total Terjual</th>
                            <th class="text-end">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topSelling as $idx => $p)
                            <tr>
                                <td>
                                    <span class="badge {{ $idx == 0 ? 'bg-warning text-dark' : ($idx == 1 ? 'bg-secondary text-white' : ($idx == 2 ? 'bg-bronze text-white' : 'bg-light text-dark border')) }}">
                                        {{ $idx + 1 }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $p->product_name }}</td>
                                <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $p->total_sold }} Porsi</span></td>
                                <td class="text-end fw-bold text-primary">Rp {{ number_format($p->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data penjualan tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Status Stok Kritis (Habis & Menipis) -->
    <div class="col-12 col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Perlu Perhatian Stok</h6>
                <a href="{{ route('stock.in') }}" class="btn btn-sm btn-primary">+ Barang Masuk</a>
            </div>
            <div class="card-body p-0">
                <div class="p-3 bg-danger-subtle border-bottom">
                    <strong class="text-danger small d-block mb-1"><i class="bi bi-x-circle-fill me-1"></i> Stok Habis (0 Porsi):</strong>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse($outOfStock as $out)
                            <span class="badge bg-danger">{{ $out->name }}</span>
                        @empty
                            <span class="text-muted small">Tidak ada menu yang kehabisan stok.</span>
                        @endforelse
                    </div>
                </div>

                <div class="p-3 bg-warning-subtle">
                    <strong class="text-warning-emphasis small d-block mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Menipis (≤ 5 Porsi):</strong>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse($lowStock as $low)
                            <span class="badge bg-warning text-dark">{{ $low->name }} (Sisa: {{ $low->stock }})</span>
                        @empty
                            <span class="text-muted small">Tidak ada menu dengan stok menipis.</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Kinerja Seluruh Produk -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-list-check me-2 text-primary"></i>Kinerja & Status Seluruh Menu Makanan</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th class="text-center">Stok Fisik</th>
                    <th class="text-center">Total Pernah Terjual</th>
                    <th>Status Menu</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allProductsReport as $idx => $prod)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="fw-semibold text-dark">{{ $prod->name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $prod->category->name ?? '-' }}</span></td>
                        <td>{{ $prod->formatted_price }}</td>
                        <td class="text-center">
                            @if($prod->stock <= 0)
                                <span class="badge bg-danger">0 Habis</span>
                            @elseif($prod->stock <= 5)
                                <span class="badge bg-warning text-dark">{{ $prod->stock }} Menipis</span>
                            @else
                                <span class="badge bg-success-subtle text-success">{{ $prod->stock }} {{ $prod->unit }}</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold">{{ $prod->total_sold }} Porsi</td>
                        <td>
                            @if($prod->status === 'active')
                                <span class="badge bg-success">Aktif Dijual</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('products.show', $prod->id) }}" class="btn btn-sm btn-light border" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('stock.in') }}?product_id={{ $prod->id }}" class="btn btn-sm btn-outline-primary" title="Tambah Stok">
                                + Stok
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
