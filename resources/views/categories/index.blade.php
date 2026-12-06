@extends('layouts.app')

@section('title', 'Kategori Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
    <h3 style="margin: 0; font-size: 20px;">Kategori Menu Makanan</h3>
</div>

<div class="row">
    <!-- Form Tambah Kategori -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">Tambah Kategori</div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Kategori:</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Makanan, Minuman" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        Simpan Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Kategori -->
    <div class="col-8">
        <div class="card">
            <div class="card-header">Daftar Kategori Menu</div>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="width: 40px;" class="text-center">No</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Jumlah Menu</th>
                            <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $index => $cat)
                            <tr>
                                <td class="text-center">{{ $categories->firstItem() + $index }}</td>
                                <td><strong>{{ $cat->name }}</strong></td>
                                <td class="text-center">{{ $cat->products_count }} Menu</td>
                                <td class="text-center">
                                    <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
