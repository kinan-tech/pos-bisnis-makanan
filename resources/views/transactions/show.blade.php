@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->transaction_code)
@section('page-title', 'Rincian Transaksi: ' . $transaction->transaction_code)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Transaksi</h6>
                <div>
                    <a href="{{ route('transactions.receipt', $transaction->id) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-printer me-1"></i> Cetak Struk
                    </a>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary ms-1">
                        Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Nomor Transaksi</small>
                        <strong class="text-dark">{{ $transaction->transaction_code }}</strong>
                    </div>
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Waktu & Tanggal</small>
                        <span>{{ $transaction->created_at->format('d/m/Y H:i') }} WIB</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Kasir Bertugas</small>
                        <span>{{ $transaction->user->name ?? 'Kasir' }}</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Metode Pembayaran</small>
                        <span>{!! $transaction->payment_method_badge !!}</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <small class="text-muted d-block">Meja</small>
                        <span>{{ $transaction->table_number ?? '-' }}</span>
                    </div>
                </div>

                <h6 class="fw-bold mb-3 border-bottom pb-2">Daftar Item Menu yang Dipesan</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Menu Makanan</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-center">Jumlah (Qty)</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->items as $idx => $item)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="fw-semibold">{{ $item->product_name }}</td>
                                    <td class="text-end">{{ $item->formatted_price }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold">{{ $item->formatted_subtotal }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end text-danger">Diskon:</th>
                                <th class="text-end text-danger">
                                    - Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}
                                </th>
                            </tr>

                            <tr>
                                <th colspan="4" class="text-end">Total Pembayaran:</th>
                                <th class="text-end text-primary fs-6">
                                    {{ $transaction->formatted_total }}
                                </th>
                            </tr>

                            <tr>
                                <th colspan="4" class="text-end">Uang Dibayarkan:</th>
                                <th class="text-end">
                                    {{ $transaction->formatted_paid }}
                                </th>
                            </tr>

                            <tr>
                                <th colspan="4" class="text-end">Kembalian:</th>
                                <th class="text-end text-success">
                                    {{ $transaction->formatted_change }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($transaction->note)
                    <div class="p-3 bg-light rounded-3 border">
                        <small class="text-muted fw-bold d-block mb-1">Catatan Pesanan:</small>
                        <span>{{ $transaction->note }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
