@extends('layouts.app')

@section('title', 'Tambah Menu Baru')
@section('page-title', 'Tambah Menu Makanan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Formulir Menu Makanan</h6>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="category_id" class="form-label fw-semibold small">Kategori Menu <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-semibold small">Nama Menu Makanan / Minuman <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Mie Goreng Spesial" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="product_type" class="form-label fw-semibold small">
                                Jenis Produk <span class="text-danger">*</span>
                            </label>

                            <select name="product_type" id="product_type" class="form-select" required>
                                <option value="tunggal" {{ old('product_type', 'tunggal') == 'tunggal' ? 'selected' : '' }}>
                                    Produk Tunggal
                                </option>

                                <option value="paket" {{ old('product_type') == 'paket' ? 'selected' : '' }}>
                                    Produk Paket
                                </option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="price" class="form-label fw-semibold small">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="price" id="price" class="form-control" value="{{ old('price') }}" placeholder="15000" min="0" step="100" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="stock" class="form-label fw-semibold small">Jumlah Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
                            <small class="text-muted" style="font-size: 0.75rem;">Stok awal akan dicatat otomatis ke riwayat barang masuk.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="unit" class="form-label fw-semibold small">Satuan Porsi / Kemasan <span class="text-danger">*</span></label>
                            <input type="text" name="unit" id="unit" class="form-control" value="{{ old('unit', 'porsi') }}" placeholder="Contoh: porsi, cup, bungkus, mangkok, pcs" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label fw-semibold small">Status Penjualan <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif (Dapat Dijual di Kasir)</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif (Disembunyikan dari Kasir)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label fw-semibold small">Foto Menu (Opsional)</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <small class="text-muted" style="font-size: 0.75rem;">Format JPG, PNG, WEBP. Maksimal 2MB.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('products.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
