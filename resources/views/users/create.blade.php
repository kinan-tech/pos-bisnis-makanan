@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')
@section('page-title', 'Tambah Pengguna Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2 text-primary"></i>Form Tambah Pengguna</h6>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="budi@pos.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Kata Sandi (Password) <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label fw-semibold small">Hak Akses / Peran (Role) <span class="text-danger">*</span></label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">-- Pilih Peran --</option>

                            <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>
                                Kasir (Hanya Penjualan, Pembayaran & Struk)
                            </option>

                            <option value="admin_dapur" {{ old('role') == 'admin_dapur' ? 'selected' : '' }}>
                                Admin Dapur (Mengelola Pesanan Dapur)
                            </option>

                            <option value="admin_pembersih_meja" {{ old('role') == 'admin_pembersih_meja' ? 'selected' : '' }}>
                                Admin Pembersih Meja (Mengelola Status Meja)
                            </option>

                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                Admin / Pemilik (Akses Seluruh Modul & Laporan)
                            </option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
