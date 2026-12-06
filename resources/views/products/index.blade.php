@extends('layouts.app')

@section('title', 'Data Produk / Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
    <h3 style="margin: 0; font-size: 20px;">Daftar Menu Makanan</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
        + Tambah Menu Baru
    </a>
</div>

<!-- Filter Pencarian Sederhana -->
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama menu..." value="{{ request('search') }}" style="width: 250px;">
            
            <select name="category_id" class="form-select" style="width: 180px;">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="form-select" style="width: 140px;">
                <option value="">-- Status --</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <button type="submit" class="btn btn-secondary">Cari</button>

            @if(request()->hasAny(['search', 'category_id', 'status']))
                <a href="{{ route('products.index') }}" class="btn btn-outline-danger">Reset</a>
            @endif
        </form>
    </div>
</div>

<!-- Tabel Menu Makanan -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">No</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th class="text-center">Stok</th>
                    <th>Satuan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $prod)
                    <tr>
                        <td class="text-center">{{ $products->firstItem() + $index }}</td>
                        <td>
                            <strong>{{ $prod->name }}</strong>
                            <div class="text-muted" style="font-size: 11px;">ID: #{{ $prod->id }}</div>
                        </td>
                        <td>{{ $prod->category->name ?? '-' }}</td>
                        <td class="fw-bold">{{ $prod->formatted_price }}</td>
                        <td class="text-center">
                            @if($prod->stock <= 0)
                                <span class="badge badge-danger">0 (Habis)</span>
                            @elseif($prod->stock <= 5)
                                <span class="badge badge-warning">{{ $prod->stock }} (Menipis)</span>
                            @else
                                <span class="badge badge-success">{{ $prod->stock }}</span>
                            @endif
                        </td>
                        <td>{{ $prod->unit }}</td>
                        <td class="text-center">
                            @if($prod->status === 'active')
                                <span class="badge badge-primary">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('products.show', $prod->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                Lihat
                            </a>
                            <a href="{{ route('products.edit', $prod->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                Edit
                            </a>
                            <form action="{{ route('products.destroy', $prod->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus/nonaktifkan menu ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-3 text-muted">Belum ada data menu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $products->links() }}
    </div>
</div>
@endsection
