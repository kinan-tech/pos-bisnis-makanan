@extends('layouts.app')

@section('title', 'Admin Dapur')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin-bottom: 5px;">Admin Dapur</h2>
        <p style="color: #777; margin: 0;">
            Daftar pesanan yang perlu disiapkan
        </p>
    </div>

    <div>
        <span class="badge bg-warning text-dark" style="font-size: 14px;">
            Dapur
        </span>
    </div>
</div>


{{-- STOK DAPUR --}}
<div style="
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
">

    {{-- STOK PRODUK TUNGGAL --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-box-seam me-2 text-primary"></i>
                Stok Produk Tunggal
            </h6>
        </div>

        <div class="card-body p-0">

            @forelse($produkTunggal as $prod)

                <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 12px 15px;
                    border-bottom: 1px solid #eee;
                ">

                    <div>
                        <div style="font-weight: 600;">
                            {{ $prod->name }}
                        </div>

                        <small style="color: #777;">
                            {{ $prod->category->name ?? '-' }}
                        </small>
                    </div>

                    <div style="text-align: right;">

                        <div style="font-size: 20px; font-weight: bold;">
                            {{ $prod->stock }}
                        </div>

                        <small style="color: #777;">
                            {{ $prod->unit }}
                        </small>

                    </div>

                </div>

            @empty

                <div class="p-3 text-center text-muted">
                    Belum ada Produk Tunggal.
                </div>

            @endforelse

        </div>
    </div>


    {{-- STOK PRODUK PAKET --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">
                <i class="bi bi-boxes me-2 text-success"></i>
                Stok Produk Paket
            </h6>
        </div>

        <div class="card-body p-0">

            @forelse($produkPaket as $prod)

                <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 12px 15px;
                    border-bottom: 1px solid #eee;
                ">

                    <div>
                        <div style="font-weight: 600;">
                            {{ $prod->name }}
                        </div>

                        <small style="color: #777;">
                            {{ $prod->category->name ?? '-' }}
                        </small>
                    </div>

                    <div style="text-align: right;">

                        <div style="font-size: 20px; font-weight: bold;">
                            {{ $prod->stock }}
                        </div>

                        <small style="color: #777;">
                            {{ $prod->unit }}
                        </small>

                    </div>

                </div>

            @empty

                <div class="p-3 text-center text-muted">
                    Belum ada Produk Paket.
                </div>

            @endforelse

        </div>
    </div>

</div>


{{-- PESANAN MASUK --}}
<div style="
    background: #fff3cd;
    border: 1px solid #ffe69c;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
">
    <strong>Pesanan Masuk</strong>

    <div style="font-size: 13px; color: #666; margin-top: 5px;">
        Pesanan makanan dari kasir akan ditampilkan di halaman ini.
    </div>
</div>


<div class="mb-4">
    <ul class="nav nav-tabs">

    <li class="nav-item">
        <a class="nav-link"
        href="#"
        data-tab="baru"
        onclick="showKitchenTab('baru', this); return false;">
            Pesanan Baru
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
        href="#"
        data-tab="diproses"
        onclick="showKitchenTab('diproses', this); return false;">
            Sedang Diproses
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
        href="#"
        data-tab="selesai"
        onclick="showKitchenTab('selesai', this); return false;">
            Pesanan Selesai
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link"
        href="#"
        data-tab="semua"
        onclick="showKitchenTab('semua', this); return false;">
            Semua Pesanan
        </a>
    </li>

    </ul>
</div>


<div style="
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
">

    @forelse($transactions as $transaction)

        <div class="kitchen-card"
        data-status="{{ $transaction->kitchen_status }}"
        style="
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            background: white;
        ">

            <div style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 15px;
            ">

                <div>

                    <h2 class="fw-bold mb-1" style="font-size: 32px;">
                        {{ $transaction->table_number }}
                    </h2>

                    <small style="color: #777;">
                        Pesanan #{{ $transaction->transaction_code }}
                    </small>

                </div>

                @if($transaction->kitchen_status === 'baru')

                    <span class="badge bg-danger">
                        Pesanan Baru
                    </span>

                @elseif($transaction->kitchen_status === 'diproses')

                    <span class="badge bg-primary">
                        Sedang Diproses
                    </span>

                @elseif($transaction->kitchen_status === 'selesai')

                    <span class="badge bg-success">
                        Selesai
                    </span>

                @endif

            </div>

            <hr>

            <div style="margin-bottom: 20px;">

                @foreach($transaction->items as $item)

                    <div style="margin-bottom: 15px;">

                        <div style="
                            font-size: 22px;
                            font-weight: bold;
                            margin-bottom: 5px;
                        ">
                            - {{ $item->product_name }}
                        </div>

                        <div style="
                            font-size: 18px;
                            font-weight: bold;
                        ">
                            Jumlah: {{ $item->quantity }}
                        </div>

                    </div>

                @endforeach

            </div>

            @if($transaction->note)

                <div style="
                    background: #f8f9fa;
                    border-radius: 6px;
                    padding: 10px;
                    margin-bottom: 15px;
                ">
                    <strong>Catatan:</strong>
                    {{ $transaction->note }}
                </div>

            @endif

            @if($transaction->kitchen_status === 'baru')

                <form action="{{ route('kitchen.start', $transaction) }}"
                    method="POST">

                    @csrf

                    <button type="submit"
                            class="btn btn-primary"
                            style="width: 100%;">
                        Mulai Diproses
                    </button>

                </form>

            @elseif($transaction->kitchen_status === 'diproses')

                <form action="{{ route('kitchen.complete', $transaction) }}"
                    method="POST">

                    @csrf

                    <button type="submit"
                            class="btn btn-success"
                            style="width: 100%;">
                        Tandai Selesai
                    </button>

                </form>

            @elseif($transaction->kitchen_status === 'selesai')

                <div class="alert alert-success mb-0 text-center">
                    Pesanan Sudah Selesai
                </div>

            @endif

        </div>

    @empty

        <div style="
            grid-column: 1 / -1;
        ">

            <div class="alert alert-info">
                Belum ada pesanan dari kasir.
            </div>

        </div>

    @endforelse

</div>


<script>
    function showKitchenTab(status, button) {

    document.querySelectorAll('.nav-tabs .nav-link').forEach(function(tab) {
        tab.classList.remove('active');
    });

    button.classList.add('active');

    document.querySelectorAll('.kitchen-card').forEach(function(card) {

        if (status === 'semua' || card.dataset.status === status) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }

    });
    }

    document.addEventListener('DOMContentLoaded', function() {

    const params = new URLSearchParams(window.location.search);
    const requestedTab = params.get('tab') || 'baru';

    const activeTab = document.querySelector(
        '.nav-tabs .nav-link[data-tab="' + requestedTab + '"]'
    );

    showKitchenTab(
        activeTab ? requestedTab : 'baru',
        activeTab || document.querySelector('.nav-tabs .nav-link[data-tab="baru"]')
    );
});
</script>

@endsection
