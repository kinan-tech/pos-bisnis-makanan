@extends('layouts.app')

@section('title', 'Detail Menu - ' . $product->name)
@section('page-title', 'Detail Menu Makanan')

@section('content')
<div class="row justify-content-center">
    <!-- Info Ringkas Menu -->
    <div class="col-12 col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-4">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="rounded-3 mb-3 border shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted border mx-auto mb-3" style="width: 120px; height: 120px; font-size: 3rem;">
                        <i class="bi bi-egg-fried"></i>
                    </div>
                @endif
                <h5 class="fw-bold mb-1">{{ $product->name }}</h5>
                <span class="badge bg-success">{{ $product->category->name ?? '-' }}</span>

                <div class="border-top pt-3 mt-3">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Harga Jual</span>
                    <strong class="text-primary fs-5">
                        {{ $product->formatted_price }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Stok Tersedia</span>
                    <span>
                        @if($product->stock <= 0)
                            <span class="badge bg-danger">
                                Habis (0)
                            </span>
                        @elseif($product->stock <= 5)
                            <span class="badge bg-warning text-dark">
                                Menipis ({{ $product->stock }})
                            </span>
                        @else
                            <strong class="text-success fs-5">
                                {{ $product->stock }}
                            </strong>
                            {{ $product->unit }}
                        @endif
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Status</span>

                    @if($product->status === 'active')
                        <span class="badge bg-success">
                            Aktif
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            Nonaktif
                        </span>
                    @endif
                </div>
                </div>
                <div class="d-flex justify-content-center gap-2 mt-3">

                    <a href="{{ route('stock.in', $product) }}"
                    class="btn btn-primary">
                        Tambah Barang Masuk
                    </a>

                    <a href="{{ route('products.edit', $product) }}"
                    class="btn btn-outline-secondary">
                        Edit Data Menu
                    </a>

                    <a href="{{ route('products.index') }}"
                    class="btn btn-outline-secondary">
                        Kembali
                    </a>

                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Perubahan Stok Produk Ini
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Perubahan Stok</h6>
                <small class="text-muted">20 aktivitas terakhir</small>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th>Stok Awal</th>
                            <th>Perubahan</th>
                            <th>Stok Akhir</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($product->stockMovements as $mov)
                            <tr>
                                <td><small class="text-muted">{{ $mov->created_at->format('d/m/Y H:i') }}</small></td>
                                <td>{!! $mov->type_badge !!}</td>
                                <td>{{ $mov->stock_before }}</td>
                                <td class="fw-bold {{ $mov->quantity > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $mov->quantity > 0 ? '+' . $mov->quantity : $mov->quantity }}
                                </td>
                                <td><strong>{{ $mov->stock_after }}</strong></td>
                                <td><small class="text-muted">{{ $mov->description ?: '-' }}</small></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pergerakan stok untuk menu ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div> -->
</div>
@endsection
