@extends('layouts.app')

@section('title', 'Riwayat Pergerakan Stok')
@section('page-title', 'Riwayat Perubahan Stok')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">

        <form action="{{ route('stock.history') }}" method="GET">

            <div class="d-flex gap-2 mb-3">

                <div style="flex: 1;">
                    <select name="product_id" class="form-select">
                        <option value="">Semua Menu</option>

                        @foreach($products as $p)
                            <option value="{{ $p->id }}"
                                {{ request('product_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="flex: 1;">
                    <select name="product_type" class="form-select">
                        <option value="">Semua Jenis Produk</option>

                        <option value="tunggal"
                            {{ request('product_type') == 'tunggal' ? 'selected' : '' }}>
                            Produk Tunggal
                        </option>

                        <option value="paket"
                            {{ request('product_type') == 'paket' ? 'selected' : '' }}>
                            Produk Paket
                        </option>
                    </select>
                </div>

                <div style="flex: 1;">
                    <select name="type" class="form-select">
                        <option value="">Semua Jenis Perubahan</option>
                        <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>
                            Barang Masuk
                        </option>
                        <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>
                            Penjualan (Kasir)
                        </option>
                        <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>
                            Penyesuaian
                        </option>
                    </select>
                </div>

            </div>

            <div class="d-flex align-items-end gap-3">

                <div style="flex: 1;">
                    <label class="form-label mb-1 fw-bold">
                        Dari Tanggal
                    </label>

                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ request('start_date') }}">
                </div>

                <div style="flex: 1;">
                    <label class="form-label mb-1 fw-bold">
                        Sampai Tanggal
                    </label>

                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ request('end_date') }}">
                </div>

                <div>
                    <button type="submit"
                            class="btn btn-outline-secondary">
                        Filter
                    </button>

                    @if(request()->hasAny(['product_id', 'type', 'start_date', 'end_date']))
                        <a href="{{ route('stock.history') }}"
                           class="btn btn-light border ">
                            <i class="bi bi-x-lg"></i>Reset
                        </a>
                    @endif
                </div>

            </div>

        </form>

    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Waktu / Tanggal</th>
                    <th>Nama Produk Makanan</th>
                    <th>Jenis Aktivitas</th>
                    <th class="text-center">Stok Awal</th>
                    <th class="text-center">Perubahan</th>
                    <th class="text-center">Stok Akhir</th>
                    <th>Keterangan</th>
                    <th>Operator</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                    <tr>
                        <td>
                            <span class="d-block fw-semibold text-dark">{{ $m->created_at->format('d/m/Y') }}</span>
                            <small class="text-muted">{{ $m->created_at->format('H:i') }} WIB</small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $m->product->name ?? 'Produk Dihapus' }}</strong>
                            <small class="text-muted d-block">{{ $m->product->category->name ?? '-' }}</small>
                        </td>
                        <td>
                            {!! $m->type_badge !!}                        
                        </td>
                        <td class="text-center">{{ $m->stock_before }}</td>
                        <td class="text-center fw-bold {{ $m->quantity > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $m->quantity > 0 ? '+' . $m->quantity : $m->quantity }}
                        </td>
                        <td class="text-center"><strong>{{ $m->stock_after }}</strong></td>
                        <td><small class="text-muted">{{ $m->description ?: '-' }}</small></td>
                        <td><small class="text-muted">{{ $m->user->name ?? 'Sistem' }}</small></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tidak ada riwayat pergerakan stok yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $movements->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
