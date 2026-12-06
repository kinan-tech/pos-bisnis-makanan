@extends('layouts.app')

@section('title', 'Data Stok')
@section('page-title', 'Data Stok Menu')

@section('content')
<div class="card mb-3">
    <div class="card-body p-3">
        <form action="{{ route('stock.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari nama menu..." value="{{ request('search') }}">
            </div>

            <div class="col-12 col-md-4">
                <select name="filter" class="form-select">
                    <option value="">-- Semua Kondisi Stok --</option>
                    <option value="low" {{ request('filter') == 'low' ? 'selected' : '' }}>
                        Stok Menipis (≤ 5)
                    </option>
                    <option value="out" {{ request('filter') == 'out' ? 'selected' : '' }}>
                        Stok Habis (0)
                    </option>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Filter</button>

                @if(request()->hasAny(['search', 'filter']))
                    <a href="{{ route('stock.index') }}" class="btn btn-outline-danger">
                        Reset
                    </a>
                @endif
            </div>

            <div class="col text-md-end">
                <a href="{{ route('stock.in') }}" class="btn btn-success">
                    <i class="bi bi-box-arrow-in-down me-1"></i>
                    Catat Barang Masuk
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-box-seam me-2 text-primary"></i>
            Stok Produk Tunggal
        </h6>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Menu Makanan</th>
                    <th>Kategori</th>
                    <th class="text-center">Jumlah Stok</th>
                    <th>Satuan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 160px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produkTunggal as $index => $prod)
                    <tr>
                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td class="fw-bold">
                            {{ $prod->name }}
                        </td>

                        <td>
                            {{ $prod->category->name ?? '-' }}
                        </td>

                        <td class="text-center fs-6 fw-bold">
                            @if($prod->stock <= 0)
                                <span class="text-danger">0</span>
                            @elseif($prod->stock <= 5)
                                <span class="text-warning">{{ $prod->stock }}</span>
                            @else
                                <span class="text-success">{{ $prod->stock }}</span>
                            @endif
                        </td>

                        <td>
                            {{ $prod->unit }}
                        </td>

                        <td class="text-center">
                            @if($prod->stock <= 0)
                                <span class="badge bg-danger">
                                    Habis
                                </span>
                            @elseif($prod->stock <= 5)
                                <span class="badge"
                                    style="background-color: #ffc107 !important; color: #000 !important;">
                                    Menipis
                                </span>
                            @else
                                <span class="badge bg-success">
                                    Tersedia
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('stock.in') }}?product_id={{ $prod->id }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2"
                               title="Tambah Stok">
                                + Restok
                            </a>

                            <a href="{{ route('products.show', $prod->id) }}"
                               class="btn btn-sm btn-outline-secondary py-0 px-2"
                               title="Riwayat">
                                Log
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada stok Produk Tunggal.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- ========================================================= --}}
{{-- STOK PRODUK PAKET --}}
{{-- ========================================================= --}}

<div class="card">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-boxes me-2 text-success"></i>
            Stok Produk Paket
        </h6>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Menu Makanan</th>
                    <th>Kategori</th>
                    <th class="text-center">Jumlah Stok</th>
                    <th>Satuan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 160px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produkPaket as $index => $prod)
                    <tr>
                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        <td class="fw-bold">
                            {{ $prod->name }}
                        </td>

                        <td>
                            {{ $prod->category->name ?? '-' }}
                        </td>

                        <td class="text-center fs-6 fw-bold">
                            @if($prod->stock <= 0)
                                <span class="text-danger">0</span>
                            @elseif($prod->stock <= 5)
                                <span class="text-warning">{{ $prod->stock }}</span>
                            @else
                                <span class="text-success">{{ $prod->stock }}</span>
                            @endif
                        </td>

                        <td>
                            {{ $prod->unit }}
                        </td>

                        <td class="text-center">
                            @if($prod->stock <= 0)
                                <span class="badge bg-danger">
                                    Habis
                                </span>
                            @elseif($prod->stock <= 5)
                                <span class="badge"
                                    style="background-color: #ffc107 !important; color: #000 !important;">
                                    Menipis
                                </span>
                            @else
                                <span class="badge bg-success">
                                    Tersedia
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('stock.in') }}?product_id={{ $prod->id }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2"
                               title="Tambah Stok">
                                + Restok
                            </a>

                            <a href="{{ route('products.show', $prod->id) }}"
                               class="btn btn-sm btn-outline-secondary py-0 px-2"
                               title="Riwayat">
                                Log
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada stok Produk Paket.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection