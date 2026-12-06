@extends('layouts.app')

@section('title', 'Edit Menu Makanan')
@section('page-title', 'Edit Menu: ' . $product->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil me-2 text-primary"></i>Ubah Data Menu Makanan</h6>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="category_id" class="form-label fw-semibold small">Kategori Menu <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-semibold small">Nama Menu Makanan / Minuman <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="product_type" class="form-label fw-semibold small">
                                Jenis Produk <span class="text-danger">*</span>
                            </label>

                            <select name="product_type" id="product_type" class="form-select" required>
                                <option value="tunggal" {{ old('product_type', $product->product_type) == 'tunggal' ? 'selected' : '' }}>
                                    Produk Tunggal
                                </option>

                                <option value="paket" {{ old('product_type', $product->product_type) == 'paket' ? 'selected' : '' }}>
                                    Produk Paket
                                </option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="price" class="form-label fw-semibold small">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" step="100" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="unit" class="form-label fw-semibold small">Satuan Porsi / Kemasan <span class="text-danger">*</span></label>
                            <input type="text" name="unit" id="unit" class="form-control" value="{{ old('unit', $product->unit) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label fw-semibold small">Status Penjualan <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Aktif (Dapat Dijual)</option>
                                <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small">Stok Saat Ini</label>
                            <div class="form-control bg-light d-flex justify-content-between align-items-center">
                                <span><strong>{{ $product->stock }}</strong> {{ $product->unit }}</span>
                                <a href="{{ route('stock.in') }}?product_id={{ $product->id }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;">
                                    + Tambah Stok
                                </a>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label fw-semibold small">Foto Menu (Biarkan kosong jika tidak ingin diubah)</label>
                            @if($product->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $product->image) }}" class="rounded border" style="width: 70px; height: 70px; object-fit: cover;">
                                </div>
                            @endif
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('products.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check2-circle me-1"></i> Perbarui Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
