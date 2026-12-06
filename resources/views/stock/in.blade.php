```blade
@extends('layouts.app')

@section('title', 'Catat Barang Masuk')
@section('page-title', 'Pencatatan Barang Masuk')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-box-arrow-in-down me-2 text-primary"></i>
                    Formulir Barang Masuk
                </h6>

                <a href="{{ route('stock.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">

                <div class="alert alert-info border-0 rounded-3 small mb-4">

                    <div class="fw-bold mb-1">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Aturan Manajemen Stok Barang Masuk:
                    </div>

                    <div>
                        Ketika barang masuk dicatat, sistem secara otomatis menghitung dan memperbarui:
                    </div>

                    <div class="mt-1">
                        <code>Stok Sekarang = Stok Awal + Jumlah Masuk</code>
                    </div>

                </div>


                <form action="{{ route('stock.in.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">

                        <label for="product_id" class="form-label fw-semibold small">
                            Pilih Menu Makanan / Produk
                            <span class="text-danger">*</span>
                        </label>

                        <select name="product_id"
                                id="product_id"
                                class="form-select"
                                required
                                onchange="updateCurrentStock(this)">

                            <option value="">
                                -- Pilih Produk --
                            </option>


                            {{-- PRODUK TUNGGAL --}}
                            <optgroup label="Produk Tunggal">

                                @foreach($products->where('product_type', 'tunggal') as $p)

                                    <option value="{{ $p->id }}"
                                            data-stock="{{ $p->stock }}"
                                            data-unit="{{ $p->unit }}"
                                            {{ (old('product_id') == $p->id || request('product_id') == $p->id) ? 'selected' : '' }}>

                                        {{ $p->name }}
                                        (Stok saat ini: {{ $p->stock }} {{ $p->unit }})

                                    </option>

                                @endforeach

                            </optgroup>


                            {{-- PRODUK PAKET --}}
                            <optgroup label="Produk Paket">

                                @foreach($products->where('product_type', 'paket') as $p)

                                    <option value="{{ $p->id }}"
                                            data-stock="{{ $p->stock }}"
                                            data-unit="{{ $p->unit }}"
                                            {{ (old('product_id') == $p->id || request('product_id') == $p->id) ? 'selected' : '' }}>

                                        {{ $p->name }}
                                        (Stok saat ini: {{ $p->stock }} {{ $p->unit }})

                                    </option>

                                @endforeach

                            </optgroup>

                        </select>

                    </div>


                    <div class="row g-3 mb-3">

                        <div class="col-12 col-md-6">

                            <label class="form-label fw-semibold small">
                                Stok Sebelum Masuk
                            </label>

                            <input type="text"
                                   id="display_stock_before"
                                   class="form-control bg-light"
                                   readonly
                                   value="-">

                        </div>


                        <div class="col-12 col-md-6">

                            <label for="quantity"
                                   class="form-label fw-semibold small">

                                Jumlah Barang Masuk
                                <span class="text-danger">*</span>

                            </label>

                            <input type="number"
                                   name="quantity"
                                   id="quantity"
                                   class="form-control"
                                   value="{{ old('quantity', 1) }}"
                                   min="1"
                                   required
                                   oninput="calculateNewStock()">

                        </div>

                    </div>


                    <div class="p-3 bg-light rounded-3 mb-3 border">

                        <div class="d-flex justify-content-between align-items-center">

                            <span class="small text-muted fw-semibold">
                                Simulasi Stok Akhir:
                            </span>

                            <span class="fw-bold text-success fs-6"
                                  id="display_stock_after">
                                -
                            </span>

                        </div>

                    </div>


                    <div class="mb-4">

                        <label for="description"
                               class="form-label fw-semibold small">

                            Keterangan / Catatan Barang Masuk

                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="2"
                                  class="form-control"
                                  placeholder="Contoh: Belanja bahan harian, restok porsi dari dapur pusat, kiriman supplier">{{ old('description') }}</textarea>

                    </div>


                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('stock.index') }}"
                           class="btn btn-light border">
                            Batal
                        </a>

                        <button type="submit"
                                class="btn btn-primary px-4">

                            <i class="bi bi-check2-circle me-1"></i>
                            Simpan Barang Masuk

                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>

function updateCurrentStock(selectEl) {

    const selectedOption = selectEl.options[selectEl.selectedIndex];

    if (selectedOption && selectedOption.value) {

        const currentStock =
            parseInt(selectedOption.getAttribute('data-stock')) || 0;

        const unit =
            selectedOption.getAttribute('data-unit') || '';

        document.getElementById('display_stock_before').value =
            currentStock + ' ' + unit;

        calculateNewStock();

    } else {

        document.getElementById('display_stock_before').value = '-';

        document.getElementById('display_stock_after').innerText = '-';

    }
}


function calculateNewStock() {

    const selectEl = document.getElementById('product_id');

    const selectedOption =
        selectEl.options[selectEl.selectedIndex];

    if (!selectedOption || !selectedOption.value) {
        return;
    }

    const currentStock =
        parseInt(selectedOption.getAttribute('data-stock')) || 0;

    const unit =
        selectedOption.getAttribute('data-unit') || '';

    const qtyIn =
        parseInt(document.getElementById('quantity').value) || 0;

    const totalAfter =
        currentStock + qtyIn;

    document.getElementById('display_stock_after').innerText =
        totalAfter + ' ' + unit;
}


document.addEventListener('DOMContentLoaded', function() {

    const selectEl =
        document.getElementById('product_id');

    if (selectEl.value) {
        updateCurrentStock(selectEl);
    }

});

</script>
@endpush

@endsection
```